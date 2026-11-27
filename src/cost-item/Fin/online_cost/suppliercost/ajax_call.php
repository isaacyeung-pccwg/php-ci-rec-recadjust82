<?php 
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once(getenv("INSIGHT_CONFIG"));
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/common_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");

$a = $_REQUEST["a"] ?? "";

$action = $_REQUEST['a'];
if(is_callable($a)) {
	call_user_func($a);
}

function ajaxExportFile() {
	global $logger;
	global $insightDBConn;
	global $PHP_AUTH_USER;
	$start = microtime(true);
	$logger->debug("prepare export file start = $start");
	$ids = $_REQUEST["ids"];
	$file_hash = "";
	$new_file_name = "/upload/CostItemExport_" . $PHP_AUTH_USER . ".xls";
	$filename = "";
	$filename = $new_file_name;
	$file_hash = hash_file_name('encode', $new_file_name);
	$fp = fopen($new_file_name, "w");
	$line .= "\n";
	fputs($fp, $line);
	$header = "Cost Item ID\tVendor Name\tItem Status\tPONum\tVendor Circuit ID\tVendor Order Ref\tDescription\tCost Type\tBilling Type\tUOM\tBilling Start Date\tBilling End Date\tActual Term Date\tNext BR/CT/PR ID\tNext BR/CT/PR Status\tNext BR/CT/PR LastUpdate\tTarget Term Date\tCurrency\tNRC Local Currency Amount\tMRC Local Currency Amount\tNRC USD Amount\tMRC USD Amount\tQuantity\tUnitCost\tSRNum\tProjectNum\tWONum\tBRNum\tItem Category\tGLCode\tSignedCo\tSignedCo\tPR Requester\tPR Num\tSales Region\tPR Creator" . "\n\n\n";
	fputs($fp, $header);
	$total_amount = 0;
	$query = " select c.ID, c.VendorCode, c.ItemStatus, c.PONum, c.VendorCircuitID, c.VendorDocNum, c.Description, c.CostType, c.BillingPeriod, c.StartDate, c.EndDate, c.TermDate, c.Currency, c.UnitCost * c.Quantity AS NMCLocalCurrency, c.UnitCost AS MRCLocalCurrency, c.UnitCost * c.Quantity * IFNULL(e.Rate,1) as NMCUSD, c.UnitCost as MRCUSD, c.Quantity, c.UnitCost, c.SRNum, c.ProjectNum, c.WONum, c.CostCat, c.GLCode, c.SignedCo, c.RequestUser, h.CreateUser , r.ReqID, c.UOM, h.BudgetID "
			. " from tblPCCostItem c left join tblPCReqDetail r on c.ReqDetailID = r.ID left outer join tblExchange e ON c.Currency = e.CurrencyFrom AND e.CurrencyTo = 'USD' left join tblPCReqHeader h on r.ReqID = h.ID left join tblPCActFlow a on r.ReqID = a.ReferenceID "
			. " and a.LevelInd = 'PRReq' AND Sequence = 1 where c.ID in (";
	$parts = explode(",", (string)$ids);
	$parts = array_unique($parts);
	$partsSize = sizeof($parts);
	$export_record_cnt = sizeof($parts);
	$sql_des = implode(",", $parts);
	$query = $query . substr($sql_des, 0) . ")";
	$exportList = [];
	$exportData = getQueryResult($query);
	foreach ($exportData as $k=>$row) {
		$exportList[$k]['ID'] = $row['ID'];
		$exportList[$k]['VendorCode'] = $row['VendorCode'];
		$exportList[$k]['ItemStatus'] = $row['ItemStatus'];
		$exportList[$k]['PONum'] = $row['PONum'];
		$exportList[$k]['VendorCircuitID'] = $row['VendorCircuitID'];
		$exportList[$k]['VendorDocNum'] = $row['VendorDocNum'];
		$exportList[$k]['Description'] = $row['Description'];
		$exportList[$k]['CostType'] = $row['CostType'];
		$exportList[$k]['BillingPeriod'] = $row['BillingPeriod'];
		$exportList[$k]['StartDate'] = $row['StartDate'];
		$exportList[$k]['EndDate'] = $row['EndDate'];
		$exportList[$k]['TermDate'] = $row['TermDate'];
		$exportList[$k]['Currency'] = $row['Currency'];
		$exportList[$k]['NMCLocalCurrency'] = $row['NMCLocalCurrency'];
		$exportList[$k]['MRCLocalCurrency'] = $row['MRCLocalCurrency'];
		$exportList[$k]['NMCUSD'] = $row['NMCUSD'];
		$exportList[$k]['MRCUSD'] = $row['MRCUSD'];
		$exportList[$k]['Quantity'] = $row['Quantity'];
		$exportList[$k]['UnitCost'] = $row['UnitCost'];
		$exportList[$k]['SRNum'] = $row['SRNum'];
		$exportList[$k]['ProjectNum'] = $row['ProjectNum'];
		$exportList[$k]['WONum'] = $row['WONum'];
		$exportList[$k]['CostCat'] = $row['CostCat'];
		$exportList[$k]['GLCode'] = $row['GLCode'];
		$exportList[$k]['SignedCo'] = $row['SignedCo'];
		$exportList[$k]['RequestUser'] = $row['RequestUser'];
		$exportList[$k]['CreateUser'] = $row['CreateUser'];
		$exportList[$k]['ReqID'] = $row['ReqID'];
		$exportList[$k]['UOM'] = $row['UOM'];
		$exportList[$k]['BudgetID'] = $row['BudgetID'];
	}

	$logger->debug("export_record_cnt=$export_record_cnt");

	$q_uom = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'UOM'");
	$uomMap = array();
	while ($r = mysqli_fetch_assoc($q_uom))
		$uomMap[$r["CodeValue"]] = $r["Description"];
	$w = 1;
	foreach ($exportList as $k=>$row){
		$line = "";
		$comma = "";
		$ID = $row['ID'];
		$ReqDetailID = $row['ReqID'];
		$UOM = '';
		$Nxt_ID = array();
		$Nxt_Status = array();
		$Nxt_LastUpdate = array();
		$TargetTermDate = "";
		$SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '".$row['Currency']."' and CurrencyTo = 'USD'";
		$DBT1 = mysqli_query($insightDBConn, $SQL);
		$DBTrow_rate = mysqli_fetch_row($DBT1);
		$Rate = $DBTrow_rate[0] ?? '';
		foreach ($row as $name=>$value) {
			// UOM
			if ($w == 1) {
				$SQL_co = "select UOM, ItemCode  FROM tblPCCostItem where ID  = '$value' ";
				$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
				$UOM = $DBTrow_max_bpmt[0] ?? '';
				$ItemCode = $DBTrow_max_bpmt[1] ?? '';
			}
			// Vendor Name
			if ($w == 2) {
				$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$value' ";
				$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
				$value = $DBTrow_max_bpmt[0] ?? '';
			}
			// Cost Type
			if ($w == 8) {
				$SQL_co = " select description from tblGenericCode where CodeValue = '$value' and CodeType = 'CostType'";
				$DBT1 = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow = mysqli_fetch_row($DBT1);
				$description = $DBTrow[0] ?? '';
				$value = $description;
				$item_costtype = $value;
			}
			// UOM before Billing Start Date
			if ($w == 10) {
				$line .= $comma . '"' . str_replace('"', '""', array_key_exists($UOM, $uomMap) ? $uomMap[$UOM] : "") . '"';
			}
			// Billing Start Date
			if ($w == 10) {
				if ($value == '0000-00-00') {
					$value = '';
				}
			}
			// Billing End Date
			if ($w == 11) {
				if ($value == '0000-00-00') {
					$value = '';
				}
			}
			// Actual Term date
			if ($w == 12) {
				if ($value == '0000-00-00') {
					$value = '';
				}
			}
			// Next BR/CT/PR
			if ($w == 13) {
				$sql_first = "select ID, TargetTermDate  from tblPCTermReq where PrevCostItemID = '$ID' ";
				$DBT1_first = mysqli_query($insightDBConn, $sql_first);
				unset($CTStatus);
				unset($CTLastUpdDate);
				for ($a = 1; $a <= mysqli_num_rows($DBT1_first); $a++) {
					$DBTrow_first = mysqli_fetch_row($DBT1_first);
					$CT_ID = $DBTrow_first[0] ?? '';
					//JM Get Status
					$ctQuery = "SELECT LastUpdDate,(SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND CodeValue =tblPCTermReq.CurrentStep) as 'CTStatus' FROM tblPCTermReq WHERE ID=$CT_ID";
					$ctQuery = mysqli_query($insightDBConn, $ctQuery);
					$ctRow = mysqli_fetch_array($ctQuery);
					$CTStatus[] = $ctRow['CTStatus'];
					$Nxt_Status[] = "CT status : " . $ctRow['CTStatus'];
					$CTLastUpdDate[] = $ctRow['LastUpdDate'];
					$Nxt_LastUpdate[] = "CT: " . $ctRow['LastUpdDate'];
					//===============
					$TargetTermDate = $DBTrow_first[1] ?? '';
					if ($TargetTermDate == '0000-00-00') {
						$TargetTermDate = '';
					}
					if ($TargetTermDate != '') {
						$TargetTermDate = date('d-M-Y', strtotime($TargetTermDate));
					}
					if ($CT_ID != '' && $CT_ID > 0) {
						//forming CT00...xx 8 digits and append 0s. example: CT00000001
						$new_ID = "CT" . str_repeat("0", 8 - strlen((string)$CT_ID)) . $CT_ID;
						$Nxt_ID[] = $new_ID;
						//echo "CT: " . $new_ID . "<br>";
					}
				} // Done Find the Next CT
				// Find the next PR
				$sql_second = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
				$DBT1_second = mysqli_query($insightDBConn, $sql_second);
				$DBTrow_second = mysqli_fetch_row($DBT1_second);
				$CT_count = $DBTrow_second[0] ?? '';
				// 22 PR
				if ($CT_count == '0') {
					$sql_third = "select distinct ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
					//  echo "<br/>".$sql_third."<br/>";
					$DBT1_third = mysqli_query($insightDBConn, $sql_third);
					// 11
					$PR_ID = '';
					unset($PRStatus);
					unset($PRLastUpdDate);
					for ($b = 1; $b <= mysqli_num_rows($DBT1_third); $b++) {
						$DBTrow_third = mysqli_fetch_row($DBT1_third);
						$PR_ID = $DBTrow_third[0] ?? '';
						$TargetTermDate = $DBTrow_third[1] ?? '';
						// echo "<br/>".$PR_ID." ".$TargetTermDate."<br/>";
						//JM Get Status
						$prQuery = "SELECT LastUpdDate,(SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'PR' AND CodeValue = tblPCReqHeader.CurrentStep) as 'PRStatus' FROM tblPCReqHeader WHERE ID=$PR_ID";
						$prQuery = mysqli_query($insightDBConn, $prQuery);
						$prRow = mysqli_fetch_array($prQuery);
						//PR Status
						$PRStatus[] = $prRow['PRStatus'] ?? '';
						//echo "PR Status : " . $prRow['PRStatus'] . "<br>";
						$Nxt_Status[] = "PR status : " . ($prRow['PRStatus'] ?? '');
						//PR LastUpdate
						$PRLastUpdDate[] = $prRow['LastUpdDate'] ?? '';
						$Nxt_LastUpdate[] = "PR : " . ($prRow['LastUpdDate'] ?? '');
						//echo "PR LastUpdDate : " . $prRow['LastUpdDate'] . "<br>";
						//===============
						if ($TargetTermDate == '0000-00-00') {
							$TargetTermDate = '';
						}
						if ($TargetTermDate != '') {
							$TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
						}
						if ($PR_ID != '' && $PR_ID > 0) {
							//PRID result
							$new_ID = "PR" . str_repeat("0", 8 - strlen((string)$PR_ID)) . $PR_ID;
						}
						$Nxt_ID[] = $new_ID;
						//echo $new_ID . "<br>";
						$CT_ID = $PR_ID;
					} // 11
				} // 22
				//Find the next BR
				$budget_id = '';
				$new_budget_ID = '';
				$sql_first = "select BRID from tblBRBudgetLine where PrevCostItemID = '$ID' ";
				$DBT1_first = mysqli_query($insightDBConn, $sql_first);
				$DBTrow_first = mysqli_fetch_row($DBT1_first);
				$budget_id = $DBTrow_first[0] ?? '';
				if ($budget_id != '' && $budget_id > 0) {
					//BRID result
					$new_budget_ID = "BR" . str_repeat("0", 8 - strlen((string)$budget_id)) . $budget_id;
					$Nxt_ID[] = $new_budget_ID;
					$brQuery = "Select ID,BRStatus,LastUpdDate FROM tblBRBudget where ID=$budget_id";
					$brQuery = mysqli_query($insightDBConn, $brQuery);
					if ($brQuery) {
						$brRow = mysqli_fetch_array($brQuery);
						if ($brRow['BRStatus']) {
							$Nxt_Status[] = "BR status : " . $brRow['BRStatus'];
							$Nxt_LastUpdate[] = "BR : " . $brRow['LastUpdDate'];
						}
					}
				}
				$add_Nxt_str = "";
				foreach ($Nxt_ID as $val) {
					if ($add_Nxt_str) {
						$add_Nxt_str .= "\r\n";
					}
					$add_Nxt_str .= $val;
				}
				$line .= $comma . '"' . str_replace('"', '""', $add_Nxt_str) . '"';
				$add_Nxt_str = "";
				foreach ($Nxt_Status as $val) {
					if ($add_Nxt_str) {
						$add_Nxt_str .= "\r\n";
					}
					$add_Nxt_str .= $val;
				}
				$line .= $comma . '"' . str_replace('"', '""', $add_Nxt_str) . '"';
				$add_Nxt_str = "";
				foreach ($Nxt_LastUpdate as $val) {
					if ($add_Nxt_str) {
						$add_Nxt_str .= "\r\n";
					}
					$add_Nxt_str .= $val;
				}
				$line .= $comma . '"' . str_replace('"', '""', $add_Nxt_str) . '"';
			}//end if w=12
			// Before Currency -> $TargetTerm
			if ($w == 13) {
				//Add $TargetTermDate
				$new_ID = '';
				$TargetTermDateArr = array();
				$sql_four = "select ID, TargetTermDate from tblPCTermReq where PrevCostItemID = '$ID' ";
				$DBT1_four = mysqli_query($insightDBConn, $sql_four);
				// 44
				for ($c = 1; $c <= mysqli_num_rows($DBT1_four); $c++) {
					$DBTrow_four = mysqli_fetch_row($DBT1_four);
					$CT_ID = $DBTrow_four[0] ?? '';
					$TargetTermDate = $DBTrow_four[1] ?? '';
					if ($TargetTermDate == '0000-00-00') {
						$TargetTermDate = '';
					}
					if ($TargetTermDate != '') {
						$TargetTermDate = date('d-M-Y', strtotime($TargetTermDate));
					}
					//$link = "../CT/CostRequest.php";
					//$link = "/Fin/online_cost/CT/CostRequest.php";
					//$link = $insight_root . "/cost-term/CostRequest.php";
					//Add the TargetTermDate
					$TargetTermDateArr[] = $TargetTermDate;
				} // 44
				$sql_fifth = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
				$DBT1_fifth = mysqli_query($insightDBConn, $sql_fifth);
				$DBTrow_fifth = mysqli_fetch_row($DBT1_fifth);
				$CT_count = $DBTrow_fifth[0] ?? '';
				// 55
				if ($CT_count == '0') {
					$sql_six = "select distinct ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
					// echo $sql_six."<br>";
					$DBT1_six = mysqli_query($insightDBConn, $sql_six);
					// 33
					for ($d = 1; $d <= mysqli_num_rows($DBT1_six); $d++) {
						$DBTrow_six = mysqli_fetch_row($DBT1_six);
						$PR_ID = $DBTrow_six[0] ?? '';
						$TargetTermDate = $DBTrow_six[1] ?? '';
						if ($TargetTermDate == '0000-00-00') {
							$TargetTermDate = '';
						}
						if ($TargetTermDate != '') {
							$TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
						}
						//Add the TargetTermDate to array
						$TargetTermDateArr[] = $TargetTermDate;
					} // 33
				} // 55
				//Add the TargetTermDate to excel
				$add_TargetTermDate_str = "";
				foreach ($TargetTermDateArr as $value) {
					$add_TargetTermDate_str .= $value . "\r\n";
				}
				$line .= $comma . '"' . str_replace('"', '""', $add_TargetTermDate_str) . '"';
			}
			// Currency
			if ($w == 13) {
				// $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$value' and CurrencyTo = 'USD'";
				// $DBT1 = mysqli_query($insightDBConn, $SQL);
				// $DBTrow_rate = mysqli_fetch_row($DBT1);
				// $Rate = $DBTrow_rate[0] ?? '';
				// $value = $Rate;
				$value = $row['Currency'];
			}
			// Before CostCaregory -> BR Number
			if ($w == 23) {
				$current_BR_ID = $row['BudgetID'];
				if ($current_BR_ID > 0) {
					$current_BR_ID = "BR" . str_repeat("0", 8 - strlen($current_BR_ID)) . $current_BR_ID;
				}
				$line .= $comma . '"' . str_replace('"', '""', $current_BR_ID) . '"';
			}
			// CostCategory Description
			if ($w == 23) {
				$SQL_co = "select description from tblGenericCode where CodeValue = '$value' and CodeType = 'CostCat'";
				$DBT1 = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow = mysqli_fetch_row($DBT1);
				$description = $DBTrow[0] ?? '';
				$value = $description;
			}
			// Billing Period
			if ($w == 9) {
				$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$value'";
				$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_bill = mysqli_fetch_row($DBT1_bill);
				$value = $DBTrow_bill[0] ?? '';
			}
			// $NRC_amount_local_curr (13)
			if ($w == 14) {
				// echo $item_costtype." ".$UOM." ".number_format($value , 2);
				if ($ItemCode == 'MRC') {
					$value = '';
				} else {
					$value = number_format($value, 2);
				}
				// echo $value;
			}
			// $MRC_amount_local_curr (14)
			if ($w == 15) {
				if ($ItemCode == 'MRC') {
					$value = number_format($value, 2);
				} else {
					$value = '';
				}
				// echo $value;
			}
			// $NRC_amount (15)
			if ($w == 16) {
				if ($ItemCode == 'MRC') {
					$value = '';
				} else {
					$value = number_format($Rate * $value, 2);
				}
			}
			// $MRC_amount (16)
			if ($w == 17) {
				if ($ItemCode == 'MRC') {
					$value = number_format($Rate * $value, 2);
				} else {
					$value = '';
				}
			}
			// signed co
			if ($w == 25) {
				// $SQL_co = "select CoName from tblRegisteredCo where Active=1 and ID = '$value' ";
				// $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
				// $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
				// $value = $DBTrow_signedco[0] ?? '';
				$SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$value' ";
				$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
				$CoName = $DBTrow_signedco[0] ?? '';
				$Branch = $DBTrow_signedco[1] ?? '';
				if ($Branch != '' && $value == '15') {
					$Branch = "- " . $Branch;
				}
				if ($Branch != '' && $value == '19') {
					$Branch = " - " . $Branch;
				}
				$value = $CoName . $Branch;
			}
			// Before PR Requester
			if ($w == 26) {
				$SRNum = $row['SRNum'];
				$sql = "SELECT Prov_Region, CentreName  from tblProvisioningCtr WHERE ID= (select distinct ImplAt from tblSale,tblPCCostItem  where tblSale.ID = tblPCCostItem.SRNum and tblPCCostItem.SRNum = '$SRNum')";
				$DBT1_last = mysqli_query($insightDBConn, $sql);
				$DBTrow_last = mysqli_fetch_row($DBT1_last);
				//$Prov_Region = $DBTrow_last[0] ?? ''; //Felix Comment sr prov
				$CentreName = $DBTrow_last[1] ?? '';
				$line .= $comma . '"' . str_replace('"', '""', $CentreName) . '"';
			}
			// PR Requester
			if ($w == 26) {
				$SQL_prr = "select StaffNameFirst, StaffNameLast, StaffNickname from tblStaffInfo where loginname = '$value'";
				$q = mysqli_query($insightDBConn, $SQL_prr);
				$r = mysqli_fetch_assoc($q);
				$value = $r ? trim($r["StaffNameFirst"] . " " . $r["StaffNameLast"] . (!empty($r["StaffNickname"]) ? ", " . $r["StaffNickname"] : "")) : '';
			}
			// Before PR Creator PR Number
			if ($w == 27) {
				$PR_ReqID = $row['ReqID'];
				if ($PR_ReqID != '') {
					$PR_ReqID = "PR" . str_repeat("0", 8 - strlen($PR_ReqID)) . $PR_ReqID;
				}
				$line .= $comma . '"' . str_replace('"', '""', $PR_ReqID) . '"';
			}
			// Before PR Creator Sales Region
			if ($w == 27) {
				$SR_Num = $row['SRNum'];
				$SQL_sr = "select SignedRegion from tblSale where ID = '$SR_Num'";
				$q = mysqli_query($insightDBConn, $SQL_sr);
				$r = mysqli_fetch_assoc($q);
				$sales_region = $r['SignedRegion'] ?? '';
				$line .= $comma . '"' . str_replace('"', '""', $sales_region) . '"';
			}
			// PR Creator
			if ($w == 27) {
				$SQL_prr = "select StaffNameFirst, StaffNameLast, StaffNickname from tblStaffInfo where loginname = '$value'";
				$q = mysqli_query($insightDBConn, $SQL_prr);
				$r = mysqli_fetch_assoc($q);
				$value = $r ? trim($r["StaffNameFirst"] . " " . $r["StaffNameLast"] . (!empty($r["StaffNickname"]) ? ", " . $r["StaffNickname"] : "")) : '';
			}
			if ($w > 27) { //force last column become empty
				$value = "";
			}
			$line .= $comma . '"' . str_replace('"', '""', $value) . '"';
			$comma = "\t";
			if ($w == 30) {
				$w = 0;
			}
			$w = $w + 1;
		}
		$line .= "\n";
		fputs($fp, $line);
	}
	fputs($fp, "\n\nTotal Cost Items Export : " . count($exportList));
	fclose($fp);
	$logger->debug("prepare export file finish");
	$time_elapsed_secs = microtime(true) - $start;
	$logger->debug("time_elapsed_secs = $time_elapsed_secs");
//	echo '{"file_hash":"'. $file_hash .'","start":"'.$start.'","time_elapsed_secs","'.$time_elapsed_secs.'"}';
	echo '{"file_hash":"'. $file_hash .'"}';
}

