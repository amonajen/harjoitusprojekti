# Tekninen dokumentaatio: Finance Tracker

## 1. Yleiskuva

Sovellus koostuu yhdestä sivusta `index.php` ja kolmesta PHP-tiedostosta, jotka vastaanottavat lomakkeet. JavaScript ei ota itse yhteyttä palvelimeen: kaikki tiedot kulkevat tavallisten lomakkeiden ja sivun uudelleenlatauksen kautta.

```mermaid
flowchart LR
    B["Selain"] -->|"GET"| I["index.php"]
    I -->|"HTML"| B
    B -->|"POST"| P["Lomakkeiden käsittelijät"]
    P -->|"uudelleenohjaus (303)"| B
    I <-->|"SQL"| D[("MariaDB")]
    P <-->|"SQL"| D
```

Lomakkeiden käsittelijät ovat `tallenna.php`, `poista.php` ja `budjetti.php`. SQL-nuolet ovat kaksisuuntaisia: PHP lähettää tietokantaan kyselyn, ja tietokanta palauttaa tiedot tai tuloksen.

Kaikki tietojen muutokset kulkevat samaa reittiä: lomake lähetetään POST-metodilla, PHP tarkistaa tiedot, tallentaa ne ja ohjaa selaimen takaisin sivulle `index.php` (vastaus 303). Siksi sivun päivittäminen ei lähetä lomaketta toista kertaa. Sivu, joka vain näyttää tietoja, avataan GET-metodilla, ja kuukausi ja suodatin välitetään osoitteessa: `index.php?month=2026-12&type=expense`.

## 2. Ohjelman rakenne

| Tiedosto | Tehtävä |
|---|---|
| `src/index.php` | Etusivu. Lisää erääntyneet toistot, lukee kuukauden ja suodattimen osoitteesta, hakee tiedot viidellä kyselyllä ja tulostaa sivun: yhteenvedon, tapahtumalistan, kaavion, budjetin ja kaksi ponnahdusikkunan lomaketta. |
| `src/php/db.php` | Tietokantayhteys. Poistaa mysqlin poikkeukset käytöstä (virheet tarkistetaan `if`-lauseilla) ja asettaa merkistöksi `utf8mb4` ja aikavyöhykkeeksi `Europe/Helsinki`. Kaikki muut PHP-tiedostot ottavat sen käyttöön. |
| `src/php/tallenna.php` | Tallentaa uuden tai muokatun tapahtuman ja sen toistosäännön. |
| `src/php/poista.php` | Poistaa tapahtuman. |
| `src/php/budjetti.php` | Tallentaa kuukauden budjetin. |
| `src/php/toistuvat.php` | Toistuvien tapahtumien funktiot `seuraavaToisto` ja `lisaaToistot`. Sen ottavat käyttöön `index.php` ja `tallenna.php`. |
| `src/js/script.js` | Ponnahdusikkunat, lomakkeen täyttäminen muokattaessa, kategoriat tyypin mukaan, Repeat-osio, poiston vahvistus, suodatinpaneeli ja budjettilomake. |
| `src/css/style.css` | Kaikki tyylit: mallin värit, kaksi saraketta, puhelinnäkymä, rengaskaavio ja budjettipalkki. |
| `sql/tietokanta.sql` | Luo taulut ja lisää 12 kategoriaa. |

Linkeissä tiedostoihin `style.css` ja `script.js` on tiedoston muokkausaika (`?v=` ja `filemtime`). Kun tiedosto muuttuu, myös osoite muuttuu, ja selain lataa uuden version eikä vanhaa välimuistista.

## 3. Tietokanta

Rakenne ei ole muuttunut suunnitelmasta: tauluja on neljä, eikä käyttäjätaulua ole, koska kirjautumista ei ole. Taulut luodaan tiedostolla `sql/tietokanta.sql`, ja kaikki taulut ovat InnoDB-tauluja `utf8mb4`-merkistöllä.

