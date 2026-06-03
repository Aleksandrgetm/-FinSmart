<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { useCookieConsent } from '../composables/useCookieConsent'

const {
  preferences,
  shouldShowBanner,
  acceptAllConsent,
  rejectOptionalConsent,
  saveConsent,
} = useCookieConsent()

const detailsOpen = ref(false)
const localPreferences = ref({
  analytics: preferences.value.analytics,
  marketing: preferences.value.marketing,
})

const categories = computed(() => ([
  {
    key: 'necessary',
    title: 'Nepieciešamās sīkdatnes',
    description: 'Šīs sīkdatnes nodrošina vietnes pamatfunkcijas un vienmēr ir aktīvas.',
    locked: true,
    enabled: true,
  },
  {
    key: 'analytics',
    title: 'Analītikas sīkdatnes',
    description: 'Palīdz saprast, kā apmeklētāji izmanto vietni, lai varētu uzlabot saturu un darbību.',
    locked: false,
    enabled: localPreferences.value.analytics,
  },
  {
    key: 'marketing',
    title: 'Mārketinga sīkdatnes',
    description: 'Tiek izmantotas personalizētai saziņai un turpmākām reklāmas integrācijām pēc piekrišanas.',
    locked: false,
    enabled: localPreferences.value.marketing,
  },
]))

function openDetails() {
  localPreferences.value = {
    analytics: preferences.value.analytics,
    marketing: preferences.value.marketing,
  }
  detailsOpen.value = true
}

function closeDetails() {
  detailsOpen.value = false
}

function submitCustomPreferences() {
  saveConsent({
    necessary: true,
    analytics: localPreferences.value.analytics,
    marketing: localPreferences.value.marketing,
  }, 'custom_preferences')
  closeDetails()
}

watch(shouldShowBanner, (isVisible) => {
  if (!isVisible) {
    closeDetails()
  }
}, { immediate: true })

watch(detailsOpen, (isOpen) => {
  document.body.classList.toggle('cookie-consent-open', isOpen)
})

onBeforeUnmount(() => {
  document.body.classList.remove('cookie-consent-open')
})
</script>

<template>
  <Transition name="cookie-banner-fade">
    <div v-if="shouldShowBanner" class="cookie-consent">
      <div class="cookie-consent__banner">
        <div class="cookie-consent__copy">
          <div class="cookie-consent__eyebrow">Sīkdatņu paziņojums</div>
          <p>
            Mēs izmantojam sīkdatnes, lai uzlabotu vietnes darbību, analizētu apmeklējumu un nodrošinātu labāku lietošanas pieredzi.
          </p>
        </div>

        <div class="cookie-consent__actions">
          <button type="button" class="cookie-consent__button cookie-consent__button--primary" @click="acceptAllConsent">
            Pieņemt visas
          </button>
          <button type="button" class="cookie-consent__button cookie-consent__button--ghost" @click="rejectOptionalConsent">
            Noraidīt
          </button>
          <button type="button" class="cookie-consent__button cookie-consent__button--link" @click="openDetails">
            Sīkāka informācija
          </button>
        </div>
      </div>

      <Transition name="cookie-modal-fade">
        <button
          v-if="detailsOpen"
          type="button"
          class="cookie-consent__overlay"
          aria-label="Aizvērt sīkdatņu iestatījumus"
          @click="closeDetails"
        />
      </Transition>

      <Transition name="cookie-modal-slide">
        <section v-if="detailsOpen" class="cookie-consent__modal" aria-labelledby="cookie-settings-title">
          <div class="cookie-consent__modal-header">
            <div>
              <div class="cookie-consent__eyebrow">Piekrišanas iestatījumi</div>
              <h2 id="cookie-settings-title">Pārvaldiet sīkdatņu kategorijas</h2>
            </div>

            <button type="button" class="cookie-consent__close" aria-label="Aizvērt" @click="closeDetails">
              <span></span>
              <span></span>
            </button>
          </div>

          <p class="cookie-consent__modal-text">
            Jūs jebkurā brīdī varat izvēlēties, kurām papildu sīkdatnēm piekrītat. Nepieciešamās sīkdatnes vienmēr paliek aktīvas.
          </p>

          <div class="cookie-consent__categories">
            <article
              v-for="category in categories"
              :key="category.key"
              class="cookie-consent__category"
            >
              <div class="cookie-consent__category-copy">
                <h3>{{ category.title }}</h3>
                <p>{{ category.description }}</p>
              </div>

              <label class="cookie-consent__switch">
                <input
                  v-if="!category.locked"
                  v-model="localPreferences[category.key]"
                  type="checkbox"
                >
                <input
                  v-else
                  checked
                  type="checkbox"
                  disabled
                >
                <span class="cookie-consent__slider" :class="{ 'cookie-consent__slider--locked': category.locked }"></span>
              </label>
            </article>
          </div>

          <div class="cookie-consent__modal-actions">
            <button type="button" class="cookie-consent__button cookie-consent__button--ghost" @click="rejectOptionalConsent">
              Noraidīt
            </button>
            <button type="button" class="cookie-consent__button cookie-consent__button--primary" @click="submitCustomPreferences">
              Saglabāt iestatījumus
            </button>
          </div>
        </section>
      </Transition>
    </div>
  </Transition>
