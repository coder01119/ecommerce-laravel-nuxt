<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
};
</script>

<template>
    <div class="d-flex justify-content-start align-items-start gap-4">
        <div class="d-flex flex-column gap-1">
            <div
                class="d-flex justify-content-between align-items-center gap-3"
            >
                <p class="text-muted m-0">Order Number:</p>
                <h6 class="fs-md m-0">#{{ order?.order_number }}</h6>
            </div>
            <div
                class="d-flex justify-content-between align-items-center gap-3"
                v-if="order?.wefact_invoice_number"
            >
                <p class="text-muted m-0">WeFact Invoice Number:</p>
                <h6 class="fs-md m-0">
                    {{ order?.wefact_invoice_number }}
                </h6>
            </div>
            <div
                class="d-flex justify-content-between align-items-center gap-3"
                v-if="order?.invoice_number"
            >
                <p class="text-muted m-0">Invoice Number:</p>
                <h6 class="fs-md m-0">
                    {{ order?.invoice_number }}
                </h6>
            </div>
        </div>
        <div class="d-flex flex-column gap-1">
            <div
                class="d-flex justify-content-between align-items-center gap-3"
            >
                <p class="text-muted m-0">Order datum:</p>
                <h6 class="fs-md m-0">
                    {{ formatDateYMD(order?.created_at) }}
                </h6>
            </div>

            <div
                class="d-flex justify-content-between align-items-center gap-3"
            >
                <p class="text-muted m-0">Begindatum:</p>
                <h6 class="fs-md m-0">
                    {{ formatDateYMD(order?.date_start) }}
                </h6>
            </div>

            <div
                class="d-flex justify-content-between align-items-center gap-3"
            >
                <p class="text-muted m-0">Einddatum:</p>
                <h6 class="fs-md m-0">
                    {{ formatDateYMD(order?.date_end) }}
                </h6>
            </div>
            <div
                class="d-flex justify-content-between align-items-center gap-3"
            >
                <p class="text-muted m-0">IP Address:</p>
                <h6 class="fs-md m-0">
                    {{ order?.ip_address }}
                </h6>
            </div>
        </div>
    </div>
</template>
