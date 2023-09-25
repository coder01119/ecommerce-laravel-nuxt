<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import attributes from "../../components/sections/product/add-product/attributes.vue";
import information from "../../components/sections/product/add-product/information.vue";
import tabs from "../../components/sections/product/add-product/tabs.vue";
import gallery from "../../components/sections/product/add-product/gallery.vue";

export default {
    data() {
        return {
            currentTab: "information",
            product: {
                id: null,
            },
        };
    },
    async mounted() {},
    setup() {},
    computed: {},
    watch: {},
    methods: {
        setCurrentTab(tabName) {
            this.currentTab = tabName;
        },
        switchTab(tabName) {
            if (tabName == "information" || this.product?.id) {
                this.setCurrentTab(tabName);
            }
        },
        setProduct(data) {
            this.product = data;
            console.log("data", data);
        },
    },
    components: {
        Layout,
        PageHeader,
        attributes,
        information,
        tabs,
        gallery,
    },
};
</script>

<template>
    <Layout>
        <PageHeader
            :title="this.product.id ? 'Edit Product' : 'Add Product'"
            :items="[
                {
                    text: this.product.id ? 'Edit Product' : 'Add Product',
                    active: true,
                },
            ]"
        />

        <b-row>
            <b-col lg="2">
                <tabs :currentTab="currentTab" :switchTab="switchTab" />
            </b-col>
            <b-col lg="10">
                <information
                    :switchTab="switchTab"
                    :product="product"
                    :setProduct="setProduct"
                    v-if="currentTab == 'information'"
                />
                <attributes
                    :switchTab="switchTab"
                    :setProduct="setProduct"
                    :product="product"
                    v-if="currentTab == 'attributes'"
                />
                <gallery
                    :switchTab="switchTab"
                    :setProduct="setProduct"
                    :product="product"
                    v-if="currentTab == 'images'"
                />
            </b-col>
        </b-row>
    </Layout>
</template>
