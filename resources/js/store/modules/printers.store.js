import axios from "axios";

export default {
    namespaced: true,
    state: {
        serverActive: false,
        defaultPrinter: localStorage.getItem("default_printer_id") || "",
        printers: [],
    },
    getters: {
        serverActive(state) {
            return state.serverActive;
        },
        printers(state) {
            return state.printers;
        },
        defaultPrinter(state) {
            return state.defaultPrinter;
        },
    },
    mutations: {
        server(state, value) {
            state.serverActive = value;
        },

        printers(state, value) {
            state.printers = value;
        },

        defaultPrinter(state, value) {
            state.defaultPrinter = value;
            localStorage.setItem("default_printer_id", value);
        },
    },
    actions: {
        setDefaultPrinter: ({ commit }, deviceId) => {
            commit("defaultPrinter", deviceId);
        },
        async printers({ commit, state }) {
            await axios
                .get("http://127.0.0.1:1337/printers")
                .then((resp) => {
                    if (!state.defaultPrinter)
                        commit("defaultPrinter", resp.data[0].deviceId);

                    commit("printers", resp.data);
                    commit("server", true);
                })
                .catch((err) => {
                    commit("server", false);
                });
        },
        print: (commit, { pdfUrl, deviceId }) => {
            return new Promise((resolve, reject) => {
                axios
                    .post("http://localhost:1337/print", null, {
                        params: { url: pdfUrl, printer: deviceId },
                    })
                    .then((resp) => {
                        if (resp.data.status == "error") {
                            app.$toast.error(
                                "An error occured while printing, check your printer settings"
                            );
                        } else {
                            app.$toast.success("Printed!");
                        }
                        resolve("success");
                    })
                    .catch((err) => {
                        app.$toast.error(
                            "Looks like your app is not running.<br/>Click to check your app connection!",
                            {
                                onClick: () => {
                                    app.$router.push({
                                        name: "settings_printer",
                                    });
                                },
                            }
                        );
                        reject(err);
                    });
            });
        },
    },
};
