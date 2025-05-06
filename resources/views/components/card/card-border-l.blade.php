@props(['title', 'value', 'icon', 'bgColor' => 'bg-white', 'borderColor' => 'border-blue-500' ,'unit' => '' ,'color' => 'default', 'detail' =>'' , ])

<div class="p-4 bg-white border-l-4 {{ $borderColor }} rounded-lg shadow-md">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-medium text-gray-700 font-anuphan">{{ $title }}</h3>
        <div class="px-2 py-1 text-xs font-semibold text-{{$color}}-800 bg-{{$color}}-100 rounded-full"></div>
    </div>
    <div class="flex items-center">
        <i class="{{ $icon }} text-3xl text-{{$color}}-600 mt-1"></i>
        <div class="pl-6">
            <p class="mt-2 text-3xl font-bold text-{{$color}}-600">{{$value}}<span class="text-xl">{{$unit}}</span></p>
        </div>
    </div>
    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">{{$detail}}</p>
</div>
