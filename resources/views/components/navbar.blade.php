@php
    $linkClasses = 'block w-full cursor-pointer rounded-md px-3 py-2 text-left no-underline hover:bg-gray-700 hover:text-white focus-visible:outline-2 focus-visible:outline-white md:w-auto';
    $inactiveClasses = 'text-gray-300';
    $activeClasses = 'bg-gray-700 font-semibold text-white';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-6 py-3 md:flex-row md:flex-wrap md:items-center md:justify-between md:px-8 lg:px-10">
        <a class="inline-block py-2 text-xl font-bold text-white no-underline" href="{{ route('students.index') }}">Training Institute</a>

        @auth
            <div class="flex flex-col gap-1 md:flex-row md:items-center">
                <a @class([$linkClasses, $activeClasses => request()->routeIs('courses.*'), $inactiveClasses => ! request()->routeIs('courses.*')])
                    @if (request()->routeIs('courses.*')) aria-current="page" @endif
                    href="{{ route('courses.index') }}">Courses</a>
                <a @class([$linkClasses, $activeClasses => request()->routeIs('students.*'), $inactiveClasses => ! request()->routeIs('students.*')])
                    @if (request()->routeIs('students.*')) aria-current="page" @endif
                    href="{{ route('students.index') }}">Students</a>
            </div>
            <div class="flex min-w-0 flex-col gap-1 md:ml-auto md:flex-row md:items-center">
                <span class="max-w-full truncate px-3 py-2 text-gray-400 md:max-w-48">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="{{ $linkClasses }} {{ $inactiveClasses }}">Log Out</button>
                </form>
            </div>
        @endauth

        @guest
            <div class="flex flex-col gap-1 md:ml-auto md:flex-row md:items-center">
                <a @class([$linkClasses, $activeClasses => request()->routeIs('register'), $inactiveClasses => ! request()->routeIs('register')])
                    @if (request()->routeIs('register')) aria-current="page" @endif
                    href="{{ route('register') }}">Register</a>
                <a @class([$linkClasses, $activeClasses => request()->routeIs('login'), $inactiveClasses => ! request()->routeIs('login')])
                    @if (request()->routeIs('login')) aria-current="page" @endif
                    href="{{ route('login') }}">Login</a>
            </div>
        @endguest
    </div>
</nav>
