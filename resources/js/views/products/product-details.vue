<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import { ref, watch } from "vue";
import { Thumbs } from "swiper";
import SwiperCore, { Pagination, Navigation } from "swiper";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/swiper-bundle.css";

SwiperCore.use([Pagination, Navigation]);

import api from "../../utils/api";

export default {
    setup() {
        const thumbsSwiper = ref(null);
        const setThumbsSwiper = (swiper) => {
            thumbsSwiper.value = swiper;
        };

        let files = ref([]);
        let dropzoneFile = ref("");
        const drop = (e) => {
            dropzoneFile.value = e.dataTransfer.files[0];
            files.value.push(dropzoneFile.value);
        };
        const selectedFile = () => {
            dropzoneFile.value =
                document.querySelector(".dropzoneFile").files[0];
            files.value.push(dropzoneFile.value);
        };
        watch(
            () => [...files.value],
            (currentValue) => {
                return currentValue;
            }
        );
        return {
            Thumbs,
            thumbsSwiper,
            setThumbsSwiper,
            dropzoneFile,
            files,
            drop,
            selectedFile,
        };
    },
    data() {
        return {
            title: "Product Overview",
            items: [
                {
                    text: "Ecommerce",
                    href: "/",
                },
                {
                    text: "Product Overview",
                    active: true,
                },
            ],
            product_id: null,
            product: null,
            addReviewModal: false,
            dataEdit: false,
            deleteModal: false,
        };
    },
    async mounted() {
        this.product_id = this.$route.params.product_id;
    },
    async beforeRouteUpdate(to, from, next) {
        if (to.params.product_id !== from.params.product_id) {
            this.product_id = to.params.product_id;
        }
        next();
    },
    watch: {
        product_id() {
            console.log("this product_id", this.product_id);
            if (this.product_id) {
                this.getProduct(this.product_id);
            }
        },
    },
    methods: {
        async getProduct(product_id) {
            this.loading = true;
            await api
                .get("/products/" + product_id)
                .then(({ data }) => {
                    this.product = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },

        formatDate(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                year: "numeric",
                month: "long",
                day: "numeric",
            };

            const formattedDate = newDate.toLocaleDateString("en-US", options);
            return formattedDate;
            // Do something with the formatted date
        },
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
        Swiper,
        SwiperSlide,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col xxl="4">
                <b-card no-body class="p-3">
                    <div class="product-img-slider">
                        <swiper
                            class="product-thumbnail-slider p-2 rounded bg-light"
                            :loop="true"
                            :modules="[Thumbs]"
                            :navigation="{
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            }"
                            :thumbs="{ swiper: thumbsSwiper }"
                        >
                            <swiper-slide>
                                <div
                                    class="p-5 mx-4 w-fu d-flex justify-content-center align-items-center"
                                >
                                    <img
                                        :src="product?.thumbnail"
                                        alt=""
                                        class="img-fluid d-block w-100"
                                        style="max-height: 300px"
                                    />
                                </div>
                            </swiper-slide>
                            <swiper-slide v-for="image of product?.images">
                                <div
                                    class="p-5 mx-4 d-flex justify-content-center align-items-center"
                                >
                                    <img
                                        :src="image.path"
                                        alt=""
                                        class="img-fluid d-block w-100"
                                        style="max-height: 300px"
                                    />
                                </div>
                            </swiper-slide>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </swiper>
                        <swiper
                            :modules="[Thumbs]"
                            class="product-nav-slider mt-2"
                            :loop="false"
                            :spaceBetween="10"
                            :slidesPerView="4"
                            :freeMode="true"
                            watch-slides-progress
                            @swiper="setThumbsSwiper"
                        >
                            <swiper-slide>
                                <div class="nav-slide-item">
                                    <img
                                        :src="product?.thumbnail"
                                        alt=""
                                        class="img-fluid d-block"
                                    />
                                </div>
                            </swiper-slide>
                            <swiper-slide v-for="image of product?.images">
                                <div class="nav-slide-item">
                                    <img
                                        :src="image.path"
                                        alt=""
                                        class="img-fluid d-block"
                                    />
                                </div>
                            </swiper-slide>
                        </swiper>
                    </div>
                </b-card>

                <b-row>
                    <b-col>
                        <b-card no-body class="border shadow-none mb-0">
                            <b-card-body class="p-2">
                                <div class="text-center">
                                    <p class="text-muted text-truncate mb-2">
                                        Width
                                    </p>
                                    <h6 class="fs-lg">
                                        {{ product?.width }}
                                    </h6>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col>
                        <b-card no-body class="border shadow-none mb-0">
                            <b-card-body class="p-2">
                                <div class="text-center">
                                    <p class="text-muted text-truncate mb-2">
                                        Height
                                    </p>
                                    <h6 class="fs-lg">
                                        {{ product?.height }}
                                    </h6>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col>
                        <b-card no-body class="border shadow-none mb-0">
                            <b-card-body class="p-2">
                                <div class="text-center">
                                    <p class="text-muted text-truncate mb-2">
                                        Length
                                    </p>
                                    <h6 class="fs-lg">
                                        {{ product?.length }}
                                    </h6>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col>
                        <b-card no-body class="border shadow-none mb-0">
                            <b-card-body class="p-2">
                                <div class="text-center">
                                    <p class="text-muted text-truncate mb-2">
                                        Weight
                                    </p>
                                    <h6 class="fs-lg">
                                        {{ product?.weight }}
                                    </h6>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>

                <b-card
                    no-body
                    class="p-3"
                    v-if="
                        product?.parent_products ||
                        product?.children_products.length > 0 ||
                        product?.upsells.length > 0
                    "
                >
                    <b-card-body class="p-4">
                        <div v-if="product?.parent_products.length > 0">
                            <h4 class="text-capitalize mb-3">
                                Parent Products
                            </h4>
                            <div
                                v-for="parentProduct of product?.parent_products"
                            >
                                <router-link
                                    :to="`/product/${parentProduct?.id}/view`"
                                    class="d-flex align-items-center justify-content-start cursor-pointer m-2 gap-3"
                                >
                                    <img
                                        :src="parentProduct?.thumbnail"
                                        alt=""
                                        width="100"
                                    />
                                    <div>
                                        <h5 class="fs-md">
                                            {{ parentProduct?.name }}
                                        </h5>
                                        <p
                                            class="gap-3 d-flex justify-content-start m-0"
                                        >
                                            <span>
                                                Price:
                                                {{
                                                    formatPriceToEUR(
                                                        parentProduct?.price
                                                    )
                                                }}
                                            </span>
                                            <span>
                                                Stock:
                                                {{ parentProduct?.stock }}
                                            </span>
                                        </p>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                        <div v-if="product?.children_products.length > 0">
                            <h4 class="text-capitalize mb-3">
                                Children Products
                            </h4>
                            <div
                                v-for="childProduct of product?.children_products"
                            >
                                <router-link
                                    :to="`/product/${childProduct?.id}/view`"
                                    class="d-flex align-items-center justify-content-start cursor-pointer m-2 gap-3"
                                >
                                    <img
                                        :src="childProduct?.thumbnail"
                                        alt=""
                                        width="100"
                                    />
                                    <div>
                                        <h5 class="fs-md">
                                            {{ childProduct?.name }}
                                        </h5>
                                        <p
                                            class="gap-3 d-flex justify-content-start m-0"
                                        >
                                            <span>
                                                Price:
                                                {{
                                                    formatPriceToEUR(
                                                        childProduct?.price
                                                    )
                                                }}
                                            </span>
                                            <span>
                                                Stock:
                                                {{ childProduct?.stock }}
                                            </span>
                                        </p>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                        <div class="mt-5" v-if="product?.upsells.length > 0">
                            <h4 class="text-capitalize mb-3">upsells</h4>
                            <div v-for="upsell of product?.upsells">
                                <router-link
                                    :to="`/product/${upsell?.id}/view`"
                                    class="d-flex align-items-center justify-content-start cursor-pointer m-2 gap-3"
                                >
                                    <img
                                        :src="upsell?.thumbnail"
                                        alt=""
                                        width="100"
                                    />
                                    <div>
                                        <h5 class="fs-md">
                                            {{ upsell?.name }}
                                        </h5>
                                        <p
                                            class="gap-3 d-flex justify-content-start m-0"
                                        >
                                            <span>
                                                Price:
                                                {{
                                                    formatPriceToEUR(
                                                        upsell?.price
                                                    )
                                                }}
                                            </span>
                                            <span>
                                                Stock:
                                                {{ upsell?.stock }}
                                            </span>
                                        </p>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col xxl="8">
                <b-card no-body class="rounded-end-0">
                    <b-card-body class="p-4">
                        <div
                            class="d-flex justify-content-between align-items-center mb-3"
                        >
                            <h4 class="text-capitalize mb-3">
                                #{{ product?.id }} - {{ product?.name }}
                            </h4>
                            <router-link :to="`/product/${product?.id}/edit`">
                                <b-button
                                    type="button"
                                    variant="primary"
                                    class="w-100"
                                >
                                    Edit
                                </b-button>
                            </router-link>
                        </div>

                        <b-row class="g-3">
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                PRICE
                                            </p>
                                            <h6 class="fs-lg">
                                                {{
                                                    formatPriceToEUR(
                                                        product?.price
                                                    )
                                                }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                Available Stocks
                                            </p>
                                            <h6 class="fs-lg">
                                                {{
                                                    product?.stock == -1
                                                        ? "Unlimited"
                                                        : product?.stock
                                                }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                Extra Day Price
                                            </p>
                                            <h6 class="fs-lg">
                                                {{
                                                    formatPriceToEUR(
                                                        product?.extra_day_price
                                                    )
                                                }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                Category
                                            </p>
                                            <h6 class="fs-lg">
                                                {{
                                                    product?.category?.name ||
                                                    "Unselected"
                                                }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                Published
                                            </p>
                                            <h6 class="fs-lg">
                                                {{
                                                    formatDate(
                                                        product?.created_at
                                                    )
                                                }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                            <b-col md="4">
                                <b-card no-body class="border shadow-none mb-0">
                                    <b-card-body class="p-2">
                                        <div class="text-center">
                                            <p
                                                class="text-muted text-truncate mb-2"
                                            >
                                                Sort
                                            </p>
                                            <h6 class="fs-lg">
                                                {{ product?.sort || 0 }}
                                            </h6>
                                        </div>
                                    </b-card-body>
                                </b-card>
                            </b-col>
                        </b-row>

                        <div
                            class="mt-4"
                            v-if="product?.attribute_values.length > 0"
                        >
                            <h5 class="fs-md mb-3">Attributes :</h5>
                            <div class="d-flex flex-wrap gap-2 px-4">
                                <p
                                    v-for="value of product?.attribute_values"
                                    class="btn btn-secondary p-0 px-1"
                                >
                                    {{ value.value }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4" v-if="product?.short_name">
                            <h5 class="fs-md mb-3">Short Name:</h5>
                            <p class="px-4">{{ product?.short_name }}</p>
                        </div>

                        <div class="mt-4" v-if="product?.packing_name">
                            <h5 class="fs-md mb-3">Packing Name:</h5>
                            <p class="px-4">{{ product?.packing_name }}</p>
                        </div>

                        <div class="mt-4">
                            <h5 class="fs-md mb-3">Description:</h5>

                            <div
                                v-html="product?.description"
                                class="px-4"
                            ></div>
                        </div>

                        <div class="mt-4" v-if="product?.qr_code_url">
                            <h5 class="fs-md mb-3">QR Code URL:</h5>
                            <div class="d-flex px-4 align-items-center">
                                <img
                                    :src="product?.qr_code_url"
                                    alt=""
                                    width="100"
                                    height="100"
                                    v-if="product?.qr_code_url"
                                />
                                <p class="m-0">{{ product?.qr_code_url }}</p>
                            </div>
                        </div>

                        <dov class="mt-4" v-if="product?.youtube_url">
                            <h5 class="fs-md mb-3">Youtube URL:</h5>
                            <div class="d-flex px-4 align-items-center">
                                <p class="m-0">{{ product?.youtube_url }}</p>
                            </div>
                        </dov>

                        <div
                            class="mt-4"
                            v-if="
                                product?.packing_items &&
                                product?.packing_items.length > 0
                            "
                        >
                            <h5 class="fs-md mb-3">Packing Items:</h5>

                            <div class="px-4">
                                <div
                                    v-for="item in product?.packing_items.sort(
                                        (a, b) => a.sort - b.sort
                                    )"
                                >
                                    {{ item.count }} {{ item.name }}
                                </div>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>
</template>
