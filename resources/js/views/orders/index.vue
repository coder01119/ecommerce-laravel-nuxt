<script>
import { CountTo } from "vue3-count-to";
import { PDFDocument, StandardFonts } from "pdf-lib";

import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import buz_logo from "./../../../images/buz_logo.jpg";

import DeleteModal from "./../../components/delete_modal.vue";
import PaymentStatusSwitcherDropdown from "./../../components/sections/order/PaymentStatusSwitcherDropdown.vue";

import SortIcon from "./../../components/common/SortIcon.vue";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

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
            buz_logo,
            orders: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                data: [],
            },
            deleteRecordModal: false,
            changePaymentMethodModal: false,

            statuses: [],
            paymentMethods: [],

            submitted: false,
            orderModal: false,
            dataEdit: false,
            deleteModal: false,
            selectedStatusId: 0,
            event: {
                id: null,
            },
            isLoading: false,
            filter: {
                paid: null,
                searchQuery: null,
            },
            unpaidCount: 0,
            importLoading: false,

            isSelectAll: false,
            selectedOrders: [],

            sort_by: "",
            sort_by_value: "asc",
        };
    },
    async created() {},
    async mounted() {
        this.getPaymentMethods();
        this.getOrders();
        this.getOrderStatuses();
        this.getUnpaidCount();
    },
    computed: {
        visiblePages() {
            const start = Math.max(this.orders.current_page - 2, 1);
            const end = Math.min(
                this.orders.current_page + 2,
                this.orders.last_page
            );
            let vipages = [];
            for (let i = start; i <= end; i++) {
                vipages.push(i);
            }
            return vipages;
        },
        totalCount() {
            let sum = 0;

            for (const key in this.statuses) {
                if (this.statuses.hasOwnProperty(key)) {
                    sum += this.statuses[key].count;
                }
            }

            return sum;
        },
    },
    watch: {
        "$route.query.offsets"(newOffsets, oldOffsets) {
            this.selectedOrders = [];
            this.getOrders();
        },
        "$route.query.offsets_lte"(newOffsets, oldOffsets) {
            this.selectedOrders = [];
            this.getOrders();
        },
        "$route.query.payment_status"(newPaymentStatus, oldPaymentStatus) {
            if (newPaymentStatus == 0) {
                this.filter.paid = 0;
            } else {
                this.filter.paid = null;
            }

            this.selectedOrders = [];
            this.getOrders();
        },
        "$route.query.status_in"(newStatusIn, oldStatusIn) {
            this.selectedOrders = [];
            this.getOrders();
        },
        "$route.query.status_not_in"(newStatusNotIn, oldStatusNotIn) {
            this.selectedOrders = [];
            this.getOrders();
        },
        "$route.query.sort_by"(newSortBy, oldSortBy) {
            this.sort_by = newSortBy;
            this.getOrders();
        },
        "$route.query.sort_by_value"(newSortByValue, oldSortByValue) {
            this.sort_by_value = newSortByValue;
            this.getOrders();
        },
        "orders.current_page"(newValue, oldValue) {
            this.getOrders();
        },
        "orders.data"(newValue, oldValue) {
            this.isSelectAll = true;
            newValue.forEach((order) => {
                if (
                    !this.selectedOrders.some((sOrder) => sOrder.id == order.id)
                ) {
                    this.isSelectAll = false;
                }
            });
        },
        selectedStatusId() {
            this.getOrders();
        },
        "filter.paid"() {
            this.getOrders();
        },
    },
    created() {},
    methods: {
        async getPaymentMethods() {
            await api
                .get("/payment_methods")
                .then(({ data }) => {
                    this.paymentMethods = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrderStatuses() {
            await api
                .post("/orders/order_statuses_with_count")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getUnpaidCount() {
            await api
                .get(`/orders/count/filter?payment_status=0`)
                .then(({ data }) => {
                    this.unpaidCount = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrders() {
            this.isLoading = true;

            if (this.$route.query.payment_status) {
                this.filter.paid = this.$route.query.payment_status;
            }

            const paymentStatusQuery =
                this.filter.paid != null
                    ? "&payment_status=" + this.filter.paid
                    : "";

            const orderStatusQuery =
                this?.selectedStatusId != 0
                    ? "&status_id=" + this.selectedStatusId
                    : "";

            const queryString = this.filter.searchQuery
                ? "&query_string=" + this.filter.searchQuery
                : "";

            const offsets = this.$route.query.offsets
                ? "&start_date_offsets=" + this.$route.query.offsets
                : "";

            const offsets_lte = this.$route.query.offsets_lte
                ? "&start_date_offsets_lte=" + this.$route.query.offsets_lte
                : "";

            const status_not_in = this.$route.query.status_not_in
                ? "&status_not_in=" + this.$route.query.status_not_in
                : "";

            const status_in = this.$route.query.status_in
                ? "&status_in=" + this.$route.query.status_in
                : "";

            const sort_by = this.$route.query.sort_by
                ? "&sort_by=" + this.$route.query.sort_by
                : "";

            const sort_by_value = this.$route.query.sort_by_value
                ? "&sort_by_value=" + this.$route.query.sort_by_value
                : "";

            await api
                .get(
                    `/orders?limit=${this.orders.per_page}&page=${this.orders.current_page}${paymentStatusQuery}${orderStatusQuery}${queryString}${offsets}${status_not_in}${status_in}${offsets_lte}${sort_by}${sort_by_value}`
                )
                .then(({ data }) => {
                    this.orders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        handleImportOrders() {
            this.$refs.ordersFileInput.click(); // Programmatically trigger a click on the file input
        },
        handleFileChange(event) {
            const selectedFile = event.target.files[0];
            if (selectedFile) {
                const formData = new FormData();
                formData.append("orders", selectedFile);
                this.importLoading = true;

                api.post(`/orders/import`, formData)
                    .then(
                        ({ data }) => {
                            toast.success(data.message);
                            this.getOrders();
                        },
                        (error) => {
                            toast.error(error.response.data.message);
                        }
                    )
                    .finally(() => {
                        this.importLoading = false;
                    });
            }
        },
        deleteModalToggle(data) {
            this.event.id = data.id;
            this.deleteModal = true;
        },
        openChangePaymentMethodModal(data) {
            this.event.id = data.id;
            this.changePaymentMethodModal = true;
        },
        deleteData() {
            if (this.event.id) {
                // Add customer data
                api.delete(`/orders/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getOrders();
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
        selectAllOrders() {
            this.isSelectAll = !this.isSelectAll;
            this.orders.data.forEach((order) => {
                if (this.isSelectAll) {
                    if (
                        !this.selectedOrders.some(
                            (sOrder) => sOrder.id == order.id
                        )
                    ) {
                        this.selectedOrders.push(order);
                    }
                } else {
                    if (
                        this.selectedOrders.some(
                            (sOrder) => sOrder.id == order.id
                        )
                    ) {
                        this.selectedOrders = this.selectedOrders.filter(
                            (item) => item.id !== order.id
                        );
                    }
                }
            });
        },
        selectOrder(order) {
            if (this.selectedOrders.some((sOrder) => sOrder.id == order.id)) {
                this.selectedOrders = this.selectedOrders.filter(
                    (item) => item.id !== order.id
                );
            } else {
                this.selectedOrders.push(order);
            }

            this.isSelectAll = true;
            this.orders.data.forEach((order) => {
                if (
                    !this.selectedOrders.some((sOrder) => sOrder.id == order.id)
                ) {
                    this.isSelectAll = false;
                }
            });
        },
        async deleteSelectedOrders() {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#f46a6a",
                cancelButtonColor: "#ADB5BD",
                confirmButton: "me-2",
                confirmButtonText: "Yes, delete it!",
            }).then(async (result) => {
                if (result.value) {
                    this.isLoading = true;

                    for (let i = 0; i < this.selectedOrders.length; i++) {
                        await api
                            .delete(`/orders/${this.selectedOrders[i].id}`)
                            .then(async ({ data }) => {})
                            .catch(({ response: { data } }) => {
                                console.log("Error", data);
                                toast.error(data.message);
                            })
                            .finally(() => {
                                //
                            });
                    }

                    this.getOrders();
                    this.isLoading = false;
                }
            });
        },
        sortTable(field) {
            let sort_by = "desc";
            if (this.sort_by === field) {
                sort_by = this.sort_by_value === "desc" ? "asc" : "desc";
            }

            this.sort_by = field;
            this.sort_by_value = sort_by;

            console.log(field, sort_by);
            // Change the URL, if there is other query, keep it
            this.$router.push({
                query: {
                    ...this.$route.query,
                    sort_by: field,
                    sort_by_value: sort_by,
                },
            });
        },
        async printInvoice() {
            this.isLoading = true;
            const mergedPdf = await PDFDocument.create();

            for (let i = 0; i < this.selectedOrders.length; i++) {
                let pdfBytes = null;

                if (
                    new Date(this.selectedOrders[i].created_at) <
                    new Date("2024-05-01")
                ) {
                    const response = await api.get(
                        `/orders/${this.selectedOrders[i].id}/invoice`,
                        {
                            responseType: "arraybuffer",
                        }
                    );

                    pdfBytes = response.data;
                } else {
                    const response = await api.get(
                        `/orders/${this.selectedOrders[i].id}/wefact_invoice`
                    );

                    // Assuming response.data.Base64 is the base64 data you want to display
                    const base64Data = response.data.Base64;

                    // Check if the base64 data has a prefix such as data:application/pdf;base64,
                    // and remove it if present
                    const base64String = base64Data.startsWith(
                        "data:application/pdf;base64,"
                    )
                        ? base64Data.replace("data:application/pdf;base64,", "")
                        : base64Data;

                    const byteCharacters = atob(base64String);
                    const byteNumbers = new Array(byteCharacters.length);
                    for (let i = 0; i < byteCharacters.length; i++) {
                        byteNumbers[i] = byteCharacters.charCodeAt(i);
                    }
                    const byteArray = new Uint8Array(byteNumbers);

                    pdfBytes = byteArray;
                }

                const pdf = await PDFDocument.load(pdfBytes);
                const copiedPages = await mergedPdf.copyPages(
                    pdf,
                    pdf.getPageIndices()
                );
                copiedPages.forEach((page) => {
                    mergedPdf.addPage(page);
                });
            }

            const mergedPdfBytes = await mergedPdf.save();

            const url = window.URL.createObjectURL(
                new Blob([mergedPdfBytes], { type: "application/pdf" })
            );

            // Open PDF in a new tab
            const newTab = window.open();
            newTab.document.open();
            newTab.document.write(`
                <style>
                    body {
                        margin: 0;
                    }
                </style>
                <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
            `);
            newTab.document.close();

            this.isLoading = false;
        },
        async printPackingSlip() {
            this.isLoading = true;
            const mergedPdf = await PDFDocument.create();

            for (let i = 0; i < this.selectedOrders.length; i++) {
                const response = await api.get(
                    `/orders/${this.selectedOrders[i].id}/packingslip`,
                    {
                        responseType: "arraybuffer",
                    }
                );

                const pdfBytes = response.data;
                const pdf = await PDFDocument.load(pdfBytes);
                const copiedPages = await mergedPdf.copyPages(
                    pdf,
                    pdf.getPageIndices()
                );
                copiedPages.forEach((page) => {
                    mergedPdf.addPage(page);
                });
            }

            const mergedPdfBytes = await mergedPdf.save();

            const url = window.URL.createObjectURL(
                new Blob([mergedPdfBytes], { type: "application/pdf" })
            );

            // Open PDF in a new tab
            const newTab = window.open();
            newTab.document.open();
            newTab.document.write(`
                <style>
                    body {
                        margin: 0;
                    }
                </style>
                <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
            `);
            newTab.document.close();

            this.isLoading = false;
        },
        setDeleteModal(value) {
            this.deleteModal = value;
        },
        setSelectedStatusId(id) {
            this.selectedStatusId = id;
        },
        setCurrentPage(pageNumber) {
            this.orders.current_page = pageNumber;
        },
        filterQuery() {
            this.getOrders();
        },
        updateOrder(order) {
            this.orders.data = this.orders.data.map((item) => {
                if (item.id === order.id) {
                    return order;
                }
                return item;
            });
        },
        updateOrderStatus(order, statusId) {
            this.isLoading = true;
            api.put(`/orders/${order.id}`, {
                status_id: statusId,
            })
                .then(({ data }) => {
                    toast.success("Order status updated successfully");
                    this.getOrders();
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async sendReminderEmail(order) {
            this.isLoading = true;
            await api
                .post(`/orders/${order.id}/email/missing-payment/send`)
                .then(({ data }) => {
                    toast.success("Email sent successfully", "success");
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
    },
    components: {
        Layout,
        PageHeader,
        CountTo,
        flatPickr,
        DeleteModal,
        PaymentStatusSwitcherDropdown,
        SortIcon,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <div
            class="d-flex gap-2 overflow-auto flex-wrap mb-2"
            v-if="
                !this.$route.query.offsets &&
                !this.$route.query.offsets_lte &&
                !this.$route.query.payment_status &&
                !this.$route.query.status_in
            "
        >
            <div>
                <b-card
                    no-body
                    class="border-3 cursor-pointer m-0"
                    @click="setSelectedStatusId(0)"
                    :style="{
                        borderBottom:
                            '3px solid ' +
                            (selectedStatusId == 0 ? 'black' : 'black'),
                        backgroundColor:
                            selectedStatusId == 0 ? 'black' : 'white',
                    }"
                >
                    <b-card-body class="d-flex align-items-center gap-1">
                        <p
                            class="fw-medium mb-0"
                            :class="[
                                selectedStatusId === 0
                                    ? 'text-white'
                                    : 'text-muted',
                            ]"
                            style="white-space: nowrap"
                        >
                            Total Orders
                        </p>
                        <b-badge style="margin-left: 5px">
                            <count-to
                                :startVal="0"
                                :duration="200"
                                :endVal="totalCount"
                            ></count-to
                        ></b-badge>
                    </b-card-body>
                </b-card>
            </div>
            <div v-for="status of statuses">
                <b-card
                    no-body
                    class="border-3 cursor-pointer m-0"
                    @click="setSelectedStatusId(status.id)"
                    :style="{
                        borderBottom:
                            '3px solid ' +
                            (selectedStatusId == status.id
                                ? 'black'
                                : status.color),
                        backgroundColor:
                            selectedStatusId == status.id
                                ? status.color
                                : 'white',
                    }"
                >
                    <b-card-body class="d-flex align-items-center gap-1">
                        <p class="m-0" style="white-space: nowrap">
                            {{ status.name }}
                        </p>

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
            <div>
                <b-card
                    no-body
                    class="border-3 cursor-pointer m-0"
                    @click="
                        filter.paid == 0
                            ? (filter.paid = null)
                            : (filter.paid = 0)
                    "
                    :style="{
                        borderBottom:
                            '3px solid ' + (filter.paid == 0 ? 'black' : 'red'),
                        backgroundColor: filter.paid == 0 ? 'red' : 'white',
                    }"
                >
                    <b-card-body class="d-flex align-items-center gap-1">
                        <p
                            class="fw-medium mb-0"
                            :class="[
                                filter.paid == 0 ? 'text-white' : 'text-black',
                            ]"
                            style="white-space: nowrap"
                        >
                            Unpaid
                        </p>
                        <b-badge style="margin-left: 5px">
                            <count-to
                                :startVal="0"
                                :duration="200"
                                :endVal="unpaidCount"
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
                                            <b-form
                                                autocomplete="off"
                                                novalidate
                                                @submit.prevent="filterQuery"
                                            >
                                                <input
                                                    type="text"
                                                    class="form-control search"
                                                    placeholder="Search for order ID, customer, order status or something..."
                                                    v-model="filter.searchQuery"
                                                />
                                                <i
                                                    class="ri-search-line search-icon"
                                                ></i>
                                            </b-form>
                                        </div>
                                    </b-col>
                                </b-row>
                            </b-col>

                            <b-col md="auto" class="ms-md-auto">
                                <div
                                    class="d-flex flex-wrap align-items-center gap-2"
                                >
                                    <b-button
                                        variant="danger"
                                        id="remove-actions"
                                        v-if="selectedOrders.length > 0"
                                        @click="deleteSelectedOrders"
                                    >
                                        <i class="bi bi-trash"></i>
                                        Delete Orders
                                    </b-button>
                                    <b-button
                                        variant="primary"
                                        @click="printInvoice"
                                        v-if="selectedOrders.length > 0"
                                    >
                                        <i
                                            class="ph-file-pdf align-middle me-1"
                                        ></i>
                                        Invoice
                                    </b-button>
                                    <b-button
                                        variant="primary"
                                        @click="printPackingSlip"
                                        v-if="selectedOrders.length > 0"
                                    >
                                        <i
                                            class="ph-file-pdf align-middle me-1"
                                        ></i>
                                        Packing Slip
                                    </b-button>

                                    <b-button
                                        type="button"
                                        variant="primary"
                                        class="add-btn ms-auto"
                                        v-on:click="handleImportOrders"
                                        :disabled="importLoading"
                                    >
                                        <i
                                            class="bi bi-upload align-baseline me-1"
                                            v-if="!importLoading"
                                        ></i>
                                        <i
                                            class="spinner-border spinner-border-sm me-1"
                                            role="status"
                                            v-if="importLoading"
                                        ></i>
                                        Import Orders
                                    </b-button>
                                    <input
                                        type="file"
                                        ref="ordersFileInput"
                                        @change="handleFileChange"
                                        style="display: none"
                                    />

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
                                        <th>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="option"
                                                    id="checkAll"
                                                    :checked="isSelectAll"
                                                    @click="selectAllOrders"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="checkAll"
                                                ></label>
                                            </div>
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('order_number')"
                                        >
                                            Ordernum
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="order_number"
                                            />
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('invoice_number')"
                                        >
                                            Factuurnum
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="invoice_number"
                                            />
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('created_at')"
                                        >
                                            Order datum
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="created_at"
                                            />
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('date_start')"
                                        >
                                            Begindatum
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="date_start"
                                            />
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('date_end')"
                                        >
                                            Einddatum
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="date_end"
                                            />
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Producten
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Verzendmethode
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Bezorgadres
                                        </th>
                                        <th
                                            scope="col"
                                            class="cursor-pointer"
                                            @click="sortTable('total')"
                                        >
                                            Bedrag
                                            <SortIcon
                                                :sort_by="sort_by"
                                                :sort_by_value="sort_by_value"
                                                field="total"
                                            />
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Origin
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Betaling
                                        </th>
                                        <th scope="col" class="cursor-pointer">
                                            Orderstatus
                                        </th>
                                        <th scope="col">Actie</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr
                                        v-for="(data, index) of this.orders
                                            .data"
                                        :key="index"
                                    >
                                        <td>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="chk_child"
                                                    :checked="
                                                        this.selectedOrders.some(
                                                            (order) =>
                                                                order.id ===
                                                                data.id
                                                        )
                                                    "
                                                    v-on:click="
                                                        selectOrder(data)
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                ></label>
                                            </div>
                                        </td>
                                        <td class="order_id">
                                            {{ data.order_number }}
                                            &nbsp;
                                            <a
                                                :href="
                                                    'https://mijn.boekuwzending.com/zendingen/overzicht?search=' +
                                                    data.order_number
                                                "
                                                target="_blank"
                                            >
                                                <img
                                                    :src="buz_logo"
                                                    alt="Boekuwzending"
                                                    style="
                                                        width: 20px;
                                                        height: 20px;
                                                    "
                                                />
                                            </a>
                                        </td>
                                        <td class="invoice_number">
                                            <template
                                                v-if="
                                                    new Date(data.created_at) <
                                                    new Date('2024-05-01')
                                                "
                                            >
                                                {{ data.invoice_number }}
                                            </template>
                                            <template v-else>
                                                {{ data.wefact_invoice_number }}
                                            </template>
                                        </td>
                                        <td class="order_date">
                                            {{
                                                formatShortDateYMD(
                                                    data.created_at
                                                )
                                            }}
                                            <br />
                                            {{ formatDateHMS(data.created_at) }}
                                        </td>
                                        <td class="order_date">
                                            {{
                                                formatShortDateYMD(
                                                    data.date_start
                                                )
                                            }}
                                        </td>
                                        <td class="delivery_date">
                                            {{
                                                formatShortDateYMD(
                                                    data.date_end
                                                )
                                            }}
                                        </td>
                                        <td class="products">
                                            <div v-for="product of data.items">
                                                <p
                                                    class="p-0 m-0"
                                                    v-if="product.quantity > 0"
                                                >
                                                    <router-link
                                                        :to="`/product/${product.product.id}/view`"
                                                    >
                                                        {{
                                                            product.product.name
                                                        }}
                                                    </router-link>
                                                    x
                                                    <small>
                                                        {{ product.quantity }}
                                                    </small>
                                                </p>
                                            </div>
                                            <div v-for="bundle of data.bundles">
                                                <p
                                                    class="p-0 m-0"
                                                    v-if="bundle.quantity > 0"
                                                >
                                                    <router-link
                                                        :to="`/bundle/${bundle.bundle.id}/view`"
                                                    >
                                                        {{
                                                            bundle.bundle
                                                                .full_name
                                                        }}
                                                    </router-link>
                                                    x
                                                    <small>
                                                        {{ bundle.quantity }}
                                                    </small>
                                                </p>
                                            </div>
                                        </td>
                                        <td
                                            style="
                                                max-width: 110px;
                                                text-wrap: wrap;
                                            "
                                        >
                                            {{
                                                data.shipping_method?.method
                                                    ?.name
                                            }}
                                        </td>
                                        <td
                                            class="customer"
                                            style="
                                                max-width: 110px;
                                                text-wrap: wrap;
                                            "
                                        >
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
                                                <span
                                                    v-if="
                                                        data.shipping_customer
                                                            .company
                                                    "
                                                    >({{
                                                        data.shipping_customer
                                                            .company
                                                    }})</span
                                                >
                                            </router-link>
                                        </td>
                                        <td class="amount">
                                            <span class="fw-medium">
                                                {{
                                                    formatPriceToEUR(data.total)
                                                }}
                                                <br />
                                                <small
                                                    v-if="
                                                        data.total !=
                                                        data.subtotal
                                                    "
                                                    class="text-danger fw-normal"
                                                >
                                                    ({{
                                                        formatPriceToEUR(
                                                            data.total -
                                                                data.subtotal
                                                        )
                                                    }})
                                                </small>
                                            </span>
                                        </td>
                                        <td class="origin">
                                            {{ data.origin }}
                                        </td>
                                        <td class="paid text-center">
                                            <PaymentStatusSwitcherDropdown
                                                :data="data"
                                                @update-order="updateOrder"
                                                :payment-methods="
                                                    paymentMethods
                                                "
                                            />
                                        </td>
                                        <td class="status">
                                            <span
                                                class="badge text-white text-md"
                                                :style="{
                                                    background:
                                                        data.status.color,
                                                }"
                                                style="
                                                    max-width: 80px;
                                                    text-wrap: wrap;
                                                "
                                            >
                                                {{ data.status.name }}
                                            </span>
                                        </td>
                                        <td>
                                            <ul
                                                class="d-flex gap-2 list-unstyled mb-0"
                                            >
                                                <li
                                                    v-if="
                                                        ($route.query.offsets ==
                                                            '3,4' ||
                                                            $route.query
                                                                .offsets ==
                                                                '0,1,2') &&
                                                        data.shipping_method
                                                            .method.id == 2 &&
                                                        data.status_id != 18
                                                    "
                                                    title="Change status in 'Klaar voor afhalen"
                                                >
                                                    <button
                                                        class="btn btn-subtle-success btn-icon btn-sm"
                                                        @click="
                                                            updateOrderStatus(
                                                                data,
                                                                18
                                                            )
                                                        "
                                                    >
                                                        <i class="ph-path"></i>
                                                    </button>
                                                </li>
                                                <li
                                                    v-if="
                                                        $route.query
                                                            .payment_status ==
                                                        '0'
                                                    "
                                                    title="Send reminder email for payment missing"
                                                >
                                                    <button
                                                        class="btn btn-subtle-success btn-icon btn-sm"
                                                        @click="
                                                            sendReminderEmail(
                                                                data
                                                            )
                                                        "
                                                    >
                                                        <i
                                                            class="ph-envelope"
                                                        ></i>
                                                    </button>
                                                </li>
                                                <li
                                                    v-if="
                                                        $route.query.offsets ==
                                                        '0,1,2'
                                                    "
                                                    title="Switch to '‘onderweg’'"
                                                >
                                                    <button
                                                        class="btn btn-subtle-success btn-icon btn-sm"
                                                        @click="
                                                            updateOrderStatus(
                                                                data,
                                                                9
                                                            )
                                                        "
                                                    >
                                                        <i class="ph-path"></i>
                                                    </button>
                                                </li>
                                                <li
                                                    v-if="
                                                        $route.query
                                                            .offsets_lte == -2
                                                    "
                                                    title="Switch to 'Gecontroleerd'"
                                                >
                                                    <button
                                                        class="btn btn-subtle-success btn-icon btn-sm"
                                                        @click="
                                                            updateOrderStatus(
                                                                data,
                                                                5
                                                            )
                                                        "
                                                    >
                                                        <i class="ph-check"></i>
                                                    </button>
                                                </li>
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
                            <div
                                class="noresult"
                                v-if="!isLoading && orders.data.length < 1"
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
                            class="d-flex justify-content-between w-full mt-2"
                            v-if="orders.data.length >= 1"
                        >
                            <div>
                                {{ orders?.from }} - {{ orders?.to }} /
                                {{ orders?.total }}
                            </div>
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="orders.current_page <= 1"
                                    @click="orders.current_page = 1"
                                >
                                    1
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="orders.current_page <= 1"
                                    @click="orders.current_page--"
                                >
                                    <i
                                        class="mdi mdi-chevron-left align-middle"
                                    ></i>
                                </b-link>
                                <ul class="pagination listjs-pagination mb-0">
                                    <li
                                        :class="{
                                            active:
                                                pageNumber ==
                                                orders.current_page,
                                            disabled: pageNumber == '...',
                                        }"
                                        v-for="(
                                            pageNumber, index
                                        ) in visiblePages"
                                        :key="index"
                                        @click="setCurrentPage(pageNumber)"
                                    >
                                        <b-link
                                            class="page"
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
                                    :disabled="
                                        orders.current_page >= orders.last_page
                                    "
                                    @click="orders.current_page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="
                                        orders.current_page >= orders.last_page
                                    "
                                    @click="
                                        orders.current_page = orders.last_page
                                    "
                                >
                                    {{ orders.last_page }}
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

    <LoadingIndicator :isLoading="isLoading" />
</template>
