<?php
/**
 * Ny guide 25. nov. 2026 (søgeord "gas pizzaovn"). Kun gasdrevne ovne. Fakta kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-gas-pizzaovn',
	'date'     => '2026-11-25 10:00:00',
	'keyword'  => 'gas pizzaovn',
	'title'    => 'Gas pizzaovn: Vores bud på de 5 bedste i alle prisklasser',
	'excerpt'  => 'En gas pizzaovn er klar på et kvarters tid og kræver hverken brænde eller oprydning. Her er vores bud på de 5 bedste gasovne – fra kompakte modeller til store ovne med plads til flere pizzaer.',
	'more_cat' => 'gas-pizzaovn',
	'intro'    => <<<'HTML'
<p>Gas er den genvej, mange glemmer: Du skruer op, venter, til stenen er varm, og så bager du pizza efter pizza uden at tænke på glød, aske eller om ilden dør ud. Varmen er den samme fra første til sidste pizza, og det er netop det, der gør gasovnen til et godt valg, når du vil have lækker pizza på en tirsdag og ikke kun til store lejligheder.</p>
<p>Her har vi samlet 5 gasovne fra de butikker, vi samarbejder med – fra en lille og billig model til en stor ovn med to brændere. Under listen får du hjælp til at vælge størrelse, forstå forskellen på ovne med og uden roterende sten og undgå de typiske fejl, når du skal bruge gas udendørs.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5707582369475',
			'price'   => 1699,
			'name'    => 'Witt Fermo 14"',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Kompakt gasovn, der er bygget til stenbagt pizza på omkring et minut – den billigste vej ind i gaspizza i vores udvalg.',
			'why'     => <<<'HTML'
<p>Fermo er den nemme indgang til pizzabagning med gas. Ovnen er kompakt og gasdrevet og er lavet til stenbagt pizza, der er færdig på cirka et minut. Størrelsen på 14" giver plads til en ordentlig pizza uden at ovnen fylder en hel terrasse.</p>
<p>Prisen er den laveste blandt vores fem, og det gør Fermo til et fornuftigt første skridt, hvis du ikke ved, om pizzaovn bliver en fast vane. Du lærer at styre varme, tid og vending, og du skal ikke investere i en stor ovn, før du ved, hvad du bruger den til.</p>
HTML,
			'good'    => [ 'Første pizzaovn', 'Dig, der vil have en lav startpris', 'Små terrasser og altaner' ],
			'less'    => [ 'Familiepizzaer, der skal være ekstra store' ],
		],
		[
			'ean'     => '5707582040992',
			'eans'    => [ '5707582040992', '5707582040978' ],
			'price'   => 3090,
			'name'    => 'Witt Piccolo Rotante 13" inkl. toolbox',
			'role'    => 'Bedst til nem bagning',
			'reviews' => [],
			'verdict' => 'Kompakt gasovn med roterende sten, der leveres sammen med et værktøjssæt.',
			'why'     => <<<'HTML'
<p>Den roterende sten er løsningen på pizzabagningens mest irriterende øjeblik: at vende pizzaen, så den ikke brænder på den side, der vender mod flammen. Piccolo Rotante drejer stenen for dig, så du kan koncentrere dig om at servere.</p>
<p>Denne udgave følger med en toolbox, så du har værktøjet ved hånden fra første pizza. Ovnen er kompakt og lavet til napolitansk pizza, og designet er roligt nok til, at den kan stå fremme på terrassen hele sæsonen.</p>
HTML,
			'good'    => [ 'Dig, der ikke vil stå og vende pizzaer', 'Nybegyndere', 'Værktøj med i købet' ],
			'less'    => [ 'Meget store pizzaer' ],
		],
		[
			'ean'     => '5060967395194',
			'price'   => 2990,
			'name'    => 'Ooni Koda 2',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Kraftfuld og fleksibel gasovn med et bageareal på 39,5 cm – også til andet end pizza.',
			'why'     => <<<'HTML'
<p>Koda 2 rammer en sjælden balance: Den er kraftfuld nok til hurtig pizza, men fleksibel nok til, at du også kan lave mad i den. Bageområdet på 39,5 cm giver plads til store pizzaer, og gasdriften betyder, at ovnen er klar uden bøvl.</p>
<p>Den har et stort udvalg af tilbehør, så du kan bygge videre, når appetitten vokser: overtræk, pizzaspade og meget mere. For de fleste, der leder efter en gasovn til den faste pizzaaften, er det her et sikkert sted at starte.</p>
HTML,
			'good'    => [ 'Store pizzaer', 'Dig, der også vil lave anden mad', 'Fast pizzaaften i haven' ],
			'less'    => [ 'Dig, der vil have en roterende sten' ],
		],
		[
			'ean'     => '5060568343105',
			'price'   => 3990,
			'name'    => 'Ooni Koda 16',
			'role'    => 'Bedst til store pizzaer',
			'reviews' => [],
			'verdict' => 'Stor gasovn med plads til pizzaer på op til 40,6 cm og ildfaste fade.',
			'why'     => <<<'HTML'
<p>Koda 16 er til dig, der bager til hele familien. Det store bageareal giver plads til pizzaer på op til 40,6 cm i diameter, og du kan lige så godt sætte en ildfast fad med kartofler eller fisk ind.</p>
<p>Gas betyder ingen sod og intet kulstøv, så ovnen holder sig pæn, og oprydningen er hurtig. Det er en ovn, der gør det nemt at stå for en hel aften med pizza til mange.</p>
HTML,
			'good'    => [ 'Familiepizzaer', 'Ildfaste fade og anden mad', 'Dig, der vil undgå sod' ],
			'less'    => [ 'Små terrasser' ],
		],
		[
			'ean'     => '5060967396252',
			'price'   => 6690,
			'name'    => 'Ooni Koda 2 Max',
			'role'    => 'Bedst til selskaber',
			'reviews' => [],
			'verdict' => 'Gasovn med to brændere og en overflade på 61 cm – flere pizzaer eller et helt måltid ad gangen.',
			'why'     => <<<'HTML'
<p>Koda 2 Max er til selskabet. Den ekstra store overflade på 61 cm giver dig mulighed for at bage flere pizzaer eller tilberede et helt måltid på samme tid, og de to brændere gør det muligt at styre varmen over hele fladen.</p>
<p>Det er den dyreste ovn på listen, og den er overkill, hvis I er to. Men når gæsterne er mange, og kun én pizza ad gangen bliver for langsomt, er det den, der gør forskellen.</p>
HTML,
			'good'    => [ 'Selskaber og store familier', 'Flere pizzaer ad gangen', 'Hele måltider i ovnen' ],
			'less'    => [ 'Mindre husstande', 'Lille budget' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du en gas pizzaovn</h2>
<p>Alle gasovne bager hurtigt, men de er ikke ens at bruge. Her er de ting, der betyder mest i hverdagen. Se alle <a href="/pizzaovne/gas-pizzaovn/">gas pizzaovne</a> med aktuelle priser.</p>
<h3>Hvor stor skal ovnen være?</h3>
<p>Mål efter den pizza, du vil bage. En 13–14" ovn klarer en klassisk pizza til én person og er let at flytte. En 16" ovn rummer en familiepizza, og de største ovne har plads til flere ad gangen. Husk, at en større ovn også kræver mere plads til opbevaring og mere gas.</p>
<h3>Roterende sten eller ikke</h3>
<p>I en ovn med flammen bagerst bliver den ene side af pizzaen varmere end den anden, så du skal vende den undervejs. Det er en færdighed, der kommer med øvelse. En roterende sten klarer det for dig og er særligt rar for nybegyndere. Til gengæld er ovne uden roterende sten ofte billigere og enklere.</p>
<h3>Én eller to brændere</h3>
<p>En brænder giver nok varme til pizza. To brændere giver bedre kontrol over, hvor varmen lander, og er en fordel, når du vil bage større flader eller lave anden mad.</p>
<h3>Gasflaske, regulator og slange</h3>
<p>Tjek, om regulator og slange følger med – det gør de ikke altid. Gasflasken skal stå sikkert og i det fri, væk fra varmekilder. Kontrollér slange og samlinger, før du tænder, og luk for gassen, når du er færdig.</p>
<h3>Placering</h3>
<p>Stil ovnen på et stabilt, ikke-brændbart underlag med frit rum rundt om. Undgå vindudsatte steder: Blæst kan trække flammen skævt og forlænge opvarmningen. Brug aldrig en gasovn indendørs eller under et lukket tag.</p>
<h3>Det skal du også bruge</h3>
<p>En <a href="/bedste-pizzaspade/">pizzaspade</a>, et termometer til stenen og en <a href="/bedste-pizzaskaerer/">pizzaskærer</a>. Et <a href="/bedste-pizzaovn-overtraek/">overtræk til pizzaovnen</a> holder den pæn, når den ikke er i brug. Vil du sammenligne alle typer, så se vores guide til <a href="/bedste-pizzaovn/">pizzaovne</a>, eller kig på <a href="/bedste-elektrisk-pizzaovn/">elektriske pizzaovne</a>, hvis du vil bage indenfor.</p>
HTML,
	'faq'      => [
		[ 'Hvor lang tid tager det at varme en gas pizzaovn op?', 'Det varierer med model og vejr, men regn med omkring et kvarter til tyve minutter, før stenen er klar. Lad stenen blive ordentligt gennemvarm, så bunden bliver sprød.' ],
		[ 'Kan man bage andet end pizza i en gasovn?', 'Ja, mange gasovne kan bruges til brød, kød, grøntsager og retter i ildfaste fade. Se produktbeskrivelsen for, hvad den enkelte model er lavet til.' ],
		[ 'Er gas bedre end træ til pizzaovn?', 'Gas er hurtigere og nemmere at styre, og det giver ingen sod. Træ giver røgsmag, men kræver mere øvelse og tid. Det handler om, hvad du prioriterer.' ],
		[ 'Skal en gasovn have regulator?', 'Ja, du skal bruge en egnet regulator og slange til din gasflaske. Tjek, om de følger med ovnen, eller om du skal købe dem separat.' ],
		[ 'Kan en gasovn stå ude hele året?', 'Det er bedst at beskytte den mod vejret med et overtræk eller opbevare den tørt. Brug den aldrig i et lukket rum.' ],
	],
];
