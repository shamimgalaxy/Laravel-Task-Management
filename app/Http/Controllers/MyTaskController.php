<?php

namespace App\Http\Controllers;
use App\Models\UserTaskStatus;
use Carbon\Carbon;

use Illuminate\Http\Request;
use App\Models\Task;

class MyTaskController extends Controller
{
    public function index()
    {
        
        $fields = ['id', 'category_id', 'name', 'image', 'priority', 'due_date'];

        return view('website.home.index', [
            
            'latestTasks' => Task::latest('id')
                ->take(8)
                ->get($fields),

            
            'oldestTasks' => Task::oldest('id')
                ->take(8)
                ->get($fields),
        ]);
    }

    public function category($id)
    {
        return view('website.category.index', [
            'tasks' => Task::where('category_id', $id)
                ->latest('id')
                ->paginate(12, ['id', 'category_id', 'name', 'image', 'due_date', 'priority'])
        ]);

          $existing = UserTaskStatus::where('user_id', $userId)->where('task_id', $id)->first();
        if (!$existing) {
            UserTaskStatus::create([
                'user_id'    => $userId,
                'task_id'    => $id,
                'status'     => 'in_progress',
                'started_at' => Carbon::now(),
            ]);
        }
    }

    public function detail($id)
    {
        
        $task = Task::findOrFail($id);
        return view('website.detail.index', compact('task'));
    }

    

        // end function
      
}