</template>

<style scoped>
.cookie-consent {
  position: fixed;
  inset: auto 24px 24px;
  z-index: 90;
  pointer-events: none;
}

.cookie-consent__banner,
.cookie-consent__modal {
  pointer-events: auto;
}

.cookie-consent__banner {
  width: min(100%, 1080px);
  margin-left: auto;
  padding: 22px 24px;
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 22px;
  align-items: center;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background:
    radial-gradient(circle at top left, rgba(212, 175, 55, 0.12), transparent 28%),
    linear-gradient(180deg, rgba(12, 49, 38, 0.96) 0%, rgba(8, 33, 25, 0.98) 100%);
  box-shadow: 0 24px 56px rgba(1, 9, 7, 0.34);
  backdrop-filter: blur(18px);
}

.cookie-consent__copy p {
  margin: 8px 0 0;
  color: rgba(247, 247, 243, 0.88);
  font-size: 1rem;
  line-height: 1.7;
}

.cookie-consent__eyebrow {
  color: #d4af37;
  font-size: 0.76rem;
  font-weight: 800;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.cookie-consent__actions,
.cookie-consent__modal-actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  gap: 10px;
}

.cookie-consent__button {
  min-height: 46px;
  padding: 0 18px;
  border-radius: 999px;
  border: 1px solid transparent;
  font: inherit;
  font-size: 0.88rem;
  font-weight: 700;
  cursor: pointer;
  transition:
    transform 180ms ease,
    box-shadow 180ms ease,
    background-color 180ms ease,
    border-color 180ms ease,
    color 180ms ease;
}

.cookie-consent__button:hover,
.cookie-consent__button:focus-visible {
  transform: translateY(-1px);
}

