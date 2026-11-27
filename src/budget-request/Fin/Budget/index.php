<?php
#File Holder Joseph ITR49688
// 使用 UTF-8 编码
#Added by Joseph ITR49688 - limiting BR access
$GpsAuth = "'BRA','BRA2','BRCF','BRCFO','BREX','BRFC','BRFM','BRGF','BRO','BROPS','BRR','BRS','BRV','CEO','GCFO'";
#========================
header("Content-type:TEXT/HTML;charset=UTF-8");
//header("X-Frame-Options: SAMEORIGIN");
// 导入配置文件和登录验证
// include_once(getenv("INSIGHT_CONFIG"));
//include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
//include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/auth.php");
//include_once($insight_lib_path . "/common.inc.php");
//include_once($insight_helper_path . "/db_helpers.php");
//include_once($insight_phpInc_path . "/function.inc.php");
//include_once($insight_phpInc_path . "/email.inc.php");
// 导入公共函数
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");

//include_once("inc_header.php");

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;
// 导入逻辑处理文件
//include_once 'inc_list.php';
// 读取 payment 状态列表
$RoleData = getBudgetRole();
$RequesterArr = array();
/*$RequesterArr['Sequence']= "1";
$RequesterArr['CodeValue']= "Submit";
$RequesterArr['Role']= "Requester";
array_unshift($RoleData, $RequesterArr);*/
//print_r($RequesterArr);
//$RequesterArr['Role']= "View Only";
//array_push($RoleData, $RequesterArr);
#========================

$Role = '';

$Role = isset($_REQUEST['Role']) ? $_REQUEST['Role'] : '';
if($Role=='' ) { $Role = $RoleData[0]['Role']; }

// 处理状态列表
$StatusArr = array();
$RoleArr = getBRStatusList();
foreach($RoleArr as $row) {
    if($row["Status"]=='Save'){
        $StatusArr[]=array(trim($row["Status"]), 'Save / Denied' );
    } else {
        $StatusArr[]=array(trim($row["Status"]), $row["Status"] );
    }
}
/*foreach($RoleArr as $row) {
  //if (trim($row["Status"])!="Pre-processed" && trim($row["Status"])!="Processed"){
	$StatusArr[]=array(trim($row["Status"])." (On-hold)", $row["Status"]." (On-hold)" );
  //}
}*/

$str_view_only = "View Only";
/*if (findViewOnlyRight($PHP_AUTH_USER) && $Role==""){
	$Role = "View Only";
}*/
$bln_view_only = ($Role==$str_view_only);

function getBRStatusList() {
    $sql ="SELECT DISTINCT s.Description as Status 
  FROM tblGenericCode as s left join  tblGenericCode as r on s.Sequence=r.Sequence and r.CodeType='BRStatus' and r.CodeCat='Role' 
  WHERE s.CodeType='BRStatus' AND s.CodeCat='Status2' GROUP BY s.Sequence ORDER BY s.Sequence ASC";
    $StatusArr = getQueryResult($sql);
    return $StatusArr;
}

function getRoleList($role) {
    $sql = "SELECT DISTINCT ActionUser, tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname FROM `tblPCActFlow`, tblStaffInfo 
	WHERE tblStaffInfo.LoginName = tblPCActFlow.ActionUser AND `LevelInd` ='BR' AND ActionUser !='' AND `Role` ='$role' 
	ORDER BY tblStaffInfo.StaffNameLast ASC";
    $Data = getQueryResult($sql);
    $dataArr = array();
    foreach($Data as $row ){
        $dataArr[] = array($row['ActionUser'], getUserFullName($row));
    }
    return createOptionHtml($dataArr, '' );
}

// Kavis Task 24617
function getCreateUserList() {
    $sql = "SELECT DISTINCT tblBRBudget.CreateUser, tblStaffInfo.StaffNameFirst, tblStaffInfo.StaffNameLast, tblStaffInfo.StaffNickname FROM `tblBRBudget` LEFT JOIN tblStaffInfo ON tblBRBudget.CreateUser = tblStaffInfo.LoginName ORDER BY tblBRBudget.CreateUser ASC";
    $Data = getQueryResult($sql);
    $dataArr = array();
    foreach($Data as $row ){
        $dataArr[] = array($row['CreateUser'], getUserFullName($row));
    }
    // kavis add sorting logic
    function cmp($a, $b) {
        if ($a[1] == $b[1]) {
            return 0;
        } else {
            return ($a[1] < $b[1]? -1: 1);
        }
    }
    usort($dataArr, "cmp");
    return createOptionHtml($dataArr, '' );
}

