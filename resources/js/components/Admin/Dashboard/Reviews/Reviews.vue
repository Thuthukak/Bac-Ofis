<template>
  <div class="max-w-8xl m-4">
    <!-- Page header -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1>Client Reviews</h1>
        <p class="text-sm text-gray-500 mt-1">
          Add reviews as clients send them. Published reviews appear on the website straight away.
        </p>
      </div>
      <div v-if="reviews.length" class="flex items-center gap-4 rounded-xl bg-[#faf6ef] px-4 py-3">
        <div class="flex" aria-hidden="true">
          <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" class="h-5 w-5"
               :class="n <= Math.round(average) ? 'text-[#f2a93b]' : 'text-gray-300'" fill="currentColor">
            <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z"/>
          </svg>
        </div>
        <p class="text-sm text-gray-600">
          <strong class="text-[#106658]">{{ average.toFixed(1) }}</strong> average ·
          {{ reviews.length }} {{ reviews.length === 1 ? 'review' : 'reviews' }}
        </p>
      </div>
    </div>

    <!-- Status message -->
    <div v-if="notice.text" role="status"
         :class="['mb-4 rounded-lg px-4 py-3 text-sm', notice.type === 'error' ? 'bg-red-50 text-red-700' : 'bg-apex-secondary text-apex-primary']">
      {{ notice.text }}
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(520px,600px)_1fr] items-start">
      <!-- ============ Form ============ -->
      <form @submit.prevent="save"
            class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm xl:sticky xl:top-4">
        <h2 class="mb-5">{{ editingId ? 'Edit review' : 'Add a review' }}</h2>

        <!-- Name + service side by side -->
        <div class="grid gap-4 sm:grid-cols-2 mb-4">
          <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Client name *</span>
            <input v-model.trim="form.client_name" type="text" maxlength="100" required
                   placeholder="e.g. Thandi M."
                   class="field" :class="{ 'field-error': errors.client_name }" />
            <span v-if="errors.client_name" class="err">{{ errors.client_name[0] }}</span>
            <span v-else class="block text-xs text-gray-400 mt-1">First name and initial is best for privacy.</span>
          </label>

          <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Service (optional)</span>
            <select v-model="form.service" class="field" :disabled="servicesLoading">
              <option value="">{{ servicesLoading ? 'Loading services…' : 'Not specified' }}</option>
              <option v-for="s in services" :key="s" :value="s">{{ s }}</option>
            </select>
          </label>
        </div>

        <!-- Rating + date side by side -->
        <div class="grid gap-4 sm:grid-cols-2 mb-4">
          <fieldset>
            <legend class="block text-sm font-medium text-gray-700 mb-1">Rating *</legend>
            <div class="flex items-center gap-0.5" role="radiogroup" aria-label="Rating">
              <button v-for="n in 5" :key="n" type="button"
                      role="radio" :aria-checked="form.rating === n" :aria-label="`${n} star${n > 1 ? 's' : ''}`"
                      @click="form.rating = n" @mouseenter="hoverRating = n" @mouseleave="hoverRating = 0"
                      class="rounded p-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#178f7c]">
                <svg viewBox="0 0 24 24" class="h-8 w-8 transition-colors"
                     :class="n <= (hoverRating || form.rating) ? 'text-[#f2a93b]' : 'text-gray-300'" fill="currentColor">
                  <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z"/>
                </svg>
              </button>
            </div>
            <span v-if="errors.rating" class="err">{{ errors.rating[0] }}</span>
            <span v-else class="block text-xs text-gray-400 mt-1">{{ form.rating ? `${form.rating} out of 5` : 'Select a rating' }}</span>
          </fieldset>

          <label class="block">
            <span class="block text-sm font-medium text-gray-700 mb-1">Date received</span>
            <input v-model="form.reviewed_at" type="date" :max="today" class="field" />
          </label>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 mb-4">
          <label class="block mb-4">
            <span class="block text-sm font-medium text-gray-700 mb-1">Client's comment *</span>
            <textarea v-model.trim="form.comment" rows="6" maxlength="2000" required
                      placeholder="Paste or type the client's comment as they wrote it…"
                      class="field resize-y" :class="{ 'field-error': errors.comment }"></textarea>
            <span class="flex justify-between text-xs text-gray-400 mt-1">
              <span v-if="errors.comment" class="err !mt-0">{{ errors.comment[0] }}</span>
              <span v-else></span>
              <span>{{ form.comment.length }} / 2000</span>
            </span>
          </label>
        </div> 

        <!-- Publishing options grouped -->
        <div class="mb-5 rounded-xl bg-[#faf6ef] p-3 space-y-3">
          <label class="flex items-center justify-between gap-4 cursor-pointer">
            <span class="text-sm text-gray-700">Show on website </span>
            <input v-model="form.is_published" type="checkbox" class="h-5 w-5 accent-[#178f7c]" />
          </label>

          <template v-if="!editingId">
            <hr class="border-[#efe6d6]" />
            <label class="flex items-start gap-3 text-sm text-gray-600 cursor-pointer">
              <input v-model="form.consent" type="checkbox" class="mt-0.5 h-4 w-4 accent-[#178f7c]" />
              <span> The client has agreed to their review being published on the website.</span>
            </label>
            <span v-if="errors.consent" class="err">{{ errors.consent[0] }}</span>
          </template>
        </div>

        <div class="flex gap-3">
          <button type="submit" :disabled="saving" class="btn apex-btn-primary">
            {{ saving ? 'Saving…' : editingId ? 'Save changes' : 'Save review' }}
          </button>
          <button v-if="editingId" type="button" @click="resetForm"
                  class="rounded-xl border border-gray-300 px-4 py-3 font-medium text-gray-600 hover:bg-gray-50">
            Cancel
          </button>
        </div>
      </form>

      <!-- ============ Reviews ============ -->
      <section class="min-w-0">
        <!-- Toolbar -->
        <div v-if="reviews.length" class="mb-4 flex flex-wrap items-center justify-between gap-3">
          <p class="text-sm text-gray-500">
            Showing <strong class="text-gray-700">{{ rangeStart }}–{{ rangeEnd }}</strong>
            of {{ reviews.length }}
          </p>

          <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 text-sm text-gray-500">
              Per page
              <select v-model.number="pageSize" class="rounded-lg border border-gray-300 bg-white px-2 py-1.5 text-sm text-gray-700">
                <option v-for="n in pageSizes" :key="n" :value="n">{{ n }}</option>
              </select>
            </label>

            <!-- View toggle -->
            <div class="inline-flex rounded-xl border border-gray-300 bg-white p-0.5" role="group" aria-label="View mode">
              <button type="button" @click="viewMode = 'cards'" :aria-pressed="viewMode === 'cards'"
                      class="view-btn" :class="{ 'view-btn-active': viewMode === 'cards' }">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
                  <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                Cards
              </button>
              <button type="button" @click="viewMode = 'table'" :aria-pressed="viewMode === 'table'"
                      class="view-btn" :class="{ 'view-btn-active': viewMode === 'table' }">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M3 6h18M3 12h18M3 18h18"/>
                </svg>
                Table
              </button>
            </div>
          </div>
        </div>

        <div v-if="loading" class="rounded-2xl border border-dashed border-gray-300 p-10 text-center text-gray-500">
          Loading reviews…
        </div>

        <div v-else-if="loadError" class="rounded-2xl bg-red-50 p-6 text-center text-red-700">
          Couldn't load reviews.
          <button class="ml-1 font-semibold underline" @click="fetchReviews">Try again</button>
        </div>

        <div v-else-if="!reviews.length" class="rounded-2xl border border-dashed border-gray-300 p-10 text-center">
          <p class="font-medium text-gray-700">No reviews yet</p>
          <p class="mt-1 text-sm text-gray-500">Add your first review using the form.</p>
        </div>

        <template v-else>
          <!-- Card view -->
          <ul v-if="viewMode === 'cards'" class="grid gap-4 2xl:grid-cols-2">
            <li v-for="r in pagedReviews" :key="r.id"
                class="flex flex-col rounded-2xl border bg-white p-5 shadow-sm transition"
                :class="[editingId === r.id ? 'border-[#178f7c] ring-2 ring-[#178f7c]/20' : 'border-gray-200', !r.is_published && 'opacity-70']">
              <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                  <p class="font-semibold text-apex-secondary">{{ r.client_name }}</p>
                  <p class="text-xs text-gray-500">
                    <span v-if="r.service">{{ r.service }} · </span>{{ formatDate(r.reviewed_at) }}
                  </p>
                </div>
                <div class="flex" :aria-label="`${r.rating} out of 5`">
                  <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" class="h-4 w-4"
                       :class="n <= r.rating ? 'text-[#f2a93b]' : 'text-gray-300'" fill="currentColor">
                    <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z"/>
                  </svg>
                </div>
              </div>

              <p class="mt-3 flex-1 whitespace-pre-line text-gray-700 leading-relaxed">{{ r.comment }}</p>

              <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-3">
                <button type="button" @click="togglePublished(r)" :aria-pressed="r.is_published"
                        class="flex items-center gap-2 text-sm">
                  <span class="relative inline-block h-5 w-9 rounded-full transition"
                        :class="r.is_published ? 'bg-apex-secondary' : 'bg-gray-300'">
                    <span class="absolute top-0.5 h-4 w-4 rounded-full bg-white transition-all"
                          :class="r.is_published ? 'left-[18px]' : 'left-0.5'"></span>
                  </span>
                  <span :class="r.is_published ? 'text-apex-secondary' : 'text-gray-500'">
                    {{ r.is_published ? 'Visible on website' : 'Hidden' }}
                  </span>
                </button>
                <div class="flex gap-4 text-sm font-medium">
                  <button type="button" class="text-apex-gray hover:underline" @click="startEdit(r)">Edit</button>
                  <button type="button" class="text-apex-danger hover:underline" @click="remove(r)">Delete</button>
                </div>
              </div>
            </li>
          </ul>

          <!-- Table view -->
          <div v-else class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
            <table class="w-full min-w-[760px] text-left text-sm">
              <thead class="bg-[#faf6ef] text-white">
                <tr>
                  <th class="th">Client</th>
                  <th class="th">Service</th>
                  <th class="th">Rating</th>
                  <th class="th w-[32%]">Comment</th>
                  <th class="th">Date</th>
                  <th class="th">Website</th>
                  <th class="th text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-for="r in pagedReviews" :key="r.id"
                    class="align-top transition"
                    :class="[editingId === r.id ? 'bg-[#178f7c]/5' : 'hover:bg-gray-50', !r.is_published && 'text-gray-400']">
                  <td class="td font-semibold text-apex-secondary whitespace-nowrap">{{ r.client_name }}</td>
                  <td class="td text-gray-600">{{ r.service || '—' }}</td>
                  <td class="td">
                    <div class="flex" :aria-label="`${r.rating} out of 5`">
                      <svg v-for="n in 5" :key="n" viewBox="0 0 24 24" class="h-4 w-4"
                           :class="n <= r.rating ? 'text-[#f2a93b]' : 'text-gray-300'" fill="currentColor">
                        <path d="M12 2.5l2.94 6.1 6.56.9-4.8 4.6 1.2 6.6L12 17.5l-5.9 3.2 1.2-6.6-4.8-4.6 6.56-.9L12 2.5z"/>
                      </svg>
                    </div>
                  </td>
                  <td class="td">
                    <p class="line-clamp-3 text-gray-700" :title="r.comment">{{ r.comment }}</p>
                  </td>
                  <td class="td whitespace-nowrap text-gray-600">{{ formatDate(r.reviewed_at) }}</td>
                  <td class="td">
                    <button type="button" @click="togglePublished(r)" :aria-pressed="r.is_published"
                            :aria-label="r.is_published ? 'Hide from website' : 'Show on website'">
                      <span class="relative inline-block h-5 w-9 rounded-full transition"
                            :class="r.is_published ? 'bg-apex-secondary' : 'bg-gray-300'">
                        <span class="absolute top-0.5 h-4 w-4 rounded-full bg-white transition-all"
                              :class="r.is_published ? 'left-[18px]' : 'left-0.5'"></span>
                      </span>
                    </button>
                  </td>
                  <td class="td whitespace-nowrap text-right font-medium">
                    <button type="button" class="text-apex-gray hover:underline" @click="startEdit(r)">Edit</button>
                    <button type="button" class="ml-4 text-apex-danger hover:underline" @click="remove(r)">Delete</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <nav v-if="totalPages > 1" class="mt-5 flex flex-wrap items-center justify-center gap-1.5" aria-label="Pagination">
            <button type="button" class="page-btn" :disabled="page === 1" @click="goTo(page - 1)">Previous</button>
            <template v-for="(p, i) in pageNumbers" :key="i">
              <span v-if="p === '…'" class="px-1 text-gray-400">…</span>
              <button v-else type="button" class="page-btn min-w-[2.25rem]"
                      :class="{ 'page-btn-active': p === page }"
                      :aria-current="p === page ? 'page' : undefined"
                      @click="goTo(p)">{{ p }}</button>
            </template>
            <button type="button" class="page-btn" :disabled="page === totalPages" @click="goTo(page + 1)">Next</button>
          </nav>
        </template>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import axios from 'axios'

