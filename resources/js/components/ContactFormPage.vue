<script setup>
import { computed, reactive, ref } from 'vue'

const logoUrl = '/images/Logo.png'
const menuOpen = ref(false)
const submitting = ref(false)
const successMessage = ref('')
const generalError = ref('')

const props = defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
})

const homeUrl = props.routes.home ?? '/'
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''

const menu = [
  { label: 'Sākums', href: `${homeUrl}#home` },
  { label: 'Par mums', href: `${homeUrl}#about` },
  { label: 'Pakalpojumi', href: `${homeUrl}#services` },
  { label: 'Cenas', href: `${homeUrl}#pricing` },
  { label: 'Aktualitātes', href: `${homeUrl}#news` },
  { label: 'Kontakti', href: `${homeUrl}#contacts` },
]

const form = reactive({
  first_name: '',
  last_name: '',
  email: '',
  message: '',
})

const errors = reactive({
  first_name: '',
  last_name: '',
  email: '',
  message: '',
})

const formFields = computed(() => ([
  {
    key: 'first_name',
    label: 'Vārds',
    type: 'text',
    autocomplete: 'given-name',
  },
  {
    key: 'last_name',
    label: 'Uzvārds',
    type: 'text',
    autocomplete: 'family-name',
  },
  {
    key: 'email',
    label: 'E-pasts',
    type: 'email',
    autocomplete: 'email',
  },
]))

function clearMessages() {
  successMessage.value = ''
  generalError.value = ''
}

function resetErrors() {
  errors.first_name = ''
  errors.last_name = ''
  errors.email = ''
  errors.message = ''
}

function validateForm() {
  resetErrors()
  clearMessages()

  let isValid = true
  const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

  if (!form.first_name.trim()) {
    errors.first_name = 'Lūdzu, ievadiet vārdu.'
    isValid = false
  }

  if (!form.last_name.trim()) {
    errors.last_name = 'Lūdzu, ievadiet uzvārdu.'
    isValid = false
  }

  if (!form.email.trim()) {
    errors.email = 'Lūdzu, ievadiet e-pasta adresi.'
    isValid = false
  } else if (!emailPattern.test(form.email.trim())) {
    errors.email = 'Lūdzu, ievadiet derīgu e-pasta adresi.'
    isValid = false
  }

  if (!form.message.trim()) {
    errors.message = 'Lūdzu, ievadiet ziņu.'
    isValid = false
  }

  return isValid
}