```mermaid
erDiagram
    categories ||--o{ transactions : "category_id"
    categories ||--o{ recurring : "category_id"
    recurring |o--o{ transactions : "recurring_id"
    categories {
        int id PK
        varchar name
        enum type
        varchar icon
        char color
    }
    transactions {
        int id PK
        varchar name
        decimal amount
        date date
        int category_id FK
        int recurring_id FK
    }
    recurring {
        int id PK
        varchar name
        decimal amount
        int category_id FK
        enum frequency
        date start_date
        date next_date
        boolean active
    }
    budgets {
        int id PK
        char month UK
        decimal amount
    }
```

### categories: kategoriat

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | Kategorian tunnus |
| name | VARCHAR(50), NOT NULL | Nimi, esimerkiksi Food |
| type | ENUM('income', 'expense'), NOT NULL | Tulo tai meno |
| icon | VARCHAR(30), NOT NULL | Material Symbols -kuvakkeen nimi, esimerkiksi `restaurant` |
| color | CHAR(7), NOT NULL | Kuvakkeen ympyrän väri, esimerkiksi `#bd8482` |

Kategorioita on 12, eikä käyttäjä muuta niitä. Menojen tunnukset ovat 1-8 ja tulojen 9-12, joten tunnuksen mukaan järjestettäessä Other on viimeisenä molemmissa ryhmissä.

### transactions: tapahtumat

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | Tapahtuman tunnus |
| name | VARCHAR(100), NOT NULL | Nimi |
| amount | DECIMAL(10,2), NOT NULL | Summa, aina positiivinen |
| date | DATE, NOT NULL | Päivämäärä |
| category_id | INT, NOT NULL, FOREIGN KEY → categories.id | Kategoria |
| recurring_id | INT, NULL, FOREIGN KEY → recurring.id | Toistosääntö, johon tapahtuma kuuluu. Tavallisella tapahtumalla NULL |

### recurring: toistosäännöt

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | Säännön tunnus |
| name, amount, category_id | kuten taulussa transactions | Mitä lisätään |
| frequency | ENUM('weekly', 'monthly', 'yearly'), NOT NULL | Kuinka usein |
| start_date | DATE, NOT NULL | Aloituspäivä, josta otetaan kuukauden päivä |
| next_date | DATE, NOT NULL | Milloin seuraava tapahtuma lisätään |
| active | BOOLEAN, NOT NULL, DEFAULT 1 | 1: toisto on käytössä, 0: toisto on pysäytetty |

### budgets: kuukausibudjetit

| Kenttä | Tyyppi | Kuvaus |
|---|---|---|
| id | INT, PRIMARY KEY, AUTO_INCREMENT | Tunnus |
| month | CHAR(7), NOT NULL, UNIQUE | Kuukausi muodossa `2026-12` |
| amount | DECIMAL(10,2), NOT NULL | Budjetin summa |

### Miksi tietokanta on tehty näin

- **Tapahtuman tyyppiä ei tallenneta tauluun `transactions`.** Kategoria määrää, onko kyse tulosta vai menosta. Näin tapahtuma ei voi olla meno tulokategoriassa.
- **Saldoa ei tallenneta mihinkään.** Se lasketaan joka kerta tapahtumista, joten se on aina oikein eikä sitä tarvitse laskea uudelleen muutosten jälkeen.
- **Summat ovat DECIMAL-tyyppiä eivätkä FLOAT-tyyppiä.** DECIMAL tallentaa sentit tarkasti ilman pyöristysvirheitä.
- **Toistosääntöä ei poisteta, vaan se poistetaan käytöstä** (`active = 0`). Aiemmat tapahtumat viittaavat siihen `recurring_id`-kentän kautta, eikä yhteys katoa.
- **Kentällä `budgets.month` on UNIQUE-määritys.** Kuukaudella voi olla vain yksi budjetti, ja uusi tallennus päivittää summan.

## 4. Toimintalogiikka

### 4.1 Sivun avaaminen

`index.php` tekee seuraavat vaiheet järjestyksessä:

