<?php

namespace App\Services;

use App\Repositories\TaskRepository;
use App\Models\Task;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    protected TaskRepository $tasks;

    public function __construct(TaskRepository $tasks)
    {
        $this->tasks = $tasks;
    }

    public function getAllTasks(int $userId, ?string $status = null, ?string $priority = null)
    {
        $cacheKey = "tasks_user_{$userId}_status_{$status}_priority_{$priority}";

        /*  return Cache::remember($cacheKey, 60, function () use ($userId, $status, $priority) { */
        // if user is not admin, restrict access to their own tasks
        if (auth()->user()->isAdmin()) {
            $query = Task::query();
        } else {
            $query = Task::where('user_id', $userId);
        }



        if ($status) {
            $query->status($status);
        }
        if ($priority) {
            $query->priority($priority);
        }

        return $query->orderBy('order')->get();
        /*   }); */
    }

    public function createTask(array $data, int $userId): Task
    {
        $data['user_id'] = $userId;
        return $this->tasks->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        return $this->tasks->update($task, $data);
    }

    public function deleteTask(Task $task): void
    {
        $this->tasks->delete($task);
    }

    public function reorderTasks(array $orders, int $userId): void
    {
        $this->tasks->reorder($orders, $userId);
    }

    public function deleteOldTasks(int $days)
    {
        $date = now()->subDays($days);
        $tasks = Task::where('created_at', '<', $date)->get();

        foreach ($tasks as $task) {
            $task->delete();
        }

        return $tasks;
    }
}