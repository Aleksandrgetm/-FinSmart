<script setup>
import { computed, onMounted, ref } from 'vue'
import SiteFooter from './SiteFooter.vue'
import SiteHeader from './SiteHeader.vue'

const logoUrl = '/images/Logo.png'
const heroImage = '/images/kontakti.jpg'
const expertOneImage = '/images/2-person.jpg'
const expertTwoImage = '/images/1-person.jpg'
const pricingImage = '/images/cenas.jpg'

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

const newsPosts = ref([])
const carouselImages = ref([])

function formatBlogDate(value) {
  if (!value) return ''

  return new Intl.DateTimeFormat('lv-LV', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  }).format(new Date(value))
}

function blogImageUrl(post) {
  return post.image ? `/storage/${post.image}` : post.image_url
}

function stripHtml(value = '') {
  const element = document.createElement('div')
  element.innerHTML = String(value).replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
  return element.textContent?.replace(/\s+/g, ' ').trim() ?? ''
}

async function loadBlogPosts() {
  if (!props.routes.publicBlogPosts) return

  const response = await fetch(props.routes.publicBlogPosts, {
    headers: { Accept: 'application/json' },
  })

  if (response.ok) {
    newsPosts.value = await response.json()
  }
}

async function loadCarouselImages() {
  if (!props.routes.publicCarouselImages) return

  try {
    const response = await fetch(props.routes.publicCarouselImages, {
      headers: { Accept: 'application/json' },
    })

    if (response.ok) {
      carouselImages.value = await response.json()
    }
  } catch (error) {
    console.error('Failed to load carousel images', error)
  }
}

const aboutPeople = [
  {
    badge: 'Par mums',
    name: 'Evija Valaine – Auziņa',
    image: expertOneImage,
    text:
      'Sertificēta grāmatvede ar vairāk nekā desmit gadu pieredzi finanšu uzskaitē un nodokļu jautājumos. Karjeras laikā Evija strādājusi dažādos uzņēmumos un industrijās, uzkrājot plašu profesionālo skatījumu un spēju ātri pielāgoties katra klienta situācijai. Viņas darba pamats ir struktūra, precizitāte un saprotama komunikācija, kas ļauj sarežģītos jautājumus izskaidrot vienkāršā un cilvēcīgā valodā.',
    extra:
      'Cilvēciska komunikācija, atvērtība un pieejamība ir īpašības, kas caurstrāvo Evijas darbu un palīdz ieraudzīt klienta situāciju plašāk – ne tikai ciparos, bet arī procesos, cilvēkos un attīstības mērķos. Evija tic, ka grāmatvedība ir stāsts par uzticēšanos un sakārtotiem procesiem, uz kuru pamata var droši attīstīt uzņēmējdarbību.',
  },
  {
    badge: 'Par mums',
    name: 'Ingūna Meļņikova',
    image: expertTwoImage,
    text:
      'Praktiska, analītiska un sirsnīga grāmatvede ar gandrīz desmit gadu pieredzi finanšu uzskaitē, nodokļu administrēšanā un procesu vadībā. Darbs ar dažādu profilu un struktūru uzņēmumiem devis Ingūnai profesionāli plašu skatījumu un spēju pielāgot risinājumus katra klienta situācijai. Viņas darbā harmoniski apvienojas precizitāte, analītiska domāšana un skaidra komunikācija.',
    extra:
      'Atvērtība un pieejamība ļauj Ingūnai ieraudzīt klienta vajadzības ne tikai datos, bet arī procesos, cilvēkos un ilgtermiņa mērķos. Viņa spēj sarežģītas situācijas sadalīt saprotamos, praktiski īstenojamos soļos, radot drošu pamatu uzņēmuma stabilai attīstībai un skaidrai finanšu pārvaldībai.',
  },
]

const services = [
  {
    number: '01',
    title: 'Pilna cikla grāmatvedība',
    image: '/images/pakalpojumi-1.jpg',
    text: 'Nodrošinām pilnu grāmatvedības ciklu – no dokumentu apstrādes līdz nodokļu deklarācijām, finanšu pārskatiem un ikmēneša atskaitēm.',
  },
  {
    number: '02',
    title: 'Grāmatvedība pašnodarbinātajiem',
    image: '/images/pakalpojumi-2.png',
    text: 'Grāmatvedība saimnieciskās darbības veicējiem (pašnodarbinātajiem) -ienākumu/izdevumu uzskaite, nodokļu deklarācijas un atskaites EDS.',
  },
  {
    number: '03',
    title: 'Algu aprēķins un personāla uzskaite',
    image: '/images/pakalpojumi-3.jpg',
    text: 'Darba algas un nodokļu aprēķins, atskaites VID, slimības lapas, atvaļinājumi, darba līgumi un citi personāla dokumenti.',
  },
  {
    number: '04',
    title: 'Nodokļu atskaites un EDS administrēšana',
    image: '/images/pakalpojumi-4.jpg',
    text: 'Sagatavojam un iesniedzam nodokļu deklarācijas EDS, pārvaldām ziņojumus un nodrošinām saziņu ar VID.',
  },
  {
    number: '05',
    title: 'Konsultācijas',
    image: '/images/pakalpojumi-5.png',
    text: 'Profesionālas konsultācijas par grāmatvedību, nodokļiem, uzņēmējdarbības uzsākšanu un dažādiem ar finanšu pārvaldību saistītiem jautājumiem.',
  },
  {
    number: '06',
    title: 'Gada pārskata sagatavošana',
    image: '/images/pakalpojumi-6.png',
    text: 'Sagatavojam gada pārskatus mazajiem, vidējiem un lielajiem uzņēmumiem – no bilances un PZA līdz naudas plūsmas pārskatam, pašu kapitāla izmaiņu pārskatam un pielikumiem. Nepieciešamības gadījumā nodrošinām sadarbību ar revidentiem.',
  },
]

