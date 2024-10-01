import { defineStore } from "pinia";
import axios from "axios";

export const usePrintersStore = defineStore("printers", {
    state: () => ({
        serverActive: false,
        defaultPrinter: localStorage.getItem("default_printer_id") || null,
        printers: [],
    }),
    actions: {
        hasDefaultPrinter() {
            return this.defaultPrinter;
        },
        setDefaultPrinter(deviceId) {
            if (deviceId) {
                this.defaultPrinter = deviceId;
                localStorage.setItem("default_printer_id", deviceId);
            }
        },
        async getPrinters() {
            await axios
                .get("http://127.0.0.1:1337/printers")
                .then((resp) => {
                    if (!this.defaultPrinter)
                        this.defaultPrinter = resp.data[0].deviceId;

                    this.printers = resp.data;
                    this.server = true;
                })
                .catch((err) => {
                    this.server = false;
                });
        },
    },
});
