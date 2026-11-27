<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");

global $sql_logger;
// 查询变量
//$ParentObject = $_REQUEST['to'];
$SearchData = array();

  if(isset($_POST['IsSearch']) && $_POST['IsSearch']=='Y') {
    $where='';
    if($_POST['SalesProjectID']!='') {
      $where.="AND s.RFQID='".unformatCode($_POST['SalesProjectID'])."' ";
    }
    if($_POST['SRNum']!='') {
      $where.="AND h.SalesID='".$_POST['SRNum']."' ";
    }
    
    if($_POST['UniversalServiceNumber']!='') {
        $where.="AND s.UniversalServiceNumber='".$_POST['UniversalServiceNumber']."' ";
    }
    
    $filed = 'h.ID, c.CustomerName, s.SignedBDM, h.SalesID, h.Complete, h.MA_Status, h.Appr_Status, h.BUH_Status, h.PROD_MGR_Status, h.CFO_Status, h.CEO_Status, h.OneTimeTC, h.MonthlyTC, (h.OneTimeTC+h.contract_period*h.MonthlyTC) as TotalContractCost, s.UniversalServiceNumber';

	$search_sql = "SELECT ".$filed." FROM tblSale AS s, tblCostAnal_Header AS h, tblCustomer as c 
	WHERE s.ID = h.SalesID AND s.CustomerID=c.ID
	AND h.MA_Status != 'C' ".$where;

    $sql_logger->info("sql: $search_sql");
	
	$SearchData = getQueryResult($search_sql);
	//echo $search_sql;
    
  }

//Copy from MA_details.php
function Get_Overall_MA_Status($Complete, $MA_Status, $Appr_Status, $BUH_Status, $PROD_MGR_Status, $CFO_Status, $CEO_Status){
	if($MA_Status=='A') $status_name=MA_Status('A');
	else if($MA_Status=='C') $status_name=MA_Status('C');
	else if ($Appr_Status=='D' || $BUH_Status=='D' || $PROD_MGR_Status=='D' || $CFO_Status=='D' || $CEO_Status=='D') $status_name=MA_Status('D');
	else if ($Appr_Status=='H' || $BUH_Status=='H' || $PROD_MGR_Status=='H' || $CFO_Status=='H' || $CEO_Status=='H') $status_name=MA_Status('H');
	else if ($Complete=='1' && ($Appr_Status=='W' || $BUH_Status=='W' || $PROD_MGR_Status=='W' || $CFO_Status=='W' || $CEO_Status=='W')) $status_name=MA_Status('W');
	else $status_name="Saved";
	return $status_name;

}

function MA_Status($StatusID){
	if($StatusID=='D') $status_name="Denied";
	else if($StatusID=='H') $status_name="Held";
	else if($StatusID=='A') $status_name="Approved";
	else if($StatusID=='C') $status_name="Cancelled";
	else if($StatusID=='W') $status_name="Awaiting approval";
	
	return $status_name;		
}

?>