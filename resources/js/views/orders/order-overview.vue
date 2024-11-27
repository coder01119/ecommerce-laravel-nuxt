<script>
// Order Overview
import BillingCustomerCard from "../../components/sections/order/order-overview/BillingCustomerCard.vue";
import ShippingCustomerCard from "../../components/sections/order/order-overview/ShippingCustomerCard.vue";
import ShippingMethodCard from "../../components/sections/order/order-overview/ShippingMethodCard.vue";
import PaymentInformationCard from "../../components/sections/order/order-overview/PaymentInformationCard.vue";

// Order Overview
import OrderShortDetails from "../../components/sections/order/order-overview/OrderShortDetails.vue";
import StatusHistory from "../../components/sections/order/order-overview/StatusHistory.vue";
import WefactInvoiceHistory from "../../components/sections/order/order-overview/WefactInvoiceHistory.vue";
import OrderNoteCard from "../../components/sections/order/order-overview/OrderNoteCard.vue";
import ProductItemsCard from "../../components/sections/order/order-overview/ProductItemsCard.vue";
import OrderSummaryCard from "../../components/sections/order/order-overview/OrderSummaryCard.vue";
import CouponsCard from "../../components/sections/order/order-overview/CouponsCard.vue";
import SendEmailCard from "../../components/sections/order/order-overview/SendEmailCard.vue";
import HistoryCard from "../../components/sections/order/order-overview/HistoryCard.vue";
import LabelsList from "../../components/sections/order/order-overview/LabelsList.vue";

// Action Buttons
import PublishOrderButton from "../../components/sections/order/order-overview/buttons/PublishOrderButton.vue";
import DeleteButton from "../../components/sections/order/order-overview/buttons/DeleteButton.vue";
import PrintPackingSlipButton from "../../components/sections/order/order-overview/buttons/PrintPackingSlipButton.vue";
import PrintInvoiceButton from "../../components/sections/order/order-overview/buttons/PrintInvoiceButton.vue";
import UpdateWeFactInvoiceButton from "../../components/sections/order/order-overview/buttons/UpdateWeFactInvoiceButton.vue";
import EditButton from "../../components/sections/order/order-overview/buttons/EditButton.vue";
import SendMissingEmailButton from "../../components/sections/order/order-overview/buttons/SendMissingEmailButton.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import api from "../../utils/api";
import PickupPointModal from "../../components/sections/pickup-point-map/pickup-point-modal.vue";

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
            isLoading: false,
            isMapOpen: false,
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
    computed: {},
    methods: {
        async getOrder(order_id) {
            this.isLoading = true;
            await api
                .get("/orders/" + order_id)
                .then(({ data }) => {
                    this.order = data;

                    if (data?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            data.shipping_method.data
                        );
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
        async updateCustomer(customerId, data) {
            this.isLoading = true;
            await api
                .put("/customers/" + customerId, data)
                .then(({ data }) => {
                    if (
                        this.order.shipping_customer.id ==
                        this.order.billing_customer.id
                    ) {
                        this.order.shipping_customer = data;
                        this.order.billing_customer = data;
                    }
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async updatePickupPoint(point) {
            if (
                point &&
                this.order?.shipping_method?.method?.service_code ==
                    "postnl-3533"
            ) {
                this.isLoading = true;

                await api
                    .put(`/orders/${this.order.id}/pickup-point`, {
                        pickup_point: JSON.stringify(point),
                    })
                    .then(({ data }) => {
                        this.order = data;

                        console.log(data);

                        if (data?.shipping_method?.data) {
                            this.order.shipping_method.data = JSON.parse(
                                data.shipping_method.data
                            );
                        }
                    })
                    .finally(() => {
                        this.isMapOpen = false;
                        this.isLoading = false;
                    });
            }
        },
        openPickupPointsMap() {
            this.isMapOpen = !this.isMapOpen;
        },
    },
    components: {
        PickupPointModal,
        Layout,
        PageHeader,
        OrderShortDetails,
        StatusHistory,
        WefactInvoiceHistory,
        PaymentInformationCard,
        OrderSummaryCard,
        OrderNoteCard,
        HistoryCard,
        ProductItemsCard,
        SendEmailCard,
        CouponsCard,
        ShippingMethodCard,
        BillingCustomerCard,
        ShippingCustomerCard,
        DeleteButton,
        PrintPackingSlipButton,
        PrintInvoiceButton,
        PublishOrderButton,
        UpdateWeFactInvoiceButton,
        EditButton,
        SendMissingEmailButton,
        LabelsList,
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
                        class="d-flex justify-content-between align-items-center flex-wrap gap-3"
                    >
                        <OrderShortDetails :order="order" />

                        <div
                            class="d-flex justify-content-end align-items-center gap-2"
                        >
                            <PublishOrderButton
                                :order="order"
                                :getOrder="getOrder"
                            />
                            <PrintPackingSlipButton :order="order" />
                            <EditButton :order="order" />
                            <DeleteButton :order="order" :getOrder="getOrder" />
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col lg="9">
                <b-row class="">
                    <b-col xxl="4" sm="12">
                        <BillingCustomerCard
                            @update-customer="updateCustomer"
                            :order="order"
                        />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingCustomerCard
                            @update-customer="updateCustomer"
                            :order="order"
                        />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingMethodCard
                            :order="order"
                            @open-pickup-points-map="openPickupPointsMap"
                        />
                    </b-col>
                </b-row>

                <ProductItemsCard :order="order" />
                <OrderNoteCard :order="order" />
                <CouponsCard :order="order" />

                <b-row>
                    <b-col md="6">
                        <LabelsList :order="order" />
                    </b-col>
                    <b-col md="6">
                        <HistoryCard :order="order" @getOrder="getOrder" />
                    </b-col>
                </b-row>
            </b-col>
            <b-col lg="3">
                <PaymentInformationCard :order="order" />
                <StatusHistory :statuses="order.statuses_history" />
                <SendEmailCard :order="order" />
                <OrderSummaryCard :order="order" />
                <div class="d-flex justify-content-between gap-1">
                    <UpdateWeFactInvoiceButton
                        :order="order"
                        :getOrder="getOrder"
                    />
                    <PrintInvoiceButton :order="order" />
                </div>
                <div class="mt-3">
                    <WefactInvoiceHistory
                        :getOrder="getOrder"
                        :order_id="order.id"
                        :histories="order.wefact_invoices"
                    />
                </div>
                <div class="pb-4">
                    <SendMissingEmailButton :order="order" />
                </div>
            </b-col>
        </b-row>

        <LoadingIndicator :isLoading="isLoading" />
    </Layout>

    <PickupPointModal
        :isMapOpen="isMapOpen"
        :zipcode="order?.shipping_customer?.zipcode"
        @update-pickup-point="updatePickupPoint"
    />
</template>
