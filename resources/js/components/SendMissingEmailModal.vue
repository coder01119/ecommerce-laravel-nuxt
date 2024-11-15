<script>
export default {
    props: ["isModalOpen", "items", "sendEmail"],
    data() {
        return {
            isOpen: false,
            missingItems: {},
        };
    },
    watch: {
        isModalOpen() {
            this.isOpen = this.isModalOpen;
        },
    },
    mounted() {},
    methods: {
        addMissingItem(item) {
            this.missingItems[item.id] = {
                missingCount: 1,
                item: item,
            };
        },

        removeMissingItem(item) {
            delete this.missingItems[item.item.id];
        },
    },
};
</script>

<template>
    <b-modal
        v-model="isOpen"
        modal-class="zoomIn"
        hide-footer
        no-close-on-backdrop
        centered
    >
        <div>
            <label class="form-label mb-0"> Choose missing items </label>
            <div>
                <template v-for="item in items" :key="item.id">
                    <div
                        @click="addMissingItem(item)"
                        v-if="!missingItems[item.id]"
                        class="border-bottom"
                    >
                        <div
                            class="product-item d-flex align-items-center gap-2 py-3"
                        >
                            <div class="flex-grow-1">
                                <h6 class="fs-md">
                                    {{ item.name }}
                                </h6>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <label class="form-label mt-4 mb-0"> Missed items </label>
            <div>
                <div
                    v-for="item in missingItems"
                    :key="item.item.id"
                    class="border-bottom"
                >
                    <div
                        class="product-item d-flex align-items-stretch gap-2 py-3"
                    >
                        <div class="flex-grow-1">
                            <h6 class="fs-md">
                                {{ item.item.name }}
                            </h6>
                        </div>
                        <div>
                            <b-form-input
                                class="h-100 w-100 fs-2xl text-center"
                                type="number"
                                :max="item.item.quantity"
                                v-model="item.missingCount"
                            />
                        </div>
                        <div>
                            <b-button
                                variant="danger"
                                @click="removeMissingItem(item)"
                                size="lg"
                                ><i class="ph-trash align-middle me-1"></i
                            ></b-button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <b-button variant="success" @click="sendEmail(missingItems)">
                Send email
            </b-button>
        </div>
    </b-modal>
</template>
