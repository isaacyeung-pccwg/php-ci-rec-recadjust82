<?php 
// file holder Kavis task     2014-12-10 Done
$GpsAuth="PCU";

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include($insight_phpInc_path . "/encrypt.inc.php");
include($insight_phpInc_path . "/auth.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include 'public_function.php';
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

include_once('CE_Common.php');

$isSearch = ($_POST['isSearch'] ?? "");
if($isSearch!='Y') {
  die();
}

// 查询条件处理
$whereSql = "1=1 ";
$SignedCo = ($_POST['SignedCo'] ?? "");
if($SignedCo!='') {
  $whereSql.=" and SignedCo='".$SignedCo."'";
}
$ID = ($_POST['ID'] ?? "");
if($ID) {
  $whereSql.=" and pcc.ID='".$ID."'";
}
$VendorType = ($_POST['VendorType'] ?? "");
if($VendorType!='' && $VendorType!='ALL' ) {
  $whereSql.=" and VendorType='".$VendorType."'";
}
$CostType = ($_POST['CostType'] ?? "");
if($CostType!='') {
  $whereSql.=" and CostType='".$CostType."'";
}


$CostCat = ($_POST['CostCat'] ?? "");


if($CostCat!='') {
  $whereSql.=" and CostCat='".$CostCat."'";
}
//

//sample

 $SQL_NEW = mysqli_query($insightDBLink,"SELECT CostType  FROM tblStaffGps WHERE GroupID = 'PCU' and LoginName = '$PHP_AUTH_USER'");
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

 if ($str_cost_type != "'HR'" && $str_cost_type != "ALL") {
 $whereSql .= " AND pcc.CostType in ($str_cost_type) AND (pcc.CostCat != 'CONSULT' or pcc.CostCat is null)";
 }
 
 if ($str_cost_type == "'HR'" ) {
 $whereSql .= " AND (pcc.CostType in ('HR') OR pcc.CostCat = 'CONSULT') ";
 }
 
 if ($str_cost_type == "ALL" ) {
 //$whereSql .= " AND pcc.CostType in ('HR')  ";
 }
 
 }
 } else {
// $query .= " AND tblPCCostItem.CostType = 'SHOW NOTHING'";
 }
 //if (!$is_hr) $query .= " AND (tblPCCostItem.CostCat  IS NULL AND tblPCCostItem.CostCat <> 'CONSULT')";


//

$CostSubcat = ($_POST['CostSubcat'] ?? "");
if($CostSubcat!='') {
  $whereSql.=" and CostSubcat='".$CostSubcat."'";
}
$PONum = ($_POST['PONum'] ?? "");
if($PONum!='') {
  $whereSql.=" and PONum='".$PONum."'";
}
$VendorCode = ($_POST['VendorCode'] ?? "");
if($VendorCode!='') {
  $whereSql.=" and VendorCode='".$VendorCode."'";
}
$SRNum = ($_POST['SRNum'] ?? "");
if($SRNum!='') {
  $prefix = substr($SRNum, 0, 2);
  if(strtolower($prefix)=='sr' ) {
    $SRNum = intval(substr($SRNum, 2));
  }
  $whereSql.=" and SRNum='".$SRNum."'";
}
$USN = ($_POST['USN'] ?? "");
if($USN!='') {
  $whereSql.=" and UniversalServiceNumber='".$USN."'";
}
$GLCode = ($_POST['GLCode'] ?? "");
if($GLCode!='') {
  $whereSql.=" and GLCode='".$GLCode."'";
}
$ProjectNum = ($_POST['ProjectNum'] ?? "");
if($ProjectNum) {
  $whereSql.=" and ProjectNum='".$ProjectNum."'";
}
$VendorCircuitID = ($_POST['VendorCircuitID'] ?? "");
if($VendorCircuitID) {
 // $whereSql.=" and VendorCircuitID='".$VendorCircuitID."'";
 // $whereSql.=" and VendorCircuitID  LIKE '%".$VendorCircuitID."%'";
                              
 $whereSql.=" and  (VendorCircuitID LIKE '%".$VendorCircuitID."%' or VendorDocNum  LIKE '%".$VendorCircuitID."%' ) ";
  
  
}
$WONum = ($_POST['WONum'] ?? "");
if($WONum) {
  $whereSql.=" and  WONum ='".sprintf('%08d',$WONum)."'";
}
$RequestUser = trim($_POST['RequestUser'] ?? "");
if($RequestUser!='') {
  $whereSql.=" and RequestUser='".$RequestUser."'";
}

$active = ($_POST['active'] ?? "");
if($active=='') {
  $ItemStatus = ($_POST['ItemStatus'] ?? "");
  if($ItemStatus!='') {
    if($ItemStatus=='Active') {
      $whereSql.=" and ItemStatus='Active'";
    } else if($ItemStatus=='Inactive') {
      $whereSql.=" and ItemStatus!='Active' ";
    }
    // else ItemStatus is ALL
  }
} else {
  $whereSql=" RequestUser='".$PHP_AUTH_USER."' and ItemStatus not in ('Terminated', 'Void', 'Closed') ";
  
}

