<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmitTask extends Model
{
    protected $fillable = [
        'task_id',
        'candidate_id',
        'submission_file',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    const STATUS_PENDING  = 'Pending';
    const STATUS_APPROVED = 'Approved';
    const STATUS_REJECTED = 'Rejected';

    
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

   
    public function hasFile(): bool
    {
        return !empty($this->submission_file);
    }

   
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

   
    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}