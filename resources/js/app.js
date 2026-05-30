import { createApp } from 'vue'
import App from './components/App.vue'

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

createApp(App)
    .use(vuetify)
    .mount('#app')
