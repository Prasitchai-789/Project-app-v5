@props(['title', 'value', 'icon'])

<div class="flex items-center p-4 space-x-4 bg-white shadow rounded-2xl">
    <i class="{{ $icon }} text-2xl text-blue-600"></i>
    <div>
        <div class="text-sm text-gray-500">{{ $title }}</div>
        <div class="text-xl font-semibold">{{ $value }}</div>
    </div>
</div>
