<?php 


header("Content-type:TEXT/HTML;charset=UTF-8");
$GpsAuth="PCU";

include_once(getenv("INSIGHT_CONFIG"));
include($insight_phpInc_path . "/encrypt.inc.php");
include($insight_phpInc_path . "/auth.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include 'public_function.php';

// $defSignedCoId=7;
function getSignedCompany($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select ID, CoName from tblRegisteredCo where Active_Purchase=1 ";
  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $dataArr[]=$row;
  }
  // 如果需要直接输出 option
  if($htmlOption=='Y') {
    global $defSignedCoId;
    return createOptionHtml($dataArr, $defSignedCoId);
  }
  return $dataArr;
}

// 处理 CostType , $CodeCat为第一条件, CostType and CostCat must have same CodeCat value
$CodeCat = '';
function getCostType($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  global $CodeCat,$defCostType;
  $optionArr = array();
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostType' order by Sequence,Description ";
  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $dataArr[]=$row;
    $optionArr[]=array($row[1],$row[2], 'CodeCat="'.$row[0].'"');
  }
  $CodeCat = $dataArr[0][0];
  if($htmlOption=='Y') {
    array_unshift($optionArr, array('','ALL'));
    return createOptionHtml($optionArr, $defCostType);
  }
  return $dataArr;
}

// 处理 CostCat
$jsonCostCatStr = '';
function getCostCat($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  global $CodeCat, $defCostCat, $jsonCostCatStr;
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostCat'";
  $coResult = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($coResult)) {
    $dataArr[]=$row;
  }
  // 根据 $CodeCat 选择 CostCat
  $jsonCostCatArr = array();
  $curCostCatArr = array();
  foreach($dataArr as $row) {
    if($row[0]==$CodeCat) {
      $curCostCatArr[]=array($row[1], $row[2]);
    }
    $jsonCostCatArr[$row[0]][]=$row;
  }
  $defCostCat=($curCostCatArr[0][0] ?? "");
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
    return createOptionHtml($curCostCatArr, '');
  }
  return $dataArr;
}
// 先执行一次, 这样能保证在页面前部分中的js 能读取 $jsonCostCatStr
getCostCat();

// 处理 CostSubcat
$jsonCostSubcatStr = '';
function getCostSubcat($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  global $defCostCat,$defCostSubcat, $jsonCostSubcatStr;
  // 如果 CostCat初始值为空, 则需要选择 CostCat 列表中的第一项
  if($defCostCat=='') {
    $costCatArr = getCostCat();
    $defCat = $costCatArr[0][0];
  } else {
    $defCat = $defCostCat;
  }
  // 查询 CostSubcat 值
  $sql = "select CodeCat, CodeValue, Description from tblGenericCode where CodeType='CostSubcat' ";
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

// 处理 ReachCost
function getReachCost($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='ReachCost' ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defReachCost;
    return createOptionHtml($dataArr, $defReachCost);
  }
  return $dataArr;
}

// 处理 UOM
function getUOM($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='UOM' ";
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
function getCurrency($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select distinct Currency from tblCountry order by Currency";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defCurrency;
    return createOptionHtml($dataArr, $defCurrency);
  }
  return $dataArr;
}

// 处理CCC 并能处理默认值
function getCCC($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select ID,CCC from tblCCC where Active=1";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defCCC;
    return createOptionHtml($dataArr, $defCCC);
  }
  return $dataArr;
}

function getVendorType($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='VendorType' order by Sequence,Description ";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    array_unshift($dataArr, array('ALL','ALL'));
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}

// 处理
function getVendorCode($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select EpicorCode,CoName,vendor_type as VendorType from tblVendor where vendor_status = 'A' and ".
      "vendor_type in (select CodeValue from tblGenericCode where CodeType = 'VendorType' and ActiveFlag = 1)".
      "and EpicorCode like 'VN%' order by CoName";

  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
  // $row[1] = mb_convert_encoding($row[1],'UTF-8','ISO-8859-1');
    $row[1]=$row[1].' ('.$row[0].')';
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorCode;
    array_unshift($dataArr, array('','ALL'));
    return createOptionHtml($dataArr, $defVendorCode);
  }
  return $dataArr;
}

