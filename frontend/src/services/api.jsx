import axios from "axios";

const api = axios.create({
    baseURL: "http://localhost/gestion-bibliotheque/backend/api/"
});

export default api;