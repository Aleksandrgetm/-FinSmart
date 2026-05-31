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
  { key: 'carousel', label: 'Carousel' },
  { key: 'photos', label: 'Photos' },
]

const activeTab = ref('blogs')
const loading = reactive({
  blogs: false,
  carousel: false,
  photos: false,
})

const saving = reactive({
  blog: false,
  carousel: false,
  photo: false,
})

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''

const blogPosts = ref([])
const carouselImages = ref([])
const photos = ref([])

const blogForm = reactive({
  id: null,
  title: '',
  slug: '',
  excerpt: '',
  content: '',
  image: '',
  published_at: '',
  is_published: false,
})

const carouselForm = reactive({
  id: null,
  title: '',
  image: '',
  sort_order: 0,
  is_active: true,
})

const photoFile = ref(null)
const errorMessage = ref('')

const isEditingBlog = computed(() => blogForm.id !== null)
const isEditingCarousel = computed(() => carouselForm.id !== null)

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

  if (!response.ok) {
    const data = await response.json().catch(() => ({}))
    throw new Error(data.message || 'Request failed')
  }

  if (response.status === 204) {
    return null
  }

  return response.json()
}

function resetBlogForm() {
  Object.assign(blogForm, {
    id: null,
    title: '',
    slug: '',
    excerpt: '',
    content: '',
    image: '',
    published_at: '',
    is_published: false,
  })
}

function resetCarouselForm() {
  Object.assign(carouselForm, {
    id: null,
    title: '',
    image: '',
    sort_order: 0,
    is_active: true,
  })
}

function fillBlogForm(post) {
  Object.assign(blogForm, {
    id: post.id,
    title: post.title,
    slug: post.slug,
    excerpt: post.excerpt,
    content: post.content ?? '',
    image: post.image ?? '',
    published_at: post.published_at ? post.published_at.slice(0, 16) : '',
    is_published: Boolean(post.is_published),
  })
}

function fillCarouselForm(image) {
  Object.assign(carouselForm, {
    id: image.id,
    title: image.title ?? '',
    image: image.image ?? '',
    sort_order: image.sort_order ?? 0,
    is_active: Boolean(image.is_active),
  })
}

async function loadBlogs() {
  loading.blogs = true
  try {
    blogPosts.value = await apiFetch(props.routes.adminBlogPosts)
  } finally {
    loading.blogs = false
  }
}

async function loadCarousel() {
  loading.carousel = true
  try {
    carouselImages.value = await apiFetch(props.routes.adminCarouselImages)
  } finally {
    loading.carousel = false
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
    const payload = {
      title: blogForm.title,
      slug: blogForm.slug,
      excerpt: blogForm.excerpt,
      content: blogForm.content,
      image: blogForm.image,
      published_at: blogForm.published_at || null,
      is_published: blogForm.is_published,
    }

    if (isEditingBlog.value) {
      await apiFetch(`${props.routes.adminBlogPosts}/${blogForm.id}`, {
        method: 'PUT',
        body: JSON.stringify(payload),
      })
    } else {
      await apiFetch(props.routes.adminBlogPosts, {
        method: 'POST',
        body: JSON.stringify(payload),
      })
    }

    resetBlogForm()
    await loadBlogs()
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    saving.blog = false
  }
}

async function deleteBlog(id) {
  await apiFetch(`${props.routes.adminBlogPosts}/${id}`, { method: 'DELETE' })
  await loadBlogs()
}

async function submitCarousel() {
  saving.carousel = true
  errorMessage.value = ''

  try {
    const payload = {
      title: carouselForm.title,
      image: carouselForm.image,
      sort_order: Number(carouselForm.sort_order) || 0,
      is_active: carouselForm.is_active,
    }

    if (isEditingCarousel.value) {
      await apiFetch(`${props.routes.adminCarouselImages}/${carouselForm.id}`, {
        method: 'PUT',
        body: JSON.stringify(payload),
      })
    } else {
      await apiFetch(props.routes.adminCarouselImages, {
        method: 'POST',
        body: JSON.stringify(payload),
      })
    }

    resetCarouselForm()
    await loadCarousel()
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    saving.carousel = false
  }
}