async function submitForm() {
  if (!validateForm()) return

  submitting.value = true
  clearMessages()

  try {
    const response = await fetch(props.routes.contactMessage ?? '/api/contact-message', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({
        first_name: form.first_name.trim(),
        last_name: form.last_name.trim(),
        email: form.email.trim(),
        message: form.message.trim(),
      }),
    })

    const data = await response.json().catch(() => ({
      success: false,
      message: 'Neizdevās nosūtīt ziņu. Lūdzu, mēģiniet vēlreiz.',
    }))

    if (!response.ok) {
      if (data.errors) {
        errors.first_name = data.errors.first_name?.[0] ?? ''
        errors.last_name = data.errors.last_name?.[0] ?? ''
        errors.email = data.errors.email?.[0] ?? ''
        errors.message = data.errors.message?.[0] ?? ''
      }

      generalError.value = data.message ?? 'Neizdevās nosūtīt ziņu. Lūdzu, mēģiniet vēlreiz.'
      return
    }

    successMessage.value = 'Paldies! Jūsu ziņa ir nosūtīta.'
    form.first_name = ''
    form.last_name = ''
    form.email = ''
    form.message = ''
    resetErrors()
  } catch {
    generalError.value = 'Neizdevās nosūtīt ziņu. Lūdzu, mēģiniet vēlreiz.'
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <v-app>
    <div class="contact-shell">
      <header class="topbar">
        <div class="topbar__inner">
          <a :href="homeUrl" class="brand" @click="menuOpen = false">
            <img :src="logoUrl" alt="FinSmart logo" class="brand__logo">
            <div class="brand__text">
              <strong>SIA E&amp;I FinSmart</strong>
              <span>Grāmatvedības pakalpojumi</span>
            </div>
          </a>

          <nav class="menu d-none d-lg-flex">
            <a
              v-for="item in menu"
              :key="item.href"
              :href="item.href"
              class="menu__link"
            >
              <span>{{ item.label }}</span>
            </a>
          </nav>

          <div class="topbar__actions">
            <button
              class="mobile-toggle d-lg-none"
              type="button"
              @click="menuOpen = !menuOpen"
            >
              {{ menuOpen ? 'Aizvērt' : 'Izvēlne' }}
            </button>
          </div>
        </div>

        <div v-if="menuOpen" class="mobile-menu d-lg-none">
          <a
            v-for="item in menu"
            :key="`${item.href}-mobile`"
            :href="item.href"
            class="mobile-menu__link"
            @click="menuOpen = false"
          >
            {{ item.label }}
          </a>
        </div>
      </header>

      <main class="contact-page">
        <section class="contact-hero">
          <div class="contact-hero__eyebrow">SIA E&amp;I FinSmart</div>
          <h1>Sazinieties ar mums</h1>
          <p>
            Nosūtiet savu jautājumu vai komentāru, un mēs ar Jums sazināsimies tuvākajā laikā.
          </p>
        </section>

        <section class="contact-layout">
          <article class="contact-card">
            <h2>Kontaktforma</h2>
            <p class="contact-card__intro">
              Lūdzu, aizpildiet visus laukus. Mēs izmantojam Jūsu datus tikai, lai atbildētu uz iesniegto ziņu.
            </p>

            <form class="contact-form" @submit.prevent="submitForm" novalidate>
              <div class="contact-form__grid">
                <div v-for="field in formFields" :key="field.key" class="contact-form__field">
                  <label :for="field.key">{{ field.label }}</label>
                  <input
                    :id="field.key"
                    v-model="form[field.key]"
                    :type="field.type"
                    :autocomplete="field.autocomplete"
                    :aria-invalid="Boolean(errors[field.key])"
                  >
                  <p v-if="errors[field.key]" class="contact-form__error">{{ errors[field.key] }}</p>
                </div>
              </div>

              <div class="contact-form__field">
                <label for="message">Komentārs vai ziņa</label>
                <textarea
                  id="message"
                  v-model="form.message"
                  rows="7"
                  :aria-invalid="Boolean(errors.message)"
                />
                <p v-if="errors.message" class="contact-form__error">{{ errors.message }}</p>
              </div>

              <p v-if="generalError" class="contact-form__error contact-form__error--general">{{ generalError }}</p>
              <p v-if="successMessage" class="contact-form__success">{{ successMessage }}</p>

              <button type="submit" class="contact-form__submit" :disabled="submitting">
                {{ submitting ? 'Nosūta...' : 'Nosūtīt ziņu' }}
              </button>
            </form>
          </article>
        </section>
      </main>
    </div>
  </v-app>
</template>

<style scoped>
.contact-shell {
  min-height: 100vh;
  background: #103225;
  color: #f7f7f3;
  font-family: "Source Serif 4", serif;
}

.topbar {
  position: sticky;
  top: 0;
  z-index: 30;
  backdrop-filter: blur(20px);
  background: rgba(8, 40, 31, 0.82);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
}

.topbar__inner {
  max-width: 1380px;
  margin: 0 auto;
  min-height: 104px;
  padding: 18px 24px;
  display: grid;
  grid-template-columns: minmax(280px, 1fr) auto minmax(280px, 1fr);
  align-items: center;
  gap: 24px;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  text-decoration: none;
  color: #f7f7f3;
  min-height: 72px;
}

.brand__logo {
  width: 72px;
  height: 72px;
  object-fit: contain;
  filter: drop-shadow(0 10px 24px rgba(0, 0, 0, 0.18));
}

.brand__text {
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 4px;
}

.brand__text strong {
  font-size: 1rem;
  font-weight: 600;
  letter-spacing: 0.01em;
}

.brand__text span {
  color: rgba(247, 247, 243, 0.7);
  font-size: 0.8rem;
}

.menu {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 4px;
  min-width: 0;
  justify-self: center;
}

.menu__link,
.mobile-menu__link {
  color: rgba(247, 247, 243, 0.82);
  text-decoration: none;
  font-size: 0.94rem;
  font-weight: 500;
  letter-spacing: 0.01em;
  white-space: nowrap;
  padding: 12px 10px;
  transition: color 180ms ease;
}

.menu__link {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
}

.menu__link span {
  display: inline-block;
}

.menu__link::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 4px;
  width: calc(100% - 20px);
  height: 2px;
  background: #c7b89b;
  transform: translateX(-50%) scaleX(0);
  transform-origin: center;
  transition: transform 220ms ease;
}

.menu__link:hover {
  color: #ffffff;
}

.menu__link:hover::after {
  transform: translateX(-50%) scaleX(1);
}

.topbar__actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  min-height: 72px;
  min-width: 280px;
  gap: 10px;
}

