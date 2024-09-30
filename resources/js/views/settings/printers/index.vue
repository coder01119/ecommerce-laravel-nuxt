<script>
import { SimpleBar } from "simplebar-vue3";
import { toast } from "vue3-toastify";

import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import delete_modal from "../../../components/delete_modal.vue";
import api from "../../../utils/api";

export default {
    data() {
        return {
            title: "Printers",
            items: [
                {
                    text: "Settings",
                    href: "/settings",
                },
                {
                    text: "Printers",
                    href: "/settings/printers",
                },
            ],
            printers: [],
            selectedPrinter: null,
        };
    },
    async mounted() {
        if (this.$store.state.printersStore.printers.length == 0) {
            await this.$store.dispatch("printersStore/printers");
        }

        this.printers = this.$store.state.printersStore.printers;
        this.selectedPrinter = this.$store.state.printersStore.defaultPrinter;
    },
    computed: {},
    watch: {
        selectedPrinter: {
            handler(newPrinter) {
                this.$store.dispatch(
                    "printersStore/setDefaultPrinter",
                    newPrinter
                );
            },
            immediate: true,
        },
    },
    created() {},
    methods: {},
    components: {
        Layout,
        PageHeader,
        SimpleBar,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row class="justify-content-start">
            <b-col :xxl="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row class="mt-2">
                            <select
                                class="form-select"
                                v-model="selectedPrinter"
                            >
                                <option value="0">
                                    Select printer for order handling
                                </option>
                                <option
                                    v-for="printer in printers"
                                    :key="printer.deviceId"
                                    :value="printer.deviceId"
                                    :selected="
                                        printer.deviceId == selectedPrinter
                                    "
                                >
                                    {{ printer.name }}
                                </option>
                            </select>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>
</template>
