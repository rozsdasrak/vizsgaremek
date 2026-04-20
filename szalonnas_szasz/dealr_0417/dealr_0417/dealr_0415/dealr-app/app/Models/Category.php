<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
    ];

    /**
     * Get all ads in this category
     */
    public function ads()
    {
        return $this->hasMany(Ad::class, 'category_id', 'category_id');
    }
}
