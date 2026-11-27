<?php

// =================================HEADER START========================================
// PHP 7.1 upgrade project
// Modified By Felix 2020-10-07
//======================================================================================

# 18583
function handshakeEpicorOrSAP($signed_co){

	global $insightDBConn;

	//$Gateway_SignedCo = array(24, 25, 26, 27, 28, 29); // #19910
	//if (in_array($signed_co, $Gateway_SignedCo)) { // handshake SAP
	// #19910
	$sql = "SELECT count(*) FROM tblGenericCode WHERE CodeType = 'PRCheck' and CodeCat = 'SAPCO' and CodeValue = '$signed_co'";
	$query = mysqli_query($insightDBConn,$sql);

	if ($query) {
		$row = mysqli_fetch_row($query);
		if ($row[0] == 1) return 'SAP'; else return 'Epicor';
	} else {
		return 'Epicor';
	}
}
?>