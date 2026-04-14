<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['genre_id', 'title', 'author', 'pages', 'status', 'rating'];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
