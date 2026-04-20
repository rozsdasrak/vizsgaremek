<?php
// app/Models/Favorite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $table = 'favorites';
    protected $primaryKey = 'favorite_id';

    protected $fillable = [
        'user_id',
        'ad_id',
    ];

    protected $casts = [
        'added_date' => 'datetime',
    ];

    /**
     * Get the user who favorited this ad
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the favorited ad
     */
    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id', 'ad_id');
    }
}
