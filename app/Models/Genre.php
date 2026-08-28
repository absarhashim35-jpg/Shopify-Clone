<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    protected $table = 'genres';
    protected $primaryKey = 'genre_id';
    public $timestamps = false;
    const CREATED_AT = 'create_at';

    protected $fillable = [
        'genre_name',
        'description',
    ];
    public function music()
{
    return $this->hasMany(Music::class, 'genre_id');
}

public function videos()
{
    return $this->hasMany(Video::class, 'genre_id');
}
}

