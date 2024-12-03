<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

export default {
    data: {
        title: "Handle order",
        isLoading: false,
        items: [
            {
                text: "Products",
                href: "/",
            },
            {
                text: "Guides",
                active: true,
            },
        ],
        isMapOpen: false,
    },
    components: {
        Layout,
        PageHeader,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row> </b-row>

        <LoadingIndicator :isLoading="isLoading" />
    </Layout>
</template>
