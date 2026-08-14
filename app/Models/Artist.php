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
}
