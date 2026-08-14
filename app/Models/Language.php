<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
   protected $table = 'language';

    protected $primaryKey = 'language_id';
    public $timestamps = false;
    const CREATED_AT = 'create_at';
    protected $fillable = [
        'language_name'
    ];
}

