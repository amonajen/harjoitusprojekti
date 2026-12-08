# Projektisuunnitelma: Finance Tracker

## Hyväksytty aiheen kuvaus

### 1. Idea

Haluan kehittää Finance Tracker -verkkosovelluksen henkilökohtaisen talouden seurantaan, jossa on yksinkertainen, minimalistinen ja käyttäjäystävällinen käyttöliittymä. Sovelluksen avulla käyttäjät voivat kirjata tuloja ja menoja, luokitella niitä kategorioihin, määrittää toistuvia tapahtumia sekä tarkastella taloudellisia tilastoja. Sovellus on tarkoitettu ihmisille, jotka haluavat seurata menojaan ja ymmärtää paremmin omaa taloudellista tilannettaan ilman, että heidän tarvitsee opetella käyttämään monimutkaisia ja liian monilla ominaisuuksilla varustettuja taloussovelluksia.

Idea syntyi omasta tarpeestani, sillä huomasin, ettei ole helppoa löytää ilmaista ja mainoksetonta sovellusta, jossa yhdistyvät helppokäyttöisyys, riittävät ominaisuudet ja tyylikäs minimalistinen käyttöliittymä. Tavoitteeni on luoda sovellus, joka yhdistää nämä ominaisuudet ja tekee henkilökohtaisen talouden päivittäisestä seurannasta helppoa ja miellyttävää.

### 2. Tekniikka

- HTML: verkkosivujen rakenne.
- CSS: käyttöliittymän ulkoasu ja responsiivinen suunnittelu.
- JavaScript: käyttöliittymän interaktiivisuus.
- PHP: palvelinpuolen logiikka, tietojen käsittely ja tietokantayhteys.
- SQL: tietokantakyselyt.
- MariaDB: relaatiotietokannan hallintajärjestelmä.
- XAMPP: paikallinen kehitys- ja testausympäristö.

### 3. Tietovarasto

Tiedot tallennetaan MariaDB-relaatiotietokantaan. Paikallisena kehitysympäristönä käytetään XAMPPia ja tietokannan hallintaan phpMyAdminia. Sovellus kommunikoi tietokannan kanssa PHP:n ja SQL-kyselyiden avulla.

Tietokantaan tallennetaan:

- taloustapahtumat (tulot ja menot);
- tapahtumien rahamäärät;
- tulojen ja menojen kategoriat;
- tapahtumien päivämäärät;
- tapahtumien nimet;
- toistuvien tapahtumien asetukset: aloituspäivämäärä, toistuvuus ja seuraavan tapahtuman päivämäärä;
- kuukausibudjetit.

#### Valinnan perustelu

Valitsin MySQL-tietokannan (XAMPPissa MariaDB), koska sovelluksen tiedot liittyvät toisiinsa: jokainen tapahtuma kuuluu kategoriaan, toistosäännöistä syntyy uusia tapahtumia ja budjetit kohdistuvat kuukausiin. Relaatiotietokannassa nämä yhteydet määritellään viiteavaimilla, ja tiedot pysyvät eheinä. Saldo, tulojen ja menojen summat sekä suodatus päivämäärän, kategorian ja tyypin mukaan lasketaan suoraan SQL-kyselyillä. MariaDB on valmiina XAMPPissa, sitä voi hallita phpMyAdminilla, ja PHP käyttää sitä mysqli-laajennuksen kautta, jossa on valmistellut kyselyt SQL-injektioiden estämiseen. Myös SQLite sopisi, mutta MariaDB on jo asennettu XAMPPin mukana. JSON- tai CSV-tiedosto ei sovi, koska suodatukset, summat ja tietojen väliset yhteydet pitäisi ohjelmoida itse.

### 4. Toiminnot tärkeysjärjestyksessä

