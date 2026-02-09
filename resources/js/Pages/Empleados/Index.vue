<script setup>
import { ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { computed } from 'vue'


const props = defineProps({
    empleados: Object,
    filters: Object
})

const search = ref(props.filters?.search || '')



const buscar = () => {
    router.get('/empleados', 
        { search: search.value },
        { preserveState: true, replace: true }
    )
}


const editando = ref(false)
const empleadoEditando = ref(null)

const form = useForm({
    nombre: '',
    email: '',
    puesto: '',
    telefono: '',
    calle: '',
    numero: '',
    colonia: '',
    codigo_postal: '',
    ciudad: '',
    estado: '',
    pais: '',
    departamento: '',
    fecha_ingreso: '',
    status: 'activo'
})


const erroresFront = computed(() => {
    const errores = {}

    // Nombre obligatorio
    if (!form.nombre) {
        errores.nombre = 'El nombre es obligatorio'
    } else if (form.nombre.length < 3) {
        errores.nombre = 'Debe tener al menos 3 caracteres'
    }

    // Email obligatorio
    if (!form.email) {
        errores.email = 'El correo es obligatorio'
    } else if (!/^\S+@\S+\.\S+$/.test(form.email)) {
        errores.email = 'Debe ser un correo válido con @'
    }

    // Puesto obligatorio
    if (!form.puesto) {
        errores.puesto = 'El puesto es obligatorio'
    }

    // Teléfono opcional pero validado si existe
    if (form.telefono && !/^[0-9]{10}$/.test(form.telefono)) {
        errores.telefono = 'Debe tener 10 dígitos'
    }

    // Código postal opcional
    if (form.codigo_postal && !/^[0-9]{5}$/.test(form.codigo_postal)) {
        errores.codigo_postal = 'Debe tener 5 dígitos'
    }

    // Fecha no futura
    if (form.fecha_ingreso) {
        const hoy = new Date()
        const fecha = new Date(form.fecha_ingreso)
        hoy.setHours(0,0,0,0)

        if (fecha > hoy) {
            errores.fecha_ingreso = 'No puede ser futura'
        }
    }

    return errores
})





const submit = () => {

    if (Object.keys(erroresFront.value).length > 0) {
        return
    }

    if (editando.value) {
        form.put(`/empleados/${empleadoEditando.value.id}`)
    } else {
        form.post('/empleados')
    }
}


const editar = (empleado) => {
    editando.value = true
    empleadoEditando.value = empleado

    form.nombre = empleado.nombre
    form.puesto = empleado.puesto
    form.email = empleado.email
    form.status = empleado.status
    form.puesto = empleado.puesto
    form.pais = empleado.pais
    form.departamento = empleado.departamento
    form.codigo_postal = empleado.codigo_postal
    form.estado =empleado.estado
    form.fecha_ingreso = empleado.fecha_ingreso
    form.calle = empleado.calle
    form.telefono= empleado.telefono
    form.colonia = empleado.colonia
    form.ciudad = empleado.ciudad
    form.numero = empleado.numero
}

const cancelarEdicion = () => {
    editando.value = false
    empleadoEditando.value = null
    form.reset()
}

const eliminar = (id) => {
    if (confirm('¿Seguro que quieres eliminar este empleado?')) {
        router.delete(`/empleados/${id}`, {
            preserveScroll: true
        })
    }
}
</script>


<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Empleados
            </h2>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-sm rounded">

                    <!-- FORMULARIO -->
                    <form @submit.prevent="submit" class="mb-8">

                        <div class="grid grid-cols-3 gap-4">

                            <!-- Datos básicos -->
                            <div>
                                <input
                                    v-model="form.nombre"
                                    placeholder="Nombre *"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.nombre ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.nombre" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.nombre }}
                                </p>
                            </div>

                            <div>
                                <input
                                    v-model="form.email"
                                    placeholder="Email *"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.email ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.email" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.email }}
                                </p>
                            </div>

                            <div>
                                <input
                                    v-model="form.puesto"
                                    placeholder="Puesto *"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.puesto ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.puesto" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.puesto }}
                                </p>
                            </div>


                            <div>
                                <input
                                    v-model="form.telefono"
                                    placeholder="Teléfono"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.telefono ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.telefono" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.telefono }}
                                </p>
                            </div>

                            <input v-model="form.departamento" placeholder="Departamento" class="border p-2 rounded" />
                            <div>
                                <input
                                    v-model="form.fecha_ingreso"
                                    type="date"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.fecha_ingreso ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.fecha_ingreso" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.fecha_ingreso }}
                                </p>
                            </div>

                        

                        
                            <input v-model="form.calle" placeholder="Calle" class="border p-2 rounded" />
                            <input v-model="form.numero" placeholder="Número" class="border p-2 rounded" />
                            <input v-model="form.colonia" placeholder="Colonia" class="border p-2 rounded" />

                            <div>
                                <input
                                    v-model="form.codigo_postal"
                                    placeholder="Código Postal"
                                    class="border p-2 rounded w-full"
                                    :class="erroresFront.codigo_postal ? 'border-red-500' : 'border-gray-300'"
                                />

                                <p v-if="erroresFront.codigo_postal" class="text-red-500 text-sm mt-1">
                                    {{ erroresFront.codigo_postal }}
                                </p>
                            </div>

                            <input v-model="form.ciudad" placeholder="Ciudad" class="border p-2 rounded" />
                            <input v-model="form.estado" placeholder="Estado" class="border p-2 rounded" />

                            <input v-model="form.pais" placeholder="País" class="border p-2 rounded" />

                            <!-- Status -->
                            <select v-model="form.status" class="border p-2 rounded">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>

                        </div>

                        <div class="mt-6 flex gap-3">
                            <button
                                type="submit"
                                :disabled="Object.keys(erroresFront).length > 0"
                                :class="[
                                    'px-4 py-2 text-white rounded transition',
                                    Object.keys(erroresFront).length > 0
                                        ? 'bg-gray-400 cursor-not-allowed'
                                        : 'bg-blue-600 hover:bg-blue-700'
                                ]"
                            >
                                {{ editando ? 'Actualizar empleado' : 'Crear empleado' }}
                            </button>

                            <input
                                v-model="search"
                                @input="buscar"
                                placeholder="Buscar por nombre..."
                                class="border p-2 rounded mb-4"
                            />




                            <button
                                v-if="editando"
                                type="button"
                                @click="cancelarEdicion"
                                class="px-4 py-2 bg-gray-500 text-white rounded"
                            >
                                Cancelar
                            </button>
                        </div>
                    </form>

                    <!-- TABLA -->
                    <table class="w-full border">
                        <thead>
                        <tr class="border-b bg-gray-100">
                            <th class="p-4 text-left">Empleado</th>
                            <th class="p-4 text-left">Información Laboral</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-left">Acciones</th>
                        </tr>
                        </thead>

                        <tbody>
                        <tr 
                            v-for="empleado in empleados.data" 
                            :key="empleado.id" 
                            class="border-b hover:bg-gray-50 transition"
                        >
                            <!-- Información principal -->
                            <td class="p-4">
                                <div class="font-semibold text-gray-800">
                                    {{ empleado.nombre }}
                                </div>

                                <div class="text-sm text-gray-600">
                                    Correo: {{ empleado.email }}
                                </div>

                                <div class="text-sm text-gray-600" v-if="empleado.telefono">
                                    Teléfono: {{ empleado.telefono }}
                                </div>


                                 <div class="text-sm text-gray-600" v-if="empleado.telefono">
                                    Fecha de ingreso: {{ empleado.fecha_ingreso }}
                                </div>

                                <div class="text-xs text-gray-500 mt-1">
                                    Ubicación: 
                                    {{ empleado.calle }} {{ empleado.numero }},
                                    {{ empleado.colonia }},
                                    {{ empleado.ciudad }},
                                    {{empleado.codigo_postal}},
                                    {{ empleado.estado }},
                                    {{ empleado.pais }}
                                </div>

                            </td>

                            
                            <td class="p-4">
                                <div class="font-medium">{{ empleado.puesto }}</div>
                                <div class="text-sm text-gray-500">
                                  Departamento:  {{ empleado.departamento }}
                                </div>
                            </td>

                            
                            <td class="p-4">
                                <span
                                    :class="[
                                        'px-3 py-1 rounded-full text-white text-xs font-semibold',
                                        empleado.status === 'activo'
                                            ? 'bg-green-500'
                                            : 'bg-red-500'
                                    ]"
                                >
                                    {{ empleado.status.toUpperCase() }}
                                </span>
                            </td>

                            <!-- Acciones -->
                            <td class="p-4 space-x-2">
                                <button
                                    @click="editar(empleado)"
                                    class="bg-yellow-500 text-white px-3 py-1 rounded"
                                >
                                    Editar
                                </button>

                                <button
                                    @click="eliminar(empleado.id)"
                                    class="bg-red-600 text-white px-3 py-1 rounded"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>

                        <tr v-if="empleados.length === 0">
                            <td colspan="4" class="p-4 text-center text-gray-500">
                                No hay empleados registrados
                            </td>
                        </tr>
                    </tbody>

                    </table>
                    <div class="mt-6 flex justify-center gap-2">
                        <button
                            v-for="link in empleados.links"
                            :key="link.label"
                            v-html="link.label"
                            :disabled="!link.url"
                            @click="router.visit(link.url)"
                            class="px-3 py-1 border rounded"
                            :class="{
                                'bg-blue-600 text-white': link.active,
                                'opacity-50 cursor-not-allowed': !link.url
                            }"
                        />
                    </div>


                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
