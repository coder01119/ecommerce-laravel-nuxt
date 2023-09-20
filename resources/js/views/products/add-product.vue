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
            product_id: null,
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
            products: [],
        };
    },
    async mounted() {
        this.getCategories();
        this.getProducts();
        this.product_id = this.$route.params.product_id;
    },
    setup() {
        const imageSrc = ref("");
        // product dropzone
        let dropzoneFile = ref("");
        const drop = (e) => {
            dropzoneFile.value = e.dataTransfer.files[0];
        };
        const selectedFile = () => {
            const file = document.querySelector(".dropzoneFile").files[0];
            dropzoneFile.value = file;

            const reader = new FileReader();

            reader.onload = () => {
                imageSrc.value = reader.result;
            };
            if (file) {
                reader.readAsDataURL(file);
            }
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
            imageSrc,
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
        parentProducts() {
            const topProducts = this.products.filter((product) => {
                return product.parent_id == null;
            });

            console.log("topProducts", topProducts);

            return topProducts;
        },
    },
    watch: {
        product_id() {
            if (this.product_id) {
                console.log("Get product");
                this.dataEdit = true;
                this.getProduct(this.product_id);
            }
        },
    },
    methods: {
        deleteRecord(ele) {
            // ele.target.parentElement.parentElement.parentElement.remove();
            this.dropzoneFile = "";
            this.imageSrc = "";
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

        async getProduct(product_id) {
            await axios
                .get("/api/products/" + product_id)
                .then(({ data }) => {
                    this.event = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getProducts() {
            await axios
                .get("/api/products")
                .then(({ data }) => {
                    this.products = data;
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
                    this.event.name &&
                    this.event.category_id &&
                    this.event.stock &&
                    this.event.price &&
                    this.event.description
                ) {
                    const formData = new FormData();

                    console.log("this.event.name", this.event.name);

                    formData.append("name", this.event.name);
                    formData.append("category_id", this.event.category_id);
                    formData.append("stock", this.event.stock);
                    formData.append("price", this.event.price);
                    formData.append("description", this.event.description);
                    formData.append("_method", "PUT");

                    if (this.dropzoneFile) {
                        formData.append("thumbnail", this.dropzoneFile);
                    }

                    // Add customer data
                    axios
                        .put("/api/products/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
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
                    formData.append("thumbnail", this.dropzoneFile);
                    formData.append("description", this.event.description);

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
                            }, [1000]);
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
        <PageHeader
            :title="this.product_id ? 'Edit Product' : 'Add Product'"
            :items="[
                {
                    text: this.product_id ? 'Edit Product' : 'Add Product',
                    active: true,
                },
            ]"
        />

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
                                            for="productCategories"
                                            class="form-label"
                                        >
                                            Parent Product
                                            <span class="text-danger"> * </span>
                                        </label>

                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="event.parent_id"
                                        >
                                            <option></option>
                                            <option
                                                v-for="product of parentProducts"
                                                :key="product.id"
                                                :value="product.id"
                                            >
                                                {{ product.name }}
                                            </option>
                                        </b-form-select>
                                    </div>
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
                                        <textarea
                                            class="form-control"
                                            id="description"
                                            placeholder="Enter description"
                                            rows="6"
                                            v-model="event.description"
                                            :class="{
                                                'is-invalid ':
                                                    submitted &&
                                                    !event.description,
                                            }"
                                        ></textarea>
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
                                        <b-row
                                            class="d-flex justify-content-between align-items-center"
                                        >
                                            <b-col
                                                :xl="4"
                                                v-if="
                                                    imageSrc ||
                                                    this.event.thumbnail
                                                "
                                            >
                                                <img
                                                    :src="
                                                        imageSrc ||
                                                        this.event.thumbnail
                                                    "
                                                    alt=""
                                                    class="w-100"
                                                />
                                            </b-col>
                                            <b-col
                                                :xl="
                                                    imageSrc ||
                                                    this.event.thumbnail
                                                        ? 8
                                                        : 12
                                                "
                                            >
                                                <div
                                                    class=""
                                                    :class="{
                                                        'is-invalid form-control p-0':
                                                            submitted &&
                                                            !(
                                                                imageSrc ||
                                                                this.event
                                                                    .thumbnail
                                                            ),
                                                    }"
                                                >
                                                    <DropZone
                                                        @drop.prevent="drop"
                                                        @change="selectedFile"
                                                        files="product images"
                                                        cloudIcon="remix"
                                                    /></div
                                            ></b-col>
                                        </b-row>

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
