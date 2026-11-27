<?php
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20201228]
      Last Modified by [Felix Chan]
      ==============================================================================================
*/
//$GpsAuth = 'PCB';

// include_once('/../phpInc/config.inc.php');
// include('/../phpInc/encrypt.inc.php');
// include('/../phpInc/auth.inc.php');
// include('/../phpInc/function.inc.php');
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");

// Define global variable
global $insightDBConn;
$purchase_type = array();
$vendor_type_list = array();
$dataArr = array();


$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
  $purchase_type[] = $value;
}


$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
  $vendor_type_list[] = $value;
}

$action = array_key_exists('action',$_REQUEST)?$_REQUEST['action']:"";
// save data 

function createOptionHtml($optArr, $sel)
{
  $html = '';
  echo "Hi<br>";
  foreach ($optArr as $row) {
    $selected = ($sel == $row[0]) ? 'selected' : '';
    if ($row[1] == '') {
      $row[1] = $row[0];
    }
    $row[2] = array_key_exists(2, $row)?$row[2]:"";
    $html .= '<option value="' . $row[0] . '" ' . $row[2] . ' ' . $selected . '  >' . $row[1] . '</option>';
  }
  return $html;
}

// Dont know defined what
$defSignedCoId = array_key_exists('SignedCo',$dataArr)?$dataArr['SignedCo']:"";
function getSignedCompany($htmlOption = '')
{
  global $insightDBConn;
  $dataArr = array();

  $sql = "select ID, CoName from tblRegisteredCo where Active_Purchase=1 ";
  $coResult = mysqli_query($insightDBConn, $sql);
  while ($row = mysqli_fetch_row($coResult)) {
    $dataArr[] = $row;
  }

  if ($htmlOption == 'Y') {
    global $defSignedCoId;
    return createOptionHtml($dataArr, $defSignedCoId);
  }
  return $dataArr;
}

// $CostType , $CodeCat, CostType and CostCat must have same CodeCat value
$CodeCat = '';

// Dont know defined what
$defCostType = array_key_exists('CostType',$dataArr)?$dataArr['CostType']:"";

