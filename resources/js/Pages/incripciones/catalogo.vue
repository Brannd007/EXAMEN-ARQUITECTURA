<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
    <nav class="bg-gray-800/50 backdrop-blur-sm border-b border-gray-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <h1 class="text-2xl font-bold text-white">Catálogo de Cursos</h1>
          <div class="flex space-x-4">
            <router-link to="/home" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Inicio
            </router-link>
            <router-link to="/mis-cursos" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Mis Cursos
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="mb-8">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Buscar cursos..."
          class="w-full max-w-md rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
        />
      </div>

      <div v-if="isLoading" class="text-center text-white">
        <p>Cargando cursos...</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="curso in filteredCursos"
          :key="curso.id"
          class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-6 border border-gray-700 hover:border-indigo-500 transition-colors duration-200"
        >
          <h3 class="text-xl font-bold text-white mb-2">{{ curso.nombre }}</h3>
          <p class="text-gray-400 mb-4">{{ curso.descripcion || 'Sin descripción' }}</p>
          <div class="flex justify-between items-center">
            <span class="text-indigo-400 font-semibold">{{ curso.duracion || 'N/A' }}</span>
            <router-link
              :to="`/inscribirse?id=${curso.id}`"
              class="py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200"
            >
              Inscribirse
            </router-link>
          </div>
        </div>
      </div>

      <div v-if="!isLoading && filteredCursos.length === 0" class="text-center text-gray-400 py-12">
        <p>No se encontraron cursos</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const cursos = ref([])
const searchQuery = ref('')
const isLoading = ref(true)

const filteredCursos = computed(() => {
  if (!searchQuery.value) return cursos.value
  const query = searchQuery.value.toLowerCase()
  return cursos.value.filter(curso =>
    curso.nombre?.toLowerCase().includes(query) ||
    curso.descripcion?.toLowerCase().includes(query)
  )
})

onMounted(async () => {
  try {
    const token = localStorage.getItem('token')
    const response = await axios.get('https://newsproject-production-cebc.up.railway.app/api/cursos', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    cursos.value = response.data.cursos || response.data || []
  } catch (error) {
    console.error('Error al cargar cursos:', error)
    // Datos de ejemplo si falla la API
    cursos.value = [
      { id: 1, nombre: 'Vue.js Básico', descripcion: 'Aprende Vue.js desde cero', duracion: '40 horas' },
      { id: 2, nombre: 'JavaScript Avanzado', descripcion: 'Domina JavaScript moderno', duracion: '50 horas' },
      { id: 3, nombre: 'React Fundamentals', descripcion: 'Introducción a React', duracion: '45 horas' }
    ]
  } finally {
    isLoading.value = false
  }
})
</script>

