<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import api from "../../../../utils/api";

import { ordersChart } from "./chartsData";

export default {
    props: ["product", "setProduct", "showTitle"],
    data() {
        return {
            ordersChart: ordersChart,
            date: this.getDateRange(new Date()),
            config: {
                mode: "range",
                dateFormat: "d M, Y",
                defaultDate: this.getDateRange(new Date()),
            },
            showCount: true,
            showTotal: false,
            series: [
                {
                    name: "Count",
                    data: [],
                },
            ],
            showOption: "count",
            dates: null,
            isLoading: false,
        };
    },
    async mounted() {
        this.getOrderHistory();
    },
    setup() {},
    computed: {},
    watch: {
        date() {
            this.getOrderHistory();
        },
        showOption() {
            this.displayData();
        },
        isLoading(newValue, oldValue) {
            if (!newValue) {
                this.displayData();
            }
        },
    },
    methods: {
        displayData() {
            const newCountsData = this.counts;
            if (this.showOption == "count" && newCountsData) {
                this.series[0].data.splice(0, this.series[0].data.length);
                this.series[0].name = "Count";
                this.series[0].data.push(...newCountsData);
            }

            const newTotalData = this.totals;
            if (this.showOption == "price" && newTotalData) {
                this.series[0].data.splice(0, this.series[0].data.length);
                this.series[0].name = "Total €";
                this.series[0].data.push(...newTotalData);
            }

            const newData1 = this.dates;
            this.ordersChart.chartOptions.xaxis.categories.splice(
                0,
                this.ordersChart.chartOptions.xaxis.categories.length
            );
            if (newData1) {
                this.ordersChart.chartOptions.xaxis.categories.push(
                    ...newData1
                );
            }
        },
        getOrderHistory() {
            const dateData = this.extractDatesFromString(this.date);

            const req = {
                start: dateData.start,
                end: dateData.end,
            };

            this.isLoading = true;

            api.post(`orders/statistics/volume/date`, req)
                .then(({ data }) => {
                    this.counts = data.counts.map((n) => {
                        return n.toFixed(0);
                    });
                    this.totals = data.totals.map((n) => {
                        return n.toFixed(2);
                    });
                    this.dates = data.dates;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        getDateRange(date) {
            const today = new Date(date);
            const startDate = new Date(
                today.getTime() - 30 * 24 * 60 * 60 * 1000
            );

            function formatDate(date1) {
                const newDate = new Date(date1);
                const year = newDate.getFullYear();
                const month = newDate.toLocaleString("en-US", {
                    month: "short",
                });
                const day = newDate.getDate();
                const formattedDate = `${
                    day < 10 ? "0" : ""
                }${day} ${month} ${year}`;
                return formattedDate;
            }

            const res = `${formatDate(startDate)} to ${formatDate(today)}`;
            return res;
        },
        extractDatesFromString(dateString) {
            // Define the date format used in the input string
            const dateFormat = "DD MMM, YYYY";

            // Convert single date string to date
            let startDate = new Date(dateString);
            let endDate = new Date(startDate);

            // Check if date range is provided
            const dateRangeRegex = /(.+) to (.+)/;
            const dateRangeMatch = dateString.match(dateRangeRegex);
            if (dateRangeMatch) {
                // Extract start and end dates from the date range string
                startDate = new Date(dateRangeMatch[1]);
                endDate = new Date(dateRangeMatch[2]);
            }

            // Return the start and end dates as ISO strings
            return {
                start: startDate.toISOString(),
                end: endDate.toISOString(),
            };
        },
        formatPriceToEUR(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
    },
    components: {
        flatPickr,
    },
};
</script>

<template>
    <b-row>
        <b-col lg="12">
            <b-card>
                <b-card-title class="mb-4 flex-grow-1" v-if="showTitle">
                    Orders Statistics
                </b-card-title>
                <div>
                    <div
                        class="d-flex z-1 align-items-center gap-4 position-relative"
                    >
                        <div class="flex-shrink-0">
                            <flat-pickr
                                v-model="date"
                                :config="config"
                                class="form-select"
                            ></flat-pickr>
                        </div>
                        <div>
                            <b-form-radio
                                v-model="showOption"
                                id="countCheck"
                                name="flexRadioDefault"
                                value="count"
                            >
                                Count
                            </b-form-radio>
                        </div>
                        <div>
                            <b-form-radio
                                v-model="showOption"
                                id="totalCheck"
                                name="flexRadioDefault"
                                value="price"
                            >
                                Total Price
                            </b-form-radio>
                        </div>
                    </div>
                    <apexchart
                        class="apex-charts"
                        v-if="showOption == 'count'"
                        height="350"
                        dir="ltr"
                        :series="series"
                        :options="ordersChart.chartOptions"
                    ></apexchart>
                    <apexchart
                        class="apex-charts"
                        height="350"
                        v-if="showOption == 'price'"
                        dir="ltr"
                        :series="series"
                        :options="ordersChart.chartOptions"
                    ></apexchart>
                </div>
            </b-card>
        </b-col>
    </b-row>
</template>
