<script>
import { ref, watch } from "vue";
import useVuelidate from "@vuelidate/core";
import Multiselect from "@vueform/multiselect";
import axios from "axios";
import { toast } from "vue3-toastify";

import DropZone from "@/common/dropZone.vue";
import docImg from "../../../../../images/new-document.png";

export default {
    props: ["switchTab", "product", "setProduct"],
    data() {
        return {
            product_id: null,
            docImg,
            categories: [],
            event: {
                name: null,
                category_id: null,
                stock: null,
                price: null,
                description: null,
                thumbnail: null,
                parent_id: null,
                attributes_values: [],
            },
            submitted: false,
            dataEdit: false,
            products: [],
        };
    },
    async mounted() {
        this.getCategories();
        this.getProducts();
        if (this.product) {
            this.dataEdit = true;
            this.event = this.product;
        }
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
        parentProducts() {
            const topProducts = this.products.filter((product) => {
                return product.parent_id == null;
            });

            return topProducts;
        },
    },
    watch: {
        product_id() {
            if (this.product_id) {
                this.dataEdit = true;
                this.getProduct(this.product_id);
            }
        },
    },
    methods: {
        deleteRecord(ele) {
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
                    this.setProduct(data);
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
                        .post("/api/products/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Updated product successfully.", {
                                autoClose: 3000,
                            });
                            this.setProduct(data);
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
                            toast.success("Created product successfully.", {
                                autoClose: 3000,
                            });
                            this.setProduct(data);
                            setTimeout(() => {
                                this.switchTab("attributes");
                            }, 500);
                        })
                        .catch((error) => {
                            console.log("Error", error);
                            // for (let key in data) {
                            //     let values = data[key];

                            //     for (let i = 0; i < values.length; i++) {
                            //         toast.error(`${values[i]}`);
                            //     }
                            // }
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
                                    <div
                                        class="hstack gap-2 justify-content-end mb-3"
                                    >
                                        <b-button
                                            type="submit"
                                            variant="primary"
                                            >Upload</b-button
                                        >
                                    </div>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </b-form>
</template>
