<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import api from "../../../../utils/api";
import DeleteModal from "../../../delete_modal.vue";

export default {
    props: ["switchTab", "quote", "setQuote", "setLoading"],
    data() {
        return {
            page: 1,
            perPage: 10,
            pages: [],
            coupons: [],
            date: null,
            quote_id: null,
            products: [],

            submitted: false,
            couponModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            coupon: {},
            event: {
                id: "",
                coupon_id: null,
            },
        };
    },
    async mounted() {
        this.quote_id = this.$route?.params?.quote_id;
        this.getCoupons();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.quote.coupons);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return data.product_id.toLowerCase().includes(search);
                });
            } else {
                return this.displayedPosts;
            }
        },
    },
    watch: {
        quote() {
            this.setPages();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getCoupon(coupon_id) {
            await api
                .get("/coupons/" + coupon_id)
                .then(({ data }) => {
                    this.coupon = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getCoupons() {
            await api
                .get("/coupons")
                .then(({ data }) => {
                    this.coupons = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        setPages() {
            let numberOfPages = Math.ceil(
                this.quote.coupons.length / this.perPage
            );
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(coupons) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return coupons.slice(from, to);
        },

        //
        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.event.coupon_id) {
                const item = {
                    ...this.event,
                };

                this.setLoading(true);
                // Add customer data
                api.post(`/quotes/${this.quote.id}/coupons/attach`, item)
                    .then(async ({ data }) => {
                        toast.success(
                            "The counpon has been created successfully."
                        );
                        this.setQuote(data);
                        this.couponModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        for (let key in data) {
                            let values = data[key];

                            for (let i = 0; i < values.length; i++) {
                                toast.error(`${values[i]}`);
                            }
                        }
                    })
                    .finally(() => {
                        this.setLoading(false);
                    });
            }
        },

        publishQuote() {
            this.setLoading(true);
            api.post(`/quotes/${this.quote.id}/publish`)
                .then(({ data }) => {
                    toast.success("Quote published successfully!");
                    this.setQuote({
                        ...this.quote,
                        is_published: 1,
                    });
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.setLoading(false);
                });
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

        detachCoupon(data) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#34c38f",
                cancelButtonColor: "#f46a6a",
                confirmButton: "me-2",
                confirmButtonText: "Yes, detach it!",
            }).then((result) => {
                if (result.value) {
                    // Add customer data
                    api.post(
                        `/quotes/${this.quote.id}/coupons/detach/${data.id}`
                    )
                        .then(async ({ data }) => {
                            toast.success(
                                "The counpon has been detached successfully."
                            );
                            this.setQuote(data);
                        })
                        .catch(({ response: { data } }) => {
                            console.log("Error", data);
                            for (let key in data) {
                                let values = data[key];

                                for (let i = 0; i < values.length; i++) {
                                    toast.error(`${values[i]}`);
                                }
                            }
                        })
                        .finally(() => {
                            //
                        });
                }
            });
        },
    },
    components: {
        DeleteModal,
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-body>
            <b-row>
                <b-col lg="8">
                    <b-row>
                        <b-col xl="5" lg="7" md="5">
                            <div class="search-box">
                                <input
                                    type="text"
                                    class="form-control search"
                                    placeholder="Search Item."
                                    v-model="searchQuery"
                                />
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </b-col>
                        <b-col xl="3" lg="5" md="6">
                            <b-button variant="subtle-primary" class="w-100"
                                ><i
                                    class="bi bi-funnel align-baseline me-1"
                                ></i>
                                Filter</b-button
                            >
                        </b-col>
                    </b-row>
                </b-col>
                <b-col lg="4" class="d-flex justify-content-end">
                    <b-button
                        type="button"
                        variant="primary"
                        class="add-btn"
                        @click="toggleModal"
                        ><i class="bi bi-plus-circle align-baseline me-1"></i>
                        Add Item
                    </b-button>
                </b-col>
            </b-row>
        </b-card-body>
    </b-card>

    <b-row id="customer-list">
        <b-col xl="12">
            <b-card no-body class="p-4">
                <b-card-body>
                    <div class="table-responsive table-card">
                        <table class="table align-middle table-nowrap">
                            <thead class="list">
                                <tr>
                                    <th>Code</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Usage Limit</th>
                                    <th>Created At</th>
                                    <th>Expired At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                                <tr
                                    v-for="(data, index) of resultQuery"
                                    :key="index"
                                >
                                    <td>
                                        {{ data.code }}
                                    </td>
                                    <td>
                                        {{ formatPriceToEUR(data.amount) }}
                                    </td>
                                    <td>
                                        {{
                                            data.is_percentage
                                                ? "Percentage"
                                                : "Fixed"
                                        }}
                                    </td>
                                    <td>
                                        {{ data.usage_limit }}
                                    </td>
                                    <td>
                                        {{ formatDateYMD(data.created_at) }}
                                    </td>
                                    <td>
                                        {{ formatDateYMD(data.expired_at) }}
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <b-link
                                                class="dropdown-item remove-item-btn"
                                                @click="detachCoupon(data)"
                                                href="javascript: void(0);"
                                            >
                                                <i
                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                ></i>
                                            </b-link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="noresult" v-if="resultQuery.length < 1">
                        <div class="text-center py-4">
                            <i
                                class="ph-magnifying-glass fs-1 text-primary"
                            ></i>
                            <h5 class="mt-2">Sorry! No Result Found</h5>
                            <p class="text-muted mb-0">
                                We've searched more than 150+ customers We did
                                not find any customers for you search.
                            </p>
                        </div>
                    </div>
                    <b-row
                        class="align-coupons-center mt-4 pt-3 justify-content-between text-center text-sm-start"
                        id="pagination-element"
                        v-if="resultQuery.length >= 1"
                    >
                        <b-col cols="sm">
                            <div class="text-muted">
                                Showing
                                <span class="fw-semibold">{{
                                    resultQuery.length
                                }}</span>
                                of
                                <span class="fw-semibold">{{
                                    quote.coupons.length
                                }}</span>
                                Results
                            </div>
                        </b-col>
                        <b-col sm="auto" class="mt-3 mt-sm-0">
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page--"
                                    >Previous</b-link
                                >
                                <ul class="pagination listjs-pagination mb-0">
                                    <li
                                        :class="{
                                            active: pageNumber == page,
                                            disabled: pageNumber == '...',
                                        }"
                                        v-for="(pageNumber, index) in pages"
                                        :key="index"
                                        @click="page = pageNumber"
                                    >
                                        <b-link
                                            class="page"
                                            href="#"
                                            data-i="1"
                                            data-page="10"
                                            >{{ pageNumber }}</b-link
                                        >
                                    </li>
                                </ul>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    @click="page++"
                                    :disabled="page >= pages.length"
                                >
                                    Next
                                </b-link>
                            </div>
                        </b-col>
                    </b-row>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>

    <div class="d-flex justify-content-end gap-2 w-100">
        <b-button
            type="button"
            variant="success"
            class="add-btn ms-auto"
            @click="publishQuote"
            v-if="quote.is_published == 0"
        >
            Publish
        </b-button>
        <router-link :to="`/quotes`">
            <b-button type="button" variant="primary" class="add-btn ms-auto">
                Go to Quotes
            </b-button>
        </router-link>
    </div>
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
            <div class="mb-3">
                <label for="email-field" class="form-label">
                    Coupon Code *
                </label>
                <b-form-select
                    class="form-select"
                    aria-label=".form-select-sm example"
                    v-model="event.coupon_id"
                >
                    <option></option>
                    <option
                        v-for="coupon of coupons"
                        :key="coupon.id"
                        :value="coupon.id"
                    >
                        {{ coupon.code }}
                    </option>
                </b-form-select>
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="itemModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        Attach
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <DeleteModal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>
