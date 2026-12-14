# Finance Tracker

Verkkosovellus omien tulojen ja menojen seurantaan. Keudan Ohjelmistokehittäjänä toimiminen -opintojakson harjoitusprojekti.

![Finance Trackerin etusivu](docs/kuvat/etusivu.png)

## Kuvaus

Finance Tracker auttaa yhtä ihmistä seuraamaan rahojaan kuukausittain: kirjaamaan tulot ja menot, näkemään saldon ja ymmärtämään, mihin rahat menevät. Sovellus on tarkoitettu yhdelle käyttäjälle, joten siinä ei ole kirjautumista.

Toiminnot:

- tulojen ja menojen lisääminen, muokkaaminen ja poistaminen
- kategoriat: kiinteä 12 kategorian lista, jokaisella oma kuvake ja väri
- saldo valitun kuukauden lopussa sekä kuukauden tulot ja menot
- kuukauden vaihtaminen ja suodattimet tyypin ja kategorian mukaan
- kuukauden menojen rengaskaavio kategorioittain
- kuukausibudjetti: menopalkki ja jäljellä oleva summa
- toistuvat tapahtumat: kerran viikossa, kuukaudessa tai vuodessa

Tekniikat:

- HTML, CSS ja JavaScript ilman kirjastoja ja sovelluskehyksiä
- PHP 8, tietokantayhteys mysqli-laajennuksella ja valmistelluilla kyselyillä (prepared statements)
- MariaDB-tietokanta (MySQL) XAMPPissa, hallinta phpMyAdminilla
- Manrope-fontti ja Material Symbols Rounded -kuvakkeet Google Fontsista

Muut projektin dokumentit:

- [docs/suunnitelma](docs/suunnitelma/suunnitelma.md): projektisuunnitelma
- [docs/tekninen](docs/tekninen/tekninen.md): tekninen dokumentaatio
- [docs/testaus](docs/testaus/testaus.md): testitaulukko
- [docs/paivakirja](docs/paivakirja/paivakirja.md): oppimispäiväkirja
- [sql/tietokanta.sql](sql/tietokanta.sql): tietokannan taulut ja kategoriat

## Asennus

Tarvitaan:

