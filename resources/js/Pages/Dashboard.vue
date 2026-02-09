<script setup>
defineProps({
    total: Number,
    activos: Number,
    inactivos: Number,
    lastLogin: String
})
</script>

<template>
    <div class="p-8">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <div class="grid grid-cols-3 gap-6">

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow">
                <h2 class="text-lg">Total Empleados</h2>
                <p class="text-3xl font-bold mt-2">{{ total }}</p>
            </div>

            <div class="bg-green-600 text-white p-6 rounded-xl shadow">
                <h2 class="text-lg">Activos</h2>
                <p class="text-3xl font-bold mt-2">{{ activos }}</p>
            </div>

            <div class="bg-red-600 text-white p-6 rounded-xl shadow">
                <h2 class="text-lg">Inactivos</h2>
                <p class="text-3xl font-bold mt-2">{{ inactivos }}</p>
            </div>

        </div>

        <div class="mt-8 text-gray-600">
            Último inicio de sesión:
            <strong>{{ lastLogin }}</strong>
        </div>
    </div>
</template>
