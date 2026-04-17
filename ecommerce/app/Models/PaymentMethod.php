<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use SoftDeletes;

    protected $fillable = ['provider', 'name', 'is_active', 'settings'];

    protected $casts = [
        'settings' => 'array',
    ];
}
