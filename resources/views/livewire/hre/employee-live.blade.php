<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลพนักงาน'])

    <div class="p-4 mb-0 bg-white rounded-lg shadow-lg">
        <div class="flex flex-col items-center justify-between gap-4 mb-4 md:flex-row">
            <!-- Select Box 1 -->
            <div class="flex flex-1 w-full md:w-auto">
                <div class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                    <i class="fa-regular fa-building"></i>
                </div>
                <div class="relative w-full">
                    <select id="CompanySelect1" name="CompanySelect1" wire:model="CompanySelect"
                        wire:change="changeCompany"
                        class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white font-anuphan
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                        <option value="ISP">บริษัท อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด</option>
                        <option value="MUN">บริษัท มั่นสกลการเกษตร จำกัด</option>
                        <option value="INF">บริษัท อินฟินิตี้ มีเดีย แอนด์โปรดักส์ จำกัด</option>
                    </select>
                    <label for="CompanySelect1"
                        class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 font-anuphan
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                        บริษัทที่สังกัด <span class="text-red-500">*</span>
                    </label>
                </div>
            </div>

            <!-- Select Box 2 -->
            <div class="flex flex-1 w-full md:w-auto">
                <div class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="relative w-full">
                    <select id="DeptSelect" name="DeptSelect" wire:model="DeptSelect"
                        wire:change="changeCompany"
                        class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white font-anuphan
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                        <option value="all">เลือกทุกฝ่าย...</option>
                        @foreach ($depts as $dept)
                        <option value="{{ $dept->DeptID }}" {{ old('DeptID')==$dept->DeptID ? 'selected' : ''
                            }}>
                            {{ $dept->DeptName }}
                        </option>
                        @endforeach
                    </select>
                    <label for="DeptSelect"
                        class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 font-anuphan
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                        ฝ่าย <span class="text-red-500">*</span>
                    </label>
                </div>
            </div>

            <!-- Create Button -->
            <button type="button"
                class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500 whitespace-nowrap"
                wire:click="openModal" @click="show = true">
                CREATE
            </button>
        </div>



        <div class="hidden overflow-hidden bg-white shadow-md md:block">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <ul
                    class="flex flex-wrap -mb-px text-sm font-medium font-semibold text-center text-gray-500 font-anuphan">
                    <li class="me-2">
                        <button wire:click="changeTab('working')" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 group
                        {{ $activeTab === 'working' ? 'text-blue-600 border-blue-600' : 'border-transparent' }}">
                            พนักงานปฏิบัติงาน
                            <span
                                class="ml-2 px-2 py-0.5 text-xs rounded-full
                            {{ $activeTab === 'working' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $workingCount }}
                            </span>
                        </button>
                    </li>
                    <li class="me-2">
                        <button wire:click="changeTab('resigned')" class="inline-flex items-center justify-center p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 group
                        {{ $activeTab === 'resigned' ? 'text-blue-600 border-blue-600' : 'border-transparent' }}">
                            พนักงานลาออก
                            <span
                                class="ml-2 px-2 py-0.5 text-xs rounded-full
                            {{ $activeTab === 'resigned' ? 'bg-blue-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $resignedCount }}
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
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
                        <tr
                            class="{{ $employee->Status == 1 ? 'text-gray-800 hover:bg-gray-100 hover:text-primary' : 'text-red-800 hover:bg-gray-100 hover:text-primary' }}">

                            <td class="px-4 py-4 whitespace-nowrap min-w-[150px] max-w-[150px]">
                                <div class="text-sm font-medium">{{ $employee->EmpCode }}</div>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap">
                                <div class="text-sm">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</div>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap">
                                <div class="text-sm">{{ $employee->Position }}</div>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap">
                                <div class="text-sm">{{$employee->webDept->DeptName ?? ''}}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm">
                                    {{
                                    \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d F
                                    Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm">
                                    {{
                                    \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F
                                    Y') }}
                                </div>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap">
                                <div class="text-sm">{{$employee->education->EduName}}</div>
                            </td>
                            <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                <a href="{{ route('employee.view', ['employeeViewId' => $employee->EmpID]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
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
            <div class="flex items-center justify-between px-2 mb-4 border-t border-gray-200 ">
                {{ $employees->links('vendor.livewire.custom-pagination') ?? '' }}
            </div>
        </div>
    </div>



    <!-- Mobile View (แสดงเฉพาะบนมือถือ) -->
    <div class="block space-y-2 md:hidden">
        <div class="block space-y-2 md:hidden">
            <div class="flex flex-col items-stretch justify-between p-2 mt-2 mb-4 bg-white rounded-md shadow-sm">
                <!-- Tab Navigation -->
                <ul
                    class="flex flex-col gap-2 text-sm font-medium text-center text-gray-500 sm:flex-row sm:justify-around font-anuphan">
                    <li>
                        <button wire:click="changeTab('working')" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-md transition
                                {{ $activeTab === 'working'
                                    ? 'bg-blue-100 text-blue-800 font-semibold'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            พนักงานปฏิบัติงาน
                            <span
                                class="ml-2 px-2 py-0.5 text-xs rounded-full
                                    {{ $activeTab === 'working' ? 'bg-blue-200 text-blue-900' : 'bg-white text-gray-800 border border-gray-300' }}">
                                {{ $workingCount }}
                            </span>
                        </button>
                    </li>
                    <li>
                        <button wire:click="changeTab('resigned')" class="w-full inline-flex items-center justify-center px-4 py-2 rounded-md transition
                                {{ $activeTab === 'resigned'
                                    ? 'bg-red-100 text-red-800 font-semibold'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            พนักงานลาออก
                            <span
                                class="ml-2 px-2 py-0.5 text-xs rounded-full
                                    {{ $activeTab === 'resigned' ? 'bg-red-200 text-red-900' : 'bg-white text-gray-800 border border-gray-300' }}">
                                {{ $resignedCount }}
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        @forelse($employees as $employee)
        <div x-data="{ expanded: false }" class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">

            <!-- Header - Clickable Area -->
            <button @click="expanded = !expanded" class="w-full flex items-center justify-between gap-2 px-4 py-3 text-left transition-colors font-anuphan
            {{ $employee->Status == 1 ? 'bg-gray-50 hover:bg-gray-100' : 'bg-red-100 hover:bg-red-50' }}">

                <div class="flex items-center w-full gap-4">
                    <!-- Image -->
                    <div class="flex-shrink-0">
                        <img src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg') }}"
                            class="object-cover w-16 h-16 border-2 border-blue-700 rounded-full"
                            alt="User-Profile-Image">
                    </div>

                    <!-- Info -->
                    <div class="flex flex-col justify-center flex-grow">
                        <h3 class="font-bold text-blue-800 text-md">
                            {{ $employee->empTitle->EmpTitleName }} {{ $employee->EmpName }}
                        </h3>
                        <p class="text-sm text-gray-600">{{ $employee->Position }}</p>
                    </div>
                </div>

                <!-- Arrow Icon -->
                <svg x-bind:class="{ 'transform rotate-180': expanded }"
                    class="flex-shrink-0 w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Expandable Content -->
            <div x-show="expanded" x-collapse
                class="px-4 pt-2 pb-4 space-y-3 text-sm text-gray-800 border-t border-gray-100 font-anuphan">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-gray-500">รหัสพนักงาน</p>
                        <p>{{ $employee->EmpCode }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">ฝ่าย</p>
                        <p>{{ $employee->webDept->DeptName ?? '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">วันที่เริ่มงาน</p>
                        <p>{{ \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d F Y')
                            }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">วันเกิด</p>
                        <p>{{ \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">วุฒิการศึกษา</p>
                        <p>{{ $employee->education->EduName }}</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-4 pt-2 text-base">
                    <a href="{{ route('employee.view', ['employeeViewId' => $employee->EmpID]) }}">
                        <i class="transition fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                            style="font-size: 16px;"></i>
                    </a>
                    <a href="#" wire:click='confirmEdit({{ $employee->EmpID }})'>
                        <i class="transition fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                            style="font-size: 16px;"></i>
                    </a>
                    @can('delete user')
                    <a href="#" wire:click='confirmDelete({{ $employee->EmpID }})'>
                        <i class="transition fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                            style="font-size: 16px;"></i>
                    </a>
                    @endcan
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
    <x-modal title="ข้อมูลการผลิต" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">
        <form class="form" wire:submit.prevent="{{ $edit ? 'updateEmployee' : 'saveEmployee' }}" id="myForm">
            <!-- Stepper Navigation -->
            <div class="flex justify-between px-4 py-3 mb-4 border-b border-default-200 font-anuphan">
                <div class="flex items-center space-x-2">
                    <button type="button"
                        class="px-3 py-1 text-sm rounded-full {{ $currentStep === 1 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(1)">1</button>
                    <span>ข้อมูลส่วนตัว</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button"
                        class="px-3 py-1 text-sm rounded-full {{ $currentStep === 2 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(2)">2</button>
                    <span>ข้อมูลการทำงาน</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button"
                        class="px-3 py-1 text-sm rounded-full {{ $currentStep === 3 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(3)">3</button>
                    <span>ที่อยู่</span>
                </div>
                <div class="flex items-center space-x-2">
                    <button type="button"
                        class="px-3 py-1 text-sm rounded-full {{ $currentStep === 4 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(4)">4</button>
                    <span>ข้อมูลติดต่อ</span>
                </div>
            </div>

            <!-- Step 1: Personal Information -->
            <div x-show="$wire.currentStep === 1" class="p-4">
                <!-- แถวที่ 1 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
                    <!-- คำนำหน้า -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-circle-user"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="EmpTitle" name="EmpTitle" wire:model="EmpTitle" required
                                class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($EmpTitles as $title)
                                <option value="{{ $title->EmpTitleID }}">{{ $title->EmpTitleName }}</option>
                                @endforeach
                            </select>
                            <label for="EmpTitle"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                คำนำหน้า <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('EmpTitle') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ชื่อ-นามสกุล -->
                    <div class="flex col-span-2">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-circle-user"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="EmpName" name="EmpName" wire:model="EmpName" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="EmpName"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ชื่อ-นามสกุล <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('EmpName') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- แถวที่ 2 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- เลขที่บัตรประชาชน -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="IDCardNumber" name="IDCardNumber" wire:model="IDCardNumber" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="IDCardNumber"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เลขที่บัตรประชาชน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('IDCardNumber') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- วันเกิด -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-cake-candles"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="BirthDay" name="BirthDay" wire:model="BirthDay" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="BirthDay"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วันเกิด <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('BirthDay') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- แถวที่ 3 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- วุฒิการศึกษา -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="EduID" name="EduID" wire:model="EduID" required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($Educations as $edu)
                                <option value="{{ $edu->EduID }}">{{ $edu->EduName }}</option>
                                @endforeach
                            </select>
                            <label for="EduID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วุฒิการศึกษา <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('EduID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ศาสนา -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-hands-praying"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="ReligionID" name="ReligionID" wire:model="ReligionID" required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($Religions as $religion)
                                <option value="{{ $religion->ReligionID }}">{{ $religion->ReligionName }}</option>
                                @endforeach
                            </select>
                            <label for="ReligionID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ศาสนา <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('ReligionID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- แถวที่ 4 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
                    <!-- เชื้อชาติ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Position" name="Ethnicity" wire:model="Ethnicity" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Ethnicity"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เชื้อชาติ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Ethnicity') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- สัญชาติ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Nationality" name="Nationality" wire:model="Nationality" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="Nationality"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                สัญชาติ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Nationality') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- กรุ๊ปเลือด -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-tint"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="BloodGroup" name="BloodGroup" wire:model="BloodGroup"
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="O">O</option>
                                <option value="AB">AB</option>
                            </select>
                            <label for="BloodGroup"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                กรุ๊ปเลือด <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('BloodGroup') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <div class="flex">
                            <span
                                class="inline-flex items-center justify-center px-4 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-cloud-arrow-up"></i>
                                <p class="ml-4 whitespace-nowrap">Choose File</p>
                            </span>
                            <input
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none rounded-s-none"
                                aria-describedby="file_input_help" id="Image" type="file" name="Image"
                                wire:model="Image">
                        </div>
                    </div>
                </div>

                <!-- ปุ่มถัดไป -->
                <div class="flex justify-end mt-6 font-anuphan">
                    <button type="button"
                        class="px-6 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50"
                        wire:click="nextStep">
                        ถัดไป <i class="ml-1 fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Work Information -->
            <div x-show="$wire.currentStep === 2" class="p-4">
                <!-- แถวที่ 1 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">
                    <!-- บริษัทที่สังกัด -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-regular fa-building"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="Company" name="Company" wire:model="Company" required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                <option value="ISP">บริษัท อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด</option>
                                <option value="MUN">บริษัท มั่นสกลการเกษตร จำกัด</option>
                                <option value="INF">บริษัท อินฟินิตี้ มีเดีย แอนด์โปรดักส์ จำกัด</option>
                            </select>
                            <label for="Company"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                บริษัทที่สังกัด <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Company') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <!-- แถวที่ 2 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- รหัสพนักงาน -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-regular fa-address-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="EmpCode" name="EmpCode" wire:model="EmpCode" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="EmpCode"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                รหัสพนักงาน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('EmpCode') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- วันที่เริ่มงาน -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="date" id="BeginWorkDate" name="BeginWorkDate" wire:model="BeginWorkDate"
                                required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="BeginWorkDate"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                วันที่เริ่มงาน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('BeginWorkDate') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <!-- แถวที่ 3 -->
                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                    <!-- ตำแหน่ง -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-regular fa-address-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Position" name="Position" wire:model="Position" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Position"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ตำแหน่ง <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Position') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- ฝ่าย -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-regular fa-address-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="DeptID" name="DeptID" wire:model="DeptID" required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($depts as $dept)
                                <option value="{{ $dept->DeptID }}" {{ old('DeptID')==$dept->DeptID ? 'selected' : ''
                                    }}>
                                    {{ $dept->DeptName }}
                                </option>
                                @endforeach
                            </select>
                            <label for="EduID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ฝ่าย <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('DeptID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-span-3 mb-3 font-anuphan">
                    {{-- <div class="form-check">
                        <input class="font-semibold text-blue-900 rounded form-checkbox" type="checkbox" value=""
                            id="invalidCheck2" required>
                        <label class="ms-1.5" for="invalidCheck2">
                            สถานะปฎิบัติงาน
                        </label>
                    </div> --}}
                    <div class="flex items-center mt-2">
                        <input type="checkbox" id="Status" class="form-switch"
                            wire:model="Status" wire:change="updateStatus" {{ $Status ? 'checked' : '' }}>

                        <label class="ms-1.5" for="Status">
                            {{ $Status ? 'ปฎิบัติงาน' : 'ลาออก' }}
                        </label>
                    </div>
                </div>


                <div class="flex justify-between mt-4 font-anuphan">
                    <button type="button" class="px-4 py-2 text-gray-700 bg-gray-200 rounded" wire:click="prevStep">
                        <i class="mr-1 fas fa-arrow-left"></i> ย้อนกลับ
                    </button>
                    <button type="button" class="px-4 py-2 text-white bg-blue-500 rounded" wire:click="nextStep">
                        ถัดไป <i class="ml-1 fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Address Information -->
            <div x-show="$wire.currentStep === 3" class="p-4">
                <!-- แถวที่ 1 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- บ้าน -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Ban" name="Ban" wire:model="Ban" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Ban"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                บ้าน <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Ban') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- เลขที่ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Address" name="Address" wire:model="Address" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Address"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เลขที่ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('Address') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <!-- แถวที่ 2 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- จังหวัด -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="ProvinceID" name="ProvinceID" wire:model="ProvinceID" wire:change="getProvinces"
                                required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($Provinces as $Province)
                                <option value="{{ $Province->ProvinceID }}" {{ old('ProvinceID')==$Province->ProvinceID
                                    ? 'selected' : '' }}>
                                    {{ $Province->ProvinceName }}
                                </option>
                                @endforeach
                            </select>
                            <label for="ProvinceID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                จังหวัด <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('ProvinceID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- อำเภอ -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="DistID" name="DistID" wire:model="DistID" wire:change="getDistricts" required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($Districts as $District)
                                <option value="{{ $District->DistrictID }}" {{ $District->DistrictID == $DistID ?
                                    'selected' : '' }}>
                                    {{ $District->DistrictName }}
                                </option>
                                @endforeach
                            </select>
                            <label for="DistID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                อำเภอ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('DistID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <!-- แถวที่ 3 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- ตำบล -->
                    <div class="flex items-stretch">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <select id="SubDistID" name="SubDistID" wire:model="SubDistID" wire:change="getProvinces"
                                required
                                class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                                <option selected value="">เลือก...</option>
                                @foreach ($SubDistricts as $SubDistrict)
                                <option value="{{ $SubDistrict->SubDistrictID }}" {{ $SubDistrict->SubDistrictID ==
                                    $SubDistID ? 'selected' : '' }}>
                                    {{ $SubDistrict->SubDistrictName }}
                                </option>
                                @endforeach
                            </select>
                            <label for="SubDistID"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ตำบล <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('SubDistID') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- รหัสไปรษณีย์ -->
                    <div class="flex ">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="ZipCode" name="ZipCode" wire:model="ZipCode" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                            border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="ZipCode" class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                            scale-75 top-2 z-10 origin-[0] bg-white px-2
                            peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                            peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                            peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                รหัสไปรษณีย์ <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('ZipCode') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-between mt-4 font-anuphan">
                    <button type="button" class="px-4 py-2 text-gray-700 bg-gray-200 rounded" wire:click="prevStep">
                        <i class="mr-1 fas fa-arrow-left"></i> ย้อนกลับ
                    </button>
                    <button type="button" class="px-4 py-2 text-white bg-blue-500 rounded" wire:click="nextStep">
                        ถัดไป <i class="ml-1 fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Step 4: Contact Information -->
            <div x-show="$wire.currentStep === 4" class="p-4">
                <!-- แถวที่ 1 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- Email -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="email" id="Email" name="Email" wire:model="Email"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Email"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Email
                            </label>
                        </div>
                        @error('Email') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- เบอร์โทรศัพท์ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Tel" name="Tel" wire:model="Tel"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Tel"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เบอร์โทรศัพท์
                            </label>
                        </div>
                        @error('Tel') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- แถวที่ 2 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- Latitude -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Latitude" name="Latitude" wire:model="Latitude"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Latitude"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Latitude
                            </label>
                        </div>
                        @error('Latitude') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- Longitude -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="Longitude" name="Longitude" wire:model="Longitude"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="Longitude"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Longitude
                            </label>
                        </div>
                        @error('Longitude') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <hr class="mb-2 border-gray-300">
                <div class="mb-4 font-semibold text-gray-700 text-md font-anuphan">ข้อมูลญาติ</div>
                <!-- แถวที่ 3 -->
                <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                    <!-- ชื่อผู้ติดต่อ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="FamilyName" name="FamilyName" wire:model="FamilyName"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="FamilyName"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                ชื่อผู้ติดต่อ
                            </label>
                        </div>
                        @error('FamilyName') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                    <!-- เบอร์โทรศัพท์ญาติ -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="FamilyMembers" name="FamilyMembers" wire:model="FamilyMembers"
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="FamilyMembers"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                เบอร์โทรศัพท์
                            </label>
                        </div>
                        @error('FamilyMembers') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-between mt-4 font-anuphan">
                    <button type="button" class="px-4 py-2 text-gray-700 bg-gray-200 rounded" wire:click="prevStep">
                        <i class="mr-1 fas fa-arrow-left"></i> ย้อนกลับ
                    </button>
                    <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded">
                        {{ $edit ? 'อัปเดตข้อมูล' : 'บันทึกข้อมูล' }}
                    </button>
                </div>
            </div>
        </form>
    </x-modal>
    <!-- End Model ADD Employee -->
</div>
