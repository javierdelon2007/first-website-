<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_read_update_and_delete_a_task(): void
    {
        $create = $this->post(route('tasks.store'), [
            'title' => 'Tugas CRUD',
            'description' => 'Verifikasi seluruh alur CRUD.',
            'status' => 'todo',
            'due_date' => '2026-12-31',
        ]);

        $create->assertRedirect(route('tasks.index'));

        $task = Task::where('title', 'Tugas CRUD')->firstOrFail();

        $this->get(route('tasks.show', $task))
            ->assertOk()
            ->assertSee('Tugas CRUD');

        $this->patch(route('tasks.update', $task), [
            'title' => 'Tugas CRUD Diperbarui',
            'description' => 'Alur CRUD sudah diuji.',
            'status' => 'done',
            'due_date' => '2026-12-31',
        ])->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Tugas CRUD Diperbarui',
            'status' => 'done',
        ]);

        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