| Prioriteetti | Toiminto |
|---|---|
| Must | Tulojen ja menojen lisääminen, muokkaaminen ja poistaminen. |
| Must | Taloustapahtumien luokittelu kategorioihin. |
| Must | Saldon sekä tulojen ja menojen kokonaissummien automaattinen laskeminen ja näyttäminen. |
| Should | Tapahtumahistorian tarkastelu ja suodattaminen päivämäärän, kategorian ja tapahtumatyypin perusteella. |
| Could | Taloudellisten tilastojen visualisointi kuvaajien ja kaavioiden avulla. |
| Could | Kuukausibudjetin asettaminen ja sen toteutumisen seuranta. |
| Could | Toistuvat tulot ja menot: aloituspäivämäärä ja toistuvuus (viikoittain, kuukausittain tai vuosittain). Erääntyneet tapahtumat lisätään automaattisesti, kun sivu avataan. |

Toistuvat tapahtumat ovat viimeisenä, koska ne ovat teknisesti vaikein osa.

### 5. Käyttäjätarinat

- Käyttäjänä haluan lisätä, muokata ja poistaa tuloja ja menoja, jotta voin pitää henkilökohtaisen talouteni tiedot ajan tasalla.
- Käyttäjänä haluan luokitella taloustapahtumia kategorioihin ja suodattaa niitä, jotta ymmärrän paremmin, mihin rahani kuluvat.
- Käyttäjänä haluan nähdä saldoni sekä tulojeni ja menojeni kokonaissummat, jotta ymmärrän oman taloudellisen tilanteeni.
- Käyttäjänä haluan määrittää taloustapahtumien automaattisen toistumisen haluamani päivämäärän ja toistuvuuden perusteella, jotta minun ei tarvitse kirjata säännöllisiä tuloja ja menoja manuaalisesti.
- Käyttäjänä haluan tarkastella taloudellisia tilastoja kuvaajien ja kaavioiden avulla sekä seurata kuukausibudjettiani, jotta voin hallita henkilökohtaista talouttani tehokkaammin.

### 6. Tehdyt päätökset aiheen hyväksymisen jälkeen 7.12.2026

- **Kirjautuminen:** sovellus toimii ilman kirjautumista. Käyttäjiä on yksi, ja näin aikaa jää ydintoiminnoille.
- **Kategoriat:** valmis lista tietokannassa. Käyttäjä ei lisää omia kategorioita.
- **Toistuvat tapahtumat:** kun sivu avataan, sovellus lisää erääntyneet tapahtumat ja siirtää seuraavan tapahtuman päivämäärää eteenpäin.
- Toistuvat tapahtumat siirrettiin Should-ryhmästä Could-ryhmään, ja ne tehdään aivan viimeisenä, koska ne ovat teknisesti vaikeimpia.
- Toistuvien tapahtumien toteutus: kun sivu avataan, lisätään tapahtumat, joiden ajankohta on tullut.
- Kaavio ja kuukausibudjetti on jaettu kahdeksi erilliseksi Could-riviksi.
- Sovellus toimii ilman kirjautumista, ja kategoriat ovat valmis lista tietokannassa.
- Osiosta 3 poistettiin tapahtumien kuvaukset: suunnittelun aikana päätettiin, että nimi riittää.

---

## 7. Toimintalogiikka

Sovellus koostuu yhdestä pääsivusta ja PHP-tiedostoista, jotka käsittelevät lomakkeet. Kaikki tietojen muutokset tehdään samalla tavalla: lomake lähetetään POST-metodilla, PHP tallentaa tiedot ja ohjaa selaimen takaisin pääsivulle. Siksi sivun päivittäminen ei lähetä lomaketta uudelleen.

Käyttöliittymä on englanninkielinen, joten painikkeiden ja viestien nimet ovat alla englanniksi.

### 7.1 Tapahtuman lisääminen (Must)

