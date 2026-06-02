<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue'
import { EditorContent, useEditor } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Placeholder from '@tiptap/extension-placeholder'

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
const successMessage = ref('')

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
const editorActions = [
  { key: 'bold', label: 'Bold' },
  { key: 'italic', label: 'Italic' },
  { key: 'heading', label: 'Heading' },
  { key: 'bulletList', label: 'Bullet list' },
  { key: 'orderedList', label: 'Numbered list' },
  { key: 'clear', label: 'Clear formatting' },
]
const latestBlogDate = computed(() => {
  const latest = blogPosts.value.find((post) => post.published_at)
  return latest ? formatDate(latest.published_at) : 'Nav ierakstu'
})

const summaryCards = computed(() => [
  { label: 'Ieraksti', value: blogPosts.value.length, helper: 'Publicētie bloga raksti' },
  { label: 'Attēli', value: photos.value.length, helper: 'Augšupielādētie faili' },
  { label: 'Pēdējās izmaiņas', value: latestBlogDate.value, helper: 'Jaunākais publicētais raksts' },
])

function clearMessages() {
  errorMessage.value = ''
  successMessage.value = ''
}

function stripUnsafeHtml(value = '') {
  return String(value)
    .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
    .replace(/\son\w+="[^"]*"/gi, '')
    .replace(/\son\w+='[^']*'/gi, '')
}

function htmlToText(value = '') {
  const element = document.createElement('div')
  element.innerHTML = stripUnsafeHtml(value)
  return element.textContent?.replace(/\s+/g, ' ').trim() ?? ''
}

function editorHtml(editor) {
  return stripUnsafeHtml(editor?.getHTML() ?? '')
}

function plainOrHtmlText(value = '') {
  return value.includes('<') ? htmlToText(value) : value
}

function makeEditor({ content = '', placeholder = '', onUpdate, compact = false, large = false }) {
  return useEditor({
    content,
    extensions: [
      StarterKit,
      Placeholder.configure({ placeholder }),
    ],
    editorProps: {
      attributes: {
        class: [
          'admin-rich-editor__content',
          compact ? 'admin-rich-editor__content--compact' : '',
          large ? 'admin-rich-editor__content--large' : '',
        ].filter(Boolean).join(' '),
      },
    },
    onUpdate,
  })
}

const titleEditor = makeEditor({
  placeholder: 'Ievadiet raksta virsrakstu',
  compact: true,
  onUpdate: ({ editor }) => {
    blogForm.title = editor.getText().replace(/\s+/g, ' ').trim()
  },
})

const excerptEditor = makeEditor({
  placeholder: 'Īss raksta ievads',
  onUpdate: ({ editor }) => {
    blogForm.excerpt = editorHtml(editor)
  },
})

const contentEditor = makeEditor({
  placeholder: 'Ievadiet pilnu raksta saturu',
  large: true,
  onUpdate: ({ editor }) => {
    blogForm.content = editorHtml(editor)
  },
})

function setEditorContent(editor, content = '') {
  editor?.commands.setContent(stripUnsafeHtml(content || ''), false)
}

function syncEditorsFromForm() {
  setEditorContent(titleEditor.value, blogForm.title ? `<p>${blogForm.title}</p>` : '')
  setEditorContent(excerptEditor.value, blogForm.excerpt)
  setEditorContent(contentEditor.value, blogForm.content)
}

function runEditorAction(editor, action) {
  if (!editor) return

  const chain = editor.chain().focus()

  if (action === 'bold') chain.toggleBold().run()
  if (action === 'italic') chain.toggleItalic().run()
  if (action === 'heading') chain.toggleHeading({ level: 2 }).run()
  if (action === 'bulletList') chain.toggleBulletList().run()
  if (action === 'orderedList') chain.toggleOrderedList().run()
  if (action === 'clear') chain.clearNodes().unsetAllMarks().run()
}

function isEditorActionActive(editor, action) {
  if (!editor) return false
  if (action === 'heading') return editor.isActive('heading', { level: 2 })
  if (action === 'bulletList') return editor.isActive('bulletList')
  if (action === 'orderedList') return editor.isActive('orderedList')
  if (['bold', 'italic'].includes(action)) return editor.isActive(action)
  return false
}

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

