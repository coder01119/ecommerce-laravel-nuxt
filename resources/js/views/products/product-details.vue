<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";
import DropZone from "@/common/dropZone.vue";
import { ref, watch } from "vue";
import { Thumbs } from "swiper";
import SwiperCore, { Pagination, Navigation } from "swiper";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/swiper-bundle.css";

import StarRating from "vue-star-rating";

SwiperCore.use([Pagination, Navigation]);

import { reviews } from "@/common/data";

// product imgs
import pImg1 from "../../../images/products/img-1.png";
import pImg6 from "../../../images/products/img-6.png";
import pImg7 from "../../../images/products/img-7.png";
import pImg8 from "../../../images/products/img-8.png";
import pImg10 from "../../../images/products/img-10.png";
import docImg from "../../../images/new-document.png";
import axios from "axios";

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
            reviews: reviews,
            pImg1,
            pImg6,
            pImg7,
            pImg8,
            pImg10,
            docImg,
            //
            submitted: false,
            addReviewModal: false,
            dataEdit: false,
            deleteModal: false,

            event: {
                id: "",
                rating: null,
                name: "",
                date: "",
                title: "",
                decs: "",
                img: [],
            },
        };
    },
    async mounted() {
        this.product_id = this.$route.params.product_id;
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
        deleteRecord(ele) {
            ele.target.parentElement.parentElement.parentElement.remove();
        },

        async getProduct(product_id) {
            this.loading = true;
            await axios
                .get("/api/products/" + product_id)
                .then(({ data }) => {
                    this.product = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.loading = false;
                });
        },
        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (this.submitted && this.event.title && this.event.decs) {
                    this.reviews = this.reviews.map((item) =>
                        item.id.toString() == this.event.id.toString()
                            ? {
                                  ...item,
                                  ...this.event,
                              }
                            : item
                    );
                    this.addReviewModal = false;
                }
            } else {
                this.submitted = true;
                if (this.submitted && this.event.title && this.event.decs) {
                    const data = {
                        id: Math.floor(Math.random() * 100 + 20) - 20,
                        name: "Richard Marshall",
                        ...this.event,
                    };
                    this.reviews.unshift(data);
                    this.addReviewModal = false;
                }
            }
        },

        editDetails(data) {
            this.dataEdit = true;
            this.addReviewModal = true;
            this.event = {
                ...data,
            };
            this.submitted = false;
        },

        toggleModal() {
            this.addReviewModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },

        deleteModalToggle(data) {
            this.deleteModal = true;
            this.event.id = data.id;
        },

        deleteData() {
            if (this.event.id) {
                this.reviews = this.reviews.filter((item) => {
                    return item.id != this.event.id;
                });
                this.deleteModal = false;
            }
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
            console.log(formattedDate);
            return formattedDate;
            // Do something with the formatted date
        },
        //
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
        Swiper,
        SwiperSlide,
        DropZone,
        StarRating,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col xxl="4">
                <b-card no-body class="p-3 sticky-side-div">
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
                                <div class="p-5 mx-4">
                                    <img
                                        :src="product?.thumbnail"
                                        alt=""
                                        class="img-fluid d-block"
                                    />
                                </div>
                            </swiper-slide>
                            <swiper-slide v-for="image of product?.images">
                                <div class="p-5 mx-4">
                                    <img
                                        :src="image.path"
                                        alt=""
                                        class="img-fluid d-block"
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
            </b-col>
            <b-col xxl="8">
                <b-row class="g-0">
                    <b-col xxl="8">
                        <b-card no-body class="rounded-end-0">
                            <b-card-body class="p-4">
                                <p class="text-muted float-md-end mb-md-0">
                                    <b-link href="#!">
                                        <i
                                            class="ph-storefront align-middle me-1"
                                        ></i>
                                        Visit Store
                                    </b-link>
                                </p>
                                <h4 class="text-capitalize mb-3">
                                    {{ product?.name }}
                                </h4>
                                <div class="hstack gap-3 flex-wrap mb-4">
                                    <div class="text-muted">
                                        Sold
                                        <b class="text-body fw-medium">3.7k</b>
                                    </div>
                                    <div class="vr"></div>
                                    <div class="text-muted">
                                        Category:
                                        <b class="text-body fw-medium">
                                            {{ product?.category?.name }}
                                        </b>
                                    </div>
                                    <div class="vr"></div>
                                    <div class="text-muted">
                                        Published :
                                        <span class="text-body fw-medium">
                                            {{
                                                formatDate(product?.created_at)
                                            }}
                                        </span>
                                    </div>
                                </div>

                                <h6 class="fs-md mb-3">Choose Size:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <div>
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="productsize-radio"
                                            id="productsize-radio1"
                                            disabled
                                        />
                                        <label
                                            class="btn btn-subtle-primary avatar-xs rounded-circle p-0 d-flex justify-content-center align-items-center"
                                            for="productsize-radio1"
                                            >S</label
                                        >
                                    </div>

                                    <div>
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="productsize-radio"
                                            id="productsize-radio2"
                                        />
                                        <label
                                            class="btn btn-subtle-primary avatar-xs rounded-circle p-0 d-flex justify-content-center align-items-center"
                                            for="productsize-radio2"
                                            >M</label
                                        >
                                    </div>
                                    <div>
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="productsize-radio"
                                            id="productsize-radio3"
                                        />
                                        <label
                                            class="btn btn-subtle-primary avatar-xs rounded-circle p-0 d-flex justify-content-center align-items-center"
                                            for="productsize-radio3"
                                            >L</label
                                        >
                                    </div>

                                    <div>
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="productsize-radio"
                                            id="productsize-radio4"
                                            disabled
                                        />
                                        <label
                                            class="btn btn-subtle-primary avatar-xs rounded-circle p-0 d-flex justify-content-center align-items-center"
                                            for="productsize-radio4"
                                            >XL</label
                                        >
                                    </div>

                                    <div>
                                        <input
                                            type="radio"
                                            class="btn-check"
                                            name="productsize-radio"
                                            id="productsize-radio5"
                                        />
                                        <label
                                            class="btn btn-subtle-primary avatar-xs rounded-circle p-0 d-flex justify-content-center align-items-center"
                                            for="productsize-radio5"
                                            >2xl</label
                                        >
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <h5 class="fs-md mb-3">Colors :</h5>
                                    <div class="d-flex flex-wrap gap-2">
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-primary"
                                                disabled=""
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-secondary"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-success"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-info"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-warning"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-danger"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-light"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                        <div>
                                            <button
                                                type="button"
                                                class="btn avatar-xs p-0 d-flex align-items-center justify-content-center border rounded-circle fs-5xl text-dark"
                                            >
                                                <i
                                                    class="ri-checkbox-blank-circle-fill"
                                                ></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <h5 class="fs-md mb-3">Description:</h5>
                                    <p class="text-muted mb-0">
                                        {{ product?.description }}
                                    </p>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                    <b-col xxl="4">
                        <b-card
                            no-body
                            class="card-height-100 border-start rounded-start-0"
                        >
                            <b-card-body class="p-4">
                                <b-row>
                                    <b-col lg="12">
                                        <b-card no-body class="card-primary">
                                            <b-card-body
                                                class="d-flex align-items-center"
                                            >
                                                <div class="flex-grow-1">
                                                    <b-card-title
                                                        title-tag="h5"
                                                        class="text-white fs-xl"
                                                        >25% Off</b-card-title
                                                    >
                                                    <p
                                                        class="mb-0 text-white-50"
                                                    >
                                                        If order over $120
                                                    </p>
                                                </div>
                                                <div class="flex-shrink-0">
                                                    <b-button
                                                        type="button"
                                                        variant="secondary"
                                                        >Util 10 Feb,
                                                        2024</b-button
                                                    >
                                                </div>
                                            </b-card-body>
                                        </b-card>
                                    </b-col>
                                    <b-col lg="12">
                                        <b-row class="g-3">
                                            <b-col md="6">
                                                <b-card
                                                    no-body
                                                    class="border shadow-none mb-0"
                                                >
                                                    <b-card-body class="p-2">
                                                        <div
                                                            class="text-center"
                                                        >
                                                            <p
                                                                class="text-muted text-truncate mb-2"
                                                            >
                                                                PRICE
                                                            </p>
                                                            <h6 class="fs-lg">
                                                                €
                                                                {{
                                                                    product?.price
                                                                }}
                                                            </h6>
                                                        </div>
                                                    </b-card-body>
                                                </b-card>
                                            </b-col>
                                            <b-col md="6">
                                                <b-card
                                                    no-body
                                                    class="border shadow-none mb-0"
                                                >
                                                    <b-card-body class="p-2">
                                                        <div
                                                            class="text-center"
                                                        >
                                                            <p
                                                                class="text-muted text-truncate mb-2"
                                                            >
                                                                No. of Orders
                                                            </p>
                                                            <h6 class="fs-lg">
                                                                3.7k
                                                            </h6>
                                                        </div>
                                                    </b-card-body>
                                                </b-card>
                                            </b-col>
                                            <b-col md="6">
                                                <b-card
                                                    no-body
                                                    class="border shadow-none mb-0"
                                                >
                                                    <b-card-body class="p-2">
                                                        <div
                                                            class="text-center"
                                                        >
                                                            <p
                                                                class="text-muted text-truncate mb-2"
                                                            >
                                                                Available Stocks
                                                            </p>
                                                            <h6 class="fs-lg">
                                                                {{
                                                                    product?.stock
                                                                }}
                                                            </h6>
                                                        </div>
                                                    </b-card-body>
                                                </b-card>
                                            </b-col>
                                            <b-col md="6">
                                                <b-card
                                                    no-body
                                                    class="border shadow-none mb-0"
                                                >
                                                    <b-card-body class="p-2">
                                                        <div
                                                            class="text-center"
                                                        >
                                                            <p
                                                                class="text-muted text-truncate mb-2"
                                                            >
                                                                Total Revenue
                                                            </p>
                                                            <h6 class="fs-lg">
                                                                $59,239
                                                            </h6>
                                                        </div>
                                                    </b-card-body>
                                                </b-card>
                                            </b-col>
                                        </b-row>
                                    </b-col>
                                </b-row>
                                <div class="mt-3">
                                    <router-link
                                        :to="`/product/edit/${product?.id}`"
                                    >
                                        <b-button
                                            type="button"
                                            variant="primary"
                                            class="w-100"
                                        >
                                            Edit
                                        </b-button>
                                    </router-link>
                                </div>
                            </b-card-body>
                        </b-card>
                    </b-col>
                </b-row>
                <b-row>
                    <b-card no-body class="rounded-end-0">
                        <b-card-body class="p-4">
                            <div v-if="product?.parent_product">
                                <h4 class="text-capitalize mb-3">
                                    Parent Product
                                </h4>
                                <router-link
                                    :to="`/product/edit/${product?.id}`"
                                    class="d-flex align-items-center justify-content-start cursor-pointer gap-3 mb-0"
                                >
                                    <div style="width: 100px">
                                        <img
                                            :src="
                                                product?.parent_product
                                                    ?.thumbnail
                                            "
                                            alt=""
                                            class="w-100"
                                        />
                                    </div>
                                    <div>
                                        <h5 class="fs-md mb-1">
                                            {{ product?.parent_product?.name }}
                                        </h5>
                                        <p class="p-0 m-0">
                                            {{
                                                product?.parent_product
                                                    ?.description
                                            }}
                                        </p>
                                    </div>
                                </router-link>
                            </div>
                            <div
                                class=""
                                v-if="product?.children_products.length > 0"
                            >
                                <h4 class="text-capitalize mb-3">
                                    Children Products
                                </h4>
                                <div
                                    v-for="childProduct of product?.children_products"
                                >
                                    <router-link
                                        :to="`/product/edit/${childProduct?.id}`"
                                        class="d-flex align-items-center justify-content-start cursor-pointer gap-3 mb-0"
                                    >
                                        <div style="width: 100px">
                                            <img
                                                :src="childProduct?.thumbnail"
                                                alt=""
                                                class="w-100"
                                            />
                                        </div>
                                        <div>
                                            <h5 class="fs-md mb-1">
                                                {{ childProduct?.name }}
                                            </h5>
                                            <p class="p-0 m-0">
                                                {{ childProduct?.description }}
                                            </p>
                                        </div>
                                    </router-link>
                                </div>
                            </div>
                        </b-card-body>
                    </b-card>
                </b-row>
            </b-col>
        </b-row>
    </Layout>
</template>
