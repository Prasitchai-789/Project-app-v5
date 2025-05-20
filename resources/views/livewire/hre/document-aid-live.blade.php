<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล','title' => 'บันทึกเอกสารรับเข้า',])
    <div>
        <!-- Header Section -->
        <div class="mx-auto ">
            <!-- Main Content -->
            <div class="w-full p-5 bg-white rounded-lg shadow-lg font-anuphan">
                <!-- Title and Action Buttons -->
                <div
                    class="flex grid flex-col grid-cols-2 gap-3 mb-2 md:flex-row md:items-center md:justify-end font-anuphan">
                    <div class="text-xl font-semibold text-gray-700 md:justify-start">
                        เอกสารขอความอนุเคราะห์
                    </div>

                    <div class="flex items-center gap-2 md:justify-end">
                        <!-- วันที่เริ่มต้น -->
                        <div>
                            <input type="date" wire:model="searchDateIn" wire:change="filterByDate" class="form-input"
                                placeholder="ค้นหาตามวันที่เริ่มต้น" />
                        </div>
                        <button type="button"
                            class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto"
                            wire:click=openModal @click="show = true">
                            CREATE
                        </button>

                        <div x-data="{ showModal: false, start: '', end: '' }">
                            <!-- ปุ่มเปิด Modal -->
                            <button @click="showModal = true"
                                class="px-6 py-2 font-semibold text-white transition bg-green-500 rounded-lg shadow-md hover:bg-green-600">
                                <i class="mr-1 fa-solid fa-file-excel"></i> Export Excel
                            </button>

                            <!-- Export Modal -->
                            <div x-show="showModal" x-cloak
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                <div @click.away="showModal = false"
                                    class="w-full max-w-lg mx-4 bg-white shadow-xl rounded-xl">
                                    <!-- หัว modal -->
                                    <div
                                        class="flex items-center justify-between px-6 py-4 text-lg font-semibold text-white bg-green-600 rounded-t-xl font-anuphan">
                                        เลือกช่วงวันที่สำหรับ Export
                                        <button @click="showModal = false"
                                            class="px-2 text-lg text-red-500 transition-all duration-200 rounded-lg hover:bg-red-500 hover:text-white">
                                            <i class="fa-solid fa-xmark"></i> </button>
                                    </div>

                                    <!-- เนื้อหาใน modal -->
                                    <form
                                        @submit.prevent="showModal = false; setTimeout(() => {window.location.href = `/export-aids?start_date=${start}&end_date=${end}`;}, 200); "
                                        class="p-6 space-y-4">
                                        <div>
                                            <label for="start_date"
                                                class="block text-sm font-medium text-gray-700">จากวันที่:</label>
                                            <input type="date" x-model="start" id="start_date"
                                                class="block w-full mt-1 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                                                required>
                                        </div>

                                        <div>
                                            <label for="end_date"
                                                class="block text-sm font-medium text-gray-700">ถึงวันที่:</label>
                                            <input type="date" x-model="end" id="end_date"
                                                class="block w-full mt-1 text-sm border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500"
                                                required>
                                        </div>

                                        <div class="flex justify-end pt-4 space-x-3">
                                            <button type="button" @click="showModal = false"
                                                class="px-4 py-2 text-sm text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                                                ยกเลิก
                                            </button>
                                            <button type="submit"
                                                class="px-5 py-2 text-sm text-white transition bg-green-600 rounded-lg shadow-md hover:bg-green-700">
                                                <i class="mr-1 fa-solid fa-file-excel"></i> ยืนยัน Export
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- ปุ่ม กลับ -->
                        <a href="{{ url('/cardaid') }}"
                            class="flex items-center justify-center w-full px-4 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-400 rounded-lg shadow-md hover:bg-gray-600 md:w-auto">
                            <i class="text-xl leading-none fa-solid fa-list-ul"></i>
                        </a>
                    </div>
                </div>
                <!-- Desktop Table View -->
                <div class="hidden lg:block">
                    <div class="overflow-x-auto rounded-lg">
                        <table class="w-full bg-white border-collapse">
                            <thead class="bg-gradient-to-r from-blue-700 to-blue-800">
                                <tr class="text-white">
                                    <th class="px-4 py-3 text-sm font-medium text-center">ลำดับ</th>
                                    <th class="px-4 py-3 text-sm font-medium">รหัสเอกสาร</th>
                                    <th class="px-4 py-3 text-sm font-medium">วันที่รับเข้า</th>
                                    <th class="px-4 py-3 text-sm font-medium">เรื่อง</th>
                                    <th class="px-4 py-3 text-sm font-medium">หน่วยงาน</th>
                                    <th class="px-4 py-3 text-sm font-medium text-right">จำนวน (บาท)</th>
                                    <th class="px-4 py-3 text-sm font-medium">วันที่มอบ</th>
                                    <th class="px-4 py-3 text-sm font-medium">สถานะ</th>
                                    <th class="px-4 py-3 text-sm font-medium text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($aids as $aid)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-center align-top">{{ $aids->firstItem() +
                                        $loop->iteration - 1 }}</td>
                                    <td class="px-4 py-3 text-sm align-top">{{ $aid->code_aid }}</td>
                                    <td class="px-4 py-3 text-sm align-top">{{
                                        \Carbon\Carbon::parse($aid->date_in)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="font-medium text-blue-700">{{ $aid->title_aid }}</div>
                                        <div class="text-gray-600">{{ $aid->list_aid }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-sm truncate align-top">{{ $aid->agency_aid }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-right text-blue-700 align-top">{{
                                        number_format($aid->amount_aid, 2) }}</td>
                                    <td class="px-4 py-3 text-sm align-top">{{
                                        \Carbon\Carbon::parse($aid->date_out)->format('d/m/Y') }}</td>

                                    <!-- Status -->
                                    <td class="px-4 py-3 text-sm text-center align-top">
                                        @if ($aid->status_aid == 'รออนุมัติ')
                                        <span
                                            class="inline-flex items-center gap-1.5 py-1 px-2 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
                                            รออนุมัติ
                                        </span>
                                        @elseif ($aid->status_aid == 'อนุมัติ')
                                        <span
                                            class="inline-flex items-center gap-1.5 py-1 px-4 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                                            อนุมัติ
                                        </span>
                                        @elseif ($aid->status_aid == 'ไม่อนุมัติ')
                                        <span
                                            class="inline-flex items-center gap-1.5 py-1 px-2 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <span class="w-1.5 h-1.5 bg-red-400 rounded-full"></span>
                                            ไม่อนุมัติ
                                        </span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-4 py-3 text-sm text-center align-top ">
                                        <div class="flex justify-center">
                                            <a href="{{ route('aid.detail', ['detailId' => $aid->id]) }}" <i
                                                class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                            </a>
                                            <a href="javascript:void(0)" wire:click="editDocAid({{ $aid->id }})" <i
                                                class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                            </a>
                                            @can('delete user')
                                            <a href="javascript:void(0)" wire:click='confirmDelete({{ $aid->id }})' <i
                                                class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                            </a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $aids->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                </div>
            </div>

            <!-- Mobile Card View -->
            <div class="mt-4 lg:hidden">
                <div class="grid gap-3">
                    @foreach ($aids as $aid)
                    <div x-data="{ open: false }" class="bg-white border rounded-lg shadow">
                        <!-- Card Header -->
                        <button @click="open = !open"
                            class="flex items-center justify-between w-full p-4 text-left rounded-t-lg bg-blue-50 hover:bg-blue-100">
                            <div class="flex items-center gap-3">
                                <div class="text-blue-700">
                                    <i class="fa-solid fa-file-lines"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-semibold">{{ $aid->code_aid }} - {{ $aid->title_aid }}</h3>
                                    <p class="text-xs text-gray-500">{{
                                        \Carbon\Carbon::parse($aid->date_in)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <div class="text-gray-500">
                                <i x-show="!open" class="fa-solid fa-chevron-down"></i>
                                <i x-show="open" class="fa-solid fa-chevron-up"></i>
                            </div>
                        </button>

                        <!-- Card Content -->
                        <div x-show="open" x-collapse class="p-4 text-sm border-t">
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">วันที่รับเข้า:</span>
                                    <span>{{ \Carbon\Carbon::parse($aid->date_in)->format('d/m/Y') }}</span>
                                </div>

                                <div>
                                    <p class="font-medium text-gray-600">รายการ:</p>
                                    <p>{{ $aid->list_aid }}</p>
                                </div>

                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">หน่วยงาน:</span>
                                    <span>{{ $aid->agency_aid }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">จำนวนเงิน:</span>
                                    <span class="font-semibold text-blue-700">{{ number_format($aid->amount_aid, 2) }}
                                        บาท</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">วันที่มอบ:</span>
                                    <span>{{ \Carbon\Carbon::parse($aid->date_out)->format('d/m/Y') }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="font-medium text-gray-600">สถานะ:</span>
                                    @if ($aid->status_aid == 'รออนุมัติ')
                                    <span class="font-semibold text-yellow-600">รออนุมัติ</span>
                                    @elseif ($aid->status_aid == 'อนุมัติ')
                                    <span class="font-semibold text-green-600">อนุมัติ</span>
                                    @else
                                    <span class="font-semibold text-red-600">ไม่อนุมัติ</span>
                                    @endif
                                </div>

                                <!-- File Links -->
                                <div class="flex justify-between pt-2 mt-2 border-t">
                                    <div class="flex gap-4">
                                        @if ($aid->file_aid)
                                        <a href="{{ asset('storage/' . $aid->file_aid) }}" target="_blank"
                                            class="text-blue-500" title="ดูไฟล์">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        @endif

                                        @if ($aid->image_aid)
                                        <a href="{{ asset('storage/' . $aid->image_aid) }}" target="_blank"
                                            class="text-blue-500" title="ดูรูป">
                                            <i class="fa-solid fa-image"></i>
                                        </a>
                                        @endif
                                    </div>

                                    <div class="flex gap-4">
                                        <button wire:click="editDocAid({{ $aid->id }})" class="text-yellow-500"
                                            title="แก้ไข">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $aid->id }})" class="text-red-500"
                                            title="ลบ">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $aids->links('vendor.livewire.custom-pagination') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
            <form wire:submit.prevent="{{ $edit ? 'updateDocAid' : 'saveDocAid' }}" class="p-6 space-y-6 font-anuphan">
                <!-- Document Information -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
                    <!-- รหัสเอกสาร -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-hashtag"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="code_aid" name="code_aid" wire:model="code_aid" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="code_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                รหัสเอกสาร <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('code_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- วันที่รับเข้า -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="date_in" name="date_in" wire:model="date_in" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="date_in"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วันที่รับเข้า <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('date_in') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- วันที่เอกสาร -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="date_doc" name="date_doc" wire:model="date_doc" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="date_doc"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วันที่เอกสาร <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('date_doc') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Title and Details -->
                <div class="space-y-6">
                    <!-- เรื่อง -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-heading"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="title_aid" name="title_aid" wire:model="title_aid" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="title_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เรื่อง <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('title_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Details -->
                    <div>
                        <label for="list_aid" class="block text-sm font-medium text-gray-700">รายละเอียด</label>
                        <textarea id="list_aid" wire:model="list_aid" rows="3"
                            class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('list_aid') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Agency, Group and Amount -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
                    <!-- หน่วยงานที่ขอรับการสนับสนุน -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="agency_aid" name="agency_aid" wire:model="agency_aid" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="agency_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                หน่วยงานที่ขอรับการสนับสนุน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('agency_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- กลุ่มเอกสาร -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-circle-user"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="group_aid" name="group_aid" wire:model="group_aid" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="วัด">วัด</option>
                                <option value="โรงเรียน">โรงเรียน</option>
                                <option value="งานราชการ">งานราชการ</option>
                                <option value="อื่นๆ">อื่นๆ</option>
                            </select>
                            <label for="group_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                กลุ่มเอกสาร <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('group_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- จํานวนเงิน -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-money-bill-1-wave"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="amount_aid" name="amount_aid" wire:model="amount_aid" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="amount_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                จํานวนเงิน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('amount_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Date Out, Receiver and Type -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
                    <!-- วันที่มอบ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="date_out" name="date_out" wire:model="date_out" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="date_out"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วันที่มอบ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('date_out') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- หมวดหมู่ -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="type_aid" name="type_aid" wire:model="type_aid" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="น้ำดื่ม">น้ำดื่ม</option>
                                <option value="เงินสนับสนุน">เงินสนับสนุน</option>
                                <option value="สนับสนุนรถแห่">สนับสนุนรถแห่</option>
                                <option value="สนับสนุนเสื้อ">สนับสนุนเสื้อ</option>
                                <option value="อื่นๆ">อื่นๆ</option>
                            </select>
                            <label for="type_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                หมวดหมู่ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('type_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ลงชื่อผู้รับเข้า -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-tag"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="user_receive" name="user_receive" wire:model="user_receive" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">{{ $employee->EmpName }}</option>
                                @endforeach
                            </select>
                            <label for="user_receive"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ลงชื่อผู้รับเข้า <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('user_receive') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- Status, Department -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3 font-anuphan">
                    <!-- สถานะของเอกสาร -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="status_aid" name="status_aid" wire:model="status_aid" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="อนุมัติ">อนุมัติ</option>
                                <option value="ไม่อนุมัติ">ไม่อนุมัติ</option>
                                <option value="รออนุมัติ">รออนุมัติ</option>
                            </select>
                            <label for="status_aid"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                สถานะของเอกสาร <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('status_aid') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ลงชื่อผู้รับฝ่าย -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-tag"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="user_dept" name="user_dept" wire:model="user_dept" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">{{ $employee->EmpName }}</option>
                                @endforeach
                            </select>
                            <label for="user_dept"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ลงชื่อผู้รับฝ่าย <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('user_dept') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-1">
                    <!-- Remark -->
                    <div>
                        <label for="remark" class="block text-sm font-medium text-gray-700">หมายเหตุ</label>
                        <textarea id="remark" wire:model="remark" rows="3"
                            class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('remark') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>


                <!-- File Uploads -->
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 font-anuphan">
                <!-- File Upload Container -->
                <div class="space-y-3">
                    <label class="block text-gray-500">
                        อัปโหลดไฟล์เอกสาร <span class="text-red-500">*</span>
                    </label>
                    <div
                        class="flex items-center transition-shadow duration-200 border border-gray-300 rounded-lg shadow-sm bg-gray-50 hover:shadow-md">
                        <span
                            class="inline-flex items-center justify-center px-4 text-xl text-gray-500 border-r border-gray-300 rounded-l-lg">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </span>
                        <input type="file" id="file_aid" wire:model="file_aid"
                            class="block w-full text-sm text-gray-700 bg-transparent rounded-r-lg cursor-pointer focus:outline-none" />
                    </div>
                </div>

                <!-- Image File -->
                <div class="space-y-3">
                    <label class="block text-gray-500">อัพโหลดภาพ</label>
                    <div
                        class="flex items-center transition-shadow duration-200 border border-gray-300 rounded-lg shadow-sm bg-gray-50 hover:shadow-md">
                        <span
                            class="inline-flex items-center justify-center px-4 text-xl text-gray-500 border-r border-gray-300 rounded-l-lg">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </span>
                        <input type="file" id="image_aid" wire:model="image_aid"
                            class="block w-full text-sm text-gray-700 bg-transparent rounded-r-lg cursor-pointer focus:outline-none" />
                    </div>
                </div>
            </div>

                <!-- Form Actions -->
                <div class="flex justify-end pt-6 space-x-3 border-t">
                    <button type="button" wire:click="closeModal"
                        class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                        ยกเลิก
                    </button>
                    <button type="submit"
                        class="px-6 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        {{ $edit ? 'อัปเดต' : 'บันทึก' }}
                    </button>
                </div>
            </form>
        </x-modal>
    </div>
</div>
