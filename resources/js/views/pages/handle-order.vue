<script>
import BillingCustomerCard from "../../components/sections/order/order-overview/BillingCustomerCard.vue";
import ShippingCustomerCard from "../../components/sections/order/order-overview/ShippingCustomerCard.vue";
import ShippingMethodCard from "../../components/sections/order/order-overview/ShippingMethodCard.vue";

import ProductItemsCard from "../../components/sections/order/order-overview/ProductItemsCard.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";

export default {
    data: {
        title: "Handle order",
        searchInput: {
            focus: false,
            value: null,
        },
        order: null,
        placeholderOrders: [],
        isLoading: false,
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
            this.isLoading = true;

            const queryString = this.searchInput.value
                ? "&query_string=" + this.searchInput.value
                : "";

            await api
                .get(`/orders?${queryString}`)
                .then(({ data }) => {
                    this.placeholderOrders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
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
        focusSearchInput() {
            this.searchInput.focus = true;
        },
        blurSearchInput() {
            this.searchInput.focus = false;
        },
        selectOrder(order) {
            this.order = order;
            this.searchInput.focus = false;
        },
    },
    components: {
        Layout,
        PageHeader,
        ProductItemsCard,
        BillingCustomerCard,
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
                        <h4>Eneter order number</h4>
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
                                    v-if="
                                        placeholderOrders.length > 0 &&
                                        searchInput.focus
                                    "
                                >
                                    <b-card
                                        v-for="(
                                            item, index
                                        ) of placeholderOrders"
                                        :key="item.id"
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
                            </div>
                            <!-- <i class="ri-search-line search-icon"></i> -->
                        </b-form>
                    </b-col>
                </b-row>

                <b-row v-if="order">
                    <b-col sm="12">
                        <h3>Order #{{ order.order_number }}</h3>
                    </b-col>
                </b-row>

                <b-row v-if="order">
                    <b-col xxl="4" sm="12">
                        <BillingCustomerCard :order="order" />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingCustomerCard :order="order" />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingMethodCard :order="order" />
                    </b-col>
                </b-row>

                <b-row v-if="order">
                    <b-col sm="12">
                        <ProductItemsCard :order="order" class="mt-3" />
                    </b-col>
                </b-row>
            </b-col>
            <b-col lg="5"> </b-col>
        </b-row>
    </Layout>
</template>
