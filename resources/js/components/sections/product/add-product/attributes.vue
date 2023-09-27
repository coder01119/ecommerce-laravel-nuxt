<script>
import axios from "axios";
import Delete_modal from "../../../delete_modal.vue";

export default {
    props: ["product"],
    data() {
        return {
            attributes: [],
            values: [],
            selectedAttribute: null,
            selectedValue: null,
            submitted: false,
            selectedValues: [],
            deleteModal: false,
            event: {
                id: null,
            },
        };
    },
    async mounted() {
        this.getAttributes();
    },
    setup() {},
    computed: {},
    watch: {
        product() {
            console.log("product", product);
        },
        selectedAttribute() {
            this.getValues();
        },
    },
    methods: {
        async getAttributes() {
            await axios
                .get("/api/attributes")
                .then(({ data }) => {
                    this.attributes = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getValues() {
            if (this.selectedAttribute && this.selectedAttribute?.id) {
                await axios
                    .get(`/api/attributes/${this.selectedAttribute.id}/values`)
                    .then(({ data }) => {
                        this.values = data;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            } else {
                this.values = [];
            }
        },
        async addValue() {
            this.submitted = true;
            if (
                this.submitted &&
                this.selectedAttribute &&
                this.selectedValue
            ) {
                if (this.selectedValues.includes(this.selectedValue)) {
                    console.log("Already existed");
                } else {
                    console.log("this.selectedValue", this.selectedValue);

                    await axios
                        .post(
                            `/api/products/${this.product.id}/attributes_values`,
                            {
                                value_id: this.selectedValue.id,
                            }
                        )
                        .then(({ data }) => {
                            toast.success("Attributes added successfully.");
                            var tempProduct = this.product;
                            tempProduct;

                            this.setProduct(data);
                        })
                        .catch(({ response: { data } }) => {})
                        .finally(() => {});
                }
            }
        },
        deleteData() {
            console.log("this.event.id", this.event.id);
            if (this.event.id) {
                this.selectedValues = this.selectedValues.filter((item) => {
                    return item.id != this.event.id;
                });
                this.deleteModal = false;
            }
        },
        deleteModalToggle(data) {
            this.deleteModal = true;
            this.event.id = data.id;
        },
        save() {
            // Add Attribute Data
            axios
                .post("/api/products", formData)
                .then(async ({ data }) => {
                    toast.success("Success.", {
                        autoClose: 3000,
                    });
                    this.setProduct(data);
                    setTimeout(() => {
                        this.switchTab("attributes");
                    }, 500);
                })
                .catch((error) => {
                    console.log("Error", error);
                    // for (let key in data) {
                    //     let values = data[key];

                    //     for (let i = 0; i < values.length; i++) {
                    //         toast.error(`${values[i]}`);
                    //     }
                    // }
                })
                .finally(() => {
                    //
                });
        },
    },
    components: { Delete_modal },
};
</script>

<template>
    <b-row>
        <b-col lg="12">
            <b-card no-body>
                <b-card-body>
                    <b-row>
                        <b-col xxl="4">
                            <b-card-title title-tag class="b-card-title mb-3">
                                Attributes
                            </b-card-title>
                            <p class="text-muted">Choose the attributes</p>
                        </b-col>
                        <b-col xxl="8">
                            <b-row class="align-items-end">
                                <b-col lg="5">
                                    <div class="mb-3">
                                        <label
                                            for="productStock"
                                            class="form-label"
                                        >
                                            Attribute
                                            <span class="text-danger"> * </span>
                                        </label>
                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="selectedAttribute"
                                            :class="{
                                                'is-invalid':
                                                    submitted &&
                                                    !selectedAttribute,
                                            }"
                                        >
                                            <option
                                                v-for="attr of attributes"
                                                :key="attr.id"
                                                :value="attr"
                                            >
                                                {{ attr.name }}
                                            </option>
                                        </b-form-select>
                                    </div>
                                </b-col>
                                <b-col lg="5">
                                    <div class="mb-3">
                                        <label
                                            for="productStock"
                                            class="form-label"
                                        >
                                            Value
                                            <span class="text-danger"> * </span>
                                        </label>
                                        <b-form-select
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                            v-model="selectedValue"
                                            :class="{
                                                'is-invalid':
                                                    submitted && !selectedValue,
                                            }"
                                        >
                                            <option
                                                v-for="value of values"
                                                :key="value.id"
                                                :value="value"
                                            >
                                                {{ value.value }}
                                            </option>
                                        </b-form-select>
                                    </div>
                                </b-col>
                                <b-col lg="2">
                                    <div class="mb-3">
                                        <b-button
                                            variant="primary w-100"
                                            @click="addValue"
                                        >
                                            Add
                                        </b-button>
                                    </div>
                                </b-col>
                            </b-row>
                            <div
                                class="d-flex justify-content-start flex-wrap gap-1"
                            >
                                <span
                                    v-for="sav of this.product.attribute_values"
                                    :key="sav.id"
                                    class="multiselect-tag fs-6"
                                >
                                    {{ sav.value }}
                                    <span
                                        class="multiselect-tag-remove cursor-pointer"
                                        @click="deleteModalToggle(sav)"
                                    >
                                        <span
                                            class="multiselect-tag-remove-icon"
                                        >
                                        </span>
                                    </span>
                                </span>
                                <span
                                    class="p-4"
                                    v-if="
                                        this.product.attribute_values.length ==
                                        0
                                    "
                                >
                                    There is no attribute for this product.
                                </span>
                            </div>
                        </b-col>
                    </b-row>
                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <router-link to="/products">
                            <b-button variant="danger"> Cancel </b-button>
                        </router-link>
                        <b-button type="submit" variant="primary" @click="save">
                            Save
                        </b-button>
                    </div>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>

    <delete_modal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>
