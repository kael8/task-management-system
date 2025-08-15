<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function paginateWithTasks(int $perPage = 10)
    {
        return User::with([
            'tasks' => function ($query) {
                $query->select('id', 'user_id', 'status');
            }
        ])->paginate($perPage);
    }
}