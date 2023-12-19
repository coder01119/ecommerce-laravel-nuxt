<script>
import { CountTo } from "vue3-count-to";
import api from "../../../../utils/api";

export default {
    props: [],
    data() {
        return {
            data: {},
        };
    },
    async mounted() {
        this.getOrderStatistics();
    },
    setup() {},
    computed: {},
    watch: {},
    methods: {
        getOrderStatistics() {
            this.isLoading = true;

            api.get(`statistics/orders`)
                .then(({ data }) => {
                    this.data = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        formatPriceToEUR(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
        calculatePercent(oldValue, newValue) {
            if (oldValue == 0) oldValue = 1;
            return ((newValue / oldValue) * 100).toFixed(2);
        },
    },
    components: {
        CountTo,
    },
};
</script>

<template>
    <b-row>
        <b-col cols="xxl" sm="6">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-primary-subtle text-primary fs-3xl rounded"
                        >
                            <i class="ph ph-briefcase"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.totalCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.totalAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">Total Orders</p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="76"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div class="progress-bar" style="width: 100%"></div>
                </div>
            </b-card>
        </b-col>
        <b-col cols="xxl" sm="6">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-secondary-subtle text-secondary fs-3xl rounded"
                        >
                            <i class="ph ph-wallet"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.paidCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.paidAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">Paid Orders</p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="76"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-bar"
                        :style="{
                            width:
                                (data?.paidCount / data?.totalCount) * 100 +
                                '%',
                        }"
                    ></div>
                </div>
            </b-card>
        </b-col>
        <b-col cols="xxl" sm="6">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-secondary-subtle text-secondary fs-3xl rounded"
                        >
                            <i class="ph ph-wallet"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.unpaidCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.unpaidAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">Unpaid Orders</p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="88"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-bar bg-secondary"
                        :style="{
                            width:
                                (data?.unpaidCount / data?.totalCount) * 100 +
                                '%',
                        }"
                    ></div>
                </div>
            </b-card>
        </b-col>
    </b-row>
    <b-row>
        <b-col cols="xxl" sm="6">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-danger-subtle text-danger fs-3xl rounded"
                        >
                            <i class="bi bi-broadcast"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.thisMonthOrderCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.thisMonthOrderAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">This Month Order</p>
                    <p class="text-muted mb-0">
                        <span
                            class="badge bg-success-subtle"
                            :class="{
                                'text-warning':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) < 0,
                                'text-success':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) >= 0,
                            }"
                        >
                            <i
                                class="bi"
                                :class="{
                                    'bi-arrow-down':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) < 0,
                                    'bi-arrow-up':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) >= 0,
                                }"
                            ></i>
                            {{
                                calculatePercent(
                                    data?.lastMonthOrderCount,
                                    data?.thisMonthOrderCount
                                )
                            }}
                            %
                        </span>
                        vs last month
                    </p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="18"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-bar bg-danger"
                        :style="{
                            width:
                                calculatePercent(
                                    data?.lastMonthOrderCount,
                                    data?.thisMonthOrderCount
                                ) + '%',
                        }"
                    ></div>
                </div>
            </b-card>
        </b-col>
        <b-col cols="xxl" sm="6">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-success-subtle text-success fs-3xl rounded"
                        >
                            <i class="ph ph-rocket-launch"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.thisMonthOrderCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.thisMonthOrderAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">This Week Order</p>
                    <p class="text-muted mb-0">
                        <span
                            class="badge bg-danger-subtle"
                            :class="{
                                'text-danger':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) < 0,
                                'text-success':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) >= 0,
                            }"
                        >
                            <i
                                class="bi"
                                :class="{
                                    'bi-arrow-down':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) < 0,
                                    'bi-arrow-up':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) >= 0,
                                }"
                            ></i>
                            {{
                                calculatePercent(
                                    data?.lastWeekOrderCount,
                                    data?.thisWeekOrderCount
                                )
                            }}
                            %
                        </span>
                        vs last week
                    </p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="49"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-bar bg-sucess"
                        :style="{
                            width:
                                calculatePercent(
                                    data?.lastWeekOrderCount,
                                    data?.thisWeekOrderCount
                                ) + '%',
                        }"
                    ></div>
                </div>
            </b-card>
        </b-col>
        <b-col cols="xxl">
            <b-card no-body class="overflow-hidden">
                <b-card-body>
                    <div class="avatar-sm float-end">
                        <div
                            class="avatar-title bg-warning-subtle text-warning fs-3xl rounded"
                        >
                            <i class="ph ph-heartbeat"></i>
                        </div>
                    </div>
                    <div
                        class="d-flex justify-content-start align-items-center gap-2"
                    >
                        <h4 class="m-0 p-0">
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.todayOrderCount"
                                decimals="0"
                                suffix=""
                                prefix=""
                            ></count-to>
                        </h4>
                        <p class="m-0 p-0">
                            (
                            <count-to
                                :startVal="0"
                                :duration="2000"
                                :endVal="data?.todayOrderAmount"
                                decimals="0"
                                suffix=""
                                prefix="€"
                            ></count-to>
                            )
                        </p>
                    </div>
                    <p class="text-muted mb-4">Today Order</p>
                    <p class="text-muted mb-0">
                        <span
                            class="badge bg-success-subtle"
                            :class="{
                                'text-danger':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) < 0,
                                'text-success':
                                    calculatePercent(
                                        data?.yesterdayOrderCount,
                                        data?.todayOrderCount
                                    ) >= 0,
                            }"
                        >
                            <i
                                class="bi"
                                :class="{
                                    'bi-arrow-down':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) < 0,
                                    'bi-arrow-up':
                                        calculatePercent(
                                            data?.yesterdayOrderCount,
                                            data?.todayOrderCount
                                        ) >= 0,
                                }"
                            ></i>
                            {{
                                calculatePercent(
                                    data?.yesterdayOrderCount,
                                    data?.todayOrderCount
                                )
                            }}
                            %</span
                        >
                        vs yesterday
                    </p>
                </b-card-body>
                <div
                    class="progress progress-sm rounded-0"
                    role="progressbar"
                    aria-valuenow="83"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div
                        class="progress-bar bg-danger"
                        :style="{
                            width:
                                calculatePercent(
                                    data?.yesterdayOrderCount,
                                    data?.todayOrderCount
                                ) + '%',
                        }"
                    ></div>
                </div>
            </b-card>
        </b-col>
    </b-row>
</template>
