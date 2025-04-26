<div class="max-w-2xl p-6 mx-auto bg-white rounded-lg shadow-md font-anuphan">
    <h1 class="mb-6 text-2xl font-bold text-gray-800">เครื่องคำนวณ %Moisture และ %Oil</h1>

    <div class="grid gap-6 md:grid-cols-2">
        <!-- ส่วนคำนวณ %Moisture -->
        <div class="p-4 space-y-4 border rounded-lg">
            <h2 class="text-lg font-semibold text-gray-700">คำนวณ %Moisture</h2>
            <div>
                <label for="petriDishWeight" class="block text-sm font-medium text-gray-700">น้ำหนักจานเพาะเชื้อ (กรัม)</label>
                <input type="number" step="0.0001" id="petriDishWeight" wire:model="petriDishWeight"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="sampleWeight" class="block text-sm font-medium text-gray-700">น้ำหนักตัวอย่าง (กรัม)</label>
                <input type="number" step="0.0001" id="sampleWeight" wire:model="sampleWeight"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="weightAfterDrying" class="block text-sm font-medium text-gray-700">น้ำหนักหลังอบ (กรัม)</label>
                <input type="number" step="0.0001" id="weightAfterDrying" wire:model="weightAfterDrying"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>

        <!-- ส่วนคำนวณ %Oil Dry -->
        <div class="p-4 space-y-4 border rounded-lg">
            <h2 class="text-lg font-semibold text-gray-700">คำนวณ %Oil Dry</h2>
            <div>
                <label for="cupOilWeight" class="block text-sm font-medium text-gray-700">น้ำหนักถ้วย + น้ำมัน (กรัม)</label>
                <input type="number" step="0.0001" id="cupOilWeight" wire:model="cupOilWeight"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="cupWeight" class="block text-sm font-medium text-gray-700">น้ำหนักถ้วยเปล่า (กรัม)</label>
                <input type="number" step="0.0001" id="cupWeight" wire:model="cupWeight"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="driedSampleWeight" class="block text-sm font-medium text-gray-700">น้ำหนักตัวอย่างแห้ง (กรัม)</label>
                <input type="number" step="0.0001" id="driedSampleWeight" wire:model="driedSampleWeight"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>
    </div>

    <!-- ปุ่มคำนวณ -->
    <div class="mt-6">
        <button wire:click="calculate"
                class="w-full px-4 py-2 font-bold text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:shadow-outline">
            คำนวณทั้งหมด
        </button>
    </div>

    <!-- ผลลัพธ์ -->
    @if(!is_null($moistureResult) || !is_null($oilDryResult) || !is_null($oilWetResult))
    <div class="p-6 mt-6 rounded-lg shadow-sm bg-gray-50">
        <h2 class="pb-2 mb-6 text-2xl font-semibold text-gray-800 border-b">ผลลัพธ์การคำนวณ</h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-2">
            <!-- %Moisture -->
            <div class="p-4 bg-white border-l-4 border-blue-500 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-700">%Moisture</h3>
                    <div class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">ความชื้น</div>
                </div>
                <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format($moistureResult, 2) }}<span class="text-xl">%</span></p>
                <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (จานเพาะเชื้อ + ตัวอย่าง - หลังอบ)/ตัวอย่าง × 100</p>
            </div>

            <!-- %Oil Dry -->
            <div class="p-4 bg-white border-l-4 border-green-500 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-700">%Oil Dry</h3>
                    <div class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">น้ำมันแห้ง</div>
                </div>
                <p class="mt-2 text-3xl font-bold text-green-600">{{ number_format($oilDryResult, 2) }}<span class="text-xl">%</span></p>
                <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (ถ้วยน้ำมัน - ถ้วย)/ตัวอย่างแห้ง × 100</p>
            </div>

        </div>
        <div class="grid grid-cols-1 gap-6 mt-4 md:grid-cols-2 lg:grid-cols-2">

            <!-- %Oil Wet -->
            <div class="p-4 bg-white border-l-4 border-purple-500 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-700">%Oil Wet</h3>
                    <div class="px-2 py-1 text-xs font-semibold text-purple-800 bg-purple-100 rounded-full">น้ำมันเปียก</div>
                </div>
                <p class="mt-2 text-3xl font-bold text-purple-600">{{ number_format($oilWetResult, 2) }}<span class="text-xl">%</span></p>
                <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (100 - %Moisture) × (%Oil Dry/100)</p>
            </div>

            <!-- %NOS -->
            <div class="p-4 bg-white border-l-4 border-orange-500 rounded-lg shadow-md">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-700">%NOS</h3>
                    <div class="px-2 py-1 text-xs font-semibold text-orange-800 bg-orange-100 rounded-full">ของแข็ง</div>
                </div>
                <p class="mt-2 text-3xl font-bold text-orange-600">{{ number_format($nosResult, 2) }}<span class="text-xl">%</span></p>
                <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: 100 - %Moisture - %Oil Wet</p>
            </div>
        </div>
    </div>
    @endif
</div>
