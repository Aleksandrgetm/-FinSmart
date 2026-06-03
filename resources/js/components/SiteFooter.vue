<script setup>
defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
})
</script>

<template>
  <footer class="footer">
    <p>© 2025 SIA E&amp;I FinSmart</p>
    <p>Visas tiesības aizsargātas</p>
    <p class="footer__links">
      <a :href="routes.privacy ?? '/privatuma-politika'">Privātuma politika</a>
      <span>|</span>
      <a :href="routes.cookies ?? '/cookies'">Sīkdatņu politika</a>
      <span>|</span>
      <a :href="routes.contact ?? '/sazinaties'">Kontakti</a>
    </p>
    <p class="footer__socials">
      <a href="https://www.facebook.com/finsmart.lv" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="footer__social-link">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M13.5 21v-7h2.35l.35-2.73H13.5V9.53c0-.79.22-1.33 1.35-1.33h1.44V5.76c-.25-.03-1.11-.11-2.11-.11-2.09 0-3.52 1.27-3.52 3.62v2h-2.37V14h2.37v7h2.84Z" />
        </svg>
      </a>
      <a href="https://www.linkedin.com/company/e-i-finsmart" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="footer__social-link">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M6.94 8.5a1.72 1.72 0 1 1 0-3.44 1.72 1.72 0 0 1 0 3.44ZM5.5 9.75h2.88V19H5.5V9.75Zm4.69 0h2.76V11h.04c.38-.73 1.33-1.5 2.73-1.5 2.92 0 3.46 1.92 3.46 4.41V19H16.3v-4.51c0-1.08-.02-2.47-1.5-2.47-1.5 0-1.73 1.18-1.73 2.39V19h-2.88V9.75Z" />
        </svg>
      </a>
      <a href="https://www.instagram.com/eifinsmart" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="footer__social-link">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9a4.5 4.5 0 0 1-4.5 4.5h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3Zm0 1.8A2.7 2.7 0 0 0 4.8 7.5v9a2.7 2.7 0 0 0 2.7 2.7h9a2.7 2.7 0 0 0 2.7-2.7v-9a2.7 2.7 0 0 0-2.7-2.7h-9Zm9.45 1.35a1.05 1.05 0 1 1 0 2.1 1.05 1.05 0 0 1 0-2.1ZM12 7.35A4.65 4.65 0 1 1 7.35 12 4.66 4.66 0 0 1 12 7.35Zm0 1.8A2.85 2.85 0 1 0 14.85 12 2.85 2.85 0 0 0 12 9.15Z" />
        </svg>
      </a>
    </p>
  </footer>
</template>

<style scoped>
.footer {
  padding: 26px 24px 42px;
  text-align: center;
  color: rgba(247, 247, 243, 0.66);
  font-size: 0.86rem;
  line-height: 1.8;
}

.footer p {
  margin: 0;
  overflow-wrap: anywhere;
}

.footer a {
  color: rgba(247, 247, 243, 0.82);
  text-decoration: none;
  transition: color 180ms ease;
}

.footer__links {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 8px;
}

.footer__socials {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 18px;
  margin-top: 14px !important;
}

.footer__social-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  color: rgba(247, 247, 243, 0.9);
}

.footer__social-link svg {
  width: 28px;
  height: 28px;
  fill: currentColor;
}

.footer a:hover,
.footer a:focus-visible {
  color: #d4af37;
}

@media (max-width: 479px) {
  .footer {
    padding: 22px 16px 34px;
    font-size: 0.82rem;
    line-height: 1.75;
  }

  .footer__links {
    gap: 6px;
  }

  .footer__socials {
    gap: 12px;
  }
}
</style>
