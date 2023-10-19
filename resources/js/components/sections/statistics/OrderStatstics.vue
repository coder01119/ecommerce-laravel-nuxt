

<script>

import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import api from "../../../utils/api";

import {
    ordersChart
} from "./chartsData"


export default {
    props: ["product", "setProduct"],
    data() {
        return {
            ordersChart: ordersChart,
            date: this.getDateRange(new Date()),
            config: {
                mode: "range",
                dateFormat: "d M, Y",
                defaultDate: this.getDateRange(new Date()),
            },
            series: [
                {
                    name: "New Orders",
                    data: [0, 10],
                }
            ],
        };
    },
    async mounted() {
        this.getOrderHistory()
    },
    setup() { },
    computed: {},
    watch: {
        date() {
            this.getOrderHistory()
        }
    },
    methods: {
        getOrderHistory() {
            console.log("this.data", this.date)
            const dateData = this.extractDatesFromString(this.date);
            console.log("dateData", dateData)

            api.get(`orders/statistics/volume/date?start=${dateData.startDate}&end=${dateData.endDate}`)
                .then(({ data }) => {
                    const newData = data.counts;
                    this.series[0].data.splice(0, this.series[0].data.length);
                    this.series[0].data.push(...newData);

                    const newData1 = data.dates;
                    this.ordersChart.chartOptions.xaxis.categories.splice(0, this.ordersChart.chartOptions.xaxis.categories.length);
                    this.ordersChart.chartOptions.xaxis.categories.push(...newData1);
                })
                .catch(({ response: { data } }) => { })
                .finally(() => {
                });
        },
        getDateRange(date) {
            const today = new Date(date);
            const startDate = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000);

            function formatDate(date1) {
                const newDate = new Date(date1)
                const year = newDate.getFullYear();
                const month = newDate.toLocaleString('en-US', { month: 'short' });
                const day = newDate.getDate();
                const formattedDate = `${day < 10 ? "0" : ""
                    }${day} ${month} ${year}`;
                console.log('formattedDate', formattedDate);
                return formattedDate
            }

            const res = `${formatDate(startDate)} to ${formatDate(today)}`;
            return res;
        },
        extractDatesFromString(dateString) {
            const dateRegex = /(\d{1,2} \w+[,]? \d{4})/g;
            const matches = dateString.match(dateRegex);

            if (matches && matches.length >= 1) {
                const startDate = new Date(matches[0]);
                let endDate;

                if (matches.length === 2) {
                    endDate = new Date(matches[1]);
                } else {
                    endDate = startDate;
                }

                return { startDate, endDate };
            }

            return null;
        }

    },
    components: {
        flatPickr
    },
};
</script>

<template>
    <b-row>
        <b-col lg="12">
            <b-card no-body>
                <b-card-body class="pb-0 mb-lg-n4">
                    <div class="d-flex z-1 position-relative">
                        <div class="flex-shrink-0">
                            <flat-pickr v-model="date" :config="config" class="form-select"></flat-pickr>
                        </div>
                    </div>
                </b-card-body>
                <b-card-body class="pt-0">
                    <apexchart class="apex-charts" height="350" dir="ltr" :series="series"
                        :options="ordersChart.chartOptions"></apexchart>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>
</template>
