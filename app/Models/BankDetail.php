<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BankDetail extends Model
{
    //

    use HasFactory;

    protected $fillable = [
       'user_id',
        'account_holder_name',
        'account_number',
        'bank_name',
        'ifsc_code',
        'branch_name',
    ];


       public function user()
    {
        return $this->belongsTo(User::class);
    }
}
