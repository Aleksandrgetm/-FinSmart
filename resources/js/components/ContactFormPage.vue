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
        <section class="contact-layout">
          <section class="contact-copy">
            <div class="contact-copy__eyebrow">SIA E&amp;I FINSMART</div>
            <h1>Sazinieties ar mums</h1>
            <p class="contact-copy__lead">
              Pastāstiet mums par savu situāciju, un mēs palīdzēsim atrast piemērotāko risinājumu grāmatvedības jautājumos.
            </p>

            <p class="contact-copy__note">
              Mēs strādājam ar klientiem, kuriem ir svarīga skaidra atbilde, korekta dokumentu aprite un profesionāls partneris, uz kuru var paļauties ikdienā.
            </p>

            <div class="contact-details">
              <div class="contact-details__group">
                <div class="contact-details__label">Saziņa</div>
                <a href="tel:+37126358426" class="contact-details__item">Evija – 26358426</a>
                <a href="tel:+37129423614" class="contact-details__item">Ingūna – 29423614</a>
                <a href="mailto:info@finsmart.lv" class="contact-details__item">info@finsmart.lv</a>
              </div>

              <div class="contact-details__group contact-details__group--hours">
                <div class="contact-details__label">Darba laiks</div>
                <div class="contact-details__item">Pirmdiena–Piektdiena, 09:00–18:00</div>
              </div>
            </div>
          </section>

          <article class="contact-card">
            <div class="contact-card__header">
              <h2>Kontaktforma</h2>
              <p class="contact-card__intro">
                Atstājiet ziņu, un mēs ar Jums sazināsimies tuvākajā laikā.
              </p>
            </div>

            <form class="contact-form" @submit.prevent="submitForm" novalidate>
              <div class="contact-form__grid">
                <div v-for="field in formFields" :key="field.key" class="contact-form__field">
                  <label :for="field.key">{{ field.label }}</label>
                  <input
                    :id="field.key"
                    v-model="form[field.key]"
                    :type="field.type"
                    :autocomplete="field.autocomplete"
                    :placeholder="field.label"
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
                  placeholder="Aprakstiet savu jautājumu vai situāciju"
                  :aria-invalid="Boolean(errors.message)"
                />
                <p v-if="errors.message" class="contact-form__error">{{ errors.message }}</p>
              </div>

              <p v-if="generalError" class="contact-form__error contact-form__error--general">{{ generalError }}</p>
              <p v-if="successMessage" class="contact-form__success">{{ successMessage }}</p>

              <div class="contact-form__actions">
                <button type="submit" class="contact-form__submit" :disabled="submitting">
                  {{ submitting ? 'Nosūta...' : 'Nosūtīt ziņu' }}
                </button>
              </div>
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
  background:
    radial-gradient(circle at top left, rgba(201, 164, 92, 0.16), transparent 28%),
    radial-gradient(circle at 85% 18%, rgba(32, 216, 102, 0.12), transparent 24%),
    linear-gradient(180deg, #0b271f 0%, #103225 55%, #0d2d22 100%);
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
  width: min(1180px, calc(100% - 48px));
  margin: 0 auto;
  padding: 72px 0 84px;
}

.contact-layout {
  display: grid;
  grid-template-columns: minmax(0, 0.45fr) minmax(0, 0.55fr);
  gap: 52px;
  align-items: start;
}

.contact-copy {
  position: relative;
  padding: 28px 0 0;
}

.contact-copy::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 88px;
  height: 2px;
  background: linear-gradient(90deg, #c9a45c 0%, rgba(201, 164, 92, 0) 100%);
}

.contact-copy__eyebrow {
  display: inline-flex;
  margin-bottom: 18px;
  color: #d4af37;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.2em;
  text-transform: uppercase;
}

.contact-copy h1 {
  max-width: 8ch;
  margin: 0 0 24px;
  font-size: clamp(42px, 6vw, 72px);
  line-height: 1;
  letter-spacing: -0.03em;
  font-weight: 600;
}

.contact-copy__lead {
  max-width: 34ch;
  margin: 0 0 28px;
  color: rgba(255, 255, 255, 0.8);
  font-size: 18px;
  line-height: 1.7;
}

.contact-copy__note {
  max-width: 34ch;
  margin: 0 0 40px;
  color: rgba(255, 255, 255, 0.68);
  font-size: 0.98rem;
  line-height: 1.8;
}

.contact-details {
  display: grid;
  gap: 24px;
}

