<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => e($this->name),
            'email' => e($this->email),
            'is_admin' => $this->is_admin,
            'tasks' => $this->tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'status' => $task->status,
                ];
            }),
        ];
    }
}