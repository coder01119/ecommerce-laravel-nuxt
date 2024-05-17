<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
};
</script>

<template>
    <b-card no-body v-if="order?.coupons?.length > 0">
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                Coupons
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <div class="table-responsive">
                <table class="table align-middle table-nowrap table-borderless">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Usage Limit</th>
                            <th>Expired At</th>
                        </tr>
                    </thead>
                    <tbody class="list">
                        <tr
                            v-for="(data, index) of order?.coupons"
                            :key="index"
                        >
                            <td>
                                {{ data.code }}
                            </td>
                            <td>
                                {{ formatPriceToEUR(data.amount) }}
                            </td>
                            <td>
                                {{
                                    data.is_percentage == 1
                                        ? "Percentage"
                                        : "Fixed"
                                }}
                            </td>
                            <td>
                                {{ data.usage_limit }}
                            </td>
                            <td>
                                {{ formatDateYMD(data.expired_at) }}
                            </td>
                        </tr>
                        <tr v-if="!order?.coupons?.length">
                            <td colspan="5" class="text-center">
                                No coupons found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </b-card-body>
    </b-card>
</template>
