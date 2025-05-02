<div>
    <div class="flex hidden w-full p-4 card md:block">
        <h4 class="mb-4 text-lg font-bold text-blue-500 card-title font-anuphan">ข้อมูลการผลิต {{  \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('j F Y') }}</h4>
        <table class="w-full h-[270px] overflow-auto text-sm text-left text-gray-500 dark:text-gray-400">
            <thead>
                <tr class="mt-0 border-b border-gray-200">
                    <th class="font-bold text-right text-gray-700 text-md font-anuphan">สินค้า</th>
                    <th class="font-bold text-right text-gray-700 text-md font-anuphan">ยอดยกมา</th>
                    <th class="font-bold text-right text-gray-700 text-md font-anuphan">การผลิต</th>
                    <th class="font-bold text-right text-gray-700 text-md font-anuphan">ยอดขาย</th>
                    <th class="font-bold text-right text-gray-700 text-md font-anuphan">ยอดคงเหลือ</th>
                    <th class="font-bold text-center text-gray-700 text-md font-anuphan">% Yeild</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productionSummaries as $item)
                @php
                $yeildItem = collect($productionSummary7Days)->firstWhere('GoodID', $item['GoodID']);
                @endphp
                <tr>
                    <td class="p-3 font-bold text-right text-gray-800 text-md font-anuphan">
                        @if ($item['GoodID'] == 2147)
                        น้ำมันปาล์มดิบ
                        @elseif ($item['GoodID'] == 2149)
                        ทะลายปาล์มเปล่า
                        @elseif ($item['GoodID'] == 2151)
                        กะลาปาล์ม (เพียว)
                        @elseif ($item['GoodID'] == 2152)
                        เมล็ดในปาล์ม
                        @else
                        Unknown
                        @endif
                    </td>
                    <td class="p-3 font-bold text-right text-gray-600 text-md font-anuphan"> {{
                        $item['StockYesterday'] == 0 ? '-' : number_format($item['StockYesterday'], 0) }}</td>
                    <td class="p-3 font-bold text-right text-green-700 text-md font-anuphan"> {{ $item['Production']
                        == 0 ? '-' : number_format($item['Production'], 0) }}</td>
                    <td class="p-3 font-bold text-right text-orange-600 text-md font-anuphan"> {{ $item['NetWei'] == 0
                        ? '-' : number_format($item['NetWei'], 0) }}</td>
                    <td class="p-3 font-bold text-right text-gray-600 text-md font-anuphan"> {{ $item['StockToday']
                        == 0 ? '-' : number_format($item['StockToday'], 0) }}</td>
                    <td class="p-3 font-bold text-right text-gray-600 text-md font-anuphan"> {{ $item['Yeild']
                        == 0 ? '-' : number_format($item['Yeild'], 2) }}
                        @if ($yeildItem['Yeild'] < $item['Yeild'])
                        <i class="fa-solid fa-caret-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-caret-down text-danger ms-2"></i>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Mobile View -->
    <div class="p-4 space-y-2 shadow-sm md:hidden card">
        <h4 class="mb-4 text-lg font-bold text-blue-500 card-title font-anuphan">ข้อมูลการผลิต วันที่ {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('j F Y') }}</h4>
        @foreach ($productionSummaries as $item)
        <div x-data="{ expanded: false }"
            class="overflow-hidden bg-white border border-gray-200 rounded-lg shadow-sm">

            <!-- Header - Clickable Area -->
            <button @click="expanded = !expanded"
                class="flex items-center justify-between w-full gap-2 px-4 py-3 text-left transition-colors font-anuphan focus:outline-none bg-gray-50 hover:bg-gray-100">

                <div class="flex items-center w-full gap-4">
                    <!-- Image -->
                    <div class="flex items-center">

                        <div class="ml-4">
                            <div class="text-sm font-bold text-blue-700">
                                @if ($item['GoodID'] == 2147)
                                น้ำมันปาล์มดิบ
                                @elseif ($item['GoodID'] == 2149)
                                ทะลายปาล์มเปล่า
                                @elseif ($item['GoodID'] == 2151)
                                กะลาปาล์ม (เพียว)
                                @elseif ($item['GoodID'] == 2152)
                                เมล็ดในปาล์ม
                                @else
                                Unknown
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

                <!-- Arrow Icon -->
                <svg x-bind:class="{ 'transform rotate-180': expanded }"
                    class="flex-shrink-0 w-5 h-5 text-gray-500 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Expandable Content -->
            <div x-show="expanded" x-collapse
                class="px-4 pt-2 pb-4 space-y-3 text-sm text-gray-800 border-t border-gray-100 font-anuphan">
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <div class="flex justify-between p-2 rounded bg-gray-50">
                        <span class="text-gray-600">ยอดยกมา</span>
                        <span class="font-bold"> {{ $item['StockYesterday'] == 0 ? '-' : number_format($item['StockYesterday'], 0) }} </span>
                    </div>
                    <div class="flex justify-between p-2 rounded bg-gray-50">
                        <span class="text-gray-600">การผลิต</span>
                        <span class="font-bold text-green-500"> {{ $item['Production'] == 0 ? '-' : number_format($item['Production'], 0) }} </span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <div class="flex justify-between p-2 rounded bg-gray-50">
                        <span class="text-gray-600">ยอดขาย</span>
                        <span class="font-bold text-orange-500"> {{ $item['NetWei'] == 0 ? '-' : number_format($item['NetWei'], 0) }} </span>
                    </div>
                    <div class="flex justify-between p-2 rounded bg-gray-50">
                        <span class="text-gray-600">ยอดคงเหลือ</span>
                        <span class="font-bold"> {{ $item['StockToday'] == 0 ? '-' : number_format($item['StockToday'], 0) }} </span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2 mt-2">
                    <div class="flex justify-between p-2 rounded bg-gray-50">
                        <span class="text-gray-600">% Yeild</span>
                        <span class="font-bold "> {{ $item['Yeild'] == 0 ? '-' : number_format($item['Yeild'], 2) }} %</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
