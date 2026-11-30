<?php
/**
 * Omskrevet fra det gamle pizzalicious.dk (/bedste-bagestaal/). Fakta kun fra butikkernes produktdata. Ingen påstand om egne test.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-bagestaal',
	'title'    => 'Bagestål: Vores bud på de 4 bedste til sprød pizza og brød',
	'excerpt'  => 'Et bagestål fylder hele ovnristen og bager både pizza, brød og focaccia med en sprød bund. Her er vores bud på de 4 bedste bagestål fra de butikker, vi samarbejder med.',
	'more_cat' => 'bagestaal',
	'intro'    => <<<'HTML'
<p>Et bagestål er en stor stålplade, typisk firkantet, der ligger i ovnen som en ekstra bund. Det fungerer som en pizzasten, men leder varmen hurtigere og kan ikke knække. Fordi det fylder det meste af ovnristen, er det lige så godt til brød, focaccia og pizza på plade som til runde pizzaer.</p>
<p>Herunder er vores bud på de 4 bedste bagestål hos de butikker, vi samarbejder med, lige nu. Er du mest til runde pizzaer, så se også vores guide til <a href="/bedste-pizzastaal/">pizzastål</a>.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '7350101311721',
			'price'   => 439,
			'name'    => 'Kockums Jernverk bage/pizzastål 35 cm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Svensk bagestål i 6 mm kulstofstål fra SSAB, der gemmer varmen til både brød og pizza.',
			'why'     => <<<'HTML'
<p>Kockums Jernverk fremstiller stålet i Sverige, og pladen er 6 mm kulstofstål fra SSAB. Et stål i den tykkelse lagrer meget varme, og det er netop den varme, der giver brødet skorpe og en god krumme og pizzaen en sprød bund.</p>
<p>Det er et alsidigt valg til den almindelige ovn, hvis du skifter mellem pizza fredag og brød i weekenden. Kulstofstål skal plejes med et tyndt lag olie efter brug, så det ikke ruster.</p>
HTML,
			'good'    => [ 'Brød og pizza i samme ovn', 'Dig, der vil have et tykt stål' ],
			'less'    => [ 'Dig, der vil undgå at pleje stålet' ],
		],
		[
			'ean'     => '5700437334246',
			'price'   => 579,
			'name'    => 'Bagestålet',
			'role'    => 'Bedst dansk',
			'reviews' => [],
			'verdict' => 'Dansk bagestål i 6 mm SSAB-stål med 10 års brudgaranti – fås i tre størrelser, så det passer til din ovn.',
			'why'     => <<<'HTML'
<p>Bagestålet er udviklet i Danmark og lavet til den almindelige ovn. Pladen er 6 mm tyk og skåret af svensk kvalitetsstål fra SSAB, der leder varmen hurtigt ind i dejen. Det giver sprøde pizzabunde, men også rundstykker, baguettes og brød med en god skorpe.</p>
<p>Du vælger selv størrelsen: 35x40 cm passer i de fleste danske ovne, 33x38 cm i de nyere, smallere ovne og 30x40 cm i næsten alle. Mål den flade del af bageristen, så finder du den rigtige.</p>
<p>Stålet er fødevaregodkendt og har 10 års brudgaranti. Det bliver mørkere med årene og er lavet til at holde i generationer. Det er designet til ovnen, men kan også bruges på grillen.</p>
HTML,
			'good'    => [ 'Brød, boller og pizza i den almindelige ovn', 'Dig, der vil vælge en størrelse efter ovnen', 'Dig, der vil støtte et dansk produkt' ],
			'less'    => [ 'Dig, der helst vil have et rundt stål til kuglegrillen' ],
		],
		[
			'ean'     => '7350101312131',
			'price'   => 599,
			'name'    => 'Kockums Jernverk bage/pizzastål opfoldet 37x32 cm',
			'role'    => 'Bedst til grill og bål',
			'reviews' => [],
			'verdict' => 'Svensk bagestål med opfoldede kanter, der kan bruges i ovn, på grill, over bål og på kogepladen.',
			'why'     => <<<'HTML'
<p>Kockums Jernverk laver dette stål i Sverige af kulstofstål. Kanterne er foldet op, så det er 3 cm højt, 33 cm bredt og 37 cm langt, og det kan bruges i ovn, på grill, over åben ild og på alle typer kogeplader.</p>
<p>De høje kanter gør det til en mellemting mellem et bagestål og en pande – godt til pizza på plade og til at stege direkte på stålet.</p>
HTML,
			'good'    => [ 'Grill og bål', 'Pizza på plade' ],
			'less'    => [ 'Runde napolitanske pizzaer' ],
		],
		[
			'ean'     => '7350100570198',
			'price'   => 555,
			'name'    => 'Gourmetstål rundt pizzastål med greb 33 cm',
			'role'    => 'Bedst rundt stål',
			'reviews' => [],
			'verdict' => 'Rundt stål med greb i varmvalset stål fra svenske Gourmetstål – til ovn og grill.',
			'why'     => <<<'HTML'
<p>Gourmetstål laver en rund pendant til den italienske pizzasten i varmvalset stål, der er robust og holdbart. Denne udgave er 33 cm i diameter og har greb, så den er lettere at løfte ind og ud, og den kan bruges i ovnen og på grillen.</p>
<p>Et rundt stål udnytter ikke hele ovnristen som en firkantet plade, men det er nemt at have med ud til grillen. Stålet findes også i en større udgave på 49 cm.</p>
HTML,
			'good'    => [ 'Runde pizzaer på grillen', 'Dig, der vil have greb at løfte i' ],
			'less'    => [ 'Brød og focaccia på hele risten' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du et bagestål</h2>
<h3>Størrelse</h3>
<p>Mål ovnen, før du køber. Stålet skal kunne ligge på risten med lidt luft rundt om, så varmen kan cirkulere.</p>
<h3>Tykkelse og vægt</h3>
<p>Et tykt, tungt stål holder mest varme og er bedst, når du bager mange pizzaer eller store brød. Et tyndere stål bliver hurtigere varmt og er lettere at håndtere.</p>
<h3>Bagestål eller pizzasten?</h3>
<p>Stål leder varmen hurtigere og kan ikke knække. En pizzasten er billigere og lettere. Til den almindelige ovn, der ikke bliver så varm, giver stål som regel den sprødeste bund.</p>
<p>Se også vores guides til <a href="/bedste-pizzastaal/">pizzastål</a> og <a href="/bedste-pizzaspade/">pizzaspader</a>, og se alle <a href="/pizzasten/bagestaal/">bagestål</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor længe skal et bagestål varme op?', 'Giv det mindst 45 minutter ved ovnens højeste temperatur, så stålet er gennemvarmt.' ],
		[ 'Kan man bage brød på et bagestål?', 'Ja, et bagestål giver brød en god skorpe og en jævn bund – præcis som en bagesten.' ],
		[ 'Ruster et bagestål?', 'Kulstofstål kan ruste. Tør det af efter brug, og giv det et tyndt lag olie.' ],
	],
];
