{{-- G59: the task dialog's Delete, for the task it shows. `openDelete()` is the page's own.
     G60: the size and weight of Edit beside it, over the component's small size. --}}
<x-ability-button ability="delete" :model="$task" icon="delete" class="!text-sm !font-normal hover:!bg-error/10 hover:!text-error" @click="openDelete()">
    <span class="max-md:sr-only">Delete</span>
</x-ability-button>
