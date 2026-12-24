<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait RedirectsToTask
{
    /**
     * The views a tasks-page form may ask to return to, besides the default list (G57). The
     * origin only picks the view and grants nothing.
     *
     * @return array{view?: string}
     */
    protected function originParameters(Request $request): array
    {
        $origin = $request->input('origin');

        return in_array($origin, ['board'], true) ? ['view' => $origin] : [];
    }

    /**
     * Back to the project workspace a dialog was submitted from (G49, G51), or to the given list.
     * The route binding is the visibility scope, so a project the user cannot see is never a
     * destination.
     *
     * @param  array<string, string>  $parameters  for the list route
     */
    protected function redirectToWorkspaceOr(string $route, Request $request, array $parameters = []): RedirectResponse
    {
        $from = $request->integer('from_project');
        $workspace = $from > 0 ? (new Project)->resolveRouteBinding($from) : null;

        return $workspace ? redirect()->route('dashboard.project-workspace', $workspace) : redirect()->route($route, $parameters);
    }

    /**
     * The page that lists the task, with its details dialog open. The caller has already
     * checked that the user can see it.
     */
    protected function redirectToTask(Task $task, User $user): RedirectResponse
    {
        $task->loadMissing(['assignees', 'project', 'labels', 'category']);

        $redirect = $task->project_id === null
            ? redirect()->route('dashboard.tasks')
            : redirect()->route('dashboard.project-workspace', $task->project_id);

        return $redirect->with('open_task', $task->id)->with('open_task_payload', $task->dialogPayload($user));
    }
}
