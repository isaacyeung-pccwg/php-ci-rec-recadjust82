<?php

//echo $Action;UOM

//task 11767 file holder 07/10/2011 Peter Choy
//task 11767 file holder 2014/08/15 Alvin Leung
//File holder for task 31934 file holder 2015/10/02 Joseph
//Additional search criteria for task 55833 2020/04/14 Prashidha Shrestha
//PHP Update Felix 2020/02/03 Felix Chan

$GpsAuth = 'PCEA';
$Action = $_GET['Action'] ?? "";

if(!($Action == "" || $Action == "Renew" || $Action == "getID" || $Action == "getID")){ //$Action
  header('HTTP/1.1 400 Bad Request', true, 400);
  die();
}

if ($Action == 'Renew') {
	$GpsAuth = 'PCC';
}

//include_once(getenv("INSIGHT_CONFIG"));
//include_once($insight_phpInc_path . "/encrypt.inc.php");
//include_once($insight_phpInc_path . "/auth.inc.php");
//include_once($insight_phpInc_path . "/function.inc.php");
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");


$dataArr = array();

//session_start();

//$ID = $_GET["id"];

//$_SESSION["ID_1"] = $ID;


global $insightDBConn;

$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
	$purchase_type[] = $value;
}

$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
	$vendor_type_list[] = $value;
}

//$action = $_REQUEST['action'];
//$dataArr = array();
//$action = $_REQUEST['action'];
$action = (array_key_exists('action', $_REQUEST) ? $_REQUEST['action'] : "");
$dataArr = array();


function createOptionHtml($optArr, $sel)
{
	$html = '';
	foreach ($optArr as $row) {
		$selected = ($sel == $row[0]) ? 'selected' : '';
		if ($row[1] == '') {
			$row[1] = $row[0];
    }
    if(!array_key_exists(2, $row)){ $row[2] = "";} ;
		$html.='<option value="'.$row[0].'" '.$row[2].' '.$selected.'  >'.$row[1].'</option>';
	}
	return $html;
}

// $defSignedCoId=7;
//$defSignedCoId = $dataArr['SignedCo'];
function getSignedCompany($htmlOption = '')
{
	
	$dataArr = [];
	global $insightDBConn;
	$sql = "select ID, CoName from tblRegisteredCo where Active_Purchase=1 ";
	$coResult = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($coResult)) {
		$dataArr[] = $row;
	}
	// 如果需要直接输出 option
	if ($htmlOption == 'Y') {
		global $defSignedCoId;
		return createOptionHtml($dataArr, $defSignedCoId);
	}
	return $dataArr;
}

// 处理 CostType , $CodeCat为第一条件, CostType and CostCat must have same CodeCat value
//$CodeCat = '';
//$defCostType = $dataArr['CostType'];
function getCostType($htmlOption = '')
{
	$dataArr = [];
	global $CodeCat, $defCostType, $insightDBConn;
	$optionArr = array();
	$sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostType' and  ActiveFlag=1 order by sequence, Description, CodeValue";
	$coResult = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($coResult)) {
		$dataArr[] = $row;
		$optionArr[] = array($row[1], $row[2], 'CodeCat="' . $row[0] . '"');
	}
	$CodeCat = $dataArr[0][0];
	if ($htmlOption == 'Y') {
		return createOptionHtml($optionArr, $defCostType);
	}
	return $dataArr;
}

// 处理 CostCat
//$defCostCat = $dataArr['CostCat'];
$jsonCostCatStr = '';
function getCostCat($htmlOption = '')
{
	$dataArr = [];
	global $CodeCat, $defCostCat, $jsonCostCatStr, $insightDBConn;
	$sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 ";
	$coResult = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($coResult)) {
		$dataArr[] = $row;
  }
  
	// 根据 $CodeCat 选择 CostCat
	$jsonCostCatArr = array();
  $curCostCatArr = array();
  
	foreach ($dataArr as $row) {
		if ($row[0] == $CodeCat) {
			$curCostCatArr[] = array($row[1], $row[2]);
		}
		$jsonCostCatArr[$row[0]][] = $row;
	}
	// $defCostCat=$curCostCatArr[0][0];
	// 按照 CodeCat 生成 Json 对象
	$jsonCostCat = '';
	foreach ($jsonCostCatArr as $k => $row) {
		$jsonCostCat .= '"' . $k . '":';
		$catItem = '';
    $carArr = array();
		foreach ($row as $cat) {
      $carArr[] = '"' . $cat[1] . '_,_' . $cat[2] . '"';
    }

		$catItem = '[' . implode(',', $carArr) . '],';
		$jsonCostCat .= $catItem;
	}
	$jsonCostCatStr = '{' . substr($jsonCostCat, 0, -1) . '}';
	// 输出 option
	if ($htmlOption == 'Y') {
		global $defCostType;
		return createOptionHtml($curCostCatArr, $defCostCat);
	}
	return $dataArr;
}

