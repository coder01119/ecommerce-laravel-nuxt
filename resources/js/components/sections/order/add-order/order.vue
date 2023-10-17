<script>
import Multiselect from "@vueform/multiselect";
import axios from "axios";
import { toast } from "vue3-toastify";

export default {
    props: ["switchTab", "order", "setOrder"],
    data() {
        return {
            event: {
                date_start: this.formatDateYMD(new Date()),
                date_end: this.formatDateYMD(new Date()),
                shipping_customer_id: null,
                billing_customer_id: null,
                status_id: null,
            },
            submitted: false,
            dataEdit: false,
            customers: [],
            statuses: [],
        };
    },
    async mounted() {
        this.getCustomers();
        this.getOrderStatuses();
        if (this.order) {
            this.dataEdit = true;
            this.event = this.order;
            this.event.date_start = this.formatDateYMD(this.order.date_start)
            this.event.date_end = this.formatDateYMD(this.order.date_end)
        }
    },
    computed: {},
    watch: {},
    methods: {
        async getCustomers() {
            await axios
                .get("/api/customers")
                .then(({ data }) => {
                    this.customers = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrderStatuses() {
            await axios
                .get("/api/order_statuses")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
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
                    axios
                        .put("/api/orders/" + this.event.id, order)
                        .then(async ({ data }) => {
                            toast.success("Updated product successfully.");
                            this.setOrder(data);
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
                        })
                        .finally(() => {
                            //
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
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
                    axios
                        .post("/api/orders", order)
                        .then(async ({ data }) => {
                            toast.success("Created order successfully.");
                            this.setOrder(data);
                            setTimeout(() => {
                                this.switchTab("Items");
                            }, 500);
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
                            //
                        });
                }
            }
        },
        formatDateYMD(date) {
            const newDate = new Date(date);
            const year = newDate.getFullYear();
            const month = newDate.getMonth() + 1;
            const day = newDate.getDate();
            const formattedDate = `${year}-${month < 10 ? "0" : ""}${month}-${
                day < 10 ? "0" : ""
            }${day}`;
            console.log(formattedDate);
            return formattedDate;
        },
    },
    components: {
        Multiselect,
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
                                <b-row class="mb-3">
                                    <b-col md="6">
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Billing Customer *
                                        </label>

                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="event.billing_customer_id"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.billing_customer_id,
                                            }"
                                        >
                                            <option></option>
                                            <option
                                                v-for="customer of customers"
                                                :key="customer.id"
                                                :value="customer.id"
                                                :disabled="
                                                    event.shipping_customer_id ==
                                                    customer.id
                                                "
                                            >
                                                {{ customer.first_name }}
                                                {{ customer.last_name }}
                                                <span
                                                    v-if="
                                                        event.shipping_customer_id ==
                                                        customer.id
                                                    "
                                                >
                                                    (Shippping Cusomer)
                                                </span>
                                            </option>
                                        </b-form-select>
                                    </b-col>
                                    <b-col>
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Shipping Customer *
                                        </label>

                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="event.shipping_customer_id"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.shipping_customer_id,
                                            }"
                                        >
                                            <option></option>
                                            <option
                                                v-for="customer of customers"
                                                :key="customer.id"
                                                :value="customer.id"
                                                :disabled="
                                                    event.billing_customer_id ==
                                                    customer.id
                                                "
                                            >
                                                {{ customer.first_name }}
                                                {{ customer.last_name }}
                                                <span
                                                    v-if="
                                                        event.billing_customer_id ==
                                                        customer.id
                                                    "
                                                >
                                                    (Billing Cusomer)
                                                </span>
                                            </option>
                                        </b-form-select>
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
                                            Start Date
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
    </b-form>
</template>
