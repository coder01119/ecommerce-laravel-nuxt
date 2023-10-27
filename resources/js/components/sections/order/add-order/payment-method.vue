<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "order", "setOrder"],
    data() {
        return {
            methods: [],
            price: 0,
            submitted: false,
            event: {
                payment_method_id:
                    this.order?.payment_method?.payment_method_id,
                transaction_id: this.order?.payment_method?.transaction_id,
                paid: this.order?.payment_method?.paid == 1 ? true : false,
            },
        };
    },
    async mounted() {
        this.getPaymentMethods();
    },
    computed: {
        total() {
            var sum = 0;
            for (let i = 0; i < this.order.items.length; i++) {
                const item = this.order.items[i];
                sum += item?.total + item?.tax_total;
            }
            return sum;
        },
    },
    watch: {},
    created() {},
    methods: {
        async getPaymentMethods() {
            await api
                .get("/payment_methods")
                .then(({ data }) => {
                    this.methods = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async selectMethod(data) {
            this.event.payment_method_id = data.id;
        },
        async handleSubmit() {
            this.submitted = true;
            if (
                this.submitted &&
                this.event.payment_method_id &&
                this.event.transaction_id
            ) {
                await api
                    .post(`/orders/${this.order?.id}/payment`, {
                        payment_method_id: this.event.payment_method_id,
                        transaction_id: this.event.transaction_id,
                        paid: this.event.paid,
                    })
                    .then(({ data }) => {
                        this.setOrder(data);
                        toast.success(
                            "The payment method has been successfully changed."
                        );
                        this.submitted = false;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            }
        },
    },
    components: {},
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
            <b-col md="6">
                <b-card no-body>
                    <b-card-body>
                        <div>
                            <h5 class="fs-md mb-3">Payment Method</h5>
                            <div v-for="method of methods">
                                <div
                                    class="form-check card-radio"
                                    v-on:click="selectMethod(method)"
                                >
                                    <input
                                        :id="'paymentMethod' + method?.id"
                                        name="paymentMethod"
                                        type="radio"
                                        class="form-check-input"
                                        :checked="
                                            method?.id ==
                                                this.event?.payment_method_id ||
                                            order?.payment_method
                                                ?.payment_method?.id ==
                                                method?.id
                                                ? true
                                                : false
                                        "
                                    />
                                    <label
                                        class="form-check-label d-flex gap-2 align-items-center"
                                        :for="'paymentMethod' + method?.id"
                                    >
                                        <span class="avatar-sm">
                                            <span
                                                class="avatar-title bg-light rounded text-body fs-4"
                                            >
                                                <i class="ph-money"></i>
                                            </span>
                                        </span>
                                        <span class="flex-grow-1">
                                            <span
                                                class="fs-md fw-medium mb-1 text-wrap d-block"
                                            >
                                                {{ method?.name }}</span
                                            >
                                            <span
                                                class="text-muted fw-normal text-wrap d-block"
                                                >{{ method?.cost }}</span
                                            >
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col md="6">
                <b-card no-body>
                    <b-card-body>
                        <div>
                            <b-row class="mb-3 align-items-center">
                                <b-col md="3">
                                    <label for="productName" class="form-label">
                                        Transaction ID :
                                    </label>
                                </b-col>
                                <b-col md="9">
                                    <b-form-input
                                        type="text"
                                        v-model="event.transaction_id"
                                        :class="{
                                            'is-invalid':
                                                submitted &&
                                                !event.transaction_id,
                                        }"
                                    ></b-form-input>
                                </b-col>
                            </b-row>
                            <b-row class="mb-3">
                                <b-col md="3">
                                    <label for="productName" class="form-label">
                                        Status
                                    </label>
                                </b-col>
                                <b-col md="9">
                                    <b-form-group
                                        class="form-radio-success mb-3"
                                    >
                                        <b-form-checkbox
                                            class=""
                                            id="SwitchCheck3"
                                            switch
                                            variant="success"
                                            v-model="event.paid"
                                        >
                                            <span
                                                class="text-danger"
                                                v-if="event?.paid == 0"
                                            >
                                                Unpaid
                                            </span>
                                            <span class="text-success" v-else>
                                                Paid
                                            </span>
                                        </b-form-checkbox>
                                    </b-form-group>
                                </b-col>
                            </b-row>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <div class="d-flex justify-content-between">
            <b-button
                variant="outline-secondary"
                v-on:click="switchTab('shipping-method')"
            >
                Back
            </b-button>
            <div class="d-flex justify-content-end gap-2">
                <div>
                    <router-link :to="`/order/${order.id}/view`">
                        <b-button variant="secondary">View</b-button>
                    </router-link>
                </div>
                <div>
                    <b-button type="submit" variant="primary">Update</b-button>
                </div>
            </div>
        </div>
    </b-form>
</template>
