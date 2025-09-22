<script setup lang="ts">
import Sidebar from '@/Components/Sidebar.vue';
</script>

<template>
    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <Sidebar />

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <main class="p-6">
                <slot></slot>
            </main>
        </div>
    </div>
</template>

<style scoped>
/* Responsividade para telas menores */
@media (max-width: 768px) {
    .flex-1 {
        margin-left: 0;
    }
}
</style>
