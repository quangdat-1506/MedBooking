import axios from "axios";

const apiClient = axios.create({
    baseURL: "/api/admin",
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
    },
});

export default {
    getAll() {
        return apiClient.get("/departments");
    },
    create(department) {
        return apiClient.post("/departments", department);
    },
    update(id, department) {
        return apiClient.put(`/departments/${id}`, department);
    },
    delete(id) {
        return apiClient.delete(`/departments/${id}`);
    },
};
