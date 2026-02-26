<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskList;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{

    
    public function store(TaskList $taskList, StoreTaskRequest $request)
    {
        $task = $taskList->tasks()->create($request->validated());
        return response()->json(['task' => $task], 201);
    }

    public function show( TaskList $taskList, Task $task)
    {
        return response()->json(['task' => $task]);
    }

    public function update(TaskList $taskList, UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return response()->json(['task' => $task], 200);
    }

    
    public function destroy(TaskList $taskList, Task $task)
    {
        $task ->delete();
        return response()->json(null, 204);
    }
}