function getCostType() {
    $sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 ORDER BY Sequence";
    $Data = getQueryResult($sql);
    $dataArr = array();
    foreach($Data as $row ){
        $dataArr[] = array($row['CodeValue'], $row['Description']);
    }
    return createOptionHtml($dataArr, '' );
}
$my_csrf_token = csrfToken();

?>
<html>
<head>
    <meta http-equiv="content-type" content="TEXT/HTML; charset=UTF-8">
    <link REL="STYLESHEET" TYPE="text/css" href="../../mainStyle.css" >
    <!--<script type="text/javascript" src="jquery.js" ></script>-->
    <script type="text/javascript" src="jquery-3.7.1.min.js" ></script>
    <script type="text/javascript" src="jquery-migrate-1.4.1.min.js" ></script>
    
    <script type="text/javascript" src="script_common.js" ></script>
    <script type="text/javascript" src="date_input.js" ></script>
    <style type="text/css">
        body{padding:0px; margin:0px; }
        td {
            background-color:#BDD6DD;
            height:25px;
            padding:2px;
        }
        #PageLabelDiv {height:26px; text-align:center; width:100%; }
        #PageLabelDiv table { list-style-type:none; padding:0px; margin: 0px auto; margin-top:5px;  }
        #PageLabelDiv a { color:#000000; text-decoration:none;}
        #PageLabelDiv a:hover { color:#0000ff; text-decoration:none;}
        #PageLabelDiv td {padding:0px; margin:0px; padding-bottom:2px; }
        .list_left{   height:22px; width:6px;   vertical-align:bottom; background-image:url('list_left.gif'); }
        .list_right{  height:22px; width:6px; vertical-align:bottom; background-image:url('list_right.gif'); }
        .list_middle{ height:22px; vertical-align:bottom; background-image:url('list_middle.gif'); padding-left:2px; padding-right:2px; }

        .list_left2{   height:22px; width:6px;   vertical-align:bottom; background-image:url('list_left2.gif'); }
        .list_right2{  height:22px; width:6px; vertical-align:bottom; background-image:url('list_right2.gif'); }
        .list_middle2{ height:22px; vertical-align:bottom; background-image:url('list_middle2.gif'); padding-left:2px; padding-right:2px; }
        .search_label { height:28px; border:solid 0px #ff0000; overflow:visible; }
        .button-standard{width:100px;}
        .inputDateYear { width:55px; }
        .inputDateMonth{ width:50px; }
        .inputDateDay{ width:50px; }
    </style>
    <!--[if !IE]><!-->
    <style type="text/css">
        td { font-family:Arial,Geneva,sans-serif; }
        th { font-family:Arial,Geneva,sans-serif; }
        div { font-family:Arial,Geneva,sans-serif; }
        body { font-family:Arial,Geneva,sans-serif; }
    </style>
    <!--<![endif]-->
    <script type="text/javascript">
        window.onload = function () {
            resizeWindow();
        }
        window.onresize= function () {
            resizeWindow();
        }
        function resizeWindow() {
            iframeObj = document.getElementById("PaymentIframe");
            bodyHeight = document.body.clientHeight;
            iframeObj.style.height = (parseInt(bodyHeight)-188)+"px";
            var clientWidth = document.body.clientWidth;
            var newWidth = clientWidth - 1000;
            if(newWidth<0){ newWidth = 0; }
            // $("#EmptyColumn").css("width", newWidth+"px");
        }

        function ListMouoseOver(obj){
            var leftObj = $(obj).prev("TD");
            var rightObj = $(obj).next("TD");
            // 改变背景
            leftObj.attr("class","list_left2");
            $(obj).attr("class","list_middle2");
            rightObj.attr("class","list_right2");
        }
        function ListMouseOut(obj) {
            var leftObj = $(obj).prev("TD");
            var rightObj = $(obj).next("TD");
            // 恢复背景
            leftObj.attr("class","list_left");
            $(obj).attr("class","list_middle");
            rightObj.attr("class","list_right");
        }
        function resetIsMyAction() {
            $("#IsMyAction").val("");
        }
        // 普通查询
        function searchSubmit(){
            // $("#IsMyAction").val("");
            return true;
        }
        // My Action 查询
        function SearchMyAction(){
            $("#IsMyAction").val("Y");
            $("#searchForm").submit();
        }
    </script>
</head>
<body >
<div id="PageLabelDiv" >

    <table cellpadding="0" cellspacing="0" border="0">
        <tr>
            <?php
            foreach($RoleData as $row) {
                if($Role==$row['Role']){
                    echo '<td class="list_left2" ></td>';
                    echo '<td class="list_middle2">'.
                        //'<b>'.$row['Description'].'</b></td>';
                        '<b>'.$row['Role'].'</b></td>';
                    echo '<td class="list_right2"></td>';
                } else {
                    echo '<td class="list_left" ></td>';
                    echo '<td class="list_middle" onmouseover="ListMouoseOver(this)" onmouseout="ListMouseOut(this)" >'.
                        //  '<a href="list.php?Role='.$row['Role'].'" >'.$row['Description'].'</a></td>';
                        '<a href="index.php?Role='.$row['Role'].'" >'.$row['Role'].'</a></td>';
                    echo '<td class="list_right"></td>';
                }
            }
            // view only tab
            /*if (findViewOnlyRight($PHP_AUTH_USER)) {
                //if ($bln_view_only){
                if ($bln_view_only || $Role==''){
                    echo '<td class="list_left2" ></td>';
                    echo '<td class="list_middle2">'.
                        //'<b>'.$row['Description'].'</b></td>';
                        '<b>'.$str_view_only.'</b></td>';
                    echo '<td class="list_right2"></td>';
                } else {
                    echo '<td class="list_left" ></td>';
                    echo '<td class="list_middle" onmouseover="ListMouoseOver(this)" onmouseout="ListMouseOut(this)" >'.
                    //  '<a href="list.php?Role='.$row['Role'].'" >'.$row['Description'].'</a></td>';
                    '<a href="list.php?Role='.$str_view_only.'" >'.$str_view_only.'</a></td>';
                    echo '<td class="list_right"></td>';
                }
            }*/
            ?>
        </tr>
    </table>
</div>
<div>
    <form action="search.php" target="PaymentIframe" method="post" name="searchForm" id="searchForm"
          onsubmit="return searchSubmit();" style="margin:0px; padding:0px; "  >
        <input type="hidden" name="isSearch" value="Y" />
        <input type="hidden" name="Role" value="<?php echo $Role; ?>" />
        <input type="hidden" name="IsMyAction" id="IsMyAction" value="" />
        
        <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />

        <table cellpadding="0" cellspacing="0" border="0" width="100%" height="130px" >
            <tr>
                <td width="10%">Budget Request ID :</td>
                <td width="20%"><input name="BRID" id="BRID" value="" /></td>
                <td width="10%">Budget Request Status :</td>
                <td width="20%">
                    <select name="BudgetStatus" id="BudgetStatus" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo createOptionHtml($StatusArr) ?>
                    </select>
                </td>
                <td width="10%">SR Number :</td>
                <td width="20%"><input name="SRNum" id="SRNum" onChange="formatCode(this,'SR');" value="" /></td>
            </tr>
            <tr>
                <td>Sales Project ID :</td>
                <td><input name="SalesProjectID" id="SalesProjectID" onChange="formatCode(this,'SP');" value="" /></td>
                <td>Project No :</td>
                <td><input name="ProjectNum" id="ProjectNum" value="" /></td>
                <td>Project Name :</td>
                <td><input name="ProjectName" id="ProjectName" value="" /></td>
            </tr>
            <tr>
                <td>Requester :</td>
                <td>
                    <select name="Requester" id="Requester" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getRoleList('Requester'); ?>
                    </select>
                </td>
                <td>Approver :</td>
                <td>
                    <select name="Approver" id="Approver" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getRoleList('Approver'); ?>
                    </select>
                </td>
                <td>Verifier :</td>
                <td>
                    <select name="Verifier" id="Verifier" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getRoleList('Verifier'); ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Project Manager :</td>
                <td>
                    <select name="ProjectManager" id="ProjectManager" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getProjectManagerList()?>
                    </select>
                </td>
                <td>Project Initiator :</td>
                <td>
                    <select name="ProjectInitiator" id="ProjectInitiator" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getProjectInitiatorList()?>
                    </select>
                </td>
                <td>Project Sponsor :</td>
                <td>
                    <select name="ProjectSponsor" id="ProjectSponsor" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getProjectSponsorList()?>
                    </select>
                </td>
            </tr>
            <!-- <tr>
                <td>Cost Type :</td>
                <td>
                    <select name="CostType" id="CostType" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getCostType()?>
                    </select>
                </td>
                <td>Budget creation date range :</td>
                <td>
                    <table cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td>From :</td>
                            <td><div id="FmCreateDateDiv"><script type="text/javascript" >dateInput('FmCreateDateDiv','FmCreateDate','','15','50')</script></div></td>
                        </tr>
                        <tr>
                            <td>To :</td>
                            <td><div id="ToCreateDateDiv"><script type="text/javascript" >dateInput('ToCreateDateDiv','ToCreateDate','','15','50')</script></div></td>
                        </tr>
                    </table>
                </td>
                <!- Kavis: task 28681 ->
                <td>WO # :</td>
                <td><input name="wo" id="wo" value=""/></td>
            </tr>-->
            <tr>
             	<td rowspan=2>Cost Type :</td>
                <td rowspan=2>
                    <select name="CostType" id="CostType" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getCostType()?>
                    </select>
                </td>
                <td rowspan=2>Budget creation date range :</td>
                <td><span>From : </span><div id="FmCreateDateDiv" style="display:inline-block;"><script type="text/javascript" >dateInput('FmCreateDateDiv','FmCreateDate','','15','50')</script></div></td>
                <td>WO # :</td>
                <td><input name="wo" id="wo" value=""/></td>
            </tr>
            <tr>
            <td><span style="margin-right: 17px">To : </span><div id="ToCreateDateDiv" style="display:inline-block;"><script type="text/javascript" >dateInput('ToCreateDateDiv','ToCreateDate','','15','50')</script></div></td>
            <td>Service ID : </td>
                <td><input name="USN" id="USN" value=""/></td>
            </tr>
            <!-- Kavis: task 24617 -->
            <tr>
                <td>BR Creator :</td>
                <td>
                    <select name="Creator" id="Creator" style="width:100%">
                        <option value="" selected >ALL</option>
                        <?php echo getCreateUserList(); ?>
                    </select>
                </td>
                <td>Pop ID :</td>
                <td><input name="PopID" id="PopID" value=""/></td>
                <td colspan="2" align="right">
                    <input type="submit" name="Go" value=" Go " onclick="resetIsMyAction()" class="button-standard"/>&nbsp;

                    <input type="reset"  name="reset" value="Reset" onclick="setDataInputValue('FmCreateDate','0000-00-00');setDataInputValue('ToCreateDate','0000-00-00');" class="button-standard"/>&nbsp;
                    <?php if ($Role=='Requester') { ?>
                        <input type="button" name="Add" value="New Budget" onclick="openWindow('budget_approval.php', 1018, screen.availHeight, 1)" class="button-standard"/>&nbsp;
                    <?php } ?>
                    <?php if (!$bln_view_only) { ?>
                        <input type="button" name="Add" value="My Action" onclick="SearchMyAction()" class="button-standard"/>
                    <?php } ?>
                </td>
            </tr>
        </table>


    </form>
</div>
<!--<div style="margin-top:0px; ">-->
<iframe id="PaymentIframe" name="PaymentIframe" width="100%" height="100%" src="search.php" frameborder="0" ></iframe>
<!--</div>-->

</body>
</html>

