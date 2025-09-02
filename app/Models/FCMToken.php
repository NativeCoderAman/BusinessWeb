<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FCMToken extends Model
{
    //

    protected $table = 'fcm_token';

    protected $fillable = [
        'user_type',
        'device_type',
        'hostel_id',
        'tenant_login_id',
        'fcm_token',
        'created_at'
    ];
}
