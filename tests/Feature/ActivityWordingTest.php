<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * G54: an activity entry names what was edited in plain words. The stored rows keep the column
 * names.
 */
beforeEach(function () {
    [$this->project, $this->user] = projectWithMember('owner');
    $this->task = projectTask($this->project, $this->user);
    // The factory may already hold the values the tests write, and then nothing is logged.
    $this->task->update(['due_date' => null, 'estimated_hours' => null]);
    $this->actingAs($this->user);
});

it('says "due date" for a due date change', function () {
    $this->put(route('tasks.update', $this->task), ['due_date' => '2027-01-15'])->assertSessionHasNoErrors();

    $this->get(route('dashboard.activity'))->assertOk()->assertSee('(due date)')->assertDontSee('due_date');
});

it('has words for every column the log can store', function (string $table) {
    foreach (Schema::getColumnListing($table) as $column) {
        // A task edit is stored without the _id, _percentage and _at endings.
        foreach (array_unique([$column, str_replace(['_id', '_percentage', '_at'], '', $column)]) as $stored) {
            expect(ActivityLog::FIELD_LABELS)->toHaveKey($stored);
            expect(ActivityLog::FIELD_LABELS[$stored])->not->toContain('_');
        }
    }
})->with(['tasks', 'projects', 'teams']);

it('leaves the stored values as they were', function () {
    $this->put(route('tasks.update', $this->task), ['due_date' => '2027-01-15', 'estimated_hours' => 3]);
    $entry = ActivityLog::query()->where('action', 'task.updated')->sole();
    $stored = DB::table('activity_logs')->where('id', $entry->id)->value('properties');

    $this->get(route('dashboard.activity'))->assertSee('due date')->assertSee('estimated hours');

    expect(DB::table('activity_logs')->where('id', $entry->id)->value('properties'))->toBe($stored)
        ->and($entry->fresh()->properties['fields'])->toEqualCanonicalizing(['due_date', 'estimated_hours']);
});
