<script>
import { toast } from "vue3-toastify";
import api from "../../../../utils/api";

export default {
    props: ["switchTab", "quote", "setQuote", "setLoading"],
    data() {
        return {
            event: {
                category_id: "",
                quote_number: "",
                first_name: "",
                last_name: "",
                email: "",
                phone: "",
                house_number: "",
                zipcode: "",
                date_start: new Date().toISOString().substr(0, 10),
                date_end: new Date().toISOString().substr(0, 10),
            },
            submitted: false,
            dataEdit: false,
            categories: [],
        };
    },
    async mounted() {
        if (this.quote) {
            this.dataEdit = true;
            this.event = this.quote;
            this.event.date_start = this.event.date_start.substr(0, 10);
            this.event.date_end = this.event.date_end.substr(0, 10);
        }
        this.getCategories();
    },
    computed: {},
    watch: {},
    methods: {
        async getCategories() {
            api.get(`/categories`)
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.id &&
                    this.event.quote_number &&
                    this.event.category_id &&
                    this.event.first_name &&
                    this.event.last_name &&
                    this.event.email &&
                    this.event.phone &&
                    this.event.house_number &&
                    this.event.date_start &&
                    this.event.date_end &&
                    this.event.zipcode
                ) {
                    const quote = {
                        ...this.event,
                    };
                    this.setLoading(true);

                    api.put("/quotes/" + this.event.id, quote)
                        .then(async ({ data }) => {
                            toast.success("Updated quote successfully.");
                            this.setQuote(data);
                            this.$router.push(
                                `/quote/${data.id}/edit/products`
                            );
                        })
                        .catch(({ response: { data, status } }) => {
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
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.quote_number &&
                    this.event.category_id &&
                    this.event.first_name &&
                    this.event.last_name &&
                    this.event.email &&
                    this.event.phone &&
                    this.event.house_number &&
                    this.event.date_start &&
                    this.event.date_end &&
                    this.event.zipcode
                ) {
                    const quote = {
                        ...this.event,
                    };

                    this.setLoading(true);

                    api.post("/quotes", quote)
                        .then(async ({ data }) => {
                            toast.success("Created quote successfully.");
                            this.setQuote(data);
                            this.$router.push(
                                `/quote/${data.id}/edit/products`
                            );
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
                            this.setLoading(false);
                        });
                }
            }
        },
    },
    components: {},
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
                                    Information
                                </b-card-title>
                                <p class="text-muted">Quote Information</p>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3">
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="quote_number"
                                            class="form-label"
                                        >
                                            Quote Number *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.quote_number"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.quote_number,
                                                }"
                                                id="quote_number"
                                                name="quote_number"
                                                type="text"
                                                placeholder="Quote Number"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="category_id"
                                            class="form-label"
                                        >
                                            Category *
                                        </label>
                                        <div>
                                            <b-form-select
                                                v-model="event.category_id"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.category_id,
                                                }"
                                                id="category_id"
                                                name="category_id"
                                                placeholder="Select Category"
                                            >
                                                <template #first>
                                                    <b-form-select-option
                                                        :value="null"
                                                        disabled
                                                    >
                                                        Please select one
                                                    </b-form-select-option>
                                                </template>

                                                <b-form-select-option
                                                    v-for="category in categories"
                                                    :key="category.id"
                                                    :value="category.id"
                                                >
                                                    {{ category.name }}
                                                </b-form-select-option>
                                            </b-form-select>
                                        </div>
                                    </b-col>
                                </b-row>
                                <b-row class="mb-3">
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="date_start"
                                            class="form-label"
                                        >
                                            Date Start *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.date_start"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.date_start,
                                                }"
                                                id="date_start"
                                                name="date_start"
                                                type="date"
                                                placeholder="Date Start"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="date_end"
                                            class="form-label"
                                        >
                                            Date End *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.date_end"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.date_end,
                                                }"
                                                id="date_end"
                                                name="date_end"
                                                type="date"
                                                placeholder="Date End"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                </b-row>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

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
                                    Customer
                                </b-card-title>
                                <p class="text-muted">Customer Information</p>
                            </b-col>
                            <b-col xxl="8">
                                <b-row class="mb-3">
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="first_name"
                                            class="form-label"
                                        >
                                            First Name *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.first_name"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.first_name,
                                                }"
                                                id="first_name"
                                                name="first_name"
                                                type="text"
                                                placeholder="First Name"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="last_name"
                                            class="form-label"
                                        >
                                            Last Name *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.last_name"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.last_name,
                                                }"
                                                id="last_name"
                                                name="last_name"
                                                type="text"
                                                placeholder="Last Name"
                                            ></b-form-input>
                                        </div>
                                    </b-col>

                                    <b-col md="6" class="mb-3">
                                        <label for="email" class="form-label">
                                            Email *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.email"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.email,
                                                }"
                                                id="email"
                                                name="email"
                                                type="email"
                                                placeholder="Email"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                    <b-col md="6" class="mb-3">
                                        <label for="phone" class="form-label">
                                            Phone *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.phone"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.phone,
                                                }"
                                                id="phone"
                                                name="phone"
                                                type="text"
                                                placeholder="Phone"
                                            ></b-form-input>
                                        </div>
                                    </b-col>

                                    <b-col md="6" class="mb-3">
                                        <label
                                            for="house_number"
                                            class="form-label"
                                        >
                                            House Number *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.house_number"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.house_number,
                                                }"
                                                id="house_number"
                                                name="house_number"
                                                type="text"
                                                placeholder="House Number"
                                            ></b-form-input>
                                        </div>
                                    </b-col>
                                    <b-col md="6" class="mb-3">
                                        <label for="zipcode" class="form-label">
                                            Zipcode *
                                        </label>
                                        <div>
                                            <b-form-input
                                                v-model="event.zipcode"
                                                :class="{
                                                    'is-invalid':
                                                        submitted &&
                                                        !event.zipcode,
                                                }"
                                                id="zipcode"
                                                name="zipcode"
                                                type="text"
                                                placeholder="Zipcode"
                                            ></b-form-input>
                                        </div>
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
                {{ this.dataEdit ? "Update" : "Submit" }}
            </b-button>
        </div>
    </b-form>
</template>
