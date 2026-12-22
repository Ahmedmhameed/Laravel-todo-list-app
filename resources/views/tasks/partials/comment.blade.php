{{-- One comment: author, time, "edited" mark, text and the ability buttons (P2-05, G13). --}}
<div class="space-y-xs">
    <div class="flex flex-wrap items-center gap-sm text-xs text-on-surface-variant">
        <span class="font-medium text-on-surface">{{ $comment->authorName() }}</span>
        <span>{{ \App\Services\Display::format($comment->created_at, 'M j, Y H:i') }}</span>
        @if ($comment->edited_at)
            <span data-comment-edited>edited {{ \App\Services\Display::format($comment->edited_at, 'M j, Y H:i') }}</span>
        @endif
    </div>
    <p class="whitespace-pre-line text-sm text-on-surface">{{ $comment->comment }}</p>

    <div class="flex flex-wrap items-start gap-xs">
        @unless ($isReply)
            <x-ability-button ability="comment" :model="$task" :targetOverride="'comment:'.$comment->id" icon="reply" variant="ghost"
                onclick="document.getElementById('reply-form-{{ $comment->id }}').classList.toggle('hidden')">Reply</x-ability-button>
        @endunless
        <x-ability-button ability="update" :model="$comment" icon="edit" variant="ghost"
            onclick="document.getElementById('comment-edit-{{ $comment->id }}').classList.toggle('hidden')">Edit</x-ability-button>
        <form method="POST" action="{{ route('tasks.comments.destroy', [$task, $comment]) }}">
            @csrf
            @method('DELETE')
            <x-ability-button ability="delete" :model="$comment" type="submit" icon="delete" variant="ghost">Delete</x-ability-button>
        </form>
    </div>

    <form method="POST" action="{{ route('tasks.comments.update', [$task, $comment]) }}" id="comment-edit-{{ $comment->id }}" class="hidden space-y-xs">
        @csrf
        @method('PATCH')
        <textarea name="comment" rows="2" required maxlength="5000" aria-label="Edit comment"
            class="w-full rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface">{{ $comment->comment }}</textarea>
        <x-ui.button type="submit" variant="secondary" size="sm">Save</x-ui.button>
    </form>
</div>
