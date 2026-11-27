<?php
// task 11457 Peter Choy 20-10-2011
// task       Kavis Yiu  04-12-2014 Done
// File holder for task       by Kavis Yiu 10/12/2014 Done
// File holder for task 28138 by Kavis Yiu 10/04/2015 Done
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20200925]
      Last Modified by [Felix]
      ==============================================================================================

	*/
//include_once ('../../../../phpInc/config.inc.php');
include_once($_SERVER["DOCUMENT_ROOT"]."/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"]."/pctCommon/helper/common_helpers.php");

//session_start();

$x = $_POST["textfield"] ?? "";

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

?>
<HTML>
<HEAD>
	<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1"/>
	<LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css"/>
	<style type="text/css">
	/*
	body {
		margin-left: 0px;
		margin-top: 0px;
	}

	.style1 {
		color: #FF0000
	}
	*/
	table {
		margin: 0;
		padding: 0;
	}
	#fixCorner th, #fixCorner td {background-color: #4679b1!important;}
	</style>
	<script type="text/javascript" src="tablesorter/jquery-1.6.4.js"></script>
	<script src="ColHeadFixer.js"></script>
	<script>
	function openWin(urlStr, w, h) {
		// Kavis Task
		gameWin=window.open(urlStr, "_blank", "width="+w+",height="+h+",scrollbars=yes,status=yes");
	}
	
	// Kavis Task
	$(function() {
		$("#freeze").click(ColHeadFixer.freezableHandler);
	});
	</script>
</head>

<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<?php
$cost_type = $_POST["CostType"] ?? "";
$vendor_type = $_POST["vendor_type"] ?? "";
$sr_no = $_POST["sr_no"] ?? "";
$usn = $_POST["usn"] ?? "";
$po_no = $_POST["po_no"] ?? "";
$vendor_code = $_POST["vendor_code"] ?? "";
$cost_item_id = $_POST["cost_item_id"] ?? "";
$project_no = $_POST["project_no"] ?? "";
$supplier_circuit_id = $_POST["supplier_circuit_id"] ?? "";
$wo_num = $_POST["wo_num"] ?? "";
$CostCat = $_POST["CostCat"] ?? "";
$CostSubcat = $_POST["CostSubcat"] ?? "";
$signed_co = $_POST["signed_co"] ?? "";
$PRID = $_POST["PRID"] ?? "";
$PM = $_POST["PM"] ?? "";
$PRCreator = $_POST["PRRequester"] ?? "";

//$vendor_code = substr($vendor_code, strlen($vendor_code) - 6, strlen($vendor_code));

// if ($vendor_type == 1) { $vendor_type = "EXTERNAL";}
// if ($vendor_type == 2) { $vendor_type = "REACH";}
// if ($vendor_type == 3) { $vendor_type = "GROUP";}

$sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
$result = mysqli_query($insightDBConn,$sql);

$code_index = 1;
while ($DBTrow = mysqli_fetch_row($result)) {
	$value = $DBTrow[0] ?? '';
	$Description = $DBTrow[1] ?? '';
	
	if ($vendor_type == $code_index) {
		$vendor_type = $value;
	}
	$code_index = $code_index + 1;
}
if ($vendor_type == 10) {
	$vendor_type = "";
}

// start - modified by karen 2009-11-19 #3574 search same region member
// Get Region of current user in PCC
$SQL = "Select Region from tblStaffGps where LoginName='$PHP_AUTH_USER' and GroupID='PCC'";
$reg_res = mysqli_query($insightDBConn, $SQL);
$reg_row = mysqli_fetch_object($reg_res);
$tmpRegion = $reg_row->Region;
//JMWORX edited by joseph
$SQL2 = "Select Filter1 from tblStaffGps where LoginName='$PHP_AUTH_USER' and GroupID='PCD'";
$reg_res2 = mysqli_query($insightDBConn, $SQL2);
$reg_row2 = mysqli_fetch_object($reg_res2);

