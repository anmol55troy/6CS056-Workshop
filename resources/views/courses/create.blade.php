@extends('components.layouts.app')

@section('title', 'Add Course')

@section('content')
    <x-form-panel title="Add Course">
        <form action="{{ route('courses.store') }}" method="POST">
            @include('courses._form')
        </form>
    </x-form-panel>
@endsection
