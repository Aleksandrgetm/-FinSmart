<script setup>
const props = defineProps({
  routes: {
    type: Object,
    default: () => ({}),
  },
})
</script>

<template>
  <v-app>
    <div class="privacy-shell">
      <main class="privacy-page">
        <section class="privacy-hero">
          <div class="privacy-hero__eyebrow">FinSmart</div>
          <h1>Priv&#257;tuma politika un s&#299;kdat&#326;u pazi&#326;ojums</h1>
          <p>
            SIA E&amp;I FinSmart r&#363;p&#275;jas par J&#363;su personas datu aizsardz&#299;bu un caursp&#299;d&#299;gu
            inform&#275;&#353;anu par to, k&#257; tiek izmantota m&#363;su m&#257;jaslapa.
          </p>
          <a :href="props.routes.home ?? '/'" class="privacy-back">Atpaka&#316; uz s&#257;kumu</a>
        </section>

        <section class="privacy-grid">
          <article class="privacy-card">
            <div class="privacy-card__label">Priv&#257;tuma politika</div>
            <h2>1. P&#257;rzinis</h2>
            <p>
              Personas datu p&#257;rzinis ir SIA E&amp;I FinSmart, re&#291;. Nr. 40203668380,
              adrese: Robe&#382;u iela 5&ndash;21, Ulbroka, Stopi&#326;u pag., Ropa&#382;u nov., LV&ndash;2130,
              e-pasts: <a href="mailto:info@finsmart.lv">info@finsmart.lv</a>.
            </p>

            <h2>2. K&#257;dus datus m&#275;s varam apstr&#257;d&#257;t</h2>
            <p>
              M&#275;s varam apstr&#257;d&#257;t inform&#257;ciju, ko J&#363;s mums sniedzat, sazinoties ar mums,
              piem&#275;ram, v&#257;rdu, e-pasta adresi, t&#257;lru&#326;a numuru, uz&#326;&#275;muma inform&#257;ciju
              un citu sazi&#326;ai vai pakalpojuma snieg&#353;anai nepiecie&#353;amo saturu.
            </p>

            <h2>3. Datu apstr&#257;des m&#275;r&#311;i</h2>
            <ul>
              <li>lai atbild&#275;tu uz piepras&#299;jumiem un nodro&#353;in&#257;tu sazi&#326;u;</li>
              <li>lai sniegtu gr&#257;matved&#299;bas pakalpojumus un konsult&#257;cijas;</li>
              <li>lai izpild&#299;tu normat&#299;vo aktu pras&#299;bas;</li>
              <li>lai uzlabotu m&#363;su m&#257;jaslapas darb&#299;bu un lieto&#353;anas pieredzi.</li>
            </ul>

            <h2>4. Tiesiskais pamats</h2>
            <p>
              Dati tiek apstr&#257;d&#257;ti, pamatojoties uz J&#363;su piekri&#353;anu, l&#299;guma izpildi,
              juridisku pien&#257;kumu izpildi vai m&#363;su le&#291;it&#299;maj&#257;m interes&#275;m nodro&#353;in&#257;t
              kvalitat&#299;vu un dro&#353;u sazi&#326;u.
            </p>

            <h2>5. Datu glab&#257;&#353;anas termi&#326;&#353;</h2>
            <p>
              Personas dati tiek glab&#257;ti tikai tik ilgi, cik tas nepiecie&#353;ams attiec&#299;gajam m&#275;r&#311;im,
              l&#299;gumsaist&#299;bu izpildei vai normat&#299;vo aktu pras&#299;b&#257;m.
            </p>

            <h2>6. J&#363;su ties&#299;bas</h2>
            <p>
              Jums ir ties&#299;bas piepras&#299;t piek&#316;uvi saviem datiem, to labojumu vai dz&#275;&#353;anu,
              apstr&#257;des ierobe&#382;o&#353;anu, iebilst pret apstr&#257;di, k&#257; ar&#299; atsaukt piekri&#353;anu,
              ja apstr&#257;de balst&#257;s uz to.
            </p>
          </article>

          <article class="privacy-card" id="cookies">
            <div class="privacy-card__label">S&#299;kdat&#326;u pazi&#326;ojums</div>
            <h2>1. Kas ir s&#299;kdatnes</h2>
            <p>
              S&#299;kdatnes ir nelieli teksta faili, kas tiek saglab&#257;ti J&#363;su ier&#299;c&#275;, kad apmekl&#275;jat
              m&#257;jaslapu. T&#257;s pal&#299;dz nodro&#353;in&#257;t vietnes darb&#299;bu un uzlabot lieto&#353;anas pieredzi.
            </p>

            <h2>2. K&#257;das s&#299;kdatnes var tikt izmantotas</h2>
            <ul>
              <li>nepiecie&#353;am&#257;s s&#299;kdatnes vietnes pamatfunkciju nodro&#353;in&#257;&#353;anai;</li>
              <li>anal&#299;tisk&#257;s s&#299;kdatnes, lai saprastu, k&#257; apmekl&#275;t&#257;ji lieto vietni;</li>
              <li>funkcion&#257;l&#257;s s&#299;kdatnes lietot&#257;ja izv&#275;&#316;&#326;u saglab&#257;&#353;anai.</li>
            </ul>

            <h2>3. S&#299;kdat&#326;u p&#257;rvald&#299;ba</h2>
            <p>
              J&#363;s varat kontrol&#275;t un dz&#275;st s&#299;kdatnes savas p&#257;rl&#363;kprogrammas iestat&#299;jumos.
              Tom&#275;r da&#382;u s&#299;kdat&#326;u atsp&#275;jo&#353;ana var ietekm&#275;t m&#257;jaslapas darb&#299;bu.
            </p>

            <h2>4. Tre&#353;o pu&#353;u pakalpojumi</h2>
            <p>
              Atsevi&#353;&#311;os gad&#299;jumos m&#257;jaslap&#257; var tikt izmantoti tre&#353;o pu&#353;u risin&#257;jumi,
              piem&#275;ram, kar&#353;u vai anal&#299;tikas pakalpojumi, kuri var izvietot savas s&#299;kdatnes saska&#326;&#257;
              ar savu priv&#257;tuma politiku.
            </p>

            <h2>5. Kontakti jaut&#257;jumu gad&#299;jum&#257;</h2>
            <p>
              Ja Jums ir jaut&#257;jumi par personas datu apstr&#257;di vai s&#299;kdat&#326;u izmanto&#353;anu,
              l&#363;dzam sazin&#257;ties ar mums pa e-pastu
              <a href="mailto:info@finsmart.lv">info@finsmart.lv</a>.
            </p>
          </article>
        </section>
      </main>
    </div>
  </v-app>