1. Käyttäjä painaa pääsivulla ”− Expense” (meno) tai ”+ Income” (tulo).
2. JavaScript avaa ponnahdusikkunan, jossa on lomake. Tapahtuman tyyppi, meno tai tulo, tallennetaan lomakkeen piilokenttään: käyttäjä ei näe sitä, mutta se lähetetään muiden kenttien mukana. Kategorialistassa ovat vain tämän tyypin kategoriat, ja päivämäärä on oletuksena tämä päivä.
3. Käyttäjä syöttää summan, valitsee kategorian, kirjoittaa nimen, vaihtaa tarvittaessa päivämäärän ja painaa Save.
4. Selain tarkistaa kentät: kaikki on täytetty, summa on vähintään 0,01 ja päivämäärä ei ole tämän päivän jälkeen.
5. Lomake lähetetään POST-metodilla PHP:lle.
6. PHP tarkistaa tiedot uudelleen: nimi ei ole tyhjä eikä yli 100 merkkiä pitkä, summa on nollaa suurempi luku, päivämäärä on oikea eikä ole tämän päivän jälkeen, kategoria on olemassa ja sen tyyppi vastaa lomakkeen tyyppiä.
7. Jos löytyy virhe, tapahtumaa ei tallenneta. PHP palauttaa käyttäjän pääsivulle, ja sivun yläreunaan tulee virheilmoitus (esimerkiksi ”Not saved: amount must be greater than 0.”).
8. Jos virheitä ei ole, PHP tallentaa tapahtuman tietokantaan valmistellulla kyselyllä.
9. PHP ohjaa pääsivulle, tallennetun tapahtuman kuukauteen. Lista, summat ja saldo ovat jo päivittyneet.

### 7.2 Tapahtuman muokkaaminen (Must)

1. Käyttäjä painaa tapahtuman rivillä kynäkuvaketta.
2. JavaScript avaa saman lomakkeen valmiiksi täytettynä tämän tapahtuman tiedoilla ja lisää piilokentän, jossa on tapahtuman numero. Kategorialistassa ovat vain saman tyypin kategoriat: tuloa ei voi muuttaa menoksi. Jos tyyppi on väärä, tapahtuma poistetaan ja luodaan uudelleen.
3. Kun käyttäjä painaa Save, tehdään samat tarkistukset kuin kohdassa 7.1.
4. PHP päivittää tietueen tietokannassa.
5. PHP ohjaa pääsivulle.

### 7.3 Tapahtuman poistaminen (Must)

1. Käyttäjä painaa tapahtuman rivillä roskakorikuvaketta.
2. JavaScript kysyy vahvistuksen: ”Delete Apartment rent?”. Jos käyttäjä painaa Cancel, mitään ei tapahdu.
3. Vahvistuksen jälkeen tapahtuman numero lähetetään PHP:lle POST-metodilla. Roskakori on lomakkeen painike eikä tavallinen linkki: tiedot eivät saa muuttua pelkästä linkin avaamisesta.
4. PHP poistaa tietueen tietokannasta.
5. PHP ohjaa pääsivulle.

### 7.4 Luokittelu kategorioihin (Must)

1. Kategoriat on tallennettu tietokantaan valmiiksi (12 kpl). Käyttäjä ei lisää eikä muuta niitä.
2. Jokaisella kategorialla on tyyppi: tulo tai meno. Tapahtuman tyyppi määräytyy sen kategoriasta, eikä sitä tallenneta erikseen.
3. Kun pääsivu latautuu, PHP hakee kategoriat tietokannasta ja tulostaa ne lomakkeeseen. Kun lomake avataan, JavaScript jättää listaan vain oikean tyypin kategoriat. Kategoriat ovat numerojärjestyksessä, joten Other on kunkin ryhmän viimeisenä.
4. Tallennettaessa PHP tarkistaa, että kategoria on olemassa ja sopii tyyppiin.
5. Tapahtumalistassa jokaisella rivillä on kategorian kuvake kategorian värisessä ympyrässä.

### 7.5 Saldo ja summat (Must)

