<div>
    @include('layouts.root/page-title', ['subtitle' => 'ข้อมูล', 'title' => 'รายการบันทึกสต๊อกผลิตภัณฑ์'])

    <div class="p-6 mt-4 bg-white rounded-lg shadow-md">
        <div
            class="flex flex-col items-end mb-4 space-y-2 sm:flex-row sm:items-center sm:space-x-4 sm:space-y-0 font-anuphan">
            <!-- Search -->
            <div class="relative w-full sm:max-w-sm">
                <input wire:model.lazy="search" type="text" placeholder="ค้นหาวันที่..."
                    class="w-full py-2.5 pl-10 px-10 pr-4 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Filter -->
            <div class="w-full sm:w-auto">
                <select id="perPage" name="perPage" wire:model="perPage"
                    class="w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm sm:w-auto focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="10">10 รายการ</option>
                    <option value="25">25 รายการ</option>
                    <option value="50">50 รายการ</option>
                    <option value="100">100 รายการ</option>
                </select>
            </div>
            <!-- ส่วนของปุ่มต่างๆ -->
            <button type="button"
                class="px-4 py-2.5 text-sm font-bold text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105 shadow-sm"
                wire:click='openModal'>
                CREATE
            </button>
        </div>


        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="rounded-lg shadow-md bg-gray-50 font-anuphan">
                    <tr>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">
                            วันที่</th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">CPO
                            Total</th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">PKN
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">EFB
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">Shell
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">Nut
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">Silo
                            1</th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">Silo
                            2</th>
                        <th class="px-6 py-3 font-bold tracking-wider text-left text-gray-500 uppercase">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 font-anuphan">
                    @forelse ($records as $record)
                    @php
                    $fixedDate = str_replace([':AM', ':PM'], [' AM', ' PM'], $record->record_date);
                    $carbonDate = \Carbon\Carbon::createFromFormat('M d Y h:i:s A', $fixedDate);
                    @endphp
                    <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $carbonDate->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->cpo_total, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->pkn, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->efb, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->shell, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->nut, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->silo_1, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($record->silo_2, 0) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button wire:click="delete({{ $record->id }})" class="text-red-600 hover:text-red-900"
                                onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบรายการนี้?')">
                                ลบ
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-4 text-center text-gray-500 font-anuphan">ไม่มีข้อมูล</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $records->links() }}
        </div>
    </div>

    <!-- Model ADD  -->
    <x-modal title="สต๊อคสินค้า" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">

        <form wire:submit.prevent="{{ $edit ? 'updateRecordStock' : 'saveRecordStock' }}" id="formAddRecordStock">
            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <!-- Date Input -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="date" id="record_date" name="record_date" wire:model="record_date" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="record_date"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            วันที่ <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('record_date') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>


            </div>

            <h1 class="pl-3 mt-2 text-lg font-bold text-green-600 md:grid-cols-1 font-anuphan">CPO</h1>

            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="cpo_tank_1" id="cpo_tank_1" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="cpo_tank_1"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CPO Tank 1 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cpo_tank_1') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>

                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="cpo_tank_2" id="cpo_tank_2" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="cpo_tank_2"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CPO Tank 2 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cpo_tank_2') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="cpo_tank_3" id="cpo_tank_3" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="cpo_tank_3"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CPO Tank 3 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cpo_tank_3') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>

                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="cpo_tank_4" id="cpo_tank_4" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="cpo_tank_4"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CPO Tank 4 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cpo_tank_4') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>
            </div>

            <h1 class="pl-3 mt-4 text-lg font-bold text-blue-500 md:grid-cols-1 font-anuphan">By Products</h1>

            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <!-- PKN -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="pkn" id="pkn" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="pkn"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            PKN <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('pkn') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>

                <!-- EFB -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="efb" id="efb" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="efb"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            EFB <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('efb') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <!-- Shell -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="shell" id="shell" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="shell"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Shell <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('shell') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>

                <!-- Nut -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="nut" id="nut" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="nut"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Nut <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('nut') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                <!-- Silo 1 -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="silo_1" id="silo_1" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="silo_1"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Silo 1 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('silo_1') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>

                <!-- Silo 2 -->
                <div class="flex">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="number" step="0.01" wire:model="silo_2" id="silo_2" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="silo_2"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Silo 2 <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('silo_2') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                        }}</span>
                    @enderror
                </div>
            </div>




            <!-- ปุ่ม submit -->
            <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                <button type="submit" class="text-white btn bg-primary" href="#">
                    {{ $edit ? ' Update' : ' Save' }}
                </button>
            </div>
        </form>
    </x-modal>
    <!-- End Model ADD  -->

</div>
