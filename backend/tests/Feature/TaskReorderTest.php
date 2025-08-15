<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskReorderTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_reordering()
    {
        $user = User::factory()->create();
        $tasks = Task::factory()->count(3)->create(['user_id' => $user->id]);
        $this->actingAs($user, 'sanctum');

        $orders = [
            $tasks[0]->id => 3,
            $tasks[1]->id => 1,
            $tasks[2]->id => 2,
        ];

        $response = $this->postJson('/api/tasks/reorder', ['orders' => $orders]);
        $response->assertStatus(200);

        foreach ($orders as $id => $order) {
            $this->assertDatabaseHas('tasks', ['id' => $id, 'order' => $order]);
        }
    }
}