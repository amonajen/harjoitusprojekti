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
