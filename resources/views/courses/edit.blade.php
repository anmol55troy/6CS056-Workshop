@extends('components.layouts.app')

@section('title', 'Edit Course')

@section('content')
    <x-form-panel title="Edit Course">
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @method('PUT')
            @include('courses._form')
        </form>
    </x-form-panel>
@endsection
