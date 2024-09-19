<script>
import { ref, watch } from "vue";
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import useVuelidate from "@vuelidate/core";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Bundles",
            items: [
                {
                    text: "Bundles",
                    href: "/",
                },
            ],
            page: 1,
            perPage: 12,
            pages: [],
            bundles: [],
            searchQuery: null,
            event: {
                id: null,
                name: "",
                price: "",
                thumbnail: "",
            },
            dataEdit: false,
            bundleModal: false,
            submitted: false,
            step: 1,
        };
    },
    async mounted() {
        this.getBundles();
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
        filteredBundles() {
            var tempBundles = this.bundles;

            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                tempBundles = tempBundles.filter((data) => {
                    return data.name.toLowerCase().includes(search);
                });
            }

            return tempBundles;
        },
        resultQuery() {
            return this.paginate(this.filteredBundles);
        },
    },
    watch: {
        bundles() {
            this.setPages();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getBundles() {
            api.get(`/bundles`)
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        setPages() {
            this.page = 1;
            let numberOfPages = Math.ceil(
                this.filteredBundles.length / this.perPage
            );
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(bundles) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return bundles.slice(from, to);
        },
        deleteData() {
            if (this.event.id) {
            }
        },
        deleteBundle(dBundle) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#34c38f",
                cancelButtonColor: "#f46a6a",
                confirmButton: "me-2",
                confirmButtonText: "Yes, detach it!",
            }).then((result) => {
                if (result.value) {
                    // Add customer data
                    api.delete(`/bundles/${dBundle.id}`)
                        .then(({ data }) => {
                            toast.success("Bundle deleted successfully!");
                            this.getBundles();
                        })
                        .catch((error) => {
                            console.error(error);
                        });
                }
            });
        },
    },
    components: {
        Layout,
        PageHeader,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-row class="align-items-center mb-4 g-3">
                <b-col xxl="2" lg="4" sm="6" class="me-auto">
                    <h5 class="mb-0">
                        Bundles
                        <span
                            class="badge bg-secondary-subtle text-secondary align-middle ms-1"
                        >
                            {{ bundles.length }}
                        </span>
                    </h5>
                </b-col>
                <b-col lg="auto">
                    <router-link to="/bundle/add" class="btn btn-primary"
                        ><i class="bi bi-plus-circle align-baseline me-1"></i>
                        Add Bundle
                    </router-link>
                </b-col>
            </b-row>

            <b-row id="product-grid">
                <b-col
                    xxl="3"
                    lg="4"
                    md="6"
                    v-for="(data, index) of resultQuery"
                    :key="index"
                    class="mb-2"
                >
                    <b-card
                        no-body
                        class="ribbon-box ribbon-fill h-100 d-flex justify-content-between flex-column"
                        :style="{
                            borderColor: data?.parent_id
                                ? '#ff000040'
                                : '#00ffff80',
                            borderWidth: '1px',
                        }"
                    >
                        <b-card-body style="height: inherit">
                            <b-button
                                type="button"
                                size="sm"
                                variant="subtle-danger"
                                class="btn-icon position-absolute top-0 end-0 m-3"
                                @click="deleteBundle(data)"
                            >
                                <i class="ph-trash"></i>
                            </b-button>
                            <div
                                class="d-flex justify-content-center align-items-center"
                                style="height: 200px"
                            >
                                <img
                                    :src="data.thumbnail"
                                    :alt="data.name"
                                    style="height: 100%"
                                />
                            </div>
                            <div
                                class="d-flex justify-content-between align-items-center pt-3"
                            >
                                <div>
                                    <h5 class="fs-lg m-0">
                                        {{ data.full_name }}
                                    </h5>
                                    <p class="text-muted">
                                        {{ data.name }}
                                    </p>
                                </div>
                                <h5 class="fs-lg mb-3">
                                    {{ formatPriceToEUR(data.price) }}
                                </h5>
                            </div>
                        </b-card-body>
                        <div
                            class="px-3 d-flex flex-column gap-2 align-items-start h-100"
                        >
                            <div
                                sm="3"
                                v-for="(product, index) in data.products"
                                :key="index"
                                class="d-flex justify-content-start align-items-center gap-3"
                            >
                                <div
                                    class="d-flex justify-content-center align-items-center"
                                >
                                    <img
                                        :src="product.thumbnail"
                                        alt=""
                                        style="width: 50px"
                                    />
                                </div>
                                <p
                                    class="text-muted text-nowrap text-center fw-semibold m-0 p-0"
                                >
                                    {{ product?.pivot?.quantity }}
                                    x
                                    {{ product.name }}
                                </p>
                            </div>
                        </div>
                        <div class="hstack gap-2 p-3">
                            <router-link
                                :to="`/bundle/${data.id}/edit`"
                                class="btn btn-primary w-100"
                            >
                                <i class="ph-pencil me-1 align-middle"></i>
                                Edit
                            </router-link>
                        </div>
                    </b-card>
                </b-col>
            </b-row>

            <b-row
                class="mb-4 align-items-center"
                id="pagination-element"
                v-if="resultQuery.length >= 1"
            >
                <b-col cols="sm">
                    <div class="text-muted">
                        Showing
                        <span class="fw-semibold">{{
                            resultQuery.length
                        }}</span>
                        of
                        <span class="fw-semibold">{{ bundles.length }}</span>
                        Results
                    </div>
                </b-col>

                <b-col sm="auto" class="mt-3 mt-sm-0">
                    <div
                        class="pagination-block pagination pagination-separated justify-content-center justify-content-sm-end mb-sm-0"
                    >
                        <div class="page-item">
                            <b-link
                                href="#"
                                class="page-link"
                                id="page-prev"
                                :disabled="page <= 1"
                                @click="page--"
                            >
                                ←
                            </b-link>
                        </div>
                        <span id="page-num" class="pagination">
                            <div
                                class="page-item"
                                :class="{
                                    active: pageNumber == page,
                                    disabled: pageNumber == '...',
                                }"
                                v-for="(pageNumber, index) in pages"
                                :key="index"
                                @click="page = pageNumber"
                            >
                                <b-link
                                    class="page-link clickPageNumber"
                                    href="#"
                                >
                                    {{ pageNumber }}
                                </b-link>
                            </div>
                        </span>
                        <div class="page-item">
                            <b-link
                                href="#"
                                class="page-link"
                                id="page-next"
                                @click="page++"
                                :disabled="page >= pages.length"
                            >
                                →
                            </b-link>
                        </div>
                    </div>
                </b-col>
            </b-row>
            <!-- end pagination -->

            <b-row v-if="resultQuery.length < 1" id="search-result-elem">
                <b-col lg="12">
                    <div class="text-center py-5">
                        <div class="avatar-lg mx-auto mb-4">
                            <div
                                class="avatar-title bg-light text-primary rounded-circle fs-4xl"
                            >
                                <i class="bi bi-search"></i>
                            </div>
                        </div>

                        <h5>No records found</h5>
                    </div>
                </b-col>
            </b-row>
        </b-row>
    </Layout>
</template>
