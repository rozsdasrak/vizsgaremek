<?php
// app/Models/AdImage.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdImage extends Model
{
    protected $table = 'ad_images';
    protected $primaryKey = 'image_id';

    protected $fillable = [
        'ad_id',
        'image_path',
        'is_main',
    ];

    protected $casts = [
        'is_main' => 'boolean',
    ];

    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id', 'ad_id');
    }

    /**
     * Get full image URL
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
