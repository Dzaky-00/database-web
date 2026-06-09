<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vtuber extends Model
{
    protected $fillable = [
        'name', 'agency', 'description', 'image_url', 
        'youtube_channel_url', 'twitter_url', 'subscriber_count', 'debut_date', 'is_active'
    ];
}