function formatPhotoDate(value) {
  if (!value) return 'Datums nav pieejams'

  return new Intl.DateTimeFormat('lv-LV', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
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
  syncEditorsFromForm()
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
  syncEditorsFromForm()
  activeTab.value = 'blogs'
}

function validateBlogForm() {
  const title = blogForm.title.trim()
  const excerpt = htmlToText(blogForm.excerpt)
  const content = htmlToText(blogForm.content)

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
  clearMessages()

  try {
    blogForm.title = titleEditor.value?.getText().replace(/\s+/g, ' ').trim() ?? blogForm.title
    blogForm.excerpt = editorHtml(excerptEditor.value)
    blogForm.content = editorHtml(contentEditor.value)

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
    successMessage.value = 'Izmaiņas saglabātas.'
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

  clearMessages()
  await apiFetch(`${props.routes.adminBlogPosts}/${id}`, { method: 'DELETE' })
  await loadBlogs()
  successMessage.value = 'Izmaiņas saglabātas.'
}

function readFileAsDataUrl(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader()

    reader.onload = () => resolve(String(reader.result ?? ''))
    reader.onerror = () => reject(new Error('NeizdevÄs nolasÄ«t izvÄ“lÄ“to failu.'))
    reader.readAsDataURL(file)
  })
}

async function uploadPhoto() {
  if (!photoFile.value) return

  saving.photo = true
  clearMessages()

  try {
    if (!allowedImageTypes.includes(photoFile.value.type)) {
      errorMessage.value = 'AttÄ“lam jÄbÅ«t JPG, JPEG, PNG vai WEBP formÄtÄ.'
      return
    }

    if (photoFile.value.size > 4 * 1024 * 1024) {
      errorMessage.value = 'AttÄ“ls nedrÄ«kst pÄrsniegt 4 MB.'
      return
    }

    const photoData = await readFileAsDataUrl(photoFile.value)

    await apiFetch(props.routes.adminPhotos, {
      method: 'POST',
      body: JSON.stringify({
        photo_name: photoFile.value.name,
        photo_mime_type: photoFile.value.type,
        photo_data: photoData,
      }),
    })

    photoFile.value = null
    await loadPhotos()
    successMessage.value = 'Izmaiņas saglabātas.'
  } catch (error) {
    errorMessage.value = error.message || 'Neizdevās saglabāt izmaiņas.'
  } finally {
    saving.photo = false
  }
}

async function deletePhoto(id) {
  clearMessages()
  await apiFetch(props.routes.adminPhotos, {
    method: 'DELETE',
    body: JSON.stringify({ id }),
  })

  await loadPhotos()
  successMessage.value = 'Izmaiņas saglabātas.'
}

onMounted(async () => {
  syncEditorsFromForm()
  await Promise.all([loadBlogs(), loadPhotos()])
})

onBeforeUnmount(() => {
  titleEditor.value?.destroy()
  excerptEditor.value?.destroy()
  contentEditor.value?.destroy()
})
</script>

