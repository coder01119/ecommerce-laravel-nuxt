<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import attributes from "./attributes.vue";
import values from "./values.vue";

import axios from "axios";
import { toast } from "vue3-toastify";

// Editors
import { reactive } from "vue";

export default {
    setup() {},
    data() {
        return {
            title: "Attributes",
            items: [
                {
                    text: "Product",
                    href: "/",
                },
                {
                    text: "Attributes",
                    href: "/",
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
            console.log("attr", attr);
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