function ajaxBugetInfo() {
	global $logger;
	global $insightDBConn;
	$start = microtime(true);
	$logger->debug("prepare to get budget info start = $start");
	$ciid = $_REQUEST["ciid"] ?? null;
	$logger->debug("ciid: $ciid");
	if (!$ciid) {
		echo json_encode(["status" => "error", "message" => "Missing ciid parameter"]);
		exit;
	}
	$sql = "SELECT C.BudgetItemID, S1.LoginName ProjectManager, S2.LoginName ProjectInitiator, S3.LoginName ProjectSponsor, B.SalesProjectID, B.ProjectNum, B.Description, B.ContinueFlag, B.BackToBackFlag FROM tblPCCostItem C LEFT OUTER JOIN tblBRBudgetLine BL ON C.BudgetItemID = BL.ID LEFT OUTER JOIN tblBRBudget B ON BL.BRID = B.ID LEFT OUTER JOIN tblStaffInfo S1 ON B.ProjectManager = S1.LoginName AND S1.DateQuit IS NULL LEFT OUTER JOIN tblStaffInfo S2 ON B.ProjectInitiator = S2.LoginName AND S2.DateQuit IS NULL LEFT OUTER JOIN tblStaffInfo S3 ON B.ProjectSponsor = S3.LoginName AND S3.DateQuit IS NULL WHERE C.ID = ?";
	$logger->debug("prepare");
	$stmt = mysqli_prepare($insightDBConn, $sql);
	$logger->debug("bind");
	mysqli_stmt_bind_param ($stmt, "i", $ciid);
	$logger->debug("execute");
	mysqli_stmt_execute($stmt);
	$logger->debug("result");
	$result = mysqli_stmt_get_result($stmt);
	$logger->debug("fetch");
	if ($DBTrow = mysqli_fetch_assoc($result))
		echo json_encode(["status" => "success", "data" => $DBTrow]);
	else
		echo json_encode(["status" => "error", "message" => "No record found"]);
}

