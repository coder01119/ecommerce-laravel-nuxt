<script>
import { toast } from "vue3-toastify";

import docImg from "../../../../../images/new-document.png";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "product", "setProduct"],
    data() {
        return {
            docImg,
            categories: [],
            event: {
                sale_price: 0,
                sale_start: null,
                sale_end: null,
            },
            submitted: false,
        };
    },
    async mounted() {
        if (this.product) {
            this.event = {
                sale_price: this.product?.sale_price,
                sale_start: this.product?.sale_start
                    ? this.formatDateToISO(this.product?.sale_start)
                    : null,
                sale_end: this.product?.sale_end
                    ? this.formatDateToISO(this.product?.sale_end)
                    : null,
            };
        } else {
            this.switchTab("information");
        }
    },
    methods: {
        handleSubmit() {
            this.submitted = true;
            if (this.submitted) {
                const formData = new FormData();

                formData.append("sale_price", this.event.sale_price);
                formData.append("sale_start", this.event.sale_start);
                formData.append("sale_end", this.event.sale_end);
                formData.append("_method", "PUT");

                // Add customer data
                api.post("/products/" + this.product.id, formData)
                    .then(async ({ data }) => {
                        toast.success("Updated product successfully.", {
                            autoClose: 3000,
                        });
                        this.setProduct(data);
                    })
                    .catch(({ response: { data, status } }) => {
                        console.log("Error", data);
                        if (status == 500) {
                            for (let key in data) {
                                let values = data[key];

                                if (values.length > 0) {
                                    values.forEach((value) =>
                                        toast.error(value)
                                    );
                                }
                            }
                        } else {
                            toast.error("Server Error");
                        }
                    })
                    .finally(() => {
                        //
                    });
            }
        },
    },
};
</script>

<template>
    <b-form
        class="tablelist-form"
        autocomplete="off"
        novalidate
        @submit.prevent="handleSubmit"
    >
        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col xxl="4">
                                <b-card-title
                                    title-tag
                                    class="b-card-title mb-3"
                                >
                                    Sale Information
                                </b-card-title>
                                <p class="text-muted">
                                    In this tab, you can plan sale campaing on
                                    website.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3">
                                    <b-col lg="12">
                                        <div>
                                            <label
                                                for="sale_price"
                                                class="form-label"
                                            >
                                                Sale price
                                            </label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="sale_price"
                                                placeholder="Enter sale price"
                                                v-model="event.sale_price"
                                            />
                                        </div>
                                    </b-col>
                                </b-row>
                                <b-row>
                                    <b-col>
                                        <label
                                            for="startDate"
                                            class="form-label"
                                        >
                                            Start Date
                                        </label>

                                        <b-form-input
                                            type="date"
                                            id="startDate"
                                            v-model="event.sale_start"
                                        ></b-form-input>
                                    </b-col>

                                    <b-col>
                                        <label for="endDate" class="form-label">
                                            End Date
                                        </label>

                                        <b-form-input
                                            type="date"
                                            id="endDate"
                                            v-model="event.sale_end"
                                        ></b-form-input>
                                    </b-col>
                                </b-row>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <div class="hstack gap-2 justify-content-end mb-3">
            <b-button type="submit" variant="primary">
                {{ "Update" }}
            </b-button>
        </div>
    </b-form>
</template>
