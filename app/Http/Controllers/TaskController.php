<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Task;


class TaskController extends Controller
{
     public function index()
    {
        return Task::with('project','developer')->get();
    }
      
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'project_id' => 'required|exists:projects,id',
            'developer_id' => 'required|exists:developers,id',
        ]);

        $task = Task::create($validatedData);
        return response()->json($task, 201);
    }
    

}
