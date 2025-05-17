<div>
    <!-- Filter Controls -->
    <div class="p-4 border-b bg-gray-50">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block mb-1 text-sm font-medium text-gray-700 font-anuphan">เลือกฝ่าย</label>
                <select wire:model="selectedDepartment" wire:change="fetchEmployees"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-anuphan">
                    <option value="">-- กรุณาเลือกฝ่าย --</option>
                    @foreach($departments as $department)
                    <option value="{{ $department->DeptID }}">{{ $department->DeptName }}</option>
                    @endforeach
                </select>
            </div>
            {{-- <div class="flex items-end">
                <button wire:click="addSelectedEmployees"
                    class="flex items-center justify-center w-full px-4 py-2.5 text-white transition duration-200 bg-blue-600 rounded-lg hover:bg-blue-700 font-anuphan">
                    <i class="mr-2 fas fa-user-plus"></i> เพิ่ม
                </button>
            </div> --}}
        </div>
    </div>

    <!-- Employee Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 font-anuphan">
                <tr>
                    <th scope="col"
                        class="w-10 px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        {{-- <input type="checkbox"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"> --}}
                    </th>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        ชื่อ-สกุล</th>
                    <th scope="col"
                        class="px-4 py-3 font-bold tracking-wider text-left text-gray-500 uppercase text-md">
                        ฝ่าย/แผนก</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @if($selectedDepartment)
                <!-- Employee  -->
                @foreach($employees as $employee)
                <tr class="transition-colors duration-150 hover:bg-blue-50 font-anuphan">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <input type="checkbox" wire:model="selectedEmployees"  value="{{ $employee->EmpID }}" wire:change="syncSelectedEmployees({{ json_encode($selectedEmployees) }})"
                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center">
                            <div
                                class="flex items-center justify-center flex-shrink-0 w-10 h-10 mr-3 bg-blue-100 rounded-full">
                                <img class="w-10 h-10 rounded-full"
                                    src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg')}}"
                                    lt="{{ $employee->EmpName }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/users/avatar-default.jpg') }}'">
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $employee->empTitle->EmpTitleName }}{{
                                    $employee->EmpName }}</div>
                                <div class="text-xs text-gray-500">{{ $employee->EmpCode }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $employee->webDept->DeptName }}</div>
                    </td>
                </tr>
                @endforeach
                @endif
                @if($employees->isEmpty())
                <tr>
                    <td colspan="4" class="text-center text-gray-500 ">ไม่มีข้อมูลพนักงาน</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

</div>
