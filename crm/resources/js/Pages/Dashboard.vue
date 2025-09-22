<script setup lang="ts">
interface EmployeeMonthStatus {
    active_employees: number;
    created_this_month: number;
    deleted_employees: number;
}

const props = defineProps<{
    status: EmployeeMonthStatus;
}>();
</script>

<template>
    <div class="p-8 bg-gray-50 min-h-screen">
        <h1 class="font-bold text-2xl">Dashboard de colaboradores</h1>
        <h2 class="text-xl font-medium text-gray-800 mb-10">
            Acompanhe os números da sua empresa
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gray-200 rounded-2xl p-8">
                <div class="space-y-24">
                    <h2 class="text-lg font-medium text-gray-700">
                        Colaboradores contratados
                    </h2>

                    <div class="flex items-end justify-between">
            <span class="text-6xl font-light text-gray-900">
              {{ props.status.created_this_month }}
            </span>
                        <span class="bg-green-100 text-green-800 text-sm font-medium px-4 py-2 rounded-full">
              Este mês
            </span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-200 rounded-2xl p-8">
                <div class="space-y-24">
                    <h2 class="text-lg font-medium text-gray-700">
                        Colaboradores demitidos
                    </h2>

                    <div class="flex items-end justify-between">
            <span class="text-6xl font-light text-gray-900">
              {{ props.status.deleted_employees }}
            </span>
                        <span class="bg-green-100 text-green-800 text-sm font-medium px-4 py-2 rounded-full">
              Este mês
            </span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-200 rounded-2xl p-8">
                <div class="space-y-24">
                    <h2 class="text-lg font-medium text-gray-700">
                        Total de Colaboradores
                    </h2>

                    <div class="flex items-end justify-between">
            <span class="text-6xl font-light text-gray-900">
              {{ props.status.active_employees }}
            </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
