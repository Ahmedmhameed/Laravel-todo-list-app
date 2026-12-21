{{-- Banner and the archive or restore button, for the top of a team or project page. --}}
@props(['model'])

@if ($model instanceof \App\Models\Team || $model instanceof \App\Models\Project)
    <div class="px-gutter pt-md space-y-md">
        <x-lifecycle.banner :model="$model" />
        <div class="flex justify-end gap-sm">
            <x-lifecycle.actions :model="$model" />
            <x-lifecycle.delete :model="$model" />
        </div>
    </div>
    <x-dialog.counted-delete :kind="$model instanceof \App\Models\Team ? 'team' : 'project'" />
@endif
