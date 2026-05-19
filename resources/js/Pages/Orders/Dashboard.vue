<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head title="Orders Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="bg-blue-100 p-6 rounded-lg shadow">
                                <h3 class="text-lg font-bold text-blue-800">Total Orders</h3>
                                <p class="text-4xl mt-4 font-extrabold text-blue-900">{{ stats.total_orders }}</p>
                            </div>
                            <div class="bg-green-100 p-6 rounded-lg shadow">
                                <h3 class="text-lg font-bold text-green-800">New Orders</h3>
                                <p class="text-4xl mt-4 font-extrabold text-green-900">{{ stats.new_orders }}</p>
                            </div>
                            <div class="bg-purple-100 p-6 rounded-lg shadow">
                                <h3 class="text-lg font-bold text-purple-800">Total Revenue</h3>
                                <p class="text-4xl mt-4 font-extrabold text-purple-900">${{ stats.total_revenue }}</p>
                            </div>
                        </div>

                        <div class="mt-8 flex space-x-4">
                            <Link href="/orders" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700">View All Orders</Link>
                            <Link href="/orders/create" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">Create New Order</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
