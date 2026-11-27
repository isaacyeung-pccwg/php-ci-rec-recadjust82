<?php 
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once(getenv("INSIGHT_CONFIG"));
// include($insight_phpInc_path . "/encrypt.inc.php");
// include($insight_phpInc_path . "/auth.inc.php");
include_once($insight_phpInc_path . "/function.inc.php");
include_once('public_function.php');

include_once('CE_Common.php');

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

//include_once(__DIR__.'/../../TykUtils.php');
include_once(__DIR__.'/../../../../budget-request/Fin/Budget/TykUtils.php');
//require_once __DIR__.'/../../../vendor/autoload.php';
require_once __DIR__.'/../../../../budget-request/vendor/autoload.php';

$action = $_REQUEST['a'];
// 读取 vendor 数据
if($action=='getVendor') {
  validateVendor();
}
// 查询SR Number
if($action=='checkSrNumber') {
  validateSRNumber();
}
// 验证 PO Line 信息
if($action=='validatePoLine') {
  validatePoLine();
}
// 计算 USD 总数
if($action=='saveUSDAmount') {
  saveUSDAmount();
}

// 检查 GL CODE
if($action=='checkGLCode') {
  checkGLCode();
}

if($action=='glauto') {
  getGLAccCodeByAuto();
}

if($action=='glsr') {
  getGLAccCodeBySRNum();
}

if($action=='glusn') {
  getGLAccCodeByUSN();
}

if($action=='getCCC') {
    if ($_GET['signed_co']) {
        getCCC(_get_function('signed_co'));
    }
}

if($action=='getUsn') {
	getUSNBySRNum();
}

if($action=='getSrno') {
	getSRNumByUSN();
}

/** -------------------------------------------------------------------------- */
/**                            业 务 处 理 函 数                               */
/** -------------------------------------------------------------------------- */
function validateVendor() {
  $vendorType = $_REQUEST['VendorType'];
  if($vendorType=='ALL' || $vendorType=='') {
    $sql = "select EpicorCode,CoName,vendor_type as VendorType from tblVendor as VendorType where EpicorCode!='' and vendor_status='A' and vendor_type in (select CodeValue from tblGenericCode where CodeType = 'VendorType' and ActiveFlag = 1)  and EpicorCode like 'VN%' order by CoName ";
  } else {
    $sql = "select EpicorCode,CoName,vendor_type as VendorType from tblVendor as VendorType where EpicorCode!='' and vendor_status='A' and vendor_type='".$vendorType."' and EpicorCode like 'VN%' order by CoName ";
  }
  //$sql="select EpicorCode,CoName from tblVendor where EpicorCode!='' and vendor_status='A' and vendor_type='REACH'";
  // echo $sql; die();
  $resultArr = getQueryResult($sql);
  $jsonStr = '';
  $jsonArr = '';
  if(is_array($resultArr) && count($resultArr)>0 ) {
    foreach($resultArr as $row) {
      // ISO-8859-1 编码转码为 utf-8
      // $row[1] = mb_convert_encoding($row[1],'UTF-8','ISO-8859-1');
      $jsonArr[] = $row[0].'[;]'.$row[1].' ('.$row[0].')'.'[;]'.$row[2];
    }
    echo implode ("{;}",$jsonArr)."|".$sql;
  } else {
    echo '';
  }
}

