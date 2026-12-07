<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'photo_path', 'display_order', 'initial_value', 'status'])]

class Prize extends Model
{
    protected function casts(): array
{
        return [
            'intial_value' => 'decimal:2',
            'display_order' => 'integer'
    ];
}

    public function bid(): HasMany
{
        return $this->hasMany(Bid::class);
}

        public function winner(): BelongsTo
{
    return $this->belongsTo (Users::class, 'winner_id');
}
}

