<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลพนักงาน'])

    <div class="flex items-center justify-between mb-2">
        <h4 class="text-xl font-semibold"></h4>
        <button type="button" class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500"
            wire:click=openModal @click="show = true">
            CREATE
        </button>
    </div>
    <div class="hidden overflow-hidden bg-white rounded-lg shadow-md md:block">
        <div class="overflow-x-auto font-anuphan">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="text-center bg-gray-200">
                    <tr>
                        <th wire:click="sortBy('EmpCode')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md  min-w-[150px] max-w-[150px]">
                            รหัสพนักงาน
                            @if($sortField === 'EmpCode')
                            {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </th>
                        <th wire:click="sortBy('EmpName')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            ชื่อ - นามสกุล
                            @if($sortField === 'EmpName')
                            {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </th>
                        <th wire:click="sortBy('Position')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            ตำแหน่ง
                            @if($sortField === 'Position')
                            {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </th>
                        <th class="p-3 border">ฝ่าย</th>
                        <th wire:click="sortBy('BeginWorkDate')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            วันที่เริ่มงาน
                            @if($sortField === 'BeginWorkDate')
                            {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </th>
                        <th class="p-3 border">วันเกิด</th>
                        <th class="p-3 border">วุฒิการศึกษา</th>
                        <th
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($employees as $employee)
                    <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                        <td class="px-6 py-4 whitespace-nowrap min-w-[150px] max-w-[150px]">
                            <div class="text-sm font-medium">{{ $employee->EmpCode }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{ $employee->Position }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{$employee->webDept->DeptName}}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{
                                \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d F
                                Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{
                                \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F
                                Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">{{$employee->education->EduName}}</div>
                        </td>
                        <td class="text-center ">
                            <div class="relative hs-dropdown">
                                <button id="hs-dropdown-default" type="button"
                                    class="inline-flex items-center justify-center px-5 py-2 text-lg font-semibold tracking-wide text-center text-gray-900 align-middle duration-500 rounded-md hs-dropdown-toggle hover:text-blue-500">
                                    ...
                                </button>

                                <div
                                    class="hs-dropdown-menu hs-dropdown-open:opacity-100 min-w-48 transition-[opacity,margin] mt-4 opacity-0 z-10 bg-white shadow-lg rounded-lg border border-default-100 p-1.5 hidden">
                                    <ul class="flex flex-col gap-1">
                                        {{-- <li>
                                            <a class="flex items-center px-3 py-2 font-normal transition-all rounded text-default-600 hover:text-blue-400 hover:bg-default-400/10"
                                                href="#" wire:click='confirmEdit({{ $employee->EmpID }})'>
                                                <i class="fa-solid fa-pen-to-square me-2"></i> Edit</a>
                                        </li> --}}
                                        <li>
                                            <a class="flex items-center px-3 py-2 font-normal transition-all rounded text-default-600 hover:text-blue-400 hover:bg-default-400/10"
                                                href="#" wire:click='confirmEdit({{ $employee->EmpID }})'>
                                                <i class="fa-solid fa-pen-to-square me-2"></i> Edit</a>
                                        </li>
                                        @can('delete user')
                                        <li>
                                            <a class="flex items-center px-3 py-2 font-normal text-red-500 transition-all rounded hover:text-red-600 hover:bg-default-400/10"
                                                href="#" wire:click='confirmDelete({{ $employee->EmpID }})'> <i
                                                    class="fa-solid fa-trash me-2"></i> Delete</a>
                                        </li>
                                        @endcan
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-sm text-center">
                            No employees found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between px-2 mb-4 border-t border-gray-200 bg-gray-50">
            {{ $employees->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>
    <!-- Mobile View (แสดงเฉพาะบนมือถือ) -->
    <div class="block space-y-2 md:hidden">
        @forelse($employees as $employee)
        <div x-data="{ expanded: false }" class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">
            <!-- Header - Clickable Area -->
            <button @click="expanded = !expanded"
                class="flex items-center justify-between w-full px-4 py-3 text-left transition-colors hover:bg-gray-50 font-anuphan">
                <div>
                    <h3 class="text-gray-900"><span class="text-sm">{{ $employee->EmpCode }} </span> <span class="font-bold text-blue-800 text-md"> {{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}} </span></h3>
                    <p class="text-sm text-gray-600">{{ $employee->Position }}</p>
                </div>
                <svg x-bind:class="{ 'transform rotate-180': expanded }"
                    class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Expandable Content -->
            <div x-show="expanded" x-collapse class="px-4 pt-2 pb-4 border-t border-gray-100">
                <div class="grid grid-cols-2 gap-4 ">
                    <div>
                        <p class="text-xs font-medium text-gray-500 font-anuphan">ฝ่าย</p>
                        <p class="text-sm text-gray-800 font-anuphan">{{ $employee->webDept->DeptName }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 font-anuphan">วันที่เริ่มงาน</p>
                        <p class="text-sm font-anuphan">{{
                            \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d F
                            Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 font-anuphan">วันเกิด</p>
                        <p class="text-sm font-anuphan">{{
                            \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F Y')
                            }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 font-anuphan">วุฒิการศึกษา</p>
                        <p class="text-sm font-anuphan">{{$employee->education->EduName}}</p>
                    </div>
                    <div>
                        <a href="#" wire:click='confirmEdit({{ $employee->EmpID  }})'>
                            <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                style="font-size: 16px; vertical-align: middle;"></i>
                        </a>
                        @can('delete user')
                        <a href="#" wire:click='confirmDelete({{ $employee->EmpID }})'>
                            <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                style="font-size: 16px; vertical-align: middle;"></i>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="p-4 text-center text-gray-500 bg-white rounded-lg shadow">
            No employees found
        </div>
        @endforelse
    </div>
    <!-- สำหรับ Mobile -->
    <div class="block mt-2 md:hidden">
        <div class="flex items-center justify-between px-4 py-4 bg-white border-t border-gray-200 rounded-lg shadow-sm">
            <!-- Previous Button -->
            @if($employees->onFirstPage())
            <span
                class="px-3 py-1 text-sm font-medium text-gray-400 bg-gray-100 rounded-md cursor-not-allowed font-anuphan">
                ก่อนหน้า
            </span>
            @else
            <button wire:click="previousPage" wire:loading.attr="disabled"
                class="px-3 py-1 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 font-anuphan">
                ก่อนหน้า
            </button>
            @endif

            <!-- Page Info -->
            <span class="text-sm text-gray-700 font-anuphan">
                หน้า {{ $employees->currentPage() }} จาก {{ $employees->lastPage() }}
            </span>

            <!-- Next Button -->
            @if($employees->hasMorePages())
            <button wire:click="nextPage" wire:loading.attr="disabled"
                class="px-3 py-1 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 font-anuphan">
                ถัดไป
            </button>
            @else
            <span
                class="px-3 py-1 text-sm font-medium text-gray-400 bg-gray-100 rounded-md cursor-not-allowed font-anuphan">
                ถัดไป
            </span>
            @endif
        </div>
    </div>
    <!-- Model ADD Employee -->
    <x-modal title="ข้อมูลการผลิต" wire:model="showModal" maxWidth="6xl" zIndex="20" closeModal="closeModal">
        <form class="form " wire:submit.prevent="{{ $edit ? 'updateEmployee' : 'saveEmployee' }}" id="myForm">
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-4 font-anuphan">
                <div class="">
                    <label for="EmpCode"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        รหัสพนักงาน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-users-between-lines"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                    </div>
                </div>
                <div class="">
                    <label for="EmpTitle"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        คำนำหน้า
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="EmpTitle" name="EmpTitle" wire:model="EmpTitle" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($EmpTitles as $EmpTitle)
                            <option value="{{ $EmpTitle->EmpTitleID }}" {{ old('EmpTitleID')==$EmpTitle->
                                EmpTitleID ? 'selected' : '' }}>
                                {{ $EmpTitle->EmpTitleName }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="sm:col-span-1 md:col-span-2">
                    <label for="EmpName"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ชื่อ-นามสกุล
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="EmpName" name="EmpName" wire:model="EmpName" required />
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-4 font-anuphan">
                <div class="">
                    <label for="IDCardNumber"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        เลขที่บัตรประชาชน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="IDCardNumber" name="IDCardNumber" wire:model="IDCardNumber" required />
                    </div>
                </div>
                <div class="">
                    <label for="BirthDay"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        วันเกิด
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-cake-candles"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="BirthDay" name="BirthDay" wire:model="BirthDay" required />
                    </div>
                </div>
                <div class="">
                    <label for="EduID" class="block mb-2 text-sm font-medium text-gray-900 ">
                        วุฒิการศึกษา
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="EduID" name="EduID" wire:model="EduID" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($Educations as $Education)
                            <option value="{{ $Education->EduID }}" {{ old('EduID')==$Education->
                                EduID ? 'selected' : '' }}>
                                {{ $Education->EduName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="ReligionID"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ศาสนา
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-hands-praying"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="ReligionID" name="ReligionID" wire:model="ReligionID" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($Religions as $Religion)
                            <option value="{{ $Religion->ReligionID }}" {{ old('ReligionID')==$Religion->
                                ReligionID ? 'selected' : '' }}>
                                {{ $Religion->ReligionName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <hr class="m-4 mt-2 border-t border-default-200">

            <div class="grid grid-cols-1 gap-4 m-4 mt-0 mb-2 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="Company"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        บริษัทที่สังกัด
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="Company" name="Company" wire:model="Company" required />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="Position"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ตำแหน่ง
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="Position" name="Position" wire:model="Position" required />
                    </div>
                </div>
                <div class="">
                    <label for="DeptID"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ฝ่าย
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-network-wired"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="DeptID" name="DeptID" wire:model="DeptID" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($depts as $dept)
                            <option value="{{ $dept->DeptID }}" {{ old('DeptID')==$dept->
                                DeptID ? 'selected' : '' }}>
                                {{ $dept->DeptName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="BeginWorkDate"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        วันที่เริ่มงาน
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="date" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="BeginWorkDate" name="BeginWorkDate" wire:model="BeginWorkDate" />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-1 font-anuphan">
                <div class="">
                    <label for="Address"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ที่อยู่
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="Address" name="Address" wire:model="Address" />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="ProvinceID"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        จังหวัด
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="ProvinceID" name="ProvinceID" wire:model="ProvinceID" required
                            wire:change="getProvinces">
                            <option selected value="">เลือก...</option>
                            @foreach ($Provinces as $Province)
                            <option value="{{ $Province->ProvinceID }}" {{ old('ProvinceID')==$Province->
                                ProvinceID ? 'selected' : '' }}>
                                {{ $Province->ProvinceName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="DistID"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        อำเภอ
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="DistID" name="DistID" wire:model="DistID" required wire:change="getDistricts">
                            <option selected value="">เลือก...</option>
                            @foreach ($Districts as $District)
                            <option value="{{ $District->DistrictID }}" {{ $District->DistrictID == $DistID ? 'selected'
                                : '' }}>
                                {{ $District->DistrictName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="SubDistID"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        ตำบล
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <select type="text"
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="SubDistID" name="SubDistID" wire:model="SubDistID" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($SubDistricts as $SubDistrict)
                            <option value="{{ $SubDistrict->SubDistrictID }}" {{ $SubDistrict->SubDistrictID ==
                                $SubDistID ? 'selected' : '' }}>
                                {{ $SubDistrict->SubDistrictName }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                <div class="">
                    <label for="ZipCode"
                        class="block mb-2 text-sm font-medium text-gray-900 ">
                        รหัสไปรษณีย์
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            @
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="ZipCode" name="ZipCode" wire:model="ZipCode" />
                    </div>
                </div>
                <div class="">
                    <label for="Email" class="block mb-2 text-sm font-medium text-gray-900 ">
                        Email
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="Email" name="Email" wire:model="Email" />
                    </div>
                </div>
                <div class="">
                    <label for="Tel" class="block mb-2 text-sm font-medium text-gray-900 ">
                        เบอร์โทรศัพท์
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <input type="text" placeholder=""
                            class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                            id="Tel" name="Tel" wire:model="Tel" />
                    </div>
                </div>
            </div>

            <div class="col-span-3 m-4 font-anuphan">
                <div class="form-check">
                    <input class="font-semibold text-blue-900 rounded form-checkbox" type="checkbox" value=""
                        id="invalidCheck2" required>
                    <label class="ms-1.5" for="invalidCheck2">
                        สถานะปฎิบัติงาน
                    </label>
                </div>
            </div>


            <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                {{-- <button type="button" class="text-white btn bg-primary" data-hs-overlay="#modal-employee"
                    wire:click="closeModal">
                    <i class="i-tabler-x me-1"></i>
                    Close
                </button> --}}
                <button type="submit" class="text-white btn bg-primary" href="#">
                    {{ $edit ? ' Update' : ' Save' }}
                </button>
            </div>
        </form>
    </x-modal>
    <!-- End Model ADD Employee -->
</div>