function validateSRNumber() {
global $insightDBLink;
  $sr = $_REQUEST['srno'];
  // 去除字母和前导零
  $sr = preg_replace("/([^0-9])/", "", $sr);
  $sr = preg_replace("/(^0*)/", "", $sr);
  $sql='select SaleStatusID,CustomerID,LPAD(siteserial,4,0) as siteserial,serviceid, LPAD(serviceserial,2,0) as serviceserial from tblSale where ID='.$sr;
  $result = mysqli_query($insightDBLink,$sql);
  if($result) {
    $row = mysqli_fetch_assoc($result);
    $pccwg_id = ($row['CustomerID'] ?? '').'.'.($row['siteserial'] ?? '').'.'.($row['serviceid'] ?? '').'.'.($row['serviceserial'] ?? '');
    if($row) {
      $statusArr  = array('CA','DG','DR','HP','LD','PP','RL','TM','UP');
      $SaleStatus = $row['SaleStatusID'];
      if(in_array($SaleStatus, $statusArr)) {
        echo 'Inactive;'.$pccwg_id;
        die();
      }
      echo 'Active;'.$pccwg_id;
      die();
    }
    echo 'NotFound::'.addslashes($sql).';';
    die();
  } else {
    echo 'Error::'.addslashes(mysqli_errno($insightDBLink).':'.mysqli_error($insightDBLink).':'.$sql).';';
    die();
  }
}

// 验证 PO Line 基本信息
function validatePoLine() {
//  global $EPI_HOSTNAME,$EPI_USERNAME,$EPI_PASSWORD, $EPI_CONN;
  $signed = $_REQUEST['co'];
  $poNum  = $_REQUEST['po'];
  $id = $_REQUEST['id'];
  $poLine = ($_REQUEST['poLine'] ?? "");
  $curPONum = '';
  // 处理 po number 格式
  $poNum = sprintf('%06d',intval(substr($poNum, -6)));
  
  // 查询 cost item 有了多少记录了
  $hasRecord = array();
  $itemSql = "SELECT DISTINCT POLineNum FROM tblPCCostItem WHERE RIGHT(PONum,6)='".$poNum."' AND SignedCo='".$signed."' AND ItemStatus!='Terminated' ";
  if($id!='') { // 如果是 edit 状态下，则当前的记录的 PO line 也要包含进来 
     $id = intval($id);
     $itemSql .= " and ID!='".$id."' ";
  }
  $poLineArr = getQueryResult($itemSql);
  foreach($poLineArr as $row) {
    $hasRecord[] = $row[0];
  }
  // 查询 数据库名称
  $sql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$signed'";
  $dbArr = getQueryResult($sql);
  if($dbArr) {
    $dbName = $dbArr[0][0];
  }
  $EPI_DB_NAME = "BTN".$dbName;
  // 从 EPI 查询 po line 集合
//  $EPI_CONN=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
  $epiLineArr = array();
  $resultArr  = array();
//  if(@mssql_select_db($EPI_DB_NAME, $EPI_CONN)) {
	$epicorDBConn = connectEpicor($signed);
	if ($epicorDBConn) {
    $sql = "select distinct line,po_key,po_no from pur_list where  void!='V' and po_key='".$poNum."'";
    $epiLineArr = getMsQueryResult($epicorDBConn,$sql);
  }
  if(count($epiLineArr)>0) {
    // 如果有数据，表示po number 是怎正确的，
    foreach($epiLineArr as $row) {
      if($poNum==$row[1]) {
        $curPONum = $row[2];
        $resultArr[] = 'PONUM:'.$row[2];
        break;
      }
    }
    
    foreach( $epiLineArr as $row ) {
      if(in_array($row[0], $hasRecord)) {
        continue;
      }
      $resultArr[] = $row[0];
    }
  } else {
    // 否则 po number 是错误的或是废除的
    echo 'Invalid';
    return;
  }
  if(count($resultArr)>0) {
    // 是可用的
    echo arrayToJson2($resultArr);
  } else {
    // po number 是不可用状态
    echo 'Inactive';
  }
}

// 计算 USD 总数
function saveUSDAmount() {
global $insightDBLink;
  $totalUsd = $_POST['usdTotal'];
  $id = $_POST['ID'];
  if($id!='') {
    $sql = "UPDATE tblPCCostItem SET USDAmount='".$totalUsd."' WHERE ID=".$id;
    $result = mysqli_query($insightDBLink,$sql);
  }
}

