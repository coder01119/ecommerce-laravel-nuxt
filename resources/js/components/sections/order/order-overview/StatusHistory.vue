<script>
export default {
    props: {
        statuses: {
            type: Array,
            required: true,
        },
    },
    data() {
        return {
            showCount: 5,
        };
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                Order Status History ({{ statuses?.length }})
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <p class="text-center" v-if="statuses?.length === 0">
                No invoice history found.
            </p>

            <b-list-group flush>
                <b-list-group-item
                    v-for="(history, index) of statuses?.slice(0, showCount)"
                    :key="index"
                    :variant="history?.order_status?.color"
                    class="p-2"
                >
                    <div
                        class="d-flex justify-content-between align-items-center"
                    >
                        <div
                            class="d-flex justify-content-start align-items-center gap-2"
                        >
                            <div
                                :style="{
                                    background: history?.order_status?.color,
                                }"
                                style="
                                    width: 20px;
                                    height: 20px;
                                    border-radius: 50%;
                                "
                            ></div>
                            <span>{{ history?.order_status?.name }}</span>
                        </div>
                        <span class="text-end">
                            {{ formatDateYMD(history?.updated_at) }}
                            <br />
                            {{ formatDateHMS(history?.updated_at) }}
                        </span>
                    </div>
                </b-list-group-item>
            </b-list-group>
            <div class="d-flex justify-content-between align-items-center">
                <p class="px-4 m-0">
                    {{
                        showCount > statuses?.length
                            ? statuses?.length
                            : showCount
                    }}
                    / {{ statuses?.length }}
                </p>

                <b-button
                    v-if="statuses?.length > showCount"
                    @click="showCount += 5"
                    variant="link"
                    class="text-decoration-none"
                >
                    Show More
                </b-button>

                <b-button
                    v-if="
                        histories?.length > 5 && histories?.length < showCount
                    "
                    @click="showCount = 5"
                    variant="link"
                    class="text-decoration-none"
                >
                    Show Less
                </b-button>
            </div>
        </b-card-body>
    </b-card>
</template>
