<?php // Author: Kavis Yiu kkwyiu@pccwglobal.com
// for production DB: insert into tblMenu values ('', '203', '11.5', 'Budget WO Report', 'P', '0', 'Fin/Budget/BudgetReport.php', '', '#F2AEAD', '', '2')
$GpsAuth = NULL;

include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
global $insightDBLink;
global $PHP_AUTH_USER;
global $insight_lib_url;
global $purchase_request_root;

// reform the visualize BR / PR ID
function reformBRID($n, $s = 1) {
	if (preg_match("/^(BR)?(\d{1,8})$/i", $n, $m)) {
		return ($s? "BR".str_pad((int)$m[2], 8, "0", STR_PAD_LEFT): (int)$m[2]);
	}
	return "";
}

$BRStatus = null;
$CreateUser = null;
$CostType = null;
$Sponsor = null;
$Initiator = null;
$Manager = null;
$ProjectName = null;
$ProjectNum = null;
$SalesProjectID = null;
$SRNum = null;
$WO = null;
$MYBR = null;
$Requester = null;
$Approver = null;
$Verifier = null;
$DateTo = null;
$DateFrom = null;
$submit = null;

$BRID_WONumList = array();
$BRID_StatusList = array();
$WONum_PRIDList = array();
$PRID_InfoArray = array();
$PRID_LineDesc = array();

// set post variables
foreach ($_POST as $k => $v) { $$k = $v; }

$json = array("BRID_WONumList" => "", "WONum_PRIDList" => "", "PRID_InfoArray" => "");

