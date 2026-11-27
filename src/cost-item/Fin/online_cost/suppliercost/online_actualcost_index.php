<?php
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20200925]
      Last Modified by [Felix]
      ==============================================================================================

*/
// file holder Kavis task      20174-12-15 Done

$GpsAuth = 'PCD';

// include_once('../../../../phpInc/config.inc.php');
// include('../../../../phpInc/encrypt.inc.php');
// include('../../../../phpInc/auth.inc.php');
// include('../../../../phpInc/function.inc.php');
include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");

$dataArr = array();
global $insightDBConn;
global $PHP_AUTH_USER;

$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
  $purchase_type[] = $value;
}


$query = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence");
while ($value = mysqli_fetch_array($query)) {
  $vendor_type_list[] = $value;
}


//added 2014.07.15 start
$query = mysqli_query($insightDBConn, "SELECT c.ID,l.StaffRegionID FROM tblPCCostItem c, tblSale s, tblReportingLevel l WHERE c.SRNum = s.ID and s.SignedBDM = l.LoginName and l.StaffRegionID = 'JPN' ");
while ($value = mysqli_fetch_array($query)) {
  $region_list[] = $value;
}
//added 2014.07.15 end

$action = ""; //initialize the $action
if (array_key_exists('action', $_REQUEST)) {
  $action = $_REQUEST['action'];
};

$dataArr = array();
// save data 

function createOptionHtml($optArr, $sel)
{
  $html = '';
  foreach ($optArr as $row) {
    $selected = ($sel == $row[0]) ? 'selected' : '';
    if ($row[1] == '') {
      $row[1] = $row[0];
    }
    $row[2] ??= ""; //initialize $row[2] if exist
    $html .= '<option value="' . $row[0] . '" ' . $row[2] . ' ' . $selected . '  >' . $row[1] . '</option>';
  }
  return $html;
}

// $defSignedCoId=7;
$defSignedCoId = array_key_exists('SignedCo', $dataArr) ? $dataArr['SignedCo'] : "";

function getSignedCompany($htmlOption = '')
{

  $dataArr = [];
  global $insightDBConn;

  $sql = "select ID, CoName from tblRegisteredCo where Active_Purchase=1 ";
  $coResult = mysqli_query($insightDBConn, $sql);
  while ($row = mysqli_fetch_row($coResult)) {
    $dataArr[] = $row;
  }
  // �����Ҫֱ����� option
  if ($htmlOption == 'Y') {
    global $defSignedCoId;
    return createOptionHtml($dataArr, $defSignedCoId);
  }
  return $dataArr;
}

// ���� CostType , $CodeCatΪ��һ����, CostType and CostCat must have same CodeCat value
$CodeCat = '';
$defCostType = array_key_exists('CostType', $dataArr) ? $dataArr['CostType'] : "";

