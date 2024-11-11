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
    <b-card no-body class="">
        <b-card-body class="d-flex gap-3">
            <div class="flex-grow-1">
                <b-card-title title-tag="h6" class="mb-3">
                    Payment Info
                </b-card-title>
                <p
                    class="fw-medium fs-md mb-1"
                    v-if="order?.payment_method?.transaction_id"
                >
                    ID:
                    {{ order.payment_method.transaction_id }}
                </p>
                <p class="text-muted mb-1">
                    Payment Method:
                    <b>
                        {{
                            order?.payment_method?.payment_method?.name ||
                            "Not selected"
                        }}
                    </b>
                </p>
                <p class="text-muted mb-0">
                    Payment Status:

                    <span
                        v-if="order && order?.payment_method?.paid == 0"
                        class="text-danger"
                    >
                        Unpaid
                    </span>
                    <span v-else class="text-success">Paid</span>
                </p>
            </div>
        </b-card-body>
    </b-card>
</template>
