<!-- resources/views/livewire/inventory/stock-transaction.blade.php -->
<div>
    <div class="p-6 bg-white rounded-lg shadow">
        <h2 class="mb-4 text-xl font-semibold">
            {{ $transactionType === 'receive' ? 'รับเข้าสินค้า' : 'เบิกจ่ายสินค้า' }}
        </h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">ประเภทการทำรายการ</label>
                <div class="flex items-center space-x-4">
                    <label class="inline-flex items-center">
                        <input type="radio" wire:model="transactionType" value="receive" class="w-4 h-4 text-indigo-600 form-radio">
                        <span class="ml-2">รับเข้า</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" wire:model="transactionType" value="issue" class="w-4 h-4 text-indigo-600 form-radio">
                        <span class="ml-2">จ่ายออก</span>
                    </label>
                </div>
            </div>

            <div>
                <label for="selectedProduct" class="block mb-1 text-sm font-medium text-gray-700">สินค้า</label>
                <select wire:model="selectedProduct" id="selectedProduct"
                        class="w-full border-gray-300 rounded-lg shadow-sm">
                    <option value="">-- เลือกสินค้า --</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->name }} (คงเหลือ: {{ $product->current_stock }} {{ $product->unit->symbol }})
                    </option>
                    @endforeach
                </select>
                @error('selectedProduct') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="quantity" class="block mb-1 text-sm font-medium text-gray-700">จำนวน</label>
                <input wire:model="quantity" type="number" id="quantity"
                       class="w-full border-gray-300 rounded-lg shadow-sm">
                @error('quantity') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="block mb-1 text-sm font-medium text-gray-700">หมายเหตุ</label>
                <textarea wire:model="notes" id="notes" rows="2"
                          class="w-full border-gray-300 rounded-lg shadow-sm"></textarea>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <button wire:click="save"
                    class="px-4 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                บันทึกการทำรายการ
            </button>
        </div>
    </div>

    @script
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('notify', (event) => {
                Toastify({
                    text: event.message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: event.type === 'success' ? '#10B981' : '#EF4444',
                }).showToast();
            });
        });
    </script>
    @endscript
</div>
