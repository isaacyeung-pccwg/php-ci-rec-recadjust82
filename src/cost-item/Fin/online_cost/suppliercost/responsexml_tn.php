<?php
//File holder for task 11767 by Joan Ng 19/02/2014
	
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");

global $insightDBConn;

$type = $_GET["type"];

if ($type == "findold_CI_status") {
	
	//approver name
	if (isset($old_CI)) {
		$SQL_co = "select ID, ItemStatus, StartDate, EndDate from tblPCCostItem where ID = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$old_CI')";
	}
	$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
	$old_ci_id = $DBTrow_signedco[0];
	$old_ci_status = $DBTrow_signedco[1];
	$old_ci_startdate = $DBTrow_signedco[2];
	$old_ci_enddate = $DBTrow_signedco[3];
	
	$SQL_co_order = "SELECT OrderType FROM tblPCReqDetail where id = (SELECT ReqdetailID FROM tblPCCostItem WHERE ID = '$old_ci_id')";
	$DBT1_order = mysqli_query($insightDBConn, $SQL_co_order);
	$DBTrow_order = mysqli_fetch_row($DBT1_order);
	$old_ci_OrderType = $DBTrow_order[0];
	
	$StartDate_day = str_replace('"', '', date("j", strtotime($old_ci_startdate)));
	$StartDate_month = str_replace('"', '', date("m", strtotime($old_ci_startdate)));
	$StartDate_year = str_replace('"', '', date("Y", strtotime($old_ci_startdate)));
	
	$EndDate_day = str_replace('"', '', date("j", strtotime($old_ci_enddate)));
	$EndDate_month = str_replace('"', '', date("m", strtotime($old_ci_enddate)));
	$EndDate_year = str_replace('"', '', date("Y", strtotime($old_ci_enddate)));
	
	
	$dateS = time();
	
	$dateE = time();
	if (isset($termmonth)) {
		if (isset($termday)) {
			if (isset($termyear)) {
				$dateT = time();
			}
		}
	}
	
	$oldci_within_contract = '';
	if ($dateT >= $dateS && $dateT <= $dateE) {
		
		$oldci_within_contract = 'yes';
		
	} else {
		
		$oldci_within_contract = 'no';
		
	}


	//echo "The old cost item ID ".$old_ci_id." status is ".$old_ci_status."  startdate ". $old_ci_startdate." enddate ".$old_ci_enddate." termyear ".$termyear." termmonth ".$termmonth." termday ".$termday." within contact period ".$oldci_within_contract." Ordertype ".$old_ci_OrderType." ".$SQL_co_order;
	
	//echo $old_ci_id." ".$old_ci_status." ".$old_ci_OrderType;
	
	//if ($old_ci_status != 'Terminated' && $old_ci_OrderType == 'REPLACE' && $old_ci_id > 0) {
	//echo "Liverpool";
	
	//
	// if ($old_ci_status != 'Active' && && $old_ci_OrderType != 'REPLACE' && $old_ci_id > 0) {
	
	//echo "The old cost item ID ".$old_ci_id." is not Active";
	//echo "1";
	
	//} else
	
	if ($old_ci_status != 'Terminated' && $old_ci_OrderType == 'REPLACE' && $old_ci_id > 0) {
		
		echo "The old cost item ID " . $old_ci_id . " is not Terminated";
		//echo "2";
	} else if ($old_ci_status != 'Active' && $old_ci_id > 0) {
		
		echo "The old cost item ID " . $old_ci_id . " is not Active";
		//echo "1";
		
	} else if ($oldci_within_contract == 'no' && $old_ci_id > 0) {
		
		
		echo "The old cost item " . $old_ci_id . "  term date entered " . $termyear . "-" . $termmonth . "-" . $termday . " not within contract period start date : " . $old_ci_startdate . " & end date : " . $old_ci_enddate;
		// echo "3";
		
	}
} else if ($type == "findtelnum_value_status") {
	
	
	//approver name
	if (isset($telnum)) {
		$SQL_co = "select count(*) from tblTNMaster where TelNum  = '$telnum'";
	}
	$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
	$telnum_found = $DBTrow_signedco[0];
	
	//echo $SQL_co;
	
	if ($telnum_found > 0) {
		echo "TN number " . $telnum . " already exist in existing TN database";
		
	}
	
} else if ($type == "find_qty_receive") {
	
	
	if (isset($CI)) {
		$SQL_SR_STATUS = "select Quantity from tblPCCostItem where ID = '$CI' ";
	}
	$DBT1_status = mysqli_query($insightDBConn, $SQL_SR_STATUS);
	$DBTrow_status = mysqli_fetch_row($DBT1_status);
	$Quantity = $DBTrow_status[0];
	
	if (isset($qty_receive)) {
		if ($qty_receive > $Quantity) {
			
			//if (2 > 1) {
			
			echo "Received Quantity $qty_receive should not be greater than quantity ordered $Quantity";
			
		}
	}
	
} else if ($type == "findold_CI_billing_start_date") {
	
	
	if (isset($old_CI)) {
		$SQL_co = "select ID, ItemStatus, StartDate, EndDate from tblPCCostItem where ID = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$old_CI')";
	}
	$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
	$old_ci_id = $DBTrow_signedco[0];
	$old_ci_status = $DBTrow_signedco[1];
	$old_ci_startdate = $DBTrow_signedco[2];
	$old_ci_enddate = $DBTrow_signedco[3];
	
	$SQL_co_order = "SELECT OrderType FROM tblPCReqDetail where id = (SELECT ReqdetailID FROM tblPCCostItem WHERE ID = '$old_ci_id')";
	$DBT1_order = mysqli_query($insightDBConn, $SQL_co_order);
	$DBTrow_order = mysqli_fetch_row($DBT1_order);
	$old_ci_OrderType = $DBTrow_order[0];
	
	$StartDate_day = str_replace('"', '', date("j", strtotime($old_ci_startdate)));
	$StartDate_month = str_replace('"', '', date("m", strtotime($old_ci_startdate)));
	$StartDate_year = str_replace('"', '', date("Y", strtotime($old_ci_startdate)));
	
	$dateS_old_ci = time();
	
	
	if (isset($new_ci_startmonth)) {
		if (isset($new_ci_startday)) {
			if (isset($new_ci_startyear)) {
				$dateS_new_ci = time();
			}
		}
	}
	
	
	if ($dateS_new_ci < $dateS_old_ci) {
		
		echo "Vendor Billing Start Date must be later than vendor billing start date of old cost item $old_ci_startdate";
		
	}
	
	
} else if ($type == "find_old_cost_Item_paid_beyond_term_date") {
	
	
	if (isset($old_ci_num)) {
		$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in
      (select ID from tblPCReceipts where CostItemID = $old_ci_num ) ";
	}
	
	
	$DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
	$DBTrow_last = mysqli_fetch_row($DBT1_last);
	$valid_8045_1 = $DBTrow_last[0];
	
	
	if ($valid_8045_1 > 0) {
		
		echo "Error! Old Cost Item already paid beyond termination date! No Receiving!";
		
	}
	
	
} else if ($type == "checkBRCreator") { //#11767
	$brCreator = "";
	$sql_br = "";
	$BRID = $_GET['BRID'];

	if (isset($BRID)) {
		$sql_br = "select CreateUser, CurrentStep from tblBRBudget where ID = $BRID";
	}
	
	$DBT1_br = mysqli_query($insightDBConn, $sql_br);
	$DBTrow_br = mysqli_fetch_row($DBT1_br);
	$brCreator = $DBTrow_br[0];
	$CurrentStep = $DBTrow_br[1];
	
	if ($brCreator == "") {
		echo "Existing BR cannot be found!";
	} else {
		if (isset($creator)) {
			if ($brCreator != $creator) {
				echo "Cannot select this BR as Creator is different!";
			} else {
				if ($CurrentStep != 1) echo "Cannot select this BR as it is submitted!";
			}
		}
	}
}