const pricing = [
  {
    title: 'Guloša kompānija',
    price: '30 EUR / mēn.',
    points: ['Bez darbiniekiem', 'Bez darījumiem'],
  },
  {
    title: 'Mikro vai pašnodarbinātais',
    price: '70–140 EUR / mēn.',
    points: ['1 darbinieks', 'Līdz 25 darījumiem mēnesī'],
    featured: true,
  },
  {
    title: 'Aktīva kompānija',
    price: '140–250 EUR / mēn.',
    points: ['Līdz 5 darbiniekiem', 'Līdz 100 darījumiem mēnesī'],
  },
  {
    title: 'Bizness',
    price: '250–360 EUR / mēn.',
    points: ['Līdz 10 darbiniekiem', 'Līdz 200 darījumiem mēnesī'],
  },
  {
    title: 'Individuāli noteikts apjoms',
    price: 'Pēc vienošanās, sākot no 360 EUR / mēn.',
    points: ['Virs 200 darījumiem vai sarežģīta struktūra'],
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
const defaultNewsSlides = [
  {
    image: '/images/aktualitates-main.jpg',
    alt: 'FinSmart aktualitātes ar ziediem un krūzēm',
  },
  {
    image: '/images/aktualitates-1.jpg',
    alt: 'Kalendārs un darba plānošana',
  },
  {
    image: '/images/kontakti.jpg',
    alt: 'Roka ar pildspalvu un bloknotu',
  },
]
const newsSlides = computed(() => {
  if (carouselImages.value.length > 0) {
    return carouselImages.value.map((slide) => ({
      id: slide.id,
      image: slide.image_url,
      alt: slide.title?.trim() || 'FinSmart aktualitāšu karuseļa attēls',
    }))
  }

  return defaultNewsSlides
})
const legacyNewsPosts = [
  {
    date: '05.12.2025',
    title: 'Virsgrāmatas pārskatīšanas ceļvedis',
    text: 'Būtiskākās pārbaudes grāmatvedības kvalitātei un mierīgākam mēneša noslēgumam.',
  },
  {
    date: '14.11.2025',
    title: 'Kā sakārtot dokumentu plūsmu mazā uzņēmumā',
    text: 'Daži praktiski principi, kas ievieš kārtību ikdienas grāmatvedībā un atvieglo sadarbību.',
  },
  {
    date: '22.10.2025',
    title: 'Kad ir laiks mainīt grāmatvedības procesu',
    text: 'Pazīmes, kas rāda, ka uzņēmums ir izaudzis no improvizācijas un vajadzīga strukturētāka pieeja.',
  },
]
onMounted(async () => {
  await Promise.all([loadBlogPosts(), loadCarouselImages()])
})
</script>

<template>
  <v-app>
    <div class="site-shell">
      <SiteHeader :auth="props.auth" :routes="props.routes" home-page />

      <main>
        <section id="home" class="hero">
          <div class="hero__backdrop" :style="{ backgroundImage: `url(${heroImage})` }" />
          <div class="hero__overlay" />
          <div class="hero__inner">
            <div class="hero__content">
              <h1>
                <span class="hero__line hero__line--mobile"> Grāmatvedība</span>
                <span class="hero__line hero__line--mobile"> ar gudru skatījumu</span>
                <span class="hero__line hero__line--mobile"> un līdzsvaru</span>
                <span class="hero__line hero__line--mobile"> skaitļos</span>
              </h1>
              <p>
                E&I FinSmart – tur, kur cipari sastopas ar cilvēcīgu un saprotamu pieeju
              </p>
              <div class="hero__actions">
                <a href="#about" class="btn btn--primary">UZZINI VAIRĀK</a>
                <a href="#services" class="btn btn--secondary">Skatīt pakalpojumus</a>
              </div>
            </div>
          </div>
        </section>

        <section id="about" class="section section--offset section--about">
          <div class="about-grid">
            <article class="about-feature">
              <div class="about-feature__logo-wrap">
                <img :src="logoUrl" alt="FinSmart logo" class="about-feature__logo">
              </div>

              <div class="about-feature__content">
                <div class="eyebrow eyebrow--accent">Par mums</div>
                <p class="lead">
                  E&I FinSmart ir grāmatvedības uzņēmums, kas tic, ka veiksmīga finanšu pārvaldība ir balanss starp precizitāti, profesionālām zināšanām un cilvēcīgu attieksmi.
                </p>
                <p>
                   Mēs strādājam godīgi, skaidri un ar atbildību pret katru klientu – radot kārtību, drošību un mieru finanšu procesos.
Mūsu uzdevums ir palīdzēt uzņēmumiem augt, pieņemt pamatotus lēmumus un justies droši ikvienā attīstības posmā. Mēs esam partneri, uz kuriem var paļauties – ilgtspējīgi, stabili un ar skaidru skatījumu uz nākotni.
                </p>
              </div>
            </article>

            <div class="specialists-grid">
              <article
                v-for="person in aboutPeople"
                :key="person.name"
                class="specialist-card"
              >
                <div class="specialist-card__image">
                  <img :src="person.image" :alt="person.name">
                </div>
                <div class="specialist-card__content">
                  <div class="eyebrow eyebrow--accent">{{ person.badge }}</div>
                  <h3>{{ person.name }}</h3>
                  <p>{{ person.text }}</p>
                  <p>{{ person.extra }}</p>
                </div>
              </article>
            </div>
          </div>
        </section>

        <section id="services" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Mūsu pakalpojumi</div>
            <h2>Grāmatvedība, kas dod skaidrību un pārliecību</h2>
            <p>
              Sniedzam pilna cikla grāmatvedības pakalpojumus un profesionālas konsultācijas – no ikmēneša dokumentu apstrādes un uzskaites līdz nodokļu deklarācijām un gada pārskatiem.  Mūsu pieeja apvieno precizitāti, caurspīdīgumu un atbalstu, lai finanšu uzskaite būtu skaidrs un uzticams pamats lēmumu pieņemšanai.
            </p>
          </div>

          <div class="services-grid">
            <article
              v-for="service in services"
              :key="service.number"
              class="service-card"
            >
              <div class="service-card__image">
                <img :src="service.image" :alt="service.title">
                <div class="service-card__overlay" />
                <div class="service-card__body">
                  <div class="service-card__number">{{ service.number }}.</div>
                  <div class="service-card__underline" />
                  <h3>{{ service.title }}</h3>
                  <p>{{ service.text }}</p>
                </div>
              </div>
            </article>
          </div>
        </section>

        <section id="pricing" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Cenas</div>
            <h2>Pārskatāmas cenas un godīga sadarbība</h2>
            <p>
              Cenas veidojam individuāli, ņemot vērā uzņēmuma specifiku un faktiskos darba apjomus.  Ja sākotnēji nav iespējams precīzi noteikt pastāvīgo maksu vai uzņēmums atrodas izaugsmes posmā, paredzam izvērtēšanas periodu. Tas ļauj noteikt godīgu un pamatotu cenu pēc apjomu stabilizēšanās.
            </p>
          </div>

          <div class="pricing-hero">
            <img :src="pricingImage" alt="FinSmart komanda" class="pricing-hero__image">
          </div>

          <div class="pricing-grid">
            <article
              v-for="plan in pricing"
              :key="plan.title"
              :class="['card price-card', { 'price-card--featured': plan.featured }]"
            >
              <div class="eyebrow">{{ plan.featured ? 'Ieteicamā izvēle' : 'Tarifs' }}</div>
              <h3>{{ plan.title }}</h3>
              <ul class="price-card__list">
                <li v-for="point in plan.points" :key="point">{{ point }}</li>
              </ul>
              <div class="price-card__divider" />
              <div class="price-card__price">{{ plan.price }}</div>
            </article>
          </div>

          <div class="pricing-note">
            <p>
              Katra klienta situācija tiek izvērtēta individuāli, ņemot vērā uzņēmuma darbības īpatnības, darījumu
              sarežģītību, nozares specifiku un papildu nepieciešamo atskaišu apjomu. Cena netiek noteikta tikai pēc
              darījumu vai darbinieku skaita – to ietekmē arī grāmatvedības procesa sarežģītība, informācijas apjoms,
              datu kvalitāte un vadības vai valsts institūciju pieprasītās atskaites. Tāpēc faktiskā maksa var
              atšķirties no norādītā diapazona.
            </p>

            <p>
              Lai sagatavotu Jūsu uzņēmumam individuālu un precīzu cenu piedāvājumu, lūdzam aizpildīt klienta anketu.
              Pēc tās saņemšanas ar Jums sazināsimies, lai precizētu detaļas un piedāvātu piemērotāko risinājumu. Ja
              rodas neskaidrības, droši sazinieties ar mums – anketu varam aizpildīt arī kopīgi sarunas laikā.
            </p>

            <a href="https://docs.google.com/forms/d/e/1FAIpQLSccgZXgt-UK2phQe2qu8voMMwL4K5ndYwo13wDdVNXXzf0mCw/viewform?pli=1" class="btn btn--primary pricing-note__cta">Aizpildīt anketu</a>
          </div>
        </section>

        <section id="news" class="section">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">Aktualitātes</div>
            <h2>Jaunumi un noderīgi padomi uzņēmumiem</h2>
          </div>

          <div class="news-showcase">
            <v-carousel
              class="news-carousel"
              cycle
              hide-delimiter-background
              show-arrows="hover"
            >
              <template #prev="{ props }">
                <button
                  type="button"
                  class="news-carousel__nav"
                  aria-label="Iepriekšējais slaids"
                  @click="props.onClick"
                >
                  <span class="news-carousel__nav-icon" aria-hidden="true">&#x2039;</span>
                </button>
              </template>

              <template #next="{ props }">
                <button
                  type="button"
                  class="news-carousel__nav"
                  aria-label="Nākamais slaids"
                  @click="props.onClick"
                >
                  <span class="news-carousel__nav-icon" aria-hidden="true">&#x203A;</span>
                </button>
              </template>

              <v-carousel-item
                v-for="slide in newsSlides"
                :key="slide.id ?? slide.image"
              >
                <div class="news-carousel__frame">
                  <div class="news-carousel__backdrop" :style="{ backgroundImage: `url(${slide.image})` }" />
                  <div class="news-carousel__media">
                    <img :src="slide.image" :alt="slide.alt" class="news-carousel__image">
                  </div>
                </div>
              </v-carousel-item>
            </v-carousel>
          </div>

          <div class="news-grid">
            <article
              v-for="post in newsPosts"
              :key="post.id"
              class="card news-card"
            >
              <div v-if="blogImageUrl(post)" class="news-card__image">
                <img :src="blogImageUrl(post)" :alt="stripHtml(post.title)">
              </div>
              <div class="news-card__body">
                <div class="news-card__date">{{ formatBlogDate(post.published_at) }}</div>
                <h3>{{ stripHtml(post.title) }}</h3>
                <p>{{ stripHtml(post.excerpt) }}</p>
                <a :href="`/aktualitates/${post.slug}`" class="news-card__link">Lasīt vairāk →</a>
              </div>
            </article>
          </div>
        </section>

        <section id="contacts" class="section section--last">
          <div class="section__intro section__intro--centered">
            <div class="eyebrow eyebrow--accent">KONTAKTI</div>
            <h2>Oficiāla saziņa un skaidra pieejamība</h2>
          </div>

          <article class="contacts-layout">
            <div class="contacts-panel">
              <div class="contacts-list">
                <div class="contacts-detail">
                  <span class="contacts-detail__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                      <path d="M7 4.75A2.75 2.75 0 0 1 9.75 2h4.5A2.75 2.75 0 0 1 17 4.75v14.5A2.75 2.75 0 0 1 14.25 22h-4.5A2.75 2.75 0 0 1 7 19.25V4.75Zm2.75-1a1 1 0 0 0-1 1v14.5a1 1 0 0 0 1 1h4.5a1 1 0 0 0 1-1V4.75a1 1 0 0 0-1-1h-4.5ZM11 17.5h2a.75.75 0 0 1 0 1.5h-2a.75.75 0 0 1 0-1.5Z" />
                    </svg>
                  </span>
                  <div class="contacts-detail__body">
                    <span class="contacts-detail__label">Re&#291;istr&#257;cijas numurs</span>
                    <p>Re&#291;. Nr. 40203668380</p>
                  </div>
                </div>

                <div class="contacts-detail">
                  <span class="contacts-detail__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                      <path d="M12 2.25a6.75 6.75 0 0 1 6.75 6.75c0 4.76-5.3 10.79-6.1 11.68a.85.85 0 0 1-1.3 0C10.55 19.79 5.25 13.76 5.25 9A6.75 6.75 0 0 1 12 2.25Zm0 9.5A2.75 2.75 0 1 0 12 6.25a2.75 2.75 0 0 0 0 5.5Z" />
                    </svg>
                  </span>
                  <div class="contacts-detail__body">
                    <span class="contacts-detail__label">Adrese</span>
                    <p>Robe&#382;u iela 5&ndash;21, Ulbroka, Stopi&#326;u pag., Ropa&#382;u nov., LV&ndash;2130</p>
                  </div>
                </div>

                <div class="contacts-detail">
                  <span class="contacts-detail__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                      <path d="M6.73 3.75h2.08c.42 0 .78.29.88.7l.64 2.56a.88.88 0 0 1-.25.86L8.7 9.2a12.34 12.34 0 0 0 6.1 6.1l1.33-1.38a.88.88 0 0 1 .86-.25l2.56.64c.41.1.7.46.7.88v2.08a1.48 1.48 0 0 1-1.48 1.48h-.52C10.26 18.75 5.25 13.74 5.25 7.73v-.5a1.48 1.48 0 0 1 1.48-1.48Z" />
                    </svg>
                  </span>
                  <div class="contacts-detail__body">
                    <span class="contacts-detail__label">Telefoni</span>
                    <p><a href="tel:+37126358426">Evija &ndash; 26358426</a></p>
                    <p><a href="tel:+37129423614">Ing&#363;na &ndash; 29423614</a></p>
                  </div>
                </div>

                <div class="contacts-detail">
                  <span class="contacts-detail__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                      <path d="M4 5.25A2.25 2.25 0 0 1 6.25 3h11.5A2.25 2.25 0 0 1 20 5.25v13.5A2.25 2.25 0 0 1 17.75 21H6.25A2.25 2.25 0 0 1 4 18.75V5.25Zm2.56-.75a.75.75 0 0 0-.48 1.33l5.44 4.56a.75.75 0 0 0 .96 0l5.44-4.56a.75.75 0 0 0-.48-1.33H6.56Zm11.94 3.3-5.06 4.24a2.25 2.25 0 0 1-2.88 0L5.5 7.8v10.95c0 .41.34.75.75.75h11.5c.41 0 .75-.34.75-.75V7.8Z" />
                    </svg>
                  </span>
                  <div class="contacts-detail__body">
                    <span class="contacts-detail__label">E-pasts</span>
                    <p><a href="mailto:info@finsmart.lv">info@finsmart.lv</a></p>
                  </div>
                </div>

                <div class="contacts-detail">
                  <span class="contacts-detail__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" role="presentation">
                      <path d="M12 2.75A9.25 9.25 0 1 1 2.75 12 9.26 9.26 0 0 1 12 2.75Zm0 1.5A7.75 7.75 0 1 0 19.75 12 7.76 7.76 0 0 0 12 4.25Zm.75 3.5v3.94l2.77 1.6a.75.75 0 0 1-.75 1.3l-3.15-1.82a.75.75 0 0 1-.37-.65V7.75a.75.75 0 0 1 1.5 0Z" />
                    </svg>
                  </span>
                  <div class="contacts-detail__body">
                    <span class="contacts-detail__label">Darba laiks</span>
                    <p>Pirmdiena&ndash;Piektdiena, 09:00&ndash;18:00</p>
                  </div>
                </div>
              </div>

              <div class="contacts-panel__footer">
                <a :href="props.routes.contact ?? '/sazinaties'" class="btn btn--primary contacts-panel__cta">
                  SAZIN&#256;TIES AR MUMS
                </a>
              </div>
            </div>

            <div class="contacts-map">
              <iframe
                title="Google Map - SIA E&amp;I FinSmart"
                src="https://maps.google.com/maps?q=Robe%C5%BEu%20iela%205%E2%80%9321%2C%20Ulbroka%2C%20Stopi%C5%86u%20pag.%2C%20Ropa%C5%BEu%20nov.%2C%20LV%E2%80%932130&z=15&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              />
            </div>
          </article>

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
      <SiteFooter :routes="props.routes" />
    </div>
  </v-app>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@400;500;600;700&display=swap');

:global(body),
:global(p),
:global(span),
:global(a),
:global(button),
:global(input),
:global(textarea),
:global(li) {
  font-family: "Source Serif 4", serif;
  font-weight: 400;
  letter-spacing: 0.01em;
}

:global(h1),
:global(h2),
:global(h3),
:global(h4),
:global(h5),
:global(h6) {
  font-family: "Source Serif 4", serif;
  font-weight: 600;
  letter-spacing: 0.01em;
}

.site-shell {
  min-height: 100vh;
  overflow-x: clip;
  background: #103225;
  color: #f7f7f3;
  font-family: "Source Serif 4", serif;
}

.site-shell,
.site-shell button,
.site-shell input,
.site-shell textarea,
.site-shell select {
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

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  font-weight: 500;
  letter-spacing: 0.01em;
  transition: transform 180ms ease, box-shadow 180ms ease, background-color 180ms ease, color 180ms ease;
}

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
  filter: saturate(0.82) brightness(0.78);
}

.hero__overlay {
  background:
    linear-gradient(90deg, rgba(8, 38, 30, 0.58) 0%, rgba(8, 38, 30, 0.38) 44%, rgba(8, 38, 30, 0.5) 100%),
    linear-gradient(180deg, rgba(7, 28, 22, 0.12), rgba(7, 28, 22, 0.32));
}

.hero__inner {
  position: relative;
  z-index: 1;
  max-width: 1240px;
  min-height: 760px;
  margin: 0 auto;
  padding: 88px 24px 96px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.hero__content {
  max-width: 1220px;
  margin: 0 auto;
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
  color: #22B14C;
}

.hero h1,
.section__intro h2 {
  font-family: "Source Serif 4", serif;
  font-weight: 600;
  letter-spacing: 0.01em;
  overflow-wrap: anywhere;
}

.specialist-card h3,
.service-card h3,
.price-card h3,
.news-card h3,
.contacts-card h3,
.contacts-card h4 {
  font-family: "Source Serif 4", serif;
  font-weight: 500;
  letter-spacing: 0.01em;
  overflow-wrap: anywhere;
}

.hero h1 {
  margin: 0 0 20px;
  font-size: clamp(1.85rem, 3.15vw, 2.95rem);
  line-height: 1.05;
  font-weight: 600;
  letter-spacing: 0.015em;
  max-width: 24ch;
  margin-left: auto;
  margin-right: auto;
}

.hero p {
  max-width: 52ch;
  margin: 0 auto;
  color: rgba(247, 247, 243, 0.95);
  font-size: 1.1rem;
  line-height: 1.7;
}

.hero__actions {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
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
  background: linear-gradient(135deg, #2f7a61, #1f5d4a);
  color: #f6fbf8;
  box-shadow: 0 16px 32px rgba(18, 69, 55, 0.24);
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
  margin-top: 0;
  padding-top: 20px;
}

.section--last {
  padding-bottom: 92px;
}

.section--about {
  max-width: none;
  padding-left: 0;
  padding-right: 0;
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
  font-size: clamp(1.65rem, 2.5vw, 2.3rem);
  line-height: 1.1;
}

.section__intro p,
.about-copy p,
.specialist-card p,
.service-card p,
.price-card li,
.news-card p,
.contacts-block p {
  color: rgba(238, 241, 236, 0.82);
  font-weight: 400;
  line-height: 1.7;
}

.lead {
  font-size: 1.125rem;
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
  gap: 18px;
}

.about-feature {
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  display: grid;
  grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
  gap: 72px;
  align-items: center;
  padding: 56px max(56px, calc((100vw - 1320px) / 2 + 32px));
  width: 100vw;
  border-radius: 64px;
  overflow: hidden;
  background: #123c34;
  border: 1px solid rgba(255, 255, 255, 0.06);
  box-shadow: 0 22px 54px rgba(0, 0, 0, 0.12);
}

.about-feature__logo-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
}

.about-feature__logo {
  display: block;
  width: min(100%, 420px);
  aspect-ratio: 1 / 1;
  object-fit: contain;
  padding: 0;
  border: 0;
  background: transparent;
}

.about-feature__content {
  max-width: 860px;
}

.about-feature__content h2 {
  margin: 0 0 18px;
  font-size: clamp(1.9rem, 2.8vw, 2.7rem);
  line-height: 1.1;
  font-weight: 600;
  letter-spacing: 0.01em;
}

.about-feature__content p {
  color: rgba(236, 240, 235, 0.86);
  font-size: 18px;
  font-weight: 400;
  line-height: 1.7;
}

.specialist-card__image img,
.service-card__image img,
.news-card__image img {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 520ms cubic-bezier(0.22, 1, 0.36, 1), filter 520ms ease;
}

.specialists-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 16px;
}

.specialist-card {
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  display: grid;
  grid-template-columns: minmax(260px, 390px) minmax(0, 1fr);
  align-items: stretch;
  gap: 44px;
  width: 100vw;
  border-radius: 40px;
  background: #123c34;
  border: 1px solid rgba(255, 255, 255, 0.06);
  box-shadow: 0 22px 54px rgba(0, 0, 0, 0.12);
  padding: 30px max(34px, calc((100vw - 1240px) / 2 + 24px));
  transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease;
}

.specialist-card:first-child {
  border-radius: 0 96px 96px 0;
}

.specialist-card:last-child {
  border-radius: 96px 0 0 96px;
}

.specialist-card__image {
  height: 100%;
  min-height: 520px;
  border-radius: 28px;
  overflow: hidden;
}

.specialist-card h3,
.service-card h3,
.price-card h3,
.news-card h3 {
  margin: 0 0 12px;
  font-size: 1.22rem;
  line-height: 1.2;
  font-weight: 500;
  letter-spacing: 0.01em;
}

.specialist-card h3,
.specialist-card p {
  color: #f3f6f2;
}

.specialist-card__content {
  display: flex;
  flex-direction: column;
  justify-content: center;
  max-width: 860px;
}

.specialist-card .eyebrow {
  margin-bottom: 22px;
}

.specialist-card h3 {
  margin-bottom: 18px;
  font-size: clamp(1.75rem, 2.8vw, 2.4rem);
  letter-spacing: 0.01em;
}

.specialist-card p {
  margin: 0 0 14px;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.7;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 28px;
}

.service-card {
  position: relative;
  overflow: hidden;
  min-height: 480px;
  border-radius: 26px;
  transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
}

.service-card:nth-child(3n + 1) {
  border-radius: 0 60px 0 60px;
}

.service-card:nth-child(3n + 2) {
  border-radius: 48px;
}

.service-card:nth-child(3n) {
  border-radius: 60px 0 60px 0;
}

.service-card:hover,
.specialist-card:hover,
.price-card:hover,
.news-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 28px 60px rgba(0, 0, 0, 0.16);
  border-color: rgba(217, 184, 137, 0.24);
}