const today = new Date().toISOString().slice(0, 10)

const blankForm = () => ({
  client_name: '',
  service: '',
  rating: 0,
  comment: '',
  reviewed_at: today,
  is_published: true,
  consent: false,
})

const form = ref(blankForm())
const errors = ref({})
const editingId = ref(null)
const hoverRating = ref(0)
const saving = ref(false)

const reviews = ref([])
const loading = ref(false)
const loadError = ref(false)

const services = ref([])
const servicesLoading = ref(false)

const notice = ref({ type: '', text: '' })
let noticeTimer = null

/* ---------- View mode + pagination ---------- */
const pageSizes = [5, 10, 20, 50]

const readPref = (key, fallback) => {
  try { return localStorage.getItem(key) || fallback } catch { return fallback }
}
const writePref = (key, value) => {
  try { localStorage.setItem(key, value) } catch { /* ignore */ }
}

const viewMode = ref(readPref('reviews:view', 'cards') === 'table' ? 'table' : 'cards')
const pageSize = ref(Number(readPref('reviews:pageSize', 10)) || 10)
const page = ref(1)

watch(viewMode, (v) => writePref('reviews:view', v))
watch(pageSize, (v) => {
  writePref('reviews:pageSize', v)
  page.value = 1
})

const totalPages = computed(() => Math.max(1, Math.ceil(reviews.value.length / pageSize.value)))

