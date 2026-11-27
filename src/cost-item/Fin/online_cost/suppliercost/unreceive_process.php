<?php
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20201016]
      Last Modified by [Felix Chan]
      ==============================================================================================

*/
$now = date("Y-m-d H:i:s");

//session_start();

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
// include_once('../../../../phpInc/config.inc.php');
// include('../../../../phpInc/encrypt.inc.php');
// include('../../../../phpInc/auth.inc.php');
// include('../../../../phpInc/function.inc.php');
// include("../../../Lib/common.inc.php");
include("unreceive.php");
include("ReceiveMRC_unreceive.php");

include($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");

global $webhynet_email;
global $intranet_naming;
global $PHP_AUTH_USER;
global $BDM_FullName;
global $server_path;
$FromTitle = "$intranet_naming System";
$headers = $webhynet_email;

//epicor connection
//$epicorDBConn = connectEpicor($SignedCo);
//$link=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);

$now = date("Y-m-d H:i:s");

$ID = isset($_REQUEST["CostItem_ID"]) ? htmlspecialchars($_REQUEST["CostItem_ID"]) : "";
$Action = $_REQUEST["Action"] ?? "";

//echo $ID." ".$Action;

if ($Action == 'Partial') {

	//checking
	$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and 
  ReceiptID in (select ID from tblPCReceipts where CostItemID = '$ID' ) ";

	$DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
	$DBTrow_last = mysqli_fetch_row($DBT1_last);
	$valid_8045_1 = $DBTrow_last[0];
	if ($valid_8045_1 > 0) {
		//echo "<center>Error! Record exists in tblISMatchReceipt! No Un-Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
		//exit;
	}

	//checking
	$query = "select ID  from tblPCReceipts where CostItemID  = '$ID' ";
	//echo $query ;   

	$result = mysqli_query($insightDBConn, $query);

	for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
		$DBTrow = mysqli_fetch_row($result);

		$Receipts_ID = $DBTrow[0];


		$button = $_POST[$Receipts_ID] ?? '';

		//echo $_POST[$Receipts_ID]." ".$Receipts_ID;

		if ($button == 'on') {

			$SQL = "select ID, ItemCode, TotalReceiveQty from tblPCCostItem where ID = (select CostItemID from tblPCReceipts where ID = '$Receipts_ID') ";
			//echo $SQL; 
			$DBT1_1 = mysqli_query($insightDBConn, $SQL);
			$DBTrow_1 = mysqli_fetch_row($DBT1_1);
			$tblPCCostItem_ID = $DBTrow_1[0];
			$ItemCode = $DBTrow_1[1];
			$TotalReceiveQty = $DBTrow_1[2];

			//echo $TotalReceiveQty."<br>";

			//NRC
			if ($ItemCode == 'NRC') {
				$SQL = "select ReceiveQty  from tblPCReceipts  where ID = '$Receipts_ID'";
				$DBT1_1 = mysqli_query($insightDBConn, $SQL);
				$DBTrow_1 = mysqli_fetch_row($DBT1_1);
				$ReceiveQty = $DBTrow_1[0];

				//echo $ItemCode."  ".$Receipts_ID." ".$ReceiveQty."<br>";
				$TotalReceiveQty = $TotalReceiveQty - $ReceiveQty;
				$sql = "update tblPCCostItem set TotalReceiveQty = $TotalReceiveQty where ID = $tblPCCostItem_ID";
				//echo $sql."<br>";
				mysqli_query($insightDBConn, $sql);

				$sql = "delete from tblPCReceipts where ID = '$Receipts_ID'";
				//echo $sql."<br>";
				mysqli_query($insightDBConn, $sql);
			}
			if ($ItemCode == 'MRC') {
				$sql = "update tblPCReceipts set ConfirmFlag = '0' where ID = '$Receipts_ID'";
				//echo $sql."<br>";
				mysqli_query($insightDBConn, $sql);
			}
		} //button on

		$sql_8045 = "delete from tblISMatchReceipt where ReceiptID = '$Receipts_ID' ";
		//mysqli_query($insightDBConn,$sql_8045);

	} // loop checked button

	$logSql = "SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE CostItemID = '$ID' and ConfirmFlag = 1";
	$DBT1 = mysqli_query($insightDBConn, $logSql);
	$DBTrow = mysqli_fetch_row($DBT1);
	$ReceiveQty_temp = $DBTrow[0];
	$query2 = "UPDATE tblPCCostItem SET TotalReceiveQty = ? WHERE ID = ?";
	$stmt2 = mysqli_prepare($insightDBConn, $query2);
	mysqli_stmt_bind_param ($stmt2, "di", $ReceiveQty_temp, $ID);
	mysqli_stmt_execute($stmt2);

	echo "<center>Success in partial unreceived Cost Item $ID!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
	exit;
} // partial un-receive

//echo $ID." ".$mode;
//$vv = unreceive($ID, '', '0');

