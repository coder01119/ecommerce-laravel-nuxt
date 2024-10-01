// import createPersistedState from "vuex-persistedstate";
import auth from "./modules/auth.store";
import printersStore from "./modules/printers.store";
import { createStore } from "vuex";

export const store = createStore({
    // plugins: [createPersistedState()],
    modules: {
        printersStore,
        auth,
    },
});
