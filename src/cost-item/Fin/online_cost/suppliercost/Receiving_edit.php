<?php
// File holder Joan @ 25 Jul 2013 Task# 18586	
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20200925]
      Last Modified by [Felix]
      ==============================================================================================

*/
//session_start();
$ID = $_GET["id"];
$change_ponum = $_POST["change_ponum"] ?? "";
$_SESSION["ID_1"] = $ID; //create session id in cache for saving data use

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include("handshakeEpicorOrSAP.php");  // #18586
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php"); //download attachment with encode
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;;
//Attachment encode variable
//$upload_path = "/Fin/online_cost/suppliercost/upload/";
$upload_loc = "/upload/";
$open_file_url = $pct_common_url . "/open_file.php";

//Prevent XSS attack 
if (!is_numeric($ID)) {
  header('HTTP/1.1 400 Bad Request', true, 400);
  exit();
}

//$_SESSION["ID_1"] = "abc";
//start
global $insightDBConn;
$Receiving_period_from_date = "";
$Receiving_period_to_date = "";

$my_csrf_token = csrfToken();
	
$logSql = "Select * from tblPCEventLog where LevelInd='CostItem' and ReferenceID='$ID' order by ID asc";
$logResult = mysqli_query($insightDBConn, $logSql);
$logArr = array();
while ($logRow = mysqli_fetch_assoc($logResult)) {
  $logArr[] = $logRow;
}

//get PCReceipt Log
//LOG
$logSql_rec = "Select * from tblPCReceipts where CostItemID ='$ID'  and ConfirmFlag = 1 order by ID asc";
$logResult_rec = mysqli_query($insightDBConn, $logSql_rec);
$logArr_rec = array();

$w = 0;
while ($logRow_rec = mysqli_fetch_assoc($logResult_rec)) {
  $logArr_rec[] = $logRow_rec;
  $w = $w + 1;
}

//echo $logSql_rec;

//calculate total quantity receive
$total_quantity ??= 0;
if ($logArr_rec) {
  $total_quantity = 0;
  foreach ($logArr_rec as $row_rec) {
    $total_quantity = $total_quantity + $row_rec['ReceiveQty'];
  }
}
// echo $total_quantity;

//4181
$SQL_co = "Select count(*) as Event_log_4181 from tblPCEventLog where LevelInd='CostItem' and ReferenceID='$ID' and DocType ='DNOTE' order by ID asc";
$DBT1_order = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_order = mysqli_fetch_row($DBT1_order);
$Event_log_4181 = $DBTrow_order[0] ?? '';

$SQL = "select ID, ReqDetailID, BudgetItemID, SignedCo, PrevID, VendorType, VendorCode, SRNum, ProjectNum, CostType, CostCat, CostSubcat, ReachCost, POFlag, PONum, POLineNum, LISPONum, PODate, VendorContact, ItemCode, Description, UOM, Currency, UnitCost, Quantity, USDAmount, USDMonthlyCost, EvergreenFlag, BillingPeriod, TermNoticeDay, ReadyDate, StartDate, EndDate, PopID, AendAddr, BendAddr, GLCode, CCC, WONum, FirstReceiveQty, TotalReceiveQty, FirstReceiveDate, NextReceiveDate, VendorDocNum, VendorCircuitID, ItemStatus, OccupyFlag, RequestUser, CreateUser, CreateDate, LastUpdUser, LastUpdDate, Nomenclate, PCCWGServiceID,
       Make, ModelNum, PartNum, SerialNum, PrevID_TermDate, TermDate, RecvStartDate, RecvEndDate, UniversalServiceNumber from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row($DBT1);

$Cost_ID = $DBTrow[0];
$ReqDetailID  = $DBTrow[1];
$BudgetItemID = $DBTrow[2];
$SignedCo = $DBTrow[3];
$PrevID = $DBTrow[4];
$VendorType = $DBTrow[5];
$VendorCode = $DBTrow[6];
$SRNum = $DBTrow[7];
$ProjectNum = $DBTrow[8];
$CostType = $DBTrow[9];
$CostTypeCode = $DBTrow[9];
$CostCat = $DBTrow[10];
$CostCatCode = $DBTrow[10];
$CostSubcat = $DBTrow[11];
$CostSubcatCode = $DBTrow[11];
$ReachCost  = $DBTrow[12];
$POFlag  = $DBTrow[13];
$PONum = $DBTrow[14];
$POLineNum = $DBTrow[15];
$LISPONum = $DBTrow[16];
$PODate = $DBTrow[17];
$VendorContact = $DBTrow[18];
$ItemCode = $DBTrow[19];
$Description = $DBTrow[20];
$UOM = $DBTrow[21];
$Currency = $DBTrow[22];
$UnitCost = $DBTrow[23];
$Quantity = $DBTrow[24];
$USDAmount = $DBTrow[25];
$USDMonthlyCost  = $DBTrow[26];
$EvergreenFlag = $DBTrow[27];
$BillingPeriod = $DBTrow[28];
$TermNoticeDay = $DBTrow[29];
$ReadyDate = $DBTrow[30];
$StartDate = $DBTrow[31];
$EndDate  = $DBTrow[32];
$PopID  = $DBTrow[33];
$AendAddrID = $DBTrow[34];
$BendAddrID = $DBTrow[35];
$GLCode = $DBTrow[36];
$CCC = $DBTrow[37];
$WONum = $DBTrow[38];
$FirstReceiveQty = $DBTrow[39];
$TotalReceiveQty = $DBTrow[40];
$FirstReceiveDate = $DBTrow[41];
$NextReceiveDate = $DBTrow[42];
$VendorDocNum = $DBTrow[43];
$VendorCircuitID = $DBTrow[44];
$ItemStatus = $DBTrow[45];
$OccupyFlag = $DBTrow[46];
$RequestUser = $DBTrow[47];
$CreateUser = $DBTrow[48];
$CreateDate = $DBTrow[49];
$LastUpdUser = $DBTrow[50];
$LastUpdDate = $DBTrow[51];
$Nomenclate = $DBTrow[52];
$PCCWGServiceID =  $DBTrow[53];
$PR_Make = $DBTrow[54];
$PR_ModelNum = $DBTrow[55];
$PR_PartNum = $DBTrow[56];
$Serial_Num = $DBTrow[57];
$PrevID_TermDate = $DBTrow[58];
$TermDate = $DBTrow[59];
$RecvStartDate = $DBTrow[60];
$RecvEndDate = $DBTrow[61];
$USN = $DBTrow[62];
$CostItem_ReqDetailID =  $ReqDetailID;

//echo  $ReqDetailID;
//get Action Type
$SQL_co      = "select description from tblGenericCode where CodeType = 'ActionCode' and CodeValue = (select OrderType from  tblPCReqDetail where ID = '$ReqDetailID')";

$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$ActionType = $DBTrow_signedco[0] ?? '';

$sql_count = "Select count(*) from tblVendorAttr where VendorID IN 
(Select ID from tblVendor where EpicorCode = '$VendorCode') and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
$DBT1_max_id = mysqli_query($insightDBConn, $sql_count);
$DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
$vip_count = $DBTrow_2[0] ?? '';

//echo $ActionType;

//echo substr($CostType, 0, 3)." ".$UOM." ".$ItemStatus;
//Active MM COST NET 
//if (( (  substr( $CostType, 0, 3) == 'NET'  || substr( $CostType, 0, 3) == 'COS' || substr( $CostType, 0, 3) == 'IT')  && ($ItemCode == 'MRC') && ( $ItemStatus == 'Active')) || ($total_quantity  >= $Quantity)){
$logger->debug("ItemCode = $ItemCode, ItemStatus = $ItemStatus, total_quantity = $total_quantity, Quantity = $Quantity");
if ((($ItemCode == 'MRC') && ($ItemStatus == 'Active')) || (floatval($total_quantity) + 0.00001 >= floatval($Quantity))) {

  //$redirect_url = "Location: CostRequest_view.php?id=".$ID."";
  //header($redirect_url);
  //view mode only
  //LOG
  $logSql = "Select * from tblPCEventLog where LevelInd='CostItem' and ReferenceID='$ID' order by ID asc";
  $logResult = mysqli_query($insightDBConn, $logSql);
  $logArr = array();
  while ($logRow = mysqli_fetch_assoc($logResult)) {
    $logArr[] = $logRow;
  }

  //get PCReceipt Log
  //LOG
  $logSql_rec = "Select * from tblPCReceipts where CostItemID ='$ID'  and ConfirmFlag = 1 order by ID asc";
  $logResult_rec = mysqli_query($insightDBConn, $logSql_rec);
  $logArr_rec = array();
  while ($logRow_rec = mysqli_fetch_assoc($logResult_rec)) {
    $logArr_rec[] = $logRow_rec;
  }

  //CreatUser
  $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$CreateUser'";
  $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
  $first_name = $DBTrow_signedco[0] ?? '';
  $second_name = $DBTrow_signedco[1] ?? '';
  $nick_name = $DBTrow_signedco[2] ?? '';

  $CreateUser = $second_name . " " . $first_name . " " . $nick_name;


  //LastUpdUser
  $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$LastUpdUser'";
  $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
  $first_name = $DBTrow_signedco[0] ?? '';
  $second_name = $DBTrow_signedco[1] ?? '';
  $nick_name = $DBTrow_signedco[2] ?? '';

  $LastUpdUser = $second_name . " " . $first_name . " " . $nick_name;

  //RequestUser
  $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
  $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
  $first_name = $DBTrow_signedco[0] ?? '';
  $second_name = $DBTrow_signedco[1] ?? '';
  $nick_name = $DBTrow_signedco[2] ?? '';

  $RequestUser = $second_name . " " . $first_name . " " . $nick_name;
  //echo  $FirstReceiveDate_day."-". $FirstReceiveDate_month."-".$FirstReceiveDate_year;

  //signed co 
  // $SQL_co = "select CoName from tblRegisteredCo where Active=1 and ID = '$SignedCo' ";
  //$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  //$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
  //$SignedCo = $DBTrow_signedco[0] ?? '';

  $SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
  $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
  $CoName  = $DBTrow_signedco[0] ?? '';
  $branch  = $DBTrow_signedco[1] ?? '';

  if ($branch != '') {
    $branch = " - " . $branch;
  }

  $SignedCo = $CoName . " " . $branch;

  if ($POFlag == '0') {
    $POFlag = 'No';
  } else {
    $POFlag = 'Yes';
  }


  if ($SRNum == '0') {
    $SRNum = '';
  }
  $Prev = "";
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
  //echo $LastUpdDate;	

  $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
  $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
  $co_name = $DBTrow_max_bpmt[0] ?? '';

  //ReachCost Description
  $SQL_co = "select description from tblGenericCode where CodeValue = '$ReachCost' and CodeType = 'ReachCost'";
  $DBT1 = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow = mysqli_fetch_row($DBT1);
  $description = $DBTrow[0] ?? '';
  $ReachCost = $description;

  //CostType Description
  $SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
  $DBT1 = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow = mysqli_fetch_row($DBT1);
  $description = $DBTrow[0] ?? '';
  $CostType = $description;

  //CostCategory Description  
  $SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
  $DBT1 = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow = mysqli_fetch_row($DBT1);
  $description = $DBTrow[0] ?? '';
  $CostCat = $description;

  //CostSubCategory Description
  $SQL_co = "select description from tblGenericCode where CodeValue = '$CostSubcat' and CodeType = 'Costsubcat'";
  $DBT1 = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow = mysqli_fetch_row($DBT1);
  $description = $DBTrow[0] ?? '';
  $CostSubcat = $description;

  // Vendor Type	
  $SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'VendorType' and CodeValue = '$VendorType'";
  $DBT1 = mysqli_query($insightDBConn, $SQL);
  $DBTrow = mysqli_fetch_row($DBT1);
  $VendorType = $DBTrow[0] ?? '';

  //UOM
  $SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
  $DBT1 = mysqli_query($insightDBConn, $SQL);
  $DBTrow = mysqli_fetch_row($DBT1);
  $UOM = $DBTrow[0] ?? '';

  //Billing Period 
  $SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
  $DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_bill = mysqli_fetch_row($DBT1_bill);
  $BillingPeriod = $DBTrow_bill[0] ?? '';

  if ($EndDate == '0000-00-00') {
    $EndDate = '';
  }

  if ($ReadyDate <> '') {
    $ReadyDate_day = str_replace('"', '', date("d", strtotime($ReadyDate)));
    $ReadyDate_month = str_replace('"', '', date("M", strtotime($ReadyDate)));
    $ReadyDate_year = str_replace('"', '', date("y", strtotime($ReadyDate)));
    $ReadyDate = $ReadyDate_day . "-" . $ReadyDate_month . "-" . "20" . $ReadyDate_year;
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
    $EndDate = $EndDate_day . "-" . $EndDate_month . "-" . "20" . $EndDate_year;
  }

  if ($RecvStartDate <> '') {
    $RecvStartDate_day = str_replace('"', '', date("d", strtotime($RecvStartDate)));
    $RecvStartDate_month = str_replace('"', '', date("M", strtotime($RecvStartDate)));
    $RecvStartDate_year = str_replace('"', '', date("y", strtotime($RecvStartDate)));
    $RecvStartDate = $RecvStartDate_day . "-" . $RecvStartDate_month . "-" . "20" . $RecvStartDate_year;
  }

  if ($RecvEndDate <> '') {
    $RecvEndDate_day = str_replace('"', '', date("d", strtotime($RecvEndDate)));
    $RecvEndDate_month = str_replace('"', '', date("M", strtotime($RecvEndDate)));
    $RecvEndDate_year = str_replace('"', '', date("y", strtotime($RecvEndDate)));
    $RecvEndDate = $RecvEndDate_day . "-" . $RecvEndDate_month . "-" . "20" . $RecvEndDate_year;
  }

  if ($PrevID_TermDate <> '') {
    $PrevID_TermDate_day = str_replace('"', '', date("d", strtotime($PrevID_TermDate)));
    $PrevID_TermDate_month = str_replace('"', '', date("M", strtotime($PrevID_TermDate)));
    $PrevID_TermDate_year = str_replace('"', '', date("y", strtotime($PrevID_TermDate)));
    $PrevID_TermDate = $PrevID_TermDate_day . "-" . $PrevID_TermDate_month . "-" . "20" . $PrevID_TermDate_year;
  }

  if ($FirstReceiveDate <> '') {
    $FirstReceiveDate_day = date("d", strtotime($FirstReceiveDate));
    $FirstReceiveDate_month = date("M", strtotime($FirstReceiveDate));
    $FirstReceiveDate_year = date("y", strtotime($FirstReceiveDate));
  }

  if ($CreateDate <> '' && $CreateDate != '0000-00-00 00:00:00') {
    $CreateDate_day = str_replace('"', '', date("d", strtotime($CreateDate)));
    $CreateDate_month = str_replace('"', '', date("M", strtotime($CreateDate)));
    $CreateDate_year = str_replace('"', '', date("y", strtotime($CreateDate)));
    $CreateDate_1 = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($CreateDate, strrpos($CreateDate, " "));
  } else {
    $CreateDate_1 = '';
  }

  if ($LastUpdDate <> '' && $LastUpdDate != '0000-00-00 00:00:00') {
    $LastUpdDate_day = str_replace('"', '', date("d", strtotime($LastUpdDate)));
    $LastUpdDate_month = str_replace('"', '', date("M", strtotime($LastUpdDate)));
    $LastUpdDate_year = str_replace('"', '', date("y", strtotime($LastUpdDate)));
    $LastUpdDate_1 = $LastUpdDate_day . "-" . $LastUpdDate_month . "-" . "20" . $LastUpdDate_year . " " . substr($LastUpdDate, strrpos($LastUpdDate, " "));
  } else {
    $LastUpdDate_1 = '';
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

  //GET PR NO
  $SQL_co = "select ReqID, LineNum, OrderType from tblPCReqDetail where ID = '$ReqDetailID' ";
  $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
  $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
  $ReqID = $DBTrow_signedco[0] ?? '';
  $LineNum = $DBTrow_signedco[1] ?? '';
  $OrderType = $DBTrow_signedco[2] ?? '';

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

  //rate
  $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
  $DBT1 = mysqli_query($insightDBConn, $SQL);
  $DBTrow_rate = mysqli_fetch_row($DBT1);
  $Rate = $DBTrow_rate[0] ?? '';

  // make description
  $SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Make' and ActiveFlag = '1' and CodeValue  = '$PR_Make'";
  $DBT1 = mysqli_query($insightDBConn, $SQL);
  $DBTrow_rate = mysqli_fetch_row($DBT1);
  $PR_Make_desc = $DBTrow_rate[0] ?? '';

  if ($CostTypeCode == 'SGA' && $CostCatCode == 'AGENT' && $CostSubcatCode == 'AGENT') {
?>
    <HTML>

    <HEAD>
      <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
      <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">

      <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
        function openWindow1(file, width, height, scroll) {
          temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
          window.open(file, '', temp);
        }

        self.moveTo(0, 0);
        self.resizeTo(screen.availWidth, screen.availHeight);
      </script>
      <style type="text/css">
        .style1 {
          color: #FF0000
        }

        body {
          margin-left: 0px;
          margin-top: 0px;
        }
      </style>
    </head>

    <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
	  <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
      <table width="1000" border="0" cellspacing="0" cellpadding="0">

        <tr>
          <td class="TContent">
            <table width="980" border="0" cellspacing="0" cellpadding="0">
              <tr class="THeader">
                <td height="41">Cost Item </td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
              </tr>
              <tr>
                <td width="187" height="40">Cost Item ID :</td>
                <td width="338" height="40">
                  <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
                </td>
                <td height="38">Create User : </td>
                <td width="255" height="38"> <?php echo $CreateUser ?> </td>
                <?php $date = date("Y-m-d H:i:s"); ?>
              </tr>

              <tr>
                <td width="187" height="40">Status : </td>
                <td width="338" height="40"><?php echo $ItemStatus ?></td>
                <td width="222" height="38">Create Date : </td>
                <td height="38"><?php echo $CreateDate_1 ?></td>
              </tr>
              <tr>
                <td height="42">Signed Company : </td>
                <td height="42"><?php echo $SignedCo ?></td>
                <td width="222" height="41">Last Update User : </td>
                <td height="41"><?php echo $LastUpdUser ?> </td>
              </tr>
              <tr>
                <td width="187" height="42">Vendor Type : </td>
                <td width="338" height="42">
                  <?php echo $VendorType ?></td>
                <td height="41">Last Update Date : </td>
                <td height="41"><?php echo $LastUpdDate_1 ?> </td>
              </tr>
              <tr>
                <td height="42">Vendor : </td>
                <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
                <td height="31">Old Cost Item :</td>
                <td height="31"><?php echo  $PrevID  ?></td>
              </tr>
              <tr>
                <td height="40">PR : </td>
                <td height="42"><?php echo $ReqDetailID ?></td>
                <td height="31">Requester : </td>
                <td height="31"><?php echo  $RequestUser ?></td>
              </tr>
              <tr>
                <td height="40">Action Type : </td>
                <td height="42"><?php echo $ActionType ?></td>
                <td height="31">&nbsp;</td>
                <td height="31">&nbsp;</td>
              </tr>


              <tr>
                <td height="25" colspan="4">
                  <hr noshade size="1">
                </td>
              </tr>
              <tr>
                <td>Cost Type : </tD>
                <tD><?php echo $CostType ?></td>
                <td height="32">Issue PO : </td>
                <td height="32"><?php echo $POFlag ?></td>
              </tr>
              <tr>
                <td>Item Category : </tD>
                <tD><?php echo $CostCat ?></td>
                <td height="33">PO Number :</td>
                <td height="33"><?php echo $PONum ?></td>
              </tr>
              <tr>
                <td width="187">Item Sub Category :</td>
                <td width="338"><?php echo $CostSubcat ?> </td>
                <td height="55">PO Item Number :</td>
                <td height="55"><?php echo  $POLineNum ?></td>
              </tr>
              <tr>
                <td height="55">Reach Cost Type : </td>
                <td height="55"><?php echo $ReachCost  ?></td>
                <td height="55">PO Date : </td>
                <td height="55"><?php echo  $PODate ?></td>
              </tr>
              <tr>
                <td height="48">SR Number :</td>
                <td height="48"><?php echo   $SRNum ?></td>
                <td height="48">LIS PO Number :</td>
                <td height="48"><?php echo $LISPONum  ?></td>
              </tr>
              <tr>
                <td height="48">Service ID :</td>
                <td colspan="3" height="48"><?php echo $USN ?></td>
              </tr>
              <tr>
                <td height="45">Project Number :</td>
                <td height="45"><?php echo $ProjectNum ?></td>
                <td height="45">Vendor Contact Name : </td>
                <td height="45"><?php echo $VendorContact  ?></td>
              </tr>
              <tr>
                <td height="45">PopID : </td>
                <td height="45"><?php echo $PopID ?></td>
                <td height="52">Billing Type :</td>
                <td height="52"><?php echo $BillingPeriod   ?>
              </tr>
              <tr>
                <td height="52">GL Account Code :</td>
                <td height="52"><?php echo $GLCode ?></td>
                <td height="52" valign="middle">Termination Notice (days) :</td>
                <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
              </tr>
              <tr>
                <td height="52">CCC :</td>
                <td height="52"><?php echo $CCC ?></td>
                <td height="48">Currency :</td>
                <td height="48"><?php echo $Currency   ?>
              </tr>
              <tr>
                <td height="48">WO# :</td>
                <td height="48"><?php echo $WONum ?></td>
                <td height="55" valign="middle">Unit Cost :</td>
                <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
              </tr>
              <tr>
                <td height="55">Description : </td>
                <td height="55">
                  <table width="338" height="46" border="0">
                    <tr>
                      <td width="332"><?php echo $Description ?></td>
                    </tr>
                  </table>
                </td>
                <td height="50" valign="middle">Qty :</td>
                <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
              </tr>
              <tr>
                <td height="50"> A end Address :</td>
                <td height="50"><?php echo $AendAddrID  ?>

                <td height="57" valign="middle">Total Amount :</td>
                <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
              </tr>
              <tr>
                <td height="57">B end Address :</td>
                <td height="57"><?php echo $BendAddrID  ?>

                <td height="40">Total Amount (USD) :</td>
                <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4) ?></td>
              </tr>
              <tr>
                <td height="57">Make : </td>
                <td height="57"><?php echo  $PR_Make_desc  ?>
                <td height="40">Model No: </td>
                <td height="40"><?php echo $PR_ModelNum  ?></td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57"><?php echo $PR_PartNum  ?>
                <td height="40">Serial No : </td>
                <td height="40"><?php echo  $Serial_Num ?></td>
              </tr>

              <tr>
                <td height="19" colspan="4">
                  <table width="982" border=0 cellpadding="0" cellspacing="1" class=table>
                    <tr class='THeader'>
                      <td height="23" align=left valing="top">
                        <table border=0 cellpadding="0" cellspacing="1" class=table width="1000">
                          <tr class='THeader'>
                            <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                          </tr>
                          <tr bgcolor="#999999">
                            <td height="23" align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>ID</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>File Attachment </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create Date</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create User</font>
                                </strong></div>
                            </td>
                          </tr>
                          <?php

                          $i = 1;
                          if ($logArr) {
                            foreach ($logArr as $row) {
                              $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                              $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                              $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                              $first_name = $DBTrow_signedco[0] ?? '';
                              $second_name = $DBTrow_signedco[1] ?? '';
                              $nick_name = $DBTrow_signedco[2] ?? '';
                              $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                              $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                              $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                              $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                              $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));


                          ?>
                              <tr class=TEven>
                                <td height="23" align=left valing="top"><?php echo $i ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php                         //modified by karen 2009-11-20 #3574

                                                            //php echo $row['DocType'] 

                                                            $tmpDocType = $row['DocType'];
                                                            $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                            $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                            $doctype_row = mysqli_fetch_object($doctype_res);
                                                            echo $doctype_row->Description;
                                                            ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $row['Description'] ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                              $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                              $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                              $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                              echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogDate_1 ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogUser ?>
                                  <div align="left"></div>
                                </td>
                              </tr>
                          <?php

                              $i = $i + 1;
                            }
                          } ?>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19" colspan="4">
                  <table border=0 cellpadding="0" cellspacing="1" class=table width="1000">
                    <tr class='THeader'>
                      <td height="23" colspan="9" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                    </tr>
                    <tr bgcolor="#999999">
                      <td width="6%" height="23" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>ID</font>
                          </strong></div>
                      </td>
                      <td width="12%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Receive Date </font>
                          </strong></div>
                      </td>
                      <td width="17%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Confirm Date </font>
                          </strong></div>
                      </td>
                      <td width="13%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receive Qty </font>
                          </strong></div>
                      </td>
                      <td width="12%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receiving From</font>
                          </strong></div>
                      </td>
                      <td width="15%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receiving To</font>
                          </strong></div>
                      </td>
                      <td width="15%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create Date</font>
                          </strong></div>
                      </td>
                      <td width="10%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create User</font>
                          </strong></div>
                      </td>
                    </tr>
                    <?php

                    $i = 1;
                    if ($logArr_rec) {
                      foreach ($logArr_rec as $row_rec) {

                        if ($row_rec['ReceiveQty'] >= 0) {

                          $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                          $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                          $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                          $first_name = $DBTrow_signedco[0] ?? '';
                          $second_name = $DBTrow_signedco[1] ?? '';
                          $nick_name = $DBTrow_signedco[2] ?? '';
                          $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;


                          if ($row_rec['ReceiveDate'] <> '') {
                            $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                          }

                          if ($row_rec['ConfirmDate']  <> '') {
                            $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                          }


                          if ($row_rec['DateFrom']  <> '') {
                            $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                            $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                            $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                            $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                          }

                          if ($row_rec['DateTo']  <> '') {
                            $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                            $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                            $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                            $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                          }

                          if ($row_rec['CreateDate']  <> '') {
                            $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                            $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                            $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                            $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                          }


                    ?>
                          <tr class=TEven>
                            <td height="23" align=left valing="top">
                              <div align="center"><?php echo $i ?></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $ReceiveDate ?></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $ConfirmDate ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $DateFrom ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $DateTo ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><?php echo $CreateDate ?></div>
                            </td>
                            <td align=left valing="top"><?php echo $ReceiveUser ?></td>
                          </tr>
                    <?php
                          $i = $i + 1;
                        }
                      }
                    } ?>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Actual Delivery Date </td>
                <td><?php echo $ReadyDate; ?> </td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="32">Vendor Billing Start Date </td>
                <td><?php echo $StartDate; ?> </td>
                <td height="32">&nbsp;</td>
                <td height="32">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Billing Stop Date</td>
                <td><?php echo $EndDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Actual Term. Date</td>
                <td><?php echo $TermDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Order Ref. Number </td>
                <td><?php echo $VendorDocNum ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Circuit ID </td>
                <td><?php echo $VendorCircuitID ?></td>
                <?php if ($ItemCode == 'MRC' && $OrderType == 'RENEW') { ?>
                  <td height="19">Receiving Start Date</td>
                  <td height="19"><?php echo $RecvStartDate; ?></td>
                <?php } else { ?>
                  <td height="19">&nbsp;</td>
                  <td height="19">&nbsp;</td>
                <?php } ?>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
            </table>
            <table width="1000" height="72" border="0" cellpadding="0" cellspacing="0">

              <tr>
                <td height="36">&nbsp;</td>
                <td>&nbsp;</td>
              </tR>
              <tr>
                <td width="412" height="36">&nbsp;</td>
                <td width="362">

                  <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                  <input type="hidden" name="textfield">
                  <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                </td>
                <input type="hidden" name="Act" value="Edit">

              </tR>

            </table>





            <table width="1000" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="100">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>

            </table>

            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="101" height="25">&nbsp;</td>
                <td width="645">
                  <p>&nbsp;</p><br>
                  <div align="right">
                  </div>
                </td>
              </tr>
            </table>

          </td>
        </tr>
      </table>
    </form>

    </BODY>
    </CENTER>


    </HTML>
