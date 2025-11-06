<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-8 border border-gray-700">
      <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-white">Inscripción a Curso</h2>
        <p class="mt-2 text-gray-400">Completa el formulario para inscribirte</p>
      </div>

      <div v-if="isLoading" class="text-center text-white">
        <p>Cargando información del curso...</p>
      </div>

      <form v-else @submit.prevent="inscribirse" class="space-y-6">
        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">
            Curso
          </label>
          <input
            :value="curso.nombre || 'Curso seleccionado'"
            type="text"
            readonly
            class="w-full rounded-lg bg-gray-600/50 border-gray-600 text-gray-300 shadow-sm cursor-not-allowed px-4 py-2.5"
          />
        </div>

        <div>
          <label for="comentario" class="block text-sm font-medium text-gray-300 mb-2">
            Comentario (Opcional)
          </label>
          <textarea
            v-model="comentario"
            id="comentario"
            rows="4"
            placeholder="Escribe algún comentario adicional..."
            class="w-full rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
          ></textarea>
        </div>

        <div class="flex items-center justify-between space-x-4 pt-4">
          <button
            type="button"
            @click="$router.push('/catalogo')"
            class="flex-1 py-2.5 px-4 border border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Cancelar
          </button>
          <button
            type="submit"
            :disabled="isSaving"
            class="flex-1 py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ isSaving ? 'Inscribiendo...' : 'Confirmar Inscripción' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()
const curso = ref({})
const comentario = ref('')
const isLoading = ref(true)
const isSaving = ref(false)

onMounted(async () => {
  try {
    const cursoId = route.query.id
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
    curso.value = { nombre: 'Curso', id: route.query.id }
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

    const response = await axios.post(
      'https://newsproject-production-cebc.up.railway.app/api/inscripciones',
      {
        curso_id: curso.value.id || route.query.id,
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
      router.push('/mis-cursos')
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

