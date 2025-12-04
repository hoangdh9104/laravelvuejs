<template>
    <div>
        <Menu></Menu>
        <h1 class="text-lg text-center">Management Categories</h1>
        <div v-if="loading" class="text-center text-blue-600">Loading categorries...</div>
        <div v-else>
            <button @click="openModal(null)" class="bg-teal-500 text-white px-4 py-2 rounded mb-4">
                Add Category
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
                    <tr v-for="category in categories" :key="category.id">
                        <td>{{ category.id }}</td>
                        <td>{{ category.name }}</td>
                        <td>{{ category.description }}</td>
                        <td>
                            <button @click="openModal(category)" class="text-teal-500 hover:text-teal-700">Edit</button>
                            |
                            <button @click="deleteModal(category.id)"
                                class="text-red-500 hover:text-red-700">Delete</button>
                        </td>
                    </tr>

                </tbody>
            </table>
            <div v-if="isModalOpen" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center">
                <div class="bg-white p-6 rounded shadow-lg w-1/3">
                    <h2 class="text-xl font-semibold mb-4">{{ isEditing ? 'Edit Category' : 'Add Category' }}</h2>

                    <form @submit.prevent="handleSubmit">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-semibold">Name</label>
                            <input type="text" id="name" v-model="form.name"
                                class="w-full p-2 border border-gray-300 rounded" placeholder="Category Name"
                                required />
                        </div>

                        <div class="mb-4">
                            <label for="description" class="block text-sm font-semibold">Description</label>
                            <input type="text" id="description" v-model="form.description"
                                class="w-full p-2 border border-gray-300 rounded" placeholder="Category Description" />
                        </div>

                        <div class="flex justify-end">
                            <button type="button" @click="closeModal" class="mr-4 text-gray-500">Cancel</button>
                            <button type="submit" class="bg-teal-500 text-dark px-4 py-2 rounded">
                                {{ isEditing ? 'Save Changes' : 'Add Category' }}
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
            categories: [],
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
        this.fetchCategories(); // Fetch categories when the component is mounted
    },
    methods: {

        async fetchCategories() {
            try {
                const response = await axios.get("http://laravelvuejs.test/api/categories");
                this.categories = response.data;
                console.log(this.categories);
            } catch (error) {
                console.error("Error fetching categories: ", error);
                this.error = "Failed to load categories. Pls try again later.";
            } finally {
                this.loading = false;
            }
        },
        async handleSubmit() {
            try {
                if (this.isEditing) {
                    await this.updateCategory();
                } else {
                    await this.addCategory();
                }
                await this.fetchCategories(); // Đồng bộ lại danh sách
                this.closeModal();
            } catch (error) {
                console.error("Error submitting: ", error);
                alert('Failed to submit category');
            }
        },
        async updateCategory() {
            try {
                const response = await axios.put(`http://laravelvuejs.test/api/categories/${this.form.id}`, this.form);
                const index = this.categories.findIndex(category => category.id === this.form.id);
                if (index !== -1) {
                    // Sử dụng splice để thay thế phần tử
                    this.categories.splice(index, 1, response.data);
                    alert("Category updated successfully");
                } else {
                    alert("Category not found in list");
                }
            } catch (error) {
                console.error("Error updating category: ", error);
                alert('Failed to update category');
            }
        },
        async addCategory() {
            try {
                const response = await axios.post('http://laravelvuejs.test/api/categories', this.form);
                this.categories.push(response.data);
                // alert("Category added successfully");
            } catch (error) {
                console.error("Error adding category: ", error);
                // alert('Failed to add category');
            }
        },
        openModal(category) {
            if (category) {
                this.isEditing = true;
                this.form = { ...category };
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
                    await axios.delete(`http://laravelvuejs.test/api/categories/${id}`);
                    this.categories = this.categories.filter(category => category.id !== id);
                    alert("Category deleted successfully");
                }
            } catch (error) {
                console.error("Error deleting category: ", error);
                alert('Failed to delete category');
            }
        },

    },

}
</script>

<style lang="scss" scoped></style>