<?php
  } else if ($ItemCode == 'MRC' || ($ItemCode == 'NRC' && $ActionType <> 'New Goods')) {
    
?>

    <HTML>

    <HEAD>
      <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
      <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">

      <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
        function openWindow1(file, width, height, scroll) {
          temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
          window.open(file, '', temp);
        }

        self.moveTo(0, 0);
        self.resizeTo(screen.availWidth, screen.availHeight);
      </script>
      <style type="text/css">
        .style1 {
          color: #FF0000
        }

        body {
          margin-left: 0px;
          margin-top: 0px;
        }
      </style>
    </head>

    <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
		<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
      <table width="1000" border="0" cellspacing="0" cellpadding="0">

        <tr>
          <td class="TContent">
            <table width="980" border="0" cellspacing="0" cellpadding="0">
              <tr class="THeader">
                <td height="41">Cost Item </td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
              </tr>
              <tr>
                <td width="187" height="40">Cost Item ID :</td>
                <td width="338" height="40">
                  <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
                </td>
                <td height="38">Create User : </td>
                <td width="255" height="38"> <?php echo $CreateUser ?> </td>
                <?php $date = date("Y-m-d H:i:s"); ?>
              </tr>

              <tr>
                <td width="187" height="40">Status : </td>
                <td width="338" height="40"><?php echo $ItemStatus ?></td>
                <td width="222" height="38">Create Date : </td>
                <td height="38"><?php echo $CreateDate_1 ?></td>
              </tr>
              <tr>
                <td height="42">Signed Company : </td>
                <td height="42"><?php echo $SignedCo ?></td>
                <td width="222" height="41">Last Update User : </td>
                <td height="41"><?php echo $LastUpdUser ?> </td>
              </tr>
              <tr>
                <td width="187" height="42">Vendor Type : </td>
                <td width="338" height="42">
                  <?php echo $VendorType ?></td>
                <td height="41">Last Update Date : </td>
                <td height="41"><?php echo $LastUpdDate_1 ?> </td>
              </tr>
              <tr>
                <td height="42">Vendor : </td>
                <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
                <td height="31">Old Cost Item :</td>
                <td height="31"><?php echo  $PrevID  ?></td>
              </tr>
              <tr>
                <td height="40">PR : </td>
                <td height="42"><?php echo $ReqDetailID ?></td>
                <td height="31">Requester : </td>
                <td height="31"><?php echo  $RequestUser ?></td>
              </tr>
              <tr>
                <td height="40">Action Type : </td>
                <td height="42"><?php echo $ActionType ?></td>
                <td height="31">&nbsp;</td>
                <td height="31">&nbsp;</td>
              </tr>


              <tr>
                <td height="25" colspan="4">
                  <hr noshade size="1">
                </td>
              </tr>
              <tr>
                <td>Cost Type : </tD>
                <tD><?php echo $CostType ?></td>
                <td height="32">Issue PO : </td>
                <td height="32"><?php echo $POFlag ?></td>
              </tr>
              <tr>
                <td>Item Category : </tD>
                <tD><?php echo $CostCat ?></td>
                <td height="33">PO Number :</td>
                <td height="33"><?php echo $PONum ?></td>
              </tr>
              <tr>
                <td width="187">Item Sub Category :</td>
                <td width="338"><?php echo $CostSubcat ?> </td>
                <td height="55">PO Item Number :</td>
                <td height="55"><?php echo  $POLineNum ?></td>
              </tr>
              <tr>
                <td height="55">Reach Cost Type : </td>
                <td height="55"><?php echo $ReachCost  ?></td>
                <td height="55">PO Date : </td>
                <td height="55"><?php echo  $PODate ?></td>
              </tr>
              <tr>
                <td height="48">SR Number :</td>
                <td height="48"><?php echo   $SRNum ?></td>
                <td height="48">LIS PO Number :</td>
                <td height="48"><?php echo $LISPONum  ?></td>
              </tr>
              <tr>
                <td height="48">Service ID :</td>
                <td colspan="3" height="48"><?php echo $USN ?></td>
              </tr>
              <tr>
                <td height="45">Project Number :</td>
                <td height="45"><?php echo $ProjectNum ?></td>
                <td height="45">Vendor Contact Name : </td>
                <td height="45"><?php echo $VendorContact  ?></td>
              </tr>
              <tr>
                <td height="45">PopID : </td>
                <td height="45"><?php echo $PopID ?></td>
                <td height="52">Billing Type :</td>
                <td height="52"><?php echo $BillingPeriod   ?>
              </tr>
              <tr>
                <td height="52">GL Account Code :</td>
                <td height="52"><?php echo $GLCode ?></td>
                <td height="52" valign="middle">Termination Notice (days) :</td>
                <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
              </tr>
              <tr>
                <td height="52">CCC :</td>
                <td height="52"><?php echo $CCC ?></td>
                <td height="48">Currency :</td>
                <td height="48"><?php echo $Currency   ?>
              </tr>
              <tr>
                <td height="48">WO# :</td>
                <td height="48"><?php echo $WONum ?></td>
                <td height="55" valign="middle">Unit Cost :</td>
                <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
              </tr>
              <tr>
                <td height="55">Description : </td>
                <td height="55">
                  <table width="338" height="46" border="0">
                    <tr>
                      <td width="332"><?php echo $Description ?></td>
                    </tr>
                  </table>
                </td>
                <td height="50" valign="middle">Qty :</td>
                <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
              </tr>
              <tr>
                <td height="50"> A end Address :</td>
                <td height="50"><?php echo $AendAddrID  ?>

                <td height="57" valign="middle">Total Amount :</td>
                <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
              </tr>
              <tr>
                <td height="57">B end Address :</td>
                <td height="57"><?php echo $BendAddrID  ?>

                <td height="40">Total Amount (USD) :</td>
                <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4) ?></td>
              </tr>
              <tr>
                <td height="57">Make : </td>
                <td height="57"><?php echo  $PR_Make_desc  ?>
                <td height="40">Model No: </td>
                <td height="40"><?php echo $PR_ModelNum  ?></td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57"><?php echo $PR_PartNum  ?>
                <td height="40">Serial No : </td>
                <td height="40"><?php echo  $Serial_Num ?></td>
              </tr>

              <tr>
                <td height="19" colspan="4">
                  <table width="982" border=0 cellpadding="0" cellspacing="1" class=table>
                    <tr class='THeader'>
                      <td height="23" align=left valing="top">
                        <table border=0 cellpadding="0" cellspacing="1" class=table width="1000">
                          <tr class='THeader'>
                            <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                          </tr>
                          <tr bgcolor="#999999">
                            <td height="23" align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>ID</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>File Attachment </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create Date</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create User</font>
                                </strong></div>
                            </td>
                          </tr>
                          <?php

                          $i = 1;
                          if ($logArr) {
                            foreach ($logArr as $row) {
                              $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                              $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                              $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                              $first_name = $DBTrow_signedco[0] ?? '';
                              $second_name = $DBTrow_signedco[1] ?? '';
                              $nick_name = $DBTrow_signedco[2] ?? '';
                              $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                              $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                              $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                              $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                              $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));


                          ?>
                              <tr class=TEven>
                                <td height="23" align=left valing="top"><?php echo $i ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php                         //modified by karen 2009-11-20 #3574

                                                            //php echo $row['DocType'] 

                                                            $tmpDocType = $row['DocType'];
                                                            $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                            $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                            $doctype_row = mysqli_fetch_object($doctype_res);
                                                            echo $doctype_row->Description;
                                                            ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $row['Description'] ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                              $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                              $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                              $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                              echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogDate_1 ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogUser ?>
                                  <div align="left"></div>
                                </td>
                              </tr>
                          <?php

                              $i = $i + 1;
                            }
                          } ?>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19" colspan="4">
                  <table border=0 cellpadding="0" cellspacing="1" class=table width="1000">
                    <tr class='THeader'>
                      <td height="23" colspan="9" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                    </tr>
                    <tr bgcolor="#999999">
                      <td width="6%" height="23" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>ID</font>
                          </strong></div>
                      </td>
                      <td width="12%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Receive Date </font>
                          </strong></div>
                      </td>
                      <td width="17%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Confirm Date </font>
                          </strong></div>
                      </td>
                      <td width="13%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receive Qty </font>
                          </strong></div>
                      </td>
                      <td width="12%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receiving From</font>
                          </strong></div>
                      </td>
                      <td width="15%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receiving To</font>
                          </strong></div>
                      </td>
                      <td width="15%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create Date</font>
                          </strong></div>
                      </td>
                      <td width="10%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create User</font>
                          </strong></div>
                      </td>
                    </tr>
                    <?php

                    $i = 1;
                    if ($logArr_rec) {
                      foreach ($logArr_rec as $row_rec) {

                        if ($row_rec['ReceiveQty'] >= 0) {

                          $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                          $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                          $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                          $first_name = $DBTrow_signedco[0] ?? '';
                          $second_name = $DBTrow_signedco[1] ?? '';
                          $nick_name = $DBTrow_signedco[2] ?? '';
                          $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;


                          if ($row_rec['ReceiveDate'] <> '') {
                            $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                            $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                          }

                          if ($row_rec['ConfirmDate']  <> '') {
                            $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                            $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                          }


                          if ($row_rec['DateFrom']  <> '') {
                            $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                            $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                            $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                            $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                          }

                          if ($row_rec['DateTo']  <> '') {
                            $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                            $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                            $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                            $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                          }

                          if ($row_rec['CreateDate']  <> '') {
                            $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                            $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                            $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                            $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                          }


                    ?>
                          <tr class=TEven>
                            <td height="23" align=left valing="top">
                              <div align="center"><?php echo $i ?></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $ReceiveDate ?></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $ConfirmDate ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $DateFrom ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"> <?php echo $DateTo ?> </div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><?php echo $CreateDate ?></div>
                            </td>
                            <td align=left valing="top"><?php echo $ReceiveUser ?></td>
                          </tr>
                    <?php
                          $i = $i + 1;
                        }
                      }
                    } ?>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Actual Delivery Date </td>
                <td><?php echo $ReadyDate; ?> </td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="32">Vendor Billing Start Date </td>
                <td><?php echo $StartDate; ?> </td>
                <td height="32">&nbsp;</td>
                <td height="32">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Billing Stop Date</td>
                <td><?php echo $EndDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Actual Term. Date</td>
                <td><?php echo $TermDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Order Ref. Number </td>
                <td><?php echo $VendorDocNum ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Circuit ID </td>
                <td><?php echo $VendorCircuitID ?></td>
                <?php if ($ItemCode == 'MRC' && $OrderType == 'RENEW') { ?>
                  <td height="19">Receiving Start Date</td>
                  <td height="19"><?php echo $RecvStartDate; ?></td>
                <?php } else { ?>
                  <td height="19">&nbsp;</td>
                  <td height="19">&nbsp;</td>
                <?php } ?>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">PCCWG Service ID </td>
                <td><?php echo $PCCWGServiceID   ?></td>
                <?php if ($ItemCode == 'MRC' && $OrderType == 'RENEW') { ?>
                  <td height="19">Receiving End Date</td>
                  <td height="19"><?php echo $RecvEndDate; ?></td>
                <?php } else { ?>
                  <td height="19">&nbsp;</td>
                  <td height="19">&nbsp;</td>
                <?php } ?>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
            </table>
            <table width="1000" height="72" border="0" cellpadding="0" cellspacing="0">

              <tr>
                <td height="36">&nbsp;</td>
                <td>&nbsp;</td>
              </tR>
              <tr>
                <td width="412" height="36">&nbsp;</td>
                <td width="362">

                  <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                  <input type="hidden" name="textfield">
                  <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                </td>
                <input type="hidden" name="Act" value="Edit">

              </tR>

            </table>





            <table width="1000" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="100">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>

            </table>

            <table width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td width="101" height="25">&nbsp;</td>
                <td width="645">
                  <p>&nbsp;</p><br>
                  <div align="right">
                  </div>
                </td>
              </tr>
            </table>

          </td>
        </tr>
      </table>
    </form>

    </BODY>
    </CENTER>


    </HTML>

  <?php } else { ?>

    <HTML>

    <HEAD>
      <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
      <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">

      <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
        function openWindow1(file, width, height, scroll) {
          temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
          window.open(file, '', temp);
        }

        self.moveTo(0, 0)
        self.resizeTo(screen.availWidth, screen.availHeight)
      </script>
      <style type="text/css">
        .style1 {
          color: #FF0000
        }
      </style>
    </head>

    <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
		<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
      <table width="1000" border="0" cellspacing="0" cellpadding="0">


        <tr>
          <td class="TContent">
            <table width="1000" border="0" cellspacing="0" cellpadding="0">
              <tr class="THeader">
                <td height="41">Cost Item </td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
                <td height="41">&nbsp;</td>
              </tr>
              <tr>
                <td width="211" height="40">Cost Item ID :</td>
                <td width="338" height="40">
                  <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
                </td>
                <td height="38">Create User : </td>
                <td width="243" height="38"> <?php echo $CreateUser ?> </td>
                <?php $date = date("Y-m-d H:i:s"); ?>
              </tr>

              <tr>
                <td width="211" height="40">Status : </td>
                <td width="338" height="40"><?php echo $ItemStatus ?></td>
                <td width="210" height="38">Create Date : </td>
                <td height="38"><?php echo $CreateDate_1 ?></td>
              </tr>
              <tr>
                <td height="42">Signed Company : </td>
                <td height="42"><?php echo $SignedCo ?></td>
                <td width="210" height="41">Last Update User : </td>
                <td height="41"><?php echo $LastUpdUser ?> </td>
              </tr>
              <tr>
                <td width="211" height="42">Vendor Type : </td>
                <td width="338" height="42">
                  <?php echo $VendorType ?></td>
                <td height="41">Last Update Date : </td>
                <td height="41"><?php echo $LastUpdDate_1 ?> </td>
              </tr>
              <tr>
                <td height="42">Vendor : </td>
                <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
                <td height="31">Old Cost Item :</td>
                <td height="31"><?php echo  $PrevID  ?></td>
              </tr>
              <tr>
                <td height="40">PR : </td>
                <td height="42"><?php echo $ReqDetailID ?></td>
                <td height="31">Requester : </td>
                <td height="31"><?php echo  $RequestUser ?></td>
              </tr>
              <tr>
                <td height="40">Action Type : </td>
                <td height="42"><?php echo $ActionType ?></td>
                <td height="31">&nbsp;</td>
                <td height="31">&nbsp;</td>
              </tr>


              <tr>
                <td height="25" colspan="4">
                  <hr noshade size="1">
                </td>
              </tr>
              <tr>
                <td>Cost Type : </tD>
                <tD><?php echo $CostType ?></td>
                <td height="32">Issue PO : </td>
                <td height="32"><?php echo $POFlag ?></td>
              </tr>
              <tr>
                <td>Item Category : </tD>
                <tD><?php echo $CostCat ?></td>
                <td height="33">PO Number :</td>
                <td height="33"><?php echo $PONum ?></td>
              </tr>
              <tr>
                <td width="211">Item Sub Category :</td>
                <td width="338"><?php echo $CostSubcat ?> </td>
                <td height="55">PO Item Number :</td>
                <td height="55"><?php echo  $POLineNum ?></td>
              </tr>
              <tr>
                <td height="55">Reach Cost Type : </td>
                <td height="55"><?php echo $ReachCost  ?></td>
                <td height="55">PO Date : </td>
                <td height="55"><?php echo  $PODate ?></td>
              </tr>
              <tr>
                <td height="48">SR Number :</td>
                <td height="48"><?php echo   $SRNum ?></td>
                <td height="48">LIS PO Number :</td>
                <td height="48"><?php echo $LISPONum  ?></td>
              </tr>
              <tr>
                <td height="48">Service ID :</td>
                <td colspan="3" height="48"><?php echo $USN ?></td>
              </tr>
              <tr>
                <td height="45">Project Number :</td>
                <td height="45"><?php echo $ProjectNum ?></td>
                <td height="45">Vendor Contact Name : </td>
                <td height="45"><?php echo $VendorContact  ?></td>
              </tr>
              <tr>
                <td height="45">PopID : </td>
                <td height="45"><?php echo $PopID ?></td>
                <td height="52">Billing Type :</td>
                <td height="52"><?php echo $BillingPeriod   ?>
              </tr>
              <tr>
                <td height="52">GL Account Code :</td>
                <td height="52"><?php echo $GLCode ?></td>
                <td height="52" valign="middle">Termination Notice (days) :</td>
                <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
              </tr>
              <tr>
                <td height="52">CCC :</td>
                <td height="52"><?php echo $CCC ?></td>
                <td height="48">Currency :</td>
                <td height="48"><?php echo $Currency   ?>
              </tr>
              <tr>
                <td height="48">WO# :</td>
                <td height="48"><?php echo $WONum ?></td>
                <td height="55" valign="middle">Unit Cost :</td>
                <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
              </tr>
              <tr>
                <td height="55">Description : </td>
                <td height="55">
                  <table width="338" height="46" border="0">
                    <tr>
                      <td width="332"><?php echo $Description ?></td>
                    </tr>
                  </table>
                </td>
                <td height="50" valign="middle">Qty :</td>
                <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
              </tr>
              <tr>
                <td height="50"> A end Address :</td>
                <td height="50"><?php echo $AendAddrID  ?>

                <td height="57" valign="middle">Total Amount :</td>
                <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
              </tr>
              <tr>
                <td height="57">B end Address :</td>
                <td height="57"><?php echo $BendAddrID  ?>

                <td height="40">Total Amount (USD) :</td>
                <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4) ?></td>
              </tr>




              <tr>
                <td height="57">Make : </td>
                <td height="57"><?php echo  $PR_Make_desc  ?>
                <td height="40">Model No: </td>
                <td height="40"><?php echo $PR_ModelNum  ?></td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57"><?php echo $PR_PartNum  ?>
                <td height="40">Serial No : </td>
                <td height="40"><?php echo  $Serial_Num ?></td>
              </tr>

              <tr>
                <td height="19" colspan="4">
                  <table width="1000" border=0 cellpadding="0" cellspacing="1" class=table>
                    <tr class='THeader'>
                      <td height="23" align=left valing="top">
                        <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                          <tr class='THeader'>
                            <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                          </tr>
                          <tr bgcolor="#999999">
                            <td height="23" align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>ID</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>File Attachment </font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create Date</font>
                                </strong></div>
                            </td>
                            <td align=left valing="top">
                              <div align="center"><strong>
                                  <font size=1 color='#FFFFFF'>Create User</font>
                                </strong></div>
                            </td>
                          </tr>
                          <?php

                          $i = 1;
                          if ($logArr) {
                            foreach ($logArr as $row) {
                              $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                              $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                              $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                              $first_name = $DBTrow_signedco[0] ?? '';
                              $second_name = $DBTrow_signedco[1] ?? '';
                              $nick_name = $DBTrow_signedco[2] ?? '';
                              $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                              $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                              $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                              $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                              $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));



                          ?>
                              <tr class=TEven>
                                <td height="23" align=left valing="top"><?php echo $i ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php                         //modified by karen 2009-11-20 #3574

                                                            //php echo $row['DocType'] 

                                                            $tmpDocType = $row['DocType'];
                                                            $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                            $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                            $doctype_row = mysqli_fetch_object($doctype_res);
                                                            echo $doctype_row->Description;
                                                            ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $row['Description'] ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                              $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                              $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                              $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                              echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogDate_1 ?>
                                  <div align="left"></div>
                                </td>
                                <td align=left valing="top"><?php echo $LogUser ?>
                                  <div align="left"></div>
                                </td>
                              </tr>
                          <?php
                              $i = $i + 1;
                            }
                          } ?>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19" colspan="4">
                  <table border=0 cellpadding="0" cellspacing="1" class=table width="1000">
                    <tr class='THeader'>
                      <td height="23" colspan="7" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                    </tr>
                    <tr bgcolor="#999999">
                      <td width="9%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>ID</font>
                          </strong></div>
                      </td>
                      <td width="22%" height="23" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Confirm Date </font>
                          </strong></div>
                      </td>
                      <td width="18%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Receive Date </font>
                          </strong></div>
                      </td>
                      <td width="17%" align=left valing="top">
                        <div align="center"><strong>
                            <font color="#FFFFFF" size="1">Receive Qty </font>
                          </strong></div>
                      </td>
                      <td width="21%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create Date</font>
                          </strong></div>
                      </td>
                      <td width="13%" align=left valing="top">
                        <div align="center"><strong>
                            <font size=1 color='#FFFFFF'>Create User</font>
                          </strong></div>
                      </td>
                    </tr>
                    <?php $i = 1;
                    if ($logArr_rec) {
                      foreach ($logArr_rec as $row_rec) {
                        $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                        $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                        $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                        $first_name = $DBTrow_signedco[0] ?? '';
                        $second_name = $DBTrow_signedco[1] ?? '';
                        $nick_name = $DBTrow_signedco[2] ?? '';
                        $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;

                        if ($row_rec['ReceiveDate'] <> '') {
                          $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                          $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                          $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                          $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                        }

                        if ($row_rec['ConfirmDate']  <> '') {
                          $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                          $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                          $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                          $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                        }


                        if ($row_rec['CreateDate']  <> '') {
                          $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                          $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                          $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                          $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                        }


                    ?>
                        <tr class=TEven>
                          <td align=left valing="top">
                            <div align="center"><?php echo $i ?></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"> <?php echo $ConfirmDate ?> </div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"> <?php echo $ReceiveDate ?></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><?php echo $CreateDate ?></div>
                          </td>
                          <td align=left valing="top"><?php echo $ReceiveUser ?></td>
                        </tr>
                    <?php
                        $i = $i + 1;
                      }
                    } ?>
                  </table>
                </td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Actual Delivery Date</td>
                <td height="19"><?php echo $ReadyDate; ?> </td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="32">Vendor Billing Start Date </td>
                <td height="32"><?php echo $StartDate; ?> </td>
                <td height="32">&nbsp;</td>
                <td height="32">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Billing Stop Date</td>
                <td><?php echo $EndDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Actual Term. Date</td>
                <td><?php echo $TermDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Order Ref. Number </td>
                <td height="19"><?php echo $VendorDocNum ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Circuit ID </td>
                <td height="19"><?php echo $VendorCircuitID ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td colspan='4'>&nbsp;</td>
              </tr>
            </table>
            <table width="100%" height="60" border="0" cellpadding="0" cellspacing="0">

              <tr>
                <td height="36">&nbsp;</td>
                <td>&nbsp;</td>
              </tR>
              <tr>
                <td width="412" height="24">&nbsp;</td>
                <td width="362">
                  <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                  <input type="hidden" name="textfield">
                  <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                </td>
                <input type="hidden" name="Act" value="Edit">

              </tR>

            </table>





            <table width="1000" border="0" cellspacing="0" cellpadding="0">


            </table>



          </td>
        </tr>
      </table>
    </form>

    </BODY>
    </CENTER>


    </HTML>

  <?php }


  exit;
}

if ($ReadyDate <> '') {
  $ReadyDate_day = date("d", strtotime($ReadyDate));
  $ReadyDate_month = date("M", strtotime($ReadyDate));
  $ReadyDate_year = date("y", strtotime($ReadyDate));
}
if ($StartDate <> '') {
  $StartDate_day = date("d", strtotime($StartDate));
  $StartDate_month = date("M", strtotime($StartDate));
  $StartDate_year = date("y", strtotime($StartDate));
}
if ($EndDate <> '') {
  $EndDate_day = date("d", strtotime($EndDate));
  $EndDate_month = date("M", strtotime($EndDate));
  $EndDate_year = date("y", strtotime($EndDate));
}
if ($RecvStartDate <> '') {
  $RecvStartDate_day = date("d", strtotime($RecvStartDate));
  $RecvStartDate_month = date("M", strtotime($RecvStartDate));
  $RecvStartDate_year = date("y", strtotime($RecvStartDate));
}
if ($RecvEndDate <> '') {
  $RecvEndDate_day = date("d", strtotime($RecvEndDate));
  $RecvEndDate_month = date("M", strtotime($RecvEndDate));
  $RecvEndDate_year = date("y", strtotime($RecvEndDate));
}

