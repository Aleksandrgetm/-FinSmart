<script setup>
import { ref } from 'vue'

const logoUrl = '/images/Logo.png'
const heroImage = '/images/aktualitates-main.jpg'
const aboutImage = '/images/1-person.jpg'
const expertOneImage = '/images/1-person.jpg'
const expertTwoImage = '/images/2-person.jpg'

const menuOpen = ref(false)

const menu = [
  { label: 'Sākums', href: '#home' },
  { label: 'Par mums', href: '#about' },
  { label: 'Pakalpojumi', href: '#services' },
  { label: 'Cenas', href: '#pricing' },
  { label: 'Aktualitātes', href: '#news' },
  { label: 'Kontakti', href: '#contacts' },
]

const aboutPeople = [
  {
    role: 'Sertificēta grāmatvede',
    name: 'Evija Valaine – Auziņa',
    image: expertOneImage,
    text:
      'Sertificēta grāmatvede ar vairāk nekā desmit gadu pieredzi finanšu uzskaitē un nodokļu jautājumos. Darbā svarīga ir struktūra, precizitāte un vienkārša, cilvēcīga komunikācija.',
  },
  {
    role: 'Grāmatvedības speciāliste',
    name: 'Ingūna Meļņikova',
    image: expertTwoImage,
    text:
      'Praktiska un analītiska grāmatvede ar plašu pieredzi nodokļu administrēšanā, procesu vadībā un darbā ar dažādu profilu uzņēmumiem. Sarežģītas lietas tiek pārvērstas saprotamos un saprotami izskaidrotos soļos.',
  },
]

const services = [
  {
    number: '01',
    title: 'Pilna cikla grāmatvedība',
    image: '/images/pakalpojumi-1.jpg',
    text: 'Dokumentu apstrāde, uzskaite, deklarācijas, finanšu pārskati un ikmēneša atbalsts ikdienas procesos.',
  },
  {
    number: '02',
    title: 'Grāmatvedība pašnodarbinātajiem',
    image: '/images/pakalpojumi-2.png',
    text: 'Ieņēmumu un izdevumu uzskaite, atskaites EDS un profesionālas konsultācijas saprotamā formā.',
  },
  {
    number: '03',
    title: 'Algu aprēķins un personāla uzskaite',
    image: '/images/pakalpojumi-3.jpg',
    text: 'Algu aprēķins, līgumi, atvaļinājumi, slimības lapas un personāla dokumenti bez lieka sarežģījuma.',
  },
  {
    number: '04',
    title: 'Nodokļu atskaites un EDS administrēšana',
    image: '/images/pakalpojumi-4.jpg',
    text: 'Sagatavošana, iesniegšana un saziņa ar VID, ievērojot termiņus un saglabājot skaidru procesu.',
  },
  {
    number: '05',
    title: 'Konsultācijas',
    image: '/images/pakalpojumi-5.png',
    text: 'Palīdzam ar nodokļu, grāmatvedības un uzņēmējdarbības uzsākšanas jautājumiem.',
  },
  {
    number: '06',
    title: 'Gada pārskata sagatavošana',
    image: '/images/pakalpojumi-6.png',
    text: 'Bilance, PZA un pilns atbalsts gada pārskatu sagatavošanā ar uzticamu pārbaudes procesu.',
  },
]

const pricing = [
  {
    title: 'Guloša kompānija',
    price: '30 EUR / mēn.',
    points: ['Bez darbiniekiem', 'Bez darījumiem', 'Pamata uzraudzība un termiņu kontrole'],
  },
  {
    title: 'Mikro vai pašnodarbinātais',
    price: '70–140 EUR / mēn.',
    points: ['1 darbinieks', 'Līdz 25 darījumiem mēnesī', 'EDS atskaites un ikdienas atbalsts'],
    featured: true,
  },
  {
    title: 'Aktīva kompānija',
    price: '140–250 EUR / mēn.',
    points: ['Līdz 5 darbiniekiem', 'Līdz 100 darījumiem mēnesī', 'Regulāra finanšu kārtība'],
  },
  {
    title: 'Bizness',
    price: '250–360 EUR / mēn.',
    points: ['Līdz 10 darbiniekiem', 'Līdz 200 darījumiem mēnesī', 'Plašāka uzskaite un ikmēneša koordinācija'],
  },
  {
    title: 'Individuāli noteikts apjoms',
    price: 'Sākot no 360 EUR / mēn.',
    points: ['Lielāki uzņēmumi', 'Sarežģītāki procesi', 'Pielāgots sadarbības modelis'],
  },
]

