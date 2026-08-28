<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $table = 'artist';
    protected $primaryKey = 'artist_id';
    public $timestamps = true;

    protected $fillable = [
        'artist_name',
        'artist_image',
        'biography',
    ];
    public function musics()
    {
        return $this->hasMany(Music::class, 'artist_id');
    }

    public function albums()
    {
        return $this->hasMany(Album::class, 'artist_id');
    }

    public function videos()
    {
        return $this->hasMany(Video::class, 'artist_id');
    }
}
