<?php

  

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/common_helpers.php");
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
global $insightDBConn;
global $insight_root;
global $purchase_request_root;
$ID = $_GET['id'];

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

$my_csrf_token = csrfToken();

?>


<HTML>
<HEAD>	
<META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

<style type="text/css">

<!-- body {
	margin-left: 0px;
	margin-top: 0px;
} -->

</style></head>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">


<form  enctype="multipart/form-data" name="myForm" method="post" action="" >
      <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
  <table width="1000"  border=0 cellpadding="0" cellspacing="1" class=table >

    <tr class='THeader'>
       <td width="45" height="23" align=left  valing="top">
         <div align="center">
          <strong>
            <b>Cost Item  ID</b>
          </strong>  <br>
         </div>
       </td>
       <td><div align="center"><strong>Vendor<br>Name </strong></div></td>
       <td><div align="center"><strong>Item <br>Status</strong></div></td>
       <td><div align="center"><strong>PO Number</strong></div></td>
       <td><div align="center"><strong>Vendor<br>Circuit&nbsp;ID</strong></div></td>
       <td><div align="center"><strong>Vendor<br>Order&nbsp;Ref</strong></div></td>
       <td><div align="center"><strong>Description</strong></div></td>
       <td><div align="center"><strong>Cost Type</strong></div></td>
       <td><div align="center"><strong>Billing<br>Type</strong></div></td>
       <td><div align="center"><strong>Billing<br>Start<br>Date </strong></div></td>
       <td><div align="center"><strong> Billing<br>End<br>Date </strong></div></td>
       <td><div align="center"><strong> Actual<br>Term<br>Date </strong></div></td>
       <td><div align="center"><strong>Next<br>CT/PR ID</strong></div></td>
       <td><div align="center"><strong>Target&nbsp;Term<br>Date</strong></div></td>
       <td><div align="center"><strong>Currency </strong></div></td>
       <td><div align="center"><strong>NRC<br>Local Cur<br>Amount</strong></div></td>
       <td><div align="center"><strong>MRC<br>Local Cur<br>Amount</strong></div></td>
       <td><div align="center"><strong>NRC<br>USD<br>Amount</strong></div></td>
       <td><div align="center"><strong>MRC<br>USD<br>Amount</strong></div></td>
       <td><div align="center"><strong>Quantity</strong></div></td>
       <td><div align="center"><strong>Unit Cost</strong></div></td>
       <td><div align="center"><strong>SR Number</strong></div></td>
       <td><div align="center"><strong>Service ID</strong></div></td>
       <td><div align="center"><strong>Project Number</strong></div></td>
       <td><div align="center"><strong>WO#</strong></div></td>
       <td><div align="center"><strong>Item Category</strong></div></td>
       <td><div align="center"><strong>GL Account Code</strong></div></td>
       <td><div align="center"><strong>Signed&nbsp;Company</strong></div></td>
    </tr>
  
    <?php
    //prev ID
    
    // $SQL_co = " SELECT PrevID FROM tblPCCostItem where ID = '".$ID."'";
    //$DBT1_PrevID = mysqli_query($insightDBConn, ($SQL_co);
    // $DBTrow_PrevID = mysqli_fetch_row( $DBT1_PrevID);
    //$PrevID = $DBTrow_PrevID[0];
    
    //prev prev ID
    //$SQL_co = " SELECT PrevID FROM tblPCCostItem where ID = '".$PrevID."'";
    //$DBT1_PrevID = mysqli_query($insightDBConn, ($SQL_co);
    //$DBTrow_PrevID = mysqli_fetch_row( $DBT1_PrevID);
    //$Prev_PrevID = $DBTrow_PrevID[0];
    
    //prev ID
     
    $new_PrevID = $ID;
    $prev_sql = '';
    do {
        $SQL_co = " SELECT PrevID FROM tblPCCostItem where ID = '". $new_PrevID."'";
        $DBT1 = mysqli_query($insightDBConn, $SQL_co);
        $DBTrow = mysqli_fetch_row( $DBT1);
        $new_PrevID = $DBTrow[0] ?? '';
        // $new_PrevID =  $new_PrevID."<br>";
        //$prev_sql = $prev_sql." ".$new_PrevID.", ";
        if ($new_PrevID != '') {
          $prev_sql = $prev_sql." ".$new_PrevID.", ";
        }
    } while ($new_PrevID != '') ;
  
    //next ID
    
    $next_ID = $ID;
    $next_sql = '';
    
    // next sql
    //do {
    
    //$SQL_co = " SELECT ID FROM tblPCCostItem where PrevID = '".$next_ID."'";
    //$DBT1 = mysqli_query($insightDBConn, ($SQL_co);
    // $DBTrow = mysqli_fetch_row( $DBT1);
    //$next_ID = $DBTrow[0];
    
    //if ($next_ID != '') {
    //$next_sql = $next_sql." ".$next_ID.", ";
    //}
    
    //} while ($next_ID != '') ;
    
    $SQL_co = " SELECT ID FROM tblPCCostItem where PrevID = '".$next_ID."'";
    $DBT1 = mysqli_query($insightDBConn, $SQL_co);
    
    //aa
    for ( $t = 1; $t <=mysqli_num_rows($DBT1); $t++) {
      $DBTrow = mysqli_fetch_row($DBT1);
      $next_ID = $DBTrow[0] ?? '';

      if ($next_ID != '') {
        $next_sql = $next_sql." ".$next_ID.", ";
      }

      //bb
      do {
        $SQL_co = "SELECT ID FROM tblPCCostItem where PrevID = '".$next_ID."'";
        $DBT1_vv = mysqli_query($insightDBConn, $SQL_co);
        $DBTrow_vv = mysqli_fetch_row($DBT1_vv);
        $next_ID = $DBTrow_vv[0] ?? '';
        
        //$next_sql = $next_sql." ".$next_ID.", ";

        if ($next_ID != '') {
          $next_sql = $next_sql." ".$next_ID.", ";
        }
      } while ($next_ID != '') ;
      //bb
    }//aa
   
    // next sql
    
    $history_sql = $prev_sql.$next_sql.$ID;
    
    //$query =  " select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum, TermDate from tblPCCostItem   where tblPCCostItem.ID is not null  and (ID = '$ID' or PrevID = '$ID' or ID = '$PrevID' or PrevID = '$PrevID' ) order by ID asc";
    
    $query =  " select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum, TermDate, UniversalServiceNumber from tblPCCostItem   where tblPCCostItem.ID is not null  and ID in (".$history_sql.") order by StartDate, ID asc";
    
    //echo $query;
    //$query =  "select ID, CostType, VendorType, SRNum, PONum, VendorCode, ItemCode, ProjectNum, VendorCircuitID, WONum from tblPCCostItem where ((year(EndDate) > '$search_year') or (year(EndDate) = '$search_year' and month(EndDate) >= '$search_month')) and ((year(StartDate) < '$search_year') or (year(StartDate) = '$search_year' and month(StartDate) <= '$search_month')) and UPPER(ItemStatus) not in ('LOADED','UPDATED','DELETED', 'ordered') ";
    $result = mysqli_query($insightDBConn, $query);
    
    for ( $t = 1; $t <=mysqli_num_rows($result); $t++) {
      
      $DBTrow = mysqli_fetch_row($result);
      //if (!$ORDERField) $ORDERField = "tblPCCostItem.ID";
      //if (!$ORDER) $ORDER = "ASC";
      //echo $history_sql;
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
      $TermDate = $DBTrow[23];
	  $USN = $DBTrow[24];
      
      if(($t%2)==0){
        $format = 'TEven';
      }
      else{
        $format = 'TOdd';
      }
      //check whether the voucher has been downloaded
      
      if (strlen((string) $ID) == 1) { $Prev = "CI0000000"; }
      if (strlen((string) $ID) == 2) { $Prev = "CI000000"; }
      if (strlen((string) $ID) == 3) { $Prev = "CI00000"; }
      if (strlen((string) $ID) == 4) { $Prev = "CI0000"; }
      if (strlen((string) $ID) == 5) { $Prev = "CI000"; }
      if (strlen((string) $ID) == 6) { $Prev = "CI00"; }
      if (strlen((string) $ID) == 7) { $Prev = "CI0"; }
      if (strlen((string) $ID) == 8) { $Prev = "CI"; }
    
      $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
      $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
      $DBTrow_max_bpmt = mysqli_fetch_row( $DBT1_coname);
      $co_name = $DBTrow_max_bpmt[0] ?? '';

      //echo substr( $CostType, 0, 3)."  ".$UOM."<BR>";
      
      //rate
      $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
      $DBT1 = mysqli_query($insightDBConn, $SQL);
      $DBTrow_rate = mysqli_fetch_row( $DBT1);
      $Rate= $DBTrow_rate[0] ?? '';

      if ( ( substr( $CostType, 0, 3) == 'NET'  || substr( $CostType, 0, 3) == 'COS' )  && ($UOM == 'MM')){
        $MRC_amount = number_format($Rate * $UnitCost , 2);
        $MRC_amount_local_curr = number_format($UnitCost , 2);
        $NRC_amount = '';
        $NRC_amount_local_curr = '';
        //echo $MRC_amount;
      } else {
        $MRC_amount = '';
        $MRC_amount_local_curr = '';
        $NRC_amount = number_format($Rate * $UnitCost  * $Quantity , 2);
        $NRC_amount_local_curr = number_format($UnitCost  * $Quantity , 2);
        //echo $NRC_amount;
      }
      
      //CostType Description
      $SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
      $DBT1 = mysqli_query($insightDBConn, $SQL_co);
      $DBTrow = mysqli_fetch_row( $DBT1);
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
      $DBTrow = mysqli_fetch_row( $DBT1);
      $description = $DBTrow[0] ?? '';
      $CostCat = $description;

      //UOM
      $SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
      $DBT1 = mysqli_query($insightDBConn, $SQL);
      $DBTrow = mysqli_fetch_row( $DBT1);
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
      $SQL_co = "select CoName from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
      $DBTrow_signedco = mysqli_fetch_row( $DBT1_signedco);
      $SignedCo = $DBTrow_signedco[0] ?? '';
      
      //Billing Period
      $SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
      $DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
      $DBTrow_bill = mysqli_fetch_row( $DBT1_bill);
      $BillingPeriod = $DBTrow_bill[0] ?? '';
 
      if  (  $EndDate == '0000-00-00') {
        $EndDate = '';
      }
      if  (  $StartDate == '0000-00-00') {
        $StartDate = '';
      }
      if (  $StartDate <> '') {
        $StartDate_day = str_replace('"', '', date("d",strtotime($StartDate)));
        $StartDate_month = str_replace('"', '', date("M",strtotime($StartDate)));
        $StartDate_year = str_replace('"', '', date("y",strtotime($StartDate)));
        $StartDate = $StartDate_day."-".$StartDate_month."-"."20".$StartDate_year;
      }
      if (  $EndDate <> '') {
        $EndDate_day = str_replace('"', '', date("d",strtotime($EndDate)));
        $EndDate_month = str_replace('"', '', date("M",strtotime($EndDate)));
        $EndDate_year = str_replace('"', '', date("y",strtotime($EndDate)));
        $EndDate =  $EndDate_day."-".$EndDate_month."-"."20".$EndDate_year;
      }
      if  (  $TermDate == '0000-00-00') {
        $TermDate = ''; }
      if (  $TermDate <> '') {
        $TermDate_day = str_replace('"', '', date("d",strtotime($TermDate)));
        $TermDate_month = str_replace('"', '', date("M",strtotime($TermDate)));
        $TermDate_year = str_replace('"', '', date("y",strtotime($TermDate)));
        $TermDate = $TermDate_day."-".$TermDate_month."-"."20".$TermDate_year;
      }
            ?>
      <tr class=<?php echo $format?>>
        <td width=45>&nbsp;<a href="CostRequest_view.php?id=<?php echo $ID?>" target="_blank"><?php echo $Prev.$ID?></a></td>
        <td >&nbsp;<?php echo $co_name?></td>
        <td ><?php echo $ItemStatus?></td>
        <td  >&nbsp;<?php echo $PONum?></td>
        <td >&nbsp;<?php echo substr($VendorCircuitID, 0, 25)?></td>
        <td >&nbsp;<?php echo substr($VendorDocNum, 0, 25)?></td>
        <td  >&nbsp;<?php echo substr($Description, 0, 40) ?></td>
        <td >&nbsp;<?php echo $CostType?></td>
        <td  >&nbsp;<?php echo $BillingPeriod?></td>
        <td width="100"><?php echo $StartDate?></td>
        <td width="100"><?php echo $EndDate?></td>
        <td width="100"><?php echo $TermDate?></td>
        <td width="100">
          <?php

          $new_ID = '';
          $TargetTermDate = '';
          $sql = "select ID, TargetTermDate  from tblPCTermReq where PrevCostItemID = '$ID' ";
          //echo $sql."<br>";
          
          $DBT1_last = mysqli_query($insightDBConn, $sql);

          for ( $a = 1; $a <=mysqli_num_rows($DBT1_last); $a++) {
            $DBTrow_last = mysqli_fetch_row($DBT1_last);
            $CT_ID = $DBTrow_last[0] ?? '';
            $TargetTermDate = $DBTrow_last[1];
            if  (  $TargetTermDate == '0000-00-00')
            {
              $TargetTermDate = '';
            }
          
            if (  $TargetTermDate <> '') {
             $TargetTermDate_day = str_replace('"', '', date("d",strtotime($TargetTermDate)));
             $TargetTermDate_month = str_replace('"', '', date("M",strtotime($TargetTermDate)));
             $TargetTermDate_year = str_replace('"', '', date("y",strtotime($TargetTermDate)));
             $TargetTermDate = $TargetTermDate_day."-".$TargetTermDate_month."-"."20".$TargetTermDate_year;
            }
            $link = "$cost_term_root/Fin/online_cost/CT/CostRequest.php";
	          //$link = $insight_root . "/cost-term/CostRequest.php"; php7
            //echo $CT_ID;
            
            if ($CT_ID != '' && $CT_ID > 0) {
              if (strlen((string) $CT_ID) == 1) { $new_ID = "CT0000000".$CT_ID; }
              if (strlen((string) $CT_ID) == 2) { $new_ID = "CT000000".$CT_ID; }
              if (strlen((string) $CT_ID) == 3) { $new_ID = "CT00000".$CT_ID; }
              if (strlen((string) $CT_ID) == 4) { $new_ID = "CT0000".$CT_ID; }
              if (strlen((string) $CT_ID) == 5) { $new_ID = "CT000".$CT_ID; }
              if (strlen((string) $CT_ID) == 6) { $new_ID = "CT00".$CT_ID; }
              if (strlen((string) $CT_ID) == 7) { $new_ID = "CT0".$CT_ID; }
              if (strlen((string) $CT_ID) == 8) { $new_ID = "CT".$CT_ID; }
            }
            ?>
            <a href="<?php echo $link ?>?ID=<?php echo $CT_ID?>" target="_blank"><?php echo $new_ID?></a>
            <?php
          }
          $sql = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
          $DBT1_last = mysqli_query($insightDBConn, $sql);
          $DBTrow_last = mysqli_fetch_row($DBT1_last);
          $CT_count = $DBTrow_last[0] ?? '';

          if ( $CT_count == '0') {

            $sql = "select ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
            $DBT1_last = mysqli_query($insightDBConn, $sql);

            for ( $b = 1; $b <=mysqli_num_rows($DBT1_last); $b++) {

              $DBTrow_last = mysqli_fetch_row($DBT1_last);
              $PR_ID = $DBTrow_last[0] ?? '';
              $TargetTermDate = $DBTrow_last[1];
              
              if  (  $TargetTermDate == '0000-00-00') {
                         $TargetTermDate = '';
              }
              
              if (  $TargetTermDate <> '') {
              $TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
              }
              
              
              if ($PR_ID != '' && $PR_ID > 0) {
                if (strlen((string) $PR_ID) == 1) { $new_ID = "PR0000000".$PR_ID; }
                if (strlen((string) $PR_ID) == 2) { $new_ID = "PR000000".$PR_ID; }
                if (strlen((string) $PR_ID) == 3) { $new_ID = "PR00000".$PR_ID; }
                if (strlen((string) $PR_ID) == 4) { $new_ID = "PR0000".$PR_ID; }
                if (strlen((string) $PR_ID) == 5) { $new_ID = "PR000".$PR_ID; }
                if (strlen((string) $PR_ID) == 6) { $new_ID = "PR00".$PR_ID; }
                if (strlen((string) $PR_ID) == 7) { $new_ID = "PR0".$PR_ID; }
                if (strlen((string) $PR_ID) == 8) { $new_ID = "PR".$PR_ID; }
                $link = "$purchase_request_root/Fin/online_cost/PR/CostRequest_view.php";
                
                //$link = $insight_root . "/purchase-request/CostRequest_view.php"; //php7
                $CT_ID = $PR_ID;
              }
              ?>
              <a href="<?php echo $link ?>?ID=<?php echo $CT_ID?>" target="_blank"><?php echo $new_ID?></a>
              <?php
            }
          }
          ?>
        </td>
        <td width="100">
          <?php
    
          $new_ID = '';
          $TargetTermDate = '';
          $sql = "select ID, TargetTermDate  from tblPCTermReq where PrevCostItemID = '$ID' ";
          //echo $sql."<br>";

          $DBT1_last = mysqli_query($insightDBConn, $sql);
  
          for ( $c = 1; $c <=mysqli_num_rows($DBT1_last); $c++) {
            $DBTrow_last = mysqli_fetch_row($DBT1_last);
            $CT_ID = $DBTrow_last[0] ?? '';
            $TargetTermDate = $DBTrow_last[1] ?? '';
  
            if  (  $TargetTermDate == '0000-00-00') {
               $TargetTermDate = '';
            }
  
            if ($TargetTermDate <> '') {
              $TargetTermDate_day = str_replace('"', '', date("d",strtotime($TargetTermDate)));
              $TargetTermDate_month = str_replace('"', '', date("M",strtotime($TargetTermDate)));
              $TargetTermDate_year = str_replace('"', '', date("y",strtotime($TargetTermDate)));
              $TargetTermDate = $TargetTermDate_day."-".$TargetTermDate_month."-"."20".$TargetTermDate_year;
            }
            $link = "$cost_term_root/Fin/online_cost/CT/CostRequest.php";
            //$link = $insight_root . "/cost-term/CostRequest.php";
    
            echo $TargetTermDate."<br>";
  
          }
  
          $sql = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
          $DBT1_last = mysqli_query($insightDBConn, $sql);
          $DBTrow_last = mysqli_fetch_row($DBT1_last);
          $CT_count = $DBTrow_last[0] ?? '';
  
          if ($CT_count == '0') {
  
            $sql = "select ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
            // echo $sql;
            $DBT1_last = mysqli_query($insightDBConn, $sql);
  
            for ( $d = 1; $d <=mysqli_num_rows($DBT1_last); $d++) {
              $DBTrow_last = mysqli_fetch_row($DBT1_last);
              $PR_ID = $DBTrow_last[0] ?? '';
              $TargetTermDate = $DBTrow_last[1];
  
              if  (  $TargetTermDate == '0000-00-00') {
                $TargetTermDate = '';
              }
  
              if (  $TargetTermDate <> '') {
                $TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
              }
              echo $TargetTermDate."<br>";
            }
          }
          ?>
        </td>
        <td><?php echo $Currency?></td>
        <td><?php echo $NRC_amount_local_curr?></td>
        <td><?php echo $MRC_amount_local_curr?></td>
        <td><?php echo $NRC_amount?></td>
        <td><?php echo $MRC_amount?></td>
        <td><?php echo number_format($Quantity, 4)?></td>
        <td><?php echo number_format($UnitCost, 4)?></td>
        <td><?php echo $SRNum?></td>
		<td><?php echo $USN?></td>
        <td><?php echo $ProjectNum?></td>
        <td ><?php echo $WoNum?></td>
        <td><?php echo $CostCat?></td>
        <td><?php echo $GLCode?></td>
        <td><?php echo $SignedCo?></td>
			</tr>
    <?php
	  }
    ?>
  </table>
