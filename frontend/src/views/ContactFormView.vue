<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4">
    <div class="max-w-2xl mx-auto">
      <div class="bg-white rounded-2xl shadow-lg p-8">
        <!-- En-tête -->
        <h1 class="text-3xl font-bold text-gray-800 mb-1">Formulaire de contact</h1>
        <p class="text-gray-500 mb-8">Remplissez le formulaire ci-dessous pour nous contacter.</p>

        <form @submit.prevent="submitForm" novalidate>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Nom -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
              <input
                v-model="form.nom"
                type="text"
                autocomplete="family-name"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.nom ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('nom')"
              />
              <p v-if="errors.nom" class="text-red-500 text-xs mt-1">{{ errors.nom }}</p>
            </div>

            <!-- Prénom -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
              <input
                v-model="form.prenom"
                type="text"
                autocomplete="given-name"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.prenom ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('prenom')"
              />
              <p v-if="errors.prenom" class="text-red-500 text-xs mt-1">{{ errors.prenom }}</p>
            </div>

            <!-- Email — validé dès la saisie -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
              <input
                v-model="form.email"
                type="email"
                autocomplete="email"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.email ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('email')"
                @blur="validateField('email')"
              />
              <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>
            </div>

            <!-- Téléphone — 10 chiffres, norme française -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
              <input
                v-model="form.telephone"
                type="tel"
                placeholder="0612345678"
                maxlength="10"
                autocomplete="tel"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.telephone ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('telephone')"
                @blur="validateField('telephone')"
              />
              <p v-if="errors.telephone" class="text-red-500 text-xs mt-1">{{ errors.telephone }}</p>
            </div>

            <!-- Adresse -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Adresse <span class="text-red-500">*</span></label>
              <input
                v-model="form.adresse"
                type="text"
                autocomplete="street-address"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.adresse ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('adresse')"
              />
              <p v-if="errors.adresse" class="text-red-500 text-xs mt-1">{{ errors.adresse }}</p>
            </div>

            <!-- Code postal -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Code postal <span class="text-red-500">*</span></label>
              <input
                v-model="form.code_postal"
                type="text"
                placeholder="75001"
                maxlength="5"
                autocomplete="postal-code"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.code_postal ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('code_postal')"
                @blur="validateField('code_postal')"
              />
              <p v-if="errors.code_postal" class="text-red-500 text-xs mt-1">{{ errors.code_postal }}</p>
            </div>

            <!-- Ville -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Ville <span class="text-red-500">*</span></label>
              <input
                v-model="form.ville"
                type="text"
                autocomplete="address-level2"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.ville ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('ville')"
              />
              <p v-if="errors.ville" class="text-red-500 text-xs mt-1">{{ errors.ville }}</p>
            </div>

            <!-- Commentaire — sauts de ligne conservés -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
              <textarea
                v-model="form.commentaire"
                rows="5"
                placeholder="Votre message..."
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition resize-y"
              ></textarea>
              <p class="text-gray-400 text-xs mt-1">Les sauts de ligne seront conservés.</p>
            </div>
          </div>

          <!-- Erreur serveur -->
          <div v-if="serverError" class="mt-5 p-4 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
            {{ serverError }}
          </div>

          <!-- Succès -->
          <div v-if="successMessage" class="mt-5 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
            {{ successMessage }}
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="mt-8 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="loading">Envoi en cours…</span>
            <span v-else>Envoyer le formulaire</span>
          </button>

          <div class="mt-6 text-center">
            <router-link to="/admin/login" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">
              Espace administrateur
            </router-link>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/axios.js'

const router = useRouter()

const form = reactive({
  nom: '',
  prenom: '',
  email: '',
  telephone: '',
  adresse: '',
  code_postal: '',
  ville: '',
  commentaire: '',
})

const errors = reactive({})
const loading = ref(false)
const serverError = ref('')
const successMessage = ref('')

const validators = {
  nom:         (v) => v.trim() ? null : 'Le nom est obligatoire.',
  prenom:      (v) => v.trim() ? null : 'Le prénom est obligatoire.',
  email: (v) => {
    if (!v.trim()) return "L'adresse email est obligatoire."
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? null : "L'adresse email n'est pas valide."
  },
  telephone: (v) => {
    if (!v.trim()) return 'Le numéro de téléphone est obligatoire.'
    return /^0[1-9][0-9]{8}$/.test(v) ? null : 'Le numéro doit comporter exactement 10 chiffres (ex : 0612345678).'
  },
  adresse:     (v) => v.trim() ? null : "L'adresse est obligatoire.",
  code_postal: (v) => {
    if (!v.trim()) return 'Le code postal est obligatoire.'
    return /^[0-9]{5}$/.test(v) ? null : 'Le code postal doit comporter exactement 5 chiffres.'
  },
  ville:       (v) => v.trim() ? null : 'La ville est obligatoire.',
}

function validateField(field) {
  const err = validators[field]?.(form[field] ?? '')
  if (err) errors[field] = err
  else delete errors[field]
}

function validateAll() {
  Object.keys(validators).forEach(validateField)
  return Object.keys(errors).length === 0
}

async function submitForm() {
  serverError.value = ''
  successMessage.value = ''

  if (!validateAll()) return

  loading.value = true
  try {
    const { data } = await api.post('/contacts', form)
    successMessage.value = 'Formulaire envoyé ! Redirection vers la modification…'
    setTimeout(() => router.push({ name: 'contact-edit', params: { id: data.contact.id } }), 1400)
  } catch (err) {
    if (err.response?.status === 422) {
      Object.entries(err.response.data.errors).forEach(([field, msgs]) => {
        errors[field] = msgs[0]
      })
    } else {
      serverError.value = 'Une erreur est survenue. Veuillez réessayer.'
    }
  } finally {
    loading.value = false
  }
}
</script>
