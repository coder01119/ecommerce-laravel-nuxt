<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

import { toast } from "vue3-toastify";
import api from "../../utils/api";

export default {
    setup() {},
    data() {
        return {
            title: "Coupons",
            items: [
                {
                    text: "Coupons",
                    href: "/coupons",
                },
            ],
            coupons: [],

            submitted: false,
            couponModal: false,
            dataEdit: false,
            deleteModal: false,
            searchQuery: null,
            event: {
                id: null,
                code: "",
                amount: 0,
                is_percentage: 1,
                usage_limit: 0,
                expired_at: null,
            },
        };
    },
    async mounted() {
        this.getCoupons();
    },
    computed: {
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.coupons.filter((data) => {
                    return (
                        data.code.toLowerCase().includes(search) ||
                        data.amount.toString().includes(search) ||
                        data.is_percentage.toString().includes(search) ||
                        data.usage_limit.toString().includes(search) ||
                        data.expired_at.toLowerCase().includes(search) ||
                        data.id.toString().includes(search)
                    );
                });
            } else {
                return this.coupons;
            }
        },
    },
    watch: {},
    created() {},
    methods: {
        async getCoupons() {
            api.get(`/coupons`)
                .then(({ data }) => {
                    this.coupons = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        handleSubmit() {
            this.submitted = true;
            if (
                this.submitted &&
                this.event.code &&
                this.event.amount &&
                this.event.is_percentage
            ) {
                if (this.dataEdit) {
                    if (this.event.id) {
                        const reqData = {
                            code: this.event.code,
                            amount: this.event.amount,
                            is_percentage: this.event.is_percentage,
                            usage_limit: this.event.usage_limit,
                            expired_at: this.event.expired_at,
                        };

                        api.put(`/coupons/${this.event.id}`, reqData)
                            .then(({ data }) => {
                                toast.success("Success.", {
                                    autoClose: 3000,
                                });

                                this.getCoupons();
                                this.couponModal = false;
                            })
                            .catch(({ response: { data, status } }) => {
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
                                            toast.error(
                                                `[${key}] ${values[0]}`
                                            );
                                        }
                                    }
                                } else {
                                    toast.error("Server Error");
                                }
                            });
                    }
                } else {
                    const reqData = {
                        code: this.event.code,
                        amount: this.event.amount,
                        is_percentage: this.event.is_percentage,
                        usage_limit: this.event.usage_limit,
                        expired_at: this.event.expired_at,
                    };

                    api.post(`/coupons`, reqData)
                        .then(({ data }) => {
                            toast.success("Success.");
                            this.getCoupons();
                            this.couponModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            for (let key in data) {
                                let values = data[key];

                                for (let i = 0; i < values.length; i++) {
                                    toast.error(`${values[i]}`);
                                }
                            }
                        });
                }
            }
        },

        editDetails(data) {
            this.dataEdit = true;
            this.couponModal = true;
            this.event = { ...data };
            this.submitted = false;
        },
        toggleModal() {
            this.couponModal = true;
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
                // Delete coupon data
                api.delete(`/coupons/${this.event.id}`)
                    .then(({ data }) => {
                        toast.success(data.message);

                        this.coupons = this.coupons.filter((item) => {
                            return item.id != this.event.id;
                        });
                        this.deleteModal = false;
                    })
                    .catch((error) => {
                        console.error(error);
                        toast.error(data.message);
                    });
            }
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
            <b-col :xxl="12" class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col lg="5">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search Coupon, Slug, Name etc..."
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
                            <b-col lg="7" class="d-flex justify-content-end">
                                <b-button
                                    type="button"
                                    variant="primary"
                                    class="add-btn"
                                    @click="toggleModal"
                                    ><i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Coupon
                                </b-button>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>

                <b-card no-body>
                    <b-card-body>
                        <ul class="list-unstyled mb-0 filter-list p-1">
                            <li
                                v-for="coupon in resultQuery.filter((cat) => {
                                    return cat.parent_id == null;
                                })"
                                :key="coupon.id"
                                class="border py-1 px-3"
                            >
                                <div
                                    class="d-flex justify-content-between py-2 align-items-center shadow-2"
                                >
                                    <div
                                        class="d-flex justify-content-between align-items-center gap-3"
                                    >
                                        <p class="p-0 m-0">
                                            {{ coupon.id }}
                                        </p>

                                        <img
                                            :src="coupon.thumbnail"
                                            alt=""
                                            class="rounded-circle"
                                            width="50"
                                            height="50"
                                        />
                                        <div>
                                            <h5 class="m-0 p-0">
                                                {{ coupon.name }}
                                            </h5>
                                            <h5 class="fs-sm m-0 mt-1 p-0">
                                                {{ coupon.slug }}
                                            </h5>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <b-link
                                            class="dropdown-item edit-item-btn"
                                            href="javascript: void(0);"
                                            @click="editDetails(coupon)"
                                        >
                                            <i
                                                class="ri-pencil-fill align-bottom me-2 text-muted"
                                            ></i>
                                        </b-link>
                                        <b-link
                                            class="dropdown-item remove-item-btn"
                                            @click="deleteModalToggle(coupon)"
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
                                            v-for="subCategroy in coupons.filter(
                                                (subCat) => {
                                                    return (
                                                        subCat.parent_id ==
                                                        coupon.id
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
        v-model="couponModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Coupon' : 'Add Coupon'"
        id="couponModal"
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
                <label for="slug-field" class="form-label">Type </label>
                <b-form-select
                    v-model="event.is_percentage"
                    aria-label=".form-select-sm example"
                    class="form-select"
                >
                    <option value="1">Percentage</option>
                    <option value="0">Fixed</option>
                </b-form-select>
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Code</label>
                <input
                    type="text"
                    id="code-field"
                    class="form-control"
                    placeholder="Enter code"
                    v-model="event.code"
                    :class="{
                        'is-invalid': submitted && !event.code,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Amount</label>
                <input
                    type="number"
                    id="amount-field"
                    class="form-control"
                    placeholder="Enter amount"
                    v-model="event.amount"
                    :class="{
                        'is-invalid': submitted && !event.amount,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Usage Limit</label>
                <input
                    type="number"
                    id="usage-limit-field"
                    class="form-control"
                    placeholder="Enter usage limit"
                    v-model="event.usage_limit"
                    :class="{
                        'is-invalid': submitted && !event.usage_limit,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Expired At</label>
                <flat-pickr
                    v-model="event.expired_at"
                    class="form-control"
                    placeholder="Select date"
                    :config="{
                        enableTime: true,
                        dateFormat: 'Y-m-d H:i',
                    }"
                ></flat-pickr>
            </div>

            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="couponModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Coupon" }}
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
