<?php 

include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");
include_once("ProcessScnHandler.php");
use ProcessScnHandler;

$Act = $_GET["Act"] ?? $_POST["Act"] ?? "";
$textfield = $_GET["textfield"] ?? $_POST["textfield"] ?? "";
$identifier = $_GET["identifier"] ?? $_POST["identifier"] ?? "";

global $PHP_AUTH_USER;

$error = false;
if ($Act == 'result' && $textfield == 200) {
	date_default_timezone_set('Asia/Hong_Kong');
	$now = date('YmdHis');
	$sql_tblPCSupCntNov = "UPDATE tblPCSupCntNov SET ProcessState = NULL WHERE Identifier = ?";
	$stmt_tblPCSupCntNov = mysqli_prepare($insightDBLink, $sql_tblPCSupCntNov);
	mysqli_stmt_bind_param ($stmt_tblPCSupCntNov, "s", $identifier);
	mysqli_stmt_execute($stmt_tblPCSupCntNov);
	try {
		$scnHandler = new ProcessScnHandler($identifier);
		$scnHandler->run();
		$refID = substr($identifier, -10);
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('PROCESS_SCN', '$refID', now(), 'insight', 'PROCESSED', 'Process', 'Processed ! Processed supplier contract novation (identifier: $identifier).')";
		mysqli_query($insightDBLink,$sql);
	}
	catch (Exception $e) {
		$error = true;
		$refID = substr($identifier, -10);
		$sql = "INSERT INTO tblPCEventLog (LevelInd, ReferenceID, LogDate, LogUser, DocType, Action, Description) 
		VALUES ('PROCESS_SCN', '$refID', now(), 'insight', 'EXCEPTION', 'Process', 'Process Error ! Exception in processing supplier contract novation (identifier: $identifier)! [".$e->getMessage()."]')";
		mysqli_query($insightDBLink,$sql);
	}
}
if (!$error) {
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
.style3 {
	color: #0000FF;
	font-weight: bold;
}
-->
</style>
<script>
function reload() {
	this.document.InputForm.action = "SCN_result2.php";
	this.document.InputForm.submit();
}
</script>
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<form action='' method='post' name='InputForm'>
  <input type="hidden" name="Act" value="result">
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
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Process Date</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>Process Remark</strong></font></div></td>
	  <td align=left valing="top"><div align="center" class="style1"><font size='1'><strong>New Cost Item ID</strong></font></div></td>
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
	  <td><?php echo $DBTrow[7]?></td>
	  <td><?php echo ($DBTrow[10] == "NOVATION_COMPLETE" ? $DBTrow[8] : "<span class=style".($DBTrow[10] == "VALIDATE_FAILURE" || $DBTrow[10] == "NOVATION_FAILURE" ? "2><b>Error:<br>" : "3><b>").$DBTrow[8]."</b></span>")?></td>
	  <td><?php echo $DBTrow[9]?></td>
    </tr>
	<tr><td colspan=9><hr></td></tr>
<?php
	$previous = $DBTrow[1];
}
?>
	<tr>
		<td colspan=9>&nbsp;</td>
	</tr>
    <tr class="TContent"> 
      <td colspan=9 align="center">
        <input type='button' value='Reload' onClick="javascript:reload();" class='W100'>        
      </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
}
?>
