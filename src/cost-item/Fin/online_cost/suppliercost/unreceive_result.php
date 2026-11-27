<?php
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20201015]
      Last Modified by [Felix]
      ==============================================================================================

*/
// file holder Kavis yiu task     2014-12-11 Done
//include_once('../../../../phpInc/config.inc.php');
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");

//session_start();

$x = $_POST["textfield"] ?? "";
global $insightDBConn;
?>

<HTML>

<HEAD>
	<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
	<LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">
	<style type="text/css">
		/* body {
	margin-left: 0px;
	margin-top: 0px;
} */

		table {
			margin: 0;
			padding: 0;
		}

		#fixCorner th,
		#fixCorner td {
			background-color: #4679b1 !important;
		}
	</style>
	<script src="tablesorter/jquery-1.6.4.js"></script>
	<script src="ColHeadFixer.js"></script>
	<script>
		$(function() {
			$("#freeze").click(ColHeadFixer.freezableHandler);
		});
	</script>
</head>

<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
	<form enctype="multipart/form-data" name="myForm" method="post" action="">
		<div style="font-size:14px">Enable freeze columns <input type="checkbox" id="freeze" name="myTable" alt="5" /></div>
		<TABLE width="1300" border="0" cellpadding="0" cellspacing="1" class="table" id="myTable">
			<TR class='THeader'>
				<TD width="45" height="23" align="left" valign="top">
					<div align="center"><strong><b>Cost Item ID</b></strong><br /></div>
				</TD>
				<TD>
					<div align="center"><strong>History <br /></strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Vendor<br />Name </strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Item <br />Status</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>PO Number</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Vendor<br />Circuit&nbsp;ID</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Vendor<br />Order&nbsp;Ref</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Description</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Cost Type</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Billing<br />Type</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Billing<br />Start<br />Date </strong></div>
				</TD>
				<TD>
					<div align="center"><strong> Billing<br />End<br />Date </strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Actual<br />Term<br />Date </strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Currency </strong></div>
				</TD>
				<TD>
					<div align="center"><strong>NRC<br />Local Cur<br />Amount</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>MRC<br />Local Cur<br />Amount</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>NRC<br />USD<br />Amount</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>MRC<br />USD<br />Amount</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Quantity</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Unit Cost</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>SR Number</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Service ID</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Project Number</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>WO#</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Item Category</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>GL Account Code</strong></div>
				</TD>
				<TD>
					<div align="center"><strong>Signed&nbsp;Company</strong></div>
				</TD>
			</TR>
			<?php
			$cost_type = $_POST["CostType"] ?? "";
			$CostCat = $_POST["CostCat"] ?? "";
			$CostSubcat = $_POST["CostSubcat"] ?? "";
			$vendor_type =  $_POST["vendor_type"] ?? "";
			$sr_no = $_POST["sr_no"] ?? "";
			$usn = $_POST["usn"] ?? "";
			$po_no =  $_POST["po_no"] ?? "";
			$vendor_code = $_POST["vendor_code"] ?? "";
			$cost_item_id =  $_POST["cost_item_id"] ?? "";
			$project_no  = $_POST["project_no"] ?? "";
			$supplier_circuit_id =  $_POST["supplier_circuit_id"] ?? "";
			$wo_num =  $_POST["wo_num"] ?? "";
			$signed_co = $_POST["signed_co"] ?? "";
			$PRID = $_POST["PRID"] ?? "";

			$item_status = $_POST["item_status"] ?? "";
			//echo $item_status;

			//$vendor_code = substr($vendor_code, strlen($vendor_code) - 6, strlen($vendor_code));

			//if ($vendor_type == 1) { $vendor_type = "EXTERNAL";}
			//if ($vendor_type == 2) { $vendor_type = "REACH";}
			//if ($vendor_type == 3) { $vendor_type = "GROUP";}

			$sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
			$result = mysqli_query($insightDBConn, $sql);

			$code_index = 1;
			while ($DBTrow = mysqli_fetch_row($result)) {
				$value = $DBTrow[0] ?? '';
				$Description  = $DBTrow[1] ?? '';

				if ($vendor_type == $code_index) {
					$vendor_type = $value;
				}

				$code_index = $code_index + 1;
			}

			if ($vendor_type == 10) {
				$vendor_type = "";
			}

			if ($cost_type == '' && $vendor_type == '' && $sr_no == '' && $usn == '' && $po_no == '' && $vendor_code == '' && $cost_item_id  == '' && $project_no == '' && $supplier_circuit_id  == '' && $wo_num == '') {
				$cost_type = $_SESSION["c_cost_type_1"] ?? "";
				$vendor_type =  $_SESSION["c_vendor_type_1"] ?? "";
				$sr_no =  $_SESSION["c_sr_no_1"] ?? "";
				$usn =  $_SESSION["c_usn_1"] ?? "";
				$po_no =  $_SESSION["c_po_no_1"] ?? "";
				$vendor_code =  $_SESSION["c_vendor_code_1"] ?? "";
				$cost_item_id =  $_SESSION["c_cost_item_id_1"] ?? "";
				$project_no  =  $_SESSION["c_project_no_1"] ?? "";
				$supplier_circuit_id =  $_SESSION["c_supplier_circuit_id_1"] ?? "";
				$wo_num =  $_SESSION["c_wo_num_1"] ?? "";

				$CostCat =  $_SESSION["c_CostCat_1"] ?? "";
				$CostSubcat =  $_SESSION["c_CostSubcat_1"] ?? "";
				$signed_co =  $_SESSION["c_signed_co_1"] ?? "";
				$PRID =  $_SESSION["c_PRID"] ?? "";
			} else {
				$_SESSION["c_cost_type_1"] = $cost_type;
				$_SESSION["c_vendor_type_1"] = $vendor_type;
				$_SESSION["c_sr_no_1"] = $sr_no;
				$_SESSION["c_usn_1"] = $usn;
				$_SESSION["c_po_no_1"] = $po_no;
				$_SESSION["c_vendor_code_1"] = $vendor_code;

				$_SESSION["c_cost_item_id_1"] = $cost_item_id;
				$_SESSION["c_project_no_1"] = $project_no;
				$_SESSION["c_supplier_circuit_id_1"] = $supplier_circuit_id;
				$_SESSION["c_wo_num_1"] = $wo_num;

				$_SESSION["c_CostCat_1"] = $CostCat;
				$_SESSION["c_CostSubcat_1"] = $CostSubcat;
				$_SESSION["c_signed_co_1"] = $signed_co;
				$_SESSION["c_PRID"] = $PRID;
			}

			//echo $cost_type;

			//$query = "select CostType, VendorType, SRNum, PONum, VendorCode, ItemStatus, ID, ProjectNum,  Description,  StartDate, EndDate,  USDAmount  from  tblPCSuppCostItem where ";

			//modified by karen 2009-11-17 debug for PRID search
			//$query =  "select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum from tblPCCostItem where tblPCCostItem.ID is not null    ";

			//start - modified by karen 2009-11-19 #3574 search same region member
			//Get Region of current user in PCC
			// $SQL="Select Region from tblStaffGps where LoginName='$PHP_AUTH_USER' and GroupID='PCC'";
			// $reg_res=mysqli_query( $insightDBConn, $SQL);
			// $reg_row=mysqli_fetch_object($reg_res);
			// $tmpRegion=$reg_row->Region;
			// echo "<br/>tmpRegion=".$tmpRegion;
			// if($tmpRegion){
			// Get memeber of the same region
			// $SQL="SELECT LoginName from tblStaffGps where GroupID='PCC' and Region='$tmpRegion'";
			// $memlist_res=mysqli_query( $insightDBConn, $SQL);
			// $memlist="";
			// while($memlist_row=mysqli_fetch_object($memlist_res)){
			// $memlist.=",'".$memlist_row->LoginName."'";
			// }//end while
			// }else{
			// $memlist="";
			// }//end if-else

			// $query = "select tblPCCostItem.ID, tblPCCostItem.SignedCo, tblPCCostItem.VendorCode, tblPCCostItem.ItemStatus, tblPCCostItem.Description, 
			// tblPCCostItem.CostType, tblPCCostItem.CostCat, tblPCCostItem.StartDate, tblPCCostItem.EndDate, tblPCCostItem.BillingPeriod, 
			// tblPCCostItem.USDAmount, tblPCCostItem.UOM, tblPCCostItem.UnitCost, tblPCCostItem.Currency, tblPCCostItem.PONum, 
			// tblPCCostItem.Quantity, tblPCCostItem.VendorCircuitID, tblPCCostItem.GLCode, tblPCCostItem.PrevID, tblPCCostItem.SRNum, 
			// tblPCCostItem.ProjectNum, tblPCCostItem.WONum, tblPCCostItem.VendorDocNum, tblPCCostItem.ItemCode, tblPCCostItem.TermDate  
			// from tblPCCostItem left join tblPCReqDetail on tblPCCostItem.ReqDetailID=tblPCReqDetail.ID
			// where tblPCCostItem.ID is not null and tblPCCostItem.ItemStatus = 'Active' and Requestuser in ('$PHP_AUTH_USER' $memlist)";
			$query = "SELECT tblPCCostItem.ID, tblPCCostItem.SignedCo, tblPCCostItem.VendorCode, tblPCCostItem.ItemStatus, tblPCCostItem.Description, 
			tblPCCostItem.CostType, tblPCCostItem.CostCat, tblPCCostItem.StartDate, tblPCCostItem.EndDate, tblPCCostItem.BillingPeriod, 
			tblPCCostItem.USDAmount, tblPCCostItem.UOM, tblPCCostItem.UnitCost, tblPCCostItem.Currency, tblPCCostItem.PONum, 
			tblPCCostItem.Quantity, tblPCCostItem.VendorCircuitID, tblPCCostItem.GLCode, tblPCCostItem.PrevID, tblPCCostItem.SRNum, 
			tblPCCostItem.ProjectNum, tblPCCostItem.WONum, tblPCCostItem.VendorDocNum, tblPCCostItem.ItemCode, tblPCCostItem.TermDate, tblPCCostItem.UniversalServiceNumber 
