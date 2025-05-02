@props(['title', 'value', 'icon', 'bgColor' => 'bg-white', 'borderColor' => 'border-blue-500'])

<div class="p-4 bg-white border-l-4 {{ $borderColor }} rounded-lg shadow-md">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-medium text-gray-700">%Moisture</h3>
        <div class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">ความชื้น</div>
    </div>
    <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format($moistureResult, 2) }}<span class="text-xl">%</span></p>
    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (จานเพาะเชื้อ + ตัวอย่าง - หลังอบ)/ตัวอย่าง × 100</p>
</div>
