<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            histories: [],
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
            ];

            // Sort the histories by created_at
            this.histories = this.histories.sort((a, b) => {
                return new Date(b.created_at) - new Date(a.created_at);
            });
        },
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
                    <div>
                        <p class="m-0">
                            <b>{{ history?.description }} </b>
                        </p>
                        <span
                            >{{ formatDateYMD(history?.created_at) }}
                            {{ formatDateHMS(history?.created_at) }}</span
                        >
                    </div>
                </b-list-group-item>
            </b-list-group>
        </b-card-body>
    </b-card>
</template>

<style>
.circle-line {
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background-color: white;
    border: 3px solid var(--tb-vertical-menu-bg);
    z-index: 10;
    position: relative;
}

.bar-line {
    width: 3px;
    height: 100%;
    background-color: var(--tb-vertical-menu-bg);
    position: absolute;
    top: 50%;
    left: 23px;
    z-index: 3;
}
</style>