.cookie-consent__button--primary {
  background: linear-gradient(180deg, #2f7a66 0%, #276854 100%);
  border-color: rgba(255, 255, 255, 0.08);
  color: rgba(255, 255, 255, 0.96);
  box-shadow: 0 14px 30px rgba(7, 27, 21, 0.2);
}

.cookie-consent__button--ghost {
  background: rgba(255, 255, 255, 0.06);
  border-color: rgba(255, 255, 255, 0.12);
  color: rgba(247, 247, 243, 0.92);
}

.cookie-consent__button--link {
  background: transparent;
  border-color: transparent;
  color: #d4af37;
}

.cookie-consent__overlay {
  position: fixed;
  inset: 0;
  z-index: 91;
  border: 0;
  background: rgba(3, 12, 10, 0.62);
  backdrop-filter: blur(10px);
}

.cookie-consent__modal {
  position: fixed;
  left: 50%;
  bottom: 36px;
  z-index: 92;
  width: min(100% - 32px, 780px);
  max-height: min(86vh, 760px);
  overflow-y: auto;
  transform: translateX(-50%);
  padding: 26px;
  border-radius: 30px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background:
    radial-gradient(circle at top right, rgba(212, 175, 55, 0.12), transparent 22%),
    linear-gradient(180deg, #113c2f 0%, #0a2c21 100%);
  box-shadow: 0 28px 70px rgba(0, 0, 0, 0.32);
  color: #f7f7f3;
}

.cookie-consent__modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 18px;
}

.cookie-consent__modal h2 {
  margin: 10px 0 0;
  font-size: clamp(1.65rem, 3vw, 2.2rem);
  line-height: 1.12;
}

.cookie-consent__modal-text {
  margin: 18px 0 0;
  color: rgba(247, 247, 243, 0.82);
  line-height: 1.75;
}

.cookie-consent__close {
  position: relative;
  flex-shrink: 0;
  width: 46px;
  height: 46px;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: rgba(255, 255, 255, 0.05);
  cursor: pointer;
}

.cookie-consent__close span {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 18px;
  height: 2px;
  border-radius: 999px;
  background: #f7f7f3;
}

.cookie-consent__close span:first-child {
  transform: translate(-50%, -50%) rotate(45deg);
}

.cookie-consent__close span:last-child {
  transform: translate(-50%, -50%) rotate(-45deg);
}

.cookie-consent__categories {
  display: grid;
  gap: 14px;
  margin-top: 24px;
}

.cookie-consent__category {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 18px;
  align-items: center;
  padding: 18px;
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.cookie-consent__category h3 {
  margin: 0 0 8px;
  font-size: 1.08rem;
}

.cookie-consent__category p {
  margin: 0;
  color: rgba(247, 247, 243, 0.78);
  line-height: 1.7;
}

.cookie-consent__switch {
  position: relative;
  display: inline-flex;
}

.cookie-consent__switch input {
  position: absolute;
  opacity: 0;
  pointer-events: none;
}

.cookie-consent__slider {
  position: relative;
  width: 58px;
  height: 34px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.18);
  transition: background-color 180ms ease;
}

.cookie-consent__slider::after {
  content: "";
  position: absolute;
  top: 4px;
  left: 4px;
  width: 26px;
  height: 26px;
  border-radius: 999px;
  background: #ffffff;
  box-shadow: 0 5px 12px rgba(0, 0, 0, 0.18);
  transition: transform 180ms ease;
}

.cookie-consent__switch input:checked + .cookie-consent__slider,
.cookie-consent__slider--locked {
  background: linear-gradient(180deg, #2f7a66 0%, #276854 100%);
}

.cookie-consent__switch input:checked + .cookie-consent__slider::after,
.cookie-consent__slider--locked::after {
  transform: translateX(24px);
}

.cookie-banner-fade-enter-active,
.cookie-banner-fade-leave-active,
.cookie-modal-fade-enter-active,
.cookie-modal-fade-leave-active {
  transition: opacity 220ms ease;
}

.cookie-banner-fade-enter-from,
.cookie-banner-fade-leave-to,
.cookie-modal-fade-enter-from,
.cookie-modal-fade-leave-to {
  opacity: 0;
}

.cookie-modal-slide-enter-active,
.cookie-modal-slide-leave-active {
  transition:
    opacity 260ms ease,
    transform 260ms cubic-bezier(0.22, 1, 0.36, 1);
}

.cookie-modal-slide-enter-from,
.cookie-modal-slide-leave-to {
  opacity: 0;
  transform: translate(-50%, 18px);
}

@media (max-width: 900px) {
  .cookie-consent {
    inset: auto 16px 16px;
  }

  .cookie-consent__banner {
    grid-template-columns: 1fr;
  }

  .cookie-consent__actions,
  .cookie-consent__modal-actions {
    justify-content: flex-start;
  }
}

@media (max-width: 640px) {
  .cookie-consent {
    inset: auto 12px 12px;
  }

  .cookie-consent__banner {
    padding: 18px;
    border-radius: 22px;
  }

  .cookie-consent__button {
    width: 100%;
    justify-content: center;
  }

  .cookie-consent__modal {
    width: min(100% - 20px, 780px);
    bottom: 10px;
    padding: 18px;
    border-radius: 22px;
  }

  .cookie-consent__category {
    grid-template-columns: 1fr;
  }

  .cookie-consent__switch {
    justify-self: flex-start;
  }
}
</style>
