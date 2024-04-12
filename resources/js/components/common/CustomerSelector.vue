<script>
import { customers } from "../../common/data";
import api from "../../utils/api";

export default {
    props: ["modalShow", "setModalShow", "customers", "setSelectedCustomer"],
    data() {
        return {
            isModalShow: false,
            search: "",
            filteredCustomers: [],
            isSearching: false,
        };
    },
    watch: {
        modalShow() {
            this.isModalShow = this.modalShow;
        },
        isModalShow() {
            this.setModalShow(this.isModalShow);
        },
        customers() {
            this.filteredCustomers = this.customers;
        },
    },
    computed: {
        // filteredCustomers() {
        //     return this.customers.filter((customer) => {
        //         if (!this.search) {
        //             return true;
        //         }
        //         return (
        //             (customer.first_name + " " + customer.last_name)
        //                 .toLowerCase()
        //                 .includes(this.search.toLowerCase()) ||
        //             customer.email
        //                 .toLowerCase()
        //                 .includes(this.search.toLowerCase()) ||
        //             customer.wefact_debtor_code
        //                 .toLowerCase()
        //                 .includes(this.search.toLowerCase()) ||
        //             customer.id.toString().includes(this.search)
        //         );
        //     });
        // },
    },
    methods: {
        select(customer) {
            this.setSelectedCustomer(customer);
            this.setModalShow(false);
        },
        filterCustomers() {
            this.isSearching = true;

            this.filteredCustomers = this.customers.filter((customer) => {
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
                    customer.phone.includes(this.search) ||
                    customer.wefact_debtor_code
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    customer.id.toString().includes(this.search)
                );
            });

            this.isSearching = false;
        },
    },
};
</script>

<template>
    <b-modal v-model="isModalShow" hide-footer title="Select a customer">
        <div class="d-flex gap-2">
            <b-form-input
                v-model="search"
                placeholder="Search customer"
                class="mb-2"
                v-on:keyup.enter="filterCustomers"
            />
            <b-button variant="primary" class="mb-2" @click="filterCustomers">
                <i v-if="isSearching" class="ph ph-spinner-gap"></i>
                <i v-else class="ph ph-magnifying-glass"></i>
            </b-button>
        </div>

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
