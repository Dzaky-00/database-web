<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    protected $fillable = [
        'title', 'title_japanese', 'synopsis', 'image_url', 
        'status', 'score', 'chapters', 'author', 'published_from'
    ];
}