1. Valittu kuukausi välitetään sivun osoitteessa, esimerkiksi `index.php?month=2026-12`. Ilman parametria näytetään kuluva kuukausi. Yläreunan nuolet ‹ › vaihtavat kuukautta, eikä kuluvaa kuukautta pidemmälle voi siirtyä. Itse kuukausivalitsin kuuluu Should-ryhmään (ks. 7.6): ennen sitä näytetään kuluva kuukausi.
2. Joka kerta kun pääsivu latautuu, PHP laskee kolme lukua:
   - **Balance:** kaikki tulot miinus kaikki menot kirjausten alusta valitun kuukauden viimeiseen päivään. Jos selataan taaksepäin marraskuuhun, saldo näyttää, paljonko rahaa oli 30. marraskuuta (käytetään kuukauden viimeistä päivää).
   - **Income:** valitun kuukauden tulojen summa.
   - **Expenses:** valitun kuukauden menojen summa.
3. Saldoa ei tallenneta mihinkään, vaan se lasketaan joka kerta uudelleen tapahtumista. Siksi se on aina oikein: sitä ei tarvitse laskea uudelleen jokaisen lisäyksen, muutoksen ja poiston jälkeen.
4. Tilin alkusaldoa ei huomioida: saldo näyttää rahan liikkeet kirjausten alusta.

### 7.6 Historia ja suodattimet (Should)

1. Transactions-lista näyttää valitun kuukauden tapahtumat, uusimmat ylimpänä.
2. Päivämääräsuodatin toteutetaan kohdan 7.5 kuukausivalitsimella: lista näyttää vain valitun kuukauden tapahtumat. Erillistä ”mistä mihin” -päivämäärävalintaa ei ole.
3. Transactions-otsikon vieressä oleva suodatinkuvake avaa paneelin: tyyppi (All, Income, Expenses) ja kategoria.
4. Suodatin välitetään sivun osoitteessa samalla tavalla kuin kuukausi, ja PHP hakee tietokannasta vain sopivat tapahtumat.
5. Kun suodatin on päällä, kuvakkeen vieressä näkyy merkki, esimerkiksi ”Food ×”. Rasti poistaa suodattimen.

### 7.7 Could-toiminnot (lyhyesti)

**Toistuvat tapahtumat.**
1. Lomakkeessa on Repeat-valintaruutu. Jos se on valittu, käyttäjä valitsee jakson: weekly, monthly tai yearly. Tapahtuman päivämäärästä tulee aloituspäivämäärä.
2. Tallennettaessa PHP luo tapahtuman ja toistosäännön. Säännössä on seuraavan toiston päivämäärä. Tapahtumaan tallennetaan, mikä sääntö sen loi, ja listassa se on merkitty kuvakkeella ↻.
3. Joka kerta kun pääsivu avataan, PHP tarkistaa aktiiviset säännöt: niin kauan kuin seuraavan toiston päivämäärä ei ole tämän päivän jälkeen, lisätään tapahtuma ja päivämäärä siirretään seuraavaan jaksoon. Näin lisätään kaikki väliin jääneet toistot, vaikka sovellusta ei olisi avattu pitkään aikaan.
4. Päivän numero otetaan aloituspäivämäärästä. Jos kuukaudessa ei ole sellaista päivää (esimerkiksi 31. helmikuuta), tapahtuma lisätään kuukauden viimeiselle päivälle.
5. Jos ↻-merkittyä tapahtumaa muutetaan, uusi nimi, summa ja kategoria tallennetaan sekä tähän tapahtumaan että sääntöön. Jo lisättyjä tapahtumia ei muuteta.
6. Toiston voi lopettaa avaamalla tapahtuman kynällä ja poistamalla Repeat-valinnan. Sääntö muuttuu passiiviseksi, ja aiemmat tapahtumat jäävät.

**Menokaavio.** Valitun kuukauden menojen rengaskaavio kategorioittain ja selite summineen. Tiedot saadaan yhdellä kyselyllä, joka laskee menot yhteen kategorioittain.