async function deleteCarousel(id) {
  await apiFetch(`${props.routes.adminCarouselImages}/${id}`, { method: 'DELETE' })
  await loadCarousel()
}

async function moveCarousel(image, direction) {
  const items = [...carouselImages.value]
  const index = items.findIndex((item) => item.id === image.id)
  const targetIndex = index + direction

  if (targetIndex < 0 || targetIndex >= items.length) {
    return
  }

  ;[items[index], items[targetIndex]] = [items[targetIndex], items[index]]

  const reordered = items.map((item, idx) => ({
    id: item.id,
    sort_order: idx + 1,
  }))

  await apiFetch(`${props.routes.adminCarouselImages}/${image.id}`, {
    method: 'PUT',
    body: JSON.stringify({
      title: image.title ?? '',
      image: image.image,
      sort_order: image.sort_order,
      is_active: image.is_active,
      reorder: reordered,
    }),
  })

  await loadCarousel()
}

async function uploadPhoto() {
  if (!photoFile.value) {
    return
  }

  saving.photo = true
  errorMessage.value = ''

  try {
    const formData = new FormData()
    formData.append('photo', photoFile.value)

    await apiFetch(props.routes.adminPhotos, {
      method: 'POST',
      body: formData,
      headers: {},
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
  await Promise.all([loadBlogs(), loadCarousel(), loadPhotos()])
})
</script>

<template>
  <v-app>
    <div class="admin-shell">
      <header class="admin-topbar">
        <div class="admin-topbar__inner">
          <div>
            <p class="admin-topbar__eyebrow">Admin</p>
            <h1>FinSmart Client Panel</h1>
            <p class="admin-topbar__meta">{{ auth.user?.name }} · {{ auth.user?.email }}</p>
          </div>

          <div class="admin-topbar__actions">
            <a :href="routes.home" class="admin-link">Uz mājaslapu</a>
            <form v-if="routes.logout" :action="routes.logout" method="POST">
              <input type="hidden" name="_token" :value="csrfToken">
              <button type="submit" class="admin-logout">Logout</button>
            </form>
          </div>
        </div>
      </header>

      <main class="admin-main">
        <v-tabs v-model="activeTab" color="#D4AF37" grow class="admin-tabs">
          <v-tab v-for="tab in tabs" :key="tab.key" :value="tab.key">{{ tab.label }}</v-tab>
        </v-tabs>

        <p v-if="errorMessage" class="admin-error">{{ errorMessage }}</p>

        <section v-show="activeTab === 'blogs'" class="admin-section">
          <div class="admin-grid">
            <article class="admin-card">
              <h2>{{ isEditingBlog ? 'Rediģēt ierakstu' : 'Pievienot ierakstu' }}</h2>
              <div class="admin-form">
                <v-text-field v-model="blogForm.title" label="Title" variant="outlined" density="comfortable" />
                <v-text-field v-model="blogForm.slug" label="Slug" variant="outlined" density="comfortable" hint="Atstāj tukšu, lai ģenerētu no title" persistent-hint />
                <v-textarea v-model="blogForm.excerpt" label="Excerpt" variant="outlined" rows="3" />
                <v-textarea v-model="blogForm.content" label="Content" variant="outlined" rows="6" />
                <v-text-field v-model="blogForm.image" label="Image path" variant="outlined" density="comfortable" hint="Piemēram: uploads/file.jpg" persistent-hint />
                <v-text-field v-model="blogForm.published_at" label="Published at" type="datetime-local" variant="outlined" density="comfortable" />
                <v-switch v-model="blogForm.is_published" label="Published" color="#22B14C" inset />
                <div class="admin-form__actions">
                  <button type="button" class="admin-btn admin-btn--primary" :disabled="saving.blog" @click="submitBlog">
                    {{ saving.blog ? 'Saglabā...' : (isEditingBlog ? 'Atjaunot' : 'Pievienot') }}
                  </button>
                  <button v-if="isEditingBlog" type="button" class="admin-btn" @click="resetBlogForm">Atcelt</button>
                </div>
              </div>
            </article>

            <article class="admin-card">
              <div class="admin-card__header">
                <h2>Blogs / Aktualitātes</h2>
                <span>{{ blogPosts.length }} ieraksti</span>
              </div>

              <div v-if="loading.blogs" class="admin-empty">Ielādē ierakstus...</div>
              <div v-else class="admin-list">
                <article v-for="post in blogPosts" :key="post.id" class="admin-item">
                  <div>
                    <p class="admin-item__meta">{{ post.published_at ? post.published_at.slice(0, 10) : 'Draft' }}</p>
                    <h3>{{ post.title }}</h3>
                    <p>{{ post.excerpt }}</p>
                  </div>

                  <div class="admin-item__actions">
                    <button type="button" class="admin-text-btn" @click="fillBlogForm(post)">Edit</button>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deleteBlog(post.id)">Delete</button>
                  </div>
                </article>
              </div>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'carousel'" class="admin-section">
          <div class="admin-grid">
            <article class="admin-card">
              <h2>{{ isEditingCarousel ? 'Rediģēt attēlu' : 'Pievienot attēlu' }}</h2>
              <div class="admin-form">
                <v-text-field v-model="carouselForm.title" label="Title" variant="outlined" density="comfortable" />
                <v-text-field v-model="carouselForm.image" label="Image path" variant="outlined" density="comfortable" hint="Piemēram: uploads/file.jpg" persistent-hint />
                <v-text-field v-model="carouselForm.sort_order" label="Sort order" type="number" variant="outlined" density="comfortable" />
                <v-switch v-model="carouselForm.is_active" label="Active" color="#22B14C" inset />
                <div class="admin-form__actions">
                  <button type="button" class="admin-btn admin-btn--primary" :disabled="saving.carousel" @click="submitCarousel">
                    {{ saving.carousel ? 'Saglabā...' : (isEditingCarousel ? 'Atjaunot' : 'Pievienot') }}
                  </button>
                  <button v-if="isEditingCarousel" type="button" class="admin-btn" @click="resetCarouselForm">Atcelt</button>
                </div>
              </div>
            </article>

            <article class="admin-card">
              <div class="admin-card__header">
                <h2>Carousel</h2>
                <span>{{ carouselImages.length }} attēli</span>
              </div>

              <div v-if="loading.carousel" class="admin-empty">Ielādē attēlus...</div>
              <div v-else class="admin-list">
                <article v-for="image in carouselImages" :key="image.id" class="admin-item">
                  <div>
                    <p class="admin-item__meta">Sort: {{ image.sort_order }} · {{ image.is_active ? 'Active' : 'Hidden' }}</p>
                    <h3>{{ image.title || image.image }}</h3>
                    <p>{{ image.image }}</p>
                  </div>

                  <div class="admin-item__actions">
                    <button type="button" class="admin-text-btn" @click="moveCarousel(image, -1)">Up</button>
                    <button type="button" class="admin-text-btn" @click="moveCarousel(image, 1)">Down</button>
                    <button type="button" class="admin-text-btn" @click="fillCarouselForm(image)">Edit</button>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deleteCarousel(image.id)">Delete</button>
                  </div>
                </article>
              </div>
            </article>
          </div>
        </section>

        <section v-show="activeTab === 'photos'" class="admin-section">
          <div class="admin-grid admin-grid--stacked">
            <article class="admin-card">
              <h2>Photos</h2>
              <div class="admin-form">
                <v-file-input
                  accept="image/*"
                  label="Upload image"
                  variant="outlined"
                  density="comfortable"
                  @update:model-value="photoFile = Array.isArray($event) ? $event[0] : $event"
                />
                <div class="admin-form__actions">
                  <button type="button" class="admin-btn admin-btn--primary" :disabled="saving.photo || !photoFile" @click="uploadPhoto">
                    {{ saving.photo ? 'Augšupielādē...' : 'Upload' }}
                  </button>
                </div>
              </div>
            </article>

            <article class="admin-card">
              <div class="admin-card__header">
                <h2>Uploaded files</h2>
                <span>{{ photos.length }} faili</span>
              </div>

              <div v-if="loading.photos" class="admin-empty">Ielādē failus...</div>
              <div v-else class="admin-photo-grid">
                <article v-for="photo in photos" :key="photo.path" class="admin-photo-card">
                  <img :src="photo.url" :alt="photo.name">
                  <div class="admin-photo-card__body">
                    <p>{{ photo.name }}</p>
                    <small>{{ photo.path }}</small>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deletePhoto(photo.path)">Delete</button>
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
  background: #103225;
  color: #f7f7f3;
  font-family: "Plus Jakarta Sans", sans-serif;
}

.admin-topbar {
  position: sticky;
  top: 0;
  z-index: 20;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(18px);
  background: rgba(8, 40, 31, 0.82);
}

.admin-topbar__inner,
.admin-main {
  max-width: 1280px;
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

.admin-topbar__eyebrow {
  margin: 0 0 8px;
  color: #22B14C;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.admin-topbar h1 {
  margin: 0;
  font-size: clamp(1.65rem, 3vw, 2.35rem);
}

.admin-topbar__meta {
  margin: 8px 0 0;
  color: rgba(247, 247, 243, 0.72);
}

.admin-topbar__actions {
  display: flex;
  align-items: center;
  gap: 14px;
}

.admin-link,
.admin-logout,
.admin-btn,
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
  color: #fff;
}

.admin-logout,
.admin-btn--primary {
  background: linear-gradient(135deg, #2f7a61, #1f5d4a);
  border-color: transparent;
}

.admin-main {
  padding-top: 36px;
  padding-bottom: 64px;
}

.admin-tabs {
  margin-bottom: 28px;
}

.admin-error {
  margin: 0 0 24px;
  padding: 14px 16px;
  border-radius: 16px;
  background: rgba(130, 24, 24, 0.22);
  color: #ffdede;
}

.admin-grid {
  display: grid;
  grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
  gap: 24px;
}

.admin-grid--stacked {
  grid-template-columns: 1fr;
}

.admin-card {
  padding: 28px;
  border-radius: 28px;
  background: linear-gradient(180deg, rgba(19, 73, 58, 0.94), rgba(15, 59, 47, 0.98));
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.18);
}

.admin-card h2 {
  margin: 0 0 18px;
  font-size: 1.3rem;
}

.admin-card__header {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.admin-card__header span {
  color: rgba(247, 247, 243, 0.72);
  font-size: 0.92rem;
}

.admin-form {
  display: grid;
  gap: 16px;
}

.admin-form__actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

.admin-empty {
  color: rgba(247, 247, 243, 0.72);
}

.admin-list {
  display: grid;
  gap: 14px;
}

.admin-item {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 18px;
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.06);
}

.admin-item h3,
.admin-item p {
  margin: 0;
}

.admin-item h3 {
  margin-bottom: 8px;
}

.admin-item p {
  color: rgba(247, 247, 243, 0.78);
  line-height: 1.6;
}

.admin-item__meta {
  margin-bottom: 8px;
  color: #d4af37 !important;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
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
  color: #22B14C;
  padding: 0;
}

.admin-text-btn--danger {
  color: #f0b4b4;
}

.admin-photo-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.admin-photo-card {
  overflow: hidden;
  border-radius: 20px;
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
  gap: 8px;
  padding: 14px;
}

.admin-photo-card__body p,
.admin-photo-card__body small {
  margin: 0;
}

.admin-photo-card__body small {
  color: rgba(247, 247, 243, 0.62);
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
}
</style>
