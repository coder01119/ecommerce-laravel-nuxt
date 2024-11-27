<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";
import DeleteModal from "../../../delete_modal.vue";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    emits: ["getOrder"],
    data() {
        return {
            histories: [],
            isAddingNote: false,
            event: {
                note: "",
            },
            submitted: false,
            deleteModal: false,
            deletingNoteId: null,
        };
    },
    watch: {
        order() {
            this.getOrderHistories();
        },
    },
    methods: {
        getOrderHistories() {
            // Create a unified schema
            this.histories = [
                ...this.order?.emails_history?.map((email) => ({
                    type: "email",
                    id: email.id,
                    order_id: email.order_id,
                    created_at: email.created_at,
                    description: ` ${email.name} email sent to ${email.receiver} `,
                })),
                ...this.order?.statuses_history?.map((status) => ({
                    type: "status",
                    id: status.id,
                    order_id: status.order_id,
                    created_at: status.created_at,
                    description: `Order status changed to ${status.order_status.name}`,
                })),
                ...this.order?.notes?.map((note) => ({
                    type: "note",
                    id: note.id,
                    user: note.user,
                    order_id: note.order_id,
                    created_at: note.created_at,
                    description: `${note.note}`,
                })),
            ];

            // Sort the histories by created_at
            this.histories = this.histories.sort((a, b) => {
                return new Date(b.created_at) - new Date(a.created_at);
            });
        },

        async saveNote() {
            this.submitted = true;
            if (this.event.note) {
                const data = {
                    note: this.event.note,
                };

                // Add customer data
                await api
                    .post(`/orders/${this.order.id}/notes`, data)
                    .then(async ({ data }) => {
                        toast.success("Added note to the order successfully.");

                        this.$emit("getOrder", this.order.id);
                        this.event.note = "";
                    })
                    .catch((error) => {
                        toast.success("Something has gone wrong");
                    })
                    .finally(() => {
                        this.submitted = false;
                        this.isAddingNote = false;
                    });
            }
        },

        async removeNote() {
            await api
                .delete(`/orders/notes/${this.deletingNoteId}`)
                .then(async ({ data }) => {
                    toast.success("Order note is deleted");

                    this.$emit("getOrder", this.order.id);
                })
                .catch((error) => {
                    toast.success("Something has gone wrong");
                })
                .finally(() => {
                    this.deleteModal = false;
                    this.deletingNoteId = null;
                });
        },

        deleteModalToggle(id) {
            this.deletingNoteId = id;
            this.deleteModal = true;
        },
    },
    components: {
        DeleteModal,
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                History ({{ histories?.length }})
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <p class="text-center" v-if="histories?.length === 0">
                No history found.
            </p>

            <b-list-group flush>
                <b-list-group-item
                    v-for="(history, index) of histories"
                    :key="index"
                    :variant="history?.order_status?.color"
                    class="d-flex align-items-center border-0"
                >
                    <div class="me-3 relative">
                        <div
                            class="bar-line"
                            v-if="index !== histories.length - 1"
                        ></div>
                        <div class="circle-line"></div>
                    </div>
                    <div class="d-flex w-100 justify-content-between gap-2">
                        <div>
                            <p class="m-0">
                                <b>{{ history?.description }} </b>
                            </p>
                            <span
                                >{{ formatDateYMD(history?.created_at) }}
                                {{ formatDateHMS(history?.created_at) }}
                                <b v-if="history?.user">
                                    {{ `by ${history.user.name}` }}
                                </b></span
                            >
                        </div>
                        <div v-if="history.type == 'note'">
                            <b-link
                                href="javascript: void(0);"
                                class="btn btn-subtle-danger btn-icon btn-sm remove-item-btn"
                                @click="deleteModalToggle(history.id)"
                            >
                                <i class="ph-trash"></i
                            ></b-link>
                        </div>
                    </div>
                </b-list-group-item>
            </b-list-group>

            <div class="mt-3">
                <div v-if="isAddingNote">
                    <b-form-textarea v-model="event.note"></b-form-textarea>
                    <div class="d-flex mt-3 gap-3">
                        <b-button
                            variant="danger"
                            @click="isAddingNote = false"
                        >
                            Cancel
                        </b-button>
                        <b-button variant="primary" @click="saveNote">
                            Save
                        </b-button>
                    </div>
                </div>
                <b-button
                    v-else
                    variant="primary"
                    class="mt-2"
                    @click="isAddingNote = true"
                >
                    Add note
                </b-button>
            </div>
        </b-card-body>
    </b-card>

    <DeleteModal :delete-data="removeNote" :delete-modal="deleteModal" />
</template>