<template>
  <v-app>
    <div class="admin-shell">
      <header class="admin-topbar">
        <div class="admin-topbar__inner">
          <div class="admin-topbar__copy">
            <p class="admin-topbar__eyebrow">FINSMART ADMINISTRĀCIJA</p>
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
        <section class="admin-dashboard">
          <div class="admin-dashboard__nav">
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
          </div>

          <div class="admin-summary">
            <article v-for="card in summaryCards" :key="card.label" class="admin-summary-card">
              <span>{{ card.label }}</span>
              <strong>{{ card.value }}</strong>
              <small>{{ card.helper }}</small>
            </article>
          </div>
        </section>

        <p v-if="successMessage" class="admin-alert admin-alert--success">{{ successMessage }}</p>
        <p v-if="errorMessage" class="admin-alert admin-alert--error">{{ errorMessage }}</p>

        <section v-show="activeTab === 'blogs'" class="admin-section">
          <div class="admin-grid">
            <article class="admin-panel">
              <div class="admin-panel__header">
                <p class="admin-panel__eyebrow">Aktualitātes</p>
                <h2>{{ isEditingBlog ? 'Rediģēt ierakstu' : 'Jauns ieraksts' }}</h2>
                <p>Izveidojiet vai atjauniniet rakstu, kas būs redzams mājaslapas aktualitāšu sadaļā.</p>
              </div>

              <form class="admin-form" @submit.prevent="submitBlog">
                <label class="admin-field">
                  <span>Virsraksts</span>
                  <div class="admin-rich-editor admin-rich-editor--compact">
                    <div class="admin-rich-editor__toolbar" aria-label="Virsraksta formatēšana">
                      <button
                        v-for="action in editorActions"
                        :key="`title-${action.key}`"
                        type="button"
                        :class="['admin-editor-btn', { 'admin-editor-btn--active': isEditorActionActive(titleEditor, action.key) }]"
                        @click="runEditorAction(titleEditor, action.key)"
                      >
                        {{ action.label }}
                      </button>
                    </div>
                    <EditorContent :editor="titleEditor" />
                  </div>
                  <small>{{ blogForm.title.length }}/255</small>
                </label>

                <label class="admin-field">
                  <span>Ievads</span>
                  <div class="admin-rich-editor">
                    <div class="admin-rich-editor__toolbar" aria-label="Ievada formatēšana">
                      <button
                        v-for="action in editorActions"
                        :key="`excerpt-${action.key}`"
                        type="button"
                        :class="['admin-editor-btn', { 'admin-editor-btn--active': isEditorActionActive(excerptEditor, action.key) }]"
                        @click="runEditorAction(excerptEditor, action.key)"
                      >
                        {{ action.label }}
                      </button>
                    </div>
                    <EditorContent :editor="excerptEditor" />
                  </div>
                  <small>{{ htmlToText(blogForm.excerpt).length }}/500</small>
                </label>

                <label class="admin-field">
                  <span>Saturs</span>
                  <div class="admin-rich-editor admin-rich-editor--large">
                    <div class="admin-rich-editor__toolbar" aria-label="Satura formatēšana">
                      <button
                        v-for="action in editorActions"
                        :key="`content-${action.key}`"
                        type="button"
                        :class="['admin-editor-btn', { 'admin-editor-btn--active': isEditorActionActive(contentEditor, action.key) }]"
                        @click="runEditorAction(contentEditor, action.key)"
                      >
                        {{ action.label }}
                      </button>
                    </div>
                    <EditorContent :editor="contentEditor" />
                  </div>
                </label>

                <label class="admin-field">
                  <span>Attēls</span>
                  <span class="admin-file-control">
                    <input
                      type="file"
                      accept="image/jpeg,image/png,image/webp"
                      @change="blogImageFile = $event.target.files?.[0] ?? null"
                    >
                    <span class="admin-file-control__button">Augšupielādēt attēlu</span>
                    <span class="admin-file-control__name">
                      {{ blogImageFile ? blogImageFile.name : 'Nav izvēlēts fails' }}
                    </span>
                  </span>
                  <small>JPG, JPEG, PNG vai WEBP. Lokāli līdz 2 MB.</small>
                </label>

                <img v-if="blogForm.image_url" :src="blogForm.image_url" alt="" class="admin-preview">

                <label class="admin-field">
                  <span>Datums</span>
                  <input
                    v-model="blogForm.published_at"
                    type="date"
                    required
                    placeholder="Izvēlieties publicēšanas datumu"
                  >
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
                  <p>Pārskatiet publicētos rakstus un ātri veiciet izmaiņas.</p>
                </div>
                <span>{{ blogPosts.length }} ieraksti</span>
              </div>

              <div v-if="loading.blogs" class="admin-empty">
                <strong>Ielādē ierakstus...</strong>
              </div>
              <div v-else-if="blogPosts.length === 0" class="admin-empty">
                <strong>Nav pievienotu ierakstu.</strong>
                <span>Kad publicēsiet pirmo rakstu, tas parādīsies šeit.</span>
              </div>
              <div v-else class="admin-list">
                <article v-for="post in blogPosts" :key="post.id" class="admin-item">
                  <img v-if="post.image_url" :src="post.image_url" :alt="plainOrHtmlText(post.title)" class="admin-item__thumb">
                  <div v-else class="admin-item__thumb admin-item__thumb--empty">Attēls</div>

                  <div class="admin-item__body">
                    <p class="admin-item__meta">{{ formatDate(post.published_at) }}</p>
                    <h3>{{ plainOrHtmlText(post.title) }}</h3>
                    <p>{{ plainOrHtmlText(post.excerpt) }}</p>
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
                <p>Augšupielādējiet attēlus, ko vēlāk varēs izmantot mājaslapas saturā.</p>
              </div>

              <div class="admin-form">
                <label class="admin-upload-zone">
                  <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    @change="photoFile = $event.target.files?.[0] ?? null"
                  >
                  <span class="admin-upload-zone__icon">+</span>
                  <strong>Augšupielādēt attēlu</strong>
                  <small>{{ photoFile ? photoFile.name : 'JPG, JPEG, PNG vai WEBP līdz 4 MB.' }}</small>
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
                  <p>Visi klienta panelī pievienotie attēli vienā vietā.</p>
                </div>
                <span>{{ photos.length }} faili</span>
              </div>

              <div v-if="loading.photos" class="admin-empty">Ielādē attēlus...</div>
              <div v-else-if="photos.length === 0" class="admin-empty">
                <strong>Nav pievienotu attēlu.</strong>
                <span>Augšupielādējiet pirmo attēlu, lai tas parādītos bibliotēkā.</span>
              </div>
              <div v-else class="admin-photo-grid">
                <article v-for="photo in photos" :key="photo.id" class="admin-photo-card">
                  <img :src="photo.image_url" :alt="photo.title || photo.name">
                  <div class="admin-photo-card__body">
                    <p>{{ photo.title || photo.name }}</p>
                    <small>{{ formatPhotoDate(photo.created_at) }}</small>
                    <button type="button" class="admin-text-btn admin-text-btn--danger" @click="deletePhoto(photo.id)">Dzēst</button>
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
  overflow-x: clip;
  background:
    radial-gradient(circle at 10% -8%, rgba(212, 175, 55, 0.16), transparent 28%),
    radial-gradient(circle at 92% 8%, rgba(32, 216, 102, 0.1), transparent 28%),
    linear-gradient(180deg, #08231b 0%, #0c2c22 46%, #103225 100%);
  color: #f7f7f3;
  font-family: "Plus Jakarta Sans", sans-serif;
}

