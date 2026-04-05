<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskPageController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('id', 'desc')->get();
        return view('welcome', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'new',
        ]);
        return redirect('/');
    }

    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        $tasks = Task::orderBy('id', 'desc')->get();
        return view('welcome', compact('tasks', 'task'));
    }

    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ]);
        return redirect('/');
    }

    public function destroy(string $id)
    {
        $task = Task::find($id);
        if ($task) {
            $task->delete();
        }
        return redirect('/');
    }

    public function complete(string $id)
    {
        $task = Task::find($id);
        if ($task) {
            $task->update([
                'status' => 'done'
            ]);
        }

        return redirect('/');
    }
}

