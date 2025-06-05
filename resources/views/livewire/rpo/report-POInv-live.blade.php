<div>
    @include('layouts.root/page-title', ['subtitle' => 'รายงานฝ่ายจัดซื้อปาล์ม', 'title' => 'รายงานการรับซื้อ'])

    <div class="mt-6 mb-3">
        <div class="flex flex-col items-center justify-between gap-4 md:flex-row">
            <!-- ส่วนเลือกวันที่ -->
            <div class="flex items-center mx-8">
                <label for="selectedDate"
                    class="items-center inline-block text-sm font-medium text-default-800 me-2 font-anuphan">เลือกวันที่</label>
                <div class="md:col-span-3">
                    <input
                        class="font-semibold text-blue-900 rounded-lg form-input focus:ring-blue-500 focus:border-blue-500"
                        type="date" id="selectedDate" wire:model="selectedDate" wire:change="setDate">
                </div>
            </div>

            <!-- ส่วนแสดงวันที่ -->
            <h5 class="text-2xl text-center card-title font-anuphan text-default-700">
                ข้อมูลการรับซื้อผลปาล์ม <br class="sm:hidden">
                <span class="text-blue-500">
                    {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('d F Y') }}
                </span>
            </h5>
            <button wire:click='openModal'
                class="px-4 py-2 text-sm font-bold text-white transition bg-green-500 rounded-lg hover:bg-green-600 hover:shadow-lg hover:scale-105 font-anuphan">
                <span>📥 Export Excel</span>
            </button>

        </div>

    </div>
    <div class="grid gap-5 mb-2 xl:grid-cols-4 md:grid-cols-2">
        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Wins
                        of Daily</span>
                    <h5 class="truncate card-title font-prompt">ราคาเฉลี่ย</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($AvgPrice, 2, '.', ',') }}
                        <span class="text-sm font-anuphan"> บาท/kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressMaxPrice2, 0) }}%</span>
                        @if ($progressMaxPrice2 < $avgPrice2) <i class="fa-solid fa-arrow-down text-success ms-2"></i>
                            @else
                            <i class="fa-solid fa-arrow-up text-danger ms-2"></i>
                            @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-danger" role="progressbar"
                        aria-valuenow="{{ $progressMaxPrice2 }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressMaxPrice2 }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Wins
                        of Daily</span>
                    <h5 class="truncate card-title font-prompt">เกษตรกร</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($sumAgrOfDate, 0, '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressAgr, 0) }}%</span>
                        @if ($progressAgr > 9)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-success" role="progressbar"
                        aria-valuenow="{{ $progressAgr }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressAgr }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Wins
                        of Daily</span>
                    <h5 class="truncate card-title font-prompt">ลานเท</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($sumRamOfDate, 0, '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressRam, 0) }}%</span>
                        @if ($progressRam > 91)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-warning" role="progressbar"
                        aria-valuenow="{{ $progressRam }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressRam }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-4">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Wins
                        of Daily</span>
                    <h5 class="truncate card-title font-prompt">ปริมาณผลปาล์ม</h5>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($totalPalmOfDate, 0, '.', ',') }}
                        <span class="text-sm">kg.</span>
                    </h2>
                    <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressFFB, 0) }}%</span>
                        @if ($progressFFB > 70)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-primary" role="progressbar"
                        aria-valuenow="{{ $progressFFB }}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{ $progressFFB }}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>
    </div>
    <div class="overflow-auto card">
        <div class="grid grid-cols-1 gap-5 mb-5 md:grid-cols-2 xl:grid-cols-3">
            <div class="mx-4 mt-4">
                <h1 class="text-xl font-bold text-center font-anuphan text-default-700">การรับซื้อผลปาล์มประจำเดือน
                    <span class="text-blue-500">
                        {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('F Y') }}
                    </span></h1>
                <div class="mt-4 mb-4 shadow-md card border-left-blue">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-blue-500 bg-primary/20 float-end">Wins
                                Of Month</span>
                            <h5 class="truncate card-title font-prompt">ยอดรวมผลปาล์มทั้งเดือน</h5>
                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($totalPalmOfMonth, 0, '.',
                                ',') }}
                                <span class="text-sm font-anuphan"> kg.</span>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="mb-4 shadow-md card border-left-green">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-blue-500 bg-primary/20 float-end">Wins
                                Of Month</span>
                            <h5 class="truncate card-title font-prompt">ยอดเงินทั้งเดือน</h5>
                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($totalAmnt2OfMonth, 3, '.',
                                ',') }}
                                <span class="text-sm font-anuphan"> MB</span>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="mb-4 shadow-md card border-left-red">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-blue-500 bg-primary/20 float-end">Wins
                                Of Month</span>
                            <h5 class="truncate card-title font-prompt">ราคาเฉลี่ย / เดือน</h5>
                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($avgPriceOfMonth, 2, '.',
                                ',') }}
                                <span class="text-sm font-anuphan"> บาท/kg.</span>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 xl:col-span-2 md:col-span-1 sm:mx-4">
                <div class="mr-4">
                    <div class="overflow-x-auto">
                        <div class="inline-block min-w-full align-middle">
                            <div class="overflow-hidden">
                                <h1 class="text-xl font-bold text-center font-anuphan text-default-700">
                                    กราฟแสดงราคาเฉลี่ย <span class="text-blue-500">ย้อนหลัง 7 วัน
                                    </span></h1>
                                <div id="report-purchase" class="apex-charts" dir="ltr"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-2 overflow-auto card">
        <div class="mt-6 mb-3 text-center">
            <div class="items-center">
                <!-- ส่วนแสดงวันที่ -->
                <h5 class="text-2xl text-center card-title font-prompt">
                    ข้อมูลการรับซื้อผลปาล์ม <br class="sm:hidden">
                    <span class="text-blue-500">ปี
                        {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat(' Y') }}
                    </span>
                </h5>
                <span class="text-blue-500 font-anuphan"> ข้อมูลถึงวันที่
                    {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('d F Y') }}
                </span>
            </div>

        </div>
        <div class="grid grid-cols-1 gap-5 mb-5 md:grid-cols-2 xl:grid-cols-3">
            <div class="mx-4 mt-6">
                <div class="mb-4 shadow-md card border-left-blue">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px] font-semibold rounded text-red-500 bg-red-200 float-end">Wins
                                Of Year</span>
                            <h5 class="truncate card-title font-prompt">ยอดรวมการรับซื้อผลปาล์มทั้งปี <span
                                    class="text-blue-500">
                                    {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat(' Y') }}
                                </span></h5>

                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($totalPalmOfYear, 0, '.',
                                ',') }}
                                <span class="text-sm font-anuphan"> kg.</span>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="mb-4 shadow-md card border-left-green">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px] font-semibold rounded text-red-500 bg-red-200 float-end">Wins
                                Of Year</span>
                            <h5 class="truncate card-title font-prompt">ยอดเงินรวมทั้งปี <span class="text-blue-500">
                                    {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat(' Y') }}
                                </span></h5>
                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($totalAmnt2OfYear, 3, '.',
                                ',') }}
                                <span class="text-sm font-anuphan"> MB</span>
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="mb-4 shadow-md card border-left-red">
                    <div class="card-body">
                        <div class="mb-4">
                            <span
                                class="px-1 py-0.5 text-[10px] font-semibold rounded text-red-500 bg-red-200 float-end">Wins
                                Of Year</span>
                            <h5 class="truncate card-title font-prompt">ราคาเฉลี่ยทั้งปี</h5>
                        </div>
                        <div class="flex items-center justify-end mb-4">
                            <h2 class="text-3xl font-bold text-default-800">{{ number_format($AvgPriceYear, 2, '.', ',')
                                }}
                                <span class="text-sm font-anuphan"> บาท/kg.</span>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="xl:col-span-2 md:col-span-1 sm:mx-4">
                <div class="mr-4">
                    <div class="overflow-x-auto">
                        <div class="inline-block min-w-full align-middle">
                            <div class="overflow-hidden">
                                <table class="min-w-full divide-y divide-default-200">
                                    <thead>
                                        <tr class="text-lg font-bold font-prompt">
                                            <th class="px-6 py-2 text-start text-default-500">ชื่อลูกค้า</th>
                                            <th class="px-6 py-2 text-start text-default-500">น้ำหนัก</th>
                                            <th class="px-6 py-2 text-start text-default-500">ราคาเฉลี่ย</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-default-200">
                                        @foreach ($sumVendors as $vendor)
                                        <tr class="text-xl font-anuphan">
                                            <td
                                                class="px-6 py-2 text-sm font-medium whitespace-nowrap text-default-800">
                                                {{ $vendor->empVendor->VendorName ?? '' }}
                                            </td>
                                            <td class="px-6 py-2 text-sm font-bold whitespace-nowrap text-default-800">
                                                {{ number_format($vendor->totalGoodNet, 2) }}
                                            </td>
                                            @if ($AvgPrice < $vendor->avgPrice)
                                                <td class="px-6 py-2 text-sm font-bold text-red-500 whitespace-nowrap">
                                                    {{ number_format($vendor->avgPrice, 2) }}
                                                </td>
                                                @else
                                                <td
                                                    class="px-6 py-2 text-sm font-bold text-default-800 whitespace-nowrap">
                                                    {{ number_format($vendor->avgPrice, 2) }}
                                                </td>
                                                @endif
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-2 overflow-auto card">
        <h1 class="mt-4 text-xl font-bold text-center font-anuphan text-default-700">
            กราฟแสดงปริมาณการรับซื้อผลปาล์มประจำเดือน <span class="text-blue-500">
                {{ \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('F Y') }}
            </span> (ตัน)</h1>
        <div id="palm-purchase-chart-daily" class="m-2 mt-4 apex-charts" dir="ltr"></div>
    </div>

    <div>
        <!-- Model ADD  -->
        <x-modal title="เลือกช่วงวันที่" wire:model="showModal" maxWidth="xl" zIndex="20" closeModal="closeModal">
            <form class="p-4 form" wire:submit.prevent="exportExcel" id="formAddLeave">


                <div class="grid grid-cols-1 gap-4 mb-3 md:grid-cols-2 font-anuphan">
                    <div class="">
                        <label for="DateStart" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            วันที่เริ่ม
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="date" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="DateStart" name="DateStart" wire:model="DateStart" required />
                        </div>
                    </div>
                    <div class="">
                        <label for="DateEnd" class="block mb-2 text-sm font-medium text-gray-900 font-anuphan">
                            วันที่สิ้นสุด
                        </label>
                        <div class="flex">
                            <div
                                class="flex items-center justify-center px-3 font-semibold border border-default-200 bg-default-100 rounded-s-md border-e-0">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <input type="date" placeholder=""
                                class="font-semibold text-blue-900 form-input rounded-s-none focus:ring-blue-500 focus:border-blue-500"
                                id="DateEnd" name="DateEnd" wire:model="DateEnd" required />
                        </div>
                    </div>


                </div>




                <div class="flex items-center justify-end px-4 py-3 mt-6 border-t gap-x-2 border-default-200">
                    <button type="submit" class="text-white btn bg-primary" href="#">
                        Export Excel
                    </button>
                </div>
            </form>
        </x-modal>
        <!-- End Model ADD  -->
    </div>

    <div id="loading" wire:click="exportExcel" wire:loading wire:loading.attr="disabled" class="font-prompt" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px;
    border-radius: 15px; font-size: 16px; font-weight: bold; z-index: 9999;">
        {{ $loadingMessage }}
        <button type="button"
            class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
            <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full"
                role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Loading...
        </button>
    </div>
</div>

<script>
    const categories = @json($formattedDates);
    const dataSeries = @json($avgPrices);

    const categoriesGraph = @json($chartData['labels']);
    const dataSeriesGraph = @json($chartData['series']);

    const categoriesGD = @json($categoriesGD);
    const rawData = @json($dataSeriesGD);
    const dataSeriesGD = Array.isArray(rawData)
        ? rawData.map(value => {
            // ถ้าค่าที่ได้เป็น 0, null หรือ undefined จะเปลี่ยนเป็น null
            return (value === null || value === undefined || value === 0) ? null : value;
        })
        : [];
</script>
