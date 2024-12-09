function getChartColorsArray(colors) {
    colors = JSON.parse(colors);
    return colors.map(function (value) {
        var newValue = value.replace(" ", "");
        if (newValue.indexOf(",") === -1) {
            var color = getComputedStyle(
                document.documentElement
            ).getPropertyValue(newValue);
            if (color) {
                color = color.replace(" ", "");
                return color;
            } else return newValue;
        } else {
            var val = value.split(",");
            if (val.length == 2) {
                var rgbaColor = getComputedStyle(
                    document.documentElement
                ).getPropertyValue(val[0]);
                rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                return rgbaColor;
            } else {
                return newValue;
            }
        }
    });
}

const productChart = {
    series: [
        {
            name: "New Orders",
            data: [0, 10],
        },
    ],
    chartOptions: {
        chart: {
            height: 350,
            type: "line",
            toolbar: {
                show: false,
            },
        },
        legend: {
            show: true,
            position: "top",
            horizontalAlign: "right",
        },
        grid: {
            yaxis: {
                lines: {
                    show: false,
                },
            },
        },
        markers: {
            size: 0,
            hover: {
                sizeOffset: 4,
            },
        },
        stroke: {
            curve: "smooth",
            width: 2,
        },
        colors: getChartColorsArray('["--tb-primary", "--tb-secondary"]'),
        xaxis: {
            type: "datetime",
            categories: [
                "2023-02-01",
                "2023-02-02",
                "2023-02-03",
                "2023-02-04",
                "2023-02-05",
                "2023-02-06",
                "2023-02-07",
                "2023-02-08",
                "2023-02-09",
                "2023-02-10",
                "2023-02-11",
                "2023-02-12",
                "2023-02-13",
                "2023-02-14",
                "2023-02-15",
                "2023-02-16",
                "2023-02-17",
                "2023-02-18",
                "2023-02-19",
                "2023-02-20",
                "2023-02-21",
                "2023-02-22",
                "2023-02-23",
                "2023-02-24",
                "2023-02-25",
                "2023-02-26",
                "2023-02-27",
                "2023-02-28",
            ],
        },
        yaxis: {
            show: true,
            text: "Count",
        },
    },
};

export { productChart };
