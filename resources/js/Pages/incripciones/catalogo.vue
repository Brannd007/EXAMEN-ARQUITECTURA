<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Navbar mejorado -->
    <nav class="bg-gray-800/80 backdrop-blur-md border-b border-gray-700/50 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <router-link to="/home" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-lg">L</span>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
              LEARNIT
            </h1>
          </router-link>
          <div class="flex items-center space-x-2">
            <router-link 
              to="/home" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Inicio
            </router-link>
            <router-link 
              to="/mis-cursos" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Mis Cursos
            </router-link>
            <router-link 
              to="/mi-perfil" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Mi Perfil
            </router-link>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <!-- Header mejorado -->
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-white mb-4">Catálogo de Cursos</h2>
        <p class="text-xl text-gray-400">Explora todos los cursos disponibles</p>
      </div>

      <!-- Barra de búsqueda mejorada -->
      <div class="mb-8 max-w-2xl mx-auto">
        <div class="relative">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="🔍 Buscar cursos por nombre o descripción..."
            class="w-full rounded-xl bg-gray-800/80 backdrop-blur-sm border border-gray-700/50 text-white placeholder-gray-400 shadow-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/50 px-6 py-4 text-lg transition-all duration-200"
          />
        </div>
      </div>

      <div v-if="isLoading" class="text-center py-20">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
        <p class="mt-4 text-gray-400 text-lg">Cargando cursos...</p>
      </div>

      <div v-else-if="filteredCursos.length === 0" class="text-center py-20">
        <div class="text-6xl mb-4">📚</div>
        <p class="text-gray-400 text-xl mb-2">No se encontraron cursos</p>
        <p class="text-gray-500">Intenta con otra búsqueda</p>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="curso in filteredCursos"
          :key="curso.id"
          class="group bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-6 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:scale-105 hover:shadow-indigo-500/20"
        >
          <div class="mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 text-2xl">
              📖
            </div>
            <h3 class="text-xl font-bold text-white mb-2 group-hover:text-indigo-400 transition-colors">
              {{ curso.nombre }}
            </h3>
            <p class="text-gray-400 text-sm mb-4 line-clamp-2">
              {{ curso.descripcion || 'Sin descripción disponible' }}
            </p>
          </div>
          
          <div class="flex justify-between items-center pt-4 border-t border-gray-700/50">
            <span class="text-indigo-400 font-semibold text-sm">
              ⏱️ {{ curso.duracion || 'N/A' }}
            </span>
            <router-link
              :to="`/inscribirse?id=${curso.id}`"
              class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-lg text-sm font-medium text-white shadow-lg hover:shadow-indigo-500/50 transition-all duration-200 transform hover:scale-105"
            >
              Inscribirse
            </router-link>
          </div>
        </div>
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

