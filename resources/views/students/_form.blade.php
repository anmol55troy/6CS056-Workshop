@csrf
<div class="space-y-5">
    <x-form-input name="name" label="Full name" :value="$student->name ?? ''" />
    <x-form-input name="email" label="Email" type="email" :value="$student->email ?? ''" />
    <x-form-input name="phone" label="Phone" :value="$student->phone ?? ''" />
    <x-form-textarea name="address" label="Address" rows="2" :value="$student->address ?? ''" />
    <x-form-input name="date_of_birth" label="Date of birth" type="date"
        :value="isset($student) ? $student->date_of_birth->format('Y-m-d') : ''" />
</div>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <x-button>Save</x-button>
    <x-button :href="route('students.index')" variant="secondary">Cancel</x-button>
</div>
