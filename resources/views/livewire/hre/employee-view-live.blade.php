<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ทะเบียนพนักงาน'])

    <div class="hidden page-header font-anuphan md:block">
        <div class="p-1 bg-white rounded-lg shadow-lg">
            <!-- ส่วนข้อมูลพนักงาน -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <!-- ส่วนข้อมูลส่วนตัว -->
                <div class="col-span-2 p-4">
                    <div class="p-4 bg-white border border-gray-100 shadow-md rounded-xl">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-5">
                            <!-- รูปโปรไฟล์ -->
                            <div class="flex justify-center">
                                <img src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg') }}"
                                    class="object-cover w-32 h-32 border-4 border-blue-700 rounded-full"
                                    alt="User-Profile-Image">
                            </div>

                            <!-- ข้อมูลพื้นฐาน -->
                            <div class="space-y-2 md:col-span-2">
                                <h6 class="text-lg font-bold text-blue-700">
                                    {{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</h6>
                                <p class="text-lg font-semibold">รหัสพนักงาน: {{ $employee->EmpCode }}</p>
                                <p class="text-sm font-semibold text-blue-700">@if ($employee->Company == 'ISP' ) บริษัท
                                    อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด @elseif($employee->Company == 'MUN' ) @else บริษัท
                                    มั่นสกลการเกษตร จำกัด @endif</p>
                            </div>

                            <!-- ข้อมูลตำแหน่งงาน -->
                            <div class="pl-4 space-y-2 border-l border-gray-200 md:col-span-2">
                                <p class="font-semibold">ตำแหน่ง : <span class="font-bold">{{ $employee->Position
                                        }}</span></p>
                                <p class="font-semibold">ฝ่าย : <span
                                        class="font-bold">{{$employee->webDept->DeptName}}</span></p>
                                <p class="font-semibold">วันที่เริ่มงาน : <span class="font-bold">{{
                                        \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d
                                        F
                                        Y') }}</span></p>
                                <p class="font-semibold">อายุงาน : <span class="font-bold">{{ $employee->work_duration
                                        }} </span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- สถิติการลา -->
                <div class="p-4">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- ลากิจ -->
                        <div class="flex items-center p-3 bg-blue-600 rounded-lg shadow-md">
                            <i class="mr-3 text-3xl text-white fa-solid fa-person-walking-luggage"></i>
                            <div>
                                <p class="font-bold text-white">ลากิจ</p>
                                <p class="text-sm text-white">{{ $sum1009 }} วัน</p>
                            </div>
                        </div>

                        <!-- ลาป่วย -->
                        <div class="flex items-center p-3 bg-yellow-500 rounded-lg shadow-md">
                            <i class="mr-3 text-3xl text-white fa-solid fa-lungs-virus"></i>
                            <div>
                                <p class="font-bold text-white">ลาป่วย</p>
                                <p class="text-sm text-white">{{ $sum1004 }} วัน</p>
                            </div>
                        </div>

                        <!-- ลาพักร้อน -->
                        <div class="flex items-center p-3 bg-green-500 rounded-lg shadow-md">
                            <i class="mr-3 text-3xl text-white fa-solid fa-umbrella-beach"></i>
                            <div>
                                <p class="font-bold text-white">ลาพักร้อน</p>
                                <p class="text-sm text-white">{{ $sum1008 }} วัน</p>
                            </div>
                        </div>

                        <!-- มาสาย -->
                        <div class="flex items-center p-3 bg-red-500 rounded-lg shadow-md">
                            <i class="mr-3 text-3xl text-white fa-solid fa-clock"></i>
                            <div>
                                <p class="font-bold text-white">มาสาย</p>
                                <p class="text-sm text-white">- วัน</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ส่วนข้อมูลเพิ่มเติม -->
            <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-2">
                <!-- ข้อมูลทั่วไป -->
                <div class="p-6 bg-white border border-gray-100 shadow-md rounded-xl">
                    <h4 class="pb-4 text-xl font-bold text-gray-600">
                        <i class="mr-2 text-gray-600 fa-solid fa-rectangle-list"></i>
                        ประวัติทั่วไป
                    </h4>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <p class="font-medium">ชื่อ-นามสกุล: <span
                                    class="font-bold">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</span>
                            </p>
                            <p class="font-medium">เลขบัตรประชาชน: <span class="font-bold">{{
                                    $employee->formatted_id_card }}</span></p>
                            <p class="font-medium">วันเกิด: <span class="font-bold">{{
                                    \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F
                                    Y') }}</span></p>
                            <p class="font-medium">อายุ: <span class="font-bold">{{ $employee->year_old }}</span></p>
                            <p class="font-medium">เพศ: <span class="font-bold">
                                    @if ($employee->EmpTitle == '1000' ) ชาย @else หญิง @endif</span></p>
                            <p class="font-medium">เบอร์โทรศัพท์ : <span class="font-bold">{{ $employee->formatted_tel
                                    }}</span></p>
                        </div>

                        <div class="space-y-2">
                            <p class="font-medium">กรุ๊ปเลือด : <span class="font-bold">{{ $employee->BloodGroup
                                    }}</span></p>
                            <p class="font-medium">สัญชาติ : <span class="font-bold">{{ $employee->Nationality }}</span>
                            </p>
                            <p class="font-medium">เชื้อชาติ : <span class="font-bold">{{ $employee->Ethnicity }}</span>
                            </p>
                            <p class="font-medium">ศาสนา : <span
                                    class="font-bold">{{$employee->religion->ReligionName}}</span></p>
                            <p class="font-medium">วุฒิการศึกษา : <span
                                    class="font-bold">{{$employee->education->EduName}}</span></p>
                            <p class="font-medium">Email : <span class="font-bold">{{ $employee->Email }}</span></p>

                        </div>
                    </div>

                    <hr class="my-4 border-gray-200">

                    <h4 class="pb-4 text-xl font-bold text-gray-600">
                        <i class="mr-2 text-gray-600 fa-solid fa-house-chimney-user"></i>
                        ที่อยู่
                    </h4>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <p class="font-medium">บ้าน : <span class="font-bold"> {{ $employee->Ban }} </span></p>
                            <p class="font-medium">ตำบล : <span
                                    class="font-bold">{{$employee->subDistrict->SubDistrictName}}</span></p>
                            <p class="font-medium">จังหวัด : <span
                                    class="font-bold">{{$employee->province->ProvinceName}}</span></p>
                        </div>

                        <div class="space-y-2">
                            <p class="font-medium">เลขที่ : <span class="font-bold">{{$employee->Address}}</span></p>
                            <p class="font-medium">อำเภอ : <span
                                    class="font-bold">{{$employee->district->DistrictName}}</span></p>
                            <p class="font-medium">รหัสไปรษณีย์ : <span class="font-bold">{{$employee->ZipCode}}</span>
                            </p>
                        </div>
                    </div>

                    <hr class="my-4 border-gray-200">

                    <h4 class="pb-4 text-xl font-bold text-gray-600">
                        <i class="mr-2 text-gray-600 fa-solid fa-mobile-screen-button"></i>
                        ติดต่อกรณีฉุกเฉิน
                    </h4>

                    <div class="space-y-2">
                        <p class="font-medium">ชื่อ-นามสกุล : <span class="font-bold">{{$employee->FamilyName}}</span>
                        </p>
                        <p class="font-medium">เบอร์โทรศัพท์ : <span
                                class="font-bold">{{$employee->FamilyMembers}}</span></p>
                        <p class="font-medium">
                            พิกัดแผนที่ :
                            <a href="https://www.google.com/maps?q={{ $employee->Latitude }},{{ $employee->Longitude }}"
                                target="_blank" class="font-bold text-blue-600 hover:underline">
                                {{ $employee->Latitude }}, {{ $employee->Longitude }}
                            </a>
                        </p>
                    </div>
                </div>

                <!-- ประวัติการฝึกอบรม -->
                <div class="p-6 bg-white border border-gray-100 shadow-md rounded-xl">
                    <h4 class="pb-4 text-xl font-bold text-gray-600">
                        <i class="mr-2 text-gray-600 fa-solid fa-graduation-cap"></i>
                        ประวัติการฝึกอบรม
                    </h4>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border-collapse">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-sm font-semibold text-center text-gray-700">ลำดับ</th>
                                    <th class="px-4 py-2 text-sm font-semibold text-gray-700">โครงการ</th>
                                    <th class="px-4 py-2 text-sm font-semibold text-center text-gray-700">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">1</td>
                                    <td class="px-4 py-2">โครงการพัฒนาทักษะ</td>
                                    <td class="px-4 py-2 text-center">
                                        <div class="relative inline-block" x-data="{ open: false }">
                                            <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <div x-show="open" @click.away="open = false"
                                                class="absolute right-0 z-10 w-40 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                                                <div class="py-1">
                                                    <a href="#" wire:click="editMaterial()"
                                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="mr-2 fa-solid fa-pen-to-square"></i> แก้ไข
                                                    </a>
                                                    <a href="#" wire:click='confirmDelete()'
                                                        class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-100">
                                                        <i class="mr-2 fa-solid fa-trash"></i> ลบ
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">2</td>
                                    <td class="px-4 py-2">โครงการพัฒนาทักษะการจัดการ</td>
                                    <td class="px-4 py-2 text-center">
                                        <div class="relative inline-block" x-data="{ open: false }">
                                            <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <div x-show="open" @click.away="open = false"
                                                class="absolute right-0 z-10 w-40 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                                                <div class="py-1">
                                                    <a href="#" wire:click="editMaterial()"
                                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                        <i class="mr-2 fa-solid fa-pen-to-square"></i> แก้ไข
                                                    </a>
                                                    <a href="#" wire:click='confirmDelete()'
                                                        class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-100">
                                                        <i class="mr-2 fa-solid fa-trash"></i> ลบ
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr> --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="block md:hidden font-anuphan">
        <div class="p-2 bg-white rounded-lg shadow">
            <!-- ส่วนข้อมูลพนักงาน -->
            <div class="p-4 bg-white border border-gray-100 rounded-lg shadow">
                <!-- รูปโปรไฟล์ -->
                <div class="flex flex-col items-center">
                    <img src="{{ $employee->Image ? asset('storage/'.$employee->Image) : asset('images/users/avatar-7.jpg') }}"
                        class="object-cover w-24 h-24 border-4 border-blue-700 rounded-full" alt="User-Profile-Image">

                    <!-- ข้อมูลพื้นฐาน -->
                    <div class="mt-4 text-center">
                        <h6 class="text-lg font-bold text-blue-700">
                            {{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</h6>
                        <p class="text-base">รหัสพนักงาน: <span class="font-bold">{{ $employee->EmpCode }}</span></p>
                        <p class="mt-1 text-sm">
                            <span class="font-bold text-green-600">Active</span> |
                            <span class="font-bold text-blue-700">@if ($employee->Company == 'ISP' ) บริษัท
                                อีสานพัฒนาอุตสาหกรรมปาล์ม จำกัด @elseif($employee->Company == 'MUN' ) @else บริษัท
                                มั่นสกลการเกษตร จำกัด @endif</span>
                        </p>
                    </div>

                    <!-- ข้อมูลตำแหน่งงาน -->
                    <div class="w-full mt-4 space-y-2">
                        <p class="font-medium">ตำแหน่ง: <span class="font-bold">{{ $employee->Position }}</span>
                        </p>
                        <p class="font-medium">ฝ่าย: <span class="font-bold">{{$employee->webDept->DeptName}}</span></p>
                        <p class="font-medium">วันที่เริ่มงาน: <span class="font-bold">{{
                                \Carbon\Carbon::parse($employee->BeginWorkDate)->locale('th')->translatedFormat('d F
                                Y') }}</span></p>
                        <p class="font-medium">อายุงาน: <span class="font-bold">{{ $employee->work_duration }}</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- สถิติการลา -->
            <div class="grid grid-cols-2 gap-2 mt-4">
                <!-- ลากิจ -->
                <div class="flex items-center p-2 bg-blue-600 rounded-lg shadow">
                    <i class="mr-2 text-2xl text-white fa-solid fa-person-walking-luggage"></i>
                    <div>
                        <p class="text-sm font-bold text-white">ลากิจ</p>
                        <p class="text-xs text-white">{{ $sum1009 }} วัน</p>
                    </div>
                </div>

                <!-- ลาป่วย -->
                <div class="flex items-center p-2 bg-yellow-500 rounded-lg shadow">
                    <i class="mr-2 text-2xl text-white fa-solid fa-lungs-virus"></i>
                    <div>
                        <p class="text-sm font-bold text-white">ลาป่วย</p>
                        <p class="text-xs text-white">{{ $sum1004 }} วัน</p>
                    </div>
                </div>

                <!-- ลาพักร้อน -->
                <div class="flex items-center p-2 bg-green-500 rounded-lg shadow">
                    <i class="mr-2 text-2xl text-white fa-solid fa-umbrella-beach"></i>
                    <div>
                        <p class="text-sm font-bold text-white">ลาพักร้อน</p>
                        <p class="text-xs text-white">{{ $sum1008 }} วัน</p>
                    </div>
                </div>

                <!-- มาสาย -->
                <div class="flex items-center p-2 bg-red-500 rounded-lg shadow">
                    <i class="mr-2 text-2xl text-white fa-solid fa-clock"></i>
                    <div>
                        <p class="text-sm font-bold text-white">มาสาย</p>
                        <p class="text-xs text-white">- วัน</p>
                    </div>
                </div>
            </div>

            <!-- ข้อมูลทั่วไป -->
            <div class="p-4 mt-4 bg-white border border-gray-100 rounded-lg shadow">
                <h4 class="pb-2 text-lg font-bold text-gray-600">
                    <i class="mr-2 text-gray-600 fa-solid fa-rectangle-list"></i>
                    ประวัติทั่วไป
                </h4>

                <div class="space-y-2">
                    <p class="font-medium">ชื่อ-นามสกุล: <span
                            class="font-bold">{{$employee->empTitle->EmpTitleName}}{{$employee->EmpName}}</span></p>
                    <p class="font-medium">เลขบัตรประชาชน: <span class="font-bold">{{ $employee->formatted_id_card
                            }}</span></p>
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">วันเกิด: <span class="font-bold">{{
                                \Carbon\Carbon::parse($employee->BirthDay)->locale('th')->translatedFormat('d F
                                Y') }}</span></p>
                        <p class="font-medium">อายุ: <span class="font-bold">{{ $employee->year_old }}</span></p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">เพศ: <span class="font-bold"> @if ($employee->EmpTitle == '1000' ) ชาย
                                @else หญิง @endif</span></p>
                        <p class="font-medium">กรุ๊ปเลือด: <span class="font-bold">{{ $employee->BloodGroup }}</span>
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">สัญชาติ: <span class="font-bold">{{ $employee->Nationality }}</span></p>
                        <p class="font-medium">เชื้อชาติ: <span class="font-bold">{{ $employee->Ethnicity }}</span></p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">ศาสนา: <span
                                class="font-bold">{{$employee->religion->ReligionName}}</span></p>
                        <p class="font-medium">วุฒิการศึกษา: <span
                                class="font-bold">{{$employee->education->EduName}}</span></p>
                    </div>
                    <p class="font-medium">เบอร์โทรศัพท์: <span class="font-bold">{{ $employee->formatted_tel }}</span>
                    </p>
                </div>

                <hr class="my-3 border-gray-200">

                <h4 class="pb-2 text-lg font-bold text-gray-600">
                    <i class="mr-2 text-gray-600 fa-solid fa-house-chimney-user"></i>
                    ที่อยู่
                </h4>

                <div class="space-y-2">
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">บ้าน: <span class="font-bold">{{ $employee->Ban }}</span></p>
                        <p class="font-medium">เลขที่: <span class="font-bold">{{$employee->Address}}</span></p>
                    </div>
                    <p class="font-medium">ตำบล: <span
                            class="font-bold">{{$employee->subDistrict->SubDistrictName}}</span></p>
                    <p class="font-medium">อำเภอ: <span class="font-bold">{{$employee->district->DistrictName}}</span>
                    </p>
                    <div class="grid grid-cols-2 gap-2">
                        <p class="font-medium">จังหวัด: <span
                                class="font-bold">{{$employee->province->ProvinceName}}</span></p>
                        <p class="font-medium">รหัสไปรษณีย์: <span class="font-bold">{{$employee->ZipCode}}</span></p>
                    </div>
                </div>

                <hr class="my-3 border-gray-200">

                <h4 class="pb-2 text-lg font-bold text-gray-600">
                    <i class="mr-2 text-gray-600 fa-solid fa-mobile-screen-button"></i>
                    ติดต่อกรณีฉุกเฉิน
                </h4>

                <div class="space-y-2">
                    <p class="font-medium">ชื่อ-นามสกุล: <span class="font-bold">{{ $employee->FamilyName }}</span></p>
                    <p class="font-medium">เบอร์โทรศัพท์: <span class="font-bold">{{ $employee->FamilyMembers }}</span>
                    </p>
                    <p class="font-medium">
                        พิกัดแผนที่ :
                        <a href="https://www.google.com/maps?q={{ $employee->Latitude }},{{ $employee->Longitude }}"
                            target="_blank" class="font-bold text-blue-600 hover:underline">
                            {{ $employee->Latitude }}, {{ $employee->Longitude }}
                        </a>
                    </p>
                </div>
            </div>

            <!-- ประวัติการฝึกอบรม -->
            <div class="p-4 mt-4 bg-white border border-gray-100 rounded-lg shadow">
                <h4 class="pb-2 text-lg font-bold text-gray-600">
                    <i class="mr-2 text-gray-600 fa-solid fa-graduation-cap"></i>
                    ประวัติการฝึกอบรม
                </h4>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-xs font-semibold text-center text-gray-700">ลำดับ</th>
                                <th class="px-3 py-2 text-xs font-semibold text-gray-700">โครงการ</th>
                                <th class="px-3 py-2 text-xs font-semibold text-center text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-center">1</td>
                                <td class="px-3 py-2">โครงการพัฒนาทักษะ</td>
                                <td class="px-3 py-2 text-center">
                                    <div class="relative inline-block" x-data="{ open: false }">
                                        <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <div x-show="open" @click.away="open = false"
                                            class="absolute right-0 z-10 w-32 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                                            <div class="py-1">
                                                <a href="#" wire:click="editMaterial()"
                                                    class="block px-3 py-1 text-xs text-gray-700 hover:bg-gray-100">
                                                    <i class="mr-1 fa-solid fa-pen-to-square"></i> แก้ไข
                                                </a>
                                                <a href="#" wire:click='confirmDelete()'
                                                    class="block px-3 py-1 text-xs text-red-500 hover:bg-gray-100">
                                                    <i class="mr-1 fa-solid fa-trash"></i> ลบ
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-center">2</td>
                                <td class="px-3 py-2">โครงการพัฒนาทักษะการจัดการ</td>
                                <td class="px-3 py-2 text-center">
                                    <div class="relative inline-block" x-data="{ open: false }">
                                        <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <div x-show="open" @click.away="open = false"
                                            class="absolute right-0 z-10 w-32 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                                            <div class="py-1">
                                                <a href="#" wire:click="editMaterial()"
                                                    class="block px-3 py-1 text-xs text-gray-700 hover:bg-gray-100">
                                                    <i class="mr-1 fa-solid fa-pen-to-square"></i> แก้ไข
                                                </a>
                                                <a href="#" wire:click='confirmDelete()'
                                                    class="block px-3 py-1 text-xs text-red-500 hover:bg-gray-100">
                                                    <i class="mr-1 fa-solid fa-trash"></i> ลบ
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
