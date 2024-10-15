<script>
import api from "../../../utils/api";
import ShippingLogo from "../../../../images/shipping-method.png";
import { products } from "../../../common/data";
import { toast } from "vue3-toastify";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            editModal: false,
            event: {
                item_number: "",
            },
            submitted: false,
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
                    totalItems.push({
                        name: orderItem?.product?.packing_name,
                        quantity: orderItem.quantity,
                        number: "",
                    });

                    this.getReserveItemList(
                        orderItem.product.reserve_items,
                        orderItem.quantity
                    ).forEach((reserveItem) => {
                        totalItems.push(reserveItem);
                    });

                    this.getOrderItemsAttributes(orderItem).forEach(
                        (attrItem) => {
                            totalItems.push(attrItem);
                        }
                    );

                    this.getPackingItemsList(orderItem.product).forEach(
                        (packageItem) => {
                            totalItems.push(packageItem);
                        }
                    );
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
            return this.order?.shipping_method?.method?.packing_items?.filter(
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
                        rule = rule.replace(/n/gi, productCount);

                        let reserveCount = eval(rule);

                        reserveItems.push({
                            name: item["reserve_name"],
                            quantity: Math.floor(reserveCount),
                            number: item["item_number"],
                        });
                    }
                }
            }

            return reserveItems;
        },

        getPackingItemsList(product) {
            let items = [];

            if (product?.packing_items) {
                for (let item of product?.packing_items) {
                    if (item.count > 0) {
                        items.push({
                            name: item.name,
                            quantity: item.count,
                            number: item.item_number,
                        });
                    }
                }
            }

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
                packingItems.push({
                    name: `${attrName}: ${attributes[attrName].join(", ")}`,
                    quantity: 1,
                    number: "",
                });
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
            <table class="table-responsive w-100">
                <thead>
                    <th width="15%" class="border p-3">Item number</th>
                    <th width="10%" class="border p-3">Quantity</th>
                    <th class="border p-3">Name</th>
                </thead>
                <tbody>
                    <tr
                        v-for="(item, index) of totalItems"
                        class="align-items-start"
                        :key="index"
                    >
                        <td width="15%" class="border p-3">
                            {{ item.number }}
                        </td>
                        <td width="10%" class="border p-3">
                            {{ item.quantity }}
                        </td>
                        <td class="border p-3">
                            {{ item.name }}
                        </td>
                    </tr>
                    <tr
                        v-for="(shippingItem, index) of shippingItems"
                        class="align-items-start"
                        :key="index"
                    >
                        <td width="15%" class="border p-3">
                            {{ shippingItem.item_number }}
                        </td>
                        <td width="10%" class="border p-3">
                            {{ shippingItem.count }}
                        </td>
                        <td class="border p-3">
                            {{ shippingItem.name }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </b-card-body>
    </b-card>
</template>
