<script setup lang="ts">
import {useForm, usePage} from "@inertiajs/vue3";
import RegisterEmployee from "@/types/RegisterEmployee";
import {useToast} from "vue-toastification";
import { route } from 'ziggy-js';
import {onMounted} from "vue";
import Emplooye from "@/types/Emplooye";

const page = usePage();
const toast = useToast();
const emits = defineEmits(['close-modal']);
const props = defineProps<{
    employee: Emplooye;
}>();

const form = useForm<RegisterEmployee>({
    name: '',
    phone: '',
    email : ''
});

onMounted(() => {
    if (props.employee) {
        form.name = props.employee.name;
        form.phone = props.employee.phone;
        form.email = props.employee.email;
    }
});

const emitClose = () => {
    emits('close-modal');
}

const submit = () => {
    form.put(route('employee.update', props.employee.id), {
        onSuccess: () => {
            toast.success('Colaborador atualizado com sucesso!');
            form.reset();
            emits('close-modal');
        },
        onError: () => {
            toast.error('Erro ao atualizar colaborador. Verifique os dados e tente novamente.');
        }
    });
}
</script>

<template>
    <div class="w-screen h-screen bg-black bg-opacity-25 flex justify-center items-center absolute top-0 left-0 z-40">
        <form @submit.prevent="submit"
              class="space-y-5 bg-white p-8 rounded-2xl shadow-lg mb-1 border-slate-300 max-w-2xl w-full">
            <h2 class="font-semibold text-2xl">Editar Colaborador</h2>
            <div v-if="Object.keys(page.props.errors || {}).length > 0" class="mb-4">
                <div v-for="(error, key) in page.props.errors" :key="key"
                     class="bg-red-100 text-red-700 rounded p-2 mb-1 text-center">
                    {{ error }}
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-medium">Nome</label>
                <input v-model="form.name" type="text" class="w-full p-2 border rounded-3xl pl-4"/>
                <span v-if="form.errors.name" class="text-red-500">{{ form.errors.name }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-medium">Telefone</label>
                <input v-model="form.phone" type="text" class="w-full p-2 border rounded-3xl pl-4"
                       v-maska="'(##) #####-####'"/>
                <span v-if="form.errors.phone" class="text-red-500">{{ form.errors.phone }}</span>
            </div>
            <div class="flex flex-col gap-1">
                <label class="font-medium">Email</label>
                <input v-model="form.email" type="text" class="w-full p-2 border rounded-3xl pl-4"/>
                <span v-if="form.errors.email" class="text-red-500">{{ form.errors.email }}</span>
            </div>
            <div class="flex justify-end w-full gap-1">
                <button type="button" :disabled="form.processing" @click="emitClose()" class="text-black border rounded-3xl p-3 px-5">
                    Cancelar
                </button>
                <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white rounded-3xl p-3 px-5">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</template>

<style scoped>

</style>
