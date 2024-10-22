<script>
import ShippingCustomerCard from "../../components/sections/order/order-overview/ShippingCustomerCard.vue";
import ShippingMethodCard from "../../components/sections/handle-order/ShippingMethodCard.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";
import axios from "axios";
import { usePrintersStore } from "../../store/printers";
import PackingItemsList from "../../components/sections/handle-order/PackingItemsList.vue";

export default {
    data: {
        title: "Handle order",
        searchInput: {
            focus: false,
            value: null,
        },
        order: {},
        placeholderOrders: [],
        isLoading: false,
        labels: [],
        items: [
            {
                text: "Ecommerce",
                href: "/",
            },
            {
                text: "Handle order",
                active: true,
            },
        ],
        api_key: import.meta.env.VITE_APP_BEARER_TOKEN,
    },
    mounted() {
        // Attach a click event listener to the document
        document.addEventListener("click", this.handleClickOutside);
    },
    beforeDestroy() {
        // Remove the click event listener when the component is about to be destroyed
        document.removeEventListener("click", this.handleClickOutside);
    },
    methods: {
        async getOrders() {
            const queryString = this.searchInput.value
                ? "&query_string=" + this.searchInput.value
                : "";

            await api
                .get(`/orders?${queryString}`)
                .then(({ data }) => {
                    this.placeholderOrders = data;
                })
                .catch(({ response: { data } }) => {});
        },
        handleClickOutside(event) {
            const targetElement = this.$refs.searchOrder;
            if (!targetElement.contains(event.target)) {
                this.searchInput.focus = false;
            }
        },
        searchOrders() {
            this.getOrders();
        },
        clearOrder() {
            this.order = {};
            this.searchInput = {
                focus: false,
                value: null,
            };
        },
        focusSearchInput() {
            this.searchInput.focus = true;
        },
        blurSearchInput() {
            this.searchInput.focus = false;
        },
        async createPackingItems() {
            this.isLoading = true;

            await api
                .post(`/orders/${this.order.id}/create-package-items`)
                .then(({ data }) => {
                    this.order.package_items = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async getOrderPackageItems() {
            await api
                .get(`/orders/${this.order.id}/package-items`)
                .then(({ data }) => {
                    this.order.package_items = data;

                    console.log(data);
                })
                .catch(({ response: { data } }) => {});
        },
        async selectOrder(order) {
            this.isLoading = true;
            this.searchInput.focus = false;

            await api
                .get(`/orders/${order.id}/`)
                .then(({ data }) => {
                    this.labels = data.labels;
                    this.order = data;

                    this.getOrderPackageItems();

                    if (this.order?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            this.order?.shipping_method?.data
                        );
                    }
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async createShipment() {
            this.loading = true;

            await api
                .post(`/orders/${this.order.id}/create-shipment`)
                .then(({ data }) => {
                    this.labels = data.labels;
                    this.order.package_items = data.package_items;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        async printLabel(is_return = false) {
            if (!this.printersStore.hasDefaultPrinter()) {
                await this.printersStore.getPrinters();
            }

            let url = `${window.location.protocol}//${window.location.host}/api/orders/${this.order.id}/download-labels`;
            if (is_return) {
                url = `${window.location.protocol}//${window.location.host}/api/orders/${this.order.id}/download-return-labels`;
            }

            axios.post("http://127.0.0.1:1337/print", null, {
                params: {
                    url,
                    printer: this.printersStore.defaultPrinter,
                },
                headers: {
                    Authorization: `Bearer ${this.api_key}`,
                },
            });
        },
    },
    setup() {
        const printersStore = usePrintersStore();

        return { printersStore };
    },
    components: {
        Layout,
        PageHeader,
        PackingItemsList,
        ShippingCustomerCard,
        ShippingMethodCard,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col lg="7">
                <b-row class="mb-4">
                    <b-col sm="12">
                        <h4>Enter order number</h4>
                        <b-form autocomplete="off" novalidate>
                            <div class="position-relative" ref="searchOrder">
                                <b-form-input
                                    type="text"
                                    class="form-control search"
                                    placeholder=""
                                    v-model="searchInput.value"
                                    @input="searchOrders"
                                    @focus="focusSearchInput"
                                ></b-form-input>

                                <div
                                    id="orders-list-id"
                                    class="position-absolute w-100 z-3"
                                    style="max-height: 400px; overflow-y: auto"
                                    v-if="
                                        placeholderOrders.length > 0 &&
                                        searchInput.focus
                                    "
                                >
                                    <b-card
                                        v-for="(
                                            item, index
                                        ) of placeholderOrders"
                                        :key="index"
                                        :title="item.order_number"
                                        @click="selectOrder(item)"
                                        class="mb-0"
                                    >
                                        <b-card-text>
                                            {{
                                                item.billing_customer
                                                    ?.first_name
                                            }}
                                            {{
                                                item.billing_customer?.last_name
                                            }}
                                        </b-card-text>
                                    </b-card>
                                </div>

                                <button
                                    class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center position-absolute end-0 top-0"
                                    type="button"
                                    @click="clearOrder"
                                >
                                    <div class="btn-content">Clear</div>
                                </button>
                            </div>
                            <!-- <i class="ri-search-line search-icon"></i> -->
                        </b-form>
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col sm="12">
                        <h3>Order #{{ order.order_number }}</h3>
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col xxl="6" sm="12">
                        <ShippingCustomerCard :order="order" />
                    </b-col>
                    <b-col xxl="6" sm="12">
                        <ShippingMethodCard :order="order" />
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col sm="12">
                        <PackingItemsList
                            :order="order"
                            class="mt-3"
                            @create-packing-items="createPackingItems"
                        />
                    </b-col>
                </b-row>
            </b-col>
            <b-col lg="5">
                <div
                    v-if="
                        Object.keys(order).length &&
                        order.shipping_method?.data &&
                        order.shipping_method?.data?.sjoeff_pickup_point
                    "
                    class="h-100"
                >
                    <div
                        class="h-100 d-flex flex-column justify-content-center align-items-center container-fluid pb-5"
                        v-if="labels.length"
                    >
                        <button
                            class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center mb-4"
                            type="button"
                            @click="printLabel(false)"
                        >
                            <div class="btn-content">
                                <i
                                    class="bi bi-printer align-baseline me-1"
                                ></i>
                                Print label
                            </div>
                        </button>

                        <button
                            class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center"
                            type="button"
                            @click="printLabel(true)"
                        >
                            <div class="btn-content">
                                <i
                                    class="bi bi-printer align-baseline me-1"
                                ></i>
                                Print return label
                            </div>
                        </button>
                    </div>
                    <div
                        class="h-100 d-flex flex-column justify-content-center align-items-center container-fluid"
                        v-else
                    >
                        <h4 class="text-center mb-4">
                            This order has no shipment created yet
                        </h4>
                        <button
                            class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center"
                            type="button"
                            @click="createShipment"
                        >
                            <div class="btn-content">
                                <i
                                    class="bi bi-plus-circle align-baseline me-1"
                                ></i>
                                Create shipment
                            </div>
                        </button>
                    </div>
                </div>
                <div
                    v-else-if="Object.keys(order).length"
                    class="h-100 d-flex flex-column justify-content-center align-items-center container-fluid"
                >
                    <h4 class="text-center mb-4">
                        This order can not have labels
                    </h4>
                </div>
            </b-col>
        </b-row>
    </Layout>
    <LoadingIndicator :isLoading="isLoading" />
</template>
