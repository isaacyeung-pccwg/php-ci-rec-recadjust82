<?php 




header("Content-type:TEXT/HTML;charset=UTF-8");
$GpsAuth="PCU";

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
//include_once($_SERVER['DOCUMENT_ROOT'] . '/pctCommon/helper/pct_common_helpers.php');

//include_once(__DIR__.'/../../TykUtils.php');
//require_once __DIR__.'/../../../vendor/autoload.php';
//include_once(__DIR__.'/../../../../budget-request/Fin/Budget/TykUtils.php');
require_once __DIR__.'/../../../../budget-request/vendor/autoload.php';

global $PHP_AUTH_USER;
global $insight_lib_path;
global $insight_helper_path;
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

include_once($insight_phpInc_path . "/encrypt.inc.php");
include_once($insight_phpInc_path . "/auth.inc.php");
include_once($insight_phpInc_path . "/function.inc.php");

include_once('public_function.php');
include("unreceive.php");

include("ReceiveMRC.php");

include_once('CE_Common.php');

$id = $_GET["id"] ?? $_POST["id"] ?? "";
$TermDate_year = $_GET["TermDate_year"] ?? $_POST["TermDate_year"] ?? "";
$TermDate_month = $_GET["TermDate_month"] ?? $_POST["TermDate_month"] ?? "";
$TermDate_day = $_GET["TermDate_day"] ?? $_POST["TermDate_day"] ?? "";
$ID = $_GET["ID"] ?? $_POST["ID"] ?? "";

$action = ($_REQUEST['action'] ?? "");
$dataArr = array();
$GlDisplay = "none";
$jsonBackPOInfoData = "null";

  global $webhynet_email;
	global $intranet_naming;
	global $PHP_AUTH_USER;
	global $BDM_FullName;
	global $server_path;
	$FromTitle="$intranet_naming System";
	$headers=$webhynet_email;
	
	//echo $id;
	
	//new task
	
	$sql = "SELECT a.ID,a.ItemStatus,a.UnitCost,a.Quantity,a.ItemCode,a.StartDate,a.EndDate,a.TermDate,min(b.DateFrom),max(b.DateTo),sum(b.ReceiveQty)
        from tblPCCostItem a, tblPCReceipts b where a.ID = b.CostItemID and a.ItemCode = 'MRC' group by a.ID having a.StartDate != min(b.DateFrom) or a.EndDate != max(b.DateTo) or a.Quantity != sum(b.ReceiveQty)";

//echo $sql;
	 
	 $result_1 = mysqli_query($insightDBLink,$sql);
	 
	// $id_sequence = "(''";
	 
	 $new_task = '';
   	  
    for ( $t = 1; $t <=mysqli_num_rows($result_1); $t++) {
    $DBTrow_1 = mysqli_fetch_row($result_1);
	 $CI_ID = $DBTrow_1[0];
	 
	 if ($CI_ID == $id) {
	 $new_task = 'yes';
	 }
	 
	 //echo "<br>".$ID." ".$Name;
	// $id_sequence = $id_sequence." ,'".$CI_ID."'";
	// echo "<br>".$id_sequence;
	 }
	 
	 
	  $sql = "select count(*) from  tblISMatchCI  where CostItemID  = '$id' and Quantity  > 0";
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $MRC_count = $DBTrow_2[0];
	  //echo $sql."<br>";
	
//PCB

$SQL_co = "SELECT LoginName FROM tblStaffGps WHERE (GroupID = 'PCB' or GroupID = 'PCC') and LoginName = '$PHP_AUTH_USER'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$staff_PCB = $DBTrow[0];

//echo $SQL_co;

if ( $staff_PCB != '') {

$staff_PCB = 'Yes';
//echo $staff_PCB;
}





////sample

 $SQL_NEW = mysqli_query($insightDBLink,"SELECT CostType FROM tblStaffGps WHERE GroupID = 'PCU' and LoginName = '$PHP_AUTH_USER'");
 
 $str_cost_type = mysql_result($SQL_NEW, 0);
 if ($str_cost_type) {
 if (trim($str_cost_type) != "ALL") {
 $lst_cost_type = explode(",", $str_cost_type);
 $str_cost_type = "";
 foreach ($lst_cost_type as $value) {
 $str_cost_type .= "'".trim($value)."',";
 $is_hr = strtoupper(trim($value))=="HR"?true:false;
 }
 $str_cost_type = substr($str_cost_type, 0, -1);


 
 
 }
 
$consult_service = "";
if ($str_cost_type == "'HR'" || $str_cost_type == "ALL") {
 $consult_service = "yes";
 
 }
 } else {

 }


 //echo $consult_service." ".$str_cost_type;

