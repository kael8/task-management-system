<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskRepository
{
    public function allForUser(int $userId): Collection
    {
        return Task::where('user_id', $userId)
            ->orderBy('order')
            ->get();
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function reorder(array $orders, int $userId): void
    {
        foreach ($orders as $id => $order) {
            Task::where('id', $id)->where('user_id', $userId)->update(['order' => $order]);
        }
    }

    public function getUserTaskStats()
    {
        return DB::table('tasks')
            ->select(
                'user_id',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(status = 'completed') as completed"),
                DB::raw("SUM(status = 'pending') as pending")
            )
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');
    }
}