.admin-topbar {
  position: sticky;
  top: 0;
  z-index: 20;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(18px);
  background: rgba(6, 31, 24, 0.82);
}

.admin-topbar__inner,
.admin-main {
  max-width: 1180px;
  margin: 0 auto;
  padding-left: 24px;
  padding-right: 24px;
}

.admin-topbar__inner {
  min-height: 116px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
}

.admin-topbar__copy {
  display: grid;
  gap: 8px;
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
  overflow-wrap: anywhere;
}

.admin-topbar h1 {
  font-size: clamp(2rem, 4vw, 3rem);
  line-height: 0.98;
}

.admin-topbar__meta {
  margin: 8px 0 0;
  color: rgba(247, 247, 243, 0.72);
  overflow-wrap: anywhere;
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
  background: rgba(255, 255, 255, 0.07);
  color: #ffffff;
  transition: transform 180ms ease, border-color 180ms ease, background 180ms ease, color 180ms ease;
}

.admin-logout,
.admin-btn--primary {
  background: linear-gradient(180deg, #2f7a66, #276854);
  border-color: rgba(255, 255, 255, 0.08);
  font-weight: 700;
}

.admin-btn:hover,
.admin-link:hover,
.admin-logout:hover {
  transform: translateY(-1px);
  border-color: rgba(255, 255, 255, 0.22);
}

.admin-btn--primary:hover,
.admin-logout:hover {
  background: linear-gradient(180deg, #38a47f, #2f7a66);
}

.admin-main {
  padding-top: 30px;
  padding-bottom: 64px;
}

.admin-dashboard {
  display: grid;
  gap: 20px;
  margin-bottom: 28px;
}

.admin-dashboard__nav {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.admin-tabs {
  display: inline-flex;
  gap: 8px;
  padding: 6px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.075);
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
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
  transition: background 180ms ease, color 180ms ease, transform 180ms ease;
}

.admin-tab:hover {
  background: rgba(255, 255, 255, 0.08);
  color: #ffffff;
}

.admin-tab--active {
  background: linear-gradient(180deg, #ffffff, #e8f7ef);
  color: #08231b;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.16);
}

.admin-summary {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.admin-summary-card {
  padding: 18px;
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.09);
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.12);
}

.admin-summary-card span,
.admin-summary-card small {
  display: block;
  color: rgba(255, 255, 255, 0.64);
}

.admin-summary-card span {
  font-size: 0.78rem;
  font-weight: 800;
  letter-spacing: 0.1em;
  text-transform: uppercase;
}

.admin-summary-card strong {
  display: block;
  margin: 8px 0 4px;
  color: #ffffff;
  font-size: clamp(1.35rem, 2.4vw, 1.8rem);
  line-height: 1.1;
}

.admin-summary-card small {
  line-height: 1.45;
}

.admin-alert {
  margin: 0 0 24px;
  padding: 15px 18px;
  border-radius: 18px;
  white-space: pre-wrap;
  border: 1px solid transparent;
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.14);
}

.admin-alert--success {
  background: rgba(32, 216, 102, 0.14);
  border-color: rgba(32, 216, 102, 0.24);
  color: #dfffea;
}

.admin-alert--error {
  background: rgba(130, 24, 24, 0.24);
  border-color: rgba(255, 190, 190, 0.14);
  color: #ffdede;
}

.admin-grid {
  display: grid;
  grid-template-columns: minmax(340px, 460px) minmax(0, 1fr);
  gap: 28px;
  align-items: start;
}

.admin-grid--stacked {
  grid-template-columns: 1fr;
}

.admin-panel {
  padding: 30px;
  border-radius: 28px;
  background:
    linear-gradient(180deg, rgba(18, 83, 63, 0.94), rgba(12, 60, 45, 0.92)),
    #0f4a38;
  border: 1px solid rgba(255, 255, 255, 0.11);
  box-shadow: 0 28px 80px rgba(0, 0, 0, 0.2);
}

.admin-panel__header {
  margin-bottom: 24px;
}

.admin-panel__header--row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 20px;
}

