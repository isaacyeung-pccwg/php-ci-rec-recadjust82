<?php

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");

function mysql_result($res, $row=0, $col=0) { 
	$numrows = mysqli_num_rows($res); 
	if ($numrows && $row <= ($numrows-1) && $row >= 0) {
		mysqli_data_seek($res,$row);
		$resrow = (is_numeric($col)) ? mysqli_fetch_row($res) : mysqli_fetch_assoc($res);
		if (isset($resrow[$col]))
			return $resrow[$col];
	}
	return false;
}

function GetStaffName($user) {
global $insightDBLink;
	$SQL = "SELECT LoginName, StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$user';";
	$result = mysqli_query($insightDBLink,$SQL);
	$BDM = "";
	if ($row = mysqli_fetch_object($result)){
		$BDM=$row->StaffNameLast.", ".$row->StaffNameFirst;
		if($row->StaffNickname) { $BDM .= ", ".$row->StaffNickname; }
	}
	return $BDM;
}

function getFileLoc ($attachment) {
	global $pct_common_url;
	$file_hash = hash_file_name ('encode', "/upload/".$attachment);
	$open_file_url = $pct_common_url."/open_file.php";
	return $open_file_url."?preview=1&hash=".$file_hash;
}

function getOriginalFileLoc ($attachment,$originalFile) {
    global $pct_common_url;
    $file_hash = hash_file_name ('encode', "/upload/".$attachment);
    $open_file_url = $pct_common_url."/open_file.php";
    $encoded_original = rawurlencode(rawurlencode($originalFile));
    return $open_file_url."?preview=0&hash=".$file_hash."&originalFile=".$encoded_original;
    //return $open_file_url."?preview=1&hash=".$file_hash;
}

function getGLCodeByCostTypes($SignedCo,$CostType,$CostCat,$CostSubcat,$BudgetType){
	// Joan : Ref1 is now be the BudgetType (Capex/Opex), Ref5 is now the Signed Company Code. Retreive the GLCode by Ref1-Ref5 matching. (task 12278)
	//$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType='CostCat' AND Ref1='$SignedCo' AND Ref2='$CostType' AND Ref3='$CostCat' AND Ref4='$CostSubcat'";
	$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref5 = '$SignedCo' AND Ref4 = '$CostSubcat' and Ref3 = '$CostCat' and Ref2 = '$CostType' and Ref1 = '$BudgetType'";
	$GLCode = getOneCell($sql);

	if(!$GLCode){
		//$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType='CostCat' AND Ref1='$SignedCo' AND Ref2='$CostType' AND Ref3='$CostCat' AND Ref4=''";
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref4 = '$CostSubcat' and Ref3 = '$CostCat' and Ref2 = '$CostType' and Ref1 = '$BudgetType'";
		$GLCode = getOneCell($sql);
	}

	if(!$GLCode){
		//$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType='CostCat' AND Ref1='$SignedCo' AND Ref2='$CostType' AND Ref3='' AND Ref4=''";
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref4 = '' and Ref3 = '$CostCat' and Ref2 = '$CostType' and Ref1 = '$BudgetType'";
		$GLCode = getOneCell($sql);
	}

	if(!$GLCode){
		//$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType='CostCat' AND Ref1='$SignedCo' AND Ref2='' AND Ref3='' AND Ref4=''";
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref4 = '' and Ref3 = '' and Ref2 = '$CostType' and Ref1 = '$BudgetType'";
		$GLCode = getOneCell($sql);
	}

	if(!$GLCode){
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref4 = '' and Ref3 = '' and Ref2 = '' and Ref1 = '$BudgetType'";
		$GLCode = getOneCell($sql);
	}

//	return unformatAccCode($GLCode);
	return $GLCode;
}

function getGLCodeBySRNum($SRNum) {
	$sql = "select p.ID_for_Epicor from tblSale as s join tblProduct p on s.ProductID = p.ID where s.ID = '$SRNum'";
	$SRData = getOneCell($sql);

	if (isset($SRData)) {
		return "61101-$SRData";
	} else {
		return unformatAccCode('');
	}
}

function getOneRow($sql, $assoc = 'Y') {
	global $insightDBLink;
	$resultArr = array();
	$result = mysqli_query($insightDBLink, $sql);
	if ($result) {
		if ($assoc == 'Y') {
			$resultArr = mysqli_fetch_assoc($result);
		} elseif ($assoc == 'N') {
			$resultArr = mysqli_fetch_row($result);
		}
	}
	return $resultArr;
}

function getOneCell($sql) {
	$result = getOneRow($sql, $assoc = 'N');
	return $result[0] ?? '';
}

function unformatAccCode($code) {
	if ($code) {
		$code = preg_replace("/[^A-Za-z0-9]/", "", $code); // special characters list: ~!@#$%^&*()_+`:"|;'\<>?/,.=-[]{}
	}
	return $code;
}

function handle_value($value){
	if (is_string($value)) {
		$value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8', false);
	} else if (is_array($value)) {
		$clean_array = [];
		foreach ($value as $child) {
			$clean_array []= handle_value($child);
		}
		return $clean_array;
	}
	return $value;
}

function _get_function($para_name, $default_value = '') {
	$value = isset($_GET[$para_name]) ? $_GET[$para_name] : $default_value;
	$value = handle_value($value);
	return $value;
}

function _post_function($para_name, $default_value = '') {
	$value = isset($_POST[$para_name]) ? $_POST[$para_name] : $default_value;
	$value = handle_value($value);
	return $value;
}

function _request_function($para_name, $default_value = '') {
	$value = isset($_REQUEST[$para_name]) ? $_REQUEST[$para_name] : $default_value;
	$value = handle_value($value);
	return $value;
}

function _get_if_not_set($para, $para_name, $default_value = ''){
	if($para) {
		return $para;
	}
	return _get_function($para_name, $default_value);
}

function _request_if_not_set($para, $para_name, $default_value = ''){
	if($para) {
		return $para;
	}
	return _request_function($para_name, $default_value);
}
?>
