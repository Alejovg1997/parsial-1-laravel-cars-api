<script setup>
import { Inertia } from '@inertiajs/inertia';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    maintenance: Object,
    message: String,
});

const title = computed(() => props.maintenance ? `Mantenimiento #${props.maintenance.id}` : 'Mantenimiento');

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
    <Head :title="title" />

    <AppLayout :title="title">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">MANTENIMIENTO #{{ props.maintenance ? props.maintenance.id : '' }}</h2>
                <Link :href="route('maintenances.index')" class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-700">Ver lista de mantenimientos</Link>
            </div>
        </template>

        <div class="py-12">
            <div v-if="!props.maintenance" class="max-w-3xl mx-auto sm:px-6 lg:px-8 text-gray-600">Cargando mantenimiento…</div>

            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div v-if="props.maintenance" class="bg-white shadow sm:rounded-lg p-6">
                    <div v-if="props.message" class="mb-4 text-green-600">{{ props.message }}</div>

                    <div class="flex flex-col md:flex-row md:items-start gap-6">
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">{{ props.maintenance.maintenance_type || 'Mantenimiento' }}</h3>
                            <p class="text-sm text-gray-600">{{ props.maintenance.maintenance_description || '—' }}</p>

                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <div class="text-xs font-semibold text-gray-500">Auto</div>
                                    <div class="text-sm text-gray-800">
                                        <a v-if="props.maintenance.car" :href="route('cars.show', props.maintenance.car.id)" class="text-blue-600 hover:underline">{{ props.maintenance.car.brand }} {{ props.maintenance.car.model }} ({{ props.maintenance.car.year }})</a>
                                        <span v-else class="text-gray-600">—</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs font-semibold text-gray-500">Fecha</div>
                                    <div class="text-sm text-gray-800">{{ formatDate(props.maintenance.maintenance_date) }}</div>
                                </div>

                                <div>
                                    <div class="text-xs font-semibold text-gray-500">Costo</div>
                                    <div class="text-sm text-gray-800">{{ formatCurrency(props.maintenance.maintenance_cost) }}</div>
                                </div>

                                <div>
                                    <div class="text-xs font-semibold text-gray-500">Mecánico</div>
                                    <div class="text-sm text-gray-800">{{ props.maintenance.mechanic_name || '—' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="w-full md:w-48">
                            <div class="p-4 border rounded-lg bg-gray-50 text-center">
                                <div class="text-xs font-semibold text-gray-500">Estado</div>
                                <div class="mt-3">
                                    <span v-if="props.maintenance.is_completed" class="inline-flex items-center px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Completado</span>
                                    <span v-else class="inline-flex items-center px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                </div>
                                <div class="mt-4 space-y-2">
                                    <Link v-if="props.maintenance" :href="route('maintenances.edit', props.maintenance.id)" class="block px-3 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Editar</Link>
                                    <button v-if="props.maintenance" @click.prevent="deleteMaintenance(props.maintenance.id)" class="w-full px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>