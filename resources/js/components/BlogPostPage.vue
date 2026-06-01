<script setup>
import { onMounted, ref } from 'vue'
import SiteFooter from './SiteFooter.vue'
import SiteHeader from './SiteHeader.vue'

const props = defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
  auth: {
    type: Object,
    default: () => ({ isAuthenticated: false, user: null }),
  },
  blogSlug: {
    type: String,
    default: '',
  },
})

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
    <div class="site-shell blog-page">
      <SiteHeader :auth="auth" :routes="routes" />

      <main class="blog-main">
        <div v-if="loading" class="blog-status">Ielādē ierakstu...</div>
        <div v-else-if="errorMessage" class="blog-status">{{ errorMessage }}</div>

        <article v-else-if="post" class="blog-article">
          <a :href="`${routes.home ?? '/'}#news`" class="blog-back">Atpakaļ uz aktualitātēm</a>
          <img v-if="blogImageUrl(post)" :src="blogImageUrl(post)" :alt="stripHtml(post.title)" class="blog-article__image">
          <p class="blog-article__date">{{ formatDate(post.published_at) }}</p>
          <h1>{{ stripHtml(post.title) }}</h1>
          <p class="blog-article__excerpt">{{ stripHtml(post.excerpt) }}</p>
          <div class="blog-article__content" v-html="sanitizeHtml(post.content)" />
        </article>
      </main>
      <SiteFooter :routes="routes" />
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

.blog-back {
  align-items: center;
  display: inline-flex;
  margin-bottom: 28px;
  color: #d4af37;
  font-weight: 700;
  text-decoration: none;
}

.blog-back:hover {
  text-decoration: underline;
  text-underline-offset: 4px;
}

.blog-main {
  max-width: 900px;
  margin: 0 auto;
  padding: 72px 24px 88px;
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

@media (max-width: 640px) {
  .blog-main {
    padding: 42px 16px 72px;
  }
}
</style>






