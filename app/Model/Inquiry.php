<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'location',
        'date',
        'contact',
        'full_name',
        'phone',
        'email',
        'address',
        'subject',
        'message'
    ];
}
