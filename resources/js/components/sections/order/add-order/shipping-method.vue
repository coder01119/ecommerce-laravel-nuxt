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
        };
    },
    async mounted() {
        this.getShippingMethods();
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
    watch: {
        selectedMethod() {
            if (this.selectedMethod) {
                this.calculatePrice();
            }
        },
    },
    created() {},
    methods: {
        async getShippingMethods() {
            await api
                .get("/shipping_methods")
                .then(({ data }) => {
                    this.methods = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async calculatePrice() {
            const address = this.order.shipping_customer.full_address;

            await api
                .post(
                    `/shipping_methods/${this.selectedMethod?.id}/calculate`,
                    { address }
                )
                .then(({ data }) => {
                    console.log("data", data);
                    this.price = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async selectMethod(data) {
            this.selectedMethod = data;
        },
        async handleSubmit() {
            console.log("______________________________");
            if (this.selectedMethod) {
                await api
                    .post(`/orders/${this.order?.id}/shipping`, {
                        shipping_method_id: this.selectedMethod.id,
                    })
                    .then(({ data }) => {
                        this.setOrder(data);
                        toast.success(
                            "The shipping method has been successfully changed."
                        );
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            }
        },
        formatPrice(price) {
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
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
                                            order?.shipping_method?.method
                                                ?.id == method?.id
                                                ? true
                                                : false
                                        "
                                    />
                                    <label
                                        class="form-check-label d-flex gap-2 align-items-center"
                                        :for="'shippingMethod' + method?.id"
                                    >
                                        <span class="avatar-sm">
                                            <span
                                                class="avatar-title bg-light rounded text-body fs-4"
                                            >
                                                <i class="bi bi-truck"></i>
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
                                        <!-- <span
                                        class="fs-3xl float-end mt-2 text-wrap d-block fw-semibold"
                                    >
                                        Free
                                    </span> -->
                                    </label>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col md="6">
                <b-card no-body>
                    <b-card-header>
                        <b-card-title title-tag="h6" class="mb-0"
                            >Total order amount</b-card-title
                        >
                    </b-card-header>
                    <b-card-body class="pt-4">
                        <div class="table-responsive table-card">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td>Sub Total :</td>
                                        <td class="text-end">
                                            {{ formatPrice(total) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Shipping Charge :</td>
                                        <td class="text-end">
                                            {{ formatPrice(price) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Estimated Tax :</td>
                                        <td class="text-end">
                                            {{ formatPrice(0) }}
                                        </td>
                                    </tr>
                                    <tr class="border-top border-top-dashed">
                                        <th scope="row">Total :</th>
                                        <th class="text-end">
                                            {{ formatPrice(total + price) }}
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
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
