<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => e($this->title),
            'description' => e($this->description),
            'status' => $this->status,
            'priority' => $this->priority,
            'order' => $this->order,
            'user_id' => $this->user_id,
        ];
    }
}