function ajaxExistingBR() {
	global $logger;
	global $insightDBConn;
	$start = microtime(true);
	$logger->debug("prepare to get existing BR start = $start");
	$brid = $_REQUEST["brid"] ?? null;
	$logger->debug("brid: $brid");
	if (!$brid) {
		echo json_encode(["status" => "error", "message" => "Missing brid parameter"]);
		exit;
	}
	$sql = "SELECT CreateUser, ProjectManager, ProjectInitiator, ProjectSponsor, SalesProjectID, ProjectNum, Description, ContinueFlag, BackToBackFlag FROM tblBRBudget WHERE ID = ?";
	$logger->debug("prepare");
	$stmt = mysqli_prepare($insightDBConn, $sql);
	$logger->debug("bind");
	mysqli_stmt_bind_param ($stmt, "i", $brid);
	$logger->debug("execute");
	mysqli_stmt_execute($stmt);
	$logger->debug("result");
	$result = mysqli_stmt_get_result($stmt);
	$logger->debug("fetch");
	if ($DBTrow = mysqli_fetch_assoc($result))
		echo json_encode(["status" => "success", "data" => $DBTrow]);
	else
		echo json_encode(["status" => "error", "message" => "No record found"]);
}

function getQueryResult($sql, $assoc='Y') {
	global $insightDBLink;
	$resultArr = [];
	$result = mysqli_query($insightDBLink,$sql);

	if($result) {
		if($assoc=='Y') {
			while ($row = mysqli_fetch_assoc($result))
				$resultArr[]=$row;
		}
		elseif($assoc=='N') {
			while ($row = mysqli_fetch_row($result))
				$resultArr[]=$row;
		}
	}
	return $resultArr;
}