// save data 
$hasError = "";
$SrStatusStr = "";
$PageIsLock = "";
if($_POST['isSubmit'] ?? "") {
  $varVendorType = "'".$_POST['VendorType']."'";
  if($varVendorType=='') {
    $varVendorType = "(select vendor_type from tblVendor where EpicorCode='".$_POST['VendorCode']."' limit 1)";
  }

  $SRNumVal = $_POST['SRNum'][0];
  $SRNumVal = preg_replace("/([^0-9])/", "", $SRNumVal);
  $SRNumVal = preg_replace("/(^0*)/", "", $SRNumVal);

  $sql  = '';
	$paramTypes = "";
	$params = array();
//  $sql .= "SignedCo=".intval($_POST['SignedCo']).",";
	$sql .= "SignedCo=?,";
	$paramTypes .= "i";
	$params[] = intval($_POST['SignedCo']);
//  $sql .= "VendorType=".$varVendorType.",";
	$sql .= "VendorType=?,";
	$paramTypes .= "s";
	if (strlen($varVendorType) > 1 && $varVendorType[0] == "'" && $varVendorType[strlen($varVendorType) - 1] == "'")
		$varVendorType = substr($varVendorType, 1, -1);
	$params[] = $varVendorType;
//  $sql .= "VendorCode='".$_POST['VendorCode']."',";
	$sql .= "VendorCode=?,";
	$paramTypes .= "s";
	$params[] = $_POST['VendorCode'];
//  $sql .= "SRNum='".$SRNumVal."',";
	$sql .= "SRNum=?,";
	$paramTypes .= "s";
	$params[] = $SRNumVal;
	$sql .= "UniversalServiceNumber=?,";
	$paramTypes .= "s";
	$params[] = $_POST['USN'];
//  $sql .= "ProjectNum='".$_POST['ProjectNum']."',";
	$sql .= "ProjectNum=?,";
	$paramTypes .= "s";
	$params[] = $_POST['ProjectNum'];
//  $sql .= "CostType='".$_POST['CostType']."',";
	$sql .= "CostType=?,";
	$paramTypes .= "s";
	$params[] = $_POST['CostType'];
//  $sql .= "CostCat='".$_POST['CostCat']."',";
	$sql .= "CostCat=?,";
	$paramTypes .= "s";
	$params[] = $_POST['CostCat'];
//  $sql .= "CostSubcat='".($_POST['CostSubcat'] ?? "")."',";
	$sql .= "CostSubcat=?,";
	$paramTypes .= "s";
	$params[] = $_POST['CostSubcat'] ?? "";
//  $sql .= "ReachCost='".($_POST['ReachCost'] ?? "")."',";
	$sql .= "ReachCost=?,";
	$paramTypes .= "s";
	$params[] = $_POST['ReachCost'] ?? "";
//  $sql .= "PONum='".$_POST['PONum']."',";
	$sql .= "PONum=?,";
	$paramTypes .= "s";
	$params[] = $_POST['PONum'];
//  $sql .= "POLineNum=".((intval($_POST['POLineNum'])==0)?'null':intval($_POST['POLineNum'])).",";
	$sql .= "POLineNum=".((intval($_POST['POLineNum'])==0)?'null':'?').",";
	if (intval($_POST['POLineNum'])==0) {
	}
	else {
		$paramTypes .= "s";
		$params[] = intval($_POST['POLineNum']);
	}
//  $sql .= "LISPONum='".$_POST['LISPONum']."',";
	$sql .= "LISPONum=?,";
	$paramTypes .= "s";
	$params[] = $_POST['LISPONum'];
//  $sql .= "VendorContact='".$_POST['VendorContact']."',";
	$sql .= "VendorContact=?,";
	$paramTypes .= "s";
	$params[] = $_POST['VendorContact'];
//  $sql .= "Description='".$_POST['Description']."',";
	$sql .= "Description=?,";
	$paramTypes .= "s";
	$params[] = $_POST['Description'];
//  $sql .= "UOM='".$_POST['UOM']."',";
	$sql .= "UOM=?,";
	$paramTypes .= "s";
	$params[] = $_POST['UOM'];
//  $sql .= "Currency='".$_POST['Currency']."',";
	$sql .= "Currency=?,";
	$paramTypes .= "s";
	$params[] = $_POST['Currency'];
//  $sql .= "UnitCost=".floatval($_POST['UnitCost']).",";
	$sql .= "UnitCost=?,";
	$paramTypes .= "d";
	$params[] = floatval($_POST['UnitCost']);
//  $sql .= "Quantity=".floatval($_POST['Quantity']).",";
	$sql .= "Quantity=?,";
	$paramTypes .= "d";
	$params[] = floatval($_POST['Quantity']);
//  $sql .= "USDAmount=".floatval($_POST['USDAmount']).",";
	$sql .= "USDAmount=?,";
	$paramTypes .= "d";
	$params[] = floatval($_POST['USDAmount']);
  if(floatval($_POST['Quantity'])>0) {
    $USDMonthlyCost = (floatval($_POST['USDAmount'])/floatval($_POST['Quantity']));
    $USDMonthlyCost = number_format($USDMonthlyCost, 4, '.', '');
//    $sql .= "USDMonthlyCost='".$USDMonthlyCost."',";
	$sql .= "USDMonthlyCost=?,";
	$paramTypes .= "d";
	$params[] = $USDMonthlyCost;
  }
//  $sql .= "BillingPeriod=".(($_POST['BillingPeriod']=='')?'null':intval($_POST['BillingPeriod'])).",";
	$sql .= "BillingPeriod=".(($_POST['BillingPeriod']=='')?'null':'?').",";
	if ($_POST['BillingPeriod']=='') {
	}
	else {
		$paramTypes .= "i";
		$params[] = intval($_POST['BillingPeriod']);
	}
//  $sql .= "TermNoticeDay=".intval($_POST['TermNoticeDay']).",";
	$sql .= "TermNoticeDay=?,";
	$paramTypes .= "i";
	$params[] = intval($_POST['TermNoticeDay']);
//  $sql .= "PODate=".getGatherDate('PODate').",";
	$sql .= "PODate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('PODate');
//  $sql .= "ReadyDate=".getGatherDate('ReadyDate').",";
	$sql .= "ReadyDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('ReadyDate');
//  $sql .= "StartDate=".getGatherDate('StartDate').",";
	$sql .= "StartDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('StartDate');
  if($_POST['BillingPeriod']=='0') {
//    $sql .= "EndDate=".getGatherDate('StartDate').",";
	$sql .= "EndDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('StartDate');
  } else {
//    $sql .= "EndDate=".getGatherDate('EndDate').",";
	$sql .= "EndDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('EndDate');
  }
//  $sql .= "TermDate=".getGatherDate('TermDate').",";
	$sql .= "TermDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('TermDate');
//  $sql .= "AendAddr='".$_POST['AendAddr']."',";
	$sql .= "AendAddr=?,";
	$paramTypes .= "s";
	$params[] = $_POST['AendAddr'];
//  $sql .= "BendAddr='".$_POST['BendAddr']."',";
	$sql .= "BendAddr=?,";
	$paramTypes .= "s";
	$params[] = $_POST['BendAddr'];
//  $sql .= "GLCode='".$_POST['GLCode'][0]."',";
	$sql .= "GLCode=?,";
	$paramTypes .= "s";
    if ($SRNumVal && intval($SRNumVal) > 0) {
        $params[] = getGLCodeBySRNum($SRNumVal);
	} else if ($_POST['USN'] != "") {
		$params[] = $_POST['GLCode'][0];
    } else {
		$BudgetType = "Opex";
		if ($_POST['BudgetType'] && $_POST['BudgetType'] != "")
			$BudgetType = $_POST['BudgetType'];
		$params[] = getGLCodeByCostTypes(intval($_POST['SignedCo']),$_POST['CostType'],$_POST['CostCat'],$_POST['CostSubcat'],$BudgetType);
    }
//  $sql .= "CCC='".$_POST['CCC']."',";
	$sql .= "CCC=?,";
	$paramTypes .= "s";
	$params[] = $_POST['CCC'];
//  $sql .= "WONum='".$_POST['WONum']."',";
	$sql .= "WONum=?,";
	$paramTypes .= "s";
	$params[] = $_POST['WONum'];
//  $sql .= "PCCWGServiceID='".$_POST['PCCWGServiceID']."',";
	$sql .= "PCCWGServiceID=?,";
	$paramTypes .= "s";
	$params[] = $_POST['PCCWGServiceID'];
//  $sql .= "PopID='".$_POST['PopID']."',";
	$sql .= "PopID=?,";
	$paramTypes .= "s";
	$params[] = $_POST['PopID'];
//  $sql .= "FirstReceiveDate=".getGatherDate('FirstReceiveDate').",";
	$sql .= "FirstReceiveDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('FirstReceiveDate');
//  $sql .= "NextReceiveDate=".getGatherDate('FirstReceiveDate').",";
	$sql .= "NextReceiveDate=?,";
	$paramTypes .= "s";
	$params[] = getGatherDate2('FirstReceiveDate');
//  $sql .= "VendorDocNum='".$_POST['VendorDocNum']."',";
	$sql .= "VendorDocNum=?,";
	$paramTypes .= "s";
	$params[] = $_POST['VendorDocNum'];
//  $sql .= "VendorCircuitID='".$_POST['VendorCircuitID']."',";
	$sql .= "VendorCircuitID=?,";
	$paramTypes .= "s";
	$params[] = $_POST['VendorCircuitID'];
    $sql .= "ModelNum=?,";
    $paramTypes .= "s";
    $params[] = $_POST['ModelNum'];
    $sql .= "PartNum=?,";
    $paramTypes .= "s";
    $params[] = $_POST['PartNum'];
    $sql .= "Make=?,";
    $paramTypes .= "s";
    $params[] = $_POST['Make'];


  // 处理 ItemCode
  $ItemCodeValue = '';
  $CostType = $_POST['CostType'];
  $prefixCostType = strtoupper( substr($CostType,0,3) );
  $UOM = strtoupper($_POST['UOM']);
  if( $UOM=='MM' && ($prefixCostType=='COS' || $prefixCostType=='NET') ) {
    $sql .= "ItemCode='MRC',";
    $ItemCodeValue = 'MRC';
  } else {
    $sql .= "ItemCode='NRC',";
    $ItemCodeValue = 'NRC';
  }

  // 检查提交的状态
  if($_POST['Terminate'] ?? "") {
    $sql .= "ItemStatus='Terminated',";
	//2010-5-15
	//$termDate = getGatherDate('TermDate');
	$TermDate = $TermDate_year."-".$TermDate_month."-".$TermDate_day;
	//echo $TermDate;
	//$vv = unreceive('69623', '$TermDate', '1');
	$vv = unreceive($ID, $TermDate, '1');
	
	//echo $vv."<br>";
	//die();
  } elseif($_POST['Void'] ?? ""){
    $sql .= "ItemStatus='Void',";
  } else {
  // 新增时，状态为 Ordered
    if($action=='') {
      $sql .= "ItemStatus='Ordered',";
    } // $sql .= "ItemStatus='Active',";  // $sql .= "ItemStatus='Updated',";
  }
  
  // 检查记录状态
  if($_POST['ItemStatus']=='Ordered') {
    $sql .= "FirstReceiveQty=0,";
    $sql .= "TotalReceiveQty=0,";
  } else {
  // $sql .= "FirstReceiveQty=".floatval($_POST['FirstReceiveQty']).",";
  // $sql .= "TotalReceiveQty=".floatval($_POST['FirstReceiveQty']).",";
    //$sql .= "FirstReceiveQty=0,";
   // $sql .= "TotalReceiveQty=0,";
  }

//  $sql .= "LastUpdUser='".$PHP_AUTH_USER."',";
	$sql .= "LastUpdUser=?,";
	$paramTypes .= "s";
	$params[] = $PHP_AUTH_USER;
  $sql .= "LastUpdDate='".date('Y-m-d H:i:s')."'";
  


  // 最近操作的数据的ID
  $lastOperateDataId = 0;
  if($action=='edit') {
    $id = intval($_POST['ID']);
//    $sql = "update tblPCCostItem set ".$sql." where ID=".$id;
    $sql = "update tblPCCostItem set ".$sql." where ID=?";
	$paramTypes .= "i";
	$params[] = $id;
    $lastOperateDataId = $id;
  } else {
  // 加入requstUser和CreateUser
//    $sql.=",RequestUser='".$PHP_AUTH_USER."',CreateUser='".$PHP_AUTH_USER."',CreateDate='".date('Y-m-d H:i:s')."'";
	$sql.=",RequestUser=?,CreateUser=?,CreateDate='".date('Y-m-d H:i:s')."'";
	$paramTypes .= "ss";
	$params[] = $PHP_AUTH_USER;
	$params[] = $PHP_AUTH_USER;
    $sql = "insert into tblPCCostItem set ".$sql;
  }
  
   
  
   
  //main echo $sql;
	$stmt = mysqli_prepare($insightDBLink, $sql);
  if (sizeof($params)) {
      mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
  }
	if (mysqli_stmt_execute($stmt)) {
//  if(mysqli_query($insightDBLink,$sql)) {
    if($lastOperateDataId==0) {
      $lastOperateDataId = mysqli_insert_id($insightDBLink);
      $id = $lastOperateDataId;
    }
	 //echo $sql;
   
  
	
	
    // 处理 log 的存储
    saveEventLogData();
    // 处理自动接收
   // autoReceiveData($ItemCodeValue);
	
	 //new module 
	 
	 
	  $sql = "select count(*) from  tblISMatchCI  where CostItemID  = '$id' and Quantity  <> 0";
	  $DBT1_max_id = mysqli_query($insightDBLink,$sql);
      $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
	  $MRC_count = $DBTrow_2[0];
	  
	 // echo $MRC_count."<br>";
	 $sql = "SELECT a.ID,a.ItemStatus,a.UnitCost,a.Quantity,a.ItemCode,a.StartDate,a.EndDate,a.TermDate,min(b.DateFrom),max(b.DateTo),sum(b.ReceiveQty)
        from tblPCCostItem a, tblPCReceipts b where a.ID = b.CostItemID and a.ID = $id and a.ItemCode = 'MRC' group by a.ID having a.StartDate != min(b.DateFrom) or a.EndDate != max(b.DateTo) or a.Quantity != sum(b.ReceiveQty)";

//echo $sql;
	 
	 $result_1 = mysqli_query($insightDBLink,$sql);
	 
	// $id_sequence = "(''";
	 
	 $new_task = '';
   	  
    for ( $t = 1; $t <=mysqli_num_rows($result_1); $t++) {
    $DBTrow_1 = mysqli_fetch_row($result_1);
	 $CI_ID = $DBTrow_1[0];
	 
	 if ($CI_ID == $id) {
	 $new_task = 'yes';
	 }
	 
	 //echo "<br>".$ID." ".$Name;
	// $id_sequence = $id_sequence." ,'".$CI_ID."'";
	// echo "<br>".$id_sequence;
	 }
	 
   
  // if ($Newlogic == 'yes' && ($MRC_count == 0 || $MRC_count == '')) {

   if ( $new_task == 'yes' && ($MRC_count == 0 || $MRC_count == '')) {
   $message = receiveMRC($id);
       $logger->debug("message = $message");
  
   
   }
	//echo "Leeds United".$Newlogic." ".$MRC_count."good";
	
	$sql = "select max(ID)  from  tblPCCostItem ";
	  
	 $DBT1_max_id = mysqli_query($insightDBLink,$sql);
     $DBTrow_12 = mysqli_fetch_row($DBT1_max_id);
	 $new_CI_ID = $DBTrow_12[0];
	
    // 如果新增成功，则关闭窗口
    //echo '<html><body>';
   // echo '<script type="text/javascript">';
   if ($action=='') {
   
   echo "<center>New Cost Item ID ".$new_CI_ID." has been created!<br><br><br><input type='button' value='OK' onClick='javascript:window.close();' class='W100'></centre> ";
   
    die();
	
   } else {
   
   echo "<center>The Cost Item has been updated!<br><br><br><input type='button' value='OK' onClick='javascript:window.close();' class='W100'></centre> ";
   
    die();
   
   }
   // echo 'window.opener = null;';
    //echo 'window.open("","_self");';
    //echo 'window.close()';
	
	// echo '</body></html>';
    //die();
  } else {
  // 如果新增失败，则提示失败
    $hasError = 'Occurrent error';
    echo '<html><body>';
    echo '<!-- '.$sql.' -->';
    echo '<font color=red><b>'.$hasError.'</b></font>';
    echo '</body></html>';
    die();
  }
  // 处理已经输入的数据
  foreach($_POST as $k=>$v) {
    $dataArr[$k] = $v;
  }
} else {
  $logArr = array();
  $dataArr = array();
  if($action=='edit') {
    $sql = "select * from tblPCCostItem where ID=".intval($_GET['id']);
    $dataResult = mysqli_query($insightDBLink,$sql);
    $dataArr=mysqli_fetch_assoc($dataResult);
    // 查询 Req ID
    if($dataArr['ReqDetailID']!='') {
      $prSql = "select ReqID, LineNum from tblPCReqDetail where ID=".$dataArr['ReqDetailID'];
      $prArr = getQueryResult($prSql, 'Y');
      if($prArr) {
        $prArr = $prArr[0];
        $dataArr['PRID'] = 'PR'.sprintf('%08d', $prArr['ReqID']);
        if($prArr['LineNum']) {
          $dataArr['PRID'] .= '-'.$prArr['LineNum'];
        }
      }
    }
	
	//echo $dataArr['ItemCode'];
    // 查询当前用户是否属于 PCB 组
    /*
       $groupSql  = "select GroupID from tblStaffGps where LoginName='".$PHP_AUTH_USER."' and GroupID='PCB' ";
       $groupData = getQueryResult($groupSql);
       if($groupData) {
         $curUserIsPCB = 'Y';
      }
     * 
     */

    // 查询现在的动作方法
    $actkey=$_REQUEST['actkey'];
    $PageIsLock = decryptAction($actkey, $_GET['id']);

    // 读取页面log
    $logSql = "Select log.*,gen.Description as DocTypeDesc, user.StaffNameFirst, user.StaffNameLast, user.StaffNickname from tblPCEventLog as log ".
        "left join tblStaffInfo as user on log.LogUser=user.LoginName ".
        "left join (select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventLogCI') as gen on gen.CodeValue=log.DocType ".
        " where LevelInd='CostItem' and ReferenceID='".$dataArr['ID']."' and (Action is null or Action='' ) ";
    $logResult = mysqli_query($insightDBLink,$logSql);
    while($logRow=mysqli_fetch_assoc($logResult) ) {
      $logRow['LogUserFullName'] = getUserFullName($logRow);
      $logArr[] = $logRow;
    }

  } else {
  // 如果是新增时，
    $dataArr['RequestUser'] = $PHP_AUTH_USER;
  }
  // 读取 request name
  $dataArr['RequestUserName'] = GetStaffName($dataArr['RequestUser']);
  // 读取 Create User Name
  $dataArr['CreateUserName'] = GetStaffName($dataArr['CreateUser'] ?? "");
  // 读取 Last Update User
  $dataArr['LastUpdUserName'] = GetStaffName($dataArr['LastUpdUser'] ?? "");
  // 计算总金额
  $dataArr['TotalAmount'] = floatval($dataArr['UnitCost'] ?? 0) * floatval($dataArr['Quantity'] ?? 0);
  $dataArr['TotalAmount'] = number_format($dataArr['TotalAmount'], 4, '.', ',');
  if(($dataArr['USDAmount'] ?? "")=='') {
    $dataArr['USDAmount'] = '0.00';
  } else {
    $dataArr['USDAmount'] = number_format($dataArr['USDAmount'], 4, '.', ',');
  }
  // 处理 SR 状态
  $resultArr = array();
  if(($dataArr['SRNum'] ?? "")!='') {
    $statusArr = array('CA','DG','DR','HP','LD','PP','RL','TM','UP');
    $sql = "select SaleStatusID from tblSale where ID=".$dataArr['SRNum'];
    $srArr = getQueryResult($sql,'Y');
    if($srArr) {
      $srStatus = ($resultArr[0]['SaleStatusID'] ?? "");
      if(!in_array($srStatus, $statusArr)) {
        $SrStatusStr = 'Active';
      }
    }
  }

  // 处理是否显示 SR 和 GL 查询按钮
  if(($dataArr['SignedCo'] ?? "")!='') {
    $GlDisplay = "inline";
  }

  // 处理 PONumber、PoLine、SignedCo 等正确的状态
  $PoNumPoLineSignedCo = 'Y';
  // 计算描述长度
  $dataArr['DescriptionLength'] = strlen($dataArr['Description'] ?? "");
}

