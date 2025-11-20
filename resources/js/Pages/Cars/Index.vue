<script setup>
import {Head, Link} from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import { ref, nextTick } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
// Ziggy routes are provided globally via the `@routes` Blade directive (see resources/views/app.blade.php)
// so we don't need to import Ziggy here. Use the global `route()` helper.







const props = defineProps({
    maintenances: Array,
    cars: Array,
    message: String,
    search: String,
});

const search = ref(props.search ?? '');
const searchInput = ref(null);
let searchTimeout = null;
const onSearchInput = () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        Inertia.get(route('cars.index'), { search: search.value }, { preserveState: true, replace: true });
    }, 350);
};

const onClear = () => {
    if (!search.value) return;
    search.value = '';
    Inertia.get(route('cars.index'), {}, { preserveState: true, replace: true });
    nextTick(() => searchInput.value?.focus());
};

const onSearchEnter = () => {
    if (searchTimeout) { clearTimeout(searchTimeout); searchTimeout = null; }
    Inertia.get(route('cars.index'), { search: search.value }, { preserveState: true, replace: true });
};

const destroy = (id) => {
    if (! confirm('¿Estás seguro que deseas eliminar este carro? Esta acción no se puede deshacer.')) {
        return;
    }

    Inertia.delete(route('cars.destroy', id), {
        onSuccess: () => {
            // Force a reload so the index reflects the deletion
            Inertia.reload();
        },
        onError: (errors) => {
            // Log errors to console for debugging
            console.error('Delete failed', errors);
        }
    });
};
</script>

<template>

    <div class="p-4">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold">Lista de carros</h1>
                <div class="mt-2">
                    <Link :href="route('cars.create')" class="inline-flex items-center text-white bg-gradient-to-br from-purple-600 to-blue-500 hover:from-purple-700 hover:to-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-md text-sm px-4 py-2.5">Ingresar nuevo auto +</Link>
                    <Link :href="route('maintenances.index')" class="relative inline-flex items-center justify-center p-0.5 ml-3 overflow-hidden text-sm font-medium text-heading rounded-base group bg-gradient-to-br from-green-400 to-blue-600 group-hover:from-green-400 group-hover:to-blue-600 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-green-200 dark:focus:ring-green-800"> <span class=" relative px-4 py-2.5 transition-all ease-in duration-75 bg-neutral-primary-soft rounded-base group-hover:bg-transparent group-hover:dark:bg-transparent leading-5"> Ver mantenimientos </span> </Link>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input
                    type="search"
                    placeholder="Buscar carros (marca, modelo, barcode)..."
                    v-model="search"
                    @input="onSearchInput"
                    @keydown.enter.prevent="onSearchEnter"
                    ref="searchInput"
                    class="block w-72 border border-gray-300 rounded-md px-3 py-2"
                />
                <button v-if="search" @click.prevent="() => { onClear(); nextTick(() => searchInput.value?.focus()); }" class="px-3 py-2 bg-gray-100 border rounded text-sm">Limpiar</button>
            </div>
        </div>

        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200">marca</th>
                    <th class="py-2 px-4 border-b border-gray-200">modelo</th>
                    
                    <th class="py-2 px-4 border-b border-gray-200">disponibilidad</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-black-500 dark:text-black-300 uppercase tracking-wider">acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="car in cars" :key="car.id">
                    <td class="py-2 px-4 border-b border-gray-200">{{ car.id }}</td>
                    <td class="py-2 px-4 border-b border-gray-200">
                        <a :href="route('cars.show', car.id)" class="text-blue-600 hover:underline">{{ car.brand }}</a>
                    </td>
                    <td class="py-2 px-4 border-b border-gray-200">{{ car.model }}</td>
                    
                    <td class="py-2 px-4 border-b border-gray-200">
                        <span v-if="car.is_available" class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Disponible</span>
                        <span v-else class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Vendido</span>
                    </td>
                    <td class="py-2 px-4 border-b border-gray-200 flex items-center gap-4">
                        <a :href="`/cars/${car.id}`" class="text-blue-600 hover:underline">Ver detalles</a>
                        <a :href="`/cars/${car.id}/edit`" class="text-yellow-600 hover:underline">Editar</a>
                        <button  @click.prevent="destroy(car.id)" class="text-red-600 hover:underline">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>