.admin-panel__header--row > span {
  flex: 0 0 auto;
  padding: 8px 12px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.08);
  color: rgba(255, 255, 255, 0.68);
  font-size: 0.9rem;
  font-weight: 800;
}

.admin-panel__header p:not(.admin-panel__eyebrow) {
  margin: 10px 0 0;
  max-width: 520px;
  color: rgba(255, 255, 255, 0.68);
  line-height: 1.55;
  overflow-wrap: anywhere;
}

.admin-form,
.admin-list {
  display: grid;
  gap: 18px;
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
  background: rgba(255, 255, 255, 0.06);
  color: #ffffff;
  padding: 14px 16px;
  font: inherit;
  outline: none;
  cursor: text;
  transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
}

.admin-field input:focus,
.admin-field textarea:focus {
  border-color: #20d866;
  background: rgba(255, 255, 255, 0.075);
  box-shadow: 0 0 0 3px rgba(32, 216, 102, 0.12);
}

.admin-field input::placeholder,
.admin-field textarea::placeholder {
  color: rgba(255, 255, 255, 0.52);
}

.admin-field input[type="date"] {
  color-scheme: dark;
  cursor: pointer;
}

.admin-field__textarea--content {
  min-height: 220px;
  resize: vertical;
  line-height: 1.7;
}

.admin-rich-editor {
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.06);
  transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
}

.admin-rich-editor:focus-within {
  border-color: #20d866;
  background: rgba(255, 255, 255, 0.075);
  box-shadow: 0 0 0 3px rgba(32, 216, 102, 0.12);
}

.admin-rich-editor__toolbar {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  padding: 10px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  background: rgba(4, 32, 24, 0.28);
}

.admin-editor-btn {
  min-height: 32px;
  padding: 0 10px;
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.055);
  color: rgba(255, 255, 255, 0.76);
  font: inherit;
  font-size: 0.78rem;
  font-weight: 800;
  cursor: pointer;
  transition: background 180ms ease, border-color 180ms ease, color 180ms ease, transform 180ms ease;
}

.admin-editor-btn:hover,
.admin-editor-btn--active {
  transform: translateY(-1px);
  border-color: rgba(32, 216, 102, 0.34);
  background: rgba(32, 216, 102, 0.16);
  color: #ffffff;
}

:deep(.admin-rich-editor__content) {
  min-height: 126px;
  padding: 14px 16px;
  color: #ffffff;
  cursor: text;
  line-height: 1.7;
  outline: none;
}

:deep(.admin-rich-editor__content--compact) {
  min-height: 58px;
  max-height: 96px;
  overflow-y: auto;
  line-height: 1.35;
}

:deep(.admin-rich-editor__content--large) {
  min-height: 260px;
}

:deep(.admin-rich-editor__content p) {
  margin: 0 0 0.72em;
}

:deep(.admin-rich-editor__content p:last-child) {
  margin-bottom: 0;
}