FROM tblPCCostItem
INNER JOIN tblStaffGps r ON r.GroupID = 'PCC' AND r.LoginName = tblPCCostItem.RequestUser
INNER JOIN tblStaffGps pcd ON pcd.GroupID = 'PCD' AND pcd.Filter1 LIKE CONCAT ('%', r.Region, '%') AND pcd.LoginName = '$PHP_AUTH_USER' 
LEFT JOIN tblPCReqDetail ON tblPCReqDetail.ID = tblPCCostItem.ReqDetailID
WHERE tblPCCostItem.ItemStatus = 'Active' ";
			// echo $query;

			//$query =  "select ID, CostType, VendorType, SRNum, PONum, VendorCode, ItemCode, ProjectNum, VendorCircuitID, WONum from tblPCCostItem where ((year(EndDate) > '$search_year') or (year(EndDate) = '$search_year' and month(EndDate) >= '$search_month')) and ((year(StartDate) < '$search_year') or (year(StartDate) = '$search_year' and month(StartDate) <= '$search_month')) and UPPER(ItemStatus) not in ('LOADED','UPDATED','DELETED', 'ordered') ";
			//if(!$ORDERField){$ORDERField = "tblPCCostItem.ID";}
			$ORDERField ??= "tblPCCostItem.ID";
			//if(!$ORDER){$ORDER = "ASC";}
			$ORDER ??= "ASC";
			//cost cat **

			//find department
			//$SQL_co = "select Department FROM `tblStaffInfo`  where LoginName = '$PHP_AUTH_USER'";

			//sample

			// $SQL_NEW = mysqli_query( $insightDBConn, "SELECT Region FROM tblStaffGps WHERE GroupID = 'PCC' and LoginName = '$PHP_AUTH_USER'");
			//$str_cost_type = mysqli_result($SQL_NEW, 0);
			// if ($str_cost_type) {
			// if (trim($str_cost_type) != "ALL") {
			//$lst_cost_type = explode(",", $str_cost_type);
			//$str_cost_type = "";
			// foreach ($lst_cost_type as $value) {
			//$str_cost_type .= "'".trim($value)."',";
			//$is_hr = strtoupper(trim($value))=="HR"?true:false;
			//}
			//$str_cost_type = substr($str_cost_type, 0, -1);

			//if ($str_cost_type != "'HR'") {
			//$query .= " AND tblPCCostItem.CostType in ($str_cost_type) AND tblPCCostItem.CostCat != 'CONSULT' ";
			// }

			//if ($str_cost_type == "'HR'" && $cost_type == 'All') {
			// $query .= " AND tblPCCostItem.CostType in ('HR')  ";
			// }

			//}
			// } else {
			// $query .= " AND tblPCCostItem.CostType = 'SHOW NOTHING'";
			//}
			//if (!$is_hr) $query .= " AND (tblPCCostItem.CostCat  IS NULL AND tblPCCostItem.CostCat <> 'CONSULT')";

			//cost_type
			if ($cost_type == '' || $cost_type == 'All') {
				//$query = $query."and  ID is not null";
			} else if ($cost_type == 'COS%') {
				$query = $query . "and tblPCCostItem.CostType like 'Cos%'  ";
			} else if ($cost_type == 'NET%') {
				$query = $query . "and (tblPCCostItem.CostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) ";
			} else {
//				$query = $query . "and  CostType = '" . $cost_type . "'";
				$query = $query . "and tblPCCostItem.CostType = ? ";
			}

			//echo $str_cost_type." ".$query;
			//exit;

			//cost cat **

			$SQL_co = "select CodeValue from tblGenericCode where CodeCat = (select Region from tblStaffGps where GroupID = 'PCC' and LoginName = '$PHP_AUTH_USER' and Region = 'HR') and CodeType = 'ConsultSer' and ActiveFlag = '1'";

			$DBT1 = mysqli_query($insightDBConn, $SQL_co);
			$DBTrow = mysqli_fetch_row($DBT1);
			$staff_department_CodeValue = $DBTrow[0] ?? '';

			if ($CostCat == '') {
				//$query = $query."and  tblPCCostItem.ID is not null";
				if ($staff_department_CodeValue != '1') {
					$query = $query . "and  tblPCCostItem.CostCat != 'CONSULT'";
				}
			} else {
				if ($staff_department_CodeValue == '1') {
//					$query = $query . "and  tblPCCostItem.CostCat = '" . $CostCat . "'";
					$query = $query . "and  tblPCCostItem.CostCat = ?";
				} else {
//					$query = $query . "and  tblPCCostItem.CostCat = '" . $CostCat . "' and  tblPCCostItem.CostCat != 'CONSULT'";
					$query = $query . "and  tblPCCostItem.CostCat = ? and  tblPCCostItem.CostCat != 'CONSULT'";
				}
			}

			//cost sub cat **
			if ($CostSubcat == '') {
				//$query = $query."and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . "and  tblPCCostItem.CostSubcat = '" . $CostSubcat . "'";
				$query = $query . "and  tblPCCostItem.CostSubcat = ?";
			}

			//signed co **
			if ($signed_co == '') {
				//$query = $query."and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . "and  tblPCCostItem.SignedCo = '" . $signed_co . "'";
				$query = $query . "and  tblPCCostItem.SignedCo = ?";
			}

			//PRID
			if ($PRID == '') {
				//$query = $query."and  tblPCCostItem.ID is not null";
			} else {
				//modified by karen 2009-11-17 debug for PRID search
				// $query = $query."and  tblPCCostItem.ReqDetailID LIKE '%".$PRID."%'";
//				$query = $query . "and  tblPCReqDetail.ReqID LIKE '%" . $PRID . "%'";
				$query = $query . "and  tblPCReqDetail.ReqID LIKE ?";
			}

			//vendor_type
			if ($vendor_type == '' || $vendor_type == 'All') {
				//$query = $query." and  ID is not null";
			} else {
//				$query = $query . " and VendorType = '" . $vendor_type . "'";
				$query = $query . " and VendorType = ?";
			}

			//SR NO **
			if ($sr_no == '') {
				//$query = $query." and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . " and tblPCCostItem.SRNum = '" . $sr_no . "'";
				$query = $query . " and tblPCCostItem.SRNum = ?";
			}

			//USN **
			if ($usn == '') {
			} else {
				$query = $query . " and tblPCCostItem.UniversalServiceNumber = ?";
			}

			//PO Number **
			if ($po_no == '') {
				// $query = $query." and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . "  and tblPCCostItem.PONum LIKE '%" . $po_no . "%'";
				$query = $query . "  and tblPCCostItem.PONum LIKE ?";
			}

			//Vendor Name **
			if ($vendor_code == '') {
				//$query = $query." and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . "  and tblPCCostItem.VendorCode = '" . $vendor_code . "'";
				$query = $query . "  and tblPCCostItem.VendorCode = ?";
			}

			//cost item id **
			if ($cost_item_id == '') {
				//$query = $query." and  tblPCCostItem.ID is not null";
			} else {
				if (substr($cost_item_id, 0, 2)   == 'CI') {
					$cost_item_id = substr($cost_item_id, 2);
				} else {
					$cost_item_id  = $cost_item_id;
				}
//				$query = $query . "  and  tblPCCostItem.ID = '" . $cost_item_id . "'";
				$query = $query . "  and  tblPCCostItem.ID = ?";
			}

			//project no **
			if ($project_no == '') {
				//$query = $query." and  tblPCCostItem.ID is not null";
			} else {
//				$query = $query . "  and  tblPCCostItem.ProjectNum = '" . $project_no . "'";
				$query = $query . "  and  tblPCCostItem.ProjectNum = ?";
			}

			//supplier_circuit_id **
			if ($supplier_circuit_id == '') {
				// $query = $query." and  tblPCCostItem.ID is not null ";
			} else {
//				$query = $query . "  and  tblPCCostItem.VendorCircuitID = '" . $supplier_circuit_id . "' ";
				$query = $query . "  and  tblPCCostItem.VendorCircuitID = ? ";
			}

			//item_status 
			if ($item_status == '') {
				//$query = $query." and  tblPCCostItem.ItemStatus is not null";
			} else {
//				$query = $query . "  and  tblPCCostItem.ItemStatus = '" . $item_status . "' ";
				$query = $query . "  and  tblPCCostItem.ItemStatus = ? ";
			}

			//WO Num **
			if ($wo_num == '') {
				$query = $query . " and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER";
			} else {
//				$query = $query . "  and  tblPCCostItem.WONum = '" . $wo_num . "' ORDER BY $ORDERField $ORDER";
				$query = $query . "  and  tblPCCostItem.WONum = ? ORDER BY $ORDERField $ORDER";
			}