$S_addPCD = "";

if($reg_row2->Filter1){
	$array = explode(',', (string) $reg_row2->Filter1); //split string into array seperated by ', '
	if($tmpRegion){
		 
	$S_addPCD=$S_addPCD."Region like '".$tmpRegion."' ";
	}
	 
	foreach($array as $value) //loop over values
	{
		if(!$S_addPCD){
		  $S_addPCD=$S_addPCD."Region like '".$value."' ";
		}
		else{
			$S_addPCD=$S_addPCD."or Region like '".$value."' ";
			}
	}
}
//JM end
// echo "<BR>S_addPCD=".$S_addPCD;
//$S_addPCD;
$memlist = "";
if ($S_addPCD) {
	// Get memeber of the same region
	$SQL = "SELECT LoginName from tblStaffGps where GroupID='PCC' and ($S_addPCD)";
	$memlist_res = mysqli_query($insightDBConn, $SQL);
	
	if($tmpRegion){
		$memlist .= "'" .$PHP_AUTH_USER. "'";
	}

	while ($memlist_row = mysqli_fetch_object($memlist_res)) {
		//$i++;
		if(!$memlist){		 
			$memlist .= "'" . $memlist_row->LoginName . "'";
		}
		else{
			$memlist .= ",'" . $memlist_row->LoginName . "'";
		}
	} // end while

} else {
	$memlist = "";
} // end if-else
 
/*
 * $query = "SELECT ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, Currency, UnitCost, Quantity FROM tblPCCostItem where
 * Itemstatus IN ('ordered', 'Active') and Requestuser = '$PHP_AUTH_USER' ";
 */
 $query = "SELECT tblPCCostItem.ID, tblPCCostItem.SignedCo, tblPCCostItem.VendorCode, ItemStatus, tblPCCostItem.Description, tblPCCostItem.CostType, tblPCCostItem.CostCat, tblPCCostItem.StartDate, tblPCCostItem.EndDate, tblPCCostItem.BillingPeriod, USDAmount, tblPCCostItem.UOM, tblPCCostItem.Currency, tblPCCostItem.UnitCost, tblPCCostItem.Quantity, TermDate, ReqDetailID, tblPCCostItem.PONum, tblPCCostItem.ProjectNum, h.ActionUser FROM tblPCCostItem LEFT JOIN tblPCReqDetail d ON tblPCCostItem.ReqDetailID = d.ID LEFT JOIN tblPCActFlow h ON d.ReqID = h.ReferenceID 
            where Itemstatus IN ('ordered', 'Active') and (Requestuser in ($memlist) 
			OR EXISTS (SELECT 1 FROM tblStaffGps WHERE LoginName = '$PHP_AUTH_USER' AND GroupId = 'PCR')) ";
// end------------modified by karen