if ($FirstReceiveDate <> '') {
  $FirstReceiveDate_day = date("d", strtotime($FirstReceiveDate));
  $FirstReceiveDate_month = date("M", strtotime($FirstReceiveDate));
  $FirstReceiveDate_year = date("y", strtotime($FirstReceiveDate));
}

//echo  $FirstReceiveDate_day."-". $FirstReceiveDate_month."-".$FirstReceiveDate_year;

if ($PrevID_TermDate <> '') {
  $PrevID_TermDate_day = date("d", strtotime($PrevID_TermDate));
  $PrevID_TermDate_month = date("M", strtotime($PrevID_TermDate));
  $PrevID_TermDate_year = date("y", strtotime($PrevID_TermDate));
}



if ($CreateDate <> '' && $CreateDate <> '0000-00-00 00:00:00') {
  $CreateDate_day = str_replace('"', '', date("d", strtotime($CreateDate)));
  $CreateDate_month = str_replace('"', '', date("M", strtotime($CreateDate)));
  $CreateDate_year = str_replace('"', '', date("y", strtotime($CreateDate)));
  $CreateDate_1 = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($CreateDate, strrpos($CreateDate, " "));
}

if ($LastUpdDate <> '' && $LastUpdDate <> '0000-00-00 00:00:00') {
  $LastUpdDate_day = str_replace('"', '', date("d", strtotime($LastUpdDate)));
  $LastUpdDate_month = str_replace('"', '', date("M", strtotime($LastUpdDate)));
  $LastUpdDate_year = str_replace('"', '', date("y", strtotime($LastUpdDate)));
  $LastUpdDate_1 = $LastUpdDate_day . "-" . $LastUpdDate_month . "-" . "20" . $LastUpdDate_year . " " . substr($LastUpdDate, strrpos($LastUpdDate, " "));
}


if ($PODate <> '' && $PODate != '0000-00-00') {
  $PODate_day = str_replace('"', '', date("d", strtotime($PODate)));
  $PODate_month = str_replace('"', '', date("M", strtotime($PODate)));
  $PODate_year = str_replace('"', '', date("y", strtotime($PODate)));
  $PODate = $PODate_day . "-" . $PODate_month . "-" . "20" . $PODate_year;
} else {
  $PODate = '';
}
//$pos = strrpos($CreateDate, " ");

//echo substr($CreateDate, strrpos($CreateDate, " "));

//echo $CreateDate_s;

//signed co 
//$SQL_co = "select CoName from tblRegisteredCo where Active=1 and ID = '$SignedCo' ";
//$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
//$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
//$SignedCo = $DBTrow_signedco[0] ?? '';

$SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$CoName  = $DBTrow_signedco[0] ?? '';
$branch  = $DBTrow_signedco[1] ?? '';
if ($branch != '') {
  $branch = " - " . $branch;
}

$SignedCo = $CoName . " " . $branch;




//CreatUser
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$CreateUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? '';
$second_name = $DBTrow_signedco[1] ?? '';
$nick_name = $DBTrow_signedco[2] ?? '';

$CreateUser = $second_name . " " . $first_name . " " . $nick_name;


//LastUpdUser
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$LastUpdUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? '';
$second_name = $DBTrow_signedco[1] ?? '';
$nick_name = $DBTrow_signedco[2] ?? '';

$LastUpdUser = $second_name . " " . $first_name . " " . $nick_name;




//RequestUser
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? '';
$second_name = $DBTrow_signedco[1] ?? '';
$nick_name = $DBTrow_signedco[2] ?? '';


$RequestUser = $second_name . " " . $first_name . " " . $nick_name;










if ($POFlag == '0') {
  $POFlag = 'No';
} else {
  $POFlag = 'Yes';
}


//old cost item
if ($PrevID == '0' || $PrevID == 0) {
  $PrevID = '';
}

if ($SRNum == '0') {
  $SRNum = '';
}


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
//echo $LastUpdDate;	

// Vendor Type	

$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'VendorType' and CodeValue = '$VendorType'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row($DBT1);
$VendorType = $DBTrow[0] ?? '';

// Vendor Name
$SQL_co = "select CoName FROM tblVendor where EpicorCode  = '$VendorCode' ";
$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
$co_name = $DBTrow_max_bpmt[0] ?? '';

//ReachCost Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$ReachCost' and CodeType = 'ReachCost'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row($DBT1);
$description = $DBTrow[0] ?? '';
$ReachCost = $description;




//CostType Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row($DBT1);
$description = $DBTrow[0] ?? '';
$CostType = $description;


//CostCategory Description  
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row($DBT1);
$description = $DBTrow[0] ?? '';
$CostCat = $description;



//CostSubCategory Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostSubcat' and CodeType = 'Costsubcat'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row($DBT1);
$description = $DBTrow[0] ?? '';
$CostSubcat = $description;

//UOM
$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row($DBT1);
$UOM = $DBTrow[0] ?? '';

//Billing Period 
$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_bill = mysqli_fetch_row($DBT1_bill);
$BillingPeriod = $DBTrow_bill[0] ?? '';


if ($FirstReceiveQty == 0) {
  $FirstReceiveQty = '';
}

//GET PR NO
$SQL_co = "select ReqID, LineNum from tblPCReqDetail where ID = '$CostItem_ReqDetailID' ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$ReqID = $DBTrow_signedco[0] ?? '';
$LineNum = $DBTrow_signedco[1] ?? '';
//echo $SQL_co;




//rate
$SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow_rate = mysqli_fetch_row($DBT1);
$Rate = $DBTrow_rate[0] ?? '';


//service id
$SQL = "SELECT CustomerID, LPAD( siteserial, 4, 0 ), serviceid, LPAD( serviceserial, 2, 0 ) from tblSale where ID = '$SRNum'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow_rate = mysqli_fetch_row($DBT1);
$CustomerID = $DBTrow_rate[0] ?? '';
$siteserial = $DBTrow_rate[1] ?? '';
$serviceid = $DBTrow_rate[2] ?? '';
$serviceserial = $DBTrow_rate[3] ?? '';

if ($siteserial != '' && $serviceid != '' && $serviceserial != '' && substr($CostType, 0, 11) == 'Direct Cost') {
  //$PCCWGServiceID = $CustomerID.".".$siteserial.".".$serviceid.".".$serviceserial;
  $PCCWGServiceID = $CustomerID . "." . $siteserial . "." . $serviceid . "." . $serviceserial;
} else {

  $PCCWGServiceID = '';
}


//GET Make, ModelNum, PartNum
// $SQL_co = "select Make, ModelNum, PartNum, OrderType from tblPCReqDetail where ReqID = '$ReqID' ";

$SQL_co = "select Make, ModelNum, PartNum, OrderType from tblPCReqDetail where ID = (select ReqDetailID from tblPCCostItem where id = '$ID') ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$Header_Make = $DBTrow_signedco[0] ?? '';
$Header_ModelNum  = $DBTrow_signedco[1] ?? '';
$Header_PartNum  = $DBTrow_signedco[2] ?? '';
$Header_OrderType  = $DBTrow_signedco[3] ?? '';

//echo $SQL_co;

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

// start date of old cost item
$SQL = "select StartDate, EndDate, ItemStatus, VendorCircuitID from tblPCCostItem where tblPCCostItem.ID = '$PrevID' and tblPCCostItem.ID > 0";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row($DBT1);
$StartDate_oldcostitem  = $DBTrow[0] ?? '';
$EndDate_oldcostitem  = $DBTrow[1] ?? '';
$Oldcostitem_ItemStatus  = $DBTrow[2] ?? '';
$Oldcostitem_CircuitID  = $DBTrow[3] ?? '';

if ($Header_OrderType  == 'RENEW') {
  $VendorCircuitID = $Oldcostitem_CircuitID;
}

//last confirmed receiving end date
$SQL_co = "SELECT  DateTo  from  tblPCReceipts where id = (select max(id) from tblPCReceipts where CostItemID  = '$PrevID' and ConfirmFlag = '1') ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
$last_ConfirmDate = $DBTrow_signedco[0] ?? '';

$start = strtotime($StartDate_oldcostitem);
$end = strtotime($last_ConfirmDate);
if ($start - $end > 0) {
  $last_ConfirmDate = $StartDate_oldcostitem;
}

//echo "<br>".$SQL_co;

//initialize variables
$StartDate_oldcostitem_day = $StartDate_oldcostitem_month = $StartDate_oldcostitem_year = "";
if ($StartDate_oldcostitem <> '') {

  $StartDate_oldcostitem_day = str_replace('"', '', date("d", strtotime($StartDate_oldcostitem)));
  $StartDate_oldcostitem_month = str_replace('"', '', date("m", strtotime($StartDate_oldcostitem)));
  $StartDate_oldcostitem_year = str_replace('"', '', date("Y", strtotime($StartDate_oldcostitem)));
}

// echo "vendor billing start date of old cost item".$StartDate_oldcostitem_year." ".$StartDate_oldcostitem_month." ".$StartDate_oldcostitem_day."<br>";


//  $StartDate_oldcostitem_year = $StartDate_oldcostitem_year - 5;
//if ($StartDate_oldcostitem_month == 'Jan')
//   {$StartDate_oldcostitem_month = '0';}
//
//if ($StartDate_oldcostitem_month == 'Feb')
//  {$StartDate_oldcostitem_month = '1';}
//if ($StartDate_oldcostitem_month == 'Mar')
// {$StartDate_oldcostitem_month = '2';}

//if ($StartDate_oldcostitem_month == 'Apr')
//  {$StartDate_oldcostitem_month = '3';}

//if ($StartDate_oldcostitem_month == 'May')
//{$StartDate_oldcostitem_month = '4';}

//if ($StartDate_oldcostitem_month == 'Jun')
//{$StartDate_oldcostitem_month = '5';}

//if ($StartDate_oldcostitem_month == 'Jul')
// {$StartDate_oldcostitem_month = '6';}

//if ($StartDate_oldcostitem_month == 'Aug')
//  {$StartDate_oldcostitem_month = '7';}


//if ($StartDate_oldcostitem_month == 'Sep')
//   {$StartDate_oldcostitem_month = '8';}

//if ($StartDate_oldcostitem_month == 'Oct')
// {$StartDate_oldcostitem_month = '9';}

//if ($StartDate_oldcostitem_month == 'Nov')
// {$StartDate_oldcostitem_month = '10';}
//if ($StartDate_oldcostitem_month == 'Dec')
//  {$StartDate_oldcostitem_month = '11';}



//Initialize values 
$EndDate_oldcostitem_month = $EndDate_oldcostitem_day = $EndDate_oldcostitem_year = "";
$valid_8045 = ""; //initialize valid_8045

if ($EndDate_oldcostitem <> '') {

  $EndDate_oldcostitem_day = str_replace('"', '', date("d", strtotime($EndDate_oldcostitem)));
  $EndDate_oldcostitem_month = str_replace('"', '', date("m", strtotime($EndDate_oldcostitem)));
  $EndDate_oldcostitem_year = str_replace('"', '', date("Y", strtotime($EndDate_oldcostitem)));
}
//echo "vendor billing stop date of old cost item".$EndDate_oldcostitem_year." ".$EndDate_oldcostitem_month." ".$EndDate_oldcostitem_day." ".$EndDate_oldcostitem; 

// $EndDate_oldcostitem_year = $EndDate_oldcostitem_year - 5;
//if ($EndDate_oldcostitem_month == 'Jan')
//   {$EndDate_oldcostitem_month = '0';}

//if ($EndDate_oldcostitem_month == 'Feb')
// {$EndDate_oldcostitem_month = '1';}
//if ($EndDate_oldcostitem_month == 'Mar')
//{$EndDate_oldcostitem_month = '2';}

//if ($EndDate_oldcostitem_month == 'Apr')
// {$EndDate_oldcostitem_month = '3';}

//if ($EndDate_oldcostitem_month == 'May')
//   {$EndDate_oldcostitem_month = '4';}

//if ($EndDate_oldcostitem_month == 'Jun')
// {$EndDate_oldcostitem_month = '5';}

//if ($EndDate_oldcostitem_month == 'Jul')
//  {$EndDate_oldcostitem_month = '6';}

//if ($EndDate_oldcostitem_month == 'Aug')
//{$EndDate_oldcostitem_month = '7';}


//if ($EndDate_oldcostitem_month == 'Sep')
// {$EndDate_oldcostitem_month = '8';}

//if ($EndDate_oldcostitem_month == 'Oct')
//   {$EndDate_oldcostitem_month = '9';}

//if ($EndDate_oldcostitem_month == 'Nov')
// {$EndDate_oldcostitem_month = '10';}
//if ($EndDate_oldcostitem_month == 'Dec')
//  {$EndDate_oldcostitem_month = '11';}




if ($last_ConfirmDate <> '') {

  $last_ConfirmDate_day = str_replace('"', '', date("d", strtotime($last_ConfirmDate)));
  $last_ConfirmDate_month = str_replace('"', '', date("M", strtotime($last_ConfirmDate)));
  $last_ConfirmDate_year = str_replace('"', '', date("y", strtotime($last_ConfirmDate)));
}



// echo "<br>"."last confirm date".$last_ConfirmDate_year." ".$last_ConfirmDate_month." ".$last_ConfirmDate_day."<br>"; 
$last_ConfirmDate_year = $last_ConfirmDate_year - 5;

if ($last_ConfirmDate_month == 'Jan') {
  $last_ConfirmDate_month = '0';
}

if ($last_ConfirmDate_month == 'Feb') {
  $last_ConfirmDate_month = '1';
}
if ($last_ConfirmDate_month == 'Mar') {
  $last_ConfirmDate_month = '2';
}

if ($last_ConfirmDate_month == 'Apr') {
  $last_ConfirmDate_month = '3';
}

if ($last_ConfirmDate_month == 'May') {
  $last_ConfirmDate_month = '4';
}

if ($last_ConfirmDate_month == 'Jun') {
  $last_ConfirmDate_month = '5';
}

if ($last_ConfirmDate_month == 'Jul') {
  $last_ConfirmDate_month = '6';
}

if ($last_ConfirmDate_month == 'Aug') {
  $last_ConfirmDate_month = '7';
}


if ($last_ConfirmDate_month == 'Sep') {
  $last_ConfirmDate_month = '8';
}

if ($last_ConfirmDate_month == 'Oct') {
  $last_ConfirmDate_month = '9';
}

if ($last_ConfirmDate_month == 'Nov') {
  $last_ConfirmDate_month = '10';
}
if ($last_ConfirmDate_month == 'Dec') {
  $last_ConfirmDate_month = '11';
}


//8045
$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$ID')";
$DBT1_id = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_id = mysqli_fetch_row($DBT1_id);
$previous_id = $DBTrow_id[0] ?? '';


$max_date_to ??= '';
//bb
if ($previous_id <> '') {


  $sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in (select ID from tblPCReceipts where CostItemID = $previous_id ) ";

  $DBT1_last = mysqli_query($insightDBConn, $sql_spceial);
  $DBTrow_last = mysqli_fetch_row($DBT1_last);
  $valid_8045_1 = $DBTrow_last[0] ?? '';
  if ($valid_8045_1 > 0) {
    $valid_8045 = 'Yes';
  } else {
    $valid_8045 = '';
  }
  $sql_special_2 = "SELECT MAX(A.DateTo) FROM tblPCReceipts A, tblISMatchReceipt B WHERE A.ID = B.ReceiptID AND A.CostItemID = $previous_id AND B.MatchQty > 0";
  $DBT1_last_2 = mysqli_query($insightDBConn, $sql_special_2);
  $DBTrow_last_2 = mysqli_fetch_row($DBT1_last_2);
  $max_date_to = $DBTrow_last_2[0] ?? '';
}

//8045

//echo "<br>"."last confirm date".$last_ConfirmDate_year." ".$last_ConfirmDate_month." ".$last_ConfirmDate_day."<br>"; 

//echo $ActionType;
//echo substr( $CostType, 0, 7)."  ".$UOM."<BR>";
//if ($UOM == "MM") { 
//if ((  substr( $CostType, 0, 7) == 'Network'  || substr( $CostType, 0, 11) == 'Direct Cost' )  && ($UOM == 'Month') && ($ActionType == 'NEW_SERVIC' || $ActionType == 'UPGRADE' || $ActionType == 'DOWNGRADE' || $ActionType == 'RENEW'  || $ActionType ==  'RELOCATE') ){ 
//if ((  substr( $CostType, 0, 7) == 'Network'  || substr( $CostType, 0, 11) == 'Direct Cost' )  && ($UOM == 'Month') && ($ActionType <> 'NEW_GOODS' ) ){ 
if ($CostTypeCode == 'SGA' && $CostCatCode == 'AGENT' && $CostSubcatCode == 'AGENT') {
	$OldActionType = '';
	if ($previous_id <> '') {
		$SQL_old = "SELECT Description FROM tblGenericCode WHERE CodeType = 'ActionCode' AND CodeValue = (SELECT OrderType FROM tblPCReqDetail WHERE ID = (SELECT ReqDetailID FROM tblPCCostItem WHERE ID = $previous_id))";
		$DBT1_old = mysqli_query($insightDBConn, $SQL_old);
		$DBTrow_old = mysqli_fetch_row($DBT1_old);
		$OldActionType = $DBTrow_old[0] ?? '';
	}
?>
  <HTML>

  <HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">



    <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
      function openWindow1(file, width, height, scroll) {
        temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }

      self.moveTo(0, 0)
      self.resizeTo(screen.availWidth, screen.availHeight)


      document.onmousedown = "if (event.button==2) return false";
      document.oncontextmenu = new Function("return false");

      document.onkeydown = showDown;

      function showDown(evt) {
        evt = (evt) ? evt : ((event) ? event : null);
        if (evt) {
          if (event.keyCode == 8 && (event.srcElement.type != "text" && event.srcElement.type != "textarea" && event.srcElement.type != "password")) {
            // When backspace is pressed but not in form element 
            cancelKey(evt);
          } else if (event.keyCode == 116) {
            // When F5 is pressed 
            cancelKey(evt);
          } else if (event.keyCode == 122) {
            // When F11 is pressed 
            cancelKey(evt);
          } else if (event.ctrlKey && (event.keyCode == 78 || event.keyCode == 82)) {
            // When ctrl is pressed with R or N 
            cancelKey(evt);
          } else if (event.altKey && event.keyCode == 37) {
            // stop Alt left cursor 
            return false;
          }
        }
      }

      function cancelKey(evt) {
        if (evt.preventDefault) {
          evt.preventDefault();
          return false;
        } else {
          evt.keyCode = 0;
          evt.returnValue = false;
        }
      }








      function save() {

        if ((this.document.Input.FirstReceiveDate_year.value != '' && this.document.Input.FirstReceiveDate_month.value != '')) {
          statement = "Receive Date will not be saved.";

        } else {

          statement = "The record will be saved! Are you sure?";

        }

        if (window.confirm(statement)) {

          this.document.Input.submit();
          this.document.Input.textfield.value = '';


        }

      }

		function save3() {
			statement = "The record will be saved! Are you sure?";
			if (window.confirm(statement)) {
				this.document.Input.submit();
				this.document.Input.textfield.value = '';
			}
		}

      function openWindow(file, width, height, status, scroll) {

        temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }


      function exitbtn() {
        window.close();
      }

      function save1() {
        //New Version

        var month = this.document.Input.PrevID_TermDate_month.value;
        if (month.length == 1)
          month = "0" + month;
        var day = this.document.Input.PrevID_TermDate_day.value;
        if (day.length == 1)
          day = "0" + day;
        var prevTermDate = this.document.Input.PrevID_TermDate_year.value + "-" + month + "-" + day;

        if (this.document.Input.ReadyDate_year.value == '' || this.document.Input.ReadyDate_month.value == '') {
          alert("Please input Actual Delivery Date !");
          this.document.Input.ReadyDate_year.focus();
        } else if (this.document.Input.StartDate_year.value == '' || this.document.Input.StartDate_month.value == '') {
          alert("Please input Vendor Billing Start Date!");
          this.document.Input.StartDate_year.focus();
<?php
	if ($ActionType <> 'New Goods') {
?>
        } else if (this.document.Input.EndDate_year.value == '' || this.document.Input.EndDate_month.value == '') {
          alert("Please input Vendor Billing Stop Date!");
          this.document.Input.EndDate_year.focus();
<?php
	}
?>
        } else if (this.document.Input.FirstReceiveDate_year.value == '' || this.document.Input.FirstReceiveDate_month.value == '') {
          alert("Please input Receipt Date!");
          this.document.Input.FirstReceiveDate_year.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_month.focus();
<?php
	if ($ActionType <> 'New Goods') {
?>
        } else if ((this.document.Input.EndDate_year.value - this.document.Input.StartDate_year.value) < 0) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_year.focus();

        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.EndDate_month.value - this.document.Input.StartDate_month.value) < 0)) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_month.focus();
        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.EndDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.EndDate_day.value - this.document.Input.StartDate_day.value) < 0)) {
          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_day.focus();
<?php
	}
?>
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.StartDate_year.value) > 0) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.StartDate_month.value) > 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.StartDate_day.value) > 0)) {
          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if (this.document.Input.Make.value != '' && this.document.Input.Model_no.value != '' && this.document.Input.Part_no.value != '' && this.document.Input.Serial_no.value == '') {
          alert("Please Input Serial No!");
          this.document.Input.Serial_no.focus();
        } else if ((this.document.Input.Make.value == '' || this.document.Input.Model_no.value == '' || this.document.Input.Part_no.value == '' || this.document.Input.Serial_no.value == '') && (this.document.Input.Header_OrderType.value == 'New_Goods') && (this.document.Input.Header_Make.value != '' || this.document.Input.Header_ModelNum.value != '' || this.document.Input.Header_PartNum.value != '')) {
          alert("Make, ModelNum, PartNum, Serial No cannot be null! Please input values!");
          this.document.Input.Make.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.StartDate_oldcostitem_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) <= 0)) {
          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && (this.document.Input.PrevID_TermDate_year.value == '' || this.document.Input.PrevID_TermDate_month.value == '')) {
          alert("Please input Actual Termination Date of Old Cost Item!");
          this.document.Input.PrevID_TermDate_year.focus();
<?php
	if ($ActionType <> 'New Goods' && $OldActionType <> 'New Goods') {
?>
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.EndDate_oldcostitem_year.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_year.focus();

        } else if (this.document.Input.PrevID_TermDate_year.value != '' && (this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.EndDate_oldcostitem_month.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.EndDate_oldcostitem_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.EndDate_oldcostitem_day.value) > 0)) {
          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
<?php
	}
?>
        } else if (this.document.Input.PrevID_TermDate_year.value != ''

          &&
          ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);


          this.document.Input.PrevID_TermDate_year.focus();

        } else if ((this.document.Input.PrevID_TermDate_year.value != ''

            &&
            this.document.Input.PrevID_TermDate_year.value == this.document.Input.StartDate_oldcostitem_year.value)

          &&
          ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != ''

            &&
            this.document.Input.PrevID_TermDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) &&

          (this.document.Input.PrevID_TermDate_month.value == this.document.Input.StartDate_oldcostitem_month.value)

          &&
          ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) < 0)) {
          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && this.document.Input.Header_OrderType.value == '') {
          alert("Do not allow receive for Cost Item without PR but with Old Cost Item!");
        } else if (this.document.Input.Oldcostitem_ItemStatus.value != 'Active' && this.document.Input.Oldcostitem_ItemStatus.value != '' && (this.document.Input.Header_OrderType.value == 'RENEW' || this.document.Input.Header_OrderType.value == 'UPGRADE' || this.document.Input.Header_OrderType.value == 'DOWNGRADE' || this.document.Input.Header_OrderType.value == 'RELOCATE' || this.document.Input.Header_OrderType.value == 'ASSIGNMENT')) {
          alert("Old cost item is not active, receiving cannot be done!");
        } else if (this.document.Input.Oldcostitem_ItemStatus.value != 'Terminated' && this.document.Input.Oldcostitem_ItemStatus.value != '' && this.document.Input.Header_OrderType.value == 'REPLACE') {
          alert("Old cost item is not terminated, receiving cannot be done!");
        } else if ((this.document.Input.Event_log_4181.value == 0 || this.document.Input.Event_log_4181.value == '') && (this.document.Input.Log_EventType.value != 'DNOTE' || (this.document.Input.Log_EventType.value == 'DNOTE' && (this.document.Input.Log_Description.value == '' && this.document.Input.userfile.value == '')))) {
          alert("Please input Event Log for Delivery Note / Receiving Document when CONFIRM RECEIPT!");
          this.document.Input.Log_Description.focus();
<?php
	if ($ActionType <> 'New Goods') {
?>
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.EndDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.EndDate_month.value) && (this.document.Input.StartDate_day.value == this.document.Input.EndDate_day.value)) { // In MRC insert Receipt must have distance between Billing End Date and Billing Start Date
          alert("Vender Billing End Date must be later then Vender Billing Start Date!");
          this.document.Input.EndDate_year.focus();
<?php
	}
