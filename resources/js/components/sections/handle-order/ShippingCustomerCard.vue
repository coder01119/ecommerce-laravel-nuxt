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
                <p class="fw-medium fs-lg mb-1">
                    <router-link
                        :to="`/customers/view/${order?.shipping_customer?.id}`"
                    >
                        {{
                            order?.shipping_customer?.first_name +
                            " " +
                            order?.shipping_customer?.last_name
                        }}
                        <span
                            class="fw-normal"
                            v-if="order?.shipping_customer?.company"
                        >
                        </span>
                    </router-link>
                </p>
                <p class="mb-0 fs-lg">
                    {{ order?.shipping_customer?.address_1 }}
                </p>
                <p class="mb-0 fs-lg">
                    {{ order?.shipping_customer?.address_2 }}
                </p>
                <p class="mb-0 fs-lg">
                    {{ order?.shipping_customer?.city + "," }}
                    {{
                        order?.shipping_customer?.state
                            ? order?.shipping_customer?.state + ", "
                            : ""
                    }}
                    {{ order?.shipping_customer?.zipcode + "," }}
                </p>
                <p class="mb-1 fs-lg">
                    {{ order?.shipping_customer?.email }} |
                    {{ order?.shipping_customer?.phone }}
                </p>
            </div>
        </b-card-body>
    </b-card>
</template>
