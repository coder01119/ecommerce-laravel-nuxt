<script>
import api from "../../../../utils/api";

export default {
    data() {
        return {
            statuses: [],
        };
    },
    async mounted() {
        this.getOrderStatuses();
    },
    computed: {
        total() {
            let countSum = 0;

            for (let key in this.statuses) {
                countSum += this.statuses[key].count;
            }
            console.log(countSum);
            return countSum;
        },
    },
    watch: {},
    methods: {
        async getOrderStatuses() {
            await api
                .post("/orders/order_statuses_with_count")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: {} }) => {})
                .finally(() => {});
        },
    },
    components: {},
};
</script>

<template>
    <b-row>
        <b-col xl="12">
            <b-card no-body>
                <b-card-header class="d-flex align-items-center">
                    <b-card-title title-tag="h5" class="mb-0 flex-grow-1"
                        >Orders Status
                    </b-card-title>
                </b-card-header>
                <b-card-body>
                    <!-- <div class="mb-3 pb-1 text-center">
                        <h6 class="mb-0">01 Jan, 2022 - 01 Jan, 2023</h6>
                    </div> -->

                    <b-row
                        class="align-items-center mb-3"
                        v-for="status of statuses"
                    >
                        <b-col lg="6">
                            <div class="hstack gap-2">
                                <p class="mb-0 flex-grow-1">
                                    {{ status.name }}
                                </p>
                                <h6 class="mb-0">{{ status.count }}</h6>
                            </div>
                        </b-col>
                        <b-col lg="6">
                            <div
                                class="progress animated-progress"
                                role="progressbar"
                                aria-label="Basic example"
                                aria-valuenow="0"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >
                                <div
                                    class="progress-bar progress-bar-striped progress-bar-animated"
                                    :style="{
                                        backgroundColor: status.color,
                                        width:
                                            (
                                                (status.count / total) *
                                                100
                                            ).toFixed(2) + '%',
                                    }"
                                ></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>
</template>