?>
        } else {
          var passWarning = true;
//          if (passWarning && (this.document.Input.change_ponum.value == 'N')) {
//            if (!window.confirm("PO number is invalid, do you want to remove the PO number?")) {
//              passWarning = false;
//              this.document.Input.PCCWGServiceID.focus();
//            }
//          }
          <?php if ($Header_OrderType != 'RENEW') { ?>
            if (passWarning && (this.document.Input.valid_8045.value == 'Yes') && (this.document.Input.max_date_to.value > prevTermDate)) {
              if (!window.confirm("Old cost item already paid beyond actual termination date (last paid date: <?php echo $max_date_to ?>). Do you want to keep the Actual Term Date of Old Cost Item?")) {
                passWarning = false;
                this.document.Input.PrevID_TermDate_temp_year.focus();
              }
            }
          <?php } ?>
          if (passWarning) {
            if (window.confirm('The record will be confirmed and then continue. Are you sure?')) {
              btntoggle(true);
              this.document.Input.textfield.value = 100;
              this.document.Input.submit();
            }
          }
        }

      }

      function save2() {
//		  alert ("save2 START");
//		  alert (this.document.Input.receiptLog.value);
//		  var array = this.document.Input.receiptLog;
//		  alert (array.length);
//		  for (var i = 0; i < array.length; i ++)
//			  alert (array[i].checked + "," + array[i].value);
//		  alert ("save2 END");
          if (window.confirm('The record will be saved & confirmed receipt. Are you sure?')) {
            this.document.Input.textfield.value = 100;
            this.document.Input.submit();
          }
      }

      function btntoggle(s) {
        var sbtn = document.Input.elements["action"];
        if (sbtn) {
          if (sbtn.length) {
            for (var i = 0, o; o = sbtn[i]; i++) {
              o.disabled = s;
            }
          } else sbtn.disabled = s;
        }
      }
    </script>
    <style type="text/css">
      .style1 {
        color: #FF0000
      }

      .style2 {
        color: #000000
      }
    </style>
    <script type="text/javascript" src="date_input.js"></script>
  </head>

  <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <table width="1000" border="0" cellspacing="0" cellpadding="0">

      <tr>
        <td class="TContent">
          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr class="THeader">
              <td width="192" height="40">Cost Item </td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
            </tr>
            <tr>
              <td width="192" height="40">Cost Item ID :</td>
              <td width="302" height="40">
                <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
              </td>
              <td height="38">Create User : </td>
              <td width="340" height="38"> <?php echo $CreateUser ?> </td>
              <?php $date = date("Y-m-d H:i:s"); ?>
            </tr>

            <tr>
              <td width="192" height="40">Status : </td>
              <td width="302" height="40"><?php echo $ItemStatus ?></td>
              <td width="186" height="38">Create Date : </td>
              <td height="38"><?php echo $CreateDate_1 ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Signed Company : </td>
              <td height="42"><?php echo $SignedCo ?></td>
              <td width="186" height="41">Last Update User : </td>
              <td height="41"><?php echo $LastUpdUser ?> </td>
            </tr>
            <tr>
              <td width="192" height="40">Vendor Type : </td>
              <td width="302" height="42">
                <?php echo $VendorType ?></td>
              <td height="41">Last Update Date : </td>
              <td height="41"> <?php echo $LastUpdDate_1 ?></td>
            </tr>
            <tr>
              <td height="40">Vendor : </td>
              <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
              <td height="31">Old Cost Item :</td>
              <td height="31"><?php echo  $PrevID  ?></td>
            </tr>
            <tr>
              <td height="40">PR : </td>
              <td height="42"><?php echo $ReqDetailID ?></td>
              <td height="31">Requester : </td>
              <td height="31"><?php echo  $RequestUser ?></td>
            </tr>
            <tr>
              <td height="40">Action Type : </td>
              <td height="42"><?php echo $ActionType ?></td>
              <td height="31">&nbsp;</td>
              <td height="31">&nbsp;</td>
            </tr>


            <tr>
              <td height="25" colspan="4">
                <hr noshade size="1">
              </td>
            </tr>
            <tr>
              <td height="40">Cost Type : </tD>
              <tD><?php echo $CostType ?></td>
              <td height="52">Issue PO : </td>
              <td height="52"><?php echo $POFlag ?></td>
            </tr>
            <tr>
              <td height="40">Item Category : </tD>
              <tD><?php echo $CostCat ?></td>
              <td height="51">PO Number :</td>
              <td height="51"><?php echo $PONum ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Item Sub Category :</td>
              <td width="302"><?php echo $CostSubcat ?> </td>
              <td height="43">PO Item Number :</td>
              <td height="43"><?php echo  $POLineNum ?></td>
            </tr>
            <tr>
              <td height="40">Reach Cost Type : </td>
              <td height="55"><?php echo $ReachCost  ?></td>
              <td height="55">PO Date : </td>
              <td height="55"><?php echo  $PODate ?></td>
            </tr>
            <tr>
              <td height="40">SR Number :</td>
              <td height="48"><?php echo   $SRNum ?></td>
              <td height="48">LIS PO Number :</td>
              <td height="48"><?php echo $LISPONum  ?></td>
            </tr>
            <tr>
              <td height="48">Service ID :</td>
              <td colspan="3" height="48"><?php echo $USN ?></td>
            </tr>
            <tr>
              <td height="40">Project Number :</td>
              <td height="45"><?php echo $ProjectNum ?></td>
              <td height="45">Vendor Contact Name : </td>
              <td height="45"><?php echo $VendorContact  ?></td>
            </tr>
            <tr>
              <td height="40">PopID : </td>
              <td height="45"><?php echo $PopID ?></td>
              <td height="52">Billing Type :</td>
              <td height="52"><?php echo $BillingPeriod   ?>
            </tr>
            <tr>
              <td height="40">GL Account Code :</td>
              <td height="52"><?php echo $GLCode ?></td>
              <td height="52" valign="middle">Termination Notice (Days):</td>
              <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
            </tr>
            <tr>
              <td height="40">CCC :</td>
              <td height="52"><?php echo $CCC ?></td>
              <td height="48">Currency :</td>
              <td height="48"><?php echo $Currency   ?>
            </tr>
            <tr>
              <td height="40">WO# :</td>
              <td height="48"><?php echo $WONum ?></td>
              <td height="55" valign="middle">Unit Cost :</td>
              <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
            </tr>
            <tr>
              <td height="40">Description : </td>
              <td height="55">
                <table width="338" height="46" border="0">
                  <tr>
                    <td width="332"><?php echo $Description ?></td>
                  </tr>
                </table>
              </td>
              <td height="50" valign="middle">Qty :</td>
              <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
            </tr>
            <tr>
              <td height="40"> A end Address :</td>
              <td height="50"><?php echo $AendAddrID  ?>

              <td height="57" valign="middle">Total Amount :</td>
              <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
            </tr>
            <tr>
              <td height="40">B end Address :</td>
              <td height="57"><?php echo $BendAddrID  ?>

              <td height="40">Total Amount (USD) :</td>
              <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4)  ?></td>
            </tr>

            <?php if ($Header_Make == ''  && $Header_ModelNum == '' && $Header_PartNum == '') { ?>
              <tr>
                <td height="57"> </td>
                <td height="57"><input type="hidden" name="Make" class='W200'>
                  <input type="hidden" name="Part_no" class='W200'>
                </td>
                <td height="40"> </td>
                <td height="40"><input type="hidden" name="Model_no" class='W200'>
                  <input type="hidden" name="Serial_no" class='W200'>
                </td>
              </tr>

            <?php } else { ?>

              <tr>
                <td height="57">Make : </td>
                <td height="57">
<?php
	if ($ItemStatus == 'Ordered') {
?>
                  <select name="Make" id="Make">
                    <option value=''></option>
                    <?php $sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'Make' and ActiveFlag = '1' ORDER BY Description";
                    $result = mysqli_query($insightDBConn, $sql);


                    while ($DBTrow = mysqli_fetch_row($result)) {
                      $value = $DBTrow[0] ?? '';
                      $Description  = $DBTrow[1] ?? '';
                    ?>
                      <option value='<?php echo htmlspecialchars($value) ?>' <?php if ($PR_Make == $value) echo 'selected'; ?>><?php echo $Description ?></option>
                    <?php
                    } ?>
                  </select>
<?php
	} else {
					$PR_Make_Desc = $PR_Make;
					$sql = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Make' AND CodeValue = '$PR_Make' and ActiveFlag = '1'";
					$result = mysqli_query($insightDBConn, $sql);
					if ($DBTrow = mysqli_fetch_row($result))
						$PR_Make_Desc = $DBTrow[0] ?? '';
?>
					<input type="hidden" name="Make" class='W200'><?php echo $PR_Make_Desc ?>
<?php
	}
?>
                </td>
                <td height="40">Model No: </td>
                <td height="40">
<?php
	if ($ItemStatus == 'Ordered') {
?>
					<input type="text" name="Model_no" class='W200' value="<?php echo htmlspecialchars($PR_ModelNum); ?>">
<?php
	} else {
?>
					<input type="hidden" name="Model_no" class='W200'><?php echo $PR_ModelNum ?>
<?php
	}
?>
				</td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57">
<?php
	if ($ItemStatus == 'Ordered') {
?>
					<input type="text" name="Part_no" class='W200' value="<?php echo htmlspecialchars($PR_PartNum); ?>">
<?php
	} else {
?>
					<input type="hidden" name="Part_no" class='W200'><?php echo $PR_PartNum ?>
<?php
	}
?>
				</td>
                <td height="40">Serial No : </td>
                <td height="40">
<?php
	if ($ItemStatus == 'Ordered') {
?>
					<input type="text" name="Serial_no" class='W200' value="<?php echo htmlspecialchars($Serial_Num); ?>">
<?php
	} else {
?>
					<input type="hidden" name="Serial_no" class='W200'><?php echo $Serial_Num ?>
<?php
	}
?>
				</td>
              </tr>



            <?php } ?>


            <tr>
              <td height="19" colspan="4">
                <table width="982" border=0 cellpadding="0" cellspacing="1" class=table>
                  <tr class='THeader'>
                    <td height="23" align=left valing="top">
                      <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                        <tr class='THeader'>
                          <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                        </tr>
                        <tr bgcolor="#999999">
                          <td height="23" align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>ID</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>File Attachment </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create Date</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create User</font>
                              </strong></div>
                          </td>

                        </tr>
                        <?php

                        $i = 1;
                        if ($logArr) {
                          foreach ($logArr as $row) {

                            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                            $first_name = $DBTrow_signedco[0] ?? '';
                            $second_name = $DBTrow_signedco[1] ?? '';
                            $nick_name = $DBTrow_signedco[2] ?? '';
                            $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                            $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                            $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                            $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                            $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));



                        ?>
                            <tr class=TEven>
                              <td height="23" align=left valing="top">
                                <div align="center"><?php echo $i ?>
                                </div>
                              </td>
                              <td align=left valing="top"><?php
                                                          //modified by karen 2009-11-20 #3574

                                                          //php echo $row['DocType'] 

                                                          $tmpDocType = $row['DocType'];
                                                          $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                          $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                          $doctype_row = mysqli_fetch_object($doctype_res);
                                                          echo $doctype_row->Description;
                                                          ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><?php echo $row['Description'] ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                            $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                            $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                            $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                            echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo $LogDate_1 ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo  $LogUser ?> <div align="left"></div>
                              </td>

                            </tr>
                        <?php
                            $i = $i + 1;
                          }
                        } ?>
                      </table>
                    </td>

                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19" colspan="4">
                <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                  <tr class='THeader'>
                    <td height="23" colspan="9" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                  </tr>
                  <tr bgcolor="#999999">
<?php
	if ($ItemStatus <> 'Ordered') {
?>
                    <td width="1%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>&nbsp;</font>
                        </strong></div>
                    </td>
<?php
	}
?>
                    <td width="6%" height="23" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>ID</font>
                        </strong></div>
                    </td>
                    <td width="12%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Receive Date </font>
                        </strong></div>
                    </td>
                    <td width="20%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Confirm Date </font>
                        </strong></div>
                    </td>
                    <td width="11%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receive Qty </font>
                        </strong></div>
                    </td>
                    <td width="13%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving From</font>
                        </strong></div>
                    </td>
                    <td width="11%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving To</font>
                        </strong></div>
                    </td>
                    <td width="18%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create Date</font>
                        </strong></div>
                    </td>
                    <td width="9%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create User</font>
                        </strong></div>
                    </td>
                  </tr>
                  <?php


                  $i = 1;

				if ($ItemStatus <> 'Ordered') {
					$logSql_recX = "SELECT * FROM tblPCReceipts WHERE CostItemID = '$ID' ORDER BY ID ASC";
					$logResult_recX = mysqli_query($insightDBConn, $logSql_recX);
					$logArr_rec = array();
					$w = 0;
					while ($logRow_rec = mysqli_fetch_assoc($logResult_recX)) {
						$logArr_rec[] = $logRow_rec;
						$w = $w + 1;
					}
				}

                  if ($logArr_rec) {
                    foreach ($logArr_rec as $row_rec) {

					  $confirmed = ($row_rec['ConfirmFlag'] == 1 ? true : false);
					  $RID = $row_rec['ID'];

                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';
                      $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;



                      if ($row_rec['ReceiveDate'] <> '') {
                        $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                      }

                      if ($row_rec['ConfirmDate']  <> '') {
                        $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                      }


                      if ($row_rec['DateFrom']  <> '') {
                        $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                        $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                        $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                        $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                      }

                      if ($row_rec['DateTo']  <> '') {
                        $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                        $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                        $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                        $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                      }

                      if ($row_rec['CreateDate']  <> '') {
                        $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                        $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                        $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                        $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                      }

                  ?>
                      <tr class=TEven>
<?php
	if ($ItemStatus <> 'Ordered') {
?>
                        <td align=left valing="top">
                          <div align="center"><input type="checkbox" name="receiptLog[]" value="<?php echo $RID ?>" <?php if ($confirmed) echo "checked disabled"; ?>></input></div>
                        </td>
<?php
	}
?>
                        <td height="23" align=left valing="top">
                          <div align="center"><?php echo $i ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ReceiveDate ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ConfirmDate ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateFrom ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateTo ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"><?php echo $CreateDate ?></div>
                        </td>
                        <td align=left valing="top"><?php echo  $ReceiveUser ?></td>
                      </tr>
                  <?php

                      $i = $i + 1;
                    }
                  } ?>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
