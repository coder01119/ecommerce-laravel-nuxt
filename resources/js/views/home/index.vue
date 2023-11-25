<script>
import Layout from "../../layouts/main.vue";

import OrderVolume from "./../../components/sections/statistics/order-volume/index.vue";
import OrderStatistics from "./../../components/sections/statistics/order-statistics/index.vue";
import PopularProducts from "./../../components/sections/statistics/popular-products/index.vue";
import OrderStatuses from "./../../components/sections/statistics/order-statuses/index.vue";

export default {
    data() {
        return {};
    },
    components: {
        Layout,
        OrderVolume,
        OrderStatistics,
        PopularProducts,
        OrderStatuses,
    },
};
</script>

<template>
    <Layout>
        <b-row>
            <b-col sm="9">
                <OrderStatistics />
                <OrderVolume />
            </b-col>
            <b-col sm="3">
                <OrderStatuses />
                <PopularProducts />
            </b-col>
        </b-row>
    </Layout>
</template>
