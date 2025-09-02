<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotification extends Model
{
    //

    protected $table = 'user_notifications';

    protected $fillable = [
        'fcm_token_id',
        'title',
        'body',
        'notification_type',
        'is_read',
        'created_at',
        'updated_at'
    ];
}
