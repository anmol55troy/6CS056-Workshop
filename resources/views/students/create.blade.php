@extends('components.layouts.app')

@section('title', 'Add Student')

@section('content')
    <x-form-panel title="Add Student">
        <form action="{{ route('students.store') }}" method="POST">
            @include('students._form')
        </form>
    </x-form-panel>
@endsection
