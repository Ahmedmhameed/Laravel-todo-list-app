{{-- G59: the task dialog's Delete, for the task it shows. `openDelete()` is the page's own. --}}
<x-ability-button ability="delete" :model="$task" icon="delete" class="hover:!bg-error/10 hover:!text-error" @click="openDelete()">
    <span class="max-md:sr-only">Delete</span>
</x-ability-button>
