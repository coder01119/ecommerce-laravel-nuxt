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
        printInvoice() {
            this.isLoading = true;
            api.get(`/orders/${this.order?.id}/invoice`, {
                responseType: "blob",
            })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data], { type: "application/pdf" })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {
                    // Handle error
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
        @click="printInvoice"
        class="w-100 py-1"
    >
        <div class="loader" v-if="isLoading">
            <span class="spinner-border text-light"></span>
        </div>
        <i class="ph-file-pdf align-middle"></i>
        <div style="line-height: 17px">Invoice<br />(Old)</div>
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
