<script setup>
import { onMounted, ref } from 'vue'

const props = defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
  blogSlug: {
    type: String,
    default: '',
  },
})

const logoUrl = '/images/Logo.png'
const post = ref(null)
const loading = ref(true)
const errorMessage = ref('')

function formatDate(value) {
  if (!value) return ''

  return new Intl.DateTimeFormat('lv-LV', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value))
}

function blogImageUrl(postData) {
  return postData.image ? `/storage/${postData.image}` : postData.image_url
}

function stripHtml(value = '') {
  const element = document.createElement('div')
  element.innerHTML = sanitizeHtml(value)
  return element.textContent?.replace(/\s+/g, ' ').trim() ?? ''
}

function sanitizeHtml(value = '') {
  return String(value)
    .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
    .replace(/\son\w+="[^"]*"/gi, '')
    .replace(/\son\w+='[^']*'/gi, '')
}

async function loadPost() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await fetch(`${props.routes.publicBlogPosts}/${props.blogSlug}`, {
      headers: { Accept: 'application/json' },
    })

    if (!response.ok) {
      throw new Error('Ieraksts netika atrasts.')
    }

    post.value = await response.json()
  } catch (error) {
    errorMessage.value = error.message
  } finally {
    loading.value = false
  }
}

onMounted(loadPost)
</script>

<template>
  <v-app>
    <div class="blog-page">
      <header class="blog-topbar">
        <a :href="routes.home ?? '/'" class="blog-brand">
          <img :src="logoUrl" alt="FinSmart logo">
          <span>SIA E&amp;I FinSmart</span>
        </a>
        <a :href="`${routes.home ?? '/'}#news`" class="blog-back">Atpakaļ uz aktualitātēm</a>
      </header>

      <main class="blog-main">
        <div v-if="loading" class="blog-status">Ielādē ierakstu...</div>
        <div v-else-if="errorMessage" class="blog-status">{{ errorMessage }}</div>

        <article v-else-if="post" class="blog-article">
          <img v-if="blogImageUrl(post)" :src="blogImageUrl(post)" :alt="stripHtml(post.title)" class="blog-article__image">
          <p class="blog-article__date">{{ formatDate(post.published_at) }}</p>
          <h1>{{ stripHtml(post.title) }}</h1>
          <p class="blog-article__excerpt">{{ stripHtml(post.excerpt) }}</p>
          <div class="blog-article__content" v-html="sanitizeHtml(post.content)" />
          <a :href="`${routes.home ?? '/'}#news`" class="blog-article__back">Atpakaļ uz aktualitātēm</a>
        </article>
      </main>
    </div>
  </v-app>
</template>

<style scoped>
.blog-page {
  min-height: 100vh;
  background:
    radial-gradient(circle at 18% 0%, rgba(212, 175, 55, 0.13), transparent 24%),
    linear-gradient(180deg, #0b271f 0%, #103225 100%);
  color: #ffffff;
  font-family: "Source Serif 4", serif;
}

.blog-topbar {
  max-width: 1180px;
  min-height: 96px;
  margin: 0 auto;
  padding: 18px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
}

.blog-brand,
.blog-back,
.blog-article__back {
  color: #ffffff;
  text-decoration: none;
}

.blog-brand {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  font-weight: 700;
}

.blog-brand img {
  width: 64px;
  height: 64px;
  object-fit: contain;
}

.blog-back,
.blog-article__back {
  color: #d4af37;
  font-weight: 700;
}

.blog-main {
  max-width: 900px;
  margin: 0 auto;
  padding: 48px 24px 88px;
}

.blog-status {
  color: rgba(255, 255, 255, 0.76);
}

.blog-article__image {
  width: 100%;
  max-height: 480px;
  object-fit: cover;
  border-radius: 24px;
  margin-bottom: 34px;
  box-shadow: 0 28px 70px rgba(0, 0, 0, 0.24);
}

.blog-article__date {
  margin: 0 0 16px;
  color: #d4af37;
  font-size: 0.82rem;
  font-weight: 800;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.blog-article h1 {
  margin: 0 0 22px;
  font-size: clamp(2.4rem, 7vw, 4.4rem);
  line-height: 1.05;
  font-weight: 650;
  letter-spacing: 0;
}

.blog-article__excerpt {
  margin: 0 0 34px;
  color: rgba(255, 255, 255, 0.8);
  font-size: 1.22rem;
  line-height: 1.75;
}

.blog-article__content {
  display: grid;
  gap: 18px;
  color: rgba(255, 255, 255, 0.84);
  font-size: 1.05rem;
  line-height: 1.9;
}

.blog-article__content p {
  margin: 0;
}

.blog-article__content :deep(h2) {
  margin: 12px 0 4px;
  color: #ffffff;
  font-size: 1.5rem;
  line-height: 1.35;
}

.blog-article__content :deep(ul),
.blog-article__content :deep(ol) {
  display: grid;
  gap: 10px;
  margin: 0;
  padding-left: 1.4rem;
}

.blog-article__content :deep(strong) {
  color: #ffffff;
}

.blog-article__back {
  display: inline-flex;
  margin-top: 42px;
}

@media (max-width: 640px) {
  .blog-topbar {
    align-items: flex-start;
    flex-direction: column;
  }

  .blog-main {
    padding-top: 28px;
  }
}
</style>
