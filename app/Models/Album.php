<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    protected $table = 'album';
    protected $primaryKey = 'album_id';
    public $timestamps = true;

    protected $fillable = [
        'artist_id',
        'album_name',
        'cover_image',
        'release_year',
        'description',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class, 'artist_id', 'artist_id');
    }
}
