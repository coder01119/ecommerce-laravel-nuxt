<script>
import DeleteModal from "./../../components/delete_modal.vue";
import RestoreModal from "./../../components/restore_modal.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import api from "../../utils/api";

import ShippingLogo from "../../../images/shipping-method.png";
import { toast } from "vue3-toastify";

export default {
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
            deleteModal: false,
            restoreModal: false,
            ShippingLogo,
            isLoading: false,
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
        parentItems() {
            return this.order?.items?.filter((data) => {
                return data.parent_id == null;
            });
        },
        total() {
            var sum = 0;
            for (let i = 0; i < this.parentItems?.length; i++) {
                const item = this.parentItems[i];
                sum += item?.total;
            }
            return sum;
        },
    },
    methods: {
        async getOrder(order_id) {
            this.isLoading = true;
            await api
                .get("/orders/" + order_id)
                .then(({ data }) => {
                    this.order = data;

                    if (data?.shipping_method?.data) {
                        console.log(
                            "--------------",
                            data.shipping_method.data
                        );
                        this.order.shipping_method.data = JSON.parse(
                            data.shipping_method.data
                        );
                        console.log("--------------", this.order);
                    }
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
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
        deleteModalToggle(data) {
            this.order_id = data.id;
            this.deleteModal = true;
        },
        restoreModalToggle(data) {
            this.order_id = data.id;
            this.restoreModal = true;
        },
        restoreData() {
            if (this.order_id) {
                // Add customer data
                api.post(`/orders/${this.order_id}/restore`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getOrder(this.order_id);
                        this.restoreModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
        getWefactStatusNameByID(code) {
            switch (code) {
                case 0:
                    return "Concept factuur";
                case 2:
                    return "Verzonden";
                case 3:
                    return "Deels betaald";
                case 4:
                    return "Betaald";
                case 8:
                    return "Creditfactuur";
                case 9:
                    return "Vervallen";
                default:
                    return "Unknown";
            }
        },
        deleteData() {
            if (this.order_id) {
                // Add customer data
                api.delete(`/orders/${this.order_id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getOrder(this.order_id);
                        this.deleteModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
        printInvoice() {
            this.isLoading = true;
            api.get(`/orders/${this.order?.id}/invoice`, {
                responseType: "blob",
            })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data], { type: "application/pdf" })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {
                    // Handle error
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        printWeFactInvoice() {
            this.isLoading = true;
            api.get(`/orders/${this.order?.id}/wefact_invoice`)
                .then((response) => {
                    console.log("wefact response", response);

                    // Assuming response.data.Base64 is the base64 data you want to display
                    const base64Data = response.data.Base64;

                    // Check if the base64 data has a prefix such as data:application/pdf;base64,
                    // and remove it if present
                    const base64String = base64Data.startsWith(
                        "data:application/pdf;base64,"
                    )
                        ? base64Data.replace("data:application/pdf;base64,", "")
                        : base64Data;

                    const byteCharacters = atob(base64String);
                    const byteNumbers = new Array(byteCharacters.length);
                    for (let i = 0; i < byteCharacters.length; i++) {
                        byteNumbers[i] = byteCharacters.charCodeAt(i);
                    }
                    const byteArray = new Uint8Array(byteNumbers);

                    const url = URL.createObjectURL(
                        new Blob([byteArray], {
                            type: "application/pdf",
                        })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        printPackingSlip() {
            this.isLoading = true;
            api.get(`/orders/${this.order?.id}/packingslip`, {
                responseType: "blob",
            })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data], { type: "application/pdf" })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {
                    // Handle error
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        sendMissingPaymentInvoiceEmail() {
            this.isLoading = true;
            api.post(`/orders/${this.order?.id}/email/missing_payment_invoice`)
                .then(({ data }) => {
                    toast.success(data.message);
                })
                .catch(({ response: { data } }) => {
                    console.log("Error", data);
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        publishOrder() {
            this.isLoading = true;
            api.post(`/orders/${this.order?.id}/publish`)
                .then(({ data }) => {
                    toast.success(data.message);
                    this.getOrder(this.order_id);
                })
                .catch(({ response: { data } }) => {
                    console.log("Error", data);
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
    },
    components: {
        Layout,
        PageHeader,
        DeleteModal,
        RestoreModal,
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
                        <div class="flex-grow-1 d-flex gap-3">
                            <div>
                                <p class="text-muted mb-2">Order Number</p>
                                <h6 class="fs-md mb-0">
                                    #{{ order?.order_number }}
                                </h6>
                            </div>
                            <div v-if="order?.wefact_invoice_number">
                                <p class="text-muted mb-2">
                                    WeFact Invoice Number
                                </p>
                                <h6 class="fs-md mb-0">
                                    {{ order?.wefact_invoice_number }}
                                </h6>
                            </div>
                            <div v-if="order?.invoice_number">
                                <p class="text-muted mb-2">Invoice Number</p>
                                <h6 class="fs-md mb-0">
                                    {{ order?.invoice_number }}
                                </h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div
                                class="d-flex justify-content-center align-items-center gap-4 me-3"
                            >
                                <div class="text-end">
                                    <p class="text-muted mb-2">Order datum</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatDateYMD(order?.created_at) }}
                                    </h6>
                                </div>

                                <div class="text-end">
                                    <p class="text-muted mb-2">Begindatum</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatDateYMD(order?.date_start) }}
                                    </h6>
                                </div>

                                <div class="text-end">
                                    <p class="text-muted mb-2">Einddatum</p>
                                    <h6 class="fs-md mb-0">
                                        {{ formatDateYMD(order?.date_end) }}
                                    </h6>
                                </div>
                            </div>

                            <!-- <router-link
                                :to="`/order/${order.id}/invoice`"
                                class="btn btn-primary"
                            >
                                <i class="ph-download-simple align-middle me-1">
                                </i>
                                Invoice
                            </router-link> -->

                            <b-button
                                variant="primary"
                                @click="publishOrder"
                                v-if="!order?.is_published"
                            >
                                <i class="ph-paw-print align-middle me-1"></i>
                                Publish
                            </b-button>
                            <b-button
                                variant="primary"
                                @click="sendMissingPaymentInvoiceEmail"
                            >
                                <i class="ph-envelope align-middle me-1"></i>
                                Send Email
                            </b-button>
                            <b-button
                                variant="primary"
                                @click="printWeFactInvoice"
                            >
                                <i class="ph-file-pdf align-middle me-1"></i>
                                WeFact Invoice
                            </b-button>
                            <b-button variant="primary" @click="printInvoice">
                                <i class="ph-file-pdf align-middle me-1"></i>
                                Invoice
                            </b-button>
                            <b-button
                                variant="primary"
                                @click="printPackingSlip"
                            >
                                <i class="ph-file-pdf align-middle me-1"></i>
                                Packing Slip
                            </b-button>

                            <router-link :to="`/order/${order.id}/edit`">
                                <b-button variant="secondary">
                                    <i
                                        class="ri-pencil-fill align-middle me-1"
                                    ></i>
                                    Edit
                                </b-button>
                            </router-link>

                            <b-button
                                variant="danger"
                                @click="deleteModalToggle(order)"
                                v-if="!order?.deleted_at"
                            >
                                <i class="ph-trash align-middle me-1"></i>
                                Delete
                            </b-button>
                            <b-button
                                variant="info"
                                @click="restoreModalToggle(order)"
                                v-else
                            >
                                <i
                                    class="ph-clock-clockwise align-middle me-1"
                                ></i>
                                Restore
                            </b-button>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row class="">
            <b-col xxl="3" md="6">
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
            </b-col>
            <b-col xxl="3" md="6">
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
            </b-col>
            <b-col xxl="3" md="6">
                <b-card no-body class="">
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
                            <div class="d-flex gap-3 mb-1">
                                <p class="text-muted mb-0">
                                    Tax:
                                    {{
                                        formatPriceToEUR(
                                            order?.shipping_method?.tax_total
                                        )
                                    }}
                                </p>
                                <p class="text-muted mb-0">
                                    Total:
                                    {{
                                        formatPriceToEUR(
                                            order?.shipping_method?.total
                                        )
                                    }}
                                </p>
                            </div>
                            <p
                                class="text-muted mb-1"
                                v-if="
                                    order?.shipping_method?.data
                                        ?.sjoeff_pickup_point
                                "
                            >
                                {{
                                    order?.shipping_method?.data
                                        ?.sjoeff_pickup_point?.house_number
                                }},
                                {{
                                    order?.shipping_method?.data
                                        ?.sjoeff_pickup_point?.city
                                }},
                                {{
                                    order?.shipping_method?.data
                                        ?.sjoeff_pickup_point?.postal_code
                                }},
                                {{
                                    order?.shipping_method?.data
                                        ?.sjoeff_pickup_point?.country
                                }}
                            </p>
                            <p class="text-muted mb-1">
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
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3" md="6">
                <b-card no-body class="">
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
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col xxl="9">
                <b-card no-body>
                    <b-card-header class="d-flex align-items-center gap-3">
                        <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                            Product Items
                        </b-card-title>
                    </b-card-header>
                    <b-card-body>
                        <div class="table-responsive">
                            <table
                                class="table align-middle table-nowrap table-borderless"
                            >
                                <thead class="table-active">
                                    <tr>
                                        <th>Items</th>
                                        <th class="text-end">Cost</th>
                                        <th class="text-end">Quantity</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">BTW</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="item of parentItems"
                                        class="align-items-start"
                                    >
                                        <td class="w-100">
                                            <div
                                                class="product-item d-flex align-items-center gap-2"
                                            >
                                                <div
                                                    class="avatar-sm flex-shrink-0 rounded"
                                                >
                                                    <img
                                                        :src="
                                                            item.product
                                                                .thumbnail
                                                        "
                                                        alt=""
                                                        class="avatar-sm"
                                                    />
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fs-md">
                                                        <router-link
                                                            :to="`/product/${item.product.id}/view`"
                                                            class="text-reset"
                                                        >
                                                            {{
                                                                item.product
                                                                    .name
                                                            }}
                                                        </router-link>
                                                    </h6>
                                                    <div
                                                        v-for="subItem of order?.items"
                                                    >
                                                        <div
                                                            class="text-muted d-flex gap-2"
                                                            v-if="
                                                                subItem.parent_id ==
                                                                    item.id &&
                                                                subItem.quantity >
                                                                    0
                                                            "
                                                        >
                                                            <p class="m-0">
                                                                {{
                                                                    subItem
                                                                        .product
                                                                        .name
                                                                }}
                                                            </p>
                                                            x
                                                            <p class="m-0">
                                                                {{
                                                                    subItem.quantity
                                                                }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-medium text-end">
                                            {{ formatPriceToEUR(item.total) }}
                                        </td>
                                        <td class="fw-medium text-end">
                                            {{ item.quantity }}
                                        </td>
                                        <td class="fw-medium text-end">
                                            {{ formatPriceToEUR(item.total) }}
                                        </td>
                                        <td class="fw-medium text-end">
                                            {{
                                                formatPriceToEUR(item.tax_total)
                                            }}
                                        </td>
                                    </tr>
                                    <tr
                                        class="align-items-start border"
                                        v-if="order?.shipping_method"
                                    >
                                        <td class="w-100">
                                            <div
                                                class="product-item d-flex align-items-center gap-2"
                                            >
                                                <div
                                                    class="avatar-sm flex-shrink-0 rounded"
                                                >
                                                    <img
                                                        :src="ShippingLogo"
                                                        alt=""
                                                        class="avatar-sm"
                                                    />
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fs-md">
                                                        {{
                                                            order
                                                                ?.shipping_method
                                                                ?.method?.name
                                                        }}
                                                    </h6>
                                                    <div class="d-flex gap-1">
                                                        <p class="m-0">
                                                            Artikelen:
                                                        </p>
                                                        <div>
                                                            <p
                                                                v-for="item of parentItems"
                                                                class="m-0"
                                                            >
                                                                {{
                                                                    item.product
                                                                        .name
                                                                }}
                                                                x
                                                                {{
                                                                    item.quantity
                                                                }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-medium text-end"></td>
                                        <td class="fw-medium text-end"></td>
                                        <td class="fw-medium text-end">
                                            {{
                                                formatPriceToEUR(
                                                    order?.shipping_method
                                                        ?.total
                                                )
                                            }}
                                        </td>
                                        <td class="fw-medium text-end">
                                            {{
                                                formatPriceToEUR(
                                                    order?.shipping_method
                                                        ?.tax_total
                                                )
                                            }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </b-card-body>
                </b-card>
                <b-card no-body v-if="order?.order_note">
                    <b-card-header class="d-flex align-items-center gap-3">
                        <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                            Note
                        </b-card-title>
                    </b-card-header>
                    <b-card-body>
                        <p>{{ order?.order_note }}</p>
                    </b-card-body>
                </b-card>
                <b-card no-body>
                    <b-card-header class="d-flex align-items-center gap-3">
                        <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                            Coupons
                        </b-card-title>
                    </b-card-header>
                    <b-card-body>
                        <div class="table-responsive">
                            <table
                                class="table align-middle table-nowrap table-borderless"
                            >
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Amount</th>
                                        <th>Type</th>
                                        <th>Usage Limit</th>
                                        <th>Expired At</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <tr
                                        v-for="(data, index) of order?.coupons"
                                        :key="index"
                                    >
                                        <td>
                                            {{ data.code }}
                                        </td>
                                        <td>
                                            {{ formatPriceToEUR(data.amount) }}
                                        </td>
                                        <td>
                                            {{
                                                data.is_percentage == 1
                                                    ? "Percentage"
                                                    : "Fixed"
                                            }}
                                        </td>
                                        <td>
                                            {{ data.usage_limit }}
                                        </td>
                                        <td>
                                            {{ formatDateYMD(data.expired_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="!order?.coupons?.length">
                                        <td colspan="5" class="text-center">
                                            No coupons found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="3">
                <b-row>
                    <b-col xxl="12" lg="6">
                        <b-card no-body>
                            <b-card-header>
                                <b-card-title title-tag="h6" class="mb-0">
                                    Total order amount
                                </b-card-title>
                            </b-card-header>
                            <b-card-body class="pt-4">
                                <div class="table-responsive table-card">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                            <tr>
                                                <td>Subtotaal:</td>
                                                <td class="text-end">
                                                    {{
                                                        formatPriceToEUR(
                                                            order?.subtotal /
                                                                1.21
                                                        )
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>BTW:</td>
                                                <td class="text-end">
                                                    {{
                                                        formatPriceToEUR(
                                                            (order?.subtotal *
                                                                0.21) /
                                                                1.21
                                                        )
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Discount:</td>
                                                <td class="text-end">
                                                    {{
                                                        formatPriceToEUR(
                                                            order?.subtotal -
                                                                order?.total
                                                        )
                                                    }}
                                                </td>
                                            </tr>
                                            <tr
                                                class="border-top border-top-dashed"
                                            >
                                                <th scope="row">Totaal:</th>
                                                <th class="text-end">
                                                    {{
                                                        formatPriceToEUR(
                                                            order?.total
                                                        )
                                                    }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <td>Borg:</td>
                                                <td class="text-end">
                                                    {{ formatPriceToEUR(0) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>

                <b-row>
                    <b-col lg="12">
                        <b-card no-body>
                            <b-card-header
                                class="d-flex align-items-center gap-3"
                            >
                                <b-card-title
                                    title-tag="h6"
                                    class="mb-0 flex-grow-1"
                                >
                                    Order Status History
                                </b-card-title>
                            </b-card-header>
                            <b-card-body>
                                <div
                                    class="py-2 px-3 mb-1 text-white d-flex justify-content-between align-items-center"
                                    :style="{
                                        background:
                                            history?.order_status?.color,
                                    }"
                                    v-for="history of order?.statuses_history"
                                >
                                    <h5 class="text-white m-0">
                                        {{ history?.order_status?.name }}
                                    </h5>
                                    <div style="text-align: right">
                                        <p class="m-0">
                                            {{
                                                formatDateYMD(
                                                    history?.updated_at
                                                )
                                            }}
                                        </p>
                                        <p class="m-0 w-100">
                                            {{
                                                formatDateHMS(
                                                    history?.updated_at
                                                )
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col lg="12">
                        <b-card no-body>
                            <b-card-header
                                class="d-flex align-items-center gap-3"
                            >
                                <b-card-title
                                    title-tag="h6"
                                    class="mb-0 flex-grow-1"
                                >
                                    Wefact Invoice History
                                </b-card-title>
                            </b-card-header>
                            <b-card-body>
                                <div v-for="invoice of order?.wefact_invoices">
                                    <a
                                        :href="`https://www.mijnwefact.nl/facturen/bekijken/${invoice?.identifier}`"
                                        target="_blank"
                                    >
                                        <div
                                            class="py-2 px-3 mb-1 border text-black bg-white d-flex justify-content-between align-items-center"
                                        >
                                            <div>
                                                <h5 class="text-black m-0">
                                                    {{ invoice?.invoice_code }}
                                                </h5>
                                                <p class="text-black m-0">
                                                    {{
                                                        getWefactStatusNameByID(
                                                            invoice?.status
                                                        )
                                                    }}
                                                </p>
                                            </div>
                                            <div style="text-align: right">
                                                <p class="m-0 w-100">
                                                    {{
                                                        formatDateYMD(
                                                            invoice?.created_at
                                                        )
                                                    }}
                                                </p>
                                                <p class="m-0 w-100">
                                                    {{
                                                        formatDateHMS(
                                                            invoice?.created_at
                                                        )
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>
            </b-col>
        </b-row>

        <b-row v-if="order?.note">
            <b-col xxl="12">
                <b-card no-body>
                    <b-card-header class="d-flex align-items-center gap-3">
                        <b-card-title title-tag="h6" class="mb-0 flex-grow-1"
                            >Product Note</b-card-title
                        >
                    </b-card-header>
                    <b-card-body>
                        <p>{{ order?.note }}</p>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <DeleteModal
            :delete-data="deleteData"
            :delete-modal="deleteModal"
            :set-delete-modal="setDeleteModal"
        />
        <RestoreModal
            :restore-data="restoreData"
            :restore-modal="restoreModal"
            :set-restore-modal="setrestoreModal"
        />

        <LoadingIndicator :isLoading="isLoading" />
    </Layout>
</template>
