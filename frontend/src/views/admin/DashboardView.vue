<template>
  <div class="min-h-screen bg-gray-100">

    <!-- ─── Header ─── -->
    <header class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center shadow-lg">
      <div class="flex items-center gap-3">
        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span class="text-lg font-bold">NicolarInfo — Administration</span>
      </div>
      <div class="flex items-center gap-4">
        <span class="text-gray-300 text-sm hidden sm:inline">{{ adminUser?.name }}</span>
        <button
          @click="logout"
          class="text-sm bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition-colors"
        >
          Déconnexion
        </button>
      </div>
    </header>

    <!-- ─── Contenu principal ─── -->
    <main class="p-6">
      <div class="max-w-7xl mx-auto">

        <!-- Barre de titre -->
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-xl font-semibold text-gray-700">
            Contacts enregistrés
            <span class="ml-2 text-sm font-normal text-gray-400">({{ contacts.length }} entrée{{ contacts.length !== 1 ? 's' : '' }})</span>
          </h2>
          <button
            @click="loadContacts"
            class="text-sm text-indigo-600 hover:text-indigo-800 transition-colors flex items-center gap-1"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            Actualiser
          </button>
        </div>

        <!-- Chargement -->
        <div v-if="loading" class="text-center py-16 text-gray-400">
          Chargement…
        </div>

        <!-- Liste vide -->
        <div v-else-if="!contacts.length"
          class="text-center py-16 bg-white rounded-xl shadow text-gray-400">
          Aucun contact enregistré pour le moment.
        </div>

        <!-- Tableau -->
        <div v-else class="bg-white rounded-xl shadow overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left">
              <tr>
                <th class="px-4 py-3 text-gray-600 font-semibold">Nom</th>
                <th class="px-4 py-3 text-gray-600 font-semibold">Prénom</th>
                <th class="px-4 py-3 text-gray-600 font-semibold">Email</th>
                <th class="px-4 py-3 text-gray-600 font-semibold">Téléphone</th>
                <th class="px-4 py-3 text-gray-600 font-semibold">Ville</th>
                <th class="px-4 py-3 text-gray-600 font-semibold">Inscription</th>
                <th class="px-4 py-3 text-gray-600 font-semibold text-center">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="contact in contacts"
                :key="contact.id"
                class="border-b border-gray-100 hover:bg-gray-50 transition-colors"
              >
                <td class="px-4 py-3 font-medium text-gray-800">{{ contact.nom }}</td>
                <td class="px-4 py-3 text-gray-600">{{ contact.prenom }}</td>
                <td class="px-4 py-3 text-gray-600">{{ contact.email }}</td>
                <td class="px-4 py-3 text-gray-600 font-mono">{{ contact.telephone }}</td>
                <td class="px-4 py-3 text-gray-600">{{ contact.ville }}</td>
                <td class="px-4 py-3 text-gray-400">{{ formatDate(contact.created_at) }}</td>
                <td class="px-4 py-3">
                  <div class="flex justify-center gap-2">
                    <button
                      @click="openEditModal(contact)"
                      class="text-xs bg-indigo-50 text-indigo-600 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors"
                    >
                      Modifier
                    </button>
                    <button
                      @click="confirmDelete(contact)"
                      class="text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors"
                    >
                      Supprimer
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>

    <!-- ═══ Modal Modification ═══ -->
    <Teleport to="body">
      <div v-if="editModal.open"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
        @click.self="closeEditModal"
      >
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
          <div class="p-8">
            <div class="flex justify-between items-center mb-6">
              <h3 class="text-xl font-bold text-gray-800">Modifier le contact</h3>
              <button @click="closeEditModal" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
            </div>

            <form @submit.prevent="saveContact" novalidate>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                  <input v-model="editForm.nom" type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.nom ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.nom" class="text-red-500 text-xs mt-1">{{ editErrors.nom }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                  <input v-model="editForm.prenom" type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.prenom ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.prenom" class="text-red-500 text-xs mt-1">{{ editErrors.prenom }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                  <input v-model="editForm.email" type="email"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.email ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.email" class="text-red-500 text-xs mt-1">{{ editErrors.email }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                  <input v-model="editForm.telephone" type="tel" maxlength="10"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 font-mono"
                    :class="editErrors.telephone ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.telephone" class="text-red-500 text-xs mt-1">{{ editErrors.telephone }}</p>
                </div>

                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Adresse *</label>
                  <input v-model="editForm.adresse" type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.adresse ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.adresse" class="text-red-500 text-xs mt-1">{{ editErrors.adresse }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Code postal *</label>
                  <input v-model="editForm.code_postal" type="text" maxlength="5"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.code_postal ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.code_postal" class="text-red-500 text-xs mt-1">{{ editErrors.code_postal }}</p>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Ville *</label>
                  <input v-model="editForm.ville" type="text"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    :class="editErrors.ville ? 'border-red-400 bg-red-50' : 'border-gray-300'" />
                  <p v-if="editErrors.ville" class="text-red-500 text-xs mt-1">{{ editErrors.ville }}</p>
                </div>

                <!-- Commentaire — whitespace-pre-line dans la textarea, affiché dans le textarea -->
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Commentaire</label>
                  <textarea v-model="editForm.commentaire" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-y whitespace-pre-line"
                  ></textarea>
                </div>
              </div>

              <div v-if="editServerError" class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-600 text-sm">
                {{ editServerError }}
              </div>

              <div class="flex gap-3 mt-6">
                <button type="button" @click="closeEditModal"
                  class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                  Annuler
                </button>
                <button type="submit" :disabled="editLoading"
                  class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg transition-colors disabled:opacity-50">
                  <span v-if="editLoading">Sauvegarde…</span>
                  <span v-else>Sauvegarder</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- ═══ Modal Confirmation Suppression ═══ -->
    <Teleport to="body">
      <div v-if="deleteModal.open"
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
        @click.self="deleteModal.open = false"
      >
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
          <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-red-100 mb-4">
              <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-800">Confirmer la suppression</h3>
          </div>
          <p class="text-gray-600 text-center mb-6">
            Voulez-vous supprimer définitivement le contact de
            <strong>{{ deleteModal.contact?.prenom }} {{ deleteModal.contact?.nom }}</strong> ?
            Cette action est irréversible.
          </p>
          <div class="flex gap-3">
            <button @click="deleteModal.open = false"
              class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg hover:bg-gray-50 transition-colors">
              Annuler
            </button>
            <button @click="deleteContact" :disabled="deleteLoading"
              class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition-colors disabled:opacity-50">
              <span v-if="deleteLoading">Suppression…</span>
              <span v-else>Supprimer</span>
            </button>
          </div>
        </div>
      </div>
    </Teleport>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api/axios.js'

const router    = useRouter()
const contacts  = ref([])
const loading   = ref(true)
const adminUser = ref(JSON.parse(localStorage.getItem('admin_user') || 'null'))

// ── Modal Modification ──
const editModal      = reactive({ open: false, contactId: null })
const editForm       = reactive({ nom: '', prenom: '', email: '', telephone: '', adresse: '', code_postal: '', ville: '', commentaire: '' })
const editErrors     = reactive({})
const editLoading    = ref(false)
const editServerError = ref('')

// ── Modal Suppression ──
const deleteModal   = reactive({ open: false, contact: null })
const deleteLoading = ref(false)

// ── Chargement ──
async function loadContacts() {
  loading.value = true
  try {
    const { data } = await api.get('/admin/contacts')
    contacts.value = data
  } catch {
    // l'interceptor axios gère le 401
  } finally {
    loading.value = false
  }
}

// ── Déconnexion ──
async function logout() {
  try { await api.post('/admin/logout') } catch { /* token peut déjà être invalide */ }
  localStorage.removeItem('admin_token')
  localStorage.removeItem('admin_user')
  router.push({ name: 'admin-login' })
}

// ── Formatage ──
function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString('fr-FR', {
    day: '2-digit', month: '2-digit', year: 'numeric',
  })
}