const posts = [
  {
    title: 'Virsgrāmatas pārskatīšanas ceļvedis',
    date: '05.12.2025',
    image: '/images/aktualitates-1.jpg',
    text: 'Būtiskākās pārbaudes grāmatvedības kvalitātei un mierīgākam mēneša noslēgumam.',
  },
  {
    title: 'Kā sakārtot dokumentu plūsmu mazā uzņēmumā',
    date: '14.11.2025',
    image: '/images/aktualitates-main.jpg',
    text: 'Daži praktiski principi, kas ievieš kārtību ikdienas grāmatvedībā un atvieglo sadarbību.',
  },
  {
    title: 'Kad ir laiks mainīt grāmatvedības procesu',
    date: '22.10.2025',
    image: '/images/kontakti.jpg',
    text: 'Pazīmes, kas rāda, ka uzņēmums ir izaudzis no improvizācijas un vajadzīga strukturētāka pieeja.',
  },
]
</script>

<template>
  <v-app>
    <div class="site-shell">
      <header class="topbar">
        <div class="topbar__inner">
          <a href="#home" class="brand" @click="menuOpen = false">
            <img :src="logoUrl" alt="FinSmart logo" class="brand__logo">
            <div class="brand__text">
              <strong>SIA E&I FinSmart</strong>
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
              {{ item.label }}
            </a>
          </nav>

          <div class="topbar__actions">
            <a href="#contacts" class="header-cta d-none d-lg-inline-flex">
              UZZINI VAIRĀK
            </a>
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

      <main>
        <section id="home" class="hero">
          <div class="hero__backdrop" :style="{ backgroundImage: `url(${heroImage})` }" />
          <div class="hero__overlay" />
          <div class="hero__inner">
            <div class="hero__content">
              <div class="eyebrow">Uzticama grāmatvedība uzņēmuma izaugsmei</div>
              <h1>Grāmatvedība ar gudru skatījumu un līdzsvaru skaitļos</h1>
              <p>
                E&I FinSmart – tur, kur cipari sastopas ar cilvēcīgu un saprotamu pieeju
              </p>
              <div class="hero__actions">
                <a href="#about" class="btn btn--primary">UZZINI VAIRĀK</a>
                <a href="#services" class="btn btn--secondary">Skatīt pakalpojumus</a>
              </div>
            </div>

            <div class="hero__panel">
              <div class="hero-stat">
                <span>Profesionāla pieeja</span>
                <strong>Precizitāte, termiņi un uzticēšanās</strong>
              </div>
              <div class="hero-note">
                Sadarbība ar uzņēmumiem, kuriem nepieciešama kārtība, skaidrība un mierīga ikdienas finanšu vadība.
              </div>
            </div>
          </div>
        </section>

        <section id="about" class="section section--offset">
          <div class="section__intro">
            <div class="eyebrow eyebrow--accent">Par mums</div>
            <h2>Oficiāla, sakārtota un cilvēcīga pieeja grāmatvedībai</h2>
          </div>

          <div class="about-grid">
            <article class="about-company card card--deep">
              <div class="about-company__copy">
                <p class="lead">
                  E&I FinSmart ir grāmatvedības uzņēmums, kas tic, ka veiksmīga finanšu pārvaldība ir balanss starp precizitāti, profesionālām zināšanām un cilvēcīgu attieksmi.
                </p>
                <p>
                  Mūsu uzdevums ir palīdzēt uzņēmumiem augt, pieņemt pamatotus lēmumus un justies droši ikvienā attīstības posmā. Mēs esam partneri, uz kuriem var paļauties – ilgtspējīgi, stabili un ar skaidru skatījumu uz nākotni.
                </p>
              </div>
              <div class="about-company__media">
                <img :src="aboutImage" alt="FinSmart komandas foto">
              </div>
            </article>

            <div class="specialists-grid">
              <article
                v-for="person in aboutPeople"
                :key="person.name"
                class="card specialist-card"
              >
                <div class="specialist-card__image">
                  <img :src="person.image" :alt="person.name">
                </div>
                <div class="eyebrow eyebrow--accent">{{ person.role }}</div>
                <h3>{{ person.name }}</h3>
                <p>{{ person.text }}</p>
              </article>
            </div>
          </div>
        </section>

        <section id="services" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Pakalpojumi</div>
            <h2>Grāmatvedības pakalpojumi ar skaidru struktūru</h2>
            <p>
              Sniedzam pilna cikla grāmatvedības pakalpojumus un profesionālas konsultācijas no ikmēneša dokumentu apstrādes līdz nodokļu deklarācijām un gada pārskatiem.
            </p>
          </div>

          <div class="services-grid">
            <article
              v-for="service in services"
              :key="service.number"
              class="card service-card"
            >
              <div class="service-card__image">
                <img :src="service.image" :alt="service.title">
              </div>
              <div class="service-card__body">
                <div class="service-card__number">{{ service.number }}</div>
                <h3>{{ service.title }}</h3>
                <p>{{ service.text }}</p>
              </div>
            </article>
          </div>
        </section>

        <section id="pricing" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Cenas</div>
            <h2>Pārskatāmi tarifi dažādiem uzņēmuma posmiem</h2>
            <p>
              Cenas veidojam individuāli, ņemot vērā uzņēmuma specifiku un faktiskos darba apjomus, bet sākuma orientieri ir skaidri un saprotami.
            </p>
          </div>

          <div class="pricing-grid">
            <article
              v-for="plan in pricing"
              :key="plan.title"
              :class="['card price-card', { 'price-card--featured': plan.featured }]"
            >
              <div class="eyebrow">{{ plan.featured ? 'Ieteicamā izvēle' : 'Tarifs' }}</div>
              <h3>{{ plan.title }}</h3>
              <div class="price-card__price">{{ plan.price }}</div>
              <ul class="price-card__list">
                <li v-for="point in plan.points" :key="point">{{ point }}</li>
              </ul>
            </article>
          </div>
        </section>

        <section id="news" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Aktualitātes</div>
            <h2>Jaunumi un noderīgi padomi uzņēmumiem</h2>
          </div>

          <div class="news-grid">
            <article
              v-for="post in posts"
              :key="post.title"
              class="card news-card"
            >
              <div class="news-card__image">
                <img :src="post.image" :alt="post.title">
              </div>
              <div class="news-card__body">
                <div class="news-card__date">{{ post.date }}</div>
                <h3>{{ post.title }}</h3>
                <p>{{ post.text }}</p>
              </div>
            </article>
          </div>
        </section>

        <section id="contacts" class="section section--last">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Kontakti</div>
            <h2>Oficiāla saziņa un skaidra pieejamība</h2>
          </div>

          <article class="contacts-card card">
            <div class="contacts-card__content">
              <div class="contacts-block">
                <h3>SIA E&I FinSmart</h3>
                <p>Reģ. Nr. 40203668380</p>
                <p>Robežu iela 5–21, Ulbroka, Stopiņu pag., Ropažu nov., LV–2130</p>
              </div>

              <div class="contacts-block">
                <h4>Saziņa</h4>
                <p>Evija – 26358426</p>
                <p>Ingūna – 29423614</p>
                <p><a href="mailto:info@finsmart.lv">info@finsmart.lv</a></p>
              </div>

              <div class="contacts-block">
                <h4>Darba laiks</h4>
                <p>Pirmdiena–Piektdiena</p>
                <p>09:00–18:00</p>
              </div>
            </div>
          </article>
        </section>
      </main>

      <footer class="footer">
        <p>© 2025 SIA E&I FinSmart</p>
        <p>Visas tiesības aizsargātas</p>
        <p>Privātuma politika | Sīkdatņu paziņojums</p>
      </footer>
    </div>
  </v-app>
