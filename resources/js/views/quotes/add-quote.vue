<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/quote/add-quote/tabs.vue";
import Information from "../../components/sections/quote/add-quote/Information.vue";
import Products from "../../components/sections/quote/add-quote/Products.vue";
import api from "../../utils/api";
import Coupons from "../../components/sections/quote/add-quote/Coupons.vue";
import Bundles from "../../components/sections/quote/add-quote/Bundles.vue";

export default {
    data() {
        return {
            currentTab: "information",
            quote_id: null,
            token: null,
            quote: null,
            loading: false,
            isLoading: false,

            tabs: [
                {
                    name: "Information",
                    slug: "information",
                    icon: "ph-house",
                    dataRequire: true,
                    component: Information,
                },
                {
                    name: "Products",
                    slug: "products",
                    icon: "ph-dots-nine",
                    component: Products,
                },
                {
                    name: "Bundles",
                    slug: "bundles",
                    icon: "ph-package",
                    component: Bundles,
                },
                {
                    name: "Coupons",
                    slug: "coupons",
                    icon: "ph-percent",
                    component: Coupons,
                },
            ],
        };
    },
    async mounted() {
        this.quote_id = this.$route.params.quote_id;
        if (this.$route.params?.step) {
            this.currentTab = this.$route.params.step;
        }

        // Get token from query string
        this.token = this.$route.query.token;
    },
    setup() {},
    computed: {},
    watch: {
        quote_id() {
            if (this.quote_id && this.token) {
                this.getQuote(this.quote_id, this.token);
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
            if (tabName == "quote" || this.quote?.id) {
                this.$router.push(
                    `/quote/${this.quote.id}/edit/${tabName}?token=${this.token}`
                );
            }
        },
        setQuote(data) {
            this.quote = data;
            console.log("data", data);
        },
        setLoading(value) {
            this.isLoading = value;
        },
        async getQuote(quote_id, token) {
            this.loading = true;
            await api
                .get(`/quotes/${quote_id}?token=${token}`)
                .then(({ data }) => {
                    this.setQuote(data);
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
        Products,
        Information,
        Tabs,
        Coupons,
        Bundles,
    },
};
</script>

<template>
    <Layout>
        <PageHeader
            :title="this.quote?.id ? 'Edit Quote' : 'Add Quote'"
            :items="[
                {
                    text: 'Quote',
                    href: '/quotes',
                },
                {
                    text: this.quote?.id ? 'Edit Quote' : 'Add Quote',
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
                <div v-if="!loading">
                    <Information
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'information'"
                    />
                    <Products
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'products'"
                    />
                    <Bundles
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'bundles'"
                    />
                    <Coupons
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'coupons'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>

    <LoadingIndicator :isLoading="isLoading" />
</template>
