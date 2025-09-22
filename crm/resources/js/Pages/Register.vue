<script setup lang="ts">
import {Head, Link, useForm, usePage} from "@inertiajs/vue3";
import {RegisterForm} from "@/types/RegisterForm";
import {ref, onMounted, watch} from 'vue';
import {useToast} from 'vue-toastification';
import Auth from "@/Layouts/Auth.vue";
import {route} from "ziggy-js";

defineOptions({
    layout: Auth
});

const form = useForm<RegisterForm>({
    cnpj: '',
    razao_social: '',
    nome_fantasia: '',
    password: '',
    password_confirmation: ''
});

const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const toast = useToast();
const page = usePage();

function submit() {
    if (form.password !== form.password_confirmation) {
        toast.error('As senhas não coincidem.');
        return;
    }
    form.post(route('company.register'));
}

onMounted(() => {
    if (page.props.error) {
        toast.error(page.props.error);
    }
});

watch(
    () => page.props,
    (newProps) => {
        if (newProps.success) {
            toast.success(newProps.success);
        }
        if (newProps.error) {
            toast.error(newProps.error);
        }
    }
);

</script>

<template>
    <div class="grid md:grid-cols-2 w-full h-screen">
        <div class="w-full h-full flex flex-col justify-center items-center bg-slate-100 rounded-e-2xl">
            <form @submit.prevent="submit" class="space-y-4 bg-white p-8 rounded-lg shadow-lg mb-1 border-slate-300 max-w-md w-full">
                <div class="flex flex-col items-center justify-center">
                    <h2 class="font-bold text-2xl">Registre sua empresa</h2>
                    <p class="text-slate-500 text-center">Cadastre-se para gerenciar seus colaboradores com eficiencia e segurança</p>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-medium">CNPJ</label>
                    <input v-model="form.cnpj" type="text" class="w-full p-2 border rounded-3xl pl-4" v-maska="'##.###.###/####-##'"/>
                    <span v-if="form.errors.cnpj" class="text-red-500">{{ form.errors.cnpj }}</span>
                </div>
                <div>
                    <label class="font-medium">Senha</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" class="w-full p-2 border rounded-3xl pl-4" v-model="form.password" v-maska/>
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-3">
                            <span v-if="showPassword">Esconder</span>
                            <span v-else>Mostrar</span>
                        </button>
                    </div>
                    <span v-if="form.errors.password" class="text-red-500">{{ form.errors.password }}</span>
                </div>
                <div>
                    <label class="font-medium">Confirme a Senha</label>
                    <div class="relative">
                        <input :type="showPasswordConfirmation ? 'text' : 'password'" class="w-full p-2 border rounded-3xl pl-4" v-model="form.password_confirmation" v-maska/>
                        <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation" class="absolute right-3 top-3">
                            <span v-if="showPasswordConfirmation">Esconder</span>
                            <span v-else>Mostrar</span>
                        </button>
                    </div>
                    <span v-if="form.errors.password_confirmation"
                          class="text-red-500">{{ form.errors.password_confirmation }}</span>
                </div>
                <div>
                    <label class="font-medium">Razão Social</label>
                    <input class="w-full p-2 border rounded-3xl pl-4" v-model="form.razao_social" type="text" v-maska/>
                    <span v-if="form.errors.razao_social" class="text-red-500">{{ form.errors.razao_social }}</span>
                </div>
                <div>
                    <label class="font-medium">Nome Fantasia</label>
                    <input class="w-full p-2 border rounded-3xl pl-4" v-model="form.nome_fantasia" type="text" v-maska/>
                    <span v-if="form.errors.nome_fantasia" class="text-red-500">{{ form.errors.nome_fantasia }}</span>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full bg-blue-600 text-white rounded-3xl p-3">Registrar</button>
                <div class="border-t border-slate-300 pt-5 w-full flex flex-col justify-center items-center space-y-2">
                    <Link :href="route('company.login')" class="bg-blue-600 text-white rounded-3xl px-5 py-2 ml-2 hover:bg-blue-700">Voltar para o login</Link>
                </div>
            </form>
        </div>
        <div class="w-full h-full bg-blue-600 rounded-s-2xl text-white flex flex-col justify-center pl-20 gap-10">
            <h2 class="font-bold text-6xl">CRM</h2>
            <h2 class="font-semibold text-5xl">Laravel+Inertia+Vue</h2>

            <p class="font-medium text-xl text-slate-300">Organize seus colaboradores e otimize operações com
                praticidade</p>
            <p class="font-medium text-xl text-slate-300">Tudo em um só lugar, com alto desempenho e segurança para o
                seu negócio</p>
        </div>
    </div>
</template>

<style scoped>

</style>
