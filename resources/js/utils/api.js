import axios from "axios";
import router from "./../routes";

const api = axios.create({
    baseURL: "/api",
});

api.interceptors.response.use(
    (response) => {
        return response;
    },
    (error) => {
        if (error.response.status === 401) {
            sessionStorage.clear();
            router.push("/login");
            console.error("Unauthorized request!");
        }
        return Promise.reject(error);
    }
);

export default api;
