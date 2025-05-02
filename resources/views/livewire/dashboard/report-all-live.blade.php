<div>
    <div class="grid gap-5 mb-2 xl:grid-cols-4 md:grid-cols-2">
        <div class="card">
            <div class="card-body">
                <div class="mb-2">
                    <span class="flex items-center float-end">
                        <span class="text-sm text-default-400">{{ number_format($progressGoodNet, 0, '.', ',') }}
                            %</span>
                        @if ($progressGoodNet > 70)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                    <h5 class="truncate card-title font-prompt">ปริมาณผลปาล์ม</h5>
                </div>

                <div class="mb-1">
                    <h2 class="text-3xl font-medium text-center text-default-800">{{ number_format($totalPalmOfDate, 0,
                        '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-default-900"><span class="text-sm font-anuphan">{{
                                number_format($FFBRemain, 0,
                                '.', ',') }}</span></p>
                        <p class="text-sm text-default-500 font-anuphan">ยอดยกมา</p>
                    </div>
                    <div class="w-[1px] h-8 bg-default-400"></div>
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-default-900"><span class="text-sm font-anuphan"> {{
                                number_format($sumPalms, 0,
                                '.', ',') }}</span></p>
                        <p class="text-sm text-default-500 font-anuphan">ผลปาล์มรับเข้า</p>
                    </div>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-success" role="progressbar"
                        aria-valuenow="{{$progressGoodNet}}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{$progressGoodNet}}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-8">
                    <span
                        class="px-1 py-0.5 text-[10px]/[1.25] font-semibold rounded text-success bg-success/20 float-end">Daily</span>
                    <h5 class="truncate card-title font-prompt">ปริมาณผลปาล์มคงเหลือ</h5>
                </div>

                <div class="flex items-center justify-between mb-11">
                    <h2 class="text-3xl font-medium text-default-800">{{ number_format($ramFFB, 0, '.', ',') }}
                        <span class="text-sm"> kg.</span>
                    </h2>
                    {{-- <span class="flex items-center">
                        <span class="text-sm text-default-400">{{ number_format($progressAgr, 0) }}%</span>
                        @if ($progressAgr > 9)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span> --}}
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-danger" role="progressbar"
                        aria-valuenow="" aria-valuemin="0" aria-valuemax="100" style="width: %;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-1">
                    <span class="flex items-center float-end">
                        <span class="text-sm text-default-400">{{ number_format($progressCTAmnt, 0, '.', ',') }}
                            %</span>
                        @if ($progressCTAmnt > 70)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                    <h5 class="truncate card-title font-prompt">จำนวนกะบะ</h5>
                </div>

                <div class="mb-2">
                    <h2 class="text-3xl font-medium text-center text-default-800">{{ number_format($sumPickup, 0,
                        '.', ',') }}
                        <span class="text-sm"> กะบะ</span>
                    </h2>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-default-900"><span class="text-sm font-anuphan">{{
                                $startTime ? \Carbon\Carbon::parse($startTime)->format('H:i') : '-' }} น.</span></p>
                        <p class="text-sm text-default-500 font-anuphan">เริ่มงาน</p>
                    </div>
                    <div class="w-[1px] h-8 bg-default-400"></div>
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-default-900"><span class="text-sm font-anuphan"> {{
                                $formattedTime }}</span></p>
                        <p class="text-sm text-default-500 font-anuphan">ชั่วโมงการทำงาน</p>
                    </div>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-warning" role="progressbar"
                        aria-valuenow="{{$progressCTAmnt}}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{$progressCTAmnt}}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-1">
                    <span class="flex items-center float-end">
                        <span class="text-sm text-default-400">{{ number_format($progressFFBProcess, 0, '.', ',')
                            }}%</span>
                        @if (0 > 0)
                        <i class="fa-solid fa-arrow-up text-success ms-2"></i>
                        @else
                        <i class="fa-solid fa-arrow-down text-danger ms-2"></i>
                        @endif
                    </span>
                    <h5 class="truncate card-title font-prompt">ปริมาณการผลิต</h5>
                </div>
                <div class="mb-2">
                    <h2 class="text-3xl font-medium text-center text-default-800">{{ number_format($sumFFBProcess, 0,
                        '.', ',') }}
                        <span class="text-sm">kg.</span>
                    </h2>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-blue-700"><span class="text-sm font-anuphan">{{
                                number_format($avgPickup/1000, 2, '.', ',') }}</span></p>
                        <p class="text-sm text-default-500 font-anuphan">ตัน / กะบะ</p>
                    </div>
                    <div class="w-[1px] h-8 bg-default-400"></div>
                    <div class="mx-6 text-center">
                        <p class="text-xl font-medium font-bold text-red-600"><span class="text-sm font-anuphan"> {{
                                number_format($yeild7Day, 2, '.', ',') }}</span></p>
                        <p class="text-sm text-default-500 font-anuphan">% Yeild</p>
                    </div>
                </div>

                <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
                    <div class="flex flex-col justify-center overflow-hidden rounded-full bg-primary" role="progressbar"
                        aria-valuenow="{{$progressFFBProcess}}" aria-valuemin="0" aria-valuemax="100"
                        style="width: {{$progressFFBProcess}}%;">
                    </div>
                </div>
            </div>
            <!--end card body-->
        </div>
    </div>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2 md:grid-cols-1">

        <div class="flex items-start w-full p-2 card">
            <div class="flex w-full ">
                <div class="flex-1">
                    <h4 class="p-2 text-lg font-bold text-blue-500 card-title font-anuphan">ข้อมูลการผลิต {{
                        \Carbon\Carbon::parse($selectedDate)->locale('th')->translatedFormat('j F Y')}}</h4>
                    <!-- กราฟ -->
                    <div id="bar_chart" class="w-full p-0 mt-4 mb-0 apex-charts" dir="ltr" style="width: 300px;">
                    </div>
                </div>

                <!-- ตาราง -->
                <table class="w-full mt-10 mr-6">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-lg font-bold text-right text-gray-700 font-anuphan">ปริมาณการผลิต</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-0 text-lg font-bold text-right text-gray-600 font-anuphan"> {{
                                number_format($cpo, 0, '.', ',') }} <span class="text-sm"> kg.</span></td>
                        </tr>
                        <tr>
                            <td class="p-0 text-lg font-bold text-right text-gray-600 font-anuphan"> {{
                                number_format($pkn, 0, '.', ',') }} <span class="text-sm"> kg.</span></td>
                        </tr>
                        <tr>
                            <td class="p-0 text-lg font-bold text-right text-gray-600 font-anuphan"> {{
                                number_format($shell, 0, '.', ',') }} <span class="text-sm"> kg.</span></td>
                        </tr>
                        <tr>
                            <td class="p-0 text-lg font-bold text-right text-gray-600 font-anuphan"> {{
                                number_format($efb, 0, '.', ',') }} <span class="text-sm"> kg.</span></td>
                        </tr>

                    </tbody>
                </table>


            </div>
        </div>


        <div class="">
            <livewire:dashboard.production-report-time-live />
        </div>

        <div class="">
            <livewire:dashboard.production-report-live />
        </div>

        <div class="">
            <livewire:dashboard.production-report-month-live />
        </div>


    </div>

    <!--end card-->



</div>

<script>
    const categories = @json($categories);
    const rawData = @json($dataSeries);
    const dataSeries = Array.isArray(rawData)
        ? rawData.map(value => {
            // ถ้าค่าที่ได้เป็น 0, null หรือ undefined จะเปลี่ยนเป็น null
            return (value === null || value === undefined || value === 0) ? null : value;
        })
        : [];
</script>
