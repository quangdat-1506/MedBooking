import { createApp } from "vue";
import AdminApp from "./components/admin/AdminApp.vue";
import { createRouter, createWebHistory } from "vue-router";
import AdminLayout from "./components/admin/layout/adminLayout.vue";
import EventBus from "./services/event-bus";

import Dashboard from "./components/admin/dashboard/Dashboard.vue";
import DepartmentList from "./components/admin/departments/DepartmentList.vue";
import DepartmentDetail from "./components/admin/departments/DepartmentDetail.vue";
import DoctorList from "./components/admin/doctors/DoctorList.vue";
import DoctorForm from "./components/admin/doctors/DoctorForm.vue";
import AppointmentList from "./components/admin/appointments/AppointmentList.vue";
import AppointmentDetail from "./components/admin/appointments/AppointmentDetail.vue";
import TestimonialList from "./components/admin/testimonials/TestimonialList.vue";
import FaqList from "./components/admin/faqs/FaqList.vue";
import UserList from "./components/admin/users/UserList.vue";

// Định nghĩa router cho admin
const routes = [
    {
        path: "/admin",
        component: AdminLayout,
        meta: { requiresAuth: true, requiresAdmin: true },
        children: [
            {
                path: "",
                redirect: "/admin/dashboard",
            },
            {
                path: "dashboard",
                component: Dashboard,
                name: "admin.dashboard",
            },
            {
                path: "departments",
                component: DepartmentList,
                name: "admin.departments",
            },
            {
                path: "departments/:id",
                component: DepartmentDetail,
                name: "admin.departments.detail",
            },
            {
                path: "doctors",
                component: DoctorList,
                name: "admin.doctors",
            },
            {
                path: "doctors/create",
                component: DoctorForm,
                name: "admin.doctors.create",
            },
            {
                path: "doctors/:id/edit",
                component: DoctorForm,
                name: "admin.doctors.edit",
                props: true,
            },
            {
                path: "appointments",
                component: AppointmentList,
                name: "admin.appointments",
            },
            {
                path: "appointments/:id",
                component: AppointmentDetail,
                name: "admin.appointments.detail",
                props: true,
            },
            {
                path: "testimonials",
                component: TestimonialList,
                name: "admin.testimonials",
            },
            {
                path: "faqs",
                component: FaqList,
                name: "admin.faqs",
            },
            {
                path: "users",
                component: UserList,
                name: "admin.users",
            },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

const app = createApp(AdminApp);
app.use(EventBus);
app.use(router);
app.mount("#admin-app");
