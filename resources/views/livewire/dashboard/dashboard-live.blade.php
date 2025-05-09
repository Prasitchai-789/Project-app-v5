<div>
    <div class="px-4 mx-auto">
        <!-- Header Section -->
        <div class="flex items-center justify-between p-6 mb-6 bg-white shadow-lg rounded-xl">
            <div>
                <h2 class="text-2xl font-bold text-blue-600 font-anuphan">รายงานบัญชีการเงิน</h2>
                <p class="mt-1 text-sm text-gray-500 font-anuphan">ข้อมูล: {{
                    \Carbon\Carbon::parse($startDate)->locale('th')->format('j F ') }} -
                    {{ \Carbon\Carbon::parse($endDate)->locale('th')->format('j F Y ') }} </p>
            </div>
            <div class="flex items-center space-x-3">
                <label for="startDate"
                    class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">เลือกวันที่</label>
                <div class="md:col-span-3">
                    <input
                        class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                        type="date" id="startDate" wire:model="startDate" wire:change="setDate">
                </div>
                <label for="endDate"
                    class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">ถึง</label>
                <div class="md:col-span-3">
                    <input
                        class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                        type="date" id="endDate" wire:model="endDate" wire:change="setDate">
                </div>
                <button
                    class="flex items-center px-4 py-2 text-white transition bg-blue-500 rounded-lg hover:bg-blue-600"
                    wire:click='setDate'>
                    <i class="mr-2 fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 px-4 pt-0 pb-2 md:grid-cols-2 lg:grid-cols-3">
        <div class="p-4 bg-white border-l-4 border-blue-500 rounded-lg shadow-md">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700 font-anuphan">รายได้รวมเดือนนี้</h3>
                <div class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full"></div>
            </div>
            <div id="sparklineChart"></div>
            <div class="flex items-center">
                <i class="mt-1 text-3xl text-blue-600 fa-solid fa-sack-dollar"></i>
                <div class="pl-6">
                    <p class="mt-2 text-3xl font-bold text-blue-600">฿ {{ number_format($totalRevenue/1000000, 3)
                        }}<span class="text-xl"> MB.</span></p>
                </div>
            </div>
        </div>
        <div class="p-4 bg-white border-l-4 border-red-500 rounded-lg shadow-md">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700 font-anuphan">ค่าใช้จ่าย</h3>
                <div class="px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full"></div>
            </div>
            <div id="expensesLineChart"></div>
            <div class="flex items-center">
                <i class="mt-1 text-3xl text-red-600 fa-solid fa-coins"></i>
                <div class="pl-6">
                    <p class="mt-2 text-3xl font-bold text-red-600">฿ {{ number_format($totalCost/1000000, 3) }}<span
                            class="text-xl"> MB.</span></p>
                </div>
            </div>
        </div>
        <!-- Executive Summary -->
        {{--
        <x-card.card-border-l title="รายได้รวมเดือนนี้" value="฿  {{ number_format($totalRevenue/1000000, 3) }}"
            icon="fa-solid fa-sack-dollar" unit=" MB." color="blue" detail="" /> --}}
        {{--
        <x-card.card-border-l title="ค่าใช้จ่าย" value="฿  {{ number_format($totalCost/1000000, 3) }}"
            icon="fa-solid fa-coins" unit=" MB." color="red" detail="" borderColor="border-red-500" /> --}}
        <x-card.card-border-l title="กำไรสุทธิ" value="฿  {{ number_format($netProfit/1000000, 3) }}"
            icon="fa-solid fa-chart-line" unit=" MB." color="{{ $netProfit > 0 ? 'green' : 'red' }}" detail=""
            borderColor="border-green-500" />

        <!-- Production Summary -->
        <x-card.card-body-sc title="รับซื้อผลปาล์ม" value="฿ {{number_format($PriceFFB,3)}}"
            icon="fa-solid fa-truck-droplet" unit=" MB." textColor="orange" titleLeft="ผลปาล์ม"
            valueLeft="{{number_format($totalPalmIn/1000,2)}} Ton." titleRight="ราคาเฉลี่ย"
            valueRight="฿ {{ number_format($avgPricePerTonFFB,2) }} " />
        {{-- <div class="grid grid-cols-1 gap-4 md:grid-cols-1 lg:grid-cols-1">
            <!-- Capacity -->
            <x-dashboard.card title="ปริมาณปาล์มเข้าผลิต" value="{{ number_format($production, 0) }}"
                icon="fa-solid fa-industry" />

            <!-- Cash Flow -->
            <x-dashboard.card title="ต้นทุน" value="฿ {{ number_format($costCPO, 2) }}"
                icon="fa-solid fa-cash-register" />
        </div> --}}
    </div>
    {{-- <div class="mx-4 overflow-hidden bg-white shadow-lg rounded-xl">
        <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 font-anuphan">
            <h2 class="text-xl font-bold text-white">รายงานการผลิตและยอดขาย</h2>
            <p class="text-sm text-blue-100">ข้อมูลประจำเดือน {{ \Carbon\Carbon::now()->format('F Y') }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 font-anuphan">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            ประเภท</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                            การผลิต</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                            Yield</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                            ปริมาณขาย</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                            ยอดขาย</th>
                        <th scope="col"
                            class="px-6 py-3 text-xs font-medium tracking-wider text-center text-gray-500 uppercase">
                            ราคาเฉลี่ย</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 font-anuphan">
                    <!-- CPO Row -->
                    <tr class="transition hover:bg-blue-50 ">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full">
                                    <i class="text-blue-600 fas fa-oil-can"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">น้ำมันปาล์ม (CPO)</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($cpoOutput/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                            <span
                                class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                {{ number_format($cpoYield, 2) }} %
                            </span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($cpoWeiSale/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center text-blue-600 whitespace-nowrap">
                            ฿ {{ number_format($cpoPriceSale/1000000, 3) }} <span
                                class="text-sm font-semibold text-gray-500">ล้าน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            ฿ {{ number_format($cpoPriceSale/$cpoWeiSale, 2) }} <span
                                class="text-sm font-semibold text-gray-500">/กก.</span>
                        </td>
                    </tr>
                    <!-- PKN Row -->
                    <tr class="transition hover:bg-blue-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full">
                                    <i class="text-blue-600 fas fa-oil-can"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">เมล็ดในปาล์ม (PKN)</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($pknOutput/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                            <span
                                class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                {{ number_format($pknYield, 2) }} %
                            </span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($pknWeiSale/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center text-blue-600 whitespace-nowrap">
                            ฿ {{ number_format($pknPriceSale/1000000, 3) }} <span
                                class="text-sm font-semibold text-gray-500">ล้าน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            ฿ {{ number_format($pknPriceSale/$pknWeiSale, 2) }} <span
                                class="text-sm font-semibold text-gray-500">/กก.</span>
                        </td>
                    </tr>

                    <!-- Shell Row -->
                    <tr class="transition hover:bg-indigo-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full">
                                    <i class="text-indigo-600 fas fa-oil-can"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">กะลาปาล์ม (Shell)</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($shellOutput/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                            <span
                                class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                {{ number_format($shellYield, 2) }} %
                            </span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($shellWeiSale/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center text-blue-600 whitespace-nowrap">
                            ฿ {{ number_format($shellPriceSale/1000000, 3) }} <span
                                class="text-sm font-semibold text-gray-500">ล้าน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            ฿ {{ number_format($shellPriceSale/$shellWeiSale, 2) }} <span
                                class="text-sm font-semibold text-gray-500">/กก.</span>
                        </td>
                    </tr>

                    <!-- EFB Row -->
                    <tr class="transition hover:bg-yellow-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div
                                    class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-yellow-100 rounded-full">
                                    <i class="text-yellow-600 fas fa-oil-can"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">ทะลายปาล์ม (EFB)</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($efbOutput/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-center whitespace-nowrap">
                            <span
                                class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                {{ number_format($efbYield, 2) }} %
                            </span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            {{ number_format($efbWeiSale/1000, 0) }} <span
                                class="text-sm font-semibold text-gray-500">ตัน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center text-blue-600 whitespace-nowrap">
                            ฿ {{ number_format($efbPriceSale/1000000, 3) }} <span
                                class="text-sm font-semibold text-gray-500">ล้าน</span>
                        </td>
                        <td class="px-6 py-4 text-lg font-bold text-center whitespace-nowrap">
                            ฿ {{ number_format($efbPriceSale/$efbWeiSale, 2) }} <span
                                class="text-sm font-semibold text-gray-500">/กก.</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3 text-xs text-right text-gray-500 bg-gray-50">
            อัปเดตล่าสุด: {{ \Carbon\Carbon::now()->format('j F Y H:i') }}
        </div>
    </div> --}}


    <script>
        document.addEventListener('DOMContentLoaded', function () {
        var options = {
            chart: {
                type: 'area',
                height: 80,
                sparkline: {
                    enabled: true
                }
            },
            series: [{
                data: @json($revenueDataChart)
            }],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            colors: ['#556ee6'],
            tooltip: {
                enabled: false
            }
        };

        var chart = new ApexCharts(document.querySelector("#sparklineChart"), options);
        chart.render();
    });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
    var options = {
        chart: {
            type: 'area',
            height: 80,
            sparkline: {
                enabled: true
            }
        },
        series: [{
            data: @json($ExpensesDataChart)
        }],
        stroke: {
            curve: 'smooth',
            width: 3
        },
        colors: ['#f46a6a'],
        tooltip: {
            enabled: false
        }
    };

    var chart = new ApexCharts(document.querySelector("#expensesLineChart"), options);
    chart.render();
});
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
        var options = {
            chart: {
                type: 'bar',
                height: 80,
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '80%',
            endingShape: 'rounded',
        },
    },
            series: [{
                data: @json($ExpensesDataChart)
            }],
            stroke: {
                curve: 'smooth',
                width: 0
            },
            colors: ['#00b894'],
            tooltip: {
                enabled: false
            }
        };

        var chart = new ApexCharts(document.querySelector("#sparkBarChart"), options);
        chart.render();
    });
    </script>
</div>
