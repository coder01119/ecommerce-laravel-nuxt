<script>
import SendOrderToSjoeffButton from "./buttons/SendOrderToSjoeffButton.vue";

import buz_logo from "./../../../../../images/buz_logo.jpg";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            buz_logo,
        };
    },
    components: {
        SendOrderToSjoeffButton,
    },
};
</script>

<template>
    <b-card no-body class="">
        <b-card-body class="d-flex gap-3 position-relative">
            <div class="flex-grow-1">
                <b-card-title
                    title-tag="h6"
                    class="mb-3 d-flex justify-content-between align-items-center"
                >
                    Shipping Method
                    <SendOrderToSjoeffButton :order="order" />
                </b-card-title>
                <p class="fw-medium fs-md mb-1">
                    {{
                        order?.shipping_method?.method?.name ||
                        "Shpping method is not selected."
                    }}
                </p>
                <div class="d-flex gap-3 mb-1">
                    <p class="text-muted mb-0">
                        Tax:
                        {{
                            formatPriceToEUR(order?.shipping_method?.tax_total)
                        }}
                    </p>
                    <p class="text-muted mb-0">
                        Total:
                        {{ formatPriceToEUR(order?.shipping_method?.total) }}
                    </p>
                </div>
                <p
                    class="text-muted mb-0"
                    v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                >
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point?.name
                    }}
                </p>
                <p
                    class="text-muted mb-0"
                    v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                >
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point
                            ?.address
                    }}
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point
                            ?.house_number
                    }}
                </p>
                <p
                    class="text-muted mb-0"
                    v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                >
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point
                            ?.postal_code
                    }}
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point?.city
                    }}
                </p>
                <p
                    class="text-muted mb-1 d-flex justify-content-between align-items-center"
                >
                    <a
                        :href="
                            'https://jouw.postnl.nl/track-and-trace/' +
                            order.waybill +
                            '-NL-' +
                            order?.billing_customer?.zipcode
                        "
                        target="_blank"
                        v-if="order?.waybill"
                        class="m-0 p-0"
                    >
                        {{ order.waybill }}
                    </a>
                </p>
                <a
                    :href="
                        'https://mijn.boekuwzending.com/zendingen/overzicht?search=' +
                        order?.order_number
                    "
                    target="_blank"
                    class="position-absolute bottom-0 end-0 m-4 p-0"
                >
                    <img
                        :src="buz_logo"
                        alt="Boekuwzending"
                        style="width: 20px; height: 20px"
                    />
                </a>
            </div>
        </b-card-body>
    </b-card>
</template>
