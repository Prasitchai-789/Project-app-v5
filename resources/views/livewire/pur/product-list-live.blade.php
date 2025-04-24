<!-- resources/views/livewire/products/product-list.blade.php -->
<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-2xl font-semibold">รายการสินค้า</h2>
        <div class="flex space-x-2">
            <input wire:model.live="search" type="text" placeholder="ค้นหาสินค้า..."
                   class="px-4 py-2 border rounded-lg">
            <select wire:model.live="perPage" class="px-4 py-2 border rounded-lg">
                <option value="10">10 รายการ</option>
                <option value="25">25 รายการ</option>
                <option value="50">50 รายการ</option>
            </select>
        </div>
    </div>

    <div class="overflow-hidden bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th wire:click="sortBy('code')" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer">
                        รหัสสินค้า
                        @if($sortField === 'code')
                            @if($sortDirection === 'asc')
                                ↑
                            @else
                                ↓
                            @endif
                        @endif
                    </th>
                    <th wire:click="sortBy('name')" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase cursor-pointer">
                        ชื่อสินค้า
                        @if($sortField === 'name')
                            @if($sortDirection === 'asc')
                                ↑
                            @else
                                ↓
                            @endif
                        @endif
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        หมวดหมู่
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        หน่วยนับ
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        ราคาต้นทุน
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        คงเหลือ
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                        ขั้นต่ำ
                    </th>
                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-right text-gray-500 uppercase">
                        การดำเนินการ
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                <tr @if($product->current_stock <= $product->min_stock) class="bg-red-50" @endif>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $product->code }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $product->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $product->category->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $product->unit->symbol }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ number_format($product->cost, 2) }}
                    </td>
                    <td class="px-6 py-4 font-semibold whitespace-nowrap">
                        {{ $product->current_stock }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $product->min_stock }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                        <button wire:click="$dispatch('openModal', { component: 'products.product-detail', arguments: { productId: {{ $product->id }} } })"
                                class="mr-2 text-indigo-600 hover:text-indigo-900">
                            ดูรายละเอียด
                        </button>
                        <button wire:click="$dispatch('openModal', { component: 'inventory.stock-adjustment', arguments: { productId: {{ $product->id }} } })"
                                class="text-yellow-600 hover:text-yellow-900">
                            ปรับสต๊อก
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