1. Ottaa käyttöön tiedostot `db.php` ja `toistuvat.php` ja kutsuu funktiota `lisaaToistot($yhteys)`, jotta erääntyneet toistot näkyvät listassa (ks. 4.6).
2. Lukee kuukauden osoitteesta (`?month=2026-11`). `DateTime::createFromFormat` jäsentää merkkijonon, ja vertailu takaisin muotoiltuun päivämäärään hylkää olemattomat kuukaudet, esimerkiksi `2026-13`. Virheellinen tai tuleva kuukausi korvataan kuluvalla kuukaudella. Kuukaudesta saadaan sen ensimmäinen ja viimeinen päivä (`date('Y-m-t')`) sekä nuolten kuukaudet.
3. Hakee kategoriat yhdellä kyselyllä ja tallentaa ne taulukkoon `mysqli_fetch_all`-funktiolla. Taulukkoa käytetään kahdesti: tapahtumalomakkeessa ja suodattimessa.
4. Lukee suodattimen osoitteesta (ks. 4.5).
5. Tekee tietokantakyselyt: tapahtumalista, summat, kaavion tiedot ja budjetti.
6. Muuttaa osoitteessa tulevan virhekoodin (`?virhe=amount`) tekstiksi `$virheet`-taulukon avulla. Osoitteessa välitetään vain avain, joten vierasta tekstiä ei voi tuoda sivulle osoitteen kautta.
7. Tulostaa HTML:n. Tietokannasta tuleva teksti kulkee `htmlspecialchars`-funktion kautta.

Kaikki PHP-tiedostot käsittelevät tietokantavirheet samalla tavalla: `if ($stmt)` ennen parametrien sitomista ja `if (!$stmt || !mysqli_stmt_execute($stmt))` sen jälkeen. Jos tietojen lukeminen epäonnistuu, `index.php` pysähtyy lyhyeen ilmoitukseen (`die`). Jos tallennus epäonnistuu, lomakkeen käsittelijä ohjaa takaisin etusivulle virhekoodin kanssa.

### 4.2 Tapahtuman lisääminen ja muokkaaminen

**Selaimessa** (`script.js`):

- `avaaLomake(tyyppi)` avaa tyhjän lomakkeen. Funktio tyhjentää lomakkeen, kirjoittaa tyypin piilokenttään, tyhjentää tunnuksen piilokentän, asettaa otsikon, jättää kategorialistaan vain oikean tyypin kategoriat (`naytaKategoriat`), asettaa Repeat-osion tilan (`naytaToisto`) ja avaa ikkunan metodilla `dialog.showModal()`.
- Kynäpainike kutsuu funktiota `avaaMuokkaus(nappi)`. PHP on etukäteen kirjoittanut tapahtuman tiedot painikkeen attribuutteihin (`data-id`, `data-type`, `data-amount`, `data-category`, `data-name`, `data-date`, `data-frequency`). Funktio avaa lomakkeen `avaaLomake`-funktiolla ja täyttää kentät näistä attribuuteista.
- Selain tarkistaa kentät itse HTML-attribuuttien avulla: kaikki kentät on täytetty (`required`), summa on vähintään 0.01 (`min`), nimi on enintään 100 merkkiä (`maxlength`) ja päivämäärä ei ole tämän päivän jälkeen (`max`).

**Palvelimella** (`tallenna.php`):

1. Hyväksyy vain POST-pyynnön.
2. Toistaa selaimen tarkistukset: nimi on 1-100 merkkiä, summa on suurempi kuin nolla, päivämäärä on oikea eikä tulevaisuudessa, tapahtuman tunnus sisältää vain numeroita ja toistojakso on yksi kolmesta.
3. Tarkistaa `categories`-taulusta kyselyllä, että kategoria on olemassa ja sen tyyppi vastaa lomakkeen tyyppiä.
4. Tallentaa tarvittaessa toistosäännön (ks. 4.6).
5. Jos tapahtuman tunnus on tyhjä, tekee `INSERT`-kyselyn, muuten `UPDATE`-kyselyn. Sama lomake ja sama tiedosto hoitavat sekä lisäämisen että muokkaamisen.
6. Ohjaa selaimen tallennetun tapahtuman kuukauteen (`substr($pvm, 0, 7)`), ja virheen sattuessa osoitteeseen `index.php?virhe=avain`.

