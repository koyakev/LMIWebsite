<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = ['position', 'description', 'qualifications', 'category', 'status'];

    public static function storePosition($data) {
        return static::create($data);
    }

    public static function fetchPositions() {
        return static::join('careers_category', 'careers.category', '=', 'careers_category.id')
                        ->select('careers.*', 'careers_category.category as category_name')
                        ->get();
    }

    public static function fetchPosition($id) {
        return static::join('careers_category', 'careers.category', '=', 'careers_category.id')
                        ->select('careers.*', 'careers_category.category as category_name')
                        ->where('careers.id', $id)
                        ->get();
    }

    public static function updatePosition($id, $data) {
        return static::where('id', $id)->update($data);
    }

    public static function deletePosition($id) {
        return static::where('id', $id)->delete();
    }
}
