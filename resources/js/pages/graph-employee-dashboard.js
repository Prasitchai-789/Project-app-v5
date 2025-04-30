import ApexCharts from "apexcharts";
// column chart with datalabels

var options = {
    chart: {
        height: 570,
        type: 'bar',
        toolbar: {
            show: false,
        }
    },
    plotOptions: {
        bar: {
            borderRadius: 10,
            dataLabels: {
                position: 'top', // top, center, bottom
            },
            distributed: true,
        }
    },
    legend: {
        show: false, // ปิดการแสดง legend
    },
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val !== null ? parseFloat(val).toFixed(0).toLocaleString() + "" : "";
        },
        offsetY: -50,
        style: {
            fontSize: '30px',
            fontFamily: " Anuphan, sans-serif ",
            colors: ["#304758"]
        }
    },
    series: [{
        name: 'ราคา',
        data: dataSeries
    }],
    colors: ['#008FFB', '#008FFB', '#FF4560', '#00E396', '#75C4FF','#FF4560', '#FEB019', '#a5a2cf',],
    grid: {
        borderColor: '#f1f1f1',
        show: true, // ปิดการแสดงเส้นกริดทั้งหมด
    },
    xaxis: {
        categories: categories,
        position: 'bottom',
        labels: {
            offsetY: 0,
            style: {
                fontFamily: " Anuphan, sans-serif ",
                fontSize: '14px', // ขนาดฟอนต์
                fontWeight: 'normal', // ความหนาของฟอนต์
                color: '#333' // สีฟอนต์
            }

        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        crosshairs: {
            fill: {
                type: 'gradient',
                gradient: {
                    colorFrom: '#D8E3F0',
                    colorTo: '#BED1E6',
                    stops: [0, 100],
                    opacityFrom: 0.4,
                    opacityTo: 0.5,
                }
            }
        },
    },

    fill: {
        gradient: {
            shade: 'light',
            type: "horizontal",
            shadeIntensity: 0.25,
            gradientToColors: undefined,
            inverseColors: true,
            opacityFrom: 1,
            opacityTo: 1,
            stops: [50, 0, 100, 100]
        },
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false,
        },
        labels: {
            show: false,
            formatter: function (val) {
                return val !== null ? val.toLocaleString() + " บาท" : "";
            }
        }

    },
    title: {
        floating: true,
        offsetY: 330,
        align: 'center',
        style: {
            color: '#444',
            fontWeight: '500',
            fontFamily: " Prompt, sans-serif ",
        }
    },
}

var chart = new ApexCharts(
    document.querySelector("#graph-education"),
    options
);

chart.render();


var options = {
    chart: {
        height: 320,
        type: 'pie',
    },
    series: dataUser,
    labels: ["ชาย", "หญิง"],
    colors: ["#00E396", "#008FFB"],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
    },
    responsive: [{
        breakpoint: 600,
        options: {
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }]

}

var chart = new ApexCharts(
    document.querySelector("#pie_chart"),
    options
);

chart.render();



