<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Traits\ApiResponser;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;

use App\Models\Task;

class TaskController extends Controller
{
    use ApiResponser;

    public function index()
    {
        $tasks = Task::with('user')->get();

        return $this->successResponse(TaskResource::collection($tasks), '', 200);
    }

    public function store(StoreTaskRequest $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'count' => 'required|integer',
        ]);

        $request->merge(['user_id' => auth()->id()]);
        $task = Task::create($request->all());

        return $this->successResponse(new TaskResource($task), 'Task created successfully', 201);
    }

    public function show(Task $task)
    {
        return $this->successResponse(new TaskResource($task), '', 200);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $task->update($request->all());

        return $this->successResponse(new TaskResource($task), 'Task updated successfully', 200);
    }

    public function destroy(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $task->delete();

        return $this->successResponse(null, '', 200);
    }
}
