<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\User;
use App\Models\GiftItem;

#[Fillable(['user_id', 'gift_item_id', 'quantity'])]
class UserGift extends Model
{
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function giftItem(): BelongsTo
    {
        return $this->belongsTo(GiftItem::class, 'gift_item_id');
    }
}