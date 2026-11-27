<?php


include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");


$ID = $_GET["id"] ?? "";

global $insightDBConn;
global $PHP_AUTH_USER;

$attachment_location = "/upload/";

//LOG
$logSql = "Select * from tblPCEventLog where LevelInd='CostItem' and ReferenceID='$ID' order by ID asc";
$logResult = mysqli_query($insightDBConn, $logSql);
$logArr = array();
while($logRow=mysqli_fetch_assoc($logResult) ) {
  $logArr[] = $logRow;
}


//get PCReceipt Log
//LOG
$logSql_rec = "Select * from tblPCReceipts where CostItemID ='$ID' and ConfirmFlag = 1 order by ID asc";
$logResult_rec = mysqli_query($insightDBConn, $logSql_rec);
$logArr_rec = array();
while($logRow_rec=mysqli_fetch_assoc($logResult_rec) ) {
  $logArr_rec[] = $logRow_rec;
}


$SQL="select ID, ReqDetailID, BudgetItemID, SignedCo, PrevID, VendorType, VendorCode, SRNum, ProjectNum, CostType, CostCat, CostSubcat, ReachCost, POFlag, PONum, POLineNum, LISPONum, PODate, VendorContact, ItemCode, Description, UOM, Currency, UnitCost, Quantity, USDAmount, USDMonthlyCost, EvergreenFlag, BillingPeriod, TermNoticeDay, ReadyDate, StartDate, EndDate, PopID, AendAddr, BendAddr, GLCode, CCC, WONum, FirstReceiveQty, TotalReceiveQty, FirstReceiveDate, NextReceiveDate, VendorDocNum, VendorCircuitID, ItemStatus, OccupyFlag, RequestUser, CreateUser, CreateDate, LastUpdUser, LastUpdDate, Nomenclate, PCCWGServiceID,
Make, ModelNum, PartNum, SerialNum, TermDate, RecvStartDate, RecvEndDate, UniversalServiceNumber from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row($DBT1);
$Cost_ID = $DBTrow[0] ?? "";
$ReqDetailID  = $DBTrow[1] ?? "";
$BudgetItemID = $DBTrow[2] ?? "";
$SignedCo = $DBTrow[3] ?? "";
$PrevID = $DBTrow[4] ?? "";
$VendorType = $DBTrow[5] ?? "";
$VendorCode = $DBTrow[6] ?? "";
$SRNum = $DBTrow[7] ?? "";
$ProjectNum = $DBTrow[8] ?? "";
$CostType = $DBTrow[9] ?? "";
$CostCat = $DBTrow[10] ?? "";
$CostSubcat = $DBTrow[11] ?? "";
$ReachCost  = $DBTrow[12] ?? "";
$POFlag  = $DBTrow[13] ?? "";
$PONum = $DBTrow[14] ?? "";
$POLineNum = $DBTrow[15] ?? "";
$LISPONum = $DBTrow[16] ?? "";
$PODate = $DBTrow[17] ?? "";
$VendorContact = $DBTrow[18] ?? "";
$ItemCode = $DBTrow[19] ?? "";
$Description = $DBTrow[20] ?? "";
$UOM = $DBTrow[21] ?? "";
$Currency = $DBTrow[22] ?? "";
$UnitCost = $DBTrow[23] ?? "";
$Quantity = $DBTrow[24] ?? "";
$USDAmount = $DBTrow[25] ?? "";
$USDMonthlyCost  = $DBTrow[26] ?? "";
$EvergreenFlag = $DBTrow[27] ?? "";
$BillingPeriod = $DBTrow[28] ?? "";
$TermNoticeDay = $DBTrow[29] ?? "";
$ReadyDate = $DBTrow[30] ?? "";
$StartDate = $DBTrow[31] ?? "";
$EndDate  = $DBTrow[32] ?? "";
$PopID  = $DBTrow[33] ?? "";
$AendAddrID = $DBTrow[34] ?? "";
$BendAddrID = $DBTrow[35] ?? "";
$GLCode = $DBTrow[36] ?? "";
$CCC = $DBTrow[37] ?? "";
$WONum = $DBTrow[38] ?? "";
$FirstReceiveQty = $DBTrow[39] ?? "";
$TotalReceiveQty = $DBTrow[40] ?? "";
$FirstReceiveDate = $DBTrow[41] ?? "";
$NextReceiveDate = $DBTrow[42] ?? "";
$VendorDocNum = $DBTrow[43] ?? "";
$VendorCircuitID = $DBTrow[44] ?? "";
$ItemStatus = $DBTrow[45] ?? "";
$OccupyFlag = $DBTrow[46] ?? "";
$RequestUser = $DBTrow[47] ?? "";
$CreateUser = $DBTrow[48] ?? "";
$CreateDate = $DBTrow[49] ?? "";
$LastUpdUser = $DBTrow[50] ?? "";
$LastUpdDate = $DBTrow[51] ?? "";
$Nomenclate = $DBTrow[52] ?? "";
$PCCWGServiceID =  $DBTrow[53] ?? "";
$PR_Make = $DBTrow[54] ?? "";
$PR_ModelNum = $DBTrow[55] ?? "";
$PR_PartNum = $DBTrow[56] ?? "";
$Serial_Num = $DBTrow[57] ?? "";
$TermDate = $DBTrow[58] ?? "";
$RecvStartDate = $DBTrow[59] ?? "";
$RecvEndDate = $DBTrow[60] ?? "";
$USN = $DBTrow[61];

//get Action Type
$SQL_co      = "select description from tblGenericCode where CodeType = 'ActionCode' and CodeValue = (select OrderType from  tblPCReqDetail where ID = '$ReqDetailID')";

$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$ActionType = $DBTrow_signedco[0] ?? "";

 // make description
$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Make' and ActiveFlag = '1' and CodeValue = '$PR_Make'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow_rate = mysqli_fetch_row( $DBT1);
$PR_Make = $DBTrow_rate[0] ?? "";

//CreatUser
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$CreateUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? "";
$second_name = $DBTrow_signedco[1] ?? "";
$nick_name = $DBTrow_signedco[2] ?? "";

