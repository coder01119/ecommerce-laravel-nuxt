<template>
    <b-dropdown
        size="lg"
        variant="link"
        toggle-class="text-decoration-none"
        no-caret
        auto-close="outside"
    >
        <template #button-content>
            <div
                v-if="data?.payment_method?.paid == 1"
                :title="
                    data?.payment_method?.payment_method?.name +
                    ' - ' +
                    data?.payment_method?.transaction_id
                "
                class="circle green-circle m-auto cursor-pointer"
            ></div>
            <div v-else class="circle red-circle m-auto cursor-pointer"></div>
        </template>
        <div class="px-3">
            <b-form
                class="tablelist-form"
                autocomplete="off"
                novalidate
                @submit.prevent="handleSubmit"
            >
                <div
                    class="d-flex justify-content-start align-items-center gap-2 mt-2"
                >
                    <p class="m-0 w-20">Payment Status:</p>
                    <div
                        style="
                            height: 20px;
                            width: 34px;
                            border-radius: 10px;
                            padding: 2px;
                            display: flex;
                        "
                        :class="{
                            'green-circle': event.isPaid == 0,
                            'red-circle': event.isPaid == 1,
                        }"
                        v-on:click="event.isPaid = event.isPaid == 1 ? 0 : 1"
                        :style="{
                            justifyContent:
                                event.isPaid == 1 ? 'flex-end' : 'flex-start',
                        }"
                    >
                        <div
                            :class="{
                                'green-circle': event.isPaid == 1,
                                'red-circle': event.isPaid == 0,
                            }"
                            style="
                                height: 16px;
                                width: 16px;
                                border-radius: 10px;
                            "
                        ></div>
                    </div>
                </div>
                <div
                    v-if="event.isPaid == 1"
                    class="d-flex justify-content-start align-items-center gap-2 mt-3"
                >
                    <p class="m-0 w-20">Payment Method:</p>
                    <div>
                        <b-form-select
                            v-model="event.payment_method_id"
                            class="w-100"
                            :class="{
                                'is-invalid':
                                    submitted && !event.payment_method_id,
                            }"
                        >
                            <template #first>
                                <b-form-select-option :value="null" disabled>
                                    Select a payment method
                                </b-form-select-option>
                            </template>
                            <b-form-select-option
                                v-for="method of methods"
                                :key="method.id"
                                :value="method.id"
                            >
                                {{ method.name }}
                            </b-form-select-option>
                        </b-form-select>
                    </div>
                </div>
                <div
                    v-if="event.isPaid == 1"
                    class="d-flex justify-content-start align-items-center gap-2 mt-2"
                >
                    <p class="m-0 w-20">Transaction Id:</p>
                    <div>
                        <b-form-input
                            v-model="event.transaction_id"
                            placeholder="Transaction Id"
                            :class="{
                                'is-invalid':
                                    submitted && !event.transaction_id,
                            }"
                        ></b-form-input>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    <b-button
                        type="submit"
                        variant="primary"
                        :disabled="isUpdating"
                    >
                        <span
                            v-if="isUpdating"
                            class="spinner-border spinner-border-sm"
                            role="status"
                            aria-hidden="true"
                        ></span>
                        Update
                    </b-button>
                </div>
            </b-form>
        </div>
    </b-dropdown>
</template>

<script>
import { toast } from "vue3-toastify";
import api from "../../../utils/api";

export default {
    name: "PaymentStatusSwitcherDropdown",
    props: {
        data: {
            type: Object,
            required: true,
        },
    },
    data() {
        return {
            event: {
                isPaid: 0,
                payment_method_id: null,
                transaction_id: null,
            },

            submitted: false,
            methods: [],
            isUpdating: false,
        };
    },
    created() {
        this.event.isPaid = this.data?.payment_method?.paid;
        this.event.payment_method_id =
            this.data?.payment_method?.payment_method_id;
        this.event.transaction_id = this.data?.payment_method?.transaction_id;
    },
    async mounted() {
        this.getPaymentMethods();
    },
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
        async handleSubmit() {
            this.submitted = true;
            if (
                this.submitted &&
                (this.event.isPaid == 0 ||
                    (this.event.isPaid == 1 &&
                        this.event.payment_method_id &&
                        this.event.transaction_id))
            ) {
                this.isUpdating = true;
                await api
                    .post(`/orders/${this.data?.id}/payment`, {
                        payment_method_id: this.event.payment_method_id,
                        transaction_id: this.event.transaction_id,
                        paid: this.event.isPaid,
                    })
                    .then(({ data }) => {
                        this.$emit("updateOrder", data);
                        toast.success(
                            "The payment method has been successfully changed."
                        );
                        this.submitted = false;
                    })
                    .catch((error) => {
                        console.log("error response", error);
                    })
                    .finally(() => {
                        this.isUpdating = false;
                    });
            }
        },
    },
};
</script>

<style>
.circle {
    width: 16px; /* Adjust the size of the circles */
    height: 16px; /* Adjust the size of the circles */
    border-radius: 50%;
}

.green-circle {
    background: linear-gradient(to bottom right, #00ff00, #008000);
}

.red-circle {
    background: linear-gradient(to bottom right, #aa0000, #ff0000);
}
.w-20 {
    width: 120px;
}
</style>
