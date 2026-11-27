<?php
	
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");


global $insightDBConn;

function PRID($value)
{
	return "PR" . str_pad($value, 8, "0", STR_PAD_LEFT);
}

function CIID($value)
{
	return "CI" . str_pad($value, 8, "0", STR_PAD_LEFT);
}

function SRID($value)
{
	return "SR" . str_pad($value, 6, "0", STR_PAD_LEFT);
}

function MakeDirectory($dir, $mode = 0755)
{
	if (is_dir($dir) || @mkdir($dir, $mode)) return TRUE;
	if (!MakeDirectory(dirname($dir), $mode)) return FALSE;
	return @mkdir($dir, $mode);
}

function mynl2br($text)
{
	return strtr($text, array("\n" => '<br />', "\r\n" => '<br />'));
}

$query = mysqli_query($insightDBConn, "SELECT CASE WHEN Staffnickname = ''
THEN concat( StaffNameLast, ', ', StaffNameFirst )
ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
END AS FullStaffName, LoginName
FROM tblStaffInfo WHERE DateQuit is NULL");

while ($value = mysqli_fetch_array($query))
{
	$BDM_FullName[$value['LoginName']] = $value['FullStaffName'];
}
if (!function_exists('str_ireplace')) {
	function str_ireplace($search, $replace, $subject)
	{
		$token = chr(1);
		$haystack = strtolower($subject);
		$needle = strtolower($search);
		while (($pos = strpos($haystack, $needle)) !== FALSE) {
			$subject = substr_replace($subject, $token, $pos, strlen((string) $search));
			$haystack = substr_replace($haystack, $token, $pos, strlen((string) $search));
		}
		$subject = str_replace($token, $replace, $subject);
		return $subject;
	}
}
