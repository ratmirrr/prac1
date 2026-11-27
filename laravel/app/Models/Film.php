<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'name', 'country_id', 'duration', 'year_of_issue', 'age',
        'link_img', 'link_kinopoisk', 'link_video',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

        public function reviews()
    {
        return $this->hasMany(ReviewFilm::class);
    }

    public function ratings()
    {
        return $this->hasMany(RatingFilm::class);
    }
}