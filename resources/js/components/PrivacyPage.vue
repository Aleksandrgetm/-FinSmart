<script setup>
import { ref } from 'vue'

const logoUrl = '/images/Logo.png'
const menuOpen = ref(false)

const props = defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
})

const homeUrl = props.routes.home ?? '/'

const menu = [
  { label: 'Sākums', href: `${homeUrl}#home` },
  { label: 'Par mums', href: `${homeUrl}#about` },
  { label: 'Pakalpojumi', href: `${homeUrl}#services` },
  { label: 'Cenas', href: `${homeUrl}#pricing` },
  { label: 'Aktualitātes', href: `${homeUrl}#news` },
  { label: 'Kontakti', href: `${homeUrl}#contacts` },
]
</script>

<template>
  <v-app>
    <div class="privacy-shell">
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

      <main class="privacy-page">
        <section class="privacy-hero">
          <div class="privacy-hero__eyebrow">SIA E&amp;I FinSmart</div>
          <h1>PRIV&#256;TUMA POLITIKA</h1>
        </section>

        <section class="privacy-layout">
          <article class="privacy-document">
            <section id="visparigie-noteikumi" class="privacy-section">
              <h2>1. Visp&#257;r&#299;gie noteikumi</h2>
              <p>
                &#352;&#299; priv&#257;tuma politika nosaka k&#257;rt&#299;bu, k&#257;d&#257; SIA E&amp;I FinSmart,
                re&#291;istr&#257;cijas Nr. 40203668380, adrese: Robe&#382;u iela 5-21, Ulbroka, Stopi&#326;u pag.,
                Ropa&#382;u nov., LV-2130 (turpm&#257;k &ndash; Datu p&#257;rzinis) apstr&#257;d&#257; fizisko personu personas datus.
              </p>
              <p>Datu p&#257;rzinis nodro&#353;ina personas datu apstr&#257;di saska&#326;&#257; ar:</p>
              <ul>
                <li>Eiropas Parlamenta un Padomes regulas (ES) 2016/679 (GDPR),</li>
                <li>Fizisko personu datu apstr&#257;des likumu,</li>
                <li>citiem Latvijas Republikas normat&#299;vajiem aktiem.</li>
              </ul>
              <p>&#352;&#299; politika attiecas uz personas datiem, kas tiek ieg&#363;ti:</p>
              <ul>
                <li>m&#257;jaslap&#257;,</li>
                <li>sazi&#326;&#257; pa e-pastu un t&#257;lruni,</li>
                <li>soci&#257;lajos t&#299;klos,</li>
                <li>l&#299;gumattiec&#299;bu ietvaros.</li>
              </ul>
            </section>

            <section id="personas-datu-apstrade" class="privacy-section">
              <h2>2. Personas datu apstr&#257;de</h2>
              <p>Datu p&#257;rzinis var apstr&#257;d&#257;t &#353;&#257;dus personas datus:</p>
              <ul>
                <li>v&#257;rds, uzv&#257;rds,</li>
                <li>personas kods,</li>
                <li>kontaktinform&#257;cija (t&#257;lrunis, e-pasts, adrese),</li>
                <li>bankas konta dati,</li>
                <li>darba samaksas un nodok&#316;u inform&#257;cija,</li>
                <li>l&#299;gumu dati,</li>
                <li>sazi&#326;as saturs.</li>
              </ul>
              <p>Sensit&#299;vie personas dati tiek apstr&#257;d&#257;ti tikai normat&#299;vo aktu ietvaros.</p>
              <p>Personas dati tiek apstr&#257;d&#257;ti, lai:</p>
              <ul>
                <li>nodro&#353;in&#257;tu gr&#257;matved&#299;bas pakalpojumus,</li>
                <li>sagatavotu nodok&#316;u p&#257;rskatus un atskaites,</li>
                <li>veiktu darba algas uzskaiti,</li>
                <li>nodro&#353;in&#257;tu sazi&#326;u ar klientu,</li>
                <li>izpild&#299;tu normat&#299;vo aktu pras&#299;bas,</li>
                <li>aizst&#257;v&#275;tu likumisk&#257;s intereses.</li>
              </ul>
              <p>Personas datu apstr&#257;de tiek veikta, pamatojoties uz:</p>
              <ul>
                <li>l&#299;guma izpildi,</li>
                <li>juridiska pien&#257;kuma izpildi,</li>
                <li>piekri&#353;anu (ja t&#257; tiek pras&#299;ta),</li>
                <li>le&#291;it&#299;maj&#257;m interes&#275;m.</li>
              </ul>
              <p>Personas dati var tikt nodoti:</p>
              <ul>
                <li>VID,</li>
                <li>VSAA,</li>
                <li>CSP,</li>
                <li>cit&#257;m valsts instit&#363;cij&#257;m,</li>
                <li>IT un gr&#257;matved&#299;bas sist&#275;mu nodro&#353;in&#257;t&#257;jiem.</li>
              </ul>
              <p>Personas dati netiek nodoti tre&#353;aj&#257;m person&#257;m komerci&#257;los nol&#363;kos.</p>
              <p>Personas dati tiek glab&#257;ti l&#299;guma izpildes laik&#257;, tik ilgi, cik nosaka likums, vai tik ilgi, cik past&#257;v pamatota nepiecie&#353;am&#299;ba. P&#275;c termi&#326;a beig&#257;m dati tiek dz&#275;sti vai anonimiz&#275;ti.</p>
              <p>Datu p&#257;rzinis nodro&#353;ina aizsardz&#299;bu pret nesankcion&#275;tu piek&#316;uvi, izpau&#353;anu vai pazaud&#275;&#353;anu.</p>
            </section>

            <section id="sikdatnes" class="privacy-section">
              <h2>3. S&#299;kdatnes</h2>
              <p>
                M&#257;jaslap&#257; var tikt izmantotas s&#299;kdatnes. Lietot&#257;js var t&#257;s atsp&#275;jot
                p&#257;rl&#363;kprogrammas iestat&#299;jumos.
              </p>
              <p>
                Sazi&#326;a soci&#257;lajos t&#299;klos notiek saska&#326;&#257; ar attiec&#299;go platformu priv&#257;tuma
                noteikumiem, un dati taj&#257;s tiek apstr&#257;d&#257;ti saska&#326;&#257; ar &#353;o pakalpojumu
                sniedz&#275;ju noteikto k&#257;rt&#299;bu.
              </p>
            </section>

            <section id="personas-tiesibas" class="privacy-section">
              <h2>4. Personas ties&#299;bas</h2>
              <p>Datu subjektam ir ties&#299;bas:</p>
              <ul>
                <li>sa&#326;emt inform&#257;ciju,</li>
                <li>piepras&#299;t labo&#353;anu,</li>
                <li>piepras&#299;t dz&#275;&#353;anu,</li>
                <li>ierobe&#382;ot apstr&#257;di,</li>
                <li>iebilst pret apstr&#257;di,</li>
                <li>sa&#326;emt savu datu kopiju,</li>
                <li>iesniegt s&#363;dz&#299;bu Datu valsts inspekcij&#257;.</li>
              </ul>
              <p>Aktu&#257;l&#257; priv&#257;tuma politikas versija vienm&#275;r ir pieejama uz&#326;&#275;muma m&#257;jaslap&#257;.</p>
            </section>

            <section id="kontakti" class="privacy-section">
              <h2>5. Kontakti</h2>
              <p>SIA E&amp;I FinSmart</p>
              <p>E-pasts: <a href="mailto:info@finsmart.lv">info@finsmart.lv</a></p>
              <p>T&#257;lru&#326;i: <a href="tel:26358426">26358426</a>, <a href="tel:29423614">29423614</a></p>
            </section>
          </article>

          <aside class="privacy-nav">
            <div class="privacy-nav__card">
              <div class="privacy-nav__title">Saturs</div>
              <nav aria-label="Priv&#257;tuma politikas saturs">
                <a href="#visparigie-noteikumi" class="privacy-nav__link">1. Visp&#257;r&#299;gie noteikumi</a>
                <a href="#personas-datu-apstrade" class="privacy-nav__link">2. Personas datu apstr&#257;de</a>
                <a href="#sikdatnes" class="privacy-nav__link">3. S&#299;kdatnes</a>
                <a href="#personas-tiesibas" class="privacy-nav__link">4. Personas ties&#299;bas</a>
                <a href="#kontakti" class="privacy-nav__link">5. Kontakti</a>
              </nav>
            </div>
          </aside>
        </section>
      </main>
    </div>
  </v-app>
