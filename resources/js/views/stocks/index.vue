<script>
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";
import ProductSelector from "../../components/common/ProductSelector.vue";
import StockCalendar from "../../components/sections/stocks/StockCalendar.vue";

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
            event: {
                id: null,
            },
            modalShow: false,
            selectedProduct: null,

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
        setModalShow(value) {
            this.modalShow = value;
        },
        setSelectedProduct(product) {
            this.selectedProduct = product;
        },
        openSelectProductModal() {
            this.modalShow = true;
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
        StockCalendar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col lg="2" xl="3" xxl="2">
                <h6 class="mt-5 mb-4">Product</h6>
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
                <StockCalendar :product="selectedProduct" />
            </b-col>
        </b-row>
    </Layout>

    <ProductSelector
        :modalShow="modalShow"
        :setModalShow="setModalShow"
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
