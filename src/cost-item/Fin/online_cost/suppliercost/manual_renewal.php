<?php
//File holder for task 11767 by Joan Ng 19/02/2014
//File holder for task 11767 by Alvin Leung 13/08/2014
$now = date("Y-m-d H:i:s");

session_start();
unset ($_SESSION['CostItem_total_amount']);
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/common_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

global $insightDBConn;
global $PHP_AUTH_USER;
//include("../../../SCRIPT/CostItem_autorenewal/functions_autorenewal.php");
//include("unreceive.php");

//include("functions_autorenewal_new.php"); Joan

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

// Joan
$selected_renew_CI_arr = array();
$selected_renew_projectNum_arr = array();
$selected_renew_costType_arr = array();
// End Joan

// Felix
$CostItem_total_amount = $_SESSION['CostItem_total_amount'] ?? 0;
// End Felix

//$reason = $_POST[reason]; 
$project_manager = $_POST['project_manager'] ?? '';
$br_requestor = $_POST['br_requestor'] ?? '';
$project_initiator = $_POST['project_initiator'] ?? '';
$project_sponsor = $_POST['project_sponsor'] ?? '';
$contract_period = $_POST['contract_period'] ?? '';
$costitem_uom = $_POST['costitem_uom'] ?? '';

$costitem_uom_value = substr($costitem_uom, strpos($costitem_uom, '|') + 1);
$costitem_uom = substr($costitem_uom, 0, strpos($costitem_uom, '|'));

$continueflag = $_POST['continueflag'] ?? '';
$StartDate = $_POST['result'] ?? '';

$price_change_1 = $_POST['price_change_1'] ?? '';
$price_change_2 = $_POST['price_change_2'] ?? '';
$project_no = $_POST['project_no'] ?? '';
$renew_ci_id = $_POST['renew_ci_id'] ?? [];
//$sql_query_new = $_POST['sql_query'] ?? '';
//$sql_query_new = str_replace("\'","'", $sql_query_new);

//Initialize variable
$new_insert_budgetheader_id = '';
$new_br = array_key_exists('new_br', $_POST) ? $_POST['new_br'] : "";
$exist_br = array_key_exists('exist_br', $_POST) ? $_POST['exist_br'] : "";
$reason = array_key_exists('reason', $_POST) ? $_POST['reason'] : "";

$sales_project_id = $_POST['sales_project_id'] ?? '';
$budget_description = $_POST['budget_description'] ?? '';
$logger->debug("budget_description = $budget_description");
$continue_flag = $_POST['continue_flag'] ?? '';
$back_to_back_order = $_POST['back_to_back_order'] ?? '';

$insert_Budget_header = '';

$counter = 0;

//Get save from Generic Code table
$SQL_pr = "SELECT Description FROM tblGenericCode WHERE CodeType = 'BRStatus' AND CodeCat = 'Status' and Sequence = 1 and ActiveFlag = 1";
$DBT1_pr = mysqli_query($insightDBConn, $SQL_pr);
$DBTrow_pr = mysqli_fetch_row($DBT1_pr);
$save_gdesc = $DBTrow_pr[0];

//Get submit from Generic Code table currentstep 2
$SQL_pr = "SELECT Description FROM tblGenericCode WHERE CodeType = 'BRStatus' AND CodeCat = 'Status' and Sequence = 2 and ActiveFlag = 1";
$DBT1_pr = mysqli_query($insightDBConn, $SQL_pr);
$DBTrow_pr = mysqli_fetch_row($DBT1_pr);
$submit_step_2 = $DBTrow_pr[0];

//Get submit from Generic Code table currentstep 3
$SQL_pr = "SELECT Description FROM tblGenericCode WHERE CodeType = 'BRStatus' AND CodeCat = 'Status' and Sequence = 3 and ActiveFlag = 1";
$DBT1_pr = mysqli_query($insightDBConn, $SQL_pr);
$DBTrow_pr = mysqli_fetch_row($DBT1_pr);
$submit_step_3 = $DBTrow_pr[0];

// get Start Date from front-end php 
$ReadyDate = getGatherDate('ReadyDate');
//$StartDate = getGatherDate('StartDate');
//echo "<br>".$price_change_2;
$price_change = 0;
$multiple_factor = '';

if ($price_change_1 != '') {
    $multiple_factor = 'y';
    $reason = $price_change_1;
}

if ($price_change_2 != '') {
    $multiple_factor = '';
    $reason = $price_change_2;
}

if (isset($new_price)) {
    if ($new_price != '') {
        $multiple_factor = 'n';
        $reason = $new_price;
    }
}

$logger->debug("renew_ci_id = " . print_r($renew_ci_id, true));
$renew_ci_id_str = mysqli_escape_string($insightDBConn, implode(",", $renew_ci_id));
$result_1 = mysqli_query($insightDBConn, "select ID, CostType from tblPCCostItem where ID in ($renew_ci_id_str)");
$hasNetworkCostType = false;
$hasDirectCostCostType = false;
if ($result_1) {
    foreach ($result_1 as $k => $row) {
        if (substr($row["CostType"], 0, 3) == 'NET' || $row["CostType"] == 'CC' || $row["CostType"] == 'MP') {
            $hasNetworkCostType = true;
        }
        if (substr($row["CostType"], 0, 3) == 'COS') {
            $hasDirectCostCostType = true;
        }
        $a = "project_no_renewal".$row["ID"];
        $project_no_renewal = $_POST[$a];
        $selected_renew_CI_arr[] = $row["ID"];
        $selected_renew_projectNum_arr[] = $project_no_renewal;
        $selected_renew_costType_arr[] = $row["CostType"];
    }
}

