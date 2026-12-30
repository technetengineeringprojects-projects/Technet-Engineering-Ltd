<?php if (!class_exists('SiteModule') || SiteModule::$lang == 'fr') { ?>

<!DOCTYPE html>
<html lang="fr">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo htmlspecialchars(($seoTitle !== "") ? $seoTitle : "Engineering Sourcing"); ?></title>
	<base href="{{base_url}}" />
			<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="description" content="<?php echo htmlspecialchars(($seoDescription !== "") ? $seoDescription : ""); ?>" />
	<meta name="keywords" content="<?php echo htmlspecialchars(($seoKeywords !== "") ? $seoKeywords : ""); ?>" />
	<!-- Facebook Open Graph -->
	<meta property="og:title" content="<?php echo htmlspecialchars(($seoTitle !== "") ? $seoTitle : "Engineering Sourcing"); ?>" />
	<meta property="og:description" content="<?php echo htmlspecialchars(($seoDescription !== "") ? $seoDescription : ""); ?>" />
	<meta property="og:image" content="<?php echo htmlspecialchars(($seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
	<meta property="og:type" content="article" />
	<meta property="og:url" content="{{curr_url}}" />
	<!-- Facebook Open Graph end -->
		
	<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<script src="js/jquery-1.11.3.min.js" type="text/javascript"></script>
	<script src="js/bootstrap.min.js" type="text/javascript"></script>
	<script src="js/main.js?v=20190412040233" type="text/javascript"></script>

	<link href="css/font-awesome/font-awesome.min.css?v=4.7.0" rel="stylesheet" type="text/css" />
	<link href="css/site.css?v=20190412040234" rel="stylesheet" type="text/css" />
	<link href="css/common.css?ts=1555347389" rel="stylesheet" type="text/css" />
	<link href="css/49.css?ts=1555347389" rel="stylesheet" type="text/css" />
	<ga-code/><link rel="icon" href="/gallery/icon-technet-big-ts1523001099.png" type="image/png" />
	<script type="text/javascript">
	window.useTrailingSlashes = true;
	window.currLang = 'fr';
</script>
	
	<link href="css/flag-icon-css/css/flag-icon.min.css" rel="stylesheet" type="text/css" />	
	<!--[if lt IE 9]>
	<script src="js/html5shiv.min.js"></script>
	<![endif]-->

	</head>


<body><div class="root"><div class="vbox wb_container" id="wb_header">
	
<div class="wb_cont_inner"><div id="wb_element_instance2288" class="wb_element wb-menu wb-menu-mobile"><a class="btn btn-default btn-collapser"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></a><ul class="hmenu"><li><a href="" target="_self">About us - ex</a></li><li><a href="About-us/" target="_self">About us</a></li><li class="active"><a href="Products/" target="_self">Products</a><ul><li><a href="ELV-Security/" target="_self">ELV &amp; Security</a><ul><li><a href="CCTV/" target="_self">CCTV</a></li><li><a href="Speed-Gates/" target="_self">Speed Gates </a></li><li><a href="Turnstiles/" target="_self">Turnstiles</a></li><li><a href="Access-Control/" target="_self">Access Control</a></li><li><a href="Burglar-Alarm/" target="_self">Burglar Alarm</a></li><li><a href="Fire-Alarm/" target="_self">Fire Alarm</a></li><li><a href="Gate-Motors/" target="_self">Gate Motors</a></li><li><a href="Parking-Barriers/" target="_self">Parking Barriers</a></li><li><a href="Retractable-Bollard/" target="_self">Retractable Bollard</a></li><li><a href="Road-Blockers/" target="_self">Road Blockers</a></li><li><a href="Disabled-Toilet-Alarm/" target="_self">Disabled Toilet Alarm</a></li><li><a href="Nurse-Call-System/" target="_self">Nurse Call System</a></li><li><a href="Audio-and-Video-Intercom/" target="_self">Audio and Video Intercom</a></li><li><a href="Public-Address-and-Conferencing-Systems/" target="_self">Public Address and Conferencing Systems</a></li><li><a href="Guard-Patrol-System/" target="_self">Guard Patrol System</a></li><li><a href="Vehicle-Speed-Detection-and-Display/" target="_self">Vehicle Speed Detection and Display</a></li></ul></li><li><a href="Building-Services/" target="_self">Building Services</a><ul><li><a href="Electrical-Installations/" target="_self">Electrical Installations</a></li><li><a href="Lighting-and-Surge-Protections/" target="_self">Lighting and Surge Protections</a></li><li><a href="Emergency-Lights/" target="_self">Emergency Lights</a></li><li><a href="Industrial-and-Commercial-Lightning/" target="_self">Industrial and Commercial Lightning</a></li><li><a href="Street-Lighting/" target="_self">Street Lighting</a></li><li><a href="Air-Conds-Installations/" target="_self">Air Conds Installations</a></li><li><a href="Plumbing/" target="_self">Plumbing</a></li><li><a href="Industrial-Valves/" target="_self">Industrial Valves</a></li></ul></li><li><a href="Measuring-Instruments-Tools/" target="_self">Measuring Instruments &amp; Tools</a><ul><li><a href="Multi-Meter/" target="_self">Multi Meter</a></li><li><a href="Clamp-Meter/" target="_self">Clamp Meter</a></li><li><a href="Insulation-Resistance-Tester/" target="_self">Insulation Resistance Tester</a></li><li><a href="Earth-Tester/" target="_self">Earth Tester</a></li><li><a href="RCD-Tester/" target="_self">RCD Tester</a></li><li><a href="Power-Analyser/" target="_self">Power Analyser</a></li><li><a href="Thermography-Camera/" target="_self">Thermography Camera</a></li><li><a href="Environmental-Testers/" target="_self">Environmental Testers</a></li></ul></li><li class="active"><a href="Engineering-Solutions/" target="_self">Engineering Solutions</a><ul><li><a href="Automation/" target="_self">Automation</a></li><li><a href="Smart-Homes/" target="_self">Smart Homes</a></li><li><a href="Smart-Building/" target="_self">Smart Building</a></li><li><a href="Inspection-and-Testing-Services/" target="_self">Inspection and Testing Services</a></li><li><a href="Engineering-Design/" target="_self">Engineering Design</a></li><li class="active"><a href="Engineering-Sourcing/" target="_self">Engineering Sourcing</a></li><li><a href="Atex-Inspection-and-Audits/" target="_self">Atex Inspection and Audits</a></li></ul></li></ul></li><li><a href="Services/" target="_self">Services</a><ul><li><a href="Project-MGT/" target="_self">Project MGT</a></li><li><a href="Aftersale-Services/" target="_self">Aftersale Services</a></li><li><a href="Maintenance-Contract/" target="_self">Maintenance Contract</a></li><li><a href="ATEX-Installations/" target="_self">ATEX Installations</a></li></ul></li><li><a href="Careers/" target="_self">Careers</a></li><li><a href="Members-area/" target="_self">Member's area</a><ul><li><a href="http://technetengineering.ml/webmail" target="_blank">Webmail</a></li></ul></li><li><a>Customers corner</a><ul><li><a href="Customers-feedback/" target="_self">Customer's feedback</a></li></ul></li><li><a href="Contact-us/" target="_self">Contact us</a></li></ul><div class="clearfix"></div></div><div id="wb_element_instance2289" class="wb_element wb_element_picture" title=""><a href="http://www.technetengineering.com/"><img alt="gallery/logo" src="gallery_gen/b3402f961fa2124db6a63fbf7a5d955d_236x100.png"></a></div><div id="wb_element_instance2290" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-custom1"><strong><em><span style="color:rgba(9,9,240,1);">Your   Engineering   Solutions   Specialist</span></em></strong></p>
</div><div id="wb_element_instance2291" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div><div id="wb_element_instance2306" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div></div><div class="wb_cont_outer"></div><div class="wb_cont_bg"></div></div>
<div class="vbox wb_container" id="wb_main">
	
<div class="wb_cont_inner"><div id="wb_element_instance2307" class="wb_element wb_element_picture" title=""><img alt="gallery/whoweare" src="gallery_gen/9edf50beda6e8ae23e869483f631986f_250x260.jpg"></div><div id="wb_element_instance2308" class="wb_element wb_text_element" style=" line-height: normal;"><h1 class="wb-stl-heading1"><span class="wb_tr_ok">About us</span></h1></div><div id="wb_element_instance2309" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Technet Engineering is a team of experienced Professionals in Electrical, Automation<br>
and Security industry. We offer customised Access control, CCTV solutions, Gate control<br>
systems, Parking solutions, Road traffic technology, Parking Guidance, Intercom,<br>
Perimeter protection, Alarm system, Lightning &amp; Surge protection, Building management<br>
systems, Electrical inspections &amp; audits, maintenance services &amp; contracts, electrical &amp;<br>
safety trainings, inspection &amp; test services, engineering sourcing services and relevant<br>
engineering services and solutions to meet the ever changing requirements of the modern<br>
world.<br>
We always aim at the highest quality of products &amp; services. We respond with<br>
thoroughness to any specific need from customers. We ensure there is a thorough &amp;<br>
complete follow up to all the steps of projects, from marketing &amp; information activities,<br>
design, installation, commissioning, training till after sale warranty as well as preventive<br>
and reactive maintenance services.</p>

<p class="wb-stl-normal"> </p>

<h2 class="wb-stl-heading2"> </h2>
</div></div><div class="wb_cont_outer"><div id="wb_element_instance2292" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div></div><div class="wb_cont_bg"></div></div>
<div class="vbox wb_container" id="wb_footer">
	
<div class="wb_cont_inner" style="height: 184px;"><div id="wb_element_instance2293" class="wb_element wb_element_picture" title=""><a href="http://quickmediaworldwide.com" target="1" rel="nofollow"><img alt="gallery/4522a9d5058d255e7558a723bee6c406.lock" src="gallery_gen/ce78b8c1725c5dd8734b4d77228692c0_113x24.png"></a></div><div id="wb_element_instance2294" class="wb_element wb_element_picture" title=""><img alt="gallery/logo" src="gallery_gen/b3402f961fa2124db6a63fbf7a5d955d_200x80.png"></div><div id="wb_element_instance2295" class="wb_element wb_element_picture" title=""><a href="https://www.facebook.com/Technet-Engineering-Ltd-351264852015630/" target="1"><img alt="gallery/soc-f" src="gallery_gen/645b1e3b40e36f6561727ffa600b6ee2.jpg"></a></div><div id="wb_element_instance2296" class="wb_element wb_element_picture" title=""><img alt="gallery/soc-t" src="gallery_gen/773a72883295b5bad336c4796d8c3f96_46x42.jpg"></div><div id="wb_element_instance2297" class="wb_element wb_element_picture" title=""><img alt="gallery/soc-g" src="gallery_gen/14a92a08a5e1f9f4624005eb251bb72f.jpg"></div><div id="wb_element_instance2298" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-custom4"><span style="color:rgba(107,103,107,1);"> <span style="color:rgba(219,212,219,1);"><span style="color:rgba(255,255,255,1);">All Rights Reserved</span> </span></span></p>
</div><div id="wb_element_instance2299" class="wb_element wb_element_shape"><div class="wb_shp"></div></div><div id="wb_element_instance2300" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal" style="text-align: left;"><span style="color:rgba(107,103,107,1);"><span style="color:rgba(219,212,219,1);"><span style="color:rgba(255,255,255,1);">Avenue St Vincent de Paul, Pailles 11221 Port-louis - Mauritius</span></span></span></p>
</div><div id="wb_element_instance2301" class="wb_element wb_element_picture" title=""><a href="https://www.linkedin.com/company/technet-engineering-ltd" target="1"><img alt="gallery/soc-i" src="gallery_gen/23f80c012bc82abc06fc8f90276d0f43.jpg"></a></div><div id="wb_element_instance2302" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal"><span style="color:rgba(255,255,255,1);">Follow us on...</span></p>
</div><div id="wb_element_instance2303" class="wb_element wb_text_element" style=" line-height: normal;"><p><span style="color:rgba(107,103,107,1);"><span style="color:rgba(219,212,219,1);"><span style="color:rgba(255,255,255,1);">Phone: (+230) 286 1100 Fax (+230) 286 7649</span></span></span></p>

<p><span style="color:rgba(107,103,107,1);"><span style="color:rgba(219,212,219,1);"><span style="color:rgba(255,255,255,1);">Email: <u><a data-finalurl="mailto:info@technetengineering.com" data-name="info@technetengineering.com" data-target="true" data-type="email" data-url="info@technetengineering.com" href="mailto:info@technetengineering.com" target="_blank"><span style="color:rgba(250,251,252,1);">info@technetengineering.com</span></a></u></span></span></span></p>
</div><div id="wb_element_instance2304" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-custom4"><a data-finalurl="http://quickmediaworldwide.com" data-name="quickmediaworldwide.com" href="http://quickmediaworldwide.com" target="_blank"><span style="color:rgba(255,255,255,1);">Powered by Quickmedia</span></a></p>
</div><div id="wb_element_instance2310" class="wb_element" style="text-align: center; width: 100%;"><div class="wb_footer"></div><script type="text/javascript">
			$(function() {
				var footer = $(".wb_footer");
				var html = (footer.html() + "").replace(/^\s+|\s+$/g, "");
				if (!html) {
					footer.parent().remove();
					footer = $("#wb_footer, #wb_footer .wb_cont_inner");
					footer.css({height: ""});
				}
			});
			</script></div></div><div class="wb_cont_outer"><div id="wb_element_instance2305" class="wb_element wb_element_shape"><div class="wb_shp"></div></div></div><div class="wb_cont_bg"></div></div><div class="wb_sbg"></div></div>{{hr_out}}</body>
</html>


<?php } else if (SiteModule::$lang == 'af') { ?>

<!DOCTYPE html>
<html lang="af">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<title><?php echo htmlspecialchars(($seoTitle !== "") ? $seoTitle : "Engineering Sourcing"); ?></title>
	<base href="{{base_url}}" />
			<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="description" content="<?php echo htmlspecialchars(($seoDescription !== "") ? $seoDescription : ""); ?>" />
	<meta name="keywords" content="<?php echo htmlspecialchars(($seoKeywords !== "") ? $seoKeywords : ""); ?>" />
	<!-- Facebook Open Graph -->
	<meta property="og:title" content="<?php echo htmlspecialchars(($seoTitle !== "") ? $seoTitle : "Engineering Sourcing"); ?>" />
	<meta property="og:description" content="<?php echo htmlspecialchars(($seoDescription !== "") ? $seoDescription : ""); ?>" />
	<meta property="og:image" content="<?php echo htmlspecialchars(($seoImage !== "") ? "{{base_url}}".$seoImage : ""); ?>" />
	<meta property="og:type" content="article" />
	<meta property="og:url" content="{{curr_url}}" />
	<!-- Facebook Open Graph end -->
		
	<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<script src="js/jquery-1.11.3.min.js" type="text/javascript"></script>
	<script src="js/bootstrap.min.js" type="text/javascript"></script>
	<script src="js/main.js?v=20190412040233" type="text/javascript"></script>

	<link href="css/font-awesome/font-awesome.min.css?v=4.7.0" rel="stylesheet" type="text/css" />
	<link href="css/site.css?v=20190412040234" rel="stylesheet" type="text/css" />
	<link href="css/common.css?ts=1555347389" rel="stylesheet" type="text/css" />
	<link href="css/49.css?ts=1555347389" rel="stylesheet" type="text/css" />
	<script src="js/jquery.browser.min.js" type="text/javascript"></script>
	<link href="js/photoswipe/photoswipe.css" rel="stylesheet" type="text/css" />
	<link href="js/photoswipe/default-skin/default-skin.css" rel="stylesheet" type="text/css" />
	<script src="js/photoswipe/photoswipe.min.js" type="text/javascript"></script>
	<script src="js/photoswipe/photoswipe-ui-default.min.js" type="text/javascript"></script>
	<ga-code/><link rel="icon" href="/gallery/icon-technet-big-ts1523001099.png" type="image/png" />
	<script type="text/javascript">
	window.useTrailingSlashes = true;
	window.currLang = 'af';
</script>
	
	<link href="css/flag-icon-css/css/flag-icon.min.css" rel="stylesheet" type="text/css" />	
	<!--[if lt IE 9]>
	<script src="js/html5shiv.min.js"></script>
	<![endif]-->

	</head>


<body><div class="root"><div class="vbox wb_container" id="wb_header">
	
<div class="wb_cont_inner"><div id="wb_element_instance2311" class="wb_element wb-menu wb-menu-mobile"><a class="btn btn-default btn-collapser"><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></a><ul class="hmenu"><li><a href="af/" target="_self">About us - ex</a></li><li><a href="af/About-us/" target="_self">About us</a></li><li class="active"><a href="af/Products/" target="_self">Products</a><ul><li><a href="af/ELV-Security/" target="_self">ELV &amp; Security</a><ul><li><a href="af/CCTV/" target="_self">CCTV</a></li><li><a href="af/Speed-Gates/" target="_self">Speed Gates </a></li><li><a href="af/Turnstiles/" target="_self">Turnstiles</a></li><li><a href="af/Access-Control/" target="_self">Access Control</a></li><li><a href="af/Burglar-Alarm/" target="_self">Burglar Alarm</a></li><li><a href="af/Fire-Alarm/" target="_self">Fire Alarm</a></li><li><a href="af/Gate-Motors/" target="_self">Gate Motors</a></li><li><a href="af/Parking-Barriers/" target="_self">Parking Barriers</a></li><li><a href="af/Retractable-Bollard/" target="_self">Retractable Bollard</a></li><li><a href="af/Road-Blockers/" target="_self">Road Blockers</a></li><li><a href="af/Disabled-Toilet-Alarm/" target="_self">Disabled Toilet Alarm</a></li><li><a href="af/Nurse-Call-System/" target="_self">Nurse Call System</a></li><li><a href="af/Audio-and-Video-Intercom/" target="_self">Audio and Video Intercom</a></li><li><a href="af/Public-Address-and-Conferencing-Systems/" target="_self">Public Address and Conferencing Systems</a></li><li><a href="af/Guard-Patrol-System/" target="_self">Guard Patrol System</a></li><li><a href="af/Vehicle-Speed-Detection-and-Display/" target="_self">Vehicle Speed Detection and Display</a></li></ul></li><li><a href="af/Building-Services/" target="_self">Building Services</a><ul><li><a href="af/Electrical-Installations/" target="_self">Electrical Installations</a></li><li><a href="af/Lighting-and-Surge-Protections/" target="_self">Lighting and Surge Protections</a></li><li><a href="af/Emergency-Lights/" target="_self">Emergency Lights</a></li><li><a href="af/Industrial-and-Commercial-Lightning/" target="_self">Industrial and Commercial Lightning</a></li><li><a href="af/Street-Lighting/" target="_self">Street Lighting</a></li><li><a href="af/Air-Conds-Installations/" target="_self">Air Conds Installations</a></li><li><a href="af/Plumbing/" target="_self">Plumbing</a></li><li><a href="af/Industrial-Valves/" target="_self">Industrial Valves</a></li></ul></li><li><a href="af/Measuring-Instruments-Tools/" target="_self">Measuring Instruments &amp; Tools</a><ul><li><a href="af/Multi-Meter/" target="_self">Multi Meter</a></li><li><a href="af/Clamp-Meter/" target="_self">Clamp Meter</a></li><li><a href="af/Insulation-Resistance-Tester/" target="_self">Insulation Resistance Tester</a></li><li><a href="af/Earth-Tester/" target="_self">Earth Tester</a></li><li><a href="af/RCD-Tester/" target="_self">RCD Tester</a></li><li><a href="af/Power-Analyser/" target="_self">Power Analyser</a></li><li><a href="af/Thermography-Camera/" target="_self">Thermography Camera</a></li><li><a href="af/Environmental-Testers/" target="_self">Environmental Testers</a></li></ul></li><li class="active"><a href="af/Engineering-Solutions/" target="_self">Engineering Solutions</a><ul><li><a href="af/Automation/" target="_self">Automation</a></li><li><a href="af/Smart-Homes/" target="_self">Smart Homes</a></li><li><a href="af/Smart-Building/" target="_self">Smart Building</a></li><li><a href="af/Inspection-and-Testing-Services/" target="_self">Inspection and Testing Services</a></li><li><a href="af/Engineering-Design/" target="_self">Engineering Design</a></li><li class="active"><a href="af/Engineering-Sourcing/" target="_self">Engineering Sourcing</a></li><li><a href="af/Atex-Inspection-and-Audits/" target="_self">Atex Inspection and Audits</a></li></ul></li></ul></li><li><a href="af/Services/" target="_self">Services</a><ul><li><a href="af/Project-MGT/" target="_self">Project MGT</a></li><li><a href="af/Aftersale-Services/" target="_self">Aftersale Services</a></li><li><a href="af/Maintenance-Contract/" target="_self">Maintenance Contract</a></li><li><a href="af/ATEX-Installations/" target="_self">ATEX Installations</a></li></ul></li><li><a href="af/Careers/" target="_self">Careers</a></li><li><a href="af/Members-area/" target="_self">Member's area</a><ul><li><a href="" target="_blank">Webmail</a></li></ul></li><li><a>Customers corner</a><ul><li><a href="af/Customers-feedback/" target="_self">Customer's feedback</a></li></ul></li><li><a href="af/Contact-us/" target="_self">Contact us</a></li></ul><div class="clearfix"></div></div><div id="wb_element_instance2312" class="wb_element wb_element_picture" title=""><a href="http://www.technetengineering.com/"><img alt="gallery/logo" src="gallery_gen/b3402f961fa2124db6a63fbf7a5d955d_236x100.png"></a></div><div id="wb_element_instance2313" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal"><span style="color:rgba(10,10,10,1);"><strong>Building Services| ELV &amp; Security | Engineering Solutions</strong></span></p>
</div><div id="wb_element_instance2314" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Enter your text here</p></div><div id="wb_element_instance2315" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div><div id="wb_element_instance2331" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div></div><div class="wb_cont_outer"></div><div class="wb_cont_bg"></div></div>
<div class="vbox wb_container" id="wb_main">
	
<div class="wb_cont_inner"><div id="wb_element_instance2316" class="wb_element wb_gallery"><script type="text/javascript" src="js/WB_Gallery.class.js?v=20190412040233"></script><script type="text/javascript">
				$(function() {
					new WB_Gallery({"id":"wb_element_instance2316","type":"slideshow","interval":10,"speed":400,"fullWidth":false,"imageCover":false,"width":1182,"height":303,"border":{"differ":false,"color":["#ffffff","#ffffff","#ffffff","#ffffff"],"style":["none","none","none","none"],"weight":[5,5,5,5],"radius":null,"css":{"border":"5px none #ffffff"}},"borderWidths":[0,0,0,0],"padding":0,"thumbWidth":290,"thumbHeight":290,"columnWidth":296,"rowHeight":296,"thumbAlign":"left","showPictureCaption":"always","images":[{"thumb":"gallery_gen\/9e607961bb5bd6ef0de435b01bc144e3_290x290.jpg","image":"gallery_gen\/64f28a553a5596341b2f7c89e39c3e71.jpg","width":1200,"height":400,"title":"","link":null,"description":""},{"thumb":"gallery_gen\/fc00bec7c81f9551b5f2ad8db597f388_290x290.jpg","image":"gallery_gen\/df20c9578e056bbd1f0c2ddb6e69c6f2.jpg","width":1200,"height":400,"title":"","link":null,"description":""},{"thumb":"gallery_gen\/0f194a5086ac1e64c0800c8b27a364a0_290x290.jpg","image":"gallery_gen\/2b8a488861d5ab497072a61c90cd886a.jpg","width":1200,"height":400,"title":"","link":null,"description":""},{"thumb":"gallery_gen\/4600de7644f32a9041feb87a29852da6_290x290.jpg","image":"gallery_gen\/ea4916f6d13cb839a0a2156906329ede.jpg","width":1200,"height":400,"title":"","link":null,"description":""}]});
				});
			</script></div><div id="wb_element_instance2332" class="wb_element wb_element_picture" title=""><img alt="gallery/whoweare" src="gallery_gen/9edf50beda6e8ae23e869483f631986f_250x260.jpg"></div><div id="wb_element_instance2333" class="wb_element wb_text_element" style=" line-height: normal;"><h1 class="wb-stl-heading1"><span class="wb_tr_ok">About us</span></h1></div><div id="wb_element_instance2334" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Technet Engineering is a team of experienced Professionals in Electrical, Automation<br>
and Security industry. We offer customised Access control, CCTV solutions, Gate control<br>
systems, Parking solutions, Road traffic technology, Parking Guidance, Intercom,<br>
Perimeter protection, Alarm system, Lightning &amp; Surge protection, Building management<br>
systems, Electrical inspections &amp; audits, maintenance services &amp; contracts, electrical &amp;<br>
safety trainings, inspection &amp; test services, engineering sourcing services and relevant<br>
engineering services and solutions to meet the ever changing requirements of the modern<br>
world.<br>
We always aim at the highest quality of products &amp; services. We respond with<br>
thoroughness to any specific need from customers. We ensure there is a thorough &amp;<br>
complete follow up to all the steps of projects, from marketing &amp; information activities,<br>
design, installation, commissioning, training till after sale warranty as well as preventive<br>
and reactive maintenance services.</p>

<p class="wb-stl-normal"> </p>

<h2 class="wb-stl-heading2"> </h2>
</div></div><div class="wb_cont_outer"><div id="wb_element_instance2317" class="wb_element wb-elm-orient-horizontal"><div class="wb-elm-line"></div></div></div><div class="wb_cont_bg"></div></div>
<div class="vbox wb_container" id="wb_footer">
	
<div class="wb_cont_inner" style="height: 184px;"><div id="wb_element_instance2318" class="wb_element wb_element_picture" title=""><a href="http://quickmediaworldwide.com" target="1" rel="nofollow"><img alt="gallery/4522a9d5058d255e7558a723bee6c406.lock" src="gallery_gen/ce78b8c1725c5dd8734b4d77228692c0_113x24.png"></a></div><div id="wb_element_instance2319" class="wb_element wb_element_picture" title=""><img alt="gallery/logo" src="gallery_gen/b3402f961fa2124db6a63fbf7a5d955d_200x80.png"></div><div id="wb_element_instance2320" class="wb_element wb_element_picture" title=""><a href="https://www.facebook.com/Technet-Engineering-Ltd-351264852015630/" target="1"><img alt="gallery/soc-f" src="gallery_gen/645b1e3b40e36f6561727ffa600b6ee2.jpg"></a></div><div id="wb_element_instance2321" class="wb_element wb_element_picture" title=""><img alt="gallery/soc-t" src="gallery_gen/773a72883295b5bad336c4796d8c3f96_46x42.jpg"></div><div id="wb_element_instance2322" class="wb_element wb_element_picture" title=""><img alt="gallery/soc-g" src="gallery_gen/14a92a08a5e1f9f4624005eb251bb72f.jpg"></div><div id="wb_element_instance2323" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Enter your text here</p></div><div id="wb_element_instance2324" class="wb_element wb_element_shape"><div class="wb_shp"></div></div><div id="wb_element_instance2325" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Enter your text here</p></div><div id="wb_element_instance2326" class="wb_element wb_element_picture" title=""><a href="https://www.linkedin.com/company/technet-engineering-ltd" target="1"><img alt="gallery/soc-i" src="gallery_gen/23f80c012bc82abc06fc8f90276d0f43.jpg"></a></div><div id="wb_element_instance2327" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Enter your text here</p></div><div id="wb_element_instance2328" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-normal">Enter your text here</p></div><div id="wb_element_instance2329" class="wb_element wb_text_element" style=" line-height: normal;"><p class="wb-stl-custom4">Phone:</p>
<p class="wb-stl-custom4"><span dir="ltr" style="direction: ltr;">+1 212 736 3100</span></p>
<p class="wb-stl-custom4">E-mail:</p>
<p class="wb-stl-custom4">info@site.info</p></div><div id="wb_element_instance2335" class="wb_element" style="text-align: center; width: 100%;"><div class="wb_footer"></div><script type="text/javascript">
			$(function() {
				var footer = $(".wb_footer");
				var html = (footer.html() + "").replace(/^\s+|\s+$/g, "");
				if (!html) {
					footer.parent().remove();
					footer = $("#wb_footer, #wb_footer .wb_cont_inner");
					footer.css({height: ""});
				}
			});
			</script></div></div><div class="wb_cont_outer"><div id="wb_element_instance2330" class="wb_element wb_element_shape"><div class="wb_shp"></div></div></div><div class="wb_cont_bg"></div></div><div class="wb_sbg"></div></div>
<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="pswp__bg" style="opacity: 0.7;"></div>
	<div class="pswp__scroll-wrap">
		<div class="pswp__container">
			<div class="pswp__item"></div>
			<div class="pswp__item"></div>
			<div class="pswp__item"></div>
		</div>
		<div class="pswp__ui pswp__ui--hidden">
			<div class="pswp__top-bar">
				<div class="pswp__counter"></div>
				<button class="pswp__button pswp__button--close" title="Close"></button>
				<button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>
				<div class="pswp__preloader">
					<div class="pswp__preloader__icn">
						<div class="pswp__preloader__cut">
							<div class="pswp__preloader__donut"></div>
						</div>
					</div>
				</div>
			</div>
			<div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
				<div class="pswp__share-tooltip"></div> 
			</div>
			<button class="pswp__button pswp__button--arrow--left" title="Previous"></button>
			<button class="pswp__button pswp__button--arrow--right" title="Next"></button>
			<div class="pswp__caption"><div class="pswp__caption__center"></div></div>
		</div>
	</div>
</div>
{{hr_out}}</body>
</html>


<?php } ?>
