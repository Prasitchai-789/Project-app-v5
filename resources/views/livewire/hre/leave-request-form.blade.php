<div >
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'แบบฟอร์มขอลางาน'])

    <div class="p-6 bg-white rounded-lg shadow-md">
        <form class="form " wire:submit.prevent="saveLeaveRequest" id="myForm">
            <div class="grid grid-cols-1 gap-4 m-2 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="EmpID"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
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
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="">
                    <label for="TypeDayOffID"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        ประเภทการลา
                    </label>

                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <select type="text"
                            class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="TypeDayOffID" name="TypeDayOffID" wire:model="TypeDayOffID" required>
                            <option selected value="">เลือก...</option>
                            @foreach ($leaveTypes as $leaveTypes)
                                <option value="{{ $leaveTypes->TypeDayOffID }}">
                                    {{ $leaveTypes->TypeDayOffName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-2 mb-3 md:grid-cols-2 font-anuphan">
                <div class="">
                    <label for="DateStart"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        วันที่เริ่ม
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="datetime-local" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="DateStart" name="DateStart" wire:model="DateStart" required />
                    </div>
                </div>
                <div class="">
                    <label for="DateEnd"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        วันที่สิ้นสุด
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <input type="datetime-local" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="DateEnd" name="DateEnd" wire:model="DateEnd" required />
                    </div>
                </div>
                <div class="">
                    <label for="TotalLeave"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        จำนวนวันลา
                    </label>
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-arrow-up-1-9"></i>
                        </div>
                        <input type="number" placeholder=""
                            class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                            id="TotalLeave" name="TotalLeave" wire:model="TotalLeave" required />
                            @error('TotalLeave') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-2 mb-3 md:grid-cols-1 font-anuphan">
                <div class="">
                    <label for="DocText"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-anuphan">
                        รายละเอียด
                    </label>
                    <textarea wire:model="DocText" id="DocText" rows="3" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    @error('DocText') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 m-2 md:grid-cols-1 font-anuphan">
                <div class="flex items-center justify-end px-4 py-3 gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary">
                        {{ 'ส่งคำขอ' }}
                    </button>
                </div>
            </div>
        </form>

        @if (session()->has('message'))
            <div class="p-4 mt-4 text-green-700 bg-green-100 border border-green-400 rounded">
                {{ session('message') }}
            </div>
        @endif
    </div>

</div>
