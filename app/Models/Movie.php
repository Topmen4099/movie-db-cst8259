<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // use HasFactory;
    
    // following was ChatGPT
    public $timestamps = false;

    protected $fillable = ['title', 'release_year'];

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }
    // above was ChatGPT
}
