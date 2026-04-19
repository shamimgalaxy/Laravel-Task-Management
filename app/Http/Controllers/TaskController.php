<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;

class TaskController extends Controller
{ 
    
    private $task;

    public function index()
    {
        return view('candidate.dashboard', [
            'categories' => Category::all(),
            'task'       => Task::first()  
        ]);
    }

    public function add()
    {
        return view('admin.task.add', [
            'tasks'      => Task::all(),
            'categories' => Category::all()
        ]);
    }

    public function manage() 
    {
        return view('admin.task.manage', [
            'tasks' => Task::all()
        ]);
    }

    public function edit($id)
    {
        return view('admin.task.edit', [
            'task'       => Task::findOrFail($id),
            'categories' => Category::all()
        ]);
    }

    public function detail($id)
    {
        
        $task = Task::findOrFail($id);
        return view('admin.task.detail', compact('task'));
    }

    public function update(Request $request, $id) 
    {
        Task::updatedTask($request, $id);
        return redirect()->route('task.manage')->with('message', 'Task updated successfully');
    }

    public function delete($id) 
    {
        Task::deleteTask($id);
        return redirect()->route('task.manage')->with('message', 'Task deleted successfully');
    }

    public function create(Request $request)
    {
        Task::newTask($request);
        return redirect()->route('task.add')->with('message', 'Task created successfully');
    }
}