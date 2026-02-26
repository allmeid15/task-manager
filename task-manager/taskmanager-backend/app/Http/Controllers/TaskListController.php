<?php

namespace App\Http\Controllers;

use App\Models\TaskList;
use App\Http\Requests\StoreTaskListRequest;
use App\Http\Requests\UpdateTaskListRequest;
use App\Models\Project;

class TaskListController extends Controller
{
    
    public function index(Project $project)
    {
        $taskList = TaskList::where('project_id', $project->id) 
        -> orderBy('order', 'asc') 
        -> with('tasks')
        -> get();

        return response()-> json(
            ['taskLists' => $taskList]
        );
    }

    
    public function store(Project $project, StoreTaskListRequest $request)
    {
        $data = $request -> validated();
        //$data['project_id'] = $project -> id;
        $orderLastTaskList = TaskList::orderBy('order', 'desc')->first()->order;

        $data['order'] = $orderLastTaskList + 1;

        $taskList = $project->taskLists()->create($data);


        return response() ->json([
            'taskList' => $taskList
        ], 201);
    }

   
    public function show(Project $project, TaskList $taskList)
    {
        return response() ->json(['taskList' => $taskList]);
    }

    
    public function update(Project $project, UpdateTaskListRequest $request, TaskList $taskList)
    {
        $taskList->update($request->validated());

        return response() -> json([
            'taskList' => $taskList
        ], 200);
    }

   
    public function destroy(Project $project, TaskList $taskList)
    {
        $taskList->delete();
        return response() ->json(null, 204);
    }
}
