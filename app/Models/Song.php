<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    //add property to Song entity
    protected $fillable = [
        'title',
        'artist',
        'release_date',
        'price',
        'description',
        'cover_image',
        'genre_id',
    ];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}