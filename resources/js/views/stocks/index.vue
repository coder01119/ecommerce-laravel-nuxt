<script>
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";
import ProductSelector from "../../components/common/ProductSelector.vue";
import StockProductCalendar from "../../components/sections/stocks/StockProductCalendar.vue";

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
        FullCalendar,
        StockProductCalendar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col lg="2" xl="3" xxl="2">
                <h6>Product</h6>
                <div class="product-selector" @click="openSelectProductModal">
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
            </b-col>
            <b-col lg="10" xl="9" xxl="10">
                <StockProductCalendar :product="selectedProduct" />
            </b-col>
        </b-row>
    </Layout>

    <ProductSelector
        :modalShow="productModalShow"
        :setModalShow="setProductModalShow"
        :products="products"
        :setSelectedProduct="setSelectedProduct"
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
