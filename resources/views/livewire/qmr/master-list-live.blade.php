<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายแผนพัฒนาคุณภาพ', 'title' => 'รายการใบขอดำเนินการเอกสาร'])

    <div class="grid gap-5 mb-2 xl:grid-cols-4 md:grid-cols-2">
        <div class="shadow card border-left-blue">
            <div class="card-body">
                <div class="mb-4">
                    <span {{--
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    --}}
                    <h5 class="truncate card-title font-prompt">รอดำเนินการ</h5>
                </div>

                <div class="flex items-center justify-end mb-4">
                    <h2 class="text-3xl font-medium text-default-800"> {{$CountStatus1}}
                        <span class="text-sm"> รายการ</span>
                    </h2>
                    {{-- <span class="flex items-center">
                        <span class="text-sm text-default-400"></span>
                        @if (2==2)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span> --}}
                </div>

                {{-- <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-primary" role="progressbar"
                        aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width: ;">
                    </div>
                </div> --}}
            </div>
            <!--end card body-->
        </div>

        <div class="shadow card border-left-yellow">
            <div class="card-body">
                <div class="mb-4">
                    <span {{--
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    --}}
                    <h5 class="truncate card-title font-prompt">แก้ไข</h5>
                </div>

                <div class="flex items-center justify-end mb-4">
                    <h2 class="text-3xl font-medium text-default-800"> {{$CountStatus3}}
                        <span class="text-sm"> รายการ</span>
                    </h2>
                    {{-- <span class="flex items-center">
                        <span class="text-sm text-default-400"></span>
                        @if (1==2)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span> --}}
                </div>

                {{-- <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-danger" role="progressbar"
                        aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width: ;">
                    </div>
                </div> --}}
            </div>
            <!--end card body-->
        </div>

        <div class="shadow card border-left-green">
            <div class="card-body">
                <div class="mb-4">
                    <span {{--
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    --}}
                    <h5 class="truncate card-title font-prompt">อนุมัติ</h5>
                </div>

                <div class="flex items-center justify-end mb-4">
                    <h2 class="text-3xl font-medium text-default-800"> {{$CountStatus2}}
                        <span class="text-sm"> รายการ</span>
                    </h2>
                    {{-- <span class="flex items-center">
                        <span class="text-sm text-default-400"></span>
                        @if (2>1)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span> --}}
                </div>

                {{-- <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-warning" role="progressbar"
                        aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width: ;">
                    </div>
                </div> --}}
            </div>
            <!--end card body-->
        </div>

        <div class="shadow card border-left-pink">
            <div class="card-body">
                <div class="mb-4">
                    <span {{--
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    --}}
                    <h5 class="truncate card-title font-prompt">จำนวนรายการ</h5>
                </div>

                <div class="flex items-center justify-end mb-4">
                    <h2 class="text-3xl font-medium text-default-800"> {{$CountTotal}}
                        <span class="text-sm">รายการ</span>
                    </h2>
                    {{-- <span class="flex items-center">
                        <span class="text-sm text-default-400"></span>
                        @if (1>2)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span> --}}
                </div>

                {{-- <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-success" role="progressbar"
                        aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width: ;">
                    </div>
                </div> --}}
            </div>
            <!--end card body-->
        </div>
    </div>

    <!-- ตารางข้อมูล -->
    <div class="page-header">
        <div class="page-header">
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-start mb-2">
                    <!-- ส่วนของปุ่มต่างๆ -->
                    <button type="button"
                        class="px-4 py-2 text-sm font-bold text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105 font-anuphan me-2"
                        wire:click='openModalAddType'>
                        + เพิ่มประเภทเอกสาร
                    </button>
                    <button wire:click="exportExcel()" class="px-4 py-2 text-sm font-bold text-white transition bg-green-500 rounded-lg hover:bg-green-700 hover:shadow-lg hover:scale-105 font-anuphan">
                        ดาวน์โหลด Excel
                    </button>

                </div>
                <!-- Table -->
                <div class='overflow-auto rounded-lg'>
                    <div class="rounded-lg font-anuphan">
                        <table class="w-full border border-collapse">
                            <thead class="text-center bg-gray-200 text-deep-purple-accent-700">
                                <tr class="border">
                                    <th class="p-3 border">เลขที่ใบ DAR</th>
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">มาตรฐาน</th>
                                    <th class="p-3 border">ประเภทเอกสาร</th>
                                    <th class="p-3 border">รหัสเอกสาร</th>
                                    <th class="p-3 border">ชื่อเอกสาร</th>
                                    <th class="p-3 border">บังคับใช้เอกสาร</th>
                                    <th class="p-3 border">เอกสารแนบ</th>
                                    <th class="p-3 border">สถานะ</th>
                                    <th class="p-3 text-center border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($DARs as $DAR)
                                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                    <td class="p-2 text-center truncate border">
                                        {{ $DAR->DARNumber }}
                                    </td>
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
                                        {{ strftime('%d/%m/%Y', strtotime($DAR->DateOfEnactment)) }}
                                    </td>
                                    <td class="p-2 font-semibold text-center text-blue-400 truncate border">
                                        @if ($DAR->File)
                                        <a href="{{ asset('storage/' . $DAR->File) }}" target="_blank">
                                            <i class="text-xl fa-solid fa-file-lines"></i>
                                        </a>
                                        @else
                                        &nbsp;
                                        @endif
                                    </td>
                                    <td class="p-2 font-semibold text-center text-blue-500 truncate border">
                                        @if ($DAR->Status == 1)
                                        <button type="button" wire:click='confirmEdit({{ $DAR->id }})'
                                            class="hover:shadow-md hover:scale-105 inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-primary/25 text-blue-800  min-w-[100px] max-w-[100px] hover:bg-blue-200 hover:text-blue-700">
                                            <span
                                                class="animate-ping w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                            รอดำเนินการ
                                        </button>
                                        @elseif ($DAR->Status == 2)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-regular fa-circle-check"></i>
                                            อนุมัติ
                                        </span>
                                        @elseif ($DAR->Status == 3)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-solid fa-share-from-square"></i>
                                            แจ้งแก้ไข
                                        </span>
                                        @elseif ($DAR->Status == 4)
                                        <span
                                            class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800  min-w-[100px] max-w-[100px]">
                                            <i class="fa-regular fa-circle-xmark"></i>
                                            ยกเลิก
                                        </span>
                                        @endif
                                    </td>

                                    <td class="p-2 text-center truncate border">
                                        @can('delete IT')
                                        <a href="javascript:void(0)" wire:click='confirmDelete({{ $DAR->id  }})'>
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
                            {{ $DARs->links('vendor.livewire.custom-pagination') }}
                        </div>
                    </div>
                </div>
                <!-- End Table -->
            </div>
        </div>
        <!-- Model ADD  -->
        <x-modal title="บันทึกการดำเนินการ" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal"
            text_font="text-xl font-semibold text-default font-prompt" bg="bg-gray-200">
            <form wire:submit.prevent="{{ $edit ? 'updateDAR' : 'saveDAR' }}" id="formAddDAR" method="POST"
                enctype="multipart/form-data">
                <label class="ml-4 text-lg font-bold text-blue-800 font-prompt">รายละเอียด</label>
                <div class="mx-10 card-body">
                    <table class="table text-start ">
                        <tbody class="font-semibold font-anuphan">
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">วันที่</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3 min-w-[100px] max-w-[100px]"> {{ strftime('%d/%m/%Y', strtotime($created_at)) }}</td>
                            </tr>
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">ชื่อเอกสาร</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3"> {{ $DocName }}</td>
                            </tr>
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">มาตฐาน</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3 min-w-[100px] max-w-[100px]"> {{ $ISO }}</td>
                                <td class="column4 py-1.5 min-w-[120px] max-w-[120px]"> ประเภทเอกสาร</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="py-1.5 text-blue-700 column5"> {{ $DocType }}</td>
                            </tr>
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">รหัสเอกสาร</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3 min-w-[150px] max-w-[150px]"> {{ $DocCode }}</td>
                                <td class="column4 py-1.5"> แก้ไขครั้งที่</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column5"> {{ $Revise }}</td>
                            </tr>
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">วันที่บังคับใช้</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3 min-w-[100px] max-w-[100px]"> {{ strftime('%d/%m/%Y', strtotime($DateOfEnactment)) }}</td>
                            </tr>
                            <tr class="text-base">
                                <td class="column1 py-1.5 min-w-[100px] max-w-[100px]">ฝ่าย</td>
                                <td class="text-blue-700 py-1.5 column2 min-w-[20px] max-w-[20px]"> : </td>
                                <td class="text-blue-700 py-1.5 column3 min-w-[100px] max-w-[100px]"> {{ $Department }}</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <hr class="m-4 mt-2 border-t border-default-200">

                <label class="mb-3 ml-4 text-lg font-bold text-blue-800 font-prompt">ผลการตรวจ</label>
                <div class="flex items-center ml-6 space-x-2 text-red-600">
                    <input type="radio" id="status-edit" name="flexRadioDefault" wire:model="Status" value="3"
                        wire:click="setStatus3" class="w-4 h-4 text-red-600 border-gray-300 focus:ring-red-500">
                    <label for="status-edit" class="flex items-center space-x-2 cursor-pointer">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span class="text-xl font-semibold text-red-600 font-anuphan">แก้ไข</span>
                    </label>
                </div>

                <div class="flex items-center py-2 ml-6 space-x-2 text-green-600">
                    <input type="radio" id="status-approve" name="flexRadioDefault" wire:model="Status" value="2"
                        wire:click="setStatus2" checked
                        class="w-4 h-4 text-green-600 border-gray-300 focus:ring-green-500">
                    <label for="status-approve" class="flex items-center space-x-2 cursor-pointer">
                        <i class="fa-solid fa-spell-check"></i>
                        <span class="text-xl font-semibold text-green-600 font-anuphan">อนุมัติ</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="DARNumber" class="block mb-2 text-sm font-medium text-gray-900 ">เลขที่ใบ
                            DAR</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clipboard-list"></i>
                            </span>
                            <input type="text" id="DARNumber" name="DARNumber" wire:model="DARNumber"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="Copy" class="block mb-2 text-sm font-medium text-gray-900 ">ฉบับที่</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-copy"></i>
                            </span>
                            <input type="text" id="Copy" name="Copy" wire:model="Copy"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit"
                        class="bg-gray-200 text-default btn hover:scale-105 hover:shadow-md hover:bg-gray-300" href="#">
                        Save
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->

        <!-- Model ADD  -->
        <x-modal title="บันทึกประเภทเอกสาร" wire:model="showModalAddType" maxWidth="2xl" zIndex="20" closeModal="closeModal"
            text_font="text-xl font-semibold text-default font-prompt" bg="bg-gray-200">
            <form wire:submit.prevent="{{ $edit ? 'updateType' : 'saveType' }}" id="formAddType" method="POST">

                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div>
                        <label for="TypeNameCode" class="block mb-2 text-sm font-medium text-gray-900 ">ตัวย่อภาษาอังกฤษ</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-clipboard-list"></i>
                            </span>
                            <input type="text" id="TypeNameCode" name="TypeNameCode" wire:model="TypeNameCode"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                    <div>
                        <label for="TypeNameTH" class="block mb-2 text-sm font-medium text-gray-900 ">ชื่อประเภทเอกสาร</label>
                        <div class="flex">
                            <span
                                class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-100 border border-gray-300 rounded-e-0 border-e-0 rounded-s-md">
                                <i class="w-4 h-4 text-gray-500 fa-solid fa-copy"></i>
                            </span>
                            <input type="text" id="TypeNameTH" name="TypeNameTH" wire:model="TypeNameTH"
                                class="font-semibold rounded-s-none rounded-md bg-gray-50 border text-blue-700 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm border-gray-300 p-2.5"
                                placeholder="">
                        </div>
                    </div>
                </div>
                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit"
                        class="bg-gray-200 text-default btn hover:scale-105 hover:shadow-md hover:bg-gray-300" href="#">
                        Save
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->
    </div>

     <!-- Loading Spinner -->
        <div wire:loading wire:target="exportExcel" wire:key="loading-spinner" id="loading"
            class="fixed flex flex-col items-center justify-center px-5 py-3 text-lg font-bold text-white transform -translate-x-1/2 -translate-y-1/2 rounded-lg font-prompt top-1/2 left-1/2 bg-black/70 w-[90%] max-w-[300px] text-center">
            <span class="mb-2">กำลังโหลด...</span>
            <button type="button"
                class="inline-flex flex-col items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default sm:flex-row border-primary/10 text-primary hover:text-white">
                <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                    role="status" aria-label="loading">
                    <span class="sr-only">Loading...</span>
                </div>
                <span>Loading...</span>
            </button>
        </div>
</div>