// sorting feature condition
$ORDERField ??= "";
if (!$ORDERField) {
	$ORDERField = "tblPCCostItem.ID";
}
$ORDER ??= "";
if (!$ORDER) {
	$ORDER = "ASC";
}
if ($cost_type == '' && $vendor_type == '' && $sr_no == '' && $usn == '' && $po_no == '' && $vendor_code == '' && $cost_item_id == '' && $project_no == '' && $supplier_circuit_id == '' && $wo_num == '') {
	$cost_type = $_SESSION["cost_type_1"] ?? "";
	$vendor_type = $_SESSION["vendor_type_1"] ?? "";
	$sr_no = $_SESSION["sr_no_1"] ?? "";
	$usn = $_SESSION["usn_1"] ?? "";
	$po_no = $_SESSION["po_no_1"] ?? "";
	$vendor_code = $_SESSION["vendor_code_1"] ?? "";
	$cost_item_id = $_SESSION["cost_item_id_1"] ?? "";
	$project_no = $_SESSION["project_no_1"] ?? "";
	$supplier_circuit_id = $_SESSION["supplier_circuit_id_1"] ?? "";
	$wo_num = $_SESSION["wo_num_1"] ?? "";
	
	$CostCat = $_SESSION["CostCat_1"] ?? "";
	$CostSubcat = $_SESSION["CostSubcat_1"] ?? "";
	$signed_co = $_SESSION["signed_co_1"] ?? "";
	$PRCreator = $_SESSION["PRCreator_1"] ?? "";
} else {
	$_SESSION["cost_type_1"] = $cost_type;
	$_SESSION["vendor_type_1"] = $vendor_type;
	$_SESSION["sr_no_1"] = $sr_no;
	$_SESSION["usn_1"] = $usn;
	$_SESSION["po_no_1"] = $po_no;
	$_SESSION["vendor_code_1"] = $vendor_code;
	
	$_SESSION["cost_item_id_1"] = $cost_item_id;
	$_SESSION["project_no_1"] = $project_no;
	$_SESSION["supplier_circuit_id_1"] = $supplier_circuit_id;
	$_SESSION["wo_num_1"] = $wo_num;
	
	$_SESSION["CostCat_1"] = $CostCat;
	$_SESSION["CostSubcat_1"] = $CostSubcat;
	$_SESSION["signed_co_1"] = $signed_co;
	$_SESSION["PRCreator_1"] = $PRCreator;
	
	$_SESSION["my_action"] = '';
}

// cost_type
if ($cost_type == '' || $cost_type == 'All') {
	// $query = $query."and ID is not null";
} else if ($cost_type == 'COS%') {
	$query = $query . " and CostType like 'Cos%'  ";
} else if ($cost_type == 'NET%') {
	$query = $query . " and (CostType like 'Net%' OR CostType IN ('CC','MOBILITY','MP','SECURITY')) ";
} else {
//	$query = $query . " and CostType = '" . $cost_type . "'";
	$query = $query . " and CostType = ?";
}

// cost cat **

// find department
// $SQL_co = "select Department FROM `tblStaffInfo` where LoginName = '$PHP_AUTH_USER'";

$SQL_co = "select CodeValue from tblGenericCode where CodeCat = (select Region from tblStaffGps where GroupID = 'PCC' and LoginName = '$PHP_AUTH_USER' and Region = 'HR') and CodeType = 'ConsultSer' and ActiveFlag = '1'";

$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row($DBT1);
$staff_department_CodeValue = $DBTrow[0] ?? '';

if ($CostCat == '') {
	// $query = $query."and tblPCCostItem.ID is not null";
	if ($staff_department_CodeValue != '1') {
		$query = $query . " and (tblPCCostItem.CostCat != 'CONSULT' OR tblPCCostItem.CostCat IS NULL)";
	}
} else {
	if ($staff_department_CodeValue == '1') {
//		$query = $query . " and tblPCCostItem.CostCat = '" . $CostCat . "'";
		$query = $query . " and tblPCCostItem.CostCat = ?";
	} else {
//		$query = $query . " and tblPCCostItem.CostCat = '" . $CostCat . "' and  tblPCCostItem.CostCat != 'CONSULT'";
		$query = $query . " and tblPCCostItem.CostCat = ? and  tblPCCostItem.CostCat != 'CONSULT'";
	}
}

// cost sub cat **
if ($CostSubcat == '') {
	// $query = $query."and tblPCCostItem.ID is not null";
} else {
//	$query = $query . " and tblPCCostItem.CostSubcat = '" . $CostSubcat . "'";
	$query = $query . " and tblPCCostItem.CostSubcat = ?";
}

// signed co **
if ($signed_co == '') {
	// $query = $query."and tblPCCostItem.ID is not null";
} else {
//	$query = $query . " and tblPCCostItem.SignedCo = '" . $signed_co . "'";
	$query = $query . " and tblPCCostItem.SignedCo = ?";
}