// 先执行一次, 这样能保证在页面前部分中的js 能读取 $jsonCostCatStr
getCostCat();
// 处理 CostSubcat
//$defCostSubcat = $dataArr['CostSubcat'];
$jsonCostSubcatStr = '';
function getCostSubcat($htmlOption = '')
{
	$dataArr = [];
	global $defCostCat, $defCostSubcat, $jsonCostSubcatStr, $insightDBConn;
	// 如果 CostCat初始值为空, 则需要选择 CostCat 列表中的第一项
	if ($defCostCat == '') {
		$costCatArr = getCostCat();
		$defCat = $costCatArr[0][0];
	} else {
		$defCat = $defCostCat;
	}
	// 查询 CostSubcat 值
	$sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and ActiveFlag=1 ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
  }
  
	// 输出 $defCat 值决定的数据
	$CostSubcatArr = array();
	$jsonCostSubcatArr = array();
	foreach ($dataArr as $row) {
		if ($row[0] == $defCat) {
			$CostSubcatArr[] = array($row[1], $row[2]);
		}
		$jsonCostSubcatArr[$row[0]][] = $row;
	}
	
	// 按照 CodeCat字段, 生成 CostSubcat 的 Json 对象
	$jsonCostCat = '';
	foreach ($jsonCostSubcatArr as $k => $row) {
		$jsonCostCat .= '"' . $k . '":';
		$catItem = '';
		$carArr = array();
		foreach ($row as $cat) {
			$carArr[] = '"' . $cat[1] . '_,_' . $cat[2] . '"';
		}
		$catItem = '[' . implode(',', $carArr) . '],';
		$jsonCostCat .= $catItem;
	}
	$jsonCostSubcatStr = '{' . substr($jsonCostCat, 0, -1) . '}';
	if ($htmlOption == 'Y') {
		global $defCostType;
		return createOptionHtml($CostSubcatArr, $defCostSubcat);
	}
	return $dataArr;
}

// 先执行一次, 这样能保证在页面前部分中的js 能读取 $jsonCostCatStr
getCostSubcat();


// 处理 ReachCost
//$defReachCost = $dataArr['ReachCost'];
function getReachCost($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select CodeValue, Description from tblGenericCode where CodeType='ReachCost' and  ActiveFlag=1 ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defReachCost;
		return createOptionHtml($dataArr, $defReachCost);
	}
	return $dataArr;
}

// 处理 UOM
//$defUOM = $dataArr['UOM'];
function getUOM($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select CodeValue, Description from tblGenericCode where CodeType='UOM' ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defUOM;
		return createOptionHtml($dataArr, $defUOM);
	}
	return $dataArr;
}


// 读取货币, 并处理默认值
//$defCurrency = $dataArr['Currency'];
function getCurrency($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select distinct Currency from tblCountry order by Currency";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defCurrency;
		return createOptionHtml($dataArr, $defCurrency);
	}
	return $dataArr;
}

// 处理CCC 并能处理默认值
//$defCCC = $dataArr['CCC'];
function getCCC($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select ID,CCC from tblCCC where Active=1";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defCCC;
		return createOptionHtml($dataArr, $defCCC);
	}
	return $dataArr;
}

//$defVendorType = $dataArr['VendorType'];
function getVendorType($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select CodeValue, Description from tblGenericCode where CodeType='VendorType' and  ActiveFlag=1 ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defVendorType;
		return createOptionHtml($dataArr, $defVendorType);
	}
	return $dataArr;
}

// 处理
//$defVendorCode = $dataArr['VendorCode'];
function getVendorCode($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = "select EpicorCode,CoName from tblVendor where EpicorCode!='' and vendor_status='A' ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	if ($htmlOption == 'Y') {
		global $defVendorCode;
		return createOptionHtml($dataArr, $defVendorCode);
	}
	return $dataArr;
}


//Sales Region
//$defRegionName = $dataArr['RegionName'];
function getRegionName($htmlOption = '')
{
	$dataArr = [];
	global $insightDBConn;
	$sql = " SELECT id,RegionName from tblStaffRegion where RegionName<>'' order by sequence, RegionName ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	
	if ($htmlOption == 'Y') {
		global $defRegionName;
		return createOptionHtml($dataArr, $defRegionName);
	}
	return $dataArr;
}

$query = mysqli_query($insightDBConn, "SELECT DISTINCT GroupID, tblStaffGps.LoginName as value,
CASE WHEN Staffnickname = ''
THEN concat( StaffNameLast, ', ', StaffNameFirst ) 
ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname ) 
END AS name
FROM tblStaffGps
LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
ORDER BY name ASC");
while ($value = mysqli_fetch_array($query)) {
	$name_list[$value['GroupID']][] = $value;
}

