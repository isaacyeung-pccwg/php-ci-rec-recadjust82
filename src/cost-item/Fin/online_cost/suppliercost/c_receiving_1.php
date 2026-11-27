<?php

$now = date("Y-m-d H:i:s");
// need to check the session
//session_start();

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include("handshakeEpicorOrSAP.php");

//define global variable
global $webhynet_email;
global $intranet_naming;
global $PHP_AUTH_USER;
global $BDM_FullName;
global $server_path;
global $insightDBConn;
global $SignedCo; //Need to check 
$RequestUser = "";

$FromTitle = "$intranet_naming System";
$headers = $webhynet_email;

$checkboxlist = $_POST["checkboxlist"] ?? [];

$x = array_key_exists('hold_variable', $_POST)?$_POST["hold_variable"]:""; //value 100 for Hold, null for confirm, nullable

$reason = array_key_exists('reason', $_POST)?$_POST["reason"]:""; //have value when hold, nullable
//prevent special charactor i.e. single quote 
$reason = str_replace("'","''",$reason);

$now = date("Y-m-d H:i:s");

$w = 0;
$e = 0;

//Exit if user no click any item.
if(implode(',', $checkboxlist)==""){
	echo "No item is selected. Please click 'go' to search again! ";
	die();
}

// 2021/1/18 query the only checked item
$query = "select ID from tblPCReceipts where ConfirmFlag != '1' and id in (".implode(',', $checkboxlist).")" ;

$result = mysqli_query($insightDBConn, $query);

