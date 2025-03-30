<div class="container px-4 py-6 mx-auto">
    <!-- Search Input -->
    <div class="mb-4">
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search..."
            class="w-full px-4 py-2 border rounded-lg md:w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <!-- Responsive Table Container -->
    <div class="hidden overflow-hidden bg-white rounded-lg shadow-md md:block">
        <div class="overflow-x-auto font-anuphan">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="text-center bg-gray-200">
                    <tr>
                        <th wire:click="sortBy('EmpCode')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            รหัสพนักงาน
                            @if($sortField === 'EmpCode')
                            {!! $sortDirection === 'asc' ? '&uarr;' : '&darr;' !!}
                            @endif
                        </th>
                        <th wire:click="sortBy('EmpName')"
                            class="px-6 py-3 tracking-wider text-left text-gray-500 uppercase cursor-pointer font-base text-md">
                            ชื่อ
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
                        <td class="px-6 py-4 whitespace-nowrap">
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
        <!-- Pagination -->
        {{-- <div class="flex items-center justify-between px-6 py-3 border-t border-gray-200 bg-gray-50">
            <div class="flex justify-between flex-1 sm:hidden">
                @if($employees->onFirstPage())
                <span class="px-3 py-1 text-sm font-medium text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                    Previous
                </span>
                @else
                <button wire:click="previousPage"
                    class="px-3 py-1 text-sm font-medium text-gray-700 bg-white rounded-md hover:bg-gray-50">
                    Previous
                </button>
                @endif

                @if($employees->hasMorePages())
                <button wire:click="nextPage"
                    class="px-3 py-1 ml-3 text-sm font-medium text-gray-700 bg-white rounded-md hover:bg-gray-50">
                    Next
                </button>
                @else
                <span
                    class="px-3 py-1 ml-3 text-sm font-medium text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                    Next
                </span>
                @endif
            </div>

            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Showing
                        <span class="font-medium">{{ $employees->firstItem() }}</span>
                        to
                        <span class="font-medium">{{ $employees->lastItem() }}</span>
                        of
                        <span class="font-medium">{{ $employees->total() }}</span>
                        results
                    </p>
                </div>
                <div>
                    <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <!-- Previous Page Link -->
                        @if($employees->onFirstPage())
                        <span aria-disabled="true" aria-label="Previous">
                            <span
                                class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-300 cursor-not-allowed rounded-l-md"
                                aria-hidden="true">
                                &laquo;
                            </span>
                        </span>
                        @else
                        <button wire:click="previousPage" aria-label="Previous"
                            class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50">
                            &laquo;
                        </button>
                        @endif

                        <!-- Page Links -->
                        @foreach($employees->getUrlRange(1, $employees->lastPage()) as $page => $url)
                        @if($page == $employees->currentPage())
                        <span aria-current="page"
                            class="relative z-10 inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 border border-blue-500 bg-blue-50">
                            {{ $page }}
                        </span>
                        @else
                        <button wire:click="gotoPage({{ $page }})"
                            class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50">
                            {{ $page }}
                        </button>
                        @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if($employees->hasMorePages())
                        <button wire:click="nextPage" aria-label="Next"
                            class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50">
                            &raquo;
                        </button>
                        @else
                        <span aria-disabled="true" aria-label="Next">
                            <span
                                class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-300 cursor-not-allowed rounded-r-md"
                                aria-hidden="true">
                                &raquo;
                            </span>
                        </span>
                        @endif
                    </nav>
                </div>
            </div>
        </div> --}}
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
                    <h3 class="font-bold text-gray-900">{{ $employee->EmpName }}</h3>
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

                    @isset($employee->ReligionID)
                    <div>
                        <p class="text-xs font-medium text-gray-500">Salary</p>
                        <p class="text-sm">${{ number_format($employee->ReligionID, 0) }}</p>
                    </div>
                    @endisset

                    <div class="relative hs-dropdown">
                        <button id="hs-dropdown-default" type="button"
                            class="inline-flex items-center justify-center px-5 py-2 text-lg font-semibold tracking-wide text-center text-gray-900 align-middle duration-500 rounded-md hs-dropdown-toggle hover:text-blue-500">
                            ...
                        </button>

                        <div
                            class="hs-dropdown-menu hs-dropdown-open:opacity-100 min-w-48 transition-[opacity,margin] mt-4 opacity-0 z-10 bg-white shadow-lg rounded-lg border border-default-100 p-1.5 hidden">
                            <ul class="flex flex-col gap-1">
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
</div>