//
//PCC

$SQL_co = "SELECT LoginName FROM tblStaffGps WHERE (GroupID = 'PCC') and LoginName = '$PHP_AUTH_USER'";
$DBT1 = mysqli_query($insightDBLink,$SQL_co);
$DBTrow = mysqli_fetch_row( $DBT1);
$staff_PCC = $DBTrow[0];

//echo $SQL_co;
//echo $dataArr['PRID']."11";

if ( $staff_PCC != '' && ($dataArr['PRID'] ?? "") != '') {

$staff_PCC = 'Yes';
//echo $staff_PCB;
}


//




// start function code
/** 合并日期 */
function getGatherDate($dataName, $setDefault='') {
  $year  = ($_POST[$dataName.'_year'] ?? "");
  $month = ($_POST[$dataName.'_month'] ?? "");
  $day   = ($_POST[$dataName.'_day'] ?? "");
  // 如果需要设置默认值
  if($setDefault=='Y') {
    if($year=='') { $year=date('Y');};
    if($month=='') { $month=date('m');};
    if($day=='') { $day=date('d');};
  }
  if($year=='' || $month == '' || $day=='' ) {
    return "NULL";
  }
 return "'".$year."-".$month."-".$day."'";
}

function getGatherDate2($dataName, $setDefault='') {
  $year  = ($_POST[$dataName.'_year'] ?? "");
  $month = ($_POST[$dataName.'_month'] ?? "");
  $day   = ($_POST[$dataName.'_day'] ?? "");
  // 如果需要设置默认值
  if($setDefault=='Y') {
    if($year=='') { $year=date('Y');};
    if($month=='') { $month=date('m');};
    if($day=='') { $day=date('d');};
  }
  if($year=='' || $month == '' || $day=='' ) {
    return "NULL";
  }
 return $year."-".$month."-".$day;
}

