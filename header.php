<?php
global $bender_settings;


?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>

	<!-- Slick slide -->
	<script type="text/javascript" src="/scripts/slick/slick.min.js"></script>
	<link rel="stylesheet" type="text/css" href="/scripts/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="/scripts/slick/slick-theme.css"/>

	<!-- Leaflet -->
    <link rel="stylesheet" href="/scripts/leaflet/leaflet.css"/>
    <script src="/scripts/leaflet/leaflet.js"></script>
	

	<!-- fancybox -->
	<link rel="stylesheet" href="/scripts/fancyapp/fancybox/fancybox.css" />
	<link rel="stylesheet" href="/scripts/fancyapp/carousel/carousel.css" />
	<link rel="stylesheet" href="/scripts/fancyapp/carousel/carousel.arrows.css" />
	<link rel="stylesheet" href="/scripts/fancyapp/carousel/carousel.thumbs.css" />
	<link rel="stylesheet" href="/scripts/fancyapp/carousel/carousel.dots.css" />
	<link rel="stylesheet" href="/scripts/fancyapp/carousel/carousel.autoplay.css" />
	<script src="/scripts/fancyapp/fancybox/fancybox.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.lazyload.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.arrows.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.thumbs.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.dots.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.autoplay.umd.js"></script>
	<script src="/scripts/fancyapp/carousel/carousel.autoscroll.umd.js"></script>
   
    <!-- Smart Cookies -->
	<link rel="stylesheet" href="/scripts/smart-cookies/css/smart-cookies.css" />
	
	<!-- WOW -->
	<link rel="stylesheet" href="/scripts/animate/animate.min.css">
    <script src="/scripts/animate/wow.min.js"></script>


<!-- Yandex.Metrika counter -->
<!-- /Yandex.Metrika counter -->

<script type="text/javascript">
function onLoad() {
	// Page Animation
	// === BG
	document.getElementById("bg_animation_UnderFade")?.style.setProperty("background-size", "cover");
}



</script>
</head>
<style>
body {background: <?= $bender_settings["colors"]["site"]["bg"] ?>; color: <?= $bender_settings["colors"]["site"]["text"] ?>;}

.link_color, .link_color_second {text-decoration:none;}
.link_color {color: <?= $bender_settings["colors"]["link"]["color"] ?>; }
.link_color:hover { color: <?= $bender_settings["colors"]["link"]["hover"] ?>;}
.link_color_second {color: <?= $bender_settings["colors"]["link_second"]["color"] ?>; }
.link_color_second:hover { color: <?= $bender_settings["colors"]["link_second"]["hover"] ?>;}

/* CSS VAR */
--b-link-color: <?= $bender_settings["colors"]["link"]["color"] ?>;

/* custom styles */
<?= $bender_settings["custom"]["style"]; ?>
/* custom styles END */
</style>
<body onload="javascript:onLoad();" class="" style="">

	<?php wp_body_open(); ?>

	<div id="page" class="site">

		<?php
		//$header = get_field('header');
		
		// Header values
		//$xx--contacts = get_field("contacts", 'option');
		//$-company = get_field("company", 'option');
		//$-menu = get_field("menu", 'option');
			
		//echo "<pre>"; var_dump($bender_settings); echo "</pre>";
		//if (is_array($header)) { echo "AAAAAAAAAAAAA";}

		//require_once 'blocks/test_header.php';	// Header Type1
		//if ( is_array($bender_settings["company"]) )
		//{
			// <!-- Header = Type1 -->
			require_once 'blocks/header_type1.php';	// Header Type1
	
			// <!-- MobileMenu = Type1 -->
			require_once 'blocks/menu_mobile_topslider.php';	// Mobile menu
		//}

		?>


<?php
/* 
$rows = get_field('header');
echo "<pre>"; var_dump($rows); echo "</pre>";
// */
?>
<main>
<!--main id="site-content" class="site-content" role="main"-->
