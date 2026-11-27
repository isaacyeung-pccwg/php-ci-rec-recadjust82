<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$file_name = $_GET["file_name"] ?? $_POST["file_name"] ?? "";

global $PHP_AUTH_USER;

$company = array();
$SQL_signedCo = "SELECT ID, CASE WHEN Branch IS NULL THEN CoName ELSE CONCAT(CoName, ' - ', Branch) END AS CoName FROM tblRegisteredCo";
$DBT1_signedCo = mysqli_query($insightDBLink, $SQL_signedCo);
while ($DBTrow_signedCo = mysqli_fetch_row($DBT1_signedCo)) {
	$id = $DBTrow_signedCo[0];
	$coName = $DBTrow_signedCo[1];
	$company[$id] = $coName;
}

$cccArray = array();
$SQL_ccc = "SELECT CCC, SignedCo FROM tblCCC WHERE Active_Cost = 1";
$DBT1_ccc = mysqli_query($insightDBLink, $SQL_ccc);
while ($DBTrow_ccc = mysqli_fetch_row($DBT1_ccc)) {
	$ccc = $DBTrow_ccc[0];
	$signedCo = $DBTrow_ccc[1];
	if (!$cccArray[$signedCo])
		$cccArray[$signedCo] = array();
	array_push($cccArray[$signedCo], $ccc);
}

$file_name = addslashes(strip_tags($_GET["file_name"]));
$file_name = "/file/".$file_name;
$allValid = true;
$record = 0;
$columnCount = 0;
$costItemIdIndex = -1;
$vendorCodeIndex = -1;
$newCompanyIndex = -1;
$newCompanyCccIndex = -1;
$effectiveDateIndex = -1;

?>
<html>
<head>	
<meta HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<link REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
<style type="text/css">
<!--
body {
	margin-left: 0px;
	margin-top: 0px;
}
.style1 {font-weight: bold}
.style2 {
	color: #FF0000;
	font-weight: bold;
}
-->
</style>
<script>
function openWin(urlStr,w,h){
    gameWin=window.open(urlStr,"good","width="+w+",height="+h+",scrollbars=yes,status=yes")
}
function save1() {
	this.document.InputForm.action = "SCN_result.php";
	this.document.InputForm.textfield.value = 100;
	this.document.InputForm.submit();
}
</script>
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="edit">
  <input type="hidden" name="textfield">
  <input type="hidden" name="file_name" value="<?php echo addslashes(strip_tags($file_name)); ?>">
  <table width="100%" border=0 cellpadding="0" cellspacing="1" class=table >
<?php 
if (($handle = fopen("$file_name", "r")) !== FALSE) {
	$first = true;
	while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
		if ($first) {
			$first = false;
			$columnCount = count($data);
?>
    <tr>
<?php
			for ($i = 0; $i < count($data); $i ++) {
				if ($data[$i] == "Cost Item ID")
					$costItemIdIndex = $i;
				else if ($data[$i] == "Vendor Code")
					$vendorCodeIndex = $i;
				else if ($data[$i] == "New Company")
					$newCompanyIndex = $i;
				else if ($data[$i] == "New Company CCC")
					$newCompanyCccIndex = $i;
				else if ($data[$i] == "Effective Date")
					$effectiveDateIndex = $i;
?>
	  <td align=left valing="top">&nbsp;</td>
<?php
			}
			array_unshift($data, "Remarks");
?>
    </tr>
    <tr class='THeader'>
<?php
			for ($i = 0; $i < count($data); $i ++) {
?>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong><?php echo htmlspecialchars($data[$i])?></strong></font></div></td>
<?php
			}
?>
    </tr>
<?php
		}
		else {
			$record ++;
			$remark = validate($data);
			if ($remark != "") {
				$allValid = false;
				$remark = "<span class=style2><b>Error:<br>".$remark."</b></span>";
			}
			array_unshift($data, $remark);
?>
    <tr align='right'>
<?php
			for ($i = 0; $i < count($data); $i ++) {
?>
	  <td<?php echo ($i == 0 ? " width='1%' nowrap" : "") ?>><?php echo $data[$i]?></td>
<?php
			}
?>
    </tr>
<?php
			echo "<tr><td colspan=".count($data)."><hr></td></tr>";
		}
	} //next line data
	fclose($handle);
} //close file
?>
	<tr>
		<td colspan=<?php echo $columnCount ?>><b>Total No. of Record : <?php echo $record ?></b></td>
	</tr>
    <tr class="TContent"> 
      <td colspan="22" align="center">
<?php
		if ($allValid && $record > 0) {
?>
        <input type=button value="Next" onClick='javascript:save1();'>
<?php
		}
?>
        <input type='button' value='Back' onClick="javascript:history.go(-1);" class='W100'>        
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
function validate($data) {
	global $company;
	global $cccArray;
	global $costItemIdIndex;
	global $vendorCodeIndex;
	global $newCompanyIndex;
	global $newCompanyCccIndex;
	global $effectiveDateIndex;
	$newSignedCo;
	$msg = "";
	if (!array_key_exists($costItemIdIndex, $data) || empty($data[$costItemIdIndex]))
		$msg = $msg."Cost Item ID missed.<br>";
	else {
		if (str_replace(',', '', $data[$costItemIdIndex]) != (int) str_replace(',', '', $data[$costItemIdIndex]))
		$msg = $msg."Cost Item ID invalid.<br>";
	}
	if (!array_key_exists($vendorCodeIndex, $data) || empty($data[$vendorCodeIndex]))
		$msg = $msg."Vendor Code missed.<br>";
	if (!array_key_exists($newCompanyIndex, $data) || empty($data[$newCompanyIndex]))
		$msg = $msg."New Company missed.<br>";
	else {
		$match = false;
		foreach ($company as $id => $coName) {
			if (strcasecmp($data[$newCompanyIndex], $coName) == 0) {
				$match = true;
				$newSignedCo = $id;
				break;
			}
		}
		if (!$match)
			$msg = $msg."New Company invalid.<br>";
		else {
			if (array_key_exists($newCompanyCccIndex, $data) && !empty($data[$newCompanyCccIndex])) {
				$found = false;
				foreach ($cccArray[$newSignedCo] as $ccc) {
					if ($data[$newCompanyCccIndex] == $ccc) {
						$found = true;
						break;
					}
				}
				if (!$found)
					$msg = $msg."New Company CCC invalid.<br>";
			}
		}
	}
	if (!array_key_exists($newCompanyCccIndex, $data) || empty($data[$newCompanyCccIndex]))
		$msg = $msg."New Company CCC missed.<br>";
	if (!array_key_exists($effectiveDateIndex, $data) || empty($data[$effectiveDateIndex]))
		$msg = $msg."Effective Date missed.<br>";
	else {
		$arr = explode("/", $data[$effectiveDateIndex]);
		if (count($arr) != 3)
			$msg = $msg."Effective Date invalid.<br>";
		else if (($arr[0] != (int) $arr[0]) || ($arr[1] != (int) $arr[1]) || ($arr[2] != (int) $arr[2]))
			$msg = $msg."Effective Date invalid,<br>";
		else if (!checkdate($arr[1], $arr[0], $arr[2]))
			$msg = $msg."Effective Date invalid!<br>";
	}
	return $msg;
}
?>
