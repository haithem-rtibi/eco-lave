<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'subtitle',
        'account_number',
        'account_name',
        'instructions',
        'badge',
        'applicable_type',
        'requires_screenshot',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'requires_screenshot' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