/** 分割日期 */
function splitDate($format, $inDate='') {
  $inDate = ($inDate=='')?date('Y-m-d'):$inDate;
 $dateArr = implode('-', $inDate);
  switch ($format) {
   case 'y':
      return $dateArr[0];
      break;
    case 'm':
      return $dateArr[1];
      break;
    case 'd':
      return $dateArr[2];
     break;
  }
}

// $defSignedCoId=7;


$defSignedCoId = ($dataArr['SignedCo'] ?? "");
function getSignedCompany($htmlOption='') {
global $insightDBLink;
  $sql = "select ID, CoName, Branch from tblRegisteredCo where Active_Purchase=1 order by CoName, Branch asc";
  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $dataArr[]=$row;
  }
  // 如果需要直接输出 option
  if($htmlOption=='Y') {
    global $defSignedCoId;
	
    return createOptionHtml_1($dataArr, $defSignedCoId);
  }
  return $dataArr;
}

// 处理 CostType , $CodeCat为第一条件, CostType and CostCat must have same CodeCat value
$CodeCat = '';
$defCostType = ($dataArr['CostType'] ?? "");
function getCostType($htmlOption='') {
global $insightDBLink;
  global $CodeCat,$defCostType;
  $optionArr = array();
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostType' and  ActiveFlag=1 order by Sequence,Description ";
  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $dataArr[]=$row;
    $optionArr[]=array($row[1],$row[2], 'CodeCat="'.$row[0].'"');
  }
  $CodeCat = $dataArr[0][0];
  if($htmlOption=='Y') {
    return createOptionHtml($optionArr, $defCostType);
  }
  return $dataArr;
}

// 处理 CostCat
$defCostCat = ($dataArr['CostCat'] ?? "");
$jsonCostCatStr = '';
function getCostCat($htmlOption='', $consult_service='') {
global $insightDBLink;
  global $CodeCat, $defCostCat, $jsonCostCatStr, $defCostType;
  global $PHP_AUTH_USER;
 
 ////sample

 $SQL_NEW = mysqli_query($insightDBLink,"SELECT CostType FROM tblStaffGps WHERE GroupID = 'PCU' and LoginName = '$PHP_AUTH_USER'");
 
 $str_cost_type = mysql_result($SQL_NEW, 0);
 if ($str_cost_type) {
 if (trim($str_cost_type) != "ALL") {
 $lst_cost_type = explode(",", $str_cost_type);
 $str_cost_type = "";
 foreach ($lst_cost_type as $value) {
 $str_cost_type .= "'".trim($value)."',";
 $is_hr = strtoupper(trim($value))=="HR"?true:false;
 }
 $str_cost_type = substr($str_cost_type, 0, -1);


 
 
 }
 
if ($str_cost_type == "'HR'" || $str_cost_type == "ALL") {
 $consult_service = "yes";
 
 }
 } else {

 }
//
 
 
  
 // echo $consult_service."vv<br>";
  
  if ( $consult_service != "yes" ){
   $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and CodeValue != 'CONSULT' and  ActiveFlag=1 order by Sequence,Description ";
  
  } else {
  
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 order by Sequence,Description ";
  }
//echo "<br>".$sql;

  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $resultArr[]=$row;
  }

  // 查询当前编辑数据中 CostType 的 CodeCat 值
$CostType_CodeCat = "";
  if($defCostType!='') {
    $CostTypeArr = getCostType();
    foreach($CostTypeArr as $row ) {
      if($row[1]==$defCostType) {
        $CostType_CodeCat = $row[0];
		
        break;
      }
    }
  }
  $jsonCostCatArr = array();
  $curCostCatArr = array();
  foreach($resultArr as $row) {
    if($row[0]==$CostType_CodeCat) {
      $curCostCatArr[]=array($row[1], $row[2]);
	  
    }
    $jsonCostCatArr[$row[0]][]=$row;
	
  }
  // $defCostCat=$curCostCatArr[0][0];
  // 按照 CodeCat 生成 Json 对象
  $jsonCostCat = '';
  foreach($jsonCostCatArr as $k=>$row) {
    $jsonCostCat.='"'.$k.'":';
    $catItem = '';
    $carArr = array();
    foreach($row as $cat ) {
      $carArr[] ='"'.$cat[1].'_,_'.$cat[2].'"';
    }
    $catItem = '['.implode(',', $carArr).'],';
    $jsonCostCat.=$catItem;
  }
  $jsonCostCatStr = '{'.substr($jsonCostCat, 0, -1).'}';
  // 输出 option
  if($htmlOption=='Y') {
    global $defCostType;
    return createOptionHtml($curCostCatArr, $defCostCat);
  }
  return $resultArr;
}
// 先执行一次, 这样能保证在页面前部分中的js 能读取 $jsonCostCatStr
getCostCat();
// 处理 CostSubcat
$defCostSubcat = ($dataArr['CostSubcat'] ?? "");
$jsonCostSubcatStr = '';
function getCostSubcat($htmlOption='') {
global $insightDBLink;
  global $defCostCat,$defCostSubcat, $jsonCostSubcatStr;
  // 如果 CostCat初始值为空, 则需要选择 CostCat 列表中的第一项
  if($defCostCat=='') {
    $costCatArr = getCostCat();
    $defCat = $costCatArr[0][0];
  } else {
    $defCat = $defCostCat;
  }
  // 查询 CostSubcat 值
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and ActiveFlag=1 order by Sequence,Description ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  // 输出 $defCat 值决定的数据
  $CostSubcatArr = array();
  $jsonCostSubcatArr = array();
  foreach($dataArr as $row ) {
    if($row[0] == $defCat) {
      $CostSubcatArr[] = array($row[1], $row[2]);
    }
    $jsonCostSubcatArr[$row[0]][]=$row;
  }

  // 按照 CodeCat字段, 生成 CostSubcat 的 Json 对象
  $jsonCostCat = '';
  foreach($jsonCostSubcatArr as $k=>$row) {
    $jsonCostCat.='"'.$k.'":';
    $catItem = '';
    $carArr = array();
    foreach($row as $cat ) {
      $carArr[] ='"'.$cat[1].'_,_'.$cat[2].'"';
    }
    $catItem = '['.implode(',', $carArr).'],';
    $jsonCostCat.=$catItem;
  }
  $jsonCostSubcatStr = '{'.substr($jsonCostCat, 0, -1).'}';
  if($htmlOption=='Y') {
    global $defCostType;
    return createOptionHtml($CostSubcatArr, $defCostSubcat);
  }
  return $dataArr;
}
// 先执行一次, 这样能保证在页面前部分中的js 能读取 $jsonCostCatStr
getCostSubcat();

// 读取 billingPeriod 数据
$defBillingPeriod =($dataArr['BillingPeriod'] ?? "");
function getBillingPeriod($htmlOption='') {
global $insightDBLink;
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='BillPeriod' and  ActiveFlag=1 order by Sequence,Description ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $resultArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defBillingPeriod;
    $optHtml = createOptionHtml($resultArr, $defBillingPeriod);
    return $optHtml;
  }
  // 如果需要则返回结果集
  return $resultArr;
}

// 处理 ReachCost
$jsonReachCost = '';
$defReachCost = ($dataArr['ReachCost'] ?? "");
function getReachCost($htmlOption='') {
global $insightDBLink;
  global $jsonReachCost,$dataArr;
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='ReachCost' and  ActiveFlag=1 order by Sequence,Description ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $resultArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defReachCost;
    if(($dataArr['VendorType'] ?? "")!="REACH") {
      return;
    }
    return createOptionHtml($resultArr, $defReachCost);
  }
  // 读取json对象
  // $VendorArr = getVendorType();
  $jsonReachCostArr = array('REACH'=>$resultArr);
  $jsonReachCost = optionToJson($jsonReachCostArr);
  // 如果需要则返回结果集
  return $resultArr;
}
// 执行一次，取出$jsonReachCost
getReachCost();

