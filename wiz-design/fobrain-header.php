

$fob_hode_head =<<<IGWEZE

    <!-- favicon -->	
	<link rel="apple-touch-icon" sizes="180x180" href="<?php echo $fobrainTemplate; ?>favicon/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?php echo $fobrainTemplate; ?>favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?php echo $fobrainTemplate; ?>favicon/favicon-16x16.png">
	<link rel="manifest" href="<?php echo $fobrainTemplate; ?>favicon/site.webmanifest">
	<link rel="mask-icon" href="<?php echo $fobrainTemplate; ?>favicon/safari-pinned-tab.svg" color="#5bbad5">
	<meta name="msapplication-TileColor" content="#bfb3d4">
	<meta name="theme-color" content="#ffffff">    

	<?php if($translator != "en/en"){ ?> 
 
	<!-- Google tag (gtag.js) -->
	<style>#google_translate_element,.skiptranslate{display:none;}body{top:0!important;}
		#goog-gt-tt, .goog-te-balloon-frame{display: none !important;} 
		.goog-text-highlight { background: none !important; box-shadow: none !important;}
		.goog-logo-link{display: none !important;}
		.goog-te-gadget{height: 28px !important;  overflow: hidden;}
	</style>
	
	<script type="text/javascript">
		function googleTranslateElementInit() {			
			setLang('googtrans', '/<?php echo $translator; ?>', 1);
			new google.translate.TranslateElement({ pageLanguage: 'ES', layout: google.translate.TranslateElement.InlineLayout.SIMPLE }, 'google_translate_element');
		}
		function setLang(key, value, expiry) {
			var expires = new Date();
			expires.setTime(expires.getTime() + (expiry * 24 * 60 * 60 * 1000));
			document.cookie = key + '=' + value + ';expires=' + expires.toUTCString();
		}
	</script> 
	<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
	<?php } ?>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date()); 
		gtag('config', 'G-4572FDKSHY');
	</script>

	<!-- stylesheet --> 
	<!-- vendor css -->
	<link href="<?php echo $fobrainTemplate; ?>css/vendor.css" rel="stylesheet" type="text/css" />   
	<?php if($can_use_search == true){  ?>  
	<!-- jodit css -->
	<link href="<?php echo $fobrainTemplate; ?>css/jodit.min.css" rel="stylesheet" type="text/css" /> 
	<?php }  ?>	
	<!-- fobrain style css -->
	<link href="<?php echo $fobrainTemplate; ?>css/fobrain-style.css" rel="stylesheet" type="text/css" /> 
	<!-- / stylesheet -->

	<noscript> <meta http-equiv="refresh" content="0; URL=no-scripts"> </noscript>
	
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4279035828409734"
     crossorigin="anonymous"></script>

IGWEZE;
