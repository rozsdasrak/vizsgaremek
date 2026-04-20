<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'phone',
        'city',
        'role',
        'user_status',
    ];

    protected $hidden = [
        'password',
    ];


    /**
     * Get the user's profile image
     */
    public function profileImage()
    {
        return $this->hasOne(UserProfileImage::class, 'user_id', 'user_id');
    }

    /**
     * Get all ads posted by this user
     */
    public function ads()
    {
        return $this->hasMany(Ad::class, 'user_id', 'user_id');
    }

    /**
     * Get all favorites of this user
     */
    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'user_id', 'user_id');
    }

    /**
     * Get messages sent by this user
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id', 'user_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id', 'user_id');
    }

    /**
     * Get unread message count
     */
    public function getUnreadMessageCountAttribute()
    {
        return Message::where('receiver_id', $this->user_id)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is moderator
     */
    public function isModerator()
    {
        return in_array($this->role, ['admin', 'moderator']);
    }


}
