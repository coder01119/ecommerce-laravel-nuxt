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
import OrderSumaryCard from "../../components/sections/order/order-overview/OrderSummaryCard.vue";
import CouponsCard from "../../components/sections/order/order-overview/CouponsCard.vue";

// Action Buttons
import PublishOrderButton from "../../components/sections/order/order-overview/buttons/PublishOrderButton.vue";
import DeleteButton from "../../components/sections/order/order-overview/buttons/DeleteButton.vue";
import PrintPackingSlipButton from "../../components/sections/order/order-overview/buttons/PrintPackingSlipButton.vue";
import PrintInvoiceButton from "../../components/sections/order/order-overview/buttons/PrintInvoiceButton.vue";
import ResendInvoiceButton from "../../components/sections/order/order-overview/buttons/ResendInvoiceButton.vue";
import WeFactInvoiceButton from "../../components/sections/order/order-overview/buttons/WeFactInvoiceButton.vue";
import UpdateWeFactInvoiceButton from "../../components/sections/order/order-overview/buttons/UpdateWeFactInvoiceButton.vue";
import EditButton from "../../components/sections/order/order-overview/buttons/EditButton.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import api from "../../utils/api";

import ShippingLogo from "../../../images/shipping-method.png";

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
    },
    components: {
        Layout,
        PageHeader,
        OrderShortDetails,
        StatusHistory,
        WefactInvoiceHistory,
        PaymentInformationCard,
        OrderSumaryCard,
        OrderNoteCard,
        ProductItemsCard,
        CouponsCard,
        ShippingMethodCard,
        BillingCustomerCard,
        ShippingCustomerCard,
        DeleteButton,
        PrintPackingSlipButton,
        PrintInvoiceButton,
        PublishOrderButton,
        ResendInvoiceButton,
        WeFactInvoiceButton,
        UpdateWeFactInvoiceButton,
        EditButton,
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
                            <PublishOrderButton :order="order" />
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
                        <BillingCustomerCard :order="order" />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingCustomerCard :order="order" />
                    </b-col>
                    <b-col xxl="4" sm="12">
                        <ShippingMethodCard :order="order" />
                    </b-col>
                </b-row>

                <ProductItemsCard :order="order" />
                <OrderNoteCard :order="order" />
                <CouponsCard :order="order" />
            </b-col>
            <b-col lg="3">
                <StatusHistory :statuses="order.statuses_history" />
                <OrderSumaryCard :order="order" />
                <PaymentInformationCard :order="order" />
                <div class="d-flex justify-content-between gap-1">
                    <WeFactInvoiceButton :order="order" />
                    <UpdateWeFactInvoiceButton
                        :order="order"
                        :getOrder="getOrder"
                    />
                    <PrintInvoiceButton :order="order" />
                    <ResendInvoiceButton :order="order" />
                </div>
                <WefactInvoiceHistory
                    :getOrder="getOrder"
                    :order_id="order.id"
                    :histories="order.wefact_invoices"
                />
            </b-col>
        </b-row>

        <LoadingIndicator :isLoading="isLoading" />
    </Layout>
</template>
