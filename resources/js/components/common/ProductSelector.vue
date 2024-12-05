<script>
export default {
    props: ["modalShow", "setModalShow", "products", "setSelectedProduct"],
    data() {
        return {
            isModalShow: false,
            search: "",
            filteredProducts: [],
            isSearching: false,
        };
    },
    watch: {
        modalShow() {
            this.isModalShow = this.modalShow;
        },
        isModalShow() {
            this.setModalShow(this.isModalShow);
        },
        products() {
            this.filteredProducts = this.products;
        },
    },
    methods: {
        select(product) {
            this.setSelectedProduct(product);
            this.setModalShow(false);
        },
        filterProducts() {
            this.isSearching = true;

            this.filteredProducts = this.products.filter((product) => {
                if (!this.search) {
                    return true;
                }
                return (
                    product.name
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    product.id.toString().includes(this.search)
                );
            });

            this.isSearching = false;
        },
    },
};
</script>

<template>
    <b-modal v-model="isModalShow" hide-footer title="Select a product">
        <div class="d-flex gap-2">
            <b-form-input
                v-model="search"
                placeholder="Search product"
                class="mb-2"
                v-on:keyup.enter="filterProducts"
            />
            <b-button variant="primary" class="mb-2" @click="filterProducts">
                <i v-if="isSearching" class="ph ph-spinner-gap"></i>
                <i v-else class="ph ph-magnifying-glass"></i>
            </b-button>
        </div>

        <!-- <div class="product-list">
            <div
                v-for="product of filteredProducts"
                :key="product.id"
                class="product-item d-flex gap-4 align-items-center"
                @click="select(product)"
            >
                <div style="width: 50px">
                    {{ product?.id }}
                </div>
            </div>
        </div> -->

        <div class="productsList">
            <div
                v-for="product of filteredProducts"
                :key="product.id"
                class="product-item d-flex gap-4 align-items-center"
                @click="select(product)"
            >
                {{ product?.id }}
                <div style="width: 50px">
                    <img :src="product.thumbnail" alt="" style="width: 50px" />
                </div>
                <div>
                    <div>{{ product.name }}</div>
                    <div>{{ formatPriceToEUR(product.price) }}</div>
                    <div
                        v-if="
                            product?.sale_price &&
                            new Date(product?.sale_start) <= new Date() &&
                            new Date(product?.sale_end) >= new Date()
                        "
                        class="d-flex gap-2"
                    >
                        <span class="text-decoration-line-through text-muted">
                            {{ formatPriceToEUR(product.price) }}
                        </span>
                        <span>{{ formatPriceToEUR(product.sale_price) }}</span>
                    </div>
                    <div v-else>{{ formatPriceToEUR(product.price) }}</div>
                </div>
            </div>
        </div>
    </b-modal>
</template>

<style scoped>
.productsList {
    cursor: pointer;
    max-height: 400px;
    overflow-y: auto;
}

.product-item {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
}

.product-item:hover {
    background-color: #e2f0fe;
}
</style>
