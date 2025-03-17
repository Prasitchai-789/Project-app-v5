<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายแผนพัฒนาคุณภาพ', 'title' => 'ขอดำเนินการเอกสาร'])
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
                            <thead class="text-center bg-gray-200 text-deep-purple-accent-700">
                                <tr class="border">
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">มาตรฐาน</th>
                                    <th class="p-3 border">ประเภทเอกสาร</th>
                                    <th class="p-3 border">รหัสเอกสาร</th>
                                    <th class="p-3 border">ชื่อเอกสาร</th>
                                    <th class="p-3 border">แก้ไขครั้งที่</th>
                                    <th class="p-3 border">บังคับใช้เอกสาร</th>
                                    <th class="p-3 border">สถานะ</th>
                                    <th class="p-3 border">เอกสารแนบ</th>
                                    <th class="p-3 text-center border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($DARs as $DAR)
                                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                    <td class="p-2 text-center truncate border">
                                        {{ strftime('%d/%m/%Y', strtotime($DAR->created_at)) }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ $DAR->ISO }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        @if ($DAR->doctype)
                                        {{ $DAR->doctype->TypeNameTH }}
                                        @else
                                        N/A
                                        @endif
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ $DAR->DocCode }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ $DAR->DocName }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ $DAR->Revise }}
                                    </td>
                                    <td class="p-2 text-center truncate border">
                                        {{ strftime('%d/%m/%Y', strtotime($DAR->DateOfEnactment)) }}
                                    </td>
                                    <td class="p-2 font-semibold text-center text-blue-500 truncate border">
                                        @if ($DAR->Status == 1)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary/25 text-blue-800  min-w-[100px] max-w-[100px]">
                                            <span class="animate-ping w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                            รอดำเนินการ
                                        </span>
                                        @elseif ($DAR->Status == 2)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-regular fa-circle-check"></i>
                                            อนุมัติ
                                        </span>
                                        @elseif ($DAR->Status == 3)
                                        <button type="button" wire:click='confirmEdit({{ $DAR->id }})'
                                            class="hover:shadow-md hover:scale-105 inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-solid fa-share-from-square"></i>
                                            แก้ไข
                                        </button>
                                        @elseif ($DAR->Status == 4)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                            ยกเลิก
                                        </span>
                                        @endif
                                    </td>
                                    <td class="p-2 font-semibold text-center text-blue-400 truncate border">
                                        @if ($DAR->File)
                                        <i class="text-xl fa-solid fa-file-lines"></i>
                                        @else
                                        &nbsp;
                                        @endif
                                    </td>
                                    <td class="p-2 truncate border text-end">
                                        @if ($DAR->Status == 1)
                                        <a href="javascript:void(0)" wire:click='confirmEdit({{ $DAR->id   }})'>
                                            <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @endif

                                        @can('delete IT')
                                        <a href="javascript:void(0)" wire:click='confirmDelete({{ $DAR->id  }})'>
                                            <i class="mr-2 fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="flex mt-4">
                            {{ $DARs->links('vendor.livewire.custom-pagination') }}
                        </div>
                    </div>
                </div>
                <!-- End Table -->
            </div>
        </div>
        <!-- Model ADD  -->
        <x-modal title="บันทึกการดำเนินการ" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal" text_font="text-xl font-semibold text-default font-prompt"
            bg="bg-gray-200">
            <form wire:submit.prevent="{{ $edit ? 'updateDAR' : 'saveDAR' }}" id="formAddDAR" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="ISO" class="block mb-2 text-sm font-medium text-gray-900 ">มาตรฐาน</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-award"></i>
                            </span>
                            <select type="text"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="ISO" name="ISO" wire:model="ISO" required>
                                <option selected value="">เลือก...</option>
                                <option value="9001">9001</option>
                                <option value="14001">14001</option>
                                <option value="Halal">Halal</option>
                            </select>
                        </div>
                        @if ($errors->has('ISO'))
                        <span class="text-sm text-red-500">{{ $errors->first('ISO') }}</span>
                        @endif
                    </div>
                    <div class="">
                        <label for="DocType" class="block mb-2 text-sm font-medium text-gray-900 ">ประเภทเอกสาร</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-paste"></i>
                            </span>
                            <select type="text"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="DocType" name="DocType" wire:model="DocType" required>
                                <option selected value="">เลือกประเภท...</option>
                                @foreach ($DocTypes as $DocType)
                                <option value="{{ $DocType->DocTypeID }}" class="font-semibold">
                                    {{ $DocType->TypeNameCode . ' : ' . $DocType->TypeNameTH }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @if ($errors->has('DocType'))
                        <span class="text-sm text-red-500">{{ $errors->first('DocType') }}</span>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="DocCode" class="block mb-2 text-sm font-medium text-gray-900 ">รหัสเอกสาร</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clipboard-list"></i>
                            </span>
                            <input type="text" id="DocCode" name="DocCode" wire:model="DocCode"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="DocName" class="block mb-2 text-sm font-medium text-gray-900 ">ชื่อเอกสาร</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clipboard-list"></i>
                            </span>
                            <input type="text" id="DocName" name="DocName" wire:model="DocName"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="Revise" class="block mb-2 text-sm font-medium text-gray-900 ">แก้ไขครั้งที่</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-copy"></i>
                            </span>
                            <input type="text" id="Revise" name="Revise" wire:model="Revise"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="DateOfEnactment"
                            class="block mb-2 text-sm font-medium text-gray-900 ">บังคับใช้เอกสาร</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-calendar-days"></i>
                            </span>
                            <input type="date" id="DateOfEnactment" name="DateOfEnactment" wire:model="DateOfEnactment"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-7000 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="Department" class="block mb-2 text-sm font-medium text-gray-900 ">ฝ่าย</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-users"></i>
                            </span>
                            <select type="text"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="Department" name="Department" wire:model="Department" required>
                                <option selected value="">เลือกฝ่าย...</option>
                                @foreach ($depts as $dept)
                                <option value="{{ $dept->DeptName }}">{{ $dept->DeptName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @if ($errors->has('Department'))
                        <span class="text-sm text-red-500">{{ $errors->first('Department') }}</span>
                        @endif
                    </div>
                    <div class="">
                        <label for="DARItem" class="block mb-2 text-sm font-medium text-gray-900 ">รายการ</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-code-compare"></i>
                            </span>
                            <select type="text"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="DARItem" name="DARItem" wire:model="DARItem" required>
                                <option selected value="">เลือก...</option>
                                <option value="DAR01">ขอออกเอกสารใหม่</option>
                                <option value="DAR02">ขอแก้ไข</option>
                                <option value="DAR03">ขอยกเลิก</option>
                                <option value="DAR04">ขอสำเนาเอกสารเพิ่ม</option>
                                <option value="DAR05">ขอขึ้นทะเบียนเอกสารภายนอก</option>
                                <option value="DAR06">อื่นๆ</option>
                            </select>
                        </div>
                        @if ($errors->has('CTGroupWork'))
                        <span class="text-sm text-red-500">{{ $errors->first('CTGroupWork') }}</span>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="Details" class="block mb-2 text-sm font-medium text-gray-900 font-prompt">
                            รายละเอียด
                        </label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-bookmark"></i>
                            </span>
                            <textarea type="text" placeholder=""
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                id="Details" name="Details" wire:model="Details">
                            </textarea>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="Details" class="block mb-2 text-sm font-medium text-gray-900 font-prompt">
                            Upload File
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center justify-center px-4 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-cloud-arrow-up"></i>
                                <p class="ml-4 whitespace-nowrap">Choose File</p>
                            </span>
                            <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none rounded-s-none" aria-describedby="file_input_help" id="File" type="file" name="File" wire:model="File">
                        </div>
                    </div>
                </div>


                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="bg-gray-200 text-default btn hover:scale-105 hover:shadow-md hover:bg-gray-300" href="#">
                        {{ $edit ? ' Update' : ' Save' }}
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->
    </div>
</div>
