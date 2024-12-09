<script>
import PageHeader from "../../components/page-header.vue";
import Layout from "../../layouts/main.vue";

import OrderVolume from "./../../components/sections/statistics/order-volume/index.vue";
import OrderStatistics from "./../../components/sections/statistics/order-statistics/index.vue";
import ProductVolume from "./../../components/sections/statistics/product-volume/index.vue";
import PopularProducts from "./../../components/sections/statistics/popular-products/index.vue";

export default {
    data() {
        return {
            title: "Statistics",
            items: [
                {
                    text: "Ecommerce",
                    href: "/",
                },
                {
                    text: "Statistics",
                    active: true,
                },
            ],
        };
    },
    components: {
        Layout,
        OrderStatistics,
        OrderVolume,
        PopularProducts,
        ProductVolume,
        PageHeader,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col sm="12">
                <OrderStatistics />
                <OrderVolume />
            </b-col>
            <b-col sm="12" md="6" lg="8">
                <ProductVolume />
            </b-col>
            <b-col sm="12" md="6" lg="4">
                <PopularProducts />
            </b-col>
        </b-row>
    </Layout>
</template>
