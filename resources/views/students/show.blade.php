@extends('components.layouts.app')

@section('title', $student->name)

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <div class="mb-6">
            <h1 class="mb-1 text-2xl font-bold break-words text-gray-900">{{ $student->name }}</h1>
            <div class="text-sm text-gray-500">Student details</div>
        </div>

        <dl class="mb-0 grid grid-cols-1 gap-x-8 gap-y-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <x-detail-item label="Email">{{ $student->email }}</x-detail-item>
            <x-detail-item label="Phone">{{ $student->phone }}</x-detail-item>
            <x-detail-item label="Address">{{ $student->address }}</x-detail-item>
            <x-detail-item label="Date of birth">{{ $student->date_of_birth->format('d M Y') }}</x-detail-item>
            <x-detail-item label="Created">{{ $student->created_at }}</x-detail-item>
            <x-detail-item label="Updated">{{ $student->updated_at }}</x-detail-item>
        </dl>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <x-button :href="route('students.edit', $student)">Edit</x-button>
            <x-button :href="route('students.index')" variant="secondary">Back</x-button>
        </div>
    </div>
@endsection
