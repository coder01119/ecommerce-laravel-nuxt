<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import { productsGrid } from "../../common/data";
import Multiselect from "@vueform/multiselect";
import axios from "axios";

import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";

import { categories } from "./../../common/data/ecommerce";

export default {
    data() {
        return {
            title: "Categories",
            items: [
                {
                    text: "Categories",
                    href: "/",
                },
            ],
            submitted: false,
            showEdit: false,
            dataEdit: false,
            event: {
                id: null,
                thumbnail: null,
                slug: "",
                name: "",
                parent_id: null,
            },
            selectedImage: null,
            categories: [],
        };
    },
    async mounted() {
        this.getCategories();
    },
    computed: {},
    watch: {},
    created() {},
    methods: {
        showAdd() {
            this.showEdit = !this.showEdit;
            this.event = {};
        },
        getCategories() {
            axios
                .get("/api/categories")
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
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

                    // Create a FormData object
                    const formData = new FormData();

                    // Append the image file to the form data
                    formData.append("image", this.selectedImage);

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
                    this.event.slug &&
                    this.event.name &&
                    this.selectedImage
                ) {
                    const formData = new FormData();
                    formData.append("thumbnail", this.selectedImage);
                    formData.append("slug", this.event.slug);
                    formData.append("name", this.event.name);
                    formData.append("parent_id", this.event.parent_id);

                    // Add customer data
                    axios
                        .post("/api/categories", formData)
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
        handleImageChange(e) {
            this.selectedImage = e.target.files[0];
        },
    },
    components: {
        Layout,
        PageHeader,
        Multiselect,
        Slider,
    },
};
</script>

<template>
    <Layout>
        <b-row>
            <b-row class="align-items-center mb-4 g-3">
                <b-col xxl="2" lg="4" sm="6" class="me-auto">
                    <h5 class="mb-0">Category</h5>
                </b-col>
                <b-col lg="auto">
                    <button class="btn btn-primary" @click="showAdd">
                        <i class="bi bi-plus-circle align-baseline me-1"> </i>
                        Add Product
                    </button>
                </b-col>
            </b-row>
            <b-row class="justify-content-center mt-3">
                <b-col xxl="3">
                    <b-card no-body>
                        <b-card-body>
                            <div
                                class="accordion accordion-flush filter-panel"
                                id="accordionExample"
                            >
                                <ul class="list-unstyled mb-0 filter-list p-1">
                                    <li
                                        v-for="category in categories.filter(
                                            (cat) => {
                                                return cat.parent_id == null;
                                            }
                                        )"
                                        :key="category.id"
                                    >
                                        <b-link
                                            href="#"
                                            class="d-flex justify-content-between py-2 align-items-center"
                                        >
                                            <h5 class="fs-sm m-0 p-0">
                                                {{ category.name }}
                                            </h5>
                                        </b-link>

                                        <ul>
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
                                                <b-link
                                                    href="#"
                                                    class="d-flex justify-content-between py-2 align-items-center"
                                                >
                                                    <h5 class="fs-sm m-0 p-0">
                                                        {{ subCategroy.name }}
                                                    </h5>
                                                </b-link>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </b-card-body>
                    </b-card>
                </b-col>

                <b-col xxl="6" v-if="showEdit">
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
                            <label for="email-field" class="form-label"
                                >Thumbnail</label
                            >
                            <input
                                type="file"
                                id="email-field"
                                class="form-control"
                                placeholder="Enter email"
                                @change="handleImageChange"
                            />
                        </div>
                        <div class="mb-3">
                            <label for="slug-field" class="form-label"
                                >Slug</label
                            >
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
                            <label for="slug-field" class="form-label"
                                >Name</label
                            >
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
                                >Parent ID</label
                            >
                            <input
                                type="text"
                                id="parent-id-field"
                                class="form-control"
                                placeholder="Enter Parent ID"
                                v-model="event.parent_id"
                            />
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
                                <b-button
                                    type="submit"
                                    variant="success"
                                    id="add-btn"
                                >
                                    {{ dataEdit ? "Update" : "Add Category" }}
                                </b-button>
                            </div>
                        </div>
                    </b-form>
                </b-col>
            </b-row>
        </b-row>
    </Layout>
</template>

<style scoped></style>