//			echo $query;
//			$result = mysqli_query($insightDBConn, $query);
			$stmt = mysqli_prepare($insightDBConn, $query);
			$paramTypes = "";
			$params = array();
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
				$paramTypes .= "s";
				$params[] = $signed_co;
			}
			if ($PRID == '') {
			}
			else {
				$paramTypes .= "s";
				$params[] = "%".$PRID."%";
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
				$params[] = "%".$po_no."%";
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
				$paramTypes .= "s";
				$params[] = $cost_item_id;
			}
			if ($project_no == '') {
			}
			else {
				$paramTypes .= "s";
				$params[] = $project_no;
			}
			if ($supplier_circuit_id == '') {
			}
			else {
				$paramTypes .= "s";
				$params[] = $supplier_circuit_id;
			}
			if ($item_status == '') {
			}
			else {
				$paramTypes .= "s";
				$params[] = $item_status;
			}
			if ($wo_num == '') {
			}
			else {
				$paramTypes .= "s";
				$params[] = $wo_num;
			}
            if (sizeof($params)) {
                mysqli_stmt_bind_param($stmt, $paramTypes, ...$params);
            }
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);
			$sql_des = ""; //initialize var for following loop
			for ($t = 1; $t <= mysqli_num_rows($result); $t++) {
				$DBTrow = mysqli_fetch_row($result);

				$ID = $DBTrow[0];
				$SignedCo = $DBTrow[1];
				$VendorCode = $DBTrow[2];
				$ItemStatus = $DBTrow[3];
				$Description = $DBTrow[4];
				$CostType = $DBTrow[5];
				$CostCat = $DBTrow[6];
				$StartDate  = $DBTrow[7];
				$EndDate  = $DBTrow[8];
				$BillingPeriod = $DBTrow[9];
				$USDAmount = $DBTrow[10];
				$UOM = $DBTrow[11];
				$UnitCost = $DBTrow[12];
				$Currency = $DBTrow[13];
				$PONum = $DBTrow[14];
				$Quantity = $DBTrow[15];
				$VendorCircuitID = $DBTrow[16];
				$GLCode = $DBTrow[17];
				$PrevID = $DBTrow[18];
				$SRNum = $DBTrow[19];
				$ProjectNum = $DBTrow[20];
				$WoNum = $DBTrow[21];
				$VendorDocNum = $DBTrow[22];
				$ItemCode = $DBTrow[23];
				$TermDate = $DBTrow[24];
				$USN = $DBTrow[25];

				if (($t % 2) == 0) {
					$format = 'TEven';
				} else {
					$format = 'TOdd';
				}
				//check whether the voucher has been downloaded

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

				$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
				$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
				$co_name = $DBTrow_max_bpmt[0] ?? '';

				//echo substr( $CostType, 0, 3)."  ".$UOM."<br/>";

				//rate
				$SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
				$DBT1 = mysqli_query($insightDBConn, $SQL);
				$DBTrow_rate = mysqli_fetch_row($DBT1);
				$Rate = $DBTrow_rate[0] ?? '';

				if ($ItemCode == 'MRC') {
					$MRC_amount = number_format($Rate * $UnitCost, 2);
					$MRC_amount_local_curr = number_format($UnitCost, 2);
					$NRC_amount = '';
					$NRC_amount_local_curr = '';
					//echo $MRC_amount;
				} else {
					$MRC_amount = '';
					$MRC_amount_local_curr = '';
					$NRC_amount = number_format($Rate * $UnitCost  * $Quantity, 2);
					$NRC_amount_local_curr = number_format($UnitCost  * $Quantity, 2);
					//echo $NRC_amount;
				}

				//CostType Description
				$SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
				$DBT1 = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow = mysqli_fetch_row($DBT1);
				$description = $DBTrow[0] ?? '';
				$CostType = $description;

				//echo $SQL_co;

				//IF ( $CostType == 'NETIP' ) { $CostType = 'Network (IP)'; }
				// IF ( $CostType == 'COSD' ) { $CostType = 'Direct Cost (Data)'; }
				//IF ( $CostType == 'COSV' ) { $CostType = 'Direct Cost (Voice)'; }
				// IF ( $CostType == 'NETTX' ) { $CostType = 'Network (Transmission)'; }
				//IF ( $CostType == 'NETHPBX' ) { $CostType = 'Network (HPBX)'; }
				// IF ( $CostType == 'NETSAT' ) { $CostType = 'Network (Satellite)'; }
				//IF ( $CostType == 'NETV' ) { $CostType = 'Network (Voice)'; }

				//CostCategory Description 
				$SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
				$DBT1 = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow = mysqli_fetch_row($DBT1);
				$description = $DBTrow[0] ?? '';
				$CostCat = $description;

				//UOM
				$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
				$DBT1 = mysqli_query($insightDBConn, $SQL);
				$DBTrow = mysqli_fetch_row($DBT1);
				$UOM = $DBTrow[0] ?? '';

				// IF ( $CostCat == 'NETATM' ) { $CostCat = 'ATM/FR'; }
				//IF ( $CostCat == 'NETCBL' ) { $CostCat = 'Cable'; }
				//IF ( $CostCat == 'NETEQP' ) { $CostCat = 'Equipment'; }
				//IF ( $CostCat == 'NETIP' ) { $CostCat = 'IP'; }
				//IF ( $CostCat == 'NETSATC' ) { $CostCat = 'Satellite - C band'; }
				//IF ( $CostCat == 'NETSATKU' ) { $CostCat = 'Satellite - Ku band'; }
				//IF ( $CostCat == 'NETSVC' ) { $CostCat = 'Services'; }
				//IF ( $CostCat == 'NETTER' ) { $CostCat = 'Terrestrial Line'; }
				//IF ( $CostCat == 'NETOTH' ) { $CostCat = 'Others'; }

				//signed co 
				$SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
				$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
				$CoName = $DBTrow_signedco[0] ?? '';
				$Branch = $DBTrow_signedco[1] ?? '';
				if ($Branch != '') {
					$Branch = " - " . $Branch;
				}
				$SignedCo = $CoName . " " . $Branch;

				//Billing Period 
				$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
				$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
				$DBTrow_bill = mysqli_fetch_row($DBT1_bill);
				$BillingPeriod = $DBTrow_bill[0] ?? '';

				if ($EndDate == '0000-00-00') {
					$EndDate = '';
				}

				if ($StartDate == '0000-00-00') {
					$StartDate = '';
				}

				if ($StartDate <> '') {
					$StartDate_day = str_replace('"', '', date("d", strtotime($StartDate)));
					$StartDate_month = str_replace('"', '', date("M", strtotime($StartDate)));
					$StartDate_year = str_replace('"', '', date("y", strtotime($StartDate)));
					$StartDate = $StartDate_day . "-" . $StartDate_month . "-" . "20" . $StartDate_year;
				}
				if ($EndDate <> '') {
					$EndDate_day = str_replace('"', '', date("d", strtotime($EndDate)));
					$EndDate_month = str_replace('"', '', date("M", strtotime($EndDate)));
					$EndDate_year = str_replace('"', '', date("y", strtotime($EndDate)));
					$EndDate =  $EndDate_day . "-" . $EndDate_month . "-" . "20" . $EndDate_year;
				}

				if ($TermDate == '0000-00-00') {
					$TermDate = '';
				}

				if ($TermDate <> '') {
					$TermDate_day = str_replace('"', '', date("d", strtotime($TermDate)));
					$TermDate_month = str_replace('"', '', date("M", strtotime($TermDate)));
					$TermDate_year = str_replace('"', '', date("y", strtotime($TermDate)));
					$TermDate = $TermDate_day . "-" . $TermDate_month . "-" . "20" . $TermDate_year;
				}

				$sql_des = $sql_des . "," . $ID;
			?>
				<tr class="<?php echo $format ?>">
					<td width=45>&nbsp;<a href="unreceive_view.php?id=<?php echo $ID ?>" target="_blank"><?php echo $Prev . $ID ?></a></td>
					<td>&nbsp;<a href="cost_item_history.php?id=<?php echo $ID ?>" target="_blank">History</a></td>
					<td>&nbsp;<?php echo $co_name ?></td>
					<td><?php echo $ItemStatus ?></td>
					<td>&nbsp;<?php echo $PONum ?></td>
					<td>&nbsp;<?php echo substr($VendorCircuitID, 0, 25) ?></td>
					<td>&nbsp;<?php echo substr($VendorDocNum, 0, 25) ?></td>
					<td>&nbsp;<?php echo substr($Description, 0, 40) ?></td>
					<td>&nbsp;<?php echo $CostType ?></td>
					<td>&nbsp;<?php echo $BillingPeriod ?></td>
					<td width="100"><?php echo $StartDate ?></td>
					<td width="100"><?php echo $EndDate ?></td>
					<td width="100"><?php echo $TermDate ?></td>
					<td>&nbsp;<?php echo $Currency ?></td>
					<td>&nbsp;<?php echo $NRC_amount_local_curr ?></td>
					<td>&nbsp;<?php echo $MRC_amount_local_curr ?></td>
					<td>&nbsp;<?php echo $NRC_amount ?></td>
					<td>&nbsp;<?php echo $MRC_amount ?></td>
					<td>&nbsp;<?php echo number_format($Quantity, 4) ?></td>
					<td>&nbsp;<?php echo number_format($UnitCost, 4) ?></td>
					<td><?php echo $SRNum ?></td>
					<td><?php echo $USN ?></td>
					<td><?php echo $ProjectNum ?></td>
					<td><?php echo $WoNum ?></td>
					<td>&nbsp;<?php echo $CostCat ?></td>
					<td>&nbsp;<?php echo $GLCode ?></td>
					<td>&nbsp;<?php echo $SignedCo ?></td>
				</tr>
			<?php
			}

			//EXPORT

			//$query = "select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum from tblPCCostItem where ID in (";

			$query = "select ID, VendorCode, ItemStatus, PONum, VendorCircuitID, VendorDocNum, Description, CostType, BillingPeriod, StartDate, EndDate, TermDate, Currency, UnitCost * Quantity, UnitCost, UnitCost * Quantity as v1, UnitCost as v2, Quantity, UnitCost as v3, SRNum, ProjectNum, WONum, CostCat, GLCode, SignedCo from tblPCCostItem where ID in (";

			$query = $query . substr($sql_des, 1) . ")";