function getCostType($htmlOption = '')
{

  global $CodeCat, $defCostType, $insightDBConn;
  $optionArr = array();
  $dataArr = array();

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

// Dont know defined what
$defCostCat = array_key_exists('CostCat', $dataArr)?$dataArr['CostCat']:"";
$jsonCostCatStr = "";

function getCostCat($htmlOption = '')
{

  global $CodeCat, $defCostCat, $jsonCostCatStr, $insightDBConn;
  $dataArr = array();

  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 ";
  $coResult = mysqli_query($insightDBConn, $sql);

  while ($row = mysqli_fetch_row($coResult)) {
    $dataArr[] = $row;
  }

  //  $CodeCat  CostCat
  $jsonCostCatArr = array();
  $curCostCatArr = array();

  foreach ($dataArr as $row) {
    if ($row[0] == $CodeCat) {
      $curCostCatArr[] = array($row[1], $row[2]);
    }
    $jsonCostCatArr[$row[0]][] = $row;
  }

  // Tranform CodeCat Json format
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

  // option
  if ($htmlOption == 'Y') {
    global $defCostType;
    return createOptionHtml($curCostCatArr, $defCostCat);
  }
  return $dataArr;
}
// jsonCostCatStr
getCostCat();

// Dont know defined what
$defCostSubcat = array_key_exists('CostSubcat', $dataArr)?$dataArr['CostSubcat']:"";
$jsonCostSubcatStr = '';

function getCostSubcat($htmlOption = '')
{

  global $defCostCat, $defCostSubcat, $jsonCostSubcatStr, $insightDBConn;
  $dataArr = array();

  if ($defCostCat == '') {
    $costCatArr = getCostCat();
    $defCat = $costCatArr[0][0];
  } else {
    $defCat = $defCostCat;
  }

  // CostSubcat ֵ
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and ActiveFlag=1 ";
  $result = mysqli_query($insightDBConn, $sql);
  while ($row = mysqli_fetch_row($result)) {
    $dataArr[] = $row;
  }

  // $defCat 
  $CostSubcatArr = array();
  $jsonCostSubcatArr = array();

  foreach ($dataArr as $row) {
    if ($row[0] == $defCat) {
      $CostSubcatArr[] = array($row[1], $row[2]);
    }
    $jsonCostSubcatArr[$row[0]][] = $row;
  }

  // CodeCat,  CostSubcat  Json 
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
// $jsonCostCatStr
getCostSubcat();


// Dont know defined what
$defReachCost = array_key_exists('ReachCost', $dataArr)?$dataArr['ReachCost']:""; 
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
// Dont know defined what
$defUOM = array_key_exists('UOM', $dataArr)?$dataArr['UOM']:""; 
function getUOM($htmlOption = '')
{

  global $insightDBConn;
  $dataArr = array();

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

// Dont know defined what
$defCurrency = array_key_exists('Currency', $dataArr)?$dataArr['Currency']:"";
function getCurrency($htmlOption = ''){
  
  global $insightDBConn;
  $dataArr = array();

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

// Dont know defined what
$defCCC = array_key_exists('CCC', $dataArr)?$dataArr['CCC']:"";
function getCCC($htmlOption = ''){

  global $insightDBConn;
  $dataArr = array();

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

// Dont know defined what
$defVendorType = array_key_exists('VendorType', $dataArr)?$dataArr['VendorType']:"";
function getVendorType($htmlOption = ''){

  global $insightDBConn;
  $dataArr = array();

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

// Dont know defined what
$defVendorCode = array_key_exists('VendorCode', $dataArr)?$dataArr['VendorCode']:"";
function getVendorCode($htmlOption = '')
{
  global $insightDBConn;
  $dataArr = array();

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

?>

<HTML>

<HEAD>
  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
  <LINK REL="STYLESHEET" TYPE="text/css" HREF="/mainStyle.css">

  <script>
    var banners = new Array(5);

    for (var i = 0; i < banners.length; i++)
      banners[i] = new Array(2);

    <?php
    // array for vendor type and vendor name

    $sql = "SELECT CodeValue FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
    $result = mysqli_query($insightDBConn, $sql);
    for ($i = 1; $i <= mysqli_num_rows($result); $i++) {

      $DBTrow = mysqli_fetch_row($result);
      $value = $DBTrow[0];

      $SQL = "select CoName, EpicorCode from tblVendor where vendor_type = '$value' and CoName is not null and EpicorCode is not null and vendor_status = 'A' order by CoName asc";
      $res = mysqli_query($insightDBConn, $SQL);

      for ($t = 1; $t <= mysqli_num_rows($res); $t++) {
        $DBTrow_vv = mysqli_fetch_row($res);
        $CoName = $DBTrow_vv[0];
        $EpicorCode = $DBTrow_vv[1];

        $CoName = $CoName . " " . $EpicorCode;
        $s = "'";

    ?>

        banners[<?php echo $i; ?>][<?php echo $t; ?>] = "<?php echo str_replace($s, ' ', $CoName); ?>";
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
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[1][i]);

          //this.FrmCR.vendor_code.options[i].value =  temp[0];
        }
      }

      if (document.FrmCR.vendor_type.value == 2) {
        for (var i = 0; i < banners[2].length; i++)
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[2][i]);
      }

      if (document.FrmCR.vendor_type.value == 3) {
        for (var i = 0; i < banners[3].length; i++)
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[3][i]);
      }

      if (document.FrmCR.vendor_type.value == 10) {
        for (var i = 0; i < banners[1].length; i++)
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[1][i]);
        for (var i = 0; i < banners[2].length; i++)
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[2][i]);
        for (var i = 0; i < banners[3].length; i++)
          select_vendor_code.options[select_vendor_code.options.length] = new Option(banners[3][i]);

      }

    }

    function ShowSel(file) {
      var width = 800;
      var height = 600;
      var status = 0;
      var scroll = 1;
      window.open(file, '', "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
    }

    function openWindow(file, width, height, status, scroll) {
      temp = "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
      window.open(file, '', temp);
    }

    function backToList() {
      window.close();
    }

    // CostType 
    function changedCostType(obj) {
      var optionIndex = obj.selectedIndex;
      var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
      // option
      var CostCatObj = document.getElementById("CostCat");
      var optionOldLen = CostCatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostCatObj.options[0] = null;
      }
      // CostCat option 
      var jsStr = "jsonCostCat." + codeCat;
      try {
        var jsonOption = eval(jsStr);
        if (jsonOption != undefined) {
          //  CostCat  option
          var optionNewLen = jsonOption.length;
          for (i = 0; i < optionNewLen; i++) {
            var optionStr = jsonOption[i];
            var optionArr = optionStr.split("_,_");
            CostCatObj[i + 1] = new Option(optionArr[1], optionArr[0]);
          }
        }
      } catch (e) {}
      //  CostCat, option
      CostCatObj = document.getElementById("CostCat");
      changedCostCat(CostCatObj);
    }

    // CostCat 
    function changedCostCat(obj) {
      var optionIndex = obj.selectedIndex;
      var optionValue = "";
      if (optionIndex >= 0) {
        optionValue = obj.options[optionIndex].value;
      }
      // CostSubcat option
      var CostSubcatObj = document.getElementById("CostSubcat");
      var optionOldLen = CostSubcatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostSubcatObj.options[0] = null;
      }
      // CostSubcat option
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
      } catch (e) {}
    }

    // ҳ json
    var jsonCostCat = <?php echo $jsonCostCatStr; ?>;
    var jsonCostSubcat = <?php echo $jsonCostSubcatStr; ?>;
  </script>


  <script>
    function ShowSel(file) {
      var width = 800;
      var height = 600;
      var status = 0;
      var scroll = 1;
      window.open(file, '', "toolbar=no,location=no,directories=no,status=" + status + ",scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0");
    }


    function openWindow(file, width, height) {
      temp = "toolbar=no,location='export-main',directories=no,status=yes,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
      window.open(file, '', temp);
    }

    function save() {

      this.document.FrmCR.go_action.value = 300;

      this.document.FrmCR.submit();

      this.document.FrmCR.go_action.value = '';

    }

    function save1() {

      this.document.FrmCR.my_action.value = 200;

      this.document.FrmCR.submit();

      this.document.FrmCR.my_action.value = '';

    }
  </script>

  <TITLE>untitled</TITLE>
  <style type="text/css">
    /* 
body {
	margin-left: 0px;
	margin-top: 0px;
} */
  </style>
