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
                enabled: 1,
                id: null,
                settings: {
                    key: "",
                    secret: "",
                    store_url: "",
                },
                slug: "",
            },
            enabledFlag: true,
            dataEdit: false,
        };
    },
    async mounted() {
        this.getIntegrations();
    },
    computed: {},
    watch: {
        "event.enabled"(newValue, oldValue) {},
        enabledFlag() {
            this.event.enabled = this.enabledFlag ? 1 : 0;
        },
    },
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
        onAddData() {
            this.event = {
                enabled: true,
                id: null,
                settings: {
                    key: "",
                    secret: "",
                    store_url: "",
                },
                slug: "",
            };
            this.dataEdit = false;
        },
        selectIntegration(inte) {
            this.event = inte;
            this.dataEdit = true;
        },
        //
        handleSubmit() {
            this.submitted = true;
            if (
                this.submitted &&
                this.event.name &&
                this.event.slug &&
                this.event.settings.key &&
                this.event.settings.secret &&
                this.event.settings.store_url
            ) {
                const data = {
                    enabled: this.event.enabled,
                    settings: {
                        key: this.event.key,
                        secret: this.event.secret,
                        store_url: this.event.store_url,
                    },
                };

                console.log("___________________", data);

                // // Update category data
                // api.post("/integrations/" + this.event.slug, data)
                //     .then(async ({ data }) => {
                //         toast.success("Success.");

                //         this.getOrderStatuses();
                //         this.statusModal = false;
                //     })
                //     .catch(({ response: { data, status } }) => {
                //         console.log("Error", data);
                //         if (status == 400) {
                //             for (let key in data) {
                //                 let values = data[key];

                //                 // If there are multiple error messages for the current key
                //                 if (values.length > 1) {
                //                     for (let i = 0; i < values.length; i++) {
                //                         toast.error(`[${key}] ${values[i]}`);
                //                     }
                //                 } else {
                //                     toast.error(`[${key}] ${values[0]}`);
                //                 }
                //             }
                //         } else {
                //             toast.error("Server Error");
                //         }
                //     })
                //     .finally(() => {
                //         //
                //     });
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
                        <div
                            class="d-flex justify-content-between align-items-center"
                        >
                            <h4>Integrations</h4>

                            <b-button
                                type="button"
                                variant="primary"
                                class="add-btn"
                                @click="onAddData()"
                            >
                                <i
                                    class="bi bi-plus-circle align-baseline me-1"
                                ></i>
                                Add Integration
                            </b-button>
                        </div>
                        <b-row>
                            <b-col
                                sm="6"
                                class="p-4 border rounded m-3"
                                v-for="integration of integrations"
                                v-on:click="selectIntegration(integration)"
                                :class="{
                                    'border-primary':
                                        integration.slug == event.slug,
                                }"
                            >
                                {{ integration.slug }}
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
            <b-col :md="6" class="m-auto">
                <b-card no-body>
                    <b-card-body>
                        <h4>
                            {{
                                dataEdit
                                    ? "Edit Integration"
                                    : "Add Integration"
                            }}
                        </h4>
                        <b-form
                            class="tablelist-form mt-4 px-3"
                            autocomplete="off"
                            novalidate
                            @submit.prevent="handleSubmit"
                        >
                            <div
                                class="mb-1 d-flex justify-content-start align-items-center gap-2"
                            >
                                <label for="slug-field" class="form-label">
                                    Status
                                </label>
                                <div>
                                    <b-form-checkbox
                                        id="flexSwitchCheckDefault"
                                        switch
                                        inline
                                        class="m-0"
                                        v-model="enabledFlag"
                                    >
                                    </b-form-checkbox>
                                </div>
                            </div>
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
                                <label for="slug-field" class="form-label">
                                    Slug
                                </label>
                                <input
                                    type="text"
                                    id="slug-field"
                                    class="form-control"
                                    placeholder="Enter slug"
                                    v-model="event.slug"
                                    :class="{
                                        'is-invalid': submitted && !event.slug,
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
                                    v-model="event.settings.key"
                                    :class="{
                                        'is-invalid':
                                            submitted && !event.settings.key,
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
                                    v-model="event.settings.secret"
                                    :class="{
                                        'is-invalid':
                                            submitted && !event.settings.key,
                                    }"
                                />
                            </div>
                            <div class="mb-3">
                                <label for="store_url-field" class="form-label">
                                    Store Url
                                </label>
                                <input
                                    type="text"
                                    id="store_url-field"
                                    class="form-control"
                                    placeholder="Enter store url"
                                    v-model="event.settings.store_url"
                                    :class="{
                                        'is-invalid':
                                            submitted &&
                                            !event.settings.store_url,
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