// 检查 GL CODE
function checkGLCode() {
//  global $EPI_HOSTNAME,$EPI_USERNAME,$EPI_PASSWORD, $EPI_CONN;
  $glcode = $_REQUEST['code'];
  $signed = $_REQUEST['co'];
  
  $pattern = "/([^0-9A-Za-z])/";
  $glcode = preg_replace($pattern, '', $glcode);
  
  // 从 Mysql 中查询出 EPI 数据库名称
  $dbSql = "SELECT lpad(CoCode, 3, '0') FROM tblRegisteredCo LEFT OUTER JOIN tblCo_Entities ON SignedCO = tblRegisteredCo.ID WHERE ID ='$signed'";
  $dbArr = getQueryResult($dbSql);
  if($dbArr) {
    $dbName = $dbArr[0][0];
  } else {
    return 'ERROR1';
  }
  // 从 EPI 中查询 GLCODE 
  $EPI_DB_NAME = "BTN".$dbName;
//  $EPI_CONN=mssql_connect($EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD);
  $epiLineArr = array();
  $resultArr  = array();
//  if(@mssql_select_db($EPI_DB_NAME, $EPI_CONN)) {
	$epicorDBConn = connectEpicor($signed);
	if ($epicorDBConn) {
    $glSql = " SELECT COUNT(*) FROM glchart WHERE account_code='".$glcode."'";
    $glArr = getMsQueryResult($epicorDBConn,$glSql);
    if($glArr[0][0]>0) {
      echo 'Active';
    } else {
      echo 'Inactive';
    }
    die();
  }
 echo 'ERROR2';
}

function getGLAccCodeByAuto() {
	$bt = $_REQUEST['bt'];
	$ct = $_REQUEST['ct'];
	$cc = $_REQUEST['cc'];
	$cs = $_REQUEST['cs'];
	$co = $_REQUEST['co'];
	$GLCode = "";
	$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref1 = '$bt' AND Ref2 = '$ct' and Ref3 = '$cc' and Ref4 = '$cs' and Ref5 = '$co'";
	$result = getQueryResult($sql);
	foreach ($result as $row)
		$GLCode = $row[0] ?? '';
	if ($GLCode == "") {
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref1 = '$bt' AND Ref2 = '$ct' and Ref3 = '$cc' and Ref4 = '$cs' AND Ref5 = ''";
		$result = getQueryResult($sql);
		foreach ($result as $row)
			$GLCode = $row[0] ?? '';
	}
	if ($GLCode == "") {
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref1 = '$bt' AND Ref2 = '$ct' and Ref3 = '$cc' and Ref4 = '' AND Ref5 = ''";
		$result = getQueryResult($sql);
		foreach ($result as $row)
			$GLCode = $row[0] ?? '';
	}
	if ($GLCode == "") {
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref1 = '$bt' AND Ref2 = '$ct' and Ref3 = '' and Ref4 = '' AND Ref5 = ''";
		$result = getQueryResult($sql);
		foreach ($result as $row)
			$GLCode = $row[0] ?? '';
	}
	if ($GLCode == "") {
		$sql = "SELECT GLCode FROM tblRefGLCode WHERE CodeType = 'CostCat' AND Ref1 = '$bt' AND Ref2 = '' and Ref3 = '' and Ref4 = '' AND Ref5 = ''";
		$result = getQueryResult($sql);
		foreach ($result as $row)
			$GLCode = $row[0] ?? '';
	}
	echo $GLCode;
}

function getGLAccCodeBySRNum() {
	$srno = $_REQUEST['srno'];
	$sql = "SELECT p.ID_for_Epicor FROM tblSale AS s JOIN tblProduct p ON s.ProductID = p.ID WHERE s.ID = '$srno'";
	$glAccCode = "";
	$result = getQueryResult($sql);
	foreach ($result as $row) {
		$segment2 = $row[0] ?? '';
		if ($segment2)
			$glAccCode = "61101-$segment2";
		else
			$glAccCode = "";
	}
	echo $glAccCode;
}

