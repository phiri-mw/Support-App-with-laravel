<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    //
     protected $fillable = [
        'email',
        'phone_number',
        'image_path',
    ];
}