// search the related stuff by BR ID / my action
if (isset($action) && $action == "export" || implode("", array_values($_POST)) && (empty($BRID) || ($BRID = reformBRID($BRID, 0))) && (empty($DateFrom) || preg_match("/^\d{4}\-\d{2}\-\d{2}$/i", $DateFrom)) && (empty($DateTo) || preg_match("/^\d{4}\-\d{2}\-\d{2}$/i", $DateTo))) {
	if (isset($action) && $action == "export" && !($BRID = reformBRID($BRID, 0)) && empty($WO)) {
		exit("Please enter a valid BR ID !");
	}



	// find the WONum from the BR ID / my action
	$q = mysqli_query($insightDBLink,"SELECT DISTINCT BRID, BRStatus, WONum FROM tblBRBudgetLine bl LEFT JOIN tblBRBudget br ON bl.BRID = br.ID WHERE ".($DateTo? "br.CreateDate <= '$DateTo' AND ": "").($DateFrom? "br.CreateDate >= '$DateFrom' AND ": "").($BRStatus? "BRStatus = '$BRStatus' AND ": "").($CreateUser? "br.CreateUser = '$CreateUser' AND ": "").($CostType? "CostType = '$CostType' AND ": "").($Sponsor? "ProjectSponsor = '$Sponsor' AND ": "").($Initiator? "ProjectInitiator = '$Initiator' AND ": "").($Manager? "ProjectManager = '$Manager' AND ": "").($ProjectName? "ProjectName LIKE '%$ProjectName%' AND ": "").($ProjectNum? "ProjectNum = '$ProjectNum' AND ": "").($SalesProjectID? "SalesProjectID = '$SalesProjectID' AND ": "").($SRNum? "SRNum = '$SRNum' AND ": "").($WO? "WONum = '$WO'": "WONum IS NOT NULL AND WONum != ''")." AND BRID IN (SELECT DISTINCT br.id FROM tblBRBudget br INNER JOIN tblPCActFlow af ON br.ID = ReferenceID WHERE ".($BRID? "br.ID = '$BRID' AND ": "")."LevelInd = 'BR'".($MYBR? " AND (br.CreateUser = '$PHP_AUTH_USER' OR ActionUser = '$PHP_AUTH_USER')": "").($Verifier? " AND Role = 'Verifier' AND ActionUser = '$Verifier'": "").($Approver? " AND Role = 'Approver' AND ActionUser = '$Approver'": "").($Requester? " AND Role = 'Requester' AND ActionUser = '$Requester'": "").") ORDER BY BRID, WONum");
	while ($r = mysqli_fetch_assoc($q)) {
		$BRID_WONumList[$r["BRID"]][] = $r["WONum"];
		$BRID_StatusList[$r["BRID"]] = $r["BRStatus"];
	}
	mysqli_free_result($q);

	// find the PR ID from the WONum
	foreach (array_unique(call_user_func_array("array_merge", array_values($BRID_WONumList))) as $WONum) {
		$q = mysqli_query($insightDBLink,"SELECT DISTINCT d.ReqID FROM tblPCCostItem c LEFT JOIN tblPCReqDetail d ON c.ReqDetailID = d.ID WHERE c.WONum = '$WONum' AND d.ReqID IS NOT NULL ORDER BY d.ReqID");
		while ($r = mysqli_fetch_assoc($q)) {
			$WONum_PRIDList[$WONum][] = $r["ReqID"];
		}
		mysqli_free_result($q);
	}

	// find the PR information from the PR ID
	$q = mysqli_query($insightDBLink,"SELECT ReqID, Currency, ExRate_USD, SUM(UnitCost * Quantity) AMOUNT, h.Description HD, d.Description LD FROM tblPCReqDetail d LEFT JOIN tblPCReqHeader h ON d.ReqID = h.ID WHERE ReqID IN (".implode(",", array_values(call_user_func_array("array_merge", array_values($WONum_PRIDList)))).") GROUP BY ReqID ORDER BY ReqID");
	while ($r = mysqli_fetch_assoc($q)) {
		$PRID_InfoArray[$r["ReqID"]] = array($r["Currency"], $r["ExRate_USD"], round($r["AMOUNT"], 2));

		$PRID_LineDesc[$r["ReqID"]][0] = (empty($r["HD"])? "": $r["HD"]);
		if (!empty($r["LD"]) && !in_array($r["LD"], $PRID_LineDesc[$r["ReqID"]])) { $PRID_LineDesc[$r["ReqID"]][] = $r["LD"]; }
	}
	mysqli_free_result($q);

	// export function
	if (isset($action) && $action == "export") {
		// set header as a csv file to be downloaded
		header("Content-type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=WO_usage_report.csv");

		$file = fopen("php://output", "w");
		fwrite($file, "BR ID,BR Status,WO No.,WO usage");

		$g = array();
		$c = array(0, 0, "amount" => 0, "total" => 0);
		foreach (array_keys($BRID_WONumList) as $BRID) {
			$g[$c[0]][0] = $BRID;
			$g[$c[0]++][1] = $BRID_StatusList[$BRID];

			foreach ($BRID_WONumList[$BRID] as $WO) {
				if ($g[0][2] != $WO) {
					$g[$c[1]][2] = $WO;

					$c["amount"] = 0;
					foreach ($WONum_PRIDList[$WO] as $PRID) {
						$c["amount"] += round($PRID_InfoArray[$PRID][1] * $PRID_InfoArray[$PRID][2] * 100) / 100;
					}
					$c["total"] += $c["amount"];

					$g[$c[1]++][3] = number_format($c["amount"], 2, ".", ",");
				}
			}
		}

		$c[0] = count($g);
		for ($i=0; $i<$c[0]; ++$i) {
			fwrite($file, "\r\n".'"'.$g[$i][0].'","'.$g[$i][1].'","'.str_replace('"', '\"', $g[$i][2]).'","'.$g[$i][3].'"');
		}
		fwrite($file, "\r\n\r\n".',,Total USD,"'.number_format($c["total"], 2, ".", ",").'"');

		fclose($file);
		exit;
	}

	// prepare json string for javascript
	foreach ($BRID_WONumList as $k => $v) {
		$json["BRID_WONumList"] .= ', "'.$k.'": ["'.implode('","', $v).'"]';
	}
	foreach ($WONum_PRIDList as $k => $v) {
		$json["WONum_PRIDList"] .= ', "'.$k.'": ["'.implode('","', $v).'"]';
	}
	foreach ($PRID_InfoArray as $k => $v) {
		$json["PRID_InfoArray"] .= ', "'.$k.'": ["'.implode('","', $v).'"]';
	}
	foreach ($PRID_LineDesc as $k => $v) {
		$json["PRID_LineDesc"] .= ', "'.$k.'": ["'.implode('","', $v).'"]';
	}
}

