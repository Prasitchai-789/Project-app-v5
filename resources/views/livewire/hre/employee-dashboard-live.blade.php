<div>
    @include('layouts.root/page-title', ['subtitle' => 'ฝ่ายทรัพยากรบุคคล', 'title' => 'ข้อมูลพนักงาน'])
    <div class="grid gap-6 mb-6 xl:grid-cols-3 md:grid-cols-1">
        <!-- ฝั่งซ้าย: จำนวนพนักงาน + Pie Chart -->
        <div class="grid gap-6 xl:col-span-1">
            <!-- จำนวนพนักงานทั้งหมด -->
            <div class="p-6 bg-white shadow-md rounded-2xl card">
                <div class="mb-4">
                    <h5 class="text-lg font-semibold font-prompt text-default-700">
                        จำนวนพนักงานทั้งหมด
                    </h5>
                </div>

                <div class="mb-4">
                    <h2 class="text-4xl font-bold text-center text-default-900">
                        {{ number_format($ispSummary, 0, '.', ',') }}
                        <span class="text-lg font-normal">คน</span>
                    </h2>
                </div>

                <div class="flex items-center justify-between px-6 mb-4">
                    <div class="text-center">
                        <p class="text-xl font-semibold text-green-900 font-anuphan">
                            {{ number_format($manSummary, 0, '.', ',') }}
                        </p>
                        <p class="text-sm text-default-500 font-anuphan">ชาย</p>
                    </div>
                    <div class="w-[1px] h-8 bg-default-400"></div>
                    <div class="text-center">
                        <p class="text-xl font-semibold text-red-800 font-anuphan">
                            {{ number_format($womanSummary, 0, '.', ',') }}
                        </p>
                        <p class="text-sm text-default-500 font-anuphan">หญิง</p>
                    </div>
                </div>

                <div class="w-full h-2 overflow-hidden rounded-full shadow-inner bg-default-200">
                    {{-- <div class="h-full rounded-full bg-blue" style="width: {{ $progressMaxPrice2 }}%;"></div> --}}
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="p-6 bg-white shadow-md rounded-2xl card">
                <div class="mb-4">
                    <h5 class="text-lg font-semibold font-prompt text-default-700">
                        สัดส่วนเพศ
                    </h5>
                </div>
                <div id="pie_chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div>

        <!-- ฝั่งขวา: กราฟการศึกษา -->
        <div class="p-6 bg-white shadow-md rounded-2xl card xl:col-span-2">
            <div class="mb-4">
                <h5 class="text-lg font-semibold font-prompt text-default-700">
                    ระดับการศึกษาของพนักงาน
                </h5>
            </div>
            <div id="graph-education" class="apex-charts" dir="ltr"></div>
        </div>
    </div>





    <!-- กราฟแผนก -->
    <div class="p-4 mb-6 shadow-md card rounded-2xl">
        <div class="p-4">
            <h5 class="text-lg font-semibold font-prompt text-default-700">
                พนักงานแต่ละฝ่าย
            </h5>
            <div id="graph-dept" class="apex-charts" dir="ltr"></div>
        </div>
    </div>

     <!-- กราฟอายุ -->
     <div class="p-4 mb-6 shadow-md card rounded-2xl">
        <div class="p-4">
            <h5 class="text-lg font-semibold font-prompt text-default-700">
                ช่วงอายุพนักงาน
            </h5>
            <div id="graph-age" class="apex-charts" dir="ltr"></div>
        </div>
    </div>
</div>
<script>
    const categories = @json($categories);
    const dataSeries = @json($data);
    const dataUser = @json($dataUser);
    const categoriesDept = @json($categoriesDept);
    const dataDept = @json($dataDept);
    const ageChartCategories = @json($ageChartCategories);
    const ageChartData = @json($ageChartData);
</script>