</template>

<style scoped>
.site-shell {
  min-height: 100vh;
  background:
    radial-gradient(circle at top, rgba(212, 183, 136, 0.08), transparent 24%),
    linear-gradient(180deg, #0a2f26 0%, #0d3c2f 18%, #0b362b 100%);
  color: #f7f7f3;
  font-family: "Montserrat", sans-serif;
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
  max-width: 1240px;
  margin: 0 auto;
  min-height: 104px;
  padding: 18px 24px;
  display: grid;
  grid-template-columns: auto 1fr auto;
  align-items: center;
  gap: 24px;
}

.brand {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  text-decoration: none;
  color: #f7f7f3;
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
  gap: 4px;
}

.brand__text strong {
  font-size: 1rem;
  font-weight: 700;
  letter-spacing: 0.03em;
}

.brand__text span {
  color: rgba(247, 247, 243, 0.7);
  font-size: 0.8rem;
}

.menu {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 8px;
}

.menu__link,
.mobile-menu__link {
  color: rgba(247, 247, 243, 0.82);
  text-decoration: none;
  font-size: 0.94rem;
  font-weight: 600;
  padding: 12px 14px;
  border-radius: 999px;
  transition: background-color 180ms ease, color 180ms ease, transform 180ms ease;
}

.menu__link:hover,
.mobile-menu__link:hover {
  color: #ffffff;
  background: rgba(255, 255, 255, 0.06);
  transform: translateY(-1px);
}

.topbar__actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
}

