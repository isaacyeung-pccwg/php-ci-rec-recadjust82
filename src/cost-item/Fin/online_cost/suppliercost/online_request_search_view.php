<?php

$GpsAuth = 'PCEM';
$Action = $_POST['Action'] ?? "";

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

//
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
		$html .= '<option value="' . $row[0] . '" ' . $row[1] . ' ' . $selected . '  >' . $row[1] . '</option>';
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
	// ???????????? option
	if ($htmlOption == 'Y') {
		global $defSignedCoId;
		return createOptionHtml($dataArr, $defSignedCoId);
	}
	return $dataArr;
}

// ???? CostType , $CodeCat????????, CostType and CostCat must have same CodeCat value
//$CodeCat = '';
//$defCostType = $dataArr['CostType'];
function getCostType($htmlOption = '')
{
	$dataArr = [];
	global $CodeCat, $defCostType, $insightDBConn;;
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

// ???? CostCat
//$defCostCat = $dataArr['CostCat'];
//$jsonCostCatStr = '';
function getCostCat($htmlOption = '')
{
	$dataArr = [];
	global $CodeCat, $defCostCat, $jsonCostCatStr, $insightDBConn;
	$sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 ";
	$coResult = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($coResult)) {
		$dataArr[] = $row;
	}
	// ???? $CodeCat ??? CostCat
	$jsonCostCatArr = array();
	$curCostCatArr = array();
	foreach ($dataArr as $row) {
		if ($row[0] == $CodeCat) {
			$curCostCatArr[] = array($row[1], $row[2]);
		}
		$jsonCostCatArr[$row[0]][] = $row;
	}
	// $defCostCat=$curCostCatArr[0][0];
	// ???? CodeCat ???? Json ????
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
	// ??? option
	if ($htmlOption == 'Y') {
		global $defCostType;
		return createOptionHtml($curCostCatArr, $defCostCat);
	}
	return $dataArr;
}

// ????????, ?????????????????????js ???? $jsonCostCatStr
getCostCat();
// ???? CostSubcat
//$defCostSubcat = $dataArr['CostSubcat'];
$jsonCostSubcatStr = '';
function getCostSubcat($htmlOption = '')
{
	$dataArr = [];
	global $defCostCat, $defCostSubcat, $jsonCostSubcatStr, $insightDBConn;
	// ??? CostCat???????, ???????? CostCat ??????????
	if ($defCostCat == '') {
		$costCatArr = getCostCat();
		$defCat = $costCatArr[0][0];
	} else {
		$defCat = $defCostCat;
	}
	// ??? CostSubcat ?
	$sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and ActiveFlag=1 ";
	$result = mysqli_query($insightDBConn, $sql);
	while ($row = mysqli_fetch_row($result)) {
		$dataArr[] = $row;
	}
	// ??? $defCat ???????????
	$CostSubcatArr = array();
	$jsonCostSubcatArr = array();
	foreach ($dataArr as $row) {
		if ($row[0] == $defCat) {
			$CostSubcatArr[] = array($row[1], $row[2]);
		}
		$jsonCostSubcatArr[$row[0]][] = $row;
	}
	
	// ???? CodeCat???, ???? CostSubcat ?? Json ????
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

// ????????, ?????????????????????js ???? $jsonCostCatStr
getCostSubcat();


// ???? ReachCost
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

// ???? UOM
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


// ???????, ??????????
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

// ????CCC ???????????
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

// ????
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

$my_csrf_token = csrfToken();

?>


<HTML>
<HEAD>
  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
  <LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">

  <script src="Lib/jquery/mainFunction.js"></script>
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
    
    
    $SQL = "select CoName, EpicorCode from tblVendor where vendor_type = '$value' and CoName is not null and EpicorCode is not null and vendor_status = 'A'  order by CoName asc";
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

    // CostType ???????
    function changedCostType(obj) {
      var optionIndex = obj.selectedIndex;
      var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
      // ???????? option
      var CostCatObj = document.getElementById("CostCat");
      var optionOldLen = CostCatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostCatObj.options[0] = null;
      }
      // ??? CostCat option ????
      var jsStr = "jsonCostCat." + codeCat;
      try {
        var jsonOption = eval(jsStr);
        if (jsonOption != undefined) {
          // ???? CostCat ?? option
          var optionNewLen = jsonOption.length;
          for (i = 0; i < optionNewLen; i++) {
            var optionStr = jsonOption[i];
            var optionArr = optionStr.split("_,_");
            CostCatObj[i + 1] = new Option(optionArr[1], optionArr[0]);
          }
        }
      } catch (e) {
      }
      // ???? CostCat, ??????????option ??????
      CostCatObj = document.getElementById("CostCat");
      changedCostCat(CostCatObj);
    }

    // CostCat ???????
    function changedCostCat(obj) {
      var optionIndex = obj.selectedIndex;
      var optionValue = "";
      if (optionIndex >= 0) {
        optionValue = obj.options[optionIndex].value;
      }
      // ??? CostSubcat ?? option
      var CostSubcatObj = document.getElementById("CostSubcat");
      var optionOldLen = CostSubcatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostSubcatObj.options[0] = null;
      }
      // ??? CostSubcat option ????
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

    // ???????? json????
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

      var currentTime = new Date();
      var month = currentTime.getMonth() + 1;
      var year = currentTime.getFullYear()

      if (this.document.FrmCR.search_year.value > year
          || (this.document.FrmCR.search_month.value
              >= month && this.document.FrmCR.search_year.value == year)) {
        alert("You can only choose previous month of current year or previous years!");
        this.document.FrmCR.search_month.focus();

      } else {
		showLoading();
        this.document.FrmCR.submit();

      }

    }

    function save1() {

      this.document.FrmCR.textfield.value = 100;

      this.document.FrmCR.submit();

      this.document.FrmCR.textfield.value = '';

    }

    function doRedirect() {
      window.location.replace('online_request_search_view.php');
    }
    
	function showLoading() {
    	// Show the overlay immediately when the search button is clicked
    	console.log("submit");
    	document.getElementById('loadingOverlay').style.display = 'flex';
	}    

  </script>

  <TITLE>untitled</TITLE>
  <style type="text/css">
    <!--
    body {
      margin-left: 0px;
      margin-top: 0px;
    }

    -->
  </style>
