<?php

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/common_helpers.php");
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;
global $insightDBConn;
global $PHP_AUTH_USER;
global $sql_des;
$attachment_location = "/upload/";

$x = $_POST['textfield'] ?? "";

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

//Generate CSRF Token
$my_csrf_token = csrfToken();

?>


<HTML>

<HEAD>
  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
  <LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

  <style type="text/css">
    /* body {
	margin-left: 0px;
	margin-top: 0px;
} */
  </style>
  
  <script>
    function openWindow1(file, width, height, scroll) {
      temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
      window.open(file, '', temp);
    }
  </script>
  


</head>

<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


  <form enctype="multipart/form-data" name="myForm" method="post" action="">
      <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />  
    <TABLE width="1300" border=0 cellpadding="0" cellspacing="1" class=table>

      <tr class='THeader'>
        <td width="45" height="23" align=left valing="top">
          <div align="center"><strong><b>Cost Item ID</b></strong> <br>
            <a href='online_request_search_view_month_1.php?ORDERField=tblPCCostItem.ID&ORDER=DESC&ORDER=ASC' title='Ascending'>
              <img src='up.gif' border='0' align='absmiddle'>
            </a>
            <a href='online_request_search_view_month_1.php?ORDERField=tblPCCostItem.ID&ORDER=DESC' title='Descending'>
              <img src='down.gif' border='0' align='absmiddle'>
            </a>
          </div>
        </td>
        <td>
          <div align="center"><strong>History <br></strong>
        <td>
          <div align="center"><strong>Vendor<br>Name </strong></div>
        </td>
        <td>
          <div align="center"><strong>Item <br>Status</strong></div>
        </td>
        <td>
          <div align="center"><strong>PO Number</strong></div>
        </td>
        <td>
          <div align="center"><strong>Vendor<br>Circuit&nbsp;ID</strong></div>
        </td>
        <td>
          <div align="center"><strong>Vendor<br>Order&nbsp;Ref</strong></div>
        </td>
        <td>
          <div align="center"><strong>Description</strong></div>
        </td>
        <td>
          <div align="center"><strong>Cost Type</strong></div>
        </td>
        <td>
          <div align="center"><strong>Billing<br>Type</strong></div>
        </td>
        <td>
          <div align="center"><strong>Billing<br>Start<br>Date </strong></div>
        </td>
        <td>
          <div align="center"><strong> Billing<br>End<br>Date </strong></div>
        </td>
        <td>
          <div align="center"><strong>Currency </strong></div>
        </td>
        <td>
          <div align="center"><strong>NRC<br>Local Cur<br>Amount</strong></div>
        </td>
        <td>
          <div align="center"><strong>MRC<br>Local Cur<br>Amount</strong></div>
        </td>
        <td>
          <div align="center"><strong>NRC<br>USD<br>Amount</strong></div>
        </td>
        <td>
          <div align="center"><strong>MRC<br>USD<br>Amount</strong></div>
        </td>
        <td>
          <div align="center"><strong>Quantity</strong></div>
        </td>
        <td>
          <div align="center"><strong>Unit Cost</strong></div>
        </td>
        <td>
          <div align="center"><strong>SR Number</strong></div>
        </td>
        <td>
          <div align="center"><strong>Service ID</strong></div>
        </td>
        <td>
          <div align="center"><strong>Project Number</strong></div>
        </td>
        <td>
          <div align="center"><strong>WO#</strong></div>
        </td>
        <td>
          <div align="center"><strong>Item Category</strong></div>
        </td>
        <td>
          <div align="center"><strong>GL Account Code</strong></div>
        </td>
        <td>
          <div align="center"><strong>Signed&nbsp;Company</strong></div>
        </td>
      </tr>

      <?php

      //$cost_type = $_POST[CostType];
      $cost_type = $_POST["CostType"] ?? "";
      //$CostCat = $_POST[CostCat];
      $CostCat = $_POST["CostCat"] ?? "";
      //$CostSubcat = $_POST[CostSubcat];
      $CostSubcat = $_POST["CostSubcat"] ?? "";
      //$vendor_type =  $_POST[vendor_type];
      $vendor_type = $_POST["vendor_type"] ?? "";
      //$sr_no =  $_POST[sr_no];
      $sr_no = $_POST["sr_no"] ?? "";
	  $usn = $_POST["usn"] ?? "";
      //$po_no =  $_POST[po_no];
      $po_no = $_POST["po_no"] ?? "";
      //$vendor_code =  $_POST[vendor_code];
      $vendor_code = $_POST["vendor_code"] ?? "";
      //$cost_item_id =  $_POST[cost_item_id];
      $cost_item_id = $_POST["cost_item_id"] ?? "";
      //$project_no  =  $_POST[project_no];
      $project_no = $_POST["project_no"] ?? "";
      //$supplier_circuit_id =  $_POST[supplier_circuit_id];
      $supplier_circuit_id = $_POST["supplier_circuit_id"] ?? "";
      //$wo_num=  $_POST[wo_num];
      $wo_num = $_POST["wo_num"] ?? "";
      //$signed_co = $_POST[signed_co];
      $signed_co = $_POST["signed_co"] ?? "";
      //$search_month =  $_POST[search_month];
      $search_month = $_POST["search_month"] ?? "";
      //$search_year =  $_POST[search_year];
      $search_year = $_POST["search_year"] ?? "";
       
      //jvillanueva
      $pr_requester_department = $_POST["pr_requester_department"] ?? "";

      //$vendor_code = substr($vendor_code, strlen($vendor_code) - 6, strlen($vendor_code));

      //if ($vendor_type == 1) { $vendor_type = "EXTERNAL";}
      //if ($vendor_type == 2) { $vendor_type = "REACH";}
      //if ($vendor_type == 3) { $vendor_type = "GROUP";}
      
      $getThresholdSql = "SELECT CodeValue as value FROM tblGenericCode WHERE CodeType='SysDefault' and CodeCat='CI' and ActiveFlag = 1";
      $SQLresult = mysqli_query($insightDBConn, $getThresholdSql);
      if ($DBTrow = mysqli_fetch_row($SQLresult)) {
          $threshold = $DBTrow[0];
      }
      
      $logger->debug("Threshold Limit : $threshold");

      $sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
      $result = mysqli_query($insightDBConn, $sql);
      $code_index = 1;
      while ($DBTrow = mysqli_fetch_row($result)) {
        $value = $DBTrow[0];
        $Description  = $DBTrow[1];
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
        $_SESSION["c_PRID"] = isset($PRID) && !empty($PRID) ? $PRID : null;
      }

      //echo $cost_type;
      //$query = "select CostType, VendorType, SRNum, PONum, VendorCode, ItemStatus, ID, ProjectNum,  Description,  StartDate, EndDate,  USDAmount  from  tblPCSuppCostItem where ";

      //modified by karen 2009-11-17 debug for PRID search
      //$query =  "select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum from tblPCCostItem where tblPCCostItem.ID is not null    ";
      $query =  "select tblPCCostItem.ID, tblPCCostItem.SignedCo, tblPCCostItem.VendorCode, tblPCCostItem.ItemStatus,
    tblPCCostItem.Description, tblPCCostItem.CostType, tblPCCostItem.CostCat, tblPCCostItem.StartDate, tblPCCostItem.EndDate,
    tblPCCostItem.BillingPeriod, tblPCCostItem.USDAmount, tblPCCostItem.UOM, tblPCCostItem.UnitCost, tblPCCostItem.Currency,
    tblPCCostItem.PONum, tblPCCostItem.Quantity, tblPCCostItem.VendorCircuitID, tblPCCostItem.GLCode, tblPCCostItem.PrevID,
    tblPCCostItem.SRNum, tblPCCostItem.ProjectNum, tblPCCostItem.WONum, tblPCCostItem.VendorDocNum, tblPCCostItem.UniversalServiceNumber
    from tblPCCostItem
    left join tblPCReqDetail on tblPCCostItem.ReqDetailID=tblPCReqDetail.ID
    left join tblStaffGps on tblStaffGps.LoginName = tblPCCostItem.RequestUser AND tblStaffGps.GroupID = 'PCC' 
    left join tblStaffInfo on tblStaffInfo.LoginName= tblPCCostItem.RequestUser
    where tblPCCostItem.ID is not null    ";

      //$query =  "select ID, CostType, VendorType, SRNum, PONum, VendorCode, ItemCode, ProjectNum, VendorCircuitID, WONum from tblPCCostItem where ((year(EndDate) > '$search_year') or (year(EndDate) = '$search_year' and month(EndDate) >= '$search_month')) and ((year(StartDate) < '$search_year') or (year(StartDate) = '$search_year' and month(StartDate) <= '$search_month')) and UPPER(ItemStatus) not in ('LOADED','UPDATED','DELETED', 'ordered') ";

      if (!isset($ORDERField)) {
        $ORDERField = "tblPCCostItem.ID";
      }

      if (!isset($ORDER)) {
        $ORDER = "ASC";
      }

      //cost cat **

      //find department
      //$SQL_co = "select Department FROM `tblStaffInfo`  where LoginName = '$PHP_AUTH_USER'";

      //sample

      $SQL_NEW = mysqli_query($insightDBConn, "SELECT Region FROM tblStaffGps WHERE GroupID = 'PCEM' and LoginName = '$PHP_AUTH_USER'");
      $str_cost_type = mysqli_fetch_row($SQL_NEW);
      $str_cost_type = reset($str_cost_type);

      if ($str_cost_type) {
        if (trim($str_cost_type) != "ALL") {
          if (isset($str_cost_type)) {
            $lst_cost_type = explode(",", (string) $str_cost_type);
          }
          $str_cost_type = "";
          foreach ($lst_cost_type as $value) {
            $str_cost_type .= "'" . trim($value) . "',";
            $is_hr = strtoupper(trim($value)) == "HR" ? true : false;
          }
          $str_cost_type = substr($str_cost_type, 0, -1);

          if ($str_cost_type != "'HR'") {
            $query .= " AND tblPCCostItem.CostType in ($str_cost_type) AND (tblPCCostItem.CostCat != 'CONSULT' or tblPCCostItem.CostCat is null) ";
          }

          if ($str_cost_type == "'HR'" && $cost_type == 'All') {
            $query .= " AND tblPCCostItem.CostType in ('HR')  ";
          }
        }
      } else {
        // $query .= " AND tblPCCostItem.CostType = 'SHOW NOTHING'";
      }
      //if (!$is_hr) $query .= " AND (tblPCCostItem.CostCat  IS NULL AND tblPCCostItem.CostCat <> 'CONSULT')";

      //cost_type

      if ($cost_type == '' || $cost_type == 'All') {

        //$query = $query."and  ID is not null";

      } else if ($cost_type == 'COS%') {

        if ($str_cost_type == "'HR'") {
          $query = $query . " and  tblPCCostItem.CostType like 'Cos%' and tblPCCostItem.CostCat = 'CONSULT'  ";
        } else {
          $query = $query . " and  tblPCCostItem.CostType like 'Cos%'  ";
        }
      } else if ($cost_type == 'NET%') {
        if ($str_cost_type ==  "'H.R'") {
          $query = $query . "and (tblPCCostItemCostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) and tblPCCostItem.CostCat = 'CONSULT'  ";
        } else {
          $query = $query . " and (tblPCCostItem.CostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) ";
        }
      } else if ($cost_type == 'HR') {
        $query = $query . " and  tblPCCostItem.CostType = 'HR'   ";
      } else {

        if ($str_cost_type == "'HR'") {
//          $query = $query . "and  CostType = '" . $cost_type . "' and tblPCCostItem.CostCat = 'CONSULT' ";
          $query = $query . " and  tblPCCostItem.CostType = ? and tblPCCostItem.CostCat = 'CONSULT' ";
        } else {
//          $query = $query . "and  CostType = '" . $cost_type . "'";
          $query = $query . " and  tblPCCostItem.CostType = ?";
        }
      }

      //echo $str_cost_type." ".$query;
      //exit;

      //cost cat **

      if ($CostCat == '') {

        //$query = $query."and  tblPCCostItem.ID is not null";

      } else {
        if ($str_cost_type == "'HR'" &&  $CostCat == 'CONSULT') {
          $query = $query . "   AND (tblPCCostItem.CostCat = 'CONSULT' ) ";
        } else {
//          $query = $query . "and  tblPCCostItem.CostCat = '" . $CostCat . "'";
          $query = $query . " and  tblPCCostItem.CostCat = ?";
        }
      }

      //cost sub cat **

      if ($CostSubcat == '') {

        //$query = $query."and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . "and  tblPCCostItem.CostSubcat = '" . $CostSubcat . "'";
        $query = $query . " and  tblPCCostItem.CostSubcat = ?";
      }

      //signed co **

      if ($signed_co == '') {

        //$query = $query."and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . "and  tblPCCostItem.SignedCo = '" . $signed_co . "'";
        $query = $query . " and  tblPCCostItem.SignedCo = ?";
      }

      if (isset($PRID) && !empty($PRID)) {
//        $query = $query . "and  tblPCReqDetail.ReqID LIKE '%" . $PRID . "%'";
        $query = $query . " and  tblPCReqDetail.ReqID LIKE ?";
      }

      //vendor_type

      if ($vendor_type == '' || $vendor_type == 'All') {

        //$query = $query." and  ID is not null";

      } else {

//        $query = $query . " and VendorType = '" . $vendor_type . "'";
        $query = $query . " and VendorType = ?";
      }

      //SR NO **

      if ($sr_no == '') {

        //$query = $query." and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . " and tblPCCostItem.SRNum = '" . $sr_no . "'";
        $query = $query . " and tblPCCostItem.SRNum = ?";
      }

      //USN **

      if ($usn == '') {
      }
      else {
        $query = $query . " and tblPCCostItem.UniversalServiceNumber = ?";
      }

      //PO Number **
      if ($po_no == '') {

        // $query = $query." and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . "  and tblPCCostItem.PONum LIKE '%" . $po_no . "%'";
        $query = $query . "  and tblPCCostItem.PONum LIKE ?";
      }

      //Vendor Name **
      if ($vendor_code == '') {

        //$query = $query." and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . "  and tblPCCostItem.VendorCode = '" . $vendor_code . "'";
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

//        $query = $query . "  and  tblPCCostItem.ID = '" . $cost_item_id . "'";
        $query = $query . "  and  tblPCCostItem.ID = ?";
      }

      //project no **
      if ($project_no == '') {

        //$query = $query." and  tblPCCostItem.ID is not null";

      } else {

//        $query = $query . "  and  tblPCCostItem.ProjectNum = '" . $project_no . "'";
        $query = $query . "  and  tblPCCostItem.ProjectNum = ?";
      }

      //supplier_circuit_id **
      if ($supplier_circuit_id == '') {

        // $query = $query." and  tblPCCostItem.ID is not null ";

      } else {

        // $query = $query."  and  tblPCCostItem.VendorCircuitID = '".$supplier_circuit_id."' ";
        //$query = $query."  and  tblPCCostItem.VendorCircuitID LIKE '%".$supplier_circuit_id."%'";
//        $query = $query . "  and  (tblPCCostItem.VendorCircuitID LIKE '%" . $supplier_circuit_id . "%' or tblPCCostItem.VendorDocNum  LIKE '%" . $supplier_circuit_id . "%')   ";
        $query = $query . "  and  (tblPCCostItem.VendorCircuitID LIKE ? or tblPCCostItem.VendorDocNum  LIKE ?)   ";
      }
 
      //jvillanueva PR Requester Department

        if ($pr_requester_department == '') {
        } else {
                $query = $query. " and tblStaffInfo.Department = ? ";
        }  
	

      //WO Num **
      if ($wo_num == '') {

        $query = $query . " and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER";
      } else {

//        $query = $query . "  and  tblPCCostItem.WONum = '" . $wo_num . "' ORDER BY $ORDERField $ORDER";
        $query = $query . "  and  tblPCCostItem.WONum = ? ORDER BY $ORDERField $ORDER";
      }
      

      /*if ( $max_rows > 0 ) {
          $query = $query . " LIMIT $max_rows";
      }*/
       

      //echo $query;


