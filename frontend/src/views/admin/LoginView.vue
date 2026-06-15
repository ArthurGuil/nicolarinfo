<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center px-4">
    <div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-md">

      <!-- Logo / Titre -->
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-gray-800 mb-4">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Espace Administrateur</h1>
        <p class="text-gray-500 text-sm mt-1">Connectez-vous pour accéder au back-office</p>
      </div>

      <form @submit.prevent="login" novalidate>
        <!-- Email -->
        <div class="mb-5">
          <label class="block text-sm font-medium text-gray-700 mb-1">Adresse email</label>
          <input
            v-model="form.email"
            type="email"
            autocomplete="email"
            placeholder="admin@admin.fr"
            class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-600 transition"
            :class="errors.email ? 'border-red-400 bg-red-50' : 'border-gray-300'"
          />
          <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>
        </div>

        <!-- Mot de passe -->
        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
          <input
            v-model="form.password"
            type="password"
            autocomplete="current-password"
            placeholder="••••••••"
            class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-600 transition"
            :class="errors.password ? 'border-red-400 bg-red-50' : 'border-gray-300'"
          />
          <p v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password }}</p>
        </div>

        <!-- Erreur serveur -->
        <div v-if="serverError" class="mb-5 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
          {{ serverError }}
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="loading">Connexion…</span>
          <span v-else>Se connecter</span>
        </button>
      </form>

      <div class="mt-6 text-center">
        <router-link to="/" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">
          ← Retour au formulaire public
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/axios.js'

const router = useRouter()

const form = reactive({ email: '', password: '' })
const errors = reactive({})
const loading = ref(false)
const serverError = ref('')

async function login() {
  serverError.value = ''
  delete errors.email
  delete errors.password

  if (!form.email.trim()) { errors.email = "L'email est obligatoire."; return }
  if (!form.password)     { errors.password = 'Le mot de passe est obligatoire.'; return }

  loading.value = true
  try {
    const { data } = await api.post('/admin/login', {
      email:    form.email,
      password: form.password,
    })
    localStorage.setItem('admin_token', data.token)
    localStorage.setItem('admin_user', JSON.stringify(data.user))
    router.push({ name: 'admin-dashboard' })
  } catch (err) {
    if (err.response?.status === 422) {
      const errs = err.response.data.errors ?? {}
      if (errs.email)    errors.email    = errs.email[0]
      if (errs.password) errors.password = errs.password[0]
    } else {
      serverError.value = 'Identifiants incorrects ou erreur serveur.'
    }
  } finally {
    loading.value = false
  }
}
</script>
