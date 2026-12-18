@extends('components.layouts.app')

@section('title', 'Edit Student')

@section('content')
    <x-form-panel title="Edit Student">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @method('PUT')
            @include('students._form')
        </form>
    </x-form-panel>
@endsection
