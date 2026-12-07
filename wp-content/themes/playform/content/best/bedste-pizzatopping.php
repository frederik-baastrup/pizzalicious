<?php
/**
 * Ny guide 30. nov. 2026 (søgeord "pizzatopping"). Fakta kun fra butikkernes produktdata. Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-pizzatopping',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'pizzatopping',
	'title'    => 'Pizzatopping: Vores bud på de 5 bedste italienske toppings og saucer',
	'excerpt'  => 'Gode toppings løfter en simpel pizza. Her er vores bud på de 5 bedste pizzatoppings og saucer – fra tomatsauce og artiskokcreme til grillede peberfrugter, salami og pistaciepesto.',
	'more_cat' => 'pizzatoppings',
	'intro'    => <<<'HTML'
<p>En god pizza er sjældent et spørgsmål om meget fyld. Den klarer sig bedst med få ting af høj kvalitet: en sauce med dybde, en salami med karakter og et enkelt grønt lag, som skiller sig ud. Netop derfor betyder det noget, hvilke toppings du vælger – ikke mindst når bunden er hjemmebagt og ovnen er varm.</p>
<p>Her har vi samlet 5 italienske toppings og saucer fra de butikker, vi samarbejder med. Du får en klassisk pizzasauce som base, en cremet artiskokbase til hvid pizza, grillede grøntsager, salami med fennikel og en pistaciepesto til dig, der vil prøve noget nyt. Under listen får du råd om, hvordan du kombinerer smagene, og hvordan du undgår, at pizzaen bliver våd.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8008825016420',
			'price'   => 19,
			'name'    => 'Rodolfi Pizza Sauce 400 g',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Italiensk pizzasauce, der giver en ensartet og velsmagende base uden besvær.',
			'why'     => <<<'HTML'
<p>Rodolfi Pizza Sauce er udviklet til pizzaentusiaster, der vil have en velsmagende og ensartet base uden besvær. Den er klar til brug, så du kan smøre den direkte på bunden uden at skulle koge og smage til.</p>
<p>Saucen er den enkle løsning til en klassisk pizza rossa, og den giver en tryg basis, uanset hvad du lægger ovenpå. En pakning på 400 g rækker til flere pizzaer, og prisen er lav.</p>
HTML,
			'good'    => [ 'Klassisk pizza rossa', 'Hverdagsbrug' ],
			'less'    => [ 'Dig, der vil lave sauce fra bunden' ],
		],
		[
			'ean'     => '8032697304835',
			'price'   => 30,
			'name'    => 'Ayo Alimenti Artiskokcreme',
			'role'    => 'Bedst til hvid pizza',
			'reviews' => [],
			'verdict' => 'Cremet artiskokbase fra Sardinien med hvidløg og sort peber – til pizza bianca uden tomatsauce.',
			'why'     => <<<'HTML'
<p>Artiskokcremen er lavet af håndplukkede, solmodne artiskokker fra Sardinien, blendet cremet med et strejf af hvidløg og sort peber. Den er tænkt som base til en pizza bianca, altså en hvid pizza uden tomatsauce.</p>
<p>Smør et tyndt lag på bunden, og tilføj ost og pålæg efter smag. Det er en hurtig måde at få en pizza, der smager anderledes end de sædvanlige, uden at du behøver andet end en krukke.</p>
HTML,
			'good'    => [ 'Pizza bianca', 'Dig, der vil prøve noget nyt' ],
			'less'    => [ 'Dig, der foretrækker tomatbasen' ],
		],
		[
			'ean'     => '8033866855189',
			'price'   => 70,
			'name'    => 'Mastrototaro Grillede Peberfrugter',
			'role'    => 'Bedst til grønne toppings',
			'reviews' => [],
			'verdict' => 'Søde, saftige peberfrugter med røgede noter fra grillen – gør en simpel pizza mere interessant.',
			'why'     => <<<'HTML'
<p>Grillningen fremhæver peberfrugtens naturlige sødme og tilfører ristede noter. Peberfrugterne er søde og saftige, og de kan få en ganske simpel pizza til at smage af meget mere end bare tomat og ost.</p>
<p>De er klar til brug og er et nemt alternativ til at grille og skrælle peberfrugter selv. Brug dem sammen med salami eller lidt chili, hvis du vil have kontrast til sødmen.</p>
HTML,
			'good'    => [ 'Vegetarpizza', 'Kombineret med salami' ],
			'less'    => [ 'Meget våde bunde, hvis du ikke dypper dem af først' ],
		],
		[
			'ean'     => '8008481807936',
			'price'   => 35,
			'name'    => 'Golfera Salame Di Finocchio',
			'role'    => 'Bedst til pålæg',
			'reviews' => [],
			'verdict' => 'Klassisk italiensk salami, hvor fennikelfrø giver karakteren – kendt som en favorit i Toscana.',
			'why'     => <<<'HTML'
<p>I Golferas salami stjæler aromatiske fennikelfrø rampelyset på den bedst tænkelige måde. Smagen er karakteristisk og anderledes end den almindelige pepperoni, og den er en klassiker i Toscana.</p>
<p>Læg den på, når pizzaen næsten er færdig, eller server den ved siden af. Den passer godt til grillede grøntsager og til en hvid pizza med artiskokcreme.</p>
HTML,
			'good'    => [ 'Dig, der vil have mere smag end pepperoni', 'Kombination med grønt' ],
			'less'    => [ 'Børn, der foretrækker mild smag' ],
		],
		[
			'ean'     => '8052744180274',
			'price'   => 80,
			'name'    => 'Sciara Pesto Di Pistacchio',
			'role'    => 'Til den kræsne',
			'reviews' => [],
			'verdict' => 'Cremet pesto med 60 % pistacienødder og ekstra jomfru olivenolie – en gourmetbase til pizza.',
			'why'     => <<<'HTML'
<p>Sciaras pistaciepesto er lavet med 60 % pistacienødder og ekstra jomfru olivenolie. Den er cremet og intens, og hver bid giver en hyldest til italiensk håndværk.</p>
<p>Brug den som base på en hvid pizza, eller smør lidt ovenpå en færdigbagt pizza med mozzarella og pålæg. Den er kraftig, så lidt rækker langt.</p>
HTML,
			'good'    => [ 'Gourmetpizza', 'Gaveidé til madelskere' ],
			'less'    => [ 'Nøddeallergi' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du toppings til pizza</h2>
<h3>Start med basen</h3>
<p>Basen sætter tonen. En klassisk tomatsauce er mild og syrlig, og den klarer næsten alt. Vil du ud over det, kan en creme af artiskok eller en pesto give en hvid pizza med mere dybde. Husk, at et tyndt lag er nok, ellers bliver bunden våd.</p>
<h3>Vælg få toppings</h3>
<p>To eller tre ting er som regel nok. Når der er for meget på, bliver varmen i ovnen for lav til at tilberede det hele, og bunden bliver blød. Tænk i kontraster: noget sødt, noget salt og noget, der giver friskhed.</p>
<h3>Pålæg og kød</h3>
<p>Salami og skinke lægges med fordel på, når pizzaen er næsten færdig, eller lige efter bagning, så de ikke tørrer ud. Kraftige pølser kan godt komme på fra begyndelsen, fordi fedtet smelter og giver smag til osten.</p>
<h3>Grønt og grillede grøntsager</h3>
<p>Grillede og marinerede grøntsager kan indeholde olie og væske. Dup dem tørre med køkkenrulle, før de kommer på pizzaen, så bunden holder sig sprød. Friske krydderurter lægges først på, når pizzaen er ude af ovnen.</p>
<h3>Chili og krydderier</h3>
<p>Oregano tilsættes før bagning, mens chili og olie ofte kommer på til sidst, så hver kan selv justere styrken. Se vores udvalg af <a href="/ingredienser/pizzatoppings/">pizzatoppings</a>, <a href="/ingredienser/tomater/">tomater og pizzasauce</a> og alle <a href="/ingredienser/">ingredienser til pizza</a> hos de butikker, vi samarbejder med. Mangler du en sten til bagningen, så læs vores guide til <a href="/bedste-pizzasten/">pizzasten</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste topping til pizza?', 'Det kommer an på smag, men klassikerne er mozzarella, salami, grillede grøntsager og basilikum. Vælg få toppings af god kvalitet frem for mange forskellige.' ],
		[ 'Hvor mange toppings skal en pizza have?', 'To til tre toppings er nok til de fleste pizzaer. Mere gør bunden våd og gør det svært for ovnen at nå at bage det hele.' ],
		[ 'Skal man bruge tomatsauce på pizza?', 'Nej, ikke altid. En pizza bianca laves uden tomatsauce, ofte med creme af artiskok eller pesto som base. Tomatsauce er dog klassikeren og giver en frisk syrlighed.' ],
		[ 'Hvordan undgår man, at pizzaen bliver våd?', 'Brug kun et tyndt lag sauce, og dup marinerede og grillede grøntsager tørre inden brug. Bag pizzaen i en meget varm ovn, så fugten fordamper hurtigt.' ],
		[ 'Hvornår lægger man salami på pizzaen?', 'Du kan lægge salami på fra begyndelsen, hvis du kan lide, at den bliver sprød i kanten. Vil du bevare mere saft, så læg den på de sidste minutter eller efter bagning.' ],
		[ 'Hvad kan man bruge i stedet for tomatsauce?', 'Artiskokcreme, pesto, creme fraiche, hvidløgsolie og olivenolie fungerer godt som base på en hvid pizza. Tilføj ost og pålæg efter smag.' ],
		[ 'Kan man bruge pesto som base på pizza?', 'Ja, især pistaciepesto og basilikumpesto fungerer godt som base eller som topping efter bagning. Brug et tyndt lag, da pesto er kraftig i smagen.' ],
		[ 'Hvordan holder man grillede grøntsager sprøde på pizza?', 'Lad dem dryppe af, eller dup dem med køkkenrulle, før de kommer på. Så undgår du, at olie og væske gør bunden blød.' ],
		[ 'Skal man bruge oregano på pizza?', 'Oregano er klassisk og giver duft og smag. Drys en smule over før bagning, eller server den tørret ved siden af, så hver kan krydre efter eget ønske.' ],
		[ 'Hvilke toppings passer til en vegetarisk pizza?', 'Grillede peberfrugter, artiskokker, soltørrede tomater, svampe og friske urter er oplagte. De giver både sødme, syre og dybde uden kød.' ],
	],
];
