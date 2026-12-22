<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

/**
 * The one way to filter by text a user typed (P3-04). `%` and `_` are matched literally, and the
 * match ignores case on SQLite and PostgreSQL alike.
 */
class LikeSearch
{
    private const ESCAPE = '!';

    /**
     * Narrow the query to rows where any of the columns contains the term. The condition is
     * grouped, so it never widens the scope already on the query. The database lowers both
     * sides, so they are folded the same way (SQLite folds ASCII only).
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $columns  column names of the model, never user input
     * @return Builder<TModel>
     */
    public static function apply(Builder $query, array $columns, string $term): Builder
    {
        $pattern = '%'.str_replace(
            [self::ESCAPE, '%', '_'],
            [self::ESCAPE.self::ESCAPE, self::ESCAPE.'%', self::ESCAPE.'_'],
            $term,
        ).'%';

        $model = $query->getModel();

        return $query->where(function (Builder $either) use ($model, $columns, $pattern): void {
            foreach ($columns as $column) {
                $either->orWhereRaw('lower('.$model->qualifyColumn($column).") like lower(?) escape '".self::ESCAPE."'", [$pattern]);
            }
        });
    }
}
