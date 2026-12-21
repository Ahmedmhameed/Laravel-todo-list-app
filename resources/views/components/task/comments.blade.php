@props(['task'])
{{--
Comments of one task (P2-05, G13), rendered as a fragment that the details dialog loads. Every
action is an ability button: post and reply follow TaskPolicy::comment, edit and delete follow
TaskCommentPolicy, so a denied action shows its reason. Replies are one level deep, so a reply
has no reply button. A deleted author shows as "deleted user" (G9).
--}}
@php
    $comments = $task->comments()->whereNull('parent_id')->with(['user', 'replies.user'])->oldest()->get();
    $postUrl = route('tasks.comments.store', $task);
@endphp

<div data-comments-of="{{ $task->id }}" class="space-y-md">
    @forelse ($comments as $comment)
        <div class="space-y-sm" data-comment="{{ $comment->id }}">
            @include('tasks.partials.comment', ['comment' => $comment, 'task' => $task, 'isReply' => false])

            @foreach ($comment->replies->sortBy('created_at') as $reply)
                <div class="ml-lg border-l border-outline-variant/30 pl-md" data-comment="{{ $reply->id }}" data-reply-of="{{ $comment->id }}">
                    @include('tasks.partials.comment', ['comment' => $reply, 'task' => $task, 'isReply' => true])
                </div>
            @endforeach

            <form method="POST" action="{{ $postUrl }}" id="reply-form-{{ $comment->id }}" class="ml-lg hidden space-y-xs">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $comment->id }}" />
                <textarea name="comment" rows="2" required maxlength="5000" aria-label="Your reply"
                    class="w-full rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface"></textarea>
                <x-ability-button ability="comment" :model="$task" type="submit" icon="send" variant="secondary" :targetOverride="'send-reply:'.$comment->id">Send reply</x-ability-button>
            </form>
        </div>
    @empty
        <p class="text-sm text-on-surface-variant" data-no-comments>No comments yet.</p>
    @endforelse

    <form method="POST" action="{{ $postUrl }}" class="space-y-xs" data-comment-form>
        @csrf
        <textarea name="comment" rows="3" required maxlength="5000" placeholder="Write a comment" aria-label="Write a comment"
            class="w-full rounded-lg border border-outline/20 bg-surface-container px-2 py-1 text-sm text-on-surface"></textarea>
        <x-ability-button ability="comment" :model="$task" type="submit" icon="send" variant="primary">Post comment</x-ability-button>
    </form>
</div>
