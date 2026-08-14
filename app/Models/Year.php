<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Year extends Model
{
    protected $table = 'years';
    protected $primaryKey = 'year_id';
    public $timestamps = false;
    const CREATED_AT = 'created_at';

    protected $fillable = [
        'year_value',
    ];
}
