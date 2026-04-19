<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;




class Task extends Model
{
   
    use HasFactory;

    protected $fillable = [
    'category_id', 'name', 'code', 'priority', 
    'short_description', 'long_description', 'image', 
    'featured_status', 'status','due_date'
];
protected $casts = [
        'due_date' => 'date',
    ];

    public static function getImageUrl($request) { 
        $image = $request->file('image');
        if ($image) {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $directory = 'upload/task-images/';
            $image->move($directory, $imageName);
            return $directory . $imageName;
        }
        return null;
    }

    public static function newTask($request) {
        $task = new self();
        $task->category_id        = $request->category_id;
        $task->name               = $request->name;
        $task->code               = $request->code;
        $task->priority           = $request->priority;
        $task->short_description  = $request->short_description;
        $task->long_description   = $request->long_description;
        $task->image              = self::getImageUrl($request);
        $task->featured_status    = $request->featured_status ?? 0;
        $task->status             = $request->status;
        $task->due_date           = $request->due_date;
        $task->save();
        return $task;
    }

    public static function updatedTask($request, $id) {
        $task = self::findOrFail($id);
        $image = $request->file('image');

        if ($image) {
            
            if (file_exists($task->image)) {
                unlink($task->image);
            }
            $imageUrl = self::getImageUrl($request);
        } else {
            $imageUrl = $task->image; 
        }

        $task->update([
            'category_id'       => $request->category_id,
            'name'              => $request->name,
            'code'              => $request->code,
            'priority'          => $request->priority,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'image'             => $imageUrl,
            'featured_status'   => $request->featured_status ?? 0,
            'status'            => $request->status,
            'due_date'         => $request->due_date,
        ]);

        return $task;
    }

    public static function deleteTask($id) {
        $task = self::findOrFail($id);

        
        if (file_exists($task->image)) {
            unlink($task->image);
        }

        $task->delete();
    }

    

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }

    
  

    
  //
}