// ── Modification ──
function openEditModal(contact) {
  Object.assign(editForm, { ...contact, commentaire: contact.commentaire ?? '' })
  editModal.contactId = contact.id
  editModal.open      = true
  Object.keys(editErrors).forEach((k) => delete editErrors[k])
  editServerError.value = ''
}

function closeEditModal() {
  editModal.open      = false
  editModal.contactId = null
}

const editValidators = {
  nom:         (v) => v?.trim() ? null : 'Le nom est obligatoire.',
  prenom:      (v) => v?.trim() ? null : 'Le prénom est obligatoire.',
  email:       (v) => !v?.trim() ? "L'email est obligatoire." : !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? 'Email invalide.' : null,
  telephone:   (v) => !/^0[1-9][0-9]{8}$/.test(v ?? '') ? 'Téléphone : 10 chiffres requis (ex : 0612345678).' : null,
  adresse:     (v) => v?.trim() ? null : "L'adresse est obligatoire.",
  code_postal: (v) => !/^[0-9]{5}$/.test(v ?? '') ? 'Code postal : 5 chiffres requis.' : null,
  ville:       (v) => v?.trim() ? null : 'La ville est obligatoire.',
}

async function saveContact() {
  Object.keys(editErrors).forEach((k) => delete editErrors[k])
  let valid = true
  Object.entries(editValidators).forEach(([field, fn]) => {
    const err = fn(editForm[field])
    if (err) { editErrors[field] = err; valid = false }
  })
  if (!valid) return

  editLoading.value = true
  try {
    await api.put(`/admin/contacts/${editModal.contactId}`, editForm)
    await loadContacts()
    closeEditModal()
  } catch (err) {
    if (err.response?.status === 422) {
      Object.entries(err.response.data.errors).forEach(([f, m]) => { editErrors[f] = m[0] })
    } else {
      editServerError.value = 'Une erreur est survenue.'
    }
  } finally {
    editLoading.value = false
  }
}

// ── Suppression ──
function confirmDelete(contact) {
  deleteModal.contact = contact
  deleteModal.open    = true
}

async function deleteContact() {
  deleteLoading.value = true
  try {
    await api.delete(`/admin/contacts/${deleteModal.contact.id}`)
    contacts.value  = contacts.value.filter((c) => c.id !== deleteModal.contact.id)
    deleteModal.open = false
  } catch {
    deleteModal.open = false
  } finally {
    deleteLoading.value = false
  }
}

onMounted(loadContacts)
</script>
