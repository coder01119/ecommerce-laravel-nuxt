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
    emits: ["update-package-items"],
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
                        rule.replace("n", productCount);

                        console.log(rule);

                        let reserveCount = eval(rule);

                        reserveItems.push(
                            Math.floor(reserveCount) +
                                " " +
                                item["reserve_name"]
                        );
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
                        items.push(`${item.count} ${item.name}`);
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
                packingItems.push(
                    `1 ${attrName}: ${attributes[attrName].join(", ")}`
                );
            }

            return packingItems;
        },

        handleSubmit() {
            this.submitted = true;
            if (this.submitted) {
                const packageItem = {
                    ...this.event,
                };

                // Update category data
                api.put("/package-items/" + this.event.id, packageItem)
                    .then(async ({ data }) => {
                        toast.success("Success");
                        this.$emit("update-package-items");
                        this.editModal = false;
                    })
                    .finally(() => {
                        //
                    });
            }
        },

        editDetails(data) {
            this.editModal = true;
            this.event = { ...data };
            this.submitted = false;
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
                <table
                    v-if="order?.package_items && order.package_items.length"
                    class="table w-100"
                >
                    <thead>
                        <tr>
                            <th>Artikelnummer</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="package_item of order.package_items"
                            :key="package_item.id"
                        >
                            <td>{{ package_item.item_number }}</td>
                            <td>
                                {{ package_item.quantity }}
                                {{ package_item.name }}
                            </td>
                            <td>
                                <b-link
                                    class="dropdown-item edit-item-btn"
                                    href="javascript: void(0);"
                                    @click="editDetails(package_item)"
                                >
                                    <i
                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                    ></i>
                                </b-link>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div v-else>
                    <div
                        v-for="item of totalItems"
                        class="align-items-start"
                        :key="item.id"
                    >
                        <p>
                            {{ item.quantity }} {{ item.product.packing_name }}
                        </p>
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
            </div>
        </b-card-body>
    </b-card>

    <b-modal
        class="fade"
        v-model="editModal"
        hide-footer
        header-class="bg-light p-3"
        title="Edit Package Item"
        id="editModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="name-field" class="form-label">Item Number</label>
                <input
                    type="text"
                    id="name-field"
                    class="form-control"
                    placeholder="Enter item number"
                    v-model="event.item_number"
                />
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="editModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        Update
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>
</template>