</HEAD>

<!--<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">-->
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333"
      ALINK="#336699" onLoad="this.FrmCR.go.focus()">
<form id="FrmCR" name="FrmCR" action="online_request_search_view_1.php" method="post" target="export-main">
	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
  <table width="100%" height="100%" border="0" bgcolor="#BDD6DD">
    <tr>
      <td width="145">Cost Type</td>
      <td width="121"><select name="CostType" id="CostType"
                              onchange="changedCostType(this)"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value="All" selected>All</option>
        <option value="COS%" CodeCat="CATNET">All Direct Cost</option>
        <option value="NET%" CodeCat="CATNET">All Network Cost</option>
		
		<?php echo getCostType('Y'); ?>

      </select></td>
      <td width="96">Vendor Type :</td>
      <td width="93"><select name="vendor_type" id="vendor_type"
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
      <td width="111">Vendor Name</td>
      <td height="26" colspan="3"><select class="fat" name="vendor_code"
                                          onKeydown="if(event.keyCode==13){go.focus();
}"
                                          id="vendor_code" / >

        <option value="">ALL</option>
		<?php $query = mysqli_query($insightDBConn, "SELECT EpicorCode, concat(CoName, ' (', EpicorCode, ')') as VendorDisplay FROM `tblVendor` WHERE vendor_status = 'A' and EpicorCode <> '' ORDER BY VendorDisplay");
		while ($value = mysqli_fetch_array($query)) { ?>
        <option value="<?= $value['EpicorCode'] ?>">
		  <?= $value['VendorDisplay'] ?>
        </option>
		<?php } ?>
    </tr>
    <tr>
      <td height="26">Item Category :</td>
      <td height="26"><select name="CostCat" id="CostCat"
                              onchange="changedCostCat(this)"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value=""></option>
		<?php echo getCostCat('Y'); ?>
      </select></td>
      <td>PO No</td>
      <td><input name="po_no" type="text" size="15"
                 onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td height="26">Signed Company :</td>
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
      <td height="26">Item Sub Category :</td>
      <td height="26"><select name="CostSubcat" id="CostSubcat"
                              onKeydown="if(event.keyCode==13){go.focus();
}">
        <option value=""></option>
		<?php echo getCostSubcat('Y'); ?>
      </select></td>
      <td height="26">SR No :</td>
      <td height="26"><input name="sr_no" type="text" size="15" id="sr_no"
                             onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td height="26">Project No</td>
      <td width="90" height="26"><input name="project_no" type="text" size="15"
                                        onKeydown="if(event.keyCode==13){go.focus();
}">
      </td>
      <td width="96" height="26">Month / Year :</td>
      <td width="214" height="26">
        <select class='w15' name='search_month'
                onKeydown="if(event.keyCode==13){go.focus();
}">
          <option value=1 <?php if (date('M') == "Feb") {
		    echo "selected";
	    } ?>>Jan
          </option>
          <option value=2 <?php if (date('M') == "Mar") {
		    echo "selected";
	    } ?>>Feb
          </option>
          <option value=3 <?php if (date('M') == "Apr") {
		    echo "selected";
	    } ?>>Mar
          </option>
          <option value=4 <?php if (date('M') == "May") {
		    echo "selected";
	    } ?>>Apr
          </option>
          <option value=5 <?php if (date('M') == "Jun") {
		    echo "selected";
	    } ?>>May
          </option>
          <option value=6 <?php if (date('M') == "Jul") {
		    echo "selected";
	    } ?>>Jun
          </option>
          <option value=7 <?php if (date('M') == "Aug") {
		    echo "selected";
	    } ?>>Jul
          </option>
          <option value=8 <?php if (date('M') == "Sep") {
		    echo "selected";
	    } ?>>Aug
          </option>
          <option value=9 <?php if (date('M') == "Oct") {
		    echo "selected";
	    } ?>>Sep
          </option>
          <option value=10 <?php if (date('M') == "Nov") {
		    echo "selected";
	    } ?>>Oct
          </option>
          <option value=11 <?php if (date('M') == "Dec") {
		    echo "selected";
	    } ?>>Nov
          </option>
          <option value=12 <?php if (date('M') == "Jan") {
		    echo "selected";
	    } ?>>Dec
          </option>
        </select>

        <select class='w15' name='search_year'
                onKeydown="if(event.keyCode==13){go.focus();
}">
            <?php for($curYr = intval(date("Y")), $yr = $curYr - 10; $yr <= $curYr + 10; $yr++): ?>
                <option value=<?=$yr?> <?php if (($yr == $curYr && date('m') - 1 != "0") || ($curYr - 1 == $yr && date('m') - 1 == "0")) {
                    echo "selected";
                }?>><?=$yr?>
                </option>
            <?php endfor; ?>
        </select>
        </a></td>
    </tr>
    <tr>
      <td height="26">Vendor Circuit ID <br>/Order Num</td>
      <td height="26"><input name="supplier_circuit_id" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td height="26"> Cost Item ID :</td>
      <td height="26"><input name="cost_item_id" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td height="26">WO No:</td>
      <td height="26"><input name="wo_num" type="text" size="15"
                             onKeydown="if(event.keyCode==13){go.focus();
}"></td>
      <td height="26">Service ID :</td>
	  <td height="26"><input name="usn" type="text" size="15" id="usn" onKeydown="if(event.keyCode==13){go.focus(); }">
	  
	  <!-- <table><tr><td><input name="usn" type="text" size="15" id="usn" onKeydown="if(event.keyCode==13){go.focus(); }"></td>
	  <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
      <td colspan="2"><input type=button class=buttonflex value="Go"
                             onClick='javascript:save();'
                             name="go">
        <input type=reset class=buttonflex value="Reset">
        <input type="hidden" name="textfield">
      </td></tr></table></td></td> -->
    </tr>
    <tr>
    <!-- jvillanueva CSCM-42710 -->
    <td height="26">PR Requester Department</td>
    <td height="26" colspan="6">    
          <select id="pr_requester_department" name="pr_requester_department">
          <option value="">All</option>
		  <?php
		  $q = mysqli_query($insightDBConn, "select ID,deptname from tblDepartment");
		  while ($r = mysqli_fetch_array($q)) {
		      if (isset($r["ID"]) && trim($r["ID"]) !== '') {
			     echo '<option value="' . $r["ID"] . '">' . $r["deptname"] . '</option>\r\n';
		      }
		  }
		  ?>
          	</select>      
      </td>
      <td><input type=button class=buttonflex value="Go"
                             onClick='javascript:save();'
                             name="go">
        <input type=reset class=buttonflex value="Reset">
        <input type="hidden" name="textfield">              
      </td>
    </tr>
  </table>
</form>
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-box">
        <div class="spinner"></div>
        <p>Processing, please wait...</p>
    </div>
</div>
<style>
.loading-overlay {
    display: none; 
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.5); 
    z-index: 9999; 
    justify-content: center;
    align-items: center;
}
.loading-box {
    background: white;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    font-family: Arial, sans-serif;
}
.spinner {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #3498db; 
    border-radius: 50%;
    width: 40px; height: 40px;
    animation: spin 1s linear infinite;
    margin: 0 auto 15px auto;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
</BODY>
</HTML>

