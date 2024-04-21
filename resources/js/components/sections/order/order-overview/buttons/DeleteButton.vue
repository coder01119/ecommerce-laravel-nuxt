<script>
import { toast } from "vue3-toastify";
import api from "../../../../../utils/api";
import DeleteModal from "../../../../delete_modal.vue";
import RestoreModal from "../../../../restore_modal.vue";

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
            deleteModal: false,
            order_id: null,
            restoreModal: false,
        };
    },
    methods: {
        deleteModalToggle(data) {
            this.order_id = data.id;
            this.deleteModal = true;
        },
        restoreModalToggle(data) {
            this.order_id = data.id;
            this.restoreModal = true;
        },
        restoreData() {
            if (this.order_id) {
                // Add customer data
                api.post(`/orders/${this.order_id}/restore`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getOrder(this.order_id);
                        this.restoreModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
        deleteData() {
            if (this.order_id) {
                // Add customer data
                api.delete(`/orders/${this.order_id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getOrder(this.order_id);
                        this.deleteModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
    },
    components: {
        DeleteModal,
        RestoreModal,
    },
};
</script>

<template>
    <b-button
        variant="danger"
        @click="deleteModalToggle(order)"
        v-if="!order?.deleted_at"
    >
        <i class="ph-trash align-middle me-1"></i>
        Delete
    </b-button>
    <b-button variant="info" @click="restoreModalToggle(order)" v-else>
        <i class="ph-clock-clockwise align-middle me-1"></i>
        Restore
    </b-button>

    <DeleteModal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
    <RestoreModal
        :restore-data="restoreData"
        :restore-modal="restoreModal"
        :set-restore-modal="setrestoreModal"
    />
</template>
