<div>
    @include('layouts.root/page-title', [
        'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
        'title' => 'บันทึกเอกสารรับเข้า',
    ])
    <div class="hidden lg:block ">
        <div class="page-header font-anuphan">
            <div class="w-full p-5 bg-white rounded-lg shadow-lg font-anuphan">
                <!-- Start Create Modal -->
                <div class="rounded-lg ">
                    <div
                        class="flex grid flex-col grid-cols-2 gap-3 md:flex-row md:items-center md:justify-end font-anuphan">

                        <!-- ข้อมูลเอกสารเพิ่มเติม -->
                        <div class="text-xl font-semibold text-gray-700 md:justify-start">
                            เอกสารขอความอนุเคราะห์
                        </div>

                        <!-- ปุ่ม CREATE -->
                        <div class="flex items-center gap-2 md:justify-end">
                            <!-- วันที่เริ่มต้น -->
                            <div>
                                <input type="date" wire:model="searchDateIn" wire:change="filterByDate"
                                    class="form-input" placeholder="ค้นหาตามวันที่เริ่มต้น" />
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
                            </div>
                            <!-- ปุ่ม กลับ -->
                            <a href="{{ url('/docaid') }}"
                                class="flex items-center justify-center w-full px-4 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-400 rounded-lg shadow-md hover:bg-gray-600 md:w-auto">
                                <i class="text-xl leading-none fa-solid fa-list-ul"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- End Create Modal -->

                <div class="grid grid-cols-4 gap-2 py-2 text-end font-anuphan ">

                    @foreach ($cards as $card)
                        <div class="shadow-md card font-anuphan">
                            <img class=" h-[180px] rounded-t object-cover object-center"
                                src="{{ asset('storage/' . $card->image_aid) }}" alt="รูปภาพ"
                                class="w-32 h-auto rounded" />

                            <div class="card-body">
                                <h3 class="font-bold truncate text-md text-default-800">{{ $card->title_aid }}</h3>
                                <p class="mt-1 text-default-500 truncate-2-lines h-[40px] overflow-hidden">
                                    {{ $card->list_aid }}</p>
                                <div class="grid grid-cols-2 gap-2 ">
                                    <p class="mt-4 font-semibold text-start">วันที่มอบ {{ $card->date_out }} </p>

                                    <a href="{{ route('aid.detail', ['detailId' => $card->id]) }}">
                                        <button class="mt-2 text-white btn bg-primary ">
                                            รายละเอียด <i class="ml-2 fa fa-arrow-right"></i>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="">
                    {{ $cards->links() }}
                </div>
            </div>
        </div>

    </div>


    <div class="lg:hidden">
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
                                        <i class="fa-solid fa-xmark"></i></button>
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
                    <a href="{{ url('/docaid') }}"
                        class="flex items-center justify-center w-full px-2 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-400 rounded-lg shadow-md hover:bg-gray-600 md:w-auto">
                        <i class="text-xl leading-none fa-solid fa-table-cells-large"></i>
                    </a>
                </div>
            </div>

            <!-- การ์ดรายการ -->
            <div class="grid grid-cols-1 gap-4 mt-4">
                @foreach ($cards as $card)
                    <div class="overflow-hidden bg-white rounded-lg shadow-md">
                        <img src="{{ asset('storage/' . $card->image_aid) }}" alt="รูปภาพ"
                            class="object-cover w-full h-48">

                        <div class="p-3">
                            <h3 class="font-bold text-gray-800 text-md">{{ $card->title_aid }}</h3>
                            <p class="mt-1 text-sm text-gray-500 line-clamp-2">
                                {{ $card->list_aid }}
                            </p>
                            <p class="mt-2 text-sm font-semibold text-gray-600">วันที่มอบ {{ $card->date_out }}</p>

                            <a href="{{ route('aid.detail', ['detailId' => $card->id]) }}">
                                <button
                                    class="w-full px-4 py-2 mt-3 text-white transition rounded-md bg-primary hover:bg-blue-600">
                                    รายละเอียด <i class="ml-2 fa fa-arrow-right"></i>
                                </button>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $cards->links() }}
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