</template>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap");

.privacy-shell {
  min-height: 100vh;
  background:
    radial-gradient(circle at top, rgba(32, 216, 102, 0.1), transparent 28%),
    linear-gradient(180deg, #103225 0%, #0b271c 100%);
  color: #f7f7f3;
  font-family: "Plus Jakarta Sans", sans-serif;
}

.privacy-page {
  width: min(1180px, calc(100% - 48px));
  margin: 0 auto;
  padding: 56px 0 72px;
}

.privacy-hero {
  margin-bottom: 28px;
  padding: 40px;
  border-radius: 32px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(145deg, rgba(15, 74, 56, 0.94), rgba(11, 53, 42, 0.98));
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.22);
}

.privacy-hero__eyebrow,
.privacy-card__label {
  display: inline-flex;
  margin-bottom: 14px;
  color: #d4af37;
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.18em;
  text-transform: uppercase;
}

.privacy-hero h1 {
  margin: 0 0 18px;
  font-size: clamp(2rem, 4vw, 3.3rem);
  line-height: 1.06;
  letter-spacing: -0.04em;
}

.privacy-hero p {
  max-width: 62ch;
  margin: 0;
  color: rgba(255, 255, 255, 0.8);
  line-height: 1.7;
}

.privacy-back {
  display: inline-flex;
  margin-top: 24px;
  color: #ffffff;
  text-decoration: none;
  font-weight: 600;
}

.privacy-back:hover,
.privacy-back:focus-visible {
  color: #d4af37;
}

.privacy-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 24px;
}

.privacy-card {
  padding: 32px;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(180deg, rgba(18, 60, 52, 0.86), rgba(12, 43, 35, 0.94));
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.18);
}

.privacy-card h2 {
  margin: 0 0 12px;
  font-size: 1.14rem;
  line-height: 1.4;
}

.privacy-card p,
.privacy-card li {
  color: rgba(255, 255, 255, 0.84);
  line-height: 1.72;
}

.privacy-card p {
  margin: 0 0 24px;
}

.privacy-card ul {
  margin: 0 0 24px;
  padding-left: 20px;
}

.privacy-card a {
  color: #d4af37;
  text-decoration: none;
}

.privacy-card a:hover,
.privacy-card a:focus-visible {
  color: #ffffff;
}

@media (max-width: 900px) {
  .privacy-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 767px) {
  .privacy-page {
    width: min(100% - 36px, 1180px);
    padding: 32px 0 48px;
  }

  .privacy-hero,
  .privacy-card {
    padding: 24px;
    border-radius: 24px;
  }
}
</style>
