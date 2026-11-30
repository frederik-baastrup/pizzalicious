<?php
/**
 * Ny guide 30. nov. 2026 (søgeord "witt pizzaovn"). Fakta kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-witt-pizzaovn',
	'date'     => '2026-11-30 10:10:00',
	'keyword'  => 'Witt pizzaovn',
	'title'    => 'Witt pizzaovn: Vores bud på de 5 bedste modeller',
	'excerpt'  => 'Fermo, Piccolo Rotante, eGNITE eller Etna? Her er vores bud på de 5 bedste Witt-pizzaovne fra de butikker, vi samarbejder med – og hvilken der passer til dig.',
	'more_cat' => 'pizzaovne',
	'intro'    => <<<'HTML'
<p>Witt er det danske mærke, mange tænker på, når talen falder på pizzaovne med skandinavisk design. Serien er stor, og navnene kan være svære at holde ud fra hinanden: Fermo har fast sten, Rotante har roterende sten, eGNITE er elektrisk, og Etna er den store model til hele familien. Modellerne findes i flere størrelser og med eller uden værktøjssæt, så det er nemt at komme til at vælge forkert.</p>
<p>Her har vi sat 5 Witt-ovne op mod hinanden og forklaret, hvad der adskiller dem, og hvem de passer til. Under listen får du en guide til at vælge mellem gas og elektrisk, fast eller roterende sten og 13", 14" eller 16".</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5707582369475',
			'price'   => 1725,
			'name'    => 'Witt Fermo 14"',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Kompakt gasovn til stenbagt pizza på omkring et minut – det billigste Witt-valg i vores udvalg.',
			'why'     => <<<'HTML'
<p>Fermo er indgangen til Witts univers. Den er en kompakt, gasdrevet pizzaovn, der er lavet til stenbagt pizza på blot et minut. Størrelsen er 14", og det er nok til en pizza, der kan mætte en eller to.</p>
<p>Den har fast sten, så du skal selv vende pizzaen undervejs. Det lærer du hurtigt, og til gengæld er ovnen enklere og billigere end modellerne med roterende sten. Et godt valg til dig, der vil have en Witt, uden at prisen løber løbsk.</p>
HTML,
			'good'    => [ 'Første Witt', 'Altan og små terrasser', 'Dig, der vil lære at vende pizzaen selv' ],
			'less'    => [ 'Dig, der vil have, at ovnen drejer pizzaen' ],
		],
		[
			'ean'     => '5707582031433',
			'price'   => 2299,
			'name'    => 'Witt Piccolo Rotante 13"',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Gasovn med roterende sten, der kan nå 500 °C og bage sprøde bunde på få minutter.',
			'why'     => <<<'HTML'
<p>Piccolo Rotante er serien, hvor den roterende sten gør forskellen. Du slipper for at vende pizzaen midt i bagningen, og varmen fordeler sig jævnt, så bunden bliver sprød hele vejen rundt. Ovnen kan nå 500 °C, og det er nok til napolitansk pizza, men også til fladbrød og andre retter.</p>
<p>Den er lille nok til altanen og stor nok til almindelig familiebrug. Alt i alt den mest afbalancerede Witt for de fleste, der vil have en gasovn med nem bagning.</p>
HTML,
			'good'    => [ 'Nybegyndere', 'Dig, der ikke vil vende pizzaen', 'Altan og terrasse' ],
			'less'    => [ 'Meget store pizzaer' ],
		],
		[
			'ean'     => '5707582362766',
			'eans'    => [ '5707582362766', '5707582362742' ],
			'price'   => 4949,
			'name'    => 'Witt Piccolo Rotante 16" inkl. toolbox',
			'role'    => 'Bedst som komplet pakke',
			'reviews' => [],
			'verdict' => 'Gasdrevet 16"-ovn med roterende sten, leveret sammen med et værktøjssæt.',
			'why'     => <<<'HTML'
<p>Den store udgave af Piccolo Rotante bager 16" pizzaer og leveres med et værktøjssæt i en toolbox. Det betyder, at du har det vigtigste udstyr, så snart ovnen er pakket ud, og du slipper for at lede efter spade, skærer og børste hver for sig.</p>
<p>Den roterende sten arbejder som på de mindre modeller og gør bagningen enkel. Det er et valg til familier, der laver pizza ofte og vil have plads til store pizzaer og alt tilbehør i ét køb.</p>
HTML,
			'good'    => [ 'Familier', 'Store pizzaer', 'Alt udstyret med i ét køb' ],
			'less'    => [ 'Små terrasser' ],
		],
		[
			'ean'     => '5707582370723',
			'eans'    => [ '5707582370723', '5707582370716' ],
			'price'   => 4990,
			'name'    => 'Witt eGNITE Control 13"',
			'role'    => 'Bedst uden gas',
			'reviews' => [],
			'verdict' => 'Kompakt elektrisk pizzaovn i moderne design, der giver styr på varmen uden gasflaske.',
			'why'     => <<<'HTML'
<p>eGNITE Control er Witts elektriske pizzaovn i 13". Den er bygget til dem, der vil have pizzaoplevelsen uden gasflaske, og den er beskrevet som kompakt og moderne med intuitiv betjening og avanceret varmeteknologi.</p>
<p>Du slipper for gas og regulator, og det gør den nem at bruge for dem, der vil have kontrol over varmen. Tjek, at du har den rigtige stikkontakt i nærheden, og at ovnen kan stå sikkert.</p>
HTML,
			'good'    => [ 'Dig, der ikke vil bruge gas', 'Stabil varme', 'Moderne design' ],
			'less'    => [ 'Dig, der vil have åben ild' ],
		],
		[
			'ean'     => '5707582008558',
			'price'   => 4999,
			'name'    => 'Witt Etna Fermo',
			'role'    => 'Bedst til store pizzaer',
			'reviews' => [],
			'verdict' => 'Ekstra stor pizzaovn, der kan bage en 40,5 cm bred pizza – med sammenklappelige ben.',
			'why'     => <<<'HTML'
<p>Etna Fermo er den store Witt: Den er ekstra stor, så du kan lave en pizza på 40,5 cm til hele familien. Benene står på gummifødder og kan foldes væk, når ovnen skal opbevares, og indeni er ovnen U-formet.</p>
<p>Den har fast sten, så du skal vende pizzaen selv. Til gengæld får du plads til store pizzaer og en ovn, der kan stå som midtpunkt til havefesten.</p>
HTML,
			'good'    => [ 'Store pizzaer', 'Havefester', 'Dig, der vil bage mange pizzaer' ],
			'less'    => [ 'Altan og lille opbevaring' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en Witt pizzaovn</h2>
<p>Witt-serien er overskuelig, når du kender reglerne. Se alle <a href="/pizzaovne/">pizzaovne</a> i butikkerne, vi samarbejder med.</p>
<h3>Fermo eller Rotante</h3>
<p>Fermo betyder fast sten: Du vender pizzaen selv med en spade. Rotante har en roterende sten, som drejer pizzaen for dig. Rotante er nemmere for nybegyndere og giver mere jævn bagning, mens Fermo er enklere og billigere.</p>
<h3>Gas eller elektrisk</h3>
<p>Gasmodellerne bager hurtigt og kan stå på terrassen, men kræver gasflaske, regulator og slange. eGNITE er elektrisk og kræver kun strøm. Begge typer skal stå udendørs eller et sted med god udluftning, og du skal tjekke producentens anvisninger. Læs også vores guides til <a href="/bedste-gas-pizzaovn/">gas pizzaovne</a> og <a href="/bedste-elektrisk-pizzaovn/">elektriske pizzaovne</a>.</p>
<h3>Størrelse: 13", 14" eller 16"</h3>
<p>13–14" er en klassisk pizza til en eller to. 16" giver plads til en stor pizza eller en familiepizza. Etna er størst og har en pizza på 40,5 cm. Husk, at større ovne fylder mere og kræver mere gas.</p>
<h3>Toolbox og tilbehør</h3>
<p>Nogle modeller leveres med værktøjssæt. Er det ikke med, skal du bruge en <a href="/bedste-pizzaspade/">pizzaspade</a>, en <a href="/bedste-pizzaskaerer/">pizzaskærer</a> og et <a href="/bedste-pizzaovn-overtraek/">overtræk</a>. Se også vores samling af <a href="/bedste-pizzaovn-tilbehoer/">pizzaovn tilbehør</a>.</p>
<h3>Farver</h3>
<p>Mange Witt-modeller fås i flere farver, fx grøn og sort. Farven påvirker ikke bagningen, så vælg den, der passer til din terrasse.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste Witt pizzaovn?', 'Piccolo Rotante 13" er den mest afbalancerede Witt for de fleste, fordi den roterende sten gør bagningen nem. Fermo er det billigste valg, og Etna er bedst til store pizzaer.' ],
		[ 'Hvad er forskellen på Witt Fermo og Rotante?', 'Fermo har fast sten, så du selv vender pizzaen. Rotante har en roterende sten, som drejer pizzaen for dig, så den bages jævnt uden at du skal røre ved den.' ],
		[ 'Hvor varm bliver en Witt pizzaovn?', 'Piccolo Rotante 13" kan nå op på 500 °C. Det er nok til napolitansk pizza, som bages på få minutter.' ],
		[ 'Kan man bruge en Witt pizzaovn på altanen?', 'Mange mindre modeller kan, men tjek husordenen og reglerne for gas, før du tænder. Brug aldrig ovnen under tag eller indendørs.' ],
		[ 'Findes der en elektrisk Witt pizzaovn?', 'Ja, Witt eGNITE Control er en elektrisk pizzaovn i 13". Den kræver strøm og ikke gas, så den er nem at bruge for dem, der ikke vil have en gasflaske.' ],
		[ 'Hvor stor en pizza kan man bage i en Witt?', 'Fermo er på 14", Piccolo Rotante findes i 13" og 16", og Etna kan bage en pizza på 40,5 cm. Vælg efter hvor stor en pizza du vil lave.' ],
		[ 'Skal jeg bruge gasflaske til en Witt pizzaovn?', 'Gasmodellerne kræver en gasflaske, regulator og slange. Tjek, hvad der følger med den enkelte ovn, så du ved, om du skal købe noget ekstra.' ],
		[ 'Følger der tilbehør med en Witt pizzaovn?', 'Det afhænger af modellen. Versionerne med toolbox leveres med et værktøjssæt, mens andre modeller sælges uden. Tjek produktbeskrivelsen.' ],
		[ 'Hvor lang tid tager det at bage pizza i en Witt?', 'Fermo er beskrevet som en ovn, der bager stenbagt pizza på omkring et minut. Husk, at ovnen først skal varmes op, før du bager.' ],
		[ 'Hvordan vedligeholder man en Witt pizzaovn?', 'Lad ovnen køle af, børst stenen af, og tør ydersiden af med en fugtig klud. Brug et overtræk, når ovnen står ude, så den holder længere.' ],
	],
];
