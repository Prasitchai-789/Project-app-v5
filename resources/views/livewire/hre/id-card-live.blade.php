<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลบัตร'])

    <div class="page-header">
        <div class="p-6 bg-white rounded-lg shadow-lg">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-xl font-semibold"></h4>
                <button type="button"
                    class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500"
                    wire:click=openModal @click="show = true">
                    CREATE
                </button>
            </div>

            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto rounded-lg font-anuphan">
                    <table class="w-full border border-collapse ">
                        <thead class="text-center bg-gray-200">
                            <tr class="border">
                                <th class="p-3 border">รหัสพนักงาน</th>
                                <th class="p-3 border">ชื่อ</th>
                                <th class="p-3 border">ตำแหน่ง</th>
                                <th class="p-3 border">ฝ่าย</th>
                                <th class="p-3 border">วันที่เริ่มงาน</th>
                                <th class="p-3 border">วันเกิด</th>
                                <th class="p-3 border">วุฒิการศึกษา</th>
                                <th class="p-3 text-center border">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                    <div class="flex mt-4">
                        {{-- {{ $employees->links('vendor.livewire.custom-pagination') ?? '' }} --}}
                    </div>
                </div>
            </div>
            <!-- End Table -->
        </div>

        <!-- Model ADD Employee -->
        <x-modal title="ข้อมูลบัตร" wire:model="showModal" maxWidth="6xl" zIndex="20" closeModal="closeModal">
            <form class="form " wire:submit.prevent="save" id="myForm">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-4 font-anuphan">
                    <div class="">
                        <label for="IDCardNumber"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เลขที่บัตรประชาชน
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-id-card"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="IDCardNumber" name="IDCardNumber" wire:model="IDCardNumber" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="EmpTitle"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            คำนำหน้า
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-users-between-lines"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="EmpName"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ชื่อ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpName" name="EmpName" wire:model="EmpName" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="EmpName"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            นามสกุล
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpName" name="EmpName" wire:model="EmpName" required />
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-4 font-anuphan">
                    
                    <div class="">
                        <label for="BirthDay"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            วันเกิด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-cake-candles"></i>
                            </div>
                            <input type="date" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="BirthDay" name="BirthDay" wire:model="BirthDay" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="EduID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                เพศ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-users-between-lines"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                        </div>
                    </div>
                    
                </div>

                <hr class="m-4 mt-2 border-t border-default-200">

                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-5 font-anuphan">
                    <div class="">
                        <label for="Address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            บ้านเลขที่
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Address" name="Address" wire:model="Address" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            หมู่
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Address" name="Address" wire:model="Address" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ตรอก
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Address" name="Address" wire:model="Address" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ซอย
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Address" name="Address" wire:model="Address" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Address"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ถนน
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-house"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Address" name="Address" wire:model="Address" />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                    <div>
                        <label for="SubDistID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ตำบล
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-users-between-lines"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="DistID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            อำเภอ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-users-between-lines"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="ProvinceID"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            จังหวัด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-users-between-lines"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="EmpCode" name="EmpCode" wire:model="EmpCode" required />
                        </div>
                    </div>

                 

                </div>


                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                    <div class="">
                        <label for="ZipCode"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            วันที่ออกบัตร
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                @
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="ZipCode" name="ZipCode" wire:model="ZipCode" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Email"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            วันหมดอายุ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <input type="email" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Email" name="Email" wire:model="Email" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Tel"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ศาสนา
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Tel" name="Tel" wire:model="Tel" />
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 m-4 mb-2 md:grid-cols-3 font-anuphan">
                    <div class="">
                        <label for="ZipCode"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            อายุ
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                @
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="ZipCode" name="ZipCode" wire:model="ZipCode" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Email"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            เบอร์โทร
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <input type="email" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Email" name="Email" wire:model="Email" />
                        </div>
                    </div>
                    <div class="">
                        <label for="Tel"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            รูป
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-mobile-screen-button"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="Tel" name="Tel" wire:model="Tel" />
                        </div>
                    </div>
                </div>


                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary" href="#">
                       save
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD Employee -->

    </div>
</div>
