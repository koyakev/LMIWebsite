<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = ['firstname', 'lastname', 'email', 'contact', 'position', 'introduction', 'resume'];

    public static function addApplication($data) {
        return static::create($data);
    }

    public static function getApplicationsByPosition($id) {
        return static::where('position', $id)->get();
    }
}
