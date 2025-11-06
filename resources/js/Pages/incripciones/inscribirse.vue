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
              href="/catalogo" 
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              ← Volver
            </Link>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50">
        <div class="text-center mb-8">
          <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mx-auto flex items-center justify-center mb-4 shadow-lg">
            <span class="text-3xl">✍️</span>
          </div>
          <h2 class="text-4xl font-bold text-white">Inscripción a Curso</h2>
          <p class="mt-2 text-gray-400 text-lg">Completa el formulario para inscribirte</p>
        </div>

        <div v-if="isLoading" class="text-center py-12">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-500"></div>
          <p class="mt-4 text-gray-400">Cargando información del curso...</p>
        </div>

        <form v-else @submit.prevent="inscribirse" class="space-y-6">
          <div class="bg-gray-700/30 rounded-xl p-4 border border-gray-600/50">
            <label class="block text-sm font-medium text-gray-300 mb-2">
              Curso Seleccionado
            </label>
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center text-xl">
                📚
              </div>
              <input
                :value="curso.nombre || 'Curso seleccionado'"
                type="text"
                readonly
                class="flex-1 rounded-lg bg-gray-600/50 border-gray-600 text-gray-200 shadow-sm cursor-not-allowed px-4 py-2.5 font-medium"
              />
            </div>
          </div>

          <div>
            <label for="comentario" class="block text-sm font-medium text-gray-300 mb-2">
              Comentario (Opcional)
            </label>
            <textarea
              v-model="comentario"
              id="comentario"
              rows="4"
              placeholder="Escribe algún comentario adicional sobre tu inscripción..."
              class="w-full rounded-xl bg-gray-700/50 border border-gray-600/50 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/50 px-4 py-3 transition-all duration-200"
            ></textarea>
          </div>

          <div class="flex items-center justify-between space-x-4 pt-6">
            <Link
              href="/catalogo"
              class="flex-1 py-3 px-6 border border-gray-600 rounded-xl shadow-sm text-sm font-medium text-gray-300 hover:bg-gray-700/50 hover:border-gray-500 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-center"
            >
              Cancelar
            </Link>
            <button
              type="submit"
              :disabled="isSaving"
              class="flex-1 py-3 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 rounded-xl shadow-lg text-sm font-medium text-white transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105 disabled:hover:scale-100"
            >
              {{ isSaving ? 'Inscribiendo...' : 'Confirmar Inscripción' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import axios from 'axios'

const curso = ref({})
const comentario = ref('')
const isLoading = ref(true)
const isSaving = ref(false)

onMounted(async () => {
  try {
    // Obtener cursoId de la URL query string
    const urlParams = new URLSearchParams(window.location.search)
    const cursoId = urlParams.get('id')
    if (cursoId) {
      const token = localStorage.getItem('token')
      const response = await axios.get(`https://newsproject-production-cebc.up.railway.app/api/cursos/${cursoId}`, {
        headers: {
          Authorization: `Bearer ${token}`
        }
      })
      curso.value = response.data.curso || response.data || {}
    }
  } catch (error) {
    console.error('Error al cargar curso:', error)
    const urlParams = new URLSearchParams(window.location.search)
    curso.value = { nombre: 'Curso', id: urlParams.get('id') }
  } finally {
    isLoading.value = false
  }
})

const inscribirse = async () => {
  try {
    isSaving.value = true
    const token = localStorage.getItem('token')
    const userDataString = localStorage.getItem('userData')
    const userData = userDataString ? JSON.parse(userDataString) : {}

    const urlParams = new URLSearchParams(window.location.search)
    const cursoId = urlParams.get('id') || curso.value.id

    const response = await axios.post(
      'https://newsproject-production-cebc.up.railway.app/api/inscripciones',
      {
        curso_id: cursoId,
        usuario_id: userData.id_usuario,
        comentario: comentario.value
      },
      {
        headers: {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'application/json'
        }
      }
    )

    if (response.data.success) {
      alert('Inscripción exitosa')
      router.visit('/mis-cursos')
    } else {
      throw new Error(response.data.message || 'Error al inscribirse')
    }
  } catch (error) {
    console.error('Error:', error)
    alert('No se pudo completar la inscripción')
  } finally {
    isSaving.value = false
  }
}
</script>

