<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,completed',
            'priority' => 'in:low,medium,high',
            'order' => 'integer',
        ];

        if ($this->isMethod('POST')) {
            $rules['title'] = 'required|string|max:255';
            $rules['status'] = 'required|in:pending,completed';
            $rules['priority'] = 'required|in:low,medium,high';
            $rules['order'] = 'required|integer';
        }

        return $rules;
    }

    public function sanitize(): array
    {
        $data = [];

        if ($this->has('title')) {
            $data['title'] = strip_tags($this->title);
        }
        if ($this->has('description')) {
            $data['description'] = strip_tags($this->description);
        }
        if ($this->has('status')) {
            $data['status'] = $this->status;
        }
        if ($this->has('priority')) {
            $data['priority'] = $this->priority;
        }
        if ($this->has('order')) {
            $data['order'] = $this->order;
        }

        return $data;
    }
}