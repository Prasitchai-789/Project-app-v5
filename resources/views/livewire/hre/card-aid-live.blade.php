<div>
    @include('layouts.root/page-title', [ 'subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'บันทึกเอกสารรับเข้า',])
    <div class="hidden lg:block ">
        <div class="page-header font-anuphan">
            <div class="w-full p-5 bg-white rounded-lg shadow-lg font-anuphan">
                <div class="rounded-lg ">
                    <div class="flex grid flex-col grid-cols-2 gap-3 md:flex-row md:items-center md:justify-end font-anuphan">
                        <div class="text-xl font-semibold text-gray-700 md:justify-start">
                            เอกสารขอความอนุเคราะห์
                        </div>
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
                            src="{{ asset('storage/' . $card->image_aid) }}" alt="รูปภาพ" class="w-32 h-auto rounded" />

                        <div class="card-body">
                            <h3 class="font-bold text-blue-800 truncate text-md">{{ $card->title_aid }}</h3>
                            <p class="mt-1 text-default-500 truncate-2-lines h-[40px] overflow-hidden">
                                {{ $card->list_aid }}</p>
                            <div class="grid grid-cols-2 gap-2 ">
                                <p class="mt-4 font-semibold text-start">มอบวันที่ {{  \Carbon\Carbon::parse($card->date_out)->format('d/m/Y')}} </p>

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
                    {{ $cards->links('vendor.livewire.custom-pagination') ?? '' }}
                </div>
            </div>
        </div>

    </div>


    <div class="lg:hidden">
        <!-- โค้ดเวอร์ชันมือถือ - แสดงเฉพาะจอเล็ก -->
        <div class="w-full p-4 bg-white rounded-lg shadow-lg font-anuphan">
            <!-- ส่วนหัว -->
            <div class="flex flex-col gap-3 p-4 bg-white rounded-lg shadow-md">
                <div class="text-lg font-semibold text-gray-700">
                    เอกสารขอความอนุเคราะห์
                </div>
                <div>

                    <input type="date" wire:model="searchDateIn" wire:change="filterByDate" class="form-input"
                        placeholder="ค้นหาตามวันที่เริ่มต้น" />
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
                    <img src="{{ asset('storage/' . $card->image_aid) }}" alt="รูปภาพ" class="object-cover w-full h-48">

                    <div class="p-3">
                        <h3 class="font-bold text-blue-800 text-md">{{ $card->title_aid }}</h3>
                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">
                            {{ $card->list_aid }}
                        </p>
                        <p class="mt-2 text-sm font-semibold text-gray-600">มอบวันที่ {{  \Carbon\Carbon::parse($card->date_out)->format('d/m/Y')}} </p>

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

            {{-- <div class="mt-4">
                {{ $cards->links('vendor.livewire.custom-pagination') ?? '' }}
            </div> --}}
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
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Document File -->
                    <div>
                        <label for="file_aid" class="block text-sm font-medium text-gray-700">อัปโหลดไฟล์เอกสาร <span
                                class="text-red-500">*</span></label>
                        <input type="file" id="file_aid" wire:model="file_aid"
                            class="block w-full mt-1 text-sm text-gray-900 border border-gray-300 border-gray-500 rounded-md rounded-lg shadow-sm cursor-pointer focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        @error('file_aid') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Image File -->
                    <div>
                        <label for="image_aid"
                            class="block text-sm font-medium text-gray-700">อัปโหลดไฟล์รูปภาพประกอบ</label>
                        <input type="file" id="image_aid" wire:model="image_aid"
                            class="block w-full mt-1 text-sm text-gray-900 border border-gray-300 border-gray-500 rounded-md rounded-lg shadow-sm cursor-pointer focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        @error('image_aid') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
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