// 处理 UOM
$defUOM = ($dataArr['UOM'] ?? "");
function getUOM($htmlOption='') {
global $insightDBLink;
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='UOM' and ActiveFlag=1 order by Sequence,Description ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defUOM;
    return createOptionHtml($dataArr, $defUOM);
  }
  return $dataArr;
}

// 读取货币, 并处理默认值
$defCurrency = ($dataArr['Currency'] ?? "");
function getCurrency($htmlOption='') {
global $insightDBLink;
// 以后可能会使用
// $sql = "select distinct Currency from tblCountry order by Currency";
  $sql = "select distinct a.CodeValue, b.Description from tblGenericCode a, tblGenericCode b ".
      " where a.CodeType = 'CompCurr' and b.CodeType = 'CurrCode' and b.CodeValue = a.CodeValue ".
      " and a.ActiveFlag=1 and b.ActiveFlag=1 order by  CodeValue";

  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $row[1] = $row[0]." - ".$row[1];
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defCurrency;
    return createOptionHtml($dataArr, $defCurrency);
  }
  return $dataArr;
}

// 处理CCC 并能处理默认值
$defCCC = ($dataArr['CCC'] ?? "");
function getCCC($htmlOption='') {
global $insightDBLink;
  $sql = "select CCC,Description from tblCCC where Active_Cost=1 order by CCC ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $row[1] = $row[0].' - '.$row[1];
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defCCC;
    return createOptionHtml($dataArr, $defCCC);
  }
  return $dataArr;
}

$defVendorType = ($dataArr['VendorType'] ?? "");
function getVendorType($htmlOption='') {
global $insightDBLink;
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='VendorType' and  ActiveFlag=1 order by Description";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}

// 处理 VendorCode
$defVendorCode = ($dataArr['VendorCode'] ?? "");
$groupVendor = array();
function getVendorCode($htmlOption='') {
global $insightDBLink;
global $action;
  global $defVendorType,$defVendorCode,$groupVendor;
  
  $vendorTypeWhere = '';
  $vendorTypeWhere = " and vendor_type in (select CodeValue from tblGenericCode where CodeType = 'VendorType' and ActiveFlag = 1) ";
  $sql = "select EpicorCode,CoName,vendor_type as VendorType from tblVendor where vendor_status in ('A','I') ".$vendorTypeWhere.
      " and EpicorCode like 'VN%' order by CoName ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
  // ISO-8859-1 编码转码为 utf-8
  // $row[1] = mb_convert_encoding($row[1],'UTF-8','ISO-8859-1');
  // 去除带引号和爽引号
    $row[0] = str_replace("\"", '', $row[0]);
    $row[0] = str_replace("\'", '', $row[0]);
    // 去除换行符和转义html特殊字符
    $row[1] = str_replace("\r\n", '', $row[1]);
    $row[1] = str_replace("\n", '', $row[1]);
    $row[1] = str_replace('"', '\\"', $row[1]);
    $row[1] = str_replace("'", "\\'", $row[1]);

    $row[1]=$row[1].' ('.$row[0].')';
    $groupVendor['ALL'][] = $row;
    $groupVendor[$row[2]][] = $row;
    // 读取当前的类别
    if( $action=='edit' && $defVendorType!='' && $row[2]== $defVendorType) {
      $row[2]='VendorType="'.$row[2].'"';
      $resultArr[]=$row;
    } elseif($action=='') {
      $row[2]='VendorType="'.$row[2].'"';
      $resultArr[]=$row;
    }
  }

  if($htmlOption=='Y' && $resultArr ) {
    return createOptionHtml($resultArr, $defVendorCode);
  }
  return $resultArr;
}

// 处理汇率
$jsonCurrencyExchange='';
function getCurrencyExchange() {
  global $jsonCurrencyExchange;
  $sql ="select CurrencyFrom,CurrencyTo,Rate from tblExchange where CurrencyTo='USD' order by CurrencyFrom ";
  $resultArr = getQueryResult($sql);
  $RateArr = array();
  foreach($resultArr as $row) {
    $k = $row[0].'_'.$row[1];
    $RateArr[$k] = $row[2];
  }
  $jsonCurrencyExchange = arrayToJson($RateArr);
}
// 执行函数，读取数据
getCurrencyExchange();

