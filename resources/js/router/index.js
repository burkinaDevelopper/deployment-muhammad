import { createRouter , createWebHashHistory} from "vue-router";
import salat from "../components/salat.vue";
import donate from "../components/donate.vue";


const routes = [
    {
        path: '',
        name: 'salat',
        component: salat
    },
    {
        path: '/donate',
        name: 'donate',
        component: donate
    }
];

export default createRouter ({
    history: createWebHashHistory(),
    routes
})