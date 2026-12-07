<?php
/**
 * Ny guide 30. nov. 2026 (søgeord "bagesten"). Fakta kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-bagesten',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'bagesten',
	'title'    => 'Bagesten: Vores bud på de 5 bedste til pizza og brød – ovn og grill',
	'excerpt'  => 'En bagesten gemmer varmen og giver pizza, boller og brød en sprød, jævn bund. Her er vores bud på de 5 bedste bagesten – til den almindelige ovn, gasgrillen og Big Green Egg.',
	'more_cat' => 'pizzasten-sten',
	'intro'    => <<<'HTML'
<p>En bagesten er en tyk plade af sten eller keramik, du varmer op i ovnen eller på grillen, før dejen kommer på. Stenen lagrer varme og afgiver den roligt, så bunden bliver sprød og gylden i stedet for bleg og sej. Den suger desuden lidt fugt fra dejen, og det mærker du især på pizza, flade brød og boller.</p>
<p>Udvalget er stort, og forskellene er til at tage at føle på: runde eller rektangulære sten, tynde eller tykke, til ovnen eller til en bestemt grill. Her har vi samlet 5 bagesten fra de butikker, vi samarbejder med – fra en billig model med spade til en stor sten til Big Green Egg. Under listen får du hjælp til at vælge størrelse, forstå forskellen på sten og stål og undgå de fejl, der får stenen til at revne.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5745000869329',
			'price'   => 575,
			'name'    => 'Fredstone Rund Pizza- Og Bagesten Ø 40 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Rund bagesten på 40 cm i diameter og 1,6 cm tykkelse – en alsidig størrelse, der klarer både stor pizza og brød.',
			'why'     => <<<'HTML'
<p>Med en diameter på 40 cm er der god plads til en pizza i fuld størrelse, og den runde form gør det let at dreje pizzaen undervejs. Stenen er 1,6 cm tyk, og den er lavet til jævn varmefordeling, hurtig opvarmning og nem rengøring.</p>
<p>Størrelsen passer i de fleste ovne og på mange grills, og netop den alsidighed gør den til vores førstevalg. Du kan bruge den til pizza, men også til flade brød og boller, når pizzaaftenen er overstået.</p>
HTML,
			'good'    => [ 'Stor pizza i almindelig ovn', 'Pizza, boller og flade brød' ],
			'less'    => [ 'Meget små ovne' ],
		],
		[
			'ean'     => '5722002410896',
			'price'   => 201,
			'name'    => 'Funktion Pizzasten Med Spade 37,5 cm',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Bagesten på 37,5 cm med en medfølgende træspade – alt, du skal bruge for at komme i gang.',
			'why'     => <<<'HTML'
<p>Her får du både sten og spade i samme pakke. Spaden er af træ og gør det nemt at føre pizzaen ind på den varme sten, hvilket er det, mange kommer til at kæmpe med i starten. Stenen skal give den sprøde bund, du kender fra en traditionel stenovn.</p>
<p>Er du ny i pizzabagning og ikke vil investere i flere ting på én gang, er det en enkel måde at begynde på. Du kan altid opgradere til en tykkere sten senere, hvis du får mere lyst til at bage.</p>
HTML,
			'good'    => [ 'Nybegyndere', 'Sten og spade i ét køb' ],
			'less'    => [ 'Mange pizzaer i træk' ],
		],
		[
			'ean'     => '5706631070782',
			'price'   => 224,
			'name'    => 'Eva Solo Rund Bagesten 35,5 cm',
			'role'    => 'Bedst til brød og boller',
			'reviews' => [],
			'verdict' => 'Rund bagesten fra Eva Solo med porøs overflade, der lader brød og dej afgive fugt.',
			'why'     => <<<'HTML'
<p>Stenens porøse overflade lader dejen afgive sin væde, så brød og boller bliver hverken for tørre eller for våde. Den er beregnet til sprøde pizzabunde, boller og brød, og den kan bruges på gas.</p>
<p>Med 35,5 cm i diameter er den mindre end de store pizzasten, men det gør den lettere at håndtere og nemmere at passe ind i en almindelig ovn. Et godt valg til dig, der bager lidt af det hele og ikke kun pizza.</p>
HTML,
			'good'    => [ 'Brød og boller', 'Små og mellemstore ovne' ],
			'less'    => [ 'Store pizzaer' ],
		],
		[
			'ean'     => '5745000869060',
			'price'   => 475,
			'name'    => 'Fredstone Bagesten 44,5 x 30,5 cm (2,0 cm tykkelse)',
			'role'    => 'Bedst til gasgrill og kuglegrill',
			'reviews' => [],
			'verdict' => 'Rektangulær og 2,0 cm tyk bagesten, der passer til gasgrill og kuglegrill på 57 cm.',
			'why'     => <<<'HTML'
<p>Denne sten måler 44,5 x 30,5 cm og er 2,0 cm tyk. Den er lavet til gasgrill og kuglegrill på 57 cm, og med effektiv varmefordeling og isolerende egenskaber får du en sprød bund uden at maden brænder på.</p>
<p>Den rektangulære form udnytter risten godt, og du kan bage to mindre pizzaer eller et bredt brød ad gangen. Tykkelsen betyder, at stenen holder på varmen, også når låget har været åbent et øjeblik.</p>
HTML,
			'good'    => [ 'Gasgrill og kuglegrill', 'Flere små pizzaer på én gang' ],
			'less'    => [ 'Runde pizzaer i fuld størrelse' ],
		],
		[
			'ean'     => '0665719131539',
			'price'   => 1245,
			'name'    => 'Big Green Egg Bagesten XL 46 cm',
			'role'    => 'Til Big Green Egg',
			'reviews' => [],
			'verdict' => 'Bagesten i størrelse XL på 46 cm, lavet til at forvandle Egg’en til en hjemmebagerovn.',
			'why'     => <<<'HTML'
<p>Har du en Big Green Egg i størrelse XL, er det her, du finder stenen, der passer. Den kan forvandle grillen til en egentlig bagerovn, hvor du kan bage alt fra sprøde pizzaer og til brød og andet bagværk.</p>
<p>Prisen er højere end for de andre sten, men du betaler for et mærkeprodukt, der er lavet til netop denne grill. Mindre Egg-modeller har deres egne sten i andre størrelser.</p>
HTML,
			'good'    => [ 'Big Green Egg XL', 'Pizza og brød på grillen' ],
			'less'    => [ 'Almindelig ovn', 'Stram økonomi' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den rigtige bagesten</h2>
<h3>Mål ovnen eller grillen først</h3>
<p>Stenen skal kunne ligge fladt på risten med lidt luft hele vejen rundt, så varmen kan cirkulere. Mål ristens bredde og dybde, og tjek, at du stadig kan åbne ovndøren, når stenen ligger inde. På en grill skal du huske, at lågets højde sætter en grænse for, hvor tyk stenen kan være.</p>
<h3>Rund eller rektangulær</h3>
<p>En rund sten er oplagt, hvis du bager pizza og vil kunne dreje den undervejs. En rektangulær sten udnytter ovnristen bedre og passer til brød, focaccia og to mindre pizzaer ad gangen. Har du en grill, så er ofte formen givet af grillens rist, og mange producenter laver sten, der passer til netop deres modeller.</p>
<h3>Tykkelse</h3>
<p>En tyk sten holder længere på varmen og bager flere pizzaer i træk uden at miste temperatur. Til gengæld tager den længere tid at varme op, og den er tungere at løfte. En tynd sten bliver hurtigt varm, men afkøles også hurtigere, når du lægger kold dej på.</p>
<h3>Varm stenen langsomt op</h3>
<p>Sten kan revne, hvis den udsættes for pludselige temperaturændringer. Læg den i en kold ovn, og lad den følge med op i varme. Giv den mindst 30-45 minutter ved høj temperatur, før dejen kommer på. Hæld aldrig koldt vand på en varm sten, og lad den køle ned i ovnen, når du er færdig.</p>
<h3>Rengøring og pleje</h3>
<p>Skrab rester af med en spatel, og børst stenen af, når den er kold. Brug ikke sæbe, for den porøse overflade kan optage smagen. Pletter og mørke skjolder er helt normale og et tegn på, at stenen er i brug.</p>
<h3>Bagesten eller bagestål?</h3>
<p>Stål leder varmen hurtigere og kan ikke knække, mens sten er billigere og giver en mere blid varme. Er du i tvivl, så læs vores guides til <a href="/bedste-bagestaal/">bagestål</a> og <a href="/bedste-pizzastaal/">pizzastål</a>. Du kan også se vores samlede guide til <a href="/bedste-pizzasten/">pizzasten</a>, og alle <a href="/pizzasten/pizzasten-sten/">pizzasten og bagesten</a> hos de butikker, vi samarbejder med.</p>
HTML,
	'faq'      => [
		[ 'Hvad er en bagesten?', 'En bagesten er en tyk plade af sten eller keramik, du varmer op i ovnen eller på grillen, så den afgiver jævn varme til bunden af pizza, brød og boller. Den giver en sprødere bund end en almindelig bageplade.' ],
		[ 'Er en bagesten det samme som en pizzasten?', 'I praksis ja. Begge dele er varmegemmende sten til ovn og grill, og navnet varierer mest efter, hvad producenten vil fremhæve. Bagesten bruges ofte om sten, der også egner sig til brød og boller.' ],
		[ 'Hvor længe skal en bagesten varme op?', 'Giv den mindst 30-45 minutter i ovnen ved høj temperatur, så den er gennemvarm. Tykke sten har brug for lidt længere tid end tynde.' ],
		[ 'Skal bagestenen ligge i ovnen hele tiden?', 'Det kan den sagtens. Mange lader stenen blive liggende, fordi den hjælper med at holde en jævn temperatur. Husk bare, at ovnen bruger længere tid på at blive varm, og at stenen fylder på risten.' ],
		[ 'Kan man bruge en bagesten på gasgrillen?', 'Ja, mange bagesten passer til gasgrill og kuglegrill. Vælg en sten, der er lavet til grillens størrelse, og tjek, at låget kan lukke med stenen på risten.' ],
		[ 'Hvad gør man, hvis en bagesten revner?', 'Små revner betyder ikke nødvendigvis, at stenen er ubrugelig, men en sten, der går i stykker, skal udskiftes. Undgå fremover temperaturchok ved at varme stenen op og køle den ned langsomt.' ],
		[ 'Skal en bagesten smøres med olie eller vaskes med sæbe?', 'Nej. Brug hverken olie eller sæbe, for stenen er porøs og kan optage både smag og fedt. Skrab og børst den ren, når den er kold.' ],
		[ 'Skal man bruge bagepapir på en bagesten?', 'Det er ikke nødvendigt, men en smule mel eller semulje på spaden gør det let at få dejen til at glide ind. Bagepapir kan bruges, hvis du er nervøs, men skær det til, så det ikke hænger ud over stenen og brænder.' ],
		[ 'Hvilken tykkelse skal en bagesten have?', 'Tykkelser omkring 1,5-2 cm er almindelige og et godt kompromis. En tyk sten holder bedst på varmen, mens en tynd sten varmer hurtigere op.' ],
		[ 'Kan man bage brød på en bagesten?', 'Ja, en bagesten giver brød og boller en god skorpe og en jævn, sprød bund. Den porøse overflade lader dejen afgive fugt, så brødet ikke bliver klistret i bunden.' ],
	],
];
