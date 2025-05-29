<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'license Office'])
    <div class="flex items-center gap-2 mb-2 md:justify-end">
        <button type="button"
            class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out rounded-lg shadow-md bg-gradient-to-r from-blue-700 to-blue-800 hover:bg-blue-600 md:w-auto"
            wire:click="openModal" @click="show = true">
            CREATE
        </button>
        <button type="button"
            class="w-full px-3 py-2 font-semibold text-white transition duration-200 ease-in-out rounded-lg shadow-md bg-gradient-to-r from-gray-400 to-gray-500 hover:bg-green-600 md:w-auto"
            wire:click="toggleFilter">
            <i class="ph ph-squares-four {{ $filter ? '' : 'hidden' }}" style="font-size: 22px; vertical-align: middle;"></i>
            <i class="ph ph-list-dashes {{ $filter ? 'hidden' : '' }}" style="font-size: 22px; vertical-align: middle;"></i>
        </button>
    </div>

    <div class="{{ $filter ? '' : 'hidden' }}">
        <div class="card">
            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto rounded-lg font-anuphan">
                    <table class="w-full border border-collapse">
                        <thead class="text-center text-white bg-gradient-to-r from-gray-400 to-gray-600">
                            <tr class="font-prompt">
                                <th class="p-4">
                                    ลำดับ
                                </th>
                                <th>
                                    Office Version
                                </th>
                                <th>
                                    Licensed
                                </th>
                                <th>
                                    Type
                                </th>
                                <th>
                                    Date Buy
                                </th>
                                <th>
                                    Status
                                </th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($offices as $office)
                            <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                                <td class="p-3.5 text-center">
                                    {{($offices->firstItem() + $loop->index) }}
                                </td>
                                <td class="text-center">{{ $office->version }} </td>
                                <td class="text-center">{{ $office->licensed }}</td>
                                <td class="text-start">{{ $office->type }}</td>
                                <td class="text-center">@if ($office->buy)
                                    {{ \Carbon\Carbon::parse($office->buy)->translatedFormat('j F Y') }}
                                    @else
                                    ไม่ระบุวันที่
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($office->status == 1)
                                    <span
                                        class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                        <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                        ว่าง
                                    </span>
                                    @else
                                    <span
                                        class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-blue-100 text-blue-900 min-w-[80px] max-w-[80px]">
                                        <span class="w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                        ใช้งาน
                                    </span>
                                    @endif
                                </td>

                                <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                    <a href="javascript:void(0)" wire:click='confirmEdit({{ $office->id }})'>
                                        <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    <a href="javascript:void(0)" wire:click='confirmDelete({{ $office->id }})'>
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
                {{ $offices->links('vendor.livewire.custom-pagination') ?? '' }}
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="xl" zIndex="20" closeModal="closeModal">
        <form wire:submit.prevent="{{ $edit ? 'updateOffice' : 'saveOffice' }}" id="addOffice"
            class="p-6 space-y-6 font-anuphan">
            <!-- Document Information -->
            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">
                <!-- Office Version -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-700 ph ph-squares-four"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="version" name="version" wire:model="version" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="version"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Office Version <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('version') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- License -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-key" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="licensed" name="licensed" wire:model="licensed" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="licensed"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            License <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('licensed') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">
                <!-- Type -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-copy-simple" style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="type" name="type" wire:model="type" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="type"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Type <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('type') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Date Buy -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-calendar-check"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="date" id="buy" name="buy" wire:model="buy" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="buy"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Date Buy <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('buy') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">
                <!-- Status -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 ph ph-check-circle"
                            style="font-size: 20px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <select id="status" name="status" wire:model="status" required
                            class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                            <option selected value="">เลือก...</option>
                            <option value="1">ว่าง</option>
                            <option value="2">ใช้งาน</option>
                        </select>
                        <label for="status"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('status') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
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

    <div class="{{ $filter ? 'hidden' : '' }}">
        <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-3 font-anuphan">
            <!-- Credit Card Style -->
            @foreach ($offices as $office)
            <div
                class="relative h-56 overflow-hidden text-white transition-transform duration-300 transform shadow-lg rounded-2xl bg-gradient-to-br from-gray-300 to-gray-500 hover:scale-105">
                <!-- Card Gloss Effect -->
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent"></div>

                <!-- Card Content -->
                <div class="relative flex flex-col justify-between h-full p-6">
                    <!-- Card Header -->
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs opacity-80">Microsoft Office</p>
                            <h3 class="text-xl font-bold tracking-wide">{{ $office->version}}</h3>
                        </div>
                        {{-- <div class="p-2 rounded-lg bg-white/20">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10l10 5 10-5V7L12 2z" />
                            </svg>
                        </div> --}}
                    </div>

                    <!-- Card Number -->
                    <div class="mt-4">
                        <p class="text-sm opacity-80">Product Key</p>
                        <div class="flex items-center mt-1 space-x-4">
                            <span class="text-lg tracking-widest">{{ $office->licensed }}</span>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="flex justify-between mt-6">
                        <div>
                            <p class="text-xs opacity-80">Status</p>
                            <p class="text-sm font-medium">
                                @if ($office->status == 1)
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5  rounded-full text-xs ">

                                    ว่าง
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5   text-xs text-blue-900">

                                    ใช้งาน
                                </span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs opacity-80">Date Buy</p>
                            <p class="text-sm font-medium">
                                @if ($office->buy)
                                {{ \Carbon\Carbon::parse($office->buy)->translatedFormat('j F Y') }}
                                @else
                                ไม่ระบุวันที่
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs opacity-80">Type</p>
                            <p class="text-sm font-medium">{{$office->type}}</p>
                        </div>
                    </div>
                </div>

            </div>
            @endforeach

        </div>

        <!-- End Table -->
        <div class="flex m-3">
            {{ $offices->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>
</div>
