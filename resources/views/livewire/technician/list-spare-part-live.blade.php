<div>
    @include('layouts.root/page-title', ['subtitle' => 'ผลิตและวิศวกรรม', 'title' => 'Spare Parts'])
    <div class="hidden rounded-lg md:block">
        <div class="flex grid flex-col grid-cols-1 gap-3 mb-2 md:flex-row md:items-center md:justify-end font-anuphan">

            <div class="flex items-end justify-end">
                <!-- วันที่เริ่มต้น -->
                {{-- <div>
                    <input type="date" wire:model="searchDateIn" wire:change="filterByDate" class="form-input"
                        placeholder="ค้นหาตามวันที่เริ่มต้น" />
                </div> --}}

                <!-- ปุ่ม กลับ -->
                <a href="#" id="toggleButton" wire:click="toggleFilter"
                    class="{{ $filter ? '' : 'hidden' }}flex items-center justify-end w-full px-4 py-2 font-semibold text-white transition duration-200 ease-in-out bg-gray-400 rounded-lg shadow-md hover:bg-gray-600 md:w-auto">
                    <i class="text-xl leading-none fa-solid fa-list-ul {{ $filter ? 'hidden' : '' }}"></i>
                    <i class="text-xl leading-none fa-solid fa-grip {{ $filter ? '' : 'hidden' }}"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="hidden rounded-lg md:block">
        <div class="{{ $filter ? '' : 'hidden' }}">
            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto rounded-lg font-anuphan">
                    <table class="w-full border border-collapse">
                        <thead class="text-center text-white bg-green-600">
                            <tr class="font-prompt">
                                <th class="p-4">
                                    ลำดับ
                                </th>
                                <th>
                                    รายการ
                                </th>
                                <th>
                                    ยี่ห้อ
                                </th>
                                <th>
                                    รุ่น
                                </th>
                                <th class="min-w-[50px] max-w-[60px]">
                                    หมายเลข
                                </th>
                                <th>
                                    ขนาด
                                </th>
                                <th>
                                    สถานะ
                                </th>
                                <th>
                                    แผนบำรุงรักษา
                                </th>
                                <th>
                                    จำนวนการซ่อม
                                </th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($spareParts as $sparePart)
                            <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                                <td class="p-3.5 text-center">{{
                                    ($spareParts->firstItem() + $loop->index) }}</td>
                                <td class="">{{ $sparePart->name_spare }} </td>
                                <td class="text-start">
                                    {{ $sparePart->brand_spare}}
                                </td>
                                <td class="text-center">{{ $sparePart->model_spare }}</td>
                                <td class="text-center">{{ $sparePart->number_spare }}</td>
                                <td class="text-end">{{ $sparePart->size_spare }}</td>

                                <td class="text-center">
                                    @if ($sparePart->status_spare == 1)
                                    <span
                                        class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                        <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                        ใช้งาน
                                    </span>
                                    @else
                                    <span
                                        class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                        <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                        ซ่อม
                                    </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($sparePart->plan_spare)
                                    @php
                                    $plan_spare = $sparePart->plan_spare;
                                    $plan_startDate = Carbon\Carbon::now();
                                    $plan_endDate = Carbon\Carbon::parse($plan_spare);
                                    $daysDifference = $plan_startDate->diffInDays($plan_endDate);

                                    if ($daysDifference < 1) { $status=3; } elseif ($daysDifference < 7) { $status=2; }
                                        else { $status=1; } @endphp @if ($status==1) <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor"
                                            viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                                        </span>
                                        @elseif ($status == 2)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor"
                                                viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                            }}
                                        </span>
                                        @elseif ($status == 3)
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-red-400" fill="currentColor"
                                                viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                            }}
                                        </span>
                                        @endif
                                        @else
                                        <span class="text-gray-500">ไม่มีข้อมูล</span>
                                        @endif
                                </td>
                                <td class="text-start">{{ $sparePart->breakdown_spare }}</td>
                                <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                    <a href="{{ route('spare-part', ['sparePartId' => $sparePart->id]) }}">
                                        <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    <a href="javascript:void(0)" wire:click='confirmEdit({{ $sparePart->id }})'>
                                        <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    <a href="javascript:void(0)" wire:click='confirmDelete({{ $sparePart->id }})'>
                                        <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
            <!-- End Table -->
            <div class="flex m-3">
                {{ $spareParts->links('vendor.livewire.custom-pagination') ?? '' }}
            </div>
        </div>

        <div class="{{ $filter ? 'hidden' : '' }}">
            <div class="font-anuphan">
                <div class="grid grid-cols-4 gap-2 py-2 text-end font-anuphan ">

                    @foreach ($spareParts as $sparePart)
                    <div class="shadow-md card font-anuphan">
                        <img class=" h-[180px] rounded-t object-cover object-center"
                            src="{{ asset('storage/' . $sparePart->photo_spare) }}" alt="รูปภาพ"
                            class="w-32 h-auto rounded" />

                        <div class="card-body">
                            <h3 class="font-bold text-blue-800 truncate text-md">{{ $sparePart->name_spare }}</h3>
                            <p class="overflow-hidden text-sm text-default-500">
                                {{ $sparePart->brand_spare }}</p>
                            <div class="grid items-center grid-cols-2 gap-2">
                                <p class="font-semibold text-start">
                                    @if ($sparePart->plan_spare)
                                    @php
                                    $plan_spare = $sparePart->plan_spare;
                                    $plan_startDate = Carbon\Carbon::now();
                                    $plan_endDate = Carbon\Carbon::parse($plan_spare);
                                    $daysDifference = $plan_startDate->diffInDays($plan_endDate);

                                    if ($daysDifference < 1) { $status=3; } elseif ($daysDifference < 7) { $status=2; }
                                        else { $status=1; } @endphp @if ($status==1) <span
                                        class="inline-flex items-center px-2.5 py-2 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-green-400" fill="currentColor"
                                            viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                                        </span>
                                        @elseif ($status == 2)
                                        <span
                                            class="inline-flex items-center px-2.5 py-2 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor"
                                                viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                            }}
                                        </span>
                                        @elseif ($status == 3)
                                        <span
                                            class="inline-flex items-center px-2.5 py-2 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <svg class="-ml-0.5 mr-1.5 h-2 w-2 text-red-400" fill="currentColor"
                                                viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                            }}
                                        </span>
                                        @endif
                                        @else
                                        <span class="text-gray-500">ไม่มีข้อมูล</span>
                                        @endif
                                </p>

                                <a href="{{ route('spare-part', ['sparePartId' => $sparePart->id]) }}">
                                    <button class="py-1 text-white rounded-full btn bg-primary">
                                        รายละเอียด <i class="ml-2 fa fa-arrow-right"></i>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="">
                    {{ $spareParts->links('vendor.livewire.custom-pagination') ?? '' }}
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
            <form wire:submit.prevent="{{ $edit ? 'updateSparePart' : 'saveSparePart' }}" id="addSparePart"
                class="p-6 space-y-6 font-anuphan">
                <!-- Document Information -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- รายการ -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-layer-group"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="name_spare" name="name_spare" wire:model="name_spare" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="name_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                รายการ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('name_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ยี่ห้อ -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-list-ol"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="brand_spare" name="brand_spare" wire:model="brand_spare" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="brand_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ยี่ห้อ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('brand_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- แบบ (Type) -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-list-ol"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="type_spare" name="type_spare" wire:model="type_spare" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="type_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                แบบ (Type) <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('type_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- รุ่น -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-ticket
                            style=" font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="model_spare" name="model_spare" wire:model="model_spare"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="model_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                รุ่น
                            </label>
                        </div>
                        @error('model_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- หมายเลข -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-list-ol"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="number_spare" name="number_spare" wire:model="number_spare"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="number_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                หมายเลข
                            </label>
                        </div>
                        @error('number_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ขนาด -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-expand"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="size_spare" name="size_spare" wire:model="size_spare"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="size_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ขนาด
                            </label>
                        </div>
                        @error('size_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- สารหล่อลื่น -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-oil-can"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="lubricant" name="lubricant" wire:model="lubricant"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="lubricant"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                สารหล่อลื่น
                            </label>
                        </div>
                        @error('lubricant') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- KW -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-bolt"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="kw_spare" name="kw_spare" wire:model="kw_spare"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="kw_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                KW
                            </label>
                        </div>
                        @error('kw_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- จำนวน -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-calendar-days"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="quantity_spare" name="quantity_spare" wire:model="quantity_spare"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="quantity_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                จำนวน
                            </label>
                        </div>
                        @error('quantity_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- สถานะ -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-toggle-off"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="status_spare" name="status_spare" wire:model="status_spare" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="1">ปกติ</option>
                                <option value="2">แจ้งซ่อม</option>
                                <option value="3">ยกเลิก</option>
                            </select>
                            <label for="status_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                สถานะ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('status_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>


                </div>

                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- แผนการบำรุงรักษา -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-calendar-days"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="plan_spare" name="plan_spare" wire:model="plan_spare" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="plan_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                แผนการบำรุงรักษา <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('plan_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- เริ่มใช้งาน -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="text-blue-500 fa-solid fa-calendar-days"
                                style="font-size: 18px; vertical-align: middle;"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="start_spare" name="start_spare" wire:model="start_spare" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="start_spare"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เริ่มใช้งาน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('start_spare') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="mb-6 font-anuphan">
                    <!-- File Upload Container -->
                    <div class="space-y-2">
                        <label for="photo_spare" class="block text-sm font-medium text-gray-700">
                            อัปโหลดไฟล์รูปภาพประกอบ
                        </label>

                        <!-- Custom File Input -->
                        <div class="relative">
                            <label
                                class="flex flex-col items-center px-6 py-4 transition-colors duration-200 ease-in-out border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500">
                                <!-- Upload Icon -->
                                <div class="mb-3 text-blue-500 rounded-full bg-blue-50">
                                    <i class="text-xl fa-solid fa-cloud-arrow-up"></i>
                                </div>

                                <!-- Instruction Text -->
                                <div class="text-center">
                                    <p class="font-medium text-gray-700">
                                        คลิกเพื่ออัปโหลดหรือลากไฟล์มาวางที่นี่
                                    </p>
                                </div>

                                <!-- Hidden File Input -->
                                <input type="file" id="photo_spare" wire:model="photo_spare" {{--
                                    accept="image/jpeg,image/png" --}}
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" x-on:change="const file = $event.target.files[0];
                                if (file) {
                                    $dispatch('file-selected', {name: file.name});
                                }" />
                            </label>
                        </div>

                        <!-- Selected File Name -->
                        <div x-data="{ fileName: '' }" x-on:file-selected.window="fileName = $event.detail.name"
                            x-show="fileName || $wire.photo_spare"
                            class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                            <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                            <span x-text="fileName || ($wire.photo_spare && $wire.photo_spare.name) || ''"
                                class="truncate"></span>
                            <button x-show="fileName"
                                @click="fileName = ''; document.getElementById('photo_spare').value = ''"
                                class="ml-auto text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>

                        <!-- Error Message -->
                        @error('photo_spare')
                        <div class="flex items-center mt-1 text-sm text-red-600">
                            <i class="mr-1 fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                        @enderror
                    </div>

                    <!-- Uploading Indicator -->
                    <div wire:loading wire:target="photo_spare" class="mt-3">
                        <div class="flex items-center text-sm text-blue-600">
                            <div
                                class="w-4 h-4 mr-2 border-2 border-blue-600 rounded-full border-t-transparent animate-spin">
                            </div>
                            <span>กำลังอัปโหลด...</span>
                        </div>
                    </div>

                    <!-- Preview Uploaded File (after successful upload) -->
                    @if($photo_spare && is_string($photo_spare))
                    <div class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                        <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                        <span class="truncate">{{ basename($photo_spare) }}</span>
                        <button wire:click="removePhoto" class="ml-auto text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    @endif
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
