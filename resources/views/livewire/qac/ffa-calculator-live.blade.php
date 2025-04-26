<div class="max-w-md p-6 mx-auto bg-white rounded-lg shadow-md font-anuphan">
    <h2 class="mb-4 text-xl font-semibold text-gray-800">เครื่องคำนวณ %FFA ในน้ำมัน CPO</h2>

    <div class="space-y-4">
        <div>
            <label for="sampleWeight" class="block text-sm font-medium text-gray-700">น้ำหนักตัวอย่าง (กรัม)</label>
            <input
                type="number"
                step="0.001"
                id="sampleWeight"
                wire:model="sampleWeight"
                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <div>
            <label for="naohConcentration" class="block text-sm font-medium text-gray-700">ความเข้มข้น NaOH (N)</label>
            <input
                type="number"
                step="0.001"
                id="naohConcentration"
                wire:model="naohConcentration"
                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <div>
            <label for="naohVolume" class="block text-sm font-medium text-gray-700">ปริมาตร NaOH ที่ใช้ (มล.)</label>
            <input
                type="number"
                step="0.001"
                id="naohVolume"
                wire:model="naohVolume"
                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
        </div>

        <button
            wire:click="calculate"
            class="w-full px-4 py-2 text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
            คำนวณ
        </button>

        @if(!is_null($result))
            <div class="p-4 mt-4 rounded-md bg-gray-50">
                <h3 class="text-lg font-medium text-gray-800">ผลลัพธ์</h3>
                <p class="mt-2 text-2xl font-bold text-indigo-600">{{ number_format($result, 4) }}% FFA</p>
                <p class="mt-1 text-sm text-gray-500">สูตร: (น้ำหนัก × 25.6 × ความเข้มข้น) / ปริมาตรที่ใช้</p>
            </div>
        @endif
    </div>
</div>
