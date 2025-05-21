<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'ข้อมูลคอมพิวเตอร์'])

    <div class="w-full h-auto bg-white rounded-lg shadow">
        <div class="p-6 ">
            <div class="flex justify-end">
                <a href="{{ route('computer') }}"
                    class="flex items-center px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">
                    <i class="mr-1 bi bi-arrow-left-short"></i> Back
                </a>
            </div>
            <div class="flex flex-wrap">

                <div class="w-full lg:w-1/2">
                    <div class="">
                        <div class="">
                            <div class="w-full md:w-[610px] md:ml-1/6 sm:w-full">
                                <div class="" id="v-pills-tabContent">
                                    <div class="" id="product-1">
                                        <div class="relative w-full overflow-hidden rounded-lg h-80">
                                            <img src="{{ $computer->photo ? asset('storage/' . $computer->photo) : asset('images/user/picture.png') }}"
                                                alt="machinery image" class="object-cover w-full h-full">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-blue-500 to-transparent opacity-20">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-1/2">
                    <div class="mt-4 lg:mt-2">
                        <a href="javascript:void(0);"
                            class="text-blue-500 font-anuphan text-[15px] font-semibold">ชื่อเครื่อง</a>
                        <h4 class="mt-1 mb-3 text-2xl font-bold font-anuphan">{{ $computer->code_com }}</h4>

                        <p class="mb-2 text-gray-500 font-anuphan text-[15px]">รหัสสินค้า : {{
                            $computer->service_tag }} </p>

                        <h5 class="mb-2 text-gray-500 font-anuphan text-[15px]">รุ่น : <span
                                class="text-gray-500 me-2"></span>
                            <b>{{ $computer->model }}</b>
                        </h5>
                        <p class="mb-2 text-gray-800 font-anuphan text-[15px]">รายละเอียด </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2  font-anuphan text-[15px] text-gray-500">
                            <!-- กล่องซ้าย -->
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-blue-500 ph ph-cpu"></i>
                                    <span class="w-20 ">CPU</span>
                                    <span class="text-gray-800">: {{ $computer->cpu }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-blue-500 ph ph-cube-focus"></i>
                                    <span class="w-20 ">Socket</span>
                                    <span class="text-gray-800">: {{ $computer->socket }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-blue-400 fa-solid fa-memory"></i>
                                    <span class="w-20 ">Memory</span>
                                    <span class="text-gray-800">: {{ $computer->ram }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-purple-500 ph ph-keyboard"></i>
                                    <span class="w-20 ">Mainboard</span>
                                    <span class="text-gray-800">: {{ $computer->mainboard }}</span>
                                </div>

                            </div>

                            <!-- กล่องขวา -->
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-teal-500 fa-regular fa-hard-drive"></i>
                                    <span class="w-20 ">Storage</span>
                                    <span class="text-gray-800">: {{ $computer->storage }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="w-4 text-pink-500 ph ph-google-cardboard-logo"></i>
                                    <span class="w-20 ">Graphic</span>
                                    <span class="text-gray-800">: {{ $computer->graphic ?? 'N/A' }}</span>
                                </div>
                                {{-- <div class="flex items-center gap-2">
                                    <i class="text-gray-500 fa-solid fa-toggle-off"></i>
                                    <span class="">สถานะเอกสาร:</span>
                                    @if ($detailId->status_aid == 'รออนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-yellow-600">
                                        {{ $computer->cpu }}
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </span>
                                    @elseif ($detailId->status_aid == 'อนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-green-600">
                                        {{ $detailId->status_aid }}
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>
                                    @elseif ($detailId->status_aid == 'ไม่อนุมัติ')
                                    <span class="flex items-center gap-1 font-medium text-red-600">
                                        {{ $detailId->status_aid }}
                                        <i class="fa-solid fa-xmark-circle"></i>
                                    </span>
                                    @endif
                                </div> --}}
                                <div class="flex items-center gap-2">
                                    <i class="w-4 ph ph-hash text-amber-600"></i>
                                    <span class="w-20 ">Service Tag</span>
                                    <span class="text-gray-800">: {{ $computer->service_tag }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="w-4 ph ph-desktop text-amber-600"></i>
                                    <span class="w-20 ">Monitor</span>
                                    <span class="text-gray-800">: {{ $computer->monitor ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 mb-4 ml-8 overflow-auto">
                <h5 class="mb-3 text-xl font-bold font-anuphan">Specifications :</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2  font-anuphan text-[15px] text-gray-500 ml-20">
                    <!-- กล่องซ้าย -->
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <i class="w-4 text-blue-500 ph ph-windows-logo"></i>
                            <span class="w-32 ">Operation System</span>
                            <span class="text-gray-800">: {{ $computer->os }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="w-4 text-blue-500 ph ph-dropbox-logo"></i>
                            <span class="w-32 ">Microsoft Office</span>
                            <span class="text-gray-800">: {{ $computer->office }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="w-4 text-blue-400 ph ph-user-circle"></i>
                            <span class="w-32 ">ผู้ใช้งาน</span>
                            <span class="text-gray-800">: </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="w-4 text-purple-500 ph ph-shopping-cart"></i>
                            <span class="w-32 ">รับเข้า</span>
                            <span class="text-gray-800">: </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="w-4 text-purple-500 ph ph-medal"></i>
                            <span class="w-32 ">การประกัน</span>
                            <span class="text-gray-800">:</span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
