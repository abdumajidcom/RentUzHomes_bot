<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            [
                'key'        => 'full_name',
                'text_uz'    => 'Ismingiz va familiyangizni kiriting:',
                'text_ru'    => 'Введите ваше имя и фамилию:',
                'type'       => 'text',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 1,
                'is_active'  => true,
            ],
            [
                'key'        => 'region',
                'text_uz'    => 'Qaysi viloyat yoki shahardan qidiryapsiz?',
                'text_ru'    => 'Из какого региона или города ищете?',
                'type'       => 'choice',
                'options_uz' => [
                    'Toshkent shahri',
                    'Toshkent viloyati',
                    'Samarqand',
                    'Buxoro',
                    'Andijon',
                    'Farg\'ona',
                    'Namangan',
                    'Qashqadaryo',
                    'Surxondaryo',
                    'Xorazm',
                    'Navoiy',
                    'Jizzax',
                    'Sirdaryo',
                    'Qoraqalpog\'iston',
                ],
                'options_ru' => [
                    'город Ташкент',
                    'Ташкентская область',
                    'Самарканд',
                    'Бухара',
                    'Андижан',
                    'Фергана',
                    'Наманган',
                    'Кашкадарья',
                    'Сурхандарья',
                    'Хорезм',
                    'Навои',
                    'Джизак',
                    'Сырдарья',
                    'Каракалпакстан',
                ],
                'order'     => 2,
                'is_active' => true,
            ],
            [
                'key'        => 'age',
                'text_uz'    => 'Yoshingiz nechalarda?',
                'text_ru'    => 'Сколько вам лет?',
                'type'       => 'number',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 3,
                'is_active'  => true,
            ],
            [
                'key'        => 'family_status',
                'text_uz'    => 'Oilaviy holatingiz qanday?',
                'text_ru'    => 'Каков ваш семейный статус?',
                'type'       => 'choice',
                'options_uz' => ['Yolg\'iz', 'Oilaviy', 'Do\'stlar bilan'],
                'options_ru' => ['Один/одна', 'Семейный', 'С друзьями'],
                'order'      => 4,
                'is_active'  => true,
            ],
            [
                'key'        => 'family_members',
                'text_uz'    => 'Oilangizda necha kishi bor? (farzandlar soni bilan)',
                'text_ru'    => 'Сколько человек в вашей семье? (включая детей)',
                'type'       => 'number',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 5,
                'is_active'  => true,
            ],
            [
                'key'        => 'workplace',
                'text_uz'    => 'Qayerda ishlaysiz?',
                'text_ru'    => 'Где вы работаете?',
                'type'       => 'text',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 6,
                'is_active'  => true,
            ],
            [
                'key'        => 'phone',
                'text_uz'    => 'Telefon raqamingizni kiriting:\n(namuna: +998901234567)',
                'text_ru'    => 'Введите ваш номер телефона:\n(пример: +998901234567)',
                'type'       => 'phone',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 7,
                'is_active'  => true,
            ],
            [
                'key'        => 'budget_min',
                'text_uz'    => 'Minimal byudjetingiz qancha? (dollar hisobida)',
                'text_ru'    => 'Каков ваш минимальный бюджет? (в долларах)',
                'type'       => 'number',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 8,
                'is_active'  => true,
            ],
            [
                'key'        => 'budget_max',
                'text_uz'    => 'Maksimal byudjetingiz qancha? (dollar hisobida)',
                'text_ru'    => 'Каков ваш максимальный бюджет? (в долларах)',
                'type'       => 'number',
                'options_uz' => null,
                'options_ru' => null,
                'order'      => 9,
                'is_active'  => true,
            ],
        ];

        foreach ($questions as $question) {
            Question::updateOrCreate(
                ['key' => $question['key']],
                $question
            );
        }
    }
}