$CreateUser = $second_name." ".$first_name." ".$nick_name;

//LastUpdUser
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$LastUpdUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? "";
$second_name = $DBTrow_signedco[1] ?? "";
$nick_name = $DBTrow_signedco[2] ?? "";

$LastUpdUser = $second_name." ".$first_name." ".$nick_name;
//Modified by jvillanueva
//RequestUser 
$SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname,(select deptname from tblDepartment where tblDepartment.ID=tblStaffInfo.department) as StaffDepartment FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$first_name = $DBTrow_signedco[0] ?? "";
$second_name = $DBTrow_signedco[1] ?? "";
$nick_name = $DBTrow_signedco[2] ?? "";
$StaffDepartment = $DBTrow_signedco[3] ?? "";
$RequestUser = $second_name." ".$first_name." ".$nick_name;

//signed co
$SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$CoName  = $DBTrow_signedco[0] ?? "";
$branch  = $DBTrow_signedco[1] ?? "";
if ( $branch != '') {
  $branch = " - ".$branch;
}

$SignedCo = $CoName." ".$branch;

if ($POFlag == '0') {
   $POFlag = 'No';
} else {
   $POFlag = 'Yes';
}

if ($SRNum == '0') {
   $SRNum = '';
}

if (strlen((string) $ID) == 1) { $Prev = "CI0000000"; }
if (strlen((string) $ID) == 2) { $Prev = "CI000000"; }
if (strlen((string) $ID) == 3) { $Prev = "CI00000"; }
if (strlen((string) $ID) == 4) { $Prev = "CI0000"; }
if (strlen((string) $ID) == 5) { $Prev = "CI000"; }
if (strlen((string) $ID) == 6) { $Prev = "CI00"; }
if (strlen((string) $ID) == 7) { $Prev = "CI0"; }
if (strlen((string) $ID) == 8) { $Prev = "CI"; }
//echo $LastUpdDate;

$SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
$DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_max_bpmt = mysqli_fetch_row( $DBT1_coname);
$co_name = $DBTrow_max_bpmt[0] ?? "";

//ReachCost Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$ReachCost' and CodeType = 'ReachCost'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0] ?? "";
$ReachCost = $description;

//CostType Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0] ?? "";
$CostType = $description;

//CostCategory Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0] ?? "";
$CostCat = $description;

//CostSubCategory Description
$SQL_co = "select description from tblGenericCode where CodeValue = '$CostSubcat' and CodeType = 'Costsubcat'";
$DBT1 = mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0] ?? "";
$CostSubcat = $description;

//Nomenclate Description
$SQL_co = "SELECT DISTINCT b.Description 
		FROM tblGenericCode a left join tblGenericCode b 
			ON a.CodeValue = b.CodeType
		WHERE a.CodeType = 'NomenGrp' and b.CodeValue = '$Nomenclate'
			AND a.ActiveFlag = 1 AND b.ActiveFlag = 1 
		ORDER BY a.Sequence, b.Sequence, b.Description LIMIT 1";