$sql = mysqli_query($insightDBConn, "SELECT c.id, rs.RegionName as regionName
					 FROM tblStaffRegion rs, tblPCCostItem c
					 INNER JOIN tblSale s ON s.id = c.id		
					INNER JOIN tblReportingLevel rl on rl.LoginName = s.SignedBDM AND rl.StaffRegionID ='regionName'
					where rs.RegionName <> '' 
					ORDER BY rs.Sequence, rs.RegionName ");
//$result = mysqli_query($sql);
while ($value = mysqli_fetch_array($sql)) {
	$data_list[$value['RegionName']][] = $value;
}
$my_csrf_token = csrfToken();

?>

<HTML>
<HEAD>
  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
  <!--<LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">-->

  <script src="Lib/jquery/mainFunction.js"></script>
  <script type="text/javascript" src="date_input.js"></script>
  <link href="jquery-ui.css" rel="stylesheet" type="text/css"/>


  <script>
    //Added Loading Joseph
    function eShow(eid) {
      document.getElementById(eid).style.display = "inline";
    }

    function eHide(eid) {
      document.getElementById(eid).style.display = 'none'
    }
  </script>

  <script>
    var banners = new Array(5);

    for (var i = 0; i < banners.length; i++) {
      banners[i] = new Array(2);
    }
    
    <?php
    // array for vendor type and vendor name
    
    
    $sql = "SELECT CodeValue FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
    $result = mysqli_query($insightDBConn, $sql);
    for ( $i = 1; $i <= mysqli_num_rows($result); $i++) {
    $DBTrow = mysqli_fetch_row($result);
    $value = $DBTrow[0];
    
    
    $SQL = "select CoName, EpicorCode from tblVendor where vendor_type = '$value' and CoName is not null and EpicorCode is not null and vendor_status = 'A' order by CoName asc";
    $res = mysqli_query($insightDBConn, $SQL);
    
    
    for ( $t = 1; $t <= mysqli_num_rows($res); $t++) {
    $DBTrow_vv = mysqli_fetch_row($res);
    $CoName = $DBTrow_vv[0];
    $EpicorCode = $DBTrow_vv[1];
    $CoName = $CoName . " " . $EpicorCode;
    $s = "'";
    ?>
    banners[<?php echo $i; ?>][<?php echo $t; ?>] = "<?php echo str_replace('"', ' ', str_replace('$s', ' ', $CoName)); ?>";
    <?php
    }
    ?>
    banners[<?php echo $i; ?>][0] = '';
    <?php
    }
    ?>
  </script>

  <script>
    function set_vendor_code() {

      var select_vendor_code = document.FrmCR.vendor_code;

      select_vendor_code.options.length = 0;

      if (document.FrmCR.vendor_type.value == 1) {

        for (var i = 0; i < banners[1].length; i++) {
          //temp = banners[1][i].split('-');
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[1][i]);

          //this.FrmCR.vendor_code.options[i].value =  temp[0];
        }
      }

      if (document.FrmCR.vendor_type.value == 2) {
        for (var i = 0; i < banners[2].length; i++) {
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[2][i]);
        }
      }

      if (document.FrmCR.vendor_type.value == 3) {
        for (var i = 0; i < banners[3].length; i++) {
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[3][i]);
        }
      }

      if (document.FrmCR.vendor_type.value == 10) {
        for (var i = 0; i < banners[1].length; i++) {
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[1][i]);
        }
        for (var i = 0; i < banners[2].length; i++) {
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[2][i]);
        }
        for (var i = 0; i < banners[3].length; i++) {
          select_vendor_code.options[select_vendor_code.options.length] = new Option(
              banners[3][i]);
        }

      }

    }

    function ShowSel(file) {
      var width = 800;
      var height = 600;
      var status = 0;
      var scroll = 1;
      window.open(file, '',
          "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll
          + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height
          + ",left=0, top=0");
    }

    function openWindow(file, width, height, status, scroll) {
      temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll
          + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height
          + ",left=0, top=0";
      window.open(file, '', temp);
    }

    function backToList() {
      window.close();
    }

    // CostType 选择项变化时
    function changedCostType(obj) {
      var optionIndex = obj.selectedIndex;
      var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
      // 删除现有的 option
      var CostCatObj = document.getElementById("CostCat");
      var optionOldLen = CostCatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostCatObj.options[0] = null;
      }
      // 读取 CostCat option 中的值
      var jsStr = "jsonCostCat." + codeCat;
      try {
        var jsonOption = eval(jsStr);
        if (jsonOption != undefined) {
          // 生成 CostCat 的 option
          var optionNewLen = jsonOption.length;
          for (i = 0; i < optionNewLen; i++) {
            var optionStr = jsonOption[i];
            var optionArr = optionStr.split("_,_");
            CostCatObj[i + 1] = new Option(optionArr[1], optionArr[0]);
          }
        }
      } catch (e) {
      }
      // 处理 CostCat, 默认是选择了option 的第一项
      CostCatObj = document.getElementById("CostCat");
      changedCostCat(CostCatObj);
    }

    // CostCat 选择项变化时
    function changedCostCat(obj) {
      var optionIndex = obj.selectedIndex;
      var optionValue = "";
      if (optionIndex >= 0) {
        optionValue = obj.options[optionIndex].value;
      }
      // 删除 CostSubcat 的 option
      var CostSubcatObj = document.getElementById("CostSubcat");
      var optionOldLen = CostSubcatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostSubcatObj.options[0] = null;
      }
      // 读取 CostSubcat option 中的值
      var jsStr = "jsonCostSubcat." + optionValue;
      try {
        var jsonOption = eval(jsStr);
        if (jsonOption != undefined) {
          var optionNewLen = jsonOption.length;
          for (i = 0; i < optionNewLen; i++) {
            var optionStr = jsonOption[i];
            var optionArr = optionStr.split("_,_");
            CostSubcatObj[i + 1] = new Option(optionArr[1], optionArr[0]);
          }
        }
      } catch (e) {
      }
    }

    // 页面输出的 json对象
    var jsonCostCat = <?php echo $jsonCostCatStr; ?>;
    var jsonCostSubcat = <?php echo $jsonCostSubcatStr; ?>;
  </script>


  <script>

    function ShowSel(file) {
      var width = 800;
      var height = 600;
      var status = 0;
      var scroll = 1;
      window.open(file, '',
          "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll
          + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height
          + ",left=0, top=0");
    }

    function openWindow(file, width, height) {
      temp = "toolbar=no,location='export-main',directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width="
          + width + ",height=" + height + ",left=0, top=0";
      window.open(file, '', temp);
    }

    function save() {
      //	//Added Loading by Joseph
      try {
        if (document.getElementsByName('CostType')[0].value == 'All' &&
            document.getElementsByName('CostCat')[0].value == '' &&
            document.getElementsByName('CostSubcat')[0].value == '' &&
            document.getElementsByName('supplier_circuit_id')[0].value == '' &&
            document.getElementsByName('pr_requester')[0].value == '' &&
            document.getElementsByName('prc')[0].value == '' &&
            document.getElementsByName('vendor_type')[0].value == '10' &&
            document.getElementsByName('po_no')[0].value == '' &&
            document.getElementsByName('sr_no')[0].value == '' &&
            document.getElementsByName('cost_item_id')[0].value == '' &&
            document.getElementsByName('wo_num')[0].value == '' &&
            document.getElementsByName('vendor_code')[0].value == '' &&
            document.getElementsByName('signed_co')[0].value == '' &&
            document.getElementsByName('vendor_gps')[0].value == '' &&
            document.getElementsByName('project_no')[0].value == '' &&
            document.getElementsByName('prov_ctr')[0].value == '' &&
            document.getElementsByName('sales_region')[0].value == '' &&
            document.getElementsByName('budget_type')[0].value == '' &&
            document.getElementsByName('br_num')[0].value == '' &&
            document.getElementsByName('item_status')[0].value == '' &&
            document.getElementsByName('popID')[0].value == '' &&
            document.getElementsByName('billing_start_date_from')[0].value == '' &&
            document.getElementsByName('billing_start_date_to')[0].value == '' &&
            document.getElementsByName('billing_end_date_from')[0].value == '' &&
            document.getElementsByName('billing_end_date_to')[0].value == '' &&
            document.getElementsByName('NRC_unit_cost')[0].value == '' &&
            document.getElementsByName('MRC_unit_cost')[0].value == '' &&
            document.getElementsByName('next_br_ct_pr_id')[0].value == '' &&
            document.getElementsByName('PRID')[0].value == '') {
          var x = confirm(
              'Are you sure you want to continue without selecting any search criteria? \n\nClick OK to continue or Cancel to modify the search criteria\n\n');
          if (x == true) {
            startLoading();
            this.document.FrmCR.submit();
          }
        } else {
          startLoading();
          this.document.FrmCR.submit();
        }
      } catch (err) {
        startLoading();
        this.document.FrmCR.submit();
      }
      /*
	&&
	document.getElementsByName('signed_co')[0].value== 'All'&&
	document.getElementsByName('vendor_gps')[0].value=='All'&&
	document.getElementsByName('project_no')[0].value==''&&
	document.getElementsByName('prov_ctr')[0].value=='All'&&
	document.getElementsByName('budget_type')[0].value=='All'&&
	document.getElementsByName('br_num')[0].value==''&&
	document.getElementsByName('item_status')[0].value=='All'&&
	document.getElementsByName('popID')[0].value==''&&
	document.getElementsByName('PRID')[0].value==''
	*/

      /*var currentTime = new Date();
	var month = currentTime.getMonth() + 1;
	var year = currentTime.getFullYear()
	**/
//if (this.FrmCR.search_year.value > year || (this.FrmCR.search_month.value >= month && this.FrmCR.search_year.value == year)) {
//alert("You can only choose previous month of current year or previous years!");
      //this.FrmCR.search_month.focus();

      //} else {

//this.document.FrmCR.submit();

//}

    }

    function save1() {

      this.document.FrmCR.textfield.value = 100;

      this.document.FrmCR.submit();

      this.document.FrmCR.textfield.value = '';

    }

    function doRedirect() {
      window.location.replace('online_request_search_view.php');
    }

  </script>
	
	<?php if ($Action) { ?>
  <script src="Lib/jquery/jquery.1-4-2.min.js" type="text/javascript"></script>
  <script src="Lib/jquery/jquery-ui.min.js" type="text/javascript"></script>
  <link href="Lib/jquery/jquery-ui.css" rel="stylesheet" type="text/css"/>
  <script type="text/javascript">
    $(document).ready(function () {

      $('#Confirm').click(function () {
        confirm();
      });

      $('#Extra_Confirm').click(function () {
        confirm();
      });

      function confirm() {
        var ResultIframeObj = window.parent.frames["export-main"].document;
        var NotChecked = true;
		<?php if ($Action == "getID") { ?>
        var val = "";
        val = $(ResultIframeObj).find("input[type=radio]:checked").val();
        if (val) {
          NotChecked = false;
        }
        var msg = "<br />Please select record.</br>";
		<?php } elseif ($Action == "getIDs") { ?>
        var val = [];
        $(ResultIframeObj).find("input[type=checkbox]:checked").each(function (i) {
          val[i] = $(this).val();
          NotChecked = false;
        });
        var msg = "<br />Please select record(s).</br>";
		<?php } ?>

        if (NotChecked) {
          showModeDialog(msg);
          return;
        }
		
		<?php if ($Action == "getID") { ?>
		<?php if(isset($Function)){
		if ($Function) { ?>
        window.parent.opener.<?=$Function?>(val);
		<?php } else { ?>
        window.parent.opener.document
      .<?=$Form?>.<?=$Field?>.
        value = val;
		<?php }
		} ?>
		<?php } ?>
		
		<?php if ($Action == "getIDs") { ?>
        //linkChild(val);
		<?php } ?>

        window.parent.close();
      }
    });
  </script>
	<?php } ?>

  <TITLE>untitled</TITLE>
  <style type="text/css">
    <!--
    body {
      margin-left: 0px;
      margin-top: 0px;
    }

    -->
    * {
      font-size: 12px;
      font-family: Arial;
    }
  </style>
