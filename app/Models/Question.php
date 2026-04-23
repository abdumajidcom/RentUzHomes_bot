<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'key',
        'text_uz',
        'text_ru',
        'type',
        'options_uz',
        'options_ru',
        'order',
        'is_active',
    ];

    protected $casts = [
        'options_uz' => 'array',
        'options_ru' => 'array',
        'is_active'  => 'boolean',
    ];

    // Faol savollarni tartib bilan olish
    public static function getActive(): \Illuminate\Database\Eloquent\Collection
    {
        return self::where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    // Tilga qarab savol matnini olish
    public function getText(string $lang): string
    {
        return $lang === 'ru' ? $this->text_ru : $this->text_uz;
    }

    // Tilga qarab variantlarni olish
    public function getOptions(string $lang): array
    {
        return $lang === 'ru'
            ? ($this->options_ru ?? [])
            : ($this->options_uz ?? []);
    }
}
