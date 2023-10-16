<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import items from "../../components/sections/order/add-order/items.vue";
import order from "../../components/sections/order/add-order/order.vue";
import tabs from "../../components/sections/order/add-order/tabs.vue";
import ShippingMethod from "../../components/sections/order/add-order/shipping-method.vue";
import api from "../../utils/api";

export default {
    data() {
        return {
            currentTab: "Order",
            order_id: null,
            order: null,
            loading: false,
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
        items,
        order,
        ShippingMethod,
        tabs,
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
                <tabs :currentTab="currentTab" :switchTab="switchTab" />
            </b-col>
            <b-col lg="10">
                <div v-if="loading">
                    <p class="text-center">Loading</p>
                </div>
                <div v-else>
                    <order
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 'Order'"
                    />
                    <items
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 'Items'"
                    />
                    <ShippingMethod
                        :switchTab="switchTab"
                        :order="order"
                        :setOrder="setOrder"
                        v-if="currentTab == 'Shipping Method'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>
</template>