### 4.3 Tapahtuman poistaminen

Jokaisella rivillä on oma pieni lomake, jossa on roskakoripainike. Lomake lähettää POST-metodilla tapahtuman tunnuksen ja avoinna olevan kuukauden. Poisto tehdään lomakkeella eikä linkillä, koska tietojen ei pidä muuttua pelkästä osoitteen avaamisesta. Ennen lähettämistä `script.js` pyytää vahvistuksen `confirm()`-funktiolla, ja jos käyttäjä valitsee Cancel, lomaketta ei lähetetä.

`poista.php` tarkistaa, että tunnus sisältää vain numeroita, poistaa rivin valmistellulla `DELETE`-kyselyllä ja ohjaa takaisin samaan kuukauteen. Toiston luoman tapahtuman poistaminen ei pysäytä sääntöä.

### 4.4 Saldo ja kuukauden summat

Kaikki kolme lukua lasketaan yhdellä kyselyllä:

```sql
SELECT
    SUM(CASE WHEN c.type = 'income' AND t.date >= ? THEN t.amount ELSE 0 END) AS income,
    SUM(CASE WHEN c.type = 'expense' AND t.date >= ? THEN t.amount ELSE 0 END) AS expenses,
    SUM(CASE WHEN c.type = 'income' THEN t.amount ELSE -t.amount END) AS balance
FROM transactions t
JOIN categories c ON c.id = t.category_id
WHERE t.date <= ?
```

`WHERE` ottaa mukaan kaikki tapahtumat kuukauden viimeiseen päivään asti. Balance laskee ne kaikki yhteen: tulot plusmerkkisinä ja menot miinusmerkkisinä. Income ja Expenses vaativat lisäksi, että päivämäärä ei ole ennen kuukauden ensimmäistä päivää. Jos tapahtumia ei ole, `SUM` palauttaa NULL-arvon, ja PHP korvaa sen nollalla (`?? 0`).

### 4.5 Kuukaudet ja suodattimet

- **Tyyppi:** suodatinpaneelin painikkeet All, Income ja Expenses ovat linkkejä, joiden osoitteessa on `&type=income` tai `&type=expense`.
- **Kategoria:** kategorialista on lomakkeessa, joka käyttää GET-metodia. JavaScript lähettää lomakkeen heti, kun kategoria valitaan, ja osoitteeseen tulee `&category=1`.
- **Tarkistus:** PHP hyväksyy vain arvot `income` ja `expense` sekä vain olemassa olevan kategorian tunnuksen. Muita arvoja ei huomioida.
- **Yksi suodatin kerrallaan:** jos kategoria on valittu, tyyppiä ei huomioida, koska kategoria määrää jo tyypin.
- **Kysely:** listan kyselyssä suodattimen määräävät ehdot `(? = '' OR c.type = ?) AND (? = '' OR t.category_id = ?)`. Tyhjä arvo poistaa oman ehtonsa käytöstä, joten sama kysely toimii sekä suodattimen kanssa että ilman sitä.
- **Suodatintunniste:** käytössä oleva suodatin näkyy tunnisteena otsikon vieressä. Tunniste on linkki samaan kuukauteen ilman suodatinta.
- **Kuukausinuolet:** nuolten linkkeihin lisätään suodattimen osoiteosa (`$suodatin_osoite`), joten suodatin säilyy kuukautta vaihdettaessa.
- **Mihin suodatin ei vaikuta:** yhteenveto, kaavio ja budjetti lasketaan erillisillä kyselyillä ilman suodatinta, joten ne näyttävät aina koko kuukauden.

### 4.6 Toistuvat tapahtumat

Toisto tallennetaan sääntönä tauluun `recurring`: mitä lisätään, kuinka paljon, kuinka usein ja milloin seuraavan kerran. Varsinaiset tapahtumat luodaan tämän säännön mukaan.