$SQL='select DISTINCT pcc.*,co.CoName,log.Description as Remarks, vt.CoName as vtDesc, ct.Description as ctDesc, uom.Description as uomDesc, '.
    ' bp.Description as bpDesc, cc.Description as ccDesc, cs.Description as csDesc, user.StaffNameFirst, user.StaffNameLast, user.StaffNickname, '.
    ' cur.Description as curDesc, gps.Region as Region '.
    ' from tblPCCostItem as pcc '.
    ' left join tblRegisteredCo as co on pcc.SignedCo=co.ID '.
    " left join (select Description, ReferenceID,Action,DocType from tblPCEventLog  where DocType ='Validation' and (Action is null or Action='' ) order by ID desc) as log on pcc.ID=log.ReferenceID ".
    " left join (select EpicorCode, CoName from tblVendor where EpicorCode like 'VN%' and vendor_status='A' ) as vt on vt.EpicorCode=pcc.VendorCode ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostType' and  ActiveFlag=1 ) as ct on ct.CodeValue=pcc.CostType".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 ) as cc on cc.CodeValue=pcc.CostCat".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and  ActiveFlag=1 ) as cs on cs.CodeValue=pcc.CostSubcat".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='UOM' and  ActiveFlag=1 ) as uom on uom.CodeValue=pcc.UOM".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='BillPeriod' and  ActiveFlag=1 ) as bp on bp.CodeValue=pcc.BillingPeriod".
    " left join (select distinct a.CodeValue as CodeValue, b.Description as Description from tblGenericCode a, tblGenericCode b where a.CodeType='CompCurr' ".
         " and b.CodeType='CurrCode' and b.CodeValue=a.CodeValue and a.ActiveFlag=1 and b.ActiveFlag=1 order by CodeValue ) as cur on cur.CodeValue=pcc.Currency ".
    " left join (select LoginName, GroupID, Region from tblStaffGps where GroupID='".$GpsAuth."' ) as gps on pcc.RequestUser=gps.LoginName ".
    ' left join tblStaffInfo as user on pcc.RequestUser=user.LoginName'.
    ' where '.$whereSql.'  group by pcc.ID';

$logger->debug("SQL = $SQL");
	//echo $SQL;

$itemRest=mysqli_query($insightDBLink,$SQL);
$listData = array();
// 读取汇率
$RateArr  = getCurrencyExchange();
while($itemArr=mysqli_fetch_assoc($itemRest)) {
  // 处理用户名的显示
  $itemArr['RequestUserName'] = getUserFullName($itemArr);
  // 处理美元汇率计算
  
  foreach($RateArr as $rate ) {
    if($itemArr['Currency']==$rate['CurrencyFrom'] && $rate['CurrencyTo']=='USD') {
      $itemArr['USDAmount'] =  round(( floatval($itemArr['UnitCost'])* floatval($itemArr['Quantity'])) * floatval($rate['Rate']), 4);
    }
    if($itemArr['USDAmount']=='0' || $itemArr['USDAmount']=='') {
      $itemArr['USDAmount'] = '0.00';
    }
  }
  
  // 处理货币显示
  if($itemArr['Currency']!='') {
    $itemArr['Currency'] = $itemArr['Currency'].' - '.$itemArr['curDesc'];
  }
  $listData[]=$itemArr;
}
// 如果查询到数据，则取出当前用户的 Region
$curLoginRegion = '';
$curUserIsPCB = '';
if(count($listData)>0) {
  $regSql = "select Region from tblStaffGps where LoginName='".$PHP_AUTH_USER."' and GroupID='".$GpsAuth."'";
  $regArr = getQueryResult($regSql);
  if($regArr) {
    $curLoginRegion = $regArr[0][0];
  }
  // 查询当前用户是否属于 PCB 组
  $groupSql = "select GroupID from tblStaffGps where LoginName='".$PHP_AUTH_USER."' and GroupID='PCB' ";
  $groupData = getQueryResult($groupSql);
  if($groupData) {
    $curUserIsPCB = 'Y';
  }
}

$dataList = array();
$dataKey  = array('ID'=>'Cost Item ID','Remarks'=>'Issue description','CoName'=>'Signed Company','vtDesc'=>'Vendor',
    'ctDesc'=>'Cost Type','PONum'=>'PO Number','Description'=>'Description', 'uomDesc'=>'UOM','Currency'=>'Currency',
    'UnitCost'=>'UnitCost','Quantity'=>'Quantity/Contract Period','USDAmount'=>'Total Amount (USD)',
    'StartDate'=>'Start Billing Date','EndDate'=>'Stop Billing Date','WONum'=>'WO Number',
    'VendorCircuitID'=>'Vendor Circuit/Service ID','ItemStatus'=>'Status','RequestUserName'=>'Requester',
    'bpDesc'=>'Billing Type', 'GLCode'=>'GL Account Code',
);
$currencyFieldArr = array('UnitCost','Quantity','USDAmount');
$dateFieldArr = array('StartDate', 'EndDate');

