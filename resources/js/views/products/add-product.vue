<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import attributes from "../../components/sections/product/add-product/attributes.vue";
import information from "../../components/sections/product/add-product/information.vue";
import tabs from "../../components/sections/product/add-product/tabs.vue";
import gallery from "../../components/sections/product/add-product/gallery.vue";
import api from "../../utils/api";

export default {
    data() {
        return {
            currentTab: "information",
            product_id: null,
            product: null,
            loading: false,
        };
    },
    async mounted() {
        this.product_id = this.$route.params.product_id;
    },
    setup() {},
    computed: {},
    watch: {
        product_id() {
            console.log("this product_id", this.product_id);
            if (this.product_id) {
                this.getProduct(this.product_id);
            }
        },
    },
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
        async getProduct(product_id) {
            this.loading = true;
            await api
                .get("/products/" + product_id)
                .then(({ data }) => {
                    this.event = data;
                    this.setProduct(data);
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
            :title="this.product?.id ? 'Edit Product' : 'Add Product'"
            :items="[
                {
                    text: 'Product',
                    href: '/products',
                },
                {
                    text: this.product?.id ? 'Edit Product' : 'Add Product',
                    active: true,
                },
            ]"
        />

        <b-row>
            <b-col lg="2">
                <tabs :currentTab="currentTab" :switchTab="switchTab" />

                <router-link
                    :to="`/product/${product_id}/view`"
                    class="btn btn-secondary w-100"
                >
                    <i class="ph-eye me-1 align-middle"></i>
                    Overview
                </router-link>
            </b-col>
            <b-col lg="10">
                <div v-if="loading">
                    <p class="text-center">Loading</p>
                </div>
                <div v-else>
                    <information
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'information'"
                    />
                    <attributes
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'attributes'"
                    />
                    <gallery
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'images'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>
</template>
