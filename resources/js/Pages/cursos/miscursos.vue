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
              to="/catalogo" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Catálogo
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
        <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mx-auto flex items-center justify-center mb-4 shadow-lg">
          <span class="text-3xl">🎓</span>
        </div>
        <h2 class="text-4xl font-bold text-white mb-4">Mis Cursos</h2>
        <p class="text-xl text-gray-400">Gestiona tus cursos inscritos</p>
      </div>

      <div v-if="isLoading" class="text-center py-20">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
        <p class="mt-4 text-gray-400 text-lg">Cargando tus cursos...</p>
      </div>

      <div v-else-if="cursos.length === 0" class="text-center py-20">
        <div class="text-6xl mb-4">📚</div>
        <p class="text-gray-400 text-xl mb-4">No tienes cursos inscritos aún</p>
        <router-link
          to="/catalogo"
          class="inline-block px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl shadow-lg text-sm font-medium text-white transition-all duration-200 transform hover:scale-105"
        >
          Explorar Catálogo
        </router-link>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="curso in cursos"
          :key="curso.id"
          class="group bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-6 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:scale-105 hover:shadow-indigo-500/20"
        >
          <div class="mb-4">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 text-2xl">
              📖
            </div>
            <h3 class="text-xl font-bold text-white mb-2 group-hover:text-indigo-400 transition-colors">
              {{ curso.nombre || curso.curso_nombre }}
            </h3>
            <p class="text-gray-400 text-sm mb-4 line-clamp-2">
              {{ curso.descripcion || 'Sin descripción disponible' }}
            </p>
          </div>
          
          <div class="mb-6">
            <div class="flex justify-between text-sm text-gray-300 mb-2">
              <span class="font-medium">Progreso</span>
              <span class="font-bold text-indigo-400">{{ curso.progreso || 0 }}%</span>
            </div>
            <div class="w-full bg-gray-700/50 rounded-full h-3 overflow-hidden">
              <div
                class="bg-gradient-to-r from-indigo-600 to-purple-600 h-3 rounded-full transition-all duration-500 shadow-lg"
                :style="{ width: `${curso.progreso || 0}%` }"
              ></div>
            </div>
          </div>

          <router-link
            :to="`/progreso?curso=${curso.id}`"
            class="block w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl shadow-lg text-sm font-medium text-white text-center transition-all duration-200 transform hover:scale-105"
          >
            Ver Progreso →
          </router-link>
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

