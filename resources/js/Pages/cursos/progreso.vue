<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Navbar mejorado -->
    <nav class="bg-gray-800/80 backdrop-blur-md border-b border-gray-700/50 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <Link href="/home" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-lg">L</span>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
              LEARNIT
            </h1>
          </Link>
          <div class="flex items-center space-x-2">
            <Link 
              href="/mis-cursos" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              ← Volver
            </Link>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50">
        <div class="text-center mb-8">
          <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mx-auto flex items-center justify-center mb-4 shadow-lg">
            <span class="text-3xl">📊</span>
          </div>
          <h2 class="text-4xl font-bold text-white mb-2">{{ curso.nombre || 'Mi Progreso' }}</h2>
          <p class="text-xl text-gray-400">Revisa tu avance en el curso</p>
        </div>

        <div v-if="isLoading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
          <p class="mt-4 text-gray-400">Cargando información...</p>
        </div>

        <div v-else class="space-y-8">
          <!-- Barra de progreso general mejorada -->
          <div class="bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-2xl p-6 border border-gray-600/50 shadow-lg">
            <div class="flex justify-between items-center mb-4">
              <span class="text-xl font-bold text-white">Progreso General</span>
              <span class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
                {{ progreso }}%
              </span>
            </div>
            <div class="w-full bg-gray-700/50 rounded-full h-5 overflow-hidden shadow-inner">
              <div
                class="bg-gradient-to-r from-indigo-600 to-purple-600 h-5 rounded-full transition-all duration-500 shadow-lg"
                :style="{ width: `${progreso}%` }"
              ></div>
            </div>
          </div>

          <!-- Módulos del curso mejorados -->
          <div class="space-y-4">
            <h3 class="text-2xl font-bold text-white mb-6 flex items-center">
              <span class="mr-2">📚</span>
              Módulos del Curso
            </h3>
            
            <div
              v-for="(modulo, index) in modulos"
              :key="index"
              class="group bg-gradient-to-br from-gray-700/50 to-gray-800/50 rounded-xl p-5 border border-gray-600/50 hover:border-indigo-500/50 transition-all duration-200"
            >
              <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-3">
                  <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold">
                    {{ index + 1 }}
                  </div>
                  <h4 class="text-lg font-bold text-white">{{ modulo.nombre }}</h4>
                </div>
                <span 
                  class="px-3 py-1 rounded-full text-xs font-semibold"
                  :class="modulo.completado ? 'bg-green-500/20 text-green-400 border border-green-500/50' : 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/50'"
                >
                  {{ modulo.completado ? '✓ Completado' : 'En progreso' }}
                </span>
              </div>
              <p class="text-gray-400 text-sm mb-4 ml-13">{{ modulo.descripcion }}</p>
              <div class="w-full bg-gray-700/50 rounded-full h-3 overflow-hidden">
                <div
                  class="bg-gradient-to-r from-indigo-500 to-purple-500 h-3 rounded-full transition-all duration-500"
                  :style="{ width: `${modulo.progreso}%` }"
                ></div>
              </div>
              <div class="mt-2 text-right text-xs text-gray-500">{{ modulo.progreso }}%</div>
            </div>
          </div>

          <!-- Estadísticas mejoradas -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <div class="bg-gradient-to-br from-indigo-600/20 to-purple-600/20 rounded-2xl p-6 border border-indigo-500/30 text-center shadow-lg">
              <div class="text-4xl font-bold text-indigo-400 mb-2">{{ modulos.length }}</div>
              <div class="text-sm text-gray-300 font-medium">Módulos Totales</div>
            </div>
            <div class="bg-gradient-to-br from-green-600/20 to-emerald-600/20 rounded-2xl p-6 border border-green-500/30 text-center shadow-lg">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ modulosCompletados }}</div>
              <div class="text-sm text-gray-300 font-medium">Completados</div>
            </div>
            <div class="bg-gradient-to-br from-yellow-600/20 to-orange-600/20 rounded-2xl p-6 border border-yellow-500/30 text-center shadow-lg">
              <div class="text-4xl font-bold text-yellow-400 mb-2">{{ horasEstudiadas }}</div>
              <div class="text-sm text-gray-300 font-medium">Horas Estudiadas</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'

const curso = ref({})
const progreso = ref(0)
const modulos = ref([])
const horasEstudiadas = ref(0)
const isLoading = ref(true)

const modulosCompletados = computed(() => {
  return modulos.value.filter(m => m.completado).length
})

onMounted(async () => {
  try {
    // Obtener cursoId de la URL query string
    const urlParams = new URLSearchParams(window.location.search)
    const cursoId = urlParams.get('curso')
    const token = localStorage.getItem('token')

    if (cursoId) {
      const response = await axios.get(
        `https://newsproject-production-cebc.up.railway.app/api/cursos/${cursoId}/progreso`,
        {
          headers: {
            Authorization: `Bearer ${token}`
          }
        }
      )
      
      const data = response.data
      curso.value = data.curso || {}
      progreso.value = data.progreso || 0
      modulos.value = data.modulos || []
      horasEstudiadas.value = data.horas_estudiadas || 0
    } else {
      // Datos de ejemplo
      curso.value = { nombre: 'Curso de Ejemplo' }
      progreso.value = 45
      modulos.value = [
        { nombre: 'Módulo 1: Introducción', descripcion: 'Conceptos básicos', progreso: 100, completado: true },
        { nombre: 'Módulo 2: Fundamentos', descripcion: 'Aprende lo esencial', progreso: 60, completado: false },
        { nombre: 'Módulo 3: Avanzado', descripcion: 'Temas avanzados', progreso: 0, completado: false }
      ]
      horasEstudiadas.value = 12
    }
  } catch (error) {
    console.error('Error al cargar progreso:', error)
    // Datos de ejemplo si falla la API
    curso.value = { nombre: 'Curso de Ejemplo' }
    progreso.value = 45
    modulos.value = [
      { nombre: 'Módulo 1: Introducción', descripcion: 'Conceptos básicos', progreso: 100, completado: true },
      { nombre: 'Módulo 2: Fundamentos', descripcion: 'Aprende lo esencial', progreso: 60, completado: false }
    ]
    horasEstudiadas.value = 12
  } finally {
    isLoading.value = false
  }
})
</script>