// build filter criteria
$RequesterList = '<option value=""'.($Requester? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT ActionUser, StaffNameFirst, StaffNameLast, StaffNickname FROM tblPCActFlow af INNER JOIN tblStaffInfo si ON af.ActionUser = si.LoginName WHERE af.LevelInd = 'BR' AND Role = 'Requester' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["ActionUser"]);
	$RequesterList .= '<option value="'.$r["ActionUser"].'"'.($Requester == $r["ActionUser"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$ApproverList = '<option value=""'.($Approver? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT ActionUser, StaffNameFirst, StaffNameLast, StaffNickname FROM tblPCActFlow af INNER JOIN tblStaffInfo si ON af.ActionUser = si.LoginName WHERE af.LevelInd = 'BR' AND Role = 'Approver' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["ActionUser"]);
	$ApproverList .= '<option value="'.$r["ActionUser"].'"'.($Approver == $r["ActionUser"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$VerifierList = '<option value=""'.($Verifier? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT ActionUser, StaffNameFirst, StaffNameLast, StaffNickname FROM tblPCActFlow af INNER JOIN tblStaffInfo si ON af.ActionUser = si.LoginName WHERE af.LevelInd = 'BR' AND Role = 'Verifier' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["ActionUser"]);
	$VerifierList .= '<option value="'.$r["ActionUser"].'"'.($Verifier == $r["ActionUser"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$ManagerList = '<option value=""'.($Manager? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT si.LoginName, StaffNameFirst, StaffNameLast, StaffNickname from tblStaffGps sg INNER JOIN tblStaffInfo si where sg.LoginName = si.LoginName AND GroupID = 'BRR' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["LoginName"]);
	$ManagerList .= '<option value="'.$r["LoginName"].'"'.($Manager == $r["LoginName"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$InitiatorList = '<option value=""'.($Initiator? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT LoginName, StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE DateQuit IS NULL ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["LoginName"]);
	$InitiatorList .= '<option value="'.$r["LoginName"].'"'.($Initiator == $r["LoginName"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$SponsorList = '<option value=""'.($Sponsor? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT si.LoginName, StaffNameFirst, StaffNameLast, StaffNickname from tblStaffGps sg INNER JOIN tblStaffInfo si where sg.LoginName = si.LoginName AND GroupID = 'BRS' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["LoginName"]);
	$SponsorList .= '<option value="'.$r["LoginName"].'"'.($Sponsor == $r["LoginName"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$CostTypeList = '<option value=""'.($CostType? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 ORDER BY Sequence");
while ($r = mysqli_fetch_assoc($q)) {
	$CostTypeList .= '<option value="'.$r["CodeValue"].'"'.($CostType == $r["CodeValue"]? ' selected="true"': "").'>'.$r["Description"].'</option>';
}
mysqli_free_result($q);

$CreateUserList = '<option value=""'.($CreateUser? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT br.CreateUser, StaffNameFirst, StaffNameLast, StaffNickname FROM tblBRBudget br LEFT JOIN tblStaffInfo si on br.CreateUser = si.LoginName WHERE br.CreateUser != '' ORDER BY StaffNameFirst, StaffNameLast, StaffNickname");
while ($r = mysqli_fetch_assoc($q)) {
	$name = ($r["StaffNameFirst"]? ", ".$r["StaffNameFirst"]: "");
	$name .= ($r["StaffNameLast"]? ", ".$r["StaffNameLast"]: "");
	$name .= ($r["StaffNickname"]? ", ".$r["StaffNickname"]: "");
	$name = ($name? substr($name, 2): $r["CreateUser"]);
	$CreateUserList .= '<option value="'.$r["CreateUser"].'"'.($CreateUser == $r["CreateUser"]? ' selected="true"': "").'>'.$name.'</option>';
}
mysqli_free_result($q);

$BRStatusList = '<option value=""'.($BRStatus? "": ' selected="true"').'>- ALL -</option>';
$q = mysqli_query($insightDBLink,"SELECT DISTINCT BRStatus FROM tblBRBudget WHERE BRStatus != '' ORDER BY BRStatus");
while ($r = mysqli_fetch_assoc($q)) {
	$BRStatusList .= '<option value="'.$r["BRStatus"].'"'.($BRStatus == $r["BRStatus"]? ' selected="true"': "").'>'.$r["BRStatus"].'</option>';
}
mysqli_free_result($q);

mysqli_close($insightDBLink);
?><!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8"/>
	<title>Budget Report</title>
	<style>/* Reset.css */
		body,h1,h2,h3,h4,h5,h6,p,blockquote,th,td,div,dl,dt,dd,ul,ol,li,pre,code,form,fieldset,legend,input,button,textarea{margin:0;padding:0}
		body,td,th{font: 100%/1 微軟正黑體, Verdana, Geneva, sans-serif}
		h1,h2,h3,h4,h5,h6{font-size:100%;font-weight:normal}
		blockquote,q{quotes:none}
		ol,ul{list-style:none outside none}
		table{border-collapse:collapse;border-spacing:0}
		caption,th{text-align:left}
		sup,sub{font-size:100%;vertical-align:baseline}
		input,button,textarea,select,optgroup,option{font-family:inherit;font-size:inherit;font-style:inherit;font-weight:inherit}
		a,ins{text-decoration:none}
		address,caption,cite,code,dfn,em,strong,th,var,optgroup{font-style:normal;font-weight:normal}
		img,fieldset{border:0}
		abbr,acronym{border:0;font-variant:normal}
		blockquote:before,blockquote:after,q:before,q:after{content:""}
		code,kbd,samp,tt{font-size:100%}
		.clearfix{float:none!important;clear:both!important}
	</style>
	<style>/* Custom css */
		form {width:100%;background-color:#bdd6dd;}
		form div {font-size:80%;padding:10px;font-family:Arial,Geneva,sans-serif;}
		#result>ul {float:left;}
		#result>span {margin:10px 10px 5px;}
		#brid, #spid, #projectnum, #projectname, #srnum, #wo {width:206px;margin:0 10px;}
		#datefrom, #dateto {width:120px;margin-right:10px;}
		#brstatus, #requester, #approver, #verifier, #manager, #initiator, #sponsor, #costtype, #createuser {width:208px;margin:0 10px;}
		input.btnText {height:22px;font-size:90%;}
		#newWin, #download {display:none;}
		td>span {font-weight:bold;}

		#BRIDList {min-width:215px;margin:5px 10px;}
		#BRIDList>li, #wonumList>li:not(.lastChild) {cursor:pointer;}
		#BRIDList>li, #wonumList>li, #prList>li, ul.prDesc>li {padding:5px 10px;border-left:1px solid #333;border-right:1px solid #333;border-bottom:1px solid #333;}
		#BRIDList>li:first-child, #wonumList>li:first-child, #prList>li:first-child, ul.prDesc>li:first-child {cursor:pointer;font-weight:bold;border:0px solid #000;border-bottom:3px solid #000;}
		#BRIDList>li:nth-child(even), #wonumList>li:nth-child(even), #prList>li:nth-child(even), ul.prDesc>li:nth-child(even) {background-color:#eee;}
		#BRIDList>li:hover span.rArrow, #wonumList>li:hover span.rArrow {visibility:visible;}
		#BRIDList>li.active span.rArrow, #wonumList>li.active span.rArrow {visibility:visible;}

		#wonumList {width:205px;margin:10px;}
		#wonumList span.wo {width:157px;display:inline-block;white-space:nowrap;overflow:hidden!important;text-overflow:ellipsis;}

		#prList>li span, li.lastChild>span {margin-left:5px;float:right;}

		li.lastChild {border-top:1px solid #333;}
		li.lastChild>font {font-weight:bold;}
		li.noData {text-align:center;}
		div.woAmt {text-align:right;font-style:italic;font-size:80%}
		span.rArrow {margin-left:5px;float:right;visibility:hidden;}
		font.s {font-size:80%;}
	</style>
	<script src="<?=$insight_lib_url?>/jquery/jquery-1.11.1.min.js"></script>
	<script>
	var BRID_WONumList = {<?php echo substr($json["BRID_WONumList"], ($json["BRID_WONumList"]? 2: 0)); ?>};
	var WONum_PRIDList = {<?php echo substr($json["WONum_PRIDList"], ($json["WONum_PRIDList"]? 2: 0)); ?>};
	var PRID_InfoArray = {<?php echo substr($json["PRID_InfoArray"], ($json["PRID_InfoArray"]? 2: 0)); ?>};
	var PRID_LineDesc = {<?php echo preg_replace('/(\r|\n)/', "", substr($json["PRID_LineDesc"], ($json["PRID_LineDesc"]? 2: 0))); ?>};

	var currentWO = "";

	function reformPRID(n) {
		var m = "PR00000000", n = n + "";
		return m.substring(0, m.length - n.length) + n;
	}

	function reformNum(n) {
		var c = 1, i = n.indexOf("."), d = n.substring(0, (i < 0? n.length: i)), r = (i < 0? ".00": n.substring(i));

		for (i = d.length - 1; i >= 0; --i, ++c) {
			r = (!i || c % 3? "": ",") + d[i] + r;
		}

		return r;
	}

	function openPR(n) {
		document.getElementById("prid").value = n;
		document.getElementById("newWin").submit();
	}

	function clearForm() {
		$("#searchForm").find("input[type=text], select").val("");
	}

	$(function() {
		var $brid = $("#brid"), $mybr = $("#mybr"), $expt = $("#expt"), $searchForm = $("#searchForm");
		var $result = $("#result"), $BRIDList = $("#BRIDList"), $wonum = $("ul.WONum");
		var $datefrom = $("#datefrom"), $dateto = $("#dateto"), $htmlbody = $("html, body");

		// search by any criteria / my action
		var $search = $("#search").click(function() {
			var fields = [
				$.trim($brid.val()), $.trim($("#datefrom").val()), $.trim($("#dateto").val()), 
				$.trim($("#srnum").val()), $.trim($("#wo").val()), 
				$.trim($("#spid").val()), $.trim($("#projectnum").val()), $.trim($("#projectname").val()), 
				$.trim($("#requester").val()), $.trim($("#approver").val()), $.trim($("#verifier").val()), 
				$.trim($("#manager").val()), $.trim($("#initiator").val()), $.trim($("#sponsor").val()), 
				$.trim($("#costtype").val()), $.trim($("#createuser").val()), $.trim($("#brstatus").val())
			];

			if (!$mybr.val() && fields.join("") == "") {
				alert("Please enter at least one criteria !");
				return false;
			}
			else if (fields[0] && !new RegExp("^(BR)?\\d{1,8}$", "i").test(fields[0])) {
				alert("Please enter a valid BR ID !");
				$brid.select();
				return false;
			}
			else if (fields[1] && !new RegExp("^\\d{4}\\-\\d{2}\\-\\d{2}$", "i").test(fields[1])) {
				alert("Please enter correct date with format = YYYY-MM-DD !");
				$datefrom.select();
				return false;
			}
			else if (fields[2] && !new RegExp("^\\d{4}\\-\\d{2}\\-\\d{2}$", "i").test(fields[2])) {
				alert("Please enter correct date with format = YYYY-MM-DD !");
				$dateto.select();
				return false;
			}

			$searchForm.submit();
		});

		// search by My budget request
		$("#myaction").click(function() {
			$mybr.val("1");
			$search.click();
		});

		// export to excel file
		$("#export").click(function() {
			var fields = [$.trim($brid.val()), $.trim($("#wo").val())];

			if (fields.join("") == "") {
				alert("Please enter either BR ID or WO No. !");
				$brid.select();
			}
			else if (fields[0] && !new RegExp("^(BR)?\\d{1,8}$", "i").test(fields[0])) {
				alert("Please enter a valid BR ID !");
				$brid.select();
			}
			else {
				$("#download").append($searchForm.find("input[type=text], select").filter(":not(#brid, #wo)").clone());
				$("#download").attr("action", "?action=export&BRID="+fields[0]+"&WO="+fields[1]).submit();
				$("#download").find(":not(input[type=submit])").remove();
			}
		});

		// load the specific BR's WO num
		$result.on("click", "#BRIDList>li", function() {
			var $self = $(this), $li = $self.parent().children("li").removeClass("active");

			$("ul.prDesc, #prList, #wonumList").remove();

			// display WO details
			if ($self.attr("name") && $self.addClass("active")) {
				var $fc = $li.filter(":first-child"), mt = 0, sum = 0, amt = 0;
				var woList = '<ul id="wonumList" style="margin-top:'+($self.offset().top - $fc.offset().top - $fc.height() - 8)+'px"><li>Work No. #</li>';
				for (var WONum in BRID_WONumList[$self.attr("name")]) {
					amt = 0;
					for (var PRID in WONum_PRIDList[BRID_WONumList[$self.attr("name")][WONum]]) {
						mt = parseFloat(PRID_InfoArray[WONum_PRIDList[BRID_WONumList[$self.attr("name")][WONum]][PRID]][1]);
						mt *= parseFloat(PRID_InfoArray[WONum_PRIDList[BRID_WONumList[$self.attr("name")][WONum]][PRID]][2]);
						mt = Math.round(mt * 100) / 100;
						amt += mt;
						sum += mt;
					}
					$fc = BRID_WONumList[$self.attr("name")][WONum];
					woList += '<li name="'+$fc+'" title="'+$fc+'"><span class="wo">'+$fc+'</span><span class="rArrow">-></span><br/><div class="woAmt">'+reformNum(amt+"")+'</div></li>';
				}

				$result.append(woList+'<li class="lastChild"><font>Total USD</font>:<br/><span>'+reformNum(sum+"")+'</span><div class="clearfix"></div></li></ul>');

				$htmlbody.scrollTop($("#wonumList").offset().top);
			}
		}).on("click", "#wonumList>li[name]", function() {
			var $self = $(this), $li = $self.parent().children("li").removeClass("active");

			$("ul.prDesc, #prList").remove();

			if ($self.attr("name") && $self.addClass("active")) {
				var mt = $("#wonumList").css("margin-top");
				var prList = '<ul id="prList" style="margin-top:'+mt+'"><li>Purchase Requests Summary</li>';
				var prDesc = ['<ul class="prDesc lineDesc" style="margin-top:'+mt+';margin-left:-1px;display:none;"><li>&nbsp;</li>', '<ul class="prDesc headDesc" style="margin-top:'+mt+'"><li>Description</li>'];

				// display PR details
				if (WONum_PRIDList[$self.attr("name")]) {
					var sum = 0, amount = 0;
					for (var PRID in WONum_PRIDList[$self.attr("name")]) {
						mt = WONum_PRIDList[$self.attr("name")][PRID];
						sum += (amount = Math.round(parseFloat(PRID_InfoArray[mt][1]) * parseFloat(PRID_InfoArray[mt][2]) * 100) / 100);
						prList += '<li title="'+PRID_InfoArray[mt][0]+' '+reformNum(PRID_InfoArray[mt][2])+'"><font style="float:left"><a href="javascript: openPR('+mt+')">'+reformPRID(mt)+'</a> = USD</font><span>'+reformNum(amount+"")+'</span><div class="clearfix"></div></li>';

						for (var i in PRID_LineDesc[mt]) {
							if (i != 0 && PRID_LineDesc[mt][i]) {
								prDesc[0] += '<li>'+PRID_LineDesc[mt][i]+'</li>';
							}
						}
						if (PRID_LineDesc[mt][0]) {
							prDesc[1] += '<li>'+PRID_LineDesc[mt][0]+'</li>';
						}
					}
					prList += '<li class="lastChild"><font>Total USD</font>:<span>'+reformNum(sum+"")+'</span></li>';
				}
				else {
					prList += '<li class="noData">No data</li>';
					prDesc[0] = (prDesc[1] = '<ul class="prDesc" style="display:none;">');
				}

				$result.append(prList+"</ul>"+prDesc[1]+"</ul>"+prDesc[0]+"</ul>");

				$htmlbody.scrollTop($("#prList").offset().top);
			}
		}).on("click", "#wonumList>li:first-child", function() {
			$("#wonumList, #prList, ul.prDesc").css("margin-top", "5px");
			$htmlbody.scrollTop($(this).parent().offset().top-5);
		}).on("click", "#prList>li:first-child", function() {
			$("#prList, ul.prDesc").css("margin-top", "5px");
		}).on("click", "ul.headDesc>li:first-child", function() {
			$("ul.lineDesc").toggle();
		});
	});
	</script>
</head>
<body>
	<form action="?" method="post" target="_self" id="searchForm">
		<div>
			<table>
				<tr>
					<td><span>Budget Request No.&nbsp;</span></td>
					<td><input type="text" name="BRID" value="<?php echo reformBRID($BRID); ?>" id="brid" class="brid"/></td>
					<td>&nbsp;</td>
					<td><span>WO No.&nbsp;</span></td>
					<td><input type="text" name="WO" value="<?php echo $WO; ?>" id="wo"/></td>
					<td>&nbsp;</td>
					<td><span>SR No.&nbsp;</span></td>
					<td><input type="text" name="SRNum" value="<?php echo $SRNum; ?>" id="srnum"/></td>
				</tr>
				<tr>
					<td><span>Sale Project ID&nbsp;</span></td>
					<td><input type="text" name="SalesProjectID" value="<?php echo $SalesProjectID; ?>" id="spid"/></td>
					<td>&nbsp;</td>
					<td><span>Project No.&nbsp;</span></td>
					<td><input type="text" name="ProjectNum" value="<?php echo $ProjectNum; ?>" id="projectnum"/></td>
					<td>&nbsp;</td>
					<td><span>Project Name&nbsp;</span></td>
					<td><input type="text" name="ProjectName" value="<?php echo $ProjectName; ?>" id="projectname"/></td>
				</tr>
				<tr>
					<td><span>Budget Requester&nbsp;</span></td>
					<td><select name="Requester" id="requester"><?php echo $RequesterList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Approver&nbsp;</span></td>
					<td><select name="Approver" id="approver"><?php echo $ApproverList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Verifier&nbsp;</span></td>
					<td><select name="Verifier" id="verifier"><?php echo $VerifierList; ?></select></td>
				</tr>
				<tr>
					<td><span>Budget Manager&nbsp;</span></td>
					<td><select name="Manager" id="manager"><?php echo $ManagerList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Initiator&nbsp;</span></td>
					<td><select name="Initiator" id="initiator"><?php echo $InitiatorList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Sponsor&nbsp;</span></td>
					<td><select name="Sponsor" id="sponsor"><?php echo $SponsorList; ?></select></td>
				</tr>
				<tr>
					<td><span>Budget Cost Type&nbsp;</span></td>
					<td><select name="CostType" id="costtype"><?php echo $CostTypeList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Creator&nbsp;</span></td>
					<td><select name="CreateUser" id="createuser"><?php echo $CreateUserList; ?></select></td>
					<td>&nbsp;</td>
					<td><span>Budget Status&nbsp;</span></td>
					<td><select name="BRStatus" id="brstatus"><?php echo $BRStatusList; ?></select></td>
				</tr>
				<tr>
					<td><span>Budget Creation<br/>Date Range&nbsp;</span></td>
					<td colspan="4">
						<span style="margin-left:10px;font-weight:normal;">From</span> <input type="text" name="DateFrom" value="<?php echo $DateFrom; ?>" id="datefrom" placeholder="YYYY-MM-DD"/>
						To <input type="text" name="DateTo" value="<?php echo $DateTo; ?>" id="dateto" placeholder="YYYY-MM-DD"/>
						<span style="color:gray;font-style:italic;">Format: <font style="font-weight:normal;">YYYY-MM-DD</font></span>
					</td>
					<td colspan="3">
						<div style="text-align:right;">
							<input type="submit" value="    Search    " id="search" class="btnText"/>
							<input type="button" value="    Reset    " onclick="javascript: clearForm();" class="btnText"/>
							<input type="button" value="    My Budget Request    " id="myaction" class="btnText"/>
							<input type="hidden" name="MYBR" value="" id="mybr"/>
							<input type="button" value="    Export    " id="export" class="btnText"/>
						</div>
					</td>
				</tr>
			</table>
		</div>
	</form>
	<form action="<?=$purchase_request_root?>/online_cost/PR/CostRequest.php" target="_blank" method="post" id="newWin">
		<input type="hidden" name="ID" id="prid"/>
		<input type="submit"/>
	</form>
	<form action="?" target="_blank" method="post" id="download">
		<input type="submit"/>
	</form>
	<?php
	echo '<div id="result">';
	if (count($BRID_WONumList)) {
		echo '
		<ul id="BRIDList"><li>Budget Request ID</li>';
		foreach (array_keys($BRID_WONumList) as $BRID) {
			echo '
			<li name="'.$BRID.'"><span style="float:left;">'.reformBRID($BRID).' <font class="s">('.$BRID_StatusList[$BRID].')</font></span><span class="rArrow">-></span><div class="clearfix"></div></li>';
		}
		echo '
		</ul>';
	}
	else if ($submit) {
		echo '
		<span>No data</span>';
	}
	echo "
	</div>\r\n";
	?>
</body>
</html>