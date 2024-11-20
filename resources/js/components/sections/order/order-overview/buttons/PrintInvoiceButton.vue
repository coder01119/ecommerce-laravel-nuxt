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
            if (new Date(this.order?.created_at) < new Date("2024.05.01")) {
                api.get(`/orders/${this.order?.id}/invoice`, {
                    responseType: "blob",
                })
                    .then((response) => {
                        const url = window.URL.createObjectURL(
                            new File(
                                [byteArray],
                                this.order.wefact_invoice_number,
                                {
                                    type: "application/pdf",
                                }
                            )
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
            } else {
                api.get(`/orders/${this.order?.id}/wefact_invoice`)
                    .then((response) => {
                        console.log("wefact response", response);

                        // Assuming response.data.Base64 is the base64 data you want to display
                        const base64Data = response.data.Base64;

                        // Check if the base64 data has a prefix such as data:application/pdf;base64,
                        // and remove it if present
                        const base64String = base64Data.startsWith(
                            "data:application/pdf;base64,"
                        )
                            ? base64Data.replace(
                                  "data:application/pdf;base64,",
                                  ""
                              )
                            : base64Data;

                        const byteCharacters = atob(base64String);
                        const byteNumbers = new Array(byteCharacters.length);
                        for (let i = 0; i < byteCharacters.length; i++) {
                            byteNumbers[i] = byteCharacters.charCodeAt(i);
                        }
                        const byteArray = new Uint8Array(byteNumbers);

                        const url = URL.createObjectURL(
                            new File(
                                [byteArray],
                                this.order.wefact_invoice_number,
                                {
                                    type: "application/pdf",
                                }
                            )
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
                    .catch((error) => {})
                    .finally(() => {
                        this.isLoading = false;
                    });
            }
        },
    },
};
</script>

<template>
    <b-button
        variant="outline-primary"
        @click="printInvoice"
        class="w-100 py-3 text-nowrap"
    >
        <div class="loader" v-if="isLoading">
            <span class="spinner-border text-light"></span>
        </div>
        <i class="ph-file-pdf align-middle"></i>
        Show Invoice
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
