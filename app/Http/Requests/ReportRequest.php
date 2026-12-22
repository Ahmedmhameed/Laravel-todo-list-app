<?php

namespace App\Http\Requests;

use App\Services\Display;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

/**
 * The filter of a team report (P2-15, G25). The range defaults to the last 30 days, both ends
 * included, and covers at most 366 days.
 */
class ReportRequest extends FormRequest
{
    public const DEFAULT_DAYS = 30;

    public const MAX_DAYS = 366;

    public function authorize(): bool
    {
        return $this->user()->can('viewReports', $this->route('team'));
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'project_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // Counted as dates: a day with a clock change is not 24 hours long.
            $days = (int) Carbon::parse($this->from()->toDateString())->diffInDays($this->to()->toDateString()) + 1;

            if ($days < 1) {
                $validator->errors()->add('to', 'The range cannot end before it starts.');
            } elseif ($days > self::MAX_DAYS) {
                $validator->errors()->add('to', 'The range cannot be longer than '.self::MAX_DAYS.' days.');
            }
        }];
    }

    public function from(): Carbon
    {
        return $this->filled('from')
            ? Carbon::createFromFormat('Y-m-d', $this->input('from'), Display::timezone())->startOfDay()
            : $this->to()->subDays(self::DEFAULT_DAYS - 1);
    }

    public function to(): Carbon
    {
        return $this->filled('to') ? Carbon::createFromFormat('Y-m-d', $this->input('to'), Display::timezone())->startOfDay() : Display::today();
    }

    /**
     * A refused filter goes back to the unfiltered report, wherever the request came from.
     */
    protected function getRedirectUrl(): string
    {
        return route('teams.reports', $this->route('team'));
    }
}