//			echo $query;

			//if ($x == 100) {
			if ($sql_des != '') {
				$filename = "CostItem.xls";
				$fp = fopen($filename, "w");

				$res = mysqli_query($insightDBConn, $query);

				$total_amount = 0;
				for ($t = 1; $t <= mysqli_num_rows($res); $t++) {
					$DBTrow = mysqli_fetch_row($res);

					$ID = $DBTrow[0];
					$VendorName = $DBTrow[1];
					$ItemStatus = $DBTrow[2];
					$PONum = $DBTrow[3];
					$VendorCircuitID = $DBTrow[4];
					$VendorDocNum = $DBTrow[5];
					$Description = $DBTrow[6];
					$CostType  = $DBTrow[7];
					$BillingPeriod  = $DBTrow[8];
					$StartDate = $DBTrow[9];
					$EndDate = $DBTrow[10];
					$TermDate = $DBTrow[11];
					$Currency = $DBTrow[12];
					$NMCLocalCurrency = $DBTrow[13];
					$MRCLocalCurrency = $DBTrow[14];
					$NMCUSD = $DBTrow[15];
					$MRCUSD = $DBTrow[16];
					$Quantity = $DBTrow[17];
					$UnitCost = $DBTrow[18];
					$SRNum = $DBTrow[19];
					$ProjectNum = $DBTrow[20];
					$WONum = $DBTrow[21];
					$CostCat = $DBTrow[22];
					$GLCode = $DBTrow[23];
					$SignedCo = $DBTrow[24];

					$tran = $t;
				}

				//echo $total_amount;

				$row = mysqli_fetch_assoc($res);
				$line = "";
				$comma = "";
				if(is_array($row) || is_object($row)){
					foreach ($row as $name => $value) {
						$line .= $comma . '"' . str_replace('"', '""', $name) . '"';
						$comma = ",";
					}
				}
				$line .= "\n";
				fputs($fp, $line);

				// remove the result pointer back to the start
				mysqli_data_seek($res, 0);

				// and loop through the actual data

				//$header = "Cost Item ID, Signed Co, Vendor Name, Item Status, Description, Cost Type, Cost Category, Billing Start Date, Billing end Date, Billing Type, USDAmount, UOM, Currency, UnitCost"."\n";

				$header = "Cost Item ID\tVendor Name\tItem Status\tPONum\tVendor Circuit ID\tVendor Order Ref\tDescription\tCost Type\tBilling Type\tBilling Start Date\tBilling End Date\tActual Term Date\tCurrency\tNRC Local Currency Amount\tMRC Local Currency Amount\tNRC USD Amount\tMRC USD Amount\tQuantity\tUnitCost\tSRNum\tService ID\tProjectNum\tWONum\tItem Category\tGLCode\tSignedCo" . "\n\n\n";

				fputs($fp, $header);

				$w = 1;
				while ($row = mysqli_fetch_assoc($res)) {
					$line = "";
					$comma = "";
					foreach ($row as $value) {
						// UOM
						if ($w == 1) {
							$SQL_co = "select UOM, ItemCode, UniversalServiceNumber FROM tblPCCostItem where ID  = '$value' ";
							$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
							$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
							$UOM = $DBTrow_max_bpmt[0] ?? '';
							$ItemCode = $DBTrow_max_bpmt[1] ?? '';
							$USN = $DBTrow_max_bpmt[2] ?? '';
							//echo $UOM;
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
							//echo $item_costtype;
						}

						//Billing Start Date 
						if ($w == 10 && $value == '0000-00-00') {
							$value = '';
						}

						//Billing End Date 
						if ($w == 11 && $value == '0000-00-00') {
							$value = '';
						}

						//Actual Term date
						if ($w == 12 && $value == '0000-00-00') {
							$value = '';
						}

						//Currency
						if ($w == 13) {
							$SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$value' and CurrencyTo = 'USD'";
							$DBT1 = mysqli_query($insightDBConn, $SQL);
							$DBTrow_rate = mysqli_fetch_row($DBT1);
							$Rate = $DBTrow_rate[0] ?? '';

							//echo $Rate;
						}

						//CostCategory Description  
						if ($w == 23) {
							$SQL_co = "select description from tblGenericCode where CodeValue = '$value' and CodeType = 'CostCat'";
							$DBT1 = mysqli_query($insightDBConn, $SQL_co);
							$DBTrow = mysqli_fetch_row($DBT1);
							$description = $DBTrow[0] ?? '';
							$value = $description;
						}

						//Billing Period 
						if ($w == 9) {
							$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$value'";
							$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
							$DBTrow_bill = mysqli_fetch_row($DBT1_bill);
							$value = $DBTrow_bill[0] ?? '';
						}

						//$NRC_amount_local_curr   (13)
						if ($w == 14) {
							//echo $item_costtype." ".$UOM." ".number_format($value , 2);
							if ($ItemCode == 'MRC') {
								$value = '';
							} else {
								$value = number_format($value, 2);
							}
							//echo $value;
						}

						//$MRC_amount_local_curr   (14)

						if ($w == 15) {
							if ($ItemCode == 'MRC') {
								$value = number_format($value, 2);
							} else {
								$value = '';
							}
							//echo $value;
						}


						//$NRC_amount  (15)
						if ($w == 16) {
							if ($ItemCode == 'MRC') {
								$value = '';
							} else {
								$value = number_format($Rate * $value, 2);
							}
						}

						//$MRC_amount (16)
						if ($w == 17) {
							if ($ItemCode == 'MRC') {
								$value = number_format($Rate * $value, 2);
							} else {
								$value = '';
							}
						}

						if ($w == 21) {
							$line .= $comma . '"' . str_replace('"', '""', $USN) . '"';
						}

						//signed co 
						if ($w == 25) {
							// $SQL_co = "select CoName from tblRegisteredCo where Active=1 and ID = '$value' ";
							//$DBT1_signedco = mysqli_query( $insightDBConn, $SQL_co);
							//$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
							// $value = $DBTrow_signedco[0];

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

						$line .= $comma . '"' . str_replace('"', '""', $value) . '"';
						$comma = "\t";

						//echo $w." ".$value."<br/>";

						if ($w == 25) {
							$w = 0;
						}
						$w = $w + 1;
					}
					$line .= "\n";
					fputs($fp, $line);
					//echo $line."<br/>";
				}

				$t = $t - 1;

				fputs($fp, "\n\nTotal Cost Items Export : " . $t);
				//echo 'T,'.$t.','.$total_amount."<br/>";

				fclose($fp);
			}
			?>
		</table>
	</form>
</body>

</html>
