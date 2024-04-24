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
        updateWefactInvoice() {
            this.isLoading = true;

            api.post(`/orders/${this.order?.id}/wefact_invoice`)
                .then(({ data }) => {
                    console.log("Success", data);
                    toast.success("WeFact invoice updated successfully.");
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
        variant="outline-primary"
        title="Update WeFact Invoice"
        @click="updateWefactInvoice"
        :disabled="isLoading"
        class="w-100 py-1"
        style="position: relative"
    >
        <div class="loader" v-if="isLoading">
            <span class="spinner-border text-light"></span>
        </div>
        <i class="ph-arrows-clockwise align-middle"></i>
        <div style="line-height: 17px">Update <br />Invoice</div>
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