.service-card__image {
  position: relative;
  height: 100%;
  min-height: 480px;
  overflow: hidden;
  border-radius: inherit;
}

.service-card__image img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 260ms ease;
}

.service-card__overlay {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(10, 39, 30, 0.38) 0%, rgba(10, 39, 30, 0.58) 55%, rgba(10, 39, 30, 0.72) 100%),
    linear-gradient(90deg, rgba(10, 39, 30, 0.2), rgba(10, 39, 30, 0.2));
}

.service-card:hover .service-card__image img,
.news-card:hover .news-card__image img,
.specialist-card:hover .specialist-card__image img {
  transform: scale(1.04);
}

.service-card__body {
  position: absolute;
  inset: 0;
  z-index: 1;
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
  align-items: flex-start;
  gap: 18px;
  padding: 30px 28px 34px;
  text-align: left;
  font-family: "Source Serif 4", serif;
}

.service-card__number {
  margin: 0;
  color: #ffffff;
  font-size: 2.25rem;
  font-weight: 700;
  line-height: 1;
  letter-spacing: 0.01em;
}

.service-card__underline {
  width: 48px;
  height: 2px;
  margin: 0;
  background: #22B14C;
}

.service-card h3,
.service-card p {
  position: relative;
  z-index: 1;
  color: #f8fbf9;
}

