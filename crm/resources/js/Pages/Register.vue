<script setup lang="ts">
import {Link, useForm, usePage} from "@inertiajs/vue3";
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
    <div class="grid lg:grid-cols-2 grid-cols-1 w-full min-h-screen">
        <!-- Formulário de Registro -->
        <div class="w-full min-h-screen flex flex-col justify-center items-center bg-slate-100 lg:rounded-e-2xl px-4 py-8">
            <form @submit.prevent="submit" class="space-y-4 bg-white p-6 lg:p-8 rounded-lg shadow-lg border-slate-300 max-w-md w-full">
                <div class="flex flex-col items-center justify-center">
                    <h2 class="font-bold text-xl lg:text-2xl text-center">Registre sua empresa</h2>
                    <p class="text-slate-500 text-center text-sm lg:text-base">Cadastre-se para gerenciar seus colaboradores com eficiência e segurança</p>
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

                <div>
                    <label class="font-medium text-sm lg:text-base">Confirme a Senha</label>
                    <div class="relative">
                        <input :type="showPasswordConfirmation ? 'text' : 'password'" class="w-full p-3 border rounded-3xl pl-4 pr-20 text-sm lg:text-base" v-model="form.password_confirmation" placeholder="********" v-maska/>
                        <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation" class="absolute right-3 top-3 text-sm text-blue-600 hover:text-blue-800">
                            <span v-if="showPasswordConfirmation">Esconder</span>
                            <span v-else>Mostrar</span>
                        </button>
                    </div>
                    <span v-if="form.errors.password_confirmation" class="text-red-500 text-sm">{{ form.errors.password_confirmation }}</span>
                </div>

                <div>
                    <label class="font-medium text-sm lg:text-base">Razão Social</label>
                    <input class="w-full p-3 border rounded-3xl pl-4 text-sm lg:text-base" v-model="form.razao_social" type="text" placeholder="Nome da empresa" v-maska/>
                    <span v-if="form.errors.razao_social" class="text-red-500 text-sm">{{ form.errors.razao_social }}</span>
                </div>

                <div>
                    <label class="font-medium text-sm lg:text-base">Nome Fantasia</label>
                    <input class="w-full p-3 border rounded-3xl pl-4 text-sm lg:text-base" v-model="form.nome_fantasia" type="text" placeholder="Nome fantasia" v-maska/>
                    <span v-if="form.errors.nome_fantasia" class="text-red-500 text-sm">{{ form.errors.nome_fantasia }}</span>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full bg-blue-600 text-white rounded-3xl p-3 font-medium hover:bg-blue-700 transition-colors">
                    <span v-if="form.processing">Registrando...</span>
                    <span v-else>Registrar</span>
                </button>

                <div class="border-t border-slate-300 pt-5 w-full flex flex-col justify-center items-center space-y-2">
                    <Link :href="route('company.login')" class="bg-blue-600 text-white rounded-3xl px-5 py-2 hover:bg-blue-700 transition-colors text-sm lg:text-base">Voltar para o login</Link>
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
