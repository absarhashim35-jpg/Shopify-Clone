<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $table = 'video';
    protected $primaryKey = 'video_id';
    public $timestamps = true;

    protected $fillable = [
        'artist_id',
        'album_id',
        'genre_id',
        'language_id',
        'year_id',
        'title',
        'thumnail_video',
        'video_file',
        'duration',
        'description',
        'total_view',
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class, 'artist_id', 'artist_id');
    }

    public function album()
    {
        return $this->belongsTo(Album::class, 'album_id', 'album_id');
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class, 'genre_id', 'genre_id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id', 'language_id');
    }

    public function year()
    {
        return $this->belongsTo(Year::class, 'year_id', 'year_id');
    }
}
