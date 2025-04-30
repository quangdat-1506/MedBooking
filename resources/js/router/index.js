import { createRouter, createWebHistory } from "vue-router";
import Home from "../components/Home.vue";
import About from "../components/About.vue";

// import Vue from "vue";
// import VueRouter from "vue-router";
// import adminRoutes from "./admin";

// Vue.use(VueRouter);

const routes = [
    { path: "/", component: Home },
    { path: "/about", component: About },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Kiểm tra quyền admin
// router.beforeEach((to, from, next) => {
//     if (to.matched.some((record) => record.meta.requiresAdmin)) {
//         // Kiểm tra xem người dùng có quyền admin không
//         const isAdmin = localStorage.getItem("user_role") === "admin";
//         if (!isAdmin) {
//             next({ name: "home" });
//         } else {
//             next();
//         }
//     } else {
//         next();
//     }
// });
export default router;
