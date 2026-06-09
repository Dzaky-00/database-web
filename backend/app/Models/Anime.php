<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anime extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'title_japanese', 'synopsis', 'image_url', 
        'status', 'score', 'episodes', 'studio', 'aired_from'
    ];
}