.header-cta,
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  font-weight: 700;
  letter-spacing: 0.04em;
  transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease, color 180ms ease;
}

.header-cta {
  min-height: 46px;
  padding: 0 20px;
  border-radius: 999px;
  background: rgba(214, 183, 136, 0.16);
  border: 1px solid rgba(214, 183, 136, 0.26);
  color: #f6e7d2;
}

.header-cta:hover,
.btn:hover {
  transform: translateY(-1px);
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

.hero {
  position: relative;
  min-height: 760px;
  overflow: hidden;
}

.hero__backdrop,
.hero__overlay {
  position: absolute;
  inset: 0;
}

.hero__backdrop {
  background-position: center;
  background-size: cover;
  transform: scale(1.04);
  filter: saturate(0.72) brightness(0.62);
}

.hero__overlay {
  background:
    linear-gradient(90deg, rgba(6, 28, 22, 0.82) 0%, rgba(7, 33, 26, 0.62) 44%, rgba(7, 33, 26, 0.72) 100%),
    linear-gradient(180deg, rgba(5, 23, 18, 0.22), rgba(5, 23, 18, 0.5));
}

.hero__inner {
  position: relative;
  z-index: 1;
  max-width: 1240px;
  min-height: 760px;
  margin: 0 auto;
  padding: 88px 24px 96px;
  display: grid;
  grid-template-columns: minmax(0, 1.2fr) minmax(280px, 360px);
  gap: 40px;
  align-items: end;
}

.hero__content {
  max-width: 720px;
}

.eyebrow {
  display: inline-block;
  margin-bottom: 18px;
  color: rgba(247, 247, 243, 0.72);
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.eyebrow--accent {
  color: #d9b889;
}

.hero h1,
.section__intro h2,
.specialist-card h3,
.service-card h3,
.price-card h3,
.news-card h3,
.contacts-card h3,
.contacts-card h4 {
  font-family: "Playfair Display", serif;
}

.hero h1 {
  margin: 0 0 20px;
  font-size: clamp(3rem, 6vw, 5.2rem);
  line-height: 0.98;
  font-weight: 700;
  letter-spacing: -0.03em;
}

.hero p {
  max-width: 52ch;
  margin: 0;
  color: rgba(247, 247, 243, 0.82);
  font-size: 1.05rem;
  line-height: 1.8;
}

.hero__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
  margin-top: 32px;
}

.btn {
  min-height: 52px;
  padding: 0 24px;
  border-radius: 999px;
  font-size: 0.82rem;
}

.btn--primary {
  background: linear-gradient(135deg, #d6b788, #c8a56e);
  color: #11271f;
  box-shadow: 0 16px 32px rgba(198, 165, 110, 0.18);
}

.btn--secondary {
  background: rgba(255, 255, 255, 0.06);
  color: #f7f7f3;
  border: 1px solid rgba(255, 255, 255, 0.14);
}

.hero__panel {
  padding: 28px;
  border-radius: 28px;
  background: linear-gradient(180deg, rgba(255, 255, 255, 0.08), rgba(255, 255, 255, 0.03));
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 22px 60px rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(16px);
}

.hero-stat span {
  display: block;
  margin-bottom: 10px;
  color: #d9b889;
  font-size: 0.82rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}

.hero-stat strong {
  display: block;
  font-size: 1.4rem;
  line-height: 1.45;
}

.hero-note {
  margin-top: 18px;
  padding-top: 18px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  color: rgba(247, 247, 243, 0.72);
  line-height: 1.8;
}

.section {
  max-width: 1240px;
  margin: 0 auto;
  padding: 88px 24px 0;
}

.section--offset {
  margin-top: -56px;
}

.section--last {
  padding-bottom: 92px;
}

.section__intro {
  max-width: 760px;
  margin-bottom: 34px;
}

.section__intro--centered {
  margin-inline: auto;
  text-align: center;
}

.section__intro h2 {
  margin: 0 0 16px;
  font-size: clamp(2.25rem, 4vw, 3.4rem);
  line-height: 1.08;
}

.section__intro p,
.about-company p,
.specialist-card p,
.service-card p,
.price-card li,
.news-card p,
.contacts-block p {
  color: rgba(238, 241, 236, 0.82);
  line-height: 1.8;
}

.lead {
  font-size: 1.08rem;
}

.card {
  border-radius: 30px;
  background: linear-gradient(180deg, rgba(19, 73, 58, 0.92), rgba(15, 59, 47, 0.95));
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 22px 54px rgba(0, 0, 0, 0.12);
}

.card--deep {
  background: linear-gradient(135deg, rgba(19, 73, 58, 0.96), rgba(13, 51, 41, 0.98));
}

.about-grid {
  display: grid;
  gap: 28px;
}

.about-company {
  padding: 34px;
  display: grid;
  grid-template-columns: minmax(0, 1.05fr) minmax(280px, 0.95fr);
  gap: 28px;
  align-items: center;
}

.about-company__media img,
.specialist-card__image img,
.service-card__image img,
.news-card__image img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.about-company__media {
  min-height: 320px;
  border-radius: 24px;
  overflow: hidden;
}

.specialists-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 28px;
}

.specialist-card {
  padding: 24px;
}

.specialist-card__image {
  height: 290px;
  border-radius: 22px;
  overflow: hidden;
  margin-bottom: 22px;
}

.specialist-card h3,
.service-card h3,
.price-card h3,
.news-card h3 {
  margin: 0 0 12px;
  font-size: 1.8rem;
  line-height: 1.12;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 24px;
}

.service-card {
  overflow: hidden;
  transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
}

.service-card:hover,
.specialist-card:hover,
.price-card:hover,
.news-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 28px 60px rgba(0, 0, 0, 0.16);
  border-color: rgba(217, 184, 137, 0.24);
}

