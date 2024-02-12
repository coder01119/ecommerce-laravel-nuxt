<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import { toast } from "vue3-toastify";
import api from "../../utils/api";

export default {
    setup() {},
    data() {
        return {
            title: "Coupons",
            items: [
                {
                    text: "Coupons",
                    href: "/coupons",
                },
            ],
            coupons: [],
            page: 1,
            perPage: 10,
            pages: [],

            submitted: false,
            couponModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            event: {
                id: null,
                code: "",
                amount: 0,
                is_percentage: 1,
                usage_limit: 0,
                expired_at: null,
            },
        };
    },
    async mounted() {
        this.getCoupons();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.resultQuery);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.coupons.filter((data) => {
                    return (
                        data.code.toLowerCase().includes(search) ||
                        data.amount.toString().includes(search) ||
                        data.is_percentage.toString().includes(search) ||
                        data.usage_limit.toString().includes(search) ||
                        data.expired_at.toLowerCase().includes(search) ||
                        data.id.toString().includes(search)
                    );
                });
            } else {
                return this.coupons;
            }
        },
    },
    watch: {
        coupons() {
            this.setPages();
        },
        searchQuery() {
            this.setPages();
        },
    },
    created() {},
    methods: {
        async getCoupons() {
            api.get(`/coupons`)
                .then(({ data }) => {
                    this.coupons = data;
                })
                .catch((error) => {
                    console.error(error);
                });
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
        paginate(customers) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return customers.slice(from, to);
        },
        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.event.code && this.event.amount) {
                if (this.dataEdit) {
                    if (this.event.id) {
                        const reqData = {
                            code: this.event.code,
                            amount: this.event.amount,
                            is_percentage: this.event.is_percentage,
                            usage_limit: this.event.usage_limit,
                            expired_at: this.event.expired_at,
                        };

                        api.put(`/coupons/${this.event.id}`, reqData)
                            .then(({ data }) => {
                                toast.success("Success.", {
                                    autoClose: 3000,
                                });

                                this.getCoupons();
                                this.couponModal = false;
                            })
                            .catch(({ response: { data, status } }) => {
                                if (status == 400) {
                                    for (let key in data) {
                                        let values = data[key];

                                        // If there are multiple error messages for the current key
                                        if (values.length > 1) {
                                            for (
                                                let i = 0;
                                                i < values.length;
                                                i++
                                            ) {
                                                toast.error(
                                                    `[${key}] ${values[i]}`
                                                );
                                            }
                                        } else {
                                            toast.error(
                                                `[${key}] ${values[0]}`
                                            );
                                        }
                                    }
                                } else {
                                    toast.error("Server Error");
                                }
                            });
                    }
                } else {
                    const reqData = {
                        code: this.event.code,
                        amount: this.event.amount,
                        is_percentage: this.event.is_percentage,
                        usage_limit: this.event.usage_limit,
                        expired_at: this.event.expired_at,
                    };

                    api.post(`/coupons`, reqData)
                        .then(({ data }) => {
                            toast.success("Success.");
                            this.getCoupons();
                            this.couponModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            for (let key in data) {
                                let values = data[key];

                                for (let i = 0; i < values.length; i++) {
                                    toast.error(`${values[i]}`);
                                }
                            }
                        });
                }
            }
        },

        editDetails(data) {
            this.dataEdit = true;
            this.couponModal = true;
            this.event = { ...data };
            this.submitted = false;
        },
        toggleModal() {
            this.couponModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },
        deleteModalToggle(data) {
            this.deleteModal = true;
            this.event.id = data.id;
        },
        deleteData() {
            if (this.event.id) {
                // Delete coupon data
                api.delete(`/coupons/${this.event.id}`)
                    .then(({ data }) => {
                        toast.success(data.message);

                        this.coupons = this.coupons.filter((item) => {
                            return item.id != this.event.id;
                        });
                        this.deleteModal = false;
                    })
                    .catch((error) => {
                        console.error(error);
                        toast.error(data.message);
                    });
            }
        },
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
        flatPickr,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="justify-content-start">
            <b-col :xxl="12" class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col lg="5">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search Coupon, Slug, Name etc..."
                                                v-model="searchQuery"
                                            />
                                            <i
                                                class="ri-search-line search-icon"
                                            ></i>
                                        </div>
                                    </b-col>
                                    <b-col xl="3" lg="5" md="6">
                                        <b-button
                                            variant="subtle-primary"
                                            class="w-100"
                                            ><i
                                                class="bi bi-funnel align-baseline me-1"
                                            ></i>
                                            Filter</b-button
                                        >
                                    </b-col>
                                </b-row>
                            </b-col>
                            <b-col lg="7" class="d-flex justify-content-end">
                                <b-button
                                    type="button"
                                    variant="primary"
                                    class="add-btn"
                                    @click="toggleModal"
                                    ><i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Coupon
                                </b-button>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row id="customer-list">
            <b-col xl="12">
                <b-card no-body class="p-4">
                    <b-card-body>
                        <div class="table-responsive table-card">
                            <table class="table align-middle table-nowrap">
                                <thead class="list">
                                    <tr>
                                        <th>Type</th>
                                        <th>Code</th>
                                        <th>Amount</th>
                                        <th>Usage Limit</th>
                                        <th>Created At</th>
                                        <th>Expired At</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <tr
                                        v-for="(data, index) of displayedPosts"
                                        :key="index"
                                    >
                                        <td class="id d-none">
                                            <b-link
                                                href="#"
                                                class="fw-medium link-primary"
                                                >0{{ data.id }}</b-link
                                            >
                                        </td>
                                        <td>
                                            {{
                                                data.is_percentage
                                                    ? "Percentage"
                                                    : "Fixed"
                                            }}
                                        </td>
                                        <td>{{ data.code }}</td>
                                        <td>
                                            {{ formatPriceToEUR(data.amount) }}
                                        </td>
                                        <td>{{ data.usage_limit }}</td>
                                        <td class="date">
                                            {{
                                                formatShortDateYMD(
                                                    new Date(data.expired_at)
                                                )
                                            }}
                                        </td>
                                        <td class="date">
                                            {{
                                                formatShortDateYMD(
                                                    new Date(data.expired_at)
                                                )
                                            }}
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <b-link
                                                    class="dropdown-item view-item-btn"
                                                    href="javascript: void(0);"
                                                    @click="viewDetails(data)"
                                                >
                                                    <i
                                                        class="ri-eye-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                </b-link>
                                                <b-link
                                                    class="dropdown-item edit-item-btn"
                                                    href="javascript: void(0);"
                                                    @click="editDetails(data)"
                                                >
                                                    <i
                                                        class="ri-pencil-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                </b-link>
                                                <b-link
                                                    class="dropdown-item remove-item-btn"
                                                    @click="
                                                        deleteModalToggle(data)
                                                    "
                                                    href="javascript: void(0);"
                                                    ><i
                                                        class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                </b-link>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-if="isLoading">
                            <p class="text-cpi[pme py-5">Loading ...</p>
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
                                    We've searched more than 150+ customers We
                                    did not find any customers for you search.
                                </p>
                            </div>
                        </div>

                        <div
                            class="d-flex justify-content-center justify-content-sm-end mt-2"
                            v-if="resultQuery.length >= 1"
                        >
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page = 1"
                                >
                                    1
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
                                    {{ pages.length }}
                                </b-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="couponModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Coupon' : 'Add Coupon'"
        id="couponModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3" v-if="dataEdit">
                <label for="id-field" class="form-label">ID</label>
                <input
                    type="text"
                    id="id-field"
                    class="form-control"
                    v-model="event.id"
                    disabled
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Type </label>
                <b-form-select
                    v-model="event.is_percentage"
                    aria-label=".form-select-sm example"
                    class="form-select"
                >
                    <option value="1">Percentage</option>
                    <option value="0">Fixed</option>
                </b-form-select>
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Code</label>
                <input
                    type="text"
                    id="code-field"
                    class="form-control"
                    placeholder="Enter code"
                    v-model="event.code"
                    :class="{
                        'is-invalid': submitted && !event.code,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Amount</label>
                <input
                    type="number"
                    id="amount-field"
                    class="form-control"
                    placeholder="Enter amount"
                    v-model="event.amount"
                    :class="{
                        'is-invalid': submitted && !event.amount,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Usage Limit</label>
                <input
                    type="number"
                    id="usage-limit-field"
                    class="form-control"
                    placeholder="Enter usage limit"
                    v-model="event.usage_limit"
                    :class="{
                        'is-invalid': submitted && !event.usage_limit,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Expired At</label>
                <flat-pickr
                    v-model="event.expired_at"
                    class="form-control"
                    placeholder="Select date"
                    :config="{
                        enableTime: true,
                        dateFormat: 'Y-m-d H:i',
                    }"
                ></flat-pickr>
            </div>

            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="couponModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Coupon" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <!-- delete modal -->
    <b-modal
        v-model="deleteModal"
        body-class="p-md-5"
        modal-class="zoomIn"
        hide-footer
        no-close-on-backdrop
        centered
    >
        <div class="text-center">
            <div class="text-danger">
                <i class="bi bi-trash display-4"></i>
            </div>
            <div class="mt-4">
                <h3 class="mb-2">Are you sure ?</h3>
                <p class="text-muted fs-lg mx-3 mb-0">
                    Are you sure you want to remove this record ?
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
            <b-button
                type="button"
                variant="light"
                class="w-sm btn-hover"
                @click="deleteModal = false"
                >Close</b-button
            >
            <b-button
                type="button"
                variant="danger"
                class="w-sm btn-hover"
                id="delete-record"
                @click="deleteData"
                >Yes,Delete It!</b-button
            >
        </div>
    </b-modal>
</template>
