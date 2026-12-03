<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $quantity
 */
class FridgeItem extends Model
{
    protected $fillable = [
        'name',
        'category',
        'quantity',
        'expiration_date',
    ];
}
