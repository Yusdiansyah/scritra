<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model

{
    protected $fillable = [
        'book_id',
        'chapter_index',
        'chapter_title',
        'start_char',
        'end_char',
        'split_method'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function chunks()
    {
        return $this->hasMany(Chunk::class);
    }
}

