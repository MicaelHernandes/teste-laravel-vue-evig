<script setup lang="ts">
import Sidebar from '@/Components/Sidebar.vue';
import { ref } from 'vue';

const sidebarRef = ref();

const toggleMobileMenu = () => {
    if (sidebarRef.value) {
        sidebarRef.value.toggleMobileMenu();
    }
};
</script>

<template>
    <div class="flex min-h-screen bg-gray-100">
        <button
            @click="toggleMobileMenu"
            class="lg:hidden fixed top-4 left-4 z-30 p-2 bg-white rounded-md shadow-md hover:bg-gray-50"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Sidebar -->
        <Sidebar ref="sidebarRef" />

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64 ml-0">
            <main>
                <slot></slot>
            </main>
        </div>
    </div>
</template>

<style scoped>
</style>
