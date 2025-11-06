// ...existing code...
<script setup>
import { ref, onMounted, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'

const userData = ref(null)

onMounted(() => {
  const userDataString = localStorage.getItem('userData')
  if (userDataString) {
    try {
      userData.value = JSON.parse(userDataString)
    } catch (e) {
      userData.value = null
    }
  }
})

const userDisplayName = computed(() => {
  if (!userData.value) return 'Usuario'
  return userData.value.Nombre || userData.value.nombre || userData.value.email || 'Usuario'
})

const logout = () => {
  router.post('/logout', {}, {
    onSuccess: () => {
      localStorage.removeItem('token')
      localStorage.removeItem('userData')
      router.visit('/login')
    }
  })
}
</script>


<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Navbar mejorado -->
    <nav class="bg-gray-800/80 backdrop-blur-md border-b border-gray-700/50 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-lg">L</span>
            </div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
              LEARNIT
            </h1>
          </div>
          <div class="flex items-center space-x-2">
            <Link
              href="/catalogo"
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Catálogo
            </Link>
            <Link
              href="/mis-cursos"
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Mis Cursos
            </Link>
            <Link
              href="/mi-perfil"
              class="text-gray-300 hover:text-white hover:bg-gray-700/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Mi Perfil
            </Link>
            <button
              @click="logout"
              class="text-gray-300 hover:text-white hover:bg-red-600/50 px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200"
            >
              Cerrar Sesión
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section mejorado -->
    <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <div class="inline-block mb-4">
          <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mx-auto flex items-center justify-center shadow-2xl">
            <span class="text-3xl">👋</span>
          </div>
        </div>
        <h2 class="text-5xl font-bold text-white mb-4">
          ¡Bienvenido, <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">{{ userDisplayName }}!</span>
        </h2>
        <p class="text-xl text-gray-400 max-w-2xl mx-auto">
          Continúa tu aprendizaje y explora nuevas oportunidades educativas
        </p>
      </div>

      <!-- Cards mejoradas -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <Link
          href="/catalogo"
          class="group bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:scale-105 hover:shadow-indigo-500/20"
        >
          <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl mx-auto mb-6 flex items-center justify-center text-4xl transform group-hover:rotate-12 transition-transform duration-300">
              📚
            </div>
            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-indigo-400 transition-colors">
              Catálogo de Cursos
            </h3>
            <p class="text-gray-400 group-hover:text-gray-300 transition-colors">
              Explora todos los cursos disponibles y encuentra el perfecto para ti
            </p>
            <div class="mt-6 text-indigo-400 font-semibold group-hover:translate-x-2 transition-transform inline-block">
              Explorar →
            </div>
          </div>
        </Link>

        <Link
          href="/mis-cursos"
          class="group bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:scale-105 hover:shadow-indigo-500/20"
        >
          <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl mx-auto mb-6 flex items-center justify-center text-4xl transform group-hover:rotate-12 transition-transform duration-300">
              🎓
            </div>
            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-indigo-400 transition-colors">
              Mis Cursos
            </h3>
            <p class="text-gray-400 group-hover:text-gray-300 transition-colors">
              Gestiona tus cursos inscritos y continúa tu aprendizaje
            </p>
            <div class="mt-6 text-indigo-400 font-semibold group-hover:translate-x-2 transition-transform inline-block">
              Ver cursos →
            </div>
          </div>
        </Link>

        <Link
          href="/progreso"
          class="group bg-gradient-to-br from-gray-800/80 to-gray-900/80 backdrop-blur-sm rounded-2xl shadow-2xl p-8 border border-gray-700/50 hover:border-indigo-500/50 transition-all duration-300 hover:scale-105 hover:shadow-indigo-500/20"
        >
          <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl mx-auto mb-6 flex items-center justify-center text-4xl transform group-hover:rotate-12 transition-transform duration-300">
              📊
            </div>
            <h3 class="text-2xl font-bold text-white mb-3 group-hover:text-indigo-400 transition-colors">
              Mi Progreso
            </h3>
            <p class="text-gray-400 group-hover:text-gray-300 transition-colors">
              Revisa tu avance académico y logros alcanzados
            </p>
            <div class="mt-6 text-indigo-400 font-semibold group-hover:translate-x-2 transition-transform inline-block">
              Ver progreso →
            </div>
          </div>
        </Link>
      </div>
    </div>
  </div>
</template>



