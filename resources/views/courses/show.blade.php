@extends('components.layouts.app')

@section('title', $course->name)

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <div class="mb-6">
            <h1 class="mb-1 text-2xl font-bold break-words text-gray-900">{{ $course->name }}</h1>
            <div class="text-sm text-gray-500">Course details</div>
        </div>

        <dl class="mb-0 grid grid-cols-1 gap-x-8 gap-y-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <x-detail-item label="Description" class="md:col-span-2">{{ $course->description }}</x-detail-item>
            <x-detail-item label="Duration">{{ $course->duration }} weeks</x-detail-item>
            <x-detail-item label="Fee">{{ number_format($course->fee, 2) }}</x-detail-item>
            <x-detail-item label="Difficulty">{{ $course->difficulty }}</x-detail-item>
            <x-detail-item label="Status">
                <span class="inline-block rounded-full px-2 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                </span>
            </x-detail-item>
            <x-detail-item label="Created">{{ $course->created_at }}</x-detail-item>
            <x-detail-item label="Updated">{{ $course->updated_at }}</x-detail-item>
        </dl>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <x-button :href="route('courses.edit', $course)">Edit</x-button>
            <x-button :href="route('courses.index')" variant="secondary">Back</x-button>
        </div>
    </div>
@endsection
