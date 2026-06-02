<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'

const props = defineProps({
  auth: {
    type: Object,
    default: () => ({ isAuthenticated: false, user: null }),
  },
  routes: {
    type: Object,
    default: () => ({}),
  },
  homePage: {
    type: Boolean,
    default: false,
  },
})

const logoUrl = '/images/Logo.png'
const menuOpen = ref(false)
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
const homeUrl = computed(() => props.routes.home ?? '/')

const menu = computed(() => {
  const prefix = props.homePage ? '' : homeUrl.value

  return [
    { label: 'Sākums', href: `${prefix}#home` },
    { label: 'Par mums', href: `${prefix}#about` },
    { label: 'Pakalpojumi', href: `${prefix}#services` },
    { label: 'Cenas', href: `${prefix}#pricing` },
    { label: 'Aktualitātes', href: `${prefix}#news` },
    { label: 'Kontakti', href: `${prefix}#contacts` },
  ]
})

function closeMenu() {
  menuOpen.value = false
}

function toggleMenu() {
  menuOpen.value = !menuOpen.value
}

function syncMobileState() {
  if (window.innerWidth >= 1024) {
    closeMenu()
  }
}

async function logout() {
  closeMenu()

  if (!props.routes.logout) return

  await fetch(props.routes.logout, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrfToken,
    },
  })

  window.location.href = homeUrl.value
}

watch(menuOpen, (isOpen) => {
  document.body.style.overflow = isOpen ? 'hidden' : ''
})

onMounted(() => {
  syncMobileState()
  window.addEventListener('resize', syncMobileState)
})

onBeforeUnmount(() => {
  document.body.style.overflow = ''
  window.removeEventListener('resize', syncMobileState)
})
</script>

<template>
  <header class="topbar">
    <div class="topbar__inner">
      <a :href="homePage ? '#home' : homeUrl" class="brand" @click="closeMenu">
        <img :src="logoUrl" alt="FinSmart logo" class="brand__logo">
        <div class="brand__text">
          <strong>SIA E&amp;I FinSmart</strong>
          <span>Grāmatvedības pakalpojumi</span>
        </div>
      </a>

      <nav class="menu" aria-label="Galvenā navigācija">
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
        <template v-if="auth?.isAuthenticated">
          <a :href="routes.dashboard" class="menu__link topbar__link desktop-only">
            <span>Admin</span>
          </a>
          <button class="topbar__logout desktop-only" type="button" @click="logout">
            Logout
          </button>
        </template>

        <button
          class="mobile-toggle mobile-only"
          type="button"
          :aria-expanded="menuOpen ? 'true' : 'false'"
          aria-controls="mobile-navigation"
          aria-label="Atvērt izvēlni"
          @click="toggleMenu"
        >
          <span class="mobile-toggle__label">Izvēlne</span>
          <span class="mobile-toggle__icon" :class="{ 'mobile-toggle__icon--open': menuOpen }" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
      </div>
    </div>

    <Transition name="mobile-overlay">
      <button
        v-if="menuOpen"
        type="button"
        class="mobile-overlay mobile-only"
        aria-label="Aizvērt izvēlni"
        @click="closeMenu"
      />
    </Transition>

    <Transition name="mobile-drawer">
      <aside
        v-if="menuOpen"
        id="mobile-navigation"
        class="mobile-menu mobile-only"
        aria-label="Mobilā navigācija"
      >
        <div class="mobile-menu__header">
          <div class="mobile-menu__brand">
            <strong>SIA E&amp;I FinSmart</strong>
            <span>Grāmatvedības pakalpojumi</span>
          </div>

          <button
            type="button"
            class="mobile-menu__close"
            aria-label="Aizvērt izvēlni"
            @click="closeMenu"
          >
            <span></span>
            <span></span>
          </button>
        </div>

        <nav class="mobile-menu__nav">
          <a
            v-for="item in menu"
            :key="`${item.href}-mobile`"
            :href="item.href"
            class="mobile-menu__link"
            @click="closeMenu"
          >
            {{ item.label }}
          </a>
        </nav>

        <div v-if="auth?.isAuthenticated" class="mobile-menu__footer">
          <a
            :href="routes.dashboard"
            class="mobile-menu__link mobile-menu__link--secondary"
            @click="closeMenu"
          >
            Admin
          </a>
          <button
            type="button"
            class="mobile-menu__link mobile-menu__button"
            @click="logout"
          >
            Logout
          </button>
        </div>
      </aside>
    </Transition>
  </header>
