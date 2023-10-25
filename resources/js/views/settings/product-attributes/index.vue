<script>
import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";

import attributes from "./attributes.vue";
import values from "./values.vue";

export default {
    setup() {},
    data() {
        return {
            title: "Product Attributes",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Product Attributes",
                    href: "/product-attributes",
                },
            ],
            selectedAttribute: {
                id: null,
            },
        };
    },
    async mounted() {},
    computed: {},
    watch: {},
    created() {},
    methods: {
        selectAttribute(attr) {
            this.selectedAttribute = attr;
        },
    },
    components: {
        Layout,
        PageHeader,
        attributes,
        values,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col xl="6">
                <attributes :selectAttribute="selectAttribute" />
            </b-col>
            <b-col xl="6">
                <values :selectedAttribute="selectedAttribute" />
            </b-col>
        </b-row>
    </Layout>
</template>
