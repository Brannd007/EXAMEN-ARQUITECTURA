<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
    <nav class="bg-gray-800/50 backdrop-blur-sm border-b border-gray-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <h1 class="text-2xl font-bold text-white">Mi App</h1>
          <div class="flex space-x-4">
            <router-link to="/catalogo" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Catálogo
            </router-link>
            <router-link to="/mis-cursos" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Mis Cursos
            </router-link>
            <button @click="logout" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Cerrar Sesión
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-white mb-4">Bienvenido</h2>
        <p class="text-xl text-gray-400">{{ userData?.nombre || 'Usuario' }}</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <router-link to="/catalogo" class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-6 border border-gray-700 hover:border-indigo-500 transition-colors duration-200">
          <div class="text-center">
            <div class="text-4xl mb-4">📚</div>
            <h3 class="text-xl font-bold text-white mb-2">Catálogo de Cursos</h3>
            <p class="text-gray-400">Explora todos los cursos disponibles</p>
          </div>
        </router-link>

        <router-link to="/mis-cursos" class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-6 border border-gray-700 hover:border-indigo-500 transition-colors duration-200">
          <div class="text-center">
            <div class="text-4xl mb-4">🎓</div>
            <h3 class="text-xl font-bold text-white mb-2">Mis Cursos</h3>
            <p class="text-gray-400">Gestiona tus cursos inscritos</p>
          </div>
        </router-link>

        <router-link to="/progreso" class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-6 border border-gray-700 hover:border-indigo-500 transition-colors duration-200">
          <div class="text-center">
            <div class="text-4xl mb-4">📊</div>
            <h3 class="text-xl font-bold text-white mb-2">Mi Progreso</h3>
            <p class="text-gray-400">Revisa tu avance académico</p>
          </div>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const userData = ref(null)

onMounted(() => {
  const userDataString = localStorage.getItem('userData')
  if (userDataString) {
    userData.value = JSON.parse(userDataString)
  }
})

const logout = () => {
  localStorage.removeItem('token')
  localStorage.removeItem('userData')
  router.push('/login')
}
</script>

