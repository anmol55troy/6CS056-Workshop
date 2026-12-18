@csrf
<div class="space-y-5">
    <x-form-input name="name" label="Course name" :value="$course->name ?? ''" />
    <x-form-textarea name="description" label="Description" :value="$course->description ?? ''" />

    <div class="grid grid-cols-1 gap-x-4 gap-y-5 md:grid-cols-3">
        <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration ?? ''" />
        <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee ?? ''" />
        <x-form-select name="difficulty" label="Difficulty" :options="['Easy', 'Medium', 'Hard']" :value="$course->difficulty ?? ''" />
    </div>

    <label for="is_active" class="flex items-center gap-2 text-gray-700">
        <input type="checkbox" id="is_active" name="is_active" value="1" class="size-4 accent-blue-600"
            @checked(old('is_active', $course->is_active ?? true))>
        Currently offered (active)
    </label>
</div>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <x-button>Save</x-button>
    <x-button :href="route('courses.index')" variant="secondary">Cancel</x-button>
</div>
