<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Subscription extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'payment_type',
        'transaction_status',
    ];
}
