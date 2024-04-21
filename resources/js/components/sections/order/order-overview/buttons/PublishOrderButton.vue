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
        publishOrder() {
            this.isLoading = true;
            api.post(`/orders/${this.order?.id}/publish`)
                .then(({ data }) => {
                    toast.success(data.message);
                    this.getOrder(this.order_id);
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
        variant="primary"
        @click="publishOrder"
        v-if="!order?.is_published"
    >
        <i class="ph-paw-print align-middle me-1"></i>
        Publish
    </b-button>
</template>
