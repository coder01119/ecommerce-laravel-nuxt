<script>
import { toast } from "vue3-toastify";
import Swal from "sweetalert2";
import api from "../../../../utils/api";
import ProductSelector from "../../../common/ProductSelector.vue";

export default {
    props: ["switchTab", "quote", "setQuote", "setLoading"],
    data() {
        return {
            items: [],
            date: null,
            quote_id: null,
            products: [],

            submitted: false,
            itemModal: false,
            dataEdit: false,
            searchQuery: null,

            event: {
                id: "",
                product_id: "",
                quantity: "",
                parent_id: "",
            },

            selectedProduct: null,
            isShowProductSelectModal: false,
        };
    },
    async mounted() {
        this.quote_id = this.$route?.params?.quote_id;
        this.getProducts();
    },
    computed: {
        displayedPosts() {
            return this.quote?.products;
        },
        resultQuery() {
            if (this.searchQuery) {
                const search = this.searchQuery.toLowerCase();
                return this.displayedPosts.filter((data) => {
                    return data.product_id.toLowerCase().includes(search);
                });
            } else {
                return this.displayedPosts;
            }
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
                if (this.submitted && this.event.product_id) {
                    const item = {
                        quantity: this.event.quantity,
                    };

                    // Add customer data
                    api.put(
                        `/quotes/${this.quote.id}/items/${this.event.id}`,
                        item
                    )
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
                    this.event.product_id &&
                    this.event.quantity
                ) {
                    const item = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post(`/quotes/${this.quote.id}/items`, item)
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

        editDetails(data) {
            console.log("data", data);
            this.dataEdit = true;
            this.itemModal = true;
            this.event = { ...data };
            this.submitted = false;

            this.selectedProduct = this.products.find(
                (product) => product.id == data.product_id
            );
        },

        toggleModal() {
            this.itemModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },
        deleteData(item) {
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
                        // Add customer data
                        api.delete(`/quotes/${this.quote.id}/items/${item.id}`)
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
        setSelectedProduct(product) {
            this.selectedProduct = product;
            this.event.product_id = product.id;
        },
        setShowProductSelectModal(value) {
            this.isShowProductSelectModal = value;
        },
    },
    components: {
        ProductSelector,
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
                                    v-for="(data, index) of resultQuery"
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
