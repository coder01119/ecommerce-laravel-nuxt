<script>
import { toast } from "vue3-toastify";
import api from "../../../../../utils/api";
import SendMissingEmailModal from "../../../../SendMissingEmailModal.vue";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            isModalOpen: false,
        };
    },
    methods: {
        toggleModal() {
            this.isModalOpen = !this.isModalOpen;
        },

        async sendEmail(items) {
            let fItems = [];

            for (const item in items) {
                fItems.push({
                    quantity: items[item].missingCount,
                    name: items[item].item.name,
                });
            }

            await api
                .post(`/orders/${this.order.id}/miss-items`, {
                    items: fItems,
                })
                .then(() => {
                    this.toggleModal();
                    toast.success("Sended Missing Items Email");
                });
        },
    },
    components: {
        SendMissingEmailModal,
    },
};
</script>

<template>
    <b-button variant="primary" size="lg" class="w-100" @click="toggleModal">
        <i class="bi bi-box2"></i>
        Missing items
    </b-button>

    <SendMissingEmailModal
        :isModalOpen="isModalOpen"
        :items="order.package_items"
        :sendEmail="sendEmail"
    />
</template>
