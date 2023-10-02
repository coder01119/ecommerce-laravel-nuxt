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
            docImg,
            submitted: false,
            event: {
                id: null,
            },
            removeModal: false,
        };
    },
    async mounted() {},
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
    computed: {},
    watch: {},
    methods: {
        deleteRecord(ele) {
            this.dropzoneFile = "";
            this.imageSrc = "";
        },
        //
        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.dropzoneFile) {
                const formData = new FormData();
                formData.append("image", this.dropzoneFile);

                // Add customer data
                axios
                    .post(`/api/products/${this.product.id}/images`, formData)
                    .then(async ({ data }) => {
                        toast.success("Image uploaded successfully.", {
                            autoClose: 3000,
                        });
                        this.setProduct(data);
                        this.deleteRecord();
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
        },
        deleteModalToggle(data) {
            this.removeModal = true;
            this.event.id = data.id;
        },
        deleteData() {
            if (this.event.id) {
                // Add customer data
                axios
                    .delete(
                        `/api/products/${this.product.id}/images/${this.event.id}`
                    )
                    .then(async ({ data }) => {
                        toast.success("Deleted Successfully.");

                        var tempProduct = this.product;
                        console.log("tempProduct", tempProduct);
                        tempProduct.images = tempProduct.images.filter(
                            (item) => {
                                return item.id != this.event.id;
                            }
                        );
                        this.setProduct(tempProduct);
                        this.removeModal = false;
                    })
                    .catch((error) => {
                        console.log("Error", error);
                        // toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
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
                                    >Images</b-card-title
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
                                        >Product Images
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <b-row
                                        class="d-flex justify-content-between align-items-center"
                                    >
                                        <b-col :xl="4" v-if="imageSrc">
                                            <img
                                                :src="imageSrc"
                                                alt=""
                                                class="w-100"
                                            />
                                        </b-col>
                                        <b-col :xl="imageSrc ? 8 : 12">
                                            <div
                                                class=""
                                                :class="{
                                                    'is-invalid form-control p-0':
                                                        submitted && !imageSrc,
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
                                        class="hstack gap-2 justify-content-end mt-3"
                                    >
                                        <b-button
                                            type="submit"
                                            variant="primary"
                                        >
                                            Upload
                                        </b-button>
                                    </div>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </b-form>
    <b-row>
        <b-col lg="3" v-for="image of product.images">
            <b-card no-body>
                <b-card-body>
                    <div>
                        <b-button
                            type="button"
                            size="sm"
                            variant="subtle-danger"
                            class="btn-icon position-absolute top-0 end-0 m-3"
                            @click="deleteModalToggle(image)"
                        >
                            <i class="ph-trash"></i>
                        </b-button>
                        <img :src="image.path" alt="" class="w-100" />
                    </div>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>

    <b-modal
        v-model="removeModal"
        hide-footer
        centered
        class="zoomIn"
        body-class="p-md-5"
    >
        <div class="text-center">
            <div class="text-danger">
                <i class="bi bi-trash display-5"></i>
            </div>
            <div class="mt-4">
                <h4>Are you sure ?</h4>
                <p class="text-muted mx-4 mb-0">
                    Are you sure you want to remove this record ?
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
            <b-button
                type="button"
                variant="light"
                class="w-sm"
                @click="removeModal = false"
            >
                Close
            </b-button>
            <b-button
                type="button"
                variant="danger"
                class="w-sm"
                id="remove-cartproduct"
                @click="deleteData"
                >Yes, Delete It!</b-button
            >
        </div>
    </b-modal>
</template>
