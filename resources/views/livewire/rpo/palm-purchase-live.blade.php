<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายจัดซื้อปาล์ม', 'title' => 'รับซื้อผลปาล์ม'])

    <div class="grid gap-5 mb-2 xl:grid-cols-4 md:grid-cols-2">
        <div class="card">
            <div class="relative card-body">
                <div class="mb-4">
                    @if ($ItemOfDate > 0)
                 <span class="absolute -top-2 -right-3 flex items-center justify-center w-6 h-6 text-[10px] font-semibold text-white bg-red-400 rounded-full font-anuphan animate-bounce">{{ $ItemOfDate }}</span>
                    @endif
                    <span class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    <h5 class="truncate card-title font-prompt">จำนวนรายการ</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($totalItemOfDate, 0, '.', ',') }}
                        <span class="text-sm"> รายการ</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressItem, 0) }}%</span>
                        @if ($progressItem > 70)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-success" role="progressbar"
                        aria-valuenow="{{ $progressItem }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressItem }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    <h5 class="truncate card-title font-prompt">เกษตรกร</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($sumAgrOfDate, 0, '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressAgr, 0) }}%</span>
                        @if ($progressAgr > 9)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-danger" role="progressbar"
                        aria-valuenow="{{ $progressAgr }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressAgr }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    <h5 class="truncate card-title font-prompt">ลานเท</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($sumRamOfDate, 0, '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressRam, 0) }}%</span>
                        @if ($progressRam > 91)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-warning" role="progressbar"
                        aria-valuenow="{{ $progressRam }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressRam }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    <h5 class="truncate card-title font-prompt">ปริมาณผลปาล์ม</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($totalPalmOfDate, 0, '.', ',') }}
                        <span class="text-sm">kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressFFB, 0) }}%</span>
                        @if ($progressFFB > 70)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-primary" role="progressbar"
                        aria-valuenow="{{ $progressFFB }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressFFB }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>
    </div>

    <div class="page-header">
        <div class="p-6 bg-white rounded-lg shadow-lg">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                <!-- ส่วนของ Input วันที่ -->
                <div class="flex items-center">
                    <label for="selectedDate"
                        class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">เลือกวันที่</label>
                    <div class="md:col-span-3">
                        <input
                            class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                            type="date" id="selectedDate" wire:model="selectedDate" wire:change="setDate">
                    </div>
                    <div class="grid w-full grid-cols-2 gap-3 font-bold md:grid-cols-3 sm:flex sm:flex-wrap sm:justify-center font-anuphan">
                        <button class="relative flex items-center justify-center w-full gap-1.5 px-4 py-2 text-sm text-red-800 transition bg-red-100 rounded-lg shadow-lg hover:bg-orange-400 sm:w-auto">
                            @if ($countTrailer > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$countTrailer}}</span>
                            @endif
                            <img src="{{ asset('images/truck.png') }}" alt="ISANPALM Logo" class="w-6 h-5 md:w-8 md:h-5">
                            รถพ่วง
                        </button>
                        <button class="relative flex items-center justify-center w-full gap-2 px-4 py-2 text-sm text-yellow-800 transition bg-yellow-100 rounded-lg shadow-lg hover:bg-green-400 sm:w-auto">
                            @if ($count10Wheels > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$count10Wheels}}</span>
                            @endif
                            <i class="text-lg fa-solid fa-truck-moving"></i>
                            10 ล้อ
                        </button>
                        <button class="relative flex items-center justify-center w-full gap-2 px-4 py-2 text-sm text-green-800 transition bg-green-100 rounded-lg shadow-lg hover:bg-blue-400 sm:w-auto">
                            @if ($count6Wheels > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$count6Wheels}}</span>
                            @endif
                            <i class="text-lg fa-solid fa-truck"></i>
                            6 ล้อ
                        </button>
                        <button class="relative flex items-center justify-center w-full gap-2 px-4 py-2 text-sm text-blue-800 transition rounded-lg shadow-lg bg-primary/25 hover:bg-blue-400 sm:w-auto">
                            @if ($countPickup > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$countPickup}}</span>
                            @endif
                            <i class="text-lg fa-solid fa-truck-pickup"></i>
                            กระบะ
                        </button>
                        <button class="relative flex items-center justify-center w-full gap-2 px-4 py-2 text-sm text-indigo-800 transition bg-indigo-100 rounded-lg shadow-lg hover:bg-blue-400 sm:w-auto">
                            @if ($countSedan > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$countSedan}}</span>
                            @endif
                            <i class="text-lg fa-solid fa-car-side"></i>
                            เก๋ง
                        </button>
                        <button class="relative flex items-center justify-center w-full gap-2 px-4 py-2 text-sm text-purple-800 transition bg-purple-100 rounded-lg shadow-lg hover:bg-gray-400 sm:w-auto">
                            @if ($countEtcCars > 0)
                            <span class="absolute flex items-center justify-center w-5 h-5 text-xs font-semibold text-white bg-red-500 rounded-full -top-2 -right-3 ">{{$countEtcCars}}</span>
                            @endif
                            <i class="text-lg fa-solid fa-cart-plus"></i>
                            อื่นๆ
                        </button>
                    </div>
                    
                    
                </div>
                
                <!-- ส่วนของปุ่มต่างๆ -->
                <div class="flex flex-col items-center w-full space-y-2 font-bold sm:flex-row sm:w-auto sm:space-y-0 sm:space-x-2 font-anuphan">
                    <button type="button"
                        class="w-full px-4 py-3 text-sm text-white transition bg-orange-500 rounded-lg shadow-lg hover:bg-orange-400 sm:w-auto" wire:click='openModalTableSet'>
                        ตารางราคา
                    </button>
                    <button type="button"
                        class="w-full px-4 py-3 text-sm text-white transition rounded-lg shadow-lg bg-success hover:bg-green-500 sm:w-auto" wire:click='openModalSet'>
                        กำหนดราคาและเครื่องชั่ง
                    </button>
                    <button type="button"
                        class="w-full px-4 py-3 text-sm text-white transition rounded-lg shadow-lg bg-primary hover:bg-blue-500 sm:w-auto" wire:click='openModal'>
                        CREATE
                    </button>
                </div>
            </div>


            <!-- Table -->
            <div class="">
                <div class="overflow-auto font-anuphan">
                    <table class="w-full border border-collapse">
                        <thead class="text-center bg-gray-200">
                            <tr class="border">
                                <th class="p-3 border">ลำดับ</th>
                                <th class="p-3 border">วันที่</th>
                                <th class="p-3 border">รหัสบิล</th>
                                <th class="p-3 border">ประเภทรถ</th>
                                <th class="p-3 border">ทะเบียนรถ</th>
                                <th class="p-3 border">ชื่อลูกค้า</th>
                                <th class="p-3 border">เข้า</th>
                                <th class="p-3 border">ออก</th>
                                <th class="p-3 border">สุทธิ</th>
                                <th class="p-3 border">เกรด</th>
                                <th class="p-3 border">เจือบน</th>
                                <th class="p-3 text-center border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($webappPOInvs as $webappPOInv)
                            <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                <td class="p-3 text-center border">{{ ($webappPOInvs->firstItem() + $loop->index) }}
                                </td>
                                <td class="p-3 border">{{
                                    \Carbon\Carbon::parse($webappPOInv->DocuDate)->locale('th')->translatedFormat('d/m/Y')
                                    }}</td>
                                <td class="p-3 border">{{$webappPOInv->BillID}}</td>
                                <td class="p-3 border">{{$webappPOInv->poInvDTCar->TypeCarName}}</td>
                                <td class="p-3 border">{{$webappPOInv->VendorCarID}}</td>
                                <td class="p-3 border">
                                    {{ optional($webappPOInv->empVendor)->VendorTitle ?
                                    optional($webappPOInv->empVendor)->VendorTitle .
                                    optional($webappPOInv->empVendor)->VendorName :
                                    optional($webappPOInv->empVendor)->VendorName }}
                                </td>
                                <td class="p-3 border text-end">{{ number_format($webappPOInv->GoodIB, 0, '.', ',') }}
                                </td>
                                <td class="p-3 border text-end">{{ number_format($webappPOInv->GoodOB, 0, '.', ',') }}
                                </td>
                                <td class="p-3 font-bold border text-end">{{ number_format($webappPOInv->GoodNet, 0,
                                    '.', ',') }}</td>
                                <td class="p-3 text-center border">{{$webappPOInv->Grade}}</td>
                                <td class="p-3 text-center border">{{$webappPOInv->Impurity}}</td>

                                <td class="p-2 text-center border min-w-[30px] max-w-[40px] relative">
                                    <a href="#" wire:click='confirmEdit({{ $webappPOInv->POInvID  }})'>
                                        <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    @can('delete user')
                                    <a href="#" wire:click='confirmDelete({{ $webappPOInv->POInvID }})'>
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
                        {{ $webappPOInvs->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                </div>
            </div>
            <!-- End Table -->

        </div>

        <!-- Model ADD Palm -->
        <x-modal title="ข้อมูลการผลิต" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
            <form class="form " wire:submit.prevent="{{ $edit ? 'updatePalmPurchase' : 'savePalmPurchase' }}"
                id="formPalmPurchase">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-3 font-anuphan">
                    <div class="">
                        <label for="BillID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เลขที่บิล
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-barcode"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="BillID" name="BillID" wire:model="BillID" required/>
                        </div>
                    </div>

                    <div class="">
                        <label for="Price1"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ราคา
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-money-bill"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Price1" name="Price1" wire:model="Price1" readonly />
                        </div>
                    </div>
                    <div class="Scaler">
                        <label for="Scaler" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เครื่องชั่ง
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-inbox"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Scaler" name="Scaler" wire:model="Scaler" readonly />
                        </div>
                    </div>
                </div>
                <hr class="mx-4 mt-6 mb-2 border-blue-200 border-dashed border-t-1">
                <h1 class="ml-4 text-lg font-bold text-blue-800 font-anuphan">ข้อมูลลูกค้า</h1>

                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-2 font-anuphan">

                    <div>
                        <label for="VendorCode" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            รหัสลูกค้า
                        </label>
                        <div class="flex">
                            <div class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-hashtag"></i>
                            </div>

                            <input type="text" id="VendorCode" name="VendorCode" wire:model="VendorCode"
                                list="vendorCodes" wire:change="getVendorName"
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                required placeholder="เลือก...">

                            <datalist id="vendorCodes">
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->VendorCode }}">{{ $vendor->VendorName }}</option>
                                @endforeach
                            </datalist>
                        </div>
                    </div>
                    <!-- 🔹 ชื่อลูกค้า (อัปเดตอัตโนมัติ) -->
                    <div>
                        <label for="VendorName" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ชื่อลูกค้า
                        </label>
                        <div class="flex">
                            <div class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <input type="text" id="VendorName" name="VendorName" wire:model="VendorName"
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                readonly />
                        </div>
                    </div>

                </div>


                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-2 font-anuphan">

                    <div class="">
                        <label for="VendorCarID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ทะเบียนรถ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-truck-pickup"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="VendorCarID" name="VendorCarID" wire:model="VendorCarID" wire:change="getVendorCarName" required list="vendorCarList"/>
                                <datalist id="vendorCarList">
                                    @foreach($vendorCarList as $id)
                                        <option value="{{ $id }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                    </div>

                    <div>
                        <label for="TypeCarID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ประเภทรถ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-truck-pickup"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="TypeCarID" name="TypeCarID" wire:model="TypeCarID" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($POInvDTCars as $POInvDTCar)
                                <option value="{{ $POInvDTCar->TypeCarID }}">
                                    {{ $POInvDTCar->TypeCarName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

                <hr class="mx-4 mt-6 mb-2 border-blue-200 border-dashed border-t-1">
                <h1 class="ml-4 text-lg font-bold text-blue-800 font-anuphan">ข้อมูลน้ำหนัก</h1>
                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">

                    <div class="">
                        <label for="GoodIB"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            น้ำหนักเข้า
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-angle-right"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="GoodIB" name="GoodIB" wire:model="GoodIB" required />


                        </div>
                        @if ($errors->has('GoodIB'))
                        <span class="text-sm text-red-500">{{ $errors->first('GoodIB') }}</span>
                        @endif
                    </div>

                    <div class="">
                        <label for="GoodOB"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            น้ำหนักออก
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-angle-left"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="GoodOB" name="GoodOB" wire:model="GoodOB" required />

                        </div>
                        @if ($errors->has('GoodOB'))
                        <span class="text-sm text-red-500">{{ $errors->first('GoodOB') }}</span>
                        @endif
                    </div>

                    <div class="">
                        <label for="GoodNet"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            น้ำหนักสุทธิ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-cart-plus"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="GoodNet" name="GoodNet" wire:model="GoodNet" readonly />
                        </div>
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-4 font-anuphan">
                    <div>
                        <label for="Grade"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เกรด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-spell-check"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Grade" name="Grade" wire:model="Grade" required>
                                <option selected value="">เลือก...</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>

                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="Impurity"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            สิ่งเจือปน
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Impurity" name="Impurity" wire:model="Impurity" required>
                                <option selected value="">เลือก...</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>

                            </select>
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
        <!-- End Model ADD Palm -->

        <!-- Model ADD SetPrice -->
        <x-modal title="กำหนดราคา" wire:model="showModalSet" maxWidth="lg" zIndex="20" closeModal="closeModalSet">
            <form class="form " wire:submit.prevent="{{ $edit ? 'updateSetPrice' : 'saveSetPrice' }}" id="formAddPrice">

                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">


                    <div class="">
                        <label for="set_price"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ราคา
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-money-bill"></i>
                            </div>
                            <input type="number" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="set_price" name="set_price" wire:model="set_price" required step="0.01" min="0" />
                        </div>
                    </div>
                    <div class="">
                        <label for="set_scaler" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เครื่องชั่ง
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-inbox"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="set_scaler" name="set_scaler" wire:model="set_scaler" required>
                                <option selected value="">เลือก...</option>
                                <option value="A">เครื่องชั่ง A</option>
                                <option value="B">เครื่องชั่ง B</option>
                            </select>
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
        <!-- End Model ADD SetPrice -->

        <!-- Model ADD TableSetPrice -->
        <x-modal title="ตารางราคา" wire:model="showModalTableSet" maxWidth="lg" zIndex="20"
            closeModal="closeModalTableSet">
            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto font-anuphan">
                    <table class="w-full border border-collapse">
                        <thead class="text-center bg-gray-200">
                            <tr class="border">
                                <th class="p-3 border">วันที่</th>
                                <th class="p-3 border">ราคา</th>
                                <th class="p-3 border">เครื่องชั่ง</th>
                                <th class="p-3 text-center border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($setPriceScalers as $setPriceScaler)
                            <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                <td class="p-3 text-center border">{{
                                    \Carbon\Carbon::parse($setPriceScaler->created_at)->locale('th')->translatedFormat('d/m/Y')
                                    }}</td>
                                <td class="p-3 border text-end">{{$setPriceScaler->set_price}}</td>
                                <td class="p-3 text-center border">{{$setPriceScaler->set_scaler}}</td>

                                <td class="p-3 text-center border">
                                    <div class="relative text-center " x-data="{ open: false }">
                                        <a href="#" class="text-gray-500 hover:text-gray-900 focus:outline-none"
                                            @click="open = !open">
                                            <div class="flex items-center justify-center ">
                                                <p
                                                    class="text-lg font-medium text-gray-900 dark:text-white hover:text-xl">
                                                    ...</p>
                                            </div>
                                        </a>
                                        <!-- Dropdown menu -->
                                        <ul class="absolute right-0 z-10 w-48 mt-2 bg-white border border-gray-200 rounded-md shadow-lg"
                                            x-show="open" @click.away="open = false" x-transition>
                                            <li>
                                                <a href="#" wire:click='confirmEditSetPrice({{ $setPriceScaler->id }})'
                                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100 text-start">
                                                    <i class="fa-solid fa-pen-to-square me-2"></i> Edit
                                                </a>
                                            </li>
                                            @can('delete user')
                                            <li>
                                                <a href="#"
                                                    wire:click='confirmDeleteSetPrice({{ $setPriceScaler->id }})'
                                                    class="block px-4 py-2 text-red-500 hover:bg-gray-100 text-start">
                                                    <i class="fa-solid fa-trash me-2"></i> Delete
                                                </a>
                                            </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="flex mt-4">
                        {{ $setPriceScalers->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                </div>
            </div>
            <!-- End Table -->
        </x-modal>
        <!-- End Model ADD TableSetPrice -->

    </div>


</div>

