<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            selectedEmailTemplate: null,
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
                    title: "Order Completed",
                    slug: "order-completed-postnl",
                },
                {
                    title: "Missing Payment",
                    slug: "missing-payment",
                },
                {
                    title: "Ready to Pick Up",
                    slug: "pickup-ready",
                },
                {
                    title: "Return Items",
                    slug: "return-items",
                },
            ],
            isLoading: false,
        };
    },
    methods: {
        async sendEmail() {
            if (this.selectedEmailTemplate) {
                this.isLoading = true;
                await api
                    .post(
                        `/orders/${this.order.id}/email/${this.selectedEmailTemplate}/send`
                    )
                    .then(({ data }) => {
                        toast.success("Email sent successfully", "success");
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {
                        this.isLoading = false;
                    });
            }
        },
    },
};
</script>

<template>
    <b-card no-body class="">
        <b-card-body class="d-flex gap-3">
            <div class="flex-grow-1">
                <b-card-title title-tag="h6" class="mb-3">
                    Send Email
                </b-card-title>

                <div class="d-flex gap-3">
                    <b-form-select
                        v-model="selectedEmailTemplate"
                        aria-label="Default select example"
                    >
                        <option :value="null">Select Email Template</option>
                        <option
                            v-for="email in emailTemplates"
                            :key="email.slug"
                            :value="email.slug"
                        >
                            {{ email.title }}
                        </option>
                    </b-form-select>

                    <b-button
                        @click="sendEmail"
                        variant="primary"
                        class="text-nowrap"
                        :disabled="!selectedEmailTemplate || isLoading"
                    >
                        <span v-if="isLoading">
                            <b-spinner small></b-spinner>
                        </span>
                        <span v-else>Send</span>
                    </b-button>
                </div>
            </div>
        </b-card-body>
    </b-card>
</template>
