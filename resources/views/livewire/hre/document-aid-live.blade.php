<div>
    @include('layouts.root/page-title', [
        'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
        'title' => 'บันทึกเอกสารรับเข้า',
    ])
    <div class="hidden lg:block md:block">
        <div class="page-header">
            <div class="w-full p-5 bg-white rounded-lg shadow-lg font-anuphan">
                <!-- Start Create Modal -->
                <div
                    class="flex grid flex-col grid-cols-2 gap-3 md:flex-row md:items-center md:justify-end font-anuphan">

                    <!-- ข้อมูลเอกสารเพิ่มเติม -->
                    <div class="text-xl font-semibold text-gray-700 ">
                        เอกสารขอความอนุเคราะห์
                    </div>

                    <!-- ปุ่ม CREATE -->
                    <div class="flex items-center gap-2 md:justify-end">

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
                                    class="w-full max-w-lg mx-4 bg-white shadow-xl rounded-xl font-anuphan">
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
                                        @submit.prevent="showModal = false; setTimeout(() => {window.location.href = `/export-aids?start_date=${start}&end_date=${end}`;}, 200); "class="p-6 space-y-4 font-anuphan">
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
                            <i class="text-xl leading-none fa-solid fa-grip"></i>
                        </a>
                    </div>
                </div>
                <!-- Table -->
                <div class="mt-2 overflow-x-auto rounded-lg font-anuphan">
                    <div class="bg-white rounded-lg shadow-lg ">
                        <table class="w-full bg-white border-collapse rounded-lg">
                            <thead class="font-medium text-left text-white border-b text-md bg-primary">
                                <tr class="text-left text-center text-white border-b text-md bg-primary ">
                                    <th class="px-2 py-3">ลำดับ</th>
                                    <th class="py-3 text-center ">รหัสเอกสาร</th>
                                    <th class="px-3 py-3">วันที่รับเข้า</th>
                                    <th class="px-3 py-3">เรื่อง</th>
                                    <th class="px-3 py-3">รายการ</th>
                                    <th class="py-3 ">หน่วยงาน</th>
                                    <th class="px-3 py-3">จำนวน (บาท)</th>
                                    <th class="px-3 py-3">วันที่มอบ</th>
                                    <th class="px-2 py-3">ไฟล์เอกสาร</th>
                                    <th class="px-2 py-3">ไฟล์รูปภาพประกอบ</th>
                                    <th class="px-3 py-3">สถานะ</th>
                                    <th class="px-3 py-3">Action</th>
                                </tr>

                            </thead>
                            <tbody>
                                @foreach ($aids as $aid)
                                    <tr class="p-2 text-sm border font-anuphan ">
                                        <td class="p-2 text-center border">
                                            {{ $aids->firstItem() + $loop->iteration - 1 }}
                                        </td>
                                        <td class="p-2 border">{{ $aid->code_aid }}</td>
                                        <td class="p-2 border">
                                            {{ \Carbon\Carbon::parse($aid->date_in)->format('d/m/Y') }}
                                        </td>
                                        {{-- <td class="p-2 border">{{ \Carbon\Carbon::parse($aid->date_doc)->format('d/m/Y') }}
                                    </td> --}}
                                        <td class="p-2 border ">{{ $aid->title_aid }}</td>
                                        <td class="p-2 border ">{{ $aid->list_aid }}</td>
                                        <td class="p-2 truncate border">{{ $aid->agency_aid }}
                                        </td>
                                        {{-- <td class="p-2 border">{{ $aid->group_aid }}</td> --}}
                                        <td class="p-2 border">{{ number_format($aid->amount_aid, 2) }}</td>
                                        <td class="p-2 border">
                                            {{ \Carbon\Carbon::parse($aid->date_out)->format('d/m/Y') }}
                                        </td>
                                        <td class="p-2 text-center border">
                                            @if ($aid->file_aid)
                                                <div class="flex items-center justify-center gap-3">
                                                    <a href="{{ asset('storage/' . $aid->file_aid) }}" target="_blank"
                                                        class="text-blue-500 hover:text-blue-700" title="ดูไฟล์">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>
                                                    <a href="{{ asset('storage/' . $aid->file_aid) }}" download
                                                        class="text-red-500 hover:text-red-700" title="ดาวน์โหลด">
                                                        <i class="fa-solid fa-file-pdf"></i>
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-gray-400">ไม่มีไฟล์</span>
                                            @endif
                                        </td>
                                        <td class="p-2 text-center border">
                                            @if ($aid->image_aid)
                                                <div class="flex items-center justify-center gap-3">
                                                    <a href="{{ asset('storage/' . $aid->image_aid) }}" target="_blank"
                                                        class="text-blue-500 hover:text-blue-700" title="ดูรูป">
                                                        <i class="fa-solid fa-image"></i>
                                                    </a>
                                                    <a href="{{ asset('storage/' . $aid->image_aid) }}" download
                                                        class="text-green-500 hover:text-green-700" title="ดาวน์โหลด">
                                                        <i class="fa-solid fa-download"></i>
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-gray-400">ไม่มีรูป</span>
                                            @endif
                                        </td>

                                        {{-- <td class="p-2 border">{{ $aid->type_aid }}</td> --}}
                                        <td class="p-2 text-center truncate border">
                                            @if ($aid->status_aid == 'รออนุมัติ')
                                                <span
                                                    class="inline-flex items-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <span
                                                        class="w-1.5 h-1.5 inline-block bg-yellow-400 rounded-full"></span>
                                                    รออนุมัติ
                                                </span>
                                            @elseif ($aid->status_aid == 'อนุมัติ')
                                                <span
                                                    class="inline-flex items-center gap-1.5 py-1.5 px-4 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <span
                                                        class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                                    อนุมัติ
                                                </span>
                                            @elseif ($aid->status_aid == 'ไม่อนุมัติ')
                                                <span
                                                    class="inline-flex items-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <span
                                                        class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                                    ไม่อนุมัติ
                                                </span>
                                            @endif
                                        </td>
                                        {{-- <td class="p-2 border">{{ $aid->employee->EmpName }}</td> --}}
                                        {{-- <td class="p-2 border">{{ $aid->dept_aid }}</td> --}}
                                        {{-- <td class="p-2 border">{{ $aid->remark }}</td> --}}
                                        <td class="p-2 text-center border">
                                            <div class="relative inline-block" x-data="{ open: false }">
                                                <button @click="open = !open"
                                                    class="text-gray-500 hover:text-gray-900 focus:outline-none">
                                                    <div class="text-xl font-medium"><i
                                                            class="text-xl text-green-600 transition-transform duration-200 transform fa-solid fa-eject hover:rotate-45"></i>
                                                    </div>
                                                </button>
                                                <!-- Dropdown menu -->
                                                <ul class="absolute right-0 w-40 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg text-start"
                                                    x-show="open" @click.away="open = false" x-transition>
                                                    <li>
                                                        <a href="#"
                                                            wire:click="editDocAid({{ $aid->id }})"
                                                            class="block px-4 py-2 text-yellow-500 hover:bg-gray-100">
                                                            <i class="fa-solid fa-pen-to-square me-2"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            wire:click='confirmDelete({{ $aid->id }})'
                                                            class="block px-4 py-2 text-red-500 hover:bg-gray-100">
                                                            <i class="fa-solid fa-trash me-2"></i> Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>
                        <div class="mt-2">
                            {{ $aids->links() }}
                        </div>
                    </div>
                </div>
                <!-- End Table -->
            </div>
            <!-- End Create Modal -->
        </div>
    </div>

    <div class=" lg:hidden md:block">
        <!-- โค้ดเวอร์ชันมือถือ - แสดงเฉพาะจอเล็ก -->
        <div class="w-full p-4 bg-white rounded-lg shadow-lg">
            <!-- ส่วนหัว -->
            <div class="flex flex-col gap-3 p-4 bg-white rounded-lg shadow-md">
                <div class="text-lg font-semibold text-gray-700">
                    เอกสารขอความอนุเคราะห์
                </div>

                <div>

                    <input type="date" wire:model="searchDateIn" wire:change="filterByDate"
                        class="form-input" placeholder="ค้นหาตามวันที่เริ่มต้น" />
                </div>
                <div class="flex grid-cols-3 gap-2">
                    <button type="button"
                        class="w-full px-4 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto"
                        wire:click=openModal @click="show = true">
                        CREATE
                    </button>

                    <a x-data="{ showModal: false, start: '', end: '' }">
                        <!-- ปุ่มเปิด Modal -->
                        <button @click="showModal = true"
                            class="w-full px-4 py-2 font-semibold text-white truncate transition duration-200 ease-in-out bg-green-500 rounded-lg shadow-md hover:bg-green-600 md:w-auto">
                            <i class="fa-solid fa-file-excel"></i> Export Excel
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
                                    @submit.prevent="showModal = false; setTimeout(() => {window.location.href = `/export-aids?start_date=${start}&end_date=${end}`;}, 200); "class="p-6 space-y-4">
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
                    </a>

                    <!-- ปุ่ม กลับ -->
                    <a href="{{ url('/cardaid') }}"
                        class="flex items-center justify-center w-full px-2 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-400 rounded-lg shadow-md hover:bg-gray-600 md:w-auto">
                        <i class="text-xl leading-none fa-solid fa-table-cells-large"></i>
                    </a>
                </div>
            </div>


            <!-- Card View สำหรับมือถือ -->

            <div class="grid gap-2 mt-2 md:hidden font-anuphan">
                @foreach ($aids as $aid)
                    <div x-data="{ open: false }" class="bg-white border rounded-lg shadow">
                        <!-- หัวข้อ Card -->
                        <button @click="open = !open"
                            class="flex items-center justify-between w-full gap-2 px-4 py-3 text-left rounded-lg font-anuphan focus:outline-none bg-blue-50 hover:bg-blue-100">

                            <div class="flex items-center w-full gap-4">
                                <!-- Image -->
                                <div class="flex items-center">
                                    <div class="">
                                        <div class="text-sm font-medium font-semibold text-blue-700">
                                            {{ $aid->code_aid }} - {{ $aid->title_aid }}
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </button>
                        <div x-show="open" x-collapse class="px-4 pb-4 mt-2 text-sm text-gray-700 font-anuphan">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-gray-700">รหัสเอกสาร</span>
                                <span class="font-medium text-blue-600">{{ $aid->code_aid }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="font-medium font-semibold text-gray-600 ">วันที่รับเข้า</span>
                                <span>{{ \Carbon\Carbon::parse($aid->date_in)->format('d/m/Y') }}</span>
                            </div>

                            <div class="text-gray-700">
                                <span class="font-medium font-semibold">เรื่อง:</span> {{ $aid->title_aid }}
                            </div>

                            <div class="text-gray-700">
                                <span class="font-medium font-semibold">รายการ:</span> {{ $aid->list_aid }}
                            </div>

                            <div class="text-gray-700">
                                <span class="font-medium font-semibold">หน่วยงาน:</span> {{ $aid->agency_aid }}
                            </div>

                            <div class="flex justify-between">
                                <span class="font-medium font-semibold text-gray-600">จำนวน </span>
                                <span>{{ number_format($aid->amount_aid, 2) }} บาท</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="font-medium font-semibold text-gray-600">วันที่มอบ</span>
                                <span>{{ \Carbon\Carbon::parse($aid->date_out)->format('d/m/Y') }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="font-medium font-semibold text-gray-600">สถานะ</span>
                                @if ($aid->status_aid == 'รออนุมัติ')
                                    <span class="font-semibold text-yellow-600">รออนุมัติ</span>
                                @elseif ($aid->status_aid == 'อนุมัติ')
                                    <span class="font-semibold text-green-600">อนุมัติ</span>
                                @else
                                    <span class="font-semibold text-red-600">ไม่อนุมัติ</span>
                                @endif
                            </div>

                            <div class="flex justify-end gap-4 pt-2 mt-2 border-t">
                                @if ($aid->file_aid)
                                    <a href="{{ asset('storage/' . $aid->file_aid) }}" target="_blank"
                                        title="ดูไฟล์" class="text-blue-500"><i class="fa-solid fa-eye"></i></a>
                                @endif

                                @if ($aid->image_aid)
                                    <a href="{{ asset('storage/' . $aid->image_aid) }}" target="_blank"
                                        title="ดูรูป" class="text-blue-500"><i class="fa-solid fa-image"></i></a>
                                @endif

                                <button wire:click="editDocAid({{ $aid->id }})" title="แก้ไข"
                                    class="text-yellow-500"><i class="fa-solid fa-pen-to-square"></i></button>
                                <button wire:click="confirmDelete({{ $aid->id }})" title="ลบ"
                                    class="text-red-500"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                @endforeach
                <!-- Pagination -->
                <div class="mt-4">
                    {{ $aids->links() }}
                </div>
            </div>

        </div>
    </div>


    <!-- Model ADD DocAid -->
    <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
        <form class="form " wire:submit.prevent="{{ $edit ? 'updateDocAid' : 'saveDocAid' }}" id="myForm">
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="code_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        รหัสเอกสาร
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="code_aid" name="code_aid" wire:model="code_aid" required />
                    </div>
                </div>

                <div class="">
                    <label for="date_in"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่รับเข้า
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_in" name="date_in" wire:model="date_in" required />
                    </div>
                </div>
                <div class="">
                    <label for="date_doc"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่เอกสาร
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_doc" name="date_doc" wire:model="date_doc" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="title_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        เรื่อง
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="title_aid" name="title_aid" wire:model="title_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="list_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        รายการ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="list_aid" name="list_aid" wire:model="list_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="agency_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หน่วยงานที่ขอรับการสนับสนุน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="agency_aid" name="agency_aid" wire:model="agency_aid" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="group_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        กลุ่มเอกสาร
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="group_aid" name="group_aid" wire:model="group_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="โรงเรียน">โรงเรียน </option>
                            <option class="" value="วัด">วัด </option>
                            <option class="" value="งานราชการ">งานราชการ </option>
                            <option class="" value="อื่นๆ">อื่นๆ</option>
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="amount_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        จํานวนเงิน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="amount_aid" name="amount_aid" wire:model="amount_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="date_out"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่มอบ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_out" name="date_out" wire:model="date_out" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="user_receive"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        ลงชื่อผู้รับเข้า
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="user_receive" name="user_receive" wire:model="user_receive" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="type_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หมวดหมู่
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="type_aid" name="type_aid" wire:model="type_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="น้ำดื่ม">น้ำดื่ม </option>
                            <option class="" value="เงินสนับสนุน">เงินสนับสนุน </option>
                            <option class="" value="สนับสนุนรถแห่">สนับสนุนรถแห่ </option>
                            <option class="" value="สนับสนุนเสื้อ">สนับสนุนเสื้อ </option>
                            <option class="" value="อื่นๆ">อื่นๆ</option>
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="status_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        สถานะของเอกสาร
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="status_aid" name="status_aid" wire:model="status_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="อนุมัติ">อนุมัติ </option>
                            <option class="" value="ไม่อนุมัติ">ไม่อนุมัติ </option>
                            <option class="" value="รออนุมัติ">รออนุมัติ </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="user_dept"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        ลงชื่อผู้รับฝ่าย
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="user_dept" name="user_dept" wire:model="user_dept" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="remark"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หมายเหตุ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="remark" name="remark" wire:model="remark" required />
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="file_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        อัปโหลดไฟล์เอกสาร
                    </label>
                    <input type="file" id="file_aid" name="file_aid" wire:model="file_aid"
                        class="w-full font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500" />
                    @error('file_aid')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div class="">
                    <label for="image_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        อัปโหลดไฟล์รูปภาพประกอบ
                    </label>
                    <input type="file" id="image_aid" name="image_aid" wire:model="image_aid"
                        class="w-full font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500" />
                    @error('image_aid')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="flex items-center justify-end px-4 py-3 text-right bg-gray-50 sm:px-6">
                <button type="submit"
                    class="text-white transition duration-200 rounded-lg shadow-md btn bg-primary hover:bg-primary-700">
                    {{ $edit ? ' Update ' : ' Save ' }}
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Model EDIT DocAid -->
    <x-modal title="กรอกข้อมูล" wire:model="showEdit" maxWidth="4xl" zIndex="20" closeModal="closeModal">
        <form class="form " wire:submit.prevent={{ $edit ? 'updateDocAid' : 'saveDocAid' }} id="myForm">
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="code_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        รหัสเอกสาร
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="code_aid" name="code_aid" wire:model="code_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="date_in"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่รับเข้า
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_in" name="date_in" wire:model="date_in" required />
                    </div>
                </div>
                <div class="">
                    <label for="date_doc"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่เอกสาร
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_doc" name="date_doc" wire:model="date_doc" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="title_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        เรื่อง
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="title_aid" name="title_aid" wire:model="title_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="list_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        รายการ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="list_aid" name="list_aid" wire:model="list_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="agency_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หน่วยงานที่ขอรับการสนับสนุน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="agency_aid" name="agency_aid" wire:model="agency_aid" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="group_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        กลุ่มเอกสาร
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="group_aid" name="group_aid" wire:model="group_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="โรงเรียน">โรงเรียน </option>
                            <option class="" value="วัด">วัด </option>
                            <option class="" value="งานราชการ">งานราชการ </option>
                            <option class="" value="อื่นๆ">อื่นๆ</option>
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="amount_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        จํานวนเงิน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="amount_aid" name="amount_aid" wire:model="amount_aid" required />
                    </div>
                </div>
                <div class="">
                    <label for="date_out"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        วันที่มอบ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="date_out" name="date_out" wire:model="date_out" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="user_receive"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        ลงชื่อผู้รับเข้า
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="user_receive" name="user_receive" wire:model="user_receive" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="type_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หมวดหมู่
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="type_aid" name="type_aid" wire:model="type_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="น้ำดื่ม">น้ำดื่ม </option>
                            <option class="" value="เงินสนับสนุน">เงินสนับสนุน </option>
                            <option class="" value="สนับสนุนรถแห่">สนับสนุนรถแห่ </option>
                            <option class="" value="สนับสนุนเสื้อ">สนับสนุนเสื้อ </option>
                            <option class="" value="อื่นๆ">อื่นๆ</option>
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="status_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        สถานะของเอกสาร
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-list-ol"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="status_aid" name="status_aid" wire:model="status_aid" required>
                            <option selected value="">เลือก...</option>
                            <option class="" value="อนุมัติ">อนุมัติ </option>
                            <option class="" value="ไม่อนุมัติ">ไม่อนุมัติ </option>
                            <option class="" value="รออนุมัติ">รออนุมัติ </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="user_dept"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        ลงชื่อผู้รับฝ่าย
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="user_dept" name="user_dept" wire:model="user_dept" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="">
                    <label for="remark"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        หมายเหตุ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="remark" name="remark" wire:model="remark" required />
                    </div>
                </div>
            </div>


            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="file_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        อัปโหลดไฟล์เอกสาร
                    </label>
                    <input type="file" id="file_aid" name="file_aid" wire:model="file_aid"
                        class="w-full font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500" />
                    @error('file_aid')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="">
                    <label for="image_aid"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                        อัปโหลดไฟล์รูปภาพประกอบ
                    </label>
                    <input type="file" id="image_aid" name="image_aid" wire:model="image_aid"
                        class="w-full font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500" />
                    @error('image_aid')
                        <span class="text-sm text-red-500">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end px-4 py-3 text-right bg-gray-50 sm:px-6">
                <button type="submit"
                    class="text-white transition duration-200 rounded-lg shadow-md btn bg-primary hover:bg-primary-700">
                    {{ $edit ? ' Update' : ' Save' }}
                </button>
            </div>
        </form>
    </x-modal>
</div>
