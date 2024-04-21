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
                    Shipping Customer
                </b-card-title>
                <p class="fw-medium fs-md mb-1">
                    <router-link
                        :to="`/customers/view/${order?.shipping_customer?.id}`"
                    >
                        {{
                            order?.shipping_customer?.first_name +
                            " " +
                            order?.shipping_customer?.last_name
                        }}
                    </router-link>
                    <span
                        class="fw-normal"
                        v-if="order?.shipping_customer?.company"
                    >
                        ({{ order?.shipping_customer?.company }})
                    </span>
                </p>
                <p class="text-muted mb-1">
                    {{ order?.shipping_customer?.email }} |
                    {{ order?.shipping_customer?.phone }}
                </p>
                <p class="text-muted mb-0">
                    {{ order?.shipping_customer?.full_address }}
                </p>
            </div>
        </b-card-body>
    </b-card>
</template>
