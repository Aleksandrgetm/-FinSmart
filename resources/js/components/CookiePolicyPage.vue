<script setup>
import SiteFooter from './SiteFooter.vue'
import SiteHeader from './SiteHeader.vue'

const props = defineProps({
  auth: {
    type: Object,
    default: () => ({ isAuthenticated: false, user: null }),
  },
  routes: {
    type: Object,
    default: () => ({}),
  },
})
</script>

<template>
  <v-app>
    <div class="cookie-policy-shell">
      <SiteHeader :auth="props.auth" :routes="props.routes" />

      <main class="cookie-policy-page">
        <section class="cookie-policy-hero">
          <div class="cookie-policy-hero__eyebrow">SIA E&amp;I FinSmart</div>
          <h1>Sīkdatņu politika</h1>
          <p>
            Šajā lapā skaidrojam, kādas sīkdatnes izmantojam, kāpēc tās ir vajadzīgas un kā Jūs varat pārvaldīt savu piekrišanu.
          </p>
        </section>

        <section class="cookie-policy-layout">
          <article class="cookie-policy-document">
            <section id="kas-ir-sikdatnes" class="cookie-policy-section">
              <h2>1. Kas ir sīkdatnes?</h2>
              <p>
                Sīkdatnes ir nelieli datu faili, kas tiek saglabāti Jūsu ierīcē, kad apmeklējat mājaslapu. Tās palīdz atcerēties
                izvēles, uzlabot vietnes darbību un nodrošināt ērtāku lietošanas pieredzi.
              </p>
            </section>

            <section id="kadas-sikdatnes" class="cookie-policy-section">
              <h2>2. Kādas sīkdatnes izmantojam?</h2>
              <p>Mēs izmantojam trīs sīkdatņu kategorijas:</p>
              <ul>
                <li><strong>Nepieciešamās sīkdatnes</strong> – nodrošina vietnes pamatfunkcionalitāti un piekrišanas saglabāšanu.</li>
                <li><strong>Analītikas sīkdatnes</strong> – palīdz saprast, kā apmeklētāji izmanto vietni, un ļauj uzlabot saturu.</li>
                <li><strong>Mārketinga sīkdatnes</strong> – paredzētas turpmākām reklāmas un atkārtotā mārketinga integrācijām pēc piekrišanas.</li>
              </ul>
            </section>

            <section id="kapec-nepieciesamas" class="cookie-policy-section">
              <h2>3. Kāpēc tās ir vajadzīgas?</h2>
              <p>Sīkdatnes tiek izmantotas, lai:</p>
              <ul>
                <li>nodrošinātu stabilu vietnes darbību;</li>
                <li>atcerētos Jūsu izvēli par piekrišanu sīkdatnēm;</li>
                <li>analizētu vietnes apmeklējumu un uzlabotu lietošanas pieredzi;</li>
                <li>sagatavotu infrastruktūru nākotnes analītikas un mārketinga risinājumiem.</li>
              </ul>
            </section>

            <section id="ka-mainit-piekrisanu" class="cookie-policy-section">
              <h2>4. Kā mainīt piekrišanu?</h2>
              <p>
                Pirmajā apmeklējuma reizē tiek parādīts sīkdatņu paziņojums, kurā varat pieņemt visas sīkdatnes, noraidīt izvēles
                sīkdatnes vai atvērt detalizētus iestatījumus.
              </p>
              <p>
                Ja nākotnē vēlaties mainīt izvēli, to var izdarīt, atkārtoti atverot sīkdatņu pārvaldības logiku pēc jauna piekrišanas
                stāvokļa atiestatīšanas vai notīrot pārlūka vietējos datus.
              </p>
            </section>

            <section id="saglabasana" class="cookie-policy-section">
              <h2>5. Kā tiek glabāta piekrišana?</h2>
              <p>
                Jūsu izvēle tiek glabāta vietējā pārlūka glabātuvē un tehniskā sīkdatnē, lai vietne atkārtotos apmeklējumos zinātu, vai
                esat piekritis analītikas vai mārketinga sīkdatnēm.
              </p>
            </section>
          </article>

          <aside class="cookie-policy-nav">
            <div class="cookie-policy-nav__card">
              <div class="cookie-policy-nav__title">Saturs</div>
              <nav aria-label="Sīkdatņu politikas saturs">
                <a href="#kas-ir-sikdatnes" class="cookie-policy-nav__link">1. Kas ir sīkdatnes?</a>
                <a href="#kadas-sikdatnes" class="cookie-policy-nav__link">2. Kādas sīkdatnes izmantojam?</a>
                <a href="#kapec-nepieciesamas" class="cookie-policy-nav__link">3. Kāpēc tās ir vajadzīgas?</a>
                <a href="#ka-mainit-piekrisanu" class="cookie-policy-nav__link">4. Kā mainīt piekrišanu?</a>
                <a href="#saglabasana" class="cookie-policy-nav__link">5. Kā tiek glabāta piekrišana?</a>
              </nav>
            </div>
          </aside>
        </section>
      </main>

      <SiteFooter :routes="props.routes" />
    </div>
  </v-app>