for ($t = 1; $t <= mysqli_num_rows($result); $t++) {

	$DBTrow = mysqli_fetch_row($result);

	$ID = $DBTrow[0] ?? '';
	
	//All the items are checked value in the sql, no need to check the button is on
	//$button = $_POST[$ID];
	$button = 'on';

	if (($t % 2) == 0) {
		$format = 'TEven';
	} else {
		$format = 'TOdd';
	}

	if ($button == 'on') {

		$w = $w + 1;


		if ($x == 100) { //Hold action

			if ($reason == '') {
				//
			} else {
				//Comment for test
				$query1 = "update tblPCReceipts set ConfirmFlag = 2, HoldReason ='$reason' where ID = '" . $ID . "'";
				mysqli_query($insightDBConn, $query1);
				//find CostItemID 

				$SQL_co = " SELECT CostItemID FROM tblPCReceipts where ID = '" . $ID . "'";
				$DBT1_CostItemID = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_CostItemID = mysqli_fetch_row($DBT1_CostItemID);
				$CostItemID = $DBTrow_CostItemID[0] ?? '';
				//echo  $CostItemID;


				//email
				$recipient = Array();
				$ToTitle = Array();
				$Cc = Array();
				//$SQL = "select Email from tblStaffInfo where LoginName = (Select a.ActionUser From tblPCActFlow a, tblPCReqDetail r, tblPCCostItem c Where a.LevelInd = 'PRReq' And a.StatusName = 'Awaiting Processing' And a.ReferenceID = r.ReqID
				//  And r.ID = c.ReqDetailID and c.ID = '$CostItemID')";

				$SQL = "select Email, LoginName from tblStaffInfo where LoginName = (Select RequestUser From tblPCCostItem Where ID = '$CostItemID')";
				
				$rs = mysqli_query($insightDBConn, $SQL);
				$row = mysqli_fetch_object($rs);
				$recipient[] = $row->Email;
				$RequestUser = $row->LoginName;

				$ToTitle[] = $row->Email . "";
				
				// echo $SQL ;
				// echo "Requester".$recipient."<br>";

				$_SESSION["recipient"] = $recipient;
				
				//$_SESSION["Cc"] = $Cc;

				//$SQL="select ID, ReqDetailID, SignedCo, VendorCode, Description, Currency, UnitCost, Quantity, TotalReceiveQty, RequestUser      from tblPCCostItem where tblPCCostItem.ID = '$CostItemID' ";
				$SQL = "SELECT a.ID, b.ID, b.ConfirmFlag, b.HoldReason, a.PONum, a.VendorCode, a.Description, a.SRNum, a.ProjectNum, b.DateFrom, b.DateTo, a.UnitCost, a.Currency FROM 
	           tblPCCostItem a, tblPCReceipts b where  b.CostItemID = a.ID and b.ID = '" . $ID . "'";
				//echo $SQL;

				$DBT1 = mysqli_query($insightDBConn, $SQL);
				$DBTrow = mysqli_fetch_row($DBT1);
				$CostItem_ID = $DBTrow[0] ?? '';
				$Receiving_ID = $DBTrow[1] ?? '';
				$ConfirmFlag  = $DBTrow[2] ?? '';
				$HoldReason = $DBTrow[3] ?? '';
				$PONum = $DBTrow[4] ?? '';
				$VendorCode = $DBTrow[5] ?? '';
				$Description = $DBTrow[6] ?? '';
				$SRNum = $DBTrow[7] ?? '';
				$ProjectNum = $DBTrow[8] ?? '';
				$DateFrom = $DBTrow[9] ?? '';
				$DateTo = $DBTrow[10];
				$UnitCost = $DBTrow[11];
				$Currency = $DBTrow[12];


				if ($ConfirmFlag == 0) {
					$ConfirmFlag = 'New';
				};
				if ($ConfirmFlag == 1) {
					$ConfirmFlag = 'Confirm';
				};
				if ($ConfirmFlag == 2) {
					$ConfirmFlag = 'Hold';
				};

				$Prev = "CI".str_repeat("0", 8 - strlen((string) $CostItem_ID)); // create 8 digits pattern i.e CI0000xxxx fill with 0's

				$Subject = 'Batch Receiving - On Hold (' . $Prev . $CostItem_ID . ")";

				$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
				$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
				$co_name = $DBTrow_max_bpmt[0] ?? '';

				//RequestUser
				$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
				$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
				$first_name = $DBTrow_signedco[0] ?? '';
				$second_name = $DBTrow_signedco[1] ?? '';
				$nick_name = $DBTrow_signedco[2] ?? '';

				$RequestUser = $first_name . " " . $second_name . " " . $nick_name;

				//SR Status
				$SQL_co = "select StatusName from tblSaleStatus where ID = (select saleStatusID from tblSale where ID = '$SRNum') ";
				$DBT1_status = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_status = mysqli_fetch_row($DBT1_status);
				$StatusName = $DBTrow_status[0] ?? '';

				//STM Flag
				//$SQL_co = "select SalesID from tblCOS_Termination where salesID = '$ID' and FormStatus = 'W'";

				$SQL_co = "Select FormStatus from tblCOS_Termination where SalesID = '$SRNum' and FormStatus != 'C'";

				//$SQL_co = "SELECT OtherAppType from tblSaleXOtherApp   WHERE tblSaleXOtherApp.SalesID = '$SRNum'";
				$DBT1_status = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_status = mysqli_fetch_row($DBT1_status);
				$STM_FLAG = $DBTrow_status[0] ?? '';
				//echo $SQL_co;

				if ($STM_FLAG  == 'W') {
					$STM_FLAG = 'Submitted';
				}

				if ($STM_FLAG  == 'S') {
					$STM_FLAG = 'Save';
				}


				//CC to supervisor

				$SQL_co = " SELECT Supervisor FROM tblProvisioningCtr where Active=1 and ID = (select ImplAt from tblSale where ID = '$SRNum')";
				$DBT1_provin = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_provin = mysqli_fetch_row($DBT1_provin);
				$Supervisor = $DBTrow_provin[0] ?? '';

				if ($Supervisor == '') {

					$SQL_co = " SELECT Supervisor FROM tblProvisioningCtr where CentreName = 'Network'";
					$DBT1_provin = mysqli_query($insightDBConn, $SQL_co);
					$DBTrow_provin = mysqli_fetch_row($DBT1_provin);
					$Supervisor = $DBTrow_provin[0] ?? '';
				}


				//email cc
				$SQL_co = "SELECT email FROM tblStaffInfo WHERE LoginName = '$Supervisor'";
				$DBT1_provin = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_provin = mysqli_fetch_row($DBT1_provin);
				$email_cc = $DBTrow_provin[0] ?? '';

				$Cc[] = $email_cc;
				$_SESSION["Cc"] = $Cc;

				//echo "CC".$Cc;


				//$message = "Monthly receiving has been put on-hold, please check and update Processor on the status of the cost items.<br>Cost Item ID".$Prev.$ID."\n\n"."Vendor : ". $co_name."\n\n"."Signed Company : ". $SignedCo."\n\n"."Epicor PO number : ".$ReqDetailID."\n\n"."Description : ".$Description."\n\n"."Unit Price : ".$Currency." : ".number_format($UnitCost, 4)."\n\n"."Quantity Ordered : ".$Quantity."\n\n"."Quantity Received This Time : ".$qty_receipt."\n\n"."Total Received Quantity To-date : ".number_format($TotalReceiveQty, 4)."\n\n"."Date Received : ".$now."\n\n"."Requester : ".$RequestUser."\n\n";

				$message = "Monthly receiving has been put on-hold, please check and update Processor on the status of the cost items\n\nCost Item ID : " . $Prev . $CostItem_ID . "\n\n" . "Receiving ID : " . $ID . "\n\n" . "Receiving Status : " . $ConfirmFlag . "\n\n" . "On-Hold Reason : " . $HoldReason . "\n\n" . "PO Number : " . $PONum . "\n\n" . "Vendor Number : " . $co_name . "\n\n" . "CI Description : " . $Description . "\n\n" . "SR Number : " . $SRNum . "\n\n" . "SR Status : " . $StatusName . "\n\n" . "STM Status : " . $STM_FLAG . "\n\n" . "Project Number : " . $ProjectNum . "\n\n." . "Receiving Period : " . $DateFrom . " to  " . $DateTo . "\n\n." . "Monthly Cost : " . $Currency . $UnitCost . "\n\n";

				//echo $message."<BR>".$recipient."<br>";

				if ($recipient <> ''){
					// $recipient[] = "fcychan@pccwglobal.com";
					// $ToTitle[] = "fcychan@pccwglobal.com";
					$recipient = array_filter($recipient, 'strlen'); //remove empty element in arr
					$ToTitle = array_filter($ToTitle, 'strlen'); //remove empty element in arr
					//echo "Count: ".count($recipient)."<br>";
					if (!(count($recipient)!=0 && smtp_mailcc($To, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc))){
						 echo "<br>Update insight Record Status to Hold. Could not send email to Receipt requester";
					}
				}
				//Die();
				//EVENT LOG TO COST ITEM
				$Log_Description = "Reason : " . $reason . " , Receiving Period : " . $DateFrom . " to  " . $DateTo . " ";

				//get Doc Type
				//$SQL_co = "SELECT CodeValue FROM tblGenericCode where CodeType = 'DocType' and Description = 'Hold Receiving'";
				// $DBT1 = mysqli_query( $insightDBConn, $SQL_co);
				// $DBTrow = mysqli_fetch_row($DBT1);
				//$doc_type = $DBTrow[0] ?? '';
				$SQL = "insert into tblPCEventLog (levelInd, ReferenceID, LogDate, LogUser, DocType, Description)
					values ('CostItem', '$CostItem_ID', '$now', '$PHP_AUTH_USER','HOLDRCV', '$Log_Description')";

				mysqli_query($insightDBConn, $SQL);
				header('Location: c_supplier_cost_items_search.php');
			}
		} else {
			//insert into Insight
			$query1 = "update tblPCReceipts set ConfirmFlag = 1, ConfirmDate = '$now' where ID = '" . $ID . "'";

			mysqli_query($insightDBConn, $query1);
		}
	}
}

$processed = $w - $e;

?>
<table width="573" border="0" align="Center">
	<tr>
		<td width="358">Total number of records selected : </td>
		<td width="205"><?php echo $w ?></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td height="21">Total number of records processed :</td>
		<td><?php echo $processed ?></td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>Total number of records skipped due to handshake error :</td>
		<td><?php echo $e ?></td>
	</tr>
</table>
