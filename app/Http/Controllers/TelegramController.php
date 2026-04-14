<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramController extends Controller
{
    private string $token;
    private string $apiUrl;

    public function __construct()
    {
        $this->token  = config('telegram.bot_token');
        $this->apiUrl = "https://api.telegram.org/bot{$this->token}/";
    }

    // ===== WEBHOOK =====
    // Telegram dan xabar kelganda shu metod ishlaydi
    public function webhook(Request $request): void
    {
        \Log::info('Webhook keldi', $request->all());

        try {
            $update = $request->all();

            if (isset($update['message'])) {
                $this->handleMessage($update['message']);
            } elseif (isset($update['callback_query'])) {
                $this->handleCallback($update['callback_query']);
            }
        } catch (\Exception $e) {
            \Log::error('Webhook xato: ' . $e->getMessage());
        }
    }

    // ===== XABAR KELGANDA =====
    private function handleMessage(array $message): void
    {
        $chatId    = $message['chat']['id'];
        $text      = $message['text'] ?? '';
        $firstName = $message['from']['first_name'] ?? '';
        $username  = $message['from']['username'] ?? null;

        // Foydalanuvchini topish yoki yangi yaratish
        $user = User::findByChatId($chatId);

        if (!$user) {
            $user = User::create([
                'chat_id' => $chatId,
                'lang'    => 'uz',
                'state'   => '',
            ]);

            // Adminga yangi klient xabari
            $this->notifyAdmin(
                "👤 Yangi klient!\n" .
                "Ismi: {$firstName}\n" .
                "Username: @{$username}\n" .
                "ID: {$chatId}"
            );

            // Til tanlash
            $this->sendLangSelection($chatId);
            return;
        }

        // /start bosilsa
        if ($text === '/start') {
            $user->updateState('');
            $this->sendLangSelection($chatId);
            return;
        }

        // Holatga qarab keyingi savol
        $this->processState($user, $text);
    }

    // ===== CALLBACK (tugma bosilganda) =====
    private function handleCallback(array $callback): void
    {
        $chatId   = $callback['from']['id'];
        $data     = $callback['data'];
        $msgId    = $callback['message']['message_id'];

        $this->answerCallback($callback['id']);

        $user = User::findByChatId($chatId);
        if (!$user) return;

        // Til tanlash
        if (str_starts_with($data, 'lang:')) {
            $lang = str_replace('lang:', '', $data);
            $user->update(['lang' => $lang]);
            $this->deleteMessage($chatId, $msgId);
            $this->sendWelcome($user);
            return;
        }

        // Tanlov savollari uchun
        if (str_starts_with($data, 'choice:')) {
            $value = str_replace('choice:', '', $data);
            $this->deleteMessage($chatId, $msgId);
            $this->processState($user, $value);
        }
    }

    // ===== HOLAT MASHINALARI (State Machine) =====
    // Bu qism savol-javob jarayonini boshqaradi
    private function processState(User $user, string $text): void
    {
        $state     = $user->state;
        $stateData = $user->getStateDataArray();
        $lang      = $user->lang;

        // Agar hali birorta savol boshlanmagan bo'lsa
        if ($state === '' || $state === 'start') {
            $this->askNextQuestion($user, $stateData);
            return;
        }

        // Joriy savolni tekshirish va javobni saqlash
        $question = Question::where('key', $state)->first();

        if (!$question) {
            $this->askNextQuestion($user, $stateData);
            return;
        }

        // Javobni tekshirish
        if ($question->type === 'number' && !is_numeric($text)) {
            $error = $lang === 'ru'
                ? '❗ Пожалуйста, введите число.'
                : '❗ Iltimos, faqat raqam kiriting.';
            $this->sendMessage($user->chat_id, $error);
            return;
        }

        if ($question->type === 'phone' && !preg_match('/^\+?[0-9]{9,13}$/', $text)) {
            $error = $lang === 'ru'
                ? '❗ Неверный формат. Пример: +998901234567'
                : '❗ Noto\'g\'ri format. Namuna: +998901234567';
            $this->sendMessage($user->chat_id, $error);
            return;
        }

        // Javobni state_data ga saqlash
        $stateData[$state] = $text;

        // Keyingi savolga o'tish
        $this->askNextQuestion($user, $stateData);
    }

    // ===== KEYINGI SAVOLNI YUBORISH =====
    private function askNextQuestion(User $user, array $stateData): void
    {
        $questions   = Question::getActive();
        $answeredKeys = array_keys($stateData);

        // Javob berilmagan birinchi savolni topish
        $nextQuestion = $questions->first(function ($q) use ($answeredKeys) {
            return !in_array($q->key, $answeredKeys);
        });

        // Barcha savollarga javob berildi
        if (!$nextQuestion) {
            $this->finishSurvey($user, $stateData);
            return;
        }

        // Holatni yangilash
        $user->updateState($nextQuestion->key, $stateData);

        $text    = $nextQuestion->getText($user->lang);
        $options = $nextQuestion->getOptions($user->lang);

        // Tanlov savoli bo'lsa — tugmalar yuborish
        if ($nextQuestion->type === 'choice' && !empty($options)) {
            $this->sendChoiceQuestion($user->chat_id, $text, $options);
        } else {
            $this->sendMessage($user->chat_id, $text);
        }
    }

    // ===== ANKETA TUGADI =====
    private function finishSurvey(User $user, array $data): void
    {
        // Ma'lumotlarni saqlash
        $user->update([
            'full_name'      => $data['full_name'] ?? null,
            'region'         => $data['region'] ?? null,
            'age'            => $data['age'] ?? null,
            'family_status'  => $data['family_status'] ?? null,
            'family_members' => $data['family_members'] ?? null,
            'workplace'      => $data['workplace'] ?? null,
            'phone'          => $data['phone'] ?? null,
            'budget_min'     => $data['budget_min'] ?? null,
            'budget_max'     => $data['budget_max'] ?? null,
            'state'          => 'completed',
            'state_data'     => null,
            'is_completed'   => true,
        ]);

        $lang = $user->lang;

        // Klientga tasdiq xabari
        $completedText = Setting::get(
            "completed_text_{$lang}",
            $lang === 'ru' ? '✅ Спасибо! Мы скоро свяжемся с вами.' : '✅ Rahmat! Tez orada bog\'lanamiz.'
        );
        $this->sendMessage($user->chat_id, $completedText);

        // Kanal havolasini yuborish
        $channelLink = Setting::get('channel_link');
        if ($channelLink) {
            $channelText = $lang === 'ru'
                ? "📢 Также можете посмотреть варианты в нашем канале:\n{$channelLink}"
                : "📢 Shuningdek kanalimizda ham variantlarni ko'rishingiz mumkin:\n{$channelLink}";
            $this->sendMessage($user->chat_id, $channelText);
        }

        // Adminga to'liq anketa yuborish
        // ✅ TO'G'RI (Chat ID faqat adminga):
        $adminText =
            "✅ Yangi anketa to'ldirildi!\n\n" .
            "👤 Ism: {$user->full_name}\n" .
            "📍 Viloyat: {$user->region}\n" .
            "🎂 Yosh: {$user->age}\n" .
            "👨‍👩‍👧 Oilaviy holat: {$user->family_status}\n" .
            "👥 Oila a'zolari: {$user->family_members}\n" .
            "💼 Ish joyi: {$user->workplace}\n" .
            "📞 Telefon: {$user->phone}\n" .
            "💰 Byudjet: {$user->budget_min} - {$user->budget_max} $";

        $this->notifyAdmin($adminText);
    }

    // ===== TIL TANLASH =====
    private function sendLangSelection(int $chatId): void
    {
        $keyboard = [
            'inline_keyboard' => [[
                ['text' => "🇺🇿 O'zbek", 'callback_data' => 'lang:uz'],
                ['text' => '🇷🇺 Русский', 'callback_data' => 'lang:ru'],
            ]]
        ];
        $this->sendMessage($chatId, "🌐 Tilni tanlang / Выберите язык:", $keyboard);
    }

    // ===== XUSH KELIBSIZ =====
    private function sendWelcome(User $user): void
    {
        $text = Setting::get(
            "welcome_text_{$user->lang}",
            "Xush kelibsiz!"
        );
        $this->sendMessage($user->chat_id, $text);
        $this->askNextQuestion($user, []);
    }

    // ===== TANLOV SAVOLI =====
    private function sendChoiceQuestion(int $chatId, string $text, array $options): void
    {
        $keyboard = [];
        foreach ($options as $option) {
            $keyboard[] = [['text' => $option, 'callback_data' => "choice:{$option}"]];
        }
        $this->sendMessage($chatId, $text, ['inline_keyboard' => $keyboard]);
    }

    // ===== ADMINGA XABAR =====
    public function notifyAdmin(string $text): void
    {
        $recipients = [
            env('ADMIN_CHAT_ID'),
            env('ADMIN_PERSONAL_ID'),
        ];

        foreach ($recipients as $chatId) {
            if ($chatId) {
                $this->sendMessage((int)$chatId, $text);
            }
        }
    }

    // ===== TELEGRAM API METODLAR =====
    private function sendMessage(int $chatId, string $text, array $keyboard = []): void
    {
        $params = [
            'chat_id'    => $chatId,
            'text'       => $text,
            'parse_mode' => 'HTML',
        ];
        if ($keyboard) {
            $params['reply_markup'] = json_encode($keyboard);
        }
        Http::post($this->apiUrl . 'sendMessage', $params);
    }

    private function deleteMessage(int $chatId, int $messageId): void
    {
        Http::post($this->apiUrl . 'deleteMessage', [
            'chat_id'    => $chatId,
            'message_id' => $messageId,
        ]);
    }

    private function answerCallback(string $callbackId): void
    {
        Http::post($this->apiUrl . 'answerCallbackQuery', [
            'callback_query_id' => $callbackId,
        ]);
    }
}
