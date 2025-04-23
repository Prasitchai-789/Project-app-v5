<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูล OT พนักงาน'])

    <div class="p-4 mb-0 bg-white rounded-lg shadow-lg">
        <!-- Search Box (คงเดิม) -->
        <div class="flex-wrap items-center justify-between hidden gap-4 mb-4 md:flex">

            <!-- 🔍 Search Input -->
            <div class="relative md:w-[500px] font-anuphan sm:w-[300px]">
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

            <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center font-anuphan">

                <!-- 🧾 Month Filter -->
                <div class="w-full sm:w-auto">
                    <select id="monthFilter" name="monthFilter" wire:model="monthFilter" wire:change="changeMonth"
                        class="w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">เลือกเดือน</option>
                        <option value="1">มกราคม</option>
                        <option value="2">กุมภาพันธ์</option>
                        <option value="3">มีนาคม</option>
                        <option value="4">เมษายน</option>
                        <option value="5">พฤษภาคม</option>
                        <option value="6">มิถุนายน</option>
                        <option value="7">กรกฎาคม</option>
                        <option value="8">สิงหาคม</option>
                        <option value="9">กันยายน</option>
                        <option value="10">ตุลาคม</option>
                        <option value="11">พฤศจิกายน</option>
                        <option value="12">ธันวาคม</option>
                    </select>
                </div>

                <!-- 📤 Export Button -->
                <div>
                    <button wire:click='exportOvertimeExcel'
                        class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white transition-all bg-green-500 rounded-lg shadow-md hover:bg-green-600 hover:shadow-lg hover:scale-105">
                        <i class="fa-solid fa-file-excel"></i>
                        <span>Export OT Excel</span>
                    </button>
                </div>

            </div>


        </div>





        <div class="hidden overflow-hidden bg-white shadow-md md:block">
            <div class="overflow-x-auto font-anuphan">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="text-center bg-gray-200">
                        <tr>
                            <th wire:click="sortBy('EmpCode')"
                                class="sticky left-0 min-w-[140px] z-10 px-6 py-3 tracking-wider text-left text-gray-500 uppercase bg-gray-200 border cursor-pointer font-base text-md">
                                รหัสพนักงาน
                                @if($sortField === 'EmpCode')
                                {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                                @endif
                            </th>
                            <th wire:click="sortBy('EmpName')"
                                class="sticky left-[135px] min-w-[200px] z-10 bg-gray-200 px-6 py-3 border px-6 py-3 tracking-wider text-left text-gray-500 uppercase border cursor-pointer font-base text-md">
                                ชื่อ - นามสกุล
                                @if($sortField === 'EmpName')
                                {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                                @endif
                            </th>
                            <th wire:click="sortBy('DeptName')"
                                class="sticky left-[285px] min-w-[180px] z-10 bg-gray-200 px-6 py-3 border px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                                ฝ่าย
                            </th>

                            @php
                            use Carbon\Carbon;
                            Carbon::setLocale('th');

                            $thaiDays = ['อา.', 'จ.', 'อ.', 'พ.', 'พฤ.', 'ศ.', 'ส.'];
                            @endphp

                            @foreach($dates as $date)
                            @php
                            $carbonDate = Carbon::parse($date);
                            $dayOfWeek = $carbonDate->dayOfWeek; // 0 = อาทิตย์
                            $dayShort = $thaiDays[$dayOfWeek];
                            $isSunday = $dayOfWeek === 0;
                            @endphp

                            <th class="px-4 py-2 text-center  {{ $isSunday ? 'bg-red-500 text-white' : '' }}">
                                {{ $dayShort }} {{ $carbonDate->format('j M') }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($employees as $employee)
                        <tr
                            class="{{ $employee->Status == 1 ? 'text-gray-800 hover:bg-gray-100 hover:text-primary border' : 'text-red-800 hover:bg-gray-100 hover:text-primary border' }}">

                            <td class="sticky left-0 min-w-[140px] px-4 py-4 bg-white border whitespace-nowrap">
                                <div class="text-sm font-medium">{{ $employee->EmpCode }}</div>
                            </td>
                            <td
                                class="sticky left-[107px] min-w-[200px] bg-white border px-4 py-4 px-2 py-4 border whitespace-nowrap">
                                <div class="text-sm">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</div>
                            </td>
                            <td
                                class="sticky left-[285px] min-w-[180px] bg-white border px-4 py-4 px-2 py-4 border whitespace-nowrap">
                                <div class="text-sm">{{$employee->webDept->DeptName ?? ''}}</div>
                            </td>
                            @foreach($dates as $date)
                            @php
                            $carbonDate = Carbon::parse($date);
                            $dayOfWeek = $carbonDate->dayOfWeek; // 0 = อาทิตย์
                            $dayShort = $thaiDays[$dayOfWeek];
                            // $isSunday = $dayOfWeek === 0;
                            $employeeDayOff = $employee->DayOff ?? 0;

                            $isEmployeeDayOff = $dayOfWeek == $employeeDayOff;
                            @endphp
                            <td
                                class="px-4 py-2 text-center border {{ $isEmployeeDayOff ? 'bg-red-400 text-white font-bold' : '' }}">
                                {{ $employee->ot_summary[$date] ?? '-' }}
                            </td>
                            @endforeach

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
    <div id="loading" wire:click="exportOvertimeExcel" wire:loading wire:loading.attr="disabled" class="font-prompt"
        style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
    border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        Export To Excel...
        <button type="button"
            class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
            <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Loading...
        </button>
    </div>

    <div id="loading" wire:click="changeMonth" wire:loading wire:loading.attr="disabled" class="font-prompt"
        style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
    border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        กำลังโหลดข้อมูล...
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
