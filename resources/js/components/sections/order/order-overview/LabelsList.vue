<script>
import axios from "axios";
import { usePrintersStore } from "../../../../store/printers";

export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    methods: {
        async downloadLabels(shipment_id) {
            this.isLoading = true;

            if (!this.printersStore.hasDefaultPrinter()) {
                await this.printersStore.getPrinters();
            }

            let url = `${window.location.protocol}//${window.location.host}/api/shipments/${shipment_id}/download-labels`;

            await axios
                .post("http://127.0.0.1:1337/print", null, {
                    params: {
                        url,
                        printer: this.printersStore.defaultPrinter,
                    },
                    headers: {
                        Authorization: `Bearer ${this.api_key}`,
                    },
                })
                .finally(() => {
                    this.isLoading = false;
                });
        },
    },
    setup() {
        const printersStore = usePrintersStore();

        return { printersStore };
    },
};
</script>

<template>
    <div class="card">
        <div class="card-header">
            <h5>Labels</h5>
        </div>
        <div class="card-body">
            <table class="table-responsive w-100">
                <thead>
                    <th width="35%" class="border p-3">Labels</th>
                    <th class="border p-3">Is return</th>
                    <th class="border p-3">Actions</th>
                </thead>
                <tbody>
                    <tr
                        v-for="shipment of order?.shipments"
                        class="align-items-start"
                        :key="shipment.id"
                    >
                        <td width="35%" class="border p-3">
                            <p
                                class="mb-1"
                                v-for="(label, i) of shipment.labels"
                                :key="i"
                            >
                                {{ label.waybill }}
                            </p>
                        </td>
                        <td class="border p-3">
                            <span v-if="shipment.is_return">
                                <i class="bi bi-check-lg text-success"></i>
                            </span>
                        </td>
                        <td class="border p-3">
                            <b-link
                                class="dropdown-item remove-item-btn"
                                @click="downloadLabels(shipment.id)"
                                href="javascript: void(0);"
                                ><i class="bi bi-download"></i>
                            </b-link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
