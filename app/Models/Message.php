<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'message'];

    public static function storeMessage($data) {
        return static::create($data);
    }

    public static function fetchMessages() {
        return static::all();
    }
}