</template>

<style scoped>
.privacy-shell {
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

.privacy-page {
  width: min(1400px, calc(100% - 48px));
  margin: 0 auto;
  padding: 56px 0 72px;
}

.privacy-hero {
  margin-bottom: 32px;
  padding: 64px;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0b352a;
}

.privacy-hero__eyebrow {
  display: inline-flex;
  margin-bottom: 18px;
  color: #d4af37;
  font-size: 0.8rem;
  font-weight: 600;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.privacy-hero h1 {
  margin: 0;
  font-size: clamp(2.3rem, 4vw, 4rem);
  line-height: 1.08;
  letter-spacing: 0.015em;
  font-weight: 600;
}

.privacy-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 280px;
  align-items: start;
  gap: 48px;
}

.privacy-nav {
  position: sticky;
  top: 120px;
  width: 280px;
  align-self: start;
}

.privacy-nav__card {
  padding: 16px 18px;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0b352a;
}

.privacy-nav__title {
  margin-bottom: 12px;
  color: rgba(255, 255, 255, 0.86);
  font-size: 0.82rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.privacy-nav nav {
  display: grid;
  gap: 8px;
}

.privacy-nav__link {
  color: rgba(255, 255, 255, 0.74);
  text-decoration: none;
  font-size: 0.88rem;
  line-height: 1.35;
  transition: color 180ms ease;
}

.privacy-nav__link:hover,
.privacy-nav__link:focus-visible {
  color: #ffffff;
}

.privacy-document {
  width: 100%;
  padding: 56px 64px;
  border-radius: 24px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: #0f4a38;
}

.privacy-section + .privacy-section {
  margin-top: 72px;
}

.privacy-section h2 {
  margin: 0 0 24px;
  color: rgba(255, 255, 255, 0.96);
  font-size: 32px;
  line-height: 1.3;
  font-weight: 600;
}

.privacy-section p,
.privacy-section li {
  color: rgba(255, 255, 255, 0.9);
  font-size: 18px;
  line-height: 1.9;
}

.privacy-section p {
  margin: 0;
}

.privacy-section p + p,
.privacy-section ul + p,
.privacy-section p + ul {
  margin-top: 18px;
}

.privacy-section ul {
  margin: 18px 0 0;
  padding-left: 24px;
}

.privacy-section li + li {
  margin-top: 8px;
}

.privacy-section a {
  color: #d4af37;
  text-decoration: none;
  border-bottom: 1px solid transparent;
  transition: color 180ms ease, border-color 180ms ease;
}

.privacy-section a:hover,
.privacy-section a:focus-visible {
  color: #ffffff;
  border-color: currentColor;
}

@media (max-width: 1180px) {
  .privacy-layout {
    grid-template-columns: minmax(0, 1fr);
    gap: 24px;
  }

  .privacy-nav {
    position: static;
    order: -1;
    width: 100%;
  }

  .privacy-document {
    max-width: none;
  }
}

@media (max-width: 900px) {
  .privacy-page {
    width: min(100% - 36px, 1400px);
  }

  .privacy-hero {
    padding: 32px;
  }

  .privacy-document {
    padding: 40px 32px;
  }

  .privacy-section + .privacy-section {
    margin-top: 56px;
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

  .privacy-page {
    width: min(100% - 48px, 1400px);
    padding: 24px 0 40px;
  }

  .privacy-hero,
  .privacy-document,
  .privacy-nav__card {
    padding: 24px;
  }

  .privacy-hero {
    border-radius: 24px;
  }

  .privacy-document {
    border-radius: 24px;
  }

  .privacy-layout {
    grid-template-columns: 1fr;
    gap: 20px;
  }

  .privacy-nav {
    order: -1;
    width: 100%;
  }

  .privacy-nav__link {
    font-size: 0.9rem;
  }

  .privacy-section h2 {
    margin-bottom: 18px;
    font-size: 28px;
  }

  .privacy-section p,
  .privacy-section li {
    font-size: 16px;
    line-height: 1.85;
  }

  .privacy-section + .privacy-section {
    margin-top: 44px;
  }
}
</style>
