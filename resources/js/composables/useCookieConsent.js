import { computed, reactive } from 'vue'

const STORAGE_KEY = 'finsmart_cookie_consent'
const COOKIE_NAME = 'finsmart_cookie_consent'
const CONSENT_VERSION = '2026-06-02'
const CONSENT_EVENT = 'finsmart:cookie-consent-changed'

const defaultPreferences = Object.freeze({
  necessary: true,
  analytics: false,
  marketing: false,
})

const state = reactive({
  hydrated: false,
  resolved: false,
  preferences: { ...defaultPreferences },
  savedAt: null,
  source: null,
})

function safeJsonParse(value) {
  try {
    return JSON.parse(value)
  } catch {
    return null
  }
}

function normalizePreferences(raw = {}) {
  return {
    necessary: true,
    analytics: Boolean(raw.analytics),
    marketing: Boolean(raw.marketing),
  }
}

function buildPayload(preferences, source = 'manual') {
  return {
    version: CONSENT_VERSION,
    source,
    savedAt: new Date().toISOString(),
    preferences: normalizePreferences(preferences),
  }
}

function persistPayload(payload) {
  if (typeof window === 'undefined') return

  window.localStorage.setItem(STORAGE_KEY, JSON.stringify(payload))

  const expires = new Date()
  expires.setFullYear(expires.getFullYear() + 1)

  document.cookie = [
    `${COOKIE_NAME}=${encodeURIComponent(JSON.stringify(payload))}`,
    'Path=/',
    `Expires=${expires.toUTCString()}`,
    'SameSite=Lax',
  ].join('; ')
}

function readStoredPayload() {
  if (typeof window === 'undefined') return null

  const localValue = window.localStorage.getItem(STORAGE_KEY)
  if (localValue) {
    const payload = safeJsonParse(localValue)
    if (payload?.preferences) return payload
  }

  const cookieValue = document.cookie
    .split('; ')
    .find((item) => item.startsWith(`${COOKIE_NAME}=`))
    ?.slice(COOKIE_NAME.length + 1)

  if (!cookieValue) return null

  const payload = safeJsonParse(decodeURIComponent(cookieValue))
  return payload?.preferences ? payload : null
}

function syncRuntime(payload) {
  state.preferences = normalizePreferences(payload.preferences)
  state.savedAt = payload.savedAt ?? null
  state.source = payload.source ?? null
  state.resolved = true
  state.hydrated = true

  if (typeof window !== 'undefined') {
    window.__FINSMART_COOKIE_CONSENT__ = {
      version: CONSENT_VERSION,
      resolved: true,
      preferences: { ...state.preferences },
      savedAt: state.savedAt,
      source: state.source,
    }

    window.dispatchEvent(new CustomEvent(CONSENT_EVENT, {
      detail: { ...window.__FINSMART_COOKIE_CONSENT__ },
    }))
  }
}

function ensureHydrated() {
  if (state.hydrated || typeof window === 'undefined') return

  const storedPayload = readStoredPayload()

  if (storedPayload) {
    syncRuntime(storedPayload)
    return
  }

  state.preferences = { ...defaultPreferences }
  state.savedAt = null
  state.source = null
  state.resolved = false
  state.hydrated = true
}

function saveConsent(preferences, source = 'manual') {
  const payload = buildPayload(preferences, source)
  persistPayload(payload)
  syncRuntime(payload)
}

function acceptAllConsent() {
  saveConsent({
    necessary: true,
    analytics: true,
    marketing: true,
  }, 'accept_all')
}

function rejectOptionalConsent() {
  saveConsent({
    necessary: true,
    analytics: false,
    marketing: false,
  }, 'reject_optional')
}

function hasConsent(category) {
  ensureHydrated()
  return Boolean(state.preferences[category])
}

function runWithConsent(category, callback) {
  ensureHydrated()

  if (hasConsent(category) && typeof callback === 'function') {
    callback()
    return true
  }

  return false
}

function onConsentChange(callback) {
  if (typeof window === 'undefined' || typeof callback !== 'function') {
    return () => {}
  }

  const handler = (event) => callback(event.detail)
  window.addEventListener(CONSENT_EVENT, handler)

  return () => window.removeEventListener(CONSENT_EVENT, handler)
}

export function useCookieConsent() {
  ensureHydrated()

  return {
    consentVersion: CONSENT_VERSION,
    consentState: computed(() => state),
    preferences: computed(() => state.preferences),
    hasResolvedConsent: computed(() => state.resolved),
    shouldShowBanner: computed(() => state.hydrated && !state.resolved),
    ensureHydrated,
    saveConsent,
    acceptAllConsent,
    rejectOptionalConsent,
    hasConsent,
    runWithConsent,
    onConsentChange,
  }
}

