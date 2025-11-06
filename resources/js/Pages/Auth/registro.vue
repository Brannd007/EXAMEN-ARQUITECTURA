<script setup>
import { ref } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'

const showPassword = ref(false)
const showConfirmPassword = ref(false)

const form = useForm({
  Nombre: '',
  Email: '',
  Password: '',
  Password_confirmation: '',
  Rol: 'Alumno',
})

const registerUser = () => {
  form.post('/registro', {
    preserveScroll: true,
    onSuccess: () => {
      alert('Registro exitoso. Inicia sesión.')
      router.visit('/login')
    },
    onError: (errors) => {
      const msgs = Object.values(errors).flat().join(', ')
      alert('Error al registrarse: ' + msgs)
    },
  })
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-gray-800/50 backdrop-blur-sm rounded-xl shadow-2xl p-8 border border-gray-700">
      <div class="text-center mb-10">
        <img src="/public/images/Learn.png" alt="LearnIt" class="mx-auto h-19 w-auto mb-4 drop-shadow-[0_4px_12px_rgba(79,70,229,.45)]"/>
        <h2 class="text-3xl md:text-3xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-300 via-sky-300 to-emerald-300">
          Registrarse
        </h2>
        <p class="mt-2 text-gray-400">Ingrese los datos para crear su cuenta</p>
      </div>

      <form @submit.prevent="registerUser" class="space-y-6">
        <div>
          <label for="nombre" class="text-center block text-sm font-medium text-gray-300 mb-4">Nombre</label>
          <input
            v-model="form.Nombre"
            id="nombre"
            type="text"
            placeholder="Ingrese su nombre"
            class="text-center block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
            required
          />
          <p v-if="form.errors.Nombre" class="mt-1 text-sm text-red-400">{{ form.errors.Nombre }}</p>
        </div>

        <div>
          <label for="email" class="text-center block text-sm font-medium text-gray-300 mb-4">Email</label>
          <input
            v-model="form.Email"
            id="email"
            type="email"
            placeholder="Ingrese su correo electrónico"
            class="text-center block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
            required
          />
          <p v-if="form.errors.Email" class="mt-1 text-sm text-red-400">{{ form.errors.Email }}</p>
        </div>

        <div>
          <label for="password" class="text-center block text-sm font-medium text-gray-300 mb-4">Contraseña</label>
          <div class="relative">
            <input
              v-model="form.Password"
              :type="showPassword ? 'text' : 'password'"
              id="password"
              placeholder="************"
              class="text-center block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 pr-10"
              required
              minlength="8"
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
          <p v-if="form.errors.Password" class="mt-1 text-sm text-red-400">{{ form.errors.Password }}</p>
        </div>

        <div>
          <label for="password_confirmation" class="text-center block text-sm font-medium text-gray-300 mb-4">Confirmar contraseña</label>
          <div class="relative">
            <input
              v-model="form.Password_confirmation"
              :type="showConfirmPassword ? 'text' : 'password'"
              id="password_confirmation"
              placeholder="************"
              class="text-center block w-full rounded-lg bg-gray-700/50 border-gray-600 text-white placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5 pr-10"
              required
              minlength="8"
            />
            <button
              type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-200"
              @click="showConfirmPassword = !showConfirmPassword"
              :aria-label="showConfirmPassword ? 'Ocultar confirmación' : 'Mostrar confirmación'">
              <!-- eye -->
              <svg v-if="!showConfirmPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
          <p v-if="form.errors.Password_confirmation" class="mt-1 text-sm text-red-400">{{ form.errors.Password_confirmation }}</p>
        </div>

        <div>
          <label for="rol" class="text-center block text-sm font-medium text-gray-300 mb-4">Desea ser?</label>
          <select
            v-model="form.Rol"
            id="rol"
            class="text-center block w-full rounded-lg bg-green-600/100 border-gray-600 text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-2.5"
            required
          >
            <option value="Alumno">Alumno</option>
            <option value="Profesor">Profesor</option>
            <option value="Administrador">Administrador</option>
          </select>
          <p v-if="form.errors.Rol" class="mt-1 text-sm text-red-400">{{ form.errors.Rol }}</p>
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full py-2.5 px-4 rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
        >
          {{ form.processing ? 'Registrando...' : 'Registrarse' }}
        </button>

        <p class="text-center text-sm text-gray-300">
          ¿Ya tienes cuenta?
          <Link href="/login" class="text-indigo-400 hover:text-indigo-300 font-semibold">Inicia sesión aquí</Link>
        </p>
      </form>
    </div>
  </div>
</template>
