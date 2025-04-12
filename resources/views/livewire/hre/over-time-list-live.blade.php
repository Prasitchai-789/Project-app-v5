<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูล OT พนักงานทั้งหมด'])

    <div class="p-4 mb-0 bg-white rounded-lg shadow-lg">
        <div class="flex flex-col items-stretch gap-4 mb-4 md:flex-row md:items-center">
            <!-- Search Box -->
            <div class="relative flex-1 font-anuphan">
                <div class="relative">
                    <input wire:model.lazy="search" type="text" placeholder="ค้นหาพนักงาน..."
                        class="w-full px-10 py-2.5 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                    <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Department Selector -->
            <div class="flex items-stretch w-full md:w-auto">
                <div
                    class="flex items-center justify-center px-3 font-semibold bg-gray-100 border border-r-0 border-gray-300 rounded-l-md">
                    <i class="text-gray-600 fa-solid fa-users"></i>
                </div>
                <div class="relative flex-1">
                    <select id="DeptSelect" name="DeptSelect" wire:model="DeptSelect" wire:change="changeCompany"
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
                        ฝ่าย <span class="text-red-500">*</span>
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
                                class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase border cursor-pointer font-base text-md">
                                รหัสพนักงาน
                                @if($sortField === 'EmpCode')
                                {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                                @endif
                            </th>
                            <th wire:click="sortBy('EmpName')"
                                class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase border cursor-pointer font-base text-md">
                                ชื่อ - นามสกุล
                                @if($sortField === 'EmpName')
                                {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                                @endif
                            </th>
                            <th wire:click="sortBy('DeptName')"
                                class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                                ฝ่าย
                            </th>
                            @foreach($dates as $date)
                            <th class="px-4 py-2 text-center">{{ \Carbon\Carbon::parse($date)->format('j M') }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($employees as $employee)
                        <tr
                            class="{{ $employee->Status == 1 ? 'text-gray-800 hover:bg-gray-100 hover:text-primary border' : 'text-red-800 hover:bg-gray-100 hover:text-primary border' }}">

                            <td class="px-4 py-4 border whitespace-nowrap">
                                <div class="text-sm font-medium">{{ $employee->EmpCode }}</div>
                            </td>
                            <td class="px-2 py-4 border whitespace-nowrap">
                                <div class="text-sm">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</div>
                            </td>
                            <td class="px-2 py-4 border whitespace-nowrap">
                                <div class="text-sm">{{$employee->webDept->DeptName ?? ''}}</div>
                            </td>
                            @foreach($dates as $date)
                            <td class="px-4 py-2 text-center border">
                                {{ $employee->ot_summary[$date] ?? '-' }} {{-- OT ชั่วโมง หรือ - --}}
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
    @if($isLoading)
    <div id="loading" class="font-prompt" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
    border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        {{ $loadingMessage }}
        <button type="button"
            class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
            <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Loading...
        </button>
    </div>
    @endif
</div>
