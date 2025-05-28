<div>
    @include('layouts.root/page-title', [
    'subtitle' => 'ฝ่ายทรัพยากรบุคคล',
    'title' => 'รายงานวัสดุอุปกรณ์สำนักงาน',
    ])

    <div class="page-header">
        <div class="p-6 bg-white rounded-lg shadow-lg">
            <div class="flex justify-center p-2 bg-white md:justify-end">
                <div class="flex flex-col items-center w-full max-w-4xl gap-2 md:flex-row md:justify-end">
                    <!-- วันที่เริ่มต้น -->
                    <div class="flex flex-col items-center w-full gap-2 md:flex-row md:w-auto font-anuphan">
                        <label for="startDate"  class="w-full font-semibold text-gray-600 md:w-auto">วันที่เริ่มต้น</label>
                        <input type="date" id="startDate" wire:model="startDate"
                            class="w-full p-2 border rounded-md shadow-sm focus:ring focus:ring-blue-300 md:w-auto">
                    </div>

                    <!-- วันที่สิ้นสุด -->
                    <div class="flex flex-col items-center w-full gap-2 md:flex-row md:w-auto font-anuphan">
                        <label for="endDate" class="w-full font-semibold text-gray-600 md:w-auto">วันที่สิ้นสุด</label>
                        <input type="date" id="endDate" wire:model="endDate"
                            class="w-full p-2 border rounded-md shadow-sm focus:ring focus:ring-blue-300 md:w-auto">
                    </div>

                    <!-- ปุ่มกรอง -->
                    <div class="flex items-center justify-end gap-2 lg:gap-5">
                        <button wire:click="filterByDate"
                            class="w-full px-6 py-2 font-semibold text-white transition duration-200 ease-in-out bg-blue-500 rounded-lg shadow-md font-anuphan hover:bg-blue-600 md:w-auto">
                            กรอง
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="">
                <div class="overflow-x-auto rounded-lg shadow-lg">
                    <table class="w-full bg-white border-collapse">
                        <thead class="font-bold text-center text-white uppercase bg-blue-500">
                            <tr class="border">
                                <th class="p-3 border">ลำดับ</th>
                                <th class="p-3 border">รายการวัสดุ-อุปกรณ์สำนักงาน</th>
                                <th class="p-3 border">ปี</th>
                                <th class="p-3 border">รับเข้า</th>
                                {{-- <th class="p-3 border">เบิกออก</th> --}}
                                <th class="p-3 border">รวมทั้งสิ้น</th>
                                @foreach ($departments as $code => $name)
                                <th class="p-3 text-white bg-red-500 border">{{ $name }}</th>
                                @endforeach
                                <th class="p-3 text-white bg-red-500 border">รวม</th>
                                <th class="p-3 border">คงเหลือ</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @php
                            // แปลง $sumStocks ให้เข้าถึงง่ายโดยใช้ stock_name เป็น key
                            $sumStockData = collect($sumStocks)->keyBy('stock_name');
                            @endphp

                            @foreach ($stocks->sortBy('stock.material_name') as $stock)
                            <tr class="transition duration-200 border hover:bg-gray-100">
                                <td class="p-2 text-center border bg-blue-50">
                                    {{ $stocks->firstItem() + $loop->index }}</td>
                                <td class="p-2 border bg-blue-50">
                                    {{ $stock->stock->material_name ?? 'ไม่พบข้อมูล' }}</td>
                                <td class="p-2 text-center border bg-blue-50">
                                    {{ \Carbon\Carbon::parse($startDate)->year }}</td>
                                <td class="p-2 border bg-blue-50">
                                    {{ number_format($stock->report_in, 0, '.', ',') }}</td>

                                {{-- ดึงค่าผลรวมตาม stock_name จาก $sumStockData --}}
                                <td class="p-2 font-bold bg-blue-200 border">
                                    {{ number_format($sumStockData[$stock->stock_name]->total_volume ?? 0, 0, '.', ',')
                                    }}
                                </td>

                                @foreach ($departments as $code => $name)
                                <td class="p-2 text-center text-red-600 border bg-red-50">
                                    {{ $stock->$name == 0 ? '-' : $stock->$name }}
                                </td>
                                @endforeach

                                {{-- แสดงผลรวม total_stock ตาม stock_name --}}
                                <td class="p-2 font-bold text-center text-red-600 bg-red-200 border">
                                    {{ number_format($stock->total_stock ?? 0, 0, '.', ',') }}
                                </td>

                                <td class="p-2 font-bold bg-blue-200 border">
                                    {{ number_format($stock->stock->material_balance, 0, '.', ',') }}
                                    {{ $stock->stock->material_unit }}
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
    </div>
</div>
