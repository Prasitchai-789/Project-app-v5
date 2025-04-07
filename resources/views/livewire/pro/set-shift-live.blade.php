<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายผลิตและวิศวกรรม', 'title' => 'ตั้งเวลาทำงาน'])
    <!-- ตารางข้อมูล -->
    <div class="page-header">
        <div class="page-header">
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <!-- ส่วนของปุ่มต่างๆ -->
                    <button type="button"
                        class="px-4 py-2 text-sm font-bold text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105"
                        wire:click='openModal'>
                        CREATE
                    </button>
                </div>
                <!-- Table -->
                <div class='overflow-auto rounded-lg'>
                    <div class="rounded-lg font-anuphan">
                        <table class="w-full border border-collapse">
                            <thead class="text-center text-white bg-success">
                                <tr class="border">
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">กะทำงาน</th>
                                    <th class="p-3 border">ทีม</th>
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">เวลา</th>
                                    <th class="p-3 border">ผลิตได้ (กะบะ)</th>
                                    <th class="p-3 text-center border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setShifts as $setShift)
                                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                    <td class="p-2 text-center truncate border">
                                        {{ strftime('%d/%m/%Y', strtotime($setShift->created_at)) }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        @if ($setShift->CTShift == 'Shift1')
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-purple-100 text-purple-800 min-w-[60px] max-w-[60px] font-bold">
                                            <span class="w-1.5 h-1.5 inline-block bg-purple-400 rounded-full"></span>
                                            กะ 1
                                        </span>
                                        @elseif ($setShift->CTShift == 'Shift2')
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[60px] max-w-[60px] font-bold">
                                            <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                            กะ 2
                                        </span>
                                        @elseif ($setShift->CTShift == 'Shift3')
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-purple-100 text-purple-800 min-w-[60px] max-w-[60px] font-bold">
                                            <span class="w-1.5 h-1.5 inline-block bg-purple-400 rounded-full"></span>
                                            กะ 3
                                        </span>
                                        @endif
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        @if ( $setShift->CTGroupWork == "A")
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-pink-100 text-pink-800 min-w-[60px] max-w-[60px] font-bold">
                                            <span class="w-1.5 h-1.5 inline-block bg-pink-400 rounded-full"></span>
                                            กะ A
                                        </span>
                                        @else
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-2 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[60px] max-w-[60px] font-bold">
                                            <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                            กะ B
                                        </span>
                                        @endif
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ strftime('%d', strtotime($setShift->CTDateStart)) }} -
                                        {{ strftime('%d/%m/%Y', strtotime($setShift->CTDateEnd)) }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ strftime(' %H:%M', strtotime($setShift->CTTimeStart)) }} -
                                        {{ strftime(' %H:%M', strtotime($setShift->CTTimeEnd)) }} น</td>

                                    <td class="p-2 font-semibold text-center text-blue-500 truncate border">{{
                                        $setShift->CTAmnt }} กะบะ</td>
                                    <td class="p-2 text-center truncate border">
                                        <a href="javascript:void(0)" wire:click='confirmEdit({{ $setShift->id   }})'>
                                            <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @can('delete IT')
                                        <a href="javascript:void(0)" wire:click='confirmDelete({{ $setShift->id  }})'>
                                            <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="flex mt-4">
                            {{ $setShifts->links('vendor.livewire.custom-pagination') }}
                        </div>
                    </div>
                </div>
                <!-- End Table -->
            </div>
        </div>
        <!-- Model ADD  -->
        <x-modal title="บันทึกการทำงาน" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal"
            bg="bg-success">
            <form wire:submit.prevent="{{ $edit ? 'updateShift' : 'saveShift' }}" id="formAddShift" method="POST">
                <div class="grid grid-cols-2 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="created_at"
                            class="block mb-2 text-sm font-medium text-gray-900 ">ข้อมูลวันที่</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-calendar-days"></i>
                            </span>
                            <input type="date" id="created_at" name="created_at" wire:model="created_at"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="CTShift"
                            class="block mb-2 text-sm font-medium text-gray-900 ">ช่วงเวลา</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-shuffle"></i>
                            </span>
                            <select type="text"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="CTShift" name="CTShift" wire:model="CTShift" required>
                                <option value="">เลือกกะ...</option>
                                <option value="Shift1">กะ 1</option>
                                <option value="Shift2">กะ 2</option>
                                <option value="Shift3">กะ 3</option>
                            </select>
                        </div>
                        @if ($errors->has('CTShift'))
                        <span class="text-sm text-red-500">{{ $errors->first('CTShift') }}</span>
                        @endif
                    </div>
                    <div class="">
                        <label for="CTGroupWork"
                            class="block mb-2 text-sm font-medium text-gray-900 ">ทีม</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-people-group"></i>
                            </span>
                            <select type="text"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="CTGroupWork" name="CTGroupWork" wire:model="CTGroupWork" required>
                                <option selected value="">เลือก...</option>
                                <option value="A">กะ A</option>
                                <option value="B">กะ B</option>
                            </select>
                        </div>
                        @if ($errors->has('CTGroupWork'))
                        <span class="text-sm text-red-500">{{ $errors->first('CTGroupWork') }}</span>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="CTDateStart"
                            class="block mb-2 text-sm font-medium text-gray-900 ">วันที่เข้างาน</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-calendar-days"></i>
                            </span>
                            <input type="date" id="CTDateStart" name="CTDateStart" wire:model="CTDateStart"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="CTTimeStart"
                            class="block mb-2 text-sm font-medium text-gray-900 ">เวลาเข้างาน</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clock"></i>
                            </span>
                            <input type="time" id="CTTimeStart" name="CTTimeStart" wire:model="CTTimeStart"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="CTDateEnd"
                            class="block mb-2 text-sm font-medium text-gray-900 ">วันที่เลิกงาน</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-calendar-days"></i>
                            </span>
                            <input type="date" id="CTDateEnd" name="CTDateEnd" wire:model="CTDateEnd"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="CTTimeEnd"
                            class="block mb-2 text-sm font-medium text-gray-900 ">เวลาเลิกงาน</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clock"></i>
                            </span>
                            <input type="time" id="CTTimeEnd" name="CTTimeEnd" wire:model="CTTimeEnd"
                                class="rounded-s-none rounded-md bg-gray-50 border text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="CTRemarks"
                            class="block mb-2 text-sm font-medium text-gray-900 font-prompt">
                            หมายเหตุ
                        </label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-bookmark"></i>
                            </span>
                            <textarea type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="CTRemarks" name="CTRemarks" wire:model="CTRemarks">
                            </textarea>
                        </div>
                    </div>
                </div>

                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-success" href="#">
                        {{ $edit ? ' Update' : ' Save' }}
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->
    </div>

</div>
