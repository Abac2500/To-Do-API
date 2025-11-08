<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function validPayload(array $overrides = []): array {
    return array_merge([
        'title' => 'Проcтая задача',
        'description' => 'Описание простой задачи',
        'status' => 'pending',
    ], $overrides);
}

it('creates a task', function () {
    $response = $this->postJson('/api/tasks', validPayload(['status' => 'in_progress']));

    $response->assertCreated()
        ->assertJsonStructure(['id', 'title', 'description', 'status', 'created_at', 'updated_at'])
        ->assertJson(['title' => 'Проcтая задача', 'status' => 'in_progress']);

    $this->assertDatabaseHas('tasks', ['title' => 'Проcтая задача', 'status' => 'in_progress']);
});

it('lists tasks', function () {
    Task::factory()->count(3)->create();

    $response = $this->getJson('/api/tasks');

    $response->assertOk();
    $data = $response->json();
    expect($data)->toBeArray()->and(count($data))->toBeGreaterThanOrEqual(3);
});

it('shows a single task', function () {
    $task = Task::factory()->create();

    $response = $this->getJson('/api/tasks/' . $task->id);

    $response->assertOk()
        ->assertJson(['id' => $task->id]);
});

it('updates a task (partial update via PUT)', function () {
    $task = Task::factory()->create(['status' => 'pending']);

    $response = $this->putJson('/api/tasks/' . $task->id, [
        'status' => 'done',
    ]);

    $response->assertOk()->assertJson(['id' => $task->id, 'status' => 'done']);
    $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'done']);
});

it('deletes a task and returns 204 no content', function () {
    $task = Task::factory()->create();

    $response = $this->deleteJson('/api/tasks/' . $task->id);

    $response->assertNoContent();
    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});

it('requires title on create', function () {
    $response = $this->postJson('/api/tasks', [
        'description' => 'no title here',
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors(['title']);
});

it('rejects invalid status on create', function () {
    $response = $this->postJson('/api/tasks', validPayload(['status' => 'invalid']));

    $response->assertStatus(422)->assertJsonValidationErrors(['status']);
});

it('rejects empty title on create (min: 1)', function () {
    $response = $this->postJson('/api/tasks', validPayload(['title' => '']));

    $response->assertStatus(422)->assertJsonValidationErrors(['title']);
});

it('allows partial update without title', function () {
    $task = Task::factory()->create(['title' => 'Original', 'status' => 'pending']);

    $response = $this->putJson('/api/tasks/' . $task->id, [
        'description' => 'Updated only description',
    ]);

    $response->assertOk()->assertJson(['id' => $task->id, 'title' => 'Original']);
});
