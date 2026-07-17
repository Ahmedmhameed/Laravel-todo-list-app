{{--
Team Remove Member Dialog
=========================
- Consistent destructive action pattern with all other delete dialogs
- Uses shared ui-button component
--}}

<div x-show="removeMemberOpen" x-cloak style="display: none;"
  class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
  @click.self="removeMemberOpen = false" @keydown.escape.window="removeMemberOpen = false">

  <div
    class="relative w-full max-w-md max-h-[90vh] bg-background border border-outline/10 rounded-xl shadow-2xl flex flex-col overflow-hidden"
    x-show="removeMemberOpen" x-transition:enter="transition-all duration-200 ease-out"
    x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition-all duration-150 ease-in" x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-[0.98]">

    <div class="h-1 bg-gradient-to-r from-error to-error-container shrink-0"></div>

    <form method="POST" :action="`{{ url('teams') }}/` + deleteTeam.id + '/members/' + removeMemberId"
      class="flex flex-col">
      @csrf
      @method('DELETE')

      <div class="p-6 space-y-6">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-error/10 flex items-center justify-center text-error shrink-0">
            <span class="material-symbols-outlined text-[28px]">person_remove</span>
          </div>
          <div>
            <h2 class="text-xl font-semibold text-on-surface">Remove member from team?</h2>
            <p class="text-sm text-on-surface-variant mt-0.5">This will immediately revoke their access.</p>
          </div>
        </div>

        <div class="space-y-1">
          <p class="text-sm text-on-surface leading-relaxed">
            Are you sure you want to remove <span class="font-semibold text-on-surface"
              x-text="removeMemberName"></span>?
          </p>
          <p class="text-xs text-error/80 bg-error/5 rounded-lg p-3 border border-error/10 leading-relaxed">
            This action will immediately revoke their access to all projects, tasks, and team resources. This cannot be
            undone by the user themselves.
          </p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline/10 bg-background">
        <x-ui.button variant="secondary" @click="removeMemberOpen = false">Cancel</x-ui.button>
        <x-ui.button variant="danger" type="submit">Remove</x-ui.button>
      </div>
    </form>
  </div>
</div>