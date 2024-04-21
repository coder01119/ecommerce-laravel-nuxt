<script>
export default {
    props: {
        getOrder: {
            type: Function,
            required: true,
        },
        order_id: {
            type: String,
            required: true,
        },
        histories: {
            type: Array,
            required: true,
        },
    },
    data() {
        return {
            showCount: 5,
            isLoading: false,
        };
    },
    computed: {
        sortedHistories() {
            return this.histories?.sort(
                (a, b) => new Date(b.created_at) - new Date(a.created_at)
            );
        },
    },
    methods: {
        getWefactStatusNameByID(code) {
            switch (code) {
                case 0:
                    return "Concept factuur";
                case 2:
                    return "Verzonden";
                case 3:
                    return "Deels betaald";
                case 4:
                    return "Betaald";
                case 8:
                    return "Creditfactuur";
                case 9:
                    return "Vervallen";
                default:
                    return "Unknown";
            }
        },
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                <p class="mt-3 mb-0">
                    Wefact Invoice History ({{ histories?.length }})
                </p>
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <p class="text-center" v-if="histories?.length === 0">
                No invoice history found.
            </p>

            <b-list-group flush>
                <b-list-group-item
                    v-for="(history, index) of sortedHistories?.slice(
                        0,
                        showCount
                    )"
                    :key="index"
                    class="p-2"
                >
                    <a
                        :href="`https://www.mijnwefact.nl/facturen/bekijken/${history?.identifier}`"
                        target="_blank"
                    >
                        <div
                            class="d-flex justify-content-between align-items-center"
                        >
                            <div>
                                <p class="text-black m-0">
                                    {{ history?.invoice_code }}
                                </p>
                                <p class="text-black m-0">
                                    {{
                                        getWefactStatusNameByID(history?.status)
                                    }}
                                </p>
                            </div>
                            <div style="text-align: right">
                                <p class="m-0 w-100">
                                    {{ formatDateYMD(history?.created_at) }}
                                </p>
                                <p class="m-0 w-100">
                                    {{ formatDateHMS(history?.created_at) }}
                                </p>
                            </div>
                        </div>
                    </a>
                </b-list-group-item>
            </b-list-group>
            <div class="d-flex justify-content-between align-items-center">
                <p class="px-4 m-0">
                    {{
                        showCount > histories?.length
                            ? histories?.length
                            : showCount
                    }}
                    / {{ histories?.length }}
                </p>

                <b-button
                    v-if="histories?.length > showCount"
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
