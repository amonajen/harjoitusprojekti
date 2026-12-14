# Oppimispäiväkirja

## Ti 8.12.
**Tunnit:** 4

**Mitä tein:**
- Viimeistelin projektisuunnitelman ja lisäsin sen repoon (docs/suunnitelma).
- Loin phpMyAdminissa tietokannan finance_tracker ja valmistelin taulujen SQL-koodin.
- Toin SQL-tiedoston tietokantaan ja tarkistin, että kaikki taulut, vierasavaimet ja kategoriat syntyivät.
- Yhdistin tietokannan sovellukseen: kirjoitin yhteystiedoston src/php/db.php ja väliaikaisen testisivun src/index.php, joka näyttää kategoriat tietokannasta.

**Mitä opin:**
- **Tärkeää!** Lisätoimintojen (toistuvat tapahtumat, budjetti) taulut kannattaa luoda heti alussa. Silloin tietokannan rakennetta ei tarvitse muuttaa myöhemmin.
- Kentille, joilla on kiinteä joukko arvoja, on olemassa ENUM-tyyppi, esimerkiksi income/expense tai weekly/monthly/yearly.
- Tietokantaan voi tallentaa käyttäjän tietojen lisäksi myös käyttöliittymän tietoja: jokaisella kategorialla on kuvake ja väri.

**Ongelmat ja ratkaisut:**
- Jotta Apache avaisi sovelluksen, repo piti siirtää kansioon C:\xampp\htdocs. Siirto ei onnistunut: Windows ilmoitti, että kansio on toisen sovelluksen käytössä. Syy oli se, että PowerShell oli auki tämän kansion sisällä. Ratkaisu: siirryin yläkansioon ja tein siirron uudelleen.
- Tuonnin aikana phpMyAdmin näytti varoituksia ”#1051 Tuntematon taulu”. Selvitin, että kyse ei ole virheestä: DROP TABLE IF EXISTS vain ilmoittaa, että tyhjästä tietokannasta ei ole mitään poistettavaa.

## Ke 9.12.
**Tunnit:** 6

**Mitä tein:**
- Tein pääsivun rakenteen ja ulkoasun suunnitelman luonnoksen mukaan.
- Tein ponnahdusikkunan lomakkeen tapahtumien lisäämistä varten.
- Tein käsittelijän php/tallenna.php: se tarkistaa tiedot, tallentaa tapahtuman tietokantaan ja palauttaa pääsivulle. Jos tiedot ovat virheellisiä, sivun yläreunaan tulee virheilmoitus.

**Mitä opin:**
- Opin tekemään ponnahdusikkunoita `<dialog>`-elementillä ja JavaScriptillä.
- PHP voi välittää tietoja JavaScriptille data-attribuuttien avulla.
- Kuvakkeet voi ottaa käyttöön fonttina (Material Symbols): HTML:ään kirjoitetaan kuvakkeen nimi, ja fontti piirtää sen tilalle kuvan.

**Ongelmat ja ratkaisut:**
- Tallennuksen jälkeen tapahtumat eivät näkyneet sivulla. Selvitin, että kyse ei ole virheestä, koska sivu ei vielä lue transactions-taulua. Tämä toteutetaan myöhemmin.

## To 10.12.
**Tunnit:** 3

**Mitä tein:**
- Toin pääsivulle valitun kuukauden tapahtumalistan tietokannasta kategorian kuvakkeen ja värin kanssa. Jos tapahtumia ei ole, näkyy ”No transactions this month.”.
- Saldo sekä kuukauden tulot ja menot lasketaan yhdellä SQL-kyselyllä. Saldo näytetään valitun kuukauden viimeisen päivän mukaan.
- Tein tapahtumien muokkaamisen: kynäkuvake avaa saman lomakkeen valmiiksi täytettynä tapahtuman tiedoilla. Toteutin sen yhteisellä tallenna.php-tiedostolla: se tekee `UPDATE`-kyselyn, jos lomakkeessa on olemassa olevan tapahtuman numero, ja `INSERT`-kyselyn, jos numero on tyhjä eli tapahtuma on uusi.
- Tein tapahtumien poistamisen: roskakori lähettää lomakkeen POST-metodilla uuteen tiedostoon php/poista.php, ja ennen poistoa selain kysyy vahvistuksen.
- Tein kuukauden vaihtamisen nuolilla. Kuukausi välitetään sivun osoitteessa (`index.php?month=2026-11`), eikä tuleviin kuukausiin voi siirtyä.