//logic
$now = date("Y-m-d H:i:s");
if (isset($new_br)) {
    if ($new_br == 'yes') {
        $sql_countBRR = "SELECT COUNT(*) FROM tblStaffGps WHERE LoginName = '$PHP_AUTH_USER' AND GroupID = 'BRR'";
        $DBT_countBRR = mysqli_query($insightDBConn, $sql_countBRR);
        $DBTrow_countBRR = mysqli_fetch_row($DBT_countBRR);
		$countBRR = $DBTrow_countBRR[0];
		if ($countBRR < 1) {
            echo "<br><br><center>Log-user do not have the right to create BR!</center> ";
            exit;
		}
        /*?><script>alert('<?php echo $CostType; ?>')</script><?php*/
        #JM check if costtype is network.
        //Update the description by new_insert_budgetheader_id later after the following sql
        if ($hasNetworkCostType) {
            $insert_Budget_header = "INSERT INTO tblBRBudget (CurrentStep, BRStatus,Justification,ImpactDesc, CreateUser, CreateDate, ProjectNum, Description, LastUpdUser, LastUpdDate, ProjectManager, ProjectInitiator, ProjectSponsor, SalesProjectID, ContinueFlag, BackToBackFlag)
         values ('1', '$save_gdesc','This will allow additional time to confirm with the required departments if the services are to continue to be used, terminated, or replaced.  It will also allow on-going payment of invoices without disruption.' ,'The relationship with the vendor could be negatively affected and there could be potential for service interruption due to credit holds.','$PHP_AUTH_USER', '$now', '$project_no', '', '$PHP_AUTH_USER', '$now', '$project_manager', '$project_initiator', '$project_sponsor', ".($sales_project_id === "" ? "NULL" : "'$sales_project_id'").", ".($continue_flag === "" ? "NULL" : "$continue_flag").", ".($back_to_back_order === "" ? "NULL" : "$back_to_back_order").") ";
        } else if ($hasDirectCostCostType) {
            $insert_Budget_header = "INSERT INTO tblBRBudget (CurrentStep, BRStatus,Justification,ImpactDesc, CreateUser, CreateDate, ProjectNum, Description, LastUpdUser, LastUpdDate, ProjectManager, ProjectInitiator, ProjectSponsor, SalesProjectID, ContinueFlag, BackToBackFlag)
        values ('1', '$save_gdesc', 'Cost of sales for provisioning' , 'Can''t provision customer orders', '$PHP_AUTH_USER', '$now', '$project_no', '', '$PHP_AUTH_USER', '$now', '$project_manager', '$project_initiator', '$project_sponsor', ".($sales_project_id === "" ? "NULL" : "'$sales_project_id'").", ".($continue_flag === "" ? "NULL" : "$continue_flag").", ".($back_to_back_order === "" ? "NULL" : "$back_to_back_order").") ";
        } else {
            $insert_Budget_header = "INSERT INTO tblBRBudget (CurrentStep, BRStatus, CreateUser, CreateDate, ProjectNum, Description, LastUpdUser, LastUpdDate, ProjectManager, ProjectInitiator, ProjectSponsor, SalesProjectID, ContinueFlag, BackToBackFlag)
        values ('1', '$save_gdesc', '$PHP_AUTH_USER', '$now', '$project_no', '', '$PHP_AUTH_USER', '$now', '$project_manager', '$project_initiator', '$project_sponsor', ".($sales_project_id === "" ? "NULL" : "'$sales_project_id'").", ".($continue_flag === "" ? "NULL" : "$continue_flag").", ".($back_to_back_order === "" ? "NULL" : "$back_to_back_order").") ";
        }
		$logger->debug("insert_Budget_header [".$insert_Budget_header."]");
        mysqli_query($insightDBConn, $insert_Budget_header);
        //echo "</br>insert tblBRBudget...".$insert_Budget_header."</br>";
        $new_insert_budgetheader_id = mysqli_insert_id($insightDBConn);
        $logger->debug("inserted BR $new_insert_budgetheader_id");
        //echo "</br>new BR ID...".$new_insert_budgetheader_id."</br>";

    } else {
        //BR Status
        if (isset($exist_br)) {
            $sql_SignedBDM = "select BRStatus, CreateUser, CurrentStep from tblBRBudget where ID = '$exist_br'";
        }
        $DBT1_SignedBDM = mysqli_query($insightDBConn, $sql_SignedBDM);
        $DBTrow_SignedBDM = mysqli_fetch_row($DBT1_SignedBDM);
        $BR_BRStatus = $DBTrow_SignedBDM[0];
        $BR_CreateUser = $DBTrow_SignedBDM[1];
        $BR_CurrentStep = $DBTrow_SignedBDM[2];

        if ($BR_CurrentStep != 1) {
            echo "<br><br><center>BR Number entered " . $exist_br . " status is not save! Please enter another BR No!</centre> ";
            exit;
        }

        if ($PHP_AUTH_USER != $BR_CreateUser) {
            echo "<br><br><center>BR Number entered " . $exist_br . " is not created by log-user! Please enter another BR No!</centre> ";
            exit;
        }
    }
}