var options = {
    chart: {
        height: 500,
        type: 'bar',
        toolbar: {
            show: false,
        }
    },
    plotOptions: {
        bar: {
            borderRadius: 10,
            dataLabels: {
                position: 'top', // top, center, bottom
            },
            distributed: true,
        }
    },
    legend: {
        show: false, // ปิดการแสดง legend
    },
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val !== null ? parseFloat(val).toFixed(0).toLocaleString() + "" : "";
        },
        offsetY: -50,
        style: {
            fontSize: '30px',
            fontFamily: " Anuphan, sans-serif ",
            colors: ["#304758"]
        }
    },
    series: [{
        name: 'ราคา',
        data: dataDept
    }],
    colors: ['#008FFB', '#008FFB', '#FF4560', '#00E396', '#75C4FF','#FF4560', '#FEB019', '#a5a2cf',],
    grid: {
        borderColor: '#f1f1f1',
        show: true, // ปิดการแสดงเส้นกริดทั้งหมด
    },
    xaxis: {
        categories: categoriesDept,
        position: 'bottom',
        labels: {
            offsetY: 0,
            style: {
                fontFamily: " Anuphan, sans-serif ",
                fontSize: '14px', // ขนาดฟอนต์
                fontWeight: 'normal', // ความหนาของฟอนต์
                color: '#333' // สีฟอนต์
            }

        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        crosshairs: {
            fill: {
                type: 'gradient',
                gradient: {
                    colorFrom: '#D8E3F0',
                    colorTo: '#BED1E6',
                    stops: [0, 100],
                    opacityFrom: 0.4,
                    opacityTo: 0.5,
                }
            }
        },
        tooltip: {
            enabled: true,
            offsetY: -35,

        }
    },
    fill: {
        gradient: {
            shade: 'light',
            type: "horizontal",
            shadeIntensity: 0.25,
            gradientToColors: undefined,
            inverseColors: true,
            opacityFrom: 1,
            opacityTo: 1,
            stops: [50, 0, 100, 100]
        },
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false,
        },
        labels: {
            show: false,
            formatter: function (val) {
                return val !== null ? val.toLocaleString() + " บาท" : "";
            }
        }

    },
    title: {
        floating: true,
        offsetY: 330,
        align: 'center',
        style: {
            color: '#444',
            fontWeight: '500',
            fontFamily: " Prompt, sans-serif ",
        }
    },
}

var chart = new ApexCharts(
    document.querySelector("#graph-dept"),
    options
);

chart.render();



//--- ageChartData ----//

var options = {
    chart: {
        height: 500,
        type: 'bar',
        toolbar: {
            show: false,
        }
    },
    plotOptions: {
        bar: {
            borderRadius: 10,
            dataLabels: {
                position: 'top', // top, center, bottom
            },
            distributed: true,
        }
    },
    legend: {
        show: false, // ปิดการแสดง legend
    },
    dataLabels: {
        enabled: true,
        formatter: function (val) {
            return val !== null ? parseFloat(val).toFixed(0).toLocaleString() + "" : "";
        },
        offsetY: -50,
        style: {
            fontSize: '30px',
            fontFamily: " Anuphan, sans-serif ",
            colors: ["#304758"]
        }
    },
    series: [{
        name: 'ราคา',
        data: ageChartData
    }],
    colors: ['#008FFB', '#00E396', '#75C4FF', '#FEB019', '#FF4560','#a5a2cf'],
    grid: {
        borderColor: '#f1f1f1',
        show: true, // ปิดการแสดงเส้นกริดทั้งหมด
    },
    xaxis: {
        categories: ageChartCategories,
        position: 'bottom',
        labels: {
            offsetY: 0,
            style: {
                fontFamily: " Anuphan, sans-serif ",
                fontSize: '14px', // ขนาดฟอนต์
                fontWeight: 'normal', // ความหนาของฟอนต์
                color: '#333' // สีฟอนต์
            }

        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        },
        crosshairs: {
            fill: {
                type: 'gradient',
                gradient: {
                    colorFrom: '#D8E3F0',
                    colorTo: '#BED1E6',
                    stops: [0, 100],
                    opacityFrom: 0.4,
                    opacityTo: 0.5,
                }
            }
        },
        tooltip: {
            enabled: true,
            offsetY: -35,

        }
    },
    fill: {
        gradient: {
            shade: 'light',
            type: "horizontal",
            shadeIntensity: 0.25,
            gradientToColors: undefined,
            inverseColors: true,
            opacityFrom: 1,
            opacityTo: 1,
            stops: [50, 0, 100, 100]
        },
    },
    yaxis: {
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false,
        },
        labels: {
            show: false,
            formatter: function (val) {
                return val !== null ? val.toLocaleString() + " บาท" : "";
            }
        }

    },
    title: {
        floating: true,
        offsetY: 330,
        align: 'center',
        style: {
            color: '#444',
            fontWeight: '500',
            fontFamily: " Prompt, sans-serif ",
        }
    },
}

var chart = new ApexCharts(
    document.querySelector("#graph-age"),
    options
);

chart.render();
