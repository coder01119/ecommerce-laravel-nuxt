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
                return (customer.first_name + " " + customer.last_name)
                    .toLowerCase()
                    .includes(this.search.toLowerCase());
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
    <b-modal v-model="isModalShow" hide-footer title="Select a customerg">
        <b-form-input
            v-model="search"
            placeholder="Search customer"
            class="mb-2"
        />
        <div class="customer-list">
            <div
                v-for="customer of filteredCustomers"
                :key="customer.id"
                class="customer-item"
                @click="select(customer)"
            >
                {{ customer.first_name }} {{ customer.last_name }}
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
</style>
