<script>
import { ref, watch } from "vue";
import useVuelidate from "@vuelidate/core";
import Multiselect from "@vueform/multiselect";
import { toast } from "vue3-toastify";

// Editors
import { reactive } from "vue";
import CKEditor from "@ckeditor/ckeditor5-vue";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

import DropZone from "@/common/dropZone.vue";
import docImg from "../../../../../images/new-document.png";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "product", "setProduct"],
    data() {
        return {
            docImg,
            categories: [],
            event: {
                name: null,
                category_id: null,
                stock: 0,
                price: 0,
                description: "",
                thumbnail: null,
                attributes_values: [],
                is_rent: 1,
                extra_day_price: 0,
                qr_code_url: null,
                packing_name: null,
                width: 0,
                height: 0,
                length: 0,
                weight: 0,
                youtube_url: "",
                short_name: "",
                min_order_count: 0,
                max_order_count: 0,
                sort: 0,
            },
            submitted: false,
            dataEdit: false,
            products: [],

            editor: ClassicEditor,
        };
    },
    async mounted() {
        this.getCategories();
        this.getProducts();
        if (this.product) {
            this.dataEdit = true;
            this.event = this.product;

            if (
                this.event.packing_name == null ||
                this.event.packing_name == "null"
            ) {
                this.event.packing_name = this.event.name;
            }
        }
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

        watch((currentValue) => {
            return currentValue;
        });

        return {
            dropzoneFile,
            drop,
            selectedFile,
            v$: useVuelidate(),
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
    },
    watch: {},
    methods: {
        deleteRecord(ele) {
            this.dropzoneFile = "";
            this.imageSrc = "";
        },
        async getCategories() {
            await api
                .get("/categories")
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        async getProduct(product_id) {
            await api
                .get("/products/" + product_id)
                .then(({ data }) => {
                    this.event = data;
                    this.setProduct(data);
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getProducts() {
            await api
                .get("/products")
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
                    this.event.stock &&
                    this.event.price
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    if (this.event.category_id)
                        formData.append("category_id", this.event?.category_id);
                    formData.append("stock", this.event.stock);
                    formData.append("price", this.event.price);
                    if (this.event.qr_code_url) {
                        formData.append("qr_code_url", this.event.qr_code_url);
                    }
                    formData.append("description", this.event.description);
                    formData.append("is_rent", this.event.is_rent);
                    formData.append(
                        "extra_day_price",
                        this.event.extra_day_price
                    );
                    formData.append("packing_name", this.event.packing_name);
                    formData.append("_method", "PUT");
                    formData.append("sort", this.event.sort);

                    if (this.dropzoneFile) {
                        formData.append("thumbnail", this.dropzoneFile);
                    }
                    if (this.event.height) {
                        formData.append("height", this.event.height);
                    }
                    if (this.event.width) {
                        formData.append("width", this.event.width);
                    }
                    if (this.event.length) {
                        formData.append("length", this.event.length);
                    }
                    if (this.event.weight) {
                        formData.append("weight", this.event.weight);
                    }

                    formData.append("youtube_url", this.event.youtube_url);
                    formData.append("short_name", this.event.short_name);
                    formData.append(
                        "min_order_count",
                        this.event.min_order_count
                    );
                    formData.append(
                        "max_order_count",
                        this.event.max_order_count
                    );

                    // Add customer data
                    api.post("/products/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Updated product successfully.", {
                                autoClose: 3000,
                            });
                            this.setProduct(data);
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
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
                    this.event.stock &&
                    this.event.price &&
                    this.dropzoneFile
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    if (this.event.category_id) {
                        formData.append("category_id", this.event?.category_id);
                    }
                    formData.append("stock", this.event.stock);
                    formData.append("price", this.event.price);
                    formData.append("thumbnail", this.dropzoneFile);
                    formData.append("description", this.event.description);
                    if (this.event.qr_code_url) {
                        formData.append("qr_code_url", this.event.qr_code_url);
                    }
                    formData.append("packing_name", this.event.packing_name);
                    formData.append("is_rent", this.event.is_rent);
                    formData.append(
                        "extra_day_price",
                        this.event.extra_day_price
                    );
                    if (this.event.height) {
                        formData.append("height", this.event.height);
                    }
                    if (this.event.width) {
                        formData.append("width", this.event.width);
                    }
                    if (this.event.length) {
                        formData.append("length", this.event.length);
                    }
                    if (this.event.weight) {
                        formData.append("weight", this.event.weight);
                    }

                    formData.append("youtube_url", this.event.youtube_url);
                    formData.append("short_name", this.event.short_name);
                    formData.append(
                        "min_order_count",
                        this.event.min_order_count
                    );
                    formData.append(
                        "max_order_count",
                        this.event.max_order_count
                    );
                    formData.append("sort", this.event.sort);

                    // Add customer data
                    api.post("/products", formData)
                        .then(async ({ data }) => {
                            toast.success("Created product successfully.", {
                                autoClose: 3000,
                            });
                            this.setProduct(data);
                            setTimeout(() => {
                                this.switchTab("attributes");
                            }, 500);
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
                        })
                        .finally(() => {
                            //
                        });
                }
            }
        },
    },
    components: {
        DropZone,
        Multiselect,
        ckeditor: CKEditor.component,
    },
};
</script>

<template>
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
                                >
                                    Product Information
                                </b-card-title>
                                <p class="text-muted">
                                    Product Information refers to any
                                    information held by an organisation about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3">
                                    <b-col lg="6">
                                        <div>
                                            <label
                                                for="productName"
                                                class="form-label"
                                            >
                                                Product Name
                                                <span class="text-danger">
                                                    *
                                                </span>
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="productName"
                                                placeholder="Enter product name"
                                                v-model="event.name"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.name,
                                                }"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="6">
                                        <div>
                                            <label
                                                for="productShortName"
                                                class="form-label"
                                            >
                                                Short Name
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="productShortName"
                                                placeholder="Enter short name"
                                                v-model="event.short_name"
                                            />
                                        </div>
                                    </b-col>
                                </b-row>
                                <div class="mb-3">
                                    <label
                                        for="productPackingName"
                                        class="form-label"
                                    >
                                        Product Packing Name
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="productPackingName"
                                        placeholder="Enter product packing name"
                                        v-model="event.packing_name"
                                    />
                                </div>
                                <div class="mb-3">
                                    <label
                                        for="productCategories"
                                        class="form-label"
                                    >
                                        Categories
                                    </label>

                                    <b-form-select
                                        class="form-select"
                                        aria-label=".form-select-sm example"
                                        v-model="event.category_id"
                                    >
                                        <option></option>
                                        <option
                                            v-for="category of sortedCategories"
                                            :key="category.id"
                                            :value="category.id"
                                        >
                                            {{
                                                category.parent_id &&
                                                " &nbsp;&nbsp; "
                                            }}
                                            {{ category.name }}
                                        </option>
                                    </b-form-select>
                                </div>
                                <b-row>
                                    <b-col lg="6">
                                        <div class="mb-3">
                                            <label
                                                for="productPrice"
                                                class="form-label"
                                                >Price
                                                <span class="text-danger">
                                                    *
                                                </span>
                                            </label>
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
                                    <b-col lg="6">
                                        <div class="mt-4">
                                            <b-form-checkbox
                                                v-model="event.is_rent"
                                                :value="1"
                                                :unchecked-value="0"
                                                :checked="event.is_rent"
                                            >
                                                Is it rent product?
                                            </b-form-checkbox>
                                        </div>
                                        <div class="mt-2" v-if="event.is_rent">
                                            <label
                                                for="bundlePrice"
                                                class="form-label"
                                            >
                                                Extra Day Price
                                            </label>
                                            <div class="input-group">
                                                <b-form-input
                                                    type="text"
                                                    id="bundlePrice"
                                                    placeholder="Enter price"
                                                    v-model="
                                                        event.extra_day_price
                                                    "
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
                                        <div class="mb-3 d-flex">
                                            <div class="w-100">
                                                <label
                                                    for="productStock"
                                                    class="form-label"
                                                >
                                                    QR Code URL
                                                </label>
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="productStock"
                                                    placeholder="Enter stock"
                                                    v-model="event.qr_code_url"
                                                />
                                            </div>
                                            <img
                                                :src="event.qr_code_url"
                                                alt=""
                                                height="74"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="3">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Weight
                                            </label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter weight"
                                                v-model="event.weight"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="3">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Width
                                            </label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter width"
                                                v-model="event.width"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="3">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Height
                                            </label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter height"
                                                v-model="event.height"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="3">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Length
                                            </label>
                                            <input
                                                type="number"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter length"
                                                v-model="event.length"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="12">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Youtube URL
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter youtube url"
                                                v-model="event.youtube_url"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="12">
                                        <div class="mb-3">
                                            <label
                                                for="sort"
                                                class="form-label"
                                            >
                                                Sort
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="sort"
                                                placeholder="Enter sort"
                                                v-model="event.sort"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="6">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Min count for order
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter min count for order"
                                                v-model="event.min_order_count"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="6">
                                        <div class="mb-3">
                                            <label
                                                for="productStock"
                                                class="form-label"
                                            >
                                                Max count for order
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="productStock"
                                                placeholder="Enter max count for order"
                                                v-model="event.max_order_count"
                                            />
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
                                >
                                    Description
                                </b-card-title>
                                <p class="text-muted">
                                    Product Information refers to any
                                    information held by an organization about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <div>
                                    <label class="form-label">
                                        Product Description
                                    </label>
                                    <div class="ckeditor-classic">
                                        <ckeditor
                                            v-model="event.description"
                                            :editor="editor"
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
                                    information held by an organization about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <div class="mb-4">
                                    <label class="form-label">
                                        Product Thumbnail
                                        <span class="text-danger">*</span>
                                    </label>
                                    <b-row
                                        class="d-flex justify-content-between align-items-center"
                                    >
                                        <b-col
                                            :xl="4"
                                            v-if="
                                                imageSrc || this.event.thumbnail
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
                                                imageSrc || this.event.thumbnail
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
                                                            this.event.thumbnail
                                                        ),
                                                }"
                                            >
                                                <DropZone
                                                    @drop.prevent="drop"
                                                    @change="selectedFile"
                                                    files="product image"
                                                    cloudIcon="remix"
                                                />
                                            </div>
                                        </b-col>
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
                                                                :src="docImg"
                                                                alt="Dropzone-Image"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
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
                                                        >
                                                            Delete
                                                        </b-button>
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
            <b-button type="submit" variant="primary">
                {{ this.dataEdit ? "Update" : "Submit" }}
            </b-button>
        </div>
    </b-form>
</template>
