<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/bundle/add-bundle/tabs.vue";

import Information from "../../components/sections/bundle/add-bundle/information.vue";
import Products from "../../components/sections/bundle/add-bundle/products.vue";

import api from "../../utils/api";
import UpsellProducts from "../../components/sections/bundle/add-bundle/upsell_products.vue";

export default {
    data() {
        return {
            currentTab: "information",
            bundle_id: null,
            bundle: null,
            loading: false,
            tabs: [
                {
                    name: "Information",
                    slug: "information",
                    icon: "ph-house",
                    dataRequire: true,
                },
                {
                    name: "Products",
                    slug: "products",
                    icon: "ph-dots-nine",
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
        this.bundle_id = this.$route.params.bundle_id;
        if (this.$route.params?.step) {
            this.currentTab = this.$route.params.step;
        }
    },
    setup() {},
    computed: {},
    watch: {
        bundle_id() {
            if (this.bundle_id) {
                this.getBundle(this.bundle_id);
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
            if (tabName == "information" || this.bundle?.id) {
                // this.setCurrentTab(tabName);
                this.$router.push(`/bundle/${this.bundle.id}/edit/${tabName}`);
            }
        },
        setBundle(data) {
            this.bundle = data;
        },
        async getBundle(bundle_id) {
            this.loading = true;
            await api
                .get("/bundles/" + bundle_id)
                .then(({ data }) => {
                    this.event = data;
                    this.setBundle(data);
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
        Products,
        UpsellProducts,
    },
};
</script>

<template>
    <Layout>
        <PageHeader
            :title="this.bundle?.id ? 'Edit Bundle' : 'Add Bundle'"
            :items="[
                {
                    text: 'Bundle',
                    href: '/bundles',
                },
                {
                    text: this.bundle?.id ? 'Edit Bundle' : 'Add Bundle',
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
                />
            </b-col>
            <b-col lg="10">
                <div v-if="loading">
                    <p class="text-center">Loading</p>
                </div>
                <div v-else>
                    <Information
                        :switchTab="switchTab"
                        :bundle="bundle"
                        :setBundle="setBundle"
                        v-if="currentTab == 'information'"
                    />
                    <Products
                        :switchTab="switchTab"
                        :bundle="bundle"
                        :setBundle="setBundle"
                        v-if="currentTab == 'products'"
                    />
                    <UpsellProducts
                        :switchTab="switchTab"
                        :bundle="bundle"
                        :setBundle="setBundle"
                        v-if="currentTab == 'upsell_products'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>
</template>