// kavis task PRCreator **
if ($PRCreator == '') {
	$query = $query . " and (h.LevelInd = 'PRReq' AND h.Sequence = 1 AND h.ActionUser != '')";
} else {
//	$query = $query . " and (h.LevelInd = 'PRReq' AND h.Sequence = 1 AND h.ActionUser = '".$PRCreator."')";
	$query = $query . " and (h.LevelInd = 'PRReq' AND h.Sequence = 1 AND h.ActionUser = ?)";
}

// kavis task Project Manager **
if ($PM == '') {
	// $query = $query."and tblPCCostItem.ID is not null";
} else {
//	$query = $query . " and tblPCCostItem.RequestUser = '" . $PM . "'";
	$query = $query . " and tblPCCostItem.RequestUser = ?";
}

// vendor_type
if ($vendor_type == '' || $vendor_type == 'All') {
	// $query = $query." and ID is not null";
} else {
//	$query = $query . " and VendorType = '" . $vendor_type . "'";
	$query = $query . " and VendorType = ?";
}

// SR NO
if ($sr_no == '') {
	// $query = $query." and ID is not null";
} else {
//	$query = $query . " and tblPCCostItem.SRNum = '" . $sr_no . "'";// kavis task 28138
	$query = $query . " and tblPCCostItem.SRNum = ?";// kavis task 28138
}

// USN
if ($usn == '') {
} else {
	$query = $query . " and tblPCCostItem.UniversalServiceNumber = ?";
}

// PO Number
if ($po_no == '') {
	// $query = $query." and ID is not null";
} else {
//	$query = $query . " and PONum = '" . $po_no . "'";
	$query = $query . " and PONum = ?";
}

// Vendor Code
if ($vendor_code == '') {
	// $query = $query." and ID is not null";
} else {
//	$query = $query . "  and VendorCode = '" . $vendor_code . "'";
	$query = $query . "  and VendorCode = ?";
}

// cost item id
if ($cost_item_id == '') {
	// $query = $query." and ID is not null";
} else {
	if (substr($cost_item_id, 0, 2) == 'CI') {
		$cost_item_id = substr($cost_item_id, 2);
	} else {
		$cost_item_id = $cost_item_id;
	}
//	$query = $query . "  and  tblPCCostItem.ID = '" . $cost_item_id . "'";
	$query = $query . "  and  tblPCCostItem.ID = ?";
}

// project no
if ($project_no == '') {
	// $query = $query." and ID is not null";
} else {
	// $query = $query." and ProjectNum = '".$project_no."'";
//	$query = $query . "  and tblPCCostItem.ProjectNum LIKE '%" . $project_no . "%'";// kavis task 28138, change 'ProjectNum' to 'tblPCCostItem.ProjectNum'
	$query = $query . "  and tblPCCostItem.ProjectNum LIKE ?";// kavis task 28138, change 'ProjectNum' to 'tblPCCostItem.ProjectNum'
}

// supplier_circuit_id
if ($supplier_circuit_id == '') {
	// $query = $query." and ID is not null ";
} else {
//	$query = $query . "  and  VendorCircuitID = '" . $supplier_circuit_id . "' ";
	$query = $query . "  and  VendorCircuitID = ? ";
}

