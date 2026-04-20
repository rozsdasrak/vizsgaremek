<?php
// app/Models/Ad.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $table = 'ads';
    protected $primaryKey = 'ad_id';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'city',
        'status',
    ];

    protected $casts = [
        'created_date' => 'datetime',
    ];

    /**
     * Get the user who posted this ad
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the category of this ad
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Get all images for this ad
     */
    public function images()
    {
        return $this->hasMany(AdImage::class, 'ad_id', 'ad_id');
    }

    /**
     * Get the main image for this ad
     */
    public function mainImage()
    {
        return $this->hasOne(AdImage::class, 'ad_id', 'ad_id')->where('is_main', true);
    }

    /**
     * Get all messages related to this ad
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'ad_id', 'ad_id');
    }

    /**
     * Get all favorites for this ad
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'ad_id', 'ad_id');
    }

    /**
     * Get all reports for this ad
     */
    public function reports()
    {
        return $this->hasMany(Report::class, 'ad_id', 'ad_id');
    }

    /**
     * Check if ad is active
     */
    public function isActive()
    {
        return $this->status === 'aktiv';
    }
}