// Keeps the current page valid after deleting the last item on a page
watch(totalPages, (t) => {
  if (page.value > t) page.value = t
})

const pagedReviews = computed(() => {
  const start = (page.value - 1) * pageSize.value
  return reviews.value.slice(start, start + pageSize.value)
})

const rangeStart = computed(() => (reviews.value.length ? (page.value - 1) * pageSize.value + 1 : 0))
const rangeEnd = computed(() => Math.min(page.value * pageSize.value, reviews.value.length))

// e.g. 1 … 4 5 6 … 12
const pageNumbers = computed(() => {
  const total = totalPages.value
  const current = page.value
  if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1)

  const pages = new Set([1, total, current, current - 1, current + 1])
  const sorted = [...pages].filter((p) => p >= 1 && p <= total).sort((a, b) => a - b)

  const out = []
  sorted.forEach((p, i) => {
    if (i && p - sorted[i - 1] > 1) out.push('…')
    out.push(p)
  })
  return out
})

const goTo = (p) => {
  page.value = Math.min(Math.max(1, p), totalPages.value)
}

/* ---------- Data ---------- */
const average = computed(() =>
  reviews.value.length
    ? reviews.value.reduce((sum, r) => sum + r.rating, 0) / reviews.value.length
    : 0
)

const showNotice = (text, type = 'success') => {
  notice.value = { type, text }
  clearTimeout(noticeTimer)
  noticeTimer = setTimeout(() => (notice.value = { type: '', text: '' }), 4000)
}

