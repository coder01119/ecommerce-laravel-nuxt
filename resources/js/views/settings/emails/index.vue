<script>
import { SimpleBar } from "simplebar-vue3";
import { toast } from "vue3-toastify";

import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import delete_modal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";

export default {
    data() {
        return {
            title: "Emails",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Emails",
                    href: "/settings/emails",
                },
            ],
            emailTemplates: [
                {
                    title: "Order Created",
                    slug: "order-created",
                },
                {
                    title: "Order Created(Admin)",
                    slug: "order-created-admin",
                },
                {
                    title: "Order Onderweg(POST NL)",
                    slug: "order-completed-postnl",
                },
                {
                    title: "Order Onderweg(Afhalen)",
                    slug: "order-onderweg-afhalen",
                },
                {
                    title: "Order Onderweg(Other)",
                    slug: "order-completed-other",
                },
                {
                    title: "Return Appointment Reminder (Afhalen)",
                    slug: "return-appointment-reminder",
                },
                {
                    title: "Order Gecontroleerd",
                    slug: "order-gecontroleerd",
                },
                {
                    title: "Missing Payment",
                    slug: "missing-payment",
                },
                {
                    title: "Quote Created",
                    slug: "quote-created",
                },
                {
                    title: "Confirm Quote Requet",
                    slug: "confirm-quote-request",
                },
                {
                    title: "Interested in Product",
                    slug: "interested-in-product",
                },
                {
                    title: "Maak een afhaalafspraak Herinnering! (Afhalen)",
                    slug: "pickup-appoinment-reminder",
                },
                {
                    title: "Maak een afhaalafspraak (Afhalen)",
                    slug: "pickup-appoinment",
                },
                {
                    title: "Return Items",
                    slug: "return-items",
                },
            ],
            selectedEmailTemplate: null,
            renderedTemplate: null,
        };
    },
    async mounted() { },
    computed: {},
    watch: {
        selectedEmailTemplate() {
            this.getEmailTemplate();
        },
    },
    created() { },
    methods: {
        async getEmailTemplate() {
            if (this.selectedEmailTemplate?.slug) {
                this.renderedTemplate = null;
                await api
                    .get(`/emails/${this.selectedEmailTemplate?.slug}/template`)
                    .then(({ data }) => {
                        console.log("data", data);
                        this.renderedTemplate = data.template;
                    })
                    .catch(({ response: { data } }) => { })
                    .finally(() => { });
            }
        },
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="justify-content-start">
            <b-col :xxl="3">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">Email Templates</h5>
                        </b-row>

                        <b-row class="mt-2">
                            <b-col lg="12">
                                <div class="my-2 py-3 px-3 border cursor-pointer"
                                    v-for="emailTemplate in emailTemplates" @click="
                                        this.selectedEmailTemplate =
                                        emailTemplate
                                        " :class="{
                                            'bg-blue text-white':
                                                selectedEmailTemplate?.slug ==
                                                emailTemplate?.slug,
                                        }">
                                    <p class="m-0">
                                        <i class="mdi mdi-email"></i>
                                        {{ emailTemplate.title }}
                                    </p>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col :xxl="9">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">
                                <span v-if="selectedEmailTemplate">
                                    (
                                    {{ selectedEmailTemplate?.title }}
                                    )
                                </span>
                                Email Template
                            </h5>
                            <div class="mt-2">
                                <div v-html="renderedTemplate"></div>
                            </div>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>
</template>

<style>
.bg-blue {
    background-color: #4772fa;
}
</style>
