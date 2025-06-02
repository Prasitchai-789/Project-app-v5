<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'รายการคำขอลางาน'])
    <div class="hidden p-6 bg-white rounded-lg shadow-md md:block">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold"></h2>

            <div class="flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-x-4 sm:space-y-0 font-anuphan">
                <!-- Search -->
                <div class="relative w-full sm:max-w-sm">
                    <input wire:model.lazy="search" type="text" placeholder="ค้นหาพนักงาน..."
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
                    <select id="statusFilter" name="statusFilter" wire:model="statusFilter" wire:change="changeStatus"
                        class="w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm sm:w-auto focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="all">ทั้งหมด</option>
                        <option value="1000">รออนุมัติ</option>
                        <option value="1001">อนุมัติแล้ว</option>
                        <option value="1002">ปฏิเสธแล้ว</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="rounded-lg shadow-md bg-gray-50 font-anuphan">
                    <tr>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            พนักงาน
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            ประเภท
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            วันที่ลา
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-gray-500 uppercase text-end text-md">
                            จำนวนวัน
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            สถานะ
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            ผู้อนุมัติ
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            เหตุที่แก้ไข
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 font-anuphan">
                    @forelse ($requests as $request)
                    <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 w-10 h-10">
                                    <img class="w-10 h-10 rounded-full"
                                        src="{{ $request->employee->Image ? asset('storage/'.$request->employee->Image) : asset('images/users/avatar-7.jpg')}}"
                                        alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="font-medium text-blue-700 text-md">{{
                                        $request->employee->empTitle->EmpTitleName }}{{ $request->employee->EmpName }}
                                    </div>
                                    <div class="text-sm text-gray-700">{{ $request->employee->webDept->DeptName ?? '' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                            <div class="ml-4">
                                <div class="font-medium text-blue-700 text-md">{{ $request->type->TypeDayOffName }}
                                </div>
                                <div class="text-sm text-gray-700">{{ $request->DocText ?? '' }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-center text-gray-500 whitespace-nowrap">
                            <div class="ml-4">
                                <div class="font-medium text-gray-700">
                                    {{\Carbon\Carbon::parse($request->DateStart )->locale('th')->translatedFormat('d F Y
                                    H:i') }}
                                </div>
                                <div class="font-medium text-gray-700">
                                    {{\Carbon\Carbon::parse($request->DateEnd )->locale('th')->translatedFormat('d F Y
                                    H:i')
                                    }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap text-end">
                            {{ $request->TotalLeave }} วัน
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($request->DocStatus == '1000')
                            @if(Auth::user()->hasAnyRole(['developer', 'admin',
                            'admin-HRE','admin-ACC','admin-QMR','admin-PRO','admin-RPO','admin-MAR','admin-SEC','admin-PUR','admin-QAC']))
                            <button
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary-100 text-blue-800 min-w-[80px] max-w-[80px] scale-100 hover:scale-105 transition-transform duration-200 hover:shadow-md"
                                wire:click.prevent='confirmApprove({{$request->DocLeaveID}})'>
                                <span class="animate-ping w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                รออนุมัติ
                            </button>
                            @else
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary-100 text-blue-800 min-w-[80px] max-w-[80px]  transition-transform duration-200">
                                <span class="animate-ping w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                รออนุมัติ
                            </span>

                            @endif
                            @elseif($request->DocStatus == '1001')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                อนุมัติ
                            </span>
                            @else
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                <span class="w-1.5 h-1.5 inline-block bg-danger rounded-full"></span>
                                ปฏิเสธ
                            </span>
                            @endif

                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap text-start">
                            {{ $request->HRE }}
                        </td>
                        <td class="px-6 py-4 text-sm text-center text-gray-900 whitespace-nowrap">
                            @if($request->Status == 1)
                            เปลี่ยนวัน
                            @elseif($request->Status == 2)
                            เปลี่ยนการลา
                            @elseif($request->Status == 3)
                            <span class="text-sm font-semibold text-red-700">ยกเลิก</span>
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-6 py-3 text-sm text-center whitespace-nowrap">
                            <a href="javascript:void(0)" wire:click='confirmEdit({{ $request->DocLeaveID }})'>
                                <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                    style="font-size: 18px; vertical-align: middle;"></i>
                            </a>
                            <a href="javascript:void(0)" wire:click='generatePDF({{ $request->DocLeaveID }})'>
                                <i class="me-4 fa-solid fa-file-pdf text-primary hover:text-blue-700 hover:scale-110"
                                    style="font-size: 18px; vertical-align: middle;"></i>
                            </a>
                            @can('delete user')
                            <a href="javascript:void(0)" wire:click='confirmDelete({{ $request->DocLeaveID }})'>
                                <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                    style="font-size: 18px; vertical-align: middle;"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-sm text-center text-gray-500">
                            ไม่พบข้อมูลคำขอลางาน
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $requests->links('vendor.livewire.custom-pagination') }}
        </div>
    </div>

    <div class="block p-4 bg-white rounded-lg shadow-md md:hidden">
        <div class="flex flex-col mb-6 space-y-4">
            <!-- Search and Filter -->
            <div class="flex flex-col space-y-2 sm:flex-row sm:items-center sm:space-x-4 sm:space-y-0 font-anuphan">
                <!-- Search -->
                <div class="relative w-full">
                    <input wire:model.lazy="search" type="text" placeholder="ค้นหาพนักงาน..."
                        class="w-full px-10 py-2 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                    <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Filter -->
                <select id="statusFilter" name="statusFilter" wire:model="statusFilter" wire:change="changeStatus"
                    class="w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="all">ทั้งหมด</option>
                    <option value="1000">รออนุมัติ</option>
                    <option value="1001">อนุมัติแล้ว</option>
                    <option value="1002">ปฏิเสธแล้ว</option>
                </select>
            </div>
        </div>

        <!-- Mobile View (Grid Cards) -->
        <div class="space-y-4 sm:hidden">
            @forelse ($requests as $request)
            <div x-data="{ expanded: false }"
                class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">

                <!-- Header - Clickable Area -->
                <button @click="expanded = !expanded" class="flex items-center justify-between w-full gap-2 px-4 py-3 text-left transition-colors font-anuphan focus:outline-none
                {{ $request->DocStatus == '1001' ? 'bg-green-50 hover:bg-green-100' : 'bg-red-50 hover:bg-red-100' }}">

                    <div class="flex items-center w-full gap-4">
                        <!-- Image -->
                        <div class="flex items-center">
                            <img class="w-10 h-10 rounded-full"
                                src="{{ $request->employee->Image ? asset('storage/'.$request->employee->Image) : asset('images/users/avatar-7.jpg')}}"
                                alt="">
                            <div class="ml-4">
                                <div class="text-sm font-medium text-blue-700">
                                    {{ $request->employee->empTitle->EmpTitleName }}{{ $request->employee->EmpName }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $request->employee->webDept->DeptName ?? '' }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Arrow Icon -->
                    <svg x-bind:class="{ 'transform rotate-180': expanded }"
                        class="flex-shrink-0 w-5 h-5 text-gray-500 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Expandable Content -->
                <div x-show="expanded" x-collapse
                    class="px-4 pt-2 pb-4 space-y-3 text-sm text-gray-800 border-t border-gray-100 font-anuphan">
                    <div class="mt-3 space-y-2">
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">ประเภท:</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $request->type->TypeDayOffName
                                }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">วันที่ลา:</span>
                            <span class="text-sm font-semibold text-gray-900">
                                {{ \Carbon\Carbon::parse($request->DateStart)->locale('th')->translatedFormat('d M Y
                                H:i') }} -
                                {{ \Carbon\Carbon::parse($request->DateEnd)->locale('th')->translatedFormat('d M Y H:i')
                                }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm font-medium text-gray-500">จำนวนวัน:</span>
                            <span class="font-semibold text-gray-900">{{ $request->TotalLeave }} วัน</span>
                        </div>
                        @if($request->DocText)
                        <div class="pt-2 mt-2">
                            <p class="text-xs text-gray-500">หมายเหตุ:</p>
                            <p class="text-xs font-semibold text-gray-700">{{ $request->DocText }}</p>
                        </div>
                        @endif

                        <div class="flex justify-end pt-4 mt-4 border-t border-gray-100">
                            @if($request->DocStatus == '1000')
                            <button
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary-100 text-blue-800 min-w-[80px] max-w-[80px] scale-100 hover:scale-105 transition-transform duration-200 hover:shadow-md"
                                wire:click.prevent='confirmApprove({{$request->DocLeaveID}})'>
                                <span class="animate-ping w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                รออนุมัติ
                            </button>
                            @elseif($request->DocStatus == '1001')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                อนุมัติ
                            </span>
                            @else
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                <span class="w-1.5 h-1.5 inline-block bg-danger rounded-full"></span>
                                ปฏิเสธ
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-4 text-sm text-center text-gray-500 rounded-lg bg-gray-50">
                ไม่พบข้อมูลคำขอลางาน
            </div>
            @endforelse
        </div>
        <!-- Pagination -->
        <div class="mt-4">
            {{ $requests->links('vendor.livewire.custom-pagination') }}
        </div>
    </div>

    <div>
        <!-- Model ADD  -->
        <x-modal title="แก้ไขข้อมูล" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">
            <form class="p-4 form" wire:submit.prevent="{{ $edit ? 'updateLeave' : 'saveLeave' }}" id="formAddLeave">

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="EmpID" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            ชื่อ-นามสกุล
                        </label>

                        <div class="flex">
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-solid fa-arrow-up-1-9"></i>
                                </div>
                                <input type="text" placeholder=""
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    value="{{ $EmpName}}" />
                                @error('EmpID') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                            </div>
                            {{-- <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpID" name="EmpID" wire:model="EmpID" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($requests as $request)
                                <option value="{{ $request->EmpID }}">
                                    {{ $request->employee->empTitle->EmpTitleName }}{{ $request->employee->EmpName }}
                                </option>
                                @endforeach
                            </select> --}}
                        </div>
                    </div>
                    <div class="">
                        <label for="TypeDayOffID" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            ประเภทการลา
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TypeDayOffID" name="TypeDayOffID" wire:model="TypeDayOffID" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($leaveTypes as $leaveTypes)
                                <option value="{{ $leaveTypes->TypeDayOffID }}">
                                    {{ $leaveTypes->TypeDayOffName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="DateStart" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            วันที่เริ่ม
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="datetime-local" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="DateStart" name="DateStart" wire:model="DateStart" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="DateEnd" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            วันที่สิ้นสุด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="datetime-local" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="DateEnd" name="DateEnd" wire:model="DateEnd" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="TotalLeave" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            จำนวนวันลา
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-arrow-up-1-9"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TotalLeave" name="TotalLeave" wire:model="TotalLeave" required />
                            @error('TotalLeave') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="">
                        <label for="Status" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            เหตุที่แก้ไข
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Status" name="Status" wire:model="Status" required>
                                <option selected value="">เลือก...</option>
                                <option value="1">เปลี่ยนวัน</option>
                                <option value="2">เปลี่ยนการลา</option>
                                <option value="3">ยกเลิก</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="DocText" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            รายละเอียด
                        </label>
                        <textarea wire:model="DocText" id="DocText" rows="3"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @error('DocText') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>



                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary" href="#">
                        {{ $edit ? ' Update' : ' Save' }}
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->
    </div>

    <div id="loading" wire:click="generatePDF" wire:loading wire:loading.attr="disabled" class="font-prompt" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
    border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        กำลังสร้างเอกสาร
        <button type="button"
            class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
            <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Loading...
        </button>
    </div>
</div>
