<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\UserGift;

#[Fillable(['name', 'virtual_value'])]
class GiftItem extends Model
{ 
    protected function casts(): array
    {
        return [
            'name'          => 'string',
            'virtual_value' => 'decimal:2',
        ];
    }

  public function userGift(): HasMany 
    {
        return $this->hasMany(UserGift::class);
        
    }
}