<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Events\TaskUpdated;
use App\Events\TaskDeleted;

class TaskController extends Controller
{
    use AuthorizesRequests;

    protected TaskService $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $status = $request->input('status');
        $priority = $request->input('priority');

        $tasks = $this->service->getAllTasks($userId, $status, $priority);

        return TaskResource::collection($tasks);
    }

    public function store(TaskRequest $request)
    {
        $data = $request->sanitize();
        $task = $this->service->createTask($data, $request->user()->id);

        broadcast(new TaskUpdated($task))->toOthers();

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        return new TaskResource($task);
    }

    public function update(TaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        $data = $request->sanitize();
        $task = $this->service->updateTask($task, $data);

        broadcast(new TaskUpdated($task))->toOthers();

        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $this->service->deleteTask($task);
        $taskId = $task->id;
        broadcast(new TaskDeleted($taskId))->toOthers();

        return response()->json(['message' => 'Deleted']);
    }

    public function reorder(Request $request)
    {
        $orders = $request->input('orders');
        $this->service->reorderTasks($orders, $request->user()->id);

        $tasks = $this->service->getAllTasks($request->user()->id);

        if ($tasks->isNotEmpty() && $tasks[0] instanceof \App\Models\Task) {
            broadcast(new TaskUpdated($tasks[0]))->toOthers();
        }

        return TaskResource::collection($tasks);
    }
}