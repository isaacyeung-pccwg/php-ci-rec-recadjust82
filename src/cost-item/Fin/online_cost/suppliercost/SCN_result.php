<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$identifier = $_GET["identifier"] ?? $_POST["identifier"] ?? "";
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

$error = false;
if ($Act == 'edit' && $textfield == 100) {
	date_default_timezone_set('Asia/Hong_Kong');
	$now = date('YmdHis');
	$identifier = $PHP_AUTH_USER."-".$now;

	if (($handle = fopen("$file_name", "r")) !== FALSE) {
		$sql_tblPCSupCntNov = "INSERT INTO tblPCSupCntNov(Identifier, RecordDate, ProcessState, CostItemID, VendorCode, NewSignedCo, NewCCC, EffectiveDate) VALUES (?, NOW(), 'PREPARE_NOVATION', ?, ?, ?, ?, ?)";
		$first = true;
		while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
			if ($first) {
				$first = false;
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
				}
			}
			else {
				$record ++;
				$stmt_tblPCSupCntNov = mysqli_prepare($insightDBLink, $sql_tblPCSupCntNov);
				$costItemId = (int) str_replace(',', '', $data[$costItemIdIndex]);
				$signedCo = -1;
				foreach ($company as $id => $coName) {
					if (strcasecmp($data[$newCompanyIndex], $coName) == 0) {
						$signedCo = $id;
						break;
					}
				}
				$arr = explode("/", $data[$effectiveDateIndex]);
				$effectiveDate = $arr[2]."-".$arr[1]."-".$arr[0];
				mysqli_stmt_bind_param ($stmt_tblPCSupCntNov, "sisiss", $identifier, $costItemId, $data[$vendorCodeIndex], $signedCo, $data[$newCompanyCccIndex], $effectiveDate);
				mysqli_stmt_execute($stmt_tblPCSupCntNov);
				get_parents_childs($identifier, $costItemId, $costItemId, 0, $effectiveDate);
				$sql_tblPCSupCntNovParentChild = "UPDATE tblPCSupCntNovParentChild PC, tblPCSupCntNov SCN SET SupCntNovID = SCN.ID WHERE PC.Identifier = SCN.Identifier AND PC.OriginalCostItemID = SCN.CostItemID AND PC.Identifier = ?";
				$stmt_tblPCSupCntNovParentChild = mysqli_prepare($insightDBLink, $sql_tblPCSupCntNovParentChild);
				mysqli_stmt_bind_param ($stmt_tblPCSupCntNovParentChild, "s", $identifier);
				mysqli_stmt_execute($stmt_tblPCSupCntNovParentChild);
			}
		} //next line data
		fclose($handle);
	} //close file
}
function get_parents_childs($identifier, $originalID, $parent_child_id, $parent_child_flag, $effective_date) {
	global $insightDBLink;
	if ($parent_child_flag == 1) {
		$sql_cost_item = "SELECT C.ID, C.StartDate, C.EndDate, C.ItemStatus, C.TermDate, IF(C.ItemCode = 'MRC', MAX(DateTo), DATE_ADD(C.StartDate, INTERVAL CEIL(SUM(MR.MatchQty) * DATEDIFF(IFNULL(C.EndDate,MAX(R.DateTo)),C.StartDate) / C.Quantity) DAY)) LastPaidDate FROM tblPCReceipts R INNER JOIN tblISMatchReceipt MR ON R.ID = MR.ReceiptID AND MR.MatchQty > 0 RIGHT OUTER JOIN tblPCCostItem C ON C.ID = R.CostItemID WHERE C.PrevID = ? GROUP BY C.ID";
		$stmt_cost_item = mysqli_prepare($insightDBLink, $sql_cost_item);
		mysqli_stmt_bind_param ($stmt_cost_item, "i", $parent_child_id);
		mysqli_stmt_execute($stmt_cost_item);
		$result_cost_item = mysqli_stmt_get_result($stmt_cost_item);
		while ($row = mysqli_fetch_row($result_cost_item)) {
			$sql_parent_child = "INSERT INTO tblPCSupCntNovParentChild(Identifier, RecordDate, OriginalCostItemID, ParentCostItemID, ChildCostItemID, StartDate, EndDate, ItemStatus, TermDate, LastPaidDate, NovateFlag) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$stmt_parent_child = mysqli_prepare($insightDBLink, $sql_parent_child);
			mysqli_stmt_bind_param ($stmt_parent_child, "siiisssssi", $identifier, $originalID, $parent_child_id, $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], novate_flag($effective_date, $row[1], $row[2], $row[3], $row[4], $row[5]));
			mysqli_stmt_execute($stmt_parent_child);
			get_parents_childs($identifier, $originalID, $row[0], 1, $effective_date);
		}
	}
	else {
		$sql_cost_item = "SELECT C.PrevID, C.StartDate, C.EndDate, C.ItemStatus, C.TermDate, IF(C.ItemCode = 'MRC', MAX(DateTo), DATE_ADD(C.StartDate, INTERVAL CEIL(SUM(MR.MatchQty) * DATEDIFF(IFNULL(C.EndDate,MAX(R.DateTo)),C.StartDate) / C.Quantity) DAY)) LastPaidDate FROM tblPCReceipts R INNER JOIN tblISMatchReceipt MR ON R.ID = MR.ReceiptID AND MR.MatchQty > 0 RIGHT OUTER JOIN tblPCCostItem C ON C.ID = R.CostItemID WHERE C.ID = ? GROUP BY C.ID";
		$stmt_cost_item = mysqli_prepare($insightDBLink, $sql_cost_item);
		mysqli_stmt_bind_param ($stmt_cost_item, "i", $parent_child_id);
		mysqli_stmt_execute($stmt_cost_item);
		$result_cost_item = mysqli_stmt_get_result($stmt_cost_item);
		while ($row = mysqli_fetch_row($result_cost_item)) {
			$sql_parent_child = "INSERT INTO tblPCSupCntNovParentChild(Identifier, RecordDate, OriginalCostItemID, ParentCostItemID, ChildCostItemID, StartDate, EndDate, ItemStatus, TermDate, LastPaidDate, NovateFlag) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?)";
			$stmt_parent_child = mysqli_prepare($insightDBLink, $sql_parent_child);
			mysqli_stmt_bind_param ($stmt_parent_child, "siiisssssi", $identifier, $originalID, $row[0], $parent_child_id, $row[1], $row[2], $row[3], $row[4], $row[5], novate_flag($effective_date, $row[1], $row[2], $row[3], $row[4], $row[5]));
			mysqli_stmt_execute($stmt_parent_child);
			if ($parent_child_flag == 0)
				get_parents_childs($identifier, $originalID, $originalID, 1, $effective_date);
			get_parents_childs($identifier, $originalID, $row[0], -1, $effective_date);
		}
	}
}
function novate_flag($effectiveDate, $startDate, $endDate, $itemStatus, $termDate, $lastPaidDate) {
	if (is_null_date($effectiveDate))
		return 0;
	if ($itemStatus == "Void")
		return 0;
	if (is_null_date($termDate)) {
		if (is_null_date($endDate))
			return 1;
		else {
			if ($endDate < $effectiveDate)
				return 0;
			else {
				if (!is_null_date($lastPaidDate) && $lastPaidDate >= $endDate)
					return 0;
				return 1;
			}
		}
	}
	else {
		if ($termDate < $effectiveDate)
			return 0;
		else {
			if (!is_null_date($lastPaidDate) && $lastPaidDate >= $termDate)
				return 0;
			return 1;
		}
	}
}
function is_null_date($d) {
	if ($d == null)
		return true;
	if ($d == '0000-00-00')
		return true;
	return false;
}
if (!$error) {
?>
<script>
function confirm() {
	this.document.InputForm.action = "SCN_result2.php";
	this.document.InputForm.textfield.value = 200;
	this.document.InputForm.submit();
}
</script>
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
.style3 {
	color: #0000FF;
	font-weight: bold;
}
-->
</style>
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="result">
  <input type="hidden" name="textfield">
  <input type="hidden" name="identifier" value="<?php echo htmlspecialchars($identifier)?>">
  <table width="100%" border=0 cellpadding="0" cellspacing="1" class=table >
    <tr>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
	  <td align=left valing="top">&nbsp;</td>
    </tr>
    <tr class='THeader'>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Record Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Cost Item ID</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Vendor Code</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>CI to Novate</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Start Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>End Date</strong></font></div></td>
    </tr>
<?php 
$sql_supCntNov = "SELECT SCN.RecordDate, SCN.CostItemID, SCN.VendorCode, PC.ParentCostItemID, PC.ChildCostItemID, PC.StartDate, PC.EndDate, PC.ProcessDate, PC.ProcessRemark, PC.NewCostItemID, PC.ProcessState FROM tblPCSupCntNov SCN, tblPCSupCntNovParentChild PC WHERE SCN.Identifier = PC.Identifier AND SCN.CostItemID = PC.OriginalCostItemID AND PC.NovateFlag = 1 AND SCN.Identifier = ? ORDER BY PC.OriginalCostItemID, PC.StartDate";
$stmt_supCntNov = mysqli_prepare($insightDBLink, $sql_supCntNov);
mysqli_stmt_bind_param ($stmt_supCntNov, "s", $identifier);
mysqli_stmt_execute($stmt_supCntNov);
$result_supCntNov = mysqli_stmt_get_result($stmt_supCntNov);
$previous = 0;
while ($DBTrow = mysqli_fetch_row($result_supCntNov)) {
?>
    <tr align='right'>
	  <td><?php echo ($previous == $DBTrow[1] ? "&nbsp;" : $DBTrow[0])?></td>
	  <td><?php echo ($previous == $DBTrow[1] ? "&nbsp;" : $DBTrow[1])?></td>
	  <td><?php echo ($previous == $DBTrow[1] ? "&nbsp;" : $DBTrow[2])?></td>
	  <td><?php echo $DBTrow[4]?></td>
	  <td><?php echo $DBTrow[5]?></td>
	  <td><?php echo $DBTrow[6]?></td>
    </tr>
	<tr><td colspan=6><hr></td></tr>
<?php
	$previous = $DBTrow[1];
}
?>
	<tr>
		<td colspan=6>&nbsp;</td>
	</tr>
    <tr class="TContent"> 
      <td colspan=6 align="center">
        <input type='button' value='Confirm Import' onClick="javascript:confirm();" class='W100'>        
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
}
?>
