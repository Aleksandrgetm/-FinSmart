<script setup>
import { computed, onMounted, reactive, ref } from 'vue'

const props = defineProps({
  auth: {
    type: Object,
    required: true,
  },
  routes: {
    type: Object,
    required: true,
  },
})

const tabs = [
  { key: 'blogs', label: 'Blogs' },
  { key: 'images', label: 'Attēli' },
]

const activeTab = ref('blogs')
const blogPosts = ref([])
const photos = ref([])
const blogImageFile = ref(null)
const photoFile = ref(null)
const errorMessage = ref('')

const loading = reactive({
  blogs: false,
  photos: false,
})

const saving = reactive({
  blog: false,
  photo: false,
})

const blogForm = reactive({
  id: null,
  title: '',
  excerpt: '',
  content: '',
  published_at: todayForInput(),
  image_url: '',
})

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
const isEditingBlog = computed(() => blogForm.id !== null)
const allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp']
const localPhpUploadLimit = 2 * 1024 * 1024

async function apiFetch(url, options = {}) {
  const config = {
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrfToken,
      ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
      ...(options.headers ?? {}),
    },
    ...options,
  }

  const response = await fetch(url, config)
  const contentType = response.headers.get('content-type') ?? ''
  const isJson = contentType.includes('application/json')
  const text = await response.text()
  console.log('RAW SERVER RESPONSE:', text)
  window.__LAST_ADMIN_BLOG_RAW_RESPONSE__ = text
  let data = null

  if (isJson && text) {
    try {
      data = JSON.parse(text)
    } catch (parseError) {
      console.error('Invalid JSON response:', text)
      const error = new Error('Servera kļūda. Pārbaudiet Laravel log failu.')
      error.response = {
        status: response.status,
        data: text,
      }
      throw error
    }
  }

  if (!response.ok) {
    if (!isJson) {
      console.error('Laravel returned non-JSON response:', text)
      window.__LAST_ADMIN_BLOG_ERROR__ = text
      const error = new Error('Servera kļūda. Pārbaudiet Laravel log failu.')
      error.response = {
        status: response.status,
        data: text,
      }
      throw error
    }

    const error = new Error(data.message || 'Neizdevās saglabāt izmaiņas.')
    error.response = {
      status: response.status,
      data,
    }

    if (response.status === 422) {
      console.log(data.errors)
    }

    console.log('Laravel validation response:', data)
    window.__LAST_ADMIN_BLOG_ERROR__ = data

    const validationMessage = data.errors
      ? Object.values(data.errors).flat().join(' ')
      : ''

    error.message = validationMessage || data.message || 'Neizdevās saglabāt izmaiņas.'
    throw error
  }

  if (response.status === 204) {
    return null
  }

  if (!isJson) {
    console.error('Laravel returned non-JSON success response:', text)
    throw new Error('Servera kļūda. Pārbaudiet Laravel log failu.')
  }

  return data
}

function todayForInput() {
  return new Date().toISOString().slice(0, 10)
}

function formatDate(value) {
  if (!value) return ''

  return new Intl.DateTimeFormat('lv-LV', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  }).format(new Date(value))
}

function resetBlogForm() {
  Object.assign(blogForm, {
    id: null,
    title: '',
    excerpt: '',
    content: '',
    published_at: todayForInput(),
    image_url: '',
  })
  blogImageFile.value = null
}

function fillBlogForm(post) {
  Object.assign(blogForm, {
    id: post.id,
    title: post.title,
    excerpt: post.excerpt,
    content: post.content ?? '',
    published_at: post.published_at ? post.published_at.slice(0, 10) : todayForInput(),
    image_url: post.image_url ?? '',
  })
  blogImageFile.value = null
  activeTab.value = 'blogs'
}

