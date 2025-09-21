<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { useToast } from 'vue-toastification';
import { ref } from 'vue';
import Emplooye from '@/types/Emplooye';

const props = defineProps<{
    employee: Emplooye;
}>();

const emits = defineEmits(['close-modal']);
const toast = useToast();
const isDeleting = ref(false);

const confirmDelete = () => {
    isDeleting.value = true;

    router.delete(route('employee.destroy', props.employee.id), {
        onSuccess: () => {
            toast.success('Colaborador excluído com sucesso!');
            emits('close-modal');
        },
        onError: () => {
            toast.error('Erro ao excluir colaborador. Tente novamente.');
            isDeleting.value = false;
        },
        onFinish: () => {
            isDeleting.value = false;
        }
    });
};
</script>

<template>
    <div class="w-screen h-screen bg-black bg-opacity-25 flex justify-center items-center absolute top-0 left-0 z-40">
        <div class="bg-white p-8 rounded-2xl shadow-lg max-w-md w-full mx-4">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                    </svg>
                </div>

                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    Confirmar exclusão
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Tem certeza que deseja excluir o colaborador <strong>{{ employee.name }}</strong>?
                    <br>Esta ação não pode ser desfeita.
                </p>

                <div class="flex justify-center gap-3">
                    <button
                        type="button"
                        @click="$emit('close-modal')"
                        :disabled="isDeleting"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        Cancelar
                    </button>
                    <button
                        type="button"
                        @click="confirmDelete"
                        :disabled="isDeleting"
                        class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 transition-colors disabled:opacity-50"
                    >
                        {{ isDeleting ? 'Excluindo...' : 'Sim, excluir' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
