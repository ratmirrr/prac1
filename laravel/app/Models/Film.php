<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Film extends Model
{
    use SoftDeletes;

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

    /** Фильм со страной, жанрами, средним рейтингом и числом одобренных отзывов */
    public function scopeForApi(Builder $query): Builder
    {
        return $query->with(['country', 'categories'])
            ->withAvg('ratings', 'rating')
            ->withCount(['reviews' => fn ($q) => $q->where('approved', true)]);
    }
}