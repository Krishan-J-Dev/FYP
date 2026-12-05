<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiChatLog extends Model
{
    use HasFactory;

    protected $primaryKey = 'chat_id';

    protected $fillable = [
        'user_id',
        'session_token',
        'vehicle_category',
        'sender',
        'message',
        'needs_mechanic',
    ];
}