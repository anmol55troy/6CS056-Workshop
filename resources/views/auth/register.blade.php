@extends('components.layouts.app')

@section('title', 'Register')

@section('content')
    <div class="flex items-center md:min-h-[65vh]">
        <x-form-panel title="Register" width="max-w-md">
            <form action="{{ route('register.submit') }}" method="POST">
                @csrf
                <div class="space-y-5">
                    <x-form-input name="name" label="Full name" />
                    <x-form-input name="email" label="Email" type="email" />
                    <x-form-input name="password" label="Password" type="password" />
                    <x-form-input name="password_confirmation" label="Confirm password" type="password" />
                </div>
                <x-button class="mt-6 w-full">Register</x-button>
            </form>

            <div class="mt-4 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="inline-block py-3 font-medium text-blue-600 no-underline hover:text-blue-800 hover:underline">Login</a>
            </div>
        </x-form-panel>
    </div>
@endsection
