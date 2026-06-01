<script setup>
import { computed, ref } from 'vue'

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

async function logout() {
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
</script>

<template>
  <header class="topbar">
    <div class="topbar__inner">
      <a :href="homePage ? '#home' : homeUrl" class="brand" @click="menuOpen = false">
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
        <template v-if="auth?.isAuthenticated">
          <a :href="routes.dashboard" class="menu__link topbar__link d-none d-lg-inline-flex">
            <span>Admin</span>
          </a>
          <button class="topbar__logout d-none d-lg-inline-flex" type="button" @click="logout">
            Logout
          </button>
        </template>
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
      <a
        v-if="auth?.isAuthenticated"
        :href="routes.dashboard"
        class="mobile-menu__link"
        @click="menuOpen = false"
      >
        Admin
      </a>
      <button
        v-if="auth?.isAuthenticated"
        type="button"
        class="mobile-menu__link mobile-menu__button"
        @click="logout"
      >
        Logout
      </button>
    </div>
  </header>
</template>

<style scoped>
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
  text-align: left;
}

.topbar__logout {
  min-height: 44px;
  padding: 12px 10px;
}

.mobile-menu__button {
  padding: 12px 10px;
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

@media (max-width: 959px) {
  .topbar__inner {
    grid-template-columns: auto 1fr;
    min-height: 92px;
  }

  .brand__text span {
    display: none;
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
    font-size: 0.92rem;
  }

  .mobile-toggle {
    width: 100%;
  }
}
</style>
