<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'รายงานบันทึก OT'])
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
            </div>

        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 ">
                <thead class="rounded-lg shadow-md bg-gray-50 font-anuphan">
                    <tr>
                        <th class="px-6 py-3 font-bold tracking-wider text-gray-500 uppercase text-start text-md">
                            วันที่ลา
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-gray-500 uppercase text-start text-md">
                            พนักงาน
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-gray-500 uppercase text-start text-md">
                            ฝ่าย
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            ประเภท OT
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            ตั้งแต่เวลา - เวลา
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-gray-500 uppercase text-end text-md">
                            จำนวนชั่วโมง
                        </th>
                        <th class="px-6 py-3 font-bold tracking-wider text-center text-gray-500 uppercase text-md">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 font-anuphan">
                    @forelse ($overtimes as $overtime)
                    <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                        <td class="px-6 py-3 text-sm text-gray-900 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($overtime->OTDate)->locale('th')->translatedFormat('d F Y') }}
                        </td>
                        <td class="px-6 py-3 whitespace-nowrap">
                            <div class="flex items-center">
                                {{-- <div class="flex-shrink-0 w-10 h-10">
                                    <img class="w-10 h-10 rounded-full"
                                        src="{{ $overtime->employee->Image ? asset('storage/'.$overtime->employee->Image) : asset('images/users/avatar-7.jpg')}}"
                                        alt="">
                                </div> --}}
                                <div class="">
                                    <div class="font-medium text-blue-700 text-md">{{
                                        $overtime->employee->empTitle->EmpTitleName }}{{ $overtime->employee->EmpName }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-sm whitespace-nowrap">
                            {{ $overtime->employee->webDept->DeptName ?? '' }}
                        </td>
                        <td class="px-6 py-3 text-sm text-center whitespace-nowrap">
                            {{ $overtime->overtimeType->TypeOTName ?? '' }}
                        </td>
                        <td class="px-6 py-3 text-sm font-bold text-center whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($overtime->TimeStart)->format('H:i') }} - {{
                            \Carbon\Carbon::parse($overtime->TimeEnd)->format('H:i') }} น.
                        </td>

                        <td class="px-6 py-3 text-sm font-bold text-green-600 whitespace-nowrap text-end">
                            {{ number_format($overtime->TotalOT, 1) }}
                        </td>

                        <td class="px-6 py-3 text-sm text-center whitespace-nowrap">
                            <a href="javascript:void(0)" wire:click='confirmEdit({{ $overtime->OTID }})'>
                                <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                            </a>
                            @can('delete user')
                            <a href="javascript:void(0)" wire:click='confirmDelete({{ $overtime->OTID }})'>
                                <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                            </a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-sm text-center ">
                            ไม่พบข้อมูลคำขอลางาน
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $overtimes->links('vendor.livewire.custom-pagination') }}
        </div>
    </div>

    <div>
        <!-- Model ADD  -->
        <x-modal title="แก้ไขข้อมูล" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">
            <form class="p-4 form" wire:submit.prevent="{{ $edit ? 'updateOT' : 'saveOT' }}"
                id="formAddOT">

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="EmpID" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            ชื่อ-นามสกุล
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpID" name="EmpID" wire:model="EmpID" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($overtimes as $overtime)
                                <option value="{{ $overtime->EmpID }}">
                                    {{ $overtime->employee->empTitle->EmpTitleName }}{{ $overtime->employee->EmpName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="">
                        <label for="TypeOTID" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            ประเภท OT
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TypeOTID" name="TypeOTID" wire:model="TypeOTID" required>
                                <option selected value="">เลือก...</option>
                                <option value="1000">ล่วงเวลาปกติ</option>
                                <option value="1001">ล่วงเวลาวันหยุด</option>
                                <option value="1002">ล่วงเวลาวันนักขัตฤกษ์</option>

                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-3 font-anuphan">
                    <div class="">
                        <label for="TimeStart" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            เวลาเริ่ม
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="time" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TimeStart" name="TimeStart" wire:model="TimeStart" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="TimeEnd" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            เวลาสิ้นสุด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="time" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TimeEnd" name="TimeEnd" wire:model="TimeEnd" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="TotalOT" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            จำนวน OT
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-arrow-up-1-9"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TotalOT" name="TotalOT" wire:model="TotalOT" required />
                            @error('TotalOT') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                        </div>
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
</div>
