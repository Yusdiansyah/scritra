<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chunk extends Model
{
    protected $fillable = [
        'book_id',
        'chapter_id',
        'chunk_index',
        'start_char',
        'end_char',
        'text',
        'checksum'
    ];

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }
}