//logic
//new logic
//77
if ($new_insert_budgetheader_id != '') {
//55
    /*Joan if ($pr_requester == '') {
      $pr_requester = $PHP_AUTH_USER;
    }*/

    /*Joan $sql_insert_actionflow = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName, Filter1 )
                VALUES ('BR', '$new_insert_budgetheader_id', '1', 'Requester', '$pr_requester', '$save_gdesc', 'BRR')";*/
    $sql_insert_actionflow = "INSERT INTO tblPCActFlow (LevelInd, ReferenceID, Sequence, Role, ActionUser, StatusName, Filter1 )
            VALUES ('BR', '$new_insert_budgetheader_id', '1', 'Requester', '$PHP_AUTH_USER', '$save_gdesc', 'BRR')";
    mysqli_query($insightDBConn, $sql_insert_actionflow);
//echo "</br>insert tblActFlow...".$sql_insert_actionflow;
    $eventSql = "INSERT INTO tblPCEventLog SET LevelInd='BR', ReferenceID='" . $new_insert_budgetheader_id . "', " .
        "LogDate='" . date('Y-m-d H:i:s') . "', LogUser='insight', DocType='STATUS', " .
        "Action='Auto-Gen', Description='Auto-Gen' ";
    mysqli_query($insightDBConn, $eventSql);
//echo "</br>insert tblPCEventLog...".$eventSql;
//Joan $update_budget_status_sql = "Update tblBRBudget set CurrentStep = 2, ProjectNum = '$project_no_renewal', BRStatus = '$submit_step_2', ProjectSponsor = '$exp_approver', RequestedOpEx = '$CostItem_total_amount', ProjectManager = '$project_manager', ProjectInitiator = '$pr_requester' where ID = '$new_insert_budgetheader_id'";
}

//new logic
//ww
// Joan $query = "SELECT CodeValue, Description  from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'GenBR' and ActiveFlag  = '1' ORDER BY CodeValue DESC ";
//vv
//  for ( $t = 1; $t <=mysqli_num_rows($result); $t++) { Joan
//  $DBTrow = mysqli_fetch_row($result); Joan
//  $CodeValue = $DBTrow[0]; Joan
//  $Action_type = $DBTrow[1]; Joan

// $sql_good = "select CostType,  COSTITEM_ID, Project_No from  CostItem_autorenewal_manual where CostType = '$CodeValue' and COSTITEM_ID != '' group by CostType,  COSTITEM_ID";
/*Joan $sql_good = "select CostType,  COSTITEM_ID, Project_No from  CostItem_autorenewal_manual where COSTITEM_ID != '' group by CostType,  COSTITEM_ID";

// echo $sql_good."<br>";
$result_good = mysqli_query($insightDBConn, $sql_good); Joan */
$requester_counter = '';
$message = '';
$message_title = '';
$id_sequence = "(''";
$project_no_sequence = "(''";
$selected_CI_no = count($selected_renew_CI_arr);
//zz READ CostItem_autorenewal
//Joan

for ($p = 0; $p < $selected_CI_no; $p++) { //Revised the $p <= $selected_CI_no to $p < $selected_CI_no. Felix 8-Feb-2021
    $CostType = $selected_renew_costType_arr[$p];
    $COSTITEM_ID = $selected_renew_CI_arr[$p];
    $Project_No = $selected_renew_projectNum_arr[$p];
    //Joan for ( $p = 1; $p <=mysqli_num_rows($result_good); $p++) {
    /*Joan $DBTrow_good = mysqli_fetch_row($result_good);
    $CostType = $DBTrow_good[0];
    $COSTITEM_ID = $DBTrow_good[1];
    $Project_No = $DBTrow_good[2]; Joan*/
    $id_sequence = $id_sequence . " ,'" . $COSTITEM_ID . "'";
    $project_no_sequence = $project_no_sequence . " ,'" . $Project_No . "'";
    /*$sql_query = "SELECT Description  from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'DayAdv' and ActiveFlag  = '1' and CodeValue ='$CostType'";
    $DBT1_spid = mysqli_query($insightDBConn, $sql_query);
    $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
    $Description = $DBTrow_spid[0];
    $sql_query = "SELECT Description  from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'GenBR' and ActiveFlag  = '1' AND CodeValue ='$CostType'";
    $DBT1_spid = mysqli_query($insightDBConn, $sql_query);
    $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
    $Action_Type = $DBTrow_spid[0];*/
}

$statement = $id_sequence . " )";
$statement_project_no = $project_no_sequence . " )";
autorenewal_new($statement, $project_manager, $reason, $statement_project_no, $ReadyDate, $StartDate, $contract_period, $costitem_uom, $multiple_factor, $new_br, $exist_br, $br_requestor, $project_initiator, $project_sponsor, $project_no, $PHP_AUTH_USER, $continueflag, $costitem_uom_value, $budget_description);
//echo "<br> 1 ".$CostType." 2 ".$Description." 3 ".$Action_Type." 4 ".$statement." 5 ".$project_manager." 6 ".$reason." 7 ".$statement_project_no." 8 ".$ReadyDate." 9 ".$StartDate." 10 ".$contract_period." 11 ".$costitem_uom." 12 ".$multiple_factor."   13 ".$new_br;
//ww/

