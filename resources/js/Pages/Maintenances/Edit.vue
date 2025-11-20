<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    maintenance: Object,
    cars: Array,
    message: String,
});

const form = useForm({
    car_id: props.maintenance?.car_id ?? (props.cars && props.cars.length ? props.cars[0].id : null),
    maintenance_type: props.maintenance?.maintenance_type ?? '',
    maintenance_description: props.maintenance?.maintenance_description ?? '',
    maintenance_cost: props.maintenance?.maintenance_cost ?? '',
    maintenance_date: props.maintenance?.maintenance_date ? props.maintenance.maintenance_date.split('T')[0] : '',
    mechanic_name: props.maintenance?.mechanic_name ?? '',
    is_completed: !!props.maintenance?.is_completed,
    next_maintenance_km: props.maintenance?.next_maintenance_km ?? '',
});

const submit = () => {
    form.put(route('maintenances.update', props.maintenance.id));
};
</script>

<template>
    <Head title="Editar mantenimiento" />

    <AppLayout :title="`Editar mantenimiento #${props.maintenance?.id ?? ''}`">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">EDITAR MANTENIMIENTO #{{ props.maintenance ? props.maintenance.id : '' }}</h2>
                <Link :href="route('maintenances.index')" class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-700">Ver lista de mantenimientos</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel for="car_id" value="Seleccionar auto" />
                            <select id="car_id" v-model="form.car_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option v-for="c in props.cars" :key="c.id" :value="c.id">{{ c.brand }} {{ c.model }} ({{ c.year }})</option>
                            </select>
                            <InputError :message="form.errors.car_id" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="maintenance_type" value="Tipo de mantenimiento" />
                            <TextInput id="maintenance_type" v-model="form.maintenance_type" type="text" class="mt-1 block w-full" required minlength="3" maxlength="100" />
                            <InputError :message="form.errors.maintenance_type" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="maintenance_description" value="Descripción" />
                            <textarea id="maintenance_description" v-model="form.maintenance_description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" rows="4" minlength="5" maxlength="1000" required></textarea>
                            <InputError :message="form.errors.maintenance_description" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="maintenance_date" value="Fecha" />
                            <TextInput id="maintenance_date" v-model="form.maintenance_date" type="date" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.maintenance_date" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="maintenance_cost" value="Costo" />
                            <TextInput id="maintenance_cost" v-model="form.maintenance_cost" type="number" step="0.01" min="0" max="1000000" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.maintenance_cost" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="mechanic_name" value="Mecánico" />
                            <TextInput id="mechanic_name" v-model="form.mechanic_name" type="text" class="mt-1 block w-full" minlength="3" maxlength="100" />
                            <InputError :message="form.errors.mechanic_name" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="next_maintenance_km" value="Próximo mantenimiento (km)" />
                            <TextInput id="next_maintenance_km" v-model="form.next_maintenance_km" type="number" step="1" min="0" max="1000000" class="mt-1 block w-full" />
                            <InputError :message="form.errors.next_maintenance_km" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="is_completed" value="Estado" />
                            <select id="is_completed" v-model="form.is_completed" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option :value="false">Pendiente</option>
                                <option :value="true">Completado</option>
                            </select>
                            <InputError :message="form.errors.is_completed" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4 space-x-3">
                            <Link :href="route('maintenances.show', props.maintenance.id)" class="px-4 py-2 border rounded">Cancelar</Link>
                            <PrimaryButton :disabled="form.processing">Actualizar mantenimiento</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
