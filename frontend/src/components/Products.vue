<template>
    <div>
        <h1 style="color: black;">Subscribers Management</h1>
        
        <!-- Category Filter (тепер фільтр по сервісах або статусу) -->
        <div class="filter-container">
            <label for="category-select" class="filter-label">Filter:</label>
            <select
                    id="category-select"
                    v-model="selectedCategory"
                    @change="filterProducts"
                    class="filter-select"
            >
                <option value="">All Subscribers</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                </option>
            </select>
        </div>

        <!-- Subscriber List -->
        <div class="product-container" v-if="filteredProducts.length">
            <div v-for="product in filteredProducts" :key="product.id" class="product-card">
                <!-- Прибрали картинку, бо вона займала місце -->
                <div class="product-info">
                    <h3 class="product-title">{{ product.name }}</h3>
                    <!-- Виводимо Email замість опису -->
                    <p class="product-description"><strong>Email:</strong> {{ product.email }}</p>
                    <div class="product-footer">
                        <!-- Виводимо ID або статус замість ціни -->
                        <span class="product-status">Status: Active</span>
                        <button class="view-btn">View Details</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="loading">No subscribers found...</div>
    </div>
</template>

<script>
import {fetchProducts} from '@/services/products.service.js';
import {fetchCategories} from '@/services/categories.service.js';

export default {
    data() {
        return {
            products: [],
            selectedCategory: '',
            filteredProducts: [],
            categories: [],
        };
    },
    async created() {
        this.categories = await fetchCategories();
        this.products = await fetchProducts();
        this.filteredProducts = this.products; 
    },
    methods: {
        async filterProducts() {
            this.filteredProducts = await fetchProducts(this.selectedCategory);
        }
    }
};
</script>

<style scoped>
/* Робимо заголовок сторінки чорним */
h1 {
    color: #000 !important;
    margin-bottom: 20px;
}

.product-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.product-card {
    background-color: #ffffff;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    border-radius: 12px;
    border: 1px solid #ddd;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
}

.product-info {
    padding: 20px;
}

/* Назва підписника - ЧОРНА */
.product-title {
    font-size: 1.3em;
    font-weight: 800;
    color: #000000 !important;
    margin: 0 0 10px 0;
}

/* Опис (Email) - ЧОРНИЙ */
.product-description {
    font-size: 1em;
    color: #1a1a1a !important;
    line-height: 1.4;
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

/* Статус - ТЕМНИЙ */
.product-status {
    font-size: 0.9em;
    font-weight: bold;
    color: #2c3e50 !important;
}

/* Нова кнопка замість "Add to cart" */
.view-btn {
    padding: 8px 14px;
    background-color: #27ae60;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.view-btn:hover {
    background-color: #219150;
}

.filter-container {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
}

.filter-label {
    font-size: 1.1em;
    margin-right: 10px;
    color: #000 !important;
    font-weight: bold;
}

.filter-select {
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #000;
    background: white;
    color: black;
}

.loading {
    font-size: 1.5em;
    color: #000;
    text-align: center;
    margin-top: 40px;
}
</style>