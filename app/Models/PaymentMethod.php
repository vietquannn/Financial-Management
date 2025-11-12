<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    // Cho phép điền hàng loạt vào các cột này
    protected $fillable = [
        'user_id',
        'name',
    ];
}