<!--Läser datan från formuläret. Nyckeln är fältets name-attribut. -->
<!-- ?? "" ger tom text om ett värde saknas, till exempel om ingen radioknapp är vald.-->
<?php 

$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$phone = $_POST['phone'] ?? "";
$subject = $_POST['subject'] ?? "";
$contact = $_POST['contact'] ?? "";
$text = $_POST['text'] ?? "";

?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- SEO: egen titel och beskrivning på varje sida -->s
  <title>Tack – Magdalena Andersson</title>
  <meta name="description" content="Bekräftelse av ditt meddelande har skickats">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <!-- aria-label och aria-current: skärmläsaren säger vilken meny det är och vilken sida man står på -->
    <nav class="main-nav" aria-label="Huvudmeny">

      <ul class="main-nav__list">
        <!--Navigering till alla sidor-->
        <li><a class="main-nav__link" href="index.html">Om mig</a></li>
        <li><a class="main-nav__link" href="kompetenser.html">Kompetenser</a></li>
        <li><a class="main-nav__link" href="projekt.html">Projekt</a></li>
        <li><a class="main-nav__link" href="utbildning.html">Utbildning</a></li>
        <li><a class="main-nav__link" href="cv.html">CV</a></li>
        <li><a class="main-nav__link" href="kontakt.html">Kontakt</a></li>
      </ul>
    </nav>
    
  </header>
 <main>
  <!-- Svaret visas med datan från formuläret. htmlspecialchars() gör att kod som skrivits i formuläret visas som text och inte körs (skydd mot XSS) -->
  <section class="thank-you">
    <h1 class= "thank-you__heading"> Tack för ditt meddelande! </h1>
    <p class= "thank-you__text"> Hej <?=htmlspecialchars ($name)?>, ditt ärende gäller <?=htmlspecialchars ($subject)?></p>
    <p class= "thank-you__text"> Jag kontaktar dig via <?=htmlspecialchars ($contact)?></p>
    <p class= "thank-you__text"> Ditt meddelande: <?=htmlspecialchars ($text)?></p>
    <!-- Länk tillbaka, så att tangentbordsanvändare snabbt kommer vidare efter svaret -->
    <a class= "thank-you__link" href="index.html">Tillbaka till startsidan</a>
  </section>

 </main>

  <footer class="site-footer">
    <p class="site-footer__text">Kontakta mig</p>
  
    <!-- alt läses upp för den som inte ser bilden. width och height reserverar ytan innan bilden laddas --><!-- alt läses upp för den som inte ser bilden. width och height reserverar ytan innan bilden laddas -->
    <a class="site-footer__link" href="mailto:magdalena.andersson@example.com">Skicka e-post till mig</a>
    <a class="site-footer__link" href="https://www.linkedin.com">Magdalena på LinkedIn</a>

    <!-- JS: När man klickar kopieras e-postadressen och ett meddelande visas i copy-message-->
    <button type="button" class="site-footer__button" data-js-action="copy-email" 
        data-email="magdalena.andersson@example.com">
         Kopiera e-postadress
    </button>
    <p class="site-footer__message" data-js-target="copy-message" aria-live="polite"></p>
  </footer>
</body>
</html>