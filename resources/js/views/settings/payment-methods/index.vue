<script>
import { SimpleBar } from "simplebar-vue3";
import { toast } from "vue3-toastify";

import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import delete_modal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";

export default {
    data() {
        return {
            title: "Payment Methods",
            items: [
                {
                    text: "Payment Method",
                    href: "/payment-methods",
                },
            ],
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
                paynl_method_id: "",
                slug: "",
                cost: null,
            },
        };
    },
    async mounted() {
        this.getPaymentMethods();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.methods);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return data.name.toLowerCase().includes(search);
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
        async getPaymentMethods() {
            await api
                .get("/payment_methods")
                .then(({ data }) => {
                    this.methods = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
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
                if (this.submitted && this.event.name) {
                    const method = {
                        ...this.event,
                    };

                    // Update category data
                    api.put("/payment_methods/" + this.event.id, method)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.getPaymentMethods();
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
                if (this.submitted && this.event.name) {
                    const method = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post("/payment_methods", method)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.getPaymentMethods();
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
                api.delete(`/payment_methods/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getPaymentMethods();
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
        Layout,
        PageHeader,
        SimpleBar,
        delete_modal,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="justify-content-start">
            <b-col :xxl="6" class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search name"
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
                                >
                                    <i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Method
                                </b-button>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>

                <b-card no-body>
                    <b-card-body>
                        <div class="p-4 mt-4">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap">
                                    <thead class="list">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Paynl Method ID</th>
                                            <th>Cost</th>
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
                                            <td>{{ data?.id }}</td>
                                            <td>{{ data?.name }}</td>
                                            <td>{{ data?.slug }}</td>
                                            <td>{{ data?.paynl_method_id }}</td>
                                            <td>{{ data?.cost || "" }}</td>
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
    </Layout>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="methodModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Payment Mehtod' : 'Add Payment Method'"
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
                <label for="slug-field" class="form-label">Slug</label>
                <input
                    type="text"
                    id="slug-field"
                    class="form-control"
                    placeholder="Enter slug"
                    v-model="event.slug"
                    :class="{
                        'is-invalid': submitted && !event.slug,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="paynl_method_id-field" class="form-label"
                    >Paynl Method ID</label
                >
                <input
                    type="text"
                    id="paynl_method_id-field"
                    class="form-control"
                    placeholder="Enter paynl method id"
                    v-model="event.paynl_method_id"
                    :class="{
                        'is-invalid': submitted && !event.paynl_method_id,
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
                        {{ dataEdit ? "Update" : "Add Payment Method" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <!-- delete modal -->
    <delete_modal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>
