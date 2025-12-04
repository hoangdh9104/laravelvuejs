import { createRouter, createWebHistory} from 'vue-router' ;
import Categories from './components/Categories.vue';
import Brands from './components/Brands.vue';
import Products from './components/Products.vue';

const routes = [
    {
        path: "/categories",
        component: Categories,
    },
    {
        path: "/brands",
        component: Brands,
    },{
        path: "/products",
        component: Products,
    },
]

const router = createRouter({
    history: createWebHistory(), 
    routes,
});

export default router;