function getCostType($htmlOption = '')
{

  $dataArr = [];
  global $insightDBConn;

  global $CodeCat, $defCostType;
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

// ���� CostCat
$defCostCat = array_key_exists('CostCat', $dataArr) ? $dataArr['CostCat'] : "";
$jsonCostCatStr = '';

function getCostCat($htmlOption = '')
{

  $dataArr = [];
  global $insightDBConn;

  global $CodeCat, $defCostCat, $jsonCostCatStr;

  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat' and ActiveFlag=1 ";
  $coResult = mysqli_query($insightDBConn, $sql);
  while ($row = mysqli_fetch_row($coResult)) {
    $dataArr[] = $row;
  }

  // ���� $CodeCat ѡ�� CostCat
  $jsonCostCatArr = array();
  $curCostCatArr = array();
  foreach ($dataArr as $row) {
    if ($row[0] == $CodeCat) {
      $curCostCatArr[] = array($row[1], $row[2]);
    }
    $jsonCostCatArr[$row[0]][] = $row;
  }
  // $defCostCat=$curCostCatArr[0][0];
  // ���� CodeCat ���� Json ����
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
  // ��� option
  if ($htmlOption == 'Y') {
    global $defCostType;
    return createOptionHtml($curCostCatArr, $defCostCat);
  }
  return $dataArr;
}
// ��ִ��һ��, �����ܱ�֤��ҳ��ǰ�����е�js �ܶ�ȡ $jsonCostCatStr
getCostCat();

// ���� CostSubcat
$defCostSubcat = array_key_exists('CostSubcat', $dataArr) ? $dataArr['CostSubcat'] : "";
$jsonCostSubcatStr = '';

function getCostSubcat($htmlOption = '')
{

  global $insightDBConn;
  global $defCostCat, $defCostSubcat, $jsonCostSubcatStr;
  $dataArr = array();

  // ��� CostCat��ʼֵΪ��, ����Ҫѡ�� CostCat �б��еĵ�һ��
  if ($defCostCat == '') {
    $costCatArr = getCostCat();
    $defCat = $costCatArr[0][0];
  } else {
    $defCat = $defCostCat;
  }
  // ��ѯ CostSubcat ֵ
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and ActiveFlag=1 ";
  $result = mysqli_query($insightDBConn, $sql);
  while ($row = mysqli_fetch_row($result)) {
    $dataArr[] = $row;
  }

  // ��� $defCat ֵ����������
  $CostSubcatArr = array();
  $jsonCostSubcatArr = array();
  foreach ($dataArr as $row) {
    if ($row[0] == $defCat) {
      $CostSubcatArr[] = array($row[1], $row[2]);
    }
    $jsonCostSubcatArr[$row[0]][] = $row;
  }

  // ���� CodeCat�ֶ�, ���� CostSubcat �� Json ����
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
// ��ִ��һ��, �����ܱ�֤��ҳ��ǰ�����е�js �ܶ�ȡ $jsonCostCatStr
getCostSubcat();


// ���� ReachCost 
$defReachCost = array_key_exists('ReachCost', $dataArr) ? $dataArr['ReachCost'] : "";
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
// ���� UOM
$defUOM = array_key_exists('UOM', $dataArr) ? $dataArr['UOM'] : "";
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


// ��ȡ����, ������Ĭ��ֵ
$defCurrency = array_key_exists('Currency', $dataArr) ? $dataArr['Currency'] : "";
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

// ����CCC ���ܴ���Ĭ��ֵ
$defCCC = array_key_exists('CCC', $dataArr) ? $dataArr['CCC'] : "";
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

$defVendorType = array_key_exists('VendorType', $dataArr) ? $dataArr['VendorType'] : "";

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

// ����
$defVendorCode = array_key_exists('VendorCode', $dataArr) ? $dataArr['VendorCode'] : "";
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

// kavis task 
function getPM()
{

  global $insightDBConn;

  $result = mysqli_query($insightDBConn, "SELECT DISTINCT RequestUser, StaffNameLast, StaffNameFirst FROM tblPCCostItem, tblStaffInfo WHERE RequestUser = LoginName ORDER BY StaffNameLast");
  $options = '';
  while ($row = mysqli_fetch_assoc($result)) {
    $options .= '<option value="' . $row["RequestUser"] . '">' . $row["StaffNameLast"] . ($row["StaffNameFirst"] ? ", " . $row["StaffNameFirst"] : "") . '</option>';
  }

  return $options;
}

function getPRRequester()
{

  global $insightDBConn;

  $result = mysqli_query($insightDBConn, "SELECT DISTINCT ActionUser, StaffNameLast, StaffNameFirst FROM tblPCActFlow INNER JOIN tblStaffInfo ON ActionUser = LoginName WHERE ActionUser != '' AND LevelInd = 'PRReq' AND sequence = 1 ORDER BY StaffNameFirst");
  $options = '<option value=""></option>';
  while ($row = mysqli_fetch_assoc($result)) {
    $options .= '<option value="' . $row["ActionUser"] . '">' . $row["StaffNameFirst"] . ", " . $row["StaffNameLast"] . '</option>';
  }

  return $options;
}

$my_csrf_token = csrfToken();

?>


<HTML>

<HEAD>
  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
  <LINK REL="STYLESHEET" TYPE="text/css" HREF="../../../mainStyle.css">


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

      $SQL = "select CoName, EpicorCode from tblVendor where vendor_type = '$value' and CoName is not null and EpicorCode is not null and vendor_status = 'A'   order by CoName asc";
      $res = mysqli_query($insightDBConn, $SQL);
      for ($t = 1; $t <= mysqli_num_rows($res); $t++) {
        $DBTrow_vv = mysqli_fetch_row($res);
        $CoName = $DBTrow_vv[0];
        $EpicorCode = $DBTrow_vv[1] ?? ""; //EpicorCode 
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

    // CostType ѡ����仯ʱ
    function changedCostType(obj) {
      var optionIndex = obj.selectedIndex;
      var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
      // ɾ�����е� option
      var CostCatObj = document.getElementById("CostCat");
      var optionOldLen = CostCatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostCatObj.options[0] = null;
      }
      // ��ȡ CostCat option �е�ֵ
      var jsStr = "jsonCostCat." + codeCat;
      try {
        var jsonOption = eval(jsStr);
        if (jsonOption != undefined) {
          // ���� CostCat �� option
          var optionNewLen = jsonOption.length;
          for (i = 0; i < optionNewLen; i++) {
            var optionStr = jsonOption[i];
            var optionArr = optionStr.split("_,_");
            CostCatObj[i + 1] = new Option(optionArr[1], optionArr[0]);
          }
        }
      } catch (e) {}
      // ���� CostCat, Ĭ����ѡ����option �ĵ�һ��
      CostCatObj = document.getElementById("CostCat");
      changedCostCat(CostCatObj);
    }

    // CostCat ѡ����仯ʱ
    function changedCostCat(obj) {
      var optionIndex = obj.selectedIndex;

      var optionValue = "";
      if (optionIndex >= 0) {
        optionValue = obj.options[optionIndex].value;
      }
      // ɾ�� CostSubcat �� option
      var CostSubcatObj = document.getElementById("CostSubcat");
      var optionOldLen = CostSubcatObj.length;
      for (i = 0; i < optionOldLen; i++) {
        CostSubcatObj.options[0] = null;
      }
      // ��ȡ CostSubcat option �е�ֵ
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

    // ҳ������� json����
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



      this.document.FrmCR.textfield.value = '';

      this.document.FrmCR.submit();



    }


    function save1() {

      this.document.FrmCR.textfield.value = 100;






      this.document.FrmCR.submit();

      this.document.FrmCR.textfield.value = '';



    }
  </script>

  <TITLE>untitled</TITLE>
  <style type="text/css">
    /* body {
	margin-left: 0px;
	margin-top: 0px;
} */
  </style>
</HEAD>

<!--<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" 
ALINK="#336699" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" onload="init();">-->

<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699" onLoad="this.FrmCR.go.focus()">
  <form name="FrmCR" action="supplier_cost_items_search.php" method="post" target="export-main">

	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <table width="1000" border="0" bgcolor="#BDD6DD" id="myTable">
      <tr>
        <td width="134">Cost Type</td>
        <td width="116"><select name="CostType" id="CostType" onChange="changedCostType(this)" onKeydown="if(event.keyCode==13) go.focus();">
            <option value="All" selected>All</option>
            <option value="COS%" CodeCat="CATNET">All Direct Cost</option>
            <option value="NET%" CodeCat="CATNET">All Network Cost</option>
            <?php echo getCostType('Y'); ?>
          </select></td>
        <td width="95">Vendor Type : </td>
        <td width="93"><select name="vendor_type" id="vendor_type" onChange="set_vendor_code()" onKeydown="if(event.keyCode==13) go.focus();">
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
        <td width="111">Vendor Name</td>
        <td height="26" colspan="5"><select class="fat" name="vendor_code" onKeydown="if(event.keyCode==13) go.focus();" id="vendor_code" />

          <option value="">ALL</option>
          <?php $query = mysqli_query($insightDBConn, "SELECT EpicorCode, concat(CoName, ' (', EpicorCode, ')') as VendorDisplay FROM `tblVendor` WHERE vendor_status = 'A' and EpicorCode <> '' ORDER BY VendorDisplay");
          while ($value = mysqli_fetch_array($query)) { ?>
            <option value="<?= $value['EpicorCode'] ?>">
              <?= $value['VendorDisplay'] ?>
            </option>
          <?php } ?>
      </tr>
      <tr>
        <td height="26">Item Category : </td>
        <td><select name="CostCat" id="CostCat" onChange="changedCostCat(this)" onKeydown="if(event.keyCode==13) go.focus();">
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
        <td height="26">Item Sub Cat </td>
        <td><select name="CostSubcat" id="CostSubcat" onKeydown="if(event.keyCode==13) go.focus();">
            <option value=""></option>
            <?php echo getCostSubcat('Y'); ?>
          </select></td>
        <td height="26">SR No : </td>
        <td height="26"><input name="sr_no" type="text" size="15" id="sr_no" onKeydown="if(event.keyCode==13) go.focus();">
        </td>
        <td height="26">Service ID</td>
        <td width="1" height="26"><input name="usn" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td width="60" height="26">Project No</td>
        <td width="103" height="26"><input name="project_no" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();">
        </td>
        <td width="60" height="26">WO No: </td>
        <td width="271" height="26"><input name="wo_num" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
      </tr>
      <tr>
        <td height="26">Vendor Circuit ID </td>
        <td height="26"><input name="supplier_circuit_id" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td height="26"> Cost Item ID : </td>
        <td height="26"><input name="cost_item_id" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td height="26" colspan="3">PR Requester: <select name="PRRequester"><?php echo getPRRequester(); ?></select></td>
        <td><input type="hidden" name="textfield"></td>
      </tr>
      <tr>
        <td height="26">PR ID: </td>
        <td height="26"><input name="PRID" type="text" size="15" onKeydown="if(event.keyCode==13) go.focus();"></td>
        <td height="26">Project Manager</td>
        <td height="26"><select name="PM">
            <option value="">All</option><?php echo getPM(); ?>
          </select></td>
        <td height="26" colspan="2">Status <select name="status">
            <option value="%">All</option>
            <option value="Active">Active</option>
            <option value="Ordered">Ordered</option>
          </select></td>
        <td colspan="2"><input type=submit class=buttonflex value="Go" name="go">
          <input type=reset class=buttonflex value="Reset">
          <?php
          #JMWORX Hide Action when no PCC
          $SQL = "Select Region from tblStaffGps where LoginName='$PHP_AUTH_USER' and GroupID='PCC'";
          $reg_res = mysqli_query($insightDBConn, $SQL);
          $reg_row = mysqli_fetch_object($reg_res);
          $tmpRegion = $reg_row->Region;
          if ($tmpRegion) {
          ?>
            <input type=button class=buttonflex value="My Action" onClick='javascript:save1();'>
          <?php } ?>
        </td>
      </tr>
    </table>
  </form>
</BODY>

</HTML>