function validateBlogForm() {
  const title = blogForm.title.trim()
  const excerpt = blogForm.excerpt.trim()
  const content = blogForm.content.trim()

  if (!title) return 'Lūdzu, ievadiet virsrakstu.'
  if (title.length > 255) return 'Virsraksts nedrīkst pārsniegt 255 rakstzīmes.'
  if (!excerpt) return 'Lūdzu, ievadiet ievadu.'
  if (excerpt.length > 500) return 'Ievads nedrīkst pārsniegt 500 rakstzīmes.'
  if (!content) return 'Lūdzu, ievadiet saturu.'

  if (blogImageFile.value) {
    if (!allowedImageTypes.includes(blogImageFile.value.type)) {
      return 'Attēlam jābūt JPG, JPEG, PNG vai WEBP formātā.'
    }

    if (blogImageFile.value.size > localPhpUploadLimit) {
      return 'Attēls nedrīkst pārsniegt 2 MB lokālajā vidē.'
    }
  }

  return ''
}

async function loadBlogs() {
  loading.blogs = true
  try {
    blogPosts.value = await apiFetch(props.routes.adminBlogPosts)
  } finally {
    loading.blogs = false
  }
}

async function loadPhotos() {
  loading.photos = true
  try {
    photos.value = await apiFetch(props.routes.adminPhotos)
  } finally {
    loading.photos = false
  }
}

async function submitBlog() {
  saving.blog = true
  errorMessage.value = ''

  try {
    const clientError = validateBlogForm()

    if (clientError) {
      errorMessage.value = clientError
      return
    }

    const formData = new FormData()
    formData.append('title', blogForm.title.trim())
    formData.append('excerpt', blogForm.excerpt.trim())
    formData.append('content', blogForm.content.trim())

    if (blogForm.published_at) {
      formData.append('published_at', blogForm.published_at)
    }

    if (blogImageFile.value) {
      formData.append('image', blogImageFile.value)
    }

    if (isEditingBlog.value) {
      formData.append('_method', 'PUT')
      await apiFetch(`${props.routes.adminBlogPosts}/${blogForm.id}`, {
        method: 'POST',
        body: formData,
      })
    } else {
      await apiFetch(props.routes.adminBlogPosts, {
        method: 'POST',
        body: formData,
      })
    }

    resetBlogForm()
    await loadBlogs()
  } catch (error) {
    console.log(error.response?.data)
    errorMessage.value = error.message || 'Neizdevās saglabāt izmaiņas.'
  } finally {
    saving.blog = false
  }
}

async function deleteBlog(id) {
  if (!window.confirm('Vai tiešām vēlaties dzēst šo ierakstu?')) {
    return
  }

  await apiFetch(`${props.routes.adminBlogPosts}/${id}`, { method: 'DELETE' })
  await loadBlogs()
}

async function uploadPhoto() {
  if (!photoFile.value) return

  saving.photo = true
  errorMessage.value = ''

  try {
    const formData = new FormData()
    formData.append('photo', photoFile.value)

    await apiFetch(props.routes.adminPhotos, {
      method: 'POST',
      body: formData,
    })

    photoFile.value = null
    await loadPhotos()
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    saving.photo = false
  }
}

async function deletePhoto(path) {
  await apiFetch(props.routes.adminPhotos, {
    method: 'DELETE',
    body: JSON.stringify({ path }),
  })

  await loadPhotos()
}

onMounted(async () => {
  await Promise.all([loadBlogs(), loadPhotos()])
})
</script>