</HEAD>

<!--<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">-->
<form name="FrmCR" action="online_request_search_view_month_1.php" method="post"
      target="export-main">
      <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
  <BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699"
        style="height:252px"
        <?php if (!$Action) { ?>onLoad="this.document.FrmCR.go.focus()"<?php } ?>>
  <?php if ($Action) { ?>
  <input type="hidden" name="Action" id="Action" value="<?= $Action ?>"/>
  <?php } ?>

  <!-- ADDED LOADING joseph -->
  <script type="text/javascript" src="Lib/loading/prototype.js"></script>
  <script type="text/javascript" src="Lib/loading/jsProgressBarHandler.js"></script>

  <script>
    myJsProgressBarHandler.setPercentage('element1', '0');
    function startLoading() {
      document.getElementById('loadingMsg').innerHTML = "<br> Loading... Please wait.";
      eShow('loading');
      var rand = Math.floor((Math.random() * 4) + 10);
      myJsProgressBarHandler.setPercentage('element1', '+' + rand);

      var changeLoad3 = function () {

        myJsProgressBarHandler.setPercentage('element1', '+10');

        if (document.getElementById('maxrows').value >= 400) {
          document.getElementById('loadingMsg').innerHTML = "<br>Loading ... Please wait.";
        }
      }
      var changeLoad2 = function () {

        myJsProgressBarHandler.setPercentage('element1', '+15');

        if (document.getElementById('maxrows').value >= 400) {
          document.getElementById(
              'loadingMsg').innerHTML = "<br>The search might take some time, Please wait...";
        }
        setTimeout(changeLoad3, 30000);
      }

      var changeLoad1 = function () {

        myJsProgressBarHandler.setPercentage('element1', '+20');
        setTimeout(changeLoad2, 8000);
      }
      setTimeout(changeLoad1, 3000);

    }

    function endLoading() {
      myJsProgressBarHandler.setPercentage('element1', '+100');
      var explode = function () {
        eHide('loading');
        myJsProgressBarHandler.setPercentage('element1', '0');
      };
      setTimeout(explode, 1200);
    }


  </script>
  <center>
    <div id="loading" title="testing" style="display:none;   ">
      <center>
				<span class="progressBar" id="element1"
              style="font-size:18px; font-weight:bold"> 0%</span>
        <span id="loadingMsg"
              style="font-weight:bold"><br>Loading ... Please Wait.<br/></span>
      </center>
    </div>
  </center>

  <table width="100%" height="200" border="0" bgcolor="#BDD6DD">
    <tr>
      <td width="126">Cost Type</td>
      <td width="234"><select name="CostType" id="CostType"
                              onChange="changedCostType(this)"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="All" selected>All</option>
        <option value="COS%" CodeCat="CATNET">All Direct Cost</option>
        <option value="NET%" CodeCat="CATNET">All Network Cost</option>
		<?php echo getCostType('Y'); ?>
      </select></td>
      <td colspan="2">
      <td width="94">Vendor Type</td>
      <td width="105"><select name="vendor_type" id="vendor_type"
                              onChange="set_vendor_code()"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="10">All</option>
		<?php $sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
		$result = mysqli_query($insightDBConn, $sql);
		
		$code_index = 1;
		while ($DBTrow = mysqli_fetch_row($result)) {
		$value = $DBTrow[0];
		$Description = $DBTrow[1];
		?>
        <option
            value='<?php echo $code_index ?>'><?php echo $Description ?></option>
		<?php
		$code_index = $code_index + 1;
		} ?>
      </select>
      </td>
      <td width="78">Vendor Name</td>
      <td height="26"><select class="fat" name="vendor_code"
                              onKeydown="if(event.keyCode==13){go.focus();
}"
                              style="width:118px;"
                              id="vendor_code"/>

        <option value="">ALL</option>
		<?php $query = mysqli_query($insightDBConn, "SELECT EpicorCode, concat(CoName, ' (', EpicorCode, ')') as VendorDisplay FROM `tblVendor` WHERE vendor_status = 'A' and EpicorCode <> '' ORDER BY VendorDisplay");
		while ($value = mysqli_fetch_array($query)) { ?>
        <option value="<?= $value['EpicorCode'] ?>">
		  <?= $value['VendorDisplay'] ?>
        </option>
		<?php } ?>
      <td width="94">Capex / Opex</td>
      <td colspan="3">
        <select name="budget_type" id="budget_type"
                onKeydown="if(event.keyCode==13){go.focus();
}">
          <option value="">All</option>
          <option value="Capex">Capex</option>
          <option value="Opex">Opex</option>
        </select>
        <span style="margin-left:40px;">Pop ID <input type="text"
                                                      name="popID"/></span>
      </td>
    </tr>
    <tr>
      <td height="26" width="126">Item Cat.</td>
      <td height="26"><select name="CostCat" id="CostCat"
                              onChange="changedCostCat(this)"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value=""></option>
		<?php echo getCostCat('Y'); ?>
      </select></td>
      <td colspan="2">
      <td width="94">PO No</td>
      <td><input name="po_no" type="text" size="15"
                 onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td height="26">Sign. Co</td>
      <td height="26" colspan="3"><select name="signed_co" id="signed_co"
                                          onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="">All</option>
		<?php $sql = "select ID, CoName, Branch from tblRegisteredCo where Active_Purchase=1 order by CoName";
		$result = mysqli_query($insightDBConn, $sql);
		while ($DBTrow = mysqli_fetch_row($result)) {
		$EpicorCode = $DBTrow[0];
		$CoName = $DBTrow[1];
		$branch = $DBTrow[2];
		if ($branch != '') {
			$branch = " - " . $branch;
		}
		
		?>
        <option
            value='<?php echo $EpicorCode ?>'><?php echo $CoName . " " . $branch ?></option>
		<?php } ?>
      </select></td>
    </tr>
    <tr>
      <td height="26" width="126">Item Sub Cat.</td>
      <td height="26"><select name="CostSubcat" id="CostSubcat"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value=""></option>
		<?php echo getCostSubcat('Y'); ?>
      </select></td>
      <td colspan="2">
      <td height="26" width="94">SR No</td>
      <td height="26"><input name="sr_no" type="text" size="15" id="sr_no"
                             onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td height="26">Vendor Gps</td>
      <td height="26" colspan="3">
	    <table width="303" border="0" cellpadding=0 cellspacing=0>
		  <tr>
		    <td><select name="vendor_gps" id="vendor_gps"
                                          onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="">All</option>
		<?php
		
		// $sql = "select distinct tblVendorGps.GroupName  from tblVendor, tblPCCostItem, tblVendorGps where
		//tblVendor.EpicorCode = tblPCCostItem.VendorCode and tblVendor.GroupID = tblVendorGps.ID and
		//tblPCCostItem.VendorCode is not null order by tblVendorGps.GroupName asc ";
		$sql = "SELECT DISTINCT (GroupName), ID FROM tblVendorGps order by GroupName asc";
		
		$result = mysqli_query($insightDBConn, $sql);
		
		
		while ($DBTrow = mysqli_fetch_row($result)) {
		$value = $DBTrow[0];
		$value_ID = $DBTrow[1];
		
		
		?>
        <option value='<?php echo $value_ID ?>'><?php echo $value ?></option>
		<?php } ?>
      </select>
      <td height="26">&nbsp;</td>
      <td height="26">&nbsp;</td>
      <td height="26">&nbsp;</td>
      <td height="26">&nbsp;</td>
      <td height="26">&nbsp;</td>
      <td height="26" nowrap>Service ID</td>
      <td height="26">&nbsp;</td>
      <td height="26"><input name="usn" type="text" size="15" id="usn" onKeydown="if(event.keyCode==13){go.focus();}"></td>
          </tr>
        </table>
	  </td>
    </tr>
    <tr>
      <td height="26" width="126">Vendor Circuit ID <br>
      </td>
      <td height="26"><input name="supplier_circuit_id" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td colspan="2">
      <td height="26" width="94"> Cost Item ID</td>
      <td height="26"><input name="cost_item_id" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td height="26">Project No</td>
      <td width="105" height="26"><input name="project_no" type="text" size="15"
                                         onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td width="50" height="26">BR ID</td>
      <td width="350" height="26" colspan="3">
        <table width="303" border="0" cellpadding=0 cellspacing=0>
          <tr>
            <td width="80"><input name="br_num" type="text" size="15"
                                  onKeyDown="if(event.keyCode==13){go.focus();
}">
            </td>
            <td width="59">
              <div align="center">PR ID</div>
            </td>
            <td width="125">
              <div align="left">
                <input name="PRID" type="text" size="10"
                       onKeyDown="if(event.keyCode==13){go.focus();
}">
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td height="26" width="200">PR Requester</td>
      <td><select name="pr_requester" id="pr_requester"
                  onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="">All</option>
		<?php foreach ($name_list['PCC'] as $value) {
		
		if ($value['name'] != '') {
		?>
        <option value="<?= $value['value'] ?>">
		  <?= $value['name'] ?>
        </option>
        <!--  <?php // =($value['value'] == $PHP_AUTH_USER ? "selected=\"selected\"" : "") ?> -->
<?php
		}
		
		} ?>
      </select>
      </td>
      <td colspan="2">
      <td height="26" width="94">WO No</td>
      <td height="26"><input name="wo_num" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td height="23">SR Prov Ctr</td>
      <td height="23"><select name="prov_ctr" id="prov_ctr"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="">All</option>
		<?php $sql = "SELECT Prov_Region, CentreName  from tblProvisioningCtr ";
		$result = mysqli_query($insightDBConn, $sql);
		while ($DBTrow = mysqli_fetch_row($result)) {
		$value = $DBTrow[0];
		$CentreName = $DBTrow[1];
		?>
        <option value='<?php echo $value ?>'><?php echo $CentreName ?></option>
		<?php } ?>
      </select></td>
      <!--<td colspan="2"><table width="100%" border="0" cellpadding=0 cellspacing=0>-->

      <td width="98" bgcolor="#BDD6DD">Item Status</td>
      <td bgcolor="#BDD6DD" colspan="3">
        <select name="item_status" id="item_status"
                onKeydown="if(event.keyCode==13){go.focus();
}">
          <option value="">All</option>
		  <?php $sql = "SELECT distinct ItemStatus FROM tblPCCostItem where ItemStatus is not null ORDER BY ItemStatus ";
		  $result = mysqli_query($insightDBConn, $sql);
		  while ($DBTrow = mysqli_fetch_row($result)) {
		  $value = $DBTrow[0];
		  ?>
          <option value='<?php echo $value ?>'><?php echo $value ?></option>
		  <?php } ?>
        </select>
      </td>
      <!--
		    </tr>
	     </table></td>
	-->
    </tr>
    <tr>
      <td height="26" width="126">PR Creator</td>
      <td colspan="3">
        <select name="prc">
          <option value="" selected="true">All</option>
		  <?php
		  $q = mysqli_query($insightDBConn, "SELECT DISTINCT h.CreateUser, StaffNameFirst, StaffNameLast, StaffNickname FROM tblPCReqHeader h INNER JOIN tblStaffInfo s ON h.CreateUser = s.LoginName ORDER BY CreateUser");
		  while ($r = mysqli_fetch_array($q)) {
			  echo '<option value="' . $r["CreateUser"] . '">' . $r["StaffNameFirst"] . " " . $r["StaffNameLast"] . ($r["StaffNickname"] ? ", " . $r["StaffNickname"] : "") . '</option>\r\n';
		  }
		  ?>
        </select>
      </td>

      <!--Added by Prashidha Shrestha-->

      <td height="26" width="200">NRC Unit Cost</td>
      <td height="26"><input name="NRC_unit_cost" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>

      <td height="26" width="200">MRC Unit Cost</td>
      <td height="26"><input name="MRC_unit_cost" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>

      <td height="26" width="120" bgcolor="#BDD6DD">Next BR/CT/PR No</td>
      <td height="26" width="112" bgcolor="#BDD6DD" colspan="3">
        <input name="next_br_ct_pr_id" type="text" size="15"
               onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      </td>


    </tr>

    <!--<tr></br></br></tr>-->
    <tr>
      <td>Billing Start Date:</td>
      <td>
        <table cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td>From:</td>
            <td>
              <div id="billing_start_date_from_div"><script type="text/javascript">dateInput(
                  'billing_start_date_from_div', 'billing_start_date_from', '', '15',
                  '50')</script></div>
            </td>
          </tr>
          <tr>
            <td>To:</td>
            <td>
              <div id="billing_start_date_to_div"><script type="text/javascript">dateInput(
                  'billing_start_date_to_div', 'billing_start_date_to', '', '15',
                  '50')</script></div>
            </td>
          </tr>
        </table>
      </td>
      <td colspan="2">
      <td>Billing End Date:</td>
      <td>
        <table cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td>From:</td>
            <td>
              <div id="billing_end_date_from_div"><script type="text/javascript">dateInput(
                  'billing_end_date_from_div', 'billing_end_date_from', '', '15',
                  '50')</script></div>
            </td>
          </tr>
          <tr>
            <td>To:</td>
            <td>
              <div id="billing_end_date_to_div"><script type="text/javascript">dateInput(
                  'billing_end_date_to_div', 'billing_end_date_to', '', '15',
                  '50')</script></div>
            </td>
          </tr>
        </table>
      </td>
    <!-- jvillanueva CSCM-42710 -->
    <td height="26">PR Requester Department</td>
    <td height="26" colspan="1">    
          <select id="pr_requester_department" name="pr_requester_department" style="width: 250px;">
          <option value="">All</option>
		  <?php
		  $q = mysqli_query($insightDBConn, "select ID,deptname from tblDepartment ");
		  while ($r = mysqli_fetch_array($q)) {
		      if (isset($r["ID"]) && trim($r["ID"]) !== '') {
			     echo '<option value="' . $r["ID"] . '">' . $r["deptname"] . '</option>\r\n';
		      }
		  }
		  ?>
          	</select>      
      </td>     

      <td colspan="2">
        <input type="button" class="buttonflex" value="GO"
               onClick="javascript:save();" name="go">
        <!--Added by Prashidha Shrestha reset of billing start date from, billing start date to, billing end date from, billing end date to-->
        <input type="reset" class="buttonflex" value="Reset"
               onclick="setDataInputValue('billing_start_date_from','0000-00-00');
               setDataInputValue('billing_start_date_to','0000-00-00');
               setDataInputValue('billing_end_date_from','0000-00-00');
               setDataInputValue('billing_end_date_to','0000-00-00');">
    <!--Added by Prashidha Shrestha-->
		
		<?php if ($Action) { ?>
        <input class="buttonflex" type="button" value="Confirm" id="Confirm">
		<?php } ?>
        <input type="hidden" name="textfield">
        <input type="hidden" name="pagefrom" id="pagefrom" value="0" width="8">
		<?php $getConfigSql = "SELECT * FROM `tblGenericCode` WHERE CodeType='SysDefault' and CodeCat='CIR' and FilterCode = 'Paging' and ActiveFlag = 1";
		$getConfigSql = mysqli_query($insightDBConn, $getConfigSql);
		$n_confRow = mysqli_fetch_array($getConfigSql);
		$n_rowsPerPage = $n_confRow['CodeValue']; ?>
        &nbsp;Records Per Page 
      	<select id="maxrows" name="maxrows">
      	<option value="10" <?php echo ($n_rowsPerPage == 10) ? 'selected' : ''; ?>>10</option>
      	<option value="20" <?php echo ($n_rowsPerPage == 20) ? 'selected' : ''; ?>>20</option>
      	<option value="50" <?php echo ($n_rowsPerPage == 50) ? 'selected' : ''; ?>>50</option>
      	<option value="100" <?php echo ($n_rowsPerPage == 100) ? 'selected' : ''; ?>>100</option>
      	</select>        
     <input type="hidden" name="rename_ci"
                             value="<?php if ($Action == 'Renew') {
		                       echo 'rename_ci';
	                       } ?>">
        <input type="hidden" name="Action" value="<?php echo $Action ?>"></td>

    </tr>
    <!--Added By Prashidha Shrestha-->

    <tr>
      <td><?php if ($Action == 'Renew') { ?> Cost Item Exp. Date : <?php } ?></td>
      <td><?php if ($Action == 'Renew') { ?> <select name="cost_item_expire_date">
        <option value=""></option>
        <option value="0">Expired</option>
        <option value="30">To be expired in next 30 days</option>
        <option value="60">To be expired in next 60 days</option>
        <option value="90">To be expired in next 90 days</option>
        <option value="180">To be expired in next 180 days</option>
      </select><?php } ?></td>
      <td height="23"><?php if ($Action == 'Renew') { ?>UOM <?php } ?></td>
      <td height="23"> <?php if ($Action == 'Renew') { ?> <select name="UOM" id="UOM">
        <option value="">...</option>
		<?php echo getUOM('Y'); ?>
      </select><?php } ?></td>

      <td width="68"><?php if ($Action == 'Renew') { ?>Sales Region : <?php } ?></td>
      <td colspan="3"><?php if ($Action == 'Renew') { ?><select class="fat"
                                                                name="sales_region"
                                                                id="sales_region"
                                                                onKeydown="if(event.keyCode==13){go.focus();
}"/>
        <option value="">Select Region</option>
		<?php $query = mysqli_query($insightDBConn, "SELECT id, RegionName FROM tblStaffRegion WHERE RegionName <>'' ORDER BY Sequence,RegionName ");
		while ($value = mysqli_fetch_array($query)) { ?>
        <option value="<?= $value['id'] ?>">
		  <?= $value['RegionName'] ?>
        </option>
		<?php } ?>
		<?php } ?>
      </td>

    </tr>
  </table>


</form>
<br>

</BODY>
</HTML>