**Lomakkeen tallennus** (`tallenna.php`). Selain lähettää Repeat-valintaruudun vain, jos se on valittu, joten PHP tarkistaa sen ehdolla `isset($_POST['repeat'])`. Tapahtumaa muokattaessa PHP lukee ensin sen säännön:

```sql
SELECT t.recurring_id, r.id AS active_id
FROM transactions t
LEFT JOIN recurring r ON r.id = t.recurring_id AND r.active = 1
WHERE t.id = ?
```

`recurring_id` antaa tapahtuman säännön, myös pysäytetyn, ja `active_id` ei ole tyhjä vain silloin, kun sääntö on käytössä. Sen jälkeen mahdollisia tapauksia on kolme:

| Valintaruutu | Käytössä oleva sääntö | Mitä PHP tekee |
|---|---|---|
| valittu | ei | Uusi sääntö: `start_date` = tapahtuman päivämäärä, `next_date` = `seuraavaToisto(...)`. Uuden säännön tunnus saadaan `mysqli_insert_id`-funktiolla. |
| valittu | on | `UPDATE recurring`: uusi nimi, summa, kategoria ja jakso koskevat tulevia toistoja. |
| ei valittu | on | `UPDATE recurring SET active = 0`: toisto pysäytetään. |

Sen jälkeen itse tapahtuma tallennetaan `recurring_id`-arvon kanssa. Tavallisella tapahtumalla arvo on NULL, ja entiselle toistolle jää vanhan säännön tunnus.

**Toistojen lisääminen** (`lisaaToistot`). Aina kun sivu avataan, funktio valitsee käytössä olevat säännöt, joiden `next_date` ei ole tämän päivän jälkeen. Jokaiselle säännölle `while`-silmukka lisää tapahtuman päivämäärälle `next_date`, laskee seuraavan päivämäärän `seuraavaToisto`-funktiolla ja kirjoittaa sen heti sääntöön. Silmukka jatkuu, kunnes päivämäärä on tulevaisuudessa. Näin lisätään myös väliin jääneet toistot, jos sovellusta ei ole avattu pitkään aikaan. Uusi päivämäärä kirjoitetaan heti jokaisen tapahtuman jälkeen, joten jos jokin keskeytyy kesken, samaa päivämäärää ei lisätä toista kertaa seuraavalla avauskerralla.

**Seuraava päivämäärä** (`seuraavaToisto`). Viikoittaiseen toistoon funktio lisää 7 päivää. Kuukausittaisessa ja vuosittaisessa toistossa se lisää kuukauden tai vuoden kuukauden ensimmäiseen päivään, koska PHP:ssä ”31. tammikuuta + 1 kuukausi” antaa tulokseksi 3. maaliskuuta. Kuukauden päivä otetaan aloituspäivästä, ja jos kuukausi on lyhyempi, päivä pienennetään kuukauden viimeiseksi päiväksi (`date('t')`): 31. tammikuuta alkava toisto osuu helmikuun viimeiseen päivään ja sen jälkeen taas 31. maaliskuuta.

**↻-kuvake.** Listan kysely liittää säännön näin: `LEFT JOIN recurring r ON r.id = t.recurring_id AND r.active = 1`. `active`-ehto on `ON`-osassa eikä `WHERE`-osassa, joten tavalliset tapahtumat eivät katoa listasta, vaan niillä `r.frequency` on vain NULL. Jos `frequency` ei ole NULL, PHP tulostaa ↻-kuvakkeen ja kirjoittaa jakson kynäpainikkeen `data-frequency`-attribuuttiin.

**Lomake.** `naytaToisto()` näyttää jaksolistan vain, kun valintaruutu on valittu, ja valitsee vihjetekstin. Muuttuja `oliToistuva` muistaa, oliko avattu tapahtuma toistuva, ja siitä riippuu teksti: ”Starts on the date above.”, ”Changes also apply to future repeats.” tai ”Repeating will stop. Past transactions stay.”

### 4.7 Menokaavio

