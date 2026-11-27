<?php
// File holder Joan @ 25 Jul 2013 Task# 18586
// File holder Ken @ 19 Feb 2019 Task# 54204
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20201008]
      Last Modified by [Felix Chan]
      ==============================================================================================

*/
//session_start();

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
//include($_SERVER["DOCUMENT_ROOT"] . "/purchase-request/PRFunction.php"); // #18586 handshakeSAPOrEpicor
include($insight_phpInc_path . "/email.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once($_SERVER["DOCUMENT_ROOT"]."/pctCommon/helper/common_helpers.php");
include("handshakeEpicorOrSAP.php");
//include("../PR/PRFunction.php");	// #18586

include("functions_unreceive.php");

include("QuantityChecking.php");

global $webhynet_email;
global $intranet_naming;
global $PHP_AUTH_USER;
//global $BDM_FullName; //no use in this php
//global $server_path; //no use in this php
$FromTitle = "$intranet_naming System";
$headers = $webhynet_email;
global $insightDBConn;

$now = date("Y-m-d H:i:s");

$csrf_token = _request_function('csrf_token');
$logger->debug("Request Token : $csrf_token");
if ($csrf_token <> "") {
	$report_405_error = check_session_data($csrf_token);
	if ($report_405_error) {
		//Send a 405 Method Not Allowed header using http_response_code.
		http_response_code(405);
		//Kill the process.
		$back_trace_log = debug_backtrace();
		//report_with_trace_log($back_trace_log);
		//$logger->debug("405 Error : $back_trace_log");
		$errorStr = implode(' :: ', $back_trace_log);
		$logger->debug("405 Error : $errorStr");
		
		die("System Error!! Please contact System Administrator");
	}
}

// session_save_path("/tmp");
$ID =  $_GET["id"] ?? "";
//$ID = $_SESSION["ID_1"];// Dont use session to get id, problem happen in multiple windows submit.

$change_ponum = $_POST["change_ponum"] ?? "";
//echo $change_ponum;

//Confirm to clear PO Number logic
if ($change_ponum == 'Y') {
	$delete_ponum = "UPDATE tblPCCostItem set PoNum = null, POLineNum = null, LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now' where ID = '$ID'";
	//echo $delete_ponum;
	mysqli_query($insightDBConn, $delete_ponum);
}


$x = $_POST["textfield"] ?? "";


$UOM = $_POST["UOM"] ?? "";
$CostType = $_POST["CostType"] ?? "";

//Get Post value from Receiving_edit
$vendor_order_ref_no = $_POST["vendor_order_ref_no"] ?? "";
$vendor_circuit_id = $_POST["vendor_circuit_id"] ?? "";

//Replace Single quote to insert DB
$Model_no = isset($_POST["Model_no"]) ? htmlspecialchars($_POST["Model_no"]) : "";
$Model_no = str_replace("'", "''", $Model_no);
$Make = $_POST["Make"] ?? "";
$Make = str_replace("'", "''", $Make);
$Part_no = isset($_POST["Part_no"]) ? htmlspecialchars($_POST["Part_no"]) : "";
$Part_no = str_replace("'", "''", $Part_no);
$Serial_no = isset($_POST["Serial_no"]) ? htmlspecialchars($_POST["Serial_no"]) : "";
$Serial_no = str_replace("'", "''", $Serial_no);

$Receiving_period_to_date = $_POST["Receiving_period_to_date"] ?? "";
$Receiving_period_from_date  = $_POST["Receiving_period_from_date"] ?? "";
$ItemCode = $_POST["ItemCode"] ?? "";
$qty_receipt = $_POST["qty_receipt"] ?? "";
$PCCWGServiceID = $_POST["PCCWGServiceID"] ?? "";

//Insert Log
$Log_EventType = $_POST["Log_EventType"] ?? "";

$Log_Description = isset($_POST["Log_Description"]) ? strip_tags($_POST["Log_Description"]) : "";

$originalFile = basename($_FILES['userfile']['name']);
if (array_key_exists('userfile', $_FILES)) {
    
    $maxFilenameLength = 190;
    
    $Log_file = basename($_FILES['userfile']['name']);
    $info = pathinfo($Log_file);
    $name = $info['filename'];   // "this-is-a-very-long-filename..."
    $ext  = isset($info['extension']) ? '.' . $info['extension'] : ''; // ".png"
    
    if (strlen($Log_file) > $maxFilenameLength) {

        $allowedNameLength = $maxFilenameLength - strlen($ext);
        
        if (mb_strlen($name) > $allowedNameLength) {
            // Option A: Hard cut
            $name = mb_substr($name, 0, $allowedNameLength);
            $logger->debug("Trimmed");
            // Option B: If you want to leave room for a '...' indicator:
            // $name = mb_substr($name, 0, $allowedNameLength - 3) . '...';
        }
        
        // 4. Recombine them
        $Log_file = $name . $ext;
        $originalFile = $Log_file;
    }
	//$Log_file = basename($_FILES['userfile']['name']);

	//$Log_file = str_replace('#', '_', $Log_file);

	//$Log_file = str_replace('%', '_', $Log_file);

	//$Log_file = str_replace('\'', '', $Log_file);

    //$Log_file = strip_tags($Log_file);
    
    $filename_without_ext = basename($Log_file, ".$ext");
    $Log_file = str_replace($filename_without_ext, MD5(microtime()), $Log_file) . $ext;
    $logger->debug("New upload file name : $Log_file");
} else {
	$Log_file = "";
}

$logger->debug("Original File : $originalFile");
$logger->debug("New File : $Log_file");
if (($Log_EventType <> '' && $Log_Description <> '') || $Log_file <> '') {

	$target = "/upload/";
	$fname = $Log_file;
  if ($Log_file <> '') {
	while (file_exists (stripslashes ($target . $fname))) {
		$newfilename = explode (".", $fname);
		if (strpos ($newfilename [count ($newfilename) - 2], "_") !== false) {
			$newfilename2 = explode ("_", $newfilename [count ($newfilename) - 2]);
		  if (ctype_digit($newfilename2 [count ($newfilename2) - 1]) && substr($newfilename2 [count ($newfilename2) - 1], 0, 1) != "0") {
			$newfilename2 [count ($newfilename2) - 1] = floor ($newfilename2 [count ($newfilename2) - 1]) + 1;
			$newfilename [count ($newfilename) - 2] = implode ("_", $newfilename2);
		  }
		  else
			$newfilename [count ( $newfilename ) - 2] = $newfilename [count ( $newfilename ) - 2] . "_1";
		}
		else {
			$newfilename [count ( $newfilename ) - 2] = $newfilename [count ( $newfilename ) - 2] . "_1";
		}
		$fname = implode ( ".", $newfilename );
	}
  }

//	$SQL = "insert into tblPCEventLog (levelInd, ReferenceID, LogDate, LogUser, DocType, Description, Attachment)
//values ('CostItem', '$ID', '$now', '$PHP_AUTH_USER','$Log_EventType', '$Log_Description', '$Log_file')";
	$SQL = "insert into tblPCEventLog (levelInd, ReferenceID, LogDate, LogUser, DocType, Description, Attachment, Original_file) values ('CostItem', ?, ?, ?, ?, ?, ?, ?)";

	//echo $SQL;

//	mysqli_query($insightDBConn, $SQL);
	$stmt_log = mysqli_prepare($insightDBConn, $SQL);
//	mysqli_stmt_bind_param ($stmt_log, "isssss", $ID, $now, $PHP_AUTH_USER, $Log_EventType, $Log_Description, $Log_file);
	mysqli_stmt_bind_param ($stmt_log, "issssss", $ID, $now, $PHP_AUTH_USER, $Log_EventType, $Log_Description, $fname, $originalFile);
	mysqli_stmt_execute($stmt_log);

//	$target = "/upload/";
	//$target = $target . basename( $_FILES['userfile']['name']) ;
	//$target = $target . basename( $_FILES['userfile']['name']) ;
//	$target = $target . $Log_file;
	$target = $target . $fname;

	if ($fname != $Log_file)
		$_SESSION['alert_message'] = "Duplicated Filename found ! The filename is changed to " . $fname . "\\n";

	$ok = 1;
	if (move_uploaded_file($_FILES['userfile']['tmp_name'], $target)) {
		// echo "The file has been uploaded";
		// echo $target;
	} else {
		//echo "Sorry, there was a problem uploading your file.";
	}

	//echo $userfile_name;

}

//get Log
//LOG
$logSql = "Select * from tblPCEventLog where LevelInd='CostItem' and ReferenceID='$ID'";
$logResult = mysqli_query($insightDBConn, $logSql);
$logArr = array();
while ($logRow = mysqli_fetch_assoc($logResult)) {
	$logArr[] = $logRow;
}

function getGatherDate($dataName, $setDefault = '')
{
	$year  = $_POST[$dataName . '_year'] ?? "";
	$month = $_POST[$dataName . '_month'] ?? "";
	$day   = $_POST[$dataName . '_day'] ?? "";

	if ($setDefault == 'Y') {
		if ($year == '') {
			$year = date('Y');
		};
		if ($month == '') {
			$month = date('m');
		};
		if ($day == '') {
			$day = date('d');
		};
	}
	if ($year == '' || $month == '' || $day == '') {
		return "NULL";
	}
	return "'" . $year . "-" . $month . "-" . $day . "'";
}

function escChar($str)
{
	$str = str_replace("'", "~", $str);   //single quote
	return $str;
}
//gmp_div_r() function is missing
function lastDay($month, $year)
{
	$last = '31';
	if ($month == '2') {
		$last = '28';
		$div = $year % 4;
		if ($div == 0) {
			$last = '29';
			$div2 = $year % 100;
			if ($div2 == 0)
				$last = '28';
		}
	} else if ($month == '4' ||  $month == '6' || $month == '9' || $month == '11')
		$last = '30';
	return $last;
}

function monthDiff($year1, $month1, $day1, $year2, $month2, $day2)
{
	$count = ($year2 - $year1) * 12 + ($month2 - $month1);
	if ($day2 < $day1) {
		$count = $count - 1;
		$new_year = $year2;
		$new_month = $month2 - 1;
		if ($month2 == 1) {
			$new_month = 12;
			$new_year = $new_year - 1;
		}
		$new_date = mktime(0, 0, 0, $new_month, $day1, $new_year);
		$date2 = mktime(0, 0, 0, $month2, $day2, $year2);
		$count = $count + ($date2 - $new_date) / (86400 * lastDay($new_month, $new_year));
	} else
		$count = $count + ($day2 - $day1) / lastDay($month1, $year1);
	return $count;
}

$ReadyDate = getGatherDate('ReadyDate');
$StartDate = getGatherDate('StartDate');
$EndDate = getGatherDate('EndDate');
$RecvStartDate = getGatherDate('RecvStartDate');
$RecvEndDate = getGatherDate('RecvEndDate');
$FirstReceiveDate = getGatherDate('FirstReceiveDate');
$PrevID_TermDate  = getGatherDate('PrevID_TermDate');

$Receiving_period_from_date = getGatherDate('Receiving_period_from_date');
$Receiving_period_to_date = getGatherDate('Receiving_period_to_date');


$vendor_start_billing_date = $StartDate;
$vendor_stop_billing_date = $EndDate;
$receiving_start_date = $RecvStartDate;
$receiving_end_date = $RecvEndDate;
$service_handover_date = $ReadyDate;
$receipt_date = $FirstReceiveDate;
$actual_term_date_old_costitem = $PrevID_TermDate;
//echo $PrevID_TermDate;

$vendor_start_billing_date = str_replace("'", " ", $vendor_start_billing_date);
$vendor_stop_billing_date = str_replace("'", " ", $vendor_stop_billing_date);
$receiving_start_date = str_replace("'", " ", $receiving_start_date);
$receiving_end_date = str_replace("'", " ", $receiving_end_date);
$service_handover_date = str_replace("'", " ", $service_handover_date);
$receipt_date = str_replace("'", " ", $receipt_date);
$actual_term_date_old_costitem = str_replace("'", " ", $actual_term_date_old_costitem);
$Receiving_period_from_date = str_replace("'", " ", $Receiving_period_from_date);
$Receiving_period_to_date = str_replace("'", " ", $Receiving_period_to_date);

$vendor_start_billing_date_month = str_replace('"', '', date("m", strtotime($vendor_start_billing_date)));
$vendor_stop_billing_date_month = str_replace('"', '',  date("m", strtotime($vendor_stop_billing_date)));

$service_handover_date_month = str_replace('"', '',  date("m", strtotime($service_handover_date)));
$receipt_date_month = str_replace('"', '',  date("m", strtotime($receipt_date)));
$actual_term_date_old_costitem_month = str_replace('"', '',  date("m", strtotime($actual_term_date_old_costitem)));



//echo "vendor_start_billing_date ".$vendor_start_billing_date." ".$vendor_start_billing_date_month."<br>";
//echo "vendor_stop_billing_date ".$vendor_stop_billing_date." ".$vendor_stop_billing_date_month."<br>";
//echo "service_handover_date ".$service_handover_date." ".$service_handover_date_month."<br>";
//echo "receipt_date ".$receipt_date." ".$receipt_date_month."<br>";
//echo "actual_term_date_old_costitem ".$actual_term_date_old_costitem." ".$actual_term_date_old_costitem_month."<br>";

//str_replace('"', '', date("M",strtotime($start_date))


// $service_handover_date = $service_handover_date_year."-".$service_handover_date_month."-".$service_handover_date_day;

//$vendor_start_billing_date = $vendor_start_billing_date_year."-".$vendor_start_billing_date_month."-".$vendor_start_billing_date_day;


//$vendor_stop_billing_date = $vendor_stop_billing_date_year."-".$vendor_stop_billing_date_month."-".$vendor_stop_billing_date_day;

//$actual_term_date_old_costitem = $actual_term_date_old_costitem_year."-".$actual_term_date_old_costitem_month."-".$actual_term_date_old_costitem_day;

//$vendor_order_ref_no

//$vendor_circuit_id

//$qty_receipt

//$receipt_date = $receipt_date_year."-".$receipt_date_month."-".$receipt_date_day;

// echo $receipt_date;

//$x =100 confirm receipt
$needUpdate = true;
$withoutFirstReceiveQty = false;
$withoutFirstReceiveDate = false;
$withoutTotalReceiveQty = false;
$withPCCWGServiceID = false;
$withoutPrevID_TermDate = false;
$useTotalRecqty = false;
$queryX = "SELECT CostType, CostCat, CostSubcat, ItemStatus FROM tblPCCostItem where ID = '$ID'";
$DBTX = mysqli_query($insightDBConn, $queryX);
$DBTrowX = mysqli_fetch_row($DBTX);
$CostTypeCode = $DBTrowX[0] ?? "";
$CostCatCode = $DBTrowX[1] ?? "";
$CostSubcatCode = $DBTrowX[2] ?? "";
$ItemStatusCode = $DBTrowX[3] ?? "";
if ($x == 100) {


	if ($CostTypeCode == 'SGA' && $CostCatCode == 'AGENT' && $CostSubcatCode == 'AGENT') {
	  if ($ItemStatusCode == 'Ordered') {
		//get Action Type
		$SQL_actionType = "SELECT OrderType from tblPCReqDetail A, tblPCCostItem B WHERE A.ID = B.ReqDetailID AND B.ID = '$ID'";
		$DBT1_actionType = mysqli_query($insightDBConn, $SQL_actionType);
		$DBTrow_actionType = mysqli_fetch_row($DBT1_actionType);
		$ActionType = $DBTrow_actionType[0] ?? "";
		$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, FirstReceiveQty = ?, FirstReceiveDate = ?, TotalReceiveQty = ?, ItemStatus = 'Active', PCCWGServiceID = ?, Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, PrevID_TermDate = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
		$withPCCWGServiceID = true;

		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
		$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_id = mysqli_fetch_row($DBT1_id);
		$previous_id = $DBTrow_id[0] ?? "";

		//new logic start monthly

		//$SQL_vv ="select BillingPeriod, Quantity, Startdate, EndDate from tblPCCostItem where tblPCCostItem.ID = '$ID' ";
		$SQL_vv = "select BillingPeriod, Quantity, Startdate, EndDate, SignedCo from tblPCCostItem where tblPCCostItem.ID = '$ID' "; // #18586 - get SignedCo value

		$DBT1 = mysqli_query($insightDBConn, $SQL_vv);
		$DBTrow = mysqli_fetch_row($DBT1);
		$billing_type = $DBTrow[0] ?? "";
		$quantity = $DBTrow[1] ?? "";
		$SignedCo = $DBTrow[4] ?? ""; // #18586
		//$vendor_start_billing_date = $DBTrow[2];
		//$vendor_stop_billing_date = $DBTrow[3];

		//if ($billing_type == '' || $billing_type == null) {
		//$billing_type = 0;
		//};

		$billing_type = $billing_type + 1;
		//echo $SQL." ".$billing_type;
		//$quantity = 6;

		//$billing_type = 4;

		//$vendor_start_billing_date = '2009-9-22';
		//$vendor_stop_billing_date = '20010-9-21';

		$start_date = $vendor_start_billing_date;
		$end_date = $vendor_stop_billing_date;
		if ($ActionType == 'NEW_GOODS') {
			$start_date_year = date("Y", strtotime($start_date));
			$start_date_month = date("n", strtotime($start_date));
			$start_date_day = date("d", strtotime($start_date));
//			echo $start_date_year."-".$start_date_month."-".$start_date_day;
			$days_in_month = cal_days_in_month(CAL_GREGORIAN, $start_date_month, $start_date_year);
			$fraction = ($days_in_month - $start_date_day + 1) / $days_in_month;
			if ($quantity < $fraction) {
				$temp_day = $start_date_day + round($quantity * $days_in_month);
				$end_date = $start_date_year."-".$start_date_month."-".$temp_day;
			}
			else {
				$diff = $quantity - $fraction;
				$integer = floor($diff);
				$decimal = $diff - $integer;
				$temp_date = date('Y-m-d', strtotime($start_date_year."-".$start_date_month."-1". ' + '.($integer + 1).' months'));
				echo $temp_date;
				$temp_date_year = date("Y", strtotime($temp_date));
				$temp_date_month = date("n", strtotime($temp_date));
				$days_in_month_temp_date = cal_days_in_month(CAL_GREGORIAN, $temp_date_month, $temp_date_year);
				$temp_date_day = round($days_in_month_temp_date * $decimal);
				$new_date = new DateTime();
				$new_date->setDate($temp_date_year, $temp_date_month, $temp_date_day);
				$end_date = $new_date->format('Y-m-d');
			}
		}

		//echo $start_date." ".$end_date."<br>"; 

		$start_month = str_replace('"', '', date("m", strtotime($start_date)));
		$start_year = str_replace('"', '',  date("y", strtotime($start_date)));
		$start_day = str_replace('"', '',  date("d", strtotime($start_date)));

		$vendor_month = str_replace('"', '', date("m", strtotime($vendor_start_billing_date)));
		$vendor_year = str_replace('"', '',  date("y", strtotime($vendor_start_billing_date)));
		$vendor_day = str_replace('"', '',  date("d", strtotime($vendor_start_billing_date)));
		if ($vendor_year != $start_year || $vendor_month != $start_month || $vendor_day != $start_day)
			$quantity = $quantity - monthDiff($vendor_year, $vendor_month, $vendor_day, $start_year, $start_month, $start_day);

		$end_start_month = str_replace('"', '', date("m", strtotime($end_date)));
		$end_start_year = str_replace('"', '',  date("y", strtotime($end_date)));


		//$start_year = str_replace('"', '', date("y",strtotime($start_date))); 
		//$start_month =  str_replace('"', '', date("M",strtotime($start_date))); 
		//$start_day =  str_replace('"', '', date("d",strtotime($start_date))); 

		//echo $start_year." ".$start_month."<br>"; 
		//echo $end_start_year." ".$end_start_month."<br>"; 


		$end_start_year = str_replace('"', '', date("y", strtotime($end_date)));
		$end_start_month =  str_replace('"', '', date("m", strtotime($end_date)));

		//if ($start_month == '2') 
		//{$factor = '28';} 

		//else if ($start_month == '4' ||  $start_month == '6' || $start_month == '9' || $start_month == '11')
		//{$factor = '30';} 
		//else 
		//{$factor = '31';} 

		$start_year = trim($start_year);
		$factor = lastDay($start_month, $start_year);
		//echo $factor;

		$qty_receipt_first = ((($factor - $start_day) + 1) / $factor);

		//secho number_format($qty_receipt_first, 2)."<br>";
		// #18586 - skip checking Epicor if SignedCo is Gateway
		//echo "3...".$SignedCo;

		//epicor handshake checking
		$vv = str_replace('"', '', date("m", strtotime($start_date)));
		$qq = str_replace('"', '', date("y", strtotime($start_date)));

		$total_quantity_month = 0;

		//echo $end_date." ".$start_date."<br>";

		$start_new = strtotime($start_date);
		$end_new = strtotime($end_date);

		//echo $end_date - $start_date."<br>";
		$now = date("Y-m-d H:i:s");
		$start_time = strtotime($now);
		//echo  strtotime($start_time);
		//$start_time = strtotime('2010-11-18 15:00:00');

		while ($end_new - $start_new > 0) {

			$end_time = strtotime($now);

			//$end_time = strtotime('2010-11-18 15:02:00');

			// time lapse 60 seconds
			if ($end_time - $start_time  > 60) {
				break;
			}

			if ($start_month == $end_start_month && $start_year == $end_start_year) {
				$a = "20" . $start_year . "-" . $start_month . "-1";
				$b = number_format($quantity - $total_quantity_month, 4);
				if (QuantityChecking($ID, $b, $a, $end_date)) {
					$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, '0', '0', ?, ?, ?, ?)";
					$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
					mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $a, $b, $now, $now, $PHP_AUTH_USER, $a, $end_date);
					mysqli_stmt_execute($stmt_insert);
				}
				break;
			} else {
				if (strlen((string) $start_year) == 1)
					$start_year = "0" . $start_year;
				if ($start_month == str_replace('"', '', date("m", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {
					$a = "20" . $start_year . "-" . $start_month . "-" . lastDay($start_month, $start_year);
					$b = number_format($qty_receipt_first, 4);
					if (QuantityChecking($ID, $b, $start_date, $a)) {
						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, '0', '0', ?, ?, ?, ?)";
						$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
						mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $receipt_date, $b, $now, $now, $PHP_AUTH_USER, $start_date, $a);
						mysqli_stmt_execute($stmt_insert);
					}
					$month_quantity = $qty_receipt_first;
				} else {
					if ($quantity - $total_quantity_month >= 1)
						$month_quantity = 1;
					else if ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month  >= 0)
						$month_quantity = $quantity - $total_quantity_month;
					else
						$month_quantity = 0;
					$a = "20" . $start_year . "-" . $start_month . "-1";
					$b = "20" . $start_year . "-" . $start_month . "-" . lastDay($start_month, $start_year);
					if (QuantityChecking($ID, $month_quantity, $a, $b)) {
						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, '0', '0', ?, ?, ?, ?)";
						$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
						mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $a, $month_quantity, $now, $now, $PHP_AUTH_USER, $a, $b);
						mysqli_stmt_execute($stmt_insert);
					}
				}
			}
			if ($start_month == '12') {
				$start_month = '1';
				$start_year = $start_year + 1;
			} else
				$start_month = $start_month + 1;

			$total_quantity_month = $total_quantity_month + $month_quantity;
		}

		// new report format end 

		//new logic end


		//epicor handshake add start

		$maxid_sql = "select sum(ReceiveQty) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '1'";
		$DBT1_max_id = mysqli_query($insightDBConn, $maxid_sql);
		$DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
		$ReceiveQty =  $DBTrow_max_id[0] ?? "";


		//echo "C".$ReceiveQty." ".$maxid_sql."<br>";



		if (($ReqDetailID == '' || $ReqDetailID == '0') && ($ItemStatus == 'ordered' || $ItemStatus == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  > $qty_received_pur_list && $logic_4044 <> '10') {
			$logic_4044 = 1;
			$ReceiveQty = $ReceiveQty - $qty_received_pur_list;
		}

		if (($ReqDetailID == '' || $ReqDetailID == '0') && ($ItemStatus == 'ordered' || $ItemStatus == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  < $qty_received_pur_list && $logic_4044 <> '10') {
			$logic_4044 = 2;
			$remain_amount = $qty_received_pur_list - $ReceiveQty;
			//echo "A".$remain_amount."<br>";
			do {

				$remain_amount =  $remain_amount - 1;
				//min unconfirm id 
				$min_sql = "select min(ID) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '0'";
				$DBT1_min_id = mysqli_query($insightDBConn, $min_sql);
				$DBTrow_min_id = mysqli_fetch_row($DBT1_min_id);
				$min_id =  $DBTrow_min_id[0] ?? "";


				//insert into Insight
				$query1 = "update tblPCReceipts set ConfirmFlag = 1, ConfirmDate = '$now' where ID = '" . $min_id . "'";

				mysqli_query($insightDBConn, $query1);
				//echo "B".$remain_amount."<br>";


			} while ($remain_amount > 0);


			$maxid_sql = "select sum(ReceiveQty) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '1'";
			$DBT1_max_id = mysqli_query($insightDBConn, $maxid_sql);
			$DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
			$ReceiveQty =  $DBTrow_max_id[0] ?? "";
			$ReceiveQty = $ReceiveQty - $qty_received_pur_list;
			//echo $maxid_sql." ".$ReceiveQty."<br>";
		}

		if (($ReqDetailID == '' || $ReqDetailID == '0') && ($ItemStatus == 'ordered' || $ItemStatus == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  == $qty_received_pur_list) {
			$logic_4044 = 3;
			$redirect_url = "Location: Receiving_edit.php?id=" . $ID . "";
			header($redirect_url);
		}

		//echo $logic_4044." ".$ItemStatus." ".$qty_received_pur_list." ".$PrevID." ".$ReceiveQty;
		// #18586 - skip checking Epicor if SignedCo is Gateway
		//echo "4...".$SignedCo;

		//EMAIL
		//EMAIL
		$SQL = "select Email from tblStaffInfo where LoginName = (Select a.ActionUser From tblPCActFlow a, tblPCReqDetail r, tblPCCostItem c Where a.LevelInd = 'PRReq' And a.StatusName = 'Awaiting Processing' And a.ReferenceID = r.ReqID
				And r.ID = c.ReqDetailID and c.ID = '$ID')";
		$rs = mysqli_query($insightDBConn, $SQL);
		$row = mysqli_fetch_object($rs);
		$recipient[] = $row->Email;
		$ToTitle[] = $row->Email . "";
//		$Cc[] = "";

		$_SESSION["recipient"] = $recipient;

		//verifier email
		$SQL_verify = "select Email from tblStaffInfo where LoginName = (select verifier  FROM tblVendor where EpicorCode  = (select VendorCode  from tblPCCostItem where tblPCCostItem.ID = '$ID')  )";
		$DBT1_verifier = mysqli_query($insightDBConn, $SQL_verify);
		$DBTrow_verifier = mysqli_fetch_row($DBT1_verifier);
		$verifier_email = $DBTrow_verifier[0] ?? "";
		$verifier_email_array[] = $verifier_email;

		if ($verifier_email == '') {
//			$Cc[] = $recipient;
			$Cc = $recipient;
		} else {
//			$Cc[] = $verifier_email;
			$Cc = $verifier_email_array;
		}

		$_SESSION["Cc"] = $Cc;


		$SQL = "select ID, ReqDetailID, SignedCo, VendorCode, Description, Currency, UnitCost, Quantity, TotalReceiveQty, RequestUser, PONum      from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow = mysqli_fetch_row($DBT1);
		$Cost_ID = $DBTrow[0] ?? "";
		$ReqDetailID  = $DBTrow[1] ?? "";
		$SignedCo = $DBTrow[2] ?? "";
		$VendorCode = $DBTrow[3] ?? "";
		$Description = $DBTrow[4] ?? "";
		$Currency = $DBTrow[5] ?? "";
		$UnitCost = $DBTrow[6] ?? 0;
		$Quantity = $DBTrow[7] ?? 0;
		$TotalReceiveQty = $DBTrow[8] ?? 0;
		$RequestUser = $DBTrow[9] ?? "";
		$PONum = $DBTrow[10] ?? "";

		if (strlen((string) $ID) == 1) {
			$Prev = "CI0000000";
		}
		if (strlen((string) $ID) == 2) {
			$Prev = "CI000000";
		}
		if (strlen((string) $ID) == 3) {
			$Prev = "CI00000";
		}
		if (strlen((string) $ID) == 4) {
			$Prev = "CI0000";
		}
		if (strlen((string) $ID) == 5) {
			$Prev = "CI000";
		}
		if (strlen((string) $ID) == 6) {
			$Prev = "CI00";
		}
		if (strlen((string) $ID) == 7) {
			$Prev = "CI0";
		}
		if (strlen((string) $ID) == 8) {
			$Prev = "CI";
		}

		$Subject = 'Received Cost Item ' . $Prev . $ID . "";

		$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
		$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
		$co_name = $DBTrow_max_bpmt[0] ?? "";

		//signed co 
		$SQL_co = "select CoName from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$SignedCo = $DBTrow_signedco[0] ?? "";

		//GET PR NO
		$SQL_co = "select ReqID, LineNum from tblPCReqDetail where ID = '$ReqDetailID' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$ReqID = $DBTrow_signedco[0] ?? "";
		$LineNum = $DBTrow_signedco[1] ?? 0;


		if (strlen((string) $ReqID) == 1) {
			$ReqDetailID = "PR0000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 2) {
			$ReqDetailID = "PR000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 3) {
			$ReqDetailID = "PR00000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 4) {
			$ReqDetailID = "PR0000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 5) {
			$ReqDetailID = "PR000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 6) {
			$ReqDetailID = "PR00" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 7) {
			$ReqDetailID = "PR0" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 8) {
			$ReqDetailID = "PR" . $ReqID . "-" . $LineNum;
		}

		//RequestUser
		$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$first_name = $DBTrow_signedco[0] ?? "";
		$second_name = $DBTrow_signedco[1] ?? "";
		$nick_name = $DBTrow_signedco[2] ?? "";


		$RequestUser = $second_name . " " . $first_name . " " . $nick_name;


		$logSql = "Select SUM(ReceiveQty) from tblPCReceipts where CostItemID ='$ID' and ConfirmFlag = 1 ";
		$DBT1 = mysqli_query($insightDBConn, $logSql);
		$DBTrow = mysqli_fetch_row($DBT1);
		$ReceiveQty_temp = $DBTrow[0] ?? 0;

		//$message = "Cost Item ".$Prev.$ID."\n\n"."Vendor : ". $co_name."\n\n"."Signed Company : ". $SignedCo."\n\n"."PR number : ".$ReqDetailID."\n\n"."Epicor PO number : ".$PONum."\n\n"."Description : ".$Description."\n\n"."Unit Price : ".$Currency." : ".number_format($UnitCost, 4)."\n\n"."Quantity Ordered : ".$Quantity."\n\n"."Quantity Received This Time : ".number_format($ReceiveQty_temp, 4)."\n\n"."Total Received Quantity To-date : ".number_format($TotalReceiveQty, 4)."\n\n"."Date Received : ".$now."\n\n"."Requester : ".$RequestUser."\n\n";
		$message = "Cost Item " . $Prev . $ID . "\n\n" . "Vendor : " . $co_name . "\n\n" . "Signed Company : " . $SignedCo . "\n\n" . "PR number : " . $ReqDetailID . "\n\n" . "PO number : " . $PONum . "\n\n" . "Description : " . $Description . "\n\n" . "Unit Price : " . $Currency . " : " . number_format($UnitCost, 4) . "\n\n" . "Quantity Ordered : " . $Quantity . "\n\n" . "Quantity Received This Time : " . number_format($ReceiveQty_temp, 4) . "\n\n" . "Total Received Quantity To-date : " . number_format($TotalReceiveQty, 4) . "\n\n" . "Date Received : " . $now . "\n\n" . "Requester : " . $RequestUser . "\n\n"; // #18586
		//if ($recipient <> '') {
		//if(!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
		// } 

		if ($recipient <> '') {
			if ($Cc == $recipient) {
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}

			if ($Cc == $verifier_email_array) {
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
			}
		} else {
			if ($Cc <> '') {
				$_SESSION["recipient"] = $Cc;
				$ToTitle = $Cc . "";

				if (!smtp_mailcc($Cc, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}
		}




		// new logic
		//new logic
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
		$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_id = mysqli_fetch_row($DBT1_id);
		$previous_id = $DBTrow_id[0] ?? "";

		if ($previous_id <> '') {

			$SQL_co = "SELECT OrderType FROM tblPCReqDetail where id = (SELECT ReqdetailID FROM tblPCCostItem WHERE ID = '$ID')";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$OrderType = $DBTrow_order[0] ?? "";

			// $StartDate = $vendor_start_billing_date;
			$StartDate =  $actual_term_date_old_costitem;

			//task 4426
			$SQL_co = "select Description from tblGenericCode where CodeValue = '$OrderType' and CodeType = 'CIStatus' and CodeCat = 'PROldItem' and   ActiveFlag = '1'";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$Old_costitem_desc = $DBTrow_order[0] ?? "";

			if ($Old_costitem_desc == '') {
				$Old_costitem_desc = 'Active';
			}


			//$SQL_update = "update tblPCCostItem set ItemStatus ='$OrderType', TermDate = '$actual_term_date_old_costitem' where id =  '$previous_id'";

			$SQL_update = "update tblPCCostItem set ItemStatus ='$Old_costitem_desc', TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now' where id =  '$previous_id'";

			mysqli_query($insightDBConn, $SQL_update);
			//echo $SQL_update ;
		}
	  }
	  else {
		if (isset($_POST['receiptLog'])) {
			foreach($_POST['receiptLog'] as $selected) {
//				$query1 = "UPDATE tblPCReceipts SET ConfirmFlag = 1, ConfirmDate = '$now' WHERE ID = " . $selected . " AND CostItemID = ".$ID;
//				mysqli_query($insightDBConn, $query1);
				$query1 = "UPDATE tblPCReceipts SET ConfirmFlag = 1, ConfirmDate = '$now' WHERE ID = ? AND CostItemID = ?";
				$stmt1 = mysqli_prepare($insightDBConn, $query1);
				mysqli_stmt_bind_param ($stmt1, "ii", $selected, $ID);
				mysqli_stmt_execute($stmt1);
			}
			$logSql = "SELECT SUM(ReceiveQty) FROM tblPCReceipts WHERE CostItemID = '$ID' and ConfirmFlag = 1";
			$DBT1 = mysqli_query($insightDBConn, $logSql);
			$DBTrow = mysqli_fetch_row($DBT1);
			$ReceiveQty_temp = $DBTrow[0] ?? 0;
			$query2 = "UPDATE tblPCCostItem SET TotalReceiveQty = ? WHERE ID = ?";
			$stmt2 = mysqli_prepare($insightDBConn, $query2);
			mysqli_stmt_bind_param ($stmt2, "di", $ReceiveQty_temp, $ID);
			mysqli_stmt_execute($stmt2);
			$needUpdate = false;
		}
	  }
	} else if ($ItemCode <> 'MRC') {

		$query = "select FirstReceiveQty , TotalreceiveQty from tblPCCostItem where  ID = '$ID'";
		$DBT1 = mysqli_query($insightDBConn, $query);
		$DBTrow = mysqli_fetch_row($DBT1);
		$first_recqty = $DBTrow[0] ?? 0;
		$total_recqty = $DBTrow[1] ?? 0;

		if ($first_recqty == '') {

//			$sql = "update tblPCCostItem set ReadyDate = '$service_handover_date', StartDate = '$vendor_start_billing_date',
//         EndDate =  '$vendor_stop_billing_date', RecvStartDate = '$receiving_start_date', RecvEndDate = '$receiving_end_date', VendorDocNum = '$vendor_order_ref_no', 
//         VendorCircuitID = '$vendor_circuit_id', FirstReceiveQty = '$qty_receipt', FirstReceiveDate = '$receipt_date', TotalReceiveQty = '$qty_receipt',  ItemStatus = 'Active', Make = '$Make', PartNum = '$Part_no', ModelNum = '$Model_no', SerialNum = '$Serial_no', PrevID_TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now'  where ID = '$ID'";
			$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, FirstReceiveQty = ?, FirstReceiveDate = ?, TotalReceiveQty = ?, ItemStatus = 'Active', Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, PrevID_TermDate = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
		} else {

			$total_recqty  = $total_recqty  + $qty_receipt;

//			$sql = "update tblPCCostItem set ReadyDate = '$service_handover_date', StartDate = '$vendor_start_billing_date',
//         EndDate =  '$vendor_stop_billing_date', RecvStartDate = '$receiving_start_date', RecvEndDate = '$receiving_end_date', VendorDocNum = '$vendor_order_ref_no', 
//         VendorCircuitID = '$vendor_circuit_id', TotalReceiveQty = '$total_recqty',  ItemStatus = 'Active', Make = '$Make', PartNum = '$Part_no', ModelNum = '$Model_no', SerialNum = '$Serial_no', PrevID_TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now'   where ID = '$ID'";
			$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, TotalReceiveQty = ?, ItemStatus = 'Active', Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, PrevID_TermDate = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
			$withoutFirstReceiveQty = true;
			$withoutFirstReceiveDate = true;
			$useTotalRecqty = true;
		}

		//$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser) values('$ID', '$receipt_date', '$qty_receipt', '$now', '1', '0', '$now', '$PHP_AUTH_USER')";

		// $special_month = $vendor_start_billing_date_month + 1;

		$SQL = "SELECT BillingPeriod FROM tblPCCostItem WHERE ID = '$ID'";
		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow = mysqli_fetch_row($DBT1);
		$BillingPeriod = $DBTrow[0] ?? 0;

		$special_month = $vendor_start_billing_date_month + $BillingPeriod;
		$vendor_start_billing_date_year = str_replace('"', '', date("Y", strtotime($vendor_start_billing_date)));

		if ($special_month == 13) {
			$special_month = 1;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}

		if ($special_month == 14) {
			$special_month = 2;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 15) {
			$special_month = 3;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 16) {
			$special_month = 4;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 17) {
			$special_month = 5;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 18) {
			$special_month = 6;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 19) {
			$special_month = 7;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 20) {
			$special_month = 8;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 21) {
			$special_month = 9;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 22) {
			$special_month = 10;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 23) {
			$special_month = 11;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}


		if ($special_month == 24) {
			$special_month = 12;
			$vendor_start_billing_date_year = $vendor_start_billing_date_year + 1;
		}



		if ($special_month == 2) {
			$special_day = 28;
		} else if ($special_month == 4 || $special_month == 6 || $special_month == 9 || $special_month == 11) {
			$special_day = 30;
		} else {

			$special_day = 31;
		}





		$special_date = $vendor_start_billing_date_year . "-" . $special_month . "-" . $special_day;


		//receiving handshake logic
		//insert data into Epicor receipts table
		$SQL = "select ID, SignedCo, PONum, POLineNum, Quantity, ItemStatus, ReqDetailID from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow = mysqli_fetch_row($DBT1);
		$Cost_ID = $DBTrow[0] ?? "";
		$SignedCo = $DBTrow[1] ?? "";
		$PONum = $DBTrow[2] ?? "";
		$POLineNum = $DBTrow[3] ?? "";
		$Quantity = $DBTrow[4] ?? 0;
		$ItemStatus = $DBTrow[5] ?? "";
		$ReqDetailID = $DBTrow[6] ?? "";

		// search for BTN database
		// $maxid_sql =	"SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$SignedCo'";
		// $DBT1_max_id = mysqli_query($insightDBConn, $maxid_sql);
		// $DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
		// $database = $DBTrow_max_id[0];
		// $database = "BTN".$database;

		//echo $database; 
		$ReceiveQty =  $qty_receipt;

		// #18586 - skip checking Epicor if SignedCo is Gateway

		//echo $logic_4044." ".$ItemStatus." ".$qty_received_pur_list." ".$PrevID;


		if (($ReqDetailID == '' || $ReqDetailID == '0') && ($ItemStatus == 'ordered' || $ItemStatus == 'Ordered') && $qty_received_pur_list > 0 && $logic_4044 <> '10') {
			$logic_4044 = 1;
			$qty_receipt =  $qty_received_pur_list;

//			$sql = "update tblPCCostItem set ReadyDate = '$service_handover_date', StartDate = '$vendor_start_billing_date',
//		EndDate =  '$vendor_stop_billing_date', RecvStartDate = '$receiving_start_date', RecvEndDate = '$receiving_end_date', VendorDocNum = '$vendor_order_ref_no', 
//		VendorCircuitID = '$vendor_circuit_id', FirstReceiveQty = '$qty_receipt', FirstReceiveDate = '$receipt_date', TotalReceiveQty = '$qty_receipt',  ItemStatus = 'Active', Make = '$Make', PartNum = '$Part_no', ModelNum = '$Model_no', SerialNum = '$Serial_no', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now'  where ID = '$ID'";
			$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, FirstReceiveQty = ?, FirstReceiveDate = ?, TotalReceiveQty = ?, ItemStatus = 'Active', Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
			$withoutPrevID_TermDate = true;
		}

		// echo "<br>".$logic_4044." ".$ItemStatus." ".$qty_received_pur_list." ".$PrevID;
		// #18586 - skip checking Epicor if SignedCo is Gateway

		//echo $logic_4044." ".$purchase_status." ".$pur_list_status." ".$quantity_match ;
		//die();

//		$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values('$ID', '$receipt_date', '$qty_receipt', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$vendor_start_billing_date', '$special_date')";
		$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, '1', '0', ?, ?, ?, ?)";


		//get Action Type
		$SQL_co = "select OrderType from  tblPCReqDetail where ID = '$ReqDetailID'";

		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$ActionType = $DBTrow_signedco[0] ?? "";


//		if ($ActionType <> 'NEW_GOODS') {
//
//			$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values('$ID', '$receipt_date', '$qty_receipt', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$Receiving_period_from_date', '$Receiving_period_to_date')";
//		}

		//echo "<br>".$insert_sql;
		if ($ActionType <> 'NEW_GOODS') {
			if (QuantityChecking($ID, $qty_receipt, $Receiving_period_from_date, $Receiving_period_to_date))
			{
//				mysqli_query($insightDBConn, $insert_sql);
				$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
				mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $receipt_date, $qty_receipt, $now, $now, $PHP_AUTH_USER, $Receiving_period_from_date, $Receiving_period_to_date);
				mysqli_stmt_execute($stmt_insert);
			}
			else {
				$needUpdate = false;
				echo "<center>Error - Vendor Billing Start Date (".$Receiving_period_from_date.") and Billing End Date (".$Receiving_period_to_date.") overlap with received period(s)</centre> ";
				echo "<p>";
				echo "<table border='1'>";
				$rec_sql = "SELECT ConfirmDate, ReceiveDate, ReceiveQty, DateFrom, DateTo FROM tblPCReceipts WHERE CostItemID = '$ID'";
				$rec_result = mysqli_query($insightDBConn, $rec_sql);
				$rec_arr = array();
				while ($rec_rows = mysqli_fetch_assoc($rec_result))
					$rec_arr[] = $rec_rows;
				echo "<tr><td rowspan='2' align='center'>&nbsp;ID&nbsp;</td><td rowspan='2' align='center'>&nbsp;Confirm Date&nbsp;</td><td rowspan='2' align='center'>&nbsp;Receive Date&nbsp;</td><td rowspan='2' align='center'>&nbsp;Receive Qty&nbsp;</td><td colspan='2' align='center'>&nbsp;Received Period&nbsp;</td></tr>";
				echo "<tr><td align='center'>&nbsp;Date From&nbsp;</td><td align='center'>&nbsp;Date To&nbsp;</td></tr>";
				$i = 0;
				foreach ($rec_arr as $rec_row) {
					$i = $i + 1;
					echo "<tr><td align='center'>&nbsp;".$i."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ConfirmDate"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ReceiveDate"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ReceiveQty"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["DateFrom"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["DateTo"]."&nbsp;</td></tr>";
				}
				echo "</table>";
				exit;
			}
		} else {
			if (QuantityChecking($ID, $qty_receipt, $vendor_start_billing_date, $special_date))
			{
//				mysqli_query($insightDBConn, $insert_sql);
				$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
				mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $receipt_date, $qty_receipt, $now, $now, $PHP_AUTH_USER, $vendor_start_billing_date, $special_date);
				mysqli_stmt_execute($stmt_insert);
			}
			else {
				$needUpdate = false;
				echo "<center>Error - Vendor Billing Start Date (".$vendor_start_billing_date.") and generated date (".$special_date.") overlap with received period(s). Please input Vendor Billing Start Date using other month.</centre> ";
				echo "<p>";
				echo "<table border='1'>";
				$rec_sql = "SELECT ConfirmDate, ReceiveDate, ReceiveQty, DateFrom, DateTo FROM tblPCReceipts WHERE CostItemID = '$ID'";
				$rec_result = mysqli_query($insightDBConn, $rec_sql);
				$rec_arr = array();
				while ($rec_rows = mysqli_fetch_assoc($rec_result))
					$rec_arr[] = $rec_rows;
				echo "<tr><td rowspan='2' align='center'>&nbsp;ID&nbsp;</td><td rowspan='2' align='center'>&nbsp;Confirm Date&nbsp;</td><td rowspan='2' align='center'>&nbsp;Receive Date&nbsp;</td><td rowspan='2' align='center'>&nbsp;Receive Qty&nbsp;</td><td colspan='2' align='center'>&nbsp;Received Period&nbsp;</td></tr>";
				echo "<tr><td align='center'>&nbsp;Date From&nbsp;</td><td align='center'>&nbsp;Date To&nbsp;</td></tr>";
				$i = 0;
				foreach ($rec_arr as $rec_row) {
					$i = $i + 1;
					echo "<tr><td align='center'>&nbsp;".$i."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ConfirmDate"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ReceiveDate"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["ReceiveQty"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["DateFrom"]."&nbsp;</td><td align='center'>&nbsp;".$rec_row["DateTo"]."&nbsp;</td></tr>";
				}
				echo "</table>";
				exit;
			}
		}

		//EMAIL
		//EMAIL

		//verifier email
		// $SQL_verify = "select Email from tblStaffInfo where LoginName = (select verifier  FROM tblVendor where EpicorCode  = (select VendorCode  from tblPCCostItem where tblPCCostItem.ID = '$ID')  )";
		// $DBT1_verifier = mysqli_query($SQL_verify);
		//$DBTrow_verifier = mysqli_fetch_row($DBT1_verifier);
		//$verifier_email = $DBTrow_verifier[0];

		//$Cc = $verifier_email;
		$SQL = "select Email from tblStaffInfo where LoginName = (Select a.ActionUser From tblPCActFlow a, tblPCReqDetail r, tblPCCostItem c Where a.LevelInd = 'PRReq' And a.StatusName = 'Awaiting Processing' And a.ReferenceID = r.ReqID And r.ID = c.ReqDetailID and c.ID = '$ID')";
		$rs = mysqli_query($insightDBConn, $SQL);
		$row = mysqli_fetch_object($rs);
		$recipient[] = $row->Email;
		$ToTitle[] = $row->Email . "";
//		$Cc[] = "";

		$_SESSION["recipient"] = $recipient;


		//verifier email
		$SQL_verify = "select Email from tblStaffInfo where LoginName = (select verifier  FROM tblVendor where EpicorCode  = (select VendorCode  from tblPCCostItem where tblPCCostItem.ID = '$ID')  )";
		$DBT1_verifier = mysqli_query($insightDBConn, $SQL_verify);
		$DBTrow_verifier = mysqli_fetch_row($DBT1_verifier);
		$verifier_email = $DBTrow_verifier[0] ?? "";
		$verifier_email_array[] = $verifier_email;


		if ($verifier_email == '') {
//			$Cc[] = $recipient;
			$Cc = $recipient;
		} else {
//			$Cc[] = $verifier_email;
			$Cc = $verifier_email_array;
		}

		$_SESSION["Cc"] = $Cc;

		$SQL = "select ID, ReqDetailID, SignedCo, VendorCode, Description, Currency, UnitCost, Quantity, TotalReceiveQty, RequestUser, PONum      from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow = mysqli_fetch_row($DBT1);
		$Cost_ID = $DBTrow[0] ?? "";
		$ReqDetailID  = $DBTrow[1] ?? "";
		$SignedCo = $DBTrow[2] ?? "";
		$VendorCode = $DBTrow[3] ?? "";
		$Description = $DBTrow[4] ?? "";
		$Currency = $DBTrow[5] ?? "";
		$UnitCost = $DBTrow[6] ?? "";
		$Quantity = $DBTrow[7] ?? 0;
		$TotalReceiveQty = $DBTrow[8] ?? 0;
		$RequestUser = $DBTrow[9] ?? "";
		$PONum = $DBTrow[10] ?? "";

		if (strlen((string) $ID) == 1) {
			$Prev = "CI0000000";
		}
		if (strlen((string) $ID) == 2) {
			$Prev = "CI000000";
		}
		if (strlen((string) $ID) == 3) {
			$Prev = "CI00000";
		}
		if (strlen((string) $ID) == 4) {
			$Prev = "CI0000";
		}
		if (strlen((string) $ID) == 5) {
			$Prev = "CI000";
		}
		if (strlen((string) $ID) == 6) {
			$Prev = "CI00";
		}
		if (strlen((string) $ID) == 7) {
			$Prev = "CI0";
		}
		if (strlen((string) $ID) == 8) {
			$Prev = "CI";
		}

		$Subject = 'Received Cost Item ' . $Prev . $ID . "";


		$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
		$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
		$co_name = $DBTrow_max_bpmt[0] ?? "";

		//signed co 
		$SQL_co = "select CoName from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$SignedCo = $DBTrow_signedco[0] ?? "";

		//GET PR NO
		$SQL_co = "select ReqID, LineNum from tblPCReqDetail where ID = '$ReqDetailID' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$ReqID = $DBTrow_signedco[0] ?? "";
		$LineNum = $DBTrow_signedco[1] ?? 0;


		if (strlen((string) $ReqID) == 1) {
			$ReqDetailID = "PR0000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 2) {
			$ReqDetailID = "PR000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 3) {
			$ReqDetailID = "PR00000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 4) {
			$ReqDetailID = "PR0000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 5) {
			$ReqDetailID = "PR000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 6) {
			$ReqDetailID = "PR00" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 7) {
			$ReqDetailID = "PR0" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 8) {
			$ReqDetailID = "PR" . $ReqID . "-" . $LineNum;
		}

		//RequestUser
		$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$first_name = $DBTrow_signedco[0] ?? "";
		$second_name = $DBTrow_signedco[1] ?? "";
		$nick_name = $DBTrow_signedco[2] ?? "";

		$RequestUser = $second_name . " " . $first_name . " " . $nick_name;

		//$message = "Cost Item ".$Prev.$ID."\n\n"."Vendor : ". $co_name."\n\n"."Signed Company : ". $SignedCo."\n\n"."PR number : ".$ReqDetailID."\n\n"."Epicor PO number : ".$PONum."\n\n"."Description : ".$Description."\n\n"."Unit Price : ".$Currency." : ".number_format($UnitCost, 4)."\n\n"."Quantity Ordered : ".$Quantity."\n\n"."Quantity Received This Time : ".$qty_receipt."\n\n"."Total Received Quantity To-date : ".number_format($TotalReceiveQty, 4)."\n\n"."Date Received : ".$now."\n\n"."Requester : ".$RequestUser."\n\n";
		$message = "Cost Item " . $Prev . $ID . "\n\n" . "Vendor : " . $co_name . "\n\n" . "Signed Company : " . $SignedCo . "\n\n" . "PR number : " . $ReqDetailID . "\n\n" . "PO number : " . $PONum . "\n\n" . "Description : " . $Description . "\n\n" . "Unit Price : " . $Currency . " : " . number_format($UnitCost, 4) . "\n\n" . "Quantity Ordered : " . $Quantity . "\n\n" . "Quantity Received This Time : " . $qty_receipt . "\n\n" . "Total Received Quantity To-date : " . number_format($TotalReceiveQty, 4) . "\n\n" . "Date Received : " . $now . "\n\n" . "Requester : " . $RequestUser . "\n\n"; // #18586
		if (($logic_4044 ?? "") == 1) {
			//$message = "Cost Item ".$Prev.$ID."\n\n"."Vendor : ". $co_name."\n\n"."Signed Company : ". $SignedCo."\n\n"."PR number : ".$ReqDetailID."\n\n"."Epicor PO number : ".$PONum."\n\n"."Description : ".$Description."\n\n"."Unit Price : ".$Currency." : ".number_format($UnitCost, 4)."\n\n"."Quantity Ordered : ".$Quantity."\n\n"."Quantity Received This Time (From Epicor): ".$qty_receipt."\n\n"."Total Received Quantity To-date : ".number_format($TotalReceiveQty, 4)."\n\n"."Date Received : ".$now."\n\n"."Requester : ".$RequestUser."\n\n";
			$message = "Cost Item " . $Prev . $ID . "\n\n" . "Vendor : " . $co_name . "\n\n" . "Signed Company : " . $SignedCo . "\n\n" . "PR number : " . $ReqDetailID . "\n\n" . "PO number : " . $PONum . "\n\n" . "Description : " . $Description . "\n\n" . "Unit Price : " . $Currency . " : " . number_format($UnitCost, 4) . "\n\n" . "Quantity Ordered : " . $Quantity . "\n\n" . "Quantity Received This Time (From Epicor): " . $qty_receipt . "\n\n" . "Total Received Quantity To-date : " . number_format($TotalReceiveQty, 4) . "\n\n" . "Date Received : " . $now . "\n\n" . "Requester : " . $RequestUser . "\n\n"; // #18586
		}

		//Temp change Felix	   
		if ($recipient <> '') {
			if ($Cc == $recipient) {
//				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, "", $headers, $FromTitle, [])) echo "<br>could not send email";
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}

			if ($Cc == $verifier_email_array) {
//				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, "", $headers, $FromTitle, $Cc, "", false, false)) echo "<br>could not send email";
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
			}
		} else {
			if ($Cc <> '') {
				$_SESSION["recipient"] = $Cc;
				$ToTitle = $Cc . "";
				//$recipient[] = "fcychan@pccwglobal.com";
//				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, "", $headers, $FromTitle, "", "", false, false)) echo "<br>could not send email";
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}
		}




		//new logic
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
		$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_id = mysqli_fetch_row($DBT1_id);
		$previous_id = $DBTrow_id[0] ?? "";

		if ($previous_id <> '') {

			$SQL_co = "SELECT OrderType FROM tblPCReqDetail where id = (SELECT ReqdetailID FROM tblPCCostItem WHERE ID = '$ID')";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$OrderType = $DBTrow_order[0] ?? "";


			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$ID'";
			$DBT1_StartDate = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_StartDate = mysqli_fetch_row($DBT1_StartDate);
			$StartDate = $DBTrow_StartDate[0] ?? "";

			//task 4426
			$SQL_co = "select Description from tblGenericCode where CodeValue = '$OrderType' and CodeType = 'CIStatus' and CodeCat = 'PROldItem' and   ActiveFlag = '1'";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$Old_costitem_desc = $DBTrow_order[0] ?? "";

			// $SQL_update = "update tblPCCostItem set ItemStatus ='$OrderType', TermDate = '$actual_term_date_old_costitem' where id =  '$previous_id'";
			$SQL_update = "update tblPCCostItem set ItemStatus ='$Old_costitem_desc', TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now' where id =  '$previous_id'";

			mysqli_query($insightDBConn, $SQL_update);
			//echo $SQL_update ;

		}
	} else {
		//get Action Type
		$SQL_actionType = "SELECT OrderType from tblPCReqDetail A, tblPCCostItem B WHERE A.ID = B.ReqDetailID AND B.ID = '$ID'";
		$DBT1_actionType = mysqli_query($insightDBConn, $SQL_actionType);
		$DBTrow_actionType = mysqli_fetch_row($DBT1_actionType);
		$ActionType = $DBTrow_actionType[0] ?? "";
//		$sql = "update tblPCCostItem set ReadyDate = '$service_handover_date', StartDate = '$vendor_start_billing_date',
//         EndDate =  '$vendor_stop_billing_date', RecvStartDate = '$receiving_start_date', RecvEndDate = '$receiving_end_date', VendorDocNum = '$vendor_order_ref_no', 
//         VendorCircuitID = '$vendor_circuit_id', FirstReceiveQty = '$qty_receipt', FirstReceiveDate = '$receipt_date',  TotalReceiveQty = '$qty_receipt', ItemStatus = 'Active', PCCWGServiceID = '$PCCWGServiceID', Make = '$Make', PartNum = '$Part_no', ModelNum = '$Model_no', SerialNum = '$Serial_no', PrevID_TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now'  where ID = '$ID'";
		$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, FirstReceiveQty = ?, FirstReceiveDate = ?, TotalReceiveQty = ?, ItemStatus = 'Active', PCCWGServiceID = ?, Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, PrevID_TermDate = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
		$withPCCWGServiceID = true;

		//unreceive_validation('R', $ID, $actual_term_date_old_costitem, '1');

		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
		$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_id = mysqli_fetch_row($DBT1_id);
		$previous_id = $DBTrow_id[0] ?? "";

		//BB
		if ($previous_id <> '') {
			$StartDate =  $actual_term_date_old_costitem;


			//task 11076
			// $new_term_date = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			$new_term_date = date('Y-m-d', strtotime('+1 day', strtotime($StartDate)));
			//echo $new_term_date;
			//logic 8045 - 1
			$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in (select ID from tblPCReceipts where CostItemID = $previous_id and DateFrom > '$new_term_date') ";
			//echo $sql;
			$DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$valid_8045_1 = $DBTrow_last[0] ?? "";
			//  if ($valid_8045_1 > 0 && $ActionType != 'RENEW') {
			//  echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
			//	exit;
			//  
			//  }
			//logic 8045 - 2

			$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";

			$DBT1_VV = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_VV = mysqli_fetch_row($DBT1_VV);
			$exceed_billing_ID_within = $DBTrow_VV[0] ?? "";


			// NEW RECEIVING LOGIC 3
			//AA
			if ($exceed_billing_ID_within <> '') {

				$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$previous_id'";
				$DBT1_StartDate_prev = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_StartDate_prev = mysqli_fetch_row($DBT1_StartDate_prev);
				$Previous_ID_StartDate = $DBTrow_StartDate_prev[0] ?? "";

				//echo $SQL_co;
				$Previous_ID_StartDate_day = str_replace('"', '', date("j", strtotime($Previous_ID_StartDate)));
				$Previous_ID_StartDate_month = str_replace('"', '', date("m", strtotime($Previous_ID_StartDate)));
				$Previous_ID_StartDate_year = str_replace('"', '', date("Y", strtotime($Previous_ID_StartDate)));

				$StartDate_day = str_replace('"', '', date("j", strtotime($StartDate)));
				$StartDate_month = str_replace('"', '', date("m", strtotime($StartDate)));
				$StartDate_year = str_replace('"', '', date("Y", strtotime($StartDate)));

				$date1 = mktime(0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year);
				$date2 = mktime(0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year);

				$total_month =  floor(($date2 - $date1) / 2_628_000);

				$calculate_month = $Previous_ID_StartDate_month + $total_month;

				if ($calculate_month > 12) {
					$calculate_month = $calculate_month - 12;
					$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
				}

				$date1 = mktime(0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year);
				$date2 = mktime(0, 0, 0, $StartDate_month, $StartDate_day, $StartDate_year);
				$dateDiff = $date2 - $date1;
				$fullDays = floor($dateDiff / (60 * 60 * 24));

				if ($calculate_month == '2') {
					$factor = '28';
				} else if ($calculate_month == '4' ||  $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
					$factor = '30';
				} else {
					$factor = '31';
				}

				$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' ";
				$DBT1_last = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_last = mysqli_fetch_row($DBT1_last);
				$actual_receive_qty = $DBTrow_last[0] ?? 0;

				$Last_term_qty =  ($total_month + (($fullDays) / $factor))  - $actual_receive_qty;

				$sql_spceial = "select sum(MatchQty) from tblISMatchReceipt where ReceiptID = '$exceed_billing_ID_within' ";
				$DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
				$DBTrow_last = mysqli_fetch_row($DBT1_last);
				$valid_8045_2 = $DBTrow_last[0] ?? "";

				//echo $sql;

				//echo $Last_term_qty." ".$valid_8045_2;

				//   if ($valid_8045_2 > $Last_term_qty && $ActionType != 'RENEW') {
				//  echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving yet!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				//	exit;
				//  
				//  }
			}  	//AA

			//logic 8045 - 2
		} //BB

		//new logic start monthly

		//$SQL_vv ="select BillingPeriod, Quantity, Startdate, EndDate from tblPCCostItem where tblPCCostItem.ID = '$ID' ";
		$SQL_vv = "select BillingPeriod, Quantity, Startdate, EndDate, SignedCo from tblPCCostItem where tblPCCostItem.ID = '$ID' "; // #18586 - get SignedCo value

		$DBT1 = mysqli_query($insightDBConn, $SQL_vv);
		$DBTrow = mysqli_fetch_row($DBT1);
		$billing_type = $DBTrow[0] ?? "";
		$quantity = $DBTrow[1] ?? 0;
		$SignedCo = $DBTrow[4] ?? ""; // #18586
		//$vendor_start_billing_date = $DBTrow[2];
		//$vendor_stop_billing_date = $DBTrow[3];

		//if ($billing_type == '' || $billing_type == null) {
		//$billing_type = 0;
		//};

		$billing_type = $billing_type + 1;
		//echo $SQL." ".$billing_type;
		//$quantity = 6;

		//$billing_type = 4;

		//$vendor_start_billing_date = '2009-9-22';
		//$vendor_stop_billing_date = '20010-9-21';

		if ($ActionType == 'RENEW') {
			$start_date = $receiving_start_date;
			$end_date = $receiving_end_date;
		} else {
			$start_date = $vendor_start_billing_date;
			$end_date = $vendor_stop_billing_date;
		}

		//echo $start_date." ".$end_date."<br>"; 

		$start_month = str_replace('"', '', date("m", strtotime($start_date)));
		$start_year = str_replace('"', '',  date("y", strtotime($start_date)));
		$start_day = str_replace('"', '',  date("d", strtotime($start_date)));

		$vendor_month = str_replace('"', '', date("m", strtotime($vendor_start_billing_date)));
		$vendor_year = str_replace('"', '',  date("y", strtotime($vendor_start_billing_date)));
		$vendor_day = str_replace('"', '',  date("d", strtotime($vendor_start_billing_date)));
		if ($vendor_year != $start_year || $vendor_month != $start_month || $vendor_day != $start_day)
			$quantity = $quantity - monthDiff($vendor_year, $vendor_month, $vendor_day, $start_year, $start_month, $start_day);

		$end_start_month = str_replace('"', '', date("m", strtotime($end_date)));
		$end_start_year = str_replace('"', '',  date("y", strtotime($end_date)));


		//$start_year = str_replace('"', '', date("y",strtotime($start_date))); 
		//$start_month =  str_replace('"', '', date("M",strtotime($start_date))); 
		//$start_day =  str_replace('"', '', date("d",strtotime($start_date))); 

		//echo $start_year." ".$start_month."<br>"; 
		//echo $end_start_year." ".$end_start_month."<br>"; 


		$end_start_year = str_replace('"', '', date("y", strtotime($end_date)));
		$end_start_month =  str_replace('"', '', date("m", strtotime($end_date)));

		//if ($start_month == '2') 
		//{$factor = '28';} 

		//else if ($start_month == '4' ||  $start_month == '6' || $start_month == '9' || $start_month == '11')
		//{$factor = '30';} 
		//else 
		//{$factor = '31';} 

		$start_year = trim($start_year);
		$factor = lastDay($start_month, $start_year);
		//echo $factor;

		$qty_receipt_first = ((($factor - $start_day) + 1) / $factor);

		//secho number_format($qty_receipt_first, 2)."<br>";
		// #18586 - skip checking Epicor if SignedCo is Gateway
		//echo "3...".$SignedCo;

		//epicor handshake checking
		$vv = str_replace('"', '', date("m", strtotime($start_date)));
		$qq = str_replace('"', '', date("y", strtotime($start_date)));
		//echo $start_month." ".$end_start_month." ".$start_year." ".$end_start_year." ".$billing_type." ".$total_billing_type." ".$vv." ".$qq."<br>";

		$total_quantity_month = 0;
		$total_billing_type = 0;

		//echo $end_date." ".$start_date."<br>";

		$start_new = strtotime($start_date);
		$end_new = strtotime($end_date);

		//echo $end_date - $start_date."<br>";
		$now = date("Y-m-d H:i:s");
		$start_time = strtotime($now);
		//echo  strtotime($start_time);
		//$start_time = strtotime('2010-11-18 15:00:00');

		while ($end_new - $start_new > 0) {

			$end_time = strtotime($now);

			//$end_time = strtotime('2010-11-18 15:02:00');

			// time lapse 60 seconds
			if ($end_time - $start_time  > 60) {
				break;
			}

			if ($start_month == $end_start_month && $start_year == $end_start_year) {
				if ($billing_type - $total_billing_type >= 1)
					$confirm_flag = 1;
				else
					$confirm_flag = 0;
				$a = "20" . $start_year . "-" . $start_month . "-1";
				$b = number_format($quantity - $total_quantity_month, 4);
				if (QuantityChecking($ID, $b, $a, $end_date)) {
//					$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values('$ID', '$a', '$b', '$now', '$confirm_flag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
					$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, ?, '0', ?, ?, ?, ?)";
//					mysqli_query($insightDBConn, $insert_sql);
					$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
					mysqli_stmt_bind_param ($stmt_insert, "isdsissss", $ID, $a, $b, $now, $confirm_flag, $now, $PHP_AUTH_USER, $a, $end_date);
					mysqli_stmt_execute($stmt_insert);
				}
				break;
			} else {
				if (strlen((string) $start_year) == 1)
					$start_year = "0" . $start_year;
				if ($start_month == str_replace('"', '', date("m", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {
					$a = "20" . $start_year . "-" . $start_month . "-" . lastDay($start_month, $start_year);
					$b = number_format($qty_receipt_first, 4);
					if (QuantityChecking($ID, $b, $start_date, $a)) {
//						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, '1', '0', ?, ?, ?, ?)";
//						mysqli_query($insightDBConn, $insert_sql);
						$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
						mysqli_stmt_bind_param ($stmt_insert, "isdsssss", $ID, $receipt_date, $b, $now, $now, $PHP_AUTH_USER, $start_date, $a);
						mysqli_stmt_execute($stmt_insert);
					}
					$month_quantity = $qty_receipt_first;
					$confirm_flag = 1;
				} else {
					if ($quantity - $total_quantity_month >= 1)
						$month_quantity = 1;
					else if ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month  >= 0)
						$month_quantity = $quantity - $total_quantity_month;
					else
						$month_quantity = 0;
					if ($billing_type - $total_billing_type >= 1)
						$confirm_flag = 1;
					else
						$confirm_flag = 0;
					$a = "20" . $start_year . "-" . $start_month . "-1";
					$b = "20" . $start_year . "-" . $start_month . "-" . lastDay($start_month, $start_year);
					if (QuantityChecking($ID, $month_quantity, $a, $b)) {
//						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values('$ID', '$a', '$month_quantity', '$now', '$confirm_flag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
						$insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) values(?, ?, ?, ?, ?, '0', ?, ?, ?, ?)";
//						mysqli_query($insightDBConn, $insert_sql);
						$stmt_insert = mysqli_prepare($insightDBConn, $insert_sql);
						mysqli_stmt_bind_param ($stmt_insert, "isdsissss", $ID, $a, $month_quantity, $now, $confirm_flag, $now, $PHP_AUTH_USER, $a, $b);
						mysqli_stmt_execute($stmt_insert);
					}
				}
			}
			if ($start_month == '12') {
				$start_month = '1';
				$start_year = $start_year + 1;
			} else
				$start_month = $start_month + 1;

			$total_quantity_month = $total_quantity_month + $month_quantity;
			$total_billing_type = $total_billing_type + $confirm_flag;
		}

		// new report format end 

		//new logic end


		//epicor handshake add start

		$maxid_sql = "select sum(ReceiveQty) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '1'";
		$DBT1_max_id = mysqli_query($insightDBConn, $maxid_sql);
		$DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
		$ReceiveQty =  $DBTrow_max_id[0] ?? 0;


		//echo "C".$ReceiveQty." ".$maxid_sql."<br>";



		if ((($ReqDetailID ?? "") == '' || ($ReqDetailID ?? "") == '0') && (($ItemStatus ?? "") == 'ordered' || ($ItemStatus ?? "") == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  > $qty_received_pur_list && $logic_4044 <> '10') {
			$logic_4044 = 1;
			$ReceiveQty = $ReceiveQty - $qty_received_pur_list;
		}

		if (($ReqDetailID == '' || $ReqDetailID == '0') && ($ItemStatus == 'ordered' || $ItemStatus == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  < $qty_received_pur_list && $logic_4044 <> '10') {
			$logic_4044 = 2;
			$remain_amount = $qty_received_pur_list - $ReceiveQty;
			//echo "A".$remain_amount."<br>";
			do {

				$remain_amount =  $remain_amount - 1;
				//min unconfirm id 
				$min_sql = "select min(ID) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '0'";
				$DBT1_min_id = mysqli_query($insightDBConn, $min_sql);
				$DBTrow_min_id = mysqli_fetch_row($DBT1_min_id);
				$min_id =  $DBTrow_min_id[0] ?? "";


				//insert into Insight
				$query1 = "update tblPCReceipts set ConfirmFlag = 1, ConfirmDate = '$now' where ID = '" . $min_id . "'";

				mysqli_query($insightDBConn, $query1);
				//echo "B".$remain_amount."<br>";


			} while ($remain_amount > 0);


			$maxid_sql = "select sum(ReceiveQty) from tblPCReceipts where CostItemID = '$ID' and ConfirmFlag = '1'";
			$DBT1_max_id = mysqli_query($insightDBConn, $maxid_sql);
			$DBTrow_max_id = mysqli_fetch_row($DBT1_max_id);
			$ReceiveQty =  $DBTrow_max_id[0] ?? 0;
			$ReceiveQty = $ReceiveQty - $qty_received_pur_list;
			//echo $maxid_sql." ".$ReceiveQty."<br>";
		}

		if ((($ReqDetailID ?? "") == '' || ($ReqDetailID ?? "") == '0') && (($ItemStatus ?? "") == 'ordered' || ($ItemStatus ?? "") == 'Ordered') && $qty_received_pur_list > 0 && $ReceiveQty  == $qty_received_pur_list) {
			$logic_4044 = 3;
			$redirect_url = "Location: Receiving_edit.php?id=" . $ID . "";
			header($redirect_url);
		}

		//echo $logic_4044." ".$ItemStatus." ".$qty_received_pur_list." ".$PrevID." ".$ReceiveQty;
		// #18586 - skip checking Epicor if SignedCo is Gateway
		//echo "4...".$SignedCo;

		//EMAIL
		//EMAIL
		$SQL = "select Email from tblStaffInfo where LoginName = (Select a.ActionUser From tblPCActFlow a, tblPCReqDetail r, tblPCCostItem c Where a.LevelInd = 'PRReq' And a.StatusName = 'Awaiting Processing' And a.ReferenceID = r.ReqID
				And r.ID = c.ReqDetailID and c.ID = '$ID')";
		$rs = mysqli_query($insightDBConn, $SQL);
		$row = mysqli_fetch_object($rs);
		$recipient[] = $row->Email;
		$ToTitle[] = $row->Email . "";
//		$Cc[] = "";

		$_SESSION["recipient"] = $recipient;

		//verifier email
		$SQL_verify = "select Email from tblStaffInfo where LoginName IN (select verifier  FROM tblVendor where EpicorCode  = (select VendorCode  from tblPCCostItem where tblPCCostItem.ID = '$ID')  )";
		$DBT1_verifier = mysqli_query($insightDBConn, $SQL_verify);
		$DBTrow_verifier = mysqli_fetch_row($DBT1_verifier);
		$verifier_email = $DBTrow_verifier[0] ?? "";
		$verifier_email_array[] = $verifier_email;

		if ($verifier_email == '') {
//			$Cc[] = $recipient;
			$Cc = $recipient;
		} else {
//			$Cc[] = $verifier_email;
			$Cc = $verifier_email_array;
		}

		$_SESSION["Cc"] = $Cc;


		$SQL = "select ID, ReqDetailID, SignedCo, VendorCode, Description, Currency, UnitCost, Quantity, TotalReceiveQty, RequestUser, PONum      from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow = mysqli_fetch_row($DBT1);
		$Cost_ID = $DBTrow[0] ?? "";
		$ReqDetailID  = $DBTrow[1] ?? "";
		$SignedCo = $DBTrow[2] ?? "";
		$VendorCode = $DBTrow[3] ?? "";
		$Description = $DBTrow[4] ?? "";
		$Currency = $DBTrow[5] ?? "";
		$UnitCost = $DBTrow[6] ?? "";
		$Quantity = $DBTrow[7] ?? 0;
		$TotalReceiveQty = $DBTrow[8] ?? 0;
		$RequestUser = $DBTrow[9] ?? "";
		$PONum = $DBTrow[10] ?? "";

		if (strlen((string) $ID) == 1) {
			$Prev = "CI0000000";
		}
		if (strlen((string) $ID) == 2) {
			$Prev = "CI000000";
		}
		if (strlen((string) $ID) == 3) {
			$Prev = "CI00000";
		}
		if (strlen((string) $ID) == 4) {
			$Prev = "CI0000";
		}
		if (strlen((string) $ID) == 5) {
			$Prev = "CI000";
		}
		if (strlen((string) $ID) == 6) {
			$Prev = "CI00";
		}
		if (strlen((string) $ID) == 7) {
			$Prev = "CI0";
		}
		if (strlen((string) $ID) == 8) {
			$Prev = "CI";
		}

		$Subject = 'Received Cost Item ' . $Prev . $ID . "";

		$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
		$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
		$co_name = $DBTrow_max_bpmt[0] ?? "";

		//signed co 
		$SQL_co = "select CoName from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$SignedCo = $DBTrow_signedco[0] ?? "";

		//GET PR NO
		$SQL_co = "select ReqID, LineNum from tblPCReqDetail where ID = '$ReqDetailID' ";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$ReqID = $DBTrow_signedco[0] ?? "";
		$LineNum = $DBTrow_signedco[1] ?? 0;


		if (strlen((string) $ReqID) == 1) {
			$ReqDetailID = "PR0000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 2) {
			$ReqDetailID = "PR000000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 3) {
			$ReqDetailID = "PR00000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 4) {
			$ReqDetailID = "PR0000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 5) {
			$ReqDetailID = "PR000" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 6) {
			$ReqDetailID = "PR00" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 7) {
			$ReqDetailID = "PR0" . $ReqID . "-" . $LineNum;
		}
		if (strlen((string) $ReqID) == 8) {
			$ReqDetailID = "PR" . $ReqID . "-" . $LineNum;
		}

		//RequestUser
		$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
		$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
		$first_name = $DBTrow_signedco[0] ?? "";
		$second_name = $DBTrow_signedco[1] ?? "";
		$nick_name = $DBTrow_signedco[2] ?? "";


		$RequestUser = $second_name . " " . $first_name . " " . $nick_name;


		$logSql = "Select SUM(ReceiveQty) from tblPCReceipts where CostItemID ='$ID' and ConfirmFlag = 1 ";
		$DBT1 = mysqli_query($insightDBConn, $logSql);
		$DBTrow = mysqli_fetch_row($DBT1);
		$ReceiveQty_temp = $DBTrow[0] ?? 0;

		$qty_receipt = $ReceiveQty_temp;

		//$message = "Cost Item ".$Prev.$ID."\n\n"."Vendor : ". $co_name."\n\n"."Signed Company : ". $SignedCo."\n\n"."PR number : ".$ReqDetailID."\n\n"."Epicor PO number : ".$PONum."\n\n"."Description : ".$Description."\n\n"."Unit Price : ".$Currency." : ".number_format($UnitCost, 4)."\n\n"."Quantity Ordered : ".$Quantity."\n\n"."Quantity Received This Time : ".number_format($ReceiveQty_temp, 4)."\n\n"."Total Received Quantity To-date : ".number_format($TotalReceiveQty, 4)."\n\n"."Date Received : ".$now."\n\n"."Requester : ".$RequestUser."\n\n";
		$message = "Cost Item " . $Prev . $ID . "\n\n" . "Vendor : " . $co_name . "\n\n" . "Signed Company : " . $SignedCo . "\n\n" . "PR number : " . $ReqDetailID . "\n\n" . "PO number : " . $PONum . "\n\n" . "Description : " . $Description . "\n\n" . "Unit Price : " . $Currency . " : " . number_format($UnitCost, 4) . "\n\n" . "Quantity Ordered : " . $Quantity . "\n\n" . "Quantity Received This Time : " . number_format($ReceiveQty_temp, 4) . "\n\n" . "Total Received Quantity To-date : " . number_format($TotalReceiveQty, 4) . "\n\n" . "Date Received : " . $now . "\n\n" . "Requester : " . $RequestUser . "\n\n"; // #18586
		//if ($recipient <> '') {
		//if(!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
		// } 

		if ($recipient <> '') {
			if ($Cc == $recipient) {
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}

			if ($Cc == $verifier_email_array) {
				if (!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
			}
		} else {
			if ($Cc <> '') {
				$_SESSION["recipient"] = $Cc;
				$ToTitle = $Cc . "";

				if (!smtp_mailcc($Cc, $ToTitle, $Subject, $message, $headers, $FromTitle, "")) echo "<br>could not send email";
			}
		}




		// new logic
		//new logic
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
		$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
		$DBTrow_id = mysqli_fetch_row($DBT1_id);
		$previous_id = $DBTrow_id[0] ?? "";

		if ($previous_id <> '') {

			$SQL_co = "SELECT OrderType FROM tblPCReqDetail where id = (SELECT ReqdetailID FROM tblPCCostItem WHERE ID = '$ID')";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$OrderType = $DBTrow_order[0] ?? "";

			// $StartDate = $vendor_start_billing_date;
			$StartDate =  $actual_term_date_old_costitem;

			//task 4426
			$SQL_co = "select Description from tblGenericCode where CodeValue = '$OrderType' and CodeType = 'CIStatus' and CodeCat = 'PROldItem' and   ActiveFlag = '1'";
			$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_order = mysqli_fetch_row($DBT1_order);
			$Old_costitem_desc = $DBTrow_order[0] ?? "";

			if ($Old_costitem_desc == '') {
				$Old_costitem_desc = 'Active';
			}


			//$SQL_update = "update tblPCCostItem set ItemStatus ='$OrderType', TermDate = '$actual_term_date_old_costitem' where id =  '$previous_id'";

			$SQL_update = "update tblPCCostItem set ItemStatus ='$Old_costitem_desc', TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now' where id =  '$previous_id'";

			mysqli_query($insightDBConn, $SQL_update);
			//echo $SQL_update ;

			// NEW RECEIVING LOGIC 1
			//$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and  DateFrom <= '$StartDate' and DateTo >= '$StartDate' and ID = ( select max(ID) from tblPCReceipts where CostItemID = '$previous_id' and ConfirmFlag = '1')";
			// $DBT1_ID = mysqli_query($SQL_co);
			// $DBTrow_ID = mysqli_fetch_row( $DBT1_ID);
			// $exceed_billing_ID = $DBTrow_ID[0];

			//echo $SQL_co;


			$new_term_date = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			// $SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and  DateFrom <= '$StartDate' and DateTo >= '$StartDate' ";
			// $SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' and ConfirmFlag <> '1'";
			$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";


			$DBT1_VV = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_VV = mysqli_fetch_row($DBT1_VV);
			$exceed_billing_ID_within = $DBTrow_VV[0] ?? "";

			$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";

			$DBT1_GG = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow_GG = mysqli_fetch_row($DBT1_GG);
			$exceed_billing_ID_general = $DBTrow_GG[0] ?? "";

			// echo $SQL_co;

			if (strlen((string) $previous_id) == 1) {
				$Prev_P = "CI0000000";
			}
			if (strlen((string) $previous_id) == 2) {
				$Prev_P = "CI000000";
			}
			if (strlen((string) $previous_id) == 3) {
				$Prev_P = "CI00000";
			}
			if (strlen((string) $previous_id) == 4) {
				$Prev_P = "CI0000";
			}
			if (strlen((string) $previous_id) == 5) {
				$Prev_P = "CI000";
			}
			if (strlen((string) $previous_id) == 6) {
				$Prev_P = "CI00";
			}
			if (strlen((string) $previous_id) == 7) {
				$Prev_P = "CI0";
			}
			if (strlen((string) $previous_id) == 8) {
				$Prev_P = "CI";
			}

			$message = "Received Cost Item ID " . $Prev . $ID . "\n\n" . "Alert Email: Previous Cost Items ID : " . $Prev_P . $previous_id . " has exceeding new billing period! Please check!\n\n";

			// if ($recipient <> '' &&  ($exceed_billing_ID_within <> '' || $exceed_billing_ID_general <> '')) {
			//if(!smtp_mailcc($recipient, $ToTitle, $Subject, $message, $headers, $FromTitle, $Cc)) echo "<br>could not send email";
			//} else {
			// if ($Cc <> '' &&  ($exceed_billing_ID_within <> ''  || $exceed_billing_ID_general <> '')) {
			// $_SESSION["recipient"] = $Cc;
			//$ToTitle= $Cc."";

			//if(!smtp_mailcc($Cc, $ToTitle, $Subject, $message, $headers, $FromTitle)) echo "<br>could not send email";
			// }
			// }

			$unreceive_date = $actual_term_date_old_costitem;
			if ($previous_id <> '') {
				$sql_special_2 = "SELECT MAX(A.DateTo) FROM tblPCReceipts A, tblISMatchReceipt B WHERE A.ID = B.ReceiptID AND A.CostItemID = $previous_id AND B.MatchQty > 0";
				$DBT1_last_2 = mysqli_query($insightDBConn, $sql_special_2);
				$DBTrow_last_2 = mysqli_fetch_row($DBT1_last_2);
				$max_date_to = $DBTrow_last_2[0] ?? "";
				//	CSCM-202 Bug fixing for some receive qty=0 after renew/upgrade
				//	if (!is_null ($max_date_to) && $max_date_to > $actual_term_date_old_costitem)
				//		$unreceive_date = $max_date_to;
				if (!is_null($max_date_to)) {
					$mdate = strtotime($max_date_to);
					$tdate = strtotime($actual_term_date_old_costitem);
					if ($mdate > $tdate)
						$unreceive_date = $max_date_to;
				}
			}
			unreceive_update('R', $ID, $unreceive_date);

			// NEW RECEIVING LOGIC 2
			//if (  $exceed_billing_ID_general <> '') {

			//$sql_8045 = "delete  from tblISMatchReceipt where  ReceiptID in 
			//(select ID from tblPCReceipts where CostItemID = '$previous_id' and  ID > '$exceed_billing_ID_within')";
			// mysqli_query($sql_8045);


			// $SQL_co = "delete from tblPCReceipts where CostItemID = '$previous_id' and  ID > '$exceed_billing_ID_within' and ConfirmFlag <> '1'";
			//$SQL_co = "delete from tblPCReceipts where CostItemID = '$previous_id' and  ID > '$exceed_billing_ID_within' ";

			//mysqli_query($SQL_co);
			//echo $SQL_co." "."<br>";
			// }

			// NEW RECEIVING LOGIC 3

			//if (  $exceed_billing_ID_within <> '') {

			// $SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$previous_id'";
			//$DBT1_StartDate_prev = mysqli_query($SQL_co);
			//$DBTrow_StartDate_prev = mysqli_fetch_row( $DBT1_StartDate_prev);
			// $Previous_ID_StartDate = $DBTrow_StartDate_prev[0];

			//echo $SQL_co;
			//   $Previous_ID_StartDate_day = str_replace('"', '', date("j",strtotime($Previous_ID_StartDate)));
			//  $Previous_ID_StartDate_month = str_replace('"', '', date("m",strtotime($Previous_ID_StartDate)));
			//  $Previous_ID_StartDate_year = str_replace('"', '', date("Y",strtotime($Previous_ID_StartDate)));



			//  $StartDate_day = str_replace('"', '', date("j",strtotime($StartDate)));
			//  $StartDate_month = str_replace('"', '', date("m",strtotime($StartDate)));
			//  $StartDate_year = str_replace('"', '', date("Y",strtotime($StartDate)));  



			// $date1 = mktime(0,0,0,$Previous_ID_StartDate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			//  $date2 = mktime(0,0,0,$StartDate_month,$StartDate_day,$StartDate_year);	 

			//   $total_month =  floor(($date2 - $date1)/2628000);

			//$calculate_month = $Previous_ID_StartDate_month + $total_month;

			//if ($calculate_month > 12) {
			//$calculate_month = $calculate_month - 12;
			//$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			//}




			//$date1 = mktime(0,0,0,$calculate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			//$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day ,$StartDate_year);	 
			//$dateDiff = $date2 - $date1;
			//$fullDays = floor($dateDiff/(60*60*24)); 



			//if ($calculate_month == '2') 
			//{$factor = '28';} 

			//else if ($calculate_month == '4' ||  $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11')
			//{$factor = '30';} 
			//else 
			//{$factor = '31';} 

			//$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' "; 
			//$DBT1_last = mysqli_query($SQL_co);
			// $DBTrow_last = mysqli_fetch_row($DBT1_last);
			// $actual_receive_qty = $DBTrow_last[0];

			//$Last_term_qty =  ($total_month + (($fullDays) / $factor))  - $actual_receive_qty ;


			//echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;

			//$StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));

			//$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$actual_term_date_old_costitem' where ID = '$exceed_billing_ID_within'";
			// mysqli_query($SQL_co);


			//}

		}
	}

	// #18586 - redirect back to previous page if vendor is Gateway company
	if (handshakeEpicorOrSAP($SignedCo) == 'SAP') {
		$redirect_url = "Location: Receiving_edit.php?id=" . $ID . "";
		header($redirect_url);
	} // #18586

	$SQL = "insert into tblPCEventLog (levelInd, ReferenceID, LogDate, LogUser, DocType, Description)
	values ('CostItem', '$ID', '$now', '$PHP_AUTH_USER', 'MISC', 'Received by Front-end.')";
	mysqli_query($insightDBConn, $SQL);
} else {
	if ($CostTypeCode == 'SGA' && $CostCatCode == 'AGENT' && $CostSubcatCode == 'AGENT') {
		if ($ItemStatusCode != 'Ordered') {
			$needUpdate = false;
		}
		else {
		}
	}

//	$sql =  "update tblPCCostItem set ReadyDate = '$service_handover_date', StartDate = '$vendor_start_billing_date',
//			EndDate =  '$vendor_stop_billing_date', RecvStartDate = '$receiving_start_date', RecvEndDate = '$receiving_end_date', VendorDocNum = '$vendor_order_ref_no', 
//			VendorCircuitID = '$vendor_circuit_id', Make = '$Make', PartNum = '$Part_no', ModelNum = '$Model_no', SerialNum = '$Serial_no', PrevID_TermDate = '$actual_term_date_old_costitem', LastUpdUser = '$PHP_AUTH_USER', LastUpdDate  = '$now'   where ID = '$ID'";
	$sql_ci = "update tblPCCostItem set ReadyDate = ?, StartDate = ?, EndDate = ?, RecvStartDate = ?, RecvEndDate = ?, VendorDocNum = ?, VendorCircuitID = ?, Make = ?, PartNum = ?, ModelNum = ?, SerialNum = ?, PrevID_TermDate = ?, LastUpdUser = ?, LastUpdDate = ? where ID = ?";
	$withoutFirstReceiveQty = true;
	$withoutFirstReceiveDate = true;
	$withoutTotalReceiveQty = true;
}
//echo $sql;

if ($needUpdate)
{
//	mysqli_query($insightDBConn, $sql);
	$stmt_ci = mysqli_prepare($insightDBConn, $sql_ci);
	$paramTypes = "";
	$params = array();
	$paramTypes .= "s";
	$params[] = $service_handover_date;
	$paramTypes .= "s";
	$params[] = $vendor_start_billing_date;
	$paramTypes .= "s";
	$params[] = $vendor_stop_billing_date;
	$paramTypes .= "s";
	$params[] = $receiving_start_date;
	$paramTypes .= "s";
	$params[] = $receiving_end_date;
	$paramTypes .= "s";
	$params[] = $vendor_order_ref_no;
	$paramTypes .= "s";
	$params[] = $vendor_circuit_id;
	if (!$withoutFirstReceiveQty) {
		$paramTypes .= "d";
		$params[] = $qty_receipt;
	}
	if (!$withoutFirstReceiveDate) {
		$paramTypes .= "s";
		$params[] = $receipt_date;
	}
	if (!$withoutTotalReceiveQty) {
		$paramTypes .= "d";
		if ($useTotalRecqty)
			$params[] = $total_recqty;
		else
			$params[] = $qty_receipt;
	}
	if ($withPCCWGServiceID) {
		$paramTypes .= "s";
		$params[] = $PCCWGServiceID;
	}
	$paramTypes .= "s";
	$params[] = $Make;
	$paramTypes .= "s";
	$params[] = $Part_no;
	$paramTypes .= "s";
	$params[] = $Model_no;
	$paramTypes .= "s";
	$params[] = $Serial_no;
	if (!$withoutPrevID_TermDate) {
		$paramTypes .= "s";
		$params[] = $actual_term_date_old_costitem;
	}
	$paramTypes .= "s";
	$params[] = $PHP_AUTH_USER;
	$paramTypes .= "s";
	$params[] = $now;
	$paramTypes .= "i";
	$params[] = $ID;
	mysqli_stmt_bind_param ($stmt_ci, $paramTypes, ...$params);
	mysqli_stmt_execute($stmt_ci);
}

//die;
$redirect_url = "Location: Receiving_edit.php?id=" . $ID . "";

header($redirect_url);
