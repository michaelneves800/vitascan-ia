<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    file: null,
    type: 'SANGUE',
    exam_date: new Date().toISOString().split('T')[0],
});

const submit = () => {
    form.post(route('exams.store'), {
        preserveScroll: true,
        onSuccess: () => {
            alert('Exame enviado com sucesso para análise da IA!');
            form.reset('file');
        },
    });
};
</script>

<template>
    <AppLayout title="VitaScan IA - Dashboard">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Nova Análise de Exame
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Tipo de Exame</label>
                            <select v-model="form.type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="SANGUE">Exame de Sangue (Texto/Dados)</option>
                                <option value="RAIO_X">Radiografia (Visão Computacional)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Data do Exame</label>
                            <input type="date" v-model="form.exam_date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Arquivo do Exame (Imagem)</label>
                            <input type="file" @input="form.file = $event.target.files[0]" class="mt-1 block w-full" accept="image/*">
                            <progress v-if="form.progress" :value="form.progress.percentage" max="100">
                                {{ form.progress.percentage }}%
                            </progress>
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" :disabled="form.processing" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Enviar para VitaScan IA
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>