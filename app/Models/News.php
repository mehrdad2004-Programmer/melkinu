<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = "news";
    protected $fillable = [
        'title',
        'summary',
        'content',
        'thumbnail',
        'author',
        'date',
        'time'
    ];

    public function author()
    {
        return $this->belongsTo(User::class,'username', 'author');
    }
}
