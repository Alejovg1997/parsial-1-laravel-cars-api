<script setup>
import {Head, Link, useForm} from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    car: Object
});

const form = useForm({
    brand: props.car.brand || '',
    model: props.car.model || '',
    year: props.car.year || '',
    color: props.car.color || '',
    price: props.car.price || '',
    barcode: props.car.barcode || '',
    is_available: typeof props.car.is_available !== 'undefined' ? props.car.is_available : true,
});

const submit = () => {
    form.put(route('cars.update', props.car.id));
};
</script>
<template>
 <AppLayout title="Editar carro">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">EDITAR CARRO</h2>
                <Link :href="route('cars.index')" class="px-3 py-1 bg-gray-800 text-white rounded hover:bg-gray-700">Ver lista de carros</Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel for="brand" value="Marca" />
                            <TextInput id="brand" v-model="form.brand" type="text" class="mt-1 block w-full" required autofocus />
                            <InputError :message="form.errors.brand" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="model" value="Modelo" />
                            <TextInput id="model" v-model="form.model" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.model" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="year" value="Año" />
                            <TextInput id="year" v-model="form.year" type="number" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.year" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="color" value="Color" />
                            <TextInput id="color" v-model="form.color" type="text" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.color" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="price" value="Precio" />
                            <TextInput id="price" v-model="form.price" type="number" step="0.01" class="mt-1 block w-full" required />
                            <InputError :message="form.errors.price" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="barcode" value="Código de barras" />
                            <TextInput id="barcode" v-model="form.barcode" type="text" class="mt-1 block w-full" />
                            <InputError :message="form.errors.barcode" class="mt-2" />
                        </div>

                        <div>
                            <InputLabel for="is_available" value="Estado" />
                            <select id="is_available" v-model="form.is_available" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option :value="true">Disponible</option>
                                <option :value="false">Vendido</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <PrimaryButton :disabled="form.processing">Guardar cambios</PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
