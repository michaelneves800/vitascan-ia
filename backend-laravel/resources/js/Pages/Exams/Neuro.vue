<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

/**
 * Props defensivas
 */
const props = defineProps({
    flash: {
        type: Object,
        default: () => ({})
    }
})

/**
 * Página Inertia (acesso global seguro)
 */
const page = usePage()

/**
 * Flash message segura
 */
const flashMessage = computed(() => {
    return page.props.flash?.message || null
})

/**
 * Formulário
 */
const form = useForm({
    file: null,
    subtype: 'ATROFIA',
    exam_date: new Date().toISOString().split('T')[0],
})

/**
 * Submit
 */
const submit = () => {
    if (!form.file) {
        alert('Por favor, selecione um arquivo de imagem primeiro.')
        return
    }

    console.log('Botão clicado! Enviando formulário...', form.data())

    form.post(route('exams.store.neuro'), {
        forceFormData: true,
        preserveScroll: true,
        onStart: () => {
            console.log('Iniciando envio para o servidor Laravel...')
        },
        onSuccess: () => {
            console.log('Sucesso no upload e análise!')
            form.reset('file')
        },
        onError: (errors) => {
            console.error('Erros retornados pelo Laravel:', errors)
        },
    })
}
</script>

<template>
    <AppLayout title="NeuroAnálise IA">
        <template #header>
            <h2 class="font-semibold text-xl text-purple-800 leading-tight">
                Módulo Avançado: Neurologia & Saúde Mental
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <!-- FLASH MESSAGE (100% SEGURO) -->
                <div
                    v-if="flashMessage"
                    class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded"
                >
                    {{ flashMessage }}
                </div>

                <!-- CARD UPLOAD -->
                <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-purple-600">
                    <h3 class="text-2xl font-bold mb-6 text-gray-800">
                        Upload de Neuroimagem / Líquor
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tipo de Especialidade
                            </label>
                            <select
                                v-model="form.subtype"
                                class="w-full rounded-lg border-gray-300 focus:border-purple-500 focus:ring-purple-500 shadow-sm"
                            >
                                <option value="ATROFIA">
                                    Triagem de Atrofia (Alzheimer / Morte Neuronal)
                                </option>
                                <option value="BIOMARKERS">
                                    Biomarcadores de Líquor (Tau / Amiloide)
                                </option>
                                <option value="CONECTIVIDADE">
                                    Análise de Conectividade (Esquizofrenia)
                                </option>
                                <option value="CANCER">
                                    Oncologia: Tumores e Germinomas
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Arquivo do Exame (MRI, CT ou Scan)
                            </label>
                            <input
                                type="file"
                                @change="form.file = $event.target.files[0]"
                                accept="image/*"
                                class="w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-purple-50 file:text-purple-700
                                    hover:file:bg-purple-100"
                            >
                        </div>
                    </div>

                    <div class="mt-8">
                        <button
                            type="button"
                            @click="submit"
                            :disabled="form.processing"
                            class="w-full inline-flex justify-center items-center px-6 py-4
                                   bg-purple-600 border border-transparent rounded-xl
                                   font-bold text-white uppercase tracking-widest
                                   hover:bg-purple-700 active:bg-purple-900
                                   focus:outline-none focus:ring ring-purple-300
                                   disabled:opacity-50 transition"
                        >
                            <svg
                                v-if="form.processing"
                                class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle
                                    class="opacity-25"
                                    cx="12"
                                    cy="12"
                                    r="10"
                                    stroke="currentColor"
                                    stroke-width="4"
                                />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0
                                       C5.373 0 0 5.373 0 12h4z"
                                />
                            </svg>

                            <span v-if="form.processing">
                                Processando Análise Multimodal...
                            </span>
                            <span v-else>
                                Iniciar Análise Neurológica Profunda
                            </span>
                        </button>
                    </div>
                </div>

                <!-- DASHBOARD PLACEHOLDER -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gray-900 p-6 rounded-2xl shadow-lg border-l-4 border-green-500">
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">
                            Integridade Neuronal
                        </p>
                        <p class="text-4xl font-mono text-green-400">-- %</p>
                    </div>

                    <div class="bg-gray-900 p-6 rounded-2xl shadow-lg border-l-4 border-purple-500">
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">
                            Status da Análise
                        </p>
                        <p class="text-xl text-white font-semibold">
                            Aguardando Upload
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </AppLayout>
</template>
