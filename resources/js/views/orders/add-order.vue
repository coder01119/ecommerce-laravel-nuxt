<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/order/add-order/tabs.vue";
import Items from "../../components/sections/order/add-order/items.vue";
import Order from "../../components/sections/order/add-order/order.vue";
import ShippingMethod from "../../components/sections/order/add-order/shipping-method.vue";
import PaymentMethod from "../../components/sections/order/add-order/payment-method.vue";
import api from "../../utils/api";

export default {
    data() {
        return {
            currentTab: 1,
            order_id: null,
            order: null,
            loading: false,

            tabs: [
                {
                    id: 1,
                    name: "Order",
                    slug: "order",
                    icon: "ph-house",
                    dataRequire: true,
                    component: Order
                },
                {
                    id: 2,
                    name: "Items",
                    slug: "items",
                    icon: "ph-dots-nine",
                    component: Items
                },
                {
                    id: 3,
                    name: "Shipping Method",
                    slug: "shipping-method",
                    icon: "ph-truck",
                    component: ShippingMethod
                },
                {
                    id: 4,
                    name: "Payment Method",
                    slug: "payment-method",
                    icon: "ph-money",
                    component: Order
                }
            ]
        };
    },
    async mounted() {
        this.order_id = this.$route.params.order_id;
    },
    setup() {},
    computed: {},
    watch: {
        order_id() {
            if (this.order_id) {
                this.getOrder(this.order_id);
            }
        },
    },
    methods: {
        setCurrentTab(tabName) {
            this.currentTab = tabName;
        },
        switchTab(tabName) {
            if (tabName == "Order" || this.order?.id) {
                this.setCurrentTab(tabName);
            }
        },
        setOrder(data) {
            this.order = data;
            console.log("data", data);
        },
        async getOrder(order_id) {
            this.loading = true;
            await api
                .get(`/orders/${order_id}`)
                .then(({ data }) => {
                    this.setOrder(data);
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
    },
    components: {
        Layout,
        PageHeader,
        Items,
        Order,
        ShippingMethod,
        PaymentMethod,
        Tabs,
    },
};
</script>

<template>
    <Layout>
        <PageHeader
            :title="this.order?.id ? 'Edit Order' : 'Add Order'"
            :items="[
                {
                    text: 'Order',
                    href: '/orders',
                },
                {
                    text: this.order?.id ? 'Edit Order' : 'Add Order',
                    active: true,
                },
            ]"
        />

        <b-row>
            <b-col lg="2">
                <Tabs :tabs="tabs" :currentTab="currentTab" :switchTab="switchTab" />
            </b-col>
            <b-col lg="10">
                <div v-if="loading">
                    <p class="text-center">Loading</p>
                </div>
                <div v-else>
                    <Order
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 1"
                    />
                    <items
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 2"
                    />
                    <ShippingMethod
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 3"
                    />
                    <PaymentMethod
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 4"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>
</template>
