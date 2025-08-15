<?php

namespace App\Actions;

use App\Models\Task;
use Illuminate\Support\Facades\Log;

class DeleteOldTasks
{
    public function __invoke()
    {
        $oldTasks = Task::where('created_at', '<', now()->subDays(30))->get();

        foreach ($oldTasks as $task) {
            Log::info("Deleted task ID {$task->id} (User: {$task->user_id}) older than 30 days.");
            $task->delete();
        }
    }
}