<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\TaskRepository;

class AdminService
{
    protected UserRepository $users;
    protected TaskRepository $tasks;

    public function __construct(UserRepository $users, TaskRepository $tasks)
    {
        $this->users = $users;
        $this->tasks = $tasks;
    }

    public function getDashboardData(int $perPage = 10)
    {
        $users = $this->users->paginateWithTasks($perPage);
        $stats = $this->tasks->getUserTaskStats();

        return compact('users', 'stats');
    }
}