<script>
import { toast } from "vue3-toastify";
import api from "../../../../../utils/api";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            isLoading: false,
        };
    },
    methods: {
        sendOrderToSjoeff() {
            this.isLoading = true;
            api.post(`/orders/${this.order?.id}/publish/sjoeff`)
                .then(({ data }) => {
                    toast.success(data.message);
                })
                .catch(({ response: { data } }) => {
                    console.log("Error", data);
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
    },
};
</script>

<template>
    <b-button
        variant="outline-primary"
        @click="sendOrderToSjoeff"
        :disabled="isLoading"
        class="px-2 py-1 m-0 d-flex align-items-center"
        title="Send order to Sjoeff"
    >
        <img
            src="https://sjoeff.nl/favicon.png"
            alt=""
            width="20"
            style="margin-left: -5px"
        />
        <span
            v-if="isLoading"
            role="status"
            class="spinner-border spinner-border-sm mx-2"
            style="margin-bottom: -3px"
        ></span>
        <span v-else>Sjoeff</span>
    </b-button>
</template>
