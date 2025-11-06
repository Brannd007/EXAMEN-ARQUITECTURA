<script setup>
import { ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'

const email = ref('')
const password = ref('')
const isLoading = ref(false)
const showPassword = ref(false) // <- estado del ojo


const loginUser = () => {
  isLoading.value = true
  router.post('/login', {
    Email: email.value,
    Password: password.value
  }, {
    onSuccess: (page) => {
      // si el backend devuelve token/user en props
      const token = page.props?.token
      const user = page.props?.user
      if (token) {
        localStorage.setItem('token', token)
        localStorage.setItem('userData', JSON.stringify(user || {}))
        router.visit('/home')
      } else {
        // si el backend redirige con sesión normal, navegar al dashboard
        router.visit('/dashboard')
      }
    },
    onError: (errors) => {
      const msgs = errors ? Object.values(errors).flat().join(', ') : 'Credenciales inválidas.'
      alert('Error al iniciar sesión: ' + msgs)
    },
    onFinish: () => {
      isLoading.value = false
    }
  })
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-900 via-gray-900 to-gray-800 flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-gray-800/70 backdrop-blur-md rounded-2xl shadow-2xl border border-gray-700 p-10">
      <!-- Header -->
      <div class="text-center mb-10">
        <img src="/public/images/Learn.png" alt="LearnIt" class="mx-auto h-16 w-auto mb-4 drop-shadow-[0_4px_12px_rgba(79,70,229,.45)]"/>
        <h2 class="text-3xl md:text-3xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-300 via-sky-300 to-emerald-300">
          Iniciar Sesión
        </h2>
        <p class="mt-2 text-gray-400">Acceda a su cuenta para continuar</p>
      </div>

      <!-- Formulario -->
      <form @submit.prevent="loginUser" class="space-y-6">
        <div>
          <label for="email" class="text-center block text-sm font-medium text-gray-300 mb-4">Correo electrónico</label>
          <input
            v-model="email"
            type="email"
            id="email"
            placeholder="Ingrese su email...."
            class="w-full text-center block rounded-xl bg-gray-700/50 border border-gray-600 text-white placeholder-gray-400 shadow-inner focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0 px-4 py-2 transition-all duration-200"
            required
          />
        </div>

        <div>
          <label for="password" class="text-center block text-sm font-medium text-gray-300 mb-4">Contraseña</label>
          <div class="relative">
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              id="password"
              placeholder="Ingrese su contraseña..."
              class="w-full text-center block rounded-xl bg-gray-700/50 border border-gray-600 text-white placeholder-gray-400 shadow-inner focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-0 px-4 py-2 pr-10 transition-all duration-200"
              required
            />
            <button
              type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-200"
              @click="showPassword = !showPassword"
              :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'">
              <!-- eye -->
              <svg v-if="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                <circle cx="12" cy="12" r="3" />
              </svg>
              <!-- eye-off -->
              <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                  d="M3 3l18 18M9.88 9.88A3 3 0 0112 9c4.5 0 7.5 3 9 6-.6 1.08-1.44 2.19-2.5 3.18M6.5 6.5C4.53 7.89 3.11 9.79 3 12c1.5 3 4.5 6 9 6 1.12 0 2.2-.2 3.2-.58"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit"
          :disabled="isLoading"
          class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-lg transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
          {{ isLoading ? 'Ingresando...' : 'Ingresar' }}
        </button>

        <p class="text-center text-sm text-gray-300 mt-5">
          ¿No tiene cuenta?
          <Link href="/registro" class="text-indigo-400 hover:text-indigo-300 font-semibold">
            Regístrese aquí
          </Link>
        </p>
      </form>
    </div>
  </div>
</template>
