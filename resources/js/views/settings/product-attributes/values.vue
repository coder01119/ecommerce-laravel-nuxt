<script>
import { toast } from "vue3-toastify";
import api from "../../../utils/api";

export default {
    setup() {},
    props: ["selectedAttribute"],
    data() {
        return {
            page: 1,
            perPage: 10,
            pages: [],
            values: [],
            date: null,
            config: {
                mode: "range",
                dateFormat: "d M, Y",
            },

            overviewDetails: null,

            //
            submitted: false,
            editModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            searchStatus: "all",
            editData: "",
            event: {
                id: "",
                value: "",
                item_number: "",
            },

            editorData: "",
        };
    },
    async mounted() {
        this.getValues();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.values);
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
        values() {
            this.setPages();
        },
        selectedAttribute() {
            this.getValues();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getValues() {
            if (this.selectedAttribute?.id) {
                await api
                    .get(`/attributes/${this.selectedAttribute.id}/values`)
                    .then(({ data }) => {
                        this.values = data;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.values = [];
            }
        },
        setPages() {
            let numberOfPages = Math.ceil(this.values.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(values) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return values.slice(from, to);
        },

        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (this.submitted && this.event.value) {
                    const value = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post(
                        `/attributes/${this.selectedAttribute.id}/values/${value.id}`,
                        {
                            ...value,
                            _method: "PUT",
                        }
                    )
                        .then(async ({ data }) => {
                            toast.success("Success.");

                            this.values = this.values.map((item) =>
                                item.id.toString() == this.event.id.toString()
                                    ? { ...item, ...this.event }
                                    : item
                            );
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
                if (this.submitted && this.event.value) {
                    const value = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post(
                        `/attributes/${this.selectedAttribute.id}/values`,
                        value
                    )
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            this.values.unshift(data);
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
            if (!this.selectedAttribute?.id) {
                toast.warning("Select attribute first.");
                return false;
            }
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
                    `/attributes/${this.selectedAttribute.id}/values/${this.event.id}`
                )
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.values = this.values.filter((item) => {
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
    },
    components: {},
};
</script>

<template>
    <div>
        <b-row id="attributes-list">
            <b-col class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">
                                Values of Attribute
                                {{
                                    this.selectedAttribute?.name &&
                                    " [ " + this.selectedAttribute?.name + " ] "
                                }}
                            </h5>
                        </b-row>
                        <b-row class="mt-2">
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search Value"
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
                                    Add Value
                                </b-button>
                            </b-col>
                        </b-row>
                        <div class="p-4 mt-4">
                            <div class="table-responsive table-card">
                                <table class="table align-middle table-nowrap">
                                    <thead class="list">
                                        <tr>
                                            <th>Item number</th>
                                            <th>Value</th>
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
                                            <td>{{ data.item_number }}</td>
                                            <td>{{ data.value }}</td>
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
                                        <span class="fw-semibold">{{
                                            resultQuery.length
                                        }}</span>
                                        of
                                        <span class="fw-semibold">{{
                                            values.length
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
        v-model="editModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Value' : 'Add Value'"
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
                <label for="value-field" class="form-label"
                    >Package item number</label
                >
                <input
                    type="text"
                    id="value-field"
                    class="form-control"
                    placeholder="Enter item number"
                    v-model="event.item_number"
                />
            </div>
            <div class="mb-3">
                <label for="value-field" class="form-label">Value</label>
                <input
                    type="text"
                    id="value-field"
                    class="form-control"
                    placeholder="Enter value"
                    v-model="event.value"
                    :class="{ 'is-invalid': submitted && !event.value }"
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
                        {{ dataEdit ? "Update" : "Add Value" }}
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
