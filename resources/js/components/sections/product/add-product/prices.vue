<script>
import { toast } from "vue3-toastify";

import Swal from "sweetalert2";
import DeleteModal from "../../../../components/delete_modal.vue";
import api from "../../../../utils/api";

export default {
    setup() {},
    props: ["switchTab", "product", "setProduct"],
    data() {
        return {
            page: 1,
            perPage: 10,
            pages: [],
            prices: [],

            overviewDetails: null,

            //
            submitted: false,
            editModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            editData: "",
            event: {
                id: "",
                min_count: "",
                price: "",
            },
        };
    },
    async mounted() {
        this.prices = this.product.prices.sort(
            (a, b) => a.min_count - b.min_count
        );
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.prices);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return data.value.toLowerCase().includes(search);
                });
            } else {
                return this.displayedPosts;
            }
        },
    },
    watch: {
        product() {
            this.prices = this.product.prices.sort(
                (a, b) => a.min_count - b.min_count
            );
            this.setPages();
        },
        prices() {
            this.setPages();
        },
        selectedMethod() {
            this.getPrices();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getPrices() {
            if (this.product?.id) {
                await api
                    .get(`/products/${this.product.id}/prices`)
                    .then(({ data }) => {
                        this.setProduct(data);
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.prices = [];
            }
        },
        setPages() {
            let numberOfPages = Math.ceil(this.prices.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(prices) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return prices.slice(from, to);
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.id &&
                    this.event.min_count &&
                    this.event.price
                ) {
                    const price = {
                        ...this.event,
                    };

                    // Update Price
                    api.put(
                        `/products/${this.product.id}/prices/${price.id}`,
                        price
                    )
                        .then(async ({ data }) => {
                            toast.success("Price was updated successfully.");

                            this.getPrices();
                            this.editModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
                        })
                        .finally(() => {
                            //
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.min_count &&
                    this.event.price
                ) {
                    const price = {
                        ...this.event,
                    };

                    // Add Price
                    api.post(`/products/${this.product.id}/prices`, price)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.setProduct(data);
                            this.editModal = false;
                        })
                        .catch(({ response: { data } }) => {
                            console.log("Error", data);
                        })
                        .finally(() => {
                            //
                        });
                }
            }
        },

        editDetails(data) {
            this.dataEdit = true;
            this.editModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.editModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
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
                        // Add customer data
                        api.delete(
                            `/products/${this.product.id}/prices/${data.id}`
                        )
                            .then(async ({ data }) => {
                                this.setProduct(data);

                                toast.success(
                                    "The counpon has been detached successfully."
                                );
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
            }
        },
    },
    components: {
        DeleteModal,
    },
};
</script>

<template>
    <div>
        <b-row id="attributes-list">
            <b-col class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">Prices</h5>
                        </b-row>
                        <b-row class="mt-2">
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search min count and price"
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
                                        >
                                            <i
                                                class="bi bi-funnel align-baseline me-1"
                                            ></i>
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
                                    <i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Price
                                </b-button>
                            </b-col>
                        </b-row>
                        <div class="p-4 mt-4">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap">
                                    <thead class="list">
                                        <tr>
                                            <th>Min Count</th>
                                            <th>Price</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list">
                                        <tr
                                            v-for="(data, index) of resultQuery"
                                            :key="index"
                                        >
                                            <td class="id d-none">
                                                <b-link
                                                    href="#"
                                                    class="fw-medium link-primary"
                                                >
                                                    0{{ data.id }}
                                                </b-link>
                                            </td>
                                            <td>{{ data.min_count }}</td>
                                            <td>
                                                {{
                                                    formatPriceToEUR(data.price)
                                                }}
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <b-link
                                                        class="dropdown-item edit-item-btn"
                                                        href="javascript: void(0);"
                                                        @click="
                                                            editDetails(data)
                                                        "
                                                    >
                                                        <i
                                                            class="ri-pencil-fill align-bottom me-2 text-muted"
                                                        ></i>
                                                    </b-link>
                                                    <b-link
                                                        class="dropdown-item remove-item-btn"
                                                        @click="
                                                            deleteData(data)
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
                            <div class="noresult" v-if="resultQuery.length < 1">
                                <div class="text-center py-4">
                                    <i
                                        class="ph-magnifying-glass fs-1 text-primary"
                                    ></i>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">
                                        We did not find any attributes for you
                                        search.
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
                                        <span class="fw-semibold">
                                            {{ resultQuery.length }}
                                        </span>
                                        of
                                        <span class="fw-semibold">
                                            {{ prices.length }}
                                        </span>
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
                                        <ul
                                            class="pagination listjs-pagination mb-0"
                                        >
                                            <li
                                                :class="{
                                                    active: pageNumber == page,
                                                    disabled:
                                                        pageNumber == '...',
                                                }"
                                                v-for="(
                                                    pageNumber, index
                                                ) in pages"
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
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </div>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="editModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Price' : 'Add Price'"
        id="editModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="min-count-field" class="form-label">
                    Min Count
                </label>
                <input
                    type="number"
                    min="1"
                    id="min-count-field"
                    class="form-control"
                    placeholder="Enter min count"
                    v-model="event.min_count"
                    :class="{ 'is-invalid': submitted && !event.min_count }"
                />
            </div>
            <div class="mb-3">
                <label for="price-field" class="form-label">Price</label>
                <input
                    type="text"
                    id="price-field"
                    class="form-control"
                    placeholder="Enter price"
                    v-model="event.price"
                    :class="{ 'is-invalid': submitted && !event.price }"
                />
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="editModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Price" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>
</template>
