<?php
	if (version_compare(PHP_VERSION, '5.3.0') < 0) {
		echo "Your PHP version is outdated for this website. Please update PHP version to 5.3.6 or higher.";
		exit();
	}
	error_reporting(E_ALL); @ini_set('display_errors', true);
	if (!@session_id()) @session_start();
	$tz = @date_default_timezone_get(); @date_default_timezone_set($tz ? $tz : 'UTC');
	require_once dirname(__FILE__).'/polyfill.php';
	$pages = array(
		'0'	=> array('id' => '1', 'alias' => array('fr' => '', 'af' => ''), 'file' => '1.php','controllers' => array()),
		'1'	=> array('id' => '5', 'alias' => array('fr' => 'About-us', 'af' => 'About-us'), 'file' => '5.php','controllers' => array()),
		'2'	=> array('id' => '4', 'alias' => array('fr' => 'CCTV', 'af' => 'CCTV'), 'file' => '4.php','controllers' => array()),
		'3'	=> array('id' => '6', 'alias' => array('fr' => 'SPEED-GATES', 'af' => 'SPEED-GATES'), 'file' => '6.php','controllers' => array()),
		'4'	=> array('id' => '7', 'alias' => array('fr' => 'TURNSTILES', 'af' => 'TURNSTILES'), 'file' => '7.php','controllers' => array()),
		'5'	=> array('id' => '8', 'alias' => array('fr' => 'ACCESS-CONTROL', 'af' => 'ACCESS-CONTROL'), 'file' => '8.php','controllers' => array()),
		'6'	=> array('id' => '9', 'alias' => array('fr' => 'BURGLAR-ALARM', 'af' => 'BURGLAR-ALARM'), 'file' => '9.php','controllers' => array()),
		'7'	=> array('id' => '10', 'alias' => array('fr' => 'FIRE-ALARM', 'af' => 'FIRE-ALARM'), 'file' => '10.php','controllers' => array()),
		'8'	=> array('id' => '11', 'alias' => array('fr' => 'GATE-MOTORS', 'af' => 'GATE-MOTORS'), 'file' => '11.php','controllers' => array()),
		'9'	=> array('id' => '12', 'alias' => array('fr' => 'PARKING-BARRIERS', 'af' => 'PARKING-BARRIERS'), 'file' => '12.php','controllers' => array()),
		'10'	=> array('id' => '14', 'alias' => array('fr' => 'RETRACTABLE-BOLLARD', 'af' => 'RETRACTABLE-BOLLARD'), 'file' => '14.php','controllers' => array()),
		'11'	=> array('id' => '15', 'alias' => array('fr' => 'ROAD-BLOCKERS', 'af' => 'ROAD-BLOCKERS'), 'file' => '15.php','controllers' => array()),
		'12'	=> array('id' => '16', 'alias' => array('fr' => 'DISABLED-TOILET-ALARM', 'af' => 'DISABLED-TOILET-ALARM'), 'file' => '16.php','controllers' => array()),
		'13'	=> array('id' => '17', 'alias' => array('fr' => 'NURSE-CALL-SYSTEM', 'af' => 'NURSE-CALL-SYSTEM'), 'file' => '17.php','controllers' => array()),
		'14'	=> array('id' => '18', 'alias' => array('fr' => 'AUDIO-AND-VIDEO-INTERCOM', 'af' => 'AUDIO-AND-VIDEO-INTERCOM'), 'file' => '18.php','controllers' => array()),
		'15'	=> array('id' => '19', 'alias' => array('fr' => 'PUBLIC-ADDRESS-AND-CONFERENCING-SYSTEMS', 'af' => 'PUBLIC-ADDRESS-AND-CONFERENCING-SYSTEMS'), 'file' => '19.php','controllers' => array()),
		'16'	=> array('id' => '20', 'alias' => array('fr' => 'GUARD-PATROL-SYSTEM', 'af' => 'GUARD-PATROL-SYSTEM'), 'file' => '20.php','controllers' => array()),
		'17'	=> array('id' => '21', 'alias' => array('fr' => 'VEHICLE-SPEED-DETECTION-AND-DISPLAY', 'af' => 'VEHICLE-SPEED-DETECTION-AND-DISPLAY'), 'file' => '21.php','controllers' => array()),
		'18'	=> array('id' => '22', 'alias' => array('fr' => 'ELECTRIC-INSTALLATIONS', 'af' => 'ELECTRIC-INSTALLATIONS'), 'file' => '22.php','controllers' => array()),
		'19'	=> array('id' => '23', 'alias' => array('fr' => 'LIGHTING-AND-SURGE-PROTECTIONS', 'af' => 'LIGHTING-AND-SURGE-PROTECTIONS'), 'file' => '23.php','controllers' => array()),
		'20'	=> array('id' => '24', 'alias' => array('fr' => 'EMERGENCY-LIGHTS', 'af' => 'EMERGENCY-LIGHTS'), 'file' => '24.php','controllers' => array()),
		'21'	=> array('id' => '25', 'alias' => array('fr' => 'INDUSTRIAL-AND-COMMERCIAL-LIGHTING', 'af' => 'INDUSTRIAL-AND-COMMERCIAL-LIGHTING'), 'file' => '25.php','controllers' => array()),
		'22'	=> array('id' => '26', 'alias' => array('fr' => 'STREET-LIGHTING', 'af' => 'STREET-LIGHTING'), 'file' => '26.php','controllers' => array()),
		'23'	=> array('id' => '27', 'alias' => array('fr' => 'AIR-CONDS-INSTALLATIONS', 'af' => 'AIR-CONDS-INSTALLATIONS'), 'file' => '27.php','controllers' => array()),
		'24'	=> array('id' => '28', 'alias' => array('fr' => 'PLUMBING', 'af' => 'PLUMBING'), 'file' => '28.php','controllers' => array()),
		'25'	=> array('id' => '29', 'alias' => array('fr' => 'INDUSTRIAL-VALVES', 'af' => 'INDUSTRIAL-VALVES'), 'file' => '29.php','controllers' => array()),
		'26'	=> array('id' => '30', 'alias' => array('fr' => 'MULTI-METER', 'af' => 'MULTI-METER'), 'file' => '30.php','controllers' => array()),
		'27'	=> array('id' => '31', 'alias' => array('fr' => 'CLAMP-METER', 'af' => 'CLAMP-METER'), 'file' => '31.php','controllers' => array()),
		'28'	=> array('id' => '32', 'alias' => array('fr' => 'INSTALLATION-RESISTANCE-TESTER', 'af' => 'INSTALLATION-RESISTANCE-TESTER'), 'file' => '32.php','controllers' => array()),
		'29'	=> array('id' => '33', 'alias' => array('fr' => 'EARTH-TESTER', 'af' => 'EARTH-TESTER'), 'file' => '33.php','controllers' => array()),
		'30'	=> array('id' => '34', 'alias' => array('fr' => 'RCD-TESTER', 'af' => 'RCD-TESTER'), 'file' => '34.php','controllers' => array()),
		'31'	=> array('id' => '35', 'alias' => array('fr' => 'POWER-ANALYSER', 'af' => 'POWER-ANALYSER'), 'file' => '35.php','controllers' => array()),
		'32'	=> array('id' => '36', 'alias' => array('fr' => 'THERMOGRAPHY-CAMERA', 'af' => 'THERMOGRAPHY-CAMERA'), 'file' => '36.php','controllers' => array()),
		'33'	=> array('id' => '37', 'alias' => array('fr' => 'ENVIRONMENTAL-TESTERS', 'af' => 'ENVIRONMENTAL-TESTERS'), 'file' => '37.php','controllers' => array()),
		'34'	=> array('id' => '38', 'alias' => array('fr' => 'AUTOMATION', 'af' => 'AUTOMATION'), 'file' => '38.php','controllers' => array()),
		'35'	=> array('id' => '39', 'alias' => array('fr' => 'SMART-HOMES', 'af' => 'SMART-HOMES'), 'file' => '39.php','controllers' => array()),
		'36'	=> array('id' => '40', 'alias' => array('fr' => 'SMART-BUILDING', 'af' => 'SMART-BUILDING'), 'file' => '40.php','controllers' => array()),
		'37'	=> array('id' => '41', 'alias' => array('fr' => 'INSPECTION-AND-TESTING-SERVICES', 'af' => 'INSPECTION-AND-TESTING-SERVICES'), 'file' => '41.php','controllers' => array()),
		'38'	=> array('id' => '42', 'alias' => array('fr' => 'ENGINEERING-DESIGN', 'af' => 'ENGINEERING-DESIGN'), 'file' => '42.php','controllers' => array()),
		'39'	=> array('id' => '43', 'alias' => array('fr' => 'ENGINEERING-SOURCING', 'af' => 'ENGINEERING-SOURCING'), 'file' => '43.php','controllers' => array()),
		'40'	=> array('id' => '44', 'alias' => array('fr' => 'ATEX-INSPECTION-AND-AUDITS', 'af' => 'ATEX-INSPECTION-AND-AUDITS'), 'file' => '44.php','controllers' => array()),
		'41'	=> array('id' => '45', 'alias' => array('fr' => 'PROJECT-MGT', 'af' => 'PROJECT-MGT'), 'file' => '45.php','controllers' => array()),
		'42'	=> array('id' => '46', 'alias' => array('fr' => 'AFTER-SALE-SERVICES', 'af' => 'AFTER-SALE-SERVICES'), 'file' => '46.php','controllers' => array()),
		'43'	=> array('id' => '47', 'alias' => array('fr' => 'MAINTENANCE-CONTRACT', 'af' => 'MAINTENANCE-CONTRACT'), 'file' => '47.php','controllers' => array()),
		'44'	=> array('id' => '48', 'alias' => array('fr' => 'ATEX-INSTALLATIONS', 'af' => 'ATEX-INSTALLATIONS'), 'file' => '48.php','controllers' => array()),
		'45'	=> array('id' => '13', 'alias' => array('fr' => 'Careers', 'af' => 'Careers'), 'file' => '13.php','controllers' => array()),
		'46'	=> array('id' => '50', 'alias' => array('fr' => 'CUSTOMERS-FEEDBACK', 'af' => 'CUSTOMERS-FEEDBACK'), 'file' => '50.php','controllers' => array()),
		'47'	=> array('id' => '3', 'alias' => array('fr' => 'Contact-us', 'af' => 'Contact-us'), 'file' => '3.php','controllers' => array()),
		'48'	=> array('id' => '2', 'alias' => array('fr' => 'Sample-page', 'af' => 'Sample-page'), 'file' => '2.php','controllers' => array())
	);
	$forms = array(
		'1'	=> array(
			'2f613dae' => Array( 'email' => '', 'emailFrom' => '', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:14:"Form was sent.";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => array('fr' => 'Name', 'af' => ''), 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => array('fr' => 'Email', 'af' => ''), 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => array('fr' => 'Company', 'af' => ''), 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '3', 'name' => array('fr' => 'Address', 'af' => ''), 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '4', 'name' => array('fr' => 'Telephone', 'af' => ''), 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '5', 'name' => array('fr' => 'Product line', 'af' => ''), 'type' => 'select', 'required' => 1, 'options' => array('fr' => 'EVL &amp; Security;Building services;Measuring instruments tools;Engineering solutions;Others', 'af' => '') ), array( 'fidx' => '6', 'name' => array('fr' => 'Quote Details', 'af' => ''), 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) ),
			'f6fb23ce' => Array( 'email' => '', 'emailFrom' => '', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:14:"Form was sent.";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array(  ) )
		),
		'3'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'2'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'5'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'13'	=> array(
			'28b567c2' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Job application from the Technet Engineering web page', 'sentMessage' => unserialize('s:14:"Form was sent.";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ), array( 'fidx' => '3', 'name' => array('fr' => 'Attach your C.V.', 'af' => ''), 'type' => 'file', 'required' => 0, 'options' => '' ) ) ),
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) ),
			'79776e24' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Job application from the Technet Engineering web page', 'sentMessage' => unserialize('s:14:"Form was sent.";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'4'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'6'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'7'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'8'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'9'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'10'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'11'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'12'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'14'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'15'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'16'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'17'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'18'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'19'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'20'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'21'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'22'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'23'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'24'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'25'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'26'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'27'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'28'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'29'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'37'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'35'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'33'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'31'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'30'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'32'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'34'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'36'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'44'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'42'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'40'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'38'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'39'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'41'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'43'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'48'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'46'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'45'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'47'	=> array(
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		),
		'50'	=> array(
			'1aa76ca7' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Customer\'s feedback', 'sentMessage' => unserialize('s:14:"Form was sent.";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) ),
			'98f2a1a5' => Array( 'email' => 'info@technetengineering.com', 'emailFrom' => 'info@technetengineering.com', 'subject' => 'Enquire from the web page', 'sentMessage' => unserialize('s:42:"Message sent. We will get back to you soon";'), 'object' => '', 'objectRenderer' => '', 'loggingHandler' => '', 'smtpEnable' => false, 'smtpHost' => null, 'smtpPort' => null, 'smtpEncryption' => null, 'smtpUsername' => null, 'smtpPassword' => null, 'recSiteKey' => null, 'recSecretKey' => null, 'maxFileSizeTotal' => '2', 'fields' => array( array( 'fidx' => '0', 'name' => 'Name', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '1', 'name' => 'E-mail', 'type' => 'input', 'required' => 1, 'options' => '' ), array( 'fidx' => '2', 'name' => 'Message', 'type' => 'textarea', 'required' => 1, 'options' => '' ) ) )
		)
	);
	$langs = array(
		'fr' => true, 'af' => false
	);
	$def_lang = 'fr';
	$base_lang = 'en';
	$site_id = "47921fab";
	$websiteUID = "0890952ecbe08de19bf2b990eedcd18175900dda8ff1277db50a8922f18b966a2246a18b8eb36e38";
	$base_dir = dirname(__FILE__);
	$base_url = '/';
	$user_domain = 'technetengineering.com';
	$home_page = '1';
	$mod_rewrite = true;
	$show_comments = false;
	$comment_callback = "https://sitebuilder1.web-hosting.com:443/comment_callback/";
	$user_key = "pN6NI2RB3U7dsFaymN341GANDqkJ8Q==";
	$user_hash = "39a00ed8e6e92778694b2054dde2883829799410";
	$ga_code = (is_file($ga_code_file = dirname(__FILE__).'/ga_code') ? file_get_contents($ga_code_file) : null);
	require_once dirname(__FILE__).'/src/SiteInfo.php';
	require_once dirname(__FILE__).'/src/SiteModule.php';
	require_once dirname(__FILE__).'/functions.inc.php';
	$siteInfo = SiteInfo::build(array('siteId' => $site_id, 'websiteUID' => $websiteUID, 'domain' => $user_domain, 'homePageId' => $home_page, 'baseDir' => $base_dir, 'baseUrl' => $base_url, 'defLang' => $def_lang, 'baseLang' => $base_lang, 'userKey' => $user_key, 'userHash' => $user_hash, 'commentsCallback' => $comment_callback, 'langs' => $langs, 'pages' => $pages, 'forms' => $forms, 'modRewrite' => $mod_rewrite, 'gaCode' => $ga_code, 'gaAnonymizeIp' => false, 'port' => null, 'pathPrefix' => null, 'useTrailingSlashes' => true,));
	$requestInfo = SiteRequestInfo::build(array('requestUri' => getRequestUri($siteInfo->baseUrl),));
	SiteModule::init(null, $siteInfo);
	list($page_id, $lang, $urlArgs, $route) = parse_uri($siteInfo, $requestInfo);
	$preview = false;
	$requestInfo->{'page'} = (isset($pages[$page_id]) ? $pages[$page_id] : null);
	$requestInfo->{'lang'} = $lang;
	$requestInfo->{'urlArgs'} = $urlArgs;
	$requestInfo->{'route'} = $route;
	handleTrailingSlashRedirect($siteInfo, $requestInfo);
	SiteModule::setLang($requestInfo->{'lang'});
	$hr_out = '';
	$page = $requestInfo->{'page'};
	if (!is_null($page)) {
		handleComments($page['id'], $siteInfo);
		if (isset($_POST["wb_form_id"])) handleForms($page['id'], $siteInfo);
	}
	ob_start();
	if ($page) {
		$fl = dirname(__FILE__).'/'.$page['file'];
		if (is_file($fl)) {
			${'seoTitle'} = $requestInfo->{'title'};
			${'seoDescription'} = $requestInfo->{'description'};
			${'seoKeywords'} = $requestInfo->{'keywords'};
			${'seoImage'} = $requestInfo->{'image'};
			ob_start();
			include $fl;
			$out = ob_get_clean();
			$ga_out = '';
			if ($lang && $langs) {
				foreach ($langs as $ln => $default) {
					$pageUri = getPageUri($page['id'], $ln, $siteInfo);
					$out = str_replace(urlencode('{{lang_'.$ln.'}}'), $pageUri, $out);
				}
			}
			if (is_file($ga_tpl = dirname(__FILE__).'/ga.php')) {
				ob_start(); include $ga_tpl; $ga_out = ob_get_clean();
			}
			$out = str_replace('<ga-code/>', $ga_out, $out);
			$out = str_replace('{{base_url}}', getBaseUrl(), $out);
			$out = str_replace('{{curr_url}}', getCurrUrl(), $out);
			$out = str_replace('{{hr_out}}', $hr_out, $out);
			header('Content-type: text/html; charset=utf-8', true);
			echo $out;
		}
	} else {
		header("Content-type: text/html; charset=utf-8", true, 404);
		if (is_file(dirname(__FILE__).'/404.html')) {
			include '404.html';
		} else {
			echo "<!DOCTYPE html>\n";
			echo "<html>\n";
			echo "<head>\n";
			echo "<title>404 Not found</title>\n";
			echo "</head>\n";
			echo "<body>\n";
			echo "404 Not found\n";
			echo "</body>\n";
			echo "</html>";
		}
	}
	ob_end_flush();

?>