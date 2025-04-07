<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลพนักงาน'])

    <div class="p-4 mb-0 bg-white rounded-lg shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="flex justify-between">
                <div
                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                    <i class="fa-regular fa-building"></i>
                </div>
                <div class="relative flex-1">
                    <select id="CompanySelect" name="CompanySelect" wire:model="CompanySelect"
                        wire:change="changeCompany"
                        class="h-[42px] rounded-s-none rounded-md block px-2.5 pb-2 pt-2.5 w-full text-sm text-gray-900 bg-white font-anuphan
                                    border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                        <option value="ISP">บริษัท อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด</option>
                        <option value="MUN">บริษัท มั่นสกลการเกษตร จำกัด</option>
                        <option value="INF">บริษัท อินฟินิตี้ มีเดีย แอนด์โปรดักส์ จำกัด</option>
                    </select>
                    <label for="CompanySelect"
                        class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4 font-anuphan
                                    scale-75 top-2 z-10 origin-[0] bg-white px-2
                                    peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                    peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                    peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                        บริษัทที่สังกัด <span class="text-red-500">*</span>
                    </label>
                </div>
            </div>
            <button type="button"
                class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500"
                wire:click=openModal @click="show = true">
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
    </div>
</div>
