<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Label;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Labels and categories of a team (P2-07, G15, F12, F16). The team binding is the visibility
 * scope, so non-members get 404 on every route. Everyone in the team can see the page; only
 * owners and admins change anything, and an archived team refuses it all (TeamPolicy::manageTags).
 */
class TeamTagController extends Controller
{
    public function index(Team $team): View
    {
        return view('dashboard.team-tags', [
            'team' => $team,
            'labels' => $team->labels()->orderBy('name')->get(),
            'categories' => $team->categories()->orderBy('name')->get(),
        ]);
    }

    public function storeLabel(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('manageTags', $team);

        $team->labels()->create($this->validated($request, $team, 'labels'));

        return $this->back($team, 'Label created.');
    }

    public function updateLabel(Request $request, Team $team, Label $label): RedirectResponse
    {
        abort_unless($label->team_id === $team->id, 404);
        $this->authorize('manageTags', $team);

        $label->update($this->validated($request, $team, 'labels', $label->id));

        return $this->back($team, 'Label updated.');
    }

    /**
     * The pivot rows go with the label (cascade); the tasks stay.
     */
    public function destroyLabel(Team $team, Label $label): RedirectResponse
    {
        abort_unless($label->team_id === $team->id, 404);
        $this->authorize('manageTags', $team);

        $label->delete();

        return $this->back($team, 'Label deleted.');
    }

    public function storeCategory(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('manageTags', $team);

        $team->categories()->create($this->validated($request, $team, 'categories'));

        return $this->back($team, 'Category created.');
    }

    public function updateCategory(Request $request, Team $team, Category $category): RedirectResponse
    {
        abort_unless($category->team_id === $team->id, 404);
        $this->authorize('manageTags', $team);

        $category->update($this->validated($request, $team, 'categories', $category->id));

        return $this->back($team, 'Category updated.');
    }

    /**
     * Tasks keep existing: their category_id is set to null by the foreign key.
     */
    public function destroyCategory(Team $team, Category $category): RedirectResponse
    {
        abort_unless($category->team_id === $team->id, 404);
        $this->authorize('manageTags', $team);

        $category->delete();

        return $this->back($team, 'Category deleted.');
    }

    /**
     * @return array{name: string, color: string}
     */
    private function validated(Request $request, Team $team, string $table, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique($table)->where('team_id', $team->id)->ignore($ignoreId)],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], ['color.regex' => 'Use a colour like #6366f1.']);
    }

    private function back(Team $team, string $status): RedirectResponse
    {
        return redirect()->route('teams.tags.index', $team)->with('status', $status);
    }
}