//      $result = mysqli_query($insightDBConn, $query);
		$stmt = mysqli_prepare($insightDBConn, $query);
		$paramTypes = "";
		$params = array();
		if ($cost_type == '' || $cost_type == 'All') {
		}
		else if ($cost_type == 'COS%') {
		}
		else if ($cost_type == 'NET%') {
		}
		else if ($cost_type == 'HR') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $cost_type;
		}
		if ($CostCat == '') {
		}
		else {
			if ($str_cost_type == "'HR'" &&  $CostCat == 'CONSULT') {
			}
			else {
				$paramTypes .= "s";
				$params[] = $CostCat;
			}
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
		if (isset($PRID) && !empty($PRID)) {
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
			$params[] = "%".$supplier_circuit_id."%";
			$paramTypes .= "s";
			$params[] = "%".$supplier_circuit_id."%";
		}
		if ($wo_num == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $wo_num;
		}
	  if ($pr_requester_department == '') {
		}
		else {
		    $paramTypes .= "s";
		    $params[] = $pr_requester_department;
		}
        $logger->debug("execute sql = $query");
        if (sizeof($params)) {
            mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
        }
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      
      $rowCount = mysqli_num_rows($result);
      $logger->debug("return size $rowCount");

      $matchCount = 0;
      if ( $rowCount > $threshold ) {
          echo '<script type="text/javascript">alert("Too many results found. Please narrow down your search criteria.");</script>';
          
      } else {
    
          //initialize $w in loop
          $w = 0;
          for ($t = 1; $t <= $rowCount; $t++) {
    
            $DBTrow = mysqli_fetch_row($result);
    
            $ID = $DBTrow[0] ?? "";
            //echo $ID;
            //echo "<br>";
            $SignedCo = $DBTrow[1] ?? "";
            $VendorCode = $DBTrow[2] ?? "";
            $ItemStatus = $DBTrow[3] ?? "";
            $Description = $DBTrow[4] ?? "";
            $CostType = $DBTrow[5] ?? "";
            $CostCat = $DBTrow[6] ?? "";
            $StartDate  = $DBTrow[7] ?? "";
            $EndDate  = $DBTrow[8] ?? "";
            $BillingPeriod = $DBTrow[9] ?? "";
            $USDAmount = $DBTrow[10] ?? "";
            $UOM = $DBTrow[11] ?? "";
            $UnitCost = $DBTrow[12] ?? "";
            $Currency = $DBTrow[13] ?? "";
            $PONum = $DBTrow[14] ?? "";
            $Quantity = $DBTrow[15] ?? "";
            $VendorCircuitID = $DBTrow[16] ?? "";
            $GLCode = $DBTrow[17] ?? "";
            $PrevID = $DBTrow[18] ?? "";
            $SRNum = $DBTrow[19] ?? "";
            $ProjectNum = $DBTrow[20] ?? "";
            $WoNum = $DBTrow[21] ?? "";
            $VendorDocNum = $DBTrow[22] ?? "";
    		$USN = $DBTrow[23] ?? "";
    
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
    
            //echo substr( $CostType, 0, 3)."  ".$UOM."<BR>";
    
            //rate
            $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
    
            $DBT1 = mysqli_query($insightDBConn, $SQL);
            $DBTrow_rate = mysqli_fetch_row($DBT1);
            $Rate = $DBTrow_rate[0] ?? '';
    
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
    
            // $sql_des = '';
            //MRC
    
            if ($UOM == "Month") {
              //echo "<br>";
              //echo "Inside if";
              //echo "<br>";
              //echo $UOM." ".$ID;
              //echo "<br>";
    
              $request_date = $search_year . "-" . $search_month . "-1";
    
    
    
              $sql_EndDate = "select * from tblPCCostItem where ID = '$ID' and (
            ((year(StartDate) = $search_year) &  (month(StartDate) = $search_month)) or
            ((year(EndDate) = $search_year) &  (month(EndDate) = $search_month)) or
            ((year(StartDate) = $search_year) & (year(EndDate) = $search_year) &   (month(StartDate) <=  $search_month) & (month(EndDate) >= $search_month)) or
            ((year(StartDate) < $search_year) & (year(EndDate) = $search_year) &    (month(EndDate) >= $search_month)) or
            ((year(StartDate) = $search_year) & (year(EndDate) > $search_year) &    (month(StartDate) <= $search_month))) and StartDate is not null and EndDate is not null and StartDate <> '0000-00-00' and EndDate <> '0000-00-00'";
    
              //echo " Before End Date <br>".$sql_EndDate."<br>";
                $logger->debug("sql_EndDate = $sql_EndDate");
              $DBT_EndDate = mysqli_query($insightDBConn, $sql_EndDate);
    
              $countDBT_EndDate = mysqli_num_rows($DBT_EndDate);
              //echo "Count " .$countDBT_EndDate."<br>";
    
              if ($countDBT_EndDate > 0) {
    
                //echo "After End Date ".$sql_EndDate." "."<br>";
    
                $sql_ConfirmDate = "select CostItemID, sum(ReceiveQty) from tblPCReceipts where CostItemId = '$ID' and ConfirmFlag = '1'  group by CostItemId";
    
                $DBT_ConfirmDate = mysqli_query($insightDBConn, $sql_ConfirmDate);
                $DBTrow_ConfirmDate = mysqli_fetch_row($DBT_ConfirmDate);
                $costitem_ID = $DBTrow_ConfirmDate[0] ?? "";
                //echo "After costitem_ID " . $costitem_ID."<br>";
                $ReceiveQty = $DBTrow_ConfirmDate[1] ?? 0;
    
                //$MRC_amount = number_format($Rate * $ReceiveQty * $UnitCost, 4);
                $MRC_amount = number_format((float)$Rate * (float)$ReceiveQty * (float)$UnitCost, 4);
                //$MRC_amount_local_curr = number_format($ReceiveQty * $UnitCost, 4);
                $MRC_amount_local_curr = number_format( (float)$ReceiveQty * (float)$UnitCost, 4);
    
                if ($MRC_amount == 0.0000) {
                  $MRC_amount = '';
                }
    
                if (isset($w)) {
                  $w = $w + 1;
                }
    
                if (($w % 2) == 0) {
                  $format = 'TEven';
                } else {
                  $format = 'TOdd';
                }
    
                if (isset($sql_des)) {
                  $sql_des = $sql_des . "," . $ID;
                } else {
                  $sql_des = $ID;
                }
                //echo "After sql_des " . $sql_des."<br>";
                //echo "After ID " . $ID."<br>";
    
                $NRC_amount = '';
                $NRC_amount_local_curr = '';
                
                $matchCount++;
    
          ?>
                <tr class=<?php echo $format ?>>
    
                  <td width=45>&nbsp;<a href="CostRequest_view.php?id=<?php echo $ID ?>" target="_blank"><?php echo $Prev . $ID ?></a></td>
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
                  <td>&nbsp;<?php echo $Currency ?></td>
                  <td>&nbsp;<?php echo $NRC_amount_local_curr ?></td>
                  <td>&nbsp;<?php if (isset($MRC_amount_local_curr) && !empty($MRC_amount_local_curr)) echo $MRC_amount_local_curr ?></td>
                  <td>&nbsp;<?php echo $NRC_amount ?></td>
                  <td>&nbsp;<?php if (isset($MRC_amount) && !empty($MRC_amount)) echo $MRC_amount; ?></td>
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
            }
    
            //NRC
    
            if ($UOM <> "Month") {
    
              //echo "<br>";
              //echo "Inside if";
              //echo "<br>";
              //echo $UOM." ".$ID;
              //echo "<br>";
    
    
              $sql_ConfirmDate = "select CostItemID, sum(ReceiveQty) from tblPCReceipts where CostItemId = '$ID' and ConfirmFlag = '1' and ((month(Confirmdate) = '" . $search_month . "' and year(ConfirmDate) = '" . $search_year . "')) group by CostItemId";
              //echo " Before confirm Date <br>".$sql_ConfirmDate."<br>";
              $DBT_ConfirmDate = mysqli_query($insightDBConn, $sql_ConfirmDate);
    
              if (mysqli_num_rows($DBT_ConfirmDate) > 0) {
    
                //echo " After confirm Date <br>".$sql_ConfirmDate."<br>";
                //echo $sql_ConfirmDate." "."<br>";;
                $DBTrow_ConfirmDate = mysqli_fetch_row($DBT_ConfirmDate);
                $costitem_ID = $DBTrow_ConfirmDate[0] ?? "";
                //echo "After costitem_ID1" . $costitem_ID."<br>";
                $ReceiveQty = $DBTrow_ConfirmDate[1] ?? "";
    
                $MRC_amount = '';
                $MRC_amount_local_curr = '';
                $NRC_amount = number_format($Rate * $UnitCost  * $ReceiveQty, 4);
                $NRC_amount_local_curr = number_format($UnitCost  * $ReceiveQty, 4);
    
                $w = $w + 1;
                if (($w % 2) == 0) {
                  $format = 'TEven';
                } else {
                  $format = 'TOdd';
                }
                if (isset($sql_des)) {
                  $sql_des = $sql_des . "," . $ID;
                } else {
                  $sql_des = $ID;
                }
                
                $matchCount++;
    
                //echo "After sql_des1" . $sql_des."<br>";
                //echo "After ID1" . $ID."<br>";
              ?>
                <tr class=<?php echo $format ?>>
                  <td width=45>&nbsp;<a href="CostRequest_view.php?id=<?php echo $ID ?>" target="_blank"><?php echo $Prev . $ID ?></a></td>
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
            }
          }
          ?>
          <tr><td colspan="4"> No. of Record(s): <?=$matchCount?> </td></tr>
      
      <?php 
          //End of For loop
          //EXPORT
    
          //$query = "select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum from tblPCCostItem where ID in (";
          //$sql_des = $ID;
          //echo $sql_des;
          $query = "SELECT ID, VendorCode, ItemStatus, PONum, VendorCircuitID, VendorDocNum, Description, CostType, BillingPeriod,
                  StartDate, EndDate, Currency, UnitCost * Quantity, UnitCost, UnitCost * Quantity as v1, UnitCost as v2, Quantity, UnitCost as v3,
                  SRNum, ProjectNum, WONum, CostCat, GLCode, SignedCo from tblPCCostItem where ID in (";
          $parts = explode(",", (string) $sql_des);
          $parts = array_unique($parts);
          $partsSize = sizeof($parts);
          $sql_des = implode(",", $parts);
          $query = $query . substr($sql_des, 0) . ")";
    
          //echo "My Q: " . $query;
          $logger->debug("sql_des = $sql_des");
          //if ($x == 100) {
          if ($sql_des != '') {
    
            $new_file_name = $attachment_location . "CostItem.xls";
            $filename = "CostItem.xls";
            $filename = $new_file_name;
            $file_hash = hash_file_name('encode',  $new_file_name);
    
            $fp = fopen($filename, "w");
            $logger->debug("query = $query");
            $res = mysqli_query($insightDBConn, $query);
            //echo "My Q: ".$query;
            $total_amount = 0;
            if ($res) {
              for ($t = 1; $t <= mysqli_num_rows($res); $t++) {
                $DBTrow = mysqli_fetch_array($res);
    
                $ID = $DBTrow[0] ?? "";
                $VendorName = $DBTrow[1] ?? "";
                $ItemStatus = $DBTrow[2] ?? "";
                $PONum = $DBTrow[3] ?? "";
                $VendorCircuitID = $DBTrow[4] ?? "";
                $VendorDocNum = $DBTrow[5] ?? "";
                $Description = $DBTrow[6] ?? "";
                $CostType = $DBTrow[7] ?? "";
                $BillingPeriod = $DBTrow[8] ?? "";
                $StartDate = $DBTrow[9] ?? "";
                $EndDate = $DBTrow[10] ?? "";
                $Currency = $DBTrow[11] ?? "";
                $NMCLocalCurrency = $DBTrow[12] ?? "";
                $MRCLocalCurrency = $DBTrow[13] ?? "";
                $NMCUSD = $DBTrow[14] ?? "";
                $MRCUSD = $DBTrow[15] ?? "";
                $Quantity = $DBTrow[16] ?? "";
                $UnitCost = $DBTrow[17] ?? "";
                $SRNum = $DBTrow[18] ?? "";
                $ProjectNum = $DBTrow[19] ?? "";
                $WONum = $DBTrow[20] ?? "";
                $CostCat = $DBTrow[21] ?? "";
                $GLCode = $DBTrow[22] ?? "";
                $SignedCo = $DBTrow[23] ?? "";
    
                $tran = $t;
              }
            }
            //echo $total_amount;
    
            $line = "";
            $comma = "";
            if ($res) {
              $row = mysqli_fetch_assoc($res);
              if ($row) {
                foreach ($row as $name => $value) {
    
                  $line .= $comma . '"' . str_replace('"', '""', $name) . '"';
                  $comma = ",";
                }
              }
            }
            $line .= "\n";
            fputs($fp, $line);
    
            // remove the result pointer back to the start
            if ($res) mysqli_data_seek($res, 0);
    
            // and loop through the actual data
    
            //$header = "Cost Item ID, Signed Co, Vendor Name, Item Status, Description, Cost Type, Cost Category, Billing Start Date, Billing end Date, Billing Type, USDAmount, UOM, Currency, UnitCost"."\n";
    
            $header = "Cost Item ID\tVendor Name\tItem Status\tPONum\tVendor Circuit ID\tVendor Order Ref\tDescription\tCost Type\tBilling Type\tBilling Start Date\tBilling End Date\tCurrency\tNRC Local Currency Amount\tMRC Local Currency Amount\tNRC USD Amount\tMRC USD Amount\tQuantity\tUnitCost\tSRNum\tService ID\tProjectNum\tWONum\tItem Category\tGLCode\tSignedCo" . "\n\n\n";
    
            fputs($fp, $header);
    
            $w = 1;
            if ($res) {
              while ($row = mysqli_fetch_assoc($res)) {
    
                $line = "";
                $comma = "";
                foreach ($row as $value) {
    
                  // UOM
                  if ($w == 1) {
                    $SQL_co = "select UOM, UniversalServiceNumber FROM tblPCCostItem where ID  = '$value' ";
                    $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
                    $UOM = $DBTrow_max_bpmt[0] ?? "";
    				$USN = $DBTrow_max_bpmt[1] ?? "";
                    $ID = $value;
                  }
    
                  // Vendor Name
                  if ($w == 2) {
                    $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$value' ";
                    $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
                    $value = $DBTrow_max_bpmt[0] ?? "";
                  }
    
                  // Cost Type
                  if ($w == 8) {
                    $SQL_co = " select description from tblGenericCode where CodeValue = '$value' and CodeType = 'CostType'";
                    $DBT1 = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow = mysqli_fetch_row($DBT1);
                    $description = $DBTrow[0] ?? "";
                    $value = $description;
                    $item_costtype = $value;
                    //echo $item_costtype;
                  }
    
                  //Currency
                  if ($w == 12) {
                    $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$value' and CurrencyTo = 'USD'";
                    $DBT1 = mysqli_query($insightDBConn, $SQL);
                    $DBTrow_rate = mysqli_fetch_row($DBT1);
                    $Rate = $DBTrow_rate[0] ?? "";
    
                    //echo $Rate;
    
                    if ($UOM == 'MM') {
                      $sql_ConfirmDate = "select CostItemID, sum(ReceiveQty) from tblPCReceipts where CostItemId = '$ID' and ConfirmFlag = '1'  group by CostItemId";
                      $DBT_ConfirmDate = mysqli_query($insightDBConn, $sql_ConfirmDate);
                      $DBTrow_ConfirmDate = mysqli_fetch_row($DBT_ConfirmDate);
                      $costitem_ID = $DBTrow_ConfirmDate[0] ?? "";
                      $ReceiveQty = $DBTrow_ConfirmDate[1] ?? "";
    
                      //Unit Cost
                      $SQL_co = "select UnitCost  FROM tblPCCostItem where ID  = '$ID' ";
                      $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
                      $UnitCost = $DBTrow_max_bpmt[0] ?? "";
    
                      //echo $ID." MRC ".$Rate." ".$UnitCost." ".$ReceiveQty."<br>";
    
                      $MRC_amount = number_format((float)$Rate * (float)$ReceiveQty * (float)$UnitCost, 4);
                      $MRC_amount_local_curr = number_format((float)$ReceiveQty * (float)$UnitCost, 4);
                      $NRC_amount = '';
                      $NRC_amount_local_curr = '';
                    } else {
                      $sql_ConfirmDate = "select CostItemID, sum(ReceiveQty) from tblPCReceipts where CostItemId = '$ID' and ConfirmFlag = '1' and ((month(Confirmdate) = '" . $search_month . "' and year(ConfirmDate) = '" . $search_year . "')) group by CostItemId";
    
                      //Unit Cost
                      $SQL_co = "select UnitCost  FROM tblPCCostItem where ID  = '$ID' ";
                      $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
                      $UnitCost = $DBTrow_max_bpmt[0] ?? "";
                      //echo $ID." NRC ".$Rate." ".$UnitCost." ".$ReceiveQty."<br>";
    
                      $DBT_ConfirmDate = mysqli_query($insightDBConn, $sql_ConfirmDate);
                      $DBTrow_ConfirmDate = mysqli_fetch_row($DBT_ConfirmDate);
                      $costitem_ID = $DBTrow_ConfirmDate[0] ?? "";
                      $ReceiveQty = $DBTrow_ConfirmDate[1] ?? "";
    
                      $MRC_amount = '';
                      $MRC_amount_local_curr = '';
                      $NRC_amount = number_format((float)$Rate * (float)$UnitCost * (float)$ReceiveQty, 4);
                      $NRC_amount_local_curr = number_format((float)$UnitCost * (float)$ReceiveQty, 4);
                    }
                  }
    
                  //CostCategory Description
                  if ($w == 22) {
                    $SQL_co = "select description from tblGenericCode where CodeValue = '$value' and CodeType = 'CostCat'";
                    $DBT1 = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow = mysqli_fetch_row($DBT1);
                    $description = $DBTrow[0] ?? "";
                    $value = $description;
                  }
    
                  //Billing Period
                  if ($w == 9) {
                    $SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$value'";
                    $DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow_bill = mysqli_fetch_row($DBT1_bill);
                    $value = $DBTrow_bill[0] ?? "";
                  }
    
                  //$NRC_amount_local_curr   (13)
    
                  if ($w == 13) {
    
                    //echo $item_costtype." ".$UOM." ".number_format($value , 2);
                    // if ((substr($item_costtype, 0, 3) == 'NET' || substr($item_costtype, 0, 3) == 'COS') && ($UOM == 'MM')) {
                    //   $value = '';
                    // } else {
                    //   $value = $NRC_amount_local_curr;
                    // }
                    $value = $NRC_amount_local_curr;
                    //echo $value;
                  }
    
                  //$MRC_amount_local_curr   (14)
    
                  if ($w == 14) {
                    // if ((substr($item_costtype, 0, 3) == 'NET' || substr($item_costtype, 0, 3) == 'COS') && ($UOM == 'MM')) {
                    //   $value = $MRC_amount_local_curr;
                    // } else {
                    //   $value = '';
                    // }
                    $value = $MRC_amount_local_curr;
                  }
    
                  //$NRC_amount  (15)
                  if ($w == 15) {
                    // if ((substr($item_costtype, 0, 3) == 'NET' || substr($item_costtype, 0, 3) == 'COS') && ($UOM == 'MM')) {
                    //   $value = '';
                    // } else {
                    //   $value = $NRC_amount;
                    // }
                    $value = $NRC_amount;
                  }
    
                  //$MRC_amount (16)
                  if ($w == 16) {
                    // if ((substr($item_costtype, 0, 3) == 'NET' || substr($item_costtype, 0, 3) == 'COS') && ($UOM == 'MM')) {
                    //   $value = $MRC_amount;
                    // } else {
                    //   $value = '';
                    // }
                    $value = $MRC_amount;
                  }
    
                  if ($w == 20) {
    				  $line .= $comma . '"' . str_replace('"', '""', $USN) . '"';
                  }
    
                  //signed co
                  if ($w == 24) {
                    $SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$value' ";
                    $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                    $CoName = $DBTrow_signedco[0] ?? "";
                    $Branch = $DBTrow_signedco[1] ?? "";
                    if ($Branch != '' && $value == '15') {
                      $Branch = "- " . $Branch;
                    }
    
                    if ($Branch != '' && $value == '19') {
                      $Branch = " - " . $Branch;
                    }
                    $value = $CoName . "" . $Branch;
                  }
    
                  $line .= $comma . '"' . str_replace('"', '""', $value) . '"';
                  $comma = "\t";
    
                  //echo $w." ".$value."<br>";
    
                  if ($w == 24) {
                    $w = 0;
                  }
                  $w = $w + 1;
                }
    
                $line .= "\n";
                fputs($fp, $line);
                //echo $line."<br>";
              }
            }
    
            $t = $t - 1;
    
            fputs($fp, "\n\nTotal Cost Items Export : " . $t);
            //echo 'T,'.$t.','.$total_amount."<br>";
    
            fclose($fp);
            ?>
            <!--<p><a href="CostItem.xls" target="_blank">Export File</a></p>-->
            <p>
              <a href="javascript:openWindow1('<?php
                                                $open_file_url = $pct_common_url . "/open_file.php";
                                                $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash;
                                                echo $file_loc ?>', 800, 500, 'yes')">
                Export File
              </a>
            </p>
          <?php
          }
      }
          ?>
    </table>
    <script type="text/javascript">
        // When this results page finishes loading, talk to the top frame and hide the loading dialog
        if (window.parent && window.parent.frames['topFrame']) {
            var topFrameDoc = window.parent.frames['topFrame'].document;
            var overlay = topFrameDoc.getElementById('loadingOverlay');
            if (overlay) {
                overlay.style.display = 'none';
            }
        }
    </script>