function getGLAccCodeByUSN() {
	$usn = $_REQUEST['usn'];
	$glAccCode = "";
	$subs_id = getBPSubscription($usn);
	if ( !empty($subs_id) ) {
		$prod_cd = getBPEpicorProductCode($subs_id);
		$glAccCode = "61101-$prod_cd";
	}
	echo $glAccCode; 
}

function getCCC($signedCo) {
    $dataArray = [];
    $result = getQueryResult("select CCC,Description from tblCCC where Active_Cost=1 and SignedCo=$signedCo order by CCC ");
    foreach($result as $row) {
        $row[1] = $row[0].' - '.$row[1];
        $dataArray []= $row;
    }
    header('Content-type: application/json');
    echo json_encode($dataArray);
}

function getUSNBySRNum() {
	$srno = $_REQUEST['srno'];
	$sql = "SELECT UniversalServiceNumber FROM tblSale WHERE ID = '$srno'";
	$result = getQueryResult($sql);
	$usn = "";
	foreach ($result as $row)
		$usn = $row[0] ?? '';
	echo $usn;
}

function getSRNumByUSN() {
	$usn = $_REQUEST['usn'];
	$sql = "SELECT Max(ID) AS ID FROM tblSale WHERE UniversalServiceNumber = '$usn'";
	$result = getQueryResult($sql);
	$srno = "";
	foreach ($result as $row)
		$srno = $row[0] ?? '';
	$subs_id = "";
	$prod_cd = "";
	if ( empty($srno) ) {
		$subs_id = getBPSubscription($usn);
		if ( !empty($subs_id) )
			$prod_cd = getBPEpicorProductCode($subs_id);
	}
	echo json_encode([
		"subs_id" => $subs_id,
		"srno" => $srno,
		"prod_cd" => $prod_cd
	]);
//	echo $srno;
}

function getBPSubscription($USNNum) {
	global $logger;
	$logger->debug("Get Subscription : " . $USNNum);
	$response = getTykRes("/billingplatform/subscriptions?usn=$USNNum&sort=desc", null);
	$responseInfo = $response['Info'];
	$jsonBody = json_decode($response['Body']);
	$logger->debug("HTTP Code : ". $responseInfo['http_code']);
	if($responseInfo['http_code'] == 200) {
		if ( !empty($jsonBody->subscriptions) && $jsonBody->count > 0 ) {
			$firstSubscription =  $jsonBody->subscriptions[0];
			return $firstSubscription->subscription_id;
		}
		else
			return "";
	}
	else
		$logger->error("failed to call /billingplatform/subscriptions/$USNNum, code=".$responseInfo['http_code'].", error=". $jsonBody->error);
	return array();
}

function getBPEpicorProductCode($SubscriptionID) {
	global $logger;
	$logger->debug("Get Product Code : " . $SubscriptionID);
	$response = getTykRes("/billingplatform/subscriptions/$SubscriptionID", null);
	$responseInfo = $response['Info'];
	$jsonBody = json_decode($response['Body']);
	$logger->debug("HTTP Code : ". $responseInfo['http_code']);
	$productCode = "";
	if($responseInfo['http_code'] == 200) {
		$products = $jsonBody->account_products;
		$logger->debug("Products : " . json_encode($products));
		foreach ($products as $product) {
			if ( isset($product->rating_method) && $product->rating_method === 'Subscription' ) {
				$productCode = $product->epicor_product_code;
				$logger->debug("Epicor Code : " . $productCode);
				break; // stop at the first match
			}
		}
		return $productCode;
	}
	else
		$logger->error("failed to call /billingplatform/subscriptions/$USNNum, code=".$responseInfo['http_code'].", error=". $jsonBody->error);
	return array();
}
?>