</template>

<style scoped>
.topbar {
  position: sticky;
  top: 0;
  z-index: 60;
  overflow: visible;
  backdrop-filter: blur(20px);
  background: rgba(8, 40, 31, 0.82);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
}

.topbar__inner {
  max-width: 1380px;
  margin: 0 auto;
  width: 100%;
  min-height: 104px;
  padding: 18px 24px;
  position: relative;
  display: grid;
  grid-template-columns: auto minmax(0, 1fr) auto;
  align-items: center;
  gap: 24px;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  min-width: 0;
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
  min-width: 0;
}

.brand__text strong {
  font-size: 1rem;
  font-weight: 600;
  line-height: 1.2;
  letter-spacing: 0.01em;
  overflow-wrap: anywhere;
}

.brand__text span {
  color: rgba(247, 247, 243, 0.7);
  font-size: 0.8rem;
}

.menu {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  min-width: 0;
  flex-wrap: nowrap;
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
  transition:
    color 180ms ease,
    background-color 180ms ease,
    transform 180ms ease,
    opacity 180ms ease;
}

.menu__link {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 44px;
  padding: 12px 10px;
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

.menu__link:hover,
.menu__link:focus-visible {
  color: #ffffff;
}

.menu__link:hover::after,
.menu__link:focus-visible::after {
  transform: translateX(-50%) scaleX(1);
}

.topbar__actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  min-height: 72px;
  min-width: 0;
  gap: 10px;
}

.topbar__link {
  padding-inline: 10px;
}

.topbar__logout,
.mobile-menu__button {
  border: 0;
  background: transparent;
  color: rgba(247, 247, 243, 0.82);
  font: inherit;
  font-size: 0.94rem;
  font-weight: 500;
  letter-spacing: 0.01em;
  cursor: pointer;
}

.topbar__logout {
  min-height: 44px;
  padding: 12px 10px;
}

.desktop-only {
  display: inline-flex;
}

.mobile-only,
.mobile-toggle,
.mobile-overlay,
.mobile-menu {
  display: none;
}

.mobile-toggle {
  align-items: center;
  justify-content: center;
  gap: 12px;
  min-width: 44px;
  min-height: 44px;
  padding: 0 16px;
  border-radius: 999px;
  border: 1px solid rgba(255, 255, 255, 0.14);
  background: linear-gradient(180deg, rgba(53, 132, 107, 0.28) 0%, rgba(18, 59, 46, 0.54) 100%);
  color: #f7f7f3;
  font: inherit;
  font-size: 0.94rem;
  font-weight: 600;
  box-shadow: 0 10px 26px rgba(0, 0, 0, 0.18);
}

.mobile-toggle__label {
  line-height: 1;
}

.mobile-toggle__icon {
  position: relative;
  width: 20px;
  height: 16px;
  display: inline-flex;
  flex-direction: column;
  justify-content: space-between;
}

.mobile-toggle__icon span {
  display: block;
  width: 100%;
  height: 2px;
  border-radius: 999px;
  background: currentColor;
  transition:
    transform 220ms ease,
    opacity 220ms ease;
}

.mobile-toggle__icon--open span:nth-child(1) {
  transform: translateY(7px) rotate(45deg);
}

.mobile-toggle__icon--open span:nth-child(2) {
  opacity: 0;
}

.mobile-toggle__icon--open span:nth-child(3) {
  transform: translateY(-7px) rotate(-45deg);
}

.mobile-overlay {
  position: fixed;
  inset: 0;
  z-index: 78;
  border: 0;
  padding: 0;
  background:
    linear-gradient(180deg, rgba(3, 12, 10, 0.82), rgba(3, 12, 10, 0.72)),
    radial-gradient(circle at top center, rgba(18, 73, 56, 0.26), transparent 42%);
  backdrop-filter: blur(16px) saturate(0.82);
}

