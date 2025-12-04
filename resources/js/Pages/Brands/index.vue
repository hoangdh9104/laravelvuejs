<template>
    <div>
        <Menu></Menu>
        <h1 class="text-lg text-center">Management Brands</h1>
        <div v-if="loading" class="text-center text-blue-600">Loading brands...</div>
        <div v-else>
            <button @click="openModal(null)" class="bg-teal-500 text-white px-4 py-2 rounded mb-4">
                Add brand
            </button>
            <table class="table-auto w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="brand in brands" :key="brand.id">
                        <td>{{ brand.id }}</td>
                        <td>{{ brand.name }}</td>
                        <td>{{ brand.description }}</td>
                        <td>
                            <button @click="openModal(brand)" class="text-teal-500 hover:text-teal-700">Edit</button>
                            |
                            <button @click="deleteModal(brand.id)"
                                class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>

                </tbody>
            </table>
            <div v-if="isModalOpen" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center">
                <div class="bg-white p-6 rounded shadow-lg w-1/3">
                    <h2 class="text-xl font-semibold mb-4">{{ isEditing ? 'Edit Brand' : 'Add Brand' }}</h2>

                    <form @submit.prevent="handleSubmit">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-semibold">Name</label>
                            <input type="text" id="name" v-model="form.name"
                                class="w-full p-2 border border-gray-300 rounded" placeholder="Brand Name"
                                required />
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-semibold">Description</label>
                            <input type="text" id="description" v-model="form.description"
                                class="w-full p-2 border border-gray-300 rounded" placeholder="Brand Description" />
                        </div>

                        <div class="flex justify-end">
                            <button type="button" @click="closeModal" class="mr-4 text-gray-500">Cancel</button>
                            <button type="submit" class="bg-teal-500 text-dark px-4 py-2 rounded">
                                {{ isEditing ? 'Save Changes' : 'Add Brand' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import Menu from '../Includes/Menu.vue';

export default {
    components: {
        Menu
    },
    data() {
        return {
            brands: [],
            loading: true,
            error: null,
            isModalOpen: false,
            isEditing: false,
            form: {
                id: null,
                name: '',
                description: '',
            },
        };
    },
    mounted() {
        this.fetchBrands(); // Fetch Brands when the component is mounted
    },
    methods: {

        async fetchBrands() {
            try {
                const response = await axios.get("http://laravelvuejs.test/api/brands");
                this.brands = response.data;
                console.log(this.brands);
            } catch (error) {
                console.error("Error fetching brands: ", error);
                this.error = "Failed to load brands. Pls try again later.";
            } finally {
                this.loading = false;
            }
        },
        async handleSubmit() {
            try {
                if (this.isEditing) {
                    await this.updateBrand();
                } else {
                    await this.addBrand();
                }
                await this.fetchBrands(); // Đồng bộ lại danh sách
                this.closeModal();
            } catch (error) {
                console.error("Error submitting: ", error);
                alert('Failed to submit brand');
            }
        },
        async updateBrand() {
            try {
                const response = await axios.put(`http://laravelvuejs.test/api/brands/${this.form.id}`, this.form);
                const index = this.brands.findIndex(category => category.id === this.form.id);
                if (index !== -1) {
                    // Sử dụng splice để thay thế phần tử
                    this.brands.splice(index, 1, response.data);
                    alert("Brand updated successfully");
                } else {
                    alert("Brand not found in list");
                }
            } catch (error) {
                console.error("Error updating brand: ", error);
                alert('Failed to update brand');
            }
        },
        async addBrand() {
            try {
                const response = await axios.post('http://laravelvuejs.test/api/brands', this.form);
                this.brands.push(response.data);
                // alert("Category added successfully");
            } catch (error) {
                console.error("Error adding brand: ", error);
                // alert('Failed to add category');
            }
        },
        openModal(brand) {
            if (brand) {
                this.isEditing = true;
                this.form = { ...brand };
            } else {
                this.isEditing = false;
                this.form = { id: null, name: '', description: '' };
            }
            this.isModalOpen = true;
        },
        closeModal() {
            this.isModalOpen = false;
        },
        async deleteModal(id) {
            try {
                if (confirm("Do u want to delete?")) {
                    await axios.delete(`http://laravelvuejs.test/api/brands/${id}`);
                    this.brands = this.brands.filter(brand => brand.id !== id);
                    alert("Brand deleted successfully");
                }
            } catch (error) {
                console.error("Error deleting brand: ", error);
                alert('Failed to delete brand');
            }
        },

    },

}
</script>

<style lang="scss" scoped></style>