</template>

<style scoped>
.cookie-policy-shell {
  min-height: 100vh;
  overflow-x: clip;
  background: #103225;
  color: #f7f7f3;
  font-family: "Source Serif 4", serif;
}

.cookie-policy-page {
  width: min(1400px, calc(100% - 48px));
  margin: 0 auto;
  padding: 56px 0 72px;
}

.cookie-policy-hero {
  margin-bottom: 32px;
  padding: 64px;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0b352a;
}

.cookie-policy-hero__eyebrow {
  display: inline-flex;
  margin-bottom: 18px;
  color: #d4af37;
  font-size: 0.8rem;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.cookie-policy-hero h1 {
  margin: 0;
  font-size: clamp(2.3rem, 4vw, 4rem);
  line-height: 1.08;
  letter-spacing: 0.015em;
  font-weight: 600;
}

.cookie-policy-hero p {
  max-width: 60ch;
  margin: 18px 0 0;
  color: rgba(247, 247, 243, 0.82);
  font-size: 1.05rem;
  line-height: 1.8;
}

.cookie-policy-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 280px;
  align-items: start;
  gap: 48px;
}

.cookie-policy-nav {
  position: sticky;
  top: 120px;
  width: 280px;
}

.cookie-policy-nav__card {
  padding: 16px 18px;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0b352a;
}

.cookie-policy-nav__title {
  margin-bottom: 12px;
  color: rgba(255, 255, 255, 0.86);
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.cookie-policy-nav nav {
  display: grid;
  gap: 8px;
}

.cookie-policy-nav__link {
  color: rgba(255, 255, 255, 0.74);
  text-decoration: none;
  font-size: 0.88rem;
  line-height: 1.35;
  overflow-wrap: anywhere;
  transition: color 180ms ease;
}

.cookie-policy-nav__link:hover,
.cookie-policy-nav__link:focus-visible {
  color: #ffffff;
}

.cookie-policy-document {
  width: 100%;
  padding: 56px 64px;
  border-radius: 24px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0f4a38;
}

.cookie-policy-section + .cookie-policy-section {
  margin-top: 72px;
}

.cookie-policy-section h2 {
  margin: 0 0 24px;
  color: rgba(255, 255, 255, 0.96);
  font-size: 32px;
  line-height: 1.3;
  font-weight: 600;
}

.cookie-policy-section p,
.cookie-policy-section li {
  color: rgba(255, 255, 255, 0.9);
  font-size: 18px;
  line-height: 1.9;
  overflow-wrap: anywhere;
}

.cookie-policy-section p {
  margin: 0;
}

.cookie-policy-section p + p,
.cookie-policy-section ul + p,
.cookie-policy-section p + ul {
  margin-top: 18px;
}

.cookie-policy-section ul {
  margin: 18px 0 0;
  padding-left: 24px;
}

.cookie-policy-section li + li {
  margin-top: 8px;
}

@media (max-width: 1180px) {
  .cookie-policy-layout {
    grid-template-columns: minmax(0, 1fr);
    gap: 24px;
  }

  .cookie-policy-nav {
    position: static;
    order: -1;
    width: 100%;
  }
}

@media (max-width: 900px) {
  .cookie-policy-page {
    width: min(100% - 36px, 1400px);
  }

  .cookie-policy-hero {
    padding: 32px;
  }

  .cookie-policy-document {
    padding: 40px 32px;
  }

  .cookie-policy-section + .cookie-policy-section {
    margin-top: 56px;
  }
}

@media (max-width: 767px) {
  .cookie-policy-page {
    width: min(100% - 48px, 1400px);
    padding: 24px 0 40px;
  }

  .cookie-policy-hero,
  .cookie-policy-document,
  .cookie-policy-nav__card {
    padding: 24px;
  }

  .cookie-policy-hero,
  .cookie-policy-document {
    border-radius: 24px;
  }

  .cookie-policy-section h2 {
    margin-bottom: 18px;
    font-size: 28px;
  }

  .cookie-policy-section p,
  .cookie-policy-section li {
    font-size: 16px;
    line-height: 1.85;
  }
}

@media (max-width: 479px) {
  .cookie-policy-page {
    width: min(100% - 24px, 1400px);
    padding: 18px 0 32px;
  }

  .cookie-policy-hero,
  .cookie-policy-document,
  .cookie-policy-nav__card {
    padding: 18px;
  }

  .cookie-policy-hero h1 {
    font-size: clamp(1.95rem, 9vw, 2.5rem);
  }

  .cookie-policy-hero p,
  .cookie-policy-section p,
  .cookie-policy-section li {
    font-size: 15px;
    line-height: 1.75;
  }

  .cookie-policy-section h2 {
    font-size: 24px;
    line-height: 1.25;
  }

  .cookie-policy-section ul {
    padding-left: 20px;
  }
}
</style>