.mobile-menu {
  position: fixed;
  top: 0;
  right: 0;
  left: 0;
  bottom: auto;
  z-index: 79;
  width: 100%;
  min-height: 0;
  max-height: min(calc(100vh - 16px), 620px);
  padding: 16px 16px 18px;
  background:
    radial-gradient(circle at top right, rgba(61, 155, 123, 0.18), transparent 30%),
    linear-gradient(180deg, #0f3a2d 0%, #08241c 100%);
  border: 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 0 0 24px 24px;
  box-shadow: 0 22px 56px rgba(0, 0, 0, 0.28);
  display: flex;
  flex-direction: column;
  gap: 14px;
  overflow-y: auto;
  isolation: isolate;
}

.mobile-menu::before {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  background:
    linear-gradient(180deg, rgba(255, 255, 255, 0.025), transparent 14%),
    radial-gradient(circle at top right, rgba(212, 175, 55, 0.05), transparent 24%);
}

.mobile-menu::after {
  content: "";
  position: absolute;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  background: linear-gradient(180deg, rgba(6, 20, 16, 0.12), rgba(6, 20, 16, 0.22));
}

.mobile-menu__header {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
}

.mobile-menu__brand {
  display: flex;
  flex-direction: column;
  gap: 4px;
  color: #f7f7f3;
}

.mobile-menu__brand strong {
  font-size: 0.94rem;
  line-height: 1.2;
}

.mobile-menu__brand span {
  color: rgba(247, 247, 243, 0.72);
  font-size: 0.78rem;
}

.mobile-menu__close {
  position: relative;
  flex-shrink: 0;
  width: 40px;
  height: 40px;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: rgba(255, 255, 255, 0.05);
  cursor: pointer;
}

.mobile-menu__close span {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 18px;
  height: 2px;
  border-radius: 999px;
  background: #f7f7f3;
}

.mobile-menu__close span:first-child {
  transform: translate(-50%, -50%) rotate(45deg);
}

.mobile-menu__close span:last-child {
  transform: translate(-50%, -50%) rotate(-45deg);
}

.mobile-menu__nav,
.mobile-menu__footer {
  position: relative;
  z-index: 1;
  display: grid;
  gap: 8px;
}

.mobile-menu__link {
  display: flex;
  align-items: center;
  min-height: 44px;
  padding: 11px 14px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.05);
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04);
}

.mobile-menu__link:hover,
.mobile-menu__link:focus-visible,
.mobile-menu__button:hover,
.mobile-menu__button:focus-visible {
  color: #ffffff;
  background: rgba(255, 255, 255, 0.08);
  transform: translateX(2px);
}

.mobile-menu__link--secondary,
.mobile-menu__button {
  justify-content: center;
}

.mobile-menu__button {
  min-height: 44px;
  padding: 11px 14px;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.04);
}

.mobile-overlay-enter-active,
.mobile-overlay-leave-active {
  transition:
    opacity 280ms cubic-bezier(0.22, 1, 0.36, 1),
    backdrop-filter 280ms ease;
}

.mobile-overlay-enter-from,
.mobile-overlay-leave-to {
  opacity: 0;
}

.mobile-drawer-enter-active,
.mobile-drawer-leave-active {
  transition:
    opacity 320ms cubic-bezier(0.22, 1, 0.36, 1),
    transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
}

.mobile-drawer-enter-from,
.mobile-drawer-leave-to {
  opacity: 0;
  transform: translateX(42px) scale(0.985);
}

@media (min-width: 1024px) {
  .menu {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    justify-self: auto;
  }

  .mobile-only {
    display: none !important;
  }

  .mobile-toggle {
    display: none !important;
  }
}

@media (max-width: 1023px) {
  .topbar__inner {
    grid-template-columns: minmax(0, 1fr) auto;
    min-height: 92px;
  }

  .menu,
  .desktop-only {
    display: none !important;
  }

  .mobile-only,
  .mobile-toggle {
    display: inline-flex;
  }

  .brand__text span {
    display: none;
  }
}

@media (max-width: 767px) {
  .topbar__inner {
    padding-left: 18px;
    padding-right: 18px;
  }

  .brand__logo {
    width: 62px;
    height: 62px;
  }

  .brand__text strong {
    font-size: 0.92rem;
  }

  .mobile-menu {
    width: 100%;
    max-width: none;
    max-height: min(calc(100vh - 10px), 580px);
  }
}

@media (max-width: 479px) {
  .topbar__inner {
    gap: 14px;
    padding-top: 14px;
    padding-bottom: 14px;
  }

  .brand {
    gap: 10px;
    min-height: 60px;
  }

  .brand__text {
    display: none;
  }

  .brand__logo {
    width: 54px;
    height: 54px;
  }

  .mobile-toggle {
    min-width: 44px;
    padding-inline: 14px;
  }

  .mobile-toggle__label {
    display: none;
  }

  .mobile-menu {
    width: 100%;
    padding-inline: 16px;
    padding-top: 18px;
  }
}
</style>
