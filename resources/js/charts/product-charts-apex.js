import ApexCharts from "apexcharts";

var options = {
    chart: {
        height: 350,
        type: 'bar',
        toolbar: {
            show: false,
        }
    },
    plotOptions: {
        bar: {
            horizontal: true,
            dataLabels: {
                position: 'top', // top, center, bottom
            },
        }
    },
    dataLabels: {
        enabled: false,
        formatter: function (val) {
            return val !== null ? val.toLocaleString() + "" : "";
        },
        offsetY: 0,
        offsetX: 35,
        style: {
            fontSize: '16px',  // ✅ ปรับขนาดตัวอักษรของค่าแท่งกราฟ
            fontFamily: "Anuphan, sans-serif", // ✅ ใช้ฟอนต์ที่ต้องการ
            fontWeight: '500',
            colors: ["#304758"],
        }
    
    },
    series: [{
        data: dataSeries,
    }],
    colors: ['#34c38f'],
    grid: {
        borderColor: '#f1f1f1',
    },
    xaxis: {
        categories: categories,
        labels: {
            show: false, // ❌ ซ่อนข้อความแกน X
        },
        axisTicks: {
            show: false, // ❌ ซ่อนขีดที่แกน X
        },
        axisBorder: {
            show: false, // ❌ ซ่อนเส้นขอบแกน X
        }
    },
    yaxis: {
        labels: {
            style: {
                fontSize: '20px',  // ✅ ปรับขนาดตัวอักษรของชื่อแท่งกราฟ
                fontFamily: "Anuphan, sans-serif", // ✅ ใช้ฟอนต์ที่ต้องการ
                fontWeight: '600',
                colors: ["#304758"], // ✅ ปรับสีของตัวอักษร
            }
        }
    }
}

var chart = new ApexCharts(
    document.querySelector("#bar_chart"),
    options
);

chart.render();