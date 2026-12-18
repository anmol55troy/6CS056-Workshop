@props(['variant' => 'primary', 'size' => 'md', 'href' => null])

@php
    $baseClasses = 'inline-flex items-center justify-center rounded-md border font-medium whitespace-nowrap no-underline cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:pointer-events-none disabled:opacity-50';

    $sizeClasses = [
        'md' => 'min-h-11 px-4 py-2',
        'sm' => 'min-h-9 px-3 py-1 text-sm',
    ][$size];

    $variantClasses = [
        'primary' => 'border-transparent bg-blue-600 text-white hover:bg-blue-700',
        'secondary' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-100',
        'danger' => 'border-transparent bg-red-600 text-white hover:bg-red-700',
        'link' => 'border-transparent text-blue-600 hover:text-blue-800 hover:underline',
    ][$variant];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class([$baseClasses, $sizeClasses, $variantClasses]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class([$baseClasses, $sizeClasses, $variantClasses]) }}>{{ $slot }}</button>
@endif
