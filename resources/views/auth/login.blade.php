@extends('components.layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex items-center md:min-h-[65vh]">
        <x-form-panel title="Login" width="max-w-md">
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf
                <div class="space-y-5">
                    <x-form-input name="email" label="Email" type="email" />
                    <x-form-input name="password" label="Password" type="password" />
                </div>
                <label for="remember" class="mt-5 flex items-center gap-2 text-gray-700">
                    <input type="checkbox" id="remember" name="remember" class="size-4 accent-blue-600">
                    Remember me
                </label>
                <x-button class="mt-6 w-full">Login</x-button>
            </form>

            <div class="mt-4 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="inline-block py-3 font-medium text-blue-600 no-underline hover:text-blue-800 hover:underline">Create an account</a>
            </div>
        </x-form-panel>
    </div>
@endsection
