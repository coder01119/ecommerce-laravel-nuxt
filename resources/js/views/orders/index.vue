<script>
import { CountTo } from "vue3-count-to";

import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import { toast } from "vue3-toastify";

import DeleteModal from "./../../components/delete_modal.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import multiUser from "../../../images/users/multi-user.jpg";
import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Orders",
            items: [
                {
                    text: "Ecommerce",
                    href: "/",
                },
                {
                    text: "Orders",
                    active: true,
                },
            ],
            multiUser,
            page: 1,
            perPage: 10,
            pages: [],
            orders: [],
            deleteRecordModal: false,

            statuses: [],

            submitted: false,
            orderModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            currentTab: "total",
            event: {
                id: null,
            },
            isLoading: false,
            filter: {
                paid: null,
            },
        };
    },
    async mounted() {
        this.getOrders();
        this.getOrderStatuses();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.resultQuery);
        },
        resultQuery() {
            var filteredData = this.orders;

            filteredData = filteredData.filter((data) => {
                return (
                    this.currentTab == "total" ||
                    data.status.slug.toLowerCase() == this.currentTab
                );
            });

            if (this.filter?.paid == "0" || this.filter?.paid == "1") {
                filteredData = filteredData.filter((data) => {
                    return data.payment_method?.paid == this.filter?.paid;
                });
            }

            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                filteredData = filteredData.filter((data) => {
                    return (
                        data.order_number.toLowerCase().includes(search) ||
                        data.product.toLowerCase().includes(search) ||
                        data.customer.toLowerCase().includes(search) ||
                        data.name.toLowerCase().includes(search) ||
                        data.delivery_status.toLowerCase().includes(search)
                    );
                });
            }

            return filteredData.sort(
                (a, b) => new Date(b.created_at) - new Date(a.created_at)
            );
        },
        filteredStatuses() {
            return this.statuses
                .map((status) => {
                    const count = this.orders.filter(
                        (order) => order.status_id === status.id
                    ).length;
                    return { ...status, count: count };
                })
                .filter((status) => {
                    return status.count > 0;
                });
        },
        visiblePages() {
            const start = Math.max(this.page - 2, 1);
            const end = Math.min(this.page + 2, this.pages.length);
            const vipages = this.pages.slice(start - 1, end);
            return vipages;
        },
    },
    watch: {
        orders() {
            this.setPages();
        },
        currentTab() {
            this.page = 1;
            this.setPages();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getOrderStatuses() {
            await api
                .get("/order_statuses")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        setPages() {
            let numberOfPages = Math.ceil(
                this.resultQuery.length / this.perPage
            );
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(orders) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return orders.slice(from, to);
        },
        async getOrders() {
            this.isLoading = true;
            await api
                .get("/orders")
                .then(({ data }) => {
                    this.orders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },

        deleteModalToggle(data) {
            this.event.id = data.id;
            this.deleteModal = true;
        },

        deleteData() {
            if (this.event.id) {
                // Add customer data
                api.delete(`/orders/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.orders = this.orders.filter((item) => {
                            return item.id != this.event.id;
                        });
                        this.deleteModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
        setCurrentTab(tabname) {
            this.currentTab = tabname;
        },
        formatPrice(price) {
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
        formatDateYMD(date) {
            const newDate = new Date(date);
            const year = newDate.getFullYear();
            const month = newDate.getMonth() + 1;
            const day = newDate.getDate();
            const formattedDate = `${year}-${month < 10 ? "0" : ""}${month}-${
                day < 10 ? "0" : ""
            }${day}`;
            return formattedDate;
        },
        setDeleteModal(value) {
            this.deleteModal = value;
        },
    },
    components: {
        Layout,
        PageHeader,
        CountTo,
        flatPickr,
        DeleteModal,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <div class="d-flex gap-2 overflow-auto">
            <b-card
                no-body
                class="position-relative border-bottom border-3 border-secondary cursor-pointer"
                :class="{
                    'bg-secondary': currentTab === 'total',
                }"
                @click="setCurrentTab('total')"
            >
                <b-card-body>
                    <p
                        class="fw-medium text-uppercase mb-0"
                        :class="[
                            currentTab === 'total'
                                ? 'text-white'
                                : 'text-muted',
                        ]"
                    >
                        Total Orders
                        <b-badge style="margin-left: 5px">
                            <count-to
                                :startVal="0"
                                :duration="200"
                                :endVal="orders.length"
                            ></count-to
                        ></b-badge>
                    </p>
                </b-card-body>
            </b-card>
            <div v-for="status of filteredStatuses">
                <b-card
                    no-body
                    class="border-3 cursor-pointer"
                    @click="setCurrentTab(status.slug)"
                    :style="{
                        borderBottom:
                            '3px solid ' +
                            (currentTab == status.slug
                                ? 'black'
                                : status.color),
                        backgroundColor:
                            currentTab == status.slug ? status.color : 'white',
                    }"
                >
                    <b-card-body>
                        {{ status.name }} Orders
                        <b-badge style="margin-left: 5px">
                            <count-to
                                :startVal="0"
                                :duration="200"
                                :endVal="status.count"
                            ></count-to
                        ></b-badge>
                    </b-card-body>
                </b-card>
            </div>
        </div>

        <b-row>
            <b-col lg="12">
                <b-card no-body id="orderList">
                    <b-card-header>
                        <b-row class="align-items-center gy-3">
                            <b-col lg="6" md="6">
                                <b-row>
                                    <b-col md="7">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search for order ID, customer, order status or something..."
                                                v-model="searchQuery"
                                            />
                                            <i
                                                class="ri-search-line search-icon"
                                            ></i>
                                        </div>
                                    </b-col>

                                    <b-col md="3">
                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="filter.paid"
                                        >
                                            <option value="null">
                                                Payment Status
                                            </option>
                                            <option value="1">Paid</option>
                                            <option value="0">Unpaid</option>
                                        </b-form-select>
                                    </b-col>
                                </b-row>
                            </b-col>

                            <b-col md="auto" class="ms-md-auto">
                                <div
                                    class="d-flex flex-wrap align-items-center gap-2"
                                >
                                    <b-button
                                        variant="subtle-danger"
                                        class="d-none"
                                        id="remove-actions"
                                        onClick="deleteMultiple()"
                                        ><i class="ri-delete-bin-2-line"></i
                                    ></b-button>

                                    <router-link :to="`/order/new`">
                                        <b-button
                                            type="button"
                                            variant="primary"
                                            class="add-btn ms-auto"
                                        >
                                            <i
                                                class="bi bi-plus-circle align-baseline me-1"
                                            ></i>
                                            Add Order
                                        </b-button>
                                    </router-link>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-header>
                    <b-card-body>
                        <div class="table-responsive">
                            <table
                                class="table table-borderless table-centered align-middle table-nowrap mb-0"
                            >
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="order_id"
                                        >
                                            Order Number
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="order_date"
                                        >
                                            Order Date
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="order_date"
                                        >
                                            Start Date
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="delivery_date"
                                        >
                                            End Date
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="products"
                                        >
                                            Products
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="customer"
                                        >
                                            Billing Customer
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="customer"
                                        >
                                            Shipping Customer
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="amount"
                                        >
                                            Amount
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="paid"
                                        >
                                            Payment Status
                                        </th>
                                        <th
                                            scope="col"
                                            class="sort cursor-pointer"
                                            data-sort="status"
                                        >
                                            Status
                                        </th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr
                                        v-for="(data, index) of displayedPosts"
                                        :key="index"
                                    >
                                        <td class="order_id">
                                            <router-link
                                                to="/ecommerce/order-overview"
                                                class="fw-medium link-primary"
                                            >
                                                {{ data.order_number }}
                                            </router-link>
                                        </td>
                                        <td class="order_date">
                                            {{ formatDateYMD(data.created_at) }}
                                        </td>
                                        <td class="order_date">
                                            {{ formatDateYMD(data.date_start) }}
                                        </td>
                                        <td class="delivery_date">
                                            {{ formatDateYMD(data.date_end) }}
                                        </td>
                                        <td class="products">
                                            <p
                                                class="p-0 m-0"
                                                v-for="product of data.items"
                                            >
                                                <router-link
                                                    :to="`/product/view/${product.id}`"
                                                >
                                                    {{ product.product.name }}
                                                </router-link>
                                                x
                                                <small>
                                                    {{ product.quantity }}
                                                </small>
                                            </p>
                                        </td>
                                        <td class="customer">
                                            <router-link
                                                :to="`/customers/view/${data.billing_customer.id}`"
                                            >
                                                {{
                                                    data.billing_customer
                                                        .first_name +
                                                    " " +
                                                    data.billing_customer
                                                        .last_name
                                                }}
                                            </router-link>
                                        </td>
                                        <td class="customer">
                                            <router-link
                                                :to="`/customers/view/${data.shipping_customer.id}`"
                                            >
                                                {{
                                                    data.shipping_customer
                                                        .first_name +
                                                    " " +
                                                    data.shipping_customer
                                                        .last_name
                                                }}
                                            </router-link>
                                        </td>
                                        <td class="amount">
                                            <span class="fw-medium">
                                                {{ formatPrice(data.total) }}
                                            </span>
                                        </td>
                                        <td class="paid">
                                            <span
                                                v-if="
                                                    data?.payment_method
                                                        ?.paid == 1
                                                "
                                                class="text-success"
                                            >
                                                Paid
                                            </span>
                                            <span v-else class="text-danger">
                                                Unpaid
                                            </span>
                                        </td>
                                        <td class="status">
                                            <span
                                                class="badge"
                                                :style="{
                                                    color: data.status.color,
                                                }"
                                            >
                                                {{ data.status.name }}
                                            </span>
                                        </td>
                                        <td>
                                            <ul
                                                class="d-flex gap-2 list-unstyled mb-0"
                                            >
                                                <li>
                                                    <router-link
                                                        :to="`/order/${data.id}/view`"
                                                        class="btn btn-subtle-primary btn-icon btn-sm"
                                                        ><i class="ph-eye"></i>
                                                    </router-link>
                                                </li>
                                                <li>
                                                    <router-link
                                                        :to="`/order/${data.id}/edit`"
                                                        class="btn btn-subtle-primary btn-icon btn-sm"
                                                    >
                                                        <i
                                                            class="ri-pencil-fill"
                                                        ></i>
                                                    </router-link>
                                                </li>

                                                <li>
                                                    <b-link
                                                        href="javascript: void(0);"
                                                        class="btn btn-subtle-danger btn-icon btn-sm remove-item-btn"
                                                        @click="
                                                            deleteModalToggle(
                                                                data
                                                            )
                                                        "
                                                    >
                                                        <i class="ph-trash"></i
                                                    ></b-link>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div v-if="isLoading">
                                <p class="text-center py-3">Loading ...</p>
                            </div>
                            <div
                                class="noresult"
                                v-if="!isLoading && resultQuery.length < 1"
                            >
                                <div class="text-center py-4">
                                    <i
                                        class="ph-magnifying-glass fs-1 text-primary"
                                    ></i>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">
                                        We've searched more than 150+ orders We
                                        did not find any orders for you search.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="d-flex justify-content-center justify-content-sm-end mt-2"
                            v-if="displayedPosts.length >= 1"
                        >
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page = 1"
                                >
                                    <i class="mdi mdi-chevron-double-left"></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page--"
                                >
                                    <i
                                        class="mdi mdi-chevron-left align-middle"
                                    ></i>
                                </b-link>
                                <ul class="pagination listjs-pagination mb-0">
                                    <li
                                        :class="{
                                            active: pageNumber == page,
                                            disabled: pageNumber == '...',
                                        }"
                                        v-for="(
                                            pageNumber, index
                                        ) in visiblePages"
                                        :key="index"
                                        @click="page = pageNumber"
                                    >
                                        <b-link
                                            class="page"
                                            href="#"
                                            data-i="1"
                                            data-page="10"
                                        >
                                            {{ pageNumber }}
                                        </b-link>
                                    </li>
                                </ul>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="page >= pages.length"
                                    @click="page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="page >= pages.length"
                                    @click="page = pages.length"
                                >
                                    <i class="mdi mdi-chevron-double-right"></i>
                                </b-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <DeleteModal
            :delete-data="deleteData"
            :delete-modal="deleteModal"
            :set-delete-modal="setDeleteModal"
        />
    </Layout>
</template>
