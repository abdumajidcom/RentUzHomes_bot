<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key'         => 'admin_chat_id',
                'value'       => '1438857980',
                'description' => 'Admin Telegram ID si',
            ],
            [
                'key'         => 'channel_link',
                'value'       => 'https://t.me/yourchannel',
                'description' => 'Telegram kanal havolasi',
            ],
            [
                'key'         => 'welcome_text_uz',
                'value'       => "Assalomu alaykum! 👋\nBizning bot orqali o'zingizga mos uy topishingiz mumkin.\nBir nechta savollarga javob bering va biz sizga eng mos variantlarni tavsiya qilamiz!",
                'description' => 'Xush kelibsiz matni (O\'zbek)',
            ],
            [
                'key'         => 'welcome_text_ru',
                'value'       => "Добро пожаловать! 👋\nС помощью нашего бота вы можете найти подходящее жильё.\nОтветьте на несколько вопросов и мы подберём лучшие варианты для вас!",
                'description' => 'Xush kelibsiz matni (Rus)',
            ],
            [
                'key'         => 'completed_text_uz',
                'value'       => "✅ Rahmat! Ma'lumotlaringiz qabul qilindi.\nTez orada mutaxassisimiz siz bilan bog'lanadi!",
                'description' => 'Anketa tugagach ko\'rsatiladigan matn (O\'zbek)',
            ],
            [
                'key'         => 'completed_text_ru',
                'value'       => "✅ Спасибо! Ваши данные приняты.\nНаш специалист свяжется с вами в ближайшее время!",
                'description' => 'Anketa tugagach ko\'rsatiladigan matn (Rus)',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
