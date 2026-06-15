<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4">
    <div class="max-w-2xl mx-auto">
      <div class="bg-white rounded-2xl shadow-lg p-8">

        <!-- En-tête -->
        <div class="flex items-center gap-4 mb-6">
          <router-link to="/" class="text-indigo-500 hover:text-indigo-700 text-sm transition-colors">
            ← Nouveau formulaire
          </router-link>
          <h1 class="text-2xl font-bold text-gray-800">Modifier mes informations</h1>
        </div>

        <!-- Chargement -->
        <div v-if="loadingData" class="text-center py-12 text-gray-400">
          Chargement des données…
        </div>

        <!-- Erreur de chargement -->
        <div v-else-if="loadError" class="p-4 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
          {{ loadError }}
        </div>

        <form v-else @submit.prevent="submitForm" novalidate>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
              <input v-model="form.nom" type="text"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.nom ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('nom')" />
              <p v-if="errors.nom" class="text-red-500 text-xs mt-1">{{ errors.nom }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
              <input v-model="form.prenom" type="text"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.prenom ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('prenom')" />
              <p v-if="errors.prenom" class="text-red-500 text-xs mt-1">{{ errors.prenom }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
              <input v-model="form.email" type="email"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.email ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('email')"
                @blur="validateField('email')" />
              <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone <span class="text-red-500">*</span></label>
              <input v-model="form.telephone" type="tel" placeholder="0612345678" maxlength="10"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.telephone ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('telephone')"
                @blur="validateField('telephone')" />
              <p v-if="errors.telephone" class="text-red-500 text-xs mt-1">{{ errors.telephone }}</p>
            </div>

            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Adresse <span class="text-red-500">*</span></label>
              <input v-model="form.adresse" type="text"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.adresse ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('adresse')" />
              <p v-if="errors.adresse" class="text-red-500 text-xs mt-1">{{ errors.adresse }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Code postal <span class="text-red-500">*</span></label>
              <input v-model="form.code_postal" type="text" placeholder="75001" maxlength="5"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.code_postal ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @input="validateField('code_postal')"
                @blur="validateField('code_postal')" />
              <p v-if="errors.code_postal" class="text-red-500 text-xs mt-1">{{ errors.code_postal }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Ville <span class="text-red-500">*</span></label>
              <input v-model="form.ville" type="text"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                :class="errors.ville ? 'border-red-400 bg-red-50' : 'border-gray-300'"
                @blur="validateField('ville')" />
              <p v-if="errors.ville" class="text-red-500 text-xs mt-1">{{ errors.ville }}</p>
            </div>

            <!-- Commentaire — textarea conserve les sauts de ligne nativement -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
              <textarea v-model="form.commentaire" rows="5"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition resize-y"
              ></textarea>
            </div>
          </div>

          <div v-if="serverError" class="mt-5 p-4 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
            {{ serverError }}
          </div>
          <div v-if="successMessage" class="mt-5 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
            {{ successMessage }}
          </div>

          <button type="submit" :disabled="loading"
            class="mt-8 w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            <span v-if="loading">Mise à jour…</span>
            <span v-else>Mettre à jour mes informations</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/api/axios.js'

const route = useRoute()
const contactId = route.params.id

const form = reactive({
  nom: '', prenom: '', email: '', telephone: '',
  adresse: '', code_postal: '', ville: '', commentaire: '',
})

const errors      = reactive({})
const loading     = ref(false)
const loadingData = ref(true)
const loadError   = ref('')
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

onMounted(async () => {
  try {
    const { data } = await api.get(`/contacts/${contactId}`)
    Object.assign(form, {
      nom:          data.nom,
      prenom:       data.prenom,
      email:        data.email,
      telephone:    data.telephone,
      adresse:      data.adresse,
      code_postal:  data.code_postal,
      ville:        data.ville,
      commentaire:  data.commentaire ?? '',
    })
  } catch {
    loadError.value = 'Impossible de charger les données de ce contact.'
  } finally {
    loadingData.value = false
  }
})

async function submitForm() {
  serverError.value = ''
  successMessage.value = ''

  if (!validateAll()) return

  loading.value = true
  try {
    await api.put(`/contacts/${contactId}`, form)
    successMessage.value = 'Vos informations ont été mises à jour avec succès !'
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