if ($Action == 'Full') {
	//checking

	$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and 
  ReceiptID in (select ID from tblPCReceipts where CostItemID = '$ID' ) ";


	$DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
	$DBTrow_last = mysqli_fetch_row($DBT1_last);
	$valid_8045_1 = $DBTrow_last[0];
	if ($valid_8045_1 > 0) {
		echo "<center>Error! Record exists in tblISMatchReceipt! No Un-Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
		exit;
	}

	//checking

	//echo "Full unreceive"."  ".$ID;

	// re-create PrevID receipt record 
	$SQL = "select ID, ItemCode, ItemStatus from tblPCCostItem where ID = (select PrevID from tblPCCostItem where ID = '$ID') ";
	//echo $SQL; 
	$DBT1_1 = mysqli_query($insightDBConn, $SQL);
	$DBTrow_1 = mysqli_fetch_row($DBT1_1);
	$PrevID = $DBTrow_1[0] ?? '';
	$ItemCode = $DBTrow_1[1] ?? '';
	$ItemStatus = $DBTrow_1[2] ?? '';
	//echo $PrevID." ".$ItemCode." ".$ItemStatus;

	//if ($PrevID != '' && $ItemCode == 'MRC' && $ItemStatus != 'Ordered') {
	if ($PrevID != '' && $ItemStatus != 'Ordered') {
		//old cost item receipt record
		$query = "select ID, ReceiveDate, ReceiveQty, Confirmdate, DateFrom, DateTo, ConfirmFlag, CreateDate, CreateUser  from tblPCReceipts where CostItemID  = '$PrevID' order by ID";
		// echo "<br>".$query."<br>" ;   

		$result = mysqli_query($insightDBConn, $query);

		for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
			$DBTrow = mysqli_fetch_row($result);

			$Receipts_ID = $DBTrow[0] ?? "";
			$ReceiveDate = $DBTrow[1] ?? "";
			$ReceiveQty = $DBTrow[2] ?? "";
			$Confirmdate = $DBTrow[3] ?? "";
			$ReceiveDate = $DBTrow[4] ?? "";
			$DateFrom = $DBTrow[5] ?? "";
			$DateTo = $DBTrow[6] ?? "";
			$ConfirmFlag = $DBTrow[7] ?? "";
			$CreateDate = $DBTrow[8] ?? "";
			$CreateUser = $DBTrow[9] ?? "";

			//echo $Receipts_ID." ".$ReceiveDate." ".$ReceiveQty." ".$Confirmdate." ".$ReceiveDate." ".$DateFrom." ".$DateTo." ".$ConfirmFlag." ".$CreateDate." ".$CreateUser."<br>";


		}
		//NEW LOGIC
		$sql_8045 = "delete  from tblISMatchReceipt where  ReceiptID in (select ID from tblPCReceipts where CostItemID = '$ID' )";
		mysqli_query($insightDBConn, $sql_8045);


		$sql = "delete from tblPCReceipts where CostItemID  = '$PrevID'";
		//echo $sql."<br>";
		//mysqli_query($insightDBConn,$sql);

		// receiveMRC($PrevID);


		//new logic 11926
		if ($ItemStatus == 'Replaced') {
			$SQL = "update tblPCCostItem set ItemStatus = 'Terminated', TermDate = null where ID = '$PrevID' ";
			//echo "<br>".$SQL; 
			mysqli_query($insightDBConn, $SQL);
		} else {

			$SQL = "Select count(*) from tblGenericCode where CodeType = 'CIStatus' and CodeCat = 'PROldItem' and Description = '$ItemStatus' ";
			//echo $SQL; 
			$DBT1_1 = mysqli_query($insightDBConn, $SQL);
			$DBTrow_1 = mysqli_fetch_row($DBT1_1);
			$count_status = $DBTrow_1[0];

			if ($count_status > 0) {
				$SQL = "update tblPCCostItem set ItemStatus = 'Active', TermDate = null where ID = '$PrevID' ";
				//echo "<br>".$SQL; 
				mysqli_query($insightDBConn, $SQL);
			}
		} 	//new logic 11926


	}

	$vv = unreceive($ID, '', '0');

	$logSql = "SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE CostItemID = '$ID' and ConfirmFlag = 1";
	$DBT1 = mysqli_query($insightDBConn, $logSql);
	$DBTrow = mysqli_fetch_row($DBT1);
	$ReceiveQty_temp = $DBTrow[0];
	$query2 = "UPDATE tblPCCostItem SET TotalReceiveQty = ? WHERE ID = ?";
	$stmt2 = mysqli_prepare($insightDBConn, $query2);
	mysqli_stmt_bind_param ($stmt2, "di", $ReceiveQty_temp, $ID);
	mysqli_stmt_execute($stmt2);

	//$redirect_url = "Location: Update_data_integrity_check_report.php?ID=".$PrevID."&vv=".$vv."&unreceive_id=".$ID;

	//header($redirect_url);

	if ($vv == '1') {

		echo "<center>Success in unreceiving Cost Item $ID!</centre> ";
		exit;
	}
	//
	if ($vv == '-1') {

		echo "<center>Success in Insight but Error in Epicor for unreceiving Cost Item $ID!</centre> ";
		exit;
	}
}

//$vv = unreceive('69623', '2010-5-15', '1');
 //echo $vv;
