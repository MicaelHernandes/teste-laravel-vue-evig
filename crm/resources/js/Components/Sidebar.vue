<template>
    <!-- Overlay para mobile quando sidebar estiver aberta -->
    <div
        v-if="isMobileMenuOpen"
        @click="closeMobileMenu"
        class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
    ></div>

    <!-- Sidebar -->
    <div
        class="sidebar bg-white text-black h-screen w-64 fixed left-0 top-0 text-center transition-transform duration-300 z-50"
        :class="{
            '-translate-x-full lg:translate-x-0': !isMobileMenuOpen,
            'translate-x-0': isMobileMenuOpen
        }"
    >
        <!-- Header com botão fechar para mobile -->
        <div class="sidebar-header p-6 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-bold">Minha Empresa</h2>
            <!-- Botão fechar para mobile -->
            <button
                @click="closeMobileMenu"
                class="lg:hidden p-2 rounded-md hover:bg-gray-100"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="sidebar-nav mt-6 mx-2">
            <ul class="space-y-2">
                <li>
                    <Link
                        :href="route('dashboard')"
                        @click="closeMobileMenu"
                        class="flex items-center px-6 py-3 text-black"
                        :class="{ 'bg-blue-600 text-white rounded-3xl': $page.component === 'Dashboard' }"
                    >
                        <svg class="w-5 h-5 mr-3" viewBox="0 -0.5 25 25" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.918 10.0005H7.082C6.66587 9.99708 6.26541 10.1591 5.96873 10.4509C5.67204 10.7427 5.50343 11.1404 5.5 11.5565V17.4455C5.5077 18.3117 6.21584 19.0078 7.082 19.0005H9.918C10.3341 19.004 10.7346 18.842 11.0313 18.5502C11.328 18.2584 11.4966 17.8607 11.5 17.4445V11.5565C11.4966 11.1404 11.328 10.7427 11.0313 10.4509C10.7346 10.1591 10.3341 9.99708 9.918 10.0005Z" :stroke="$page.component === 'Dashboard' ? '#ffffff' : '#000000'" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.918 4.0006H7.082C6.23326 3.97706 5.52559 4.64492 5.5 5.4936V6.5076C5.52559 7.35629 6.23326 8.02415 7.082 8.0006H9.918C10.7667 8.02415 11.4744 7.35629 11.5 6.5076V5.4936C11.4744 4.64492 10.7667 3.97706 9.918 4.0006Z" :stroke="$page.component === 'Dashboard' ? '#ffffff' : '#000000'" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.082 13.0007H17.917C18.3333 13.0044 18.734 12.8425 19.0309 12.5507C19.3278 12.2588 19.4966 11.861 19.5 11.4447V5.55666C19.4966 5.14054 19.328 4.74282 19.0313 4.45101C18.7346 4.1592 18.3341 3.9972 17.918 4.00066H15.082C14.6659 3.9972 14.2654 4.1592 13.9687 4.45101C13.672 4.74282 13.5034 5.14054 13.5 5.55666V11.4447C13.5034 11.8608 13.672 12.2585 13.9687 12.5503C14.2654 12.8421 14.6659 13.0041 15.082 13.0007Z" :stroke="$page.component === 'Dashboard' ? '#ffffff' : '#000000'" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M15.082 19.0006H17.917C18.7661 19.0247 19.4744 18.3567 19.5 17.5076V16.4936C19.4744 15.6449 18.7667 14.9771 17.918 15.0006H15.082C14.2333 14.9771 13.5256 15.6449 13.5 16.4936V17.5066C13.525 18.3557 14.2329 19.0241 15.082 19.0006Z" :stroke="$page.component === 'Dashboard' ? '#ffffff' : '#000000'" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Inicio
                    </Link>
                </li>

                <li>
                    <Link
                        :href="route('employee.index')"
                        @click="closeMobileMenu"
                        class="flex items-center px-6 py-3 text-black"
                        :class="{ 'bg-blue-600 text-white rounded-3xl': $page.component && String($page.component).indexOf('Employee') !== -1 }"
                    >
                        <svg class="w-5 h-5 mr-3" viewBox="0 0 36 36" :style="{ fill: ($page.component && String($page.component).indexOf('Employee') !== -1) ? '#ffffff' : '#000000', stroke: ($page.component && String($page.component).indexOf('Employee') !== -1) ? '#ffffff' : '#000000' }">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                            <g id="SVGRepo_iconCarrier"> <title>employee_group_line</title> <g id="e1709d41-49e9-409f-9912-e2615f9236f6" data-name="Layer 3"> <path d="M18.42,16.31a5.7,5.7,0,1,1,5.76-5.7A5.74,5.74,0,0,1,18.42,16.31Zm0-9.4a3.7,3.7,0,1,0,3.76,3.7A3.74,3.74,0,0,0,18.42,6.91Z"/> <path d="M18.42,16.31a5.7,5.7,0,1,1,5.76-5.7A5.74,5.74,0,0,1,18.42,16.31Zm0-9.4a3.7,3.7,0,1,0,3.76,3.7A3.74,3.74,0,0,0,18.42,6.91Z"/> <path d="M21.91,17.65a20.6,20.6,0,0,0-13,2A1.77,1.77,0,0,0,8,21.25v3.56a1,1,0,0,0,2,0V21.38a18.92,18.92,0,0,1,12-1.68Z"/> <path d="M33,22H26.3V20.52a1,1,0,0,0-2,0V22H17a1,1,0,0,0-1,1V33a1,1,0,0,0,1,1H33a1,1,0,0,0,1-1V23A1,1,0,0,0,33,22ZM32,32H18V24h6.3v.41a1,1,0,0,0,2,0V24H32Z"/> <rect x="21.81" y="27.42" width="5.96" height="1.4"/> <path d="M10.84,12.24a18,18,0,0,0-7.95,2A1.67,1.67,0,0,0,2,15.71v3.1a1,1,0,0,0,2,0v-2.9a16,16,0,0,1,7.58-1.67A7.28,7.28,0,0,1,10.84,12.24Z"/> <path d="M33.11,14.23a17.8,17.8,0,0,0-7.12-2,7.46,7.46,0,0,1-.73,2A15.89,15.89,0,0,1,32,15.91v2.9a1,1,0,1,0,2,0v-3.1A1.67,1.67,0,0,0,33.11,14.23Z"/> <path d="M10.66,10.61c0-.23,0-.45,0-.67a3.07,3.07,0,0,1,.54-6.11,3.15,3.15,0,0,1,2.2.89,8.16,8.16,0,0,1,1.7-1.08,5.13,5.13,0,0,0-9,3.27,5.1,5.1,0,0,0,4.7,5A7.42,7.42,0,0,1,10.66,10.61Z"/> <path d="M24.77,1.83a5.17,5.17,0,0,0-3.69,1.55,7.87,7.87,0,0,1,1.9,1,3.14,3.14,0,0,1,4.93,2.52,3.09,3.09,0,0,1-1.79,2.77,7.14,7.14,0,0,1,.06.93,7.88,7.88,0,0,1-.1,1.2,5.1,5.1,0,0,0,3.83-4.9A5.12,5.12,0,0,0,24.77,1.83Z"/> </g> </g>
                        </svg>
                        Colaboradores
                    </Link>
                </li>
            </ul>
        </nav>

        <div class="absolute bottom-0 w-full border-t p-4">
            <Link
                :href="route('company.logout')"
                class="flex items-center justify-center px-4 py-2 text-white bg-red-500 hover:bg-red-600 transition-colors duration-200 rounded-full w-full"
            >
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Sair
            </Link>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { ref, onMounted, onUnmounted } from 'vue';

const isMobileMenuOpen = ref(false);

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
};

// Fechar menu ao redimensionar para desktop
const handleResize = () => {
    if (window.innerWidth >= 1024) { // lg breakpoint
        isMobileMenuOpen.value = false;
    }
};

onMounted(() => {
    window.addEventListener('resize', handleResize);
});

onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
});

// Expor funções para o componente pai
defineExpose({
    toggleMobileMenu,
    closeMobileMenu
});
</script>

<style scoped>
.sidebar {
    z-index: 1000;
}
</style>
