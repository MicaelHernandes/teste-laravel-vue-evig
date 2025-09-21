<script setup lang="ts">
import { usePage, Link } from "@inertiajs/vue3";
import CreateEmployeeModal from "@/Components/Employee/CreateEmployeeModal.vue";
import { ref } from "vue";
import Emplooye from "@/types/Emplooye";
import EditEmployeeModal from "@/Components/Employee/EditEmployeeModal.vue";
import DeleteEmployeeModal from "@/Components/Employee/DeleteEmployeeModal.vue";

const page = usePage();
const props = defineProps([
    'employees'
]);

const selectedEmployee = ref<Emplooye | null>(null);
const showEmployeeDetails = ref(false);
const showDeleteModal = ref(false);
const employeeToDelete = ref<Emplooye | null>(null);

const showEmployeeDetailsModal = (employee: Emplooye) => {
    selectedEmployee.value = employee;
    showEmployeeDetails.value = true;
}

const closeEmployeeDetailsModal = () => {
    selectedEmployee.value = null;
    showEmployeeDetails.value = false;
}

const openEditModal = (employee: any) => {
    const employeeData: Emplooye = {
        id: employee.id,
        name: employee.nome,
        phone: employee.telefone,
        email: employee.email,
        created_at: employee.created_at,
        updated_at: employee.updated_at
    };
    selectedEmployee.value = employeeData;
    showEmployeeDetails.value = true;
}

const employeeModal = ref(false);
const showEmployeeModal = () => {
    employeeModal.value = true;
}
const closeEmployeeModal = () => {
    employeeModal.value = false;
}

// Função para abrir o modal de exclusão
const openDeleteModal = (employee: any) => {
    const employeeData: Emplooye = {
        id: employee.id,
        name: employee.nome,
        phone: employee.telefone,
        email: employee.email,
        created_at: employee.created_at,
        updated_at: employee.updated_at
    };
    employeeToDelete.value = employeeData;
    showDeleteModal.value = true;
}

const closeDeleteModal = () => {
    employeeToDelete.value = null;
    showDeleteModal.value = false;
}

// Função para formatar data
const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('pt-BR') + ', ' + date.toLocaleTimeString('pt-BR', {
        hour: '2-digit',
        minute: '2-digit'
    });
}
</script>

<template>
    <div class="min-h-screen bg-gray-50 p-6 relative">
        <CreateEmployeeModal v-if="employeeModal" @close-modal="closeEmployeeModal" />
        <EditEmployeeModal v-if="selectedEmployee" :employee="selectedEmployee" @close-modal="closeEmployeeDetailsModal" />
        <DeleteEmployeeModal v-if="showDeleteModal" :employee="employeeToDelete" @close-modal="closeDeleteModal" />

        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900 mb-2">Colaboradores</h1>
                    <p class="text-gray-600">Acompanhe os números da sua empresa</p>
                </div>
                <button
                    @click="showEmployeeModal"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors"
                >
                    Cadastrar colaborador
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Tabela -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nome
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Telefone
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Criado em
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Editar
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Remover
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="employee in employees.data" :key="employee.id" class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ employee.nome }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ employee.telefone }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ employee.email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ formatDate(employee.created_at) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button @click="openEditModal(employee)" class="bg-gray-100 hover:bg-gray-200 text-gray-600 p-2 rounded-full transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button @click="openDeleteModal(employee)" class="bg-red-100 hover:bg-red-200 text-red-600 p-2 rounded-full transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <div class="text-sm text-gray-500">
                Mostrando {{ employees.from }}-{{ employees.to }} de {{ employees.total }}
            </div>

            <div class="flex items-center space-x-2">
                <Link
                    v-if="employees.prev_page_url"
                    :href="employees.prev_page_url"
                    class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition-colors"
                >
                    « Previous
                </Link>
                <span
                    v-else
                    class="px-3 py-2 text-sm text-gray-300 cursor-not-allowed"
                >
                    « Previous
                </span>

                <template v-for="page in employees.links" :key="page.label">
                    <Link
                        v-if="page.url && !page.label.includes('Previous') && !page.label.includes('Next')"
                        :href="page.url"
                        :class="[
                            'px-3 py-2 text-sm rounded-md transition-colors',
                            page.active
                                ? 'bg-blue-600 text-white'
                                : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'
                        ]"
                        v-html="page.label"
                    />
                    <span
                        v-else-if="!page.label.includes('Previous') && !page.label.includes('Next')"
                        class="px-3 py-2 text-sm text-gray-300"
                        v-html="page.label"
                    />
                </template>

                <Link
                    v-if="employees.next_page_url"
                    :href="employees.next_page_url"
                    class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-md transition-colors"
                >
                    Next »
                </Link>
                <span
                    v-else
                    class="px-3 py-2 text-sm text-gray-300 cursor-not-allowed"
                >
                    Next »
                </span>
            </div>
        </div>
    </div>
</template>
