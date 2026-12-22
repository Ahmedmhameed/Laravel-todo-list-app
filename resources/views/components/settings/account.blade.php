{{--
Delete account (P3-01, G31): a button, then what goes, then the current password. The counts
travel with the form, so a change in between is refused (Q23).
--}}
@props(['impact'])

<section class="glass-card rounded-2xl p-xl space-y-md" data-delete-account
    x-data="{ confirming: {{ $errors->getBag('deleteAccount')->any() ? 'true' : 'false' }} }">
    <h3 class="font-headline-sm text-headline-sm text-error">Delete account</h3>

    @foreach ($errors->getBag('deleteAccount')->all() as $message)
        <p role="alert" class="text-body-md text-error">{{ $message }}</p>
    @endforeach

    <button type="button" x-show="! confirming" @click="confirming = true" class="px-xl py-sm rounded-xl border border-error/40 text-error font-bold">Delete account</button>

    <form method="POST" action="{{ route('dashboard.account.destroy') }}" x-show="confirming" style="display: none;" class="max-w-xl space-y-md">
        @csrf
        @method('DELETE')
        <p class="text-body-md">{{ $impact->message() }}</p>
        <p class="text-body-md text-on-surface-variant">Tasks you created in team projects are handed to the team's owner.</p>

        @foreach (['tasks', 'subtasks'] as $key)
            <input type="hidden" name="independent[{{ $key }}]" value="{{ $impact->asConfirmation()['independent'][$key] }}" />
            @foreach ($impact->asConfirmation()['teams'] as $teamId => $counts)
                <input type="hidden" name="teams[{{ $teamId }}][{{ $key }}]" value="{{ $counts[$key] }}" />
            @endforeach
        @endforeach

        <label class="block text-label-md text-on-surface-variant space-y-xs">Current password
            <input type="password" name="current_password" required autocomplete="current-password"
                class="w-full bg-background border border-outline-variant/30 rounded-xl px-md py-sm text-body-md text-on-surface" />
        </label>
        <div class="flex gap-md">
            <button type="submit" class="px-xl py-sm rounded-xl bg-error text-on-error font-bold">Delete my account</button>
            <button type="button" @click="confirming = false" class="px-md py-sm text-on-surface-variant">Cancel</button>
        </div>
    </form>
</section>
