<?php
/**
 * Omskrevet fra det gamle pizzalicious.dk (/bedste-pizzaspade-test/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-pizzaspade',
	'title'    => 'Pizzaspade: Vores bud på de 5 bedste i træ og metal',
	'excerpt'  => 'Pizzaspaden er det vigtigste stykke værktøj ved pizzaovnen. Her er vores bud på de 5 bedste pizzaspader i træ og metal fra de butikker, vi samarbejder med.',
	'more_cat' => 'pizzaspader',
	'intro'    => <<<'HTML'
<p>Uden en pizzaspade kommer pizzaen ikke ind i ovnen – i hvert fald ikke i ét stykke. Spaden bruges til at flytte den rå pizza over på den varme sten og til at tage den ud igen. Der findes spader i træ og bambus, som dejen hænger mindre fast i, og spader i aluminium, der er tynde og glider let ind under den færdige pizza.</p>
<p>Herunder er vores bud på de 5 bedste pizzaspader hos de butikker, vi samarbejder med, lige nu.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5060568341149',
			'price'   => 499,
			'name'    => 'Ooni perforeret pizzaspade 35,5 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Perforeret aluminiumsspade, hvor hullerne lader damp og overskydende mel slippe væk.',
			'why'     => <<<'HTML'
<p>Hullerne i en perforeret pizzaspade lader varmen fra pizzaens bund slippe væk, før den lægger sig som damp, der kan gøre bunden mindre sprød. Det overskydende mel falder også igennem hullerne i stedet for at brænde på stenen.</p>
<p>Med 35,5 cm passer den til store pizzaer og 16" ovne.</p>
HTML,
			'good'    => [ 'Store pizzaovne', 'Sprød bund uden brændt mel' ],
			'less'    => [ 'Små 12" ovne' ],
		],
		[
			'ean'     => '5020403091448',
			'price'   => 205,
			'name'    => 'Genware pizzaspade i akacietræ 33 cm',
			'role'    => 'Bedst i træ',
			'reviews' => [],
			'verdict' => 'Rund spade i massivt akacietræ, som du kan forme pizzaen på og bagefter sætte på bordet.',
			'why'     => <<<'HTML'
<p>Genwares spade er skåret i massivt akacietræ og har en diameter på 33 cm. Træ er det klassiske materiale til at bygge pizzaen på, fordi den rå dej ikke klistrer så let fast som på metal – især med et drys mel eller semolina.</p>
<p>Spaden er lige så meget tænkt til bordet: Når pizzaen er bagt, kan den skæres ud og serveres direkte på træet. Til at hente pizzaen ud af en meget varm ovn er en tynd metalspade som regel lettere at få ind under bunden.</p>
HTML,
			'good'    => [ 'At bygge pizzaen på spaden', 'Servering ved bordet' ],
			'less'    => [ 'At tage pizzaen ud af ovnen' ],
		],
		[
			'ean'     => '7350101113769',
			'price'   => 299,
			'name'    => 'Mareld pizzavender perforeret',
			'role'    => 'Bedst til at vende pizzaen',
			'reviews' => [],
			'verdict' => 'Perforeret pizzavender til at dreje pizzaen inde i ovnen, så den bager jævnt hele vejen rundt.',
			'why'     => <<<'HTML'
<p>En pizzavender er ikke til at sætte pizzaen ind med – den er til arbejdet, mens pizzaen bager. Mareld har lavet den til at dreje pizzaen inde i pizzaovnen, så hele pizzaen får sin del af varmen, og kanten ikke brænder på den ene side, mens den anden er bleg.</p>
<p>Bladet er perforeret, så overskydende mel kan falde fra. Den er især nyttig i en ovn med flamme i den ene side og uden roterende sten, og den er et godt supplement til en almindelig spade, ikke en erstatning.</p>
HTML,
			'good'    => [ 'Pizzaovne med flamme i den ene side', 'Jævnt bagt kant' ],
			'less'    => [ 'Dig, der kun vil have én spade' ],
		],
		[
			'ean'     => '6410416147987',
			'price'   => 370,
			'name'    => 'Mustang Premium pizzaspade 33 cm',
			'role'    => 'Robust allround-spade',
			'reviews' => [],
			'verdict' => 'Let og holdbar pizzaspade i aluminium på 33 cm – en solid mellemstørrelse.',
			'why'     => <<<'HTML'
<p>Mustang Premium pizzaspaden er lavet i aluminium, så den er både let og holdbar. Den er et robust og pålideligt redskab til både hobbykokke og pizzafans.</p>
HTML,
			'good'    => [ 'Pizzaovne på 12–13"', 'Dig, der vil have en robust metalspade' ],
			'less'    => [ 'De største pizzaer' ],
		],
		[
			'ean'     => '7350100570075',
			'price'   => 201,
			'name'    => 'Gourmetstål pizzaspade i aluminium',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Let aluminiumsspade med træskaft, der vejer 0,5 kg og glider ind under pizzaen i både ovn og grill.',
			'why'     => <<<'HTML'
<p>Gourmetståls pizzaspade er til dig, der vil have en enkel spade i metal uden at bruge mange penge. Bladet er i kraftigt aluminium, der glider let ind under den færdige pizza, og skaftet er i træ, så det er behageligt at holde. Den er lige så god ved grillen som ved ovnen.</p>
<p>Spaden er 30,5 cm bred og 58 cm lang og vejer kun 0,5 kg. Det gør den nem at styre, også når pizzaen skal hurtigt ud af en varm ovn.</p>
<p>På skaftet sidder en krog, så du kan hænge spaden op, når den ikke er i brug. Vask den i hånden – den tåler ikke opvaskemaskine.</p>
HTML,
			'good'    => [ 'Pizza på grillen og i ovnen', 'Lavt budget', 'Dig, der vil hænge spaden op' ],
			'less'    => [ 'Kan ikke komme i opvaskemaskinen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en pizzaspade</h2>
<h3>Træ eller metal?</h3>
<p>Rå dej hænger mindre fast i træ og bambus, så en træspade er bedst til at bygge pizzaen på og sætte den ind. En tynd metalspade glider lettere ind under den færdige pizza og er bedst til at tage den ud. Mange har en af hver.</p>
<h3>Perforeret</h3>
<p>Hullerne lader overskydende mel falde fra, så det ikke brænder på stenen og giver en bitter smag.</p>
<h3>Størrelse</h3>
<p>Spaden skal være lidt større end pizzaen – men ikke større end ovnens åbning. Til en 12" ovn passer en spade på ca. 30 cm, til en 16" ovn ca. 35–40 cm.</p>
<h3>Pizzavender</h3>
<p>En lille, rund spade på et langt skaft bruges til at dreje pizzaen inde i ovnen, så den bager jævnt. Den er praktisk, hvis din ovn ikke har roterende sten.</p>
<p>Se også vores guides til <a href="/bedste-pizzaovn/">pizzaovne</a> og <a href="/bedste-pizzaskaerer/">pizzaskærere</a>, og se alle <a href="/pizzaspader/">pizzaspader</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvordan undgår man, at pizzaen hænger fast i spaden?', 'Drys spaden med lidt mel eller semolina, byg pizzaen hurtigt, og ryst spaden let, før du sætter den ind, så du kan mærke, at pizzaen glider.' ],
		[ 'Hvor stor skal en pizzaspade være?', 'Lidt større end pizzaen, men den skal kunne komme ind gennem ovnens åbning. Ca. 30 cm til en 12" ovn og 35–40 cm til en 16" ovn.' ],
		[ 'Hvad er en perforeret pizzaspade?', 'En metalspade med huller, så overskydende mel falder fra og ikke brænder på stenen.' ],
	],
];
