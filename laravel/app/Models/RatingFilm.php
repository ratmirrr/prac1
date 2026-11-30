<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingFilm extends Model
{
    protected $fillable = ['film_id', 'user_id', 'rating'];

    public function film()
    {
        return $this->belongsTo(Film::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}