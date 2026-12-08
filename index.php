<?php
header('Vary: Accept');
header('Link: </llms.txt>; rel="describedby"; type="text/plain", </index.md>; rel="alternate"; type="text/markdown"');
// Les agents qui demandent du Markdown reçoivent index.md au lieu du HTML.
if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/markdown')) {
	header('Content-Type: text/markdown; charset=utf-8');
	readfile(__DIR__ . '/index.md');
	exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Parage équin à Viuz-en-Sallaz (74) | La Yaute Maréchalerie</title>
<!--Référencement naturel -->
	<meta name="description" content="Cindy Piccot Ladrey, maréchale-ferrante à Viuz-en-Sallaz, propose le parage des chevaux, ânes et mulets en Haute-Savoie, en Savoie et dans l’Ain. Tarif sur devis.">
	<link rel="canonical" href="https://layautemarechalerie.fr/">
	<link rel="alternate" type="text/markdown" href="index.md">
<!---->
	<link rel="icon" href="assets/icons/favicon-la-yaute.svg" type="image/svg+xml">
	<meta name="theme-color" content="#000617">
	<link rel="stylesheet" href="style/style.css">
	<script src="script/navbar-toggle.js" defer></script>
	<script src="script/navbar-active.js" defer></script>
	<script src="script/background-toggle.js" defer></script>
	<script src="script/webmcp.js" defer></script>

<!--Référencement naturel -->
	<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@graph": [
			{
				"@type": "LocalBusiness",
				"@id": "https://layautemarechalerie.fr/#business",
				"name": "La Yaute Maréchalerie",
				"url": "https://layautemarechalerie.fr/",
				"logo": "https://layautemarechalerie.fr/assets/icons/la-yaute-marechalerie-logo-pro-blanc.svg",
				"description": "Parage des chevaux, ânes et mulets au départ de Viuz-en-Sallaz.",
				"telephone": "+33637743380",
				"email": "piccot.cindy@gmail.com",
				"address": {
					"@type": "PostalAddress",
					"streetAddress": "9 Clos des Bouloz",
					"postalCode": "74250",
					"addressLocality": "Viuz-en-Sallaz",
					"addressRegion": "Haute-Savoie",
					"addressCountry": "FR"
				},
				"areaServed": ["Haute-Savoie", "Savoie", "Ain"],
				"founder": {"@id": "https://layautemarechalerie.fr/#cindy"},
				"sameAs": ["https://www.instagram.com/la_yaute_marechalerie_74"]
			},
			{
				"@type": "Person",
				"@id": "https://layautemarechalerie.fr/#cindy",
				"name": "Cindy Piccot Ladrey",
				"jobTitle": "Maréchale-ferrante",
				"worksFor": {"@id": "https://layautemarechalerie.fr/#business"}
			},
			{
				"@type": "Service",
				"name": "Parage des chevaux, ânes et mulets",
				"serviceType": "Parage équin",
				"description": "Parage du cheval, de l’âne et du mulet à domicile. Tarif sur devis, déplacement compris.",
				"provider": {"@id": "https://layautemarechalerie.fr/#business"},
				"areaServed": ["Haute-Savoie", "Savoie", "Ain"]
			},
			{
				"@type": "WebSite",
				"@id": "https://layautemarechalerie.fr/#website",
				"name": "La Yaute Maréchalerie",
				"url": "https://layautemarechalerie.fr/",
				"inLanguage": "fr",
				"publisher": {"@id": "https://layautemarechalerie.fr/#business"}
			}
		]
	}
	</script>
</head>
<body>
<?php require __DIR__ . '/utility/header.html'; ?>

<main>
	<!--start banner-->
	<?php require __DIR__ . '/pages/banner.html'; ?>
	<!--end banner-->

	<!--start présentation-->
	<?php require __DIR__ . '/pages/presentation.html'; ?>
	<!--end présentation-->

	<!--start préstations-->
	<?php require __DIR__ . '/pages/prestation.html'; ?>
	<!--end prestations-->

	<!--start a propos-->
	<?php require __DIR__ . '/pages/propos.html'; ?>
	<!--end a propos -->

	<!--start zone intervention-->
	<?php require __DIR__ . '/pages/intervention.html'; ?>
	<!--end zone intervention -->

	<!--start galerie-->
	<?php require __DIR__ . '/pages/galerie.html'; ?>
	<!--end galerie -->
</main>

<?php require __DIR__ . '/utility/footer.html'; ?>
</body>
</html>
