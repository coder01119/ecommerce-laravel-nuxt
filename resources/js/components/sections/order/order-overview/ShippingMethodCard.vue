<script>
import SendOrderToSjoeffButton from "./buttons/SendOrderToSjoeffButton.vue";

import buz_logo from "./../../../../../images/buz_logo.jpg";
import PickupPointModal from "../../pickup-point-map/pickup-point-modal.vue";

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
            isMapOpen: false,
        };
    },
    components: {
        PickupPointModal,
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
                        <SendOrderToSjoeffButton :order="order" />
                    </div>
                </b-card-title>
                <p class="fw-medium fs-md mb-1">
                    {{
                        order?.shipping_method?.method?.name ||
                        "Shpping method is not selected."
                    }}
                </p>
                <div class="d-flex gap-3 justify-content-between">
                    <div>
                        <p
                            class="text-muted mb-0"
                            v-if="
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point
                            "
                        >
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.name
                            }}
                        </p>
                        <p
                            class="text-muted mb-0"
                            v-if="
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point
                            "
                        >
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.address
                            }}
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.house_number
                            }}
                        </p>
                        <p
                            class="text-muted mb-0"
                            v-if="
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point
                            "
                        >
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.postal_code
                            }}
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.city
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
                    <p class="text-muted mb-0">
                        Total:
                        {{ formatPriceToEUR(order?.shipping_method?.total) }}
                    </p>
                </div>
            </div>
        </b-card-body>
    </b-card>
</template>