.service-card h3 {
  width: min(62%, 14ch);
  margin: 0;
  font-family: "Source Serif 4", serif;
  font-size: 1.65rem;
  line-height: 1.2;
  font-weight: 500;
  letter-spacing: 0.01em;
  text-wrap: balance;
}

.service-card p {
  max-width: 24ch;
  margin: 0;
  font-family: "Source Serif 4", serif;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.7;
  opacity: 0.9;
}

.pricing-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 28px;
  align-items: stretch;
}

.pricing-grid > .price-card {
  grid-column: span 2;
}

.pricing-grid > .price-card:nth-child(4) {
  grid-column: 2 / span 2;
}

.pricing-grid > .price-card:nth-child(5) {
  grid-column: 4 / span 2;
}

.pricing-hero {
  width: 100vw;
  height: 520px;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  margin-top: 60px;
  margin-bottom: 80px;
  border-radius: 80px;
  overflow: hidden;
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
}

.pricing-hero__image {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center 24%;
}

.price-card {
  min-height: 480px;
  padding: 32px 28px 34px;
  border-radius: 38px;
  border: 1px solid rgba(0, 0, 0, 0.38);
  background: #0f2d1e;
  box-shadow: 0 18px 42px rgba(0, 0, 0, 0.18);
  color: #f6f5ee;
  display: flex;
  flex-direction: column;
  gap: 12px;
  transition: transform 220ms ease, border-color 220ms ease, box-shadow 220ms ease, background-color 220ms ease;
}

