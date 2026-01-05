<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({ exams: Array });

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('pt-BR');
};
</script>

<template>
    <AppLayout title="Meus Exames">
        <template #header>
            <h2 class="font-semibold text-xl text-purple-800 leading-tight">Painel de Laudos Neurológicos</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div v-for="exam in exams" :key="exam.id" 
                     class="bg-white p-6 shadow-xl rounded-2xl border-l-8 transition hover:scale-[1.01]"
                     :class="exam.ia_interpretation.includes('🚨') ? 'border-red-500' : 'border-green-500'">
                    
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-black text-gray-400 uppercase tracking-widest">DATA: {{ formatDate(exam.exam_date) }}</p>
                            <h3 class="text-lg font-bold text-gray-800">{{ exam.category }} - {{ exam.type }}</h3>
                        </div>
                        <span v-if="exam.ia_interpretation.includes('🚨')" class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-1 rounded-md animate-pulse">
                            PRIORIDADE MÉDICA
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                        <p class="text-gray-700 leading-relaxed font-medium">
                            {{ exam.ia_interpretation }}
                        </p>
                    </div>

                    <div class="mt-4 flex gap-3">
                         <div v-if="exam.score_analysis" class="flex items-center gap-2">
                            <span class="text-xs font-bold text-purple-600 italic">Confiança da IA: {{ exam.score_analysis }}%</span>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>