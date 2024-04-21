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
        sendMissingPaymentInvoiceEmail() {
            this.isLoading = true;
            api.post(`/orders/${this.order?.id}/email/missing_payment_invoice`)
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
        variant="primary"
        @click="sendMissingPaymentInvoiceEmail"
        class="w-100 py-1"
    >
        <div class="loader" v-if="isLoading">
            <span class="spinner-border text-light"></span>
        </div>
        <i class="ph-envelope align-middle me-1"></i>
        <div style="line-height: 17px">Resend <br />Invoice</div>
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