:deep(.admin-rich-editor__content h2) {
  margin: 0 0 0.65em;
  color: #ffffff;
  font-size: 1.18rem;
  line-height: 1.3;
}

:deep(.admin-rich-editor__content ul),
:deep(.admin-rich-editor__content ol) {
  margin: 0.35em 0 0.75em;
  padding-left: 1.25rem;
}

:deep(.admin-rich-editor__content .is-editor-empty:first-child::before) {
  content: attr(data-placeholder);
  float: left;
  height: 0;
  color: rgba(255, 255, 255, 0.52);
  pointer-events: none;
}

.admin-file-control {
  position: relative;
  display: grid;
  grid-template-columns: auto minmax(0, 1fr);
  align-items: center;
  gap: 12px;
  min-height: 58px;
  padding: 10px;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.06);
  cursor: pointer;
  transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
}

.admin-file-control:focus-within,
.admin-file-control:hover {
  border-color: #20d866;
  background: rgba(255, 255, 255, 0.075);
  box-shadow: 0 0 0 3px rgba(32, 216, 102, 0.12);
}

.admin-file-control input {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
}

.admin-file-control__button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  min-height: 52px;
  padding: 0 22px;
  border-radius: 999px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(180deg, #2f7a66 0%, #276854 100%);
  box-shadow: 0 12px 28px rgba(7, 27, 21, 0.18);
  color: rgba(255, 255, 255, 0.94);
  font-size: 0.82rem;
  font-weight: 800;
  letter-spacing: 0.02em;
  text-align: center;
  white-space: nowrap;
}

.admin-file-control__name {
  min-width: 0;
  overflow: hidden;
  color: rgba(255, 255, 255, 0.72);
  font-size: 0.92rem;
  font-weight: 600;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.admin-preview {
  width: 100%;
  max-height: 180px;
  object-fit: cover;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.admin-upload-zone {
  position: relative;
  display: grid;
  place-items: center;
  min-height: 210px;
  padding: 28px;
  border-radius: 24px;
  border: 1px dashed rgba(255, 255, 255, 0.24);
  background:
    radial-gradient(circle at 50% 0%, rgba(32, 216, 102, 0.12), transparent 52%),
    rgba(255, 255, 255, 0.045);
  text-align: center;
  cursor: pointer;
  transition: transform 180ms ease, border-color 180ms ease, background 180ms ease, box-shadow 180ms ease;
}

.admin-upload-zone:hover,
.admin-upload-zone:focus-within {
  transform: translateY(-2px);
  border-color: rgba(32, 216, 102, 0.52);
  background:
    radial-gradient(circle at 50% 0%, rgba(32, 216, 102, 0.18), transparent 52%),
    rgba(255, 255, 255, 0.06);
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.16);
}

.admin-upload-zone input {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
}

.admin-upload-zone__icon {
  display: grid;
  place-items: center;
  width: 58px;
  height: 58px;
  margin-bottom: 14px;
  border-radius: 18px;
  background: #20d866;
  color: #062e23;
  font-size: 2rem;
  font-weight: 800;
  line-height: 1;
}

.admin-upload-zone strong {
  color: #ffffff;
  font-size: 1.08rem;
}

.admin-upload-zone small {
  max-width: 320px;
  margin-top: 8px;
  color: rgba(255, 255, 255, 0.62);
  line-height: 1.45;
}

.admin-empty {
  display: grid;
  gap: 8px;
  padding: 22px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.035);
  border: 1px dashed rgba(255, 255, 255, 0.12);
  color: rgba(247, 247, 243, 0.72);
}

.admin-empty strong {
  color: #ffffff;
}

.admin-empty span {
  line-height: 1.6;
}

.admin-item {
  display: grid;
  grid-template-columns: 120px minmax(0, 1fr) auto;
  gap: 22px;
  align-items: center;
  padding: 22px;
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: transform 180ms ease, border-color 180ms ease, background 180ms ease;
}

.admin-item:hover {
  transform: translateY(-2px);
  border-color: rgba(32, 216, 102, 0.22);
  background: rgba(255, 255, 255, 0.055);
}

.admin-item__thumb {
  width: 120px;
  height: 90px;
  border-radius: 14px;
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
  margin: 7px 0 8px;
  color: #ffffff;
  font-size: 1.12rem;
  line-height: 1.32;
}

