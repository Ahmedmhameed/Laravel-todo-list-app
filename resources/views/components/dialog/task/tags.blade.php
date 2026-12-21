@props(['mode' => 'create', 'categories' => collect(), 'labels' => collect(), 'projects' => collect()])
{{--
Category (one) and labels (many) of a task (P2-07, G15). Only the categories and labels of the
task's own team are offered, following the project select. The server checks it again, so this
only narrows the choices. `edit` reads the open task from `editTask`; `create` follows the form's
project select.
--}}
<div class="md:col-span-2 grid grid-cols-1 gap-6 md:grid-cols-2" data-task-tags="{{ $mode }}"
    x-data="{
        categories: @js($categories->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'team_id' => $c->team_id])->values()),
        labels: @js($labels->map(fn ($l) => ['id' => $l->id, 'name' => $l->name, 'color' => $l->color, 'team_id' => $l->team_id])->values()),
        teams: @js($projects->mapWithKeys(fn ($p) => [$p->id => $p->team_id])),
        pid: '', category: '', picked: [],
        get teamId() { return this.teams[this.pid] ?? null; },
        get teamCategories() { return this.categories.filter((c) => c.team_id === this.teamId); },
        get teamLabels() { return this.labels.filter((l) => l.team_id === this.teamId); },
    }"
    @if ($mode === 'edit')
        x-effect="pid = String(editTask.project_id ?? ''); category = String(editTask.category_id ?? ''); picked = (editTask.label_ids ?? []).map(String);"
    @else
        x-init="const select = $el.closest('form').querySelector('[name=project_id]'); pid = select ? select.value : ''; select && select.addEventListener('change', () => { pid = select.value; category = ''; picked = []; });"
    @endif>
    <div class="flex flex-col gap-2">
        <label class="text-label-md text-on-surface-variant" for="task-category-{{ $mode }}">Category</label>
        <select id="task-category-{{ $mode }}" name="category_id" x-model="category" :disabled="teamId === null"
            class="h-10 rounded-lg bg-surface-container-low border border-outline-variant/30 px-2 text-body-md text-on-surface">
            <option value="">None</option>
            <template x-for="option in teamCategories" :key="option.id">
                <option :value="String(option.id)" x-text="option.name" :selected="String(option.id) === category"></option>
            </template>
        </select>
    </div>

    <fieldset class="flex flex-col gap-2">
        <legend class="text-label-md text-on-surface-variant">Labels</legend>
        <input type="hidden" name="label_ids[]" value="" />
        <p class="text-sm text-on-surface-variant" x-show="teamId === null">Independent tasks have no team labels or categories.</p>
        <p class="text-sm text-on-surface-variant" x-show="teamId !== null && teamLabels.length === 0">This team has no labels yet.</p>
        <div class="flex flex-wrap gap-2">
            <template x-for="option in teamLabels" :key="option.id">
                <label class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-xs text-on-surface cursor-pointer"
                    :style="`border: 1px solid ${option.color}`">
                    <input type="checkbox" name="label_ids[]" :value="String(option.id)" x-model="picked" />
                    <span x-text="option.name"></span>
                </label>
            </template>
        </div>
    </fieldset>
</div>
