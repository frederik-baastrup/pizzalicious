<?php
/**
 * Opskrift: pizzasauce (14. dec. 2026, ejerens ønske). Billederne er genereret i ChatGPT i samme
 * "hjemmetagne" look som pizzadejen og ligger i assets/img/articles/pizzasauce/.
 * Oprettes som udgivet indlæg ved udrulning (playform_seed_articles) – findes indlægget, røres det ikke.
 */

defined( 'ABSPATH' ) || exit;

$img = static fn( string $f, string $alt ): string => '<figure class="wp-block-image"><img src="/wp-content/themes/playform/assets/img/articles/pizzasauce/' . $f . '" alt="' . $alt . '" width="1600" height="1200" loading="lazy" decoding="async"></figure>';

return [
	[
		'slug'    => 'pizzasauce',
		'title'   => 'Pizzasauce: Opskrift på italiensk tomatsauce til pizza – rå og kogt',
		'cat'     => 'Opskrifter',
		'status'  => 'publish',
		'img'     => 'articles/pizzasauce/pizzasauce-3-raa-sauce.jpg',
		'excerpt' => 'Sådan laver du pizzasauce som i Italien: en rå napolitansk sauce på fem minutter og en kogt sauce til den almindelige ovn – med mængder, tips og typiske fejl.',
		'html'    => '<p>En god pizzasauce er overraskende enkel. På en napolitansk pizzeria består den ofte kun af tomater, salt og et skvæt olivenolie – og den bliver slet ikke kogt. Saucen får sin smag i ovnen, oven på pizzaen. Det gør den hurtig at lave og frisk i smagen.</p>
<p>Her får du to opskrifter: den rå, italienske pizzasauce, som passer til en varm pizzaovn, og en kogt pizzasauce med hvidløg og oregano, som er bedre i en almindelig ovn, hvor pizzaen er længere tid om at bage. Begge giver sauce nok til 4–5 pizzaer. Mangler du en bund, så start med vores opskrift på <a href="/italiensk-pizzadej/">italiensk pizzadej</a>.</p>
' . $img( 'pizzasauce-1-ingredienser.jpg', 'Ingredienser til pizzasauce: en dåse hele flåede tomater, groft salt, olivenolie og frisk basilikum' ) . '

<h2>Rå pizzasauce (napolitansk)</h2>
<h3>Ingredienser til 4–5 pizzaer</h3>
<ul>
<li>1 dåse hele flåede tomater (400 g), gerne San Marzano</li>
<li>1 tsk salt (ca. 5 g)</li>
<li>1 spsk olivenolie (kan udelades)</li>
<li>Et par blade frisk basilikum</li>
</ul>

<h3>1. Knus tomaterne</h3>
<p>Hæld tomaterne i en skål, og knus dem med hænderne, til der ikke er hele stykker tilbage. Det tager et minut og giver en let grov sauce med lidt struktur. Fjern de hårde, hvide stilkender, hvis du finder nogen. Vil du have den mere jævn, kan du give den et par korte stød med en stavblender – men ikke mere, for blender du længe, bliver saucen lyserød og skummet, og kernerne kan give en bitter smag.</p>
' . $img( 'pizzasauce-2-knus.jpg', 'En hånd knuser hele flåede tomater i en hvid skål' ) . '

<h3>2. Smag til med salt og olie</h3>
<p>Rør salt og olivenolie i, og riv et par basilikumblade ned i saucen. Smag til. Saucen skal smage friskt af tomat og være let salt, for den bliver ikke saltet igen, når pizzaen er bagt. Er tomaterne syrlige, kan en lille knivspids sukker runde smagen af, men gode tomater har sjældent brug for det.</p>
' . $img( 'pizzasauce-3-raa-sauce.jpg', 'Færdig rå pizzasauce i en hvid skål med olivenolie og revet basilikum' ) . '

<p>Det er det hele. Saucen er klar med det samme, men den smager endnu bedre, hvis den står en time i køleskabet. Tag den ud lidt før brug, så den ikke er iskold, når den kommer på dejen.</p>

<h2>Kogt pizzasauce (til almindelig ovn)</h2>
<p>I en almindelig ovn bager pizzaen i 6–10 minutter i stedet for halvandet minut. Så når vandet i en rå sauce ikke at fordampe, og bunden kan blive blød i midten. En kogt sauce er tykkere og mere koncentreret i smagen – og den kan også bruges til pizzasnegle, calzone og pizza i bradepande.</p>
<h3>Ingredienser til 4–5 pizzaer</h3>
<ul>
<li>1 dåse hele flåede tomater (400 g)</li>
<li>2 spsk olivenolie</li>
<li>2 fed hvidløg i tynde skiver</li>
<li>1 tsk tørret oregano</li>
<li>1 tsk salt</li>
<li>1 knivspids sukker</li>
</ul>
<h3>Sådan gør du</h3>
<p>Varm olivenolien i en gryde ved middel varme, og lad hvidløgsskiverne stege et minut, til de dufter, men ikke tager farve – brændt hvidløg bliver bittert. Tilsæt de knuste tomater, oregano, salt og sukker, og lad saucen simre uden låg i 20–30 minutter. Rør en gang imellem. Saucen er færdig, når den er tyk nok til, at en ske trukket gennem gryden efterlader en tydelig rille. Lad den køle af før brug, for varm sauce gør dejen klæbrig og svær at få ind i ovnen.</p>
' . $img( 'pizzasauce-4-kogt-sauce.jpg', 'Tomatsauce med hvidløg simrer i en gryde på komfuret med en træske' ) . '

<h2>Hvilke tomater skal du bruge?</h2>
<ul>
<li><strong>Hele flåede tomater</strong> er det bedste valg. De er typisk plukket modne og har mere smag og mindre vand end hakkede tomater, og du bestemmer selv konsistensen.</li>
<li><strong>San Marzano</strong> er en italiensk tomatsort, der er sød, kødfuld og har få kerner. Det er den klassiske tomat til napolitansk pizza. Den er dyrere, men gør en forskel i en rå sauce, hvor tomaten står alene. Se efter mærket "DOP" på dåsen, hvis du vil have den ægte vare.</li>
<li><strong>Passata</strong> (sigtede tomater) giver en helt jævn sauce og er nem at bruge. Den kan være lidt tynd, så den egner sig bedst til den kogte sauce.</li>
<li><strong>Hakkede tomater</strong> fungerer i en kogt sauce, men indeholder ofte mere væske og en mindre fyldig smag.</li>
<li><strong>Friske tomater</strong> er sjældent et godt valg i Danmark uden for sæsonen. Om sommeren kan modne tomater give en dejlig sauce, men de skal koges, så vandet fordamper.</li>
</ul>
<p>Du finder tomater og andre råvarer til pizza under <a href="/ingredienser/">ingredienser</a>.</p>

<h2>Sådan kommer du sauce på pizzaen</h2>
<p>Brug 3–4 spiseskefulde sauce (ca. 80–100 g) til en pizza på 30 cm. Kom saucen midt på den udrullede dej, og fordel den i cirkler udad med bagsiden af en ske. Stop 1–2 cm fra kanten, så kanten kan hæve og blive luftig. Laget skal være tyndt – du skal næsten kunne ane dejen igennem enkelte steder.</p>
' . $img( 'pizzasauce-5-fordel.jpg', 'Pizzasauce fordeles i cirkler med bagsiden af en ske på en rå pizzabund' ) . '

<h2>Mængder</h2>
<ul>
<li><strong>1 pizza:</strong> ca. 100 g tomater og en knivspids salt</li>
<li><strong>4–5 pizzaer:</strong> 1 dåse (400 g) og 1 tsk salt</li>
<li><strong>8–10 pizzaer:</strong> 2 dåser (800 g) og 2 tsk salt</li>
</ul>

<h2>Krydderier – hvad passer i pizzasauce?</h2>
<p>I en klassisk napolitansk sauce er basilikum det eneste krydderi, og den kommer helst på efter bagningen, så den bevarer sin friske duft. Oregano er derimod typisk for pizza marinara og for den kogte sauce, og tørret oregano tåler varmen fint. Hvidløg giver dybde i den kogte sauce, mens chiliflager er oplagte, hvis du vil have en stærk pizza. Undgå at gøre saucen for kompleks: pizzaen har også ost og fyld, og saucen skal bære dem, ikke konkurrere med dem.</p>

<h2>Typiske fejl</h2>
<ul>
<li><strong>For meget sauce:</strong> Det er den mest almindelige fejl. Midten bliver våd, og fyldet glider af. Hold dig til 3–4 spiseskefulde pr. pizza.</li>
<li><strong>For tynd sauce:</strong> Hæld lidt af væsken fra dåsen fra, før du knuser tomaterne, eller kog saucen længere.</li>
<li><strong>Blendet for længe:</strong> Saucen bliver lys, luftig og kan smage bittert af kernerne. Knus med hånden eller blend kort.</li>
<li><strong>For sød:</strong> Sukker skal kun bruges til at runde syren af – en knivspids er nok.</li>
<li><strong>Varm sauce på dejen:</strong> Lad altid kogt sauce køle af først.</li>
</ul>

<h2>Opbevaring og frysning</h2>
<p>Pizzasauce kan holde sig 3–4 dage i en lukket beholder i køleskabet. Den kan også fryses i op til 3 måneder. Fyld saucen i en isterningebakke, og kom de frosne terninger i en fryserpose, når de er stivnet. Så kan du nøjes med at tø præcis den mængde op, du skal bruge – 3–4 terninger svarer til omtrent en pizza.</p>
' . $img( 'pizzasauce-6-frys.jpg', 'Pizzasauce frosset i portioner i en isterningebakke ved siden af en fryserpose' ) . '

<h2>Varianter</h2>
<ul>
<li><strong>Stærk sauce til pizza diavola:</strong> Tilsæt ½–1 tsk chiliflager eller lidt hakket frisk chili til den kogte sauce, eller rør lidt chiliolie i den rå sauce.</li>
<li><strong>Hvid sauce til pizza bianca:</strong> Rør 150 g crème fraîche eller ricotta sammen med lidt revet parmesan, salt, peber og et revet fed hvidløg. Den passer godt til kartoffel, rosmarin, svampe eller skinke.</li>
<li><strong>Sauce med bagte tomater:</strong> Halver 500 g modne tomater, drys med salt og olivenolie, og bag dem ved 200 °C i 40 minutter, før du moser dem. Det giver en sødlig, koncentreret sauce om sommeren.</li>
</ul>
' . $img( 'pizzasauce-7-pizza.jpg', 'Hjemmebagt pizza margherita med tomatsauce, mozzarella og frisk basilikum' ) . '

<h2>Udstyr, der hjælper</h2>
<p>Saucen kræver ikke andet end en skål og en ske. Men vil du have det bedste ud af en rå, napolitansk sauce, gør varmen hele forskellen: en <a href="/pizzaovne/">pizzaovn</a> bager pizzaen på et par minutter, så saucen forbliver frisk og saftig. Bager du i en almindelig ovn, giver en <a href="/pizzasten/">pizzasten eller et bagestål</a> en sprødere bund, der ikke bliver blød under saucen, og med en <a href="/pizzaspader/">pizzaspade</a> er det nemt at få pizzaen ind og ud. Du kan se mere udstyr under <a href="/tilbehoer/">tilbehør</a>.</p>
',
	],
];
