<div>
    <div class="mx-auto ">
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
                        type="date" id="startDate" wire:model="startDate">
                </div>
                <label for="endDate"
                    class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">ถึง</label>
                <div class="md:col-span-3">
                    <input
                        class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                        type="date" id="endDate" wire:model="endDate">
                </div>
                <button
                    class="flex items-center px-4 py-2 text-white transition bg-blue-500 rounded-lg hover:bg-blue-600 font-anuphan"
                    wire:click='setDate'>
                    <i class="mr-2 fa-solid fa-magnifying-glass "></i> ค้นหา
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 font-anuphan">
        <!-- รายรับ -->
        <div class="p-6 bg-white rounded-lg shadow font-anuphan">
            <h3 class="mb-4 text-lg font-bold">รายรับ</h3>
            @include('gl._account_table', [
            'data' => $reportData['revenue']['data'],
            'totalDr' => $reportData['revenue']['total_dr'],
            'totalCr' => $reportData['revenue']['total_cr']
            ])

            <h3 class="mt-6 mb-4 text-lg font-bold font-anuphan">รายจ่าย</h3>
            <table class="min-w-full font-anuphan">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left">บัญชี</th>
                        <th class="px-4 py-2 text-right">เดบิต</th>
                        <th class="px-4 py-2 text-right">เครดิต</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-2 border-b">ซื้อผลปาล์มทะลาย</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['purchase']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['purchase']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">เงินเดือน - ค่าล่วงเวลา</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['salary']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['salary']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าใช้จ่ายส่วน โรงงาน</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumFactoryDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumFactoryCr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าใช้จ่ายส่วน สำนักงาน</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumOfficeDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumOfficeCr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">สวัสดิการ</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['benefits']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['benefits']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าบริจากการกุศล</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['CSR']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['CSR']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าใช้จ่ายในการเดินทาง</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['Travel']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['Travel']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าประกันภัย</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['insurance']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['insurance']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าซ่อมแซมบำรุงรักษาและค่าภาษี - รถยนต์</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['car']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['car']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าบริการ ดอกเบี้ย</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumInterestDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['sumInterestCr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่าขนส่งสินค้า</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['transport']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['transport']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">งานระหว่างก่อสร้าง</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['project']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['project']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-2 border-b">ค่านายหน้า</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['other']['total_dr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['other']['total_cr'], 2) }}
                        </td>
                    </tr>
                    <!-- แสดงผลรวมทั้งหมด -->
                    <tr class="font-bold bg-gray-50">
                        <td class="px-4 py-2">รวมทั้งหมด</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['totalExpensesDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($reportData['totalExpensesCr'], 2) }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- รายจ่าย -->
        <div class="p-6 bg-white rounded-lg shadow">
            <h3 class="mb-4 text-lg font-bold">รายจ่าย</h3>

            <!-- ซื้อทะลายปาล์ม -->
            <h4 class="mt-4 font-semibold">ซื้อผลปาล์มทะลาย</h4>
            @include('gl._account_table', [
            'data' => $reportData['purchase']['data'],
            'totalDr' => $reportData['purchase']['total_dr'],
            'totalCr' => $reportData['purchase']['total_cr']
            ])

            <!-- เงินเดือน -->
            <h4 class="mt-4 font-semibold">เงินเดือน</h4>
            @include('gl._account_table', [
            'data' => $reportData['salary']['data'],
            'totalDr' => $reportData['salary']['total_dr'],
            'totalCr' => $reportData['salary']['total_cr']
            ])



            <h4 class="mt-4 font-semibold">ค่าใช้จ่ายส่วน โรงงาน</h4>
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left">บัญชี</th>
                        <th class="px-4 py-2 text-right">เดบิต</th>
                        <th class="px-4 py-2 text-right">เครดิต</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['factorySpare']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['factoryMA']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['factoryElectricity']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['factoryFuel']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['factoryLPG']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    <!-- แสดงผลรวมทั้งหมด -->
                    <tr class="font-bold bg-gray-50">
                        <td class="px-4 py-2">รวมทั้งหมด</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumFactoryDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumFactoryCr'], 2) }}
                        </td>
                    </tr>

                </tbody>
            </table>




            <h4 class="mt-4 font-semibold">ค่าใช้จ่ายส่วน สำนักงาน</h4>
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left">บัญชี</th>
                        <th class="px-4 py-2 text-right">เดบิต</th>
                        <th class="px-4 py-2 text-right">เครดิต</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['office']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['officeMA']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['officeElectricity']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['officePhone']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['officeEntertainment']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    <!-- แสดงผลรวมทั้งหมด -->
                    <tr class="font-bold bg-gray-50">
                        <td class="px-4 py-2">รวมทั้งหมด</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumOfficeDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumOfficeCr'], 2) }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <!-- สวัสดิการ -->
            <h4 class="mt-4 font-semibold">สวัสดิการ</h4>
            @include('gl._account_table', [
            'data' => $reportData['benefits']['data'],
            'totalDr' => $reportData['benefits']['total_dr'],
            'totalCr' => $reportData['benefits']['total_cr']
            ])



            <h4 class="mt-4 font-semibold">ค่าบริจากการกุศล</h4>
            @include('gl._account_table', [
            'data' => $reportData['CSR']['data'],
            'totalDr' => $reportData['CSR']['total_dr'],
            'totalCr' => $reportData['CSR']['total_cr']
            ])


            <h4 class="mt-4 font-semibold">ค่าใช้จ่ายในการเดินทาง</h4>
            @include('gl._account_table', [
            'data' => $reportData['Travel']['data'],
            'totalDr' => $reportData['Travel']['total_dr'],
            'totalCr' => $reportData['Travel']['total_cr']
            ])


            <h4 class="mt-4 font-semibold">ค่าประกันภัย</h4>
            @include('gl._account_table', [
            'data' => $reportData['insurance']['data'],
            'totalDr' => $reportData['insurance']['total_dr'],
            'totalCr' => $reportData['insurance']['total_cr']
            ])
            <h4 class="mt-4 font-semibold">ค่าซ่อมแซมบำรุงรักษาและค่าภาษี - รถยนต์</h4>
            @include('gl._account_table', [
            'data' => $reportData['car']['data'],
            'totalDr' => $reportData['car']['total_dr'],
            'totalCr' => $reportData['car']['total_cr']
            ])


            <h4 class="mt-4 font-semibold">ค่าบริการ ดอกเบี้ย</h4>
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left">บัญชี</th>
                        <th class="px-4 py-2 text-right">เดบิต</th>
                        <th class="px-4 py-2 text-right">เครดิต</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['interest']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['charge']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    <!-- แสดงผลรวมทั้งหมด -->
                    <tr class="font-bold bg-gray-50">
                        <td class="px-4 py-2">รวมทั้งหมด</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumInterestDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumInterestCr'], 2) }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <h4 class="mt-4 font-semibold">ค่าใช้จ่าย อื่นๆ</h4>
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 text-left">บัญชี</th>
                        <th class="px-4 py-2 text-right">เดบิต</th>
                        <th class="px-4 py-2 text-right">เครดิต</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['transport']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['project']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    @foreach($reportData['other']['data'] as $accID => $item)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}
                        </td>
                        <td class="px-4 py-2 text-right border-b">
                            {{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}
                        </td>
                    </tr>
                    @endforeach
                    <!-- แสดงผลรวมทั้งหมด -->
                    <tr class="font-bold bg-gray-50">
                        <td class="px-4 py-2">รวมทั้งหมด</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumOtherDr'], 2) }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format($reportData['sumOtherCr'], 2) }}
                        </td>
                    </tr>

                </tbody>
            </table>

            <!-- รวมเงินเดือน + สวัสดิการ -->
            <div class="p-3 mt-4 bg-gray-100 rounded font-anuphan">
                <p class="font-bold">รวมค่าใช้จ่าย:</p>
                <p class="font-bold">เดบิต: {{ number_format($reportData['totalDr'], 2) }}</p>
                <p class="font-bold">เครดิต: {{ number_format($reportData['totalCr'], 2) }}</p>
            </div>
        </div>
    </div>
</div>