function getGatherDate($dataName, $setDefault = '')
{
    $year = $_POST[$dataName . '_year'] ?? '';
    $month = $_POST[$dataName . '_month'] ?? '';
    $day = $_POST[$dataName . '_day'] ?? '';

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
    //return "'".$year."-".$month."-".$day."'";
    return $year . "-" . $month . "-" . $day;
}

function autorenewal_new($statement, $project_manager, $reason, $statement_project_no, $ReadyDate, $StartDate, $contract_period, $costitem_uom, $multiple_factor, $new_br, $exist_br, $br_requestor, $project_initiator, $project_sponsor, $project_no, $PHP_AUTH_USER, $continueflag, $costitem_uom_value, $budget_description)
{
    global $logger;
    //echo "</br>CodeValue->".$CodeValue."...statement->".$statement."...project_manager->".$project_manager."...reason->".$reason."...statement_project_no->".$statement_project_no."...ReadyDate->".$ReadyDate."...StartDate->".$StartDate."...contract_period->".$contract_period."...costitem_uom->".$costitem_uom."...multiple_factor->".$multiple_factor."...new_br->".$new_br."...exist_br->".$exist_br."...br_requestor->".$br_requestor."...project_initiator->".$project_initiator."...project_sponsor->".$project_sponsor."...project_no->".$project_no."...PHP_AUTR_USER->".$PHP_AUTH_USER;
    global $selected_renew_CI_arr;
    global $selected_renew_projectNum_arr;
    global $selected_renew_costType_arr;
    global $save_gdesc;
    global $submit_step_2;
    global $submit_step_3;
    global $new_insert_budgetheader_id;
    global $insightDBConn;

    $logger->debug("autorenewal_new start");

    $now = date("Y-m-d H:i:s");

    /*Joan$time_slot = time(0,0,0,date("m"),date("d")+$Description,date("Y"));
     $time_slot = date("Y/m/d", $time_slot);*/

    $CostItem_total_amount = 0;

    /*Joan$query_head ="SELECT tblPCReqDetail.ReqID, tblPCCostItem.ID, tblPCCostItem.CostType FROM tblPCCostItem, tblPCReqDetail
     where tblPCCostItem.ReqDetailID =  tblPCReqDetail.ID
    and tblPCCostItem.ItemStatus = 'Active'
    and tblPCCostItem.OccupyFlag = 0
    and tblPCCostItem.StartDate is not null
    and tblPCCostItem.EndDate is not null
    and tblPCCostItem.EndDate <= '$time_slot'
    and ReqDetailID is not null
    and tblPCCostItem.StartDate >= '1900-01-01' and tblPCCostItem.EndDate >= '1900-01-01'
    and ReqDetailID > 0
    and tblPCCostItem.ID in $statement
    group by tblPCReqDetail.ReqID, tblPCCostItem.ID, tblPCCostItem.CostType
    order by tblPCReqDetail.ReqID, tblPCCostItem.ID, tblPCCostItem.CostType";*/
    //Joan
    $query_head = "SELECT ID, CostType
	FROM tblPCCostItem
	where ItemStatus = 'Active'
	and OccupyFlag = 0
	and StartDate is not null
	and StartDate >= '1900-01-01'
	and EndDate is not null
	and EndDate >= '1900-01-01'
	and ID in $statement
	group by ID, CostType
	order by ID, CostType";
    $logger->debug("query_head = $query_head");
    $result = mysqli_query($insightDBConn, $query_head);
    $prop_counter = 1;
    $CostType_counter = '';
    //Joan $PR_counter = '';
    $line_counter = 0;

    //to find existing line num if choose existing br
    if ($new_br == 'no') {
        $sql_SignedBDM = "select max(LineNum) from tblBRBudgetLine where BRID  = '$exist_br'";
        $DBT1_SignedBDM = mysqli_query($insightDBConn, $sql_SignedBDM);
        $DBTrow_SignedBDM = mysqli_fetch_row($DBT1_SignedBDM);
        $max_line_num = $DBTrow_SignedBDM[0];
        $line_counter = $max_line_num;
        $new_insert_budgetheader_id = $exist_br;
    }
    $error_counter = 0;
    $return_counter = 1;
    $budget_header_counter = 0;
    $VendorAttr_counter = 0;
    $check_AttributeType_counter = 0;
    $CostItem_statement = '';

    //22
    for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
        $DBTrow = mysqli_fetch_row($result);
        /*Joan $CI_PR = $DBTrow[0];
        $ID = $DBTrow[1];
        $CostType = $DBTrow[2];*/
        $ID = $DBTrow[0];
        $CostType = $DBTrow[1];

        $logger->debug("ID = $ID, CostType = $CostType");

        //PR Requester
        /*Joan $sql_pr = "select ActionUser from tblPCActFlow where LevelInd = 'PRReq' and ReferenceID = '$CI_PR' and Sequence = 1 and Role = 'Requester'";
        $DBT1_pr = mysqli_query($insightDBConn, $sql_pr);
        $DBTrow_pr = mysqli_fetch_row($DBT1_pr);
        $pr_requester = $DBTrow_pr[0];*/
        /* Joan $sql_good = "select Project_No from  CostItem_autorenewal_manual where COSTITEM_ID = '$ID'";
        $DBT1_spid = mysqli_query($insightDBConn, $sql_good);
        $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
        $project_no_renewal = $DBTrow_spid[0]; Joan */
        $key = array_search($ID, $selected_renew_CI_arr);
        $project_no_renewal = $selected_renew_projectNum_arr[$key];
        $sql_spid = "Select GLCode, VendorCode, CostType, CostCat, CostSubcat, Nomenclate, SRNum, AendAddr, BendAddr, Currency, UOM, UnitCost, Quantity, StartDate, EndDate, ProjectNum, Description, CCC, SignedCo, UniversalServiceNumber from tblPCCostItem where ID = '$ID'";
        $DBT1_spid = mysqli_query($insightDBConn, $sql_spid);
        $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
        $CI_GLCode = $DBTrow_spid[0];
        $CI_VendorCode = $DBTrow_spid[1];
        $CI_CostType = $DBTrow_spid[2];
        $CI_CostCat = $DBTrow_spid[3];
        $CI_CostSubcat = $DBTrow_spid[4];
        $CI_Nomenclate = $DBTrow_spid[5];
        $CI_SRNum = $DBTrow_spid[6];
        $CI_AendAddr = $DBTrow_spid[7];
        $CI_BendAddr = $DBTrow_spid[8];
        $CI_Currency = $DBTrow_spid[9];
        $CI_UOM = $DBTrow_spid[10];
        $CI_UnitCost = $DBTrow_spid[11];
        $CI_Quantity = $DBTrow_spid[12];
        $CI_StartDate = $DBTrow_spid[13];
        $CI_EndDate = $DBTrow_spid[14];
        $CI_ProjectNum = $DBTrow_spid[15];
        $CI_Description = $DBTrow_spid[16];
        $CI_CCC = $DBTrow_spid[17];
        //SignedCo
        $CI_SignedCo = $DBTrow_spid[18];
        $CI_USN = $DBTrow_spid[19];

        if ($CI_ProjectNum != '') {
            $CI_ProjectNum_special = $CI_ProjectNum;
        }

        //new start date
        /*
        $StartDate_day = str_replace('', '', date(strtotime($CI_EndDate)));
        $StartDate_month = str_replace('', '', date(strtotime($CI_EndDate)));
        $StartDate_year = str_replace('', '', date(strtotime($CI_EndDate)));
        $new_contract_start_date = time(0,0,0,$StartDate_month,$StartDate_day+1, $StartDate_year);
        $new_contract_start_date = date("Y/m/d", $new_contract_start_date);
        */
        $new_contract_start_date = date('Y/m/d', strtotime($CI_EndDate));

        //new end date
        /*
        $EndDate_day = str_replace('', '', date(strtotime($new_contract_start_date)));
        $EndDate_month = str_replace('', '', date(strtotime($new_contract_start_date)));
        $EndDate_year = str_replace('', '', date(strtotime($new_contract_start_date)));
        $new_contract_end_date = time(0,0,0, $EndDate_month + 12, $EndDate_day-1, $EndDate_year);
        $new_contract_end_date = date("Y/m/d", $new_contract_end_date);
        */
        $new_contract_end_date = date('Y/m/d', strtotime($new_contract_start_date));

        $sql_spid = "Select count(*) from tblBRBudgetLine where PrevCostItemID = '$ID'";
        $DBT1_spid = mysqli_query($insightDBConn, $sql_spid);
        $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
        $count_Budget_CI = $DBTrow_spid[0];

        //11
        //check AttributeType
        /*Joan $check_AttributeType = '';
        $sql_vendor = "SELECT AttributeValue from tblVendorAttr where VendorID = (select ID from tblVendor where EpicorCode = '$CI_VendorCode') and AttributeType = 'Auto-BR'";
        $DBT1_vendor = mysqli_query($insightDBConn, $sql_vendor);
        $DBTrow_vendor = mysqli_fetch_row($DBT1_vendor);
        $AttributeValue = $DBTrow_vendor[0];

        if ($AttributeValue == '11' || $AttributeValue == '01' || $AttributeValue == '00' || $AttributeValue == ''   ) {
        $check_AttributeType = 'yes';
        } else {
        $query = "INSERT INTO CostItem_error (CostItem_id, error_message, requester ) VALUES ('$ID', 'Vendor is inactive', '$CI_RequestUser')";
        }*/

        //check UOM
        /*Joan $check_UOM = '';
        $sql_uom = "SELECT ID FROM tblGenericCode WHERE CodeType = 'MRCUOM' and CodeValue = '$CI_UOM'";
        $DBT1_uom = mysqli_query($insightDBConn, $sql_uom);
        $DBTrow_uom = mysqli_fetch_row($DBT1_uom);
        $UOM_ID = $DBTrow_uom[0];

        if ($UOM_ID != '') {
        $check_UOM = 'yes!';
        } else {
        $query = "INSERT INTO CostItem_error (CostItem_id, error_message, requester ) VALUES ('$ID', 'Wrong type of UOM', '$CI_RequestUser')";
        }*/

        $logger->debug("count_Budget_CI = $count_Budget_CI");
        //11
        //Joan if ($CI_PR != ''  && $count_Budget_CI == 0 ) {
        if ($count_Budget_CI == 0) {
            //33
            if (substr($CI_CostType, 0, 3) == 'NET') {
                $pos = strpos($CI_ProjectNum, '-');
                $pos_R = strpos($CI_ProjectNum, 'R');
                if ($pos != '') {
                    if ($pos_R == '') {
                        $CI_ProjectNum = substr($CI_ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R1";
                    } else {
                        if (isset($name1)) {
                            $R_ver = substr($name1, $pos_R + 1);
                        }
                        $R_ver = $R_ver + 1;
                        $CI_ProjectNum = substr($CI_ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R" . $R_ver;
                    }
                } else {
                    $CI_ProjectNum = '';
                }
            } //33
            //Joan $query = "INSERT INTO CostItem_autorenewal (requester, BRID, CostType) VALUES ('$pr_requester', '$new_insert_budgetheader_id', '$CodeValue')";
            //Joan $PR_counter = $CI_PR;
            $CostType_counter = $CostType;
            //Joan $ID_counter = $ID;

            $sql_spid = "Select count(*) from tblBRBudgetLine where PrevCostItemID = '$ID'";
            $DBT1_spid = mysqli_query($insightDBConn, $sql_spid);
            $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
            $count_Budget_CI = $DBTrow_spid[0];

            //$CI_SignedCo
            //qqq
            if ($count_Budget_CI == 0) {
                $CI_BudgetType = 'Opex';

                $line_counter = $line_counter + 1;

                if ($CI_UOM == 'MM') {
                    $CI_Quantity = 12;
                }
                if ($CI_UOM == '3M') {
                    $CI_Quantity = 4;
                }
                if ($CI_UOM == 'YR') {
                    $CI_Quantity = 1;
                }

                //exchange rate
                $usd_rate_sql = "select Rate from tblExchange where CurrencyFrom = '" . $CI_Currency . "' AND CurrencyTo = 'USD'";
                $query_us = mysqli_query($insightDBConn, $usd_rate_sql);
                $us_exchange_rate = mysqli_fetch_row($query_us);
                $us_exchange_rate = $us_exchange_rate[0]; //Array to value

                $CI_Description = str_replace("'", "''", $CI_Description);

                //Price Change %  - $reason = $price_change_1
                //if ($multiple_factor == 'y' && $reason > 0 && $reason != '') {
                if ($multiple_factor == 'y' && $reason != '') {
                    $CI_UnitCost_1 = $CI_UnitCost * $reason * 1 / 100 + $CI_UnitCost;
                }

                //Price Change Amount - $reason = $price_change_2;
                //if ($multiple_factor == '' && ($reason > 0 || $reason < 0) && $reason != '') {
                if ($multiple_factor == '' && $reason != '') {
                    $CI_UnitCost_1 = $CI_UnitCost + $reason;
                }

                //New Price - $reason = $new_price;
                if ($multiple_factor == 'n') {
                    $CI_UnitCost_1 = $reason;
                }

                //Original Unit Price
                if ($reason == '') {
                    $CI_UnitCost_1 = $CI_UnitCost;
                }

                if ($CI_UnitCost_1 < 0) {
                    $CI_UnitCost_1 = 0;
                }
                //echo '$CI_UnitCost_1:' . $CI_UnitCost_1;

                //new logic
                //cost item add to existing budget
                if ($new_br == 'no' && $CostItem_total_amount == '') {
                    $sql_SignedBDM = "select RequestedOpEx from tblBRBudget where ID = '$exist_br'";
                    $DBT1_SignedBDM = mysqli_query($insightDBConn, $sql_SignedBDM);
                    $DBTrow_SignedBDM = mysqli_fetch_row($DBT1_SignedBDM);
                    $existing_budget_opex = $DBTrow_SignedBDM[0];
                    $CostItem_total_amount = $existing_budget_opex;
                }
                //new logic
                $CostItem_total_amount = $CostItem_total_amount + ($CI_UnitCost_1 * $CI_Quantity * $us_exchange_rate);
                $_SESSION['CostItem_total_amount'] = $CostItem_total_amount;

                // echo "CI_UnitCost_1: ". $CI_UnitCost_1."<br>";
                // echo "CI_Quantity: ". $CI_Quantity."<br>";
                // echo "us_exchange_rate: ". $us_exchange_rate."<br>";

                //new logic
                if (strlen((string)$ReadyDate) == 4) {
                    $ReadyDate = "'" . $new_contract_start_date . "'";
                }
                if (strlen((string)$StartDate) == 4) {
                    $StartDate = "'" . $new_contract_end_date . "'";
                }

                $newContractStartdate = $ReadyDate;
                $newContractEndDate = $StartDate;
                if ($continueflag) {
                    // echo 'continue == true' . "<br>";
                    // echo 'EndDate:' . $CI_EndDate . "<br>";
                    //calculate by each selected CI
                    // new contract start date = enddate + 1day
                    // new contract end date = new contract start date * contract period * multiplier
                    $addDay = '+1';
                    $addDay = $addDay . ' day';
                    $newContractStartdate = strtotime($addDay, strtotime($CI_EndDate));
                    $newContractStartdate = date('Y-m-d', $newContractStartdate);
                    $newContractEndDate = calculateEndDate($CI_EndDate, $contract_period, $costitem_uom_value);
                    // echo '$newContractStartdate:' . $newContractStartdate . "<br>";
                    // echo '$newContractEndDate:' . $newContractEndDate . "<br>";
                }

                if ($contract_period == '') {
                    $contract_period = $CI_Quantity;
                }
                if ($costitem_uom == '') {
                    $costitem_uom = $CI_UOM;
                }
                //new logic

                /*
                $insert_Budget_line = "INSERT INTO tblBRBudgetLine (BRID, BudgetType, VendorCode, CostType, CostCat, CostSubcat, Nomenclate, SRNum,
                FromAddress1, ToAddress1, Currency, UOM, UnitCost, Quantity, CreateUser,  CreateDate, PrevCostItemID, LineNum, ContractPeriod, ContractStart, ContractEnd, LastUpdUser, LastUpdDate, Description, CCC, SignedCo, ExRate_USD, OrderType )
                values ('$new_insert_budgetheader_id', '$CI_BudgetType', '$CI_VendorCode', '$CI_CostType', '$CI_CostCat', '$CI_CostSubcat', '$CI_Nomenclate', '$CI_SRNum',
                '$CI_AendAddr', '$CI_BendAddr', '$CI_Currency', '$costitem_uom', '$CI_UnitCost_1', '1', '$PHP_AUTH_USER', '$now', '$ID',
                '$line_counter' ,'$contract_period', $ReadyDate, $StartDate, '$PHP_AUTH_USER', '$now', '$CI_Description', '$CI_CCC', '$CI_SignedCo', '$us_exchange_rate', 'RENEW') ";
                */
                $insert_Budget_line = "INSERT INTO tblBRBudgetLine (
                    BRID, BudgetType, VendorCode, CostType, CostCat,
                    CostSubcat, Nomenclate, SRNum, FromAddress1, ToAddress1,
                    Currency, UOM, UnitCost, Quantity, CreateUser,
                    CreateDate, PrevCostItemID, LineNum, ContractPeriod, ContractStart,
                    ContractEnd, LastUpdUser, LastUpdDate, Description, CCC,
                    SignedCo, ExRate_USD, OrderType, UniversalServiceNumber)
                  values (
                  '$new_insert_budgetheader_id', '$CI_BudgetType', '$CI_VendorCode', '$CI_CostType', '$CI_CostCat',
                  '$CI_CostSubcat', '$CI_Nomenclate', '$CI_SRNum', '$CI_AendAddr', '$CI_BendAddr',
                  '$CI_Currency', '$costitem_uom', '$CI_UnitCost_1', '1', '$PHP_AUTH_USER',
                  '$now', '$ID', '$line_counter' ,'$contract_period', '$newContractStartdate',
                  '$newContractEndDate', '$PHP_AUTH_USER', '$now', '$CI_Description', '$CI_CCC',
                  '$CI_SignedCo', '$us_exchange_rate', 'RENEW', '$CI_USN') ";

                //echo $insert_Budget_line . "<br>"; // kavis comment out
                #JM

                global $insight_root;
                $ci_link = $insight_root . "/cost-item/Fin/online_cost/suppliercost/manual_renewal_result.php";
                $br_approvel_link = $insight_root . "/budget-request/Fin/Budget/budget_approval.php";

                if (mysqli_query($insightDBConn, $insert_Budget_line)) {
                    ?>
                    <script>
                        window.open("<?= $br_approvel_link ?>?id=<?php echo $new_insert_budgetheader_id; ?>");
                        location.replace("<?= $ci_link ?>?id=<?php echo $ID; ?>&brid=<?php echo $new_insert_budgetheader_id; ?>&new_br=<?php echo $new_br; ?>");
                    </script>
                    <?php
                } else {
                    echo "<br> Cost Item " . $ID . " has not been auto-renewed ";
                }
            }//qqq

            //Comment For testing
            if ($CostItem_total_amount > 100000) {
                $update_budget_status_sql = "Update tblBRBudget set CurrentStep = 1, BRStatus = '$save_gdesc',  RequestedOpEx = '$CostItem_total_amount', ApprovedCapEx = 0,
        AllocatedCapEx = 0, ApprovedOpEx = '$CostItem_total_amount', AllocatedOpEx = 0, LastUpdDate = '$now' where ID = '$new_insert_budgetheader_id'";
            } else {
                $update_budget_status_sql = "Update tblBRBudget set RequestedOpEx = '$CostItem_total_amount', ApprovedCapEx = 0,
        AllocatedCapEx = 0, ApprovedOpEx = '$CostItem_total_amount', AllocatedOpEx = 0, LastUpdDate = '$now' where ID = '$new_insert_budgetheader_id'";
            }
            //echo $update_budget_status_sql."<br>";
            $logger->debug("update_budget_status_sql = $update_budget_status_sql");
            mysqli_query($insightDBConn, $update_budget_status_sql);
            //Comment For testing end

            //echo "</br>Update tblBRBudget 1...".$update_budget_status_sql;

            //project desc
            $SQL_co = "select ContractStart from tblBRBudgetLine where BRID = '$new_insert_budgetheader_id' order by ID asc ";
            $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
            $ContractStart = $DBTrow_max_bpmt[0];

            $sql_ci = "select PrevCostItemID, CoName from tblBRBudgetLine a, tblVendor b where BRID = '$new_insert_budgetheader_id' and a.VendorCode = b.EpicorCode order by a.ID asc";
            $result_1 = mysqli_query($insightDBConn, $sql_ci);
            $CI_ID_sequence = '';

            //initialize for iteration
            $project_name = '';

            for ($w = 1; $w <= mysqli_num_rows($result_1); $w++) {
                $DBTrow_1 = mysqli_fetch_row($result_1);
                $CI_ID = $DBTrow_1[0];
                $project_name = $DBTrow_1[1];

                if (strlen((string)$CI_ID) == 1) {
                    $Prev = "CI0000000";
                }
                if (strlen((string)$CI_ID) == 2) {
                    $Prev = "CI000000";
                }
                if (strlen((string)$CI_ID) == 3) {
                    $Prev = "CI00000";
                }
                if (strlen((string)$CI_ID) == 4) {
                    $Prev = "CI0000";
                }
                if (strlen((string)$CI_ID) == 5) {
                    $Prev = "CI000";
                }
                if (strlen((string)$CI_ID) == 6) {
                    $Prev = "CI00";
                }
                if (strlen((string)$CI_ID) == 7) {
                    $Prev = "CI0";
                }
                if (strlen((string)$CI_ID) == 8) {
                    $Prev = "CI";
                }

                if (isset($CI_PR)) {
                    if (strlen((string)$CI_PR) == 1) {
                        $Prev_PR = "PR0000000";
                    }
                    if (strlen((string)$CI_PR) == 2) {
                        $Prev_PR = "PR000000";
                    }
                    if (strlen((string)$CI_PR) == 3) {
                        $Prev_PR = "PR00000";
                    }
                    if (strlen((string)$CI_PR) == 4) {
                        $Prev_PR = "PR0000";
                    }
                    if (strlen((string)$CI_PR) == 5) {
                        $Prev_PR = "PR000";
                    }
                    if (strlen((string)$CI_PR) == 6) {
                        $Prev_PR = "PR00";
                    }
                    if (strlen((string)$CI_PR) == 7) {
                        $Prev_PR = "PR0";
                    }
                    if (strlen((string)$CI_PR) == 8) {
                        $Prev_PR = "PR";
                    }
                }

                $CI_ID_sequence = $CI_ID_sequence . " " . $Prev . $CI_ID . " ";
            }
            $vvv = $CI_ID_sequence;
            $project_desc = "This is a system generated request to renew " . $vvv . " ";
            //Comment For testing
            if ($new_br == 'yes') {
//                $update_budget_status_sql = "Update tblBRBudget set Description = '$project_desc', ProjectName = '$project_name',
                $update_budget_status_sql = "Update tblBRBudget set Description = '$budget_description', ProjectName = '$project_name',
        ProjectTargetRFS = '$ContractStart', ProjectNum = '$project_no', ProjectManager = '$project_manager',
        ProjectInitiator = '$project_initiator', ProjectSponsor = '$project_sponsor', LastUpdDate = '$now'
        where ID = '$new_insert_budgetheader_id'";
            }

/*
            if ($new_br == 'no') {
//                $update_sql = "Update tblBRBudget set Description = '$project_desc', ProjectName = '$project_name', ProjectTargetRFS = '$ContractStart', LastUpdDate = '$now'";
                $update_sql = "Update tblBRBudget set Description = '$budget_description', ProjectName = '$project_name', ProjectTargetRFS = '$ContractStart', LastUpdDate = '$now'";
                if ($project_no != '') $extra_sql = ", ProjectNum = '$project_no'";
                if ($project_manager != '') $extra_sql .= ", ProjectManager = '$project_manager'";
                if ($project_initiator != '') $extra_sql .= ", ProjectInitiator = '$project_initiator'";
                if ($project_sponsor != '') $extra_sql .= ", ProjectSponsor = '$project_sponsor'";
                $update_sql = $update_sql . $extra_sql;
                $update_budget_status_sql = $update_sql . " where ID = '$new_insert_budgetheader_id'";
            }
*/
            $logger->debug("update_budget_status_sql = $update_budget_status_sql");
            mysqli_query($insightDBConn, $update_budget_status_sql);
            //Comment For testing End

            //echo "</br>Update tblBRBudget 2...".$update_budget_status_sql;
            //project desc

            //NEW LOGIC
            //Comment For testing
            $logger->debug("br_requestor = $br_requestor");
            if ($br_requestor != '') {
                $sql_update_requester = "update tblPCActFlow set ActionUser = '$br_requestor' where  LevelInd = 'BR'
        and ReferenceID = '$new_insert_budgetheader_id' and Sequence = '1' and Role = 'Requester'";
                mysqli_query($insightDBConn, $sql_update_requester);
            }
            //Comment For testing End
            //NEW LOGIC
        }//11
        $return_counter = $return_counter + 1;
    }//22
}

function calculateEndDate($lastEndDate, $contractPeriod, $costItemUom)
{
// echo "startDate:" . $startDate . "<br>";
// echo "contractPeriod:" . $contractPeriod . "<br>";
// echo "costItemUom:" . $costItemUom . "<br>";
	$newStartDate = strtotime("+1 day", strtotime($lastEndDate));
	$newStartDate = date('Y-m-d', $newStartDate);
    $newContractMonths = $contractPeriod * $costItemUom;
    $addMonth = $newContractMonths;
    $addMonth = $addMonth . ' month -1 day';
    $newdate = strtotime($addMonth, strtotime($newStartDate));
    $newdate = date('Y-m-d', $newdate);
// echo "newDate:" . $newdate . "<br>";

    /*
    $substractDay = '-1';
    $substractDay = $substractDay . ' day';
    $newdate = strtotime($substractDay, strtotime($newdate));
    $newdate = date ('Y-m-d' , $newdate);
    echo "newDate:" . $newdate . "<br>";
    */
    return $newdate;
}

?>
