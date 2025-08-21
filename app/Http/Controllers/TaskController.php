<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Inertia\Inertia;

class TaskController extends Controller
{
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Task::create($validated);

        return redirect()->back()->with('success', 'Task Created Successfully!');
    }

    /**
     * Display a listing of the resource.
     */
    public function show()
    {
        $tasks = Task::where('status', 'pending')->latest()->get();
        $finished = Task::where('status', 'finished')->latest()->get();
        $totalPendingTask = $tasks->count();
        $totalFinishedTask = $finished->count();

        return Inertia::render('Index', [
            'tasks' => $tasks,
            'finished' => $finished,
            'totalPendingTask' => $totalPendingTask,
            'totalFinishedTask' => $totalFinishedTask
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    // Finish the task
    public function finish(Task $task) {
        $task->update([
            'status' => 'finished'
        ]);

        return redirect()->back()->with('success', 'Task finished successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully!');
    }
}
