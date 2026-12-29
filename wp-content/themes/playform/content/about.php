<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Pizzalicious er siden om pizza derhjemme: ovne, sten, spader, dej og opskrifter. Læs, hvem der står bag, og hvordan vi finder frem til vores anbefalinger.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Pizzalicious handler om én ting: at din hjemmelavede pizza bliver bedre. Resten er detaljer om ovne, sten, mel og hævetid.</p>

<h2>Udstyr og viden samme sted</h2>
<p>Du kan sammenligne pizzaovne til gas, træ og el, pizzasten, bagestål, spader og ingredienser fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>. Vi er en lille side med et smalt emne, og sådan vil vi gerne have det. Så er der plads til at gå i dybden med fx, hvor varm en ovn skal blive, og hvad det gør ved bunden.</p>
<p>Ved siden af udvalget ligger <a href="/koebsguide/">guiderne</a> til dig, der står over for et køb, og artikler om dej og bagning til dig, der allerede har udstyret.</p>

<h2>Hvem er vi?</h2>
{WHO}
<p>"Vi" er først og fremmest Frederik Jensen, der er redaktør på Pizzalicious. Siden ligger under hans firma, Mondae. Vi sælger ikke selv ovne og er ikke ejet af nogen, der gør.</p>

<h2>Kan du stole på vores anbefalinger?</h2>
<p>Det synes vi, men du skal kende præmissen. Vi har ikke bagt i ovnene. Vores bud er en vurdering af temperatur, størrelse, brændsel, pris og garanti ud fra de oplysninger, der findes. <a href="/saadan-vaelger-vi-produkter/">Her er metoden bag</a>.</p>
<p>AI hjælper med at skrive guider og produkttekster, og vi tjekker tallene mod butikkernes data. Artikler, som nogen har betalt for, er mærket "Annonce".</p>
<p>Vi tjener penge, når et klik herfra ender med et køb. Pizzaovnen bliver ikke dyrere af den grund. <a href="/saadan-tjener-vi-penge/">Læs mere om provision</a>.</p>

<h2>Skriv endelig</h2>
<p>Gik noget galt med en opskrift, eller er der en ovn, vi bør se på? Send en mail til {MAIL}. Har du allerede købt og mangler hjælp til varen, er det butikken, du skal have fat i.</p>
{FACTS}
HTML,
];
