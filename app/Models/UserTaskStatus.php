<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTaskStatus extends Model
{
    protected $fillable = ['user_id', 'task_id', 'status', 'started_at', 'submitted_at'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}