<?php
		if ($ItemStatus == 'Ordered') {
?>
            <tr>
              <td height="19">Actual Delivery Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="ReadyDateDiv"><script type="text/javascript">
                  dateInput('ReadyDateDiv', 'ReadyDate:changedReadyDate', '<?php echo $ReadyDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="32">Vendor Billing Start Date <span class="style1">*</span> </td>
              <td height="32">
                <div id="StartDateDiv"><script type="text/javascript">
                  dateInput('StartDateDiv', 'StartDate:changedStartDate', '<?php echo $StartDate; ?>');
                  <?php if ($Header_OrderType == 'RENEW') { ?>

                    function changedStartDate() {
                      if (this.document.Input.StartDate_year.value > 0 && this.document.Input.StartDate_month.value > 0 && this.document.Input.StartDate_day.value > 0) {
                        var month = this.document.Input.StartDate_month.value - 1;
                        var date = new Date(this.document.Input.StartDate_year.value, month, this.document.Input.StartDate_day.value);
                        date.setDate(date.getDate() - 1);
                        this.document.Input.PrevID_TermDate_year.value = date.getFullYear();
                        this.document.Input.PrevID_TermDate_month.value = date.getMonth() + 1;
                        this.document.Input.PrevID_TermDate_day.value = date.getDate();
                        this.document.Input.PrevID_TermDate_temp_year.value = date.getFullYear();
                        this.document.Input.PrevID_TermDate_temp_month.value = date.getMonth() + 1;
                        this.document.Input.PrevID_TermDate_temp_day.value = date.getDate();
                        var paidBeyond = false;
                        if (this.document.Input.valid_8045.value == 'Yes') {
                          var month = this.document.Input.StartDate_month.value;
                          if (month.length == 1)
                            month = "0" + month;
                          var day = this.document.Input.StartDate_day.value;
                          if (day.length == 1)
                            day = "0" + day;
                          var startDate = this.document.Input.StartDate_year.value + "-" + month + "-" + day;
                          if (startDate <= "<?php echo $max_date_to ?>") {
                            paidBeyond = true;
                            <?php
                            $new_start_date = date('Y-m-d', strtotime('+1 day', strtotime($max_date_to)));
                            $start_array = explode("-", $new_start_date);
                            ?>
                            alert("Old cost item already paid till <?php echo $max_date_to; ?>. Receiving Start Date is set to <?php echo $new_start_date; ?>");
                          }
                        }
                        if (paidBeyond) {
                          this.document.Input.RecvStartDate_year.value = <?php echo $start_array[0] ?>;
                          this.document.Input.RecvStartDate_month.value = <?php echo $start_array[1] ?>;
                          this.document.Input.RecvStartDate_day.value = <?php echo $start_array[2] ?>;
                          this.document.Input.RecvStartDate_temp_year.value = <?php echo $start_array[0] ?>;
                          this.document.Input.RecvStartDate_temp_month.value = <?php echo $start_array[1] ?>;
                          this.document.Input.RecvStartDate_temp_day.value = <?php echo $start_array[2] ?>;
                        } else {
                          this.document.Input.RecvStartDate_year.value = this.document.Input.StartDate_year.value;
                          this.document.Input.RecvStartDate_month.value = this.document.Input.StartDate_month.value;
                          this.document.Input.RecvStartDate_day.value = this.document.Input.StartDate_day.value;
                          this.document.Input.RecvStartDate_temp_year.value = this.document.Input.StartDate_year.value;
                          this.document.Input.RecvStartDate_temp_month.value = this.document.Input.StartDate_month.value;
                          this.document.Input.RecvStartDate_temp_day.value = this.document.Input.StartDate_day.value;
                        }
                      }
                    }
                  <?php } ?>
                </script></div>
              </td>
              <td height="32">&nbsp;</td>
              <td height="32">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
<?php
		if ($ActionType <> 'New Goods') {
?>
            <tr>
              <td height="19">Vendor Billing Stop Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="EndDateDiv"><script type="text/javascript">
                  dateInput('EndDateDiv', 'EndDate:changedEndDate', '<?php echo $EndDate; ?>');
                  <?php if ($Header_OrderType == 'RENEW') { ?>

                    function changedEndDate() {
                      if (this.document.Input.EndDate_year.value > 0 && this.document.Input.EndDate_month.value > 0 && this.document.Input.EndDate_day.value > 0) {
                        var paidBeyond = false;
                        if (this.document.Input.valid_8045.value == 'Yes') {
                          var month = this.document.Input.EndDate_month.value;
                          if (month.length == 1)
                            month = "0" + month;
                          var day = this.document.Input.EndDate_day.value;
                          if (day.length == 1)
                            day = "0" + day;
                          var endDate = this.document.Input.EndDate_year.value + "-" + month + "-" + day;
                          if (endDate <= "<?php echo $max_date_to ?>") {
                            paidBeyond = true;
                            <?php $new_end_date = date('Y-m-d', strtotime('+1 day', strtotime($max_date_to)));
                            $end_array = explode("-", $new_end_date);
                            ?>
                            alert("Old cost item already paid till <?php echo $max_date_to; ?>. Receiving End Date is set to <?php echo $new_end_date; ?>");
                          }
                        }
                        if (paidBeyond) {
                          this.document.Input.RecvEndDate_year.value = <?php echo $end_array[0] ?>;
                          this.document.Input.RecvEndDate_month.value = <?php echo $end_array[1] ?>;
                          this.document.Input.RecvEndDate_day.value = <?php echo $end_array[2] ?>;
                          this.document.Input.RecvEndDate_temp_year.value = <?php echo $end_array[0] ?>;
                          this.document.Input.RecvEndDate_temp_month.value = <?php echo $end_array[1] ?>;
                          this.document.Input.RecvEndDate_temp_day.value = <?php echo $end_array[2] ?>;
                        } else {
                          this.document.Input.RecvEndDate_year.value = this.document.Input.EndDate_year.value;
                          this.document.Input.RecvEndDate_month.value = this.document.Input.EndDate_month.value;
                          this.document.Input.RecvEndDate_day.value = this.document.Input.EndDate_day.value;
                          this.document.Input.RecvEndDate_temp_year.value = this.document.Input.EndDate_year.value;
                          this.document.Input.RecvEndDate_temp_month.value = this.document.Input.EndDate_month.value;
                          this.document.Input.RecvEndDate_temp_day.value = this.document.Input.EndDate_day.value;
                        }
                      }
                    }
                  <?php } ?>
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
<?php
		}
?>
<?php
		if ($PrevID == '') {
?>
                  <input type="hidden" name="PrevID_TermDate_year">
                  <input type="hidden" name="PrevID_TermDate_month">
                  <input type="hidden" name="PrevID_TermDate_day">
<?php
		} else {
?>
            <tr>
                <td height="19">Actual Term. Date of Old Cost Item <span class="style1">*</span> </td>
                <td height="19">
                  <div id="PrevID_TermDateDiv"><script type="text/javascript">
                    dateInput('PrevID_TermDateDiv', 'PrevID_TermDate:changedPrevID_TermDate', '<?php echo $PrevID_TermDate; ?>')
                  </script></div>
                </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
<?php
		}
?>
            <tr>
              <td height="19">Vendor Order Ref. Number </td>
              <td height="19"><input type="text" name="vendor_order_ref_no" value="<?php echo $VendorDocNum ?>"></td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Circuit ID </td>
              <td height="19"><input type="text" name="vendor_circuit_id" value="<?php echo $VendorCircuitID ?>"></td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Receipt Date <span class="style1">*</span><br><span class="style2">For confirm receipt only</span></td>
              <td height="19">
                <div id="FirstReceiveDateDiv"><script type="text/javascript">
                  dateInput('FirstReceiveDateDiv', 'FirstReceiveDate:changedFirstReceiveDate', '<?php echo $FirstReceiveDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
<?php
		} else {
?>
              <tr>
                <td height="19">Actual Delivery Date </td>
                <td><?php echo $ReadyDate; ?> </td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="32">Vendor Billing Start Date </td>
                <td><?php echo $StartDate; ?> </td>
                <td height="32">&nbsp;</td>
                <td height="32">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
<?php
		if ($ActionType <> 'New Goods') {
?>
              <tr>
                <td height="19">Vendor Billing Stop Date</td>
                <td><?php echo $EndDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
<?php
		}
?>
              <tr>
                <td height="19">Vendor Actual Term. Date</td>
                <td><?php echo $TermDate; ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Order Ref. Number </td>
                <td><?php echo $VendorDocNum ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">Vendor Circuit ID </td>
                <td><?php echo $VendorCircuitID ?></td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
              <tr>
                <td height="19">&nbsp;</td>
                <td>&nbsp;</td>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              </tr>
<?php
		}
?>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>

            <tr>
              <td height="19">&nbsp;</td>
              <td>&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td colspan='4'>
                <table width="800" border="1" cellspacing="0" cellpadding="2" class="TContent">
                  <tr>
                    <td height='19' colspan='2' class='THeader'><strong>Cost Item Event Log Input</strong></td>
                  </tr>
                  <tr>
                    <td class='Title' width='30' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Ref</font>
                    </td>
                    <td width="30">
                      <font size=1>1</font>
                    </td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Type</font>
                    </td>
                    <td><select class='w250' name='Log_EventType'>
                        <option value=''></option>
                        <?php //modified by karen 2009-11-20 #3574 
                        $SQL = "SELECT * FROM `tblGenericCode` 
                WHERE codeType = 'DocType'
                AND CodeCat = 'EventLogCI'
                AND ActiveFlag = '1'
                ORDER BY Sequence
              ";
                        $doc_res = mysqli_query($insightDBConn, $SQL);
                        while ($doc_row = mysqli_fetch_object($doc_res)) {
                        ?>
                          <option value='<?= $doc_row->CodeValue ?>'><?= $doc_row->Description ?></option>

                        <?php
                        } //end while
                        ?>
                      </select></td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Details</font>
                    </td>
                    <td><textarea cols='70' rows='5' name='Log_Description' value=''></textarea></td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>File Attachment</font>
                    </td>
                    <td class='Title' bgcolor='999999'><input type='file' name='userfile' value=''></td>
                </table>
              </td>
            </tr>
          </table>
          <table width="100%" height="72" border="0" cellpadding="0" cellspacing="0">

            <tr>
              <td height="36">&nbsp;</td>
              <td>&nbsp;</td>
            </tR>
            <tr>
              <td width="369" height="36">&nbsp;</td>
              <td width="637">
<?php
		if ($ItemStatus == 'Ordered') {
?>
                <input type='button' name="action12" value='Save' onClick='javascript:save();' class='W100'>
                <input type='button' name="action" value=' Confirm and Continue ' onClick='javascript:save1();' class='W200'>
<?php
		} else {
?>
                <input type='button' name="action12" value='Save' onClick='javascript:save3();' class='W100'>
                <input type='button' name="action" value=' Confirm Receipt ' onClick='javascript:save2();' class='W200'>
<?php
		}
?>
                <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                <input type="hidden" name="textfield">
                <input type="hidden" name="ID" value="<?php echo $ID ?>">
                <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                <input type="hidden" name="Quantity" value="<?php echo $Quantity ?>">
                <input type="hidden" name="MAX_FILE_SIZE" value="100000" />
                <input type="hidden" name="ItemCode" value="<?php echo $ItemCode ?>">
                <input type="hidden" name="Header_Make" value="<?php echo $Header_Make ?>"><input type="hidden" name="Header_ModelNum" value="<?php echo $Header_ModelNum ?>"><input type="hidden" name="Header_PartNum" value="<?php echo $Header_PartNum ?>"><input type="hidden" name="Header_OrderType" value="<?php echo $Header_OrderType ?>">
                <input type="hidden" name="StartDate_oldcostitem_day" value="<?php echo $StartDate_oldcostitem_day ?>">
                <input type="hidden" name="StartDate_oldcostitem_month" value="<?php echo $StartDate_oldcostitem_month ?>">
                <input type="hidden" name="StartDate_oldcostitem_year" value="<?php echo $StartDate_oldcostitem_year ?>">
                <input type="hidden" name="EndDate_oldcostitem_day" value="<?php echo $EndDate_oldcostitem_day ?>">
                <input type="hidden" name="EndDate_oldcostitem_month" value="<?php echo $EndDate_oldcostitem_month ?>">
                <input type="hidden" name="EndDate_oldcostitem_year" value="<?php echo $EndDate_oldcostitem_year ?>">
                <input type="hidden" name="last_ConfirmDate_day" value="<?php echo $last_ConfirmDate_day ?>">
                <input type="hidden" name="last_ConfirmDate_month" value="<?php echo $last_ConfirmDate_month ?>">
                <input type="hidden" name="last_ConfirmDate_year" value="<?php echo $last_ConfirmDate_year ?>">
                <input type="hidden" name="Event_log_4181" value="<?php echo $Event_log_4181 ?>">
                <input type="hidden" name="PrevID" value="<?php echo $PrevID ?>">

                <input type="hidden" name="change_ponum" value="<?php echo $change_ponum ?>"> <input type="hidden" name="Oldcostitem_ItemStatus" value="<?php echo $Oldcostitem_ItemStatus ?>">
              </td>
              <input type="hidden" name="valid_8045" value="<?php echo $valid_8045 ?>">
              <input type="hidden" name="max_date_to" value="<?php echo $max_date_to ?>">
              <input type="hidden" name="Act" value="Edit">

            </tR>

          </table>





          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="100">&nbsp;</td>
              <td width="920">&nbsp;</td>
            </tr>

          </table>

          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="135" height="25">&nbsp;</td>
              <td width="885">
                <p>&nbsp;</p><br>
                <div align="right">
                </div>
              </td>
            </tr>
          </table>

        </td>
      </tr>
    </table>
  </form>

  </BODY>
  </CENTER>


  </HTML>
<?php
} else if ($ItemCode == 'MRC') {

  ?>



  <HTML>

  <HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">



    <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
      function openWindow1(file, width, height, scroll) {
        temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }

      self.moveTo(0, 0)
      self.resizeTo(screen.availWidth, screen.availHeight)


      document.onmousedown = "if (event.button==2) return false";
      document.oncontextmenu = new Function("return false");

      document.onkeydown = showDown;

      function showDown(evt) {
        evt = (evt) ? evt : ((event) ? event : null);
        if (evt) {
          if (event.keyCode == 8 && (event.srcElement.type != "text" && event.srcElement.type != "textarea" && event.srcElement.type != "password")) {
            // When backspace is pressed but not in form element 
            cancelKey(evt);
          } else if (event.keyCode == 116) {
            // When F5 is pressed 
            cancelKey(evt);
          } else if (event.keyCode == 122) {
            // When F11 is pressed 
            cancelKey(evt);
          } else if (event.ctrlKey && (event.keyCode == 78 || event.keyCode == 82)) {
            // When ctrl is pressed with R or N 
            cancelKey(evt);
          } else if (event.altKey && event.keyCode == 37) {
            // stop Alt left cursor 
            return false;
          }
        }
      }

      function cancelKey(evt) {
        if (evt.preventDefault) {
          evt.preventDefault();
          return false;
        } else {
          evt.keyCode = 0;
          evt.returnValue = false;
        }
      }








      function save() {

        if ((this.document.Input.FirstReceiveDate_year.value != '' && this.document.Input.FirstReceiveDate_month.value != '')) {
          statement = "Receive Date will not be saved.";

        } else {

          statement = "The record will be saved! Are you sure?";

        }

        if (window.confirm(statement)) {

          this.document.Input.submit();
          this.document.Input.textfield.value = '';


        }

      }


      function openWindow(file, width, height, status, scroll) {

        temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }


      function exitbtn() {
        window.close();
      }

      function save1() {
        //New Version

        var month = this.document.Input.PrevID_TermDate_month.value;
        if (month.length == 1)
          month = "0" + month;
        var day = this.document.Input.PrevID_TermDate_day.value;
        if (day.length == 1)
          day = "0" + day;
        var prevTermDate = this.document.Input.PrevID_TermDate_year.value + "-" + month + "-" + day;

        if (this.document.Input.ReadyDate_year.value == '' || this.document.Input.ReadyDate_month.value == '') {
          alert("Please input Actual Delivery Date !");
          this.document.Input.ReadyDate_year.focus();
        } else if (this.document.Input.StartDate_year.value == '' || this.document.Input.StartDate_month.value == '') {
          alert("Please input Vendor Billing Start Date!");
          this.document.Input.StartDate_year.focus();
        } else if (this.document.Input.EndDate_year.value == '' || this.document.Input.EndDate_month.value == '') {
          alert("Please input Vendor Billing Stop Date!");
          this.document.Input.EndDate_year.focus();
        } else if (this.document.Input.vendor_circuit_id.value == '') {
          alert("Please input Vendor Circuit ID!");
          this.document.Input.vendor_circuit_id.focus();

        } else if (this.document.Input.PCCWGServiceID.value == '') {
          alert("Please input PCCWG Service ID!");
          this.document.Input.PCCWGServiceID.focus();
        } else if (this.document.Input.FirstReceiveDate_year.value == '' || this.document.Input.FirstReceiveDate_month.value == '') {
          alert("Please input Receipt Date!");
          this.document.Input.FirstReceiveDate_year.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Vendor Billing Start Date must be later than Actual Handover Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.EndDate_year.value - this.document.Input.StartDate_year.value) < 0) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_year.focus();

        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.EndDate_month.value - this.document.Input.StartDate_month.value) < 0)) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_month.focus();
        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.EndDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.EndDate_day.value - this.document.Input.StartDate_day.value) < 0)) {
          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_day.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.StartDate_year.value) > 0) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.StartDate_month.value) > 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.StartDate_day.value) > 0)) {
          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if (this.document.Input.Make.value != '' && this.document.Input.Model_no.value != '' && this.document.Input.Part_no.value != '' && this.document.Input.Serial_no.value == '') {
          alert("Please Input Serial No!");
          this.document.Input.Serial_no.focus();
        } else if ((this.document.Input.Make.value == '' || this.document.Input.Model_no.value == '' || this.document.Input.Part_no.value == '' || this.document.Input.Serial_no.value == '') && (this.document.Input.Header_OrderType.value == 'New_Goods') && (this.document.Input.Header_Make.value != '' || this.document.Input.Header_ModelNum.value != '' || this.document.Input.Header_PartNum.value != '')) {
          alert("Make, ModelNum, PartNum, Serial No cannot be null! Please input values!");
          this.document.Input.Make.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.StartDate_oldcostitem_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) <= 0)) {
          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && (this.document.Input.PrevID_TermDate_year.value == '' || this.document.Input.PrevID_TermDate_month.value == '')) {
          alert("Please input Actual Termination Date of Old Cost Item!");
          this.document.Input.PrevID_TermDate_year.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.EndDate_oldcostitem_year.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_year.focus();

        } else if (this.document.Input.PrevID_TermDate_year.value != '' && (this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.EndDate_oldcostitem_month.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.EndDate_oldcostitem_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.EndDate_oldcostitem_day.value) > 0)) {
          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != ''

          &&
          ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);


          this.document.Input.PrevID_TermDate_year.focus();

        } else if ((this.document.Input.PrevID_TermDate_year.value != ''

            &&
            this.document.Input.PrevID_TermDate_year.value == this.document.Input.StartDate_oldcostitem_year.value)

          &&
          ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != ''

            &&
            this.document.Input.PrevID_TermDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) &&

          (this.document.Input.PrevID_TermDate_month.value == this.document.Input.StartDate_oldcostitem_month.value)

          &&
          ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) < 0)) {
          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && this.document.Input.Header_OrderType.value == '') {
          alert("Do not allow receive for Cost Item without PR but with Old Cost Item!");
        } else if (this.document.Input.Oldcostitem_ItemStatus.value != 'Active' && this.document.Input.Oldcostitem_ItemStatus.value != '' && (this.document.Input.Header_OrderType.value == 'RENEW' || this.document.Input.Header_OrderType.value == 'UPGRADE' || this.document.Input.Header_OrderType.value == 'DOWNGRADE' || this.document.Input.Header_OrderType.value == 'RELOCATE' || this.document.Input.Header_OrderType.value == 'ASSIGNMENT')) {
          alert("Old cost item is not active, receiving cannot be done!");
        } else if (this.document.Input.Oldcostitem_ItemStatus.value != 'Terminated' && this.document.Input.Oldcostitem_ItemStatus.value != '' && this.document.Input.Header_OrderType.value == 'REPLACE') {
          alert("Old cost item is not terminated, receiving cannot be done!");
        } else if ((this.document.Input.Event_log_4181.value == 0 || this.document.Input.Event_log_4181.value == '') && (this.document.Input.Log_EventType.value != 'DNOTE' || (this.document.Input.Log_EventType.value == 'DNOTE' && (this.document.Input.Log_Description.value == '' && this.document.Input.userfile.value == '')))) {
          alert("Please input Event Log for Delivery Note / Receiving Document when CONFIRM RECEIPT!");
          this.document.Input.Log_Description.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.EndDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.EndDate_month.value) && (this.document.Input.StartDate_day.value == this.document.Input.EndDate_day.value)) { // In MRC insert Receipt must have distance between Billing End Date and Billing Start Date
          alert("Vender Billing End Date must be later then Vender Billing Start Date!");
          this.document.Input.EndDate_year.focus();
        } else {
          var passWarning = true;
          if (passWarning && (this.document.Input.change_ponum.value == 'N')) {
            if (!window.confirm("PO number is invalid, do you want to remove the PO number?")) {
              passWarning = false;
              this.document.Input.PCCWGServiceID.focus();
            }
          }
          <?php if ($Header_OrderType != 'RENEW') { ?>
            if (passWarning && (this.document.Input.valid_8045.value == 'Yes') && (this.document.Input.max_date_to.value > prevTermDate)) {
              if (!window.confirm("Old cost item already paid beyond actual termination date (last paid date: <?php echo $max_date_to ?>). Do you want to keep the Actual Term Date of Old Cost Item?")) {
                passWarning = false;
                this.document.Input.PrevID_TermDate_temp_year.focus();
              }
            }
          <?php } ?>
          if (passWarning) {
            if (window.confirm('The record will be saved & confirmed receipt. Are you sure?')) {
              btntoggle(true);
              this.document.Input.textfield.value = 100;
              this.document.Input.submit();
            }
          }
        }

      }

      function btntoggle(s) {
        var sbtn = document.Input.elements["action"];
        if (sbtn) {
          if (sbtn.length) {
            for (var i = 0, o; o = sbtn[i]; i++) {
              o.disabled = s;
            }
          } else sbtn.disabled = s;
        }
      }
    </script>
    <style type="text/css">
      .style1 {
        color: #FF0000
      }

      .style2 {
        color: #000000
      }
    </style>
    <script type="text/javascript" src="date_input.js"></script>
  </head>

  <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <table width="1000" border="0" cellspacing="0" cellpadding="0">

      <tr>
        <td class="TContent">
          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr class="THeader">
              <td width="192" height="40">Cost Item </td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
            </tr>
            <tr>
              <td width="192" height="40">Cost Item ID :</td>
              <td width="302" height="40">
                <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
              </td>
              <td height="38">Create User : </td>
              <td width="340" height="38"> <?php echo $CreateUser ?> </td>
              <?php $date = date("Y-m-d H:i:s"); ?>
            </tr>

            <tr>
              <td width="192" height="40">Status : </td>
              <td width="302" height="40"><?php echo $ItemStatus ?></td>
              <td width="186" height="38">Create Date : </td>
              <td height="38"><?php echo $CreateDate_1 ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Signed Company : </td>
              <td height="42"><?php echo $SignedCo ?></td>
              <td width="186" height="41">Last Update User : </td>
              <td height="41"><?php echo $LastUpdUser ?> </td>
            </tr>
            <tr>
              <td width="192" height="40">Vendor Type : </td>
              <td width="302" height="42">
                <?php echo $VendorType ?></td>
              <td height="41">Last Update Date : </td>
              <td height="41"> <?php echo $LastUpdDate_1 ?></td>
            </tr>
            <tr>
              <td height="40">Vendor : </td>
              <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
              <td height="31">Old Cost Item :</td>
              <td height="31"><?php echo  $PrevID  ?></td>
            </tr>
            <tr>
              <td height="40">PR : </td>
              <td height="42"><?php echo $ReqDetailID ?></td>
              <td height="31">Requester : </td>
              <td height="31"><?php echo  $RequestUser ?></td>
            </tr>
            <tr>
              <td height="40">Action Type : </td>
              <td height="42"><?php echo $ActionType ?></td>
              <td height="31">&nbsp;</td>
              <td height="31">&nbsp;</td>
            </tr>


            <tr>
              <td height="25" colspan="4">
                <hr noshade size="1">
              </td>
            </tr>
            <tr>
              <td height="40">Cost Type : </tD>
              <tD><?php echo $CostType ?></td>
              <td height="52">Issue PO : </td>
              <td height="52"><?php echo $POFlag ?></td>
            </tr>
            <tr>
              <td height="40">Item Category : </tD>
              <tD><?php echo $CostCat ?></td>
              <td height="51">PO Number :</td>
              <td height="51"><?php echo $PONum ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Item Sub Category :</td>
              <td width="302"><?php echo $CostSubcat ?> </td>
              <td height="43">PO Item Number :</td>
              <td height="43"><?php echo  $POLineNum ?></td>
            </tr>
            <tr>
              <td height="40">Reach Cost Type : </td>
              <td height="55"><?php echo $ReachCost  ?></td>
              <td height="55">PO Date : </td>
              <td height="55"><?php echo  $PODate ?></td>
            </tr>
            <tr>
              <td height="40">SR Number :</td>
              <td height="48"><?php echo   $SRNum ?></td>
              <td height="48">LIS PO Number :</td>
              <td height="48"><?php echo $LISPONum  ?></td>
            </tr>
            <tr>
              <td height="48">Service ID :</td>
              <td colspan="3" height="48"><?php echo $USN ?></td>
            </tr>
            <tr>
              <td height="40">Project Number :</td>
              <td height="45"><?php echo $ProjectNum ?></td>
              <td height="45">Vendor Contact Name : </td>
              <td height="45"><?php echo $VendorContact  ?></td>
            </tr>
            <tr>
              <td height="40">PopID : </td>
              <td height="45"><?php echo $PopID ?></td>
              <td height="52">Billing Type :</td>
              <td height="52"><?php echo $BillingPeriod   ?>
            </tr>
            <tr>
              <td height="40">GL Account Code :</td>
              <td height="52"><?php echo $GLCode ?></td>
              <td height="52" valign="middle">Termination Notice (Days):</td>
              <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
            </tr>
            <tr>
              <td height="40">CCC :</td>
              <td height="52"><?php echo $CCC ?></td>
              <td height="48">Currency :</td>
              <td height="48"><?php echo $Currency   ?>
            </tr>
            <tr>
              <td height="40">WO# :</td>
              <td height="48"><?php echo $WONum ?></td>
              <td height="55" valign="middle">Unit Cost :</td>
              <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
            </tr>
            <tr>
              <td height="40">Description : </td>
              <td height="55">
                <table width="338" height="46" border="0">
                  <tr>
                    <td width="332"><?php echo $Description ?></td>
                  </tr>
                </table>
              </td>
              <td height="50" valign="middle">Qty :</td>
              <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
            </tr>
            <tr>
              <td height="40"> A end Address :</td>
              <td height="50"><?php echo $AendAddrID  ?>

              <td height="57" valign="middle">Total Amount :</td>
              <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
            </tr>
            <tr>
              <td height="40">B end Address :</td>
              <td height="57"><?php echo $BendAddrID  ?>

              <td height="40">Total Amount (USD) :</td>
              <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4)  ?></td>
            </tr>

            <?php if ($Header_Make == ''  && $Header_ModelNum == '' && $Header_PartNum == '') { ?>
              <tr>
                <td height="57"> </td>
                <td height="57"><input type="hidden" name="Make" class='W200'>
                  <input type="hidden" name="Part_no" class='W200'>
                </td>
                <td height="40"> </td>
                <td height="40"><input type="hidden" name="Model_no" class='W200'>
                  <input type="hidden" name="Serial_no" class='W200'>
                </td>
              </tr>

            <?php } else { ?>

              <tr>
                <td height="57">Make : </td>
                <td height="57">
                  <select name="Make" id="Make">
                    <option value=''></option>
                    <?php $sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'Make' and ActiveFlag = '1' ORDER BY Description";
                    $result = mysqli_query($insightDBConn, $sql);


                    while ($DBTrow = mysqli_fetch_row($result)) {
                      $value = $DBTrow[0] ?? '';
                      $Description  = $DBTrow[1] ?? '';
                    ?>
                      <option value='<?php echo htmlspecialchars($value) ?>' <?php if ($PR_Make == $value) echo 'selected'; ?>><?php echo $Description ?></option>
                    <?php
                    } ?>
                  </select>

                </td>
                <td height="40">Model No: </td>
                <td height="40"><input type="text" name="Model_no" class='W200' value="<?php echo htmlspecialchars($PR_ModelNum); ?>"></td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57"><input type="text" name="Part_no" class='W200' value="<?php echo htmlspecialchars($PR_PartNum); ?>"></td>
                <td height="40">Serial No : </td>
                <td height="40"><input type="text" name="Serial_no" class='W200' value="<?php echo htmlspecialchars($Serial_Num); ?>"></td>
              </tr>



            <?php } ?>


            <tr>
              <td height="19" colspan="4">
                <table width="982" border=0 cellpadding="0" cellspacing="1" class=table>
                  <tr class='THeader'>
                    <td height="23" align=left valing="top">
                      <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                        <tr class='THeader'>
                          <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                        </tr>
                        <tr bgcolor="#999999">
                          <td height="23" align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>ID</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>File Attachment </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create Date</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create User</font>
                              </strong></div>
                          </td>

                        </tr>
                        <?php

                        $i = 1;
                        if ($logArr) {
                          foreach ($logArr as $row) {

                            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                            $first_name = $DBTrow_signedco[0] ?? '';
                            $second_name = $DBTrow_signedco[1] ?? '';
                            $nick_name = $DBTrow_signedco[2] ?? '';
                            $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                            $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                            $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                            $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                            $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));



                        ?>
                            <tr class=TEven>
                              <td height="23" align=left valing="top">
                                <div align="center"><?php echo $i ?>
                                </div>
                              </td>
                              <td align=left valing="top"><?php
                                                          //modified by karen 2009-11-20 #3574

                                                          //php echo $row['DocType'] 

                                                          $tmpDocType = $row['DocType'];
                                                          $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                          $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                          $doctype_row = mysqli_fetch_object($doctype_res);
                                                          echo $doctype_row->Description;
                                                          ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><?php echo $row['Description'] ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                            $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                            $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                            $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                            echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo $LogDate_1 ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo  $LogUser ?> <div align="left"></div>
                              </td>

                            </tr>
                        <?php
                            $i = $i + 1;
                          }
                        } ?>
                      </table>
                    </td>

                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19" colspan="4">
                <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                  <tr class='THeader'>
                    <td height="23" colspan="9" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                  </tr>
                  <tr bgcolor="#999999">
                    <td width="6%" height="23" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>ID</font>
                        </strong></div>
                    </td>
                    <td width="12%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Receive Date </font>
                        </strong></div>
                    </td>
                    <td width="20%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Confirm Date </font>
                        </strong></div>
                    </td>
                    <td width="11%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receive Qty </font>
                        </strong></div>
                    </td>
                    <td width="13%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving From</font>
                        </strong></div>
                    </td>
                    <td width="11%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving To</font>
                        </strong></div>
                    </td>
                    <td width="18%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create Date</font>
                        </strong></div>
                    </td>
                    <td width="9%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create User</font>
                        </strong></div>
                    </td>
                  </tr>
                  <?php


                  $i = 1;

                  if ($logArr_rec) {
                    foreach ($logArr_rec as $row_rec) {

                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';
                      $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;



                      if ($row_rec['ReceiveDate'] <> '') {
                        $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                      }

                      if ($row_rec['ConfirmDate']  <> '') {
                        $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                      }


                      if ($row_rec['DateFrom']  <> '') {
                        $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                        $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                        $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                        $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                      }

                      if ($row_rec['DateTo']  <> '') {
                        $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                        $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                        $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                        $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                      }

                      if ($row_rec['CreateDate']  <> '') {
                        $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                        $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                        $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                        $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                      }

                  ?>
                      <tr class=TEven>
                        <td height="23" align=left valing="top">
                          <div align="center"><?php echo $i ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ReceiveDate ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ConfirmDate ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateFrom ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateTo ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"><?php echo $CreateDate ?></div>
                        </td>
                        <td align=left valing="top"><?php echo  $ReceiveUser ?></td>
                      </tr>
                  <?php

                      $i = $i + 1;
                    }
                  } ?>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Actual Delivery Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="ReadyDateDiv"><script type="text/javascript">
                  dateInput('ReadyDateDiv', 'ReadyDate:changedReadyDate', '<?php echo $ReadyDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="32">Vendor Billing Start Date <span class="style1">*</span> </td>
              <td height="32">
                <div id="StartDateDiv"><script type="text/javascript">
                  dateInput('StartDateDiv', 'StartDate:changedStartDate', '<?php echo $StartDate; ?>');
                  <?php if ($Header_OrderType == 'RENEW') { ?>

                    function changedStartDate() {
                      if (this.document.Input.StartDate_year.value > 0 && this.document.Input.StartDate_month.value > 0 && this.document.Input.StartDate_day.value > 0) {
                        var month = this.document.Input.StartDate_month.value - 1;
                        var date = new Date(this.document.Input.StartDate_year.value, month, this.document.Input.StartDate_day.value);
                        date.setDate(date.getDate() - 1);
                        this.document.Input.PrevID_TermDate_year.value = date.getFullYear();
                        this.document.Input.PrevID_TermDate_month.value = date.getMonth() + 1;
                        this.document.Input.PrevID_TermDate_day.value = date.getDate();
                        this.document.Input.PrevID_TermDate_temp_year.value = date.getFullYear();
                        this.document.Input.PrevID_TermDate_temp_month.value = date.getMonth() + 1;
                        this.document.Input.PrevID_TermDate_temp_day.value = date.getDate();
                        var paidBeyond = false;
                        if (this.document.Input.valid_8045.value == 'Yes') {
                          var month = this.document.Input.StartDate_month.value;
                          if (month.length == 1)
                            month = "0" + month;
                          var day = this.document.Input.StartDate_day.value;
                          if (day.length == 1)
                            day = "0" + day;
                          var startDate = this.document.Input.StartDate_year.value + "-" + month + "-" + day;
                          if (startDate <= "<?php echo $max_date_to ?>") {
                            paidBeyond = true;
                            <?php
                            $new_start_date = date('Y-m-d', strtotime('+1 day', strtotime($max_date_to)));
                            $start_array = explode("-", $new_start_date);
                            ?>
                            alert("Old cost item already paid till <?php echo $max_date_to; ?>. Receiving Start Date is set to <?php echo $new_start_date; ?>");
                          }
                        }
                        if (paidBeyond) {
                          this.document.Input.RecvStartDate_year.value = <?php echo $start_array[0] ?>;
                          this.document.Input.RecvStartDate_month.value = <?php echo $start_array[1] ?>;
                          this.document.Input.RecvStartDate_day.value = <?php echo $start_array[2] ?>;
                          this.document.Input.RecvStartDate_temp_year.value = <?php echo $start_array[0] ?>;
                          this.document.Input.RecvStartDate_temp_month.value = <?php echo $start_array[1] ?>;
                          this.document.Input.RecvStartDate_temp_day.value = <?php echo $start_array[2] ?>;
                        } else {
                          this.document.Input.RecvStartDate_year.value = this.document.Input.StartDate_year.value;
                          this.document.Input.RecvStartDate_month.value = this.document.Input.StartDate_month.value;
                          this.document.Input.RecvStartDate_day.value = this.document.Input.StartDate_day.value;
                          this.document.Input.RecvStartDate_temp_year.value = this.document.Input.StartDate_year.value;
                          this.document.Input.RecvStartDate_temp_month.value = this.document.Input.StartDate_month.value;
                          this.document.Input.RecvStartDate_temp_day.value = this.document.Input.StartDate_day.value;
                        }
                      }
                    }
                  <?php } ?>
                </script></div>
              </td>
              <td height="32">&nbsp;</td>
              <td height="32">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Billing Stop Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="EndDateDiv"><script type="text/javascript">
                  dateInput('EndDateDiv', 'EndDate:changedEndDate', '<?php echo $EndDate; ?>');
                  <?php if ($Header_OrderType == 'RENEW') { ?>

                    function changedEndDate() {
                      if (this.document.Input.EndDate_year.value > 0 && this.document.Input.EndDate_month.value > 0 && this.document.Input.EndDate_day.value > 0) {
                        var paidBeyond = false;
                        if (this.document.Input.valid_8045.value == 'Yes') {
                          var month = this.document.Input.EndDate_month.value;
                          if (month.length == 1)
                            month = "0" + month;
                          var day = this.document.Input.EndDate_day.value;
                          if (day.length == 1)
                            day = "0" + day;
                          var endDate = this.document.Input.EndDate_year.value + "-" + month + "-" + day;
                          if (endDate <= "<?php echo $max_date_to ?>") {
                            paidBeyond = true;
                            <?php $new_end_date = date('Y-m-d', strtotime('+1 day', strtotime($max_date_to)));
                            $end_array = explode("-", $new_end_date);
                            ?>
                            alert("Old cost item already paid till <?php echo $max_date_to; ?>. Receiving End Date is set to <?php echo $new_end_date; ?>");
                          }
                        }
                        if (paidBeyond) {
                          this.document.Input.RecvEndDate_year.value = <?php echo $end_array[0] ?>;
                          this.document.Input.RecvEndDate_month.value = <?php echo $end_array[1] ?>;
                          this.document.Input.RecvEndDate_day.value = <?php echo $end_array[2] ?>;
                          this.document.Input.RecvEndDate_temp_year.value = <?php echo $end_array[0] ?>;
                          this.document.Input.RecvEndDate_temp_month.value = <?php echo $end_array[1] ?>;
                          this.document.Input.RecvEndDate_temp_day.value = <?php echo $end_array[2] ?>;
                        } else {
                          this.document.Input.RecvEndDate_year.value = this.document.Input.EndDate_year.value;
                          this.document.Input.RecvEndDate_month.value = this.document.Input.EndDate_month.value;
                          this.document.Input.RecvEndDate_day.value = this.document.Input.EndDate_day.value;
                          this.document.Input.RecvEndDate_temp_year.value = this.document.Input.EndDate_year.value;
                          this.document.Input.RecvEndDate_temp_month.value = this.document.Input.EndDate_month.value;
                          this.document.Input.RecvEndDate_temp_day.value = this.document.Input.EndDate_day.value;
                        }
                      }
                    }
                  <?php } ?>
                </script></div>
              </td>
              <?php


              if ($PrevID == '') {  ?>

                <td height="19">
                  <input type="hidden" name="PrevID_TermDate_year">
                  <input type="hidden" name="PrevID_TermDate_month">
                  <input type="hidden" name="PrevID_TermDate_day">
                </td>
                <td height="19">&nbsp;</td>
              <?php } else { ?>

                <td height="19">Actual Term. Date of Old Cost Item <span class="style1">*</span> </td>
                <td height="19">
                  <?php if ($Header_OrderType == 'RENEW') { ?>
                    <input type="hidden" name="PrevID_TermDate_year">
                    <input type="hidden" name="PrevID_TermDate_month">
                    <input type="hidden" name="PrevID_TermDate_day">
                    <div id="PrevID_TermDate_tempDiv"><script type="text/javascript">
                      <?php if ($Header_OrderType == 'RENEW') { ?>
                        // to ensure the day field has 31 days options
                        dateInput('PrevID_TermDate_tempDiv', 'PrevID_TermDate_temp:changedPrevID_TermDate_temp', '<?php echo date('Y'); ?>-12-31');
                        this.document.Input.PrevID_TermDate_temp_year.value = <?php echo ($PrevID_TermDate == null || $PrevID_TermDate == '0000-00-00' ? date('Y', strtotime('-1 day', strtotime($StartDate))) : date('Y', strtotime($PrevID_TermDate))); ?>;
                        this.document.Input.PrevID_TermDate_temp_month.value = <?php echo ($PrevID_TermDate == null || $PrevID_TermDate == '0000-00-00' ? date('n', strtotime('-1 day', strtotime($StartDate))) : date('n', strtotime($PrevID_TermDate))); ?>;
                        this.document.Input.PrevID_TermDate_temp_day.value = <?php echo ($PrevID_TermDate == null || $PrevID_TermDate == '0000-00-00' ? date('j', strtotime('-1 day', strtotime($StartDate))) : date('j', strtotime($PrevID_TermDate))); ?>;
                        this.document.Input.PrevID_TermDate_year.value = this.document.Input.PrevID_TermDate_temp_year.value;
                        this.document.Input.PrevID_TermDate_month.value = this.document.Input.PrevID_TermDate_temp_month.value;
                        this.document.Input.PrevID_TermDate_day.value = this.document.Input.PrevID_TermDate_temp_day.value;
                        this.document.Input.PrevID_TermDate_temp_year.disabled = true;
                        this.document.Input.PrevID_TermDate_temp_month.disabled = true;
                        this.document.Input.PrevID_TermDate_temp_day.disabled = true;
                      <?php } else { ?>
                        dateInput('PrevID_TermDate_tempDiv', 'PrevID_TermDate_temp:changedPrevID_TermDate_temp', '<?php echo $PrevID_TermDate; ?>');
                      <?php } ?>
                    </script></div>
                  <?php } else { ?>
                    <div id="PrevID_TermDateDiv"><script type="text/javascript">
                      dateInput('PrevID_TermDateDiv', 'PrevID_TermDate:changedPrevID_TermDate', '<?php echo $PrevID_TermDate; ?>');
                    </script></div>
                  <?php } ?>
                </td>


              <?php } ?>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>

            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Order Ref. Number </td>
              <td height="19"><input type="text" name="vendor_order_ref_no" value="<?php echo $VendorDocNum ?>"></td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Circuit ID <span class="style1">*</span></td>
              <td height="19"><input type="text" name="vendor_circuit_id" value="<?php echo $VendorCircuitID ?>"></td>
              <?php if ($Header_OrderType  == 'RENEW') { ?>
                <td height="19">Receiving Start Date</td>
                <td height="19">
                  <input type="hidden" name="RecvStartDate_year">
                  <input type="hidden" name="RecvStartDate_month">
                  <input type="hidden" name="RecvStartDate_day">
                  <div id="RecvStartDate_tempDiv"><script type="text/javascript">
                    dateInput('RecvStartDate_tempDiv', 'RecvStartDate_temp:changedRecvStartDate_temp', '<?php echo date('Y'); ?>-12-31');
                    this.document.Input.RecvStartDate_temp_year.value = <?php echo ($RecvStartDate == null || $RecvStartDate == '0000-00-00' ? (($max_date_to == null || $max_date_to == '0000-00-00' || $max_date_to < $StartDate) ? date('Y', strtotime($StartDate)) : date('Y', strtotime('+1 day', strtotime($max_date_to)))) : date('Y', strtotime($RecvStartDate))); ?>;
                    this.document.Input.RecvStartDate_temp_month.value = <?php echo ($RecvStartDate == null || $RecvStartDate == '0000-00-00' ? (($max_date_to == null || $max_date_to == '0000-00-00' || $max_date_to < $StartDate) ? date('n', strtotime($StartDate)) : date('n', strtotime('+1 day', strtotime($max_date_to)))) : date('n', strtotime($RecvStartDate))); ?>;
                    this.document.Input.RecvStartDate_temp_day.value = <?php echo ($RecvStartDate == null || $RecvStartDate == '0000-00-00' ? (($max_date_to == null || $max_date_to == '0000-00-00' || $max_date_to < $StartDate) ? date('j', strtotime($StartDate)) : date('j', strtotime('+1 day', strtotime($max_date_to)))) : date('j', strtotime($RecvStartDate))); ?>;
                    this.document.Input.RecvStartDate_year.value = this.document.Input.RecvStartDate_temp_year.value;
                    this.document.Input.RecvStartDate_month.value = this.document.Input.RecvStartDate_temp_month.value;
                    this.document.Input.RecvStartDate_day.value = this.document.Input.RecvStartDate_temp_day.value;
                    this.document.Input.RecvStartDate_temp_year.disabled = true;
                    this.document.Input.RecvStartDate_temp_month.disabled = true;
                    this.document.Input.RecvStartDate_temp_day.disabled = true;
                  </script></div>
                </td>
              <?php } else { ?>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              <?php } ?>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">PCCWG Service ID <span class="style1">*</span></td>
              <td height="19"><input type="text" name="PCCWGServiceID" value="<?php echo $PCCWGServiceID ?>"></td>
              <?php if ($Header_OrderType  == 'RENEW') { ?>
                <td height="19">Receiving End Date</td>
                <td height="19">
                  <input type="hidden" name="RecvEndDate_year">
                  <input type="hidden" name="RecvEndDate_month">
                  <input type="hidden" name="RecvEndDate_day">
                  <div id="RecvEndDate_tempDiv"><script type="text/javascript">
                    dateInput('RecvEndDate_tempDiv', 'RecvEndDate_temp:changedRecvEndDate_temp', '<?php echo date('Y'); ?>-12-31')
                    this.document.Input.RecvEndDate_temp_year.value = <?php echo ($RecvEndDate == null || $RecvEndDate == '0000-00-00' ? date('Y', strtotime($EndDate)) : date('Y', strtotime($RecvEndDate))); ?>;
                    this.document.Input.RecvEndDate_temp_month.value = <?php echo ($RecvEndDate == null || $RecvEndDate == '0000-00-00' ? date('n', strtotime($EndDate)) : date('n', strtotime($RecvEndDate))); ?>;
                    this.document.Input.RecvEndDate_temp_day.value = <?php echo ($RecvEndDate == null || $RecvEndDate == '0000-00-00' ? date('j', strtotime($EndDate)) : date('j', strtotime($RecvEndDate))); ?>;
                    this.document.Input.RecvEndDate_year.value = this.document.Input.RecvEndDate_temp_year.value;
                    this.document.Input.RecvEndDate_month.value = this.document.Input.RecvEndDate_temp_month.value;
                    this.document.Input.RecvEndDate_day.value = this.document.Input.RecvEndDate_temp_day.value;
                    this.document.Input.RecvEndDate_temp_year.disabled = true;
                    this.document.Input.RecvEndDate_temp_month.disabled = true;
                    this.document.Input.RecvEndDate_temp_day.disabled = true;
                  </script></div>
                </td>
              <?php } else { ?>
                <td height="19">&nbsp;</td>
                <td height="19">&nbsp;</td>
              <?php } ?>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>

            <tr>
              <td height="19">Receipt Date <span class="style1">*</span><br><span class="style2">For confirm receipt only</span></td>
              <td height="19">
                <div id="FirstReceiveDateDiv"><script type="text/javascript">
                  dateInput('FirstReceiveDateDiv', 'FirstReceiveDate:changedFirstReceiveDate', '<?php echo $FirstReceiveDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>

            <tr>
              <td height="19">&nbsp;</td>
              <td>&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td colspan='4'>
                <table width="800" border="1" cellspacing="0" cellpadding="2" class="TContent">
                  <tr>
                    <td height='19' colspan='2' class='THeader'><strong>Cost Item Event Log Input</strong></td>
                  </tr>
                  <tr>
                    <td class='Title' width='30' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Ref</font>
                    </td>
                    <td width="30">
                      <font size=1>1</font>
                    </td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Type</font>
                    </td>
                    <td><select class='w250' name='Log_EventType'>
                        <option value=''></option>
                        <?php //modified by karen 2009-11-20 #3574 
                        $SQL = "SELECT * FROM `tblGenericCode` 
                WHERE codeType = 'DocType'
                AND CodeCat = 'EventLogCI'
                AND ActiveFlag = '1'
                ORDER BY Sequence
              ";
                        $doc_res = mysqli_query($insightDBConn, $SQL);
                        while ($doc_row = mysqli_fetch_object($doc_res)) {
                        ?>
                          <option value='<?= $doc_row->CodeValue ?>'><?= $doc_row->Description ?></option>

                        <?php
                        } //end while
                        ?>
                      </select></td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Details</font>
                    </td>
                    <td><textarea cols='70' rows='5' name='Log_Description' value=''></textarea></td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>File Attachment</font>
                    </td>
                    <td class='Title' bgcolor='999999'><input type='file' name='userfile' value=''></td>
                </table>
              </td>
            </tr>
          </table>
          <table width="100%" height="72" border="0" cellpadding="0" cellspacing="0">

            <tr>
              <td height="36">&nbsp;</td>
              <td>&nbsp;</td>
            </tR>
            <tr>
              <td width="369" height="36">&nbsp;</td>
              <td width="637">
                <input type='button' name="action12" value='Save' onClick='javascript:save();' class='W100'>
                <input type='button' name="action" value=' Confirm Receipt ' onClick='javascript:save1();' class='W200'>
                <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                <input type="hidden" name="textfield">
                <input type="hidden" name="ID" value="<?php echo $ID ?>">
                <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                <input type="hidden" name="Quantity" value="<?php echo $Quantity ?>">
                <input type="hidden" name="MAX_FILE_SIZE" value="100000" />
                <input type="hidden" name="ItemCode" value="<?php echo $ItemCode ?>">
                <input type="hidden" name="Header_Make" value="<?php echo $Header_Make ?>"><input type="hidden" name="Header_ModelNum" value="<?php echo $Header_ModelNum ?>"><input type="hidden" name="Header_PartNum" value="<?php echo $Header_PartNum ?>"><input type="hidden" name="Header_OrderType" value="<?php echo $Header_OrderType ?>">
                <input type="hidden" name="StartDate_oldcostitem_day" value="<?php echo $StartDate_oldcostitem_day ?>">
                <input type="hidden" name="StartDate_oldcostitem_month" value="<?php echo $StartDate_oldcostitem_month ?>">
                <input type="hidden" name="StartDate_oldcostitem_year" value="<?php echo $StartDate_oldcostitem_year ?>">
                <input type="hidden" name="EndDate_oldcostitem_day" value="<?php echo $EndDate_oldcostitem_day ?>">
                <input type="hidden" name="EndDate_oldcostitem_month" value="<?php echo $EndDate_oldcostitem_month ?>">
                <input type="hidden" name="EndDate_oldcostitem_year" value="<?php echo $EndDate_oldcostitem_year ?>">
                <input type="hidden" name="last_ConfirmDate_day" value="<?php echo $last_ConfirmDate_day ?>">
                <input type="hidden" name="last_ConfirmDate_month" value="<?php echo $last_ConfirmDate_month ?>">
                <input type="hidden" name="last_ConfirmDate_year" value="<?php echo $last_ConfirmDate_year ?>">
                <input type="hidden" name="Event_log_4181" value="<?php echo $Event_log_4181 ?>">
                <input type="hidden" name="PrevID" value="<?php echo $PrevID ?>">

                <input type="hidden" name="change_ponum" value="<?php echo $change_ponum ?>"> <input type="hidden" name="Oldcostitem_ItemStatus" value="<?php echo $Oldcostitem_ItemStatus ?>">
              </td>
              <input type="hidden" name="valid_8045" value="<?php echo $valid_8045 ?>">
              <input type="hidden" name="max_date_to" value="<?php echo $max_date_to ?>">
              <input type="hidden" name="Act" value="Edit">

            </tR>

          </table>





          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="100">&nbsp;</td>
              <td width="920">&nbsp;</td>
            </tr>

          </table>

          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="135" height="25">&nbsp;</td>
              <td width="885">
                <p>&nbsp;</p><br>
                <div align="right">
                </div>
              </td>
            </tr>
          </table>

        </td>
      </tr>
    </table>
  </form>

  </BODY>
  </CENTER>


  </HTML>

<?php } else if ($ActionType <> 'New Goods') { ?>

  <HTML>

  <HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">
    <script type="text/javascript" src="date_input.js"></script>

    <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
      function openWindow1(file, width, height, scroll) {
        temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }

      self.moveTo(0, 0)
      self.resizeTo(screen.availWidth, screen.availHeight)

      document.onmousedown = "if (event.button==2) return false";
      document.oncontextmenu = new Function("return false");

      document.onkeydown = showDown;

      function showDown(evt) {
        evt = (evt) ? evt : ((event) ? event : null);
        if (evt) {
          if (event.keyCode == 8 && (event.srcElement.type != "text" && event.srcElement.type != "textarea" && event.srcElement.type != "password")) {
            // When backspace is pressed but not in form element 
            cancelKey(evt);
          } else if (event.keyCode == 116) {
            // When F5 is pressed 
            cancelKey(evt);
          } else if (event.keyCode == 122) {
            // When F11 is pressed 
            cancelKey(evt);
          } else if (event.ctrlKey && (event.keyCode == 78 || event.keyCode == 82)) {
            // When ctrl is pressed with R or N 
            cancelKey(evt);
          } else if (event.altKey && event.keyCode == 37) {
            // stop Alt left cursor 
            return false;
          }
        }
      }

      function cancelKey(evt) {
        if (evt.preventDefault) {
          evt.preventDefault();
          return false;
        } else {
          evt.keyCode = 0;
          evt.returnValue = false;
        }
      }






      function save() {

        this.document.Input.textfield.value = '';

        if ((this.document.Input.FirstReceiveDate_year.value != '' && this.document.Input.FirstReceiveDate_month.value != '')) {
          statement = "Receive Date will not be saved.";

        } else {

          statement = "The record will be saved! Are you sure?";

        }

        if (window.confirm(statement)) {

          this.document.Input.submit();


        }

      }


      function openWindow(file, width, height, status, scroll) {

        temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }


      function exitbtn() {
        window.close();
      }









      function save1() {




        if (this.document.Input.ReadyDate_year.value == '' || this.document.Input.ReadyDate_month.value == '') {
          alert("Please input Actual Delivery Date !");
          this.document.Input.ReadyDate_year.focus();
        } else if (this.document.Input.StartDate_year.value == '' || this.document.Input.StartDate_month.value == '') {
          alert("Please input Vendor Billing Start Date!");
          this.document.Input.StartDate_year.focus();
        } else if (this.document.Input.EndDate_year.value == '' || this.document.Input.EndDate_month.value == '') {
          alert("Please input Vendor Billing Stop Date!");
          this.document.Input.EndDate_year.focus();
        } else if (this.document.Input.qty_receipt.value == '') {
          alert("Please input Received Quantity!");
          this.document.Input.qty_receipt.focus();
        } else if (this.document.Input.qty_receipt.value == 0) {
          alert("Received Quantity should be greater than 0!");
          this.document.Input.qty_receipt.focus();

        } else if (this.document.Input.qty_receipt.value <= 0 || this.document.Input.qty_receipt.value >= 100000000000 || isNaN(this.document.Input.qty_receipt.value)) {
          alert("Received Quantity should be greater than 0 and valid!");
          this.document.Input.qty_receipt.focus();
        } else if ((this.document.Input.Remaining.value - this.document.Input.qty_receipt.value) < 0) {
          alert("Total Received Quantity should not be greater than Quantity ordered!");
          this.document.Input.qty_receipt.focus();
        } else if (this.document.Input.FirstReceiveDate_year.value == '' || this.document.Input.FirstReceiveDate_month.value == '') {
          alert("Please input Receipt Date!");
          this.document.Input.FirstReceiveDate_year.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_month.focus();
        }


        //
        else if ((this.document.Input.EndDate_year.value - this.document.Input.StartDate_year.value) < 0) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_year.focus();

        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.EndDate_month.value - this.document.Input.StartDate_month.value) < 0)) {

          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_month.focus();
        } else if ((this.document.Input.EndDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.EndDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.EndDate_day.value - this.document.Input.StartDate_day.value) < 0)) {
          alert("Vendor Billing Stop Date must be later than Vendor Billing Start Date!");
          this.document.Input.EndDate_day.focus();
        }

        //
        else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        }

        //
        else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.ReadyDate_year.value) < 0 && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.ReadyDate_month.value) < 0) && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.ReadyDate_day.value) < 0) && (this.document.Input.log_no.value == 0)) {
          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        }
        //
        else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.StartDate_year.value) > 0 && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.StartDate_month.value) > 0) && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.StartDate_day.value) > 0) && (this.document.Input.log_no.value == 0)) {
          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.StartDate_oldcostitem_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) <= 0)) {
          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_day.focus();
        }
        //
        else if (this.document.Input.PrevID.value != '' && (this.document.Input.PrevID_TermDate_year.value == '' || this.document.Input.PrevID_TermDate_month.value == '')) {
          alert("Please input Actual Termination Date of Old Cost Item!");
          this.document.Input.PrevID_TermDate_year.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.EndDate_oldcostitem_year.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_year.focus();

        } else if (this.document.Input.PrevID_TermDate_year.value != '' && (this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.EndDate_oldcostitem_month.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.EndDate_oldcostitem_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.EndDate_oldcostitem_day.value) > 0)) {
          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.last_ConfirmDate_year.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);


          this.document.Input.PrevID_TermDate_year.focus();

        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.last_ConfirmDate_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.last_ConfirmDate_month.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.last_ConfirmDate_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.last_ConfirmDate_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.last_ConfirmDate_day.value) < 0)) {
          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        }






        //
        else if (this.document.Input.Receiving_period_from_date_year.value == '' || this.document.Input.Receiving_period_from_date_month.value == '') {
          alert("Please input Receiving Period From Date!");
          this.document.Input.Receiving_period_from_date_year.focus();
        } else if (this.document.Input.Receiving_period_to_date_year.value == '' || this.document.Input.Receiving_period_to_date_month.value == '') {
          alert("Please input Receiving Period To Date!");
          this.document.Input.Receiving_period_to_date_year.focus();
        } else if ((this.document.Input.Receiving_period_to_date_year.value - this.document.Input.Receiving_period_from_date_year.value) < 0) {

          alert("Receiving Period To Date must be later than Receiving Period From Date!");
          this.document.Input.Receiving_period_to_date_year.focus();

        } else if ((this.document.Input.Receiving_period_to_date_year.value == this.document.Input.Receiving_period_from_date_year.value) && ((this.document.Input.Receiving_period_to_date_month.value - this.document.Input.Receiving_period_from_date_month.value) < 0)) {

          alert("Receiving Period To Date must be later than Receiving Period From Date!");
          this.document.Input.Receiving_period_to_date_month.focus();
        } else if ((this.document.Input.Receiving_period_to_date_year.value == this.document.Input.Receiving_period_from_date_year.value) && (this.document.Input.Receiving_period_to_date_month.value == this.document.Input.Receiving_period_from_date_month.value) && ((this.document.Input.Receiving_period_to_date_day.value - this.document.Input.Receiving_period_from_date_day.value) < 0)) {
          alert("Receiving Period To Date must be later than Receiving Period From Date!");
          this.document.Input.Receiving_period_to_date_day.focus();
        } else if (check_receiving_period()) {
          this.document.Input.Receiving_period_to_date_year.focus();
        } else if (this.document.Input.PrevID.value != '' && this.document.Input.Header_OrderType.value == '') {
          alert("Do not allow receive for Cost Item without PR but with Old Cost Item!");
        } else if ((this.document.Input.Event_log_4181.value == 0 || this.document.Input.Event_log_4181.value == '') && (this.document.Input.Log_EventType.value != 'DNOTE' || (this.document.Input.Log_EventType.value == 'DNOTE' && (this.document.Input.Log_Description.value == '' && this.document.Input.userfile.value == '')))) {
          alert("Please input Event Log for Delivery Note / Receiving Document when CONFIRM RECEIPT!");
          this.document.Input.Log_Description.focus();
        } else if (this.document.Input.ItemStatus.value == 'Ordered' && this.document.Input.Oldcostitem_ItemStatus.value != 'Active' && this.document.Input.Oldcostitem_ItemStatus.value != '' && (this.document.Input.Header_OrderType.value == 'RENEW' || this.document.Input.Header_OrderType.value == 'UPGRADE' || this.document.Input.Header_OrderType.value == 'DOWNGRADE' || this.document.Input.Header_OrderType.value == 'RELOCATE' || this.document.Input.Header_OrderType.value == 'ASSIGNMENT')) {
          alert("Old cost item is not active, receiving cannot be done!");
        } else if (this.document.Input.ItemStatus.value == 'Ordered' && this.document.Input.Oldcostitem_ItemStatus.value != 'Terminated' && this.document.Input.Oldcostitem_ItemStatus.value != '' && this.document.Input.Header_OrderType.value == 'REPLACE') {
          alert("Old cost item is not terminated, receiving cannot be done!");
        } else if ((this.document.Input.change_ponum.value == 'N')) {

          var my_string = window.confirm("PO number is invalid, do you want to remove the PO number?");
          if (my_string) {

            this.document.Input.change_ponum.value = 'Y';
            var my_string1 = window.confirm('The record will be confirmed receipt. Are you sure?');

            if (my_string1) {
              this.document.Input.textfield.value = 100;
              this.document.Input.submit();
            } else {
              this.document.Input.ReadyDate_year.focus();
            }

          } else {

            alert("Invalid PO number, receiving cancelled!");
            this.document.Input.ReadyDate_year.focus();
          }
        } else if (window.confirm('The record will be saved & confirmed receipt. Are you sure?')) {

          this.document.Input.textfield.value = 100;

          this.document.Input.submit();
        }


      }

      function check_receiving_period() {
        var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        var rfr_y = Number(this.document.Input.Receiving_period_from_date_year.value);
        var rfr_m = Number(this.document.Input.Receiving_period_from_date_month.value);
        var rfr_d = Number(this.document.Input.Receiving_period_from_date_day.value);
        var rto_y = Number(this.document.Input.Receiving_period_to_date_year.value);
        var rto_m = Number(this.document.Input.Receiving_period_to_date_month.value);
        var rto_d = Number(this.document.Input.Receiving_period_to_date_day.value);
        if (this.document.Input.DateFrom_day) {
          if (this.document.Input.DateFrom_day.length) {
            for (var i = 0; i < this.document.Input.DateFrom_day.length; i++) {
              var fr_y = Number(this.document.Input.DateFrom_year[i].value);
              var fr_m = Number(this.document.Input.DateFrom_month[i].value);
              var fr_d = Number(this.document.Input.DateFrom_day[i].value);
              var to_y = Number(this.document.Input.DateTo_year[i].value);
              var to_m = Number(this.document.Input.DateTo_month[i].value);
              var to_d = Number(this.document.Input.DateTo_day[i].value);
              if (date_overlapping(rfr_y, rfr_m, rfr_d, rto_y, rto_m, rto_d, fr_y, fr_m, fr_d, to_y, to_m, to_d)) {
                alert("Receiving Period From " + rfr_d + "-" + monthNames[rfr_m - 1] + "-" + rfr_y + " To " + rto_d + "-" + monthNames[rto_m - 1] + "-" + rto_y + " overlaps Cost Item Receiving From " + fr_d + "-" + monthNames[fr_m - 1] + "-" + fr_y + " To " + to_d + "-" + monthNames[to_m - 1] + "-" + to_y);
                return true;
              }
            }
          } else {
            var fr_y = Number(this.document.Input.DateFrom_year.value);
            var fr_m = Number(this.document.Input.DateFrom_month.value);
            var fr_d = Number(this.document.Input.DateFrom_day.value);
            var to_y = Number(this.document.Input.DateTo_year.value);
            var to_m = Number(this.document.Input.DateTo_month.value);
            var to_d = Number(this.document.Input.DateTo_day.value);
            if (date_overlapping(rfr_y, rfr_m, rfr_d, rto_y, rto_m, rto_d, fr_y, fr_m, fr_d, to_y, to_m, to_d)) {
              alert("Receiving Period From " + rfr_d + "-" + monthNames[rfr_m - 1] + "-" + rfr_y + " To " + rto_d + "-" + monthNames[rto_m - 1] + "-" + rto_y + " overlaps Cost Item Receiving From " + fr_d + "-" + monthNames[fr_m - 1] + "-" + fr_y + " To " + to_d + "-" + monthNames[to_m - 1] + "-" + to_y);
              return true;
            }
          }
        }
        return false;
      }

      function date_overlapping(fr_y1, fr_m1, fr_d1, to_y1, to_m1, to_d1, fr_y2, fr_m2, fr_d2, to_y2, to_m2, to_d2) {
        var fr1 = fr_y1 * 10000 + fr_m1 * 100 + fr_d1;
        var to1 = to_y1 * 10000 + to_m1 * 100 + to_d1;
        var fr2 = fr_y2 * 10000 + fr_m2 * 100 + fr_d2;
        var to2 = to_y2 * 10000 + to_m2 * 100 + to_d2;
        if ((fr1 <= to2) && (to1 >= fr2))
          return true;
        return false;
      }
    </script>

    <style type="text/css">
      .style1 {
        color: #FF0000
      }

      .style2 {
        color: #000000
      }
    </style>
  </head>

  <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <table width="1000" border="0" cellspacing="0" cellpadding="0">

      <tr>
        <td class="TContent">
          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr class="THeader">
              <td width="192" height="40">Cost Item </td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
            </tr>
            <tr>
              <td width="192" height="40">Cost Item ID :</td>
              <td width="302" height="40">
                <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
              </td>
              <td height="38">Create User : </td>
              <td width="340" height="38"> <?php echo $CreateUser ?> </td>
              <?php $date = date("Y-m-d H:i:s"); ?>
            </tr>

            <tr>
              <td width="192" height="40">Status : </td>
              <td width="302" height="40"><?php echo $ItemStatus ?></td>
              <td width="186" height="38">Create Date : </td>
              <td height="38"><?php echo $CreateDate_1 ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Signed Company : </td>
              <td height="42"><?php echo $SignedCo ?></td>
              <td width="186" height="41">Last Update User : </td>
              <td height="41"><?php echo $LastUpdUser ?> </td>
            </tr>
            <tr>
              <td width="192" height="40">Vendor Type : </td>
              <td width="302" height="42">
                <?php echo $VendorType ?></td>
              <td height="41">Last Update Date : </td>
              <td height="41"> <?php echo $LastUpdDate_1 ?></td>
            </tr>
            <tr>
              <td height="40">Vendor : </td>
              <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
              <td height="31">Old Cost Item :</td>
              <td height="31"><?php echo  $PrevID  ?></td>
            </tr>
            <tr>
              <td height="40">PR : </td>
              <td height="42"><?php echo $ReqDetailID ?></td>
              <td height="31">Requester : </td>
              <td height="31"><?php echo  $RequestUser ?></td>
            </tr>
            <tr>
              <td height="40">Action Type : </td>
              <td height="42"><?php echo $ActionType ?></td>
              <td height="31">&nbsp;</td>
              <td height="31">&nbsp;</td>
            </tr>


            <tr>
              <td height="25" colspan="4">
                <hr noshade size="1">
              </td>
            </tr>
            <tr>
              <td height="40">Cost Type : </tD>
              <tD><?php echo $CostType ?></td>
              <td height="52">Issue PO : </td>
              <td height="52"><?php echo $POFlag ?></td>
            </tr>
            <tr>
              <td height="40">Item Category : </tD>
              <tD><?php echo $CostCat ?></td>
              <td height="51">PO Number :</td>
              <td height="51"><?php echo $PONum ?></td>
            </tr>
            <tr>
              <td width="192" height="40">Item Sub Category :</td>
              <td width="302"><?php echo $CostSubcat ?> </td>
              <td height="43">PO Item Number :</td>
              <td height="43"><?php echo  $POLineNum ?></td>
            </tr>
            <tr>
              <td height="40">Reach Cost Type : </td>
              <td height="55"><?php echo $ReachCost  ?></td>
              <td height="55">PO Date : </td>
              <td height="55"><?php echo  $PODate ?></td>
            </tr>
            <tr>
              <td height="40">SR Number :</td>
              <td height="48"><?php echo   $SRNum ?></td>
              <td height="48">LIS PO Number :</td>
              <td height="48"><?php echo $LISPONum  ?></td>
            </tr>
            <tr>
              <td height="48">Service ID :</td>
              <td colspan="3" height="48"><?php echo $USN ?></td>
            </tr>
            <tr>
              <td height="40">Project Number :</td>
              <td height="45"><?php echo $ProjectNum ?></td>
              <td height="45">Vendor Contact Name : </td>
              <td height="45"><?php echo $VendorContact  ?></td>
            </tr>
            <tr>
              <td height="40">PopID : </td>
              <td height="45"><?php echo $PopID ?></td>
              <td height="52">Billing Type :</td>
              <td height="52"><?php echo $BillingPeriod   ?>
            </tr>
            <tr>
              <td height="40">GL Account Code :</td>
              <td height="52"><?php echo $GLCode ?></td>
              <td height="52" valign="middle">Termination Notice (Days):</td>
              <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
            </tr>
            <tr>
              <td height="40">CCC :</td>
              <td height="52"><?php echo $CCC ?></td>
              <td height="48">Currency :</td>
              <td height="48"><?php echo $Currency   ?>
            </tr>
            <tr>
              <td height="40">WO# :</td>
              <td height="48"><?php echo $WONum ?></td>
              <td height="55" valign="middle">Unit Cost :</td>
              <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
            </tr>
            <tr>
              <td height="40">Description : </td>
              <td height="55">
                <table width="338" height="46" border="0">
                  <tr>
                    <td width="332"><?php echo $Description ?></td>
                  </tr>
                </table>
              </td>
              <td height="50" valign="middle">Qty :</td>
              <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
            </tr>
            <tr>
              <td height="40"> A end Address :</td>
              <td height="50"><?php echo $AendAddrID  ?>

              <td height="57" valign="middle">Total Amount :</td>
              <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
            </tr>
            <tr>
              <td height="40">B end Address :</td>
              <td height="57"><?php echo $BendAddrID  ?>

              <td height="40">Total Amount (USD) :</td>
              <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4)  ?></td>
            </tr>







            <tr>
              <td height="57">&nbsp;</td>
              <td height="57">&nbsp;</td>
              <td height="40">&nbsp;</td>
              <td height="40">&nbsp;</td>
            </tr>






            <tr>
              <td height="19" colspan="4">
                <table width="982" border=0 cellpadding="0" cellspacing="1" class=table>
                  <tr class='THeader'>
                    <td height="23" align=left valing="top">
                      <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                        <tr class='THeader'>
                          <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                        </tr>
                        <tr bgcolor="#999999">
                          <td height="23" align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>ID</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>File Attachment </font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create Date</font>
                              </strong></div>
                          </td>
                          <td align=left valing="top">
                            <div align="center"><strong>
                                <font size=1 color='#FFFFFF'>Create User</font>
                              </strong></div>
                          </td>

                        </tr>
                        <?php

                        $i = 1;
                        if ($logArr) {
                          foreach ($logArr as $row) {

                            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                            $first_name = $DBTrow_signedco[0] ?? '';
                            $second_name = $DBTrow_signedco[1] ?? '';
                            $nick_name = $DBTrow_signedco[2] ?? '';
                            $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                            $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                            $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                            $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                            $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));

                        ?>
                            <tr class=TEven>
                              <td height="23" align=left valing="top">
                                <div align="center"><?php echo $i ?>
                                </div>
                              </td>
                              <td align=left valing="top"><?php
                                                          //modified by karen 2009-11-20 #3574

                                                          //php echo $row['DocType'] 

                                                          $tmpDocType = $row['DocType'];
                                                          $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
                          AND CodeCat = 'EventLogCI' 
                          and CodeValue ='$tmpDocType'";
                                                          $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                          $doctype_row = mysqli_fetch_object($doctype_res);
                                                          echo $doctype_row->Description;
                                                          ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><?php echo $row['Description'] ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                            $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                            $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                            $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                            echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo $LogDate_1 ?>
                                <div align="left"></div>
                              </td>
                              <td align=left valing="top"> <?php echo  $LogUser ?> <div align="left"></div>
                              </td>

                            </tr>
                        <?php

                            $i = $i + 1;
                          }
                        } ?>
                      </table>
                    </td>

                  </tr>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19" colspan="4">
                <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                  <tr class='THeader'>
                    <td height="23" colspan="9" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                  </tr>
                  <tr bgcolor="#999999">
                    <td width="6%" height="23" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>ID</font>
                        </strong></div>
                    </td>
                    <td width="10%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Receive Date </font>
                        </strong></div>
                    </td>
                    <td width="19%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Confirm Date </font>
                        </strong></div>
                    </td>
                    <td width="12%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receive Qty </font>
                        </strong></div>
                    </td>
                    <td width="11%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving From</font>
                        </strong></div>
                    </td>
                    <td width="14%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receiving To</font>
                        </strong></div>
                    </td>
                    <td width="19%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create Date</font>
                        </strong></div>
                    </td>
                    <td width="9%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create User</font>
                        </strong></div>
                    </td>
                  </tr>
                  <?php
                  $i = 1;
                  if ($logArr_rec) {
                    foreach ($logArr_rec as $row_rec) {

                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';
                      $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;

                      if ($row_rec['ReceiveDate'] <> '') {
                        $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                      }

                      if ($row_rec['ConfirmDate']  <> '') {
                        $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                      }


                      if ($row_rec['DateFrom']  <> '') {
                        $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                        $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                        $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                        $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                        $df_m = str_replace('"', '', date("n", strtotime($row_rec['DateFrom'])));
                        $df_y = str_replace('"', '', date("Y", strtotime($row_rec['DateFrom'])));
                      }

                      if ($row_rec['DateTo']  <> '') {
                        $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                        $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                        $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                        $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                        $dt_m = str_replace('"', '', date("n", strtotime($row_rec['DateTo'])));
                        $dt_y = str_replace('"', '', date("Y", strtotime($row_rec['DateTo'])));
                      }

                      if ($row_rec['CreateDate']  <> '') {
                        $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                        $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                        $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                        $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                      }

                  ?>
                      <tr class=TEven>
                        <td height="23" align=left valing="top">
                          <div align="center"><?php echo $i ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ReceiveDate ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ConfirmDate ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateFrom ?> </div><input type="hidden" name="DateFrom_year" value="<?php echo $df_y ?>"><input type="hidden" name="DateFrom_month" value="<?php echo $df_m ?>"><input type="hidden" name="DateFrom_day" value="<?php echo $DateFrom_day ?>">
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $DateTo ?> </div><input type="hidden" name="DateTo_year" value="<?php echo $dt_y ?>"><input type="hidden" name="DateTo_month" value="<?php echo $dt_m ?>"><input type="hidden" name="DateTo_day" value="<?php echo $DateTo_day ?>">
                        </td>
                        <td align=left valing="top">
                          <div align="center"><?php echo $CreateDate ?></div>
                        </td>
                        <td align=left valing="top"><?php echo  $ReceiveUser ?></td>
                      </tr>
                  <?php

                      $i = $i + 1;
                    }
                  } ?>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Actual Delivery Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="ReadyDateDiv"><script type="text/javascript">
                  dateInput('ReadyDateDiv', 'ReadyDate:changedReadyDate', '<?php echo $ReadyDate; ?>')
                </script></div>
              </td>
              <td height="19">Received Quantity <span class="style1">*</span><BR>
                <span class="style2">For confirm receipt only</span>
              </td>
              <td height="19"><input type="text" name="qty_receipt"></td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="32">Vendor Billing Start Date <span class="style1">*</span> </td>
              <td height="32">
                <div id="StartDateDiv"><script type="text/javascript">
                  dateInput('StartDateDiv', 'StartDate:changedStartDate', '<?php echo $StartDate; ?>')
                </script></div>
              </td>
              <td height="19">Receipt Date <span class="style1">*</span><BR><span class="style2">For confirm receipt only</span></td>
              <td height="19">
                <div id="FirstReceiveDateDiv"><script type="text/javascript">
                  dateInput('FirstReceiveDateDiv', 'FirstReceiveDate:changedFirstReceiveDate', '<?php echo $FirstReceiveDate; ?>')
                </script></div>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Billing Stop Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="EndDateDiv"><script type="text/javascript">
                  dateInput('EndDateDiv', 'EndDate:changedEndDate', '<?php echo $EndDate; /* Enhancement from Ken From $EndDate to $StartDate at default value */?>')
                </script></div>
              </td>
              <?php


              if ($PrevID == '') { ?>

                <td height="19">
                  <input type="hidden" name="PrevID_TermDate_year">
                  <input type="hidden" name="PrevID_TermDate_month">
                  <input type="hidden" name="PrevID_TermDate_day">
                </td>
                <td height="19">&nbsp;</td>


        </td>
      <?php } else { ?>
        <td height="19">Actual Term. Date of Old Cost Item <span class="style1">*</span> </td>
        <td height="19">
          <div id="PrevID_TermDateDiv"><script type="text/javascript">
            dateInput('PrevID_TermDateDiv', 'PrevID_TermDate:changedPrevID_TermDate', '<?php echo $PrevID_TermDate; ?>')
          </script></div>

        <?php } ?>
      </tr>
      <tr>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
      </tr>
      <tr>
        <td height="19">Vendor Order Ref. Number </td>
        <td height="19"><input type="text" name="vendor_order_ref_no" value="<?php echo $VendorDocNum ?>"></td>
        <td height="19">Receiving Period From <span class="style1">*</span><BR><span class="style2"> </td>
        <td height="19">
          <div id="Receiving_period_from_date_div"><script type="text/javascript">
            dateInput('Receiving_period_from_date_div', 'Receiving_period_from_date:changedReceiving_period_from_date', '<?php echo $Receiving_period_from_date; ?>')
          </script></div>
        </td>
      </tr>
      <tr>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
      </tr>
      <tr>
        <td height="19">Vendor Circuit ID </td>
        <td height="19"><input type="text" name="vendor_circuit_id" value="<?php echo $VendorCircuitID ?>"></td>
        <td height="19">Receiving Period To <span class="style1">*</span><BR><span class="style2"> </td>
        <td height="19">
          <div id="Receiving_period_to_date_div"><script type="text/javascript">
            dateInput('Receiving_period_to_date_div', 'Receiving_period_to_date:changedReceiving_period_to_date', '<?php echo $Receiving_period_to_date; ?>')
          </script></div>
        </td>
      </tr>
      <tr>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
      </tr>


      <tr>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
        <td height="19">&nbsp;</td>
      </tr>
      <tr>
        <td colspan='4'>
          <table width="800" border="1" cellspacing="0" cellpadding="2" class="TContent">
            <tr>
              <td height='19' colspan='2' class='THeader'><strong>Cost Item Event Log Input</strong></td>
            </tr>
            <tr>
              <td class='Title' width='30' bgcolor='999999'>
                <font size=1 color='#FFFFFF'>Ref</font>
              </td>
              <td width="30">
                <font size=1>1</font>
              </td>
            </tr>
            <tr>
              <td class='Title' bgcolor='999999'>
                <font size=1 color='#FFFFFF'>Event/Doc Type</font>
              </td>
              <td><select class='w250' name='Log_EventType'>
                  <option value=''></option>
                  <?php //modified by karen 2009-11-20 #3574 
                  $SQL = "SELECT * FROM `tblGenericCode` 
                WHERE codeType = 'DocType'
                AND CodeCat = 'EventLogCI'
                AND ActiveFlag = '1'
                ORDER BY Sequence
              ";
                  $doc_res = mysqli_query($insightDBConn, $SQL);
                  while ($doc_row = mysqli_fetch_object($doc_res)) {
                  ?>
                    <option value='<?= $doc_row->CodeValue ?>'><?= $doc_row->Description ?></option>

                  <?php
                  } //end while
                  ?>
                </select></td>
            </tr>
            <tr>
              <td class='Title' bgcolor='999999'>
                <font size=1 color='#FFFFFF'>Event/Doc Details</font>
              </td>
              <td><textarea cols='70' rows='5' name='Log_Description' value=''></textarea></td>
            </tr>
            <tr>
              <td class='Title' bgcolor='999999'>
                <font size=1 color='#FFFFFF'>File Attachment</font>
              </td>
              <td class='Title' bgcolor='999999'><input type='file' name='userfile' value=''></td>
          </table>
        </td>
      </tr>
    </table>
    <table width="100%" height="72" border="0" cellpadding="0" cellspacing="0">

      <tr>
        <td height="36">&nbsp;</td>
        <td>&nbsp;</td>
      </tR>
      <tr>
        <td width="384" height="36">&nbsp;</td>
        <td width="616">
          <input type='button' name="action12" value='Save' onClick='javascript:save();' class='W100'>
          <input type='button' name="action" value=' Confirm Receipt ' onClick='javascript:save1();' class='W200'>

          <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
          <input type="hidden" name="textfield">
          <input type="hidden" name="ID" value="<?php echo $ID ?>">
          <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
          <input type="hidden" name="Remaining" value="<?php echo $Quantity - $TotalReceiveQty ?>">
          <input type="hidden" name="log_no" value="<?php echo $w ?>">
          <input type="hidden" name="ItemCode" value="<?php echo $ItemCode ?>">
          <input type="hidden" name="Header_Make" value="<?php echo $Header_Make ?>">
          <input type="hidden" name="Header_ModelNum" value="<?php echo $Header_ModelNum ?>">
          <input type="hidden" name="Header_PartNum" value="<?php echo $Header_PartNum ?>">
          <input type="hidden" name="Header_OrderType" value="<?php echo $Header_OrderType ?>">
          <input type="hidden" name="StartDate_oldcostitem_day" value="<?php echo $StartDate_oldcostitem_day ?>">
          <input type="hidden" name="StartDate_oldcostitem_month" value="<?php echo $StartDate_oldcostitem_month ?>">
          <input type="hidden" name="StartDate_oldcostitem_year" value="<?php echo $StartDate_oldcostitem_year ?>">
          <input type="hidden" name="EndDate_oldcostitem_day" value="<?php echo $EndDate_oldcostitem_day ?>">
          <input type="hidden" name="EndDate_oldcostitem_month" value="<?php echo $EndDate_oldcostitem_month ?>">
          <input type="hidden" name="EndDate_oldcostitem_year" value="<?php echo $EndDate_oldcostitem_year ?>">
          <input type="hidden" name="last_ConfirmDate_day" value="<?php echo $last_ConfirmDate_day ?>">
          <input type="hidden" name="last_ConfirmDate_month" value="<?php echo $last_ConfirmDate_month ?>">
          <input type="hidden" name="last_ConfirmDate_year" value="<?php echo $last_ConfirmDate_year ?>">
          <input type="hidden" name="PrevID" value="<?php echo $PrevID ?>">
          <input type="hidden" name="Event_log_4181" value="<?php echo $Event_log_4181 ?>">
          <input type="hidden" name="change_ponum" value="<?php echo $change_ponum ?>"><input type="hidden" name="ItemStatus" value="<?php echo $ItemStatus ?>">
          <input type="hidden" name="Oldcostitem_ItemStatus" value="<?php echo $Oldcostitem_ItemStatus ?>">
        </td>
        <input type="hidden" name="Act" value="Edit">

      </tR>

    </table>





    <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="100">&nbsp;</td>
        <td width="920">&nbsp;</td>
      </tr>

    </table>

    <table width="1000" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="135" height="25">&nbsp;</td>
        <td width="885">
          <p>&nbsp;</p><br>
          <div align="right">
          </div>
        </td>
      </tr>
    </table>

    </td>
    </tr>
    </table>
  </form>

  </BODY>
  </CENTER>

  </HTML>


