<div>
    @include('layouts.root/page-title', [
    'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
    'title' => 'รายการเบิกวัสดุอุปกรณ์',
    ])

    <div class="page-header">
        <div class="p-5 bg-white rounded-lg shadow-lg">
            <!-- Start Create Modal -->
            <div class="flex justify-center p-2 bg-white md:justify-end">

                <div class="flex flex-col items-center w-full max-w-4xl gap-2 md:flex-row md:justify-end">
                    <!-- วันที่เริ่มต้น -->
                    <div class="flex flex-col items-center w-full gap-2 md:flex-row md:w-auto font-anuphan">
                        <label for="startDate" class="w-full font-semibold text-gray-600 md:w-auto">เลือกวันที่</label>
                        <input type="date" id="startDate" wire:model="startDate" wire:change="filterByDate"
                            class="w-full p-2 border rounded-md shadow-sm focus:ring focus:ring-blue-300 md:w-auto">
                    </div>
                </div>

                <!-- ปุ่มเพิ่มสินค้า -->
                <div class="flex items-center justify-end gap-2 lg:gap-5">
                    <h4 class="text-xl font-semibold"></h4>
                    <button type="button"
                        class="w-full px-6 py-2.5 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md hover:bg-blue-600 md:w-auto"
                        wire:click=openModal @click="show = true">
                        CREATE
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
                                <th class="p-3"> วันที่</th>
                                <th class="p-3 border"> ชื่อสินค้า</th>
                                <th class="p-3 border"> จำนวน</th>
                                <th class="p-3 border"> หน่วย</th>
                                <th class="p-3 border"> ผู้ดำเนินการ</th>
                                <th class="p-3 border"> ฝ่าย / แผนก</th>
                                <th class="p-3 border"> รายละเอียด</th>
                                <th class="p-3 border"> Action </th>
                            </tr>
                        </thead>
                        @foreach ($stocks as $stock)
                        <tbody class="text-gray-700 font-anuphan">
                            <tr
                                class="border transition duration-200 @if ($stock->status == 1) hover:bg-green-100 @else hover:bg-red-100 @endif">
                                <td class="p-2 text-center border">
                                    {{
                                    \Carbon\Carbon::parse($stock->created_at)->locale('th')->translatedFormat('d/m/Y')
                                    }}
                                </td>
                                <td class="p-2 border">{{ $stock->stock->material_name ?? 'ไม่พบข้อมูล' }}</td>
                                <td class="p-2 border text-end">
                                    @if ($stock->status == 1)
                                    <span class="text-green-500">+ </span>
                                    <span class="font-semibold text-green-500">{{ $stock->stock_volume }} </span>
                                    <span class="text-green-500 fa-solid fa-caret-up"></span>
                                    @elseif ($stock->status == 2)
                                    <span class="text-red-500">- </span>
                                    <span class="font-semibold text-red-500">{{ $stock->stock_volume }} </span>
                                    <span class="text-red-500 fa-solid fa-caret-down"></span>
                                    @endif
                                </td>
                                <td class="p-2 text-center border">
                                    {{ $stock->stock->material_unit ?? 'ไม่พบข้อมูล' }}</td>
                                <td class="p-2 border">{{ $stock->employee->EmpName ?? 'ไม่พบข้อมูล' }}</td>
                                <td class="p-2 border">{{ $stock->department->DeptName ?? 'ไม่พบข้อมูล' }} </td>
                                <td class="p-2 border">{{ $stock->detail }}</td>

                                <td class="px-6 py-3 text-sm text-center whitespace-nowrap">
                                    <a href="javascript:void(0)" wire:click="editStockCard({{ $stock->id }})">
                                        <i class="me-4 fa-regular fa-pen-to-square text-warning hover:text-yellow-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    @can('delete user')
                                    <a href="javascript:void(0)" wire:click='confirmDelete({{ $stock->id }})'>
                                        <i class="fa-regular fa-trash-can text-danger hover:text-red-700 hover:scale-110"
                                            style="font-size: 16px; vertical-align: middle;"></i>
                                    </a>
                                    @endcan
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $stocks->links('vendor.livewire.custom-pagination') ?? '' }}
                    </div>
                </div>
            </div>
            <!-- End Table -->

        </div>

        <!-- Model ADD Meterial -->
        <x-modal title="กรอกข้อมูล" wire:model="showModal" maxWidth="2xl" zIndex="20" closeModal="closeModal">
            <form class="form " wire:submit.prevent="saveStockCard" id="myForm">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="created_at"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            วันที่
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="date" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="created_at" name="created_at" wire:model="created_at" required />
                        </div>
                    </div>

                    <div class="">
                        <label for="stock_name"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ชื่อสินค้า
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-file-signature"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="stock_name" name="stock_name" wire:model="stock_name" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($materials as $material)
                                <option value="{{ $material->id }}">{{ $material->material_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>


                <div class="grid grid-cols-1 gap-4 m-4 md:grid-cols-2 font-anuphan">

                    <div class="">
                        <label for="stock_volume"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            จำนวน
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-boxes-packing"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="stock_volume" name="stock_volume" wire:model="stock_volume" required />
                        </div>
                    </div>

                    <div class="">
                        <label for="user_id"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ผู้ดำเนินการ
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="user_id" name="user_id" wire:model="user_id" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="department_id" wire:model="department_id">

                    <div class="">
                        <label for="status"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            สถานะ
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-list-ol"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="status" name="status" wire:model="status" required>
                                <option selected value="">เลือก...</option>
                                <option class="text-green-600" value="1">รับเข้า </option>
                                <option class="text-red-600" value="2">เบิกออก </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 p-4 mb-0 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="detail" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            รายละเอียด
                        </label>
                        <textarea wire:model="detail" id="detail" rows="3"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @error('detail') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-1 font-anuphan">

                    <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">

                        <button type="submit" class="text-white btn bg-primary" wire:click="saveStockCard">
                            {{ 'SAVE' }}
                        </button>
                    </div>

                </div>
            </form>
        </x-modal>
        <!-- End Model ADD stock_card -->


        <!-- Start Model EDIT stock_card -->

        <x-modal title="แก้ไขข้อมูล" wire:model="showEdit" maxWidth="2xl" zIndex="20" closeModal="closeModal">
            <form class="form " wire:submit.prevent="{{ $edit ? 'updateStockCard' : 'saveStockCard' }}" id="myForm">
                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="created_at"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            วันที่
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="date" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="created_at" name="created_at" wire:model="created_at" required />
                        </div>
                    </div>

                    <div class="">
                        <label for="stock_name"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ชื่อสินค้า
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-file-signature"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="stock_name" name="stock_name" wire:model="stock_name" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($materials as $material)
                                <option value="{{ $material->id }}">{{ $material->material_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>


                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-2 font-anuphan">

                    <div class="">
                        <label for="stock_volume"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            จำนวน
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-boxes-packing"></i>
                            </div>
                            <input type="text" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="stock_volume" name="stock_volume" wire:model="stock_volume" required />
                        </div>
                    </div>

                    <div class="">
                        <label for="user_id"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            ผู้ดำเนินการ
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="user_id" name="user_id" wire:model="user_id" required>
                                <option selected value="">เลือก...</option>
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->EmpID }}">
                                    {{ $employee->EmpName }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="">
                        <label for="status"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white font-prompt">
                            สถานะ
                        </label>

                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-list-ol"></i>
                            </div>
                            <select type="text"
                                class="font-semibold text-blue-900 form-select rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="status" name="status" wire:model="status" required>
                                <option selected value="">เลือก...</option>
                                <option class="text-green-600" value="1">รับเข้า </option>
                                <option class="text-red-600" value="2">เบิกออก </option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="grid grid-cols-1 gap-4 p-4 mb-0 md:grid-cols-1 font-anuphan">
                    <div class="">
                        <label for="detail" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            รายละเอียด
                        </label>
                        <textarea wire:model="detail" id="detail" rows="3"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @error('detail') <span class="text-sm text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 m-4 mb-3 md:grid-cols-1 font-anuphan">
                    <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                        <button type="submit" class="text-white btn bg-primary">
                            {{ $edit ? 'UPDATE' : 'SAVE' }}
                        </button>
                    </div>
                </div>
            </form>
        </x-modal>

        <!-- End Model EDIT stock_card -->

    </div>
</div>
