<script>
import { ref, watch } from "vue";
import useVuelidate from "@vuelidate/core";
import { toast } from "vue3-toastify";

// Editors
import { reactive } from "vue";

import DropZone from "@/common/dropZone.vue";
import docImg from "../../../../../images/new-document.png";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "bundle", "setBundle"],
    data() {
        return {
            docImg,
            categories: [],
            event: {
                name: null,
                full_name: null,
                price: 0,
                is_rent: 1,
                extra_day_price: 0,
                thumbnail: null,
                category_id: null,
            },
            submitted: false,
            dataEdit: false,
            bundles: [],
        };
    },
    async mounted() {
        this.getCategories();

        if (this.bundle) {
            this.dataEdit = true;
            this.event = this.bundle;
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
        async getBundle(bundle_id) {
            await api
                .get("/bundles/" + bundle_id)
                .then(({ data }) => {
                    this.event = data;
                    this.setBundle(data);
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getBundles() {
            await api
                .get("/bundles")
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.full_name &&
                    this.event.price
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    formData.append("full_name", this.event.full_name);
                    formData.append("price", this.event.price);
                    formData.append("is_rent", this.event.is_rent);
                    formData.append(
                        "extra_day_price",
                        this.event.extra_day_price
                    );

                    if (this.event.category_id)
                        formData.append("category_id", this.event?.category_id);

                    formData.append("_method", "PUT");

                    if (this.dropzoneFile) {
                        formData.append("thumbnail", this.dropzoneFile);
                    }

                    // Add customer data
                    api.post("/bundles/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Updated bundle successfully.");
                            this.setBundle(data);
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
                    this.event.full_name &&
                    this.event.price &&
                    this.dropzoneFile
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    formData.append("full_name", this.event.full_name);
                    formData.append("price", this.event.price);
                    formData.append("is_rent", this.event.is_rent);
                    formData.append(
                        "extra_day_price",
                        this.event.extra_day_price
                    );

                    if (this.event.category_id)
                        formData.append("category_id", this.event?.category_id);

                    formData.append("thumbnail", this.dropzoneFile);

                    // Add customer data
                    api.post("/bundles", formData)
                        .then(async ({ data }) => {
                            toast.success("Added bundle successfully.");
                            this.setBundle(data);
                            setTimeout(() => {
                                this.switchTab("products");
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
                                    Bundle Information
                                </b-card-title>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3">
                                    <b-col lg="6">
                                        <div>
                                            <label
                                                for="bundleName"
                                                class="form-label"
                                            >
                                                Bundle Name
                                                <span class="text-danger">
                                                    *
                                                </span>
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="bundleName"
                                                placeholder="Enter bundle name"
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
                                                for="bundleName"
                                                class="form-label"
                                            >
                                                Bundle Full Name
                                                <span class="text-danger">
                                                    *
                                                </span>
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="bundleName"
                                                placeholder="Enter bundle full name"
                                                v-model="event.full_name"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.full_name,
                                                }"
                                            />
                                        </div>
                                    </b-col>
                                    <b-col lg="6">
                                        <div class="mt-3">
                                            <label
                                                for="bundlePrice"
                                                class="form-label"
                                            >
                                                Price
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
                                                    id="bundlePrice"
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
                                                Is it rent bundle?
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
                                        <div class="mt-3">
                                            <label
                                                for="category"
                                                class="form-label"
                                            >
                                                Category
                                            </label>
                                            <b-form-select
                                                class="form-select"
                                                id="category"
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
                                    Thumbnail
                                </b-card-title>
                            </b-col>
                            <b-col xxl="8">
                                <div class="mb-4">
                                    <label class="form-label">
                                        Bundle Thumbnail
                                        <span class="text-danger">*</span>
                                    </label>
                                    <b-row
                                        class="d-flex justify-content-between align-items-center"
                                    >
                                        <b-col
                                            :sm="4"
                                            v-if="imageSrc || event.thumbnail"
                                        >
                                            <img
                                                :src="
                                                    imageSrc || event.thumbnail
                                                "
                                                alt=""
                                                class="w-100"
                                            />
                                        </b-col>
                                        <b-col
                                            :sm="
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
