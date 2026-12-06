<?php

define( 'DVWA_WEB_PAGE_TO_ROOT', '../' );
require_once DVWA_WEB_PAGE_TO_ROOT . 'dvwa/includes/dvwaPage.inc.php';

dvwaPageStartup( array( 'authenticated' ) );

$page = dvwaPageNewGrab();
$page[ 'title' ] = 'Help' . $page[ 'title_separator' ].$page[ 'title' ];

$allowedHelp = [
    'api' => __DIR__ . '/api/help/help.php',
    'authbypass' => __DIR__ . '/authbypass/help/help.php',
    'bac' => __DIR__ . '/bac/help/help.php',
    'brute' => __DIR__ . '/brute/help/help.php',
    'captcha' => __DIR__ . '/captcha/help/help.php',
    'cryptography' => __DIR__ . '/cryptography/help/help.php',
    'csp' => __DIR__ . '/csp/help/help.php',
    'csrf' => __DIR__ . '/csrf/help/help.php',
    'exec' => __DIR__ . '/exec/help/help.php',
    'fi' => __DIR__ . '/fi/help/help.php',
    'javascript' => __DIR__ . '/javascript/help/help.php',
    'open_redirect' => __DIR__ . '/open_redirect/help/help.php',
    'sqli' => __DIR__ . '/sqli/help/help.php',
    'sqli_blind' => __DIR__ . '/sqli_blind/help/help.php',
    'upload' => __DIR__ . '/upload/help/help.php',
    'weak_id' => __DIR__ . '/weak_id/help/help.php',
    'xss_d' => __DIR__ . '/xss_d/help/help.php',
    'xss_r' => __DIR__ . '/xss_r/help/help.php',
    'xss_s' => __DIR__ . '/xss_s/help/help.php',
];

$id = $_GET['id'] ?? '';
$locale = $_GET['locale'] ?? '';
$security = $_GET['security'] ?? '';

$help = '<p>Not Found</p>';

if (
    is_string($id) &&
    isset($allowedHelp[$id]) &&
    $locale === 'en' &&
    in_array($security, ['low', 'medium', 'high', 'impossible'], true)
) {
    ob_start();
    require $allowedHelp[$id];
    $help = ob_get_clean();
}


$page[ 'body' ] .= "
<script src='/vulnerabilities/help.js'></script>
<link rel='stylesheet' type='text/css' href='/vulnerabilities/help.css' />

<div class=\"body_padded\">
	{$help}
</div>\n";

dvwaHelpHtmlEcho( $page );

?>