.pricing-grid > .price-card:nth-child(1),
.pricing-grid > .price-card:nth-child(4) {
  border-radius: 0 38px 0 38px;
}

.pricing-grid > .price-card:nth-child(2) {
  border-radius: 38px;
}

.pricing-grid > .price-card:nth-child(3),
.pricing-grid > .price-card:nth-child(5) {
  border-radius: 38px 0 38px 0;
}

.price-card--featured {
  border-color: rgba(0, 0, 0, 0.46);
  box-shadow: 0 20px 46px rgba(0, 0, 0, 0.2);
}

.price-card .eyebrow,
.price-card h3,
.price-card__price,
.price-card__list li {
  color: #f6f5ee;
}

.price-card .eyebrow {
  display: none;
  margin-bottom: 8px;
}

.price-card--featured .eyebrow {
  display: inline-flex;
  align-self: flex-start;
  margin-bottom: 10px;
  color: #d4af37;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}

.price-card h3 {
  margin: 0 0 12px;
  font-size: 1.22rem;
  line-height: 1.2;
  font-weight: 500;
  letter-spacing: 0.01em;
  max-width: 12ch;
}

.price-card__price {
  margin-top: 0;
  font-size: 1.12rem;
  line-height: 1.35;
  font-weight: 600;
  color: #ffffff;
}

.price-card__list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 10px;
}

.price-card__list li {
  position: relative;
  padding-left: 18px;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.86);
}

.price-card__list li::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0.72em;
  width: 6px;
  height: 6px;
  margin-right: 0;
  border-radius: 999px;
  background: #22B14C;
}

.price-card__divider {
  width: 90px;
  height: 3px;
  margin: 14px 0 10px;
  border-radius: 999px;
  background: #22B14C;
}

.price-card__list li::before {
  content: "•";
  margin-right: 10px;
  color: rgba(23, 56, 46, 0.72);
}

.price-card__list li {
  position: relative;
  padding-left: 20px;
  font-size: 1.04rem;
  font-weight: 400;
  line-height: 1.55;
}

.price-card__list li::before {
  content: "➤";
  position: absolute;
  left: 0;
  top: 0;
  width: auto;
  height: auto;
  color: #ffffff;
  background: transparent;
}

.price-card__list li {
  padding-left: 18px;
  font-size: 1rem;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.86);
}

.price-card__list li::before {
  content: "";
  top: 0.72em;
  width: 6px;
  height: 6px;
  color: transparent;
  background: #22B14C;
}

.price-card:hover {
  transform: translateY(-6px);
  border-color: rgba(0, 0, 0, 0.56);
  box-shadow: 0 28px 56px rgba(0, 0, 0, 0.22);
}

.price-card--featured:hover {
  border-color: rgba(0, 0, 0, 0.62);
}

.pricing-grid {
  gap: 32px;
}

.pricing-grid > .price-card,
.pricing-grid > .price-card:nth-child(1),
.pricing-grid > .price-card:nth-child(2),
.pricing-grid > .price-card:nth-child(3),
.pricing-grid > .price-card:nth-child(4),
.pricing-grid > .price-card:nth-child(5) {
  border-radius: 38px;
}

