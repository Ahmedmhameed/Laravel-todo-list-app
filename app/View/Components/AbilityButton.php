<?php

namespace App\View\Components;

use App\Enums\DenialReason;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\Component;

/**
 * A control for a policy ability (Q26). It is always rendered: enabled when the policy
 * allows it, otherwise the same control disabled, with the policy's own denial message as
 * a visible reason that the control points to through aria-describedby. The reason is
 * never written in the view: it is the message of the policy result (see DenialReason).
 *
 * `$model` is the record the ability applies to, a class name for abilities without a
 * record (`create`), or a list of records meaning "allowed if it is allowed for any of them".
 * `$reasonHref` (an element id such as `#archive-team-5`) turns the reason into a link that
 * moves focus to the control that removes the reason. `$targetOverride` replaces the default
 * `data-target` (for several controls with one ability on the same record, such as one per member).
 */
class AbilityButton extends Component
{
    public readonly Response $response;

    public readonly string $reasonId;

    public readonly string $target;

    /**
     * @param  Model|class-string|iterable<int, Model>|null  $model
     * @param  array<int, mixed>  $arguments  extra policy arguments
     */
    public function __construct(
        public string $ability,
        public mixed $model = null,
        public array $arguments = [],
        public string $variant = 'ghost',
        public string $size = 'sm',
        public ?string $icon = null,
        public ?string $href = null,
        public string $type = 'button',
        public string $wrapperClass = '',
        public bool $iconOnly = false,
        public ?string $reasonHref = null,
        ?string $targetOverride = null,
    ) {
        $this->response = $this->decide();
        $this->reasonId = 'ability-reason-'.Str::lower(Str::random(10));
        $this->target = $targetOverride ?? $this->describeTarget();
    }

    public function allowed(): bool
    {
        return $this->response->allowed();
    }

    public function reason(): ?string
    {
        return $this->allowed() ? null : ($this->response->message() ?: DenialReason::NeedsManager->message());
    }

    public function render(): View
    {
        return view('components.ability-button');
    }

    private function decide(): Response
    {
        $gate = Gate::forUser(Auth::user());

        if (! is_iterable($this->model)) {
            return $gate->inspect($this->ability, $this->gateArguments($this->model));
        }

        $models = Collection::make($this->model)->values();

        if ($models->isEmpty()) {
            return DenialReason::NoTeam->deny();
        }

        $responses = $models->map(fn (mixed $model): Response => $gate->inspect($this->ability, $this->gateArguments($model)));

        return $responses->first(fn (Response $response): bool => $response->allowed()) ?? $responses->first();
    }

    /**
     * @return array<int, mixed>|mixed
     */
    private function gateArguments(mixed $model): mixed
    {
        $arguments = $model === null ? $this->arguments : [$model, ...$this->arguments];

        return $arguments === [] ? [] : $arguments;
    }

    private function describeTarget(): string
    {
        return match (true) {
            is_iterable($this->model) => 'any',
            $this->model instanceof Model => Str::lower(class_basename($this->model)).':'.$this->model->getKey(),
            is_string($this->model) => Str::lower(class_basename($this->model)),
            default => '',
        };
    }
}
