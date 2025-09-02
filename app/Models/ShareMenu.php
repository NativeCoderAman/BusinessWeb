<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShareMenu extends Model
{
    //


      protected $table = 'share_menus';


        protected $fillable = [
        'menu_data',
        'date',
        'img_path',
        'auto_update',
        'created_at',
        'updated_at'
    ];

    
       protected $casts = [
        'menu_data' => 'array',
        'date' => 'date',
        'auto_update' => 'boolean',
    ];

     public $timestamps = true;

}
