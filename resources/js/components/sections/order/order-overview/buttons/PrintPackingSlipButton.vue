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
        variant: {
            type: String,
            default: "primary",
        },
        class: {
            type: String,
            default: "",
        },
    },
    data() {
        return {
            isLoading: false,
        };
    },
    methods: {
        printPackingSlip() {
            this.isLoading = true;
            api.get(`/orders/${this.order?.id}/packingslip`, {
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
        :class="class"
        class="text-nowrap"
        :variant="variant"
        @click="printPackingSlip"
    >
        <i class="ph-file-pdf align-middle me-1"></i>
        Packing Slip
    </b-button>
</template>
