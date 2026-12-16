<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'topic',
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
    ];
}