.contact-details__group {
  max-width: 30rem;
  padding-bottom: 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.contact-details__group--hours {
  max-width: 24rem;
  padding-bottom: 0;
  border-bottom: 0;
}

.contact-details__label {
  margin-bottom: 10px;
  color: rgba(201, 164, 92, 0.95);
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

.contact-details__item {
  display: block;
  color: rgba(255, 255, 255, 0.92);
  text-decoration: none;
  font-size: 1.04rem;
  line-height: 1.9;
  transition: color 180ms ease;
}

.contact-details__item:hover,
.contact-details__item:focus-visible {
  color: #ffffff;
}

.contact-card {
  padding: 40px;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: #0f4a38;
  box-shadow: 0 24px 70px rgba(0, 0, 0, 0.2);
}

.contact-card__header {
  margin-bottom: 28px;
}

.contact-card h2 {
  margin: 0 0 10px;
  font-size: 1.8rem;
  line-height: 1.2;
  font-weight: 600;
}

.contact-card__intro {
  margin: 0;
  max-width: 32ch;
  color: rgba(255, 255, 255, 0.74);
  font-size: 1rem;
  line-height: 1.7;
}

.contact-form {
  display: grid;
  gap: 20px;
}

.contact-form__grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 18px;
}

.contact-form__field {
  display: grid;
  gap: 9px;
}

.contact-form__field label {
  color: rgba(255, 255, 255, 0.92);
  font-size: 0.93rem;
  font-weight: 600;
}

.contact-form__field input,
.contact-form__field textarea {
  width: 100%;
  border: 1px solid rgba(255, 255, 255, 0.18);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.04);
  color: #ffffff;
  font: inherit;
  line-height: 1.6;
  outline: none;
  transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
}

.contact-form__field input {
  height: 54px;
  padding: 0 16px;
}

.contact-form__field textarea {
  min-height: 150px;
  padding: 14px 16px;
  resize: vertical;
}

.contact-form__field input::placeholder,
.contact-form__field textarea::placeholder {
  color: rgba(255, 255, 255, 0.55);
}

.contact-form__field input:focus,
.contact-form__field textarea:focus {
  border-color: #20d866;
  box-shadow: 0 0 0 2px rgba(32, 216, 102, 0.08);
  background: rgba(255, 255, 255, 0.06);
}

.contact-form__error {
  margin: 0;
  color: #ffdad6;
  font-size: 0.9rem;
  line-height: 1.5;
}

.contact-form__error--general {
  margin-top: -4px;
}

.contact-form__success {
  margin: 0;
  color: #d8f9e4;
  font-size: 0.96rem;
  line-height: 1.6;
}

.contact-form__actions {
  display: flex;
  align-items: center;
  padding-top: 6px;
}

.contact-form__submit {
  width: fit-content;
  min-width: 250px;
  min-height: 52px;
  padding: 0 24px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 999px;
  background: linear-gradient(180deg, #2f7a66, #276854);
  color: rgba(255, 255, 255, 0.94);
  font: inherit;
  font-weight: 700;
  font-size: 0.82rem;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  cursor: pointer;
  transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
  box-shadow: 0 12px 28px rgba(7, 27, 21, 0.18);
}

.contact-form__submit:hover:not(:disabled),
.contact-form__submit:focus-visible:not(:disabled) {
  background: linear-gradient(180deg, #36836e, #2b705b);
  box-shadow: 0 16px 32px rgba(7, 27, 21, 0.22);
  transform: translateY(-1px);
}

.contact-form__submit:disabled {
  cursor: wait;
  opacity: 0.78;
}

@media (max-width: 1100px) {
  .contact-layout {
    gap: 34px;
  }

  .contact-copy h1 {
    max-width: none;
  }
}

@media (max-width: 959px) {
  .topbar__inner {
    grid-template-columns: auto 1fr;
    min-height: 92px;
  }

  .brand__text span {
    display: none;
  }

  .contact-page {
    padding-top: 48px;
  }

  .contact-layout {
    grid-template-columns: 1fr;
    gap: 30px;
  }

  .contact-copy {
    padding-top: 22px;
  }

  .contact-copy__lead,
  .contact-copy__note {
    max-width: 100%;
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
    width: min(100% - 32px, 1180px);
    padding: 28px 0 44px;
  }

  .contact-copy h1 {
    margin-bottom: 18px;
    font-size: clamp(42px, 14vw, 54px);
  }

  .contact-copy__lead {
    font-size: 1rem;
  }

  .contact-copy__note {
    margin-bottom: 28px;
  }

  .contact-details__item {
    font-size: 1rem;
    line-height: 1.75;
  }

  .contact-card {
    padding: 24px;
    border-radius: 22px;
  }

  .contact-card h2 {
    font-size: 1.55rem;
  }

  .contact-form__actions,
  .contact-form__submit {
    width: 100%;
  }
}
</style>
