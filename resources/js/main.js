import { createApp } from "vue";
import App from "./App.vue";
import router from "./router";
import EventBus from "./services/event-bus";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faUser, faHome } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ElementPlus from "element-plus";
import "element-plus/dist/index.css";

library.add(faUser, faHome);

const app = createApp(App);
app.use(ElementPlus);
app.use(EventBus); // Sử dụng như plugin
app.component("font-awesome-icon", FontAwesomeIcon);
app.use(router);
app.mount("#app");
