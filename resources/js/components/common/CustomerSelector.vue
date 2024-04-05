<script>
import api from "../../utils/api";

export default {
    props: ["modalShow", "setModalShow", "customers", "setSelectedCustomer"],
    data() {
        return {
            isModalShow: false,
            search: "",
        };
    },
    watch: {
        modalShow() {
            this.isModalShow = this.modalShow;
        },
        isModalShow() {
            this.setModalShow(this.isModalShow);
        },
    },
    computed: {
        filteredCustomers() {
            return this.customers.filter((customer) => {
                if (!this.search) {
                    return true;
                }
                return (
                    (customer.first_name + " " + customer.last_name)
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    customer.email
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    customer.phone
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    customer.wefact_debtor_code
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    customer.id.toString().includes(this.search)
                );
            });
        },
    },
    mounted() {},
    methods: {
        select(customer) {
            this.setSelectedCustomer(customer);
            this.setModalShow(false);
        },
    },
};
</script>

<template>
    <b-modal v-model="isModalShow" hide-footer title="Select a customer">
        <b-form-input
            v-model="search"
            placeholder="Search customer"
            class="mb-2"
        />
        <div class="customer-list">
            <div
                v-for="customer of filteredCustomers"
                :key="customer.id"
                class="customer-item d-flex gap-4 align-items-center"
                @click="select(customer)"
            >
                <div style="width: 50px">
                    {{ customer.id }} <br />
                    {{ customer?.wefact_debtor_code }}
                </div>
                <div>
                    <h6 class="m-0 normal">
                        {{ customer.first_name }} {{ customer.last_name }}
                    </h6>
                    <p class="m-0 text-muted">
                        {{ customer.email }},
                        {{ customer.phone }}
                    </p>
                    <p class="m-0 text-muted">
                        {{ customer.full_address }}
                    </p>
                </div>
            </div>
        </div>
    </b-modal>
</template>

<style scoped>
.customer-list {
    cursor: pointer;
    max-height: 400px;
    overflow-y: auto;
}

.customer-item {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
}

.customer-item:hover {
    background-color: #e2f0fe;
}
</style>
