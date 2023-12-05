<script>
import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";

import ShippingMethods from "./shipping_methods.vue";
import PackingItems from "./packing_items.vue";

export default {
    setup() {},
    data() {
        return {
            title: "Shipping Methods",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Shipping Methods",
                    href: "/shipping-methods",
                },
            ],
            selectedMethod: {
                id: null,
            },
        };
    },
    async mounted() {},
    computed: {},
    watch: {},
    created() {},
    methods: {
        selectMethod(attr) {
            this.selectedMethod = attr;
        },
    },
    components: {
        Layout,
        PageHeader,
        ShippingMethods,
        PackingItems,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col xl="7">
                <ShippingMethods :selectMethod="selectMethod" />
            </b-col>
            <b-col xl="5">
                <PackingItems :selectedMethod="selectedMethod" />
            </b-col>
        </b-row>
    </Layout>
</template>
