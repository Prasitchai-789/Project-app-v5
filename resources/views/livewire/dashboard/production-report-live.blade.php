<div>
    <div class="flex w-full p-4 card">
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
</div>
