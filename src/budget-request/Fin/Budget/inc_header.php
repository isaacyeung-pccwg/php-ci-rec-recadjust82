<?php

/* 
		=======================================================================================================
		php 82 upgrade project
		Modified by Lung 20240710
		=======================================================================================================
		
	*/

/// solve "Cross-Domain Misconfiguration" issue
// https://copyprogramming.com/howto/how-to-get-http-request-origin-in-php
// https://www.youtube.com/watch?v=t5FBwq-kudw

$http_origin = "";
$headersToCheck = ['HTTP_ORIGIN', 'ORIGIN'];
foreach ($headersToCheck as $header) {
	if (!empty($_SERVER[$header])) {
		$http_origin = $_SERVER[$header];
		break;
	}
}

// White list domain
$allowed_domains = array(
	'https://sso-sit.pccwglobal.com',
	'https://sso-uat.pccwglobal.com',
	'https://sso.pccwglobal.com',
	'https://insight-sit.pccwglobal.com',
	'https://insight-uat.pccwglobal.com',
	'https://insight.pccwglobal.com',
	'https://insight-sso.sit.hktglobal.com',
	'https://insight-sso.uat.hktglobal.com',
	'https://insight-sso.hktglobal.com',
	'https://insight.sit.hktglobal.com',
	'https://insight.uat.hktglobal.com',
	'https://insight.hktglobal.com',
	'https://api-gw-uat-odp-slb.as3491.net',
	'https://api-gw-prod-odp-slb.as3491.net',
	'https://consoleconnect.atlassian.net'
	
);

if ($http_origin) {
	if (in_array($http_origin, $allowed_domains, true)) {
		header("Access-Control-Allow-Origin:$http_origin");
		header("Access-Control-Allow-Credentials: true");
		header("Vary: Origin");
		header("Access-Control-Max-Age: 86400");    // cache for 1 day
	} else {
		header("Access-Control-Allow-Origin: null");
		header("Access-Control-Allow-Headers: Content-Type, origin");
	}
} else {
	header("Access-Control-Allow-Origin: null");
	header("Access-Control-Allow-Headers: Content-Type, origin");
}

//header("Access-Control-Allow-Headers: Origin,Content-Type,Authorization,Cache-Control,X-Requested-With,X-Auth-Token,X-XSRF-TOKEN");
header("Access-Control-Allow-Methods: GET, POST, PATCH, PUT, DELETE, OPTIONS");

header("X-Frame-Options: SAMEORIGIN");

// fix Issue: X-Content-Type-Options header missing
header("X-Content-Type-Options: nosniff");


// How to protect your websites and web apps with anti-CSRF tokens
// https://www.invicti.com/blog/web-security/protecting-website-using-anti-csrf-token/

/// https://devco.re/blog/2014/04/08/security-issues-of-http-headers-2-content-security-policy/
/**/
// script-src 'unsafe-inline' 'unsafe-eval'
// solve CSP: Wildcard Directive issue
$allowed_domain_list = implode(" ", $allowed_domains);
$def_src = "'self' $allowed_domain_list";

//$scr_src1 = "'self' $allowed_domain_list 'unsafe-inline' 'unsafe-eval'";
//$sty_src1 = "'self' $allowed_domain_list 'unsafe-inline'";
$scr_src1 = "'self' $allowed_domain_list";
$sty_src1 = "'self' $allowed_domain_list";

$scr_src2 = "'self' $allowed_domain_list";
$sty_src2 = "'self' $allowed_domain_list";

$fra_src = "'self' $allowed_domain_list";
$img_src = "'self' $allowed_domain_list data:";
$form_action = "'self'";
$frame_ancestors = "'self'";

///Temp disable following CSP header
header("Content-Security-Policy: default-src $def_src; script-src $scr_src1; style-src $sty_src1; img-src $img_src; frame-ancestors $frame_ancestors; form-action $form_action; frame-src $fra_src");