`GROUP BY`-kysely laskee kuukauden menot yhteen kategorioittain suurimmasta summasta pienimpään. PHP muuttaa summat ympyrän osuuksiksi ja kokoaa merkkijonon CSS-funktiolle `conic-gradient`, esimerkiksi `#b07263 0% 95.89%, #bd8482 95.89% 100%`. Ympyrä, jolla on tämä tausta ja keskellä reikä (`.donut-hole`), muodostaa rengaskaavion ilman kirjastoja. Vieressä näkyy selite summineen. Ruudunlukijaa varten ympyrällä on `role="img"` ja `aria-label`, jonka teksti on esimerkiksi ”Expenses by category: Housing €700.00, Food €30.00”.

### 4.8 Kuukauden budjetti

- **Laskenta:** `index.php` lukee valitun kuukauden budjetin summan. Jos budjetti on asetettu, käytetty osuus `min(100, menot / budjetti * 100)` on palkin värillisen osan leveys, joten palkki ei ole koskaan yli 100 %. Jos menot ylittävät budjetin, palkki saa luokan `.over` (punainen väri), ja jäljellä olevan summan sijaan näkyy ”Over budget by ...”, jotta ylitys näkyy myös ilman väriä.
- **Ruudunlukijalle:** palkilla on `role="progressbar"` ja `aria-valuenow`.
- **Budjetti-ikkuna:** PHP kirjoittaa nykyisen summan etukäteen kentän `value`-attribuuttiin. Kun ikkuna avataan, `form.reset()` palauttaa kenttään tämän summan, vaikka siihen olisi aiemmin kirjoitettu jotain ja valittu Cancel.
- **Tallennus:** `budjetti.php` tarkistaa kuukauden (oikea eikä tuleva) ja summan (vähintään 0.01, muuten 0.001 tallentuisi arvona 0.00) ja tallentaa yhdellä kyselyllä:

```sql
INSERT INTO budgets (month, amount) VALUES (?, ?)
ON DUPLICATE KEY UPDATE amount = ?
```

Jos kuukaudella ei vielä ole budjettia, lisätään uusi rivi. Jos budjetti on jo olemassa, `month`-kentän UNIQUE-määrityksen ansiosta sen summa päivitetään.

## 5. Erot suunnitelmaan

- **Vain yksi suodatin kerrallaan.** Suunnitelmassa tyyppi ja kategoria olivat samassa paneelissa. Lopulta valittu kategoria korvaa tyypin, koska kategoria määrää jo tyypin, ja näin koodi ja osoite pysyvät yksinkertaisempina.
- **Toistojaksoa voi muuttaa tapahtumaa muokattaessa.** Suunnitelman mukaan sääntöön siirtyivät vain nimi, summa ja kategoria.
- **Toiston voi ottaa käyttöön tavalliselle tapahtumalle muokkaamalla sitä.** Tämä on kätevää, jos valintaruutu unohtui lisättäessä. Sääntö alkaa tämän tapahtuman päivämäärästä.
- **↻-kuvake näkyy vain käytössä olevissa toistoissa.** Kun toisto pysäytetään, kuvake katoaa kaikista sen tapahtumista.
- **Poistaminen ei pysäytä toistoa.** Poisto koskee yhtä tapahtumaa, ja toisto pysähtyy vain, kun Repeat-valinta poistetaan.

## 6. Tunnetut rajoitukset

- Tallennuksen tai poiston jälkeen suodatin nollautuu, koska uudelleenohjauksen osoitteessa on vain kuukausi.
- Jos lomakkeessa on virhe, avautuu kuluva kuukausi eikä se kuukausi, joka oli auki.
- Jos lomakekentän lähettää taulukkona (`name[]=x`), `trim()` tiedostossa `tallenna.php` aiheuttaa PHP:n vakavan virheen. Tavallisella lomakkeella näin ei voi tehdä.
- Kirjautumista ei ole: näin päätettiin aiheen hyväksymisen yhteydessä, ja sovellus on tarkoitettu käytettäväksi yhdellä tietokoneella.