<?php } else { ?>

  <HTML>

  <HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">

    <script>
<?php
	if (isset($_SESSION['alert_message']) && strlen($_SESSION['alert_message']) > 0) {
		echo "alert('".$_SESSION['alert_message']."');";
		$_SESSION['alert_message'] = "";
	}
?>
      function openWindow1(file, width, height, scroll) {
        temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }

      self.moveTo(0, 0)
      self.resizeTo(screen.availWidth, screen.availHeight)

      document.onmousedown = "if (event.button==2) return false";
      document.oncontextmenu = new Function("return false");

      document.onkeydown = showDown;

      function showDown(evt) {
        evt = (evt) ? evt : ((event) ? event : null);
        if (evt) {
          if (event.keyCode == 8 && (event.srcElement.type != "text" && event.srcElement.type != "textarea" && event.srcElement.type != "password")) {
            // When backspace is pressed but not in form element 
            cancelKey(evt);
          } else if (event.keyCode == 116) {
            // When F5 is pressed 
            cancelKey(evt);
          } else if (event.keyCode == 122) {
            // When F11 is pressed 
            cancelKey(evt);
          } else if (event.ctrlKey && (event.keyCode == 78 || event.keyCode == 82)) {
            // When ctrl is pressed with R or N 
            cancelKey(evt);
          } else if (event.altKey && event.keyCode == 37) {
            // stop Alt left cursor 
            return false;
          }
        }
      }

      function cancelKey(evt) {
        if (evt.preventDefault) {
          evt.preventDefault();
          return false;
        } else {
          evt.keyCode = 0;
          evt.returnValue = false;
        }
      }




      function save() {

        this.document.Input.textfield.value = '';

        if ((this.document.Input.FirstReceiveDate_year.value != '' && this.document.Input.FirstReceiveDate_month.value != '') && this.document.Input.qty_receipt.value != '') {
          statement = "The record will be saved! Are you sure?";

        } else {

          statement = "The record will be saved! Are you sure?";

        }


        if (window.confirm(statement)) {

          this.document.Input.submit();

        }

      }


      function openWindow(file, width, height, status, scroll) {

        temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file, '', temp);
      }


      function exitbtn() {
        window.close();
      }


      function save1() {
        // New Version 2

        if (this.document.Input.ReadyDate_year.value == '' || this.document.Input.ReadyDate_month.value == '') {
          alert("Please input Actual Delivery Date !");
          this.document.Input.ReadyDate_year.focus();
        } else if (this.document.Input.StartDate_year.value == '' || this.document.Input.StartDate_month.value == '') {
          alert("Please input Vendor Billing Start Date!");
          this.document.Input.StartDate_year.focus();
        } else if (this.document.Input.qty_receipt.value == '') {
          alert("Please input Received Quantity!");
          this.document.Input.qty_receipt.focus();
        } else if (this.document.Input.qty_receipt.value == 0) {
          alert("Received Quantity should be greater than 0!");
          this.document.Input.qty_receipt.focus();

        } else if (this.document.Input.qty_receipt.value <= 0 || this.document.Input.qty_receipt.value >= 100000000000 || isNaN(this.document.Input.qty_receipt.value)) {
          alert("Received Quantity should be greater than 0 and valid!");
          this.document.Input.qty_receipt.focus();
        } else if ((this.document.Input.Remaining.value - this.document.Input.qty_receipt.value) < 0) {
          alert("Total Received Quantity should not be greater than Quantity ordered!");
          this.document.Input.qty_receipt.focus();
        } else if (this.document.Input.FirstReceiveDate_year.value == '' || this.document.Input.FirstReceiveDate_month.value == '') {
          alert("Please input Receipt Date!");
          this.document.Input.FirstReceiveDate_year.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.ReadyDate_year.value) < 0) {

          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.ReadyDate_month.value) < 0)) {

          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.ReadyDate_day.value) < 0)) {
          alert("Vendor Billing Start Date must be later than Actual Delivery Date!");
          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.ReadyDate_year.value) < 0 && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.ReadyDate_month.value) < 0) && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.ReadyDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.ReadyDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.ReadyDate_day.value) < 0) && (this.document.Input.log_no.value == 0)) {
          alert("Receipt Date must be later than Actual Delivery Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value - this.document.Input.StartDate_year.value) > 0 && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_year.focus();

        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && ((this.document.Input.FirstReceiveDate_month.value - this.document.Input.StartDate_month.value) > 0) && (this.document.Input.log_no.value == 0)) {

          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if ((this.document.Input.FirstReceiveDate_year.value == this.document.Input.StartDate_year.value) && (this.document.Input.FirstReceiveDate_month.value == this.document.Input.StartDate_month.value) && ((this.document.Input.FirstReceiveDate_day.value - this.document.Input.StartDate_day.value) > 0) && (this.document.Input.log_no.value == 0)) {
          alert("Receipt Date must be earlier than Vendor Billing Start Date!");
          this.document.Input.FirstReceiveDate_month.focus();
        } else if (this.document.Input.Make.value != '' && this.document.Input.Model_no.value != '' && this.document.Input.Part_no.value != '' && this.document.Input.Serial_no.value == '') {
          alert("Please Input Serial No!");
          this.document.Input.Serial_no.focus();
        } else if ((this.document.Input.Make.value == '' || this.document.Input.Model_no.value == '' || this.document.Input.Part_no.value == '' || this.document.Input.Serial_no.value == '') && (this.document.Input.Header_OrderType.value == 'NEW_GOODS')) {
          alert("Make, ModelNum, PartNum, Serial No cannot be null! Please input values!");
          this.document.Input.Make.focus();
        } else if ((this.document.Input.StartDate_year.value - this.document.Input.StartDate_oldcostitem_year.value) < 0) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);
          this.document.Input.StartDate_year.focus();

        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && ((this.document.Input.StartDate_month.value - this.document.Input.StartDate_oldcostitem_month.value) < 0)) {

          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_month.focus();
        } else if ((this.document.Input.StartDate_year.value == this.document.Input.StartDate_oldcostitem_year.value) && (this.document.Input.StartDate_month.value == this.document.Input.StartDate_oldcostitem_month.value) && ((this.document.Input.StartDate_day.value - this.document.Input.StartDate_oldcostitem_day.value) <= 0)) {
          var message = "Vendor Billing Start Date must be later than vendor billing start date of old cost item <?php echo $StartDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.StartDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && (this.document.Input.PrevID_TermDate_year.value == '' || this.document.Input.PrevID_TermDate_month.value == '')) {
          alert("Please input Actual Termination Date of Old Cost Item!");
          this.document.Input.PrevID_TermDate_year.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.EndDate_oldcostitem_year.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_year.focus();

        } else if (this.document.Input.PrevID_TermDate_year.value != '' && (this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.EndDate_oldcostitem_month.value) > 0)) {

          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.EndDate_oldcostitem_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.EndDate_oldcostitem_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.EndDate_oldcostitem_day.value) > 0)) {
          var message = "Old Cost Item actual termination date must be <= old cost item's Vendor Billing Stop Date <?php echo $EndDate_oldcostitem ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID_TermDate_year.value != '' && ((this.document.Input.PrevID_TermDate_year.value - this.document.Input.last_ConfirmDate_year.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);


          this.document.Input.PrevID_TermDate_year.focus();

        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.last_ConfirmDate_year.value) && ((this.document.Input.PrevID_TermDate_month.value - this.document.Input.last_ConfirmDate_month.value) < 0)) {

          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_month.focus();
        } else if ((this.document.Input.PrevID_TermDate_year.value != '' && this.document.Input.PrevID_TermDate_year.value == this.document.Input.last_ConfirmDate_year.value) && (this.document.Input.PrevID_TermDate_month.value == this.document.Input.last_ConfirmDate_month.value) && ((this.document.Input.PrevID_TermDate_day.value - this.document.Input.last_ConfirmDate_day.value) < 0)) {
          var message = "Old Cost Item actual termination date must be >= old cost item's vendor billing start date and last confirmed receiving end date which ever later <?php echo $last_ConfirmDate ?>!";

          alert(message);

          this.document.Input.PrevID_TermDate_day.focus();
        } else if (this.document.Input.PrevID.value != '' && this.document.Input.Header_OrderType.value == '') {
          alert("Do not allow receive for Cost Item without PR but with Old Cost Item!");
        } else if ((this.document.Input.Event_log_4181.value == 0 || this.document.Input.Event_log_4181.value == '') && (this.document.Input.Log_EventType.value != 'DNOTE' || (this.document.Input.Log_EventType.value == 'DNOTE' && (this.document.Input.Log_Description.value == '' && this.document.Input.userfile.value == '')))) {
          alert("Please input Event Log for Delivery Note / Receiving Document when CONFIRM RECEIPT!");
          this.document.Input.Log_Description.focus();
        } else if ((this.document.Input.change_ponum.value == 'N')) {

          var my_string = window.confirm("PO number is invalid, do you want to remove the PO number?");
          if (my_string) {

            this.document.Input.change_ponum.value = 'Y';
            var my_string1 = window.confirm('The record will be confirmed receipt. Are you sure?');
            if (my_string1) {
              this.document.Input.textfield.value = 100;
              this.document.Input.submit();
            } else {
              this.document.Input.ReadyDate_year.focus();
            }

          } else {

            alert("Invalid PO number, receiving cancelled!");
            this.document.Input.ReadyDate_year.focus();
          }
        } else if (window.confirm('The record will be saved & confirmed receipt. Are you sure?')) {

          this.document.Input.textfield.value = 100;

          this.document.Input.submit();
        }


      }
    </script>

    <script type="text/javascript" src="date_input.js"></script>
    <style type="text/css">
      .style1 {
        color: #FF0000
      }
    </style>
  </head>

  <form name='Input' action='Receiving_1.php?<?php echo "id=" . $ID ?>' method='post' enctype="multipart/form-data">
	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <table width="1000" border="0" cellspacing="0" cellpadding="0">


      <tr>
        <td class="TContent">
          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr class="THeader">
              <td height="40">Cost Item </td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
              <td height="41">&nbsp;</td>
            </tr>
            <tr>
              <td width="213" height="40">Cost Item ID :</td>
              <td width="339" height="40">
                <font color="#FF0000"> <?php echo $Prev . $Cost_ID ?></font>
              </td>
              <td height="38">Create User : </td>
              <td width="216" height="38"> <?php echo $CreateUser ?> </td>
              <?php $date = date("Y-m-d H:i:s"); ?>
            </tr>

            <tr>
              <td width="213" height="40">Status : </td>
              <td width="339" height="40"><?php echo $ItemStatus ?></td>
              <td width="232" height="38">Create Date : </td>
              <td height="38"><?php echo $CreateDate_1 ?></td>
            </tr>
            <tr>
              <td height="40">Signed Company : </td>
              <td height="42"><?php echo $SignedCo ?></td>
              <td width="232" height="41">Last Update User : </td>
              <td height="41"><?php echo $LastUpdUser ?> </td>
            </tr>
            <tr>
              <td width="213" height="40">Vendor Type : </td>
              <td width="339" height="42">
                <?php echo $VendorType ?></td>
              <td height="41">Last Update Date : </td>
              <td height="41"><?php echo $LastUpdDate_1 ?> </td>
            </tr>
            <tr>
              <td height="40">Vendor : </td>
              <td height="42"><?php if ($vip_count > 0) { ?> <span class="style1"> <?php  }  ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php  }  ?> </td>
              <td height="31">Old Cost Item :</td>
              <td height="31"><?php echo  $PrevID  ?></td>
            </tr>
            <tr>
              <td height="40">PR : </td>
              <td height="42"><?php echo $ReqDetailID ?></td>
              <td height="31">Requester : </td>
              <td height="31"><?php echo  $RequestUser ?></td>
            </tr>
            <tr>
              <td height="40">Action Type : </td>
              <td height="42"><?php echo $ActionType ?></td>
              <td height="31">&nbsp;</td>
              <td height="31">&nbsp;</td>
            </tr>


            <tr>
              <td height="25" colspan="4">
                <hr noshade size="1">
              </td>
            </tr>
            <tr>
              <td height="40">Cost Type : </tD>
              <tD><?php echo $CostType ?></td>
              <td height="32">Issue PO : </td>
              <td height="32"><?php echo $POFlag ?></td>
            </tr>
            <tr>
              <td height="40">Item Category : </tD>
              <tD><?php echo $CostCat ?></td>
              <td height="33">PO Number :</td>
              <td height="33"><?php echo $PONum ?></td>
            </tr>
            <tr>
              <td width="213" height="40">Item Sub Category :</td>
              <td width="339"><?php echo $CostSubcat ?> </td>
              <td height="55">PO Item Number :</td>
              <td height="55"><?php echo  $POLineNum ?></td>
            </tr>
            <tr>
              <td height="40">Reach Cost Type : </td>
              <td height="55"><?php echo $ReachCost  ?></td>
              <td height="55">PO Date : </td>
              <td height="55"><?php echo  $PODate ?></td>
            </tr>
            <tr>
              <td height="40">SR Number :</td>
              <td height="48"><?php echo   $SRNum ?></td>
              <td height="48">LIS PO Number :</td>
              <td height="48"><?php echo $LISPONum  ?></td>
            </tr>
            <tr>
              <td height="48">Service ID :</td>
              <td colspan="3" height="48"><?php echo $USN ?></td>
            </tr>
            <tr>
              <td height="40">Project Number :</td>
              <td height="45"><?php echo $ProjectNum ?></td>
              <td height="45">Vendor Contact Name : </td>
              <td height="45"><?php echo $VendorContact  ?></td>
            </tr>
            <tr>
              <td height="40">PopID : </td>
              <td height="45"><?php echo $PopID ?></td>
              <td height="52">Billing Type :</td>
              <td height="52"><?php echo $BillingPeriod   ?>
            </tr>
            <tr>
              <td height="40">GL Account Code :</td>
              <td height="52"><?php echo $GLCode ?></td>
              <td height="52" valign="middle">Termination Notice (Days) :</td>
              <td height="52" valign="middle"><?php echo $TermNoticeDay ?> </td>
            </tr>
            <tr>
              <td height="40">CCC :</td>
              <td height="52"><?php echo $CCC ?></td>
              <td height="48">Currency :</td>
              <td height="48"><?php echo $Currency   ?>
            </tr>
            <tr>
              <td height="40">WO# :</td>
              <td height="48"><?php echo $WONum ?></td>
              <td height="55" valign="middle">Unit Cost :</td>
              <td height="55" valign="middle"><?php echo number_format($UnitCost, 4)  ?> / <?php echo $UOM  ?> </td>
            </tr>
            <tr>
              <td height="40">Description : </td>
              <td height="55">
                <table width="338" height="46" border="0">
                  <tr>
                    <td width="332"><?php echo $Description ?></td>
                  </tr>
                </table>
              </td>
              <td height="50" valign="middle">Qty :</td>
              <td height="50" valign="middle"><?php echo number_format($Quantity, 4)  ?></td>
            </tr>
            <tr>
              <td height="40"> A end Address :</td>
              <td height="50"><?php echo $AendAddrID  ?>

              <td height="57" valign="middle">Total Amount :</td>
              <td height="57" valign="middle"><?php echo number_format($Quantity * $UnitCost, 4)  ?></td>
            </tr>
            <tr>
              <td height="40">B end Address :</td>
              <td height="57"><?php echo $BendAddrID  ?>

              <td height="40">Total Amount (USD) :</td>
              <td height="40"><?php echo number_format($Quantity * $UnitCost * $Rate, 4)  ?></td>
            </tr>




            <?php if ($Header_OrderType == 'New_Goods') { ?>
              <tr>
                <td height="57"> </td>
                <td height="57"><input type="hidden" name="Make" class='W200'>
                  <input type="hidden" name="Part_no" class='W200'>
                </td>
                <td height="40"> </td>
                <td height="40"><input type="hidden" name="Model_no" class='W200'>
                  <input type="hidden" name="Serial_no" class='W200'>
                </td>
              </tr>

            <?php } else { ?>

              <tr>
                <td height="57">Make : </td>
                <td height="57"><select name="Make" id="Make">
                    <option value=''></option>
                    <?php $sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'Make' and ActiveFlag = '1' ORDER BY Description";
                    $result = mysqli_query($insightDBConn, $sql);


                    while ($DBTrow = mysqli_fetch_row($result)) {
                      $value = $DBTrow[0] ?? '';
                      $Description  = $DBTrow[1] ?? '';
                    ?>
                      <option value='<?php echo htmlspecialchars($value) ?>' <?php if ($PR_Make == $value) echo 'selected'; ?>><?php echo $Description ?></option>
                    <?php
                    } ?>
                  </select></td>
                <td height="40">Model No: </td>
                <td height="40"><input type="text" name="Model_no" class='W200' value="<?php echo htmlspecialchars($PR_ModelNum); ?>"></td>
              </tr>
              <tr>
                <td height="57">Part No : </td>
                <td height="57"><input type="text" name="Part_no" class='W200' value="<?php echo htmlspecialchars($PR_PartNum); ?>"></td>
                <td height="40">Serial No : </td>
                <td height="40"><input type="text" name="Serial_no" class='W200' value="<?php echo htmlspecialchars($Serial_Num); ?>"></td>
              </tr>



            <?php } ?>


            <tr>
              <td height="19" colspan="4">
                <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                  <tr class='THeader'>
                    <td height="23" colspan="10" align=left valing="top"><strong>Cost Item Event Log</strong></td>
                  </tr>
                  <tr bgcolor="#999999">
                    <td width="7%" height="23" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>ID</font>
                        </strong></div>
                    </td>
                    <td width="20%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Event / Doc Type</font>
                        </strong></div>
                    </td>
                    <td width="23%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Event / Doc Details </font>
                        </strong></div>
                    </td>
                    <td width="20%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>File Attachment </font>
                        </strong></div>
                    </td>
                    <td width="15%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create Date</font>
                        </strong></div>
                    </td>
                    <td width="15%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create User</font>
                        </strong></div>
                    </td>
                  </tr>
                  <?php

                  $i = 1;
                  if ($logArr) {
                    foreach ($logArr as $row) {
                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '" . $row['LogUser'] . "'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';
                      $LogUser = $second_name . " " . $first_name . " " . $nick_name;

                      $LogDate_day = str_replace('"', '', date("d", strtotime($row['LogDate'])));
                      $LogDate_month = str_replace('"', '', date("M", strtotime($row['LogDate'])));
                      $LogDate_year = str_replace('"', '', date("y", strtotime($row['LogDate'])));
                      $LogDate_1 = $LogDate_day . "-" . $LogDate_month . "-" . "20" . $LogDate_year . " " . substr($row['LogDate'], strrpos($row['LogDate'], " "));




                  ?>
                      <tr class=TEven>
                        <td height="23" align=left valing="top">
                          <div align="center"><?php echo $i ?></div>
                        </td>
                        <td align=left valing="top"><?php                         //modified by karen 2009-11-20 #3574

                                                    //php echo $row['DocType'] 

                                                    $tmpDocType = $row['DocType'];
                                                    $SQL = "SELECT Description from tblGenericCode 
                        	WHERE CodeType = 'DocType'
				AND CodeCat = 'EventLogCI' 
				and CodeValue ='$tmpDocType'";
                                                    $doctype_res = mysqli_query($insightDBConn, $SQL);
                                                    $doctype_row = mysqli_fetch_object($doctype_res);
                                                    echo $doctype_row->Description;
                                                    ?>
                          <div align="left"></div>
                        </td>
                        <td align=left valing="top"><?php echo $row['Description'] ?>
                          <div align="left"></div>
                        </td>
                        <td align=left valing="top"><a href="javascript:openWindow1('<?php
                                                                                      $file_hash = hash_file_name('encode', $upload_loc . $row['Attachment']);
                                                                                      $encoded_original = rawurlencode(rawurlencode($row['Original_file']));
                                                                                      $file_loc = $open_file_url . "?preview=0&hash=" . $file_hash . "&originalFile=".$encoded_original;
                                                                                      echo $file_loc ?>', 800, 500, 'yes')"><?php echo isset($row['Original_file']) ? $row['Original_file'] : $row['Attachment'] ?></a>
                          <div align="left"></div>
                        </td>
                        <td align=left valing="top"><?php echo $LogDate_1 ?>
                          <div align="left"></div>
                        </td>
                        <td align=left valing="top"><?php echo $LogUser ?>
                          <div align="left"></div>
                        </td>
                      </tr>
                  <?php

                      $i = $i + 1;
                    }
                  } ?>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19" colspan="4">
                <table border=0 cellpadding="0" cellspacing="1" class=table width="100%">
                  <tr class='THeader'>
                    <td height="23" colspan="7" align=left valing="top"><strong>Cost Item Receipt Log </strong></td>
                  </tr>
                  <tr bgcolor="#999999">
                    <td width="14%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>ID</font>
                        </strong></div>
                    </td>
                    <td width="21%" height="23" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Confirm Date </font>
                        </strong></div>
                    </td>
                    <td width="20%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Receive Date </font>
                        </strong></div>
                    </td>
                    <td width="16%" align=left valing="top">
                      <div align="center"><strong>
                          <font color="#FFFFFF" size="1">Receive Qty </font>
                        </strong></div>
                    </td>
                    <td width="19%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create Date</font>
                        </strong></div>
                    </td>
                    <td width="10%" align=left valing="top">
                      <div align="center"><strong>
                          <font size=1 color='#FFFFFF'>Create User</font>
                        </strong></div>
                    </td>
                  </tr>
                  <?php
                  $i = 1;
                  if ($logArr_rec) {
                    foreach ($logArr_rec as $row_rec) {

                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '" . $row_rec['CreateUser'] . "'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';
                      $ReceiveUser = $second_name . " " . $first_name . " " . $nick_name;


                      if ($row_rec['ReceiveDate'] <> '') {
                        $ReceiveDate_day = str_replace('"', '', date("d", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_month = str_replace('"', '', date("M", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate_year = str_replace('"', '', date("y", strtotime($row_rec['ReceiveDate'])));
                        $ReceiveDate = $ReceiveDate_day . "-" . $ReceiveDate_month . "-" . "20" . $ReceiveDate_year;
                      }

                      if ($row_rec['ConfirmDate']  <> '') {
                        $ConfirmDate_day = str_replace('"', '', date("d", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_month = str_replace('"', '', date("M", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate_year = str_replace('"', '', date("y", strtotime($row_rec['ConfirmDate'])));
                        $ConfirmDate = $ConfirmDate_day . "-" . $ConfirmDate_month . "-" . "20" . $ConfirmDate_year . " " . substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                      }


                      if ($row_rec['DateFrom']  <> '') {
                        $DateFrom_day = str_replace('"', '', date("d", strtotime($row_rec['DateFrom'])));
                        $DateFrom_month = str_replace('"', '', date("M", strtotime($row_rec['DateFrom'])));
                        $DateFrom_year = str_replace('"', '', date("y", strtotime($row_rec['DateFrom'])));
                        $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
                      }

                      if ($row_rec['DateTo']  <> '') {
                        $DateTo_day = str_replace('"', '', date("d", strtotime($row_rec['DateTo'])));
                        $DateTo_month = str_replace('"', '', date("M", strtotime($row_rec['DateTo'])));
                        $DateTo_year = str_replace('"', '', date("y", strtotime($row_rec['DateTo'])));
                        $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
                      }

                      if ($row_rec['CreateDate']  <> '') {
                        $CreateDate_day = str_replace('"', '', date("d", strtotime($row_rec['CreateDate'])));
                        $CreateDate_month = str_replace('"', '', date("M", strtotime($row_rec['CreateDate'])));
                        $CreateDate_year = str_replace('"', '', date("y", strtotime($row_rec['CreateDate'])));
                        $CreateDate = $CreateDate_day . "-" . $CreateDate_month . "-" . "20" . $CreateDate_year . " " . substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                      }

                  ?>
                      <tr class=TEven>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $i ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ConfirmDate ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $ReceiveDate ?></div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div>
                        </td>
                        <td align=left valing="top">
                          <div align="center"><?php echo $CreateDate ?></div>
                        </td>
                        <td align=left valing="top"><?php echo $ReceiveUser ?></td>
                      </tr>
                  <?php

                      $i = $i + 1;
                    }
                  } ?>
                </table>
              </td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Actual Delivery Date <span class="style1">*</span> </td>
              <td height="19">
                <div id="ReadyDateDiv"><script type="text/javascript">
                  dateInput('ReadyDateDiv', 'ReadyDate:changedReadyDate', '<?php echo $ReadyDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="32">Vendor Billing Start Date <span class="style1">*</span> </td>
              <td height="32">
                <div id="StartDateDiv"><script type="text/javascript">
                  dateInput('StartDateDiv', 'StartDate:changedStartDate', '<?php echo $StartDate; ?>')
                </script></div>
              </td>
              <?php if ($PrevID == '') { ?>

                <td height="19">
                  <input type="hidden" name="PrevID_TermDate_year">
                  <input type="hidden" name="PrevID_TermDate_month">
                  <input type="hidden" name="PrevID_TermDate_day">
                </td>
                <td height="19">&nbsp;</td>
              <?php } else { ?>

                <td height="19">Actual Term. Date of Old Cost Item <span class="style1">*</span> </td>
                <td height="19">
                  <div id="PrevID_TermDateDiv"><script type="text/javascript">
                    dateInput('PrevID_TermDateDiv', 'PrevID_TermDate:changedPrevID_TermDate', '<?php echo $PrevID_TermDate; ?>')
                  </script></div>



                <?php } ?>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Order Ref. Number </td>
              <td height="19"><input type="text" name="vendor_order_ref_no" value="<?php echo $VendorDocNum ?>"></td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Vendor Circuit ID </td>
              <td height="19"><input type="text" name="vendor_circuit_id" value="<?php echo $VendorCircuitID ?>"></td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Received Quantity <span class="style1">*</span><BR> <span class="style2">For confirm receipt only</span> </td>
              <td height="19"><input type="text" name="qty_receipt"></td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">Receipt Date <span class="style1">*</span><BR>
                <span class="style2">For confirm receipt only</span>
              </td>
              <td height="19">
                <div id="FirstReceiveDateDiv"><script type="text/javascript">
                  dateInput('FirstReceiveDateDiv', 'FirstReceiveDate:changedFirstReceiveDate', '<?php echo $FirstReceiveDate; ?>')
                </script></div>
              </td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>

            <tr>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
              <td height="19">&nbsp;</td>
            </tr>
            <tr>
              <td colspan='4'>
                <table width="800" border="1" cellspacing="0" cellpadding="2" class="TContent">
                  <tr>
                    <td height='19' colspan='2' class='THeader'><strong>Cost Item Event Log Input</strong></td>
                  </tr>
                  <tr>
                    <td class='Title' width='30' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Ref</font>
                    </td>
                    <td>
                      <font size=1>1</font>
                    </td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Type</font>
                    </td>
                    <td><select class='w250' name='Log_EventType'>
                        <option value=''></option>
                        <?php //modified by karen 2009-11-20 #3574 
                        $SQL = "SELECT * FROM `tblGenericCode` 
                  WHERE codeType = 'DocType'
                  AND CodeCat = 'EventLogCI'
                  AND ActiveFlag = '1'
                  ORDER BY Sequence
                ";
                        $doc_res = mysqli_query($insightDBConn, $SQL);
                        while ($doc_row = mysqli_fetch_object($doc_res)) {
                        ?>
                          <option value='<?= $doc_row->CodeValue ?>'><?= $doc_row->Description ?></option>

                        <?php
                        } //end while
                        ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <td class='Title' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>Event/Doc Details</font>
                    </td>
                    <td><textarea cols='70' rows='5' name='Log_Description' value=''></textarea></td>
                  </tr>
                  <tr>
                    <td class='Title' width='30' bgcolor='999999'>
                      <font size=1 color='#FFFFFF'>File Attachment</font>
                    </td>
                    <td class='Title' width='30' bgcolor='999999'><input type='file' name='userfile' value=''></td>
                </table>
              </td>
            </tr>
          </table>
          <table width="1000" height="72" border="0" cellpadding="0" cellspacing="0">
            <tr>
              <td height="36">&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td width="398" height="36">&nbsp;</td>
              <td width="602">
                <input type='button' name="action12" value='Save' onClick='javascript:save();' class='W100'>
                <input type='button' name="action" value=' Confirm Receipt ' onClick='javascript:save1();' class='W200'>

                <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
                <input type="hidden" name="textfield">
                <input type="hidden" name="ID" value="<?php echo $ID ?>">
                <input type="hidden" name="UOM" value="<?php echo $UOM ?>">
                <input type="hidden" name="Remaining" value="<?php echo $Quantity - $TotalReceiveQty ?>">
                <input type="hidden" name="log_no" value="<?php echo $w ?>">
                <input type="hidden" name="ItemCode" value="<?php echo $ItemCode ?>">
                <input type="hidden" name="Header_Make" value="<?php echo $Header_Make ?>">
                <input type="hidden" name="Header_ModelNum" value="<?php echo $Header_ModelNum ?>">
                <input type="hidden" name="Header_PartNum" value="<?php echo $Header_PartNum ?>">
                <input type="hidden" name="Header_OrderType" value="<?php echo $Header_OrderType ?>">
                <input type="hidden" name="StartDate_oldcostitem_day" value="<?php echo $StartDate_oldcostitem_day ?>">
                <input type="hidden" name="StartDate_oldcostitem_month" value="<?php echo $StartDate_oldcostitem_month ?>">
                <input type="hidden" name="StartDate_oldcostitem_year" value="<?php echo $StartDate_oldcostitem_year ?>">
                <input type="hidden" name="EndDate_oldcostitem_day" value="<?php echo $EndDate_oldcostitem_day ?>">
                <input type="hidden" name="EndDate_oldcostitem_month" value="<?php echo $EndDate_oldcostitem_month ?>">
                <input type="hidden" name="EndDate_oldcostitem_year" value="<?php echo $EndDate_oldcostitem_year ?>">
                <input type="hidden" name="last_ConfirmDate_day" value="<?php echo $last_ConfirmDate_day ?>">
                <input type="hidden" name="last_ConfirmDate_month" value="<?php echo $last_ConfirmDate_month ?>">
                <input type="hidden" name="last_ConfirmDate_year" value="<?php echo $last_ConfirmDate_year ?>">
                <input type="hidden" name="PrevID" value="<?php echo $PrevID ?>">
                <input type="hidden" name="Event_log_4181" value="<?php echo $Event_log_4181 ?>">
                <input type="hidden" name="change_ponum" value="<?php echo $change_ponum ?>">
                <input type="hidden" name="ItemStatus" value="<?php echo $ItemStatus ?>">
                <input type="hidden" name="Oldcostitem_ItemStatus" value="<?php echo $Oldcostitem_ItemStatus ?>">
              </td>
              <input type="hidden" name="Act" value="Edit">
            </tr>
          </table>

          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="100">&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
          </table>

          <table width="1000" border="0" cellspacing="0" cellpadding="0">
            <tr>
              <td width="101" height="25">&nbsp;</td>
              <td width="645">
                <p>&nbsp;</p><br>
                <div align="right">
                </div>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </form>

  </BODY>
  </CENTER>


  </HTML>

<?php } ?>
