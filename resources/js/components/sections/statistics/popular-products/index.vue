<script>
import api from "../../../../utils/api";

export default {
    props: [],
    data() {
        return {
            isLoading: false,
            products: [],
            dateOptions: [
                "Total",
                "Today",
                "Yesterday",
                "Last 7 Days",
                "Last 30 Days",
                "This Month",
                "Last Month",
            ],
            selectedDate: "Total",
        };
    },
    async mounted() {
        this.getPopularProducts();
    },
    setup() {},
    computed: {},
    watch: {
        selectedDate() {
            this.getPopularProducts();
        },
    },
    methods: {
        getPopularProducts() {
            this.isLoading = true;

            api.get(`statistics/products/popular?date=${this.selectedDate}`)
                .then(({ data }) => {
                    this.products = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
    },
    components: {},
};
</script>

<template>
    <b-card no-body>
        <b-card-header class="d-flex align-items-center">
            <b-card-title class="mb-0 flex-grow-1">
                Popular Products
            </b-card-title>
            <div class="flex-shrink-0">
                <div class="dropdown card-header-dropdown">
                    <b-link
                        class="text-reset dropdown-btn"
                        href="#"
                        data-bs-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <span class="fw-semibold text-uppercase">
                            Sort by:
                        </span>
                        <span class="text-muted">
                            {{ selectedDate }}
                            <i class="mdi mdi-chevron-down ms-1"></i>
                        </span>
                    </b-link>
                    <div class="dropdown-menu dropdown-menu-end">
                        <b-link
                            class="dropdown-item"
                            href="#"
                            v-for="op of dateOptions"
                            v-on:click="selectedDate = op"
                        >
                            {{ op }}
                        </b-link>
                    </div>
                </div>
            </div>
        </b-card-header>
        <b-card-body class="px-0">
            <SimpleBar class="px-3" style="max-height: 333px">
                <div class="vstack gap-2">
                    <div
                        class="p-2 border border-dashed"
                        v-for="product of products"
                    >
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-sm flex-shrink-0">
                                <div class="avatar-title bg-light rounded">
                                    <img
                                        :src="product?.product?.thumbnail"
                                        alt=""
                                        class="avatar-xs"
                                    />
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <b-link href="#!">
                                    <h6 class="fs-md mb-2">
                                        {{ product?.product?.name }}
                                    </h6>
                                </b-link>
                                <ul
                                    class="hstack list-unstyled gap-2 mb-0 fs-sm fw-medium text-muted"
                                >
                                    <li>
                                        <i
                                            class="ph-shopping-cart align-baseline"
                                        ></i>
                                        {{ product?.total }}
                                    </li>
                                </ul>
                            </div>
                            <div class="flex-shrink-0">
                                <router-link
                                    :to="`/product/${product?.product?.id}/view`"
                                >
                                    <b-button
                                        variant="secondary"
                                        size="sm"
                                        class="btn-icon"
                                        @click="productModal = !productModal"
                                    >
                                        <i class="ph-arrow-right"></i>
                                    </b-button>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </SimpleBar>
        </b-card-body>
    </b-card>
</template>
