<script>
export default {
    props: ["restoreModal", "setRestoreModal", "restoreData"],
    data() {
        return {
            restoreModalFlag: false,
        };
    },
    watch: {
        restoreModal() {
            this.restoreModalFlag = this.restoreModal;
        },
    },
    mounted() {},
    methods: {},
};
</script>

<template>
    <!-- restore modal -->
    <b-modal
        v-model="restoreModalFlag"
        body-class="p-md-5"
        modal-class="zoomIn"
        hide-footer
        no-close-on-backdrop
        centered
    >
        <div class="text-center">
            <div class="text-info">
                <i class="bi bi-recycle display-4"></i>
            </div>
            <div class="mt-4">
                <h3 class="mb-2">Are you sure ?</h3>
                <p class="text-muted fs-lg mx-3 mb-0">
                    Are you sure you want to restore this record ?
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
            <b-button
                type="button"
                variant="light"
                class="w-sm btn-hover"
                @click="sestoreModal(false)"
                >Close</b-button
            >
            <b-button
                type="button"
                variant="info"
                class="w-sm btn-hover"
                id="restore-record"
                @click="restoreData"
            >
                Yes, Restore It!
            </b-button>
        </div>
    </b-modal>
</template>
