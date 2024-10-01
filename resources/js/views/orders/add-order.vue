<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/order/add-order/tabs.vue";
import Items from "../../components/sections/order/add-order/items.vue";
import Bundles from "../../components/sections/order/add-order/bundles.vue";
import Coupons from "../../components/sections/order/add-order/Coupons.vue";
import Order from "../../components/sections/order/add-order/order.vue";
import ShippingMethod from "../../components/sections/order/add-order/shipping-method.vue";
import PaymentMethod from "../../components/sections/order/add-order/payment-method.vue";
import api from "../../utils/api";

export default {
    data() {
        return {
            currentTab: "order",
            order_id: null,
            order: null,
            loading: false,
            isLoading: false,

            tabs: [
                {
                    name: "Order",
                    slug: "order",
                    icon: "ph-house",
                    dataRequire: true,
                    component: Order,
                },
                {
                    name: "Items",
                    slug: "items",
                    icon: "ph-dots-nine",
                    component: Items,
                },
                {
                    name: "Bundles",
                    slug: "bundles",
                    icon: "ph-package",
                    component: Bundles,
                },
                {
                    name: "Shipping Method",
                    slug: "shipping-method",
                    icon: "ph-truck",
                    component: ShippingMethod,
                },
                {
                    name: "Payment Method",
                    slug: "payment-method",
                    icon: "ph-money",
                    component: Order,
                },
                {
                    name: "Coupons",
                    slug: "coupons",
                    icon: "ph-percent",
                    component: Coupons,
                },
            ],
        };
    },
    async mounted() {
        this.order_id = this.$route.params.order_id;
        if (this.$route.params?.step) {
            this.currentTab = this.$route.params.step;
        }
    },
    setup() {},
    computed: {},
    watch: {
        order_id() {
            if (this.order_id) {
                this.getOrder(this.order_id);
            }
        },

        $route(to, from) {
            this.currentTab = to.params.step;
        },
    },
    methods: {
        setCurrentTab(tabName) {
            this.currentTab = tabName;
        },
        switchTab(tabName) {
            if (tabName == "order" || this.order?.id) {
                this.$router.push(`/order/${this.order.id}/edit/${tabName}`);
            }
        },
        setOrder(data) {
            this.order = data;
            console.log("data", data);
        },
        setLoading(value) {
            this.isLoading = value;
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
        Bundles,
        Order,
        ShippingMethod,
        PaymentMethod,
        Coupons,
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
                <Tabs
                    :tabs="tabs"
                    :currentTab="currentTab"
                    :switchTab="switchTab"
                    :overviewLink="'/order/' + order_id + '/view'"
                />
            </b-col>
            <b-col lg="10">
                <div v-if="!loading">
                    <Order
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'order'"
                    />
                    <Items
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'items'"
                    />
                    <Bundles
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'bundles'"
                    />
                    <ShippingMethod
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'shipping-method'"
                    />
                    <PaymentMethod
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'payment-method'"
                    />
                    <Coupons
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        :setLoading="setLoading"
                        v-if="currentTab == 'coupons'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>

    <LoadingIndicator :isLoading="isLoading" />
</template>