.mobile-toggle {
  min-height: 44px;
  padding: 0 16px;
  border-radius: 999px;
  border: 1px solid rgba(255, 255, 255, 0.14);
  background: rgba(255, 255, 255, 0.04);
  color: #f7f7f3;
  font: inherit;
}

.mobile-menu {
  display: grid;
  gap: 6px;
  padding: 0 24px 20px;
}

.contact-page {
  width: min(1200px, calc(100% - 48px));
  margin: 0 auto;
  padding: 56px 0 72px;
}

.contact-hero {
  margin-bottom: 28px;
  padding: 52px 56px;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0b352a;
}

.contact-hero__eyebrow {
  display: inline-flex;
  margin-bottom: 18px;
  color: #d4af37;
  font-size: 0.8rem;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.contact-hero h1 {
  margin: 0 0 18px;
  font-size: clamp(2.2rem, 4vw, 3.8rem);
  line-height: 1.08;
  letter-spacing: 0.015em;
  font-weight: 600;
}

.contact-hero p {
  max-width: 54ch;
  margin: 0;
  color: rgba(255, 255, 255, 0.82);
  font-size: 1.08rem;
  line-height: 1.75;
}

.contact-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
}

.contact-card {
  padding: 44px;
  border-radius: 24px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0f4a38;
}

.contact-card h2 {
  margin: 0 0 12px;
  font-size: 2rem;
  line-height: 1.2;
  font-weight: 600;
}

.contact-card__intro {
  margin: 0 0 30px;
  color: rgba(255, 255, 255, 0.8);
  font-size: 1rem;
  line-height: 1.7;
}

.contact-form {
  display: grid;
  gap: 22px;
}

.contact-form__grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 22px;
}

.contact-form__field {
  display: grid;
  gap: 10px;
}

.contact-form__field label {
  color: rgba(255, 255, 255, 0.94);
  font-size: 0.95rem;
  font-weight: 500;
}

.contact-form__field input,
.contact-form__field textarea {
  width: 100%;
  border: 1px solid rgba(32, 216, 102, 0.45);
  border-radius: 16px;
  background: rgba(8, 31, 24, 0.32);
  color: #ffffff;
  padding: 15px 16px;
  font: inherit;
  line-height: 1.6;
  outline: none;
  transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
}

.contact-form__field input:focus,
.contact-form__field textarea:focus {
  border-color: #20d866;
  box-shadow: 0 0 0 3px rgba(32, 216, 102, 0.12);
}

.contact-form__field textarea {
  min-height: 180px;
  resize: vertical;
}

.contact-form__error {
  margin: 0;
  color: #ffdad6;
  font-size: 0.9rem;
  line-height: 1.5;
}

.contact-form__error--general {
  margin-top: -6px;
}

.contact-form__success {
  margin: 0;
  color: #d8f9e4;
  font-size: 0.96rem;
  line-height: 1.6;
}

.contact-form__submit {
  width: fit-content;
  min-width: 220px;
  min-height: 52px;
  padding: 0 28px;
  border: 0;
  border-radius: 999px;
  background: linear-gradient(180deg, #2f7a66, #276854);
  color: rgba(255, 255, 255, 0.94);
  font: inherit;
  font-weight: 600;
  letter-spacing: 0.01em;
  cursor: pointer;
  transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
  box-shadow: 0 12px 28px rgba(7, 27, 21, 0.18);
}

.contact-form__submit:hover:not(:disabled),
.contact-form__submit:focus-visible:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 16px 32px rgba(7, 27, 21, 0.22);
  background: linear-gradient(180deg, #36836e, #2b705b);
}

.contact-form__submit:disabled {
  cursor: wait;
  opacity: 0.8;
}

@media (max-width: 959px) {
  .topbar__inner {
    grid-template-columns: auto 1fr;
    min-height: 92px;
  }

  .brand__text span {
    display: none;
  }

  .contact-form__grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 767px) {
  .topbar__inner,
  .mobile-menu {
    padding-left: 18px;
    padding-right: 18px;
  }

  .brand__logo {
    width: 62px;
    height: 62px;
  }

  .brand__text strong {
    font-size: 0.94rem;
  }

  .contact-page {
    width: min(100% - 36px, 1200px);
    padding: 28px 0 44px;
  }

  .contact-hero,
  .contact-card {
    padding: 24px;
  }

  .contact-hero {
    border-radius: 24px;
  }

  .contact-card {
    border-radius: 22px;
  }

  .contact-card h2 {
    font-size: 1.65rem;
  }

  .contact-form__submit {
    width: 100%;
  }
}
</style>
