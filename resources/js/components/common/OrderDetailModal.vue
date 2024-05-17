<script>
import PrintInvoiceButton from "../sections/order/order-overview/buttons/PrintInvoiceButton.vue";
import PrintPackingSlipButton from "../sections/order/order-overview/buttons/PrintPackingSlipButton.vue";
import ShippingLogo from "../../../images/shipping-method.png";
import OrderShortDetails from "../sections/order/order-overview/OrderShortDetails.vue";
import BillingCustomerCard from "../sections/order/order-overview/BillingCustomerCard.vue";
import ShippingCustomerCard from "../sections/order/order-overview/ShippingCustomerCard.vue";
import ShippingMethodCard from "../sections/order/order-overview/ShippingMethodCard.vue";
import PaymentInformationCard from "../sections/order/order-overview/PaymentInformationCard.vue";
import ProductItemsCard from "../sections/order/order-overview/ProductItemsCard.vue";
import OrderNoteCard from "../sections/order/order-overview/OrderNoteCard.vue";
import StatusHistory from "../sections/order/order-overview/StatusHistory.vue";
import OrderSummaryCard from "../sections/order/order-overview/OrderSummaryCard.vue";
import CouponsCard from "../sections/order/order-overview/CouponsCard.vue";

export default {
    props: {
        eventModal: {
            type: Boolean,
            default: false,
        },
        order: {
            type: Object,
            default: null,
        },
        closeModal: {
            type: Function,
            default: () => {},
        },
    },
    data() {
        return {
            ShippingLogo,
            isShowModal: false,
        };
    },
    watch: {
        eventModal(val) {
            console.log("----");
            this.isShowModal = val;
        },
        isShowModal(val) {
            if (!val) {
                this.closeModal();
            }
        },
    },
    components: {
        PrintInvoiceButton,
        PrintPackingSlipButton,
        OrderShortDetails,
        BillingCustomerCard,
        ShippingCustomerCard,
        ShippingMethodCard,
        PaymentInformationCard,
        ProductItemsCard,
        OrderNoteCard,
        StatusHistory,
        OrderSummaryCard,
        CouponsCard,
    },
};
</script>

<template>
    <b-modal
        v-model="isShowModal"
        :title="`Order Detail`"
        title-class="text-black font-18"
        hide-footer
        body-class="p-3"
        header-class="p-3 bg-info-subtle"
        class="v-modal-custom"
        size="xl"
        centered
    >
        <div class="event-details">
            <div
                class="d-flex justify-content-between align-items-center flex-wrap gap-3"
            >
                <OrderShortDetails :order="order" />

                <div
                    class="d-flex justify-content-end align-items-center gap-2"
                >
                    <PrintInvoiceButton :order="order" />
                    <PrintPackingSlipButton
                        variant="outline-primary"
                        class="w-100 py-3"
                        :order="order"
                    />
                </div>
            </div>

            <b-row class="mt-2">
                <b-col lg="3" sm="12">
                    <BillingCustomerCard :order="order" />
                </b-col>
                <b-col lg="3" sm="12">
                    <ShippingCustomerCard :order="order" />
                </b-col>
                <b-col lg="3" sm="12">
                    <ShippingMethodCard :order="order" />
                </b-col>
                <b-col lg="3" sm="12">
                    <PaymentInformationCard :order="order" />
                </b-col>
            </b-row>

            <b-row class="mt-2">
                <b-col lg="9">
                    <ProductItemsCard :order="order" />
                    <OrderNoteCard :order="order" />
                    <CouponsCard :order="order" />
                </b-col>
                <b-col lg="3">
                    <OrderSummaryCard :order="order" />
                    <StatusHistory :statuses="order?.statuses_history" />
                </b-col>
            </b-row>
        </div>
    </b-modal>
</template>
