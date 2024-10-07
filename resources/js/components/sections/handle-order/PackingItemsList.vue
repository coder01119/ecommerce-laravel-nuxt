<script>
import api from "../../../utils/api";
import ShippingLogo from "../../../../images/shipping-method.png";
import { products } from "../../../common/data";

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
        };
    },
    mounted() {
        this.getBundles();
    },
    computed: {
        totalItems() {
            let totalItems = [];

            this.order?.items.forEach((orderItem) => {
                if (
                    orderItem?.product?.packing_name &&
                    orderItem.quantity > 0
                ) {
                    totalItems.push(orderItem);
                }
            });

            this.order?.bundles.forEach((bundleItem) => {
                const bundleQuantity = bundleItem.quantity,
                    bundle = bundleItem.bundle,
                    bundleProducts = bundle.products;

                bundleProducts.forEach((bundleProduct) => {
                    let found = false;

                    for (let item of totalItems) {
                        if (item.product.id == bundleProduct.id) {
                            item.quantity +=
                                bundleQuantity * bundleProduct.pivot.quantity;
                            found = true;
                            break;
                        }
                    }

                    if (!found) {
                        item = {
                            product: bundleProduct,
                            quantity:
                                bundleQuantity * bundleProduct.pivot.quantity,
                        };

                        totalItems.push($orderItem);
                    }
                });
            });

            return totalItems;
        },

        shippingItems() {
            return this.order?.shippingMethod?.method?.packingItems?.filter(
                (item) => item.count > 0
            );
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

        getReserveItemList(reserveList, productCount) {
            let reserveItems = [];

            if (reserveList) {
                for (let item of reserveList) {
                    if (
                        productCount >= item["start_threshold"] &&
                        (item["end_threshold"] === null ||
                            productCount <= item["end_threshold"])
                    ) {
                        let rule = item["rule"];
                        rule.replace("n", productCount);

                        let reserveCount = eval(rule);

                        reserveItems.push(
                            Math.floor(reserveCount) +
                                " " +
                                item["reserve_name"]
                        );
                    }
                }
            }

            console.log(reserveItems);

            return reserveItems;
        },

        getPackingItemsList(product) {
            let items = [];

            if (product?.packing_items) {
                for (let item of product?.packing_items) {
                    if (item.count > 0) {
                        items.push(`${item.count} ${item.name}`);
                    }
                }
            }

            console.log(items);

            return items;
        },

        getOrderItemsAttributes(orderItem) {
            let attributes = {};
            let packingItems = [];

            for (let attr of orderItem.attributes_values) {
                let name = attr.attribute.name;
                if (name in attributes) {
                    attributes[name] = [];
                }
                attributes[name].push(attr.value);
            }

            for (let attrName in attributes) {
                packingItems.push(
                    `1 ${attrName}: ${attributes[attrName].join(", ")}`
                );
            }

            return packingItems;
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
                <div
                    v-for="item of totalItems"
                    class="align-items-start"
                    :key="item.id"
                >
                    <p>{{ item.quantity }} {{ item.product.packing_name }}</p>
                    <p
                        v-for="(reserve, index) of getReserveItemList(
                            item.product.reserve_items,
                            item.quantity
                        )"
                        :key="index"
                    >
                        {{ reserve }}
                    </p>
                    <p
                        v-for="(attrItem, index) of getOrderItemsAttributes(
                            item
                        )"
                        :key="index"
                    >
                        {{ attrItem }}
                    </p>
                    <p
                        v-for="(packingItem, index) of getPackingItemsList(
                            item.product
                        )"
                        :key="index"
                    >
                        {{ packingItem }}
                    </p>
                </div>
                <div
                    v-for="(shippingItem, index) of shippingItems"
                    class="align-items-start"
                    :key="index"
                >
                    <p>{{ shippingItem.count }} {{ shippingItem.name }}</p>
                </div>
            </div>
        </b-card-body>
    </b-card>
</template>
