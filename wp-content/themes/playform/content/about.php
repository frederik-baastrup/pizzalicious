<?php
/** Teksten til Om-siden (inc/about.php). {WHO}, {MAIL} og {FACTS} udfyldes af koden. Forskellig på hvert site – kopiér den ikke. */

defined( 'ABSPATH' ) || exit;

return [
	'slug'    => 'om-os',
	'excerpt' => 'Pizzalicious er siden om pizza derhjemme: ovne, sten, spader, dej og opskrifter. Læs, hvem der står bag, og hvordan vi finder frem til vores anbefalinger.',
	'labels'  => [ 'more' => 'Se profil og artikler', 'owner' => 'Ejer', 'editor' => 'Ansvarlig redaktør', 'shops' => 'Butikker, vi samarbejder med', 'shops_url' => '/vores-butikker/', 'contact' => 'Kontakt' ],
	'html'    => <<<'HTML'
<p class="lead">Pizzalicious er en side for alle, der elsker hjemmelavet pizza. Her finder du ovne, udstyr, ingredienser og gode råd til at lave pizza, du er stolt af at sætte på bordet.</p>

<h2>Hvad er Pizzalicious?</h2>
<p>Pizza er noget af det hyggeligste, man kan lave sammen. Alle kan være med, og der er altid noget at blive bedre til. På Pizzalicious samler vi det, du skal bruge undervejs, uanset om du bager i den almindelige ovn eller har planer om en pizzaovn på terrassen.</p>
<p>Du kan sammenligne pizzaovne til gas, træpiller og el, pizzasten, bagestål, spader, æltemaskiner og mel fra <a href="/vores-butikker/">de butikker, vi samarbejder med</a>. Priserne opdateres hver dag.</p>

<h2>Guider og artikler om pizza</h2>
<p>I <a href="/koebsguide/">købsguiderne</a> gennemgår vi de vigtigste forskelle på udstyret og kommer med vores bud på de bedste modeller. I artiklerne handler det om selve bagningen: dej, hævetid, temperatur og de små greb, der giver en sprød bund og en luftig kant.</p>

<h2>Hvem står bag?</h2>
{WHO}
<p>Frederik Jensen er redaktør på Pizzalicious, som drives af hans virksomhed, Mondae. Siden er bevidst smal, for når alt handler om pizza, er der plads til at komme helt ned i detaljen.</p>

<h2>Sådan hænger det sammen</h2>
<p>Selve købet foregår i butikken, som du kommer til via vores links. Vi får provision af salget, og det er sådan, Pizzalicious bliver finansieret. Se, <a href="/saadan-vaelger-vi-produkter/">hvordan vi vælger produkterne i guiderne</a>, og <a href="/saadan-tjener-vi-penge/">hvordan vi tjener penge</a>.</p>

<h2>Del din pizza med os</h2>
<p>Har du et spørgsmål om udstyr, et godt tip til dejen eller et emne, vi skal tage op? Skriv til {MAIL}.</p>
{FACTS}
HTML,
];
