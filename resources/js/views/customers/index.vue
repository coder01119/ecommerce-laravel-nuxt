<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import { toast } from "vue3-toastify";
import Papa from "papaparse";

import CKEditor from "@ckeditor/ckeditor5-vue";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";
import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Customers",
            items: [
                {
                    text: "Customers",
                    href: "/",
                },
            ],
            page: 1,
            perPage: 10,
            pages: [],
            customers: [],
            customer_id: null,
            overviewDetails: null,
            editorData: "",

            submitted: false,
            customerModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,

            event: {
                id: "",
                img: "",
                name: "",
                email: "",
                phone: "",
                create_date: "",
                status: "",
                company: "",
                wefact_debtor_code: "",
            },
            isLoading: false,
            // Editors
            editor: ClassicEditor,
        };
    },
    async mounted() {
        this.customer_id = this.$route?.params?.customer_id;
        this.getCustomers();
    },
    computed: {
        displayedPosts() {
            return this.paginate(this.resultQuery);
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.customers.filter((data) => {
                    return (
                        data?.first_name?.toLowerCase().includes(search) ||
                        data?.last_name?.toLowerCase().includes(search) ||
                        data?.address_1?.toLowerCase().includes(search) ||
                        data?.state?.toLowerCase().includes(search) ||
                        data?.city?.toLowerCase().includes(search) ||
                        data?.email?.toLowerCase().includes(search) ||
                        data?.company?.toLowerCase().includes(search) ||
                        data?.phone?.toString().includes(search) ||
                        data?.zipcode?.toString().includes(search) ||
                        data?.id.toString().includes(search) ||
                        data?.wefact_debtor_code?.toLowerCase().includes(search)
                    );
                });
            } else if (this.customer_id) {
                return this.customers.filter((data) => {
                    return data.id == this.customer_id;
                });
            } else {
                return this.customers;
            }
        },
        visiblePages() {
            const start = Math.max(this.page - 2, 1);
            const end = Math.min(this.page + 2, this.pages.length);
            const vipages = this.pages.slice(start - 1, end);
            return vipages;
        },
    },
    watch: {
        customers() {
            this.setPages();
        },
        searchQuery() {
            this.setPages();
        },
        customer_id() {
            if (this.customer_id) {
                this.getCustomer(this.customer_id);
            }
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getCustomer(id) {
            api.get(`/customers/${id}`)
                .then((response) => {
                    this.overviewDetails = response.data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        async getCustomers() {
            this.isLoading = true;
            api.get(`/customers`)
                .then((response) => {
                    this.customers = response.data;
                })
                .catch((error) => {
                    console.error(error);
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
        setPages() {
            let numberOfPages = Math.ceil(
                this.resultQuery.length / this.perPage
            );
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
            this.editorData = data?.note || "";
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
                    this.event.zipcode &&
                    this.event.phone
                ) {
                    const customer = {
                        ...this.event,
                    };

                    // Add customer data
                    api.put(`/customers/${customer.id}`, customer)
                        .then((response) => {
                            toast.success("Success.");
                            // this.getCustomers();

                            this.customers = this.customers.map((item) =>
                                item.id.toString() == this.event.id.toString()
                                    ? { ...item, ...this.event }
                                    : item
                            );
                            this.customerModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            if (status == 500) {
                                for (let key in data) {
                                    let values = data[key];

                                    if (values.length > 0) {
                                        values.forEach((value) =>
                                            toast.error(value)
                                        );
                                    }
                                }
                            } else {
                                toast.error("Server Error");
                            }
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
                    this.event.zipcode &&
                    this.event.phone
                ) {
                    const customer = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post(`/customers`, customer)
                        .then((response) => {
                            toast.success("Success.");

                            this.customers.unshift(response.data);
                            this.customerModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            if (status == 500) {
                                for (let key in data) {
                                    let values = data[key];

                                    if (values.length > 0) {
                                        values.forEach((value) =>
                                            toast.error(value)
                                        );
                                    }
                                }
                            } else {
                                toast.error("Server Error");
                            }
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
                note: this.editorData,
            };

            api.put(`/customers/${this.overviewDetails.id}`, customer)
                .then((response) => {
                    toast.success("Success.");

                    this.customers = this.customers.map((item) =>
                        item.id.toString() == this.overviewDetails.id.toString()
                            ? {
                                  ...item,
                                  ...this.overviewDetails,
                                  ...response.data,
                              }
                            : item
                    );
                })
                .catch(({ response: { data, status } }) => {
                    if (status == 500) {
                        for (let key in data) {
                            let values = data[key];

                            if (values.length > 0) {
                                values.forEach((value) => toast.error(value));
                            }
                        }
                    } else {
                        toast.error("Server Error");
                    }
                });
        },

        deleteData() {
            if (this.event.id) {
                // Add customer data
                api.delete(`/customers/${this.event.id}`)
                    .then((response) => {
                        toast.success("Success.");

                        this.customers = this.customers.filter((item) => {
                            return item.id != this.event.id;
                        });
                        this.deleteModal = false;
                    })
                    .catch(({ response: { data, status } }) => {
                        if (status == 500) {
                            for (let key in data) {
                                let values = data[key];

                                if (values.length > 0) {
                                    values.forEach((value) =>
                                        toast.error(value)
                                    );
                                }
                            }
                        } else {
                            toast.error("Server Error");
                        }
                    });
            }
        },
        closeOverviewDetail() {
            this.viewDetails(null);
            this.customer_id = null;
        },
        exportCustomersToCsv() {
            const csv = Papa.unparse(this.customers);
            const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", "customers.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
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
        <PageHeader :title="title" :items="items" />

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
                                        placeholder="Search customer, email etc..."
                                        v-model="searchQuery"
                                    />
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </b-col>
                            <b-col xl="3" lg="5" md="6">
                                <b-button variant="subtle-primary" class="w-100"
                                    ><i
                                        class="bi bi-funnel align-baseline me-1"
                                    ></i>
                                    Filter</b-button
                                >
                            </b-col>
                        </b-row>
                    </b-col>
                    <b-col lg="4" class="d-flex justify-content-end gap-3">
                        <b-button
                            type="button"
                            variant="primary"
                            class="add-btn"
                            @click="exportCustomersToCsv"
                        >
                            <i class="bi bi-filetype-csv align-baseline me-1">
                            </i>
                            Export
                        </b-button>
                        <b-button
                            type="button"
                            variant="primary"
                            class="add-btn"
                            @click="toggleModal"
                        >
                            <i class="bi bi-plus-circle align-baseline me-1">
                            </i>
                            Add Customer
                        </b-button>
                    </b-col>
                </b-row>
            </b-card-body>
        </b-card>

        <b-row id="customer-list">
            <b-col :xxl="overviewDetails ? 8 : 12">
                <b-card no-body>
                    <b-card-body>
                        <div class="table-responsive table-card">
                            <table class="table align-middle table-nowrap">
                                <thead class="list">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>State</th>
                                        <th>Zipcode</th>
                                        <th>Phone Number</th>
                                        <th>Company</th>
                                        <th>IP Address</th>
                                        <th>Joined At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <tr
                                        v-for="(data, index) of displayedPosts"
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
                                            <br />
                                            {{ data.wefact_debtor_code }}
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
                                        <td class="email">
                                            {{ data.email }}
                                        </td>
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
                                        <td class="phone">
                                            {{ data.phone }}
                                        </td>
                                        <td>{{ data.company }}</td>
                                        <td>{{ data.ip_address }}</td>
                                        <td class="date">
                                            {{
                                                formatDateYMD(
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
                        <div v-if="isLoading">
                            <p class="text-center py-5">Loading ...</p>
                        </div>
                        <div
                            class="noresult"
                            v-if="!isLoading && resultQuery.length < 1"
                        >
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

                        <div
                            class="d-flex justify-content-center justify-content-sm-end mt-2"
                            v-if="resultQuery.length >= 1"
                        >
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page = 1"
                                >
                                    1
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="page <= 1"
                                    @click="page--"
                                >
                                    <i
                                        class="mdi mdi-chevron-left align-middle"
                                    ></i>
                                </b-link>
                                <ul class="pagination listjs-pagination mb-0">
                                    <li
                                        :class="{
                                            active: pageNumber == page,
                                            disabled: pageNumber == '...',
                                        }"
                                        v-for="(
                                            pageNumber, index
                                        ) in visiblePages"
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
                                    :disabled="page >= pages.length"
                                    @click="page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="page >= pages.length"
                                    @click="page = pages.length"
                                >
                                    {{ pages.length }}
                                </b-link>
                            </div>
                        </div>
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
                                @click="closeOverviewDetail"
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
                                        <th>Company</th>
                                        <td class="overview-contact">
                                            {{ overviewDetails.company }}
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
                <label for="wefact-debtor-code" class="form-label">
                    Wefact Debtor Code
                </label>
                <input
                    type="text"
                    id="wefact-debtor-code"
                    class="form-control"
                    placeholder="Enter wefact debtor code"
                    v-model="event.wefact_debtor_code"
                />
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
                <label for="company-field" class="form-label">Company</label>
                <input
                    type="text"
                    id="company-field"
                    class="form-control"
                    placeholder="Enter company"
                    v-model="event.company"
                />
            </div>
            <div class="d-flex justify-content-between mb-3 gap-3">
                <div class="w-100">
                    <label for="address1-field" class="form-label"
                        >Address 1</label
                    >
                    <input
                        type="text"
                        id="address1-field"
                        class="form-control"
                        placeholder="Enter address"
                        v-model="event.address_1"
                        :class="{ 'is-invalid': submitted && !event.address_1 }"
                    />
                </div>
                <div class="w-100">
                    <label for="address2-field" class="form-label"
                        >Address 2</label
                    >
                    <input
                        type="text"
                        id="address2-field"
                        class="form-control"
                        placeholder="Enter address"
                        v-model="event.address_2"
                        :required="false"
                    />
                </div>
            </div>
            <div class="d-flex justify-content-between mb-3 gap-3">
                <div class="w-100">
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
                <div class="w-100">
                    <label for="state-field" class="form-label">State</label>
                    <input
                        type="text"
                        id="state-field"
                        class="form-control"
                        placeholder="Enter state"
                        v-model="event.state"
                    />
                </div>
            </div>
            <div class="d-flex justify-content-between mb-3 gap-3">
                <div class="w-100">
                    <label for="zipcode-field" class="form-label"
                        >Zip Code</label
                    >
                    <input
                        type="text"
                        id="zipcode-field"
                        class="form-control"
                        placeholder="Enter zip code"
                        v-model="event.zipcode"
                        :class="{ 'is-invalid': submitted && !event.zipcode }"
                    />
                </div>
                <div class="w-100">
                    <label for="phone-field" class="form-label"
                        >Phone Number</label
                    >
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
