require('./bootstrap');
import { createApp, VueElement } from "vue";
import router from "./router";
import salat from "./components/salat.vue";
import VueSocialSharing from 'vue-social-sharing';
import Vue3autocounter from 'vue3-autocounter';
import 'flag-icons/css/flag-icons.min.css';


createApp({
    components: {
        salat
    }
})
.use(router)
.use(VueSocialSharing)
.use(Vue3autocounter)
.mount(app);