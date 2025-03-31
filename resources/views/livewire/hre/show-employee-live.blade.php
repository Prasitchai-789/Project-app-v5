<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ทะเบียนพนักงาน'])

    <div class="page-header">
        <div class="p-1 bg-white rounded-lg shadow-lg ">
            <div class="flex flex-wrap">
                <div class="w-full p-4 md:w-1/4">
                    <div
                    class="p-6 text-center text-white shadow-xl bg-gradient-to-r from-blue-700 to-indigo-100 rounded-xl font-anuphan">
                    <img src="../assets/images/user/avatar-1.jpg"
                    class="w-24 h-24 mx-auto border-4 border-white rounded-full" alt="User-Profile-Image">
                    <h6 class="mt-4 text-lg font-semibold">นายอรรถชัย พลรัตน์</h6>
                    <p class="text-sm">Active | Male | Born 23.05.1992</p>
                    <hr class="my-4 border-white">
                    <p class="text-lg font-bold">รหัสพนักงาน: 202410440</p>
                    <hr class="my-4 border-white">
                    <div class="grid gap-3">
                        <div class="p-4 transition bg-blue-600 rounded-lg shadow-md cursor-pointer hover:bg-blue-700"
                                wire:click="setFilterType(2)">
                                <h4 class="text-lg font-semibold">ลากิจ</h4>
                                <p class="text-2xl font-bold">- <span class="text-sm">วัน</span></p>
                            </div>
                            <div class="p-4 transition bg-yellow-500 rounded-lg shadow-md cursor-pointer hover:bg-yellow-600"
                                wire:click="setFilterType(3)">
                                <h4 class="text-lg font-semibold">ลาป่วย</h4>
                                <p class="text-2xl font-bold">- <span class="text-sm">วัน</span></p>
                            </div>
                            <div class="p-4 transition bg-green-500 rounded-lg shadow-md cursor-pointer hover:bg-green-600"
                                wire:click="setFilterType(4)">
                                <h4 class="text-lg font-semibold">ลาพักร้อน</h4>
                                <p class="text-2xl font-bold">- <span class="text-sm">วัน</span></p>
                            </div>
                            <div class="p-4 transition bg-red-500 rounded-lg shadow-md cursor-pointer hover:bg-red-600"
                            wire:click="setFilterType(5)">
                            <h4 class="text-lg font-semibold">มาสาย</h4>
                            <p class="text-2xl font-bold">- <span class="text-sm">วัน</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full p-4 md:w-3/4">
                <div class="p-6 bg-white shadow-xl rounded-xl font-anuphan">
                    <div class="grid grid-cols-1 gap-6 mt-2 text-gray-700 md:grid-cols-2 lg:grid-cols-3"></div>
                    <h4 class="pb-4 text-xl font-bold text-gray-800">ประวัติทั่วไป</h4>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div class="">
                                <p class="font-medium">รหัสพนักงาน :
                                    <span class="font-semibold">212313</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">เลขบัตรประชาชน : <span class="font-semibold">1419901793232</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">ชื่อ-นามสกุล : <span class="font-semibold">นาย
                                        อรรถชัย พลรัตน์</span></p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-3">
                            <div>
                                <p class="font-medium">เพศ : <span class="font-semibold">ชาย</span></p>
                            </div>
                            <div>
                                <p class="font-medium">วันเกิด : <span class="font-semibold">03.09.1998</span></p>
                            </div>
                            <div>
                                <p class="font-medium">อายุ : <span class="font-semibold">26 ปี</span></p>
                            </div>
                            <div>
                                <p class="font-medium">กรุ๊ปเลือด : <span class="font-semibold">B</span></p>
                            </div>
                            <div>
                                <p class="font-medium">สัญชาติ : <span class="font-semibold">ไทย</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">เชื้อชาติ : <span class="font-semibold">ไทย</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">ศาสนา : <span class="font-semibold">พุทธ</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">วุฒิการศึกษา : <span class="font-semibold">ปริญญาตรี</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">เบอร์โทรศัพท์ : <span class="font-semibold">0959799607</span></p>
                            </div>
                        </div>



                        <hr class="mt-5 border-gray-200">
                        <h4 class="pb-4 mt-2 text-xl font-bold text-gray-800">ที่อยู่</h4>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div>
                                <p class="font-medium">บ้าน : <span class="font-semibold">หมู่บ้าน</span></p>
                            </div>
                            <div>
                                <p class="font-medium">เลขที่ : <span class="font-semibold">63 หมู่ 12</span></p>
                            </div>
                            <div>
                                <p class="font-medium">ตำบล : <span class="font-semibold">ขัวก่าย</span></p>
                            </div>
                            <div>
                                <p class="font-medium">อำเภอ : <span class="font-semibold">วานรนนิวาส</span></p>
                            </div>
                            <div>
                                <p class="font-medium">จังหวัด : <span class="font-semibold">สกลนคร</span></p>
                            </div>
                            <div>
                                <p class="font-medium">รหัสไปรษณีย์ : <span class="font-semibold">47120</span></p>
                            </div>
                        </div>

                        <hr class="mt-5 border-gray-200">
                        <h4 class="pb-4 mt-2 text-xl font-bold text-gray-800">สังกัด</h4>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div>
                                <p class="font-medium">บริษัท : <span
                                        class="font-semibold">บริษัท อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด</span></p>
                            </div>
                            <div>
                                <p class="font-medium">ตำแหน่ง : <span
                                        class="font-semibold">เจ้าหน้าที่เทคโนโลยีสารสนเทศ</span></p>
                            </div>
                            <div>
                                <p class="font-medium">ฝ่าย : <span class="font-semibold">เทคโนโลยีสารสนเทศ</span></p>
                            </div>
                            <div>
                                <p class="font-medium">วันที่เริ่มงาน : <span class="font-semibold">03.09.2022</span>
                                </p>
                            </div>

                        </div>

                        <hr class="mt-5 border-gray-200">
                        <h4 class="pb-4 mt-2 text-xl font-bold text-gray-800">ติดต่อกรณีฉุกเฉิน</h4>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div>
                                <p class="font-medium">ชื่อ-นามสกุล : <span class="font-semibold">อรรถชัย พลรัตน์</span>
                                </p>
                            </div>
                            <div>
                                <p class="font-medium">เบอร์โทรศัพท์ : <span class="font-semibold">0959799607</span></p>
                            </div>
                        </div>
                        {{-- <div class="mt-6">
                            <button class="px-6 py-3 text-white transition bg-green-500 rounded-lg shadow-md hover:bg-green-600">บันทึก</button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
