<script setup lang="ts">
import {Link, useForm, usePage} from "@inertiajs/vue3";
import { route } from 'ziggy-js';
import {ref, onMounted, watch} from 'vue';
import {useToast} from 'vue-toastification';
import LoginForm from "@/types/LoginForm";
import Auth from "@/Layouts/Auth.vue";

defineOptions({
    layout: Auth
});

const form = useForm<LoginForm>({
    cnpj: '',
    password: ''
});

const showPassword = ref(false);
const toast = useToast();
const page = usePage();

function submit() {
    form.post(route('company.login'));
}

onMounted(() => {
    if (page.props.error) {
        toast.error(page.props.error);
    }
    if (page.props.success) {
        toast.success(page.props.success);
    }
    if (window.location.search.indexOf('auth=true') !== -1) {
        toast.success('Cadastro realizado com sucesso!');
        const url = new URL(window.location.href);
        url.searchParams.delete('auth');
        window.history.replaceState({}, document.title, url.pathname);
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
    <div class="grid lg:grid-cols-2 grid-cols-1 w-full min-h-screen">
        <!-- Formulário de Login -->
        <div class="w-full min-h-screen flex flex-col justify-center items-center bg-slate-100 lg:rounded-e-2xl px-4 py-8">
            <form @submit.prevent="submit" class="space-y-4 bg-white p-6 lg:p-8 rounded-3xl shadow-lg border-slate-300 max-w-md w-full">
                <div class="flex flex-col items-center justify-center text-center font-light gap-2">
                    <h2 class="font-bold text-xl lg:text-2xl">Faça Login para gerenciar sua empresa</h2>
                    <p class="text-slate-500 text-center font-extralight text-sm lg:text-base">Cadastre-se para gerenciar seus colaboradores com eficiencia e segurança</p>
                </div>
                <div v-if="Object.keys(page.props.errors || {}).length > 0" class="mb-4">
                    <div v-for="(error, key) in page.props.errors" :key="key" class="bg-red-100 text-red-700 rounded p-2 mb-1 text-center text-sm">
                        {{ error }}
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-sm lg:text-base">CNPJ</label>
                    <input v-model="form.cnpj" type="text" class="w-full p-3 border rounded-3xl pl-4 text-sm lg:text-base" v-maska="'##.###.###/####-##'" placeholder="00.000.000/0000-00"/>
                    <span v-if="form.errors.cnpj" class="text-red-500 text-sm">{{ form.errors.cnpj }}</span>
                </div>
                <div>
                    <label class="font-medium text-sm lg:text-base">Senha</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'" class="w-full p-3 border rounded-3xl pl-4 pr-20 text-sm lg:text-base" v-model="form.password" placeholder="********" v-maska/>
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-3 text-sm text-blue-600 hover:text-blue-800">
                            <span v-if="showPassword">Esconder</span>
                            <span v-else>Mostrar</span>
                        </button>
                    </div>
                    <span v-if="form.errors.password" class="text-red-500 text-sm">{{ form.errors.password }}</span>
                </div>
                <button type="submit" :disabled="form.processing" class="w-full bg-blue-600 text-white rounded-3xl p-3 font-medium hover:bg-blue-700 transition-colors">
                    <span v-if="form.processing">Entrando...</span>
                    <span v-else>Entrar</span>
                </button>
                <div class="border-t border-slate-300 pt-5 w-full flex flex-col justify-center items-center space-y-2">
                    <p class="text-gray-600 text-sm">Não tem login?</p>
                    <Link :href="route('company.register')" class="bg-blue-600 text-white rounded-3xl px-5 py-2 hover:bg-blue-700 transition-colors text-sm lg:text-base">Registre-se agora</Link>
                </div>
            </form>
        </div>

        <!-- Seção Lateral - Oculta em mobile -->
        <div class="hidden lg:flex w-full h-full bg-blue-600 rounded-s-2xl text-white flex-col justify-center pl-12 xl:pl-20 gap-6 lg:gap-10 pr-8">
            <h2 class="font-bold text-4xl xl:text-6xl">CRM</h2>
            <h2 class="font-semibold text-3xl xl:text-5xl">Laravel+Inertia+Vue</h2>
            <p class="font-medium text-lg xl:text-xl text-slate-300">Organize seus colaboradores e otimize operações com praticidade</p>
            <p class="font-medium text-lg xl:text-xl text-slate-300">Tudo em um só lugar, com alto desempenho e segurança para o seu negócio</p>
        </div>
    </div>
</template>

<style scoped>

</style>
