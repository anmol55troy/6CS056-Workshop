@props(['label'])

<div {{ $attributes }}>
    <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
    <dd class="mt-1 mb-0 font-medium break-words text-gray-900">{{ $slot }}</dd>
</div>