// PRID **
if ($PRID == '') {
	// $query = $query." and tblPCCostItem.ID is not null ";
} else {
//	$SQL_co = "select ID from tblPCReqDetail where ReqID = '$PRID' ";
	$SQL_co = "select ID from tblPCReqDetail where ReqID = ? ";
	
	$PR_list = '';
//	$result1 = mysqli_query($insightDBConn, $SQL_co);
	$stmt_co = mysqli_prepare($insightDBConn, $SQL_co);
	mysqli_stmt_bind_param ($stmt_co, "s", $PRID);
	mysqli_stmt_execute($stmt_co);
	$result1 = mysqli_stmt_get_result($stmt_co);
	while ($DBTrow1 = mysqli_fetch_row($result1)) {
		$PR_ID = $DBTrow1[0] ?? '';
		$PR_list = $PR_list . "'" . $PR_ID . "', ";
	}
	$query = $query . "  and  tblPCCostItem.ReqDetailID in (" . $PR_list . " '$PR_ID') and tblPCCostItem.ReqDetailID <> '' ";
}
#jm added status filter
if (($_POST['status'] ?? "") !="%") {
//	$query = $query . " and  ItemStatus='{$_POST['status']}'";
	$query = $query . " and  ItemStatus=?";
} 
// WO Num
if ($wo_num == '') {
	$query = $query . " and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER LIMIT 1001";
} else {
//	$query = $query . "  and  WONum = '" . $wo_num . "' ORDER BY $ORDERField $ORDER";
	$query = $query . "  and  tblPCCostItem.WONum = ? ORDER BY $ORDERField $ORDER LIMIT 1001";
}

 // echo "<br>1: ".$query;
if ($x == 100 || ($_SESSION["my_action"] ?? "") == 100) {
	// $query = "SELECT ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, Currency, UnitCost, Quantity FROM tblPCCostItem where (((CostType like 'COS%' or CostType like 'NET%') and UOM = 'MM' and Itemstatus = 'ordered') or (UOM <> 'MM' and Quantity > TotalReceiveQty)) AND ItemStatus in ('Ordered', 'Active') and RequestUser = '$PHP_AUTH_USER' order by ID asc";
	// $query = "SELECT ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, Currency, UnitCost, Quantity FROM tblPCCostItem where (((CostType like 'COS%' or CostType like 'NET%') and UOM = 'MM' and Itemstatus = 'Ordered') or
	// (UOM <> 'MM' and Quantity > TotalReceiveQty)) AND ItemStatus in ('Ordered', 'Active') AND ((CostType like 'COS%' or CostType like 'NET%')
	// or ((CostType not like 'COS%' and CostType not like 'NET%') and Quantity > TotalReceiveQty AND ItemStatus in ('Ordered', 'Active')))
	// and RequestUser = '$PHP_AUTH_USER' order by ID asc";
	
	$query = "SELECT ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, 
				USDAmount, UOM, Currency, UnitCost, Quantity, TermDate, ReqDetailID, PONum, ProjectNum, '$PHP_AUTH_USER' FROM tblPCCostItem
			where (ItemStatus = 'Ordered' or (ItemStatus = 'Active' and (NOT (ItemCode = 'MRC') OR Not ((CostType like 'COS%' or CostType like 'NET%' OR CostType IN ('CC','MOBILITY','MP','SECURITY')) and UOM = 'MM'))
				and Quantity > TotalReceiveQty)) and RequestUser = '$PHP_AUTH_USER' ORDER BY $ORDERField $ORDER LIMIT 1001";
	
	$_SESSION["cost_type_1"] = '';
	$_SESSION["vendor_type_1"] = '';
	$_SESSION["sr_no_1"] = '';
	$_SESSION["usn_1"] = '';
	$_SESSION["po_no_1"] = '';
	$_SESSION["vendor_code_1"] = '';
	
	$_SESSION["cost_item_id_1"] = '';
	$_SESSION["project_no_1"] = '';
	$_SESSION["supplier_circuit_id_1"] = '';
	$_SESSION["wo_num_1"] = '';
	
	$_SESSION["CostCat_1"] = '';
	$_SESSION["CostSubcat_1"] = '';
	$_SESSION["signed_co_1"] = '';
	$_SESSION["PRCreator_1"] = '';
	
	$_SESSION["my_action"] = 100;
}

// echo "<BR>2: ".'<textarea cols=200 rows=9>'.$query.'</textarea>';
#JMWORX
 $query;
