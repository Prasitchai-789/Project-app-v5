<div class="font-anuphan">
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายเทคโนโลยีสารสนเทศ', 'title' => 'ทะเบียนทรัพย์สินสารสนเทศ'])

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
    <!-- Create Modal -->
    <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
        <form wire:submit.prevent="{{ $edit ? 'updateAsset' : 'saveAsset' }}" class="">
            <div class="flex justify-between px-10 py-3 mb-2 border-b border-default-200 font-anuphan">
                <div class="flex items-center justify-center w-1/2 space-x-2">
                    <button type="button"
                        class="px-2.5 py-1 text-sm rounded-full {{ $currentStep === 1 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(1)">1</button>
                    <span>ข้อมูลทรัพย์สิน</span>
                </div>
                <div class="flex items-center justify-center w-1/2 space-x-2">
                    <button type="button"
                        class="px-2.5 py-1 text-sm rounded-full {{ $currentStep === 2 ? 'bg-blue-500 text-white' : 'bg-gray-200' }}"
                        wire:click="goToStep(2)">2</button>
                    <span>ความสำคัญ (CIA Rating)</span>
                </div>
            </div>


            <!-- Step 1: Personal Information -->
            <div x-show="$wire.currentStep === 1" class="p-4">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

                    <div>
                        <label class="block mb-1 font-semibold">หมายเลขสินทรัพย์ (Asset ID)</label>
                        <input type="text" wire:model.defer="asset_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                        @error('asset_id') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">ชื่อสินทรัพย์ (Asset Name)</label>
                        <input type="text" wire:model.defer="asset_name"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                        @error('asset_name') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">ประเภทสินทรัพย์ (Asset Type)</label>
                        <select wire:model.defer="asset_type" class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">-- เลือกประเภท --</option>
                            <option value="Computer">Computer</option>
                            <option value="Hardware">Hardware</option>
                            <option value="Software">Software</option>
                            <option value="Licensed">Licensed</option>
                            <option value="Monitor">จอภาพ (Monitor)</option>
                            <option value="CCTV">กล้องวงจรปิด (CCTV)</option>
                            <option value="Network">ระบบเครือข่าย (Network)</option>
                            <option value="Router">เราเตอร์ (Router)</option>
                            <option value="Switch">สวิตช์ (Switch)</option>
                            <option value="Firewall">ไฟร์วอลล์ (Firewall)</option>
                            <option value="Server">เครื่องแม่ข่าย (Server)</option>
                            <option value="UPS">เครื่องสำรองไฟ (UPS)</option>
                            <option value="Printer">เครื่องพิมพ์ (Printer)</option>
                            <option value="Projector">โปรเจคเตอร์ (Projector)</option>
                        </select>
                        @error('asset_type') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">เจ้าของสินทรัพย์ (Owner)</label>
                        <input type="text" wire:model.defer="owner"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                        @error('owner') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">ที่ตั้ง (Location)</label>
                        <input type="text" wire:model.defer="location"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">หมายเลขซีเรียล/รหัส (Serial Number)</label>
                        <input type="text" wire:model.defer="serial_number"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">ชื่อรุ่น (Model)</label>
                        <input type="text" wire:model.defer="asset_model"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">วันที่ได้มา (Acquisition Date)</label>
                        <input type="date" wire:model.defer="acquisition_date"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>

                    <div>
                        <label class="block mb-1 font-semibold">สถานะ (Status)</label>
                        <select wire:model.defer="status" class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="1">พร้อมใช้งาน</option>
                            <option value="2">ใช้งาน</option>
                            <option value="3">เสีย</option>
                            <option value="4">รอจำหน่าย</option>
                        </select>
                    </div>



                </div>

                <!-- ปุ่มถัดไป -->
                <div class="flex justify-end mt-6 font-anuphan">
                    <button type="button"
                        class="px-6 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hover:scale-105"
                        wire:click="nextStep">
                        ถัดไป <i class="ml-1 fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Work Information -->
            <div x-show="$wire.currentStep === 2" class="p-4">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div>
                        <label>ความลับ (Confidentiality)</label>
                        <select wire:model.defer="cia_rating.confidentiality"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">-- เลือกระดับ --</option>
                            <option value="ต่ำ">ต่ำ</option>
                            <option value="กลาง">กลาง</option>
                            <option value="สูง">สูง</option>
                        </select>
                    </div>
                    <div>
                        <label> ความสมบูรณ์ของข้อมูล (Integrity)</label>
                        <select wire:model.defer="cia_rating.integrity"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">-- เลือกระดับ --</option>
                            <option value="ต่ำ">ต่ำ</option>
                            <option value="กลาง">กลาง</option>
                            <option value="สูง">สูง</option>
                        </select>
                    </div>
                    <div>
                        <label> ความพร้อมใช้งาน (Availability) </label>
                        <select wire:model.defer="cia_rating.availability"
                            class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">-- เลือกระดับ --</option>
                            <option value="ต่ำ">ต่ำ</option>
                            <option value="กลาง">กลาง</option>
                            <option value="สูง">สูง</option>
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold">มูลค่าสินทรัพย์โดยประมาณ (บาท)</label>
                        <input type="number" step="0.01" wire:model.defer="estimated_value"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>
                    <div class="">
                        <label class="block mb-1 font-semibold">ผู้บันทึก</label>
                        <input type="text" wire:model="record_responsible"
                            class="w-full px-3 py-2 border border-gray-300 rounded" />
                    </div>

                    <div class="md:col-span-3">
                        <label class="block mb-1 font-semibold">รายละเอียดเพิ่มเติม</label>
                        <textarea wire:model.defer="additional_details" rows="3"
                            class="w-full px-3 py-2 border border-gray-300 rounded"></textarea>
                    </div>
                </div>

                <div class="mt-1 md:col-span-3">
                    <label class="block mb-1 font-semibold">ภาพประกอบ</label>

                    <div class="flex flex-col gap-4 md:flex-row">
                        <!-- กรอบอัพโหลดด้านซ้าย -->
                        <div class="w-full p-4 text-center border-2 border-gray-300 border-dashed rounded-lg md:w-1/2">
                            <div x-data="{ isUploading: false, progress: 0 }"
                                x-on:livewire-upload-start="isUploading = true"
                                x-on:livewire-upload-finish="isUploading = false"
                                x-on:livewire-upload-error="isUploading = false"
                                x-on:livewire-upload-progress="progress = $event.detail.progress">

                                <!-- Drag and drop area -->
                                <div class="mb-2">
                                    <svg class="w-12 h-12 mx-auto text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48" aria-hidden="true">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <p class="text-sm text-gray-600">Drop your file here or browse</p>
                                    <p class="text-xs text-gray-500">Pick a file up to 2MB.</p>
                                </div>

                                <!-- File input -->
                                <input type="file" wire:model="image" accept="image/*" class="hidden" id="fileInput">
                                <label for="fileInput"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-md cursor-pointer hover:bg-blue-600">
                                    Browse Files
                                </label>

                                <!-- Progress bar -->
                                <div x-show="isUploading" class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full" x-bind:style="`width: ${progress}%`">
                                    </div>
                                </div>

                                <!-- Selected file info -->
                                @if ($image)
                                <div class="mt-2 text-sm text-gray-600">
                                    {{ $image->getClientOriginalName() }}<br>
                                    {{ round($image->getSize() / 1024 / 1024, 2) }} MB
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- ภาพตัวอย่างด้านขวา -->
                        <div class="flex items-center justify-center w-full overflow-hidden rounded-lg md:w-1/2"
                            style="max-height: 200px;">
                            @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" class="object-contain w-full h-full"
                                alt="Preview" />
                            @elseif($existingImage)
                            <img src="{{ asset('storage/' . $existingImage) }}" class="object-contain w-full h-full"
                                alt="Current Image" />
                            @else
                            <div class="p-4 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <p class="mt-2 text-sm">Image Preview</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    @error('image') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                </div>


                <div class="flex justify-between mt-4 font-anuphan">
                    <button type="button"
                        class="px-6 py-2 text-sm font-semibold text-white bg-gray-400 rounded-md shadow-sm hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 hover:scale-105"
                        wire:click="prevStep">
                        <i class="mr-1 fas fa-arrow-left"></i> ย้อนกลับ
                    </button>
                    <button type="submit"
                        class="px-6 py-2 text-sm font-semibold text-white bg-blue-600 rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hover:scale-105">
                        {{ $edit ? 'อัปเดตข้อมูล' : 'บันทึกข้อมูล' }}
                    </button>
                </div>
            </div>

        </form>
    </x-modal>

    <!-- Table -->
    <div class="">
        <div class="overflow-x-auto rounded-lg font-anuphan">
            <table class="w-full border border-collapse">
                <thead class="text-center text-white bg-gradient-to-r from-blue-700 to-blue-800">
                    <tr class="font-anuphan">
                        <th class="px-3 py-2.5 border border-gray-300">หมายเลขสินทรัพย์</th>
                        <th class="px-3 py-2 border border-gray-300">ชื่อ</th>
                        <th class="px-3 py-2 border border-gray-300">ประเภท</th>
                        <th class="px-3 py-2 border border-gray-300">เจ้าของ</th>
                        <th class="px-3 py-2 border border-gray-300">สถานะ</th>
                        <th class="px-3 py-2 border border-gray-300">รูปภาพ</th>
                        <th class="px-3 py-2 border border-gray-300">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 bg-white">
                    @foreach($assets as $item)
                    <tr>
                        <td class="px-3 py-2 text-center border border-gray-300">{{ $item->asset_id }}</td>
                        <td class="px-3 py-2 text-center border border-gray-300">{{ $item->asset_name }}</td>
                        <td class="px-3 py-2 text-center border border-gray-300">{{ $item->asset_type }}</td>
                        <td class="px-3 py-2 text-center border border-gray-300">{{ $item->owner }}</td>
                        <td class="px-3 py-2 text-center border border-gray-300">
                            @if ($item->status == '2')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[100px] max-w-[100px]">
                                <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                ใช้งาน
                            </span>
                            @elseif ($item->status == '3')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[100px] max-w-[100px]">
                                <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                เสีย
                            </span>
                            @elseif ($item->status == '4')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-gray-100 text-gray-800 min-w-[100px] max-w-[100px]">
                                <span class="w-1.5 h-1.5 inline-block bg-gray-400 rounded-full"></span>
                                รอจำหน่าย
                            </span>
                            @elseif ($item->status == '1')
                            <span
                                class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-blue-100 text-blue-800 min-w-[100px] max-w-[100px]">
                                <span class="w-1.5 h-1.5 inline-block bg-blue-400 rounded-full"></span>
                                พร้อมใช้งาน
                            </span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-center border border-gray-300">
                            @if($item->image_path)
                            <img src="{{ asset('storage/'. $item->image_path) }}"
                                class="flex items-center justify-center h-16 mx-auto rounded" alt="Image" />
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-3 py-2 text-center border border-gray-300">
                            <a href="javascript:void(0)" wire:click='confirmEdit({{ $item->id }})'>
                                <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                            </a>
                            <a href="javascript:void(0)" wire:click='confirmDelete({{ $item->id }})'>
                                <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                    style="font-size: 16px; vertical-align: middle;"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @if(count($assets) === 0)
                    <tr>
                        <td colspan="7" class="px-3 py-2 text-center text-gray-500 border border-gray-300">
                            ยังไม่มีข้อมูล
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>
    <!-- End Table -->
    <div class="flex m-3">
        {{ $assets->links('vendor.livewire.custom-pagination') ?? '' }}
    </div>

</div>
