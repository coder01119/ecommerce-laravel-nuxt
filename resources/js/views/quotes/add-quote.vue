<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Tabs from "../../components/sections/quote/add-quote/tabs.vue";
import Customer from "../../components/sections/quote/add-quote/Customer.vue";
import Products from "../../components/sections/quote/add-quote/Products.vue";
import api from "../../utils/api";

export default {
    data() {
        return {
            currentTab: "customer",
            quote_id: null,
            quote: null,
            loading: false,
            isLoading: false,

            tabs: [
                {
                    name: "Customer",
                    slug: "customer",
                    icon: "ph-house",
                    dataRequire: true,
                    component: Customer,
                },
                {
                    name: "Products",
                    slug: "products",
                    icon: "ph-dots-nine",
                    component: Products,
                },
            ],
        };
    },
    async mounted() {
        this.quote_id = this.$route.params.quote_id;
        if (this.$route.params?.step) {
            this.currentTab = this.$route.params.step;
        }
    },
    setup() {},
    computed: {},
    watch: {
        quote_id() {
            if (this.quote_id) {
                this.getQuote(this.quote_id);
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
                this.$router.push(`/quote/${this.quote.id}/edit/${tabName}`);
            }
        },
        setQuote(data) {
            this.quote = data;
            console.log("data", data);
        },
        setLoading(value) {
            this.isLoading = value;
        },
        async getQuote(quote_id) {
            this.loading = true;
            await api
                .get(`/quotes/${quote_id}`)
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
        Customer,
        Tabs,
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
                    :overviewLink="'/quote/' + quote_id + '/view'"
                />
            </b-col>
            <b-col lg="10">
                <div v-if="!loading">
                    <Customer
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'customer'"
                    />
                    <Products
                        :switchTab="switchTab"
                        :quote="quote"
                        :setQuote="setQuote"
                        :setLoading="setLoading"
                        v-if="currentTab == 'products'"
                    />
                </div>
            </b-col>
        </b-row>
    </Layout>

    <LoadingIndicator :isLoading="isLoading" />
</template>
