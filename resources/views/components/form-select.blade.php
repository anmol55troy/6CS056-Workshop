@props(['name', 'label', 'options' => [], 'value' => '', 'placeholder' => '-- Select --'])

@php
    $fieldClasses = 'block w-full min-h-11 rounded-md border bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none';
    $borderClass = $errors->has($name) ? 'border-red-500' : 'border-gray-300';
@endphp

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        {{ $attributes->class([$fieldClasses, $borderClass]) }}>
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $option)
            <option value="{{ $option }}" @selected(old($name, $value) === $option)>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <div id="{{ $name }}-error" class="mt-1 text-sm text-red-600">{{ $message }}</div>
    @enderror
</div>
