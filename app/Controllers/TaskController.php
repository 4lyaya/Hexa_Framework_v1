<?php

declare(strict_types=1);

namespace Hexa\App\Controllers;

use Hexa\Core\Controller;
use Hexa\Core\Request;
use Hexa\App\Models\Task;

/**
 * TaskController — bundled CRUD example.
 *
 * Demonstrates the full resource controller pattern in Hexa.
 * Safe to remove along with the Task model, migration, and views
 * when starting a fresh project.
 *
 * Routes (auto-registered via Route::resource):
 *   GET    /tasks           → index()
 *   GET    /tasks/create    → create()
 *   POST   /tasks           → store()
 *   GET    /tasks/{id}      → show()
 *   GET    /tasks/{id}/edit → edit()
 *   PUT    /tasks/{id}      → update()
 *   DELETE /tasks/{id}      → destroy()
 */
class TaskController extends Controller
{
    private Task $task;

    public function __construct()
    {
        parent::__construct();
        $this->task = new Task();
    }

    // -----------------------------------------------------------------------
    // Read
    // -----------------------------------------------------------------------

    /** Display a listing of all tasks, newest first. */
    public function index(): string
    {
        $tasks = $this->task->orderBy('created_at', 'DESC')->get();

        return $this->render('tasks.index', compact('tasks'));
    }

    /** Show a single task. */
    public function show(Request $request, int $id): string
    {
        $task = $this->task->findOrFail($id);

        return $this->render('tasks.show', compact('task'));
    }

    // -----------------------------------------------------------------------
    // Create
    // -----------------------------------------------------------------------

    /** Show the new-task form. */
    public function create(): string
    {
        return $this->render('tasks.create');
    }

    /** Persist a new task and redirect. */
    public function store(Request $request): never
    {
        $data = $this->validate($request, [
            'title' => 'required|min:3|max:255',
        ]);

        $this->task->create([
            'title'  => $data['title'],
            'status' => 'pending',
        ]);

        $this->redirectWith(route('tasks.index'), 'success', 'Task created successfully!');
    }

    // -----------------------------------------------------------------------
    // Update
    // -----------------------------------------------------------------------

    /** Show the edit form for an existing task. */
    public function edit(Request $request, int $id): string
    {
        $task = $this->task->findOrFail($id);

        return $this->render('tasks.edit', compact('task'));
    }

    /** Persist the edited task and redirect. */
    public function update(Request $request, int $id): never
    {
        $data = $this->validate($request, [
            'title'  => 'required|min:3|max:255',
            'status' => 'required',
        ]);

        $this->task->update($id, $data);

        $this->redirectWith(route('tasks.index'), 'success', 'Task updated successfully!');
    }

    // -----------------------------------------------------------------------
    // Delete
    // -----------------------------------------------------------------------

    /** Delete a task and redirect. */
    public function destroy(Request $request, int $id): never
    {
        $this->task->delete($id);

        $this->redirectWith(route('tasks.index'), 'success', 'Task deleted.');
    }
}
