<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'content'
    ];

    public function chapters(){
        return $this->hasMany(Chapter::Class);
    }
}
