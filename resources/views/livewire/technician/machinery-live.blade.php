<div>
    @include('layouts.root/page-title', ['subtitle' => 'ผลิตและวิศวกรรม', 'title' => 'รายการเครื่องจักร'])

    <div class="flex items-center gap-2 md:justify-end">
        <button type="button"
            class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto"
            wire:click="openModal" @click="show = true">
            CREATE
        </button>
    </div>
    <div class="card">
        <!-- Table -->
        <div class="">
            <div class="overflow-x-auto rounded-lg font-anuphan">
                <table class="w-full border border-collapse">
                    <thead class="text-center text-white bg-green-600">
                        <tr class="font-prompt">
                            <th class="p-4">
                                ลำดับ
                            </th>
                            <th>
                                ชื่อเครื่องจักร
                            </th>
                            <th>
                                หมายเลขเครื่อง
                            </th>
                            <th>
                                เลขทะเบียน
                            </th>
                            <th class="min-w-[50px] max-w-[60px]">
                                ลักษณะงานที่ใช้
                            </th>
                            <th>
                                หน่วยงาน
                            </th>
                            <th>
                                สถานะ
                            </th>
                            <th>
                                เริ่มใช้งาน
                            </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($machineries as $machinery)
                        <tr class="bg-white border font-anuphan hover:bg-gray-100 hover:text-blue-500 ">
                            <td class="p-3.5 text-center min-w-[60px] max-w-[70px] truncate">{{
                                ($machineries->firstItem() + $loop->index) }}</td>
                            <td class="">{{ $machinery->name_machinery }} </td>
                            <td class="text-center">{{ $machinery->number_machinery }}</td>
                            <td class="min-w-[60px] max-w-[80px] truncate text-center">{{ $machinery->register_machinery
                                }}</td>
                            <td class="text-start">{{ $machinery->job_machinery }}</td>
                            <td class="text-start">{{ $machinery->agency_machinery }}</td>

                            <td class="text-center">
                                @if ($machinery->status_machinery == 1)
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-green-400 rounded-full"></span>
                                    ใช้งาน
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 min-w-[80px] max-w-[80px]">
                                    <span class="w-1.5 h-1.5 inline-block bg-red-400 rounded-full"></span>
                                    ซ่อม
                                </span>
                                @endif
                            </td>
                            <td class="text-center">@if ($machinery->start_machinery)
                                {{ \Carbon\Carbon::parse($machinery->start_machinery)->translatedFormat('j F Y') }}
                                @else
                                ไม่ระบุวันที่
                                @endif</td>
                            <td class="min-w-[90px] max-w-[90px]  flex items-center justify-end mt-2">
                                <a href="{{ route('machinery.report', ['machineryId' => $machinery->id]) }}">
                                    <i class="me-4 fa-regular fa-eye text-primary hover:text-blue-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmEdit({{ $machinery->id }})'>
                                    <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                        style="font-size: 16px; vertical-align: middle;"></i>
                                </a>
                                <a href="javascript:void(0)" wire:click='confirmDelete({{ $machinery->id }})'>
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
            {{ $machineries->links('vendor.livewire.custom-pagination') ?? '' }}
        </div>
    </div>

    <!-- Create Modal -->
    <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="4xl" zIndex="20" closeModal="closeModal">
        <form wire:submit.prevent="{{ $edit ? 'updateMachinery' : 'saveMachinery' }}" id="addMachinery"
            class="p-6 space-y-6 font-anuphan">
            <!-- Document Information -->
            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- ชื่อเครื่องจักร -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-layer-group"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="name_machinery" name="name_machinery" wire:model="name_machinery"
                            required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="name_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            ชื่อเครื่องจักร <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('name_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- หมายเลขเครื่อง -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-list-ol"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="number_machinery" name="number_machinery" wire:model="number_machinery"
                            required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="number_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            หมายเลขเครื่อง <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('number_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- เลขทะเบียนเครื่องจักร -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-list-ol"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="register_machinery" name="register_machinery"
                            wire:model="register_machinery" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer" placeholder=" " />
                        <label for="register_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            เลขทะเบียนเครื่องจักร <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('register_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- ลักษณะงานที่ใช้ -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-plug-circle-check"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="job_machinery" name="job_machinery" wire:model="job_machinery" required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="job_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            ลักษณะงานที่ใช้ <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('job_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- หน่วยงาน -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-users" style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="text" id="agency_machinery" name="agency_machinery" wire:model="agency_machinery"
                            required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="agency_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            หน่วยงาน <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('agency_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- แบบ (Type) -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-users" style="font-size: 18px; vertical-align: middle;"></i>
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
                            แบบ (Type) <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('type') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- สถานะ -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-toggle-off"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <select id="status_machinery" name="status_machinery" wire:model="status_machinery" required
                            class="form-select-floating  h-[42px] rounded-s-none rounded-md block px-2.5 pb-2.5 pt-2.5 w-full text-sm text-gray-900 bg-transparent
                                         border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer">
                            <option selected value="">เลือก...</option>
                            <option value="1">ปกติ</option>
                            <option value="2">แจ้งซ่อม</option>
                            <option value="3">ยกเลิก</option>
                        </select>
                        <label for="status_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            สถานะ <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('status_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>

                <!-- เริ่มใช้งาน -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-calendar-days"
                            style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="date" id="start_machinery" name="start_machinery" wire:model="start_machinery"
                            required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="start_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            เริ่มใช้งาน <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('start_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-2 font-anuphan">
                <!-- แผนการบำรุงรักษา -->
                <div class="flex items-stretch">
                    <div
                        class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                        <i class="text-blue-500 fa-solid fa-gears" style="font-size: 18px; vertical-align: middle;"></i>
                    </div>
                    <div class="relative flex-1">
                        <input type="date" id="plan_machinery" name="plan_machinery" wire:model="plan_machinery"
                            required
                            class="rounded-s-none rounded-md block px-2.5 pb-2.5 pt-4 w-full text-sm text-gray-900 bg-transparent form-select-floating
                                border border-gray-300 appearance-none focus:outline-none focus:ring-0.5 focus:border-blue-600 peer"
                            placeholder=" " />
                        <label for="plan_machinery"
                            class="absolute text-sm text-gray-500 duration-300 transform -translate-y-4
                                scale-75 top-2 z-10 origin-[0] bg-white px-2
                                peer-focus:px-2 peer-focus:text-blue-600 peer-placeholder-shown:scale-100
                                peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-75
                                peer-focus:-translate-y-4 rtl:peer-focus:translate-x-1/4 rtl:peer-focus:left-auto start-1">
                            แผนการบำรุงรักษา <span class="text-red-500">*</span>
                        </label>
                    </div>
                    @error('plan_machinery') <span class="absolute text-xs text-red-500 mt-11">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-1 font-anuphan">

                <!-- Details -->
                <div>
                    <label for="remark_machinery" class="block text-sm font-medium text-gray-700">หมายเหตุ</label>
                    <textarea id="remark_machinery" wire:model="remark_machinery" rows="3"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    @error('remark_machinery') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6 font-anuphan">
                <!-- File Upload Container -->
                <div class="space-y-2">
                    <label for="photo_machinery" class="block text-sm font-medium text-gray-700">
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
                            <input type="file" id="photo_machinery" wire:model="photo_machinery"
                                accept="image/jpeg,image/png"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" x-on:change="const file = $event.target.files[0];
                                if (file) {
                                    $dispatch('file-selected', {name: file.name});
                                }" />
                        </label>
                    </div>

                    <!-- Selected File Name -->
                    <div x-data="{ fileName: '' }" x-on:file-selected.window="fileName = $event.detail.name"
                        x-show="fileName || $wire.photo_machinery"
                        class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                        <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                        <span x-text="fileName || ($wire.photo_machinery && $wire.photo_machinery.name) || ''"
                            class="truncate"></span>
                        <button x-show="fileName"
                            @click="fileName = ''; document.getElementById('photo_machinery').value = ''"
                            class="ml-auto text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <!-- Error Message -->
                    @error('photo_machinery')
                    <div class="flex items-center mt-1 text-sm text-red-600">
                        <i class="mr-1 fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>

                <!-- Uploading Indicator -->
                <div wire:loading wire:target="photo_machinery" class="mt-3">
                    <div class="flex items-center text-sm text-blue-600">
                        <div
                            class="w-4 h-4 mr-2 border-2 border-blue-600 rounded-full border-t-transparent animate-spin">
                        </div>
                        <span>กำลังอัปโหลด...</span>
                    </div>
                </div>

                <!-- Preview Uploaded File (after successful upload) -->
                @if($photo_machinery && is_string($photo_machinery))
                <div class="flex items-center px-3 py-2 mt-2 text-sm text-gray-700 bg-gray-100 rounded-md">
                    <i class="mr-2 text-green-500 fa-solid fa-file-image"></i>
                    <span class="truncate">{{ basename($photo_machinery) }}</span>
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