</HEAD>

<!--<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">-->

<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" onLoad="this.FrmCR.go.focus()">
  <form name="FrmCR" action="c_supplier_cost_items_search.php" method="post" target="export-main">

    <table width="1000" border="0" bgcolor="#BDD6DD">
      <tr>
        <td width="130">Cost Type : </td>
        <td width="141"><select name="CostType" id="CostType" onchange="changedCostType(this)" onKeydown="if(event.keyCode==13) go.focus();">
            <option value="All" selected>All</option>

            <option value="COS%" CodeCat="CATNET">All Direct Cost</option>
            <option value="NET%" CodeCat="CATNET">All Network Cost</option>

            <?php echo getCostType('Y'); ?>

          </select></td>
        <td width="104">Vendor Type : </td>
        <td width="90"><select name="vendor_type" id="vendor_type" onChange="set_vendor_code()" onKeydown="if(event.keyCode==13) go.focus();">
            <option value="10">All</option>
            <?php $sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
            $result = mysqli_query($insightDBConn, $sql);

            $code_index = 1;
            while ($DBTrow = mysqli_fetch_row($result)) {
              $value = $DBTrow[0];
              $Description  = $DBTrow[1];
            ?>
              <option value='<?php echo $code_index ?>'><?php echo $Description ?></option>
            <?php
              $code_index = $code_index + 1;
            } ?>
          </select>
        </td>
        <td width="108">Vendor Name : </td>
        <td height="26" colspan="3"><select class="fat" name="vendor_code" onKeydown="if(event.keyCode==13) go.focus();" id="vendor_code" />

          <option value="">ALL</option>
          <?php $query = mysqli_query($insightDBConn, "SELECT EpicorCode, concat(CoName, ' (', EpicorCode, ')') as VendorDisplay FROM `tblVendor` WHERE vendor_status = 'A' and EpicorCode <> '' ORDER BY VendorDisplay");
          while ($value = mysqli_fetch_array($query)) { ?>
            <option value="<?php echo $value['EpicorCode']?>">
              <?php echo $value['VendorDisplay']?>
            </option>
          <?php } ?>
      </tr>
      <tr>
        <td height="26">Item Category : </td>
        <td height="26"><select name="CostCat" id="CostCat" onchange="changedCostCat(this)" onKeydown="if(event.keyCode==13) go.focus();">
            <option value=""></option>
            <?php echo getCostCat('Y');  ?>
          </select></td>
        <td>PO No</td>
        <td><input name="po_no" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();">
        </td>
        <td height="26">Signed Company:</td>
        <td height="26" colspan="3"><select name="signed_co" id="signed_co" onKeydown="if(event.keyCode==13) go.focus();">
            <option value="">All</option>
            <?php $sql = "select ID, CoName, Branch from tblRegisteredCo where Active_Purchase=1 order by CoName";
            $result = mysqli_query($insightDBConn, $sql);
            while ($DBTrow = mysqli_fetch_row($result)) {
              $EpicorCode = $DBTrow[0];
              $CoName  = $DBTrow[1];
              $branch  = $DBTrow[2];
              if ($branch != '') {
                $branch = " - " . $branch;
              }

            ?>
              <option value='<?php echo $EpicorCode ?>'><?php echo $CoName . " " . $branch ?></option>
            <?php  } ?>
          </select></td>
      </tr>
      <tr>
        <td height="26">Item Sub Cat : </td>
        <td height="26"><select name="CostSubcat" id="CostSubcat" onKeydown="if(event.keyCode==13) go.focus();">
            <option value=""></option>
            <?php echo getCostSubcat('Y'); ?>
          </select></td>
        <td height="26">SR No : </td>
        <td height="26"><input name="sr_no" type="text" size="15" id="sr_no" onKeydown="if(event.keyCode==13) go.focus();">
        </td>
        <td height="26">Project No : </td>
        <td width="97" height="26"><input name="project_no" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();">
        </td>
        <td width="74" height="26">WO No: </td>
        <td width="222" height="26"><input name="wo_num" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
      </tr>
      <tr>
        <td height="26">Vendor Circuit ID : </td>
        <td height="26"><input name="supplier_circuit_id" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td height="26"> Cost Item ID : </td>
        <td height="26"><input name="cost_item_id" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td height="26">Service ID : </td>
        <td height="26"><input name="usn" type="text" size="15" id="usn" onKeydown="if(event.keyCode==13) go.focus();">
        <input type="hidden" name="my_action"><input type="hidden" name="go_action"></td>
        <td colspan="2"><input type=button class=buttonflex value="Go" name="go" onClick='javascript:save();'>
          <input type=reset class=buttonflex value="Reset">
          <input type=button class=buttonflex value="My Action" onClick='javascript:save1();'>
        </td>
      </tr>
      <tr>
        <td height="26">Status : </td>
        <td height="26"><select name="receiving_status" onKeydown="if(event.keyCode==13) go.focus();">
            <option value="">All</option>
            <option value="0">New</option>
            <option value="2">Hold</option>
          </select></td>
        <td height="26">&nbsp;</td>
        <td height="26">&nbsp;</td>
        <td height="26" colspan="2">&nbsp;</td>
        <td colspan="2">&nbsp;</td>
      </tr>
    </table>
  </form>
</BODY>

</HTML>
