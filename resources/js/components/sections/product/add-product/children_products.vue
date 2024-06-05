<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";

import api from "../../../../utils/api";
import { products } from "../../../../common/data";
import ProductSelector from "../../../common/ProductSelector.vue";

export default {
    setup() {},
    props: ["switchTab", "product", "setProduct"],
    data() {
        return {
            childrenProducts: [],
            submitted: false,
            editModal: false,
            searchQuery: null,
            event: {
                product_id: "",
            },
            products: [],
            isShowCustomerSelectModal: false,
            selectedProduct: null,
        };
    },
    watch: {
        product() {
            this.childrenProducts = this.product.children_products;
        },
    },
    async mounted() {
        this.childrenProducts = this.product.children_products;
        this.getProducts();
    },
    computed: {
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.childrenProducts.filter((data) => {
                    return data.value.toLowerCase().includes(search);
                });
            } else {
                return this.childrenProducts;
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
        async getUpsellProducts() {
            if (this.product?.id) {
                await api
                    .get(`/products/${this.product.id}/children`)
                    .then(({ data }) => {
                        this.childrenProducts = data;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.childrenProducts = [];
            }
        },
        setShowCustomerSelectModal(value) {
            this.isShowCustomerSelectModal = value;
        },
        setSelectedProduct(product) {
            this.selectedProduct = product;
        },
        openCustomerSelectModal() {
            this.isShowCustomerSelectModal = true;
        },

        handleSubmit() {
            this.submitted = true;
            if (this.submitted && this.selectedProduct) {
                const childProduct = {
                    children_id: this.selectedProduct.id,
                };

                // Update Reserve Item
                api.post(`/products/${this.product.id}/children`, childProduct)
                    .then(async ({ data }) => {
                        toast.success("Reserve item was updated successfully.");

                        console.log("data", data);
                        const updatedProduct = {
                            ...this.product,
                            children_products: data,
                        };

                        console.log("updatedProduct", updatedProduct);

                        this.setProduct(updatedProduct);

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
                        `/products/${this.product.id}/children/${iProduct.id}`
                    )
                        .then(async ({ data }) => {
                            toast.success(
                                "The child product has been deleted successfully"
                            );

                            const updatedProduct = {
                                ...this.product,
                                children_products: data,
                            };

                            console.log("updatedProduct", updatedProduct);

                            this.setProduct(updatedProduct);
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
                            <h5 class="">Children Products</h5>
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
                                    Add Child Product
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

                                            <h6 class="fs-md text-truncate">
                                                {{ data.name }}
                                            </h6>
                                        </b-card-body>
                                    </b-card>
                                </b-col>
                            </b-row>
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
        title="Add Child Product"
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
            <div class="product-selector mb-4" @click="openCustomerSelectModal">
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
                        Add Child Product
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <ProductSelector
        :modalShow="isShowCustomerSelectModal"
        :setModalShow="setShowCustomerSelectModal"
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
