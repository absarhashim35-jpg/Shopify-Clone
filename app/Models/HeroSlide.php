<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $table = 'hero_slides';

    protected $primaryKey = 'slide_id';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'badge',
        'title',
        'artist',
        'description',
        'image',
        'video_id',
        'sort_order',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class, 'video_id', 'video_id');
    }
}