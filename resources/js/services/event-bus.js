import { reactive } from "vue";

const listeners = reactive({});

export default {
    install(app) {
        app.config.globalProperties.$eventBus = {
            $on(event, callback) {
                if (!listeners[event]) {
                    listeners[event] = [];
                }
                listeners[event].push(callback);
            },
            $emit(event, ...args) {
                if (listeners[event]) {
                    listeners[event].forEach((cb) => cb(...args));
                }
            },
            $off(event, callback) {
                if (listeners[event]) {
                    const index = listeners[event].indexOf(callback);
                    if (index > -1) {
                        listeners[event].splice(index, 1);
                    }
                }
            },
        };
    },
};
