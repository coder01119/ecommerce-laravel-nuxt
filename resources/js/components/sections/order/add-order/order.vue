<script>
import CustomerSelector from "../../../common/CustomerSelector.vue";

import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "order", "setOrder", "setLoading"],
    data() {
        return {
            event: {
                order_number: null,
                date_start: this.formatDateToISO(new Date()),
                date_end: this.formatDateToISO(new Date()),
                shipping_customer_id: null,
                billing_customer_id: null,
                status_id: null,
                order_note: "",
                shipping_customer: null,
                billing_customer: null,
            },
            submitted: false,
            dataEdit: false,
            customers: [],
            statuses: [],

            modalType: "billing",
            modalShow: false,
        };
    },
    async mounted() {
        this.getCustomers();
        this.getOrderStatuses();
        if (this.order) {
            this.dataEdit = true;
            this.event = this.order;
            this.event.date_start = this.formatDateToISO(this.order.date_start);
            this.event.date_end = this.formatDateToISO(this.order.date_end);
        }
    },
    computed: {},
    watch: {},
    methods: {
        async getCustomers() {
            await api
                .get("/customers")
                .then(({ data }) => {
                    this.customers = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrderStatuses() {
            await api
                .get("/order_statuses")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        handleSubmit() {
            this.setLoading(true);
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.order_number &&
                    this.event.date_start &&
                    this.event.date_end &&
                    this.event.status_id &&
                    this.event.billing_customer_id &&
                    this.event.shipping_customer_id
                ) {
                    const order = {
                        ...this.event,
                    };

                    // Add customer data
                    api.put("/orders/" + this.event.id, order)
                        .then(async ({ data }) => {
                            toast.success("Updated product successfully.");
                            this.setOrder(data);
                            this.$router.push(`/order/${data.id}/edit/items`);
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
                        })
                        .finally(() => {
                            this.setLoading(false);
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.order_number &&
                    this.event.date_start &&
                    this.event.date_end &&
                    this.event.status_id &&
                    this.event.billing_customer_id &&
                    this.event.shipping_customer_id
                ) {
                    const order = {
                        ...this.event,
                        ip_address: "127.0.0.1",
                    };

                    // Add customer data
                    api.post("/orders", order)
                        .then(async ({ data }) => {
                            toast.success("Created order successfully.");
                            this.setOrder(data);

                            this.$router.push(`/order/${data.id}/edit/items`);
                            // setTimeout(() => {
                            //     this.switchTab(2);
                            // }, 500);
                        })
                        .catch((error) => {
                            console.log("Error", error);
                            // for (let key in data) {
                            //     let values = data[key];

                            //     for (let i = 0; i < values.length; i++) {
                            //         toast.error(`${values[i]}`);
                            //     }
                            // }
                        })
                        .finally(() => {
                            this.setLoading(false);
                        });
                }
            }
        },

        openBillingCustomerModal() {
            this.modalType = "billing";
            this.modalShow = true;
        },
        openShippingCustomerModal() {
            this.modalType = "shipping";
            this.modalShow = true;
        },

        setModalShow(value) {
            this.modalShow = value;
        },

        setSelectedCustomer(customer) {
            if (this.modalType === "billing") {
                this.event.billing_customer = customer;
                this.event.billing_customer_id = customer.id;
            } else {
                this.event.shipping_customer = customer;
                this.event.shipping_customer_id = customer.id;
            }
        },
    },
    components: {
        CustomerSelector,
    },
};
</script>

<template>
    <b-form
        class="tablelist-form"
        autocomplete="off"
        novalidate
        @submit.prevent="handleSubmit"
    >
        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col xxl="4">
                                <b-card-title
                                    title-tag
                                    class="b-card-title mb-3"
                                >
                                    Order
                                </b-card-title>
                                <p class="text-muted">Order Information</p>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3 align-items-center">
                                    <label
                                        for="productCategories"
                                        class="form-label"
                                    >
                                        Order Number *
                                    </label>

                                    <b-form-input
                                        type="text"
                                        v-model="event.order_number"
                                        :class="{
                                            'is-invalid':
                                                submitted &&
                                                !event.order_number,
                                        }"
                                    ></b-form-input>
                                </b-row>
                                <b-row class="mb-3">
                                    <b-col md="6">
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Billing Customer *
                                        </label>
                                        <div>
                                            <b-button
                                                variant="outline-secondary"
                                                class="w-100 select-dropdown"
                                                @click="
                                                    openBillingCustomerModal
                                                "
                                            >
                                                {{
                                                    event.billing_customer
                                                        ?.first_name
                                                }}
                                                {{
                                                    event.billing_customer
                                                        ?.last_name
                                                }}
                                            </b-button>
                                        </div>
                                    </b-col>
                                    <b-col>
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Shipping Customer *
                                        </label>
                                        <div>
                                            <b-button
                                                variant="outline-secondary"
                                                class="w-100 select-dropdown"
                                                @click="
                                                    openShippingCustomerModal
                                                "
                                            >
                                                {{
                                                    event.shipping_customer
                                                        ?.first_name
                                                }}
                                                {{
                                                    event.shipping_customer
                                                        ?.last_name
                                                }}
                                            </b-button>
                                        </div>
                                    </b-col>
                                </b-row>
                                <b-row class="mb-3">
                                    <b-col md="6">
                                        <label
                                            for="productName"
                                            class="form-label"
                                        >
                                            Start Date
                                            <span class="text-danger"> * </span>
                                        </label>

                                        <b-form-input
                                            type="date"
                                            id="exampleInputdate"
                                            v-model="event.date_start"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.date_start,
                                            }"
                                        ></b-form-input>
                                    </b-col>
                                    <b-col>
                                        <label
                                            for="productName"
                                            class="form-label"
                                        >
                                            End Date
                                            <span class="text-danger"> * </span>
                                        </label>

                                        <b-form-input
                                            type="date"
                                            id="exampleInputdate"
                                            v-model="event.date_end"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.date_end,
                                            }"
                                        ></b-form-input>
                                    </b-col>
                                </b-row>
                                <b-row class="mb-3">
                                    <b-col md="6">
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Status
                                        </label>

                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="event.status_id"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.status_id,
                                            }"
                                        >
                                            <option></option>
                                            <option
                                                v-for="status of statuses"
                                                :key="status.id"
                                                :value="status.id"
                                            >
                                                {{ status.name }}
                                            </option>
                                        </b-form-select>
                                    </b-col>
                                </b-row>
                                <b-row class="mb-3">
                                    <b-col>
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Order Note
                                        </label>

                                        <b-form-textarea
                                            v-model="event.order_note"
                                        ></b-form-textarea>
                                    </b-col>
                                </b-row>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <div class="hstack gap-2 justify-content-end mb-3">
            <b-button type="submit" variant="primary">
                {{ this.dataEdit ? "Update" : "Submit" }}
            </b-button>
        </div>

        <CustomerSelector
            :modalShow="modalShow"
            :setModalShow="setModalShow"
            :customers="customers"
            :setSelectedCustomer="setSelectedCustomer"
        />
    </b-form>
</template>

<style scoped>
.select-dropdown {
    border: 1px solid #ced4da;
}
.select-dropdown:hover {
    background-color: transparent;
    color: black;
}
</style>
