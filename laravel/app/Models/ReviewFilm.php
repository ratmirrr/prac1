<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewFilm extends Model
{
    protected $fillable = ['film_id', 'user_id', 'text', 'approved'];

    protected $casts = ['approved' => 'boolean'];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    // withTrashed: отзыв остаётся читаемым, даже если пользователь удалён
    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}