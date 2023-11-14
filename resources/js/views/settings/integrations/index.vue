<script>
import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import { SimpleBar } from "simplebar-vue3";

import { toast } from "vue3-toastify";

import delete_modal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";

import woo_img from "../../../../images/woocommerce-logo.png";

export default {
    data() {
        return {
            title: "Integrations",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Integrations",
                    active: true,
                },
            ],
            woo_img,
            integrations: [],

            submitted: false,
            event: {
                id: null,
                name: "",
                slug: "",
                color: "",
            },
        };
    },
    async mounted() {
        this.getIntegrations();
    },
    computed: {},
    watch: {},
    created() {},
    methods: {
        async getIntegrations() {
            await api
                .get("/integrations")
                .then(({ data }) => {
                    this.integrations = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        //
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.slug &&
                    this.event.color
                ) {
                    const formData = new FormData();

                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    formData.append("color", this.event.color);
                    formData.append("_method", "PUT");

                    // Update category data
                    api.post("/order_statuses/" + this.event.id, formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });

                            this.getOrderStatuses();
                            this.statusModal = false;
                        })
                        .catch(({ response: { data, status } }) => {
                            console.log("Error", data);
                            if (status == 400) {
                                for (let key in data) {
                                    let values = data[key];

                                    // If there are multiple error messages for the current key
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
                            //
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.slug &&
                    this.event.color
                ) {
                    const formData = new FormData();
                    formData.append("name", this.event.name);
                    formData.append("slug", this.event.slug);
                    formData.append("color", this.event.color);

                    // Add customer data
                    api.post("/order_statuses", formData)
                        .then(async ({ data }) => {
                            toast.success("Success.", {
                                autoClose: 3000,
                            });
                            console.log("data", data);
                            this.getOrderStatuses();
                            this.statusModal = false;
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
                            //
                        });
                }
            }
        },
    },
    components: {
        Layout,
        PageHeader,
        SimpleBar,
        delete_modal,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="justify-content-start">
            <b-col md="6">
                <b-card no-body>
                    <b-card-body>
                        <h4>Integrations</h4>
                        <b-row>
                            <b-col sm="6">
                                <div
                                    class="p-4 border border-primary rounded m-3"
                                >
                                    <img :src="woo_img" alt="" class="w-100" />
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col :md="6" class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <b-form
                            class="tablelist-form"
                            autocomplete="off"
                            novalidate
                            @submit.prevent="handleSubmit"
                        >
                            <div class="mb-3">
                                <label for="slug-field" class="form-label">
                                    Name
                                </label>
                                <input
                                    type="text"
                                    id="slug-field"
                                    class="form-control"
                                    placeholder="Enter name"
                                    v-model="event.name"
                                    :class="{
                                        'is-invalid': submitted && !event.name,
                                    }"
                                />
                            </div>
                            <div class="mb-3">
                                <label for="key-field" class="form-label">
                                    Key
                                </label>
                                <input
                                    type="text"
                                    id="key-field"
                                    class="form-control"
                                    placeholder="Enter key"
                                    v-model="event.key"
                                    :class="{
                                        'is-invalid': submitted && !event.key,
                                    }"
                                />
                            </div>
                            <div class="mb-3">
                                <label for="secret-field" class="form-label">
                                    Secret
                                </label>
                                <input
                                    type="text"
                                    id="secret-field"
                                    class="form-control"
                                    placeholder="Enter secret"
                                    v-model="event.secret"
                                    :class="{
                                        'is-invalid': submitted && !event.key,
                                    }"
                                />
                            </div>
                            <div class="mb-3">
                                <label for="secret-field" class="form-label">
                                    Store Url
                                </label>
                                <input
                                    type="text"
                                    id="secret-field"
                                    class="form-control"
                                    placeholder="Enter store url"
                                    v-model="event.secret"
                                    :class="{
                                        'is-invalid': submitted && !event.key,
                                    }"
                                />
                            </div>
                            <div>
                                <div class="hstack gap-2 justify-content-end">
                                    <b-button
                                        type="submit"
                                        variant="success"
                                        id="add-btn"
                                    >
                                        {{ dataEdit ? "Update" : "Add" }}
                                    </b-button>
                                </div>
                            </div>
                        </b-form>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>
</template>
