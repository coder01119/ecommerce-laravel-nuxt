<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import axios from "axios";
import { toast } from "vue3-toastify";

import { customers } from "../../common/data";

// Editors
import { reactive } from "vue";
import CKEditor from "@ckeditor/ckeditor5-vue";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

import avatar5 from "../../../images/users/32/avatar-5.jpg";
import dummyImg from "../../../images/users/32/user-dummy-img.jpg";

// product imgs
import pImg1 from "../../../images/products/img-1.png";
import pImg2 from "../../../images/products/img-2.png";
import pImg3 from "../../../images/products/img-3.png";
import pImg4 from "../../../images/products/img-4.png";
import pImg5 from "../../../images/products/img-5.png";
import pImg6 from "../../../images/products/img-6.png";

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
            title: "Customers",
            items: [
                {
                    text: "Ecommerce",
                    href: "/",
                },
                {
                    text: "Customers",
                    active: true,
                },
            ],
            avatar5,
            dummyImg,
            pImg1,
            pImg2,
            pImg3,
            pImg4,
            pImg5,
            pImg6,
            page: 1,
            perPage: 10,
            pages: [],
            customers: [],
            date: null,
            config: {
                mode: "range",
                dateFormat: "d M, Y",
            },

            overviewDetails: null,

            //
            submitted: false,
            customerModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            searchStatus: "all",
            editData: "",
            event: {
                id: "",
                img: "",
                name: "",
                email: "",
                phone: "",
                create_date: "",
                status: "",
            },

            // Editors
            editor: ClassicEditor,
            editorData: "",
            content: "<h1>Some initial content</h1>",
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor",
            ],
            toolbar:
                "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
            options: {
                height: 300,
                style_formats: [
                    { title: "Bold text", inline: "b" },
                    {
                        title: "Red text",
                        inline: "span",
                        styles: { color: "#ff0000" },
                    },
                    {
                        title: "Red header",
                        block: "h1",
                        styles: { color: "#ff0000" },
                    },
                    { title: "Example 1", inline: "span", classes: "example1" },
                    { title: "Example 2", inline: "span", classes: "example2" },
                    { title: "Table styles" },
                    {
                        title: "Table row 1",
                        selector: "tr",
                        classes: "tablerow1",
                    },
                ],
            },
        };
    },
    async mounted() {
        this.getCustomers();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.customers);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return (
                        data.first_name.toLowerCase().includes(search) ||
                        data.last_name.toLowerCase().includes(search) ||
                        data.address_1.toLowerCase().includes(search) ||
                        data.state.toLowerCase().includes(search) ||
                        data.city.toLowerCase().includes(search) ||
                        data.email.toLowerCase().includes(search) ||
                        data.phone.toString().includes(search)
                    );
                });
            } else if (
                this.searchStatus != null &&
                this.searchStatus != "all"
            ) {
                return this.displayedPosts.filter((data) => {
                    return data.status == this.searchStatus;
                });
            } else if (this.date !== null) {
                if (this.date !== null) {
                    var date1 = this.date.split(" to ")[0];
                    var date2 = this.date.split(" to ")[1];
                }
                return this.displayedPosts.filter((data) => {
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
                return this.displayedPosts;
            }
        },
    },
    watch: {
        customers() {
            this.setPages();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getCustomers() {
            await axios
                .get("/api/customers")
                .then(({ data }) => {
                    this.customers = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        setPages() {
            let numberOfPages = Math.ceil(this.customers.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(customers) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return customers.slice(from, to);
        },

        // overview-card
        viewDetails(data) {
            this.overviewDetails = data;
        },

        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.first_name &&
                    this.event.last_name &&
                    this.event.email &&
                    this.event.address_1 &&
                    this.event.city &&
                    this.event.state &&
                    this.event.zipcode &&
                    this.event.phone
                ) {
                    const customer = {
                        ...this.event,
                    };

                    // Add customer data
                    axios
                        .put("/api/customers/" + customer.id, customer)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });

                            this.customers = this.customers.map((item) =>
                                item.id.toString() == this.event.id.toString()
                                    ? { ...item, ...this.event }
                                    : item
                            );
                            this.customerModal = false;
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
                    this.event.first_name &&
                    this.event.last_name &&
                    this.event.email &&
                    this.event.address_1 &&
                    this.event.city &&
                    this.event.state &&
                    this.event.zipcode &&
                    this.event.phone
                ) {
                    const customer = {
                        ...this.event,
                    };

                    // Add customer data
                    axios
                        .post("/api/customers", customer)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
                            this.customers.unshift(data);
                            this.customerModal = false;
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
            this.customerModal = true;
            this.event = { ...data };
            this.submitted = false;
        },

        toggleModal() {
            this.customerModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },

        deleteModalToggle(data) {
            this.deleteModal = true;
            this.event.id = data.id;
        },

        updateNote() {
            const customer = {
                ...this.overviewDetails,
                note: this.editData,
            };

            console.log("update note of customer", customer);

            // Update customer data
            axios
                .put("/api/customers/" + customer.id, customer)
                .then(async ({ data }) => {
                    toast.success("Success.", {
                        autoClose: 3000,
                    });

                    this.customers = this.customers.map((item) =>
                        item.id.toString() == this.event.id.toString()
                            ? { ...item, ...this.event }
                            : item
                    );
                    this.customerModal = false;
                })
                .catch(({ response: { data } }) => {
                    console.log("Error", data);
                    if (response.status == 400) {
                        for (let key in data) {
                            let values = data[key];

                            // If there are multiple error messages for the current key
                            if (values.length > 1) {
                                for (let i = 0; i < values.length; i++) {
                                    toast.error(`[${key}] ${values[i]}`);
                                }
                            } else {
                                toast.error(`[${key}] ${values[0]}`);
                            }
                        }
                    } else {
                        toast.error(data.message);
                    }
                })
                .finally(() => {
                    //
                });
        },

        deleteData() {
            if (this.event.id) {
                // Add customer data
                axios
                    .delete("/api/customers/" + this.event.id)
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.customers = this.customers.filter((item) => {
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
        //
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
        flatPickr,
        ckeditor: CKEditor.component,
    },
};
</script>

<template>
    <Layout>
        <!-- <PageHeader :title="title" :items="items" /> -->
        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <div class="d-flex align-items-center flex-wrap gap-3">
                            <div class="flex-grow-1">
                                <b-card-title title-tag="h3" class="mb-0"
                                    >Customers</b-card-title
                                >
                            </div>
                            <div>
                                <div class="d-flex flex-wrap gap-2">
                                    <b-button
                                        type="button"
                                        variant="primary"
                                        class="add-btn"
                                        @click="toggleModal"
                                        ><i
                                            class="bi bi-plus-circle align-baseline me-1"
                                        ></i>
                                        Add Customer</b-button
                                    >
                                    <b-button type="button" variant="secondary"
                                        ><i
                                            class="ph-cloud-arrow-down align-middle me-1"
                                        ></i>
                                        Import</b-button
                                    >
                                    <b-button
                                        type="button"
                                        variant="subtle-info"
                                        ><i
                                            class="ph-cloud-arrow-up align-middle me-1"
                                        ></i>
                                        Export</b-button
                                    >
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row id="customer-list">
            <b-col :xxl="overviewDetails ? 8 : 12">
                <b-card no-body>
                    <b-card-body>
                        <b-row class="gy-3">
                            <b-col xl="4">
                                <div class="search-box">
                                    <input
                                        type="text"
                                        class="form-control search"
                                        placeholder="Search customer, email etc..."
                                        v-model="searchQuery"
                                    />
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </b-col>
                            <!-- <b-col xl="3" md="4">
                                <div>
                                    <select
                                        class="form-control"
                                        id="idStatus"
                                        v-model="searchStatus"
                                    >
                                        <option value="all">All Select</option>
                                        <option value="Active">Active</option>
                                        <option value="Unactive">
                                            Unactive
                                        </option>
                                        <option value="Block">Block</option>
                                    </select>
                                </div>
                            </b-col> -->
                            <!-- <b-col xl="3" md="4">
                                <flat-pickr
                                    v-model="date"
                                    :config="config"
                                    class="form-control"
                                    id="datepicker-range"
                                    placeholder="Select date"
                                ></flat-pickr>
                            </b-col> -->
                            <b-col xl="2" md="4">
                                <b-button variant="subtle-primary" class="w-100"
                                    ><i
                                        class="bi bi-funnel align-baseline me-1"
                                    ></i>
                                    Filter</b-button
                                >
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
                <b-card no-body>
                    <b-card-body>
                        <div class="table-responsive table-card">
                            <table class="table align-middle table-nowrap">
                                <thead class="list">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Zipcode</th>
                                        <th>Phone Number</th>
                                        <th>Joined At</th>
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
                                        <td class="customer">
                                            <div
                                                class="d-flex align-items-center"
                                            >
                                                <div class="flex-grow-1">
                                                    <h5 class="fs-base mb-0">
                                                        <b-link
                                                            href="#"
                                                            class="text-reset customer-name-elem"
                                                        >
                                                            {{
                                                                data.first_name +
                                                                " " +
                                                                data.last_name
                                                            }}
                                                        </b-link>
                                                    </h5>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="email">{{ data.email }}</td>
                                        <td class="contact">
                                            <p class="p-0 m-0">
                                                {{ data.address_1 }}
                                            </p>
                                            <p class="p-0 m-0">
                                                {{ data.address_2 }}
                                            </p>
                                        </td>
                                        <td>{{ data.city }}</td>
                                        <td>{{ data.state }}</td>
                                        <td>{{ data.zipcode }}</td>
                                        <td class="phone">{{ data.phone }}</td>
                                        <td class="date">
                                            {{
                                                formatDate(
                                                    new Date(data.created_at)
                                                )
                                            }}
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                <b-link
                                                    class="dropdown-item view-item-btn"
                                                    href="javascript: void(0);"
                                                    @click="viewDetails(data)"
                                                >
                                                    <i
                                                        class="ri-eye-fill align-bottom me-2 text-muted"
                                                    ></i>
                                                </b-link>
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
                                                    @click="
                                                        deleteModalToggle(data)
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
                                    We've searched more than 150+ customers We
                                    did not find any customers for you search.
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
                                        customers.length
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
                                        >Next</b-link
                                    >
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="4" v-if="overviewDetails">
                <b-card no-body id="overview-card">
                    <b-card-body>
                        <div
                            class="d-flex gap-3 align-items-center justify-content-between flex-wrap pb-3"
                        >
                            <h6 class="fs-lg overview-name m-0 p-0">
                                {{
                                    overviewDetails.first_name +
                                    " " +
                                    overviewDetails.last_name
                                }}
                            </h6>
                            <p
                                class="m-0 p-0 cursor-pointer"
                                @click="viewDetails(null)"
                            >
                                Close
                            </p>
                        </div>
                        <div>
                            <table class="table table-sm table-borderless">
                                <tbody>
                                    <tr>
                                        <th>Email</th>
                                        <td class="overview-email">
                                            {{ overviewDetails.email }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Contact</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.phone }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Address 1</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.address_1 }}
                                        </td>
                                    </tr>
                                    <tr v-if="overviewDetails.address_2">
                                        <th>Address 2</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.address_2 }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>City</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.city }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.state }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Zipcode</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.zipcode }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Joining Date</th>
                                        <td class="overview-date">
                                            {{ overviewDetails.created_at }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <label class="form-label fs-md"
                                >Private Notes</label
                            >
                            <div class="private-notes">
                                <ckeditor
                                    v-model="editorData"
                                    :editor="editor"
                                ></ckeditor>
                            </div>
                            <div class="d-flex justify-content-end pt-2">
                                <b-button
                                    type="submit"
                                    variant="success"
                                    id="add-btn"
                                    class="mr-0"
                                    @click="updateNote"
                                >
                                    Save
                                </b-button>
                            </div>
                        </div>
                    </b-card-body>
                    <b-card-body class="px-0 pt-0">
                        <h6 class="fs-md px-4 mb-3">Order History</h6>
                        <SimpleBar
                            data-simplebar
                            class="px-4"
                            style="max-height: 333px"
                        >
                            <div class="vstack gap-2">
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg1"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Craft Women Black Sling Bag
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    487
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    936
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $15.99
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg2"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Unique Men's Wrist Watch
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    452
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    1420
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $84.99
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg3"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Twiala Floral Dress
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    562
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    1348
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $149.99
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg4"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Tokyo Fancy Bomber Jacket
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    644
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    1540
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $245.00
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg5"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Aster Dress 2XL / Royal Blue
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    841
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    985
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $74.63
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2 border border-dashed">
                                    <div
                                        class="d-flex align-items-center gap-2"
                                    >
                                        <div class="avatar-sm flex-shrink-0">
                                            <div
                                                class="avatar-title bg-light rounded"
                                            >
                                                <img
                                                    :src="pImg6"
                                                    alt=""
                                                    class="avatar-xs"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <b-link href="#!">
                                                <h6 class="fs-md mb-2">
                                                    Craft Women Black Sling Bag
                                                </h6>
                                            </b-link>
                                            <ul
                                                class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                            >
                                                <li>
                                                    <i
                                                        class="ph-star align-baseline"
                                                    ></i>
                                                    763
                                                </li>
                                                <li>
                                                    <i
                                                        class="ph-shopping-cart align-baseline"
                                                    ></i>
                                                    763
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="text-end">
                                            <h5 class="fs-md text-primary mb-0">
                                                $245.74
                                            </h5>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <b-button
                                                variant="secondary"
                                                size="sm"
                                                class="btn-icon"
                                                ><i class="ph-arrow-right"></i
                                            ></b-button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </SimpleBar>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="customerModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Customer' : 'Add Customer'"
        id="customerModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="d-flex justify-content-between mb-3 gap-3">
                <div class="w-100">
                    <label for="customername-field" class="form-label"
                        >First name</label
                    >
                    <input
                        type="text"
                        id="customername-field"
                        class="form-control"
                        placeholder="Enter first name"
                        v-model="event.first_name"
                        :class="{
                            'is-invalid': submitted && !event.first_name,
                        }"
                    />
                </div>
                <div class="w-100">
                    <label for="customerfirstname-field" class="form-label"
                        >Last name</label
                    >
                    <input
                        type="text"
                        id="customerlastname-field"
                        class="form-control"
                        placeholder="Enter last name"
                        v-model="event.last_name"
                        :class="{ 'is-invalid': submitted && !event.last_name }"
                    />
                </div>
            </div>
            <div class="mb-3">
                <label for="email-field" class="form-label">Email</label>
                <input
                    type="email"
                    id="email-field"
                    class="form-control"
                    placeholder="Enter email"
                    v-model="event.email"
                    :class="{ 'is-invalid': submitted && !event.email }"
                />
            </div>
            <div class="mb-3">
                <label for="address1-field" class="form-label">Address 1</label>
                <input
                    type="text"
                    id="address1-field"
                    class="form-control"
                    placeholder="Enter address"
                    v-model="event.address_1"
                    :class="{ 'is-invalid': submitted && !event.address_1 }"
                />
            </div>
            <div class="mb-3">
                <label for="address2-field" class="form-label">Address 2</label>
                <input
                    type="text"
                    id="address2-field"
                    class="form-control"
                    placeholder="Enter address"
                    v-model="event.address_2"
                    :required="false"
                />
            </div>
            <div class="mb-3">
                <label for="city-field" class="form-label">City</label>
                <input
                    type="text"
                    id="city-field"
                    class="form-control"
                    placeholder="Enter city"
                    v-model="event.city"
                    :class="{ 'is-invalid': submitted && !event.city }"
                />
            </div>
            <div class="mb-3">
                <label for="state-field" class="form-label">State</label>
                <input
                    type="text"
                    id="state-field"
                    class="form-control"
                    placeholder="Enter state"
                    v-model="event.state"
                    :class="{ 'is-invalid': submitted && !event.state }"
                />
            </div>
            <div class="mb-3">
                <label for="zipcode-field" class="form-label">Zip Code</label>
                <input
                    type="text"
                    id="zipcode-field"
                    class="form-control"
                    placeholder="Enter zip code"
                    v-model="event.zipcode"
                    :class="{ 'is-invalid': submitted && !event.zipcode }"
                />
            </div>
            <div class="mb-3">
                <label for="phone-field" class="form-label">Phone Number</label>
                <b-form-input
                    type="text"
                    v-maska
                    data-maska="['+31## ### ####', '+31 ### ### ###']"
                    id="cleave-phone"
                    class="form-control"
                    placeholder="Enter phone number"
                    v-model="event.phone"
                    :class="{ 'is-invalid': submitted && !event.phone }"
                ></b-form-input>
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="customerModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "update" : "Add Customers" }}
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
