<?php
/**
 * Opskrift: italiensk pizzadej (14. dec. 2026, ejerens ønske). Billederne er genereret i ChatGPT i ét ensartet,
 * "hjemmetaget" look og ligger i assets/img/articles/pizzadej/. Oprettes som udgivet indlæg ved udrulning
 * (playform_seed_articles) – findes indlægget allerede, røres det ikke.
 */

defined( 'ABSPATH' ) || exit;

$img = static fn( string $f, string $alt ): string => '<figure class="wp-block-image"><img src="/wp-content/themes/playform/assets/img/articles/pizzadej/' . $f . '" alt="' . $alt . '" width="1600" height="1200" loading="lazy" decoding="async"></figure>';

return [
	[
		'slug'    => 'italiensk-pizzadej',
		'title'   => 'Italiensk pizzadej: Opskrift på napolitansk pizzadej med lang hævning',
		'cat'     => 'Opskrifter',
		'status'  => 'publish',
		'img'     => 'articles/pizzadej/pizzadej-9-pizza.jpg',
		'excerpt' => 'Sådan laver du italiensk pizzadej som på en napolitansk pizzeria: få ingredienser, lang hævning i køleskabet og en luftig kant – trin for trin med billeder.',
		'html'    => '<p>Den bedste italienske pizzadej kræver ikke mange ingredienser – mel, vand, salt og en smule gær. Hemmeligheden er tid. Når dejen får lov at hæve langsomt i køleskabet i et til to døgn, udvikler den mere smag, bliver lettere at fordøje og får den luftige, boblede kant, man kender fra en god napolitansk pizza.</p>
<p>Opskriften giver 4 pizzaer på ca. 30 cm. Du kan bage dem i en pizzaovn eller i en almindelig ovn med pizzasten eller bagestål.</p>
' . $img( 'pizzadej-1-ingredienser.jpg', 'Ingredienser til italiensk pizzadej på en bordplade: mel, vand, salt, gær og en køkkenvægt' ) . '
<h2>Ingredienser til 4 pizzaer</h2>
<ul>
<li>600 g hvedemel tipo 00 (eller pizzamel)</li>
<li>390 g koldt vand</li>
<li>18 g salt</li>
<li>2 g tørgær eller 5 g frisk gær</li>
</ul>
<p>Vandmængden svarer til 65 % af melets vægt. Det giver en dej, der er nem at arbejde med, men stadig blød nok til en luftig kant. Er du vant til at bage pizza, kan du gå op til 68–70 % vand for en endnu lettere bund.</p>

<h2>Tip: Sådan måler du 2 g gær uden en præcis vægt</h2>
<p>De fleste køkkenvægte viser kun hele gram og er upræcise under 5 g. Så det er svært at ramme 2 g gær. Det letteste er at opløse en større mængde i vand og så tage en del af det med en ske:</p>
<ul>
<li><strong>Tørgær:</strong> Opløs 6 g tørgær i 90 ml lunkent vand. Hver spiseskefuld (15 ml) indeholder nu 1 g gær. Brug 2 spiseskefulde (30 ml) til dejen, og træk de 30 ml fra vandet i opskriften, så du kun bruger 360 g vand ud over gærvandet.</li>
<li><strong>Frisk gær:</strong> Opløs 15 g frisk gær i 90 ml vand. Hver spiseskefuld indeholder nu 2,5 g gær. Brug 2 spiseskefulde (5 g gær), og træk igen de 30 ml fra vandet.</li>
<li><strong>Uden vægt overhovedet:</strong> En jævn teskefuld tørgær vejer omkring 3 g. En god halv teskefuld er derfor tæt på de 2 g. Det er ikke helt præcist, men dejen tilgiver lidt – den hæver bare en anelse hurtigere eller langsommere.</li>
</ul>
<p>Resten af gærvandet kan du hælde ud – eller bruge til en ekstra portion dej.</p>

<h2>Sådan gør du – trin for trin</h2>
<h3>1. Rør mel og vand sammen</h3>
<p>Opløs gæren i vandet i en stor skål. Tilsæt melet lidt ad gangen, og rør med en grydeske, til der ikke er mere tørt mel tilbage. Dejen ser klumpet ud – det er helt fint. Lad den hvile under et viskestykke i 20 minutter. Imens optager melet vandet, og dejen bliver meget lettere at ælte bagefter.</p>
' . $img( 'pizzadej-2-roer-sammen.jpg', 'Mel og vand røres sammen til en klumpet pizzadej i en hvid skål' ) . '
<h3>2. Tilsæt salt og ælt</h3>
<p>Drys saltet over dejen, og ælt den på bordet i 8–10 minutter – eller 5–6 minutter i en røremaskine med dejkrog på lav hastighed. Dejen klistrer i starten, men bliver glat og elastisk, jo længere du ælter. Undgå at drysse for meget mel på, for så bliver dejen tør og bunden hård.</p>
' . $img( 'pizzadej-3-aelt.jpg', 'To hænder ælter en glat pizzadej på en bordplade med lidt mel' ) . '
<h3>3. Lav vinduesprøven</h3>
<p>Riv et lille stykke dej af, og træk det forsigtigt ud mellem fingrene. Kan du trække det så tyndt, at lyset skinner igennem uden at det revner, er glutenet udviklet nok. Revner det med det samme, så ælt et par minutter mere.</p>
' . $img( 'pizzadej-4-vinduesproeve.jpg', 'Vinduesprøven: pizzadej trækkes så tynd, at lyset skinner igennem' ) . '
<h3>4. Første hævning</h3>
<p>Læg dejen tilbage i skålen, dæk den til, og lad den hæve 2 timer ved stuetemperatur. Den skal ikke nødvendigvis fordoble sig – det meste af hævningen sker senere i køleskabet.</p>
<h3>5. Del og form dejkugler</h3>
<p>Del dejen i 4 lige store stykker på ca. 250 g. Fold kanterne ind mod midten, vend stykket, og rul det mod bordet med hånden, til du har en stram, glat kugle. Jo strammere overfladen er, jo bedre holder dejen formen, når den hæver.</p>
' . $img( 'pizzadej-5-dejkugler.jpg', 'Fire runde pizzadejkugler på en bordplade ved siden af en dejskraber' ) . '
<h3>6. Lang hævning i køleskabet</h3>
<p>Læg kuglerne i en lukket boks med god afstand, og stil dem i køleskabet i 24–48 timer. Den kolde, langsomme hævning er det, der giver smag og en let, sprød bund. Du kan også bruge en dejkasse, hvis du laver pizza ofte.</p>
' . $img( 'pizzadej-6-koeleskab.jpg', 'Fire dejkugler i en lukket plastboks i køleskabet' ) . '
<h3>7. Tag dejen ud i god tid</h3>
<p>Tag boksen ud 2–3 timer, før du skal bage. Dejen skal have stuetemperatur – ellers trækker den sig sammen, når du presser den ud. Kuglerne er nu hævet og bløde og har små luftbobler i overfladen.</p>
' . $img( 'pizzadej-7-haevet.jpg', 'Hævede pizzadejkugler i en plastboks efter et døgn i køleskabet' ) . '
<h3>8. Pres dejen ud med fingrene</h3>
<p>Drys lidt mel på bordet, læg en dejkugle ud, og pres den flad med fingerspidserne fra midten og ud. Lad en kant på 1–2 cm være urørt hele vejen rundt – det er den, der bliver luftig i ovnen. Brug ikke kagerulle, for den presser luften ud af dejen.</p>
' . $img( 'pizzadej-8-pres-ud.jpg', 'Fingerspidser presser en pizzadej ud fra midten, så kanten bliver tykkere' ) . '
<h3>9. Bag pizzaen</h3>
<ul>
<li><strong>I pizzaovn:</strong> Ved 430–480 °C tager en napolitansk pizza 60–90 sekunder. Drej pizzaen et par gange undervejs, så den bliver jævnt bagt.</li>
<li><strong>I almindelig ovn:</strong> Læg en pizzasten eller et bagestål i ovnen, og varm den op på højeste temperatur i mindst 45 minutter. Skyd pizzaen ind med en pizzaspade, og bag den i 6–8 minutter. Slå grillen til det sidste minut, hvis kanten mangler farve.</li>
</ul>
' . $img( 'pizzadej-9-pizza.jpg', 'Hjemmelavet pizza margherita med luftig kant på et skærebræt' ) . '

<h2>Typiske fejl – og hvordan du undgår dem</h2>
<ul>
<li><strong>Dejen trækker sig sammen:</strong> Den er for kold eller ikke hvilet nok. Lad den ligge 15 minutter mere, og prøv igen.</li>
<li><strong>Bunden er bleg og blød:</strong> Ovnen eller stenen er ikke varm nok. Giv stenen længere tid, og bag på den højeste temperatur.</li>
<li><strong>Kanten er flad:</strong> Dejen er presset ud helt til kanten, eller der er brugt kagerulle. Lad kanten være i fred.</li>
<li><strong>Dejen er tør og svær at forme:</strong> Der er brugt for meget mel ved æltning. Brug så lidt mel som muligt på bordet.</li>
<li><strong>Dejen har hævet for meget:</strong> Kom den i køleskabet hurtigere næste gang, eller brug lidt mindre gær.</li>
</ul>

<h2>Udstyr, der gør det nemmere</h2>
<p>Du kan lave god pizzadej med en skål og dine hænder. Men vil du bage pizza tit, gør det rigtige udstyr en stor forskel: en <a href="/pizzaovne/">pizzaovn</a> når de høje temperaturer, der giver den luftige kant, en <a href="/pizzasten/">pizzasten eller et bagestål</a> giver en sprød bund i den almindelige ovn, og en <a href="/pizzaspader/">pizzaspade</a> gør det let at få pizzaen ind og ud. Æltningen kan du overlade til en <a href="/dej/">æltemaskine</a>, og hvis du vil ramme den rigtige konsistens, kan det betale sig at bruge rigtigt <a href="/ingredienser/">pizzamel</a>.</p>
',
	],
];
