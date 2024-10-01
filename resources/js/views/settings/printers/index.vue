<script>
import { SimpleBar } from "simplebar-vue3";

import Layout from "../../../layouts/main.vue";
import PageHeader from "../../../components/page-header.vue";
import { usePrintersStore } from "../../../store/printers";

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
        if (!this.printersStore.printers.length) {
            await this.printersStore.getPrinters();
        }

        this.printers = this.printersStore.printers;
        this.selectedPrinter = this.printersStore.defaultPrinter;
    },
    watch: {
        selectedPrinter: {
            handler(newPrinter) {
                this.printersStore.setDefaultPrinter(newPrinter);
            },
            immediate: true,
        },
    },
    setup() {
        const printersStore = usePrintersStore();

        return { printersStore };
    },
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
                                <option value="0" selected>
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
