<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";
import api from "../../../../utils/api";
import ProductBundleSelector from "../../../common/ProductBundleSelector.vue";

export default {
    props: ["switchTab", "quote", "setQuote", "setLoading"],
    data() {
        return {
            items: [],
            date: null,
            quote_id: null,
            products: [],
            bundles: [],

            submitted: false,
            itemModal: false,
            dataEdit: false,
            searchQuery: null,

            event: {
                id: "",
                bundle_id: null,
                product_id: null,
                quantity: "",
                parent_id: "",
                type: "",
            },

            selectedProduct: null,
            isShowProductSelectModal: false,
        };
    },
    async mounted() {
        this.quote_id = this.$route?.params?.quote_id;
        this.getProducts();
        this.getBundles();
    },
    computed: {
        displayedPosts() {
            return {
                products: this.quote?.products,
                bundles: this.quote?.bundles,
            };
        },
        resultQuery() {
            let result = {
                products: this.displayedPosts.products,
                bundles: this.displayedPosts.bundles,
            };

            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();

                result.products = this.displayedPosts.products.filter((data) =>
                    data.product_id.toLowerCase().includes(search)
                );

                result.bundles = this.displayedPosts.bundles.filter((data) =>
                    data.bundle_id.toLowerCase().includes(search)
                );
            }

            return result;
        },
        parent_items() {
            return this.quote?.products.filter((data) => {
                return data.parent_id == null;
            });
        },
    },
    methods: {
        async getProduct(product_id) {
            await api
                .get(`/products/${product_id}`)
                .then(({ data }) => {
                    return data;
                })
                .catch(({ response: { data } }) => {
                    return null;
                });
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
        async getBundles() {
            await api
                .get("/bundles")
                .then(({ data }) => {
                    this.bundles = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        publishQuote() {
            this.setLoading(true);
            api.post(`/quotes/${this.quote.id}/publish`)
                .then(({ data }) => {
                    toast.success("Quote published successfully!");
                    this.setQuote({
                        ...this.quote,
                        is_published: 1,
                    });
                })
                .catch(({ response: { data } }) => {
                    toast.error(data.message);
                })
                .finally(() => {
                    this.setLoading(false);
                });
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                this.setLoading(true);
                if (
                    this.submitted &&
                    (this.event.product_id || this.event.bundle_id)
                ) {
                    const item = {
                        quantity: this.event.quantity,
                    };

                    let apiUrl = `/quotes/${this.quote.id}/items/${this.event.id}`;
                    if (this.event.type == "bundle") {
                        apiUrl = `/quotes/${this.quote.id}/bundles/${this.event.id}`;
                    }

                    api.put(apiUrl, item)
                        .then(async ({ data }) => {
                            toast.success("Success.");
                            console.log("data", data);
                            this.setQuote(data);
                            this.selectedProduct = null;

                            this.itemModal = false;
                            // this.switchTab(3)
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
                            if (status == 400) {
                                for (let key in data) {
                                    let values = data[key];

                                    if (values.length > 1) {
                                        for (
                                            let i = 0;
                                            i < values.length;
                                            i++
                                        ) {
                                            toast.error(
                                                `[${key}] ${values[i]}`
                                            );
                                        }
                                    } else {
                                        toast.error(`[${key}] ${values[0]}`);
                                    }
                                }
                            } else {
                                toast.error("Server Error");
                            }
                        })
                        .finally(() => {
                            this.setLoading(false);
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    (this.event.product_id || this.event.bundle_id) &&
                    this.event.quantity
                ) {
                    const item = {
                        ...this.event,
                    };

                    let apiUrl = `/quotes/${this.quote.id}/items`;
                    if (item.bundle_id) {
                        apiUrl = `/quotes/${this.quote.id}/bundles`;
                    }

                    // Add customer data
                    api.post(apiUrl, item)
                        .then(async ({ data }) => {
                            toast.success(
                                "The item has been created successfully."
                            );
                            this.setQuote(data);
                            this.selectedProduct = null;
                            this.itemModal = false;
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
                            this.setLoading(false);
                        });
                }
            }
        },

        editDetails(data, type = "product") {
            console.log("data", data);
            this.dataEdit = true;
            this.itemModal = true;
            this.event = { ...data, type: type };
            this.submitted = false;

            if (type == "bundle") {
                this.selectedProduct = this.bundles.find(
                    (bundle) => bundle.id == data.bundle_id
                );
            } else {
                this.selectedProduct = this.products.find(
                    (product) => product.id == data.product_id
                );
            }
        },

        toggleModal() {
            this.itemModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },
        deleteData(item, type = "product") {
            if (item.id) {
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
                        this.setLoading(true);

                        let apiUrl = `/quotes/${this.quote.id}/items/${item.id}`;
                        if (type == "bundle") {
                            apiUrl = `/quotes/${this.quote.id}/bundles/${item.id}`;
                        }

                        api.delete(apiUrl)
                            .then(async ({ data }) => {
                                toast.success(
                                    "The item has been deleted successfully"
                                );
                                this.setQuote(data);
                            })
                            .catch(({ response: { data } }) => {
                                console.log("Error", data);
                                toast.error(data.message);
                            })
                            .finally(() => {
                                this.setLoading(false);
                            });
                    }
                });
            }
        },

        openCustomerSelectModal() {
            if (this.dataEdit) {
                return;
            }
            this.isShowProductSelectModal = true;
        },

        setSelectedProduct(product, type) {
            if (type == "product") {
                this.selectedProduct = product;
                this.event.product_id = product.id;
                this.event.bundle_id = null;
            } else if (type == "bundle") {
                this.selectedProduct = product;
                this.event.bundle_id = product.id;
                this.event.product_id = null;
            }
        },

        setShowProductSelectModal(value) {
            this.isShowProductSelectModal = value;
        },
    },
    components: {
        ProductBundleSelector,
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-body>
            <b-row>
                <b-col lg="8">
                    <b-row>
                        <b-col xl="5" lg="7" md="5">
                            <div class="search-box">
                                <input
                                    type="text"
                                    class="form-control search"
                                    placeholder="Search Item."
                                    v-model="searchQuery"
                                />
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </b-col>
                        <b-col xl="3" lg="5" md="6">
                            <b-button variant="subtle-primary" class="w-100"
                                ><i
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
                        ><i class="bi bi-plus-circle align-baseline me-1"></i>
                        Add Item
                    </b-button>
                </b-col>
            </b-row>
        </b-card-body>
    </b-card>

    <b-row id="customer-list">
        <b-col xl="12">
            <b-card no-body class="p-4">
                <b-card-body>
                    <div class="table-responsive table-card">
                        <table class="table align-middle table-nowrap">
                            <thead class="list">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Parent Item</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                                <tr
                                    v-for="(
                                        data, index
                                    ) of resultQuery.products"
                                    :key="index"
                                >
                                    <td>
                                        {{ data.product.name }}
                                    </td>
                                    <td>
                                        {{ data.quantity }}
                                    </td>
                                    <td>{{ data.parent_id }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <b-link
                                                class="dropdown-item edit-item-btn"
                                                href="javascript: void(0);"
                                                @click="editDetails(data)"
                                            >
                                                <i
                                                    class="ri-pencil-fill align-bottom me-2 text-muted"
                                                ></i>
                                            </b-link>
                                            <b-link
                                                class="dropdown-item remove-item-btn"
                                                href="javascript: void(0);"
                                                @click="deleteData(data)"
                                            >
                                                <i
                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                ></i>
                                            </b-link>
                                        </div>
                                    </td>
                                </tr>

                                <tr
                                    v-for="(data, index) of resultQuery.bundles"
                                    :key="index"
                                >
                                    <td>
                                        {{ data.bundle.full_name }}
                                    </td>
                                    <td>
                                        {{ data.quantity }}
                                    </td>
                                    <td></td>
                                    <td>
                                        <div class="d-flex">
                                            <b-link
                                                class="dropdown-item edit-item-btn"
                                                href="javascript: void(0);"
                                                @click="
                                                    editDetails(data, 'bundle')
                                                "
                                            >
                                                <i
                                                    class="ri-pencil-fill align-bottom me-2 text-muted"
                                                ></i>
                                            </b-link>
                                            <b-link
                                                class="dropdown-item remove-item-btn"
                                                href="javascript: void(0);"
                                                @click="
                                                    deleteData(data, 'bundle')
                                                "
                                            >
                                                <i
                                                    class="ri-delete-bin-fill align-bottom me-2 text-muted"
                                                ></i>
                                            </b-link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-card-body>
            </b-card>
        </b-col>

        <div class="d-flex justify-content-end gap-2 w-100">
            <b-button
                type="button"
                variant="success"
                class="add-btn ms-auto"
                @click="publishQuote"
                v-if="quote.is_published == 0"
            >
                Publish
            </b-button>
            <router-link :to="`/quotes`">
                <b-button
                    type="button"
                    variant="primary"
                    class="add-btn ms-auto"
                >
                    Go to Quotes
                </b-button>
            </router-link>
        </div>
    </b-row>

    <!-- modal Show -->
    <b-modal
        class="fade"
        v-model="itemModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit Item' : 'Add Item'"
        id="itemModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="email-field" class="form-label">Parent Item</label>
                <b-form-select
                    class="form-select"
                    aria-label=".form-select-sm example"
                    v-model="event.parent_id"
                >
                    <option></option>
                    <option
                        v-for="item of parent_items"
                        :key="item.id"
                        :value="item.id"
                    >
                        {{ item.product.name }}
                    </option>
                </b-form-select>
            </div>
            <div class="mb-3">
                <label for="email-field" class="form-label">Product *</label>

                <div
                    class="product-selector mb-4"
                    @click="openCustomerSelectModal"
                >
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
            </div>
            <div class="mb-3">
                <label for="quantity-field" class="form-label">
                    Quantity *
                </label>
                <input
                    type="number"
                    id="quantity-field"
                    class="form-control"
                    placeholder="Enter quantity"
                    v-model="event.quantity"
                    :class="{ 'is-invalid': submitted && !event.quantity }"
                />
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="itemModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add Item" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <ProductBundleSelector
        :modalShow="isShowProductSelectModal"
        :setModalShow="setShowProductSelectModal"
        :products="products"
        :bundles="bundles"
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
