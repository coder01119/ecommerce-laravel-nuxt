<script>
import { GoogleMap, Marker as Markers } from "vue3-google-map";
import QrcodeVue from "qrcode.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import api from "../../utils/api";

export default {
    setup() {
        const markerClick = () => alert("You clicked in this marker");
        const center = { lat: -12.043333, lng: -77.028333 };
        const markerOptions = { position: center, label: "L", title: "Lima" };

        return { center, markerOptions, markerClick };
    },
    data() {
        return {
            title: "Order Overview",
            items: [
                {
                    text: "Orders",
                    href: "/",
                },
                {
                    text: "Order Overview",
                    active: true,
                },
            ],
            order_id: null,
            order: {},
            order_statuses: [],
        };
    },
    async mounted() {
        this.order_id = this.$route.params.order_id;
        this.getOrderStatuses();
    },
    watch: {
        order_id() {
            if (this.order_id) {
                this.getOrder(this.order_id);
            }
        },
    },
    computed: {
        total() {
            var sum = 0;
            for (let i = 0; i < this.order?.items?.length; i++) {
                const item = this.order.items[i];
                sum += item?.total;
            }
            return sum;
        },
    },
    methods: {
        async getOrder(order_id) {
            this.loading = true;
            await api
                .get("/orders/" + order_id)
                .then(({ data }) => {
                    this.order = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        async getOrderStatuses() {
            await api
                .get("/order_statuses")
                .then(({ data }) => {
                    this.order_statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        formatDateYMD(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                year: "numeric",
                month: "long",
                day: "numeric",
            };

            const formattedDate = newDate.toLocaleDateString("en-US", options);
            return formattedDate;
            // Do something with the formatted date
        },
        formatDateHM(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                hour: "2-digit",
                minute: "2-digit",
                hour12: true,
            };

            const formattedDate = newDate.toLocaleTimeString("en-US", options);
            return formattedDate;
        },
        formatPrice(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
    },
    components: {
        Layout,
        PageHeader,
        GoogleMap,
        Markers,
        QrcodeVue,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body
                        class="d-flex align-items-center flex-wrap gap-3"
                    >
                        <div class="flex-grow-1">
                            <p class="text-muted mb-2">Order Number</p>
                            <h6 class="fs-md mb-0">#{{ order?.id }}</h6>
                        </div>
                        <div class="flex-shrink-0 text-end">
                            <h6 class="fs-md mb-2">
                                {{ formatDateYMD(order?.created_at) }}
                                <i
                                    class="bi bi-calendar4-event align-baseline ms-1"
                                ></i>
                            </h6>
                            <p class="text-muted mb-0">
                                {{ formatDateHM(order?.created_at) }}
                                <i class="bi bi-clock align-baseline ms-1"></i>
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <router-link
                                :to="`/order/${order.id}/invoice`"
                                class="btn btn-primary"
                            >
                                <i class="ph-download-simple align-middle me-1">
                                </i>
                                Invoice
                            </router-link>

                            <router-link :to="`/order/${order.id}/edit`">
                                <b-button variant="secondary">
                                    <i
                                        class="ri-pencil-fill align-middle me-1"
                                    ></i>
                                    Edit
                                </b-button>
                            </router-link>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col xxl="3" md="6">
                <b-card no-body class="border-bottom border-2 border-secondary">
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
                            </p>
                            <p class="text-muted mb-1">
                                {{ order?.billing_customer?.email }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ order?.billing_customer?.phone }}
                            </p>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3" md="6">
                <b-card no-body class="border-bottom border-2 border-secondary">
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
                            </p>
                            <p class="text-muted mb-1">
                                {{ order?.shipping_customer?.email }}
                            </p>
                            <p class="text-muted mb-0">
                                {{ order?.shipping_customer?.phone }}
                            </p>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3" md="6">
                <b-card no-body class="border-bottom border-2 border-info">
                    <b-card-body class="d-flex gap-3">
                        <div class="flex-grow-1">
                            <b-card-title title-tag="h6" class="mb-3">
                                Shipping Method
                            </b-card-title>
                            <p class="fw-medium fs-md mb-1">
                                {{
                                    order?.shipping_method?.method?.name ||
                                    "Shpping method is not selected."
                                }}
                            </p>
                            <p class="text-muted mb-1">
                                Tax:
                                {{
                                    formatPrice(
                                        order?.shipping_method?.tax_total
                                    )
                                }}
                            </p>
                            <p class="text-muted mb-0">
                                Total:
                                {{ formatPrice(order?.shipping_method?.total) }}
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <div
                                    class="avatar-title bg-info-subtle text-info fs-3 rounded"
                                >
                                    <i class="ph-file-text"></i>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3" md="6">
                <b-card no-body class="border-bottom border-2 border-light">
                    <b-card-body class="d-flex gap-3">
                        <div class="flex-grow-1">
                            <b-card-title title-tag="h6" class="mb-3">
                                Payment Info
                            </b-card-title>
                            <p class="fw-medium fs-md mb-1">
                                ID:
                                {{
                                    order?.payment_method?.transaction_id ||
                                    "None"
                                }}
                            </p>
                            <p class="text-muted mb-1">
                                Payment Method:
                                <b>
                                    {{
                                        order?.payment_method?.payment_method
                                            ?.name || "Not selected"
                                    }}
                                </b>
                            </p>
                            <p class="text-muted mb-0">
                                Payment Status:

                                <span
                                    v-if="
                                        order &&
                                        order?.payment_method?.paid == 0
                                    "
                                    class="text-danger"
                                >
                                    Unpaid
                                </span>
                                <span v-else class="text-success">Paid</span>
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <div class="avatar-sm">
                                <div
                                    class="avatar-title bg-light text-body fs-3 rounded"
                                >
                                    <i class="ph-currency-circle-dollar"></i>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col xxl="9">
                <b-card no-body>
                    <b-card-header class="d-flex align-items-center gap-3">
                        <b-card-title title-tag="h6" class="mb-0 flex-grow-1"
                            >Product Items</b-card-title
                        >
                    </b-card-header>
                    <b-card-body>
                        <div class="table-responsive">
                            <table
                                class="table align-middle table-nowrap table-borderless"
                            >
                                <thead class="table-active">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Tax</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="order?.items?.length == 0">
                                        <td colspan="6" class="text-center">
                                            There is no item for this order.
                                        </td>
                                    </tr>
                                    <tr v-for="item of order.items">
                                        <td>
                                            <router-link
                                                :to="`/product/view/${item.product.id}`"
                                                class="d-flex align-items-center gap-2"
                                            >
                                                <img
                                                    :src="
                                                        item.product.thumbnail
                                                    "
                                                    alt=""
                                                    style="
                                                        height: 40px;
                                                        width: 40px;
                                                        overflow: hidden;
                                                    "
                                                />
                                                {{ item.product.name }}
                                            </router-link>
                                        </td>
                                        <td>
                                            {{ formatPrice(item.tax_total) }}
                                        </td>
                                        <td>
                                            {{
                                                formatPrice(item.product.price)
                                            }}
                                        </td>
                                        <td>{{ item.quantity }}</td>
                                        <td>{{ formatPrice(item.total) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <b-row class="gy-3">
                            <b-col sm="6" lg="6" xl="3">
                                <div
                                    class="text-center border border-dashed p-3 rounded"
                                >
                                    <p class="text-muted mb-2">Order Date</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatDateYMD(order?.date_start) }}
                                    </h6>
                                </div>
                            </b-col>
                            <b-col sm="6" lg="6" xl="3">
                                <div
                                    class="text-center border border-dashed p-3 rounded"
                                >
                                    <p class="text-muted mb-2">Delivery Date</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatDateYMD(order?.date_end) }}
                                    </h6>
                                </div>
                            </b-col>
                            <b-col sm="6" lg="6" xl="3">
                                <div
                                    class="text-center border border-dashed p-3 rounded"
                                >
                                    <p class="text-muted mb-2">Order Amount</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatPrice(order?.total) }}
                                    </h6>
                                </div>
                            </b-col>
                            <b-col sm="6" lg="6" xl="3">
                                <div
                                    class="text-center border border-dashed p-3 rounded"
                                >
                                    <p cla ss="text-muted mb-2">Order Status</p>
                                    <span
                                        class="badge mb-0"
                                        :style="{
                                            color: order?.status?.color,
                                        }"
                                    >
                                        {{ order?.status?.name }}
                                    </span>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3">
                <b-row>
                    <b-col xxl="12" lg="6">
                        <b-card no-body>
                            <b-card-header>
                                <b-card-title title-tag="h6" class="mb-0"
                                    >Total order amount</b-card-title
                                >
                            </b-card-header>
                            <b-card-body class="pt-4">
                                <div class="table-responsive table-card">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Sub Total :</td>
                                                <td class="text-end">
                                                    {{ formatPrice(total) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Shipping Charge :</td>
                                                <td class="text-end">
                                                    {{
                                                        formatPrice(
                                                            order
                                                                ?.shipping_method
                                                                ?.total
                                                        )
                                                    }}
                                                </td>
                                            </tr>
                                            <tr
                                                class="border-top border-top-dashed"
                                            >
                                                <th scope="row">Total :</th>
                                                <th class="text-end">
                                                    {{
                                                        formatPrice(
                                                            order?.total
                                                        )
                                                    }}
                                                </th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col xxl="12" lg="6">
                        <b-card no-body>
                            <b-card-body class="border-top border-dashed">
                                <div>
                                    <h6 class="text-muted float-end mb-0">
                                        ID: {{ order?.id }}
                                    </h6>
                                    <h5 class="fs-lg clearfix">
                                        <b-link href="#!" class="text-reset"
                                            >Themesbrand</b-link
                                        >
                                    </h5>
                                    <p class="text-muted mb-2 mb-md-0">
                                        Scan barcode to track
                                    </p>
                                    <div class="text-center p-3 pb-0">
                                        <qrcode-vue :value="order.id" />
                                    </div>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>
            </b-col>
        </b-row>
    </Layout>
</template>
