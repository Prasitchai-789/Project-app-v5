<div class="p-6 mt-4 bg-white rounded-lg shadow-md">
    <h2 class="mb-4 text-xl font-semibold">รายการบันทึกสต๊อกผลิตภัณฑ์</h2>

    @if (session()->has('message'))
        <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <div class="w-1/3">
            <input type="text" wire:model.debounce.300ms="search" placeholder="ค้นหาวันที่..."
                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <select wire:model="perPage" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="10">10 รายการ</option>
                <option value="25">25 รายการ</option>
                <option value="50">50 รายการ</option>
                <option value="100">100 รายการ</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">วันที่</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">CPO Total</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">PKN</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">EFB</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Shell</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nut</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Silo 1</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Silo 2</th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($records as $record)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap"></td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->cpo_total, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->pkn, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->efb, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->shell, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->nut, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->silo_1, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->silo_2, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="delete({{ $record->id }})"
                                    class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบรายการนี้?')">
                                ลบ
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">ไม่มีข้อมูล</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $records->links() }}
    </div>
</div>
