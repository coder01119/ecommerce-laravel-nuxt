<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import signature from "../../../images/invoice-signature.svg";
import logoLight from "../../../images/logo-light.png";
import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Order Invoice",
            items: [
                {
                    text: "Order",
                    href: "/orders",
                },
                {
                    text: "Order Invoice",
                    active: true,
                },
            ],
            signature,
            logoLight,
            order_id: null,
            order: {},
        };
    },
    async mounted() {
        this.order_id = this.$route.params.order_id;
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
            await api
                .get("/orders/" + order_id)
                .then(({ data }) => {
                    this.order = data;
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
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row class="justify-content-center">
            <b-col xxl="9">
                <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                    <router-link :to="`/order/${order.id}/edit`">
                        <b-button variant="secondary">
                            <i class="ri-pencil-fill align-middle me-1"></i>
                            Edit
                        </b-button>
                    </router-link>
                    <router-link :to="`/order/${order.id}/view`">
                        <b-button variant="primary">
                            <i class="ph-eye align-middle me-1"></i>
                            View
                        </b-button>
                    </router-link>
                    <b-link
                        href="javascript:window.print()"
                        class="btn btn-success"
                    >
                        <i class="ri-printer-line align-bottom me-1"></i>
                        Print
                    </b-link>
                </div>
                <b-card no-body class="overflow-hidden" id="invoice">
                    <div class="invoice-effect-top position-absolute start-0">
                        <svg
                            version="1.2"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 764 182"
                            width="764"
                            height="182"
                        >
                            <title>&lt;Group&gt;</title>
                            <g id="&lt;Group&gt;">
                                <g id="&lt;Group&gt;">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-light)"
                                        d="m-6.6 177.4c17.5 0.1 35.1 0 52.8-0.4 286.8-6.6 537.6-77.8 700.3-184.6h-753.1z"
                                    />
                                </g>
                                <g id="&lt;Group&gt;">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-secondary)"
                                        d="m-6.6 132.8c43.5 2.1 87.9 2.7 132.9 1.7 246.9-5.6 467.1-59.2 627.4-142.1h-760.3z"
                                    />
                                </g>
                                <g id="&lt;Group&gt;" style="opacity: 0.5">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-primary)"
                                        d="m-6.6 87.2c73.2 7.4 149.3 10.6 227.3 8.8 206.2-4.7 393.8-42.8 543.5-103.6h-770.8z"
                                    />
                                </g>
                            </g>
                        </svg>
                    </div>
                    <b-card-body class="z-1 position-relative">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <img
                                    :src="logoLight"
                                    class="card-logo"
                                    alt="logo light"
                                    height="38"
                                />
                            </div>
                        </div>
                        <div class="mt-5 pt-5">
                            <b-row class="g-3">
                                <b-col cols="6" class="col-lg">
                                    <p class="text-muted mb-2 text-uppercase">
                                        Order Number
                                    </p>
                                    <h5 class="fs-md mb-0">
                                        #<span id="invoice-no">
                                            {{ order?.order_number }}
                                        </span>
                                    </h5>
                                </b-col>
                                <!--end col-->
                                <b-col cols="6" class="col-lg">
                                    <p class="text-muted mb-2 text-uppercase">
                                        Start Date
                                    </p>
                                    <h5 class="fs-md mb-0">
                                        <span id="invoice-date">
                                            {{
                                                formatDateYMD(order?.date_start)
                                            }}
                                        </span>
                                    </h5>
                                </b-col>
                                <b-col cols="6" class="col-lg">
                                    <p class="text-muted mb-2 text-uppercase">
                                        Due Date
                                    </p>
                                    <h5 class="fs-md mb-0">
                                        <span id="invoice-due-date">
                                            {{ formatDateYMD(order?.date_end) }}
                                        </span>
                                    </h5>
                                </b-col>
                                <!--end col-->
                                <b-col cols="6" class="col-lg">
                                    <p class="text-muted mb-2 text-uppercase">
                                        Payment Status
                                    </p>
                                    <span
                                        class="badge bg-danger-subtle text-danger fs-xxs"
                                        id="payment-status"
                                        v-if="order?.payment_method?.paid == 0"
                                    >
                                        Unpaid
                                    </span>
                                    <span
                                        class="badge bg-success-subtle text-success fs-xxs"
                                        id="payment-status"
                                        v-else
                                    >
                                        Paid
                                    </span>
                                </b-col>
                                <!--end col-->
                                <b-col cols="6" class="col-lg">
                                    <p class="text-muted mb-2 text-uppercase">
                                        Total Amount
                                    </p>
                                    <h5 class="fs-md mb-0">
                                        <span id="total-amount">
                                            {{ formatPrice(order?.total) }}
                                        </span>
                                    </h5>
                                </b-col>
                                <!--end col-->
                            </b-row>
                        </div>
                        <div class="mt-4 pt-2">
                            <b-row class="g-3">
                                <b-col cols="6">
                                    <p class="text-muted text-uppercase">
                                        Billing Address
                                    </p>
                                    <h6 class="fs-md" id="billing-name">
                                        {{
                                            order?.billing_customer?.first_name
                                        }}
                                        {{ order?.billing_customer?.last_name }}
                                    </h6>
                                    <p
                                        class="text-muted mb-1"
                                        id="billing-address-line-1"
                                    >
                                        {{
                                            order?.billing_customer
                                                ?.full_address
                                        }}
                                    </p>
                                    <p class="text-muted mb-1">
                                        <span>Phone: </span>
                                        <span id="billing-phone-no">
                                            {{ order?.billing_customer?.phone }}
                                        </span>
                                    </p>
                                </b-col>
                                <!--end col-->
                                <b-col cols="6">
                                    <p class="text-muted text-uppercase">
                                        Shipping Address
                                    </p>
                                    <h6 class="fs-md" id="shipping-name">
                                        {{
                                            order?.shipping_customer?.first_name
                                        }}
                                        {{
                                            order?.shipping_customer?.last_name
                                        }}
                                    </h6>
                                    <p
                                        class="text-muted mb-1"
                                        id="shipping-address-line-1"
                                    >
                                        {{
                                            order?.shipping_customer
                                                ?.full_address
                                        }}
                                    </p>
                                    <p class="text-muted mb-1">
                                        <span>Phone: </span>
                                        <span id="shipping-phone-no">
                                            {{
                                                order?.shipping_customer?.phone
                                            }}
                                        </span>
                                    </p>
                                </b-col>
                                <!--end col-->
                            </b-row>
                        </div>
                        <div class="table-responsive mt-4">
                            <table
                                class="table table-borderless text-center table-nowrap align-middle mb-0"
                            >
                                <thead>
                                    <tr class="table-light">
                                        <th>Product Name</th>
                                        <th>Tax</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody id="products-list">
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
                            <!--end table-->
                        </div>
                        <div
                            class="border-top border-top-dashed mt-2"
                            id="products-list-total"
                        >
                            <table
                                class="table table-borderless table-nowrap align-middle mb-0 ms-auto"
                                style="width: 250px"
                            >
                                <tbody>
                                    <tr>
                                        <td>Sub Total</td>
                                        <td class="text-end">
                                            {{ formatPrice(total) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Shipping Charge</td>
                                        <td class="text-end">
                                            {{
                                                formatPrice(
                                                    order?.shipping_method
                                                        ?.total
                                                )
                                            }}
                                        </td>
                                    </tr>
                                    <tr
                                        class="border-top border-top-dashed fs-15"
                                    >
                                        <th scope="row">Total Amount</th>
                                        <th class="text-end">
                                            {{ formatPrice(order?.total) }}
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
                            <!--end table-->
                        </div>
                        <div class="mt-3">
                            <h6
                                class="text-muted text-uppercase fw-semibold mb-3"
                            >
                                Payment Details:
                            </h6>
                            <p class="text-muted mb-1">
                                Payment Method:
                                <span class="fw-medium" id="payment-method">
                                    {{
                                        order?.payment_method?.payment_method
                                            ?.name
                                    }}
                                </span>
                            </p>
                            <p class="text-muted mb-1">
                                Transaction ID:
                                <span class="fw-medium" id="card-holder-name">
                                    {{
                                        order?.payment_method?.transaction_id
                                    }}</span
                                >
                            </p>
                        </div>
                        <div class="mt-4 mb-4">
                            <b-alert
                                variant="danger"
                                class="mb-0"
                                :model-value="true"
                            >
                                <span class="fw-semibold">NOTES:</span>
                                <span id="note"
                                    >All accounts are to be paid within 7 days
                                    from receipt of invoice. To be paid by
                                    cheque or credit card or direct payment
                                    online. If account is not paid within 7 days
                                    the credits details supplied as confirmation
                                    of work undertaken will be charged the
                                    agreed quoted fee noted above.
                                </span>
                            </b-alert>
                        </div>
                        <div>
                            <p class="mb-4 pb-2">
                                <b>Congratulations on your recent purchase!</b>
                                It has been our pleasure to serve you, and we
                                hope we see you again soon.
                            </p>

                            <div class="invoice-signature text-center">
                                <img
                                    :src="signature"
                                    alt=""
                                    id="sign-img"
                                    height="30"
                                />
                                <h6 class="mb-0 mt-3">Authorized Sign</h6>
                            </div>
                        </div>
                    </b-card-body>
                    <div
                        class="invoice-effect-top position-absolute end-0"
                        style="transform: rotate(180deg); bottom: -80px"
                    >
                        <svg
                            version="1.2"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 764 182"
                            width="764"
                            height="182"
                        >
                            <title>&lt;Group&gt;</title>
                            <g id="&lt;Group&gt;">
                                <g id="&lt;Group&gt;">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-light)"
                                        d="m-6.6 177.4c17.5 0.1 35.1 0 52.8-0.4 286.8-6.6 537.6-77.8 700.3-184.6h-753.1z"
                                    />
                                </g>
                                <g id="&lt;Group&gt;">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-secondary)"
                                        d="m-6.6 132.8c43.5 2.1 87.9 2.7 132.9 1.7 246.9-5.6 467.1-59.2 627.4-142.1h-760.3z"
                                    />
                                </g>
                                <g id="&lt;Group&gt;" style="opacity: 0.5">
                                    <path
                                        id="&lt;Path&gt;"
                                        style="fill: var(--tb-primary)"
                                        d="m-6.6 87.2c73.2 7.4 149.3 10.6 227.3 8.8 206.2-4.7 393.8-42.8 543.5-103.6h-770.8z"
                                    />
                                </g>
                            </g>
                        </svg>
                    </div>
                </b-card>
                <!--end card-->
            </b-col>
            <!--end col-->
        </b-row>
    </Layout>
</template>