<template>
  <v-app>
    <div class="admin-shell">
      <header class="admin-topbar">
        <div class="admin-topbar__inner">
          <div>
            <p class="admin-topbar__eyebrow">FinSmart administrācija</p>
            <h1>Klienta panelis</h1>
            <p class="admin-topbar__meta">{{ auth.user?.name }} · {{ auth.user?.email }}</p>
          </div>

          <div class="admin-topbar__actions">
            <a :href="routes.home" class="admin-link">Uz mājaslapu</a>
            <form v-if="routes.logout" :action="routes.logout" method="POST">
              <input type="hidden" name="_token" :value="csrfToken">
              <button type="submit" class="admin-logout">Iziet</button>
            </form>
          </div>
        </div>
      </header>

      <main class="admin-main">
        <nav class="admin-tabs" aria-label="Administrācijas sadaļas">
          <button
            v-for="tab in tabs"
            :key="tab.key"
            type="button"
            :class="['admin-tab', { 'admin-tab--active': activeTab === tab.key }]"
            @click="activeTab = tab.key"
          >
            {{ tab.label }}
          </button>
        </nav>

        <p v-if="errorMessage" class="admin-error">{{ errorMessage }}</p>

        <section v-show="activeTab === 'blogs'" class="admin-section">
          <div class="admin-grid">
            <article class="admin-panel">
              <div class="admin-panel__header">
                <p class="admin-panel__eyebrow">Aktualitātes</p>
                <h2>{{ isEditingBlog ? 'Rediģēt ierakstu' : 'Jauns ieraksts' }}</h2>
              </div>

              <form class="admin-form" @submit.prevent="submitBlog">
                <label class="admin-field">
                  <span>Virsraksts</span>
                  <input v-model="blogForm.title" type="text" required maxlength="255">
                  <small>{{ blogForm.title.length }}/255</small>
                </label>

                <label class="admin-field">
                  <span>Ievads</span>
                  <textarea v-model="blogForm.excerpt" rows="3" required maxlength="500" />
                  <small>{{ blogForm.excerpt.length }}/500</small>
                </label>

                <label class="admin-field">
                  <span>Saturs</span>
                  <textarea v-model="blogForm.content" rows="8" required />
                </label>

                <label class="admin-field">
                  <span>Attēls</span>
                  <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    @change="blogImageFile = $event.target.files?.[0] ?? null"
                  >
                  <small>JPG, JPEG, PNG vai WEBP. Lokāli līdz 2 MB.</small>
                </label>

                <img v-if="blogForm.image_url" :src="blogForm.image_url" alt="" class="admin-preview">

                <label class="admin-field">
                  <span>Datums</span>
                  <input v-model="blogForm.published_at" type="date" required>
                </label>

                <div class="admin-form__actions">
                  <button type="submit" class="admin-btn admin-btn--primary" :disabled="saving.blog">
                    {{ saving.blog ? 'Saglabā...' : (isEditingBlog ? 'Saglabāt izmaiņas' : 'Publicēt') }}
                  </button>
                  <button v-if="isEditingBlog" type="button" class="admin-btn" @click="resetBlogForm">Atcelt</button>
                </div>
              </form>
            </article>

            <article class="admin-panel admin-panel--list">
              <div class="admin-panel__header admin-panel__header--row">
                <div>
                  <p class="admin-panel__eyebrow">Publicētie ieraksti</p>
                  <h2>Blogs</h2>
                </div>
                <span>{{ blogPosts.length }} ieraksti</span>
              </div>

              <div v-if="loading.blogs" class="admin-empty">Ielādē ierakstus...</div>
              <div v-else-if="blogPosts.length === 0" class="admin-empty">Nav pievienotu ierakstu.</div>
              <div v-else class="admin-list">
                <article v-for="post in blogPosts" :key="post.id" class="admin-item">
                  <img v-if="post.image_url" :src="post.image_url" :alt="post.title" class="admin-item__thumb">
                  <div v-else class="admin-item__thumb admin-item__thumb--empty">Attēls</div>

                  <div class="admin-item__body">
                    <p class="admin-item__meta">{{ formatDate(post.published_at) }}</p>
                    <h3>{{ post.title }}</h3>
                    <p>{{ post.excerpt }}</p>
                  </div>

                  <div class="admin-item__actions">
                    <button type="button" class="admin-text-btn" @click="fillBlogForm(post)">Rediģēt</button>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deleteBlog(post.id)">Dzēst</button>
                  </div>
                </article>
              </div>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'images'" class="admin-section">
          <div class="admin-grid admin-grid--stacked">
            <article class="admin-panel">
              <div class="admin-panel__header">
                <p class="admin-panel__eyebrow">Attēlu bibliotēka</p>
                <h2>Pievienot attēlu</h2>
              </div>

              <div class="admin-form">
                <label class="admin-field">
                  <span>Attēls no datora</span>
                  <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    @change="photoFile = $event.target.files?.[0] ?? null"
                  >
                </label>

                <div class="admin-form__actions">
                  <button type="button" class="admin-btn admin-btn--primary" :disabled="saving.photo || !photoFile" @click="uploadPhoto">
                    {{ saving.photo ? 'Augšupielādē...' : 'Augšupielādēt' }}
                  </button>
                </div>
              </div>
            </article>

            <article class="admin-panel">
              <div class="admin-panel__header admin-panel__header--row">
                <div>
                  <p class="admin-panel__eyebrow">Augšupielādētie faili</p>
                  <h2>Attēli</h2>
                </div>
                <span>{{ photos.length }} faili</span>
              </div>

              <div v-if="loading.photos" class="admin-empty">Ielādē attēlus...</div>
              <div v-else-if="photos.length === 0" class="admin-empty">Nav pievienotu attēlu.</div>
              <div v-else class="admin-photo-grid">
                <article v-for="photo in photos" :key="photo.path" class="admin-photo-card">
                  <img :src="photo.url" :alt="photo.name">
                  <div class="admin-photo-card__body">
                    <p>{{ photo.name }}</p>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deletePhoto(photo.path)">Dzēst</button>
                  </div>
                </article>
              </div>
            </article>
          </div>
        </section>
      </main>
    </div>
  </v-app>
