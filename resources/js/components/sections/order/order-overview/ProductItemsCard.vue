<script>
import api from "../../../../utils/api";
import ShippingLogo from "../../../../../images/shipping-method.png";
import PaymentLogo from "../../../../../images/payments-method.png";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            bundles: [],
            ShippingLogo,
            PaymentLogo,
        };
    },
    mounted() {
        this.getBundles();
    },
    computed: {
        parentItems() {
            return this.order?.items?.filter((data) => {
                return data.parent_id == null && data.bundle_id == null;
            });
        },
    },
    methods: {
        getBundles() {
            api.get(`/bundles`)
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                Product Items
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <div class="table-responsive">
                <table class="table align-middle table-nowrap table-borderless">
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
                            :key="item.id"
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
                                            :src="item.product.thumbnail"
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
                                                {{ item.product.name }}
                                            </router-link>
                                        </h6>

                                        <div
                                            v-for="attr of item?.attributes_values"
                                        >
                                            <div
                                                class="text-muted d-flex gap-2"
                                            >
                                                <p class="m-0">
                                                    {{ attr.attribute.name }}:
                                                    {{ attr.value }}
                                                </p>
                                            </div>
                                        </div>

                                        <div v-for="subItem of order?.items">
                                            <div
                                                class="text-muted d-flex gap-2"
                                                v-if="
                                                    subItem.parent_id ==
                                                        item.id &&
                                                    subItem.quantity > 0
                                                "
                                            >
                                                <p class="m-0">
                                                    {{ subItem.product.name }}
                                                </p>
                                                x
                                                <p class="m-0">
                                                    {{ subItem.quantity }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(item.price) }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ item.quantity }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(item.subtotal) }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(item.tax_total) }}
                            </td>
                        </tr>
                        <tr
                            v-for="bundle of order?.bundles"
                            :key="bundle.id"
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
                                            :src="bundle.bundle.thumbnail"
                                            alt=""
                                            class="avatar-sm"
                                        />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fs-md mb-1">
                                            <router-link
                                                :to="`/bundle/${bundle.id}/view`"
                                                class="text-reset"
                                            >
                                                {{
                                                    bundle.bundle.full_name ||
                                                    bundle.bundle.name
                                                }}
                                            </router-link>

                                            <span
                                                class="badge bg-primary rounded-pill ms-2"
                                            >
                                                Bundle
                                            </span>
                                        </h6>
                                        <div
                                            v-for="product of bundle.bundle
                                                ?.products"
                                        >
                                            <div
                                                class="text-muted d-flex gap-2"
                                            >
                                                <p class="m-0">
                                                    {{ product.name }}
                                                </p>
                                                x
                                                <p class="m-0">
                                                    {{
                                                        bundle.quantity *
                                                        product.pivot.quantity
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(bundle.price) }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ bundle.quantity }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(bundle.subtotal) }}
                            </td>
                            <td class="fw-medium text-end">
                                {{ formatPriceToEUR(bundle.tax_total) }}
                            </td>
                        </tr>
                        <tr
                            class="align-items-start border-top"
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
                                        <h6 class="fs-md mb-1">
                                            {{
                                                order?.shipping_method?.method
                                                    ?.name
                                            }}
                                        </h6>
                                        <div class="d-flex gap-1">
                                            <p class="m-0">Artikelen:</p>
                                            <div>
                                                <p
                                                    v-for="item of parentItems"
                                                    class="m-0"
                                                >
                                                    {{ item.product.name }}
                                                    x
                                                    {{ item.quantity }}
                                                </p>
                                                <p
                                                    v-for="bundle of order?.bundles"
                                                    class="m-0"
                                                >
                                                    {{
                                                        bundle.bundle
                                                            .full_name ||
                                                        bundle.bundle.name
                                                    }}
                                                    x
                                                    {{ bundle.quantity }}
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
                                        order?.shipping_method?.total
                                    )
                                }}
                            </td>
                            <td class="fw-medium text-end">
                                {{
                                    formatPriceToEUR(
                                        order?.shipping_method?.tax_total
                                    )
                                }}
                            </td>
                        </tr>
                        <tr
                            class="align-items-start border-top"
                            v-if="
                                order?.payment_method &&
                                order?.payment_method?.cost &&
                                order?.payment_method.cost > 0
                            "
                        >
                            <td class="w-100">
                                <div
                                    class="product-item d-flex align-items-center gap-2"
                                >
                                    <div
                                        class="avatar-sm flex-shrink-0 rounded"
                                    >
                                        <img
                                            :src="PaymentLogo"
                                            alt=""
                                            class="avatar-sm"
                                        />
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fs-md mb-1">
                                            {{
                                                order?.payment_method
                                                    ?.payment_method?.name
                                            }}
                                        </h6>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-medium text-end"></td>
                            <td class="fw-medium text-end"></td>
                            <td class="fw-medium text-end">
                                {{
                                    formatPriceToEUR(
                                        order?.payment_method?.cost
                                    )
                                }}
                            </td>
                            <td class="fw-medium text-end">
                                {{
                                    formatPriceToEUR(
                                        order?.payment_method.cost -
                                            order.payment_method?.cost / 1.21
                                    )
                                }}
                            </td>
                        </tr>
                        <tr
                            v-if="order?.coupons && order?.coupons.length > 0"
                            class="border-top border-bottom"
                        >
                            <td class="d-flex align-items-center gap-2">
                                <div
                                    class="avatar-sm d-flex align-items-center justify-content-center text-center"
                                >
                                    <i
                                        class="ph-percent"
                                        style="font-size: 30px"
                                    ></i>
                                </div>
                                Kortingscode:
                                <span v-for="coupon of order?.coupons">
                                    '{{ coupon.code }}'
                                </span>
                            </td>
                            <td></td>
                            <td></td>
                            <td class="fw-medium text-end">
                                {{
                                    formatPriceToEUR(
                                        -(order?.subtotal - order?.total)
                                    )
                                }}
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </b-card-body>
    </b-card>
</template>
