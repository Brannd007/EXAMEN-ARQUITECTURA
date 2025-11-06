<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
    <!-- Navbar -->
    <nav class="bg-gray-800/50 backdrop-blur-sm border-b border-gray-700">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <router-link to="/home" class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">
            LEARNIT
          </router-link>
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

    <div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
      <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-8 border border-gray-700">
        <div class="text-center mb-8">
          <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mx-auto flex items-center justify-center mb-4 shadow-lg">
            <span class="text-3xl text-white">
              {{ userData?.nombre?.charAt(0)?.toUpperCase() || 'U' }}
            </span>
          </div>
          <h2 class="text-4xl font-bold text-white">Mi Perfil</h2>
          <p class="mt-2 text-gray-400">Edita tu información personal</p>
        </div>

        <form @submit.prevent="updateProfile" class="space-y-6">
          <div>
            <label for="nombre" class="block text-sm font-medium text-gray-300 mb-2">
              Nombre
            </label>
            <input
              v-model="formData.nombre"
              type="text"
              id="nombre"
              name="nombre"
              class="w-full rounded-lg bg-gray-700/50 border-gray-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
              placeholder="Ingresa tu nombre"
              required
            />
          </div>

          <div>
            <label for="apellido" class="block text-sm font-medium text-gray-300 mb-2">
              Apellido
            </label>
            <input
              v-model="formData.apellido"
              type="text"
              id="apellido"
              name="apellido"
              class="w-full rounded-lg bg-gray-700/50 border-gray-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
              placeholder="Ingresa tu apellido"
              required
            />
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
              Email
            </label>
            <input
              type="email"
              id="email"
              name="email"
              :value="userData?.email || ''"
              readonly
              class="w-full rounded-lg bg-gray-600/50 border-gray-600 text-gray-300 shadow-sm cursor-not-allowed px-4 py-2.5"
            />
            <p class="mt-1 text-sm text-gray-400">El email no se puede modificar</p>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
              Contraseña
            </label>
            <input
              v-model="formData.password"
              type="password"
              id="password"
              name="password"
              class="w-full rounded-lg bg-gray-700/50 border-gray-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
              placeholder="Ingresa tu nueva contraseña"
            />
            <p class="mt-1 text-sm text-gray-400">Deja en blanco si no deseas cambiar la contraseña</p>
          </div>

          <div class="flex items-center justify-between space-x-4 pt-4">
            <button
              type="button"
              @click="$router.push('/home')"
              class="flex-1 py-2.5 px-4 border border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-300 hover:bg-gray-700/50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
              Cancelar
            </button>
            <button
              type="submit"
              :disabled="isSaving"
              class="flex-1 py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isSaving ? 'Guardando...' : 'Guardar Cambios' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const userData = ref(null)
const isSaving = ref(false)
const formData = ref({
  nombre: '',
  apellido: '',
  password: ''
})

onMounted(() => {
  const userDataString = localStorage.getItem('userData')
  if (userDataString) {
    userData.value = JSON.parse(userDataString)
    formData.value = {
      nombre: userData.value.nombre || '',
      apellido: userData.value.apellido || '',
      password: ''
    }
  }
})

const updateProfile = async () => {
  try {
    isSaving.value = true
    const token = localStorage.getItem('token')
    
    // Preparar datos para enviar (solo incluir password si tiene valor)
    const updateData = {
      nombre: formData.value.nombre,
      apellido: formData.value.apellido
    }
    
    if (formData.value.password) {
      updateData.password = formData.value.password
    }

    const response = await axios.put(
      'https://newsproject-production-cebc.up.railway.app/api/users',
      {
        userId: userData.value.id_usuario,
        ...updateData
      },
      {
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`
        }
      }
    )

    if (response.data.success) {
      // Actualizar localStorage con los nuevos datos
      const updatedUserData = { 
        ...userData.value, 
        nombre: formData.value.nombre,
        apellido: formData.value.apellido
      }
      localStorage.setItem('userData', JSON.stringify(updatedUserData))
      userData.value = updatedUserData
      
      alert('Perfil actualizado exitosamente')
      router.push('/home')
    } else {
      throw new Error(response.data.message || 'Error al actualizar el perfil')
    }
  } catch (error) {
    console.error('Error:', error)
    // Modo desarrollo: actualizar localStorage localmente
    if (error.response?.status >= 500 || !error.response) {
      const updatedUserData = { 
        ...userData.value, 
        nombre: formData.value.nombre,
        apellido: formData.value.apellido
      }
      localStorage.setItem('userData', JSON.stringify(updatedUserData))
      userData.value = updatedUserData
      alert('Perfil actualizado (modo desarrollo)')
      router.push('/home')
    } else {
      alert('No se pudo actualizar el perfil. Intenta nuevamente.')
    }
  } finally {
    isSaving.value = false
  }
}
</script>

