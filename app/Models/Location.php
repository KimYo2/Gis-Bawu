<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'latitude',
        'longitude',
        'address',
        'image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
