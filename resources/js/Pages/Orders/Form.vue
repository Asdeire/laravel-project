<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    employees: Array,
    tables: Array,
    dishes: Array,
});

const form = useForm({
    employee_id: '',
    table_id: '',
    dish_id: '',
    quantity: 1,
    unit_price: '',
});

const submit = () => {
    form.post('/orders');
};
</script>

<template>
    <Head title="Create Order" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Order</h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit" class="space-y-6">
                            
                            <!-- Employee -->
                            <div>
                                <label for="employee_id" class="block text-sm font-medium text-gray-700">Employee</label>
                                <select id="employee_id" v-model="form.employee_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option disabled value="">Select an employee</option>
                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                </select>
                                <div v-if="form.errors.employee_id" class="text-red-500 text-sm mt-1">{{ form.errors.employee_id }}</div>
                            </div>

                            <!-- Table -->
                            <div>
                                <label for="table_id" class="block text-sm font-medium text-gray-700">Table</label>
                                <select id="table_id" v-model="form.table_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option disabled value="">Select a table</option>
                                    <option v-for="table in tables" :key="table.id" :value="table.id">Table {{ table.number }}</option>
                                </select>
                                <div v-if="form.errors.table_id" class="text-red-500 text-sm mt-1">{{ form.errors.table_id }}</div>
                            </div>

                            <!-- Dish -->
                            <div>
                                <label for="dish_id" class="block text-sm font-medium text-gray-700">Dish</label>
                                <select id="dish_id" v-model="form.dish_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option disabled value="">Select a dish</option>
                                    <option v-for="dish in dishes" :key="dish.id" :value="dish.id">{{ dish.name }}</option>
                                </select>
                                <div v-if="form.errors.dish_id" class="text-red-500 text-sm mt-1">{{ form.errors.dish_id }}</div>
                            </div>

                            <!-- Quantity -->
                            <div>
                                <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" id="quantity" v-model="form.quantity" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <div v-if="form.errors.quantity" class="text-red-500 text-sm mt-1">{{ form.errors.quantity }}</div>
                            </div>

                            <!-- Unit Price -->
                            <div>
                                <label for="unit_price" class="block text-sm font-medium text-gray-700">Unit Price</label>
                                <input type="number" step="0.01" id="unit_price" v-model="form.unit_price" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <div v-if="form.errors.unit_price" class="text-red-500 text-sm mt-1">{{ form.errors.unit_price }}</div>
                            </div>

                            <div class="flex items-center justify-end space-x-4">
                                <Link href="/orders" class="text-gray-600 hover:text-gray-900">Cancel</Link>
                                <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500 disabled:opacity-50">
                                    Create Order
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
