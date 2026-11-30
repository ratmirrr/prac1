<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReviewFilm extends Model
{
    use SoftDeletes;

    protected $fillable = ['film_id', 'user_id', 'text', 'approved'];

    protected $casts = ['approved' => 'boolean'];

    public function film()
    {
        return $this->belongsTo(Film::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}