$listLength = array('Remarks'=>'150','CoName'=>'150', 'vtDesc'=>'150', 'ctDesc'=>'120','Description'=>'150',
    'Currency'=>'120', 'UOM'=>'60', 'StartDate'=>'80', 'EndDate'=>'80', 'VendorCircuitID'=>'120');

function getCurrencyExchange() {
  $sql ="select CurrencyFrom, CurrencyTo, Rate from tblExchange where CurrencyTo='USD' order by CurrencyFrom ";
  $resultArr = getQueryResult($sql, 'Y');
  return $resultArr;
}


?>
<html>
  <head>
    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1">
    <link rel="STYLESHEET" type="text/css" href="<?php echo $insight_root?>/mainStyle.css" >
    <script src="<?php echo $insight_root?>/mainFunction.js"></script>
      <script src="costitem.js" />
	<!-- kavis task -->
    <script src="jquery-1.11.1.min.js"></script>
    <script src="ColHeadFixer.js"></script>
    <script>
	$(function() {
		$("#freeze").click(ColHeadFixer.freezableHandler);
	});
	</script>
    <style type="text/css">
      <!--
      body {
        margin-left: 0px;
        margin-top: 0px;
      }
      .style1 {
        color: #ff0000;
        font-weight: bold;
      }
      .style2 {color: #ff0000}
      th { height:30px;}
      th div{ border: solid 0px #ff0000; }
      td { padding-top:5px; padding-bottom:5px; padding-left:2px; padding-right:2px; }
      -->
	table {
		margin: 0;
		padding: 0;
	}
#fixCorner th, #fixCorner td {background-color: #4679b1!important;}
    </style>
  </head>
  <body style="overflow:scroll;">
  <div style="font-size:14px">Enable freeze columns <input type="checkbox" id="freeze" name="myTable" alt="1"/></div>
    <?php 
    echo '<table border=0 cellpadding="0" cellspacing="1" id="myTable">'."\n";
    echo '<tr class="THeader" >'."\n";
    foreach($dataKey as $k=>$v) {
      if(($listLength[$k] ?? "")!='') {
        $colsWidth = 'style="width:'.$listLength[$k].'px;"';
      }
      echo '<th><div '.($colsWidth ?? "").' >'.$v.'</div></th>';
    }
    echo '</tr>'."\n";
    if($listData) {
      $Counter = 0;
      foreach($listData as $row) {
        if( (++$Counter)%2==1 ) {
          $trClass='TEven';
        } else {
          $trClass='TOdd';
        }
        echo '<tr class="'.$trClass.'" >'."\n";
        foreach($dataKey as $k=>$v) {
          if($k=='ID') {
            $actionkey = encryptAction('lock', $row['ID']);
            $EditData = '';
            // 如果访问用户是创建者， 或者是指定的组， 或者用户属于 PCB 组者可以编辑
            if($PHP_AUTH_USER==$row['RequestUser'] || ( $curLoginRegion!='' && $curLoginRegion==$row['Region']) ) 
            {
              if($row['ItemStatus']=='Ordered' && intval($row['ReqDetailID'])==0 ){
                $canEditData='Y';
                $actionkey = encryptAction('unlock',$row['ID']);
              } else {
                $canEditData='Y';
                // 这个情况下，是需要锁定主要内容的
                $nowTime = time();
              }
            } else {
              if($curUserIsPCB=='Y') {
                $canEditData='Y';
              }
            }
            // 结束状态的数据只能查看
            if($row['ItemStatus']=='Terminated') {
              $canEditData='N';
            }

            echo '<td>';
            if( ($canEditData ?? "") =='Y') {
              echo "<a href=\"javascript:openCIWindow('add_new.php?action=edit&actkey=$actionkey&id=".$row['ID']."')\">";
            } else {
              echo '<a href="cost_view.php?id='.$row['ID'].'" target="_blank" >';
            }
            echo 'CI'.sprintf('%08d',$row['ID']);
            echo '</a></td>';
          } else if(in_array($k, $currencyFieldArr)  ) {
            $length = 2;
            if($k=='USDAmount') { $length=4; };
            echo '<td align="right" >'.number_format($row[$k], $length, '.', ',').'&nbsp;</td>';
          } else if(in_array($k, $dateFieldArr)  ) {
            $dateStr = '';
            if($row[$k]!='') {
              $dateStr = date('d-M-Y', strtotime($row[$k]));
            }
            echo '<td align="right" >'.$dateStr.'&nbsp;</td>';
          } else {
            echo '<td>'.$row[$k].'&nbsp;</td>';
          }
//          $kCounter++;
        }
        echo '</tr>'."\n";
      }
    }
    echo '<table>';
    ?>
  </body>
</html>