.admin-item__body p:not(.admin-item__meta) {
  color: rgba(247, 247, 243, 0.72);
  line-height: 1.6;
  overflow-wrap: anywhere;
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
  text-align: right;
  text-decoration: none;
}

.admin-text-btn:hover {
  text-decoration: underline;
  text-underline-offset: 4px;
}

.admin-text-btn--danger {
  color: #f0b4b4;
}

.admin-photo-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 18px;
}

.admin-photo-card {
  overflow: hidden;
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.045);
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: transform 180ms ease, border-color 180ms ease, background 180ms ease;
}

.admin-photo-card:hover {
  transform: translateY(-2px);
  border-color: rgba(32, 216, 102, 0.22);
  background: rgba(255, 255, 255, 0.06);
}

.admin-photo-card img {
  display: block;
  width: 100%;
  aspect-ratio: 4 / 3;
  object-fit: cover;
}

.admin-photo-card__body {
  display: grid;
  gap: 9px;
  padding: 16px;
}

.admin-photo-card__body p {
  margin: 0;
  color: rgba(255, 255, 255, 0.82);
  font-weight: 700;
  word-break: break-word;
}

.admin-photo-card__body small {
  color: rgba(255, 255, 255, 0.55);
}

@media (max-width: 959px) {
  .admin-grid,
  .admin-photo-grid,
  .admin-summary {
    grid-template-columns: 1fr;
  }

  .admin-topbar__inner {
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    padding-top: 22px;
    padding-bottom: 22px;
  }

  .admin-topbar__actions {
    width: 100%;
  }

  .admin-topbar__actions .admin-link,
  .admin-topbar__actions form,
  .admin-topbar__actions .admin-logout {
    width: 100%;
  }

  .admin-item {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .admin-item__thumb {
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
  }

  .admin-item__actions {
    flex-direction: row;
    justify-content: flex-start;
    align-items: center;
  }
}

@media (max-width: 640px) {
  .admin-topbar__inner,
  .admin-main {
    padding-left: 16px;
    padding-right: 16px;
  }

  .admin-dashboard {
    gap: 16px;
  }

  .admin-tabs,
  .admin-tab {
    width: 100%;
  }

  .admin-tabs {
    display: grid;
    grid-template-columns: 1fr 1fr;
  }

  .admin-panel {
    padding: 20px;
    border-radius: 22px;
  }

  .admin-file-control {
    grid-template-columns: 1fr;
  }

  .admin-file-control__button {
    width: 100%;
  }

  .admin-form__actions,
  .admin-btn {
    width: 100%;
  }

  .admin-panel__header--row {
    display: grid;
  }

  .admin-panel__header--row > span {
    justify-self: start;
  }

  .admin-upload-zone {
    min-height: 180px;
  }
}

@media (max-width: 479px) {
  .admin-topbar__inner,
  .admin-main {
    padding-left: 12px;
    padding-right: 12px;
  }

  .admin-topbar__inner {
    gap: 16px;
  }

  .admin-topbar h1 {
    font-size: clamp(1.7rem, 9vw, 2.2rem);
  }

  .admin-topbar__meta {
    font-size: 0.9rem;
    line-height: 1.5;
  }

  .admin-tabs {
    grid-template-columns: 1fr;
  }

  .admin-tab {
    min-width: 0;
    padding-inline: 14px;
  }

  .admin-summary-card,
  .admin-panel,
  .admin-item,
  .admin-photo-card {
    border-radius: 18px;
  }

  .admin-panel {
    padding: 16px;
  }

  .admin-panel__header--row {
    gap: 14px;
  }

  .admin-rich-editor__toolbar {
    gap: 6px;
    padding: 8px;
  }

  .admin-editor-btn {
    min-height: 34px;
    padding-inline: 9px;
    font-size: 0.74rem;
  }

  .admin-file-control,
  .admin-upload-zone {
    border-radius: 18px;
  }

  .admin-upload-zone {
    min-height: 156px;
    padding: 18px;
  }

  .admin-upload-zone__icon {
    width: 50px;
    height: 50px;
    margin-bottom: 10px;
    border-radius: 16px;
    font-size: 1.7rem;
  }

  .admin-item {
    padding: 16px;
  }

  .admin-item__actions {
    flex-direction: column;
    align-items: stretch;
    gap: 8px;
  }

  .admin-text-btn {
    text-align: left;
  }

  .admin-photo-card__body {
    padding: 14px;
  }
}
</style>
