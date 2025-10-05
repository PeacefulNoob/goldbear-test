<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Task;

class TaskTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_can_list_all_tasks()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/tasks');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }
    
    public function test_cannot_show_nonexistent_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->getJson('/api/v1/tasks/999999');

        $response->assertStatus(404);
    }
    
    public function test_guest_cannot_create_task()
    {
        $response = $this->postJson('/api/v1/tasks', [
            'title' => 'Guest Task',
            'count' => 1,
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_create_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/tasks', [
            'title' => 'Test Task',
            'count' => 1,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Test Task']);
    }
    
    public function test_only_owner_can_delete_task()
    {
        $owner = User::factory()->create();
        $this->actingAs($owner, 'sanctum');

        $task = Task::factory()->create(['user_id' => $owner->id]);

        $response = $this->deleteJson("/api/v1/tasks/{$task->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_non_owner_cannot_delete_task()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $task = Task::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($otherUser, 'sanctum');

        $response = $this->deleteJson("/api/v1/tasks/{$task->id}");

        $response->assertStatus(403);
    }
    
    public function test_it_validates_required_fields_when_creating_task()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/tasks', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'count']);
    }
}
