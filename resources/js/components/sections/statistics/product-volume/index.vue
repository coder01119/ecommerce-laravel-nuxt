<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import api from "../../../../utils/api";

import { productChart } from "./chartsData";
import ProductBundleSelector from "../../../common/ProductBundleSelector.vue";

export default {
    props: ["product", "setProduct"],
    data() {
        return {
            productChart: productChart,
            productId: null,
            products: [],
            bundles: [],
            date: this.getDateRange(new Date()),
            config: {
                mode: "range",
                dateFormat: "d M, Y",
                defaultDate: this.getDateRange(new Date()),
            },
            series: [
                {
                    name: "Count",
                    data: [],
                },
            ],
            dates: null,
            isShowProductSelectModal: false,
            isLoading: false,
            selectedProduct: {
                product: null,
                type: "product",
            },
        };
    },
    async mounted() {
        await this.getProducts();
        await this.getBundles();
    },
    watch: {
        async date() {
            await this.getProductHistory();
        },
        async selectedProduct() {
            await this.getProductHistory();
        },
        isLoading(newValue, oldValue) {
            if (!newValue) {
                this.displayData();
            }
        },
    },
    methods: {
        async getProducts() {
            await api
                .get(`/products`, {
                    params: {
                        only_child: true,
                    },
                })
                .then(({ data }) => {
                    this.products = data;

                    if (!this.selectedProduct.product) {
                        this.selectedProduct = {
                            product: data[0],
                            type: "product",
                        };
                    }
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        async getBundles() {
            await api
                .get(`/bundles`)
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        displayData() {
            console.log(this.counts);

            const newCountsData = this.counts;
            this.series[0].data.splice(0, this.series[0].data.length);
            this.series[0].data.push(...newCountsData);

            const newData1 = this.dates;
            this.productChart.chartOptions.xaxis.categories.splice(
                0,
                this.productChart.chartOptions.xaxis.categories.length
            );
            if (newData1) {
                this.productChart.chartOptions.xaxis.categories.push(
                    ...newData1
                );
            }
        },
        async getProductHistory() {
            const dateData = this.extractDatesFromString(this.date);

            const req = {
                start: dateData.start,
                end: dateData.end,
                product_id: this.selectedProduct.product?.id,
                product_type: this.selectedProduct.type,
            };

            this.isLoading = true;

            await api
                .post(`statistics/products/volume`, req)
                .then(({ data }) => {
                    this.counts = data.counts.map((n) => {
                        return n.toFixed(0);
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

        openProductSelectModal() {
            this.isShowProductSelectModal = true;
        },

        setSelectedProduct(product, type) {
            this.selectedProduct = {
                product,
                type,
            };
        },

        setShowProductSelectModal(value) {
            this.isShowProductSelectModal = value;
        },
    },
    components: {
        flatPickr,
        ProductBundleSelector,
    },
};
</script>

<template>
    <b-row>
        <b-col lg="12">
            <b-card>
                <b-card-title class="mb-4 flex-grow-1">
                    Product Statistics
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
                        <div
                            class="flex justify-content-start align-items-center py-2 px-4 border rounded"
                            @click="openProductSelectModal"
                        >
                            <div
                                class="flex justify-content-start align-items-center gap-4"
                                v-if="selectedProduct.product"
                            >
                                <div>
                                    <p class="m-0 text-center">
                                        {{ selectedProduct.product?.name }}
                                    </p>
                                </div>
                            </div>
                            <div v-else>Select Product</div>
                        </div>
                    </div>
                    <apexchart
                        class="apex-charts"
                        height="350"
                        dir="ltr"
                        :series="series"
                        :options="productChart.chartOptions"
                    ></apexchart>
                </div>
            </b-card>
        </b-col>
    </b-row>

    <ProductBundleSelector
        :modalShow="isShowProductSelectModal"
        :setModalShow="setShowProductSelectModal"
        :products="products"
        :bundles="bundles"
        :setSelectedProduct="setSelectedProduct"
    />
</template>
