<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import api from "../../../../utils/api";
import ProductSelector from "../../../common/ProductSelector.vue";

export default {
    setup() {},
    props: ["switchTab", "bundle", "setBundle"],
    data() {
        return {
            bundleProducts: [],
            submitted: false,
            editModal: false,
            searchQuery: null,
            event: {
                product_id: "",
                quantity: "",
            },
            products: [],
            isShowProductSelectModal: false,
            selectedProduct: null,
        };
    },
    watch: {
        bundle() {
            this.bundleProducts = this.bundle.products;
        },
    },
    async mounted() {
        this.bundleProducts = this.bundle.products;
        this.getProducts();
    },
    computed: {
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.bundleProducts.filter((data) => {
                    return data.value.toLowerCase().includes(search);
                });
            } else {
                return this.bundleProducts;
            }
        },
    },
    methods: {
        async getProducts() {
            api.get(`/products`)
                .then(({ data }) => {
                    this.products = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        async getBundleProducts() {
            if (this.bundle?.id) {
                await api
                    .get(`/bundle/${this.bundle.id}/products`)
                    .then(({ data }) => {
                        this.bundleProducts = data;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.bundleProducts = [];
            }
        },
        setShowProductSelectModal(value) {
            this.isShowProductSelectModal = value;
        },
        setSelectedProduct(product) {
            this.selectedProduct = product;
        },
        openProductSelectModal() {
            this.isShowProductSelectModal = true;
        },

        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.selectedProduct && this.event.quantity) {
                const bundleProduct = {
                    product_id: this.selectedProduct.id,
                    quantity: this.event.quantity,
                };

                api.post(`/bundles/${this.bundle.id}/products`, bundleProduct)
                    .then(async ({ data }) => {
                        toast.success(
                            "The product has been added successfully"
                        );

                        const updatedBundle = {
                            ...this.bundle,
                            products: data,
                        };

                        this.setBundle(updatedBundle);

                        this.editModal = false;
                    })
                    .catch(({ response: { data, status } }) => {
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
        },

        toggleModal() {
            this.editModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },

        detactProduct(iProduct) {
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
                    api.delete(
                        `/bundles/${this.bundle.id}/products/${iProduct.id}`
                    )
                        .then(async ({ data }) => {
                            toast.success(
                                "The product has been deleted successfully"
                            );

                            const updatedBundle = {
                                ...this.bundle,
                                products: data,
                            };

                            console.log("updatedProduct", updatedBundle);

                            this.setBundle(updatedBundle);
                        })
                        .catch(({ response: { data, status } }) => {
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
            });
        },
    },
    components: {
        ProductSelector,
    },
};
</script>

<template>
    <div>
        <b-row id="attributes-list">
            <b-col class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <h5 class="">Bundle Products</h5>
                        </b-row>
                        <b-row class="mt-2">
                            <b-col lg="8">
                                <b-row>
                                    <b-col xl="9" lg="7" md="5">
                                        <div class="search-box">
                                            <input
                                                type="text"
                                                class="form-control search"
                                                placeholder="Search..."
                                                v-model="searchQuery"
                                            />
                                            <i
                                                class="ri-search-line search-icon"
                                            ></i>
                                        </div>
                                    </b-col>
                                    <b-col xl="3" lg="5" md="6">
                                        <b-button
                                            variant="subtle-primary"
                                            class="w-100"
                                        >
                                            <i
                                                class="bi bi-funnel align-baseline me-1"
                                            ></i>
                                            Filter
                                        </b-button>
                                    </b-col>
                                </b-row>
                            </b-col>
                            <b-col lg="4" class="d-flex justify-content-end">
                                <b-button
                                    type="button"
                                    variant="primary"
                                    class="add-btn"
                                    @click="toggleModal"
                                    ><i
                                        class="bi bi-plus-circle align-baseline me-1"
                                    ></i>
                                    Add Bundle Product
                                </b-button>
                            </b-col>
                        </b-row>
                        <div class="p-4 mt-4">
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
                                        class="ribbon-box ribbon-fill h-100"
                                        :style="{
                                            borderColor: data?.parent_id
                                                ? '#ff000040'
                                                : '#00ffff80',
                                            borderWidth: '1px',
                                        }"
                                    >
                                        <b-card-body
                                            class="d-flex justify-content-center align-items-center"
                                        >
                                            <b-button
                                                type="button"
                                                size="sm"
                                                variant="subtle-danger"
                                                class="btn-icon position-absolute top-0 end-0 m-3"
                                                @click="detactProduct(data)"
                                            >
                                                <i class="ph-trash"></i>
                                            </b-button>
                                            <img
                                                :src="data.thumbnail"
                                                :alt="data.name"
                                                style="
                                                    width: -webkit-fill-available;
                                                "
                                            />
                                        </b-card-body>
                                        <b-card-body class="pt-0">
                                            <div
                                                class="d-flex justify-content-between align-items-center"
                                            >
                                                <h5 class="fs-lg mb-3">
                                                    {{
                                                        formatPriceToEUR(
                                                            data.price
                                                        )
                                                    }}
                                                </h5>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between"
                                            >
                                                <h6
                                                    class="fs-md text-truncate m-0"
                                                >
                                                    {{ data.name }}
                                                </h6>
                                                <h6
                                                    class="fs-md text-truncate m-0"
                                                >
                                                    x {{ data.pivot.quantity }}
                                                </h6>
                                            </div>
                                        </b-card-body>
                                    </b-card>
                                </b-col>
                            </b-row>
                            <div class="noresult" v-if="resultQuery.length < 1">
                                <div class="text-center py-4">
                                    <i
                                        class="ph-magnifying-glass fs-1 text-primary"
                                    ></i>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">
                                        We did not find any products for you
                                        search.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </div>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="editModal"
        hide-footer
        header-class="bg-light p-3"
        title="Add Bundle Product"
        id="editModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <h6 class="mb-4">Product</h6>
            <div class="product-selector mb-4" @click="openProductSelectModal">
                <div
                    class="flex justify-content-start align-items-center gap-4"
                    v-if="selectedProduct"
                >
                    <div v-if="selectedProduct?.thumbnail" class="py-3">
                        <img
                            :src="selectedProduct?.thumbnail"
                            alt=""
                            class="img-fluid"
                        />
                    </div>
                    <div>
                        <h5 class="m-0 text-center">
                            {{ selectedProduct?.name }}
                        </h5>
                    </div>
                </div>
                <div v-else>Select Product</div>
            </div>

            <!-- Quantity -->
            <div class="mb-4">
                <label for="quantity" class="form-label">Quantity</label>
                <input
                    type="number"
                    class="form-control"
                    id="quantity"
                    v-model="event.quantity"
                    placeholder="Enter Quantity"
                />
            </div>

            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="editModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        Add Bundle Product
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <ProductSelector
        :modalShow="isShowProductSelectModal"
        :setModalShow="setShowProductSelectModal"
        :products="products"
        :setSelectedProduct="setSelectedProduct"
    />
</template>

<style>
.productList {
    height: calc(100vh - 220px);
    overflow-y: auto;
}

.product-selector {
    cursor: pointer;
    border: 1px solid #ccc;
    padding: 10px;
    border-radius: 5px;
    min-height: 100px;
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
