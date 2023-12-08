<script>
import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";

import { toast } from "vue3-toastify";

import delete_modal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";

export default {
    data() {
        return {
            title: "Order Statuses",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Order Statuses",
                    active: true,
                },
            ],
            statuses: [],
            date: null,
            config: {
                mode: "range",
                dateFormat: "d M, Y",
            },

            overviewDetails: null,
            categories: [],

            page: 1,
            perPage: 10,
            pages: [],
            //
            submitted: false,
            statusModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            editData: "",
            event: {
                id: null,
                name: "",
                slug: "",
                color: "",
                show_in_calendar: 1,
            },
            enabledFlag: true,
            selectedImage: null,
        };
    },
    async mounted() {
        this.getOrderStatuses();
    },
    computed: {
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.statuses.filter((data) => {
                    return (
                        data.name.toLowerCase().includes(search) ||
                        data.slug.toLowerCase().includes(search)
                    );
                });
            } else {
                return this.statuses;
            }
        },
    },
    watch: {
        categories: {},
        "event.show_in_calendar"(newValue, oldValue) {
            this.enabledFlag = this.event.show_in_calendar == 1 ? true : false;
        },
        enabledFlag() {
            this.event.show_in_calendar = this.enabledFlag ? 1 : 0;
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getOrderStatuses() {
            await api
                .get("/order_statuses")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        // overview-card
        viewDetails(data) {
            this.overviewDetails = data;
        },
        setPages() {
            let numberOfPages = Math.ceil(this.statuses.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(statuses) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return statuses.slice(from, to);
        },
        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.slug &&
                    this.event.color
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    formData.append(
                        "show_in_calendar",
                        this.event.show_in_calendar
                    );
                    formData.append("color", this.event.color);
                    formData.append("_method", "PUT");

                    // Update category data
                    api.post("/order_statuses/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });

                            this.getOrderStatuses();
                            this.statusModal = false;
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
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.slug &&
                    this.event.color
                ) {
                    const formData = new FormData();
                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    formData.append("color", this.event.color);
                    formData.append(
                        "show_in_calendar",
                        this.event.show_in_calendar
                    );

                    // Add customer data
                    api.post("/order_statuses", formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
                            console.log("data", data);
                            this.getOrderStatuses();
                            this.statusModal = false;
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
            this.statusModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.statusModal = true;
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
                api.delete("/order_statuses/" + this.event.id)
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.statuses = this.statuses.filter((item) => {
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
            return formattedDate;
            // Do something with the formatted date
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
                                                placeholder="Search Slug, Name etc..."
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
                                    Add Status</b-button
                                >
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
                                            <th>Slug</th>
                                            <th>Name</th>
                                            <th>Color</th>
                                            <th>Show in Calendar</th>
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
                                            <td>{{ data.slug }}</td>
                                            <td>{{ data.name }}</td>
                                            <td
                                                class="d-flex gap-2 align-items-center"
                                            >
                                                <div
                                                    :style="{
                                                        background: data.color,
                                                        height: '20px',
                                                        width: '20px',
                                                    }"
                                                ></div>
                                                {{ data.color }}
                                            </td>
                                            <td>
                                                <div
                                                    v-if="
                                                        data?.show_in_calendar ==
                                                        1
                                                    "
                                                    class="circle green-circle m-auto"
                                                ></div>
                                                <div
                                                    v-else
                                                    class="circle red-circle m-auto"
                                                ></div>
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
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="statusModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Status' : 'Add Status'"
        id="statusModal"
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
                <label for="slug-field" class="form-label">Color</label>
                <b-form-input
                    type="color"
                    class="w-100"
                    v-model="event.color"
                    :class="{
                        'is-invalid': submitted && !event.color,
                    }"
                    id="colorPicker"
                ></b-form-input>
            </div>
            <b-row class="mb-3">
                <b-col md="4">
                    <label for="productName" class="form-label">
                        Show in Calendar
                    </label>
                </b-col>
                <b-col md="8">
                    <b-form-group class="form-radio-success mb-3">
                        <b-form-checkbox
                            class=""
                            id="SwitchCheck3"
                            switch
                            variant="success"
                            v-model="enabledFlag"
                        >
                            <span class="text-success" v-if="enabledFlag">
                                Show
                            </span>
                            <span class="text-danger" v-else> Hide </span>
                        </b-form-checkbox>
                    </b-form-group>
                </b-col>
            </b-row>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="statusModal = false"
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
    <delete_modal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>

<style>
.circle {
    width: 16px; /* Adjust the size of the circles */
    height: 16px; /* Adjust the size of the circles */
    border-radius: 50%;
}

.green-circle {
    background: linear-gradient(to bottom right, #00ff00, #008000);
}

.red-circle {
    background: linear-gradient(to bottom right, #ff0000, #800000);
}
</style>
