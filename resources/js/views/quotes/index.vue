<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Quotes",
            items: [
                {
                    text: "Quotes",
                    active: true,
                },
            ],
            quotes: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                data: [],
            },

            submitted: false,
            event: {
                id: null,
            },
            isLoading: false,
            filter: {
                searchQuery: null,
            },
        };
    },
    async created() {},
    async mounted() {
        this.getQuotes();
    },
    computed: {
        visiblePages() {
            const start = Math.max(this.quotes.current_page - 2, 1);
            const end = Math.min(
                this.quotes.current_page + 2,
                this.quotes.last_page
            );
            let vipages = [];
            for (let i = start; i <= end; i++) {
                vipages.push(i);
            }
            return vipages;
        },
    },
    watch: {
        "quotes.current_page"(newValue, oldValue) {
            this.getQuotes();
        },
    },
    created() {},
    methods: {
        async getQuotes() {
            this.isLoading = true;

            const queryString = this.filter.searchQuery
                ? "&query_string=" + this.filter.searchQuery
                : "";

            await api
                .get(
                    `/quotes?limit=${this.quotes.per_page}&page=${this.quotes.current_page}${queryString}`
                )
                .then(({ data }) => {
                    this.quotes = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },

        deleteData(data) {
            if (data.id) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#34c38f",
                    cancelButtonColor: "#f46a6a",
                    confirmButton: "me-2",
                    confirmButtonText: "Yes, delete it!",
                }).then((result) => {
                    if (result.value) {
                        this.isLoading = true;
                        // Add customer data
                        api.delete(`/quotes/${data.id}`)
                            .then(async ({ data }) => {
                                toast.success("Quote deleted successfully!");
                                this.getQuotes();
                                this.deleteModal = false;
                            })
                            .catch(({ response: { data } }) => {
                                console.log("Error", data);
                                toast.error(data.message);
                            })
                            .finally(() => {
                                this.isLoading = false;
                            });
                    }
                });
            }
        },
        setCurrentPage(pageNumber) {
            this.quotes.current_page = pageNumber;
        },
        updateQuote(quote) {
            this.quotes.data = this.quotes.data.map((item) => {
                if (item.id === quote.id) {
                    return quote;
                }
                return item;
            });
        },
        publishQuote(quote) {
            this.isLoading = true;
            api.post(`/quotes/${quote.id}/publish`)
                .then(({ data }) => {
                    toast.success("Quote published successfully!");
                    this.getQuotes();
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        resendEmail(quote_id) {
            this.isLoading = true;
            api.post(`/quotes/${quote_id}/send-email`)
                .then(({ data }) => {
                    toast.success("The email was sent successfully");
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        filterQuery() {
            this.quotes.current_page = 1;
            this.getQuotes();
        },
    },
    components: {
        Layout,
        PageHeader,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col lg="12">
                <b-card no-body id="quoteList">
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
                                                    placeholder="Search for quote ID, customer, quote status or something..."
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
                                    <router-link :to="`/quote/new`">
                                        <b-button
                                            type="button"
                                            variant="primary"
                                            class="add-btn ms-auto"
                                        >
                                            <i
                                                class="bi bi-plus-circle align-baseline me-1"
                                            ></i>
                                            Add Quote
                                        </b-button>
                                    </router-link>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-header>
                    <b-card-body>
                        <div class="table-responsive">
                            <table
                                class="table table-bquoteless table-centered align-middle table-nowrap mb-0"
                            >
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Quote Number</th>
                                        <!-- <th>Category</th> -->
                                        <th>Created Date</th>
                                        <th>Date Start</th>
                                        <th>Date End</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <!-- <th>House Number</th>
                                        <th>Zip Code</th> -->
                                        <th>Phone</th>
                                        <th>Products</th>
                                        <th>Origin</th>
                                        <th scope="col">Actie</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr
                                        v-for="(data, index) of quotes.data"
                                        :key="index"
                                    >
                                        <td class="quote_id">
                                            {{ data.id }}
                                        </td>
                                        <td>
                                            {{ data.quote_number }}
                                        </td>
                                        <!-- <td>
                                            {{
                                                data.category
                                                    ? data.category.name
                                                    : ""
                                            }}
                                        </td> -->
                                        <td class="quote_date">
                                            {{
                                                formatShortDateYMD(
                                                    data.created_at
                                                )
                                            }}
                                            <br />
                                            {{ formatDateHMS(data.created_at) }}
                                        </td>
                                        <td>
                                            {{
                                                formatShortDateYMD(
                                                    data.date_start
                                                )
                                            }}
                                        </td>
                                        <td>
                                            {{
                                                formatShortDateYMD(
                                                    data.date_end
                                                )
                                            }}
                                        </td>
                                        <td
                                            class="customer"
                                            style="
                                                max-width: 110px;
                                                text-wrap: wrap;
                                            "
                                        >
                                            {{
                                                data.first_name +
                                                " " +
                                                data.last_name
                                            }}
                                        </td>
                                        <td>
                                            {{ data.email }}
                                        </td>
                                        <!-- <td>
                                            {{ data.house_number }}
                                        </td>
                                        <td>
                                            {{ data.zipcode }}
                                        </td> -->
                                        <td>
                                            {{ data.phone }}
                                        </td>
                                        <td class="products">
                                            <div
                                                v-for="product of data.products"
                                                :key="product.id"
                                            >
                                                <p
                                                    class="p-0 m-0"
                                                    v-if="product.quantity > 0"
                                                >
                                                    <router-link
                                                        :to="`/product/${product.id}/view`"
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
                                            <div
                                                v-for="bundle of data.bundles"
                                                :key="bundle.id"
                                            >
                                                <p
                                                    class="p-0 m-0"
                                                    v-if="bundle.quantity > 0"
                                                >
                                                    <router-link
                                                        :to="`/product/${bundle.id}/view`"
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
                                        <td>
                                            {{ data.origin }}
                                        </td>
                                        <td>
                                            <ul
                                                class="d-flex gap-2 list-unstyled mb-0"
                                            >
                                                <li>
                                                    <router-link
                                                        :to="`/quote/${data.id}/edit?token=${data.token}`"
                                                        class="btn btn-subtle-primary btn-icon btn-sm"
                                                    >
                                                        <i
                                                            class="ri-pencil-fill"
                                                        ></i>
                                                    </router-link>
                                                </li>

                                                <li
                                                    v-if="
                                                        data.is_published == 1
                                                    "
                                                >
                                                    <b-link
                                                        href="javascript: void(0);"
                                                        class="btn btn-subtle-primary btn-icon btn-sm"
                                                        @click="
                                                            resendEmail(data.id)
                                                        "
                                                        title="Publish"
                                                    >
                                                        <i
                                                            class="ri-mail-fill"
                                                        ></i>
                                                    </b-link>
                                                </li>

                                                <li>
                                                    <b-link
                                                        href="javascript: void(0);"
                                                        class="btn btn-subtle-danger btn-icon btn-sm remove-item-btn"
                                                        @click="
                                                            deleteData(data)
                                                        "
                                                    >
                                                        <i class="ph-trash"></i>
                                                    </b-link>
                                                </li>

                                                <!-- If quote is not published, publish buttion  -->
                                                <li
                                                    v-if="
                                                        data.is_published != 1
                                                    "
                                                >
                                                    <b-link
                                                        href="javascript: void(0);"
                                                        class="btn btn-subtle-success btn-icon btn-sm"
                                                        @click="
                                                            publishQuote(data)
                                                        "
                                                        title="Send to customer"
                                                    >
                                                        <i
                                                            class="ri-checkbox-circle-fill"
                                                        ></i>
                                                    </b-link>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div
                                class="noresult"
                                v-if="!isLoading && quotes?.data?.length < 1"
                            >
                                <div class="text-center py-4">
                                    <i
                                        class="ph-magnifying-glass fs-1 text-primary"
                                    ></i>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">
                                        We've searched more than 150+ quotes We
                                        did not find any quotes for you search.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="d-flex justify-content-between w-full mt-2"
                            v-if="quotes?.data?.length >= 1"
                        >
                            <div>
                                {{ quotes?.from }} - {{ quotes?.to }} /
                                {{ quotes?.total }}
                            </div>
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="quotes.current_page <= 1"
                                    @click="quotes.current_page = 1"
                                >
                                    1
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="quotes.current_page <= 1"
                                    @click="quotes.current_page--"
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
                                                quotes.current_page,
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
                                        quotes.current_page >= quotes.last_page
                                    "
                                    @click="quotes.current_page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="
                                        quotes.current_page >= quotes.last_page
                                    "
                                    @click="
                                        quotes.current_page = quotes.last_page
                                    "
                                >
                                    {{ quotes.last_page }}
                                </b-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>

    <LoadingIndicator :isLoading="isLoading" />
</template>
