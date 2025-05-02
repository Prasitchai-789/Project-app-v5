<div>

<div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-2 lg:grid-cols-3">
    <!-- Executive Summary -->
    <x-dashboard.card title="รายได้รวมเดือนนี้" value="฿{{ number_format($totalRevenue, 2) }}" icon="fa-solid fa-sack-dollar" />
    <x-dashboard.card title="ต้นทุนรวม" value="฿{{ number_format($totalCost, 2) }}" icon="fa-solid fa-coins" />
    <x-dashboard.card title="กำไรสุทธิ" value="฿{{ number_format($netProfit, 2) }}" icon="fa-solid fa-chart-line" />

    <!-- Production Summary -->
    <x-dashboard.card title="ปริมาณปาล์มเข้าโรงงาน" value="{{ number_format($totalPalmIn) }} ตัน" icon="fa-solid fa-truck-droplet" />
    <x-dashboard.card title="น้ำมันปาล์มที่ผลิตได้" value="{{ number_format($cpoOutput) }} ตัน" icon="fa-solid fa-oil-can" />
    <x-dashboard.card title="อัตราการสกัดน้ำมัน (OER)" value="{{ number_format($oer, 2) }}%" icon="fa-solid fa-percentage" />

    <!-- Sales -->
    <x-dashboard.card title="ยอดขายน้ำมันปาล์ม" value="฿{{ number_format($cpoSales, 2) }}" icon="fa-solid fa-money-bill-trend-up" />
    <x-dashboard.card title="ราคาขายเฉลี่ย" value="฿{{ number_format($avgPricePerTon, 2) }}/ตัน" icon="fa-solid fa-scale-balanced" />

    <!-- Capacity -->
    <x-dashboard.card title="กำลังการผลิตที่ใช้" value="{{ number_format($capacityUtilization, 2) }}%" icon="fa-solid fa-industry" />

    <!-- Cash Flow -->
    <x-dashboard.card title="กระแสเงินสดสุทธิ" value="฿{{ number_format($cashFlow, 2) }}" icon="fa-solid fa-cash-register" />

    <!-- Manpower -->
    <x-dashboard.card title="จำนวนพนักงาน" value="{{ $manpowerCount }} คน" icon="fa-solid fa-users" />
</div>

<!-- Charts -->
<div class="p-4">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <x-dashboard.chart title="ยอดขายรายเดือน" :series="$monthlySalesData" type="bar" />
        <x-dashboard.chart title="ต้นทุนรวมรายเดือน" :series="$monthlyCostData" type="area" />
        <x-dashboard.chart title="OER เปรียบเทียบ" :series="$oerComparisonData" type="line" />
        <x-dashboard.chart title="กระแสเงินสดรายเดือน" :series="$cashFlowData" type="line" />
    </div>
</div>

</div>
