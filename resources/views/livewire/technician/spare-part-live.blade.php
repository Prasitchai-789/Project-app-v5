<div>
    @include('layouts.root/page-title', ['subtitle' => 'ผลิตและวิศวกรรม', 'title' => 'Spare Parts'])
    <div class="grid grid-cols-1 gap-6 mt-2 lg:grid-cols-2 card">
        <!-- Image Section -->
        <div class="flex justify-center p-4">

            <div class="relative w-full max-w-full overflow-hidden rounded-lg shadow-md">
                <img src="{{ $sparePart->photo_spare ? asset('storage/'.$sparePart->photo_spare) : asset('images/user/picture.png') }}"
                    alt="Spare part image" class="object-cover w-full h-full md:h-80">
                <div class="absolute inset-0 bg-gradient-to-t from-blue-600 to-transparent opacity-20"></div>
            </div>
        </div>

        <!-- Information Section -->
        <div class="p-6 bg-white rounded-lg font-anuphan">
            <div class="flex justify-between">
                <h3 class="mb-4 text-xl font-semibold text-center text-gray-800 font-anuphan">ข้อมูล Spare parts</h3>
                <a href="{{ url()->previous() }}"
                    class="flex items-center px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">
                    <i class="mr-1 bi bi-arrow-left-short"></i> Back
                </a>
            </div>



            <div class="space-y-4">
                <div class="flex">
                    <span class="w-32 text-lg font-bold text-gray-600">รายการ</span>
                    <span class="text-lg font-bold text-gray-900">: {{ $sparePart->name_spare }}</span>
                </div>
                <!-- Information Grid -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Column 1 -->
                    <div class="space-y-3">

                        <div class="flex">
                            <span class="w-32 font-semibold text-gray-700 text-[15px]">ยี่ห้อ (Brand)</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->brand_spare }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">แบบ (Type)</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->type_spare }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">รุ่น (Model)</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->model_spare }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">หมายเลข</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->number_spare
                                }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">ขนาด</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->size_spare }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">สารหล่อลื่น</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->lubricant }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">KW</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->kw_spare }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">จำนวน</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->quantity_spare
                                }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">จำนวนครั้งการซ่อม</span>
                            <span class="text-gray-900 text-[15px] font-semibold">: {{ $sparePart->breakdown_spare
                                }}</span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">สถานะ</span>
                            <span class="text-gray-900 text-[15px] font-semibold">:
                                @if ($sparePart->status_spare == 1)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor"
                                        viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                    ปกติ
                                </span>
                                @elseif ($sparePart->status_spare == 2)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor"
                                        viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                    แจ้งซ่อม
                                </span>
                                @elseif ($sparePart->status_spare == 3)
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-red-400" fill="currentColor"
                                        viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                    ยกเลิก
                                </span>
                                @endif
                            </span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">แผนการบำรุงรักษา</span>
                            <span class="text-gray-900 text-[15px]">:
                                @if ($sparePart->plan_spare)
                                @php
                                $plan_spare = $sparePart->plan_spare;
                                $plan_startDate = Carbon\Carbon::now();
                                $plan_endDate = Carbon\Carbon::parse($plan_spare);
                                $daysDifference = $plan_startDate->diffInDays($plan_endDate);

                                if ($daysDifference < 1) { $status=3; } elseif ($daysDifference < 7) { $status=2; } else
                                    { $status=1; } @endphp @if ($status==1) <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor"
                                        viewBox="0 0 8 8">
                                        <circle cx="4" cy="4" r="3" />
                                    </svg>
                                    {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                            </span>
                            @elseif ($status == 2)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor"
                                    viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                            </span>
                            @elseif ($status == 3)
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-red-400" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                            </span>
                            @endif
                            @else
                            <span class="text-gray-500">ไม่มีข้อมูล</span>
                            @endif
                            </span>
                        </div>
                        <div class="flex">
                            <span class="w-32 font-medium text-gray-700 text-[15px]">เริ่มใช้งาน</span>
                            <span class="text-gray-900 text-[14px] font-semibold">:
                                @if($sparePart->start_spare)
                                {{ \Carbon\Carbon::parse($sparePart->start_spare)->translatedFormat('j F Y') }}
                                @else
                                <span class="text-gray-500">ไม่ระบุวันที่</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
