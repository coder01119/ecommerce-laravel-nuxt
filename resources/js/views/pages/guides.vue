<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import api from "../../utils/api";
import { toast } from "vue3-toastify";

import * as pdfjsLib from "pdfjs-dist";
import pdfJSWorkerURL from "pdfjs-dist/build/pdf.worker?url";
import Swal from "sweetalert2";

window.pdfJSWorkerURL = pdfJSWorkerURL;
pdfjsLib.GlobalWorkerOptions.workerSrc = pdfJSWorkerURL;

export default {
    data: {
        title: "Guides",
        isLoading: false,
        items: [
            {
                text: "Products",
                href: "/",
            },
            {
                text: "Guides",
                active: true,
            },
        ],
        event: {
            file: null,
            filename: "",
        },
        guides: [],
        uploadingModal: false,
        isLoading: false,
    },
    async mounted() {
        await this.getGuides();
    },
    watch: {
        guides() {
            this.guides.forEach((element, index) => {
                const pdfDoc = pdfjsLib.getDocument({
                    data: atob(element.file),
                });
                pdfDoc.promise.then((pdfDoc) => {
                    pdfDoc.getPage(1).then((page) => {
                        const viewport = page.getViewport({ scale: 0.5 });
                        const canvas = this.$refs[`pdfCanvas-${index}`];

                        const context = canvas[0].getContext("2d");

                        canvas.width = viewport.width;
                        canvas.height = viewport.height;

                        page.render({ canvasContext: context, viewport });
                    });
                });
            });
        },
    },
    methods: {
        getGuides() {
            api.get(`/guides`)
                .then(({ data }) => {
                    this.guides = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },

        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.event.file) {
                this.isLoading = true;

                const formData = new FormData();

                formData.append("file", this.event.file);
                formData.append("filename", this.event.filename);

                api.post(`/guides`, formData, {
                    headers: {
                        // Accept: "application/json",
                        "Content-Type": "multipart/form-data",
                    },
                })
                    .then(({ data }) => {
                        this.guides = data;

                        toast.success("Guide is added");
                        this.uploadingModal = false;
                    })
                    .catch(({ response: { data, status } }) => {})
                    .finally(() => {
                        this.isLoading = false;
                    });
            }
        },

        handleImageChange(e) {
            this.event.file = e.target.files[0];
        },

        deleteGuide(path) {
            if (path) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#34c38f",
                    cancelButtonColor: "#f46a6a",
                    confirmButton: "me-2",
                    confirmButtonText: "Yes, delete it!",
                }).then((result) => {
                    if (result.value) {
                        this.isLoading = true;
                        // Add customer data
                        api.post(`/guides/`, {
                            filepath: path,
                            _method: "DELETE",
                        })
                            .then(async ({ data }) => {
                                toast.success("Guide deleted successfully!");
                                this.guides = data;
                            })
                            .catch(({ response: { data } }) => {
                                console.log("Error", data);
                                toast.error(data.message);
                            })
                            .finally(() => {
                                this.isLoading = false;
                            });
                    }
                });
            }
        },

        copyToClipboard(url) {
            navigator.clipboard.writeText(url);

            toast.success("Copied to clipboard");
        },
    },
    components: {
        Layout,
        PageHeader,
        LoadingIndicator,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="align-items-center mb-4 g-3">
            <b-col xxl="2" lg="4" sm="6" class="me-auto">
                <h5 class="mb-0">
                    Guides
                    <span
                        class="badge bg-secondary-subtle text-secondary align-middle ms-1"
                        >{{ guides.length }}</span
                    >
                </h5>
            </b-col>
            <b-col lg="auto">
                <b-button variant="primary" @click="uploadingModal = true"
                    ><i class="bi bi-plus-circle align-baseline me-1"></i>
                    Upload Guide
                </b-button>
            </b-col>
        </b-row>

        <b-row>
            <b-col
                xxl="3"
                lg="4"
                md="6"
                v-for="(data, index) of guides"
                :key="index"
                class="mb-2"
            >
                <b-card
                    no-body
                    class="ribbon-box ribbon-fill h-100 d-flex justify-content-between flex-column"
                    :style="{
                        borderColor: '#00ffff80',
                        borderWidth: '1px',
                    }"
                >
                    <b-card-body
                        class="d-flex justify-content-center align-items-center"
                        style="height: inherit"
                    >
                        <canvas
                            :ref="`pdfCanvas-${index}`"
                            style="max-width: 100%"
                        ></canvas>
                        <b-button
                            type="button"
                            size="sm"
                            variant="subtle-danger"
                            class="btn-icon position-absolute top-0 end-0 m-3"
                            @click="deleteGuide(data.path)"
                        >
                            <i class="ph-trash"></i>
                        </b-button>
                    </b-card-body>
                    <div class="p-3 d-flex justify-content-between">
                        <h6 class="fs-md text-truncate">
                            {{ data.name }}
                        </h6>
                        <div class="d-flex gap-2">
                            <a :href="data.url" target="_blank">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                            <buttton
                                @click="copyToClipboard(data.url)"
                                class="pe-auto text-primary"
                                role="button"
                            >
                                <i class="bi bi-clipboard"></i>
                            </buttton>
                        </div>
                    </div>
                </b-card>
            </b-col>
        </b-row>

        <b-modal
            class="fade"
            v-model="uploadingModal"
            hide-footer
            header-class="bg-light p-3"
            title="Upload Guide"
            id="uploadingModal"
            centered
        >
            <b-form
                class="tablelist-form"
                autocomplete="off"
                novalidate
                @submit.prevent="handleSubmit"
            >
                <div class="mb-3">
                    <label for="email-field" class="form-label">File</label>
                    <input
                        type="file"
                        class="form-control"
                        @change="handleImageChange"
                    />
                </div>
                <div class="mb-3">
                    <label for="slug-field" class="form-label">File name</label>
                    <input
                        type="text"
                        id="name-field"
                        class="form-control"
                        placeholder="Leave blank if you wanna use current name"
                        v-model="event.filename"
                    />
                </div>
                <div>
                    <div class="hstack gap-2 justify-content-end">
                        <b-button
                            type="button"
                            variant="light"
                            @click="uploadingModal = false"
                        >
                            Close
                        </b-button>
                        <b-button type="submit" variant="success" id="add-btn">
                            Upload
                        </b-button>
                    </div>
                </div>
            </b-form>
        </b-modal>

        <LoadingIndicator :isLoading="isLoading" />
    </Layout>
</template>