</template>

<style scoped>
.admin-shell {
  min-height: 100vh;
  background:
    radial-gradient(circle at 12% 0%, rgba(212, 175, 55, 0.14), transparent 24%),
    linear-gradient(180deg, #0b271f 0%, #103225 100%);
  color: #f7f7f3;
  font-family: "Plus Jakarta Sans", sans-serif;
}

.admin-topbar {
  position: sticky;
  top: 0;
  z-index: 20;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(18px);
  background: rgba(8, 40, 31, 0.86);
}

.admin-topbar__inner,
.admin-main {
  max-width: 1180px;
  margin: 0 auto;
  padding-left: 24px;
  padding-right: 24px;
}

.admin-topbar__inner {
  min-height: 104px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
}

.admin-topbar__eyebrow,
.admin-panel__eyebrow,
.admin-item__meta {
  margin: 0;
  color: #d4af37;
  font-size: 0.76rem;
  font-weight: 800;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.admin-topbar h1,
.admin-panel h2 {
  margin: 8px 0 0;
  font-weight: 700;
  letter-spacing: 0;
}

.admin-topbar h1 {
  font-size: 2rem;
}

.admin-topbar__meta {
  margin: 8px 0 0;
  color: rgba(247, 247, 243, 0.72);
}

.admin-topbar__actions,
.admin-form__actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.admin-link,
.admin-logout,
.admin-btn,
.admin-tab,
.admin-text-btn {
  font: inherit;
  cursor: pointer;
}

.admin-link,
.admin-logout,
.admin-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0 18px;
  border-radius: 999px;
  text-decoration: none;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.05);
  color: #ffffff;
}

