<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/product/add-product/tabs.vue";

import Information from "../../components/sections/product/add-product/information.vue";
import Attributes from "../../components/sections/product/add-product/attributes.vue";
import Gallery from "../../components/sections/product/add-product/gallery.vue";
import PackingItems from "../../components/sections/product/add-product/packing_items.vue";
import ReserveItems from "../../components/sections/product/add-product/reserve_items.vue";
import UpsellProducts from "../../components/sections/product/add-product/upsell_products.vue";

import api from "../../utils/api";
import Prices from "../../components/sections/product/add-product/prices.vue";
import ChildrenProducts from "../../components/sections/product/add-product/children_products.vue";
import Sale from "../../components/sections/product/add-product/sale.vue";

export default {
    data() {
        return {
            currentTab: "information",
            product_id: null,
            product: null,
            loading: false,
            tabs: [
                {
                    name: "Information",
                    slug: "information",
                    icon: "ph-house",
                    dataRequire: true,
                },
                {
                    name: "Attributes",
                    slug: "attributes",
                    icon: "ph-dots-nine",
                },
                {
                    name: "Images",
                    slug: "images",
                    icon: "ph-image",
                },
                {
                    name: "Prices",
                    slug: "prices",
                    icon: "ph-currency-circle-dollar",
                },
                {
                    name: "Sale",
                    slug: "sale",
                    icon: "ph-tag",
                },
                {
                    name: "Chidlren Products",
                    slug: "children_products",
                    icon: "ph-archive",
                },
                {
                    name: "Packing Items",
                    slug: "packing_items",
                    icon: "ph-package",
                },
                {
                    name: "Reserve Items",
                    slug: "reserve_items",
                    icon: "ph-arrows-clockwise",
                },
                {
                    name: "Upsell Products",
                    slug: "upsell_products",
                    icon: "ph-archive",
                },
            ],
        };
    },
    async mounted() {
        this.product_id = this.$route.params.product_id;
        if (this.$route.params?.step) {
            this.currentTab = this.$route.params.step;
        }
    },
    setup() {},
    computed: {},
    watch: {
        product_id() {
            if (this.product_id) {
                this.getProduct(this.product_id);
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
            if (tabName == "information" || this.product?.id) {
                // this.setCurrentTab(tabName);
                this.$router.push(
                    `/product/${this.product.id}/edit/${tabName}`
                );
            }
        },
        setProduct(data) {
            this.product = data;
        },
        async getProduct(product_id) {
            this.loading = true;
            await api
                .get("/products/" + product_id)
                .then(({ data }) => {
                    this.event = data;
                    this.setProduct(data);
                })
                .catch(({ response: { data, status } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
    },
    components: {
        Layout,
        PageHeader,
        Tabs,
        Information,
        Attributes,
        Gallery,
        ChildrenProducts,
        PackingItems,
        ReserveItems,
        UpsellProducts,
        Prices,
        Sale,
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
                <Tabs
                    :tabs="tabs"
                    :currentTab="currentTab"
                    :switchTab="switchTab"
                    :overviewLink="'/product/' + product_id + '/view'"
                />
            </b-col>
            <b-col lg="10">
                <div v-if="loading">
                    <p class="text-center">Loading</p>
                </div>
                <div v-else>
                    <Information
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'information'"
                    />
                    <Attributes
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'attributes'"
                    />
                    <Gallery
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'images'"
                    />
                    <Prices
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'prices'"
                    />
                    <Sale
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'sale'"
                    />
                    <ChildrenProducts
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'children_products'"
                    />
                    <PackingItems
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'packing_items'"
                    />
                    <ReserveItems
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'reserve_items'"
                    />
                    <UpsellProducts
                        :switchTab="switchTab"
                        :product="product"
                        :setProduct="setProduct"
                        v-if="currentTab == 'upsell_products'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>
</template>
