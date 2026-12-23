<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\AuthorizesTargetFirst;
use App\Models\Event;
use App\Models\Project;
use App\Models\Team;
use App\Services\Display;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Validator;

/**
 * A calendar event (P2-13, G22). `scope` says where a new event belongs (`personal`,
 * `team:{id}` or `project:{id}`); it cannot change later. Who may write is decided by
 * EventPolicy, asked here before the fields (G47, G48) and again in the controller.
 */
class EventRequest extends FormRequest
{
    use AuthorizesTargetFirst;

    public function authorize(): Response|bool
    {
        $event = $this->route('event');

        if ($event instanceof Event) {
            return Gate::inspect('update', $event);
        }

        $scope = $this->input('scope');

        if (! is_string($scope) || preg_match('/^(team|project):(\d+)$/', $scope, $match) !== 1) {
            return true;
        }

        return $match[1] === 'team'
            ? $this->authorizeTarget(Team::class, $match[2], fn (Team $team): Response => Gate::inspect('create', [Event::class, $team]))
            : $this->authorizeTarget(Project::class, $match[2], fn (Project $project): Response => Gate::inspect('create', [Event::class, null, $project]));
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $timeRule = $this->boolean('all_day') ? 'nullable' : 'required';

        return [
            ...($this->isMethod('post') ? ['scope' => ['required', 'string', 'regex:/^(personal|team:\d+|project:\d+)$/']] : []),
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'all_day' => ['sometimes', 'boolean'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => [$timeRule, 'date_format:H:i'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'end_time' => [$timeRule, 'date_format:H:i'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isEmpty() && $this->endsAt()->lt($this->startsAt())) {
                $validator->errors()->add('end_time', 'The event cannot end before it starts.');
            }
        }];
    }

    /**
     * The columns to write. An all day event covers its first day to the end of its last.
     *
     * @return array{title: string, description: string|null, all_day: bool, start: Carbon, end: Carbon}
     */
    public function eventData(): array
    {
        return [
            'title' => $this->validated('title'),
            'description' => $this->validated('description'),
            'all_day' => $this->boolean('all_day'),
            'start' => $this->startsAt(),
            'end' => $this->endsAt(),
        ];
    }

    /**
     * A typed time is on the user's wall clock and stored as UTC (G29). An all day event is a
     * calendar date and is not moved.
     */
    private function startsAt(): Carbon
    {
        return $this->boolean('all_day')
            ? Carbon::createFromFormat('Y-m-d', $this->input('start_date'), 'UTC')->startOfDay()
            : Display::toUtc($this->input('start_date').' '.$this->input('start_time'));
    }

    private function endsAt(): Carbon
    {
        return $this->boolean('all_day')
            ? Carbon::createFromFormat('Y-m-d', $this->input('end_date'), 'UTC')->setTime(23, 59, 0)
            : Display::toUtc($this->input('end_date').' '.$this->input('end_time'));
    }
}
