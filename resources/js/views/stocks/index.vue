<script>
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";
import ProductSelector from "../../components/common/ProductSelector.vue";
import BundleSelector from "../../components/common/BundleSelector.vue";
import StockProductCalendar from "../../components/sections/stocks/StockProductCalendar.vue";
import StockBundleCalendar from "../../components/sections/stocks/StockBundleCalendar.vue";

export default {
    data() {
        return {
            title: "Stocks",
            items: [
                {
                    text: "stocks",
                    href: "/",
                },
            ],
            products: [],
            bundles: [],
            event: {
                id: null,
            },
            productModalShow: false,
            bundleModalShow: false,

            selectedProduct: null,
            selectedBundle: null,

            selectedType: "product",

            calendarOptions: {
                timeZone: "local",
                droppable: true,
                navLinks: true,
                plugins: [dayGridPlugin],
                firstDay: 1, // Monday (0: Sunday, 1: Monday, 2: Tuesday, etc.)
                themeSystem: "bootstrap",
                headerToolbar: {
                    left: "prev,next today",
                    center: "title",
                    right: "dayGridMonth",
                },
                windowResize: () => {
                    this.getInitialView();
                },
                events: [],
                eventDidMount(info) {
                    info.el.style.backgroundColor = info.backgroundColor;
                    info.el.style.color = "black";
                },
                initialView: this.getInitialView(),
                initialEvents: [],
                editable: false,
                selectable: true,
                selectMirror: true,
                dayMaxEvents: false,
                weekends: true,
                eventClick: this.editEventDetails,
                contentHeight: "auto", // Set the contentHeight to auto to occupy full size
            },
        };
    },
    async mounted() {
        this.getProducts();
        this.getBundle();
    },
    methods: {
        async getProducts() {
            api.get(`/products`)
                .then(({ data }) => {
                    this.products = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        async getBundle() {
            api.get(`/bundles`)
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        setProductModalShow(value) {
            this.productModalShow = value;
        },
        setBundleModalShow(value) {
            this.bundleModalShow = value;
        },
        setSelectedProduct(product) {
            this.selectedProduct = product;
        },
        setSelectedBundle(bundle) {
            this.selectedBundle = bundle;
        },
        openSelectProductModal() {
            this.productModalShow = true;
        },
        openSelectBundleModal() {
            this.bundleModalShow = true;
        },

        getInitialView() {
            if (window.innerWidth >= 768 && window.innerWidth < 1200) {
                return "timeGridWeek";
            } else if (window.innerWidth <= 768) {
                return "listMonth";
            } else {
                return "dayGridMonth";
            }
        },
    },
    components: {
        Layout,
        PageHeader,
        ProductSelector,
        BundleSelector,
        FullCalendar,
        StockProductCalendar,
        StockBundleCalendar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col lg="2" xl="3" xxl="2">
                <div>
                    <b-row class="g-3">
                        <b-col lg="4">
                            <label class="form-label p-2">
                                <b-form-radio
                                    name="product"
                                    value="product"
                                    v-model="selectedType"
                                    :checked="selectedType === 'product'"
                                >
                                    Product
                                </b-form-radio>
                            </label>
                        </b-col>
                        <b-col lg="4">
                            <label class="form-label p-2">
                                <b-form-radio
                                    name="bundle"
                                    value="bundle"
                                    v-model="selectedType"
                                    :checked="selectedType === 'bundle'"
                                >
                                    Bundle
                                </b-form-radio>
                            </label>
                        </b-col>
                    </b-row>
                </div>
                <div
                    class="product-selector"
                    @click="openSelectProductModal"
                    v-if="selectedType === 'product'"
                >
                    <div
                        class="flex justify-content-start align-items-center gap-4"
                        v-if="selectedProduct"
                    >
                        <div v-if="selectedProduct?.thumbnail" class="py-3">
                            <img
                                :src="selectedProduct?.thumbnail"
                                alt=""
                                class="img-fluid"
                            />
                        </div>
                        <div>
                            <h5 class="m-0 text-center">
                                {{ selectedProduct?.name }}
                            </h5>
                        </div>
                    </div>
                    <div v-else>Select Product</div>
                </div>
                <div
                    class="product-selector"
                    @click="openSelectBundleModal"
                    v-else-if="selectedType === 'bundle'"
                >
                    <div
                        class="flex justify-content-start align-items-center gap-4"
                        v-if="selectedBundle"
                    >
                        <div v-if="selectedBundle?.thumbnail" class="py-3">
                            <img
                                :src="selectedBundle?.thumbnail"
                                alt=""
                                class="img-fluid"
                            />
                        </div>
                        <div>
                            <h5 class="m-0 text-center">
                                {{
                                    selectedBundle?.full_name ||
                                    selectedBundle?.name
                                }}
                            </h5>
                        </div>
                    </div>
                    <div v-else>Select Bundle</div>
                </div>
            </b-col>
            <b-col lg="10" xl="9" xxl="10">
                <StockProductCalendar
                    :product="selectedProduct"
                    v-if="selectedType === 'product'"
                />
                <StockBundleCalendar
                    :bundle="selectedBundle"
                    v-if="selectedType === 'bundle'"
                />
            </b-col>
        </b-row>
    </Layout>

    <ProductSelector
        :modalShow="productModalShow"
        :setModalShow="setProductModalShow"
        :products="products"
        :setSelectedProduct="setSelectedProduct"
    />
    <BundleSelector
        :modalShow="bundleModalShow"
        :setModalShow="setBundleModalShow"
        :bundles="bundles"
        :setSelectedBundle="setSelectedBundle"
    />
</template>

<style>
.productList {
    height: calc(100vh - 220px);
    overflow-y: auto;
}

.product-selector {
    cursor: pointer;
    border: 1px solid #ccc;
    padding: 10px;
    border-radius: 5px;
    min-height: 100px;
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