$DBT1 =  mysqli_query($insightDBConn, $SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$description = $DBTrow[0] ?? $Nomenclate;
$Nomenclate = $description;


// Vendor Type
$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'VendorType' and CodeValue = '$VendorType'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row( $DBT1);
$VendorType = $DBTrow[0] ?? "";


//UOM
$SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow = mysqli_fetch_row( $DBT1);
$UOM = $DBTrow[0] ?? "";

//Billing Period
$SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
$DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_bill = mysqli_fetch_row( $DBT1_bill);
$BillingPeriod = $DBTrow_bill[0] ?? "";

if  (  $EndDate == '0000-00-00') {
$EndDate = '';
}


if ($ReadyDate <> '' && $ReadyDate != '0000-00-00') {
    $ReadyDate_day = str_replace('"', '', date("d",strtotime($ReadyDate)));
    $ReadyDate_month = str_replace('"', '', date("M",strtotime($ReadyDate)));
    $ReadyDate_year = str_replace('"', '', date("y",strtotime($ReadyDate)));
    $ReadyDate = $ReadyDate_day."-".$ReadyDate_month."-"."20".$ReadyDate_year;
}	else {
  $ReadyDate = '';
}


if ($StartDate <> ''  && $StartDate != '0000-00-00') {
  $StartDate_day = str_replace('"', '', date("d",strtotime($StartDate)));
  $StartDate_month = str_replace('"', '', date("M",strtotime($StartDate)));
  $StartDate_year = str_replace('"', '', date("y",strtotime($StartDate)));
  $StartDate = $StartDate_day."-".$StartDate_month."-"."20".$StartDate_year;
} else {
  $StartDate = '';
}

if ($EndDate <> '' && $EndDate != '0000-00-00') {
    $EndDate_day = str_replace('"', '', date("d",strtotime($EndDate)));
    $EndDate_month = str_replace('"', '', date("M",strtotime($EndDate)));
    $EndDate_year = str_replace('"', '', date("y",strtotime($EndDate)));
    $EndDate = $EndDate_day."-".$EndDate_month."-"."20".$EndDate_year;
}	else {
    $EndDate = '';
}

if ($CreateDate <> '' && $CreateDate != '0000-00-00 00:00:00') {
    $CreateDate_day = str_replace('"', '', date("d",strtotime($CreateDate)));
    $CreateDate_month = str_replace('"', '', date("M",strtotime($CreateDate)));
    $CreateDate_year = str_replace('"', '', date("y",strtotime($CreateDate)));
    $CreateDate_1 = $CreateDate_day."-".$CreateDate_month."-"."20".$CreateDate_year." ".substr($CreateDate, strrpos($CreateDate, " "));
} else {
    $CreateDate_1 = '';
}

if ($LastUpdDate <> '' && $LastUpdDate != '0000-00-00 00:00:00'){
    $LastUpdDate_day = str_replace('"', '', date("d",strtotime($LastUpdDate)));
    $LastUpdDate_month = str_replace('"', '', date("M",strtotime($LastUpdDate)));
    $LastUpdDate_year = str_replace('"', '', date("y",strtotime($LastUpdDate)));
    $LastUpdDate_1 = $LastUpdDate_day."-".$LastUpdDate_month."-"."20".$LastUpdDate_year." ".substr($LastUpdDate, strrpos($LastUpdDate, " "));
} else {
    $LastUpdDate_1 = '';
}

if  (  $TermDate == '0000-00-00') {
    $TermDate = '';
}


if ($TermDate <> '' ) {
    $TermDate_day = str_replace('"', '', date("d",strtotime($TermDate)));
    $TermDate_month = str_replace('"', '', date("M",strtotime($TermDate)));
    $TermDate_year = str_replace('"', '', date("y",strtotime($TermDate)));
    $TermDate = $TermDate_day."-".$TermDate_month."-"."20".$TermDate_year;
}

if ($RecvStartDate == '0000-00-00')
    $RecvStartDate = '';
if ($RecvStartDate <> '') {
    $RecvStartDate_day = str_replace('"', '', date("d",strtotime($RecvStartDate)));
    $RecvStartDate_month = str_replace('"', '', date("M",strtotime($RecvStartDate)));
    $RecvStartDate_year = str_replace('"', '', date("Y",strtotime($RecvStartDate)));
    $RecvStartDate = $RecvStartDate_day."-".$RecvStartDate_month."-".$RecvStartDate_year;
}

if ($RecvEndDate == '0000-00-00')
    $RecvEndDate = '';
if ($RecvEndDate <> '') {
    $RecvEndDate_day = str_replace('"', '', date("d",strtotime($RecvEndDate)));
    $RecvEndDate_month = str_replace('"', '', date("M",strtotime($RecvEndDate)));
    $RecvEndDate_year = str_replace('"', '', date("Y",strtotime($RecvEndDate)));
    $RecvEndDate = $RecvEndDate_day."-".$RecvEndDate_month."-".$RecvEndDate_year;
}

if ($PODate <> '' && $PODate != '0000-00-00 00:00:00') {
    $PODate_day = str_replace('"', '', date("d",strtotime($PODate)));
    $PODate_month = str_replace('"', '', date("M",strtotime($PODate)));
    $PODate_year = str_replace('"', '', date("y",strtotime($PODate)));
    $PODate = $PODate_day."-".$PODate_month."-"."20".$PODate_year;
} else {
    $PODate = '';
}

$my_csrf_token = csrfToken();

//GET PR NO and CostSaving by ITR31956
//$SQL_co = "select ReqID, LineNum, CostSaving from tblPCReqDetail where ID = '$ReqDetailID' ";
$SQL_co = "select ReqID, LineNum from tblPCReqDetail where ID = '$ReqDetailID' ";
$DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
$DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
$ReqID = $DBTrow_signedco[0] ?? "";
$LineNum = $DBTrow_signedco[1] ?? "";
//$CostSaving = $DBTrow_signedco[2];

if (strlen((string) $ReqID) == 1) { $ReqDetailID = "PR0000000".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 2) { $ReqDetailID = "PR000000".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 3) { $ReqDetailID = "PR00000".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 4) { $ReqDetailID = "PR0000".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 5) { $ReqDetailID = "PR000".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 6) { $ReqDetailID = "PR00".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 7) { $ReqDetailID = "PR0".$ReqID."-".$LineNum; }
if (strlen((string) $ReqID) == 8) { $ReqDetailID = "PR".$ReqID."-".$LineNum; }


//rate
$SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
$DBT1 = mysqli_query($insightDBConn, $SQL);
$DBTrow_rate = mysqli_fetch_row( $DBT1);
$Rate= $DBTrow_rate[0] ?? "";

if ($ItemCode == 'MRC') {
?>



<HTML>
<HEAD>
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

<script>
function openWindow(file, width, height, status, scroll){
  
  temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}
function openWindow1(file, width, height, scroll){
  temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,"_blank",temp);
}

function exitbtn(){
  window.close();
}
</script>

<style type="text/css">

/* .style1 {color: #FF0000}
body {
  margin-left: 0px;
  margin-top: 0px;
} */

</style>
</head>





<form name='Input' action='Receiving_1.php' method='post'>
	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
  <table width="1000" border="0" cellspacing="0" cellpadding="0">
  
    <tr>
      <td class="TContent"  >
        <table width="900" border="0" cellspacing="0" cellpadding="0">
          <tr class="THeader">
            <td height="41" >Cost Item </td>
            <td height="41">&nbsp;</td>
            <td height="41">&nbsp;</td>
            <td height="41">&nbsp;</td>
          </tr>
          <tr>
            <td width="180" height="40">Cost Item ID :</td>
            <td width="341" height="40"><font color="#FF0000">       <?php  echo $Prev.$Cost_ID ?></font></td>
            <td height="38">Create User : </td>
            <td width="293" height="38"> <?php  echo $CreateUser ?> </td>
            <?php  $date=date("Y-m-d H:i:s"); ?>
          </tr>
          <tr>
            <td width="180" height="40">Status : </td>
            <td width="341" height="40"><?php  echo $ItemStatus ?></td>
            <td width="188" height="38">Create Date : </td>
            <td height="38"><?php  echo $CreateDate_1 ?></td>
          </tr>
          <tr>
            <td height="42">Signed Company : </td>
            <td height="42"><?php  echo $SignedCo ?></td>
            <td width="188" height="41">Last Update User : </td>
            <td height="41"><?php  echo $LastUpdUser ?> </td>
          </tr>
          <tr>
            <td width="180" height="42">Vendor Type  :      </td>
            <td width="341" height="42">
             <?php  echo $VendorType ?></td>
            <td height="41">Last Update Date : </td>
            <td height="41"><?php  echo $LastUpdDate_1 ?> </td>
          </tr>
          <tr>
            <td height="42">Vendor : </td>
            <td height="42"><?php  echo $co_name  ?> </td>
            <td height="31">Old Cost Item :</td>
            <td height="31"><?php  echo  $PrevID  ?></td>
          </tr>
          <tr>
            <td height="40">PR  : </td>
            <td height="42"><?php  echo $ReqDetailID ?></td>
            <td height="31">Requester : </td>
            <td height="31"><?php  echo  $RequestUser ?></td>
          </tr>
          <tr>
            <td height="40">Action Type : </td>
            <td height="42"><?php  echo $ActionType ?></td>
            <td height="31">Department : </td>
            <td height="31"><?php  echo $StaffDepartment ?></td>
          </tr>
          <tr>
            <td height="25" colspan="4"><hr noshade size="1"></td>
          </tr>
          <tr>
            <td>Cost Type : </tD>
            <td><?php  echo $CostType ?></td>
            <td height="43">Issue PO : </td>
            <td height="43"><?php  echo $POFlag ?></td>
          </tr>
          <tr>
            <td>Item Category : </tD>
            <td><?php  echo $CostCat ?></td>
            <td height="52">PO Number :</td>
            <td height="52"><?php  echo $PONum ?></td>
          </tr>
          <tr>
            <td width="180">Item Sub Category :</td>
            <td width="341"><?php  echo $CostSubcat ?> </td>
            <td height="55">PO Item Number :</td>
            <td height="55"><?php  echo  $POLineNum ?></td>
          </tr>
          <tr>
            <td height="55">Reach Cost Type : </td>
            <td height="55"><?php  echo $ReachCost  ?></td>
            <td height="55">PO Date : </td>
            <td height="55"><?php  echo  $PODate ?></td>
          </tr>
          <tr>
            <td height="48">SR Number :</td>
            <td height="48"><?php  echo   $SRNum ?></td>
            <td height="48">LIS PO Number :</td>
            <td height="48"><?php  echo $LISPONum  ?></td>
          </tr>
          <tr>
            <td height="48">Service ID :</td>
            <td height="48" colspan="3"><?php  echo   $USN ?></td>
          </tr>
          <tr>
            <td height="45">Project Number :</td>
            <td height="45"><?php  echo $ProjectNum ?></td>
            <td height="45">Vendor Contact Name : </td>
            <td height="45"><?php  echo $VendorContact  ?></td>
          </tr>
          <tr>
            <td height="45">PopID : </td>
            <td height="45"><?php  echo $PopID ?></td>
            <td height="52">Billing Type :</td>
            <td height="52"><?php  echo $BillingPeriod   ?></td>
          </tr>
          <tr>
            <td height="52">GL Account Code :</td>
            <td height="52"><?php  echo $GLCode ?></td>
            <td height="52" valign="middle">Termination Notice (days) :</td>
            <td height="52" valign="middle"><?php  echo $TermNoticeDay ?> </td>
          </tr>
          <tr>
            <td height="52">CCC :</td>
            <td height="52"><?php  echo $CCC ?></td>
            <td height="48">Currency :</td>
            <td height="48"><?php  echo $Currency   ?></td>
          </tr>
          <tr>
            <td height="48">WO# :</td>
            <td height="48"><?php  echo $WONum ?></td>
            <td height="55" valign="middle">Unit Cost  :</td>
            <td height="55" valign="middle"><?php  echo number_format($UnitCost, 4)  ?>  / <?php  echo $UOM  ?> </td>
          </tr>
          <tr>
            <td height="48">Nomenclate : </td>
            <td height="48"><?php  echo $Nomenclate ?></td>
            <td height="55" valign="middle">Unit Cost (USD) :</td>
            <td height="55" valign="middle"><?php  echo number_format($UnitCost * $Rate, 4)  ?>   / <?php  echo $UOM  ?> </td>
          </tr>
          <tr>
            <td height="55">Description : </td>
            <td height="55">
              <table width="338" height="46" border="0">
                <tr>
                  <td width="332"><?php  echo $Description ?></td>
                </tr>
              </table>
            </td>
            <td height="50" valign="middle">Qty :</td>
            <td height="50" valign="middle"><?php  echo number_format($Quantity, 4)  ?></td>
          </tr>
          <tr>
            <td height="50"> A end Address :</td>
            <td height="50"><?php  echo $AendAddrID  ?>
            <td height="57" valign="middle">Total Amount :</td>
            <td height="57" valign="middle"><?php  echo number_format($Quantity * $UnitCost, 4)  ?></td>
          </tr>
          <tr>
            <td height="57">B end Address :</td>
            <td height="57"><?php  echo $BendAddrID  ?>
            <td height="40">Total Amount (USD) :</td>
            <td height="40"><?php  echo number_format($Quantity * $UnitCost * $Rate, 4) ?></td>
          </tr>
          <tr>
            <td height="57">Make : </td>
            <td height="57"><?php  echo $PR_Make  ?>
            <td height="40">Model No: </td>
            <td height="40"><?php  echo $PR_ModelNum  ?></td>
          </tr>
          <tr>
            <td height="57">Part No : </td>
            <td height="57"><?php  echo $PR_PartNum  ?>
            <td height="40">Serial No : </td>
            <td height="40"><?php  echo  $Serial_Num ?></td>
          </tr>
     
          <tr>
            <td height="19" colspan="4">
              <table width="982"  border=0 cellpadding="0" cellspacing="1" class=table >
                <tr class='THeader'>
                  <td height="23" align=left  valing="top">
                    <table border=0 cellpadding="0" cellspacing="1" class=table  width="1000">
                    <tr class='THeader'>
                      <td height="23" colspan="10" align=left  valing="top"><strong>Cost Item Event Log</strong></td>
                    </tr>
                    <tr bgcolor="#999999">
                      <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                      <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event / Doc Type</font></strong></div></td>
                      <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event / Doc Details </font></strong></div></td>
                      <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>File Attachment </font></strong></div></td>
                      <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create Date</font></strong></div></td>
                      <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create User</font></strong></div></td>
                    </tr>
                    <?php
                    $i = 1;
                    if($logArr) {
                      foreach($logArr as $row) {
                  
                        $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '".$row['LogUser']."'";
                        $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                        $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
                        $first_name = $DBTrow_signedco[0] ?? "";
                        $second_name = $DBTrow_signedco[1] ?? "";
                        $nick_name = $DBTrow_signedco[2] ?? "";
                        $LogUser = $second_name." ".$first_name." ".$nick_name;
          
                        $LogDate_day = str_replace('"', '', date("d",strtotime($row['LogDate'])));
                        $LogDate_month = str_replace('"', '', date("M",strtotime($row['LogDate'])));
                        $LogDate_year = str_replace('"', '', date("y",strtotime($row['LogDate'])));
                        $LogDate_1 = $LogDate_day."-".$LogDate_month."-"."20".$LogDate_year." ".substr($row['LogDate'], strrpos($row['LogDate'], " "));
           
                        ?>
                        <tr  class=TEven>
                          <td height="23" align=left  valing="top"><?php echo $i ?>
                          <div align="left"></div></td>
                          <td align=left  valing="top">
                            <?php
                              // event/doc type
	                          $file_hash = "";
                            $new_file_name = $attachment_location.$row['Attachment'] ?? "";
                            $filename =  $new_file_name;
		                        $file_hash = hash_file_name('encode',  $new_file_name);
		                        //$fp = fopen($filename, "w");
		                        
                            $doc_type = $row['DocType'] ;
                            $SQL_co = "select description  FROM tblGenericCode where CodeType = 'DocType' and CodeValue = '$doc_type' and CodeCat = 'EventLogCI' ";
                            $DBT1 = mysqli_query($insightDBConn, $SQL_co);
                            $DBTrow = mysqli_fetch_row( $DBT1);
                            $event_type = $DBTrow[0] ?? "";
                              //echo $SQL_co;
                              echo $event_type ?>
                              <div align="left"></div>
                          </td>
                          <td align=left  valing="top"><?php echo $row['Description'] ?>
                              <div align="left"></div></td>
                          <td align=left  valing="top">
                           
                            <a  href="javascript:openWindow1('<?php
	                            $open_file_url = $pct_common_url."/open_file.php";
	                            $file_loc = $open_file_url."?preview=0&hash=".$file_hash;
	                            echo $file_loc ?>', 800, 500, 'yes')" ><?php echo $row['Attachment'] ?></a>
                              <div align="left"></div></td>
                          <td align=left  valing="top"><?php echo $LogDate_1 ?>
                              <div align="left"></div></td>
                          <td align=left  valing="top"><?php echo $LogUser ?>
                              <div align="left"></div></td>
                        </tr>
                        <?php
                        $i = $i + 1;}
             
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
              <table border=0 cellpadding="0" cellspacing="1" class=table  width="1000">
                <tr class='THeader'>
                  <td height="23" colspan="9" align=left  valing="top"><strong>Cost Item Receipt Log </strong></td>
                </tr>
                <tr bgcolor="#999999">
                  <td width="6%" height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                  <td width="13%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Receive Date </font></strong></div></td>
                  <td width="19%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Confirm Date </font></strong></div></td>
                  <td width="9%" align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Receive Qty </font></strong></div></td>
                  <td width="15%" align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Receiving From</font></strong></div></td>
                  <td width="12%" align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Receiving To</font></strong></div></td>
                  <td width="18%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create Date</font></strong></div></td>
                  <td width="8%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create User</font></strong></div></td>
                </tr>
                <?php
        
                $i = 1;
                if($logArr_rec) {
                  
                  foreach($logArr_rec as $row_rec) {
                
                    if ($row_rec['ReceiveQty'] >0 ) {
     
                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '".$row_rec['CreateUser']."'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? "";
                      $second_name = $DBTrow_signedco[1] ?? "";
                      $nick_name = $DBTrow_signedco[2] ?? "";
                      $ReceiveUser = $second_name." ".$first_name." ".$nick_name;
      
                      if ($row_rec['ReceiveDate'] <> '') {
                       $ReceiveDate_day = str_replace('"', '', date("d",strtotime($row_rec['ReceiveDate'])));
                       $ReceiveDate_month = str_replace('"', '', date("M",strtotime($row_rec['ReceiveDate'])));
                       $ReceiveDate_year = str_replace('"', '', date("y",strtotime($row_rec['ReceiveDate'])));
                       $ReceiveDate = $ReceiveDate_day."-".$ReceiveDate_month."-"."20".$ReceiveDate_year;
                      }
                      if ( $row_rec['ConfirmDate']  <> '') {
                       $ConfirmDate_day = str_replace('"', '', date("d",strtotime($row_rec['ConfirmDate'])));
                       $ConfirmDate_month = str_replace('"', '', date("M",strtotime($row_rec['ConfirmDate'])));
                       $ConfirmDate_year = str_replace('"', '', date("y",strtotime($row_rec['ConfirmDate'])));
                       $ConfirmDate = $ConfirmDate_day."-".$ConfirmDate_month."-"."20".$ConfirmDate_year." ".substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                      }
         
                      if ($row_rec['DateFrom']  <> '') {
                       $DateFrom_day = str_replace('"', '', date("d",strtotime($row_rec['DateFrom'] )));
                       $DateFrom_month = str_replace('"', '', date("M",strtotime($row_rec['DateFrom'] )));
                       $DateFrom_year = str_replace('"', '', date("y",strtotime($row_rec['DateFrom'] )));
                       $DateFrom = $DateFrom_day."-".$DateFrom_month."-"."20".$DateFrom_year;
                      }
         
                      if ($row_rec['DateTo']  <> '') {
                       $DateTo_day = str_replace('"', '', date("d",strtotime($row_rec['DateTo'] )));
                       $DateTo_month = str_replace('"', '', date("M",strtotime($row_rec['DateTo'] )));
                       $DateTo_year = str_replace('"', '', date("y",strtotime($row_rec['DateTo'] )));
                       $DateTo = $DateTo_day."-".$DateTo_month."-"."20".$DateTo_year;
                      }
         
                      if ( $row_rec['CreateDate']  <> '') {
                       $CreateDate_day = str_replace('"', '', date("d",strtotime($row_rec['CreateDate'])));
                       $CreateDate_month = str_replace('"', '', date("M",strtotime($row_rec['CreateDate'])));
                       $CreateDate_year = str_replace('"', '', date("y",strtotime($row_rec['CreateDate'])));
                       $CreateDate = $CreateDate_day."-".$CreateDate_month."-"."20".$CreateDate_year." ".substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                      }
      
      
                      ?>
                      <tr  class=TEven>
                        <td height="23" align=left  valing="top"><div align="center"><?php echo $i ?></div></td>
                        <td align=left  valing="top"><div align="center"> <?php echo $ReceiveDate ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php echo $ConfirmDate ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php echo $row_rec['ReceiveQty'] ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php echo $DateFrom ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php echo $DateTo ?> </div></td>
                        <td align=left  valing="top"><div align="center"><?php echo $CreateDate ?></div></td>
                        <td align=left  valing="top"><?php echo $ReceiveUser ?></td>
                      </tr>
                      <?php
                      $i = $i + 1;
        
                    }
                  }
                }
                ?>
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
            <td><?php  echo $ReadyDate; ?> </td>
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
            <td><?php  echo $StartDate; ?> </td>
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
            <td><?php  echo $EndDate; ?></td>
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
            <td><?php  echo $TermDate; ?></td>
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
            <td><?php  echo $VendorDocNum ?></td>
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
            <td><?php  echo $VendorCircuitID ?></td>
              <?php  if ($RecvStartDate <> '') { ?>
            <td height="19">Receiving Start Date</td>
            <td height="19"><?php  echo $RecvStartDate; ?></td>
              <?php  } else { ?>
            <td height="19">&nbsp;</td>
            <td height="19">&nbsp;</td>
              <?php  } ?>
          </tr>
          <tr>
            <td height="19">&nbsp;</td>
            <td>&nbsp;</td>
            <td height="19">&nbsp;</td>
            <td height="19">&nbsp;</td>
          </tr>
          <tr>
            <td height="19">PCCWG Service ID </td>
            <td><?php  echo $PCCWGServiceID   ?></td>
              <?php  if ($RecvEndDate <> '') { ?>
            <td height="19">Receiving End Date</td>
            <td height="19"><?php  echo $RecvEndDate; ?></td>
              <?php  } else { ?>
            <td height="19">&nbsp;</td>
            <td height="19">&nbsp;</td>
              <?php  } ?>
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
            <td >&nbsp;</td>
            </tr>
          <tr>
            <td width="412" height="36">&nbsp;</td>
            <td width="362" >
              <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
              <input type="hidden" name="textfield">
              <input type="hidden" name="UOM" value="<?php  echo $UOM ?>">
              <input type="hidden" name="visited" value="" />
            </td>
                  <input type="hidden" name="Act" value="Edit" >
          </tr>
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

<?php  } else { ?>

<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

<script>

function openWindow(file, width, height, status, scroll){
	       
  temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function openWindow1(file, width, height, scroll){
  temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,"_blank",temp);
}

function exitbtn(){
  window.close();
}

</script>

<style type="text/css">
/* 
.style1 {color: #FF0000} */

</style>
</head>

<form name='Input' action='Receiving_1.php' method='post'>
	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
  <table width="1000" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td class="TContent"> 
        <table width="1000" border="0" cellspacing="0" cellpadding="0">
          <tr class="THeader">
            <td height="49" >Cost Item </td>
            <td height="49">&nbsp;</td>
            <td height="49">&nbsp;</td>
            <td height="49">&nbsp;</td>
          </tr>
          <tr>
            <td width="213" height="46">Cost Item ID :</td>
            <td width="329" height="46"><font color="#FF0000">       <?php  echo $Prev.$Cost_ID ?></font></td>
            <td height="46">Create User : </td>
            <td width="288" height="46"> <?php  echo $CreateUser ?> </td>
            <?php  $date=date("Y-m-d H:i:s"); ?>
          </tr>
          <tr>
            <td width="213" height="50">Status : </td>
            <td width="329" height="50"><?php  echo $ItemStatus ?></td>
            <td width="170" height="50">Create Date : </td>
            <td height="50"><?php  echo $CreateDate_1 ?></td>
          </tr>
          <tr>
            <td height="51">Signed Company : </td>
            <td height="51"><?php  echo $SignedCo ?></td>
            <td width="170" height="51">Last Update User : </td>
            <td height="51"><?php  echo $LastUpdUser ?> </td>
          </tr>
            <tr>
            <td width="213" height="42">Vendor Type  :      </td>
            <td width="329" height="42">
            <?php  echo $VendorType ?></td>
            <td height="41">Last Update Date : </td>
            <td height="41"><?php  echo $LastUpdDate_1 ?> </td>
          </tr>
          <tr>
            <td height="50">Vendor : </td>
            <td height="50"><?php  echo $co_name  ?> </td>
            <td height="50">Old Cost Item :</td>
            <td height="50"><?php  echo  $PrevID  ?></td>
          </tr>
          <tr>
            <td height="40">PR  : </td>
            <td height="42"><?php  echo $ReqDetailID ?></td>
            <td height="31">Requester : </td>
            <td height="31"><?php  echo  $RequestUser ?></td>
          </tr>
          <tr>
           <td height="40">Action Type : </td>
           <td height="42"><?php  echo $ActionType ?></td>
            <td height="31">Department : </td>
            <td height="31"><?php  echo $StaffDepartment ?></td>
          </tr>
          <tr>
            <td height="25" colspan="4"><hr noshade size="1"></td>
          </tr>
          <tr>
            <td>Cost Type : </tD>
            <td><?php  echo $CostType ?></td>
            <td height="45">Issue PO : </td>
            <td height="45"><?php  echo $POFlag ?></td>
          </tr>
          <tr>
            <td>Item Category : </tD>
            <td><?php  echo $CostCat ?></td>
            <td height="50">PO Number :</td>
            <td height="50"><?php  echo $PONum ?></td>
          </tr>
          <tr>
            <td width="213">Item Sub Category :</td>
            <td width="329"><?php  echo $CostSubcat ?> </td>
            <td height="55">PO Item Number :</td>
            <td height="55"><?php  echo  $POLineNum ?></td>
          </tr>
          <tr>
            <td height="55">Reach Cost Type : </td>
            <td height="55"><?php  echo $ReachCost  ?></td>
            <td height="55">PO Date : </td>
            <td height="55"><?php  echo  $PODate ?></td>
          </tr>
          <tr>
            <td height="48">SR Number :</td>
            <td height="48"><?php  echo   $SRNum ?></td>
            <td height="48">LIS PO Number :</td>
            <td height="48"><?php  echo $LISPONum  ?></td>
          </tr>
          <tr>
            <td height="48">Service ID :</td>
            <td height="48" colspan="3"><?php  echo   $USN ?></td>
          </tr>
          <tr>
            <td height="45">Project Number :</td>
            <td height="45"><?php  echo $ProjectNum ?></td>
            <td height="45">Vendor Contact Name : </td>
            <td height="45"><?php  echo $VendorContact  ?></td>
          </tr>
          <tr>
            <td height="45">PopID : </td>
            <td height="45"><?php  echo $PopID ?></td>
            <td height="52">Billing Type :</td>
            <td height="52"><?php  echo $BillingPeriod   ?>
          </tr>
          <tr>
            <td height="52">GL Account Code :</td>
            <td height="52"><?php  echo $GLCode ?></td>
            <td height="52" valign="middle">Termination Notice (days) :</td>
            <td height="52" valign="middle"><?php  echo $TermNoticeDay ?> </td>
          </tr>
          <tr>
            <td height="52">CCC :</td>
            <td height="52"><?php  echo $CCC ?></td>
            <td height="48">Currency :</td>
            <td height="48"><?php  echo $Currency   ?>           </tr>
          <tr>
            <td height="48">WO# :</td>
            <td height="48"><?php  echo $WONum ?></td>
            <td height="55" valign="middle">Unit Cost  :</td>
            <td height="55" valign="middle"><?php  echo number_format($UnitCost, 4)  ?>  / <?php  echo $UOM  ?> </td>
          </tr>
          <!--
          <?php
          //ITR 31956
          //if($CostSaving>0){?>
          <tr>
              <td height="48"></td>
              <td height="48"></td>
              <td height="55" valign="middle">Cost Saving  :</td>
              <td height="55" valign="middle"><?php if (isset($CostSaving)) {
              echo number_format($CostSaving, 4);
          } ?>  / <?php  echo $UOM  ?> </td>
            </tr>
          <?php //}?>
          --> 
          <tr>
            <td height="48">Nomenclate : </td>
            <td height="48"><?php  echo $Nomenclate ?></td>
            <td height="55" valign="middle">Unit Cost (USD) :</td>
            <td height="55" valign="middle"><?php  echo number_format($UnitCost * $Rate, 4)  ?> / <?php  echo $UOM  ?> </td>
          </tr>
          <tr>
            <td height="55">Description : </td>
            <td height="55">
              <table width="338" height="46" border="0">
                <tr>
                  <td width="332"><?php  echo $Description ?></td>
                </tr>
              </table>
            </td>
            <td height="50" valign="middle">Qty :</td>
            <td height="50" valign="middle"><?php  echo number_format($Quantity, 4)  ?></td>
          </tr>
          <tr>
              <td height="50"> A end Address :</td>
              <td height="50"><?php  echo $AendAddrID  ?>
              
              <td height="57" valign="middle">Total Amount :</td>
              <td height="57" valign="middle"><?php  echo number_format($Quantity * $UnitCost, 4)  ?></td>
          </tr>
          <tr>
            <td height="57">B end Address :</td>
            <td height="57"><?php  echo $BendAddrID ?>
            
            <td height="40">Total Amount (USD) :</td>
            <td height="40"><?php  echo number_format($Quantity * $UnitCost * $Rate, 4) ?></td>
          </tr>
          <tr>
            <td height="57">Make : </td>
            <td height="57"><?php  echo $PR_Make  ?>
            <td height="40">Model No: </td>
            <td height="40"><?php  echo $PR_ModelNum  ?></td>
          </tr>
          <tr>
            <td height="57">Part No : </td>
            <td height="57"><?php  echo $PR_PartNum  ?>
            <td height="40">Serial No : </td>
            <td height="40"><?php  echo  $Serial_Num ?></td>
          </tr>
          <tr>
            <td height="19" colspan="4">
              <table width="1000"  border=0 cellpadding="0" cellspacing="1" class=table >
                <tr class='THeader'>
                  <td height="23" align=left  valing="top">
                    <table border=0 cellpadding="0" cellspacing="1" class=table  width="100%">
                      <tr class='THeader'>
                        <td height="23" colspan="10" align=left  valing="top"><strong>Cost Item Event Log</strong></td>
                      </tr>
                      <tr bgcolor="#999999">
                        <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event / Doc Type</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event / Doc Details </font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>File Attachment </font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create Date</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create User</font></strong></div></td>
                      </tr>
                      <?php
      
                      $i = 1;
                      if($logArr) {
                        foreach($logArr as $row) {
	
	                        $file_hash = "";
	                        $new_file_name = $attachment_location.$row['Attachment'] ?? "";
	                        $filename = $new_file_name;
	                        $file_hash = hash_file_name('encode',  $new_file_name);
	                        //$fp = fopen($filename, "w");
                          
                          $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname  FROM tblStaffInfo WHERE LoginName = '".$row['LogUser']."'";
                          $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                          $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
                          $first_name = $DBTrow_signedco[0] ?? "";
                          $second_name = $DBTrow_signedco[1] ?? "";
                          $nick_name = $DBTrow_signedco[2] ?? "";
                          $LogUser = $second_name." ".$first_name." ".$nick_name;
                          
                          $LogDate_day = str_replace('"', '', date("d",strtotime($row['LogDate'])));
                          $LogDate_month = str_replace('"', '', date("M",strtotime($row['LogDate'])));
                          $LogDate_year = str_replace('"', '', date("y",strtotime($row['LogDate'])));
                          $LogDate_1 = $LogDate_day."-".$LogDate_month."-"."20".$LogDate_year." ".substr($row['LogDate'], strrpos($row['LogDate'], " "));
                          
                          ?>
                          <tr  class=TEven>
                            <td height="23" align=left  valing="top"><?php echo $i ?>
                                <div align="left"></div></td>
                            <td align=left  valing="top"><?php
                            ?>
                                <div align="left"></div></td>
                            <td align=left  valing="top"><?php echo $row['Description'] ?>
                                <div align="left"></div></td>
                            <td align=left  valing="top">
                              <a href="javascript:openWindow1('<?php
	                              $open_file_url = $pct_common_url."/open_file.php";
	                              $file_loc = $open_file_url."?preview=0&hash=".$file_hash;
	                              echo $file_loc ?>', 800, 500, 'yes')" ><?php echo $row['Attachment'] ?></a>
                                <div align="left"></div></td>
                            <td align=left  valing="top"><?php echo $LogDate_1 ?>
                                <div align="left"></div></td>
                            <td align=left  valing="top"><?php echo  $LogUser ?>
                                <div align="left"></div></td>
                          </tr>
                          <?php
                          $i = $i + 1;
      
                        }
                      }
                      ?>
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
              <table border=0 cellpadding="0" cellspacing="1" class=table  width="1000">
                <tr class='THeader'>
                  <td height="23" colspan="7" align=left  valing="top"><strong>Cost Item Receipt Log </strong></td>
                </tr>
                <tr bgcolor="#999999">
                  <td width="7%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>ID </font></strong></div></td>
                  <td width="25%" height="23" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Confirm Date </font></strong></div></td>
                  <td width="16%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Receive Date </font></strong></div></td>
                  <td width="14%" align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Receive Qty </font></strong></div></td>
                  <td width="25%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create Date</font></strong></div></td>
                  <td width="13%" align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Create User</font></strong></div></td>
                </tr>
                <?php
                $i = 1;
                if($logArr_rec) {
                  foreach($logArr_rec as $row_rec) {
                    $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '".$row_rec['CreateUser']."'";
                    $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                    $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
                    $first_name = $DBTrow_signedco[0] ?? "";
                    $second_name = $DBTrow_signedco[1] ?? "";
                    $nick_name = $DBTrow_signedco[2] ?? "";
                    $ReceiveUser = $second_name." ".$first_name." ".$nick_name;
          
                    if ($row_rec['ReceiveDate'] <> '') {
                      $ReceiveDate_day = str_replace('"', '', date("d",strtotime($row_rec['ReceiveDate'])));
                      $ReceiveDate_month = str_replace('"', '', date("M",strtotime($row_rec['ReceiveDate'])));
                      $ReceiveDate_year = str_replace('"', '', date("y",strtotime($row_rec['ReceiveDate'])));
                      $ReceiveDate = $ReceiveDate_day."-".$ReceiveDate_month."-"."20".$ReceiveDate_year;
                    }
      
                    if ( $row_rec['ConfirmDate']  <> '') {
                      $ConfirmDate_day = str_replace('"', '', date("d",strtotime($row_rec['ConfirmDate'])));
                      $ConfirmDate_month = str_replace('"', '', date("M",strtotime($row_rec['ConfirmDate'])));
                      $ConfirmDate_year = str_replace('"', '', date("y",strtotime($row_rec['ConfirmDate'])));
                      $ConfirmDate = $ConfirmDate_day."-".$ConfirmDate_month."-"."20".$ConfirmDate_year." ".substr($row_rec['ConfirmDate'], strrpos($row_rec['ConfirmDate'], " "));
                    }
                   
                    if ( $row_rec['CreateDate']  <> '') {
                      $CreateDate_day = str_replace('"', '', date("d",strtotime($row_rec['CreateDate'])));
                      $CreateDate_month = str_replace('"', '', date("M",strtotime($row_rec['CreateDate'])));
                      $CreateDate_year = str_replace('"', '', date("y",strtotime($row_rec['CreateDate'])));
                      $CreateDate = $CreateDate_day."-".$CreateDate_month."-"."20".$CreateDate_year." ".substr($row_rec['CreateDate'], strrpos($row_rec['CreateDate'], " "));
                    }
              
                    ?>
                    <tr  class=TEven>
                      <td align=left  valing="top"><div align="center"><?php  echo $i ?></div></td>
                      <td align=left  valing="top"><div align="center"> <?php echo $ConfirmDate ?> </div></td>
                      <td align=left  valing="top"><div align="center"> <?php echo $ReceiveDate ?> </div></td>
                      <td align=left  valing="top"><div align="center"><?php echo $row_rec['ReceiveQty'] ?>  </div></td>
                      <td align=left  valing="top"><div align="center"><?php echo $CreateDate ?></div></td>
                      <td align=left  valing="top"><?php echo $ReceiveUser ?></td>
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
            <td height="19"><?php  echo $ReadyDate; ?></td>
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
            <td height="32"><?php  echo $StartDate; ?></td>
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
            <td><?php  echo $EndDate; ?></td>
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
            <td><?php  echo $TermDate; ?></td>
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
            <td height="19"><?php  echo $VendorDocNum ?></td>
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
            <td height="19"><?php  echo $VendorCircuitID ?></td>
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
              <td  colspan='4'>&nbsp;</td>
          </tr>
        </table>
        <table width="100%" height="72" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td height="36">&nbsp;</td>
            <td >&nbsp;</td>
          </tr>
          <tr>
            <td width="412" height="36">&nbsp;</td>
            <td width="362" >
              <input type='button' value='Exit' onClick='javascript:window.close();' class='W100'>
              <input type="hidden" name="textfield">
              <input type="hidden" name="UOM" value="<?php  echo $UOM ?>">
              <input type="hidden" name="visited" value="" />
            </td>
              <input type="hidden" name="Act" value="Edit" >
          </tr>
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

<?php  } ?>
