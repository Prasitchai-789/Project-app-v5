<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลพนักงาน'])

    <div class="p-4 mb-0 bg-white rounded-lg shadow-lg">
        <div class="flex flex-col items-center justify-between gap-4 mb-4 space-y-4 md:flex-row md:items-center md:justify-between md:space-y-0">
            <!-- Search Input -->
            <div class="relative flex flex-1 w-full md:w-auto font-anuphan">
                <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input wire:model.lazy="search" type="text" placeholder="ค้นหาพนักงาน..."
                    class="w-full px-10 py-2 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
            </div>

            <!-- Department Selector -->
            <div class="flex flex-1 w-full md:w-auto">
                <div
                    class="flex items-center justify-center px-3 font-semibold bg-gray-100 border border-r-0 border-gray-300 rounded-l-md">
                    <i class="text-gray-600 fa-solid fa-users"></i>
                </div>
                <div class="relative flex-1 min-w-[200px]">
                    <select id="DeptSelect" name="DeptSelect" wire:model="DeptSelect" wire:change="changeDept"
                        class="block w-full h-full px-2.5 pb-2 pt-2.5 text-sm text-gray-900 bg-white border border-gray-300 rounded-r-md appearance-none font-anuphan focus:outline-none focus:ring-1 focus:border-blue-600 peer">
                        <option value="all">เลือกทุกฝ่าย...</option>
                        @foreach ($depts as $dept)
                        <option value="{{ $dept->DeptID }}" {{ old('DeptID')==$dept->DeptID ? 'selected' : '' }}>
                            {{ $dept->DeptName }}
                        </option>
                        @endforeach
                    </select>
                    <label for="DeptSelect"
                        class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 scale-75 top-2 z-10 origin-[0] bg-white px-2 font-anuphan peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75 peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                        ฝ่าย
                    </label>
                </div>
            </div>
        </div>


        <div class="hidden overflow-hidden bg-white shadow-md md:block">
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
                            <th wire:click="sortBy('DeptName')"
                                class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                                ฝ่าย
                            </th>
                            @foreach($leaveTypes as $typeName)
                            <th class="px-4 py-2 text-center">{{ $typeName }}</th>
                            @endforeach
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
                            @foreach($leaveTypes as $typeId => $typeName)
                            <td class="px-4 py-2 text-center">
                                {{ $employee->leave_summary[$typeId] ?? "-" }}
                            </td>
                            @endforeach
                            <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                <a href="{{ route('employee.view', ['employeeViewId' => $employee->EmpID]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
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

        <!-- Mobile View -->
        <div class="space-y-2 md:hidden">
            <div class=" w-[450px]">
                <div class="relative font-anuphan">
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
            </div>

            @forelse($employees as $employee)
            <div x-data="{ expanded: false }"
                class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">

                <!-- Header - Clickable Area -->
                <button @click="expanded = !expanded"
                    class="flex items-center justify-between w-full gap-2 px-4 py-3 text-left transition-colors font-anuphan focus:outline-none bg-gray-50 hover:bg-gray-100">

                    <div class="flex items-center w-full gap-4">
                        <!-- Image -->
                        <div class="flex items-center">
                            <img class="w-10 h-10 rounded-full"
                                src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg')}}"
                                alt="">
                            <div class="ml-4">
                                <div class="text-sm font-medium text-blue-700">
                                    {{ $employee->empTitle->EmpTitleName }}{{ $employee->EmpName }}
                                </div>
                                <div class="text-xs text-gray-500">ฝ่าย{{ $employee->webDept->DeptName ?? '' }}
                                </div>
                            </div>

                        </div>

                    </div>
                    <a href="{{ route('employee.view', ['employeeViewId' => $employee->EmpID]) }}">
                        <i class="fa-regular fa-eye text-primary hover:text-blue-700 me-4 hover:scale-110"
                            style="font-size: 16px;"></i>
                    </a>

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
                    <div class="mt-2 text-sm">
                        <p><span class="mb-2 font-medium ">รหัสพนักงาน:</span> {{ $employee->EmpCode }}</p>
                        <p><span class="font-medium">ตำแหน่ง:</span> {{ $employee->Position }}</p>
                    </div>

                    <div class="mt-3">
                        <h4 class="font-medium text-gray-700">สรุปการลา</h4>
                        <div class="grid grid-cols-2 gap-2 mt-2">
                            @foreach($leaveTypes as $typeId => $typeName)
                            <div class="flex justify-between p-2 rounded bg-gray-50">
                                <span class="text-gray-600">{{ $typeName }}</span>
                                <span class="font-medium">{{ $employee->leave_summary[$typeId] ?? "-" }} วัน</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-4 text-sm text-center text-gray-500 rounded-lg bg-gray-50">
                ไม่พบข้อมูลคำขอลางาน
            </div>
            @endforelse
            <!-- Pagination -->
            <div class="mt-4">
                {{ $employees->links('vendor.livewire.custom-pagination') }}
            </div>
        </div>
    </div>
</div>