const formatDate = (d) =>
  d ? new Date(d + 'T00:00:00').toLocaleDateString('en-ZA', { day: 'numeric', month: 'short', year: 'numeric' }) : 'No date'

const fetchReviews = async () => {
  loading.value = true
  loadError.value = false
  try {
    const { data } = await axios.get('/api/reviews')
    reviews.value = data
  } catch (e) {
    console.error('Error fetching reviews:', e)
    loadError.value = true
  } finally {
    loading.value = false
  }
}

const fetchServices = async () => {
  servicesLoading.value = true
  try {
    const { data } = await axios.get('/api/services', { params: { status: 'active' } })
    const list = Array.isArray(data) ? data : data.data || []
    services.value = list.map((s) => s.name)
  } catch (e) {
    console.error('Error fetching services:', e)
  } finally {
    servicesLoading.value = false
  }
}

const resetForm = () => {
  form.value = blankForm()
  errors.value = {}
  editingId.value = null
}

const startEdit = (r) => {
  editingId.value = r.id
  errors.value = {}
  form.value = {
    client_name: r.client_name,
    service: r.service || '',
    rating: r.rating,
    comment: r.comment,
    reviewed_at: r.reviewed_at || '',
    is_published: r.is_published,
    consent: true,
  }
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const save = async () => {
  errors.value = {}
  if (!form.value.rating) {
    errors.value = { rating: ['Please select a rating.'] }
    return
  }

  saving.value = true
  const payload = { ...form.value, service: form.value.service || null, reviewed_at: form.value.reviewed_at || null }

  try {
    if (editingId.value) {
      const { data } = await axios.put(`/api/reviews/${editingId.value}`, payload)
      const i = reviews.value.findIndex((r) => r.id === data.id)
      if (i !== -1) reviews.value[i] = data
      showNotice('Review updated.')
    } else {
      await axios.post('/api/reviews', payload)
      await fetchReviews() // keeps the newest-first ordering from the server
      page.value = 1 // new review is at the top
      showNotice(payload.is_published ? 'Review saved and now live on the website.' : 'Review saved as hidden.')
    }
    resetForm()
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors || {}
    } else {
      console.error('Error saving review:', e)
      showNotice('The review could not be saved. Please try again.', 'error')
    }
  } finally {
    saving.value = false
  }
}

