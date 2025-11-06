<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
    <nav class="bg-gray-800/50 backdrop-blur-sm border-b border-gray-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <h1 class="text-2xl font-bold text-white">Mis Cursos</h1>
          <div class="flex space-x-4">
            <router-link to="/home" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Inicio
            </router-link>
            <router-link to="/catalogo" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Catálogo
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div v-if="isLoading" class="text-center text-white">
        <p>Cargando tus cursos...</p>
      </div>

      <div v-else-if="cursos.length === 0" class="text-center py-12">
        <p class="text-gray-400 text-xl mb-4">No tienes cursos inscritos aún</p>
        <router-link
          to="/catalogo"
          class="inline-block py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200"
        >
          Explorar Catálogo
        </router-link>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="curso in cursos"
          :key="curso.id"
          class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-6 border border-gray-700 hover:border-indigo-500 transition-colors duration-200"
        >
          <h3 class="text-xl font-bold text-white mb-2">{{ curso.nombre || curso.curso_nombre }}</h3>
          <p class="text-gray-400 mb-4">{{ curso.descripcion || 'Sin descripción' }}</p>
          
          <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-300 mb-1">
              <span>Progreso</span>
              <span>{{ curso.progreso || 0 }}%</span>
            </div>
            <div class="w-full bg-gray-700 rounded-full h-2">
              <div
                class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                :style="{ width: `${curso.progreso || 0}%` }"
              ></div>
            </div>
          </div>

          <div class="flex space-x-2">
            <router-link
              :to="`/progreso?curso=${curso.id}`"
              class="flex-1 py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200 text-center"
            >
              Ver Progreso
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const cursos = ref([])
const isLoading = ref(true)

onMounted(async () => {
  try {
    const token = localStorage.getItem('token')
    const userDataString = localStorage.getItem('userData')
    const userData = userDataString ? JSON.parse(userDataString) : {}

    const response = await axios.get(
      `https://newsproject-production-cebc.up.railway.app/api/inscripciones/usuario/${userData.id_usuario}`,
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )
    cursos.value = response.data.inscripciones || response.data || []
  } catch (error) {
    console.error('Error al cargar cursos:', error)
    // Datos de ejemplo si falla la API
    cursos.value = [
      { id: 1, nombre: 'Vue.js Básico', descripcion: 'Curso de Vue.js', progreso: 45 },
      { id: 2, nombre: 'JavaScript Avanzado', descripcion: 'JavaScript moderno', progreso: 30 }
    ]
  } finally {
    isLoading.value = false
  }
})
</script>

