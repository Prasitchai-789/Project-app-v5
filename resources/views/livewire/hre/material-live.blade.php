<div>
    @include('layouts.root/page-title', [
    'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
    'title' => '    รายการวัสดุอุปกรณ์',
    ])

    <div class="page-header">
        <div class="p-6 bg-white rounded-lg shadow-lg">
            <!-- Start Create Modal -->
            <div class="flex items-center justify-end mb-2 ">

                <div class="relative flex flex-1 w-full pr-4 md:w-auto font-anuphan">
                    <div class="absolute inset-y-0 flex items-center text-gray-400 pointer-events-none left-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input wire:model.lazy="search" type="text" placeholder="ค้นหาสินค้า..."
                        class="w-full px-10 py-2 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg shadow-sm focus:ring-1 focus:ring-blue-500 focus:outline-none" />
                </div>
                <!-- ปุ่มประเภทสินค้า -->
                <h4 class="text-xl font-semibold"></h4>
                <button type="button"
                    class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto font-anuphan"
                    wire:click=openModal1 @click="show = true">
                    ประเภทสินค้า
                </button>

                <!-- ปุ่มเพิ่มสินค้า -->
                <div class="flex items-center justify-end gap-2 lg:gap-5">
                    <h4 class="text-xl font-semibold"></h4>
                    <button type="button"
                        class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto font-anuphan"
                        wire:click=openModal @click="show = true">
                        เพิ่มสินค้า
                    </button>
                </div>
            </div>
            <!-- End Create Modal -->
            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto rounded-lg shadow-lg">
                    <table class="w-full bg-white border-collapse">
                        <thead class="font-bold text-center text-white uppercase bg-blue-500 font-anuphan">
                            <tr class="border">
                                <th class="p-3 border">ลำดับ</th>
                                <th class="p-3 border">ชื่อสินค้า</th>
                                <th class="p-3 border">ประเภทสินค้า</th>
                                <th class="p-3 border">คงเหลือ</th>
                                <th class="p-3 border">Minimun</th>
                                <th class="p-3 border">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @foreach ($materials as $material)
                            <tr class="transition duration-200 border hover:bg-gray-100 font-anuphan">
                                <td class="p-2 text-center border">{{ $materials->firstItem() + $loop->index }}</td>
                                <td class="p-2 border">{{ $material->material_name }}</td>
                                <td class="p-2 border">{{ $material->productType->product_type }}</td>
                                <td class="p-2 text-center border">
                                    @if ($material->material_balance == 0)
                                    <span
                                        class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-900">
                                        <span class="w-1.5 h-1.5 inline-block bg-red-600 rounded-full"></span>
                                        {{ $material->material_balance }} {{ $material->material_unit }}
                                    </span>
                                    @elseif ($material->material_balance > $material->material_min)
                                    <span
                                        class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-100 text-green-900">
                                        <span class="w-1.5 h-1.5 inline-block bg-green-600 rounded-full"></span>
                                        {{ $material->material_balance }} {{ $material->material_unit }}
                                    </span>
                                    @else
                                    <span
                                        class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-yellow-100 text-yellow-900">
                                        <span class="w-1.5 h-1.5 inline-block bg-yellow-600 rounded-full"></span>
                                        {{ $material->material_balance }} {{ $material->material_unit }}
                                    </span>
                                    @endif
                                </td>
                                <td class="p-2 border">
                                    <span class="font-semibold text-gray-700">ค่าต่ำสุด
                                        {{ $material->material_min }} {{ $material->material_unit }}</span>
                                </td>
                                <td class="p-2 text-center border">
                                    <div class="relative inline-block" x-data="{ open: false }">
                                        <button @click="open = !open"
                                            class="text-gray-500 hover:text-gray-900 focus:outline-none">
                                            <div class="text-xl font-medium">⋮</div>
                                        </button>
                                        <!-- Dropdown menu -->
                                        <ul class="absolute right-0 w-40 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg"
                                            x-show="open" @click.away="open = false" x-transition>
                                            <li>
                                                <a href="#" wire:click="editMaterial({{ $material->id }})"
                                                    class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                    <i class="fa-solid fa-pen-to-square me-2"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click='confirmDelete({{ $material->id }})'
                                                    class="block px-4 py-2 text-red-500 hover:bg-gray-100">
                                                    <i class="fa-solid fa-trash me-2"></i> Delete
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-3 mb-2">
                         {{ $materials->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                </div>
            <!-- End Table -->

            <!-- Model ADD Meterial -->
            <x-modal title="กรอกข้อมูลเบิกวัสดุ" wire:model="showModal" maxWidth="lg" zIndex="20"
                closeModal="closeModal">
                <form class="form " wire:submit.prevent="saveMaterial" id="myForm">
                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">

                        <div class="">
                            <label for="material_name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                ชื่อสินค้า
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-duotone fa-solid fa-boxes-stacked"></i>
                                </div>
                                <input type="text" placeholder=""
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_name" name="material_name" wire:model="material_name" required />
                            </div>
                        </div>

                        <div class="">
                            <label for="material_type"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                ประเภทสินค้า
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-regular fa-id-card"></i>
                                </div>
                                <select type="text"
                                    class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_type" name="material_type" wire:model="material_type" required>
                                    <option selected value="">เลือก...</option>
                                    @foreach ($productTypes as $productType)
                                    <option value="{{ $productType->id }}">
                                        {{ $productType->product_type }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">

                        <div class="">
                            <label for="material_unit"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                หน่วย
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-regular fa-id-card"></i>
                                </div>

                                <select type="text"
                                    class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_unit" name="material_unit" wire:model="material_unit" required>
                                    <option value="">เลือก...</option>
                                    <option value="รีม">รีม</option>
                                    <option value="แผ่น">แผ่น</option>
                                    <option value="กล่อง">กล่อง</option>
                                    <option value="แพ็ค">แพ็ค</option>
                                    <option value="อัน">อัน</option>
                                    <option value="เล่ม">เล่ม</option>
                                    <option value="แฟ้ม">แฟ้ม</option>
                                    <option value="ซอง">ซอง</option>
                                    <option value="ม้วน">ม้วน</option>
                                    <option value="แท่ง">แท่ง</option>
                                    <option value="ขวด">ขวด</option>
                                    <option value="ด้าม">ด้าม</option>
                                    <option value="ก้อน">ก้อน</option>
                                    <option value="ชิ้น">ชิ้น</option>
                                    <option value="เส้น">เส้น</option>
                                    <option value="ผิน">ผืน</option>
                                    <option value="พวง">พวง</option>
                                    <option value="หลอด">หลอด</option>
                                    <option value="เครื่อง">เครื่อง</option>
                                    <option value="ตัว">ตัว</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                        <div class="">
                            <label for="material_min"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                สินค้าขั้นต่ำ
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-solid fa-boxes-packing"></i>
                                </div>
                                <input type="text" placeholder=""
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_min" name="material_min" wire:model="material_min" required />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">

                        <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">

                            <button type="submit" class="text-white btn bg-primary">
                                {{ $edit ? ' Update' : ' Save' }}
                            </button>
                        </div>
                    </div>
                </form>
            </x-modal>
            <!-- End Model ADD Material -->

            <!-- Model ADD Product Type -->
            <x-modal title="เพิ่มประเภทสินค้า" wire:model="showModal1" maxWidth="lg" zIndex="20"
                closeModal="closeModal">
                <form class="form " wire:submit.prevent="saveProductType" id="myForm">
                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">

                        <div class="">
                            <label for="product_type"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                ประเภทสินค้า
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-duotone fa-solid fa-boxes-stacked"></i>
                                </div>
                                <input type="text" placeholder=""
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="product_type" name="product_type" wire:model="product_type" required />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">

                        <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                            <button type="submit" class="text-white btn bg-primary">
                                {{ $edit ? ' Update' : ' Save' }}
                            </button>
                        </div>
                    </div>
                </form>
            </x-modal>
            <!-- End Model ADD Product Type -->

            <!-- Model Edit Material -->
            <x-modal title="แก้ไขข้อมูล" wire:model="showEdit" maxWidth="lg" zIndex="20" closeModal="closeModal">
                <form class="form " wire:submit.prevent="{{ $edit ? 'updateMaterial' : 'saveMaterial' }}" id="myForm">
                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                        <div class="">
                            <label for="material_name"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                ชื่อสินค้า
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-duotone fa-solid fa-boxes-stacked"></i>
                                </div>
                                <input type="text"
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_name" name="material_name" wire:model="material_name" required />
                            </div>
                        </div>

                        <div class="">
                            <label for="material_type"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                ประเภทสินค้า
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-regular fa-id-card"></i>
                                </div>
                                <select
                                    class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_type" name="material_type" wire:model="material_type" required>
                                    <option selected value="">เลือก...</option>
                                    @foreach ($productTypes as $productType)
                                    <option value="{{ $productType->id }}">{{ $productType->product_type }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                        <div class="">
                            <label for="material_unit"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                หน่วย
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-regular fa-id-card"></i>
                                </div>
                                <select
                                    class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_unit" name="material_unit" wire:model="material_unit" required>
                                    <option value="">เลือก...</option>
                                    <option value="รีม">รีม</option>
                                    <option value="แผ่น">แผ่น</option>
                                    <option value="กล่อง">กล่อง</option>
                                    <option value="แพ็ค">แพ็ค</option>
                                    <option value="อัน">อัน</option>
                                    <option value="เล่ม">เล่ม</option>
                                    <option value="แฟ้ม">แฟ้ม</option>
                                    <option value="ซอง">ซอง</option>
                                    <option value="ม้วน">ม้วน</option>
                                    <option value="แท่ง">แท่ง</option>
                                    <option value="ขวด">ขวด</option>
                                    <option value="ด้าม">ด้าม</option>
                                    <option value="ก้อน">ก้อน</option>
                                    <option value="ชิ้น">ชิ้น</option>
                                    <option value="เส้น">เส้น</option>
                                    <option value="ผิน">ผืน</option>
                                    <option value="พวง">พวง</option>
                                    <option value="หลอด">หลอด</option>
                                    <option value="เครื่อง">เครื่อง</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                        <div class="">
                            <label for="material_min"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                                สินค้าขั้นต่ำ
                            </label>
                            <div class="flex">
                                <div
                                    class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                    <i class="fa-solid fa-boxes-packing"></i>
                                </div>
                                <input type="text" placeholder=""
                                    class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                    id="material_min" name="material_min" wire:model="material_min" required />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                        <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                            <button type="submit" class="text-white btn bg-primary">
                                {{ $edit ? 'Update' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </form>
            </x-modal>
            <!-- End Model Edit Material -->

        </div>
    </div>
</div>
