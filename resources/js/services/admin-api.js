import axios from "axios";

const apiClient = axios.create({
    baseURL: "/api",
    withCredentials: true,
    headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
    },
});

export default {
    // DEPARTMENT METHODS
    async getDepartments() {
        const res = await apiClient.get("/admin/departments");
        return res.data;
    },

    async getDepartmentCount() {
        const res = await apiClient.get("/admin/departments/count");
        return { data: { count: res.data.count || 0 } };
    },

    // DASHBOARD METHODS
    async getDashboardStats() {
        try {
            const [statsRes, countRes] = await Promise.all([
                apiClient.get("/admin/dashboard/stats"),
                this.getDepartmentCount(),
            ]);

            return {
                data: {
                    stats: {
                        ...statsRes.data?.stats,
                        departments: countRes.data.count,
                    },
                    recentAppointments: statsRes.data?.recentAppointments || [],
                },
            };
        } catch (error) {
            console.error("API Error:", error);
            return this.getMockDashboardStats();
        }
    },

    getMockDashboardStats() {
        return {
            data: {
                stats: {
                    doctors: 0,
                    appointments: 0,
                    users: 0,
                    departments: 0,
                },
                recentAppointments: [],
            },
        };
    },
};
