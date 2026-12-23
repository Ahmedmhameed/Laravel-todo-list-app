<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonInterface;
use DateTimeInterface;
use DateTimeZone;
use Illuminate\Support\Carbon;

/**
 * How the signed-in user sees and types times (P3-02, G29), and which theme they chose. The
 * database keeps UTC; this is the only place a moment is moved into a timezone or back. A guest
 * and a user who never chose get UTC and the system theme.
 */
class Display
{
    public const THEMES = ['light', 'dark', 'system'];

    /**
     * The one way a date and a time are written in the app (G52).
     */
    public const DATE = 'M j, Y';

    public const TIME = 'M j, Y H:i';

    public static function timezone(?User $user = null): string
    {
        $zone = ($user ?? auth()->user())?->settings?->timezone;

        return $zone !== null && in_array($zone, DateTimeZone::listIdentifiers(), true) ? $zone : 'UTC';
    }

    /**
     * The first letters of the first two words of a name, in upper case (G49).
     */
    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return mb_strtoupper(implode('', array_map(fn (string $word): string => mb_substr($word, 0, 1), array_slice($words, 0, 2))));
    }

    /**
     * The id of a form field (G55). Forms on one page repeat field names, so the id carries the
     * form's name too, or a label would lead to the other form's field.
     */
    public static function fieldId(?string $form, ?string $name): string
    {
        return ltrim($form.'-'.rtrim((string) $name, '[]'), '-');
    }

    public static function theme(): string
    {
        $theme = auth()->user()?->settings?->theme;

        return in_array($theme, self::THEMES, true) ? $theme : 'system';
    }

    /**
     * A stored moment as the user's wall clock.
     *
     * @return ($moment is null ? null : Carbon)
     */
    public static function local(?CarbonInterface $moment, ?string $timezone = null): ?Carbon
    {
        return $moment === null ? null : Carbon::instance($moment)->setTimezone($timezone ?? self::timezone());
    }

    public static function format(?CarbonInterface $moment, string $format, ?string $timezone = null): ?string
    {
        return self::local($moment, $timezone)?->format($format);
    }

    /**
     * A calendar date, such as a due date (G30), written out. It is never converted. Pass a stored
     * moment through `local()` first.
     */
    public static function date(?DateTimeInterface $date): ?string
    {
        return $date?->format(self::DATE);
    }

    /**
     * A stored moment with its time, on the user's wall clock.
     */
    public static function time(?CarbonInterface $moment, ?string $timezone = null): ?string
    {
        return self::local($moment, $timezone)?->format(self::TIME);
    }

    /**
     * The start of the user's today. Convert with `utc()` before putting it in a query.
     */
    public static function today(): Carbon
    {
        return Carbon::now(self::timezone())->startOfDay();
    }

    /**
     * What the user typed, read on their wall clock, as the UTC moment to store.
     */
    public static function toUtc(string $typed): Carbon
    {
        return Carbon::parse($typed, self::timezone())->utc();
    }

    /**
     * Turns the date fields of a form into what is stored. A date field shows only the day, so
     * sending back the day that was shown keeps the stored moment: someone in another timezone
     * can save a task without moving its due date.
     *
     * @param  array<string, mixed>  $data
     * @param  list<string>  $fields
     * @return array<string, mixed>
     */
    public static function datesFromInput(array $data, array $fields, ?object $current = null): array
    {
        foreach ($fields as $field) {
            if (blank($data[$field] ?? null)) {
                continue;
            }

            $stored = $current?->{$field};
            $data[$field] = $stored !== null && self::format($stored, 'Y-m-d') === $data[$field] ? $stored : self::toUtc($data[$field]);
        }

        return $data;
    }
}
