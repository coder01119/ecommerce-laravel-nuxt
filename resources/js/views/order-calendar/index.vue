<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import OrderCalendar from "./../../components/sections/statistics/order-calendar/index.vue";

export default {
    data() {
        return {
            title: "Order Calendar",
            items: [
                {
                    text: "Order Calendar",
                    href: "/",
                },
            ],
        };
    },
    components: {
        Layout,
        PageHeader,
        OrderCalendar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <OrderCalendar />
    </Layout>
</template>
