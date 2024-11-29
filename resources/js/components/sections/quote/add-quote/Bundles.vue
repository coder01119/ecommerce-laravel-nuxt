<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "quote", "setQuote", "setLoading"],
    data() {
        return {
            page: 1,
            perPage: 10,
            pages: [],
            date: null,
            quote_id: null,
            bundles: [],

            submitted: false,
            bundleModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,

            event: {
                id: "",
                bundle_id: "",
                quantity: "",
                total: "",
            },
        };
    },
    async mounted() {
        this.quote_id = this.$route?.params?.quote_id;
        this.getBundles();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.quote.bundles);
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
        async getbundle(bundle_id) {
            await api
                .get(`/bundles/${bundle_id}`)
                .then(({ data }) => {
                    return data;
                })
                .catch(({ response: { data } }) => {
                    return null;
                });
        },
        async getBundles() {
            await api
                .get("/bundles")
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        setPages() {
            let numberOfPages = Math.ceil(
                this.quote.bundles.length / this.perPage
            );
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(items) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return items.slice(from, to);
        },

        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                this.setLoading(true);
                if (this.submitted && this.event.bundle_id) {
                    const bundle = {
                        quantity: this.event.quantity,
                    };

                    api.put(
                        `/quotes/${this.quote.id}/bundles/${this.event.id}`,
                        bundle
                    )
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            console.log("data", data);
                            this.setQuote(data);
                            this.bundleModal = false;
                            // this.switchTab(3)
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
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
                                        toast.error(`[${key}] ${values[0]}`);
                                    }
                                }
                            } else {
                                toast.error("Server Error");
                            }
                        })
                        .finally(() => {
                            this.setLoading(false);
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.bundle_id &&
                    this.event.quantity
                ) {
                    const bundle = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post(`/quotes/${this.quote.id}/bundles`, bundle)
                        .then(async ({ data }) => {
                            toast.success(
                                "The bundle has been created successfully."
                            );
                            this.setQuote(data);
                            this.bundleModal = false;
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
            }
        },

        editDetails(data) {
            console.log("data", data);
            this.dataEdit = true;
            this.bundleModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.bundleModal = true;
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
                this.setLoading(true);
                // Add customer data
                api.delete(`/quotes/${this.quote.id}/bundles/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success("The item has been deleted successfully");
                        this.setQuote(data);

                        this.deleteModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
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
    },
    components: {},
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
                            <b-button variant="subtle-primary" class="w-100">
                                <i class="bi bi-funnel align-baseline me-1"></i>
                                Filter
                            </b-button>
                        </b-col>
                    </b-row>
                </b-col>
                <b-col lg="4" class="d-flex justify-content-end">
                    <b-button
                        type="button"
                        variant="primary"
                        class="add-btn"
                        @click="toggleModal"
                    >
                        <i class="bi bi-plus-circle align-baseline me-1"></i>
                        Add Bundle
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
                                    <th>Bundle</th>
                                    <th>Quantity</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                                <tr
                                    v-for="(data, index) of resultQuery"
                                    :key="index"
                                >
                                    <td>
                                        {{
                                            data.bundle.full_name ||
                                            data.bundle.name
                                        }}
                                    </td>
                                    <td>
                                        {{ data.quantity }}
                                    </td>

                                    <td>
                                        <div class="d-flex">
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
                                                @click="deleteModalToggle(data)"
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
                        class="align-items-center mt-4 pt-3 justify-content-between text-center text-sm-start"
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
                                    quote.bundles.length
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
                                >
                                    Previous
                                </b-link>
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
                                        >
                                            {{ pageNumber }}
                                        </b-link>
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
        v-model="bundleModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Item' : 'Add Item'"
        id="bundleModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="email-field" class="form-label">Bundle *</label>
                <b-form-select
                    class="form-select"
                    aria-label=".form-select-sm example"
                    v-model="event.bundle_id"
                >
                    <option></option>
                    <option
                        v-for="bundle of bundles"
                        :key="bundle.id"
                        :value="bundle.id"
                    >
                        {{ bundle.full_name || bundle.name }}
                    </option>
                </b-form-select>
            </div>
            <div class="mb-3">
                <label for="quantity-field" class="form-label">
                    Quantity *
                </label>
                <input
                    type="number"
                    id="quantity-field"
                    class="form-control"
                    placeholder="Enter quantity"
                    v-model="event.quantity"
                    :class="{ 'is-invalid': submitted && !event.quantity }"
                />
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="bundleModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Bundle" }}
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
            >
                Close
            </b-button>
            <b-button
                type="button"
                variant="danger"
                class="w-sm btn-hover"
                id="delete-record"
                @click="deleteData"
            >
                Yes,Delete It!
            </b-button>
        </div>
    </b-modal>
</template>
