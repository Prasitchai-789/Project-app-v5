@props(['title', 'value', 'icon'])

<div class="flex items-center px-4 py-1 space-x-6 bg-white rounded-lg shadow font-anuphan">
    <i class="{{ $icon }} text-2xl text-blue-600"></i>
    <div>
        <div class="text-lg text-gray-500">{{ $title }}</div>
        <div class="text-xl font-semibold">{{ $value }}</div>
    </div>
</div>
