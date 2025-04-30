import { createApp } from "vue";
import { createRouter, createWebHistory } from "vue-router";
// FontAwesome
import { library } from "@fortawesome/fontawesome-svg-core";
import { faBell } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

// Components
import App from "./App.vue";
import UserApp from "/resources/js/components/user/UserApp.vue";
import DashboardApp from "/resources/js/components/admin/dashboard/Dashboard.vue";

// 1. Cấu hình router
const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: "/", component: UserApp },
        { path: "/dashboard", component: DashboardApp },
        // Thêm routes khác tại đây
    ],
});

// 2. Thiết lập FontAwesome
library.add(faBell);

// 3. Khởi tạo app
const app = createApp(App);

// 4. Đăng ký plugins và components
app.use(router);
app.component("font-awesome-icon", FontAwesomeIcon);

// 5. Mount app
app.mount("#app");
