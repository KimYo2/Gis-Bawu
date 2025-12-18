<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $fillable = ['name', 'description', 'coordinates', 'color'];

    protected $casts = [
        'coordinates' => 'array',
    ];
}
