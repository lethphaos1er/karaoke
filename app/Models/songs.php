<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'artist',
        'title',
        'artist_normalized',
        'title_normalized',
        'youtube_url',
    ];
}