.service-card__image {
  height: 220px;
  overflow: hidden;
}

.service-card__image img {
  transition: transform 260ms ease;
}

.service-card:hover .service-card__image img,
.news-card:hover .news-card__image img,
.specialist-card:hover .specialist-card__image img {
  transform: scale(1.04);
}

.service-card__body {
  padding: 22px 22px 26px;
}

.service-card__number {
  margin-bottom: 14px;
  color: #d9b889;
  font-size: 0.84rem;
  font-weight: 700;
  letter-spacing: 0.18em;
}

.pricing-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 18px;
}

.price-card {
  padding: 26px 22px;
  background: linear-gradient(180deg, rgba(244, 239, 229, 0.98), rgba(230, 217, 196, 0.96));
  color: #17382e;
}

.price-card--featured {
  background: linear-gradient(180deg, #d6b788, #c5a170);
}

.price-card .eyebrow,
.price-card h3,
.price-card__price,
.price-card__list li {
  color: #17382e;
}

.price-card .eyebrow {
  margin-bottom: 14px;
}

.price-card__price {
  margin-bottom: 18px;
  font-size: 1.35rem;
  font-weight: 700;
}

.price-card__list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 10px;
}

.price-card__list li::before {
  content: "•";
  margin-right: 10px;
  color: rgba(23, 56, 46, 0.72);
}

.news-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 24px;
}

.news-card {
  overflow: hidden;
}

.news-card__image {
  height: 240px;
  overflow: hidden;
}

.news-card__body {
  padding: 22px 22px 26px;
}

.news-card__date {
  margin-bottom: 14px;
  color: #d9b889;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.12em;
}

.contacts-card {
  padding: 34px;
}

.contacts-card__content {
  display: grid;
  grid-template-columns: 1.25fr 1fr 0.9fr;
  gap: 26px;
}

.contacts-block {
  padding: 10px 6px;
}

.contacts-block h3,
.contacts-block h4 {
  margin: 0 0 14px;
  font-size: 1.6rem;
}

.contacts-block a {
  color: #f5dfbe;
  text-decoration: none;
}

.footer {
  padding: 34px 24px 42px;
  text-align: center;
  color: rgba(247, 247, 243, 0.66);
  font-size: 0.86rem;
  line-height: 1.8;
}

@media (max-width: 1260px) {
  .pricing-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 1040px) {
  .hero__inner,
  .about-company,
  .contacts-card__content {
    grid-template-columns: 1fr;
  }

  .hero__panel {
    max-width: 520px;
  }

  .services-grid,
  .news-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 959px) {
  .topbar__inner {
    min-height: 92px;
  }

  .brand__text span {
    display: none;
  }

  .specialists-grid,
  .services-grid,
  .pricing-grid,
  .news-grid {
    grid-template-columns: 1fr;
  }

  .hero {
    min-height: 680px;
  }

  .hero__inner {
    min-height: 680px;
    padding-top: 72px;
  }
}

@media (max-width: 767px) {
  .topbar__inner,
  .section,
  .hero__inner,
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

  .hero h1 {
    font-size: clamp(2.4rem, 12vw, 3.7rem);
  }

  .btn,
  .header-cta,
  .mobile-toggle {
    width: 100%;
  }

  .hero__actions {
    flex-direction: column;
  }

  .card,
  .about-company,
  .contacts-card {
    border-radius: 24px;
  }

  .about-company,
  .contacts-card,
  .specialist-card,
  .price-card {
    padding: 22px;
  }
}
</style>
