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
    data: {
        labelStatuses: {
            2: "Created",
            5: "Printed",
            10: "Scanned",
            8: "In transit",
            11: "At customs",
            9: "Delivered",
            12: "At pickup point",
            13: "Picked up",
            14: "Rejected",
            15: "Return in transit",
            16: "Return delivered",
            17: "Missing",
            16: "Cancelled",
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

        getStatusName(status_id) {
            return this.labelStatuses[status_id];
        },

        getLabels() {
            if (this.order?.shipments) {
                let shipments = this.order?.shipments.sort((a, b) => {
                    if (a.is_return < b.is_return) {
                        return -1;
                    } else if (a.is_return > b.is_return) {
                        return 1;
                    }

                    return 0;
                });

                let labels = [];
                shipments.forEach((el) => {
                    labels = [...labels, ...el.labels];
                });

                return labels;
            }

            return [];
        },
    },
    setup() {
        const printersStore = usePrintersStore();

        return { printersStore };
    },
};
</script>

<template>
    <b-card no-body>
        <div class="card-header">
            <h5>Labels</h5>
        </div>
        <div class="card-body">
            <b-tabs pills vertical>
                <b-tab
                    v-for="label of getLabels()"
                    :key="label.id"
                    :title="label.waybill"
                >
                    <b-list-group flush>
                        <b-list-group-item
                            v-for="(status, index) of label.statuses"
                            :key="index"
                            class="d-flex align-items-center border-0"
                        >
                            <div class="me-3 relative">
                                <div
                                    class="bar-line"
                                    v-if="index !== label.statuses.length - 1"
                                ></div>
                                <div class="circle-line"></div>
                            </div>
                            <div>
                                <p class="m-0">
                                    <b>
                                        {{ formatDateYMD(status?.created_at) }}
                                        {{ formatDateHMS(status?.created_at) }}
                                    </b>
                                </p>
                                <span>{{
                                    getStatusName(status.status_id)
                                }}</span>
                            </div>
                        </b-list-group-item>
                    </b-list-group>
                </b-tab>
            </b-tabs>
        </div>
    </b-card>
</template>