**Kuukausibudjetti.** Jokaisella kuukaudella on oma budjettisumma. Budget-kortti näyttää kuukauden menot, budjetin, edistymispalkin ja jäljellä olevan summan (”€343.60 left”). Jos budjettia ei ole asetettu, kortti ehdottaa sen asettamista (Set budget). Jos menot ylittävät budjetin, palkki muuttuu punaiseksi ja näytetään teksti ”Over budget by €156.40”: ylitys kerrotaan tekstillä eikä pelkästään värillä.

### 7.8 Erikoistilanteet

- Jos valitulla kuukaudella ei ole tapahtumia, tulot ja menot ovat €0.00 ja listan tilalla näkyy ”No transactions this month.”.
- Jos suodatin ei löydä mitään, näkyy ”No transactions match the filter.”.
- Jos PHP löytää virheen tiedoista, tapahtumaa ei tallenneta ja sivun yläreunaan tulee virheilmoitus. Syötettyjä tietoja ei säilytetä, vaan lomake täytetään uudelleen.
- Tapahtuman päivämäärä ei voi olla tämän päivän jälkeen. Tämä tarkistetaan sekä lomakkeessa että PHP:ssä.
- Summa on aina positiivinen. Kategoria määrää, onko kyse tulosta vai menosta.
- Kaikki kyselyt, joissa on käyttäjän tietoja, tehdään mysqli:n valmistelluilla kyselyillä. Kaikki sivulle tulostettava kulkee `htmlspecialchars()`-funktion kautta, jotta syötetty teksti ei muutu HTML-koodiksi.

---

## 8. Tietokannan rakenne

Neljä taulua. Käyttäjätaulua ei ole, koska sovellus toimii ilman kirjautumista. Taulujen luonti ja kategorioiden alkutiedot tulevat tiedostoon `sql/tietokanta.sql`.

### categories (kategoriat)

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | Kategorian numero |
| name | VARCHAR(50), NOT NULL | Nimi: Food, Salary... |
| type | ENUM('income', 'expense'), NOT NULL | Tulo tai meno |
| icon | VARCHAR(30), NOT NULL | Kuvakkeen nimi Material Symbols -kirjastossa, esimerkiksi `restaurant` |
| color | CHAR(7), NOT NULL | Kuvakkeen ympyrän väri, esimerkiksi `#bd8482` |

Alkutiedot:

| Menot (expense) | Tulot (income) |
|---|---|
| Food | Salary |
| Housing | Benefits |
| Transport | Gifts |
| Health | Other |
| Shopping | |
| Entertainment | |
| Bills & Subscriptions | |
| Other | |

Kummallakin tyypillä on Other-kategoria tilanteisiin, joihin mikään muu ei sovi. Kaksi Other-nimistä kategoriaa erottuvat toisistaan numeron ja tyypin perusteella.

### transactions (tapahtumat)

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | Tapahtuman numero, tarvitaan muokkaamiseen ja poistamiseen |
| name | VARCHAR(100), NOT NULL | Nimi, esimerkiksi ”Grocery market” |
| amount | DECIMAL(10,2), NOT NULL | Summa, aina positiivinen |
| date | DATE, NOT NULL | Tapahtuman päivämäärä |
| category_id | INT, NOT NULL, FOREIGN KEY → categories.id | Kategoria, josta myös tyyppi määräytyy |
| recurring_id | INT, NULL, FOREIGN KEY → recurring.id | Toistosääntö, jos tapahtuma on sen luoma (Could) |

Rahasummille valittiin tyyppi DECIMAL(10,2): summat lasketaan sentilleen oikein. Liukulukutyyppi FLOAT aiheuttaa pyöristysvirheitä.