- [XAMPP](https://www.apachefriends.org/), jossa on PHP 8. Projekti on tehty Windowsin XAMPPilla: PHP 8.2 ja MariaDB 10.4.
- Git. Ilman sitäkin pärjää: projektin voi ladata myös ZIP-tiedostona.
- Internetyhteys sivua avattaessa: fontti ja kuvakkeet ladataan Google Fontsista. Ilman internetiä sovellus toimii, mutta kuvakkeiden tilalla näkyvät niiden nimet.

Vaiheet:

1. Avaa XAMPP Control Panel ja käynnistä **Apache** ja **MySQL**.
2. Lataa projekti kansioon `C:\xampp\htdocs`:

   ```
   cd C:\xampp\htdocs
   git clone https://github.com/amonajen/harjoitusprojekti.git
   ```

   Jos lataat ZIP-tiedoston (GitHubissa **Code** ja sitten **Download ZIP**), pura se kansioon `C:\xampp\htdocs` ja nimeä kansio `harjoitusprojekti-main` uudelleen nimelle `harjoitusprojekti`.
3. Avaa http://localhost/phpmyadmin, paina **New**, kirjoita tietokannan nimeksi `finance_tracker`, valitse merkistöksi `utf8mb4_general_ci` ja paina **Create**.
4. Valitse tietokanta `finance_tracker`, avaa **Import**-välilehti, valitse projektikansiosta tiedosto `sql/tietokanta.sql` ja paina **Import**. Tietokantaan tulee 4 taulua ja 12 kategoriaa.
5. Avaa http://localhost/harjoitusprojekti/src/. Näkyviin tulee kuluva kuukausi ja tyhjä tapahtumalista.

Tietokantayhteys on määritetty tiedostossa `src/php/db.php`: käyttäjä `root` ilman salasanaa palvelimella `localhost`, kuten XAMPPissa oletuksena. Jos MySQL:llä on salasana, eri käyttäjä tai eri portti, muuta tätä riviä:

```php
$yhteys = mysqli_connect('localhost', 'root', '', 'finance_tracker');
```

Huomio: jos `sql/tietokanta.sql` tuodaan uudelleen, kaikki taulut poistetaan tietoineen.

## Käyttö

**Tapahtuman lisääminen.** Painikkeet **− Expense** ja **+ Income** avaavat lomakkeen: summa, kategoria, nimi ja päivämäärä. Päivämäärä ei voi olla tulevaisuudessa. Tallennuksen jälkeen avautuu tapahtuman kuukausi.

**Toistuva tapahtuma.** Rastita lomakkeessa **Repeat** ja valitse jakso: Weekly, Monthly tai Yearly. Tapahtuman päivämäärästä tulee aloituspäivä. Kun seuraavan toiston päivä tulee, tapahtuma lisätään itsestään sivua avattaessa, myös väliin jääneet toistot, jos sovellusta ei ole avattu pitkään aikaan. Käytössä olevat toistot on merkitty listaan ↻-kuvakkeella. Jos toisto alkaa kuun 31. päivänä, lyhyempinä kuukausina se osuu kuukauden viimeiseen päivään.

![Uuden tapahtuman lomake, Repeat valittuna](docs/kuvat/lomake.png)

**Tapahtuman muokkaaminen.** Kynäkuvake avaa saman lomakkeen tapahtuman tiedoilla. Toistuvan tapahtuman muutokset koskevat myös tulevia toistoja. Jos Repeat-rasti poistetaan, toistot loppuvat, mutta aiemmat tapahtumat jäävät.

**Tapahtuman poistaminen.** Roskakorikuvake ja sen jälkeen vahvistus selaimen ikkunassa. Yhden tapahtuman poistaminen ei lopeta sen toistoa.

**Kuukaudet.** Kuukauden nimen vieressä olevat nuolet vaihtavat kuukautta, tulevia kuukausia ei voi valita. Balance näyttää saldon valitun kuukauden lopussa: kaikki tulot miinus kaikki menot siihen päivään asti. Income ja Expenses lasketaan vain valitulta kuukaudelta.

**Suodattimet.** Suodatinkuvake Transactions-otsikon vieressä avaa paneelin: tyyppi (All, Income, Expenses) tai kategoria. Käytössä oleva suodatin näkyy tunnisteena, ja sen ruksi poistaa suodattimen. Suodatin säilyy kuukautta vaihdettaessa. Yhteenveto, kaavio ja budjetti näyttävät aina koko kuukauden.

![Tapahtumalista Expenses-suodattimella](docs/kuvat/suodatin.png)

**Kaavio.** Expenses by category -kortti näyttää kuukauden menot kategorioittain summineen.

**Budjetti.** Painike **Set budget** tai **Edit** asettaa kuukauden summan. Palkki näyttää, kuinka suuri osa budjetista on käytetty, ja sen alla näkyy jäljellä oleva summa. Jos menot ylittävät budjetin, palkki muuttuu punaiseksi ja teksti kertoo, kuinka paljon budjetti on ylitetty.

## Tietoturva

Mitä on tehty:

- **Valmistellut kyselyt.** Kaikki kyselyt, joissa on käyttäjän tietoja, tehdään `mysqli_prepare`-funktiolla ja parametreilla. Arvot lähetetään tietokantaan erillään SQL-tekstistä, joten SQL-injektio ei toimi (testi 5 tiedostossa [docs/testaus](docs/testaus/testaus.md)).
- **Tietojen tarkistus palvelimella.** PHP toistaa selaimen tarkistukset, koska lomakkeen voi lähettää myös selaimen ohi. Tarkistetaan, että nimi on 1-100 merkkiä, summa on suurempi kuin nolla, päivämäärä on oikea eikä tulevaisuudessa, kategoria on olemassa ja sopii tapahtuman tyyppiin, toistojakso on yksi kolmesta, budjetti on vähintään 0.01 ja tapahtuman tunnus sisältää vain numeroita. Virheen sattuessa mitään ei tallenneta, ja sivun yläosaan tulee ilmoitus.
- **Sivun osoitteen tarkistus.** PHP tarkistaa myös osoitteessa tulevat kuukauden, tyypin ja kategorian. Olemattomia arvoja ei huomioida, ja näytetään tavallinen lista.
- **Tulosteen koodaus.** Nimet ja muu tietokannasta tuleva teksti tulostetaan `htmlspecialchars`-funktion kautta. Nimeen kirjoitettu HTML tai skripti näkyy tekstinä eikä suoritu.
- **Muutokset vain POST-pyynnöillä.** Tallennus, poisto ja budjetti hyväksyvät vain POST-pyynnön ja ohjaavat sen jälkeen takaisin sivulle (303). Sivun päivittäminen ei lähetä lomaketta uudelleen.
- **Poiston vahvistus.** Ennen poistoa selain pyytää vahvistuksen, jotta tapahtumaa ei voi poistaa vahingossa.
- **Ei salasanoja repositoriossa.** Tiedostossa `src/php/db.php` on vain XAMPPin oletuskäyttäjä ilman salasanaa, ja se toimii vain tällä tietokoneella.

Mitä voisi parantaa ja miksi:

- **Kirjautuminen.** Nyt kuka tahansa, joka voi avata sivun, näkee ja muuttaa tietoja. Omalla tietokoneella tämä on hyväksyttävää, mutta ennen julkaisua internetiin tarvitaan kirjautuminen salasanalla: salasanat tallennetaan `password_hash()`-funktiolla ja kirjautuminen pidetään istunnossa (session).
- **Oma tietokantakäyttäjä.** Käyttäjällä `root` on kaikki oikeudet kaikkiin tietokantoihin. Oma käyttäjä, jolla on salasana ja vain luku- ja kirjoitusoikeudet `finance_tracker`-tietokantaan, pienentäisi mahdollisen koodivirheen aiheuttamaa haittaa.
- **Yhteysasetukset repositorion ulkopuolelle.** Kun tietokannalle tulee salasana, se kannattaa säilyttää erillisessä asetustiedostossa, joka on lisätty `.gitignore`-tiedostoon, ja repositorioon laitetaan vain tämän tiedoston malli. Näin salasana ei päädy GitHubiin.
- **Lomakkeiden CSRF-suojaus.** Vieras sivusto voi saada selaimen lähettämään sovellukseen POST-pyynnön, esimerkiksi poiston. Lomakkeen piilotettu kertakäyttöinen koodi, jota palvelin vertaa istuntoon, suojaa tältä. Tämä on tärkeää heti, kun kirjautuminen otetaan käyttöön tai sovellus on internetissä.
- **Lomakekenttien tyyppi.** Jos lomakekentän lähettää taulukkona (esimerkiksi `name[]=x`), `trim()` tiedostossa `tallenna.php` aiheuttaa PHP:n vakavan virheen (fatal error), ja näytöllä näkyy tiedoston polku palvelimella. Tavallisella lomakkeella näin ei voi tehdä, mutta palvelimen pitäisi itse tarkistaa, että arvo on merkkijono.
- **Virheilmoitukset.** Jos tietokanta ei ole käytettävissä, `db.php` näyttää MySQL:n virhetekstin. Tuotantoversiossa tällaiset virheet kannattaa kirjata lokiin ja näyttää käyttäjälle yleinen ilmoitus.

## Tekoälyn käyttö

**1. Suunnittelu: keskustelu Clauden kanssa.** Sovelluksen arkkitehtuuria ja logiikkaa tarkensin Claude-keskustelussa sokraattisen dialogin menetelmällä. Kerroin sovelluksen yleisen idean ja logiikan, jotka olin muotoillut jo 7.12. jättämässäni aihe-ehdotuksessa, ja tekoäly esitti vaihe vaiheelta tarkentavia kysymyksiä: yleisistä kysymyksistä toteutuksen yksityiskohtiin valitsemillani tekniikoilla. Päätökset tein itse. Sen jälkeen Claude kokosi tehdyt päätökset yhteen tiedostoon, minä muokkasin sitä ja kirjoitin suunnitelman venäjäksi, ja Claude käänsi suunnitelman suomeksi.

**2. Visuaalinen malli: Claude Design.** Claude Designissa tehtiin projektisuunnitelman pohjalta käyttöliittymän malli (mockup). Mallin värit ja tyylit siirtyivät myöhemmin CSS:ään. Fontin, kuvakkeiden tyylin ja korostusvärin valitsin itse vertailemalla mallissa useita vaihtoehtoja.

**3. Koodi: Claude Code -agentti.** Agentilla oli kontekstina projektisuunnitelma ja ohjeeni: työskennellä opetustilassa, olla kirjoittamatta valmista koodia koko projektiin tai kokonaiseen toimintoon ja edetä vähitellen. Aloitimme suunnitelman ensimmäisestä toiminnosta. Agentti antoi koodia lohko kerrallaan, selitti sen tarkasti kommenteilla ja keskustelussa eikä siirtynyt seuraavaan lohkoon ennen kuin vahvistin lohkon tai tein siihen muutoksia.

Jokaisesta lohkosta agentti lähetti toimivan koodin lyhyillä englanninkielisillä kommenteilla ja saman koodin yksityiskohtaisilla venäjänkielisillä kommenteilla. Tutkin lohkon ja luin kommentit äidinkielelläni. Kun olin varma, että ymmärrän koodin ja osaan selittää sen toiminnan, liitin toimivan koodin itse projektin tiedostoihin, ja englanninkieliset kommentit jäivät lopulliseen versioon. Liittämisen jälkeen agentti tarkisti tiedostoista virheet ja sisennykset. Ennen kuin agentti antoi koodin, se testasi sen erillisellä sovelluksen kopiolla ja testitietokannalla. Commitit ja lähetykset GitHubiin (push) tein itse.

![Vasemmalla seuraavaToisto-funktion opetusversio venäjänkielisine kommentteineen keskustelusta, oikealla lopullinen koodi projektissa](docs/kuvat/tekoaly-koodi.png)

*Esimerkki: funktio `seuraavaToisto`. Vasemmalla opetusversio venäjänkielisine kommentteineen keskustelusta, oikealla lopullinen koodi tiedostossa `src/php/toistuvat.php`.*

**4. Dokumentaatio ja suomennos: Claude-keskustelu.** Dokumentaation luonnoksia tehdessäni käytin tekoälyä myös dokumentin rakenteen luomiseen. Sen jälkeen muokkasin, täydensin ja hyväksyin lopullisen version itse. Työskentelin äidinkielelläni, ja tekstin suomennokseen käytin Claude Opus 5.5 -mallia.

**5. Testaus ja tietoturva.** Testasin sovelluksen toiminnan itse, ja tietoturvan perustan rakensin myös itse. Claude Code -agentti auttoi koodin lopullisessa tietoturvatarkastuksessa ja löysi mahdollisen haavoittuvuuden: ”Jos lomakekentän lähettää taulukkona (esimerkiksi `name[]=x`), `trim()` tiedostossa `tallenna.php` aiheuttaa PHP:n vakavan virheen.”
