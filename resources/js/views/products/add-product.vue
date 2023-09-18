<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { ref, watch } from "vue";
import useVuelidate from "@vuelidate/core";
import Multiselect from "@vueform/multiselect";

// Editors
import { reactive } from "vue";
import CKEditor from "@ckeditor/ckeditor5-vue";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

import DropZone from "@/common/dropZone.vue";
import docImg from "../../../images/new-document.png";
import axios from "axios";

import { toast } from "vue3-toastify";

export default {
    data() {
        return {
            title: "Add Product",
            items: [
                {
                    text: "Add Product",
                    active: true,
                },
            ],
            docImg,
            categories: [],
            editor: ClassicEditor,
            content: "<h1>Some initial content</h1>",
            event: {
                name: null,
                category_id: null,
                stock: null,
                price: null,
                description: null,
                thumbnail: null,
                parent_id: null,
            },
            submitted: false,
            dataEdit: false,
        };
    },
    async mounted() {
        this.getCategories();
    },
    setup() {
        // product dropzone
        let dropzoneFile = ref("");
        const drop = (e) => {
            dropzoneFile.value = e.dataTransfer.files[0];
        };
        const selectedFile = () => {
            dropzoneFile.value =
                document.querySelector(".dropzoneFile").files[0];
        };

        const state = reactive({
            content:
                "<h3><span class='ql-size-large;'>Hello World!</span></h3><p><br></p><h3>This is an simple editable area.</h3><p><br></p><ul><li>Select a text to reveal the toolbar.</li><li>Edit rich document on-the-fly, so elastic!</li></ul><p><br></p><p>End of simple area</p>",
            _content: "",
            disabled: false,
        });

        watch((currentValue) => {
            return currentValue;
        });

        return {
            dropzoneFile,
            drop,
            selectedFile,
            v$: useVuelidate(),
            state,
        };
    },
    computed: {
        sortedCategories() {
            const sorted = [];
            // First, get all the top-level categories (parent_id is null)
            const topLevelCategories = this.categories.filter(
                (category) => category.parent_id === null
            );
            // Loop through each top-level category
            topLevelCategories.forEach((topLevelCategory) => {
                // Add the top-level category to the sorted array
                sorted.push(topLevelCategory);
                // Find all the sub-categories of the current top-level category
                const subCategories = this.categories.filter(
                    (category) => category.parent_id === topLevelCategory.id
                );
                // Sort the sub-categories by name
                subCategories.sort((a, b) => a.name.localeCompare(b.name));
                // Add the sub-categories to the sorted array
                sorted.push(...subCategories);
            });
            return sorted;
        },
    },
    methods: {
        deleteRecord(ele) {
            // ele.target.parentElement.parentElement.parentElement.remove();
            this.dropzoneFile = "";
        },
        async getCategories() {
            await axios
                .get("/api/categories")
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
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
                    this.event.name &&
                    this.event.category_id &&
                    this.event.stock &&
                    this.event.price &&
                    this.event.description &&
                    this.dropzoneFile
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    formData.append("category_id", this.event.category_id);
                    formData.append("stock", this.event.stock);
                    formData.append("price", this.event.price);
                    formData.append("dropzoneFile", this.dropzoneFile);
                    if (this.event.parent_id) {
                        formData.append("parent_id", this.event.parent_id);
                    }

                    // Add customer data
                    axios
                        .post("/api/products", formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
                            setTimeout(() => {
                                this.$router.push({ name: "Products" });
                            }, [500]);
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
    },
    components: {
        Layout,
        PageHeader,
        DropZone,
        ckeditor: CKEditor.component,
        Multiselect,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <b-row>
                <b-col lg="12">
                    <b-card no-body>
                        <b-card-body>
                            <b-row>
                                <b-col xxl="4">
                                    <b-card-title
                                        title-tag
                                        class="b-card-title mb-3"
                                        >Product Information</b-card-title
                                    >
                                    <p class="text-muted">
                                        Product Information refers to any
                                        information held by an organisation
                                        about the products it produces, buys,
                                        sells or distributes.
                                    </p>
                                </b-col>
                                <b-col xxl="8">
                                    <div class="mb-3">
                                        <label
                                            for="productName"
                                            class="form-label"
                                            >Product Name
                                            <span class="text-danger"> * </span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="productName"
                                            placeholder="Enter product name"
                                            v-model="event.name"
                                            :class="{
                                                'is-invalid':
                                                    submitted && !event.name,
                                            }"
                                        />
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                            >Categories
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >

                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="event.category_id"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !event.category_id,
                                            }"
                                        >
                                            <option
                                                v-for="category of sortedCategories"
                                                :key="category.id"
                                                :value="category.id"
                                                :disabled="
                                                    category.parent_id == null
                                                "
                                            >
                                                {{
                                                    category.parent_id !=
                                                        null && " &nbsp;&nbsp; "
                                                }}
                                                {{ category.name }}
                                            </option>
                                        </b-form-select>
                                    </div>
                                    <b-row>
                                        <b-col lg="6">
                                            <div class="mb-3">
                                                <label
                                                    for="productStock"
                                                    class="form-label"
                                                >
                                                    Stock
                                                    <span class="text-danger">
                                                        *
                                                    </span>
                                                </label>
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    id="productStock"
                                                    placeholder="Enter stock"
                                                    v-model="event.stock"
                                                    :class="{
                                                        'is-invalid':
                                                            submitted &&
                                                            !event.stock,
                                                    }"
                                                />
                                            </div>
                                        </b-col>
                                        <b-col lg="6">
                                            <div class="mb-3">
                                                <label
                                                    for="productPrice"
                                                    class="form-label"
                                                    >Price
                                                    <span class="text-danger"
                                                        >*</span
                                                    ></label
                                                >
                                                <div
                                                    class="input-group"
                                                    :class="{
                                                        'is-invalid form-control p-0':
                                                            submitted &&
                                                            !event.price,
                                                    }"
                                                >
                                                    <b-form-input
                                                        type="text"
                                                        id="productPrice"
                                                        placeholder="Enter price"
                                                        v-model="event.price"
                                                    ></b-form-input>
                                                    <span
                                                        class="input-group-text"
                                                        id="basic-addon2"
                                                    >
                                                        €
                                                    </span>
                                                </div>
                                            </div>
                                        </b-col>
                                    </b-row>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>

            <b-row>
                <b-col lg="12">
                    <b-card no-body>
                        <b-card-body>
                            <b-row>
                                <b-col xxl="4">
                                    <b-card-title
                                        title-tag
                                        class="b-card-title mb-3"
                                        >Description</b-card-title
                                    >
                                    <p class="text-muted">
                                        Product Information refers to any
                                        information held by an organization
                                        about the products it produces, buys,
                                        sells or distributes.
                                    </p>
                                </b-col>
                                <b-col xxl="8">
                                    <div>
                                        <label class="form-label"
                                            >Product Description
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div
                                            class="ckeditor-classic"
                                            :class="{
                                                'is-invalid form-control p-0':
                                                    submitted &&
                                                    !event.description,
                                            }"
                                        >
                                            <ckeditor
                                                :editor="editor"
                                                v-model="event.description"
                                            ></ckeditor>
                                        </div>
                                    </div>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>

            <b-row>
                <b-col lg="12">
                    <b-card no-body>
                        <b-card-body>
                            <b-row>
                                <b-col xxl="4">
                                    <b-card-title
                                        title-tag
                                        class="b-card-title mb-3"
                                        >Thumbnail</b-card-title
                                    >
                                    <p class="text-muted">
                                        Product Information refers to any
                                        information held by an organization
                                        about the products it produces, buys,
                                        sells or distributes.
                                    </p>
                                </b-col>
                                <b-col xxl="8">
                                    <div class="mb-4">
                                        <label class="form-label"
                                            >Product Thumbnail
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >
                                        <div
                                            class=""
                                            :class="{
                                                'is-invalid form-control p-0':
                                                    submitted && !dropzoneFile,
                                            }"
                                        >
                                            <DropZone
                                                @drop.prevent="drop"
                                                @change="selectedFile"
                                                files="product images"
                                                cloudIcon="remix"
                                            />
                                        </div>

                                        <ul
                                            class="list-unstyled mb-0"
                                            id="dropzone-preview"
                                        >
                                            <li
                                                class="mt-2"
                                                id="dropzone-preview-list"
                                            >
                                                <div
                                                    class="border rounded"
                                                    v-if="dropzoneFile"
                                                >
                                                    <div class="d-flex p-2">
                                                        <div
                                                            class="flex-shrink-0 me-3"
                                                        >
                                                            <div
                                                                class="avatar-sm bg-light rounded"
                                                            >
                                                                <img
                                                                    class="img-fluid rounded d-block"
                                                                    :src="
                                                                        docImg
                                                                    "
                                                                    alt="Dropzone-Image"
                                                                />
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="flex-grow-1"
                                                        >
                                                            <div class="pt-1">
                                                                <h5
                                                                    class="fs-md mb-1"
                                                                >
                                                                    &nbsp;
                                                                    {{
                                                                        dropzoneFile.name
                                                                    }}
                                                                </h5>
                                                                <p
                                                                    class="fs-sm text-muted mb-0"
                                                                >
                                                                    <strong>{{
                                                                        dropzoneFile.size /
                                                                        1024
                                                                    }}</strong>
                                                                    KB
                                                                </p>
                                                                <strong
                                                                    class="error text-danger"
                                                                ></strong>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="flex-shrink-0 ms-3"
                                                        >
                                                            <b-button
                                                                variant="danger"
                                                                class="sm"
                                                                @click="
                                                                    deleteRecord
                                                                "
                                                                >Delete</b-button
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </b-col>
                            </b-row>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>

            <div class="hstack gap-2 justify-content-end mb-3">
                <router-link to="/products">
                    <b-button variant="danger">
                        <i class="ph-x align-middle"></i>
                        Cancel
                    </b-button>
                </router-link>
                <b-button type="submit" variant="primary">Submit</b-button>
            </div>
        </b-form>
    </Layout>
</template>
