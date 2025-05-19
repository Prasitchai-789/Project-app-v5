<div>
    @include('layouts.root/page-title', ['subtitle' => 'ผลิตและวิศวกรรม', 'title' => 'ข้อมูลเครื่องจักร'])

    <div class="font-anuphan">



        <!-- Machinery Info Section -->
        <div class="p-6 mb-2 bg-white rounded-lg shadow-md">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                <!-- Machinery Image -->
                <div class="flex justify-center md:col-span-1">
                    <div class="relative w-full h-64 overflow-hidden rounded-lg">
                        <img src="{{ $machinery->photo_machinery ? asset('storage/' . $machinery->photo_machinery) : asset('images/user/picture.png') }}"
                            alt="machinery image" class="object-cover w-full h-full">
                        <div class="absolute inset-0 bg-gradient-to-t from-blue-500 to-transparent opacity-20">
                        </div>
                    </div>
                </div>

                <!-- Machinery Details -->
                <div class="md:col-span-3">
                    <div class="flex justify-end">
                        <a href="{{ route('machinery') }}"
                            class="flex items-center px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">
                            <i class="mr-1 bi bi-arrow-left-short"></i> Back
                        </a>
                    </div>
                    <h3 class="mb-4 text-xl font-semibold text-center text-gray-800">ข้อมูลเครื่องจักร</h3>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">ชื่อเครื่องจักร:</span>
                            <span class="text-gray-900">{{ $machinery->name_machinery }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">หมายเลขเครื่องจักร:</span>
                            <span class="text-gray-900">{{ $machinery->number_machinery }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">ทะเบียนเครื่องจักร:</span>
                            <span class="text-gray-900">{{ $machinery->register_machinery }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">ลักษณะงาน:</span>
                            <span class="text-gray-900">{{ $machinery->job_machinery }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">หน่วยงาน:</span>
                            <span class="text-gray-900">{{ $machinery->agency_machinery }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">เริ่มใช้งาน:</span>
                            <span class="text-gray-900">
                                @if ($machinery->start_machinery)
                                {{ \Carbon\Carbon::parse($machinery->start_machinery)->translatedFormat('j F Y') }}
                                @else
                                ไม่ระบุวันที่
                                @endif
                            </span>
                        </div>
                        <div class="flex items-start">
                            <span class="w-32 font-medium text-gray-700">สถานะ:</span>
                            <span class="text-gray-900">
                                @if ($machinery->status_machinery == 1)
                                <span
                                    class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">ปกติ</span>
                                @else
                                <span
                                    class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">ชำรุด</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spare Parts Section -->
        <div class="p-6 bg-white rounded-lg shadow-md">
            <div class="flex flex-wrap items-center justify-between">
                <h3 class="mb-6 text-xl font-semibold text-center text-gray-800">รายการอะไหล่</h3>
                <div class="flex mb-2 space-x-2">
                    <button wire:click='addSparePart'
                        class="px-4 py-2 text-white bg-blue-500 rounded-md hover:bg-blue-600" data-bs-toggle="modal"
                        data-bs-target="#sparePartModal">
                        CREATE
                    </button>
                </div>
            </div>


            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                ลำดับ</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                รายการ</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                ยี่ห้อ</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                รุ่น</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                หมายเลข</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                ขนาด</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                สถานะ</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                แผนบำรุงรักษา</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                จำนวนการซ่อม</th>
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($spareParts as $sparePart)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-center whitespace-nowrap">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $sparePart->name_spare }}</td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">{{ $sparePart->brand_spare }}</td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">{{ $sparePart->model_spare }}</td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">{{ $sparePart->number_spare }}</td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">{{ $sparePart->size_spare }}</td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if ($sparePart->status_spare == 1)
                                <span
                                    class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">ปกติ</span>
                                @elseif ($sparePart->status_spare == 2)
                                <span
                                    class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">แจ้งซ่อม</span>
                                @elseif ($sparePart->status_spare == 3)
                                <span
                                    class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">ยกเลิก</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if ($spareParts->isNotEmpty())
                                @php
                                $plan_spare = $sparePart->plan_spare;
                                $plan_startDate = Carbon\Carbon::now();
                                $plan_endDate = Carbon\Carbon::parse($plan_spare);
                                $daysDifference = $plan_startDate->diffInDays($plan_endDate);

                                if ($daysDifference < 1) { $status=3; } elseif ($daysDifference < 7) { $status=2; } else
                                    { $status=1; } @endphp @if ($status==1) <span
                                    class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded flex items-center">
                                    <i class="mr-1 bi bi-check-circle"></i>
                                    @if ($sparePart->plan_spare)
                                    {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y') }}
                                    @else
                                    ไม่ระบุวันที่
                                    @endif
                                    </span>
                                    @elseif ($status == 2)
                                    <span
                                        class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded flex items-center">
                                        <i class="mr-1 bi bi-exclamation-triangle"></i>
                                        @if ($sparePart->plan_spare)
                                        {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                        }}
                                        @else
                                        ไม่ระบุวันที่
                                        @endif
                                    </span>
                                    @elseif ($status == 3)
                                    <span
                                        class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded flex items-center">
                                        <i class="mr-1 bi bi-x-circle"></i>
                                        @if ($sparePart->plan_spare)
                                        {{ \Carbon\Carbon::parse($sparePart->plan_spare)->translatedFormat('j F Y')
                                        }}
                                        @else
                                        ไม่ระบุวันที่
                                        @endif
                                    </span>
                                    @endif
                                    @else
                                    <p>ไม่มีข้อมูล</p>
                                    @endif
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap"></td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="flex justify-center space-x-2">
                                    <a href="{{ route('spare-part', ['sparePartId' => $sparePart->id]) }}"
                                        class="text-blue-500 hover:text-blue-700">
                                        <i class="text-lg bi bi-eye"></i>
                                    </a>
                                    <a href="#" wire:click='confirmEdit({{ $sparePart->id }})' data-bs-toggle="modal"
                                        data-bs-target="#sparePartModal" class="text-yellow-500 hover:text-yellow-700">
                                        <i class="text-lg bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" wire:click='confirmDelete({{ $sparePart->id }})'
                                        class="text-red-500 hover:text-red-700">
                                        <i class="text-lg bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    {{-- <div wire:ignore.self class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
        aria-modal="true" id="sparePartModal">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true"
                data-bs-backdrop="static" data-bs-keyboard="false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div
                class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="px-4 pt-5 pb-4 bg-white sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">
                                กรอกแบบฟอร์ม
                            </h3>

                            <form wire:submit.prevent="{{ $edit ? 'updateSparePart' : 'saveSparePart' }}" class="mt-4">
                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <!-- Form Fields -->
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">รายการ</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-list-check"></i>
                                            </div>
                                            <input type="text" wire:model="name_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">ยี่ห้อ</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-app-indicator"></i>
                                            </div>
                                            <input type="text" wire:model="brand_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">แบบ (Type)</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-cpu"></i>
                                            </div>
                                            <input type="text" wire:model="type_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">รุ่น</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-pc-horizontal"></i>
                                            </div>
                                            <input type="text" wire:model="model_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">หมายเลข</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-memory"></i>
                                            </div>
                                            <input type="text" wire:model="number_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">ขนาด</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-aspect-ratio"></i>
                                            </div>
                                            <input type="text" wire:model="size_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">สารหล่อหลื่น</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-funnel-fill"></i>
                                            </div>
                                            <input type="text" wire:model="lubricant"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">KW</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-device-ssd"></i>
                                            </div>
                                            <input type="text" wire:model="kw_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">จำนวน</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-device-ssd"></i>
                                            </div>
                                            <input type="text" wire:model="quantity_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">สถานะ</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-stack"></i>
                                            </div>
                                            <select wire:model="status_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                <option value="">เลือก...</option>
                                                <option value="1">ปกติ</option>
                                                <option value="2">แจ้งซ่อม</option>
                                                <option value="3">ยกเลิก</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">แผนการบำรุงรักษา</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-calendar2-week"></i>
                                            </div>
                                            <input type="date" wire:model="plan_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        </div>
                                    </div>

                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700">เริ่มใช้งาน</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-calendar-event"></i>
                                            </div>
                                            <input type="date" wire:model="start_spare"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                        </div>
                                        @error('start_spare')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">หมายเหตุ</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div
                                                class="absolute inset-y-0 left-0 flex items-start pt-3 pl-3 pointer-events-none">
                                                <i class="text-blue-500 bi bi-file-earmark-text"></i>
                                            </div>
                                            <textarea wire:model="remark_spare" rows="3"
                                                class="block w-full pl-10 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                                        </div>
                                        @error('remark_spare')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700">อัพโหลดภาพ</label>
                                        <div class="flex items-center mt-1">
                                            <div class="relative">
                                                <div
                                                    class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                    <i class="text-green-500 bi bi-image"></i>
                                                </div>
                                                <input type="file" wire:model="photo_spare"
                                                    class="block w-full pl-10 border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                            </div>
                                            @error('photo_spare.*')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div wire:loading wire:target="photo_spare" class="mt-2 text-sm text-gray-500">
                                            Uploading...
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-end mt-6">
                                    <button type="button"
                                        class="px-4 py-2 mr-2 font-bold text-gray-800 bg-gray-300 rounded hover:bg-gray-400"
                                        data-bs-dismiss="modal">
                                        ยกเลิก
                                    </button>
                                    <button type="submit" wire:loading.attr="disabled"
                                        class="flex items-center px-4 py-2 font-bold text-white bg-blue-500 rounded hover:bg-blue-700">
                                        <i class="mr-2 bi bi-save"></i> {{ $edit ? 'แก้ไข' : 'บันทึก' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

</div>
