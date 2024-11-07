import axios from "axios";

const buzApi = axios.create({
    baseURL: "https://api.boekuwzending.com",
});

buzApi.interceptors.request.use(async function (config) {
    await axios
        .post("https://api.boekuwzending.com/token", {
            client_id: import.meta.env.VITE_APP_BUZ_CLIENT_ID,
            client_secret: import.meta.env.VITE_APP_BUZ_CLIENT_SECRET,
            grant_type: "client_credentials",
        })
        .then((value) => {
            if (value && value?.access_token) {
                config.headers.Authorization = `Bearer ${value?.access_token}`;
            }
        })
        .catch((error) => {
            console.log(error);
        });

    return config;
});

export default buzApi;
