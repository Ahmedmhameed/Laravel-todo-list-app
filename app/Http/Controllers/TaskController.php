<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $categories = Category::query()->all();
        $tasks = Task::query()->where('user_id', auth()->id())->get();
        return view('task.index', [
            'tasks' => $tasks,
            "categories" => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $categories = Category::query()->all();
        return view('task.create', [
            'task' => new Task(),
            "categories" => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'due_time' => 'required|date_format:H:i',
            'priority' => 'required|in:low,high,midium',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,in-progress,completed',
        ]);

        $dueDateTime = Carbon::parse(
            $request->due_date . ' ' . $request->due_time
        );
        $request->merge(["due_date" => $dueDateTime, "user_id" => auth()->id()]);

        Task::create($request->except("due_time"));
        // PRG: POST Redirect GET
        return redirect()->route('task.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $task = Task::findOrFail($id);
        $this->authorize('view', $task);

        return view('task.show', [
            'category' => $task,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $task = Task::findOrFail($id);
        $this->authorize('update', $task);

        return view('task.edit', [
            'category' => $task,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'due_time' => 'required|date_format:H:i',
            'priority' => 'required|in:low,high,midium',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,in-progress,completed',
        ]);

        $task = Task::findOrFail($id);

        $dueDateTime = Carbon::parse(
            $request->due_date . ' ' . $request->due_time
        );
        $request->merge(["due_date" => $dueDateTime]);

        $task->update($request->except([
            '_method',
            '_token',
            'due_time',
        ]));

        // PRG: POST Redirect GET
        return redirect()->route('task.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        Task::destroy($id);

        // PRG: POST Redirect GET
        return redirect()->route('task.index');
    }
}
