<div class="p-6 bg-white rounded-lg shadow-md">
    <h2 class="mb-4 text-xl font-semibold">บันทึกข้อมูลสต๊อกผลิตภัณฑ์</h2>

    @if (session()->has('message'))
        <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <!-- Date Input -->
            <div class="mb-4">
                <label for="record_date" class="block text-sm font-medium text-gray-700">วันที่</label>
                <input type="date" wire:model="record_date" id="record_date"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('record_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- CPO Tanks -->
            <div class="mb-4">
                <label for="cpo_tank_1" class="block text-sm font-medium text-gray-700">CPO Tank 1</label>
                <input type="number" step="0.01" wire:model="cpo_tank_1" id="cpo_tank_1"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('cpo_tank_1') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="cpo_tank_2" class="block text-sm font-medium text-gray-700">CPO Tank 2</label>
                <input type="number" step="0.01" wire:model="cpo_tank_2" id="cpo_tank_2"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('cpo_tank_2') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="cpo_tank_3" class="block text-sm font-medium text-gray-700">CPO Tank 3</label>
                <input type="number" step="0.01" wire:model="cpo_tank_3" id="cpo_tank_3"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('cpo_tank_3') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="cpo_tank_4" class="block text-sm font-medium text-gray-700">CPO Tank 4</label>
                <input type="number" step="0.01" wire:model="cpo_tank_4" id="cpo_tank_4"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('cpo_tank_4') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- CPO Total (auto-calculated) -->
            <div class="mb-4">
                <label for="cpo_total" class="block text-sm font-medium text-gray-700">CPO Total</label>
                <input type="number" step="0.01" wire:model="cpo_total" id="cpo_total" readonly
                       class="block w-full mt-1 bg-gray-100 border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Other Products -->
            <div class="mb-4">
                <label for="pkn" class="block text-sm font-medium text-gray-700">PKN</label>
                <input type="number" step="0.01" wire:model="pkn" id="pkn"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('pkn') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="efb" class="block text-sm font-medium text-gray-700">EFB</label>
                <input type="number" step="0.01" wire:model="efb" id="efb"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('efb') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="shell" class="block text-sm font-medium text-gray-700">Shell</label>
                <input type="number" step="0.01" wire:model="shell" id="shell"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('shell') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="nut" class="block text-sm font-medium text-gray-700">Nut</label>
                <input type="number" step="0.01" wire:model="nut" id="nut"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('nut') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="silo_1" class="block text-sm font-medium text-gray-700">Silo 1</label>
                <input type="number" step="0.01" wire:model="silo_1" id="silo_1"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('silo_1') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="silo_2" class="block text-sm font-medium text-gray-700">Silo 2</label>
                <input type="number" step="0.01" wire:model="silo_2" id="silo_2"
                       class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('silo_2') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-4 py-2 text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                บันทึกข้อมูล
            </button>
        </div>
    </form>
</div>
