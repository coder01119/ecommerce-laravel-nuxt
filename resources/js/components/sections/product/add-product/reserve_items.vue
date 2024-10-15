<script>
import { toast } from "vue3-toastify";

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
            reserveItems: [],
            submitted: false,
            editModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            editData: "",
            event: {
                id: "",
                start_threshold: null,
                end_threshold: null,
                rule: 1,
                reserve_name: "",
                item_number: "",
            },
        };
    },
    async mounted() {
        this.reserveItems = this.product.reserve_items;
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.reserveItems);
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
        reserveItems() {
            this.setPages();
        },
        selectedMethod() {
            this.getReserveItems();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getReserveItems() {
            if (this.product?.id) {
                await api
                    .get(`/products/${this.product.id}/reserve_items`)
                    .then(({ data }) => {
                        this.reserveItems = data.sort(
                            (a, b) => a.sort - b.sort
                        );
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.reserveItems = [];
            }
        },
        setPages() {
            let numberOfPages = Math.ceil(
                this.reserveItems.length / this.perPage
            );
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(reserveItems) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return reserveItems.slice(from, to);
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    (this.event.start_threshold || this.event.end_threshold) &&
                    this.event.rule &&
                    this.event.reserve_name
                ) {
                    const reserveItem = {
                        ...this.event,
                    };

                    // Update Reserve Item
                    api.put(
                        `/products/${this.product.id}/reserve_items/${reserveItem.id}`,
                        reserveItem
                    )
                        .then(async ({ data }) => {
                            toast.success(
                                "Reserve item was updated successfully."
                            );

                            this.getReserveItems();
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
                    (this.event.start_threshold || this.event.end_threshold) &&
                    this.event.rule &&
                    this.event.reserve_name
                ) {
                    const reserveItem = {
                        ...this.event,
                    };

                    // Add Reserve Item
                    api.post(
                        `/products/${this.product.id}/reserve_items`,
                        reserveItem
                    )
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.getReserveItems();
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

        deleteModalToggle(data) {
            this.deleteModal = true;
            this.event.id = data.id;
        },

        deleteData() {
            if (this.event.id) {
                // Add customer data
                api.delete(
                    `/products/${this.product.id}/reserve_items/${this.event.id}`
                )
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.reserveItems = this.reserveItems.filter((item) => {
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
        setDeleteModal(value) {
            this.deleteModal = value;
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
                            <h5 class="">Reserve Items</h5>
                        </b-row>
                        <b-row class="mt-2">
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search start threshold, end threshold and rule"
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
                                    ><i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Reserve Item
                                </b-button>
                            </b-col>
                        </b-row>
                        <div class="p-4 mt-4">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap">
                                    <thead class="list">
                                        <tr>
                                            <th>Item number</th>
                                            <th>Start Threshold</th>
                                            <th>End Threshold</th>
                                            <th>Rule</th>
                                            <th>Reserve Name</th>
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
                                            <td>{{ data.item_number }}</td>
                                            <td>{{ data.start_threshold }}</td>
                                            <td>{{ data.end_threshold }}</td>
                                            <td>{{ data.rule }}</td>
                                            <td>{{ data.reserve_name }}</td>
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
                                                            deleteModalToggle(
                                                                data
                                                            )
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
                                            {{ reserveItems.length }}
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
        :title="dataEdit ? 'Edit Reserve Item' : 'Add Reserve Item'"
        id="editModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="alert alert-light mb-3">
                <span v-if="event.start_threshold">
                    {{ event.start_threshold }} &lt;=
                </span>
                n
                <span v-if="event.end_threshold">
                    &lt;= {{ event.end_threshold }}
                </span>
                &nbsp; &nbsp; &nbsp; -> &nbsp; &nbsp; &nbsp;
                <span>
                    {{ event.rule }}
                    *
                    {{ event.reserve_name }}
                </span>
            </div>
            <div class="mb-3">
                <label for="start-threshold-field" class="form-label"
                    >Start Threshold
                </label>
                <input
                    type="number"
                    id="start-threshold-field"
                    class="form-control"
                    placeholder="Enter start threshold"
                    v-model="event.start_threshold"
                    :class="{
                        'is-invalid':
                            submitted &&
                            !(event.start_threshold || event.end_threshold),
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="end-threshold-field" class="form-label"
                    >End Threshold
                </label>
                <input
                    type="number"
                    id="end-threshold-field"
                    class="form-control"
                    placeholder="Enter end threshold"
                    v-model="event.end_threshold"
                    :class="{
                        'is-invalid':
                            submitted &&
                            !(event.end_threshold || event.start_threshold),
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="rule-field" class="form-label">Rule* </label>
                <input
                    type="text"
                    id="rule-field"
                    class="form-control"
                    placeholder="Enter rule. ex: (0.2 * n) or (6)"
                    v-model="event.rule"
                    :class="{
                        'is-invalid': submitted && !event.rule,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="reserve-name-field" class="form-label">
                    Reserve Name*
                </label>
                <input
                    type="text"
                    id="reserve-name-field"
                    class="form-control"
                    placeholder="Enter reserve name"
                    v-model="event.reserve_name"
                    :class="{
                        'is-invalid': submitted && !event.reserve_name,
                    }"
                />
            </div>

            <div class="mb-3">
                <label for="name-field" class="form-label">Item number</label>
                <input
                    type="text"
                    id="name-field"
                    class="form-control"
                    placeholder="Enter item number"
                    v-model="event.item_number"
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
                        {{ dataEdit ? "Update" : "Add Reserve Item" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <!-- delete modal -->
    <DeleteModal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>
