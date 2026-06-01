<x-layout :title="$title ?? 'Create Task'">
    <form action="{{ $action ?? route("dashboard.task.store") }}" class="space-y-stack-lg" method="POST">
        @csrf
        @method($method ?? 'POST')

        <!-- Task Title -->
        <div>
            <label
                class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm uppercase tracking-wider"
                for="task-title">Task Title</label>
            <input value="{{ old('title', $task->title ?? '') }}" name="title" class=" w-full bg-transparent border-b-2 border-outline-variant focus:border-primary-container py-3
                font-headline-md text-headline-md outline-none transition-all placeholder:text-outline" id="task-title"
                placeholder="What needs to be done?" type="text" />
        </div>
        <!-- Description -->
        <div>
            <label class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm"
                for="description">Description</label>
            <textarea value="{{ old('description', $task->description ?? '') }}"
                class="w-full rounded-lg border border-outline-variant focus:border-primary-container focus:ring-1 focus:ring-primary-container p-3 font-body-md text-body-md bg-white transition-all outline-none resize-none"
                id="description" name="description" placeholder="Add some details or notes..." rows="3"></textarea>
        </div>
        <!-- Grid for Date, Time, and Priority -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
            <!-- Due Date -->
            <div class="relative">
                <label class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm" for="due-date">Due
                    Date</label>
                <div class="relative group">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary-container">event</span>
                    <input value="{{ old('due-date', $task->due_date->format('Y-m-d') ?? '') }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary-container focus:ring-1 focus:ring-primary-container font-body-md text-body-md bg-white outline-none transition-all"
                        id="due-date" type="date" name="due-date" />
                </div>
            </div>
            <!-- Due Time -->
            <div class="relative">
                <label class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm"
                    for="due-time">Time</label>
                <div class="relative group">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary-container">schedule</span>
                    <input value="{{ old('due-date', $task->due_date->format('H:i') ?? '') }}"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary-container focus:ring-1 focus:ring-primary-container font-body-md text-body-md bg-white outline-none transition-all"
                        id="due-time" type="time" />
                </div>
            </div>
        </div>
        <!-- Priority & Category -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-lg">
            <!-- Priority -->
            <div>
                <label class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm">Priority</label>
                <div class="flex p-1 bg-surface-container rounded-lg gap-1">
                    <button
                        class="flex-1 py-1.5 rounded-md text-label-md font-label-md transition-all bg-white text-secondary shadow-sm"
                        id="btn-low" onclick="setPriority('low')" type="button">
                        Low
                    </button>
                    <button
                        class="flex-1 py-1.5 rounded-md text-label-md font-label-md transition-all text-on-surface-variant hover:bg-surface-container-high"
                        id="btn-medium" onclick="setPriority('medium')" type="button">
                        Medium
                    </button>
                    <button
                        class="flex-1 py-1.5 rounded-md text-label-md font-label-md transition-all text-on-surface-variant hover:bg-surface-container-high"
                        id="btn-high" onclick="setPriority('high')" type="button">
                        High
                    </button>
                </div>
            </div>
            <!-- Category Selection -->
            <div>
                <label class="font-label-md text-label-md text-on-surface-variant block mb-stack-sm"
                    for="category">Category</label>
                <select
                    class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary-container focus:ring-1 focus:ring-primary-container font-body-md text-body-md bg-white outline-none transition-all appearance-none cursor-pointer"
                    id="category">
                    <option value="work">💼 Work</option>
                    <option value="personal">
                        🏠 Personal
                    </option>
                    <option value="health">🧘 Health</option>
                    <option value="finance">💳 Finance</option>
                    <option value="other">✨ Other</option>
                </select>
            </div>
        </div>
        <!-- Actions -->
        <div class="pt-stack-md flex flex-col sm:flex-row items-center justify-end gap-stack-md">
            <button
                class="w-full sm:w-auto px-6 py-2.5 font-label-md text-label-md text-primary-container hover:bg-surface-container transition-colors rounded-lg"
                type="button">
                Cancel
            </button>
            <button
                class="w-full sm:w-auto px-8 py-3 bg-primary-container text-on-primary-container hover:bg-primary transition-all rounded-lg font-headline-md text-headline-md active:scale-95 flex items-center justify-center gap-2"
                type="submit">
                <span class="material-symbols-outlined" data-icon="add_task">add_task</span>
                Create Task
            </button>
        </div>
    </form>
</x-layout>