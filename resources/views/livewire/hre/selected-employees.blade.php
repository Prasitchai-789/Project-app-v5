<div>
    <!-- Entry Controls -->
    <div class="p-4 border-b bg-gray-50">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 font-anuphan">
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">วันที่ทำ OT</label>
                <input type="date" wire:model="OTDate"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block mb-1 text-sm font-medium text-gray-700">ประเภท OT</label>
                <select wire:model="TypeOTID"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="1000">ล่วงเวลาปกติ</option>
                    <option value="1001">ล่วงเวลาวันหยุด</option>
                    <option value="1002">ล่วงเวลาวันนักขัตฤกษ์</option>
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button wire:click="saveOvertime"
                    class="flex items-center justify-center flex-1 px-4 py-2.5 text-white transition duration-200 bg-green-600 rounded-lg hover:bg-green-700">
                    <i class="mr-2 fas fa-save"></i> บันทึก
                </button>
                {{-- <button wire:click="generatePDF"
                    class="flex items-center justify-center flex-1 px-4 py-2.5 text-white transition duration-200 bg-red-600 rounded-lg hover:bg-red-700">
                    <i class="mr-2 fas fa-file-pdf"></i> PDF
                </button> --}}
            </div>
        </div>
    </div>

    <!-- Overtime Entries Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 font-anuphan">
                <tr>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        ชื่อ-สกุล</th>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        เวลาเริ่ม</th>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        เวลาสิ้นสุด</th>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        รวม (ชม.)</th>
                    <th scope="col"
                        class="w-10 px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @if(count($selectedEmployees) > 0)
                {{-- @foreach($employees->whereIn('EmpID', $selectedEmployees) as $employee) --}}
                @foreach($employees as $employee)

                <tr class="transition-colors duration-150 hover:bg-green-50 font-anuphan">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $employee->empTitle->EmpTitleName }}{{
                            $employee->EmpName }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <input type="time" wire:model="employeeTimeData.{{ $employee->EmpID }}.TimeStart"
                            wire:key="time-start-{{ $employee->EmpID }}"
                            wire:change="calculateTotalOT('{{ $employee->EmpID }}')"
                            class="w-full px-2 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <input type="time" wire:model="employeeTimeData.{{ $employee->EmpID }}.TimeEnd"
                            wire:key="time-end-{{ $employee->EmpID }}"
                            wire:change="calculateTotalOT('{{ $employee->EmpID }}')"
                            class="w-full px-2 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <input type="text"  wire:model="employeeTimeData.{{ $employee->EmpID }}.TotalOT" tabindex="-1"
                            class="w-full px-2 py-1 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button wire:click="removeEmployee({{ $employee->EmpID }})" tabindex="-1"
                            class="text-red-500 transition-colors duration-200 hover:text-red-700">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="5" class="p-6 text-sm text-center text-gray-500 font-anuphan">
                        ยังไม่มีพนักงานที่เลือก
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Summary Section -->
    <div class="p-4 border-t bg-gray-50">
        <div class="flex flex-col items-center justify-between sm:flex-row font-anuphan">
            <div class="mb-2 text-sm text-gray-600 sm:mb-0">
                <span class="font-medium">จำนวนพนักงาน:</span> {{ count($selectedEmployees) }} คน
            </div>
            <div class="mb-2 text-sm text-gray-600 sm:mb-0">
                <span class="font-medium">ประเภท OT:</span> ล่วงเวลาปกติ
            </div>
        </div>
    </div>

</div>
