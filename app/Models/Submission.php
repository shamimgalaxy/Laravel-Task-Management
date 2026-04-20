<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Task;

class Submission extends Model

{ 
    

protected $table = 'submit_tasks';
    protected $fillable = ['task_id', 'candidate_id', 'submission_file', 'status'];

    public function task() 
{
    
    return $this->belongsTo(Task::class, 'task_id'); 
}
    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
    protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        if (empty($model->status)) {
            $model->status = 'pending';
        }
    });
}
}