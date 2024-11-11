<script>
import buz_logo from "./../../../../images/buz_logo.jpg";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    emits: ["open-pickup-points-map"],
    data() {
        return {
            buz_logo,
        };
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
                    <p class="fw-medium fs-lg mb-2">
                        {{
                            order?.shipping_method?.method?.name ||
                            "Shpping method is not selected."
                        }}
                    </p>
                    <div class="d-flex gap-2">
                        <b-button
                            @click.prevent="
                                () => $emit('open-pickup-points-map')
                            "
                            v-if="
                                order?.shipping_method?.method?.service_code ==
                                'postnl-3533'
                            "
                            variant="success"
                            size="sm"
                        >
                            <span>Pickup point</span>
                        </b-button>
                    </div>
                </b-card-title>
                <p
                    class="fs-xl fw-semibold mb-0"
                    v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                >
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point?.name
                    }}
                </p>
                <p
                    class="fs-xl fw-semibold mb-0"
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
                    class="fs-xl fw-semibold mb-0"
                    v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                >
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point?.city
                    }}
                    {{
                        order?.shipping_method?.data?.sjoeff_pickup_point
                            ?.postal_code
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