### recurring (toistosäännöt, Could)

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | Säännön numero |
| name | VARCHAR(100), NOT NULL | Tulevien tapahtumien nimi |
| amount | DECIMAL(10,2), NOT NULL | Tulevien tapahtumien summa |
| category_id | INT, NOT NULL, FOREIGN KEY → categories.id | Tulevien tapahtumien kategoria |
| frequency | ENUM('weekly', 'monthly', 'yearly'), NOT NULL | Kuinka usein toistetaan |
| start_date | DATE, NOT NULL | Mistä päivästä alkaen; siitä otetaan päivän numero |
| next_date | DATE, NOT NULL | Milloin seuraava tapahtuma lisätään |
| active | BOOLEAN, NOT NULL, DEFAULT 1 | 0, jos toisto on lopetettu |

### budgets (kuukausibudjetit, Could)

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, AUTO_INCREMENT, PRIMARY KEY | Tietueen numero |
| month | CHAR(7), NOT NULL, UNIQUE | Kuukausi muodossa `2026-12`, yksi budjetti kuukaudessa |
| amount | DECIMAL(10,2), NOT NULL | Budjetin summa |

### Taulujen väliset yhteydet

- Jokainen tapahtuma kuuluu yhteen kategoriaan: transactions-taulun category_id-kentässä on kategorian numero. Yhdessä kategoriassa voi olla monta tapahtumaa.
- Jos tapahtuman on luonut toistosääntö, recurring_id-kentässä on tämän säännön numero. Tavallisella tapahtumalla kenttä on tyhjä.
- Myös toistosääntö kuuluu yhteen kategoriaan oman category_id-kenttänsä kautta.
- budgets-taulu ei liity muihin tauluihin: budjetti koskee kuukautta eikä yksittäistä tapahtumaa.

---

## 9. Käyttöliittymän kuvaus

### Yleinen rakenne

- Yksi sivu, ei sivupalkkia eikä erillisiä osioita.
- Tietokoneella kaksi saraketta: vasemmalla saldo ja tapahtumalista, oikealla kaavio ja budjetti. Puhelimella sarakkeet ovat allekkain yhdessä sarakkeessa.
- Oikeassa sarakkeessa on vain Could-toimintoja. Jos yhtäkään niistä ei tehdä, sivusta tulee yksisarakkeinen.
- Tumma teema, englanninkielinen käyttöliittymä. Fontti on Manrope ja kuvakkeet Material Symbols Rounded -kirjastosta. Molemmat ladataan Google Fontsista.

### Yläosa

Sovelluksen nimen sijaan ylhäällä on valittu kuukausi nuolineen: ”‹ December 2026 ›”. Oikea nuoli ei ole käytössä, kun kuluva kuukausi on auki.

### Vasen sarake

**Summary-kortti**
- Balance: iso summa, saldo valitun kuukauden lopussa.
- Income (vihreällä) ja Expenses: valitun kuukauden summat.
- Painikkeet ”− Expense” ja ”+ Income”.

**Transactions-kortti**
- Otsikko Transactions, vieressä suodatinkuvake ja, jos suodatin on päällä, merkki kuten ”Food ×”.
- Suodatinpaneeli (avautuu kuvakkeesta): tyyppi All, Income, Expenses ja kategorialista.
- Tapahtumarivi: pyöreä kategoriakuvake (kategorian värinen ympyrä, tuloilla vihreä), nimi, päivämäärä, ↻-kuvake toistuvilla tapahtumilla, summa (tulot vihreällä ja +-merkillä, menot −-merkillä), kynä ja roskakori.
- Jos tapahtumia ei ole: ”No transactions this month.”.

### Oikea sarake (Could)

- **Expenses by category:** kuukauden menojen rengaskaavio, keskellä kokonaissumma, alla selite: kuvake, kategoria, summa.
- **Budget:** kuukauden menot ja budjetti (”€1,156.40 of €1,500.00”), edistymispalkki, jäljellä oleva summa tai teksti ylityksestä, Edit-painike. Jos budjettia ei ole asetettu: ”No budget set for December.” ja Set budget -painike.

### Ponnahdusikkunan lomake

