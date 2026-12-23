<?php

namespace App\Http\Requests\Concerns;

use App\Models\Project;
use App\Models\Team;
use Closure;
use Illuminate\Auth\Access\Response;

/**
 * G48: a create form names its team or project in a field, so that field is read first and the
 * right is checked in `authorize()`, before anything is validated.
 */
trait AuthorizesTargetFirst
{
    /**
     * A target the user cannot see, or that does not exist, is 404. A form that names none is
     * left to the rules.
     *
     * @param  class-string<Team|Project>  $model
     * @param  Closure(Team|Project): Response  $check
     */
    protected function authorizeTarget(string $model, mixed $id, Closure $check): Response|bool
    {
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return true;
        }

        // The route binding is the visibility scope, the same as for a team or project in the URL.
        $target = (new $model)->resolveRouteBinding($id);

        abort_unless($target instanceof Team || $target instanceof Project, 404);

        return $check($target);
    }
}
