<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายควบคุมคุณภาพ', 'title' => 'Certificate Of Analysis'])

    <div class="page-header">
        <div class="page-header">
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-x-2">
                        <!-- ส่วนของ Input วันที่ -->
                        <div class="flex items-center">
                            <label for="selectedDate"
                                class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">เลือกวันที่</label>
                            <div class="md:col-span-3">
                                <input
                                    class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                                    type="date" id="selectedDate" wire:model="selectedDate" wire:change="SelectedDate">
                            </div>
                        </div>

                        <!-- Search -->
                        {{-- <div class="relative w-full sm:max-w-sm">
                            <input wire:model.lazy="search" type="text" placeholder="ค้นหา..."
                                class="w-full py-2.5 pl-10 px-10 pr-4 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none" />
                            <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div> --}}
                    </div>

                </div>


                <!-- Table -->
                <div class='overflow-auto rounded-lg'>
                    <div class="rounded-lg font-anuphan">
                        @if($salesPlans->isEmpty())
                        <div class="mt-4 text-center text-green-500 font-anuphan text-md">ไม่พบข้อมูลการโหลดสินค้า
                        </div>
                        @else
                        <table class="w-full border border-collapse">
                            <thead class="text-center text-white bg-success">
                                <tr class="border">
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">ชื่อสินค้า</th>
                                    <th class="p-3 border">ทะเบียนรถ</th>
                                    <th class="p-3 border">ชื่อคนขับ</th>
                                    <th class="p-3 border">ชื่อคู่ค้า</th>
                                    <th class="p-3 border">สถานะ</th>
                                    <th class="p-3 text-center border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($salesPlans as $salesPlan)
                                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                    <td class="p-2 text-center border">
                                        {{
                                        \Carbon\Carbon::parse($salesPlan->SOPDate)->locale('th')->translatedFormat('d/m/Y')
                                        }}
                                    </td>
                                    <td class="p-2 text-center border">
                                        {{ $salesPlan->GoodName }}
                                    </td>

                                    <td class="p-2 pl-4 border">
                                        {{ $salesPlan->NumberCar }}
                                    </td>
                                    <td class="p-2 pl-4 border">
                                        {{ $salesPlan->DriverName }}
                                    </td>

                                    <td class="p-2 pl-4 border">
                                        {{ $salesPlan->emCust->CustName ?? '' }}
                                    </td>

                                    <td class="p-2 text-center border">
                                        @if($salesPlan->Status == 'F')
                                        <span
                                            class="px-3 py-1 text-white rounded-full btn bg-success min-w-[100px] max-w-[100px]">Finish</span>
                                        @elseif($salesPlan->Status == 'W')
                                        <button type="button"
                                            class="px-3 py-1 border rounded-full btn border-warning text-warning hover:bg-warning hover:text-white min-w-[100px] max-w-[100px]"
                                            wire:click='cancel({{ $salesPlan->SOPID }})'>Warning</button>
                                        @elseif($salesPlan->Status == 'P')
                                        <span
                                            class="px-3 py-1 text-white rounded-full btn bg-blue-400 min-w-[100px] max-w-[100px]">Processing</span>
                                        @elseif($salesPlan->Status == 'C')
                                        <span
                                            class="px-3 py-1 text-white rounded-full btn bg-danger min-w-[100px] max-w-[100px]">Cancel</span>
                                        @endif
                                    </td>

                                    <td class="p-2 text-center border">
                                        @if($salesPlan->GoodID == 2147)
                                        <a href="#" wire:click='addCoaCPO({{ $salesPlan->SOPID  }})'>
                                            <i class="me-4 fa-solid fa-floppy-disk text-primary hover:text-blue-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @elseif ($salesPlan->GoodID == 2152)
                                        <a href="#" wire:click='addCoaKN({{ $salesPlan->SOPID  }})'>
                                            <i class="me-4 fa-solid fa-floppy-disk text-primary hover:text-blue-700 hover:scale-110"
                                                style="font-size: 16px; vertical-align: middle;"></i>
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="flex mt-4">
                            {{ $salesPlans->links('vendor.livewire.custom-pagination') ?? '' }}
                        </div>
                        @endif
                    </div>
                </div>
                <!-- End Table -->
            </div>

            <div class="p-6 mt-4 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <h1 class="text-lg font-bold text-blue-800 font-anuphan">Certificate Of Analysis</h1>
                </div>
                <!-- Table -->
                <div class='overflow-auto rounded-lg'>
                    <div class="rounded-lg font-anuphan">
                        @if($certificates->isEmpty())
                        <div class="mt-4 text-center text-primary-500 font-anuphan text-md">ไม่พบข้อมูลการโหลดสินค้า
                            ในวันที่เลือก</div>
                    </div>
                    @else
                    <table class="w-full border border-collapse">
                        <thead class="text-center text-white bg-gray-400">
                            <tr>
                                <th class="p-3 border border-gray-600" rowspan="2">วันที่</th>
                                <th class="p-3 border border-gray-600" rowspan="2">COA No.</th>
                                <th class="p-3 border border-gray-600" rowspan="2">LOT No.</th>
                                <th class="p-3 border border-gray-600" rowspan="2">ชื่อสินค้า</th>
                                <th class="p-3 border border-gray-600" rowspan="2">ทะเบียนรถ</th>
                                <th class="p-3 border border-gray-600" rowspan="2">ชื่อคนขับ</th>
                                <th colspan="4" class="p-3 bg-gray-600 border border-gray-600">Result</th>
                                <th class="p-3 border border-gray-600" rowspan="2">สถานะ</th>
                                <th class="p-3 border border-gray-600" rowspan="2">Action</th>
                            </tr>
                            <tr>
                                <th class="p-3 bg-gray-500 border border-gray-600">%FFA</th>
                                <th class="p-3 bg-gray-500 border border-gray-600">%M&I</th>
                                <th class="p-3 bg-gray-500 border border-gray-600">%IV</th>
                                <th class="p-3 bg-gray-500 border border-gray-600">Dobi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($certificates as $certificate)
                            <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                <td class="p-2 text-center border">
                                    {{
                                    \Carbon\Carbon::parse($certificate->created_at)->locale('th')->translatedFormat('d/m/Y')
                                    }}
                                </td>
                                <td class="p-2 pl-4 text-center border">
                                    {{ $certificate->coa_number ?? '' }}
                                </td>
                                <td class="p-2 pl-4 text-center border">
                                    {{ $certificate->coa_lot ?? '' }}
                                </td>
                                <td class="p-2 text-center border">
                                    {{ $certificate->soPlan->GoodName ?? '' }}
                                </td>

                                <td class="p-2 pl-4 border">
                                    {{ $certificate->soPlan->NumberCar ?? '' }}
                                </td>
                                <td class="p-2 pl-4 border">
                                    {{ $certificate->soPlan->DriverName ?? '' }}
                                </td>

                                <td class="p-2 pl-4 text-center border">
                                    {{ number_format($certificate->result_FFA, 2, '.', ',') ?? '' }}
                                </td>
                                <td class="p-2 pl-4 text-center border ">
                                    {{ number_format($certificate->result_moisture, 2, '.', ',') ?? '' }}
                                </td>
                                <td class="p-2 pl-4 text-center border ">
                                    {{ number_format($certificate->result_IV, 2, '.', ',') ?? '' }}
                                </td>
                                <td class="p-2 pl-4 text-center border ">
                                    {{ number_format($certificate->result_dobi, 2, '.', ',') ?? '' }}
                                </td>

                                <td class="p-2 text-center border">
                                    @if($certificate->status == 'A')
                                    <span
                                        class="px-3 py-1 text-white rounded-full btn bg-success min-w-[100px] max-w-[100px]">Finish</span>
                                    @elseif($certificate->status == 'W')
                                    @if(Auth::user()->hasAnyRole(['developer', 'admin-QAC']))
                                    <button type="button"
                                        class="px-3 py-1 border rounded-full btn border-primary text-primary hover:bg-primary hover:text-white min-w-[100px] max-w-[100px] hover:shadow-lg hover:scale-105"
                                        wire:click='confirmApproveCOA({{ $certificate->id }})'>Warning</button>
                                    @else
                                    <button type="button"
                                        class="px-3 py-1 border rounded-full btn border-primary text-primary  min-w-[100px] max-w-[100px]">
                                        Warning</button>
                                    @endif
                                    @elseif($certificate->status == 'C')
                                    <span
                                        class="px-3 py-1 text-white rounded-full btn bg-danger min-w-[100px] max-w-[100px]">Cancel</span>
                                    @endif
                                </td>

                                <td class="p-2 text-center border">
                                    @if ($certificate->status == 'W')
                                    <a href="#" wire:click='confirmEdit({{ $certificate->id }})'>
                                        <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                            style="font-size: 18px; vertical-align: middle;"></i>
                                    </a>
                                    @endif
                                    @if ($certificate->status == 'A')
                                    <a href="#" wire:click='generatePdf({{ $certificate->id }})'>
                                        <i class="text-blue-500 me-4 fa-regular fa-file-pdf hover:text-blue-700 hover:scale-110"
                                            style="font-size: 18px; vertical-align: middle;"></i>
                                    </a>
                                    @endif
                                    @can('delete IT')
                                    <a href="#" wire:click='confirmDelete({{ $certificate->id }})'>
                                        <i class="mr-2 fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                            style="font-size: 18px; vertical-align: middle;"></i>
                                    </a>
                                    @endcan

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="flex mt-4">
                        {{ $certificates->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                    @endif
                </div>
            </div>
            <!-- End Table -->
        </div>


        <!-- Model ADD  -->
        <x-modal title="แผนการโหลดสินค้า" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">

            <form wire:submit.prevent="{{ $edit ? 'updateCoaCPO' : 'saveCoaCPO' }}" id="formAddCoaCPO">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    @if ($edit == true)
                    <div>
                        <h1 class="mb-2 text-lg font-bold md:grid-cols-1 font-anuphan">แผนการโหลดสินค้า</h1>
                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ประเภทสินค้า : {{ $good_name  ??
                            ''}}</h3>

                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ลูกค้า : {{ $cust_name
                            ?? '' }}</h3>
                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ทะเบียนรถ : {{ $car_number ??
                            ''}}</h3>
                    </div>
                    @elseif($edit == false)
                    <div>
                        <h1 class="mb-2 text-lg font-bold md:grid-cols-1 font-anuphan">แผนการโหลดสินค้า</h1>
                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ประเภทสินค้า : {{ $salesPlan->GoodName  ??
                            ''}}</h3>

                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ลูกค้า : {{ $salesPlan->emCust->CustName
                            ?? '' }}</h3>
                        <h3 class="pl-4 mb-1 font-semibold text-blue-900">ทะเบียนรถ : {{ $salesPlan->NumberCar ??
                            ''}}</h3>
                    </div>
                    @endif
                </div>

                <hr>
                <h1 class="pl-3 mt-2 text-lg font-bold md:grid-cols-1 font-anuphan">ข้อมูลสินค้า</h1>
                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-3 font-anuphan">
                    <!-- COA No. -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="coa_number" name="coa_number" wire:model="coa_number" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="coa_number"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                COA No. <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('coa_number') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- LOT No. -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="coa_lot" name="coa_lot" wire:model="coa_lot" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="coa_lot"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                LOT No. <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('coa_lot') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- Tank No. -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="coa_tank" name="coa_tank" wire:model="coa_tank" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="coa_tank"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Tank No. <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('coa_tank') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>

                <h1 class="pl-3 mt-2 text-lg font-bold text-green-600 md:grid-cols-1 font-anuphan">Result</h1>

                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                    <!-- Free Fatty Acid -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="result_FFA" name="result_FFA" wire:model="result_FFA" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="result_FFA"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Free Fatty Acid <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('result_FFA') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- Moisture & Impurity -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="result_moisture" name="result_moisture" wire:model="result_moisture"
                                required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="result_moisture"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Moisture & Impurity <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('result_moisture') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                    <!-- Iodine Value -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="result_IV" name="result_IV" wire:model="result_IV" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="result_IV"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Iodine Value <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('result_IV') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- Dobi -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-flask-vial"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="result_dobi" name="result_dobi" wire:model="result_dobi" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="result_dobi"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Dobi <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('result_dobi') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>

                <h1 class="pl-3 mt-4 text-lg font-bold text-red-500 md:grid-cols-1 font-anuphan">Customer
                    Specification</h1>

                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                    <!-- Free Fatty Acid -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-vial-circle-check"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="spec_FFA" name="spec_FFA" wire:model="spec_FFA" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="spec_FFA"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Free Fatty Acid <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('spec_FFA') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- Moisture & Impurity -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-vial-circle-check"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="spec_moisture" name="spec_moisture" wire:model="spec_moisture"
                                required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                                placeholder=" " />
                            <label for="spec_moisture"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Moisture & Impurity <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('spec_moisture') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                    <!-- Iodine Value -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-vial-circle-check"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="spec_IV" name="spec_IV" wire:model="spec_IV" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="spec_IV"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Iodine Value <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('spec_IV') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>

                    <!-- Dobi -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-vial-circle-check"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="spec_dobi" name="spec_dobi" wire:model="spec_dobi" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="spec_dobi"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Dobi <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('spec_dobi') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>

                <h1 class="pl-3 mt-2 text-lg font-bold text-blue-500 md:grid-cols-1 font-anuphan">Reported By</h1>

                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-2 font-anuphan">
                    <!-- Chief Quality Control -->
                    <div class="flex">
                        <div
                            class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="relative flex-1">
                            <input type="text" id="coa_user" name="coa_user" wire:model="coa_user" required
                                class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                        border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                            <label for="coa_user"
                                class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                        scale-75 top-2 z-10 origin-[0] bg-white px-2
                                        peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                        peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                        peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                                Chief Quality Control <span class="text-red-500">*</span>
                            </label>
                        </div>
                        @error('coa_user') <span class="absolute text-xs text-red-500 mt-11">{{ $message
                            }}</span>
                        @enderror
                    </div>
                </div>


                <!-- ปุ่ม submit -->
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
</div>
