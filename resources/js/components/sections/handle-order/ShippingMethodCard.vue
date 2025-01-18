<script>
import api from "../../../utils/api";
import buz_logo from "./../../../../images/buz_logo.jpg";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    emits: ["open-pickup-points-map"],
    computed: {
        method() {
            return this.order?.shipping_method?.method;
        },

        methodData() {
            return this.order?.shipping_method?.data;
        },
    },
    data() {
        return {
            buz_logo,
            transmission: {
                loading_date: null,
                pickup_date: null,
            },
        };
    },
    mounted() {
        console.log(this.methodData);

        let loadingDate = null;
        if (!this.methodData?.loading_date) {
            loadingDate = new Date(this.order.date_start);
            loadingDate.setDate(
                loadingDate.getDate() - this.method.amount_days_before
            );
        } else {
            loadingDate = new Date(this.methodData.loading_date);
        }

        let pickupDate = null;
        if (!this.methodData?.pickup_date) {
            pickupDate = new Date(this.order.date_end);
            pickupDate.setDate(
                pickupDate.getDate() + this.method.amount_days_after
            );
        } else {
            pickupDate = new Date(this.methodData.pickup_date);
        }

        this.transmission.loading_date = this.formatDateToISO(loadingDate);
        this.transmission.pickup_date = this.formatDateToISO(pickupDate);
    },
    watch: {
        transmission: {
            async handler() {
                await api.post(`/orders/${this.order.id}/shipping/data`, {
                    data: {
                        loading_date: this.transmission.loading_date,
                        pickup_date: this.transmission.pickup_date,
                    },
                });
            },
            deep: true,
        },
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
                <div v-if="order?.shipping_method?.data?.sjoeff_pickup_point">
                    <p
                        class="fs-xl fw-semibold mb-0"
                        v-if="order?.shipping_method?.data?.sjoeff_pickup_point"
                    >
                        {{
                            order?.shipping_method?.data?.sjoeff_pickup_point
                                ?.name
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
                            order?.shipping_method?.data?.sjoeff_pickup_point
                                ?.city
                        }}
                        {{
                            order?.shipping_method?.data?.sjoeff_pickup_point
                                ?.postal_code
                        }}
                    </p>
                </div>
                <div
                    v-else-if="
                        order?.shipping_method?.method?.service_code ==
                        'postnl-3085'
                    "
                >
                    <p class="fw-medium fs-xl mb-1">
                        {{ order?.shipping_customer?.first_name }}
                        {{ order?.shipping_customer?.last_name }}
                        <span v-if="order?.shipping_customer?.company"
                            >({{ order?.shipping_customer?.company }})</span
                        >
                    </p>
                    <div class="mb-0 fs-xl">
                        {{ order?.shipping_customer?.address_1 }}
                        {{ order?.shipping_customer?.address_2 }}
                    </div>
                    <p class="mb-0 fs-xl">
                        {{ order?.shipping_customer?.zipcode }}
                        {{ order?.shipping_customer?.city }}
                    </p>
                    <p class="mb-1 fs-xl">
                        {{ order?.shipping_customer?.email }} |
                        {{ order?.shipping_customer?.phone }}
                    </p>
                </div>
                <div v-else-if="method?.service_code == 'transmission'">
                    <div class="flex-grow-1">
                        <p class="fw-medium fs-xl mb-1">
                            <span data-name="first_name">{{
                                order?.shipping_customer?.first_name
                            }}</span>
                            <span
                                data-name="last_name"
                                class="d-inline-block px-1"
                                >{{ order?.shipping_customer?.last_name }}</span
                            >
                            <span
                                class="d-inline-block px-1"
                                v-if="order?.shipping_customer?.company"
                            >
                                (<span data-name="company">{{
                                    order?.shipping_customer?.company
                                }}</span
                                >)
                            </span>
                        </p>
                        <div class="mb-0 fs-xl">
                            <span data-name="address_1">{{
                                order?.shipping_customer?.address_1
                            }}</span>
                            <span
                                data-name="address_2"
                                class="d-inline-block px-2"
                                >{{ order?.shipping_customer?.address_2 }}</span
                            >
                        </div>
                        <p class="mb-0 fs-xl">
                            <span data-name="zipcode">{{
                                order?.shipping_customer?.zipcode
                            }}</span>
                            <span
                                data-name="city"
                                class="d-inline-block px-2"
                                >{{ order?.shipping_customer?.city }}</span
                            >
                        </p>
                        <p class="mb-1 fs-xl">
                            <span data-name="email">{{
                                order?.shipping_customer?.email
                            }}</span>
                            |
                            <span data-name="phone">{{
                                order?.shipping_customer?.phone
                            }}</span>
                        </p>
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <div class="flex-grow-1 fw-medium">
                            <label for="loading_date" class="form-label fs-md">
                                Loading Date Of Label
                            </label>

                            <b-form-input
                                type="date"
                                id="loading_date"
                                v-model="transmission.loading_date"
                            ></b-form-input>
                        </div>

                        <div class="flex-grow-1">
                            <label for="pickup_date" class="form-label fs-md">
                                Loading Date Of Return Label
                            </label>

                            <b-form-input
                                type="date"
                                id="pickup_date"
                                v-model="transmission.pickup_date"
                            ></b-form-input>
                        </div>
                    </div>
                </div>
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
                    v-if="method?.service_code?.includes('postnl')"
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
