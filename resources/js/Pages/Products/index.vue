<template>
    <div>
        <!-- <Dashboard></Dashboard>s -->
        <Menu></Menu>
        <h1 class="text-lg text-center">Management Products</h1>
        <button @click="openProductModal()" class="bg-teal-500 text-white px-4 py-2 rounded mb-4">
            Add product
        </button>
        <div v-if="loading"  class="text-center text-blue-600">Loading Products</div>
        <div v-else>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="product in products" :key="product.id" class="border rounded-lg p-4 shadow-lg">
                        <img :src="product.img_url" alt="Product image" class="w-full h-48 object-cover mb-4">
                        <h2 class="text-xl font-semibold">{{ product.name }}</h2>
                        <p class="text-sm text-gray-600">{{ product.description }}</p>
                        <div class="mt-4">
                            <p class="font-bold text-teal-500">{{ product.price }}</p>
                            <p class="text-gray-500">Category: {{ product.category?.name }}</p>
                            <p class="text-gray-500">Brand: {{ product.brand?.name }}</p>
                        </div>
                        <!-- Edit Button -->
                        <button @click="openProductModal(product)" class="bg-yellow-500 text-dark px-4 py-2 rounded">
                            Edit
                        </button>
                        <!-- Delete Button -->
                        <button @click="deleteProduct(product.id)" class="bg-red-500 text-white px-4 py-2 rounded">
                            Delete
                        </button>
                        <div class="mt-4">
                            <button @click="addToCart(product)" class="bg-teal-500 text-dark px-4 py-2 rounded">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>

    </div>
</template>

<script>
import axios from 'axios';
import Dashboard from '../Dashboard.vue';
import Menu from '../Includes/Menu.vue';

export default {
    components: {
        Menu,
        axios
    },
    data() {
        return {
            products: [],
            brands: [],
            categories: [],
            loading: true,
            error: null,
            isModalOpen: false,
            isEditing: false,
            form: {
                id: null,
                name: '',
                img_url: '',
                description: '',
                price: null,
                brand_id: null,
                category_id: null,
            },
        }
    },
    mounted() {
        this.fetchProducts(); // Hiển thị products khi componennt được mounted,
        this.fetchBrands();
        this.fetchCategories();
    },
    methods: {
        async fetchProducts() {
            try {
                const reponse = await axios.get("http://laravelvuejs.test/api/products");
                this.products = reponse.data;
                console.log(this.products);
            } catch (error) {
                console.error("Error fetching products: ", error);
                this.error = "Failed to load products. Please try again later.";
            } finally {
                this.loading = false;
            }
        },
        async fetchBrands() {
            try {
                const response = await axios.get("http://laravelvuejs.test/api/brands");
                this.brands = response.data;
            } catch (error) {
                console.error("Error fetching brands: ", error);
            }
        }
    }
}
</script>

<style lang="scss" scoped></style>