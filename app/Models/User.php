<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class User extends Model
{
    use HasApiTokens;
    protected $fillable = [
        'chat_id',
        'full_name',
        'phone',
        'region',
        'age',
        'family_status',
        'family_members',
        'workplace',
        'budget_min',
        'budget_max',
        'lang',
        'state',
        'state_data',
        'is_completed',
    ];

    // chat_id orqali foydalanuvchi topish
    public static function findByChatId(int $chatId): ?self
    {
        return self::where('chat_id', $chatId)->first();
    }

    // Holatni yangilash (savol-javob jarayonida)
    public function updateState(string $state, mixed $data = null): void
    {
        $this->update([
            'state'      => $state,
            'state_data' => $data ? json_encode($data) : null,
        ]);
    }

    // state_data ni array qilib olish
    public function getStateDataArray(): array
    {
        return $this->state_data ? json_decode($this->state_data, true) : [];
    }
}
