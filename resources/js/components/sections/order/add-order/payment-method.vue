<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "order", "setOrder"],
    data() {
        return {
            methods: [],
            selectedMethod: null,
            price: 0,
            submitted: false,
            event: {
                transaction_id: null
            }
        };
    },
    async mounted() {
        this.getPaymentMethods();
        this.event.transaction_id = this.order?.payment_method?.transaction_id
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
            this.selectedMethod = data;
        },
        async handleSubmit() {
            this.submitted = true
            if (this.submitted && this.selectedMethod && this.event.transaction_id) {
                await api
                    .post(`/orders/${this.order?.id}/payment`, {
                        payment_method_id: this.selectedMethod.id,
                        transaction_id: this.event.transaction_id
                    })
                    .then(({ data }) => {
                        this.setOrder(data);
                        toast.success(
                            "The payment method has been successfully changed."
                        );
                        this.submitted = false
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
                            <h5 class="fs-md mb-3">Shipping Method</h5>
                            <div v-for="method of methods">
                                <div
                                    class="form-check card-radio"
                                    v-on:click="selectMethod(method)"
                                >
                                    <input
                                        :id="'shippingMethod' + method?.id"
                                        name="shippingMethod"
                                        type="radio"
                                        class="form-check-input"
                                        :checked="
                                            method?.id == selectedMethod?.id ||
                                            order?.payment_method?.payment_method
                                                ?.id == method?.id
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
                            <b-col>
                                <label
                                    for="productName"
                                    class="form-label"
                                >
                                    Transaction ID
                                    <span class="text-danger"> * </span>
                                </label>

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
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <div class="d-flex justify-content-end gap-2 mb-3">
            <div>
                <router-link :to="`/orders/view/${order.id}`">
                    <b-button variant="secondary">View</b-button>
                </router-link>
            </div>
            <div>
                <b-button type="submit" variant="primary"> Update </b-button>
            </div>
        </div>
    </b-form>
</template>