.admin-logout,
.admin-btn--primary {
  background: linear-gradient(180deg, #2f7a66, #276854);
  border-color: rgba(255, 255, 255, 0.08);
  font-weight: 700;
}

.admin-main {
  padding-top: 34px;
  padding-bottom: 64px;
}

.admin-tabs {
  display: inline-flex;
  gap: 8px;
  margin-bottom: 28px;
  padding: 6px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.admin-tab {
  min-width: 120px;
  min-height: 44px;
  padding: 0 22px;
  border: 0;
  border-radius: 999px;
  background: transparent;
  color: rgba(255, 255, 255, 0.75);
  font-weight: 700;
}

.admin-tab--active {
  background: #ffffff;
  color: #103225;
}

.admin-error {
  margin: 0 0 24px;
  padding: 14px 16px;
  border-radius: 16px;
  background: rgba(130, 24, 24, 0.24);
  color: #ffdede;
  white-space: pre-wrap;
}

.admin-grid {
  display: grid;
  grid-template-columns: minmax(320px, 440px) minmax(0, 1fr);
  gap: 24px;
  align-items: start;
}

.admin-grid--stacked {
  grid-template-columns: 1fr;
}

.admin-panel {
  padding: 28px;
  border-radius: 24px;
  background: #0f4a38;
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 24px 70px rgba(0, 0, 0, 0.18);
}

.admin-panel__header {
  margin-bottom: 22px;
}

.admin-panel__header--row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 20px;
}

.admin-panel__header--row > span {
  color: rgba(255, 255, 255, 0.68);
}

.admin-form,
.admin-list {
  display: grid;
  gap: 16px;
}

.admin-field {
  display: grid;
  gap: 8px;
}

.admin-field span {
  color: rgba(255, 255, 255, 0.88);
  font-weight: 700;
}

.admin-field small {
  color: rgba(255, 255, 255, 0.58);
  font-size: 0.82rem;
}

.admin-field input,
.admin-field textarea {
  width: 100%;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.05);
  color: #ffffff;
  padding: 14px 15px;
  font: inherit;
  outline: none;
}

.admin-field input:focus,
.admin-field textarea:focus {
  border-color: #20d866;
  box-shadow: 0 0 0 2px rgba(32, 216, 102, 0.08);
}

.admin-preview {
  width: 100%;
  max-height: 180px;
  object-fit: cover;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.admin-empty {
  color: rgba(247, 247, 243, 0.72);
}

.admin-item {
  display: grid;
  grid-template-columns: 96px minmax(0, 1fr) auto;
  gap: 16px;
  align-items: center;
  padding: 16px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.06);
}

.admin-item__thumb {
  width: 96px;
  height: 72px;
  border-radius: 12px;
  object-fit: cover;
  background: rgba(255, 255, 255, 0.08);
}

.admin-item__thumb--empty {
  display: grid;
  place-items: center;
  color: rgba(255, 255, 255, 0.56);
  font-size: 0.8rem;
}

.admin-item h3,
.admin-item p {
  margin: 0;
}

.admin-item h3 {
  margin: 5px 0 7px;
  font-size: 1.05rem;
}

.admin-item__body p:not(.admin-item__meta) {
  color: rgba(247, 247, 243, 0.72);
  line-height: 1.5;
}

.admin-item__actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
}

.admin-text-btn {
  border: 0;
  background: transparent;
  color: #20d866;
  padding: 0;
  font-weight: 700;
}

.admin-text-btn--danger {
  color: #f0b4b4;
}

.admin-photo-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
}

.admin-photo-card {
  overflow: hidden;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.06);
}

.admin-photo-card img {
  display: block;
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
}

.admin-photo-card__body {
  display: grid;
  gap: 10px;
  padding: 14px;
}

.admin-photo-card__body p {
  margin: 0;
  color: rgba(255, 255, 255, 0.82);
  word-break: break-word;
}

@media (max-width: 959px) {
  .admin-grid,
  .admin-photo-grid {
    grid-template-columns: 1fr;
  }

  .admin-topbar__inner {
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding-top: 22px;
    padding-bottom: 22px;
  }

  .admin-item {
    grid-template-columns: 76px minmax(0, 1fr);
  }

  .admin-item__thumb {
    width: 76px;
    height: 64px;
  }

  .admin-item__actions {
    grid-column: 1 / -1;
    flex-direction: row;
    justify-content: flex-start;
  }
}

@media (max-width: 640px) {
  .admin-topbar__inner,
  .admin-main {
    padding-left: 16px;
    padding-right: 16px;
  }

  .admin-tabs,
  .admin-tab {
    width: 100%;
  }

  .admin-panel {
    padding: 20px;
  }
}
</style>
