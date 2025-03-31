<div class="p-6 bg-white rounded-lg shadow">
    <div class="flex flex-col justify-between gap-4 mb-4 md:flex-row">
        <a href="#" wire:click="openModal"
            class="px-4 py-2 text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 font-anuphan">
            เพิ่มรายการรับเงิน
        </a>
    </div>
    <!-- Desktop View -->
    <div class="hidden overflow-x-auto bg-white rounded-lg shadow md:block font-anuphan">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th wire:click="sortBy('transaction_date')"
                        class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-lg">
                        วันที่
                    </th>
                    <th class="px-6 py-3 tracking-wider text-right text-gray-500 uppercase font-lg">ยอดยกมา</th>
                    <th class="px-6 py-3 tracking-wider text-right text-gray-500 uppercase font-lg">รับเข้า</th>
                    <th class="px-6 py-3 tracking-wider text-right text-gray-500 uppercase font-lg">จ่ายออก</th>
                    <th class="px-6 py-3 tracking-wider text-right text-gray-500 uppercase font-lg">คงเหลือ</th>
                    <th class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase font-lg">ผู้รับ</th>
                    <th class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase font-lg">รายละเอียด
                    </th>
                    <th class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase font-lg">จัดการ</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($transactions as $transaction)
                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                    <td class="px-6 py-4 whitespace-nowrap">{{$transaction->transaction_date }}</td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">{{ number_format($transaction->previous_balance,
                        2) }}</td>
                    <td class="px-6 py-4 text-right text-green-600 whitespace-nowrap">{{
                        number_format($transaction->receive_amount, 2) }} <i class="fa-solid fa-arrow-down text-success ms-2"></i></td>
                    <td class="px-6 py-4 text-right text-red-600 whitespace-nowrap">{{
                        number_format($transaction->payment_amount, 2) }} <i class="fa-solid fa-arrow-up text-danger ms-2"></i></td>
                    <td class="px-6 py-4 font-medium text-right whitespace-nowrap">{{
                        number_format($transaction->current_balance, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $transaction->receiver_name }}</td>
                    <td class="px-6 py-4">{{ Str::limit($transaction->description, 30) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if ($transaction->id >= $maxID)
                        <a href="#" wire:click='confirmEdit({{ $transaction->id  }})'>
                            <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                style="font-size: 16px; vertical-align: middle;"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">ไม่พบข้อมูล</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile View -->
    <div class="block space-y-4 md:hidden">
        @forelse($transactions as $transaction)
        <div x-data="{ expanded: false }" class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
            <button @click="expanded = !expanded" class="flex items-center justify-between w-full px-4 py-3 text-left">
                <div>
                    {{-- <h3 class="font-bold">{{ $transaction->transaction_date->format('d/m/Y') }}</h3> --}}
                    <p class="text-sm text-gray-600">{{ $transaction->receiver_name }}</p>
                </div>
                <div class="text-right">
                    <p class="font-medium">{{ number_format($transaction->current_balance, 2) }}</p>
                    <p class="text-xs text-gray-500">คงเหลือ</p>
                </div>
            </button>

            <div x-show="expanded" x-collapse class="px-4 pb-4 border-t border-gray-100">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">ยอดยกมา</p>
                        <p>{{ number_format($transaction->previous_balance, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">รับเข้า</p>
                        <p class="text-green-600">{{ number_format($transaction->receive_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">จ่ายออก</p>
                        <p class="text-red-600">{{ number_format($transaction->payment_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">รายละเอียด</p>
                        <p>{{ $transaction->description ?: '-' }}</p>
                    </div>
                </div>
                <div class="flex mt-4 space-x-2">
                    {{-- <a href="{{ route('receive-prices.edit', $transaction->id) }}"
                        class="px-3 py-1 text-sm text-white bg-blue-500 rounded">แก้ไข</a> --}}
                    <button wire:click="confirmDelete({{ $transaction->id }})"
                        class="px-3 py-1 text-sm text-white bg-red-500 rounded">ลบ</button>
                </div>
            </div>
        </div>
        @empty
        <div class="p-4 text-center text-gray-500 bg-white rounded-lg shadow">
            ไม่พบข้อมูล
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $transactions->links() }}
    </div>

    <!-- Model ADD Palm -->
    <x-modal title="รายการรับเงิน" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">
        <form class="form " wire:submit.prevent="save" id="formPurchasePrice">
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="transaction_date"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        วันที่ทำรายการ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-barcode"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="transaction_date" name="transaction_date" wire:model="transaction_date" />
                        @error('transaction_date') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                </div>
                <div class="">
                    <label for="previous_balance"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        ยอดยกมา
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-money-bill"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="previous_balance" name="previous_balance" wire:model="previous_balance" required />
                        @error('previous_balance') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="receive_amount"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        รับเข้า
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-money-bill"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="receive_amount" name="receive_amount" wire:model="receive_amount" required />
                        @error('receive_amount') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="">
                    <label for="current_balance"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        ยอดรวม
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-money-bill"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="current_balance" name="current_balance" wire:model="current_balance" readonly />
                        @error('current_balance') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-2 font-anuphan">

                <div>
                    <label for="receiver_name"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        ผู้รับ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <input type="text" id="receiver_name" name="receiver_name" wire:model="receiver_name"
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500" />
                        @error('receiver_name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="mx-4 md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 font-anuphan">รายละเอียด</label>
                <textarea wire:model="description" id="description" rows="3"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>



            <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                <button type="submit" class="text-white btn bg-primary {{ $edit ? ' bg-warning' : ' bg-primary' }}"
                    href="#">
                    {{ $edit ? ' Update' : ' Save' }}
                </button>
            </div>
        </form>
    </x-modal>
    <!-- End Model ADD Palm -->
</div>