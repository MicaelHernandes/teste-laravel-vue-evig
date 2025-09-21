<script setup lang="ts">
import {usePage} from "@inertiajs/vue3";
import CreateEmployeeModal from "@/Components/Employee/CreateEmployeeModal.vue";
import {ref} from "vue";

const page = usePage();
const props = defineProps([
    'employees'
])

const employeeModal = ref(false);
const showEmployeeModal = () => {
    employeeModal.value = true;
}
const closeEmployeeModal = () => {
    employeeModal.value = false;
}

</script>

<template>
    <CreateEmployeeModal v-if="employeeModal" @close-modal="closeEmployeeModal" />
    <button @click="showEmployeeModal">Mostrar Modal</button>
</template>

<style scoped>

</style>
