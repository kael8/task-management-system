<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class TaskDeleted implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $taskId;

    public function __construct($taskId)
    {
        $this->taskId = $taskId;
    }

    public function broadcastOn()
    {
        return ['tasks'];
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->taskId,
        ];
    }
}