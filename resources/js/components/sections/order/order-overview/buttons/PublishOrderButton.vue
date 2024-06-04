<script>
import { toast } from "vue3-toastify";
import api from "../../../../../utils/api";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
        getOrder: {
            type: Function,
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
                    toast.success("Order published successfully.");
                    this.getOrder(this.order?.id);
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
        <div class="loader" v-if="isLoading">
            <span class="spinner-border text-light"></span>
        </div>
        <i class="ph-paw-print align-middle me-1"></i>
        Publish
    </b-button>
</template>

<style scoped>
.loader {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: rgba(211, 211, 211, 0.5);
    z-index: 1;
}
</style>
