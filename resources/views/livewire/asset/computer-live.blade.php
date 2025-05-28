<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'คอมพิวเตอร์'])

    @if ($errorMessage)
    <div class="p-4 mb-4 text-red-700 bg-red-100 border-l-4 border-red-500">
        <p>{{ $errorMessage }}</p>
    </div>
    @endif
    <div class="flex items-center gap-2 mb-2 md:justify-end">
        <button type="button"
            class="w-full px-6 py-2.5 font-semibold text-white transition duration-200 ease-in-out rounded-lg shadow-md bg-gradient-to-r from-blue-700 to-blue-800 hover:bg-blue-600 md:w-auto hover:scale-105"
            wire:click="openModal" @click="show = true">
            CREATE
        </button>
        <button type="button"
            class="w-full px-3 py-2 font-semibold text-white transition duration-200 ease-in-out rounded-lg shadow-md bg-gradient-to-r from-green-700 to-green-800 hover:bg-green-600 md:w-auto hover:scale-105"
            wire:click="toggleFilter">
            <i class="ph ph-squares-four {{ $filter ? '' : 'hidden' }}"
                style="font-size: 22px; vertical-align: middle;"></i>
            <i class="ph ph-list-dashes {{ $filter ? 'hidden' : '' }}"
                style="font-size: 22px; vertical-align: middle;"></i>
        </button>
    </div>
    <div class="card {{ $filter ? '' : 'hidden' }}">
        <!-- Table -->
        <div class="">
            <div class="overflow-x-auto rounded-lg font-anuphan">
                <table class="w-full border border-collapse">
                    <thead class="text-center text-white bg-gradient-to-r from-blue-700 to-blue-800">
                        <tr class="font-prompt">
                            <th class="p-4">
                                ลำดับ
                            </th>
                            <th>
                                รหัสเครื่อง
                            </th>
                            <th>
                                CPU <i class="ph ph-cpu"></i>
                            </th>
                            <th>
                                RAM
                            </th>
                            <th>
                                Storage
                            </th>
                            <th>
                                Service Tag
                            </th>
                            <th>
                                Operating System
                            </th>
                            <th>
                                สถานะ
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($computers as $computer)
                        <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                            <td class="p-3.5 text-center">
                                {{ ($computers->firstItem() + $loop->index) }}</td>
                            <td class="text-center">{{ $computer->code_com }} </td>
                            <td class="text-center">{{ $computer->cpu }}</td>
                            <td class="text-center">{{ $computer->ram}}</td>
                            <td class="text-center">{{ $computer->storage }}</td>
                            <td class="text-center">{{ $computer->service_tag }}</td>
                            <td class="text-center">{{ $computer->os }}</td>

                            <td class="text-center">
                                @if ($computer->status == null)
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                    ว่าง
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                    ซ่อม
                                </span>
                                @endif
                            </td>
                            <td class="flex items-center justify-center mt-2">
                                <a href="{{ route('computer.view', ['comId' => $computer->id]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmEdit({{ $computer->id }})'>
                                    <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmDelete({{ $computer->id }})'>
                                    <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
        <!-- End Table -->
        <div class="flex m-3">
            {{ $computers->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>

    <div class="card {{ $filter ? 'hidden' : '' }}">
        <div class="p-2 pt-0 font-anuphan">
            <div class="grid grid-cols-1 gap-2 py-2 text-end font-anuphan md:grid-cols-3">

                @foreach ($computers as $computer)
                <div class="shadow-md card font-anuphan">
                    <div class="w-full max-w-[600px] p-2">
                        <div class="relative w-full h-0 pb-[50%] rounded-lg">
                            <!-- Aspect ratio 4:3 - adjust as needed -->
                            <img src="{{ $computer->photo ? asset('storage/' . $computer->photo) : asset('images/isp-touch-icon.png') }}"
                                alt="Computer image" class="absolute inset-0 object-contain w-full h-full p-1 bg-white">
                            <div class="absolute inset-0 bg-gradient-to-t from-white to-transparent opacity-20">
                            </div>
                        </div>
                    </div>

                    <div class="bg-primary/20 rounded-lg-b card-body">
                        <div class="flex items-center justify-between py-1">
                            <h4 class="text-xl font-semibold font-anuphan text-start">{{ $computer->code_com }}</h4>
                            <a href="javascript:void(0)" wire:click='confirmEdit({{ $computer->id }})'>
                                <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                            </a>
                        </div>


                        <div class="flex items-center gap-2">
                            <i class="text-blue-500 ph ph-cpu"></i>
                            <span class="">CPU</span>
                            <span class="text-gray-800">: {{ $computer->cpu }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="text-teal-500 fa-regular fa-hard-drive"></i>
                            <span class="">Storage</span>
                            <span class="text-gray-800">: {{ $computer->storage }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="text-blue-400 fa-solid fa-memory"></i>
                            <span class="">Memory</span>
                            <span class="text-gray-800">: {{ $computer->ram }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('computer.view', ['comId' => $computer->id]) }}">
                                <i class="me-1 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                                <span class="">รายละเอียด</span>
                            </a>

                        </div>


                    </div>
                </div>
                @endforeach
            </div>
            <div class="mb-4 ">
                {{ $computers->links('vendor.livewire.custom-pagination') ?? '' }}
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
        <form wire:submit.prevent="{{ $edit ? 'updateComputer' : 'saveComputer' }}" id="addComputer"
            class="p-6 space-y-6 font-anuphan">
            <!-- Document Information -->
            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- รหัสเครื่อง -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-700 ph ph-desktop-tower"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="code_com" name="code_com" wire:model="code_com" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="code_com"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            รหัสเครื่อง <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('code_com') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- CPU -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-cpu" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="cpu" name="cpu" wire:model="cpu" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="cpu"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CPU <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cpu') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- Socket -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-copy-simple" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="socket" name="socket" wire:model="socket" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="socket"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Socket <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('socket') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Ram -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-memory"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="ram" name="ram" wire:model="ram" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="ram"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Ram <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('ram') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- Storage -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-hard-drive"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="storage" name="storage" wire:model="storage" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="storage"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Storage <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('storage') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
                <!-- CD-ROM -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-compact-disc"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <select id="cd_rom" name="cd_rom" wire:model="cd_rom" required
                            class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                            <option selected value="">เลือก...</option>
                            <option value="yes">มี</option>
                            <option value="no">ไม่มี</option>
                        </select>
                        <label for="cd_rom"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            CD-ROM <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('cd_rom') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>


            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">

                <!-- Graphic -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-monitor" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="graphic" name="graphic" wire:model="graphic"
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="graphic"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Graphic
                        </label>
                    </div>
                    @error('graphic') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Mainboard -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-chalkboard-simple"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="mainboard" name="mainboard" wire:model="mainboard" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="mainboard"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Mainboard <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('mainboard') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- Model -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-list-numbers"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="model" name="model" wire:model="model" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="model"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Model <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('model') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
                <!-- Service Tag -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-hash" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="service_tag" name="service_tag" wire:model="service_tag" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="service_tag"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Service Tag <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('service_tag') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- Operation System -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-windows-logo"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <select id="os" name="os" wire:model="os"
                            class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                            <option selected value="">เลือก...</option>
                            @foreach ($windows as $window)
                            <option value="{{ $window->id}}">{{ $window->licensed}}</option>
                            @endforeach
                        </select>
                        <label for="os"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Operation System
                        </label>
                    </div>
                    @error('os') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Office -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-qr-code" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <select id="office" name="office" wire:model="office"
                            class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                            <option selected value="">เลือก...</option>
                            @foreach ($offices as $office)
                            <option value="{{ $office->id}}">{{ $office->licensed}}</option>
                            @endforeach
                        </select>
                        <label for="office"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Office
                        </label>
                    </div>
                    @error('office') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>


            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">
                <!-- Details -->
                <div>
                    <label for="remark" class="block text-sm font-medium text-gray-700">รายละเอียด</label>
                    <textarea id="remark" wire:model="remark" rows="3"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @error('remark') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6 font-anuphan">
                <!-- File Upload Container -->
                <div class="space-y-2">
                    <label for="photo" class="block text-sm font-medium text-gray-700">
                        อัปโหลดไฟล์รูปภาพประกอบ
                    </label>

                    <!-- Custom File Input -->
                    <div class="relative">
                        <label
                            class="flex flex-col items-center px-6 py-4 transition-colors duration-200 ease-in-out border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500">
                            <!-- Upload Icon -->
                            <div class="mb-3 text-blue-500 rounded-full bg-blue-50">
                                <i class="text-xl fa-solid fa-cloud-arrow-up"></i>
                            </div>

                            <!-- Instruction Text -->
                            <div class="text-center">
                                <p class="font-medium text-gray-700">
                                    คลิกเพื่ออัปโหลดหรือลากไฟล์มาวางที่นี่
                                </p>
                            </div>

                            <!-- Hidden File Input -->
                            <input type="file" id="photo" wire:model="photo" accept="image/jpeg,image/png"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" x-on:change="const file = $event.target.files[0];
                                if (file) {
                                    $dispatch('file-selected', {name: file.name});
                                }" />
                        </label>
                    </div>

                    <!-- Selected File Name -->
                    <div x-data="{ fileName: '' }" x-on:file-selected.window="fileName = $event.detail.name"
                        x-show="fileName || $wire.photo"
                        class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                        <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                        <span x-text="fileName || ($wire.photo && $wire.photo.name) || ''" class="truncate"></span>
                        <button x-show="fileName" @click="fileName = ''; document.getElementById('photo').value = ''"
                            class="ml-auto text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- Error Message -->
                    @error('photo')
                    <div class="flex items-center mt-1 text-sm text-red-600">
                        <i class="mr-1 fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <!-- Uploading Indicator -->
                <div wire:loading wire:target="photo" class="mt-3">
                    <div class="flex items-center text-sm text-blue-600">
                        <div
                            class="w-4 h-4 mr-2 border-2 border-blue-600 rounded-full border-t-transparent animate-spin">
                        </div>
                        <span>กำลังอัปโหลด...</span>
                    </div>
                </div>

                <!-- Preview Uploaded File (after successful upload) -->
                @if($photo && is_string($photo))
                <div class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                    <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                    <span class="truncate">{{ basename($photo) }}</span>
                    <button wire:click="removePhoto" class="ml-auto text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                @endif
            </div>


            <!-- Form Actions -->
            <div class="flex justify-end pt-6 space-x-3 border-t">
                <button type="button" wire:click="closeModal"
                    class="px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                    ยกเลิก
                </button>
                <button type="submit"
                    class="px-6 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    {{ $edit ? 'อัปเดต' : 'บันทึก' }}
                </button>
            </div>
        </form>
    </x-modal>
</div>
