@props(['title', 'width' => 'max-w-2xl'])

<div class="mx-auto w-full {{ $width }} rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 lg:p-8">
    <h1 class="mb-6 text-2xl font-bold text-gray-900">{{ $title }}</h1>

    {{ $slot }}
</div>