const togglePublished = async (r) => {
  const next = !r.is_published
  r.is_published = next // optimistic
  try {
    await axios.put(`/api/reviews/${r.id}`, {
      client_name: r.client_name,
      service: r.service,
      rating: r.rating,
      comment: r.comment,
      reviewed_at: r.reviewed_at,
      is_published: next,
    })
    showNotice(next ? 'Review is now visible on the website.' : 'Review hidden from the website.')
  } catch (e) {
    r.is_published = !next
    showNotice('Could not change visibility. Please try again.', 'error')
  }
}

const remove = async (r) => {
  if (!confirm(`Delete the review from ${r.client_name}? This cannot be undone.`)) return
  try {
    await axios.delete(`/api/reviews/${r.id}`)
    reviews.value = reviews.value.filter((x) => x.id !== r.id)
    if (editingId.value === r.id) resetForm()
    showNotice('Review deleted.')
  } catch (e) {
    showNotice('Could not delete the review. Please try again.', 'error')
  }
}

onMounted(() => {
  fetchReviews()
  fetchServices()
})
</script>

<style scoped>
h1 { font-size: 2.5rem; font-weight: 800; color: #1b2a4a; letter-spacing: -0.02em; margin: 0 0 4px; }
h2 { font-size: 1.5rem; font-weight: 600; color: #0b111f; letter-spacing: -0.02em; margin: 0 0 4px; }

.field {
  width: 100%;
  border: 2px solid #e5e9e6;
  border-radius: 0.75rem;
  padding: 0.65rem 0.9rem;
  background: #fff;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.field:focus {
  outline: none;
  border-color: #e8629b;
  box-shadow: 0 0 0 4px rgba(232, 98, 155, 0.12);
}
.field-error { border-color: #c0392b; }
.err {
  display: block;
  margin-top: 0.25rem;
  font-size: 0.8rem;
  color: #c0392b;
}

/* View toggle */
.view-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  border-radius: 0.65rem;
  padding: 0.4rem 0.8rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #6b7280;
  transition: background-color 0.15s, color 0.15s;
}
.view-btn:hover { color: #106658; }
.view-btn-active,
.view-btn-active:hover {
  background: #106658;
  color: #fff;
}

/* Table */
.th { padding: 0.75rem 1rem; font-size: 0.8rem; font-weight: 600; background: #0f2655dc; }
.td { padding: 0.85rem 1rem; }
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Pagination */
.page-btn {
  border: 1px solid #d1d5db;
  border-radius: 0.65rem;
  background: #fff;
  padding: 0.4rem 0.75rem;
  font-size: 0.875rem;
  font-weight: 500;
  color: #4b5563;
  transition: background-color 0.15s, border-color 0.15s;
}
.page-btn:hover:not(:disabled) { background: #f9fafb; }
.page-btn:disabled { opacity: 0.4; cursor: not-allowed; }
.page-btn-active,
.page-btn-active:hover:not(:disabled) {
  background: #106658;
  border-color: #106658;
  color: #fff;
}
</style>