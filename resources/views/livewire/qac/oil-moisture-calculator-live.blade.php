<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายควบคุมคุณภาพ', 'title' => 'คำนวณ Moisture Oil'])

    <div>
        <!-- ผลลัพธ์ -->
        @if(!is_null($moistureResult) || !is_null($oilDryResult) || !is_null($oilWetResult))
        <div class="p-6 mt-6 rounded-lg shadow-sm bg-gray-50">
            <h2 class="pb-2 mb-6 text-2xl font-semibold text-gray-800 border-b">ผลลัพธ์การคำนวณ <span class="text-blue">
                    {{ $sample_name }}
                    @if(!is_null($cup_name) )
                    Cup No. {{$cup_name}}</span>
                @endif
            </h2>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <!-- %Moisture -->
                <div class="p-4 bg-white border-l-4 border-blue-500 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-700">%Moisture</h3>
                        <div class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">ความชื้น
                        </div>
                    </div>
                    <p class="mt-2 text-3xl font-bold text-blue-600">{{ number_format($moistureResult, 2) }}<span
                            class="text-xl">%</span></p>
                    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (จานเพาะเชื้อ + ตัวอย่าง -
                        หลังอบ)/ตัวอย่าง × 100</p>
                </div>

                <!-- %Oil Dry -->
                <div class="p-4 bg-white border-l-4 border-green-500 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-700">%Oil Dry</h3>
                        <div class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">น้ำมันแห้ง
                        </div>
                    </div>
                    <p class="mt-2 text-3xl font-bold text-green-600">{{ number_format($oilDryResult, 2) }}<span
                            class="text-xl">%</span></p>
                    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (ถ้วยน้ำมัน - ถ้วย)/ตัวอย่างแห้ง
                        × 100</p>
                </div>
                <!-- %Oil Wet -->
                <div class="p-4 bg-white border-l-4 border-purple-500 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-700">%Oil Wet</h3>
                        <div class="px-2 py-1 text-xs font-semibold text-purple-800 bg-purple-100 rounded-full">
                            น้ำมันเปียก</div>
                    </div>
                    <p class="mt-2 text-3xl font-bold text-purple-600">{{ number_format($oilWetResult, 2) }}<span
                            class="text-xl">%</span></p>
                    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: (100 - %Moisture) × (%Oil
                        Dry/100)</p>
                </div>

                <!-- %NOS -->
                <div class="p-4 bg-white border-l-4 border-orange-500 rounded-lg shadow-md">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-700">%NOS</h3>
                        <div class="px-2 py-1 text-xs font-semibold text-orange-800 bg-orange-100 rounded-full">ของแข็ง
                        </div>
                    </div>
                    <p class="mt-2 text-3xl font-bold text-orange-600">{{ number_format($nosResult, 2) }}<span
                            class="text-xl">%</span></p>
                    <p class="p-2 mt-2 text-xs text-gray-500 bg-gray-100 rounded">สูตร: 100 - %Moisture - %Oil Wet</p>
                </div>

            </div>

        </div>
        @endif
    </div>
    <div class="mt-2 page-header">
        <div class="page-header">
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-x-2">
                        <!-- ส่วนของ Input วันที่ -->
                        <div class="flex items-center">
                            <label for="selectedDate"
                                class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">เลือกวันที่</label>
                            <div class="md:col-span-3">
                                <input
                                    class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                                    type="date" id="selectedDate" wire:model="selectedDate" wire:change="SelectedDate">
                            </div>
                        </div>
                    </div>

                    <!-- ส่วนของปุ่มต่างๆ -->
                    <button type="button"
                        class="px-4 py-2 text-sm font-bold text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105"
                        wire:click='openModal'>
                        คำนวณ %Moisture
                    </button>
                </div>

                <!-- Table -->
                <div class='hidden overflow-auto rounded-lg lg:block'>
                    <div class="rounded-lg font-anuphan">
                        @if($calculateOils->isEmpty())
                        <div class="mt-4 text-center text-green-500 font-anuphan text-md">ไม่พบข้อมูล
                        </div>
                        @else
                        <table class="w-full border border-collapse">
                            <thead class="text-center text-white bg-success">
                                <tr class="border">
                                    <th class="p-3 border">วันที่</th>
                                    <th class="p-3 border">Sample Name</th>
                                    <th class="p-3 border">%Moisture</th>
                                    <th class="p-3 border">Cup NO</th>
                                    <th class="p-3 border">%Oil Dry</th>
                                    <th class="p-3 border">%Oil Wet</th>
                                    <th class="p-3 border">%NOS</th>
                                    <th class="p-3 text-center border">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($calculateOils as $calculateOil)
                                <tr class="text-gray-800 hover:bg-gray-100 hover:text-primary">
                                    <td class="p-2 text-center border">
                                        {{
                                        \Carbon\Carbon::parse($calculateOil->created_at)->locale('th')->translatedFormat('d/m/y  h:i')
                                        }}
                                    </td>
                                    <td class="p-2 text-center border">
                                        {{ $calculateOil->sample_name }}
                                    </td>

                                    <td class="p-2 pl-4 text-center border ">%
                                        {{ number_format($calculateOil->moisture, 2) }}
                                    </td>
                                    <td class="p-2 text-center border">
                                        {{ $calculateOil->cup_name }}
                                    </td>
                                    <td class="p-2 pl-4 text-center border ">%
                                        {{ number_format($calculateOil->oil_dry, 2) }}
                                    </td>
                                    <td class="p-2 pl-4 text-center border ">%
                                        {{ number_format($calculateOil->oil_wet, 2) }}
                                    </td>
                                    <td class="p-2 pl-4 text-center border ">%
                                        {{ number_format($calculateOil->nos, 2) }}
                                    </td>



                                    <td class="p-2 text-center border">
                                        <button type="button"
                                            class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105"
                                            wire:click='addOil({{ $calculateOil->id  }})'>
                                            คำนวณ %Oil
                                        </button>
                                        <button type="button"
                                            class="px-4 py-2 ml-2 text-sm text-gray-500 transition bg-yellow-400 rounded-lg hover:bg-yellow-600 hover:shadow-lg hover:scale-105"
                                            wire:click='confirmEdit({{ $calculateOil->id  }})'>
                                            แก้ไข %Moisture
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>


                    </div>

                </div>
                <!-- End Table -->
                <!-- Mobile View (Grid Cards) -->
                <div class="mt-6 space-y-4 sm:hidden">

                    @forelse ($calculateOils as $calculateOil)
                    <div x-data="{ expanded: false }"
                        class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">

                        <!-- Header - Clickable Area -->
                        <button @click="expanded = !expanded"
                            class="flex items-center justify-between w-full gap-2 px-4 py-3 text-left transition-colors  font-anuphan focus:outline-none
                            {{ !is_null($calculateOil->oil_dry) ? 'bg-green-200 hover:bg-green-300 text-white' : 'bg-red-50 hover:bg-red-200 text-green-800' }}">

                            <div class="flex items-center w-full gap-4">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-xs text-blue-700">
                                            เวลา
                                        </div>
                                        <div class="text-sm font-bold text-gray-500">
                                             {{
                                        \Carbon\Carbon::parse($calculateOil->created_at)->locale('th')->translatedFormat('h:i')
                                        }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-xs text-blue-700">
                                            Sample Name
                                        </div>
                                        <div class="text-sm font-bold text-gray-500">{{
                                            $calculateOil->sample_name }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-end">
                                    <div class="ml-4">
                                        <div class="text-xs font-medium text-blue-700">
                                            %Moisture
                                        </div>
                                        <div class="text-sm font-bold text-gray-500">{{
                                            $calculateOil->moisture }}
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <!-- Arrow Icon -->
                            <svg x-bind:class="{ 'transform rotate-180': expanded }"
                                class="flex-shrink-0 w-5 h-5 text-gray-500 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Expandable Content -->
                        <div x-show="expanded" x-collapse
                            class="px-4 pt-2 pb-4 space-y-3 text-sm text-gray-800 border-t border-gray-100 font-anuphan">

                            <div class="flex items-center justify-between">
                                <div class="ml-4">
                                    <div class="text-xs text-blue-700">
                                        Cup No.
                                    </div>
                                    <div class="text-sm font-bold text-center text-gray-500">{{
                                        $calculateOil->cup_name }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-xs text-blue-700">
                                        %Oil Dry
                                    </div>
                                    <div class="text-sm font-bold text-center text-gray-500">{{
                                        $calculateOil->oil_dry }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-xs text-blue-700">
                                        %Oil Wet
                                    </div>
                                    <div class="text-sm font-bold text-center text-gray-500">{{
                                        $calculateOil->oil_wet }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-xs text-blue-700">
                                        %NOS
                                    </div>
                                    <div class="text-sm font-bold text-center text-gray-500">{{
                                        $calculateOil->nos }}
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="px-10 mt-3 space-y-2">
                                <div class="flex justify-between">
                                    <button type="button"
                                        class="px-4 py-2 text-sm text-white transition rounded-lg bg-primary hover:bg-blue-500 hover:shadow-lg hover:scale-105"
                                        wire:click='addOil({{ $calculateOil->id  }})'>
                                        คำนวณ %Oil
                                    </button>
                                    <button type="button"
                                        class="px-4 py-2 ml-2 text-sm text-gray-500 transition bg-yellow-400 rounded-lg hover:bg-yellow-600 hover:shadow-lg hover:scale-105"
                                        wire:click='confirmEdit({{ $calculateOil->id  }})'>
                                        แก้ไข %Moisture
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-4 text-sm text-center text-gray-500 rounded-lg bg-gray-50">
                        ไม่พบข้อมูลคำขอลางาน
                    </div>
                    @endforelse
                </div>
                <div class="flex mt-4">
                    {{ $calculateOils->links('vendor.livewire.custom-pagination') ?? '' }}
                </div>
                @endif
            </div>

        </div>

        <!-- Model ADD  -->
        <x-modal title="เครื่องคำนวณ %Moisture และ %Oil" wire:model="showModal" maxWidth="lg" zIndex="20"
            closeModal="closeModal">

            <form wire:submit.prevent="{{ $edit ? 'updateCalMoi' : 'saveCalMoi' }}" id="formAddCalMoi">
                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-1 font-anuphan">
                    <h2 class="text-lg font-semibold text-gray-700">คำนวณ %Moisture</h2>
                    <div>
                        <label for="sample_name" class="block text-sm font-medium text-gray-700">ชื่อตัวอย่าง</label>
                        <input type="text" id="sample_name" wire:model="sample_name"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="petriDishWeight" class="block text-sm font-medium text-gray-700">น้ำหนักจานเพาะเชื้อ
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="petriDishWeight" wire:model="petriDishWeight"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="sampleWeight" class="block text-sm font-medium text-gray-700">น้ำหนักตัวอย่าง
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="sampleWeight" wire:model="sampleWeight"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="weightAfterDrying" class="block text-sm font-medium text-gray-700">น้ำหนักหลังอบ
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="weightAfterDrying" wire:model="weightAfterDrying"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary" href="#">
                        {{ $edit ? ' Update' : ' Save' }}
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->

        <!-- Model ADD  -->
        <x-modal title="เครื่องคำนวณ %Moisture และ %Oil" wire:model="showModalOil" maxWidth="lg" zIndex="20"
            closeModal="closeModal">

            <form wire:submit.prevent="{{ $edit ? 'updateCalOil' : 'saveCalOil' }}" id="formAddCalOil">
                <div class="grid grid-cols-1 gap-4 m-4 mb-4 md:grid-cols-1 font-anuphan">
                    <h2 class="text-lg font-semibold text-gray-700">คำนวณ %Oil Dry</h2>
                    <h2 class="font-semibold text-gray-700 text-md">Sample Name = {{$sample_name}} , %Moisture =
                        {{$moisture}}</h2>
                    <div>
                        <label for="cup_name" class="block text-sm font-medium text-gray-700">Cup NO.</label>
                        <input type="text" id="cup_name" wire:model="cup_name"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="cupOilWeight" class="block text-sm font-medium text-gray-700">น้ำหนักถ้วย + น้ำมัน
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="cupOilWeight" wire:model="cupOilWeight"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="cupWeight" class="block text-sm font-medium text-gray-700">น้ำหนักถ้วยเปล่า
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="cupWeight" wire:model="cupWeight"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="driedSampleWeight"
                            class="block text-sm font-medium text-gray-700">น้ำหนักตัวอย่างแห้ง
                            (กรัม)</label>
                        <input type="number" step="0.0001" id="driedSampleWeight" wire:model="driedSampleWeight"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <!-- ปุ่ม submit -->
                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary" href="#">
                        {{ $edit ? ' Update' : ' Save' }}
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->

    </div>


</div>