// $result = mysqli_query($insightDBConn, $query);
$stmt = mysqli_prepare($insightDBConn, $query);
$paramTypes = "";
$params = array();
if ($x == 100 || ($_SESSION["my_action"] ?? "") == 100) {
}
else {
	if ($cost_type == '' || $cost_type == 'All') {
	}
	else if ($cost_type == 'COS%') {
	}
	else if ($cost_type == 'NET%') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $cost_type;
	}
	if ($CostCat == '') {
		if ($staff_department_CodeValue != '1') {
		}
	}
	else {
		$paramTypes .= "s";
		$params[] = $CostCat;
	}
	if ($CostSubcat == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $CostSubcat;
	}
	if ($signed_co == '') {
	}
	else {
		$paramTypes .= "i";
		$params[] = $signed_co;
	}
	if ($PRCreator == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $PRCreator;
	}
	if ($PM == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $PM;
	}
	if ($vendor_type == '' || $vendor_type == 'All') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $vendor_type;
	}
	if ($sr_no == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $sr_no;
	}
	if ($usn == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $usn;
	}
	if ($po_no == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $po_no;
	}
	if ($vendor_code == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $vendor_code;
	}
	if ($cost_item_id == '') {
	}
	else {
		$paramTypes .= "i";
		$params[] = $cost_item_id;
	}
	if ($project_no == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = "%".$project_no."%";
	}
	if ($supplier_circuit_id == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $supplier_circuit_id;
	}
	if (($_POST['status'] ?? "") !="%") {
		$paramTypes .= "s";
		$params[] = ($_POST['status'] ?? "");
	} 
	if ($wo_num == '') {
	}
	else {
		$paramTypes .= "s";
		$params[] = $wo_num;
	}
}
if (sizeof($params)) {
    mysqli_stmt_bind_param($stmt, $paramTypes, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$prop_counter = 1;
$rowCnt = mysqli_num_rows($result);
?>
<div style="font-size:14px">Enable freeze columns <input type="checkbox" id="freeze" name="myTable" alt="1"/>
    <?php if ($rowCnt > 1000): ?>
        <span style="padding-left: 20px; color: red;">Only first 1000 records are returned. Please refine your search criteria.</span>
    <?php endif; ?>
</div>
<form enctype="multipart/form-data" name="myForm" method="post" action="">
        <TABLE width="1000" border="0" cellpadding="0" cellspacing="1" class="table" id="myTable">
            <TR class='THeader'>
                <TD height="23" align="left">
                    <div align="center">
                        <strong><b>Cost Item ID</b></strong><br>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>PO #<br></strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Project #<br></strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Signed Co <br></strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Vendor Name </strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>VIP </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Status </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Description </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Cost Type</strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Item Category </strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Billing Start Date </strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Billing End Date </strong>
                    </div>
                </TD>
                <TD width="100" align="left">
                    <div align="center">
                        <strong>Actual Term. Date </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Billing Type </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Currency</strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Unit<br> Price
                        </strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Qty</strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>PRID</strong>
                    </div>
                </TD>
                <TD align="left">
                    <div align="center">
                        <strong>Requester</strong>
                    </div>
                </TD>
            </TR>
<?php
for ($t = 1; $t <= min($rowCnt, 1000); $t++) {
	$DBTrow = mysqli_fetch_row($result);
	
	$ID = $DBTrow[0];
	$SignedCo = $DBTrow[1];
	$VendorCode = $DBTrow[2];
	$ItemStatus = $DBTrow[3];
	$Description = $DBTrow[4];
	$CostType = $DBTrow[5];
	$CostCat = $DBTrow[6];
	$StartDate = $DBTrow[7];
	$EndDate = $DBTrow[8];
	$BillingPeriod = $DBTrow[9];
	$USDAmount = $DBTrow[10];
	$UOM = $DBTrow[11];
	$Currency = $DBTrow[12];
	$UnitCost = $DBTrow[13];
	$quantity = $DBTrow[14];
	$TermDate = $DBTrow[15];
	$ReqDetailID = $DBTrow[16];
	// Kavis
	$PONum = $DBTrow[17];
	$ProjectNum = $DBTrow[18];
	$Requester = $DBTrow[19];
	
	$sql_count = "Select count(*) from tblVendorAttr where VendorID = (Select ID from tblVendor where EpicorCode = '$VendorCode' order by ID desc limit 1) and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
	$DBT1_max_id = mysqli_query($insightDBConn, $sql_count);
	$DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	$vip_count = $DBTrow_2[0] ?? '';
	
	// GET PR NO
	$SQL_co = "select ReqID from tblPCReqDetail where ID = '$ReqDetailID' ";
	$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
	$PR_ID = $DBTrow_signedco[0] ?? '';
	
	if (strlen((string) $PR_ID) == 1) {
		$PR_ID = "PR0000000" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 2) {
		$PR_ID = "PR000000" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 3) {
		$PR_ID = "PR00000" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 4) {
		$PR_ID = "PR0000" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 5) {
		$PR_ID = "PR000" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 6) {
		$PR_ID = "PR00" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 7) {
		$PR_ID = "PR0" . $PR_ID;
	}
	if (strlen((string) $PR_ID) == 8) {
		$PR_ID = "PR" . $PR_ID;
	}
	
	// echo "<br>".$PR_ID;
	
	if (($t % 2) == 0) {
		$format = 'TEven';
	} else {
		$format = 'TOdd';
	}
	// check whether the voucher has been downloaded
	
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
	
	// Vendor Name
	$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
	$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
	$co_name = $DBTrow_max_bpmt[0] ?? '';
	
	// echo substr( $CostType, 0, 3)." ".$UOM."<BR>";
	
	$MRC_amount = '';
	$NRC_amount = '';
	
	if ((substr($CostType, 0, 3) == 'NET' || substr($CostType, 0, 3) == 'COS') && ($UOM == 'MM')) {
		$MRC_amount = $USDAmount;
		$NRC_amount = '';
		// echo $MRC_amount;
	} else {
		$MRC_amount = '';
		$NRC_amount = $USDAmount;
		// echo $NRC_amount;
	}
	
	// CostType Description
	$SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
	$DBT1 = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_type = mysqli_fetch_row($DBT1);
	$description = $DBTrow_type[0] ?? '';
	$CostType = $description;
	
	// echo $SQL_co;
	
	// IF ( $CostType == 'NETIP' ) { $CostType = 'Network (IP)'; }
	// IF ( $CostType == 'COSD' ) { $CostType = 'Direct Cost (Data)'; }
	// IF ( $CostType == 'COSV' ) { $CostType = 'Direct Cost (Voice)'; }
	// IF ( $CostType == 'NETTX' ) { $CostType = 'Network (Transmission)'; }
	// IF ( $CostType == 'NETHPBX' ) { $CostType = 'Network (HPBX)'; }
	// IF ( $CostType == 'NETSAT' ) { $CostType = 'Network (Satellite)'; }
	// IF ( $CostType == 'NETV' ) { $CostType = 'Network (Voice)'; }
	
	// CostCategory Description
	$SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
	$DBT1 = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow = mysqli_fetch_row($DBT1);
	$description = $DBTrow[0] ?? '';
	$CostCat = $description;
	
	// IF ( $CostCat == 'NETATM' ) { $CostCat = 'ATM/FR'; }
	// IF ( $CostCat == 'NETCBL' ) { $CostCat = 'Cable'; }
	// IF ( $CostCat == 'NETEQP' ) { $CostCat = 'Equipment'; }
	// IF ( $CostCat == 'NETIP' ) { $CostCat = 'IP'; }
	// IF ( $CostCat == 'NETSATC' ) { $CostCat = 'Satellite - C band'; }
	// IF ( $CostCat == 'NETSATKU' ) { $CostCat = 'Satellite - Ku band'; }
	// IF ( $CostCat == 'NETSVC' ) { $CostCat = 'Services'; }
	// IF ( $CostCat == 'NETTER' ) { $CostCat = 'Terrestrial Line'; }
	// IF ( $CostCat == 'NETOTH' ) { $CostCat = 'Others'; }
	
	// Billing Period
	$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
	$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_bill = mysqli_fetch_row($DBT1_bill);
	$BillingPeriod = $DBTrow_bill[0] ?? '';
	
	// signed co
	$SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
	$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
	$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
	$CoName = $DBTrow_signedco[0] ?? '';
	$Branch = $DBTrow_signedco[1] ?? '';
	if ($Branch != '') {
		$Branch = " - " . $Branch;
	}
	$SignedCo = $CoName . " " . $Branch;
	
	if ($EndDate == '0000-00-00') {
		$EndDate = '';
	}
	
	if ($StartDate == '0000-00-00') {
		$StartDate = '';
	}
	
	if ($TermDate == '0000-00-00') {
		$TermDate = '';
	}
	
	if ($StartDate != '') {
		$StartDate_day = str_replace('"', '', date("d", strtotime($StartDate)));
		$StartDate_month = str_replace('"', '', date("M", strtotime($StartDate)));
		$StartDate_year = str_replace('"', '', date("y", strtotime($StartDate)));
		$StartDate = $StartDate_day . "-" . $StartDate_month . "-" . "20" . $StartDate_year;
	}
	
	if ($EndDate != '') {
		$EndDate_day = str_replace('"', '', date("d", strtotime($EndDate)));
		$EndDate_month = str_replace('"', '', date("M", strtotime($EndDate)));
		$EndDate_year = str_replace('"', '', date("y", strtotime($EndDate)));
		$EndDate = $EndDate_day . "-" . $EndDate_month . "-" . "20" . $EndDate_year;
	
	}
	
	if ($TermDate != '') {
		$TermDate_day = str_replace('"', '', date("d", strtotime($TermDate)));
		$TermDate_month = str_replace('"', '', date("M", strtotime($TermDate)));
		$TermDate_year = str_replace('"', '', date("y", strtotime($TermDate)));
		$TermDate = $TermDate_day . "-" . $TermDate_month . "-" . "20" . $TermDate_year;
	
	}
?>
			<tr class=<?php echo $format?>>
				<td><a href=javascript:void(openWin("Receiving_edit.php?id=<?php echo $ID?>",1000,1000))><?php echo $Prev.$ID?></a></td>
				<td>&nbsp;<?php echo $PONum; ?></td>
				<td>&nbsp;<?php echo $ProjectNum; ?></td>
				<td>&nbsp;<?php echo $SignedCo; ?></td>
				<td>&nbsp;<?php echo $co_name; ?></td>
				<td>&nbsp;<?php if ($vip_count > 0) { ?><span class="style1"><?php } ?>&nbsp;<?php if ($vip_count > 0) { ?> VIP</span><?php } ?></td>
				<td>&nbsp;<?php echo $ItemStatus?></td>
				<td>&nbsp;<?php echo substr($Description, 0, 40)?></td>
				<td>&nbsp;<?php echo $CostType?></td>
				<td>&nbsp;<?php echo $CostCat?></td>
				<td>&nbsp;<?php echo $StartDate?></td>
				<td>&nbsp;<?php echo $EndDate?></td>
				<td>&nbsp;<?php echo $TermDate?></td>
				<td>&nbsp;<?php echo $BillingPeriod?></td>
				<td>&nbsp;<?php echo $Currency?></td>
				<td>&nbsp;<?php echo number_format($UnitCost, 4)?></td>
				<td>&nbsp;<?php echo number_format($quantity, 4)?></td>
				<td>&nbsp;<?php echo $PR_ID?></td>
				<td>&nbsp;<?php echo $Requester?></td>
			</tr>
<?php } ?>
		</table>
	</form>
</body>
</html>