//读取用户列表
function getRequesterUser() {
  $sql = ' select distinct c.RequestUser, StaffNameFirst, StaffNameLast, StaffNickname, concat( StaffNameFirst, " ", StaffNameLast, " ", StaffNickname ) as UserName '.
      'from tblPCCostItem c, tblStaffInfo s where s.LoginName = c.RequestUser '.
      'order by concat(StaffNameLast, StaffNameFirst, StaffNickname) ';
  $Arr = getQueryResult($sql,'Y');
  foreach($Arr as $k=>$row) {
    $Arr[$k]['FullName'] = getUserFullName($row);
  }

  foreach($Arr as $row) {
    echo '<option value="'.$row['RequestUser'].'" >'.$row['FullName'].'</option>';
  }
}

?>
<html>
  <head>
    <meta http-equiv="content-type" content="TEXT/HTML; charset=UTF-8">
    <link rel="STYLESHEET" type="text/css" href="<?php echo $insight_root?>/mainStyle.css" >
    <script src="<?php echo $insight_root?>/mainFunction.js"></script>
    <script type="text/javascript" src="jquery.js" ></script>
    <script type="text/javascript" src="costitem.js" ></script>
    <style type="text/css">
      body {padding:0px; margin:0px;}
      td { height:25px; background-color:#BDD6DD; padding:2px;}
      .list_label { height:28px; border: solid 0px #ff0000; overflow:hidden; }
    .style3 {height: 28px; border: solid 0px #ff0000; overflow: hidden; font-size: 10px; }
    </style>
    <script type="text/javascript">
      $(document).ready(function(){
        var vcw = $("#VendorCode").attr("clientWidth");
        if(vcw>400) { $("#VendorCode").css("width", "400px"); }
      });

      window.onload = function () {
        resizeWindow();
      }
      window.onresize= function () {
        resizeWindow();
      }
      function resizeWindow() {
        iframeObj = document.getElementById("CostIframe");
        bodyHeight = document.body.clientHeight;
        iframeObj.style.height = (parseInt(bodyHeight)-130)+"px";
      }

      // CostType 选择项变化时
      function changedCostType(obj) {
        var optionIndex =obj.selectedIndex;
        var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
        // 删除现有的 option
        var CostCatObj = document.getElementById("CostCat");
        var optionOldLen = CostCatObj.length;
        for(i=0;i<optionOldLen;i++) {
          CostCatObj.options[0]=null;
        }
        // 读取 CostCat option 中的值
        var jsStr = "jsonCostCat."+codeCat;
        try {
          var jsonOption = eval(jsStr);
          if(jsonOption!=undefined ) {
            // 生成 CostCat 的 option
            var optionNewLen = jsonOption.length;
            for(i=0; i<optionNewLen; i++ ) {
              var optionStr = jsonOption[i];
              var optionArr = optionStr.split("_,_");
              CostCatObj[i+1]=new Option(optionArr[1],optionArr[0]);
            }
          }
        } catch(e) {}
        // 处理 CostCat, 默认是选择了option 的第一项
        CostCatObj = document.getElementById("CostCat");
        changedCostCat(CostCatObj);
      }

      // CostCat 选择项变化时
      function changedCostCat(obj) {
        var optionIndex = obj.selectedIndex;
        var optionValue = "";
        if(optionIndex>=0) {
          optionValue = obj.options[optionIndex].value;
        }
        // 删除 CostSubcat 的 option
        var CostSubcatObj = document.getElementById("CostSubcat");
        var optionOldLen = CostSubcatObj.length;
        for(i=0;i<optionOldLen;i++) {
          CostSubcatObj.options[0]=null;
        }
        // 读取 CostSubcat option 中的值
        var jsStr = "jsonCostSubcat."+optionValue;
        try{
          var jsonOption = eval(jsStr);
          if(jsonOption!=undefined ) {
            var optionNewLen = jsonOption.length;
            for(i=0; i<optionNewLen; i++ ) {
              var optionStr = jsonOption[i];
              var optionArr = optionStr.split("_,_");
              CostSubcatObj[i+1]=new Option(optionArr[1],optionArr[0]);
            }
          }
        } catch(e) {}
      }
      // 页面输出的 json对象
      var jsonCostCat = <?php  echo $jsonCostCatStr; ?>;
      var jsonCostSubcat = <?php  echo $jsonCostSubcatStr; ?>;

      // 查询时参数选择
      function searchSubmit() {
        var textObjects = $("#searchForm :text");
        var selectObject = $("#searchForm select");
        var hasText = false;

        var submitBut = document.activeElement.name;
        if(submitBut=="active") {
          return true;
        }

        // check text
        $("#searchForm :text").each( function() {
          var v = $.trim(($(this).val()));
          if(v!="") { hasText = true;};
        });
        // check select
        $("#searchForm select").each( function() {
          var v = $.trim(($(this).val()));
          if(v!="" && v!="ALL") { hasText = true;};
        });
        if(hasText) {
          return true;
        }
        alert("Pleaes enter at least 1 selection criteria");
        return false;
      }
    </script>
  </head>
  <body>
    <!-- version 0807_2 -->
    <div>
      <form action="cost_search.php" target="CostIframe" method="post" name="searchForm" id="searchForm"
            onsubmit="return searchSubmit();" style="margin:0px; padding:0px; "  >
        <input type="hidden" name="isSearch" value="Y" />
        <table cellpadding="0" cellspacing="0" border="0" width="100%" >
          <tr>
            <td><div class="list_label">Charge To Company:</div></td>
            <td >
              <select name="SignedCo" id="SignedCo" style="width:280px;" >
                <option value="" ></option>
                <?php  echo getSignedCompany('Y', ($InvHeaderData['SignedCo'] ?? "") ); ?>
              </select>
            </td>
            <td><div class="list_label">Vendor Type:</div></td>
            <td>
              <select name="VendorType" id="VendorType" onchange="changVendorType(this)" >
                <?php  echo getVendorType('Y'); ?>
              </select>
            </td>
            <td><div class="list_label">PO Number:</div></td>
            <td><input type="text" name="PONum" id="PONum" value="" /></td>
            <td><div class="list_label">SR Number:</div></td>
			<td><table><tr>
            <td>
              <input type="text" name="SRNum" id="SRNum" value="" style="width:80px;" />
            </td>
			<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
			<td><div class="list_label">Service ID:</div></td>
            <td>
              <input type="text" name="USN" id="USN" value="" style="width:80px;" />
            </td>
			</tr></table></td>
            <td rowspan="5" width="20%" >&nbsp;</td>
          </tr>
          <tr>
            <td>Vendor:</td>
            <td colspan="3" >
              <select name="VendorCode" id="VendorCode" >
                <?php  echo getVendorCode('Y'); ?>
              </select>
            </td>
            <td><div class="list_label">Cost Item ID:</div></td>
            <td ><input type="text" name="ID" id="ID" value="" style="width:80px;" /></td>
            <td><div class="list_label">Project No:</div></td>
            <td ><input type="text" name="ProjectNum" id="ProjectNum" value="" />&nbsp;&nbsp;&nbsp;&nbsp;</td>
          </tr>
          <tr>
            <td>Vendor Circuit ID/</td>
            <td><input type="text" name="VendorCircuitID" id="VendorCircuitID" value="" /></td>
            <td>WO No:</td>
            <td><input type="text" name="WONum" id="WONum" value="" /></td>
            <td>Status:</td>
            <td>
              <select name="ItemStatus" id="ItemStatus" >
                <option value="ALL" selected >ALL</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
              </select>
            </td>
            <td >Requester: </td>
            <td>
              <select name="RequestUser" id="RequestUser" >
                <option value="" >ALL</option>
                <?php  getRequesterUser(); ?>
              </select>
            </td>
          </tr>
          <tr>
            <td>Order No </td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td >&nbsp;</td>
            <td>&nbsp;</td>
          </tr>
          <tr>
            <td colspan="8" align="right">
              <input type="submit" name="Go" value=" Go " >&nbsp;&nbsp;
              <input type="reset"  name="reset" value="Reset" >&nbsp;&nbsp;
              <input type="button" name="Add" value="New Cost Item" onclick="javascript:openCIWindow('add_new.php')" />&nbsp;&nbsp;
              <input type="submit"  name="active" value="My Action"  >&nbsp;&nbsp;
            </td>
          </tr>
        </table>
      </form>
    </div>
    <div style="margin-top:5px; ">
      <iframe id="CostIframe" name="CostIframe" width="100%" height="500" src="cost_search.php" frameborder="0" ></iframe>
    </div>

  </body>
</html>