.price-card {
  min-height: 392px;
  padding: 32px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(145deg, #0F4A38, #0B352A);
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
  align-items: flex-start;
  gap: 0;
}

.price-card--featured {
  border-color: rgba(212, 175, 55, 0.45);
  background: linear-gradient(145deg, rgba(212, 175, 55, 0.12), rgba(15, 74, 56, 1) 35%, #0B352A);
  box-shadow: 0 28px 70px rgba(0, 0, 0, 0.28);
}

.price-card .eyebrow {
  display: inline-flex;
  align-self: flex-start;
  margin-bottom: 24px;
  color: #D4AF37;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.price-card h3 {
  margin: 0 0 18px;
  max-width: 12ch;
  font-size: 1.48rem;
  line-height: 1.15;
  font-weight: 600;
}

.price-card__list {
  gap: 12px;
}

.price-card__list li {
  padding-left: 18px;
  font-size: 1rem;
  line-height: 1.6;
  color: rgba(255, 255, 255, 0.86);
}

.price-card__list li::before {
  content: "";
  top: 0.72em;
  width: 7px;
  height: 7px;
  margin-right: 0;
  border-radius: 999px;
  color: transparent;
  background: #D4AF37;
}

.price-card__divider {
  width: 82px;
  height: 3px;
  margin: 28px 0 22px;
  background: #20D866;
}

.price-card__price {
  font-size: 1.35rem;
  line-height: 1.25;
  font-weight: 700;
}

.price-card:hover {
  transform: translateY(-6px);
  border-color: rgba(212, 175, 55, 0.35);
  box-shadow: 0 32px 72px rgba(0, 0, 0, 0.3);
}

.price-card--featured:hover {
  border-color: rgba(212, 175, 55, 0.45);
}

.pricing-note {
  max-width: 1000px;
  margin: 64px auto 120px;
  text-align: center;
}

.pricing-note p {
  margin: 0;
  color: rgba(247, 247, 243, 0.92);
  font-size: 1.18rem;
  font-weight: 400;
  line-height: 1.7;
}

.pricing-note p + p {
  margin-top: 48px;
}

.pricing-note__cta {
  margin-top: 48px;
  padding: 16px 40px;
  border-radius: 12px;
  font-weight: 600;
  box-shadow: 0 16px 32px rgba(18, 69, 55, 0.24);
}

.pricing-note__cta:hover {
  box-shadow: 0 22px 40px rgba(18, 69, 55, 0.3);
}

.news-showcase {
  max-width: 1180px;
  margin: 0 auto 64px;
  animation: fade-up 640ms ease both;
}

.news-carousel {
  min-height: 700px;
  border-radius: 36px;
  overflow: hidden;
  background: linear-gradient(180deg, #103225 0%, #0b271f 100%);
  box-shadow: 0 36px 80px rgba(5, 19, 14, 0.28);
}

.news-carousel :deep(.v-window__controls) {
  padding: 0 20px;
  z-index: 4;
}

.news-carousel :deep(.v-window__container),
.news-carousel :deep(.v-carousel-item) {
  min-height: 700px !important;
  height: 700px !important;
  overflow: hidden !important;
}

.news-carousel :deep(.v-window-item) {
  transition:
    transform 760ms cubic-bezier(0.22, 1, 0.36, 1),
    opacity 760ms cubic-bezier(0.22, 1, 0.36, 1) !important;
}

.news-carousel :deep(.v-carousel__controls) {
  position: absolute;
  inset: auto auto 16px 50% !important;
  right: auto !important;
  left: 50%;
  bottom: 16px;
  transform: translateX(-50%);
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  height: 48px;
  margin: 0;
  width: auto !important;
  min-width: 0 !important;
  max-width: max-content;
  padding: 0 16px;
  border-radius: 999px;
  background: rgba(8, 25, 20, 0.38);
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
  backdrop-filter: blur(18px);
}

.news-carousel :deep(.v-carousel__controls__item) {
  margin: 0;
}

.news-carousel :deep(.v-btn--icon.v-carousel__controls__item) {
  width: 9px;
  height: 9px;
  min-width: 9px;
  border-radius: 999px;
  opacity: 0.5;
  transform: scale(1);
  transition:
    transform 240ms ease,
    opacity 240ms ease,
    background-color 240ms ease,
    width 240ms ease;
}

.news-carousel :deep(.v-btn--icon.v-carousel__controls__item.v-btn--active) {
  opacity: 1;
  width: 28px;
  background: #d4af37;
  transform: scale(1.02);
}

.news-carousel__frame {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  min-height: 100%;
  padding: 0 0 72px;
  box-sizing: border-box;
  border-radius: inherit;
  background: linear-gradient(180deg, rgba(11, 39, 31, 0.92), rgba(7, 27, 21, 0.98));
}

.news-carousel__backdrop {
  position: absolute;
  inset: 0;
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  filter: blur(20px) saturate(1.08) brightness(0.72);
  transform: scale(1.06);
  opacity: 0.92;
}

.news-carousel__frame::after {
  content: "";
  position: absolute;
  inset: 0;
  background:
    linear-gradient(180deg, rgba(7, 24, 19, 0.14) 0%, rgba(7, 24, 19, 0.26) 100%),
    radial-gradient(circle at center, rgba(255, 255, 255, 0.02), transparent 58%);
  pointer-events: none;
}

.news-carousel__media {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  overflow: hidden;
}

.news-carousel__image {
  display: block;
  width: 100%;
  height: 100%;
  max-width: 100%;
  max-height: 100%;
  object-fit: cover;
  object-position: center;
  transform: scale(1.015);
  transition: transform 900ms cubic-bezier(0.22, 1, 0.36, 1), filter 420ms ease;
}

.news-carousel :deep(.v-window-item--active) .news-carousel__image {
  transform: scale(1.005);
}

.news-carousel__nav {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 52px;
  height: 52px;
  border: 1px solid rgba(255, 255, 255, 0.14);
  border-radius: 999px;
  background: rgba(248, 250, 248, 0.78);
  color: #103225;
  box-shadow: 0 14px 30px rgba(4, 16, 12, 0.18);
  backdrop-filter: blur(14px);
  transition:
    transform 220ms ease,
    background-color 220ms ease,
    border-color 220ms ease,
    box-shadow 220ms ease;
}

.news-carousel__nav:hover {
  transform: translateY(-1px) scale(1.02);
  background: rgba(255, 255, 255, 0.92);
  border-color: rgba(212, 175, 55, 0.34);
  box-shadow: 0 18px 36px rgba(4, 16, 12, 0.22);
}

.news-carousel :deep(.v-window__left),
.news-carousel :deep(.v-window__right) {
  top: 50%;
  transform: translateY(-50%);
}

.news-carousel :deep(.v-window__left) {
  left: 18px;
}

.news-carousel :deep(.v-window__right) {
  right: 18px;
}

.news-carousel__nav-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  height: 100%;
  font-size: 1.85rem;
  font-weight: 700;
  line-height: 1;
}

.news-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 28px;
}

.news-card {
  display: flex;
  flex-direction: column;
  min-height: 100%;
  overflow: hidden;
  border-radius: 24px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(180deg, rgba(18, 60, 52, 0.82), rgba(14, 49, 40, 0.9));
  box-shadow: 0 20px 48px rgba(0, 0, 0, 0.12);
  animation: fade-up 720ms ease both;
  transform: translateY(0);
  transition:
    transform 420ms cubic-bezier(0.22, 1, 0.36, 1),
    box-shadow 420ms ease,
    border-color 420ms ease,
    background 420ms ease;
}

.news-card__image {
  height: 210px;
  overflow: hidden;
}

.news-card:nth-child(2) {
  animation-delay: 80ms;
}

.news-card:nth-child(3) {
  animation-delay: 160ms;
}

.news-card__body {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  flex: 1;
  padding: 30px 30px 32px;
}

.news-card__date {
  margin-bottom: 18px;
  color: #d4af37;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}

.news-card h3 {
  margin: 0 0 16px;
  font-size: 1.32rem;
  font-weight: 500;
  line-height: 1.25;
  color: #ffffff;
}

.news-card p {
  margin: 0;
  color: rgba(255, 255, 255, 0.78);
  line-height: 1.7;
}

.news-card__link {
  position: relative;
  margin-top: auto;
  padding-top: 24px;
  color: #d4af37;
  text-decoration: none;
  font-weight: 700;
  transition: color 260ms ease, transform 260ms ease;
}

.news-card__link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -2px;
  width: 100%;
  height: 1px;
  background: currentColor;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
}

.news-card:hover {
  transform: translateY(-8px);
  border-color: rgba(212, 175, 55, 0.32);
  background: linear-gradient(180deg, rgba(20, 70, 58, 0.92), rgba(13, 55, 43, 0.96));
  box-shadow: 0 34px 78px rgba(0, 0, 0, 0.24);
}

.news-card:hover .news-card__image img {
  transform: scale(1.055);
  filter: saturate(1.06) contrast(1.02);
}

.news-card:hover .news-card__link {
  color: #20d866;
  transform: translateX(3px);
}

.news-card:hover .news-card__link::after {
  transform: scaleX(1);
}

.hero__line {
  display: inline;
}

@keyframes fade-up {
  from {
    opacity: 0;
    transform: translateY(18px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (prefers-reduced-motion: reduce) {
  .news-card,
  .news-card__image img,
  .news-card__link,
  .news-card__link::after {
    transition: none;
  }

  .news-card:hover,
  .news-card:hover .news-card__image img,
  .news-card:hover .news-card__link {
    transform: none;
  }
}

.contacts-layout {
  max-width: 1180px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1.1fr;
  border-radius: 32px;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.22);
  background: rgba(8, 31, 24, 0.88);
}

.contacts-panel {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 32px;
  padding: 42px 40px;
  background: #0f4a38;
}

.contacts-list {
  display: grid;
  gap: 14px;
}

.contacts-detail {
  display: grid;
  grid-template-columns: 52px minmax(0, 1fr);
  gap: 14px;
  align-items: flex-start;
  padding: 14px 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.04);
}

.contacts-detail__icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  border-radius: 14px;
  background: rgba(212, 175, 55, 0.12);
  color: #20D866;
  box-shadow: inset 0 0 0 1px rgba(212, 175, 55, 0.18);
}

.contacts-detail__icon svg {
  width: 20px;
  height: 20px;
  fill: currentColor;
}

.contacts-detail__label {
  display: inline-block;
  margin-bottom: 5px;
  color: rgba(255, 255, 255, 0.64);
  font-size: 0.74rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  text-transform: uppercase;
}

.contacts-detail__body p {
  margin: 0;
  color: #ffffff;
  line-height: 1.62;
  overflow-wrap: anywhere;
}

.contacts-detail__body p + p {
  margin-top: 4px;
}

.contacts-detail__body a {
  color: #ffffff;
  text-decoration: none;
}

.contacts-detail__body a:hover,
.contacts-detail__body a:focus-visible {
  color: #d4af37;
}

.contacts-panel__footer {
  display: grid;
  gap: 0;
  align-items: start;
}

.contacts-panel__cta {
  width: fit-content;
  min-width: 250px;
  justify-content: center;
  background: linear-gradient(180deg, #2f7a66, #276854);
  color: rgba(255, 255, 255, 0.94);
  border: 1px solid rgba(255, 255, 255, 0.08);
  box-shadow: 0 12px 28px rgba(7, 27, 21, 0.18);
}

.contacts-panel__cta:hover,
.contacts-panel__cta:focus-visible {
  background: linear-gradient(180deg, #36836e, #2b705b);
  box-shadow: 0 16px 32px rgba(7, 27, 21, 0.22);
  transform: translateY(-1px);
}

.contacts-map {
  position: relative;
  min-height: 100%;
  background: #0c281f;
}

.contacts-map iframe {
  display: block;
  width: 100%;
  height: 100%;
  min-height: 100%;
  border: 0;
  filter: saturate(0.72) contrast(1.08) brightness(0.88);
}

.contacts-card {
  display: none;
}

.footer {
  padding: 26px 24px 42px;
  text-align: center;
  color: rgba(247, 247, 243, 0.66);
  font-size: 0.86rem;
  line-height: 1.8;
}

.footer a {
  color: rgba(247, 247, 243, 0.82);
  text-decoration: none;
  transition: color 180ms ease;
}

.footer__socials {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 18px;
  margin-top: 14px;
}

.footer__social-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 30px;
  height: 30px;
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

@media (max-width: 1260px) {
  .pricing-grid {
    grid-template-columns: repeat(2, minmax(260px, 1fr));
  }

  .pricing-grid > .price-card,
  .pricing-grid > .price-card:nth-child(4),
  .pricing-grid > .price-card:nth-child(5) {
    grid-column: auto;
    border-radius: 38px;
  }
}

@media (max-width: 1040px) {
  .about-feature {
    grid-template-columns: 1fr;
  }

  .contacts-layout {
    grid-template-columns: minmax(0, 1fr);
  }

  .contacts-map {
    min-height: 420px;
  }

  .specialist-card {
    grid-template-columns: 1fr;
    gap: 28px;
    padding: 24px;
  }

  .specialist-card:first-child {
    border-radius: 0 56px 56px 0;
  }

  .specialist-card:last-child {
    border-radius: 56px 0 0 56px;
  }

  .about-feature {
    gap: 28px;
    justify-items: center;
    text-align: center;
    padding: 40px 24px;
    border-radius: 40px;
  }

  .about-feature__content {
    max-width: 100%;
  }

  .services-grid,
  .news-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .pricing-hero {
    height: 420px;
    border-radius: 56px;
  }

  .news-showcase {
    margin-bottom: 56px;
  }

  .news-carousel {
    border-radius: 32px;
    min-height: 560px;
  }

  .news-carousel :deep(.v-window__container),
  .news-carousel :deep(.v-carousel-item) {
    min-height: 560px !important;
    height: 560px !important;
  }
}

@media (max-width: 959px) {
  .topbar__inner {
    grid-template-columns: auto 1fr;
    min-height: 92px;
  }

  .brand__text span {
    display: none;
  }

  .specialists-grid,
  .services-grid,
  .pricing-grid {
    grid-template-columns: 1fr;
  }

  .hero {
    min-height: 620px;
  }

  .hero__inner {
    min-height: 620px;
    padding-top: 56px;
    padding-bottom: 52px;
  }

  .hero__content {
    max-width: 720px;
  }

  .hero h1 {
    font-size: clamp(3.1rem, 7vw, 4.9rem);
    line-height: 0.98;
  }

  .hero p {
    max-width: 34rem;
    font-size: 1.02rem;
  }

  .pricing-hero {
    margin-top: 48px;
    margin-bottom: 64px;
  }

  .pricing-note {
    margin-top: 84px;
    margin-bottom: 104px;
  }

  .pricing-note p {
    font-size: 1.05rem;
  }

  .news-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .contacts-panel {
    padding: 36px 32px;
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

  .hero {
    min-height: 540px;
  }

  .hero__inner {
    min-height: 540px;
    padding-top: 38px;
    padding-bottom: 40px;
  }

  .hero__content {
    max-width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .hero h1 {
    max-width: none;
    margin-inline: auto;
    font-size: clamp(1.9rem, 8vw, 2.65rem);
    line-height: 1.06;
    letter-spacing: -0.02em;
    text-wrap: balance;
    word-break: normal;
    overflow-wrap: normal;
    hyphens: none;
  }

  .hero p {
    max-width: 27rem;
    margin-inline: auto;
    font-size: 0.98rem;
    line-height: 1.65;
  }

  .btn,
  .mobile-toggle {
    width: 100%;
  }

  .hero__actions {
    flex-direction: column;
    gap: 12px;
  }

  .card,
  .contacts-layout {
    border-radius: 24px;
  }

  .specialist-card,
  .price-card {
    padding: 22px;
  }

  .contacts-panel {
    padding: 32px 24px;
    gap: 26px;
  }

  .contacts-detail {
    grid-template-columns: 46px minmax(0, 1fr);
    padding: 14px;
  }

  .contacts-panel__cta {
    width: 100%;
    min-width: 0;
  }

  .contacts-map {
    min-height: 320px;
  }

  .price-card {
    min-height: auto;
    padding: 26px 22px 28px;
    border-radius: 32px;
  }

  .specialist-card {
    border-radius: 28px;
  }

  .specialist-card__image {
    height: 320px;
    min-height: 320px;
    border-radius: 20px;
  }

  .specialist-card__image img {
    object-position: center 18%;
  }

  .pricing-hero {
    height: 280px;
    margin-top: 40px;
    margin-bottom: 56px;
    border-radius: 32px;
  }

  .pricing-note {
    margin-top: 72px;
    margin-bottom: 96px;
  }

  .pricing-note p {
    font-size: 0.98rem;
  }

  .pricing-note__cta {
    width: min(100%, 320px);
  }

  .news-grid {
    grid-template-columns: 1fr;
  }

  .news-showcase {
    margin-bottom: 48px;
  }

  .news-carousel {
    border-radius: 28px;
    min-height: 440px;
  }

  .news-carousel :deep(.v-window__container),
  .news-carousel :deep(.v-carousel-item) {
    min-height: 440px !important;
    height: 440px !important;
  }

  .news-carousel__frame {
    padding: 0 0 60px;
  }

  .news-carousel__image {
    object-fit: contain;
    transform: scale(1);
  }

  .news-carousel__nav {
    width: 42px;
    height: 42px;
  }

  .news-carousel :deep(.v-window__left) {
    left: 10px;
  }

  .news-carousel :deep(.v-window__right) {
    right: 10px;
  }

  .news-card__body {
    padding: 28px 24px 30px;
  }
}

@media (max-width: 479px) {
  .topbar__inner,
  .section,
  .hero__inner,
  .mobile-menu {
    padding-left: 16px;
    padding-right: 16px;
  }

  .hero {
    min-height: 500px;
  }

  .hero__inner {
    min-height: 500px;
    padding-top: 28px;
    padding-bottom: 34px;
  }

  .hero h1 {
    max-width: none;
    margin-inline: auto;
    font-size: clamp(1.56rem, 7vw, 1.94rem);
    line-height: 1.08;
    letter-spacing: -0.025em;
    text-wrap: balance;
    word-break: normal;
    overflow-wrap: normal;
    hyphens: none;
  }

  .hero__line--mobile {
    display: block;
    width: fit-content;
    max-width: 100%;
    margin-inline: auto;
    text-align: center;
    white-space: nowrap;
  }

  .hero p {
    max-width: 22rem;
    margin-inline: auto;
    font-size: 0.92rem;
    line-height: 1.6;
  }

  .hero__actions {
    gap: 10px;
  }

  .section {
    padding-top: 60px;
    padding-bottom: 0;
  }

  .section--last {
    padding-bottom: 68px;
  }

  .section__intro {
    margin-bottom: 28px;
  }

  .section__intro h2 {
    font-size: clamp(1.72rem, 8vw, 2.2rem);
  }

  .section__intro p {
    font-size: 0.96rem;
    line-height: 1.7;
  }

  .about-feature {
    padding: 24px 18px;
    gap: 22px;
    border-radius: 28px;
  }

  .specialist-card,
  .price-card {
    padding: 18px;
    border-radius: 22px;
  }

  .specialist-card__image {
    height: 280px;
    min-height: 280px;
  }

  .specialist-card__image img {
    object-position: center 16%;
  }

  .service-card__body {
    padding: 18px 18px 22px;
  }

  .service-card h3,
  .price-card h3 {
    font-size: 1.45rem;
    line-height: 1.18;
  }

  .pricing-hero {
    height: 240px;
    margin-bottom: 44px;
    border-radius: 24px;
  }

  .pricing-note {
    margin-top: 56px;
    margin-bottom: 72px;
  }

  .pricing-note__cta,
  .contacts-panel__cta {
    width: 100%;
    min-width: 0;
  }

  .news-carousel {
    border-radius: 24px;
    min-height: 400px;
  }

  .news-carousel :deep(.v-window__container),
  .news-carousel :deep(.v-carousel-item) {
    min-height: 400px !important;
    height: 400px !important;
  }

  .news-carousel__nav {
    width: 38px;
    height: 38px;
  }

  .news-card__body {
    padding: 22px 18px 24px;
  }

  .contacts-layout,
  .contacts-panel,
  .card {
    border-radius: 22px;
  }

  .contacts-panel {
    padding: 24px 18px;
    gap: 20px;
  }

  .contacts-detail {
    grid-template-columns: 42px minmax(0, 1fr);
    gap: 10px;
    padding: 12px;
  }

  .contacts-detail__label {
    font-size: 0.76rem;
  }

  .contacts-detail__body p {
    font-size: 0.95rem;
    line-height: 1.55;
  }
}
</style>


