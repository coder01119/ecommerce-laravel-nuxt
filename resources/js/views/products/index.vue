<script>
import { toast } from "vue3-toastify";

import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import Multiselect from "@vueform/multiselect";
import Slider from "@vueform/slider";

import "@vueform/slider/themes/default.css";

import axios from "axios";

export default {
    data() {
        return {
            title: "Product",
            items: [
                {
                    text: "Product",
                    href: "/",
                },
                {
                    text: "Products",
                    active: true,
                },
            ],
            // MultiSelect
            filterValue: ["All"],
            filterOptions: [
                { value: "All", label: "All Select" },
                { value: "Best Rated", label: "Best Rated" },
                { value: "Best Selling", label: "Best Selling" },
                { value: "Latest", label: "Latest" },
                { value: "Trending", label: "Trending" },
            ],
            page: 1,
            perPage: 12,
            pages: [],
            products: [],
            removeModal: false,
            searchQuery: null,
            event: {
                id: null,
            },
            minCost: 0,
            maxCost: 1000,
            categories: [],
            // Slider
            value: [0, 800],
            filterCategory: {
                id: null,
            },
        };
    },
    async mounted() {
        this.getProducts();
        this.getCategories();
    },
    computed: {
        filteredProducts() {
            var tempProducts = this.products;
            if (this.filterCategory?.id) {
                const availableCategories = this.categories.filter((cat) => {
                    return this.filterCategory.parent_id
                        ? cat.id == this.filterCategory.id
                        : cat.id == this.filterCategory.id ||
                              cat.parent_id == this.filterCategory.id;
                });

                tempProducts = tempProducts.filter((data) => {
                    return availableCategories.some(
                        (category) => category.id === data.category_id
                    );
                });
            }

            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                tempProducts = tempProducts.filter((data) => {
                    return data.name.toLowerCase().includes(search);
                });
            }

            if (this.minCost || this.maxCost) {
                tempProducts = tempProducts.filter((data) => {
                    return (
                        parseInt(data.price) >= this.value[0] &&
                        parseInt(data.price) <= this.value[1]
                    );
                });
            }

            return tempProducts;
        },
        resultQuery() {
            return this.paginate(this.filteredProducts);
        },
    },
    watch: {
        products() {
            this.setPages();
        },
    },
    created() {
        this.setPages();
    },
    methods: {
        async getCategories() {
            await axios
                .get("/api/categories")
                .then(({ data }) => {
                    this.categories = data;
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
        filterCat(category) {
            this.filterCategory = category;
        },
        resetFilter() {
            this.filterCategory = null;
        },
        setPages() {
            let numberOfPages = Math.ceil(this.products.length / this.perPage);
            this.pages = [];
            for (let index = 1; index <= numberOfPages; index++) {
                this.pages.push(index);
            }
        },
        paginate(products) {
            let page = this.page;
            let perPage = this.perPage;
            let from = page * perPage - perPage;
            let to = page * perPage;
            return products.slice(from, to);
        },
        deleteModalToggle(data) {
            this.removeModal = true;
            this.event.id = data.id;
        },

        deleteData() {
            if (this.event.id) {
                // Add customer data
                axios
                    .delete("/api/products/" + this.event.id)
                    .then(async ({ data }) => {
                        toast.success(data.message);

                        this.products = this.products.filter((item) => {
                            return item.id != this.event.id;
                        });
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
        Layout,
        PageHeader,
        Multiselect,
        Slider,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col xxl="3">
                <b-card no-body>
                    <b-card-header class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <b-card-title title-tag="h5" class="mb-0"
                                >Filters</b-card-title
                            >
                        </div>
                        <div class="flex-shrink-0">
                            <b-link
                                href="#!"
                                class="text-reset text-decoration-underline"
                                @click="resetFilter"
                                >Clear All</b-link
                            >
                        </div>
                    </b-card-header>
                    <b-card-body>
                        <div class="search-box mb-3">
                            <input
                                type="text"
                                class="form-control"
                                v-model="searchQuery"
                                id="searchResultList"
                                autocomplete="off"
                                placeholder="Search products, category etc..."
                            />
                            <i class="ri-search-line search-icon"></i>
                        </div>
                        <div
                            class="accordion accordion-flush filter-panel"
                            id="accordionExample"
                        >
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="categoryAccordion"
                                >
                                    <b-button
                                        variant="none"
                                        class="accordion-button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseCategory"
                                        aria-expanded="true"
                                        aria-controls="collapseCategory"
                                    >
                                        Product Category
                                    </b-button>
                                </h2>
                                <div
                                    id="collapseCategory"
                                    class="accordion-collapse collapse show"
                                    aria-labelledby="categoryAccordion"
                                    data-bs-parent="#categoryFilters"
                                >
                                    <div class="accordion-body">
                                        <ul
                                            class="list-unstyled mb-0 filter-list"
                                        >
                                            <li
                                                v-for="category in categories.filter(
                                                    (cat) => {
                                                        return (
                                                            cat.parent_id ==
                                                            null
                                                        );
                                                    }
                                                )"
                                                :key="category.id"
                                            >
                                                <b-link
                                                    href="#"
                                                    class="d-flex py-1 align-items-center"
                                                    @click="filterCat(category)"
                                                    :class="{
                                                        selected_category:
                                                            filterCategory.id ==
                                                            category.id,
                                                    }"
                                                >
                                                    <div
                                                        class="d-flex align-items-center gap-2"
                                                    >
                                                        <img
                                                            :src="
                                                                category.thumbnail
                                                            "
                                                            alt=""
                                                            class="rounded-circle"
                                                            width="40"
                                                            height="40"
                                                        />
                                                        <h5
                                                            class="fs-sm mb-0 listname"
                                                        >
                                                            {{ category.name }}
                                                        </h5>
                                                    </div>
                                                </b-link>

                                                <ul
                                                    class="list-unstyled mb-0 filter-list"
                                                    style="padding-left: 30px"
                                                >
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
                                                            class="d-flex align-items-center p-2"
                                                            @click="
                                                                filterCat(
                                                                    subCategroy
                                                                )
                                                            "
                                                            :class="{
                                                                selected_category:
                                                                    filterCategory.id ==
                                                                    subCategroy.id,
                                                            }"
                                                        >
                                                            <div
                                                                class="d-flex align-items-center gap-2"
                                                            >
                                                                <img
                                                                    :src="
                                                                        subCategroy.thumbnail
                                                                    "
                                                                    alt=""
                                                                    class="rounded-circle"
                                                                    width="36"
                                                                    height="36"
                                                                />
                                                                <h5
                                                                    class="fs-sm mb-0 listname"
                                                                >
                                                                    {{
                                                                        subCategroy.name
                                                                    }}
                                                                </h5>
                                                            </div>
                                                        </b-link>

                                                        <ul></ul>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="priceAccordion"
                                >
                                    <b-button
                                        variant="none"
                                        class="accordion-button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrice"
                                        aria-expanded="true"
                                        aria-controls="collapsePrice"
                                    >
                                        Price
                                    </b-button>
                                </h2>
                                <div
                                    id="collapsePrice"
                                    class="accordion-collapse collapse show"
                                    aria-labelledby="priceAccordion"
                                    data-bs-parent="#priceFilters"
                                >
                                    <div class="accordion-body">
                                        <Slider
                                            class="form-range"
                                            v-model="value"
                                            :min="0"
                                            :max="1200"
                                            :tooltips="false"
                                        />
                                        <div
                                            class="formCost d-flex gap-2 align-items-center mt-3"
                                        >
                                            <input
                                                class="form-control form-control-sm"
                                                v-model="value[0]"
                                                type="number"
                                                id="minCost"
                                            />
                                            <span class="fw-semibold text-muted"
                                                >to</span
                                            >
                                            <input
                                                class="form-control form-control-sm"
                                                v-model="value[1]"
                                                type="number"
                                                id="maxCost"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="ColorsAccordion"
                                >
                                    <b-button
                                        variant="none"
                                        class="accordion-button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseColors"
                                        aria-expanded="true"
                                        aria-controls="collapseColors"
                                    >
                                        Colors
                                    </b-button>
                                </h2>
                                <div
                                    id="collapseColors"
                                    class="accordion-collapse collapse show"
                                    aria-labelledby="ColorsAccordion"
                                    data-bs-parent="#ColorsFilters"
                                >
                                    <div class="accordion-body">
                                        <div class="hstack gap-2 flex-wrap">
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-primary"
                                                >Blue</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-secondary"
                                                >Dark</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-success"
                                                >Green</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-danger"
                                                >Red</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-dark"
                                                >Black</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-warning"
                                                >Yellow</b-link
                                            >
                                            <b-link
                                                href="#!"
                                                class="btn btn-sm btn-subtle-info"
                                                >Cyan</b-link
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="brandsAccordion"
                                >
                                    <b-button
                                        variant="none"
                                        class="accordion-button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseBrands"
                                        aria-expanded="true"
                                        aria-controls="collapseBrands"
                                    >
                                        Brands
                                        <span
                                            class="badge bg-primary ms-2 fs-xxs"
                                            >3</span
                                        >
                                    </b-button>
                                </h2>
                                <div
                                    id="collapseBrands"
                                    class="accordion-collapse collapse show"
                                    aria-labelledby="brandsAccordion"
                                    data-bs-parent="#brandsFilters"
                                >
                                    <div class="accordion-body">
                                        <div
                                            class="d-flex flex-column gap-2 filter-check"
                                        >
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="Boat"
                                                    id="productBrandAll"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandAll"
                                                    >All Select</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="Boat"
                                                    id="productBrandRadio5"
                                                    checked
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandRadio5"
                                                    >Boat</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="OnePlus"
                                                    id="productBrandRadio4"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandRadio4"
                                                    >OnePlus</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="Realme"
                                                    id="productBrandRadio3"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandRadio3"
                                                    >Realme</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="Sony"
                                                    id="productBrandRadio2"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandRadio2"
                                                    >Sony</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="JBL"
                                                    id="productBrandRadio1"
                                                    checked
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productBrandRadio1"
                                                    >JBL</label
                                                >
                                            </div>

                                            <div>
                                                <b-button
                                                    type="button"
                                                    variant="link"
                                                    class="text-decoration-none text-uppercase fw-medium p-0"
                                                    >1,235 More</b-button
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2
                                    class="accordion-header"
                                    id="discountAccordion"
                                >
                                    <b-button
                                        variant="none"
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapseDiscount"
                                        aria-expanded="false"
                                        aria-controls="collapseDiscount"
                                    >
                                        Discount
                                    </b-button>
                                </h2>
                                <div
                                    id="collapseDiscount"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="discountAccordion"
                                    data-bs-parent="#brandsFilters"
                                >
                                    <div class="accordion-body">
                                        <div
                                            class="d-flex flex-column gap-2 filter-check"
                                            id="discount-filter"
                                        >
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="50"
                                                    id="productdiscountRadio6"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio6"
                                                    >50% or more</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="40"
                                                    id="productdiscountRadio5"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio5"
                                                    >40% or more</label
                                                >
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="30"
                                                    id="productdiscountRadio4"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio4"
                                                >
                                                    30% or more
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="20"
                                                    id="productdiscountRadio3"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio3"
                                                >
                                                    20% or more
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="10"
                                                    id="productdiscountRadio2"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio2"
                                                >
                                                    10% or more
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="0"
                                                    id="productdiscountRadio1"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="productdiscountRadio1"
                                                >
                                                    Less than 10%
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>

            <b-col xxl="9">
                <b-row class="align-items-center mb-4 g-3">
                    <b-col xxl="2" lg="4" sm="6" class="me-auto">
                        <h5 class="mb-0">
                            Products
                            <span
                                class="badge bg-secondary-subtle text-secondary align-middle ms-1"
                                >{{ products.length }}</span
                            >
                        </h5>
                    </b-col>
                    <b-col lg="auto">
                        <router-link to="/product/add" class="btn btn-primary"
                            ><i
                                class="bi bi-plus-circle align-baseline me-1"
                            ></i>
                            Add Product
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
                    >
                        <b-card no-body class="ribbon-box ribbon-fill">
                            <b-card-body class="d-flex justify-content-center align-items-center">
                                <b-button
                                    type="button"
                                    size="sm"
                                    variant="subtle-danger"
                                    class="btn-icon position-absolute top-0 end-0 m-3"
                                    @click="deleteModalToggle(data)"
                                >
                                    <i class="ph-trash"></i>
                                </b-button>
                                <img
                                    :src="data.thumbnail"
                                    :alt="data.name"
                                    class="img-fluid"
                                />
                            </b-card-body>
                            <b-card-body class="pt-0">
                                <span
                                    class="badge bg-warning-subtle text-warning float-end"
                                >
                                    <i
                                        class="bi bi-star-fill align-baseline me-1"
                                    ></i>
                                    <span class="rate">{{ data.ratings }}</span>
                                </span>
                                <h5 class="fs-lg mb-3">
                                    $
                                    {{ parseFloat(data.price).toFixed(2) }}
                                    <small
                                        class="fs-sm fw-normal text-decoration-line-through text-muted"
                                        v-if="parseFloat(data.discount) > 1"
                                        >${{ data.price }}</small
                                    >
                                </h5>
                                <router-link to="/ecommerce/product-details">
                                    <h6 class="fs-md text-truncate">
                                        {{ data.name }}
                                    </h6>
                                </router-link>
                                <b-link
                                    href="#!"
                                    class="text-decoration-underline text-muted mb-0"
                                    >{{ data.category }}</b-link
                                >
                                <div class="mt-3 hstack gap-2">
                                    <router-link
                                        :to="`/product/edit/` + data.id"
                                        class="btn btn-primary w-100"
                                    >
                                        <i
                                            class="ph-pencil me-1 align-middle"
                                        ></i>
                                        Edit
                                    </router-link>
                                    <router-link
                                        :to="`/product/view/` + data.id"
                                        class="btn btn-secondary w-100"
                                    >
                                        <i class="ph-eye me-1 align-middle"></i>
                                        Overview
                                    </router-link>
                                </div>
                            </b-card-body>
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
                            <span class="fw-semibold">{{
                                products.length
                            }}</span>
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
                                    >←</b-link
                                >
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
                                        >{{ pageNumber }}</b-link
                                    >
                                </div>
                            </span>
                            <div class="page-item">
                                <b-link
                                    href="#"
                                    class="page-link"
                                    id="page-next"
                                    @click="page++"
                                    :disabled="page >= pages.length"
                                    >→</b-link
                                >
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

                            <h5>No matching records found</h5>
                        </div>
                    </b-col>
                </b-row>
                <!-- end search-result -->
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
                    >Close</b-button
                >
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
    </Layout>
</template>

<style>
.selected_category {
    background-color: lightsteelblue;
}
</style>
