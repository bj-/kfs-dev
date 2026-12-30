	</main>
<footer id="site-footer">

<?php
global $bender_settings;

		

//echo 'blocks/' . checkTemplateExist($bender_settings["footer"]["template"]) . '.php';

include 'blocks/anchor.php';	//
include 'blocks/' . checkTemplateExist(@$bender_settings["footer"]["template"]) . '.php';	//
//echo "<pre>"; var_dump($bender_settings["footer"]); echo "</pre>";
?>
</footer>
</div>

<?php
//echo "<pre>"; var_dump($bender_settings["chat"]); echo "</pre>";
//echo "<pre>"; var_dump ($bender_settings["company"]["chat"]); echo "</pre>";

if (@$bender_settings["chat"]["active"])
{
	include 'blocks/' . checkTemplateExist($bender_settings["chat"]["template"]) . '.php';	//
}
?>

	<?php wp_footer(); ?>
	
<script>
new WOW({ mobile: true, live: true }).init();
Fancybox.bind("[data-fancybox]", { adaptiveHeight: true });
</script>
<script src="/scripts/smart-cookies/js/smart-cookies.js?v=2"></script>
</body>
</html>
