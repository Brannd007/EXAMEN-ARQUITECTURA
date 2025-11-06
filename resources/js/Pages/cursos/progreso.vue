<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
      <nav class="mb-8">
        <router-link to="/mis-cursos" class="text-indigo-400 hover:text-indigo-300 font-medium">
          ← Volver a Mis Cursos
        </router-link>
      </nav>

      <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-8 border border-gray-700">
        <div class="text-center mb-8">
          <h2 class="text-4xl font-bold text-white">{{ curso.nombre || 'Mi Progreso' }}</h2>
          <p class="mt-2 text-gray-400">Revisa tu avance en el curso</p>
        </div>

        <div v-if="isLoading" class="text-center text-white">
          <p>Cargando información...</p>
        </div>

        <div v-else class="space-y-6">
          <!-- Barra de progreso general -->
          <div class="bg-gray-700/50 rounded-lg p-6 border border-gray-600">
            <div class="flex justify-between items-center mb-2">
              <span class="text-lg font-medium text-white">Progreso General</span>
              <span class="text-lg font-bold text-indigo-400">{{ progreso }}%</span>
            </div>
            <div class="w-full bg-gray-600 rounded-full h-4">
              <div
                class="bg-indigo-600 h-4 rounded-full transition-all duration-500"
                :style="{ width: `${progreso}%` }"
              ></div>
            </div>
          </div>

          <!-- Módulos del curso -->
          <div class="space-y-4">
            <h3 class="text-xl font-bold text-white mb-4">Módulos del Curso</h3>
            
            <div
              v-for="(modulo, index) in modulos"
              :key="index"
              class="bg-gray-700/50 rounded-lg p-4 border border-gray-600"
            >
              <div class="flex items-center justify-between mb-2">
                <h4 class="text-lg font-medium text-white">{{ modulo.nombre }}</h4>
                <span class="text-sm text-gray-300">{{ modulo.completado ? '✓ Completado' : 'En progreso' }}</span>
              </div>
              <p class="text-gray-400 text-sm mb-3">{{ modulo.descripcion }}</p>
              <div class="w-full bg-gray-600 rounded-full h-2">
                <div
                  class="bg-indigo-500 h-2 rounded-full transition-all duration-300"
                  :style="{ width: `${modulo.progreso}%` }"
                ></div>
              </div>
            </div>
          </div>

          <!-- Estadísticas -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
            <div class="bg-gray-700/50 rounded-lg p-4 border border-gray-600 text-center">
              <div class="text-2xl font-bold text-indigo-400">{{ modulos.length }}</div>
              <div class="text-sm text-gray-400">Módulos Totales</div>
            </div>
            <div class="bg-gray-700/50 rounded-lg p-4 border border-gray-600 text-center">
              <div class="text-2xl font-bold text-green-400">{{ modulosCompletados }}</div>
              <div class="text-sm text-gray-400">Completados</div>
            </div>
            <div class="bg-gray-700/50 rounded-lg p-4 border border-gray-600 text-center">
              <div class="text-2xl font-bold text-yellow-400">{{ horasEstudiadas }}</div>
              <div class="text-sm text-gray-400">Horas Estudiadas</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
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
    const cursoId = route.query.curso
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

