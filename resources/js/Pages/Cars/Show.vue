<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import {Head} from '@inertiajs/vue3';

const props = defineProps({
    car: Object,
});
</script>

<template>
    <AppLayout title="Detalle de carro">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">DETALLE DE CARRO</h2>
                <a :href="route('cars.index')" class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-700">Ver lista de carros</a>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg">
                    <div class="px-6 py-8">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ car.brand }} {{ car.model }}</h3>
                                <p class="mt-1 text-sm text-gray-600">ID: {{ car.id }} • Año: {{ car.year }}</p>
                            </div>
                            <div>
                                <span v-if="car.is_available" class="inline-flex items-center px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Disponible</span>
                                <span v-else class="inline-flex items-center px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Vendido</span>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-sm text-gray-500">Color</p>
                                <p class="mt-1 text-base font-medium text-gray-900">{{ car.color }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Precio</p>
                                <p class="mt-1 text-base font-medium text-gray-900">${{ car.price }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Código de barras</p>
                                <p class="mt-1 text-base font-medium text-gray-900">{{ car.barcode ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Creado</p>
                                <p class="mt-1 text-base font-medium text-gray-900">{{ new Date(car.created_at).toLocaleString() }}</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <p class="text-sm text-gray-500">Descripción</p>
                            <p class="mt-2 text-sm text-gray-700">Modelo: {{ car.model }} — Marca: {{ car.brand }} — Año: {{ car.year }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>