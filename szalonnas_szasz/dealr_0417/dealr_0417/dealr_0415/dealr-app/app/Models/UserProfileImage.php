<?php
// app/Models/UserProfileImage.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfileImage extends Model
{
    protected $table = 'user_profile_images';
    protected $primaryKey = 'image_id';

    protected $fillable = [
        'user_id',
        'image_path',
    ];

    protected $casts = [
        'uploaded_date' => 'datetime',
    ];

    /**
     * Get the user who owns this profile image
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get full URL of the image
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