- Otsikko: New expense, New income, Edit expense tai Edit income.
- Kentät järjestyksessä: Amount (ensimmäinen ja iso), Category (vain oman tyypin kategoriat), Name, Date (oletuksena tämä päivä, tulevia päiviä ei voi valita).
- Repeat-valintaruutu (Could): kun se on valittu, näkyy jakson valinta Weekly, Monthly, Yearly ja vihje ”Starts on the date above.”. Kun muokataan ↻-tapahtumaa, vihje on ”Changes also apply to future repeats.”.
- Painikkeet Cancel ja Save.

### Poiston vahvistus

Ennen poistoa selain kysyy ”Delete Apartment rent?”, ja painikkeina ovat Cancel ja OK.

### Luonnos

Aluksi suunnittelin ulkoasun konseptia ChatGPT:llä tehtyjen kuvien avulla, mutta luovuin useimmista sen ehdottamista ideoista. Säilytin vain värimaailman, ja lopullisen interaktiivisen mallin tein Claude Designilla osioiden 6-9 päätösten perusteella. Sivu tietokoneella:

![Pääsivu, tietokone](../kuvat/kayttoliittyma-pc.png)

---

## 10. Backlog

Tehtäviä seurataan Trellon kanban-taululla, jossa on kolme saraketta: Backlog, Doing ja Done.

Taulu: https://trello.com/b/ArNy9CK8

### Taulun säännöt

- Yksi kortti on yksi toiminto prioriteettitaulukosta tai yksi työvaihe. Koko on 2-5 tuntia, ja tehtävä mahtuu yhteen päivään. Tarkistuslistoja ja alitehtäviä ei ole.
- Nimi alkaa verbillä, ja tuntiarvio on nimessä, esimerkiksi `[3h]`.
- Doing-sarakkeessa on enintään kolme korttia kerrallaan.
- Kortti siirretään Doneen, kun tehtävä toimii ja on commitoitu. Silloin arvion perään kirjoitetaan toteutunut aika, esimerkiksi `[3h, actual 4h]`. Näin lopussa nähdään, kuinka tarkkoja arviot olivat.

### Kortit

Backlog-sarakkeen kortit ovat siinä järjestyksessä, jossa teen ne.

| Sarake (8.12.) | Kortti | Tunniste | Arvio |
|---|---|---|---|
| Done | Create GitHub repository and folder structure | Docs | 0,2 h |
| Doing | Write project plan and send link to Pinja | Docs | 5 h |
| Backlog | Set up database and connection | Must | 2,5 h |
| Backlog | Build main page layout | Must | 3 h |
| Backlog | Implement adding transactions | Must | 3 h |
| Backlog | Show transaction list, balance and totals | Must | 3 h |
| Backlog | Implement editing and deleting transactions | Must | 3 h |
| Backlog | Add month switcher and filters | Should | 3 h |
| Backlog | Test the application | Docs | 3 h |
| Backlog | Add expense chart | Could | 3 h |
| Backlog | Add monthly budget | Could | 3 h |
| Backlog | Implement recurring transactions | Could | 4 h |
| Backlog | Write documentation | Docs | 3 h |
| Backlog | Submit project and prepare presentation | Docs | 1,5 h |

Korttien selitykset:
- Kategorioilla ei ole omaa korttia. Valmis lista luodaan tietokannan yhteydessä, ja kategorian valinta kuuluu tapahtumien lisäämiseen.
- Kuukausivalitsin on Should-kortissa, koska se on päivämääräsuodatin. Ennen sitä saldo ja summat näytetään kuluvalta kuukaudelta.

### Yhteenveto

Jäljellä on 25 h ilman Could-toimintoja ja 35 h niiden kanssa. Ajalla 8.12.-15.12. on kuusi työpäivää, eli ilman Could-toimintoja noin 4 tuntia päivässä.

Siksi Could-toiminnot ovat lopussa ja toistuvat tapahtumat viimeisenä: ne ovat teknisesti vaikein osa.
