<script>
export default {
    props: ["deleteModal", "setDeleteModal", "deleteData"],
    data() {
        return {
            deleteModalFlag: false,
        };
    },
    watch: {
        deleteModal() {
            this.deleteModalFlag = this.deleteModal;
        },
    },
    mounted() {},
    methods: {},
};
</script>

<template>
    <!-- delete modal -->
    <b-modal
        v-model="deleteModalFlag"
        body-class="p-md-5"
        modal-class="zoomIn"
        hide-footer
        no-close-on-backdrop
        centered
    >
        <div class="text-center">
            <div class="text-danger">
                <i class="bi bi-trash display-4"></i>
            </div>
            <div class="mt-4">
                <h3 class="mb-2">Are you sure ?</h3>
                <p class="text-muted fs-lg mx-3 mb-0">
                    Are you sure you want to remove this record ?
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
            <b-button
                type="button"
                variant="light"
                class="w-sm btn-hover"
                @click="setDeleteModal(false)"
                >Close</b-button
            >
            <b-button
                type="button"
                variant="danger"
                class="w-sm btn-hover"
                id="delete-record"
                @click="deleteData"
            >
                Yes,Delete It!
            </b-button>
        </div>
    </b-modal>
</template>
