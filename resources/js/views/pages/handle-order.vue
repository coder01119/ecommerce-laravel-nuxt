<script>
import ShippingCustomerCard from "../../components/sections/handle-order/ShippingCustomerCard.vue";
import ShippingMethodCard from "../../components/sections/handle-order/ShippingMethodCard.vue";

import { toast } from "vue3-toastify";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";
import axios from "axios";
import { usePrintersStore } from "../../store/printers";
import PackingItemsList from "../../components/sections/handle-order/PackingItemsList.vue";
import PickupPointModal from "../../components/sections/pickup-point-map/pickup-point-modal.vue";
import Swal from "sweetalert2";

export default {
    data: {
        title: "Handle order",
        searchInput: {
            focus: false,
            value: null,
        },
        order: {},
        placeholderOrders: [],
        isLoading: false,
        print: {
            countLabels: 1,
        },
        items: [
            {
                text: "Ecommerce",
                href: "/",
            },
            {
                text: "Handle order",
                active: true,
            },
        ],
        api_key: import.meta.env.VITE_APP_BEARER_TOKEN,
        orderBarcode: {
            barcode: "",
            lastTime: Date.now(),
        },
        isMapOpen: false,
        labelPrint: {
            transmission: {
                loading_date: null,
                pickup_date: null,
            },
        },
    },
    mounted() {
        // Attach a click event listener to the document
        document.addEventListener("click", this.handleClickOutside);
        document.addEventListener("keydown", this.detectBarcode);
    },
    unmounted() {
        // Remove the click event listener when the component is about to be destroyed
        document.removeEventListener("click", this.handleClickOutside);
        document.removeEventListener("keydown", this.detectBarcode);
    },
    methods: {
        detectBarcode(event) {
            const currentTime = Date.now();

            if (currentTime - this.orderBarcode.lastTime > 100)
                this.orderBarcode.barcode = "";

            this.orderBarcode.lastTime = currentTime;

            const elements = document.querySelectorAll("button");
            elements.forEach((el) => el.blur());

            if (event.key === "Enter") {
                if (this.orderBarcode.barcode) {
                    if (
                        Object.keys(this.order).length &&
                        this.orderBarcode.barcode.indexOf("H") == -1
                    ) {
                        this.scanPackageItem(this.orderBarcode.barcode);
                    } else if (
                        !Object.keys(this.order).length ||
                        this.order?.order_number != this.orderBarcode.barcode
                    ) {
                        toast.success(
                            `Order ${this.orderBarcode.barcode} is scanned`
                        );

                        this.selectOrder(this.orderBarcode.barcode);
                    }

                    this.orderBarcode.barcode = "";
                }
            } else if (/^[a-zA-Z0-9]$/.test(event.key)) {
                this.orderBarcode.barcode += event.key;
            }
        },

        async getOrders() {
            if (this.searchInput.value) {
                const queryString =
                    "limit=10&page=1&query_string=" + this.searchInput.value;

                await api
                    .get(`/orders?${queryString}`)
                    .then(({ data }) => {
                        this.placeholderOrders = data.data;
                    })
                    .catch(({ response: { data } }) => {});
            }
        },

        scanPackageItem(itemNumber) {
            if (
                Object.keys(this.order).length &&
                this.order?.package_items.length
            ) {
                let is_found = false;

                this.order.package_items.forEach((packageItem) => {
                    if (packageItem?.packageable?.item_number == itemNumber) {
                        if (packageItem.count_scanned != packageItem.quantity) {
                            api.post(`/package-items/${packageItem.id}/scan`)
                                .then(({ data }) => {
                                    packageItem.count_scanned =
                                        data.count_scanned;
                                })
                                .finally(() => {
                                    toast.success(
                                        `Product #${this.orderBarcode.barcode} is scanned`
                                    );
                                });
                        } else {
                            toast.error(
                                `Product #${this.orderBarcode.barcode} is already scanned`
                            );
                        }

                        is_found = true;
                    }
                });

                if (!is_found)
                    toast.error(
                        `This order don’t have #${this.orderBarcode.barcode}`
                    );
            }
        },

        handleClickOutside(event) {
            const targetElement = this.$refs.searchOrder;
            if (!targetElement.contains(event.target)) {
                this.searchInput.focus = false;
            }
        },
        searchOrders() {
            this.getOrders();
        },
        clearOrder() {
            this.order = {};
            this.searchInput = {
                focus: false,
                value: null,
            };
        },
        focusSearchInput() {
            this.searchInput.focus = true;
        },
        blurSearchInput() {
            this.searchInput.focus = false;
        },
        async createPackingItems() {
            this.isLoading = true;

            await api
                .post(`/orders/${this.order.id}/create-package-items`)
                .then(({ data }) => {
                    this.order.package_items = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async getOrderPackageItems() {
            await api
                .get(`/orders/${this.order.id}/package-items`)
                .then(({ data }) => {
                    this.order.package_items = data;
                })
                .catch(({ response: { data } }) => {});
        },
        async selectOrder(orderId) {
            this.isLoading = true;
            this.searchInput.focus = false;

            await api
                .get(`/orders/${orderId}/`)
                .then(({ data }) => {
                    this.labels = data.labels;
                    this.order = data;

                    this.getOrderPackageItems();

                    if (this.order?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            this.order?.shipping_method?.data
                        );
                    }

                    this.searchInput.value = orderId;
                })
                .catch(({ response: { data } }) => {
                    toast.error(`Order ${orderId} is not found`);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async sendLabelApi(is_return) {
            this.isLoading = true;

            if (!this.printersStore.hasDefaultPrinter()) {
                await this.printersStore.getPrinters();
            }

            let url = `${window.location.protocol}//${
                window.location.host
            }/api/orders/${
                this.order.id
            }/print-shipment?is_return=${+is_return}&count_labels=${
                this.print.countLabels
            }`;

            await axios.post("http://127.0.0.1:1337/print", null, {
                params: {
                    url,
                    printer: this.printersStore.defaultPrinter,
                },
                headers: {
                    Authorization: `Bearer ${this.api_key}`,
                },
            });

            await api
                .get(`/orders/${this.order.id}/`)
                .then(({ data }) => {
                    this.order = data;

                    if (this.order?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            this.order?.shipping_method?.data
                        );
                    }
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async printLabel(is_return = false) {
            if (
                is_return &&
                this.order.shipments.find((el) => el.is_return) == null
            ) {
                this.sendLabelApi(is_return);
                return true;
            } else if (
                !is_return &&
                this.order.shipments.find((el) => !el.is_return) == null
            ) {
                this.sendLabelApi(is_return);
                return true;
            }

            Swal.fire({
                title: "Do you really wanne print, there is already a label printed",
                text: "",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#34c38f",
                cancelButtonColor: "#f46a6a",
                cancelButtonText: "Annuleren",
                confirmButton: "me-2",
                confirmButtonText: " Ja",
            }).then(async (result) => {
                if (result.value) {
                    this.sendLabelApi(is_return);
                }
            });
        },
        async downloadLabels(shipment_id) {
            this.isLoading = true;

            if (!this.printersStore.hasDefaultPrinter()) {
                await this.printersStore.getPrinters();
            }

            let url = `${window.location.protocol}//${window.location.host}/api/shipments/${shipment_id}/download-labels`;

            await axios
                .post("http://127.0.0.1:1337/print", null, {
                    params: {
                        url,
                        printer: this.printersStore.defaultPrinter,
                    },
                    headers: {
                        Authorization: `Bearer ${this.api_key}`,
                    },
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async updateCustomer(customerId, data) {
            this.isLoading = true;
            await api.put("/customers/" + customerId, data).finally(() => {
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
    computed: {
        labels() {
            if (!this.order?.shipments) return [];

            let labels = [];

            this.order.shipments.forEach((shipment) => {
                if (!shipment.is_return) {
                    labels = [...labels, ...shipment.labels];
                }
            });

            return labels;
        },
        returnLabels() {
            if (!this.order?.shipments) return [];

            let labels = [];

            this.order.shipments.forEach((shipment) => {
                if (shipment.is_return) {
                    labels = [...labels, ...shipment.labels];
                }
            });

            return labels;
        },
    },
    setup() {
        const printersStore = usePrintersStore();

        return { printersStore };
    },
    components: {
        PickupPointModal,
        Layout,
        PageHeader,
        PackingItemsList,
        ShippingCustomerCard,
        ShippingMethodCard,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col lg="10">
                <b-row class="mb-4">
                    <b-col sm="12">
                        <h4>Enter order number</h4>
                        <b-form autocomplete="off" novalidate>
                            <div class="position-relative" ref="searchOrder">
                                <b-form-input
                                    type="text"
                                    class="form-control search"
                                    placeholder=""
                                    v-model="searchInput.value"
                                    @input="searchOrders"
                                    @focus="focusSearchInput"
                                ></b-form-input>

                                <div
                                    id="orders-list-id"
                                    class="position-absolute w-100 z-3"
                                    style="max-height: 400px; overflow-y: auto"
                                    v-if="
                                        placeholderOrders.length > 0 &&
                                        searchInput.focus
                                    "
                                >
                                    <b-card
                                        v-for="(
                                            item, index
                                        ) of placeholderOrders"
                                        :key="index"
                                        :title="item.order_number"
                                        @click="selectOrder(item.id)"
                                        class="mb-0"
                                    >
                                        <b-card-text>
                                            {{
                                                item.billing_customer
                                                    ?.first_name
                                            }}
                                            {{
                                                item.billing_customer?.last_name
                                            }}
                                        </b-card-text>
                                    </b-card>
                                </div>

                                <button
                                    class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center position-absolute end-0 top-0"
                                    type="button"
                                    @click="clearOrder"
                                >
                                    <div class="btn-content">Clear</div>
                                </button>
                            </div>
                            <!-- <i class="ri-search-line search-icon"></i> -->
                        </b-form>
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col sm="12">
                        <div class="d-flex align-items-end">
                            <h3>Order #{{ order.order_number }}</h3>
                            <h4 class="ms-5">
                                {{ formatDateYMD(order?.date_start) }}
                                {{
                                    order?.date_start != order?.date_end
                                        ? `tot ${formatDateYMD(
                                              order?.date_end
                                          )}`
                                        : ""
                                }}
                            </h4>
                        </div>
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col xxl="6" sm="12">
                        <ShippingCustomerCard
                            :order="order"
                            @update-customer="updateCustomer"
                        />
                    </b-col>
                    <b-col xxl="6" sm="12">
                        <ShippingMethodCard
                            :order="order"
                            @open-pickup-points-map="openPickupPointsMap"
                        />
                    </b-col>
                </b-row>

                <b-row v-if="Object.keys(order).length">
                    <b-col sm="12">
                        <PackingItemsList
                            :order="order"
                            class="mt-3"
                            @create-packing-items="createPackingItems"
                        />
                    </b-col>
                </b-row>
            </b-col>
            <b-col lg="2">
                <div
                    v-if="
                        Object.keys(order).length &&
                        (order.shipping_method?.method.service_code ==
                            'transmission' ||
                            order.shipping_method?.method.service_code ==
                                'postnl-3085' ||
                            (order.shipping_method?.method.service_code ==
                                'postnl-3533' &&
                                order.shipping_method?.data
                                    ?.sjoeff_pickup_point))
                    "
                    class="h-100"
                >
                    <div class="card">
                        <div class="card-header">
                            <h4>Labels</h4>
                        </div>
                        <div
                            class="h-100 d-flex justify-content-center align-items-stretch gap-3 container-fluid card-body"
                        >
                            <div class="w-25 flex-shrink-0">
                                <b-input-group>
                                    <b-input-group-prepend>
                                        <button
                                            class="w-100 btn btn-primary btn-sm rounded-0"
                                            @click="
                                                () =>
                                                    print.countLabels - 1 > 0
                                                        ? --print.countLabels
                                                        : print.countLabels
                                            "
                                        >
                                            -
                                        </button>
                                    </b-input-group-prepend>
                                    <b-form-input
                                        type="number"
                                        class="h-100 w-100 fs-2xl text-center"
                                        min="0"
                                        max="100"
                                        step="1"
                                        v-model="print.countLabels"
                                    />
                                    <b-input-group-append>
                                        <button
                                            class="w-100 btn btn-primary btn-sm rounded-0"
                                            @click="() => ++print.countLabels"
                                        >
                                            +
                                        </button>
                                    </b-input-group-append>
                                </b-input-group>
                            </div>

                            <div class="flex-grow-1 d-flex flex-column">
                                <button
                                    class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center mb-3 w-100 flex-grow-1"
                                    type="button"
                                    @click="printLabel(false)"
                                >
                                    <div class="btn-content">
                                        <i
                                            class="bi bi-printer align-baseline me-1"
                                        ></i>
                                        Heen label
                                    </div>
                                </button>

                                <button
                                    class="btn btn-primary btn-md add-btn d-flex flex-column justify-content-center align-items-center w-100 flex-grow-1"
                                    type="button"
                                    @click="printLabel(true)"
                                >
                                    <div class="btn-content">
                                        <i
                                            class="bi bi-printer align-baseline me-1"
                                        ></i>
                                        Retour label
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-4">
                                <h5 class="mb-2">Heen labels</h5>
                                <div>
                                    <div
                                        v-for="label of labels"
                                        :key="label.id"
                                        class="d-flex align-items-center justify-content-between w-100 mb-2"
                                    >
                                        <p class="mb-0 fs-xl w-100">
                                            {{ label.waybill }}
                                        </p>
                                        <b-link
                                            class="dropdown-item remove-item-btn text-end"
                                            @click="
                                                downloadLabels(
                                                    label.shipment_id
                                                )
                                            "
                                            href="javascript: void(0);"
                                            ><i class="bi bi-download"></i>
                                        </b-link>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h5 class="mb-2">Retour labels</h5>

                                <div
                                    v-for="label of returnLabels"
                                    :key="label.id"
                                    class="d-flex align-items-center justify-content-between w-100 mb-2"
                                >
                                    <p class="mb-0 fs-xl w-100">
                                        {{ label.waybill }}
                                    </p>
                                    <b-link
                                        class="dropdown-item remove-item-btn text-end"
                                        @click="
                                            downloadLabels(label.shipment_id)
                                        "
                                        href="javascript: void(0);"
                                        ><i class="bi bi-download"></i>
                                    </b-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    v-else-if="Object.keys(order).length"
                    class="h-100 d-flex flex-column justify-content-center align-items-center container-fluid"
                >
                    <h4 class="text-center mb-4">
                        This order can not have labels
                    </h4>
                </div>
            </b-col>
        </b-row>

        <PickupPointModal
            :isMapOpen="isMapOpen"
            :zipcode="order?.shipping_customer?.zipcode"
            @update-pickup-point="updatePickupPoint"
        />
        <LoadingIndicator :isLoading="isLoading" />
    </Layout>
</template>
