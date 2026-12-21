<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrashController extends Controller
{
    public function __construct(
        private readonly TaskService $tasks
    ) {}

    /**
     * Soft-deleted tasks the user can see, each with a restore control that follows
     * TaskPolicy::restore (Q20, Q27).
     */
    public function index(Request $request): View
    {
        $trashed = $this->tasks->trashedForUser($request->user())
            ->with(['project.team'])
            ->paginate(20);

        return view('dashboard.trash', [
            'tasks' => $trashed,
            'restoredSubtasks' => $this->tasks->cascadedSubtaskCounts($trashed->getCollection()),
        ]);
    }
}
