import { Fragment, createApp, h } from 'vue'
import App from './components/App.vue'
import AdminPanel from './components/AdminPanel.vue'
import BlogPostPage from './components/BlogPostPage.vue'
import ContactFormPage from './components/ContactFormPage.vue'
import CookieConsentBanner from './components/CookieConsentBanner.vue'
import CookiePolicyPage from './components/CookiePolicyPage.vue'
import PrivacyPage from './components/PrivacyPage.vue'

import 'vuetify/styles'
import { createVuetify } from 'vuetify'

const vuetify = createVuetify({
    theme: {
        defaultTheme: 'finsmart',
        themes: {
            finsmart: {
                dark: false,
                colors: {
                    primary: '#1f4d43',
                    secondary: '#c59b62',
                    surface: '#fffaf3',
                    background: '#f7f1e8',
                },
            },
        },
    },
})

const root = document.getElementById('app')
const page = window.__APP_PAGE__ ?? root?.dataset.page ?? 'site'
const props = window.__APP_PROPS__ ?? {}
const componentMap = {
    admin: AdminPanel,
    blog: BlogPostPage,
    contact: ContactFormPage,
    cookies: CookiePolicyPage,
    privacy: PrivacyPage,
    site: App,
}
const component = componentMap[page] ?? App
const publicCookiePages = new Set(['site', 'privacy', 'contact', 'blog', 'cookies'])

createApp({
    render: () => h(Fragment, [
        h(component, props),
        publicCookiePages.has(page) ? h(CookieConsentBanner) : null,
    ]),
})
    .use(vuetify)
    .mount(root)
