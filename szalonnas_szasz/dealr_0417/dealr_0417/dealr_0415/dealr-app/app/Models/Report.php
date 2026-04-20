<?php
// app/Models/Report.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'report_id';

    protected $fillable = [
        'ad_id',
        'reporter_id',
        'reason',
        'description',
        'report_status',
    ];

    protected $casts = [
        'created_date' => 'datetime',
    ];

    /**
     * Get the reported ad
     */
    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id', 'ad_id');
    }

    /**
     * Get the user who reported
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id', 'user_id');
    }

    /**
     * Check if report is pending
     */
    public function isPending()
    {
        return $this->report_status === 'pending';
    }
}
