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
                    Billing Customer
                </b-card-title>
                <p class="fw-medium fs-md mb-1">
                    <router-link
                        :to="`/customers/view/${order?.billing_customer?.id}`"
                    >
                        {{
                            order?.billing_customer?.first_name +
                            " " +
                            order?.billing_customer?.last_name
                        }}
                    </router-link>
                    <span
                        class="fw-normal"
                        v-if="order?.billing_customer?.company"
                    >
                        ({{ order?.billing_customer?.company }})
                    </span>
                </p>
                <p class="text-muted mb-1">
                    {{ order?.billing_customer?.email }} |
                    {{ order?.billing_customer?.phone }}
                </p>
                <p class="text-muted mb-0">
                    {{ order?.billing_customer?.full_address }}
                </p>
            </div>
        </b-card-body>
    </b-card>
</template>
