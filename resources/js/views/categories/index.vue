<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import axios from "axios";
import { toast } from "vue3-toastify";

// Editors
import { reactive } from "vue";
import CKEditor from "@ckeditor/ckeditor5-vue";

import avatar5 from "../../../images/users/32/avatar-5.jpg";
import dummyImg from "../../../images/users/32/user-dummy-img.jpg";

export default {
    setup() {
        const state = reactive({
            content:
                "<h3><span class='ql-size-large;'>Hello World!</span></h3><p><br></p><h3>This is an simple editable area.</h3><p><br></p><ul><li>Select a text to reveal the toolbar.</li><li>Edit rich document on-the-fly, so elastic!</li></ul><p><br></p><p>End of simple area</p>",
            _content: "",
            disabled: false,
        });

        return { state };
    },
    data() {
        return {
            title: "Categories",
            items: [
                {
                    text: "Product",
                    href: "/prodcuts",
                },
                {
                    text: "Categories",
                    active: true,
                },
            ],
            avatar5,
            dummyImg,
            customers: [],
            date: null,
            config: {
                mode: "range",
                dateFormat: "d M, Y",
            },

            overviewDetails: null,
            categories: [],

            //
            submitted: false,
            categoryModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            editData: "",
            event: {
                id: null,
                name: "",
                slug: "",
                parent_id: null,
                thunbnail: "",
            },
            selectedImage: null,
        };
    },
    async mounted() {
        this.getCategories();
    },
    computed: {
        parentCategories() {
            return this.categories.filter((data) => {
                return data.parent_id == null;
            });
        },

        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.categories.filter((data) => {
                    return (
                        data.name.toLowerCase().includes(search) ||
                        data.slug.toLowerCase().includes(search) ||
                        data.id.toLowerCase().includes(search) ||
                        data.parent_id.toLowerCase().includes(search)
                    );
                });
            } else if (
                this.searchStatus != null &&
                this.searchStatus != "all"
            ) {
                return this.categories.filter((data) => {
                    return data.status == this.searchStatus;
                });
            } else if (this.date !== null) {
                if (this.date !== null) {
                    var date1 = this.date.split(" to ")[0];
                    var date2 = this.date.split(" to ")[1];
                }
                return this.categories.filter((data) => {
                    if (
                        new Date(data.create_date.slice(0, 12)) >=
                            new Date(date1) &&
                        new Date(data.create_date.slice(0, 12)) <=
                            new Date(date2)
                    ) {
                        return data;
                    } else {
                        return null;
                    }
                });
            } else {
                return this.categories;
            }
        },
    },
    watch: {
        categories: {},
    },
    created() {},
    methods: {
        async getCategories() {
            await axios
                .get("/api/categories")
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        // overview-card
        viewDetails(data) {
            this.overviewDetails = data;
        },
        handleImageChange(e) {
            this.selectedImage = e.target.files[0];
        },

        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (this.submitted && this.event.name && this.event.slug) {
                    const formData = new FormData();

                    if (this.selectedImage) {
                        formData.append("thumbnail", this.selectedImage);
                    }
                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    formData.append("_method", "PUT");
                    if (this.event.parent_id) {
                        formData.append("parent_id", this.event.parent_id);
                    }

                    // Update category data
                    axios
                        .post("/api/categories/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });

                            this.getCategories();
                            this.categoryModal = false;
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
                            //
                        });
                }
            } else {
                this.submitted = true;
                if (this.submitted && this.event.name && this.event.slug) {
                    const formData = new FormData();

                    formData.append("thumbnail", this.selectedImage);
                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    if (this.event.parent_id) {
                        formData.append("parent_id", this.event.parent_id);
                    }

                    // Add customer data
                    axios
                        .post("/api/categories", formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
                            console.log("data", data);
                            this.getCategories();
                            this.categoryModal = false;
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
            this.categoryModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.categoryModal = true;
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
                axios
                    .delete("/api/categories/" + this.event.id)
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.categories = this.categories.filter((item) => {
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

        formatDate(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                year: "numeric",
                month: "long",
                day: "numeric",
            };

            const formattedDate = newDate.toLocaleDateString("en-US", options);
            console.log(formattedDate);
            return formattedDate;
            // Do something with the formatted date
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
                                                placeholder="Search Category, Slug, Name etc..."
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
                                    Add Category</b-button
                                >
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>

                <b-card no-body>
                    <b-card-body>
                        <ul class="list-unstyled mb-0 filter-list p-1">
                            <li
                                v-for="category in resultQuery.filter((cat) => {
                                    return cat.parent_id == null;
                                })"
                                :key="category.id"
                                class="border py-1 px-3"
                            >
                                <div
                                    class="d-flex justify-content-between py-2 align-items-center shadow-2"
                                >
                                    <div
                                        class="d-flex justify-content-between align-items-center gap-3"
                                    >
                                        <p class="p-0 m-0">
                                            {{ category.id }}
                                        </p>

                                        <img
                                            :src="category.thumbnail"
                                            alt=""
                                            class="rounded-circle"
                                            width="50"
                                            height="50"
                                        />
                                        <div>
                                            <h5 class="m-0 p-0">
                                                {{ category.name }}
                                            </h5>
                                            <h5 class="fs-sm m-0 mt-1 p-0">
                                                {{ category.slug }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <b-link
                                            class="dropdown-item edit-item-btn"
                                            href="javascript: void(0);"
                                            @click="editDetails(category)"
                                        >
                                            <i
                                                class="ri-pencil-fill align-bottom me-2 text-muted"
                                            ></i>
                                        </b-link>
                                        <b-link
                                            class="dropdown-item remove-item-btn"
                                            @click="deleteModalToggle(category)"
                                            href="javascript: void(0);"
                                            ><i
                                                class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                            ></i>
                                        </b-link>
                                    </div>
                                </div>

                                <div class="pl-3">
                                    <ul
                                        class="list-unstyled"
                                        style="padding-left: 30px"
                                    >
                                        <li
                                            v-for="subCategroy in categories.filter(
                                                (subCat) => {
                                                    return (
                                                        subCat.parent_id ==
                                                        category.id
                                                    );
                                                }
                                            )"
                                            :key="subCategroy.id"
                                        >
                                            <div
                                                class="d-flex justify-content-between py-2 align-items-center shadow-2"
                                            >
                                                <div
                                                    class="d-flex justify-content-between align-items-center gap-3"
                                                >
                                                    <p class="p-0 m-0">
                                                        {{ subCategroy.id }}
                                                    </p>

                                                    <img
                                                        :src="
                                                            subCategroy.thumbnail
                                                        "
                                                        alt=""
                                                        class="rounded-circle"
                                                        width="50"
                                                        height="50"
                                                    />
                                                    <div>
                                                        <h5 class="m-0 p-0">
                                                            {{
                                                                subCategroy.name
                                                            }}
                                                        </h5>
                                                        <h5
                                                            class="fs-sm m-0 mt-1 p-0"
                                                        >
                                                            {{
                                                                subCategroy.slug
                                                            }}
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="d-flex">
                                                    <b-link
                                                        class="dropdown-item edit-item-btn"
                                                        href="javascript: void(0);"
                                                        @click="
                                                            editDetails(
                                                                subCategroy
                                                            )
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
                                                                subCategroy
                                                            )
                                                        "
                                                        href="javascript: void(0);"
                                                        ><i
                                                            class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                        ></i>
                                                    </b-link>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                        <div class="noresult" v-if="resultQuery.length < 1">
                            <div class="text-center py-4">
                                <i
                                    class="ph-magnifying-glass fs-1 text-primary"
                                ></i>
                                <h5 class="mt-2">Sorry! No Result Found</h5>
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
        v-model="categoryModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Category' : 'Add Category'"
        id="categoryModal"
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
                <label for="email-field" class="form-label">Thumbnail</label>
                <input
                    type="file"
                    id="email-field"
                    class="form-control"
                    placeholder="Enter email"
                    @change="handleImageChange"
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
                <label for="slug-field" class="form-label">Name</label>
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
                <label for="parent-id-field" class="form-label"
                    >Parent Category</label
                >

                <b-form-select
                    class="form-select"
                    aria-label=".form-select-sm example"
                    v-model="event.parent_id"
                >
                    <option :value="null"></option>
                    <option
                        v-for="category of parentCategories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </b-form-select>
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="categoryModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Category" }}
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
