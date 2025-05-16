<div>
    @include('layouts.root/page-title', [
    'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
    'title' => 'บันทึกเอกสารรับเข้า',
    ])

    <div class="hidden lg:block">
        <div class="page-header">
            <div class="w-full h-[660px] p-5 bg-white rounded-lg shadow-lg ">
                <!-- Start Create Modal -->
                <div class="mb-4 rounded-lg ">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between font-anuphan">
                        <div class="text-xl font-semibold text-gray-700">
                            ข้อมูลเอกสารเพิ่มเติม {{ $detailId->code_aid }}
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/cardaid') }}"
                                class="px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-500 rounded-lg shadow-md hover:bg-gray-600">
                                ← กลับ
                            </a>
                        </div>
                    </div>
                </div>

                <!-- End Create Modal -->
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <div class="">
                        <div class="grid grid-cols-1 px-5 text-lg font-bold text-blue-700 font-anuphan">
                            <div><i class="fa-solid fa-list"></i> {{ $detailId->title_aid }}</div>
                        </div>
                        <div
                            class="grid grid-cols-1 md:grid-cols-2 gap-2 p-6 bg-white rounded-2xl shadow-xl font-anuphan text-[15px] text-gray-800 h-auto">
                            <!-- กล่องซ้าย -->
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <i class="text-blue-500 fa-solid fa-file-lines"></i>
                                    <span class="font-semibold">รหัสเอกสาร:</span>
                                    <span>{{ $detailId->code_aid }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="text-purple-500 fa-solid fa-calendar-days"></i>
                                    <span class="font-semibold">วันที่รับเข้า:</span>
                                    <span>{{ $detailId->date_aid }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="text-purple-500 fa-solid fa-calendar-days"></i>
                                    <span class="font-semibold">วันที่เอกสาร:</span>
                                    <span>{{ $detailId->date_doc }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="text-teal-500 fa-solid fa-user-large"></i>
                                    <span class="font-semibold">ผู้รับเข้า:</span>
                                    <span>{{ $detailId->employeeReceive->EmpName }}</span>
                                </div>
                            </div>

                            <!-- กล่องขวา -->
                            <div class="space-y-2">

                                <div class="flex items-center gap-2">
                                    <i class="text-pink-500 fa-solid fa-icons"></i>
                                    <span class="font-semibold">หมวด:</span>
                                    <span>{{ $detailId->group_aid }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="text-blue-500 fa-solid fa-toggle-off"></i>
                                    <span class="font-semibold">สถานะเอกสาร:</span>
                                    @if ($detailId->status_aid == 'รออนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-yellow-600">
                                        {{ $detailId->status_aid }}
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </span>
                                    @elseif ($detailId->status_aid == 'อนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-green-600">
                                        {{ $detailId->status_aid }}
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    @elseif ($detailId->status_aid == 'ไม่อนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-red-600">
                                        {{ $detailId->status_aid }}
                                        <i class="fa-solid fa-xmark-circle"></i>
                                    </span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-baht-sign text-amber-600"></i>
                                    <span class="font-semibold">จำนวนเงิน:</span>
                                    <span>{{ number_format($detailId->amount_aid, 2) }} บาท</span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="grid grid-cols-1 gap-2 w-full h-[360px] mt-2 p-5 bg-white rounded-lg shadow-lg font-anuphan font-bold ">
                            <div class="font-semibold text-lg h-[180px]"><i
                                    class="text-blue-600 fa-solid fa-circle-info"></i>
                                รายการ
                                <h4 class="text-sm font-semibold">{{ $detailId->list_aid }}</h4>
                            </div>

                            <div class="grid grid-cols-2 ">

                                <div class="text-lg font-bold ">
                                    <hr class="border-gray-200">
                                    <i class="mt-4 text-teal-600 fa-solid fa-user"></i> ฝ่ายรับผิดชอบ
                                    <h4 class="text-sm font-semibold">ชื่อ-นามสกุล :
                                        {{ $detailId->employee->EmpName }}</h4>
                                    <h4 class="text-sm font-semibold">ฝ่าย / แผนก : {{ $detailId->dept_aid }}</h4>
                                </div>
                                <div class="text-lg font-bold ">
                                    <hr class="border-gray-200">
                                    <i class="mt-4 text-red-600 fa-solid fa-triangle-exclamation"></i>
                                    หมายเหตุ <h4 class="text-sm font-semibold">
                                        {{ $detailId->remark }} </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid h-full grid-cols-1 gap-2 md:grid-cols-2 font-anuphan">

                        <!-- Card 1: ภาพประกอบ -->
                        <div class="overflow-hidden bg-white rounded-lg shadow-lg ">
                            <!-- Header -->
                            <div class="py-2 text-center text-white bg-blue-500 rounded-t-lg">
                                <h2 class="text-xl font-semibold">ภาพประกอบ</h2>
                            </div>
                            <!-- Content -->
                            <div class="flex justify-center p-4">
                                <img src="{{ asset('storage/' . $detailId->image_aid) }}" alt="Aid Image"
                                    class="object-cover rounded w-full h-[400px] max-w-md" />
                            </div>
                        </div>

                        <!-- Card 2: หนังสือขอความอนุเคราะห์ -->
                        <div class="overflow-hidden bg-white rounded-lg shadow-lg">
                            <!-- Header -->
                            <div class="py-2 text-center text-white bg-green-500 rounded-t-lg">
                                <h2 class="text-xl font-semibold">หนังสือขอความอนุเคราะห์</h2>
                            </div>
                            <!-- Content -->
                            <div class="flex justify-center p-4">
                                <iframe class="w-full h-[480px] max-w-md"
                                    src="{{ asset('storage/' . $detailId->file_aid) }}"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:hidden">
        <div class="page-header">
            <div class="w-full h-full p-5 bg-white rounded-lg shadow-lg">

                <!-- Start Create Modal -->
                <div class="mb-4 rounded-lg">
                    <div class="flex flex-col-col md:flex-row md:items-center md:justify-between gap-14 font-anuphan">
                        <!-- ข้อมูลเอกสารเพิ่มเติม -->
                        <div class="text-xl font-semibold text-gray-700">
                            ข้อมูลเอกสารเพิ่มเติม {{ $detailId->code_aid }}
                        </div>

                        <!-- ปุ่ม กลับ -->
                        <div class="flex items-center gap-2">
                            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/cardaid') }}"
                                class="px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-500 rounded-lg shadow-md hover:bg-gray-600">
                                ← กลับ
                            </a>
                        </div>
                    </div>
                </div>

                <!-- End Create Modal -->

                <!-- Document Details -->
                <div class="grid grid-cols-1 gap-4 mt-4">

                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-2 p-6 bg-white rounded-2xl shadow-xl font-anuphan text-[15px] text-gray-800">
                        <!-- กล่องซ้าย -->
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <i class="text-blue-500 fa-solid fa-list"></i>
                                <span class="font-semibold">เรื่อง:</span>
                                <span>{{ $detailId->title_aid }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="text-blue-500 fa-solid fa-file-lines"></i>
                                <span class="font-semibold">รหัสเอกสาร:</span>
                                <span>{{ $detailId->code_aid }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="text-purple-500 fa-solid fa-calendar-days"></i>
                                <span class="font-semibold">วันที่รับเข้า:</span>
                                <span>{{ $detailId->date_aid }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="text-purple-500 fa-solid fa-calendar-days"></i>
                                <span class="font-semibold">วันที่เอกสาร:</span>
                                <span>{{ $detailId->date_doc }}</span>
                            </div>

                        </div>

                        <!-- กล่องขวา -->
                        <div class="space-y-2">
                            <div class="flex items-center gap-2">
                                <i class="text-teal-500 fa-solid fa-user-large"></i>
                                <span class="font-semibold">ผู้รับเข้า:</span>
                                <span>{{ $detailId->employeeReceive->EmpName }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="text-pink-500 fa-solid fa-icons"></i>
                                <span class="font-semibold">หมวด:</span>
                                <span>{{ $detailId->group_aid }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="text-gray-500 fa-solid fa-toggle-off"></i>
                                <span class="font-semibold">สถานะเอกสาร:</span>
                                @if ($detailId->status_aid == 'รออนุมัติ')
                                <span class="flex items-center gap-1 font-medium text-yellow-600">
                                    {{ $detailId->status_aid }}
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                </span>
                                @elseif ($detailId->status_aid == 'อนุมัติ')
                                <span class="flex items-center gap-1 font-medium text-green-600">
                                    {{ $detailId->status_aid }}
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                @elseif ($detailId->status_aid == 'ไม่อนุมัติ')
                                <span class="flex items-center gap-1 font-medium text-red-600">
                                    {{ $detailId->status_aid }}
                                    <i class="fa-solid fa-xmark-circle"></i>
                                </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-baht-sign text-amber-600"></i>
                                <span class="font-semibold">จำนวนเงิน:</span>
                                <span>{{ number_format($detailId->amount_aid, 2) }} บาท</span>
                            </div>
                        </div>
                    </div>


                    <div class="grid grid-cols-1 gap-2 p-5 font-semibold bg-white rounded-lg shadow-lg font-anuphan">
                        <div class="text-lg font-semibold"><i class="text-blue-500 fa-solid fa-circle-info"></i>
                            รายการ
                            <h4 class="text-sm font-semibold">{{ $detailId->list_aid }}</h4>
                        </div>

                        <div class="grid grid-cols-1 gap-2">
                            <div class="text-lg font-semibold">
                                <hr class="border-gray-200"><i class="mt-2 text-teal-500 fa-solid fa-user"></i>
                                ฝ่ายรับผิดชอบ
                                <h4 class="text-sm font-semibold">ชื่อ-นามสกุล : {{ $detailId->employee->EmpName }}
                                </h4>
                                <h4 class="text-sm font-semibold">ฝ่าย / แผนก : {{ $detailId->dept_aid }}</h4>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-2">
                            <div class="text-lg font-semibold">
                                <hr class="border-gray-200"><i
                                    class="mt-2 text-red-500 fa-solid fa-triangle-exclamation"></i>
                                หมายเหตุ
                                <h4 class="text-sm font-semibold">{{ $detailId->remark }}</h4>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Media Cards -->
                <div class="grid grid-cols-1 gap-4 py-4 md:grid-cols-2 font-anuphan">

                    <!-- Card 1: ภาพประกอบ -->
                    <div class="overflow-hidden bg-white rounded-lg shadow-lg">
                        <!-- Header -->
                        <div class="py-2 text-center text-white bg-blue-500 rounded-t-lg">
                            <h2 class="text-xl font-semibold">ภาพประกอบ</h2>
                        </div>
                        <!-- Content -->
                        <div class="flex justify-center p-4">
                            <img src="{{ asset('storage/' . $detailId->image_aid) }}" alt="Aid Image"
                                class="object-cover w-full max-w-md rounded max-h-md" />
                        </div>
                    </div>

                    <!-- Card 2: หนังสือขอความอนุเคราะห์ -->
                    <div class="overflow-hidden bg-white rounded-lg shadow-lg">
                        <!-- Header -->
                        <div class="py-2 text-center text-white bg-green-500 rounded-t-lg">
                            <h2 class="text-xl font-semibold">หนังสือขอความอนุเคราะห์</h2>
                        </div>
                        <!-- Content -->
                        <div class="flex justify-center p-4">
                            <iframe class="w-full h-[480px] max-w-md"
                                src="{{ asset('storage/' . $detailId->file_aid) }}"></iframe>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>



</div>