// 处理DocType
function getLogDocType($htmlOption='') {
global $insightDBLink;
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventLogCI' and  ActiveFlag=1 order by Description";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}

// 处理 log 的存储
function saveEventLogData() {
global $insightDBLink;
  global $lastOperateDataId, $PHP_AUTH_USER, $ATTACH_SAVE_PATH;
  global $logger;
  $LogDocType = $_POST['LogDocType'];
  $LogDescription = $_POST['LogDescription'];

  // 修改之前的 log 为old状态
//  $oldSql = "update tblPCEventLog set Action='Old' where ReferenceID='".$lastOperateDataId."' and DocType='Validation' and LevelInd='CostItem' ";
	$oldSql = "update tblPCEventLog set Action='Old' where ReferenceID=? and DocType='Validation' and LevelInd='CostItem' ";
	$oldParamTypes = "s";
	$oldParams[] = $lastOperateDataId;
//  mysqli_query($insightDBLink,$oldSql);
	$oldStmt = mysqli_prepare($insightDBLink, $oldSql);
	mysqli_stmt_bind_param ($oldStmt, $oldParamTypes, ...$oldParams);
	mysqli_stmt_execute($oldStmt);

  $basedir = $ATTACH_SAVE_PATH;

  if(is_array($LogDocType)) {
      
      $maxFilenameLength = 190;
    foreach($LogDocType as $k=>$type) {
    // 目录存在， 并且有文件上传是， 处理上传的附件
      $file_name = $_FILES['uploadfile']['name'][$k] ?? '';
      $originalFile = basename($_FILES['uploadfile']['name'][$k] ?? '');
      
      $info = pathinfo($file_name);
      $name = $info['filename'];   // "this-is-a-very-long-filename..."
      $ext  = isset($info['extension']) ? '.' . $info['extension'] : ''; // ".png"
      
      if (strlen($file_name) > $maxFilenameLength) {
          
          $allowedNameLength = $maxFilenameLength - strlen($ext);
          
          if (mb_strlen($name) > $allowedNameLength) {
              // Option A: Hard cut
              $name = mb_substr($name, 0, $allowedNameLength);
              $logger->debug("Trimmed");
              // Option B: If you want to leave room for a '...' indicator:
              // $name = mb_substr($name, 0, $allowedNameLength - 3) . '...';
          }
          
          // 4. Recombine them
          $file_name = $name . $ext;
          $originalFile = $file_name;
      }
      
      $filename_without_ext = basename($file_name, ".$ext");
      $file_name = str_replace($filename_without_ext, MD5(microtime()), $file_name) . $ext;
      
      $logger->debug("Original File : $originalFile");
      $logger->debug("New File : $file_name");
      if( is_dir($basedir) && $file_name!='' ) {
        $file_path = $basedir.'/'.$file_name;
        // 检查文件是否存在了
        if(is_file($file_path)) {
          $file_path = createNewName($file_path);
          $file_name = substr($file_path, strlen($basedir.'/'));
        }
        // 移动上传文件， 如果不能上传，则不保存附件名称
        if(!move_uploaded_file($_FILES['uploadfile']['tmp_name'][$k] ,$file_path)) {
          $file_name = '';
        }
      }

      $desc = $LogDescription[$k];
      if($type!='' && $desc!='' && $lastOperateDataId>0 ) {
      // 保存log 数据
//        $sql = " insert into tblPCEventLog set LevelInd='CostItem', ReferenceID='".$lastOperateDataId."', LogDate='".date('Y-m-d H:i:s')."', ".
//            "LogUser='".$PHP_AUTH_USER."', DocType='".$type."', Description='".$desc."', Attachment='".$file_name."' ";
		$sql = " insert into tblPCEventLog set LevelInd='CostItem', ReferenceID=?, LogDate='".date('Y-m-d H:i:s')."', LogUser=?, DocType=?, Description=?, Attachment=?, Original_file=? ";
		$paramTypes = "ssssss";
		$params = [];
		$params[] = $lastOperateDataId;
		$params[] = $PHP_AUTH_USER;
		$params[] = $type;
		$params[] = $desc;
		$params[] = $file_name;
		$params[] = $originalFile;
       //echo $sql;
//	    mysqli_query($insightDBLink,$sql);
		$stmt = mysqli_prepare($insightDBLink, $sql);
		mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
		mysqli_stmt_execute($stmt);
      }
    }
  }
}

// 处理自动接收数据
function autoReceiveData($code) {
  global $lastOperateDataId;

  $_REQUEST['action'] = 'one';
  $_REQUEST['ids'] = $lastOperateDataId;
  //include_once 'auto_receive.php';

  /*
  // 使用 fopen 处理
  $auto_url = 'http://'.$_SERVER["SERVER_NAME"].(($_SERVER["SERVER_PORT"]==80)?'':$_SERVER["SERVER_PORT"]);
  $auto_url .= substr($_SERVER["PHP_SELF"], 0, strrpos($_SERVER["PHP_SELF"], '/')).'/auto_receive.php';
  $auto_url .= '?id='.$lastOperateDataId;
  $f = fopen($auto_url, 'r');
  while (!feof($f)) {
    $content .= fread($f, 1024);
  }
  fclose($f);
  */
}

// Edit data
?>
<html>
  <head>
    <link REL="STYLESHEET" TYPE="text/css" href="<?php echo $insight_root?>/mainStyle.css" >
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">

    <script src="<?php echo $insight_root?>/mainFunction.js"></script>
    <script type="text/javascript" src="date_input.js" ></script>
    <script type="text/javascript" src="jquery.js" ></script>
    <script type="text/javascript" src="costitem.js" ></script>
    <!--script type="text/javascript" src="script_ajax.js" ></script-->
	<script type="text/javascript" src="ce_common.js"></script>

    <script type="text/javascript">
	
	function renew_cat_options(k, s) {

            if (!s) s = 0;

            for (var m=s, obj; obj = getObject('CostCategory', m); m++) {

                        clearOptions(obj);

                        obj.options[0] = new Option(' - Please Select - ', '');

                        clearOptions(getObject('CostSubCategory', m));

                        getObject('CostSubCategory', m).options[0] = new Option(' - Please Select - ', '');

                        clearOptions(getObject('Nomenclature', m));                   

                        getObject('Nomenclature', m).options[0] = new Option(' - Please Select - ', ''); 

                        

                        $('cat_name_'+m).innerHTML = 'Item Category';

                        $('subcat_name_'+m).innerHTML = 'Item Sub-Category';              

            }

            if (!k) return false;

            

            xmlhttp = GetXmlHttpObject();

            if (xmlhttp == null) alert ('Your browser does not support real time checking.');

            var url = 'responsexml.php?codecat='+k+'&type=cat&requester='+document.Input.Requester.value; 

            xmlhttp.open('GET', url, false);

            xmlhttp.send(null);

            

            if (xmlhttp.readyState == 4) {

                        xmlDoc = xmlhttp.responseXML;

                        for (var j=s, T_T; T_T = getObject('CostCategory', j); j++) {

                                    for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {

                                                T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, 

                                                            xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);

                                    }

                                    $('cat_name_'+j).innerHTML = 'Item Category' + (i>0?' *':'');

                                    $('subcat_name_'+j).innerHTML = 'Item Sub-Category' + (i>0?' *':'');

                        }

                        return true;

            }           

}


	
	
	
      // 页面输出的 json对象
      var jsonCostCat = <?php  echo $jsonCostCatStr; ?>;
      var jsonCostSubcat = <?php  echo $jsonCostSubcatStr; ?>;
      var jsonReachCost  = <?php  echo $jsonReachCost; ?>;
      var jsonCurrencyExchange = <?php  echo $jsonCurrencyExchange; ?>;

      // 这个地方需要空一行
      var BackPOInfoData = <?php  echo $jsonBackPOInfoData; ?>;

      var PoNumPoLineSignedCo = "<?php  echo $PoNumPoLineSignedCo; ?>";

      var OldCalculateAmount = "";

      $(document).ready(function(){
        // 检查 SR Number
        checkSrNumber();
        // 载入POInfoData对象

        // 记录数据状态, 用于判断是否已经修改
        var unitCost = document.getElementById("UnitCost").value;
        var quantity = document.getElementById("Quantity").value;
        var currency = document.getElementById("Currency").value;
        OldCalculateAmount = unitCost+"|"+quantity+"|"+currency;
        // 计算 USD 结果
        calculateAmount("Y");
        // 检查 SR 状态
        setSrStatusByItemType();
        var cow = $("#SignedCo").attr("clientWidth");
        if(cow>380) { $("#SignedCo").css("width", "380px"); }
        var vtw = $("#VendorType").attr("clientWidth");
        if(vtw>380) { $("#VendorType").css("width", "380px"); }
        var vcw = $("#VendorCode").attr("clientWidth");
        if(vcw>380) { $("#VendorCode").css("width", "380px"); }
        var vccc = $("#CCC").attr("clientWidth");
        if(vccc>380) { $("#CCC").css("width", "380px"); }
        // 有PO的数据的时候， 要锁定四个字段
        LockSomePOField();
        // 查询 MRC 状态
        CurrentCostItemIsMRC();
      });

      function set_wo_name() {
        // do nothing

      }
    </script>
    <style type="text/css">
      <!--
      body {
        margin-left: 0px;
        margin-top: 0px;
      }
      td { height:30px; }
      .inputDateYear { width:55px; }
      .inputDateMonth{ width:50px; }
      .inputDateDay{ width:50px; }
      .bg1{ background-color:#bfdfef; }
      -->
    </style>
  </head>
  <body>
    <input type="hidden" id="_ajaxCallStatus"/>

    <!-- version 0807_2 -->
    <div><font color="red"><?php  echo $hasError;?></font></div>
    <center>
      <form method="post" name="Input" action="add_new.php" onsubmit="return checkForm();" enctype="multipart/form-data" >
	   <input type="hidden" name="staff_PCC" id="staff_PCC" value="<?php  echo $staff_PCC ?>" />
        <input type="hidden" name="isSubmit" value="y" />
        <input type="hidden" name="ID" id="ID" value="<?php  echo ($dataArr['ID'] ?? "");?>" />
		<input type="hidden" name="ItemCode" id="ItemCode" value="<?php  echo ($dataArr['ItemCode'] ?? "");?>" />
		<input type="hidden" name="Newlogic" id="Newlogic" value="<?php  echo $new_task;?>" />
		<input type="hidden" name="MRC_count" id="MRC_count" value="<?php  echo $MRC_count;?>" />
        <input type="hidden" name="action" value="<?php  echo htmlspecialchars($action, ENT_QUOTES,'UTF-8');?>" />
        <input type="hidden" name="ItemStatus" id="ItemStatus" value="<?php  echo ($dataArr['ItemStatus'] ?? ""); ?>" />
		 <input type="hidden" name="consult_service" id="consult_service" value="<?php  echo $consult_service?>" />
        <table width="1000" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="25" class="THeader">Cost Item Audit & Update</td>
          </tr>
          <tr>
            <td class="TContent" align="center" >
              <table width="98%" border="0" >
                <tr>
                  <td>Cost Item ID:</td>
                  <td>
                    <?php   if(($dataArr['ID'] ?? "")!='') { echo 'CI'.sprintf('%08d',($dataArr['ID'] ?? ""));} else { echo '<font color=red>New Cost Item</font>'; }; ?>
                  </td>
                  <td>Create User:</td>
                  <td><?php  echo $dataArr['CreateUserName'];?></td>
                </tr>
                <tr>
                  <td width="15%">Requester:</td>
                  <td width="42%" ><?php  echo ($dataArr['RequestUserName'] ?? "");?></td>
                  <td width="17%" >Create Date:</td>
                  <td width="26%" ><?php  if(($dataArr['CreateDate'] ?? "")!='') { echo date('d-M-Y', strtotime($dataArr['CreateDate'] ?? "")); }; ?></td>
                </tr>
                <tr>
                  <td>Status:</td>
                  <td><?php  echo ($dataArr['ItemStatus'] ?? "");?></td>
                  <td>Last Update User:</td>
                  <td><?php  echo $dataArr['LastUpdUserName'];?></td>
                </tr>
                <tr>
                  <td>PR ID:</td>
                  <td><?php  echo  ($dataArr['PRID'] ?? "");?> <input type="hidden" name="PRID" id="PRID" value="<?php  echo  ($dataArr['PRID'] ?? "");?>" /></td>
                  <td>Last Update Date:</td>
                  <td><?php  if(($dataArr['LastUpdDate'] ?? "")!='') { echo date('d-M-Y', strtotime($dataArr['LastUpdDate'] ?? "")); }; ?></td>
                </tr>
                <tr>
                  <td colspan="4" >
                    <hr>
                  </td>
                </tr>
                <tr>
                  <td>Signed Company<font color="red"> * </font>:</td>
                  <td>
                    <select name="SignedCo" id="SignedCo" onchange="refreshCCCDropdown(); displayGLAccountCode()" >
                      <?php  echo getSignedCompany('Y'); ?>
                    </select>
                  </td>
                  <td>PO Number<font color="red"> * </font>:</td>
                  <td>
                    <input style="float:left;" type="text" name="PONum" id="PONum" value="<?php  echo ($dataArr['PONum'] ?? ""); ?>" />
                    <div style="float:left; margin-left:3px;" id="PONumStatusSpan" status="" ></div>
                  </td>
                </tr>
                <tr>
                  <td>Vendor Type<font color="red"> * </font>:</td>
                  <td>
                    <select name="VendorType" id="VendorType" onchange="changVendorType(this)"  >
                      <?php  echo getVendorType('Y'); ?>
                    </select>
                  </td>
                  <td> PO Line Item Num<font color="red"> * </font>:</td>
                  <td>
                      <input style="float:left;" type="text" name="POLineNum" id="POLineNum" value="<?php echo ($dataArr['POLineNum'] ?? ""); ?>" />
                  </td>
                </tr>
                <tr>
                  <td>Vendor<font color="red"> * </font>:</td>
                  <td>
                    <select name="VendorCode" id="VendorCode" onchange="changedVendorCode(this)" >
                      <?php  echo getVendorCode('Y'); ?>
                    </select>
                  </td>
                  <td>LIS PO Number:</td>
                  <td><input type="text" name="LISPONum" id="LISPONum" value="<?php  echo ($dataArr['LISPONum'] ?? "");?>" /></td>
                </tr>
                <tr>
                  <td>Cost Type<font color="red"> * </font>:</td>
                  <td>
                    <select name="CostType" id="CostType" onchange="changedCostType(this); setSrStatusByItemType(); displayGLAccountCode()" >
                      <?php  echo getCostType('Y'); ?>
                    </select>
                  </td>
                  <td>PO Date:</td>
                  <td>
                    <div id="PODateDiv"><script type="text/javascript">dateInput('PODateDiv','PODate','<?php  echo ($dataArr['PODate'] ?? ""); ?>')</script></div>
                  </td>
                </tr>
                <tr>
                  <td>Item Category:<font color="red"> * </font>:</td>
                  <td>
                    <select name="CostCat" id="CostCat" onchange="changedCostCat(this); displayGLAccountCode()">
                      <?php  echo getCostCat('Y', '$consult_service');  ?>
                    </select>
                  </td>
                  <td>Billing Type:</td>
                  <td>
                  <select name="BillingPeriod" id="BillingPeriod" onchange="changedStartTime(this);" >
                      <?php  echo getBillingPeriod('Y');  ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td>Item Sub-category:<font color="red"> * </font>:</td>
                  <td>
                    <select name="CostSubcat" id="CostSubcat" onchange="displayGLAccountCode()">
                      <?php  echo getCostSubcat('Y'); ?>
                    </select>
                  </td>
                  <td>Termination Notice :</td>
                  <td>
                    <input type="text" name="TermNoticeDay" value="<?php  echo ($dataArr['TermNoticeDay'] ?? "");?>" 
                           id="TermNoticeDay" style="width:50px;" maxlength="4"/> days
                  </td>
                </tr>
                <tr>
                  <td>Reach Cost Type<font color="red" id="ReachCost_Mark" style="display:none"> * </font>:</td>
                  <td>
                    <select name="ReachCost" id="ReachCost" >
                      <?php  echo getReachCost('Y'); ?>
                    </select>
                  </td>
                  <td>Currency<font color="red"> * </font>:</td>
                  <td>
                    <select name="Currency" id="Currency" onchange="calculateAmount()" >
                      <?php  echo getCurrency('Y'); ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td>SR Number<span id="SRNumMark"></span>:</td>
                  <td>
                    <input type="text" name="SRNum[0]" id="SRNum" value="<?php  echo ($dataArr['SRNum'] ?? "");?>" onblur="checkSrNumber()" onchange="getUSN()"/>
                    <span id="SRDisplaySpan2"  style="display:none" >
                      <a href="javascript:void(0);" onclick="openSrWindow('SRNum')" >
                        <img src="search.gif" style="border-width:0px;" />
                      </a>
                    </span>
                    <span id="SRNumChecked" status="<?php  echo $SrStatusStr; ?>" ></span>
                  </td>
                  <td>Unit Price<font color="red"> * </font>:</td>
                  <td>
                    <input type="text" name="UnitCost" id="UnitCost" onkeyup="calculateAmount()"
                           value="<?php  echo ($dataArr['UnitCost'] ?? "");?>" style="width:80px;" /> /
                                       <select name="UOM" id="UOM" onchange="changedStartTime(this);selectedOneOption_UOM('BillingPeriod', '3M');"" >

                      <?php  echo getUOM('Y'); ?>
                    </select>
                  </td>
                </tr>
                <tr>
				  <td>Service ID:</td>
				  <td><input type="text" name="USN" id="USN" value="<?php  echo ($dataArr['UniversalServiceNumber'] ?? "");?>" onchange="getSRNum()"/><a id="CheckEmptySR" style="display: none" href="javascript:checkEmptySR(document.getElementById('USN').value)"><img style="width: 12px; vertical-align:middle; margin-left:5px" src="exam.png"/></a></td>
                </tr>
                <tr>
                  <td>Project Number:</td>
                  <td><input type="text" name="ProjectNum" id="ProjectNum" value="<?php  echo ($dataArr['ProjectNum'] ?? "");?>" /></td>
                  <td>Quantity / Contract <br />Period<font color="red"> * </font>:</td>
                  <td><input type="text" name="Quantity" id="Quantity" value="<?php  echo ($dataArr['Quantity'] ?? "");?>" 
                             onkeyup="calculateAmount();changedStartTime(this);" /></td>
                </tr>
                <tr>
                  <td>GL Account Code:</td>
                  <td>
                      <input type="text" name="GLCode[0]" id="GLCode" readonly value="<?php echo ($dataArr['GLCode'] ?? "");?>" />
                      <span id="GLDisplaySpan" style="display:<?php  echo $GlDisplay; ?>; ">
                  </td>
                  <td>Total Amount:</td>
                  <td><span id="TotalAmount" style="font-size:14px;" ><?php  echo $dataArr['TotalAmount']; ?></span></td>
                </tr>
                <tr>
                  <td>CCC:</td>
                  <td>
                    <select name="CCC" id="CCC" >
                      <?php  echo getCCC('Y'); ?>
                    </select>
                  </td>
                  <td>Total Amount (USD):</td>
                  <td>
                    <input type="hidden" name="USDAmount" id="USDAmount" value="<?php  echo $dataArr['USDAmount']; ?>" >
                    <span id="USDAmountDsp" style="font-size:14px;" ><?php  echo $dataArr['USDAmount']; ?></span>
                  </td>
                </tr>
                <tr>
                  <td>WO Number:</td>
                  <td>
                    <input type="text" name="WONum" id="WONum" value="<?php  echo ($dataArr['WONum'] ?? "");?>"
                           maxlength="8" onblur="checkWONum()" onfocus="keydownWONum()" />
                  </td>
                  <td>Vendor Contact Name:</td>
                  <td><input type="text" name="VendorContact" id="VendorContact" value="<?php  echo ($dataArr['VendorContact'] ?? "");?>" /></td>
                </tr>
                <tr>
                  <td rowspan="2">Description<font color="red"> * </font>:</td>
                  <td rowspan="2" >
                    <textarea name="Description" id="Description" style="width:250px;height:55px;"
                              onkeydown="countStrByte(this, 255,'messageBack')" onkeyup="countStrByte(this, 255, 'messageBack')"
                              onchange="countStrByte(this, 255,'messageBack')" ><?php  echo ($dataArr['Description'] ?? ""); ?></textarea><br>
                    <span id="messageBack" ><?php  echo $dataArr['DescriptionLength'];?> / 255</span>
                  </td>
                  <td>Actual Handover Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="ReadyDateDiv"><script type="text/javascript">dateInput('ReadyDateDiv','ReadyDate:changedHandoverTime','<?php  echo ($dataArr['ReadyDate'] ?? ""); ?>')</script></div>
                  </td>
                </tr>
                <tr>
                  <td>Billing Start Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="StartDateDiv"><script type="text/javascript">dateInput('StartDateDiv','StartDate:changedStartTime','<?php  echo ($dataArr['StartDate'] ?? ""); ?>')</script></div>
                  </td>
                </tr>
                <tr>
                  <td>A end Address:</td>
                  <td><input type="text" name="AendAddr" id="AendAddr" value="<?php  echo ($dataArr['AendAddr'] ?? "");?>" style="width:300px;" maxlength="100" /></td>
                  <td>Billing Stop Date<font color="red"> * </font>:</td>
                  <td>
                    <div id="EndDateDiv"><script type="text/javascript">dateInput('EndDateDiv','EndDate:changedEndTime','<?php  echo ($dataArr['EndDate'] ?? ""); ?>')</script></div>
                  </td>
                </tr>
                <tr>
                  <td>B end Address:</td>
                  <td><input type="text" name="BendAddr" id="BendAddr" value="<?php  echo ($dataArr['BendAddr'] ?? "");?>"  style="width:300px;" maxlength="100" /></td>
                  <td>Actual Termination Date:</td>
                  <td>
                    <div id="TermDateDiv"><script type="text/javascript">dateInput('TermDateDiv','TermDate','<?php  echo ($dataArr['TermDate'] ?? ""); ?>')</script></div>
                  </td>
                </tr>
                <tr>
                  <td>PCCWG Service ID<font color="red" id="PCCWGServiceID_Mark" style="display:none" > * </font>:</td>
                  <td><input type="text" name="PCCWGServiceID" id="PCCWGServiceID" value="<?php  echo ($dataArr['PCCWGServiceID'] ?? "");?>" /></td>
                  <td>Vendor Order Number:</td>
                  <td><input type="text" name="VendorDocNum" id="VendorDocNum" value="<?php  echo ($dataArr['VendorDocNum'] ?? "");?>" /></td>
                </tr>
                <tr>
                  <td>PopID</td>
                  <td><input type="text" name="PopID" id="PopID" value="<?php  echo ($dataArr['PopID'] ?? ""); ?>" /></td>
                  <td>Vendor Circuit ID<font color="red" id="VendorCircuitID_Mark" style="display:none" > * </font>:</td>
                  <td><input type="text" name="VendorCircuitID" id="VendorCircuitID" value="<?php  echo ($dataArr['VendorCircuitID'] ?? "");?>" /></td>
                </tr>
                  <tr>
                      <td>Part Number:</td>
                      <td><input type="text" name="PartNum" id="PartNum"
                                 value="<?php echo($dataArr['PartNum'] ?? ""); ?>"/></td>
                      <td>Receive Date<font color="red"> * </font>:</td><!-- FirstReceiveDate and TotalReceiveDate  -->
                      <td>
                          <div id="FirstReceiveDateDiv"><script type="text/javascript">dateInput('FirstReceiveDateDiv', 'FirstReceiveDate', '<?php  echo($dataArr['FirstReceiveDate'] ?? ""); ?>')</script></div>
                      </td>
                  </tr>
                  <tr>
                      <td>Model Number:</td>
                      <td><input type="text" name="ModelNum" id="ModelNum"
                                 value="<?php echo($dataArr['ModelNum'] ?? ""); ?>"/></td>
                      <td>Make:</td>
                      <td><input type="text" name="Make" id="Make" value="<?php echo($dataArr['Make'] ?? ""); ?>"/></td>
                      </td>
                  </tr>
                  <tr>
                      <td>Budget Type:</td>
                      <td colspan="3"><input type="hidden" name="BudgetType" id="BudgetType" value="<?php echo($dataArr['BudgetType'] ?? ""); ?>"/><input type="text" readonly value="<?php echo($dataArr['BudgetType'] ?? ""); ?>"/></td>
                  </tr>
                  <tr>
                  <td colspan="4">
                    <table border=0 cellpadding="0" cellspacing="1" class=table  width="100%">
                      <tr class='THeader'>
                        <td height="23" colspan="7" align=left  valing="top"><strong>Cost Item Event Log</strong></td>
                      </tr>
                      <tr bgcolor="#999999" >
                        <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Type</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Details</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">File Attachment</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create Date</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create User</font></strong></div></td>
                      </tr>
                      <?php 
                      if($logArr) {
                        $logCount = 1;
                        foreach($logArr as $row) {
                          $className = ($logCount%2==1)?"TOdd":"TEven";
                          ?>
                      <tr  class="<?php  echo $className; ?>" >
                        <td height="23" align=left  valing="top"><div align="center"><?php  echo $logCount++; ?></div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo ($row['DocTypeDesc']=='')?$row['DocType']:$row['DocTypeDesc']; ?></div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo $row['Description'] ?> </div></td>
                        <?php if ( !isset($row['Original_file']) ) { ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['Attachment']!='') { echo '<a href="javascript:openWindowForAttachment(\''.getFileLoc($row['Attachment']).'\')">'.substr($row['Attachment'], (strrpos($row['Attachment'], '/')+1) ).'</a>'; } ?></div></td>
                        <?php } else { ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['Attachment']!='') { echo '<a href="javascript:openWindowForAttachment(\''.getOriginalFileLoc($row['Attachment'],$row['Original_file']).'\')">'.$row['Original_file'].'</a>'; } ?></div></td>
                        <?php } ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['LogDate']!='') { echo date('d-M-Y', strtotime($row['LogDate'])); }; ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo $row['LogUserFullName'] ?> </div></td>
                      </tr>
                        <?php  } } ?>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td colspan="4">
                    <table cellpadding="0" cellspacing="0" border="1" id="EventLogItemTable" >
                      <tr class='THeader' >
                        <td colspan="2" >Cost Item Log/Supporting </td>
                      </tr>
                      <tr class="eventLogItem1" >
                        <td>Event/Doc Type</td>
                        <td>
                          <select name="LogDocType[]" >
                            <?php  echo getLogDocType('Y') ?>
                          </select>
                        </td>
                      </tr>
                      <tr class="eventLogItem2">
                        <td>Event/Doc Details</td>
                        <td><textarea name="LogDescription[]" cols="55" rows="3" ></textarea> </td>
                      </tr>
                      <tr class="eventLogItem3" >
                        <td>File Attachment</td>
                        <td>
                          <input type="file" name="uploadfile[]" >
                        </td>
                      </tr>
                    </table>
					
                    <input type="hidden" class="LogDocTypeClass" name="LogDocType[]" value="" />
                    <input type="hidden" class="LogDescriptionClass" name="LogDescription[]" value="" />
					
                    <input type="button" value="Add One Item" onclick="eventLogItemAdd()" />
					   
                  </td>
                </tr>
                <tr>
                  <td colspan="4" align="center">
                    <br><br>
                    <input type="submit" name="Save" value=" Save "  />&nbsp;&nbsp;
                    <?php   if(($dataArr['ID'] ?? "") !='' && ($dataArr['ItemStatus']=='Ordered'|| $dataArr['ItemStatus']=='Active') && $staff_PCC  != 'Yes' ) { ?>
                    <input type="submit" name="Terminate" value=" Terminate "  />&nbsp;&nbsp;
                  
                    <?php  } ?>
					 <?php   					 
					 
					 if(($dataArr['ReqDetailID'] ?? "") == '' && $staff_PCB == 'Yes' && (($dataArr['ItemStatus'] ?? "")=='Ordered'|| ($dataArr['ItemStatus'] ?? "")=='Active') ) { ?>
                    <input type="submit" name="Void" value=" Void "  />&nbsp;&nbsp;
                  
                    <?php  } ?>
					
                    <input type="button" value="Exit " onclick="backToList()" >
                    <br>&nbsp;<br><br>&nbsp;<br>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </form>
    </center>
    <script type="text/javascript">
      // 设置
      var PageIsLock = "<?php  echo $PageIsLock; ?>";
      var IsNewItem = "<?php  echo ($dataArr['ID'] ?? ""); ?>";
      
      var readOnlyFields = Array("SignedCo","PONum","VendorType","POLineNum","VendorCode","LISPONum",
      "BillingPeriod","TermNoticeDay","Currency","UnitCost","UOM","Quantity", "GLCode","CCC",
      "PODate_year","PODate_month","PODate_day","ReadyDate_year","ReadyDate_month","ReadyDate_day","StartDate_year",
      "StartDate_month","StartDate_day","EndDate_year","EndDate_month","EndDate_day",
     "FirstReceiveDate_year","FirstReceiveDate_month","FirstReceiveDate_day"
    );
    
    if(PageIsLock!="unlock" && IsNewItem!="" ){
      setObjectReadonly(readOnlyFields);
    }

<?php  
foreach($groupVendor as $gk=>$group ) {
  $josonVendorName = 'var vendor_'.$gk.'= {"'.$gk.'":[';
  foreach($group as $row) {
    $josonVendorName .='"'.$row[0].'_,_'.$row[1].'_,_'.$row[2].'",';
  }
  if(substr($josonVendorName, -1)==',') {
    $josonVendorName = substr($josonVendorName, 0, (strlen($josonVendorName)-1) );
  }
  $josonVendorName .="]};";
  echo "\n";
  echo $josonVendorName;
  echo "\n";
}
?>
      refreshCCCDropdown("<?php echo $defCCC;?>");
    </script>
  </body>
</html>