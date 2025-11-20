<script setup>
import { Inertia } from '@inertiajs/inertia';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, nextTick } from 'vue';

const props = defineProps({
    maintenances: Array,
    cars: Array,
    message: String,
    search: String,
});

const search = ref(props.search ?? '');
let searchTimeout = null;
const searchInput = ref(null);
const onSearchInput = () => {
    if (searchTimeout) clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        Inertia.get(route('maintenances.index'), { search: search.value }, { preserveState: true, replace: true });
    }, 350);
};

const onClear = () => {
    if (!search.value) return;
    search.value = '';
    Inertia.get(route('maintenances.index'), {}, { preserveState: true, replace: true });
};

const focusSearch = () => nextTick(() => searchInput.value?.focus());

const onSearchEnter = () => {
    if (searchTimeout) { clearTimeout(searchTimeout); searchTimeout = null; }
    Inertia.get(route('maintenances.index'), { search: search.value }, { preserveState: true, replace: true });
};

// Helpers
const formatDate = (value) => {
    if (!value) return '—';
    try {
        return new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(new Date(value));
    } catch (e) {
        return value;
    }
};

const formatCurrency = (value) => {
    if (value === null || value === undefined || value === '') return '—';
    const number = Number(value);
    if (Number.isNaN(number)) return value;
    return new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD', maximumFractionDigits: 2 }).format(number);
};

const deleteMaintenance = (id) => {
    if (!confirm('¿Eliminar mantenimiento? Esta acción no se puede deshacer.')) return;
    Inertia.delete(route('maintenances.destroy', id), {
        onSuccess: () => Inertia.reload(),
        onError: (err) => console.error('Delete maintenance error', err),
    });
};
</script>

<template>
    <AppLayout title="Mantenimientos">
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">MANTENIMIENTOS</h2>
                    <Link :href="route('maintenances.create')" class="inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-md text-sm px-3 py-2">Nuevo mantenimiento</Link>
                    <Link :href="route('cars.index')" class="inline-flex items-center text-white bg-gradient-to-br from-purple-600 to-blue-500 hover:from-purple-700 hover:to-blue-600 font-medium rounded-md text-sm px-4 py-2.5">ver lista de carros</Link>
                </div>

                <div class="ml-4 flex items-center gap-2">
                    <input
                        type="search"
                        placeholder="Buscar mantenimientos..."
                        v-model="search"
                        @input="onSearchInput"
                        @keydown.enter.prevent="onSearchEnter"
                        ref="searchInput"
                        class="block w-64 border border-gray-300 rounded-md px-3 py-2"
                    />
                    <button v-if="search" @click.prevent="() => { onClear(); focusSearch(); }" class="px-3 py-2 bg-gray-100 border rounded text-sm">Limpiar</button>
                </div>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <div v-if="message" class="mb-4 text-green-600">{{ message }}</div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Auto</th>
                                
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mecánico</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="m in maintenances" :key="m.id">
                                <td class="px-4 py-2 text-sm text-gray-700">{{ m.id }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ m.car ? m.car.brand + ' ' + m.car.model : '—' }}</td>
                                
                                <td class="px-4 py-2 text-sm text-gray-700">{{ formatDate(m.maintenance_date) }}</td>
                                
                                <td class="px-4 py-2 text-sm text-gray-700">{{ m.mechanic_name ?? '—' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">
                                    <span v-if="m.is_completed" class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Completado</span>
                                    <span v-else class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                </td>
                                
                                <td class="px-4 py-2 text-sm text-gray-700 flex items-center gap-3">
                                    <Link :href="route('maintenances.show', m.id)" class="text-blue-600 hover:underline">Ver</Link>
                                    <Link :href="route('maintenances.edit', m.id)" class="text-yellow-600 hover:underline">Editar</Link>
                                    <button @click.prevent="deleteMaintenance(m.id)" class="text-red-600 hover:underline">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>