<script>
import { toast } from "vue3-toastify";

import DeleteModal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";
import buzApi from "../../../utils/buzApi";

export default {
    setup() {},
    props: ["selectMethod"],
    data() {
        return {
            methods: [],

            page: 1,
            perPage: 10,
            pages: [],
            //
            submitted: false,
            methodModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            editData: "",
            event: {
                name: "",
                cost: "",
                amount_days_before: 1,
                amount_days_after: 1,
                admin_amount_days_before: 1,
                admin_amount_days_after: 1,
                watermark: "",
                service_code: "",
                sort: 0,
                width: null,
                height: null,
                weight: null,
                length: null,
            },
        };
    },
    async mounted() {
        // const points = await buzApi.get("/pickup_points/NL/3815KL");

        // console.log(points);
        this.getShippingMethods();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.methods.sort((a, b) => b.sort - a.sort));
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return (
                        data?.name.toLowerCase().includes(search) ||
                        data?.cost.toLowerCase().includes(search) ||
                        data?.service_code.toLowerCase().includes(search) ||
                        data?.watermark?.toLowerCase().includes(search)
                    );
                });
            } else {
                return this.displayedPosts;
            }
        },
    },
    watch: {
        categories: {},
    },
    created() {
        this.setPages();
    },
    methods: {
        async getShippingMethods() {
            await api
                .get("/shipping_methods")
                .then(({ data }) => {
                    this.methods = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        // overview-card
        viewDetails(data) {
            this.overviewDetails = data;
        },
        setPages() {
            let numberOfPages = Math.ceil(this.methods.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(methods) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return methods.slice(from, to);
        },
        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.cost &&
                    this.event.amount_days_before &&
                    this.event.amount_days_after &&
                    this.event.admin_amount_days_before &&
                    this.event.admin_amount_days_after
                ) {
                    const method = {
                        ...this.event,
                    };

                    // Update category data
                    api.put("/shipping_methods/" + this.event.id, method)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.getShippingMethods();
                            this.methodModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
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
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.cost &&
                    this.event.amount_days_before &&
                    this.event.amount_days_after &&
                    this.event.admin_amount_days_before &&
                    this.event.admin_amount_days_after
                ) {
                    const method = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post("/shipping_methods", method)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.getShippingMethods();
                            this.methodModal = false;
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
            }
        },

        editDetails(data) {
            this.dataEdit = true;
            this.methodModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.methodModal = true;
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
                // Delete category data
                api.delete(`/shipping_methods/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getShippingMethods();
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

        formatDate(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                year: "numeric",
                month: "long",
                day: "numeric",
            };

            const formattedDate = newDate.toLocaleDateString("en-US", options);
            return formattedDate;
            // Do something with the formatted date
        },
        setDeleteModal(value) {
            this.deleteModal = value;
        },
        viewDetails(attr) {
            this.selectMethod(attr);
        },
    },
    components: {
        DeleteModal,
    },
};
</script>

<template>
    <div>
        <b-row id="shipping-method-list">
            <b-col class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">Shipping Methods</h5>
                        </b-row>

                        <b-row class="mt-2">
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search name and cost"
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
                            <b-col lg="4" class="d-flex justify-content-end">
                                <b-button
                                    type="button"
                                    variant="primary"
                                    class="add-btn"
                                    @click="toggleModal"
                                    ><i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Method</b-button
                                >
                            </b-col>
                        </b-row>

                        <div class="p-4 mt-4">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap">
                                    <thead class="list">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Service Code</th>
                                            <th>Cost</th>
                                            <th class="text-center">
                                                Days Before
                                                <p
                                                    class="m-0"
                                                    style="font-size: 11px"
                                                >
                                                    (Customer/Admin)
                                                </p>
                                            </th>
                                            <th class="text-center">
                                                Days After
                                                <p
                                                    class="m-0"
                                                    style="font-size: 11px"
                                                >
                                                    (Customer/Admin)
                                                </p>
                                            </th>
                                            <th>Watermark</th>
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
                                                    >0{{ data.id }}</b-link
                                                >
                                            </td>
                                            <td>
                                                {{ data.id }}
                                            </td>
                                            <td
                                                style="
                                                    max-width: 150px;
                                                    text-wrap: wrap;
                                                "
                                            >
                                                {{ data.name }}
                                            </td>
                                            <td>
                                                {{ data.service_code }}
                                            </td>
                                            <td
                                                style="
                                                    max-width: 100px;
                                                    text-wrap: wrap;
                                                "
                                            >
                                                {{ data.cost }}
                                            </td>
                                            <td class="text-center">
                                                {{ data.amount_days_before }} /

                                                {{
                                                    data.admin_amount_days_before
                                                }}
                                            </td>
                                            <td class="text-center">
                                                {{ data.amount_days_after }} /

                                                {{
                                                    data.admin_amount_days_after
                                                }}
                                            </td>
                                            <td>
                                                {{ data.watermark }}
                                            </td>
                                            <td>
                                                <div class="d-flex">
                                                    <b-link
                                                        class="dropdown-item view-item-btn"
                                                        href="javascript: void(0);"
                                                        @click="
                                                            viewDetails(data)
                                                        "
                                                    >
                                                        <i
                                                            class="ri-eye-fill align-bottom me-2 text-muted"
                                                        ></i>
                                                    </b-link>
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
                                            {{ methods.length }}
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
                                            >Previous</b-link
                                        >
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
                                            >Next</b-link
                                        >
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
        v-model="methodModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Shipping Mehtod' : 'Add Shipping Method'"
        id="methodModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="name-field" class="form-label">Name</label>
                <input
                    type="text"
                    id="name-field"
                    class="form-control"
                    placeholder="Enter name"
                    v-model="event.name"
                    :class="{
                        'is-invalid': submitted && !event.name,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="service-code-field" class="form-label">
                    Service Code
                </label>
                <input
                    type="text"
                    id="service-code-field"
                    class="form-control"
                    placeholder="Enter service code"
                    v-model="event.service_code"
                    :class="{
                        'is-invalid': submitted && !event.service_code,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="cost-field" class="form-label">Cost</label>
                <input
                    type="text"
                    id="cost-field"
                    class="form-control"
                    placeholder="Enter cost"
                    v-model="event.cost"
                    :class="{
                        'is-invalid': submitted && !event.cost,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="adb-field" class="form-label">
                    Amount Days Before (Customer)
                </label>
                <input
                    type="number"
                    id="adb-field"
                    class="form-control"
                    placeholder="Enter amount days before"
                    v-model="event.amount_days_before"
                    :class="{
                        'is-invalid': submitted && !event.amount_days_before,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="ada-field" class="form-label">
                    Amount Days After (Customer)
                </label>
                <input
                    type="number"
                    id="ada-field"
                    class="form-control"
                    placeholder="Enter amount days after"
                    v-model="event.amount_days_after"
                    :class="{
                        'is-invalid': submitted && !event.amount_days_after,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="adb-field" class="form-label">
                    Amount Days Before (Admin)
                </label>
                <input
                    type="number"
                    id="adb-field"
                    class="form-control"
                    placeholder="Enter amount days before"
                    v-model="event.admin_amount_days_before"
                    :class="{
                        'is-invalid':
                            submitted && !event.admin_amount_days_before,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="ada-field" class="form-label">
                    Amount Days After (Admin)
                </label>
                <input
                    type="number"
                    id="ada-field"
                    class="form-control"
                    placeholder="Enter amount days after"
                    v-model="event.admin_amount_days_after"
                    :class="{
                        'is-invalid':
                            submitted && !event.admin_amount_days_after,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="watermark-field" class="form-label">
                    Watermark
                </label>
                <input
                    type="text"
                    id="watermark-field"
                    class="form-control"
                    placeholder="Enter watermark"
                    v-model="event.watermark"
                />
            </div>
            <div class="mb-3">
                <label for="sort-field" class="form-label">Sort</label>
                <input
                    type="number"
                    id="sort-field"
                    class="form-control"
                    placeholder="Enter sort"
                    v-model="event.sort"
                />
            </div>
            <div class="mb-3">
                <label for="width-field" class="form-label">Width</label>
                <input
                    type="number"
                    id="width-field"
                    class="form-control"
                    placeholder="Enter width of box"
                    v-model="event.width"
                />
            </div>
            <div class="mb-3">
                <label for="height-field" class="form-label">Height</label>
                <input
                    type="number"
                    id="height-field"
                    class="form-control"
                    placeholder="Enter height of box"
                    v-model="event.height"
                />
            </div>
            <div class="mb-3">
                <label for="weight-field" class="form-label">Weight</label>
                <input
                    type="number"
                    id="weight-field"
                    class="form-control"
                    placeholder="Enter weight of box"
                    v-model="event.weight"
                />
            </div>
            <div class="mb-3">
                <label for="length-field" class="form-label">Length</label>
                <input
                    type="number"
                    id="length-field"
                    class="form-control"
                    placeholder="Enter length of box"
                    v-model="event.length"
                />
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="methodModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Shipping Method" }}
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