**Mitä opin:**
- `SUM(CASE WHEN ... THEN ... ELSE ... END)` -rakenteella voi laskea yhdessä kyselyssä monta summaa eri ehdoilla.
- Sama lomake ja sama PHP-tiedosto voivat sekä lisätä että muuttaa tietoja: ratkaisevaa on, onko lomakkeessa tietueen numero.
- `form.reset()` ei tyhjennä piilokenttiä, jos JavaScript on muuttanut niiden arvoa. Ne täytyy tyhjentää erikseen, muuten uusi tietue voisi korvata vanhan.
- Viereiset kuukaudet kannattaa laskea kuukauden ensimmäisestä päivästä: 31. päivästä laskettuna ”miinus kuukausi” voi hypätä väärään kuukauteen.

**Ongelmat ja ratkaisut:**
- Kun olin muuttanut script.js-tiedostoa, muokkauspainike ei avannut lomaketta, eikä tavallinen F5 auttanut. Syy: selain käytti välimuistiin tallennettua vanhaa versiota tiedostosta. Ensin auttoi Ctrl+F5, ja sen jälkeen lisäsin CSS- ja JS-tiedostojen osoitteisiin tiedoston muokkausajan (`filemtime`). Nyt selain lataa uuden version itse.

## Pe 11.12.
**Tunnit:** 3

**Mitä tein:**
- Tein tapahtumien suodatuksen tyypin (tulot tai menot) ja kategorian mukaan.
- Täytin testitaulukon ensimmäisen puoliskon (docs/testaus).
- Tein kuukauden menoista rengaskaavion kategorioittain. Kaaviossa on selite ja summat.

**Mitä opin:**
- Rengaskaavion voi tehdä pelkällä CSS:llä ilman kirjastoja.

**Ongelmat ja ratkaisut:**
- Mietin, mitä tapahtuu, jos osoitteeseen kirjoittaa käsin tyypin tai kategorian, jota ei ole olemassa, esimerkiksi `type=bogus` tai `category=99`. Jotta sivu ei menisi rikki eikä näyttäisi PHP:n varoituksia, tein tarkistuksen: tällaiset arvot jätetään huomiotta, ja sivulla näkyy tavallinen lista. 

## La 12.12.
**Tunnit:** 2,5

**Mitä tein:**
- Tein kuukausibudjetin: käyttöliittymän osa näyttää kuukauden menot suhteessa budjettiin, edistymispalkin ja jäljellä olevan summan.
- Tein toistuvat tapahtumat (kun sivu avataan, erääntyneet toistot lisätään automaattisesti, myös väliin jääneet). Toistoa voi muuttaa tai sen voi lopettaa avaamalla tapahtuman kynäkuvakkeella.

**Mitä opin:**
- Muotoa 2026-12-04 olevia päivämääriä voi verrata kuin tavallisia merkkijonoja.
- Toistuva tapahtuma kannattaa tallentaa sääntönä: mitä, kuinka paljon, kuinka usein ja milloin seuraavan kerran. Itse tapahtumat luodaan tämän säännön perusteella.

**Ongelmat ja ratkaisut (ennakoidut):**
- Jos toisto alkaa kuun 31. päivänä, 30-päiväisessä kuukaudessa ei ole sellaista päivää. Ratkaisu: tapahtuma lisätään kuukauden viimeiselle päivälle, ja seuraavassa kuussa taas 31. päivälle. Pidän ratkaisua kiistanalaisena tarkkuuden kannalta, mutta hyvänä kompromissina käyttökokemuksen (User Experience) kannalta.
- Jos kysely epäonnistuu kesken toistojen lisäämisen, samat toistot voitaisiin seuraavalla avauskerralla lisätä kahdesti. Ratkaisu: uusi päivämäärä tallennetaan sääntöön heti jokaisen lisätyn tapahtuman jälkeen.

## Su 13.12.
**Tunnit:** 1

**Mitä tein:**
Tänään työskentelin sovelluksen testauksen parissa. Testasin uusia toimintoja, erityisesti toistuvia tapahtumia. Kaikki testit menivät odotetusti, ja lisäsin ne testitaulukkoon (docs/testaus).

## Ma 14.12.
**Tunnit:** 3

**Mitä tein:**
- Työskentelin README-tiedoston ja dokumentaation parissa.

**Mitä opin:**
- Opin laatimaan projektin dokumentaation ja README-tiedoston.

**Ongelmat ja ratkaisut:**
- Ongelmia ei ollut.
