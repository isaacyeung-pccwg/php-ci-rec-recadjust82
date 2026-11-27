<?php
// File Holder Joseph ITR52914  02/2019

// 使用 UTF-8 编码

header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");
include_once("functions_budget.php");
include_once("inc_budget.php");
global $insightDBLink;
global $InvHeaderData;
global $InvLineData;
global $pct_common_url;
global $insight_lib_url;

getAppUser();

$csrf_token = _request_function('csrf_token');
$logger->debug("Request Token : $csrf_token");
if ($csrf_token <> "") {
	$report_405_error = check_session_data($csrf_token);
	if ($report_405_error) {
		//Send a 405 Method Not Allowed header using http_response_code.
		http_response_code(405);
		//Kill the process.
		$back_trace_log = debug_backtrace();
		//report_with_trace_log($back_trace_log);
		//$logger->debug("405 Error : $back_trace_log");
		$errorStr = implode(' :: ', $back_trace_log);
		$logger->debug("405 Error : $errorStr");
		
		die("System Error!! Please contact System Administrator");
	}
}

//$a = str_replace("'", "&#039;", $InvHeaderData[ImpactDesc]);

$InvCS = isset($InvHeaderData['CurrentStep']) ? $InvHeaderData['CurrentStep'] : 0;
$RoleData = getBudgetRole();
//var_dump($RoleData);
//echo "<br/><br/>";
//var_dump($FlowActData);
$BRID = isset($_GET['id']) ? $_GET['id'] : 0;
$currentStepLargerThanOne = $InvHeaderData['CurrentStep'] > 1;
/*
$sql = "select * from tblBRBudgetLine where BRID ='$BRID' ";
    $dataResult = mysql_query($sql);
    $dataArr=mysql_fetch_assoc($dataResult);
	*/
	//echo $sql;


   
  // start function code

$productCodeList = getProductCodeList();
$requiredSRCostTypeList = getRequiredSRCostTypeList();

$my_csrf_token = csrfToken();
?>
<html>
    <!-- <?= var_dump($InvHeaderData); ?> -->
  <head>
    <title>Budget Approval</title>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <meta http-equiv="pragma" content="no-cache">
    <meta http-equiv="cache-control" content="no-cache">
    <meta http-equiv="expires" content="0">
    <link type="text/css" href="../../mainStyle.css" rel="stylesheet" />
    <link type="text/css" href="css_budget.css" rel="stylesheet" />
	<script type="text/javascript" src="MochiKit.js"></script>
	<script type="text/javascript" src="common.js"></script>
	<script type="text/javascript" src="date_input.js" ></script>
    <!-- <script type="text/javascript" src="jquery.js" ></script> -->
    <script type="text/javascript" src="jquery-3.7.1.min.js" ></script>
    <script type="text/javascript" src="jquery-migrate-1.4.1.min.js" ></script>    
    <!--<script type="text/javascript" src="jqueryui/jquery-ui.js" ></script>-->
    <script type="text/javascript" src="jqueryui/jquery-ui.min.js" ></script>
	<script type="text/javascript" src="jquery.autocomplete.js"></script>    
    <script type="text/javascript" src="script_common.js?v=20230309" ></script>
    <script type="text/javascript" src="script_budget.js?v=20251013" ></script>    
    
    <link  type="text/css" href="jqueryui/jquery-ui.min.css" rel="stylesheet" />
    <!-- <link type="text/css" href="./swfupload/default.css" rel="stylesheet" />-->
    <?php 
		$InvcurrencyExchange = getCurrencyExchange("",'USD');
		$InvajaxCurExchange = assocArrayToJson($InvcurrencyExchange);
		
		//$ApprovalFlow = getApprovalFlow();
		//$ApprovalFlowJsonData = dyadicArrayToJson($ApprovalFlow);
	?>
    <script type="text/javascript">
		var dateLocal  = new Date();
		var dateServer = new Date('<?php echo date('F d, Y') ?>');
		var dateOffset = dateServer - dateLocal;

		var ServerDate = new Date();
		ServerDate.setTime(ServerDate.getTime() + dateOffset);
		
	  var InvCurExchangeData = <?php echo $InvajaxCurExchange; ?>;
	  
      // 美元汇率表
      var CurExchangeData = <?php echo $ajaxCurExchange; ?>;
      // 第二层数据的 json 对象
      var InvLineJsonData = <?php echo $InvLineJsonData;?>;
      // Invoice Line 的 EventLog
      var InvEventLogJsonData = <?php echo $InvEventLogJsonData; ?>;
        var ccc_map = <?php echo json_encode(getCCCMap()); ?>;

        function clearOptions(selectObj) {
            selectObj.length = 0;
        }

      // 页面初始化
      window.onload = function() {
		setPrevCostItemID(); // task 12278

		<?php if(isset($_REQUEST['NextStep']) && $_REQUEST['NextStep']=='1') { ?>
			showModeMessage("Please wait...");			
			nextStepToSubmit("SaveMode");
		<?php } ?>
		
		<?php if (!isset($InvLineData) || !$InvLineData) { ?>
		  AddInvoiceLine(1);
		  ClickInvoiceLine(1);
		<?php } ?>		
		
		if (document.Input.BudgetType[0].checked == false && document.Input.BudgetType[1].checked == false) { // task 12278
			document.Input.BudgetType[1].checked = true;
			updateBackDataTable(document.Input.BudgetType[1]);
		}		
		//setLastFocus();
		vendor_ac();
		checkCostSaving();
		toggleContinue();
		$('#ContractStart_year,#ContractStart_month,#ContractStart_day').change(function(){updateContract();updateBackDataTable(this);});
		$('#ContractEnd_year,#ContractEnd_month,#ContractEnd_day').change(function(){updateBackDataTable(this);});
		//$('#ContractStart_month').change(function(){updateContract();});
		//$('#ContractStart_day').change(function(){updateContract();});
      }
	/*
	  function setLastFocus(section) { 
		var targetSection = 'budget_approval.php';
		if (section) {
			// section mapping
			if (section.id == 'EventLogEditTable') {
			  targetSection += '#EventLogListTable'; 
			} else if (section.id == 'DataTableLevel2' || section.id == 'InvLineEditTable') {
			  targetSection += '#ContentOuterDiv_1'; 
			} else if (section.id == 'InvEventLogEditTable') {
			  targetSection += '#InvEventLogListTable'; 
			} else if (section.id == 'DataTableLevel3') {
			  targetSection += '#ContentOuterDiv_2'; 
			} else if (section.id == 'DataTableLevel3a') {
			  targetSection += '#ContentOuterDiv_2a'; 
			} else if (section.id == 'DataTableLevel4') {
			  targetSection += '#ContentOuterDiv_3'; 
			} else if (section.id == 'DataTableLevel4a') {
			  targetSection += '#ContentOuterDiv_3a'; 
			} else {
			  // targetSection = targetSection; 
			}
		}
		$('#Input').attr('action', targetSection);
	  }
	  
		// Read a page's GET URL variables and return them as an associative array.
		function getUrlVars()
		{
			var vars = [], hash;
			var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
			for(var i = 0; i < hashes.length; i++)
			{
				hash = hashes[i].split('=');
				vars.push(hash[0]);
				vars[hash[0]] = hash[1];
			}
			return vars;
		}
		*/
		function ClickInvoiceLine(InvoiceLine) {
			if(InvoiceLine <= 0 || InvoiceLine>InvLineJsonData.length){
				var i = InvLineJsonData.length;
			} else {
				var i = InvoiceLine;
			}
			var InvLineLastdata = InvLineJsonData[(i-1)];
			CreateInvoiceEditPage(InvLineLastdata);
			if (i !=undefined && i !=""){
				$("#DataTableLevel2 tr[dataindex='"+i+"']").click();
			}else {
				$("#DataTableLevel2 tr:last").click();	
			}		
		}
		
	function GetXmlHttpObject() { 
		if (window.XMLHttpRequest)
			return new XMLHttpRequest();
		if (window.ActiveXObject)
			return new ActiveXObject("Microsoft.XMLHTTP");
		return null;
	}
	
	// Joan : disable Old Cost Item ID and clear existing value of it when Action Type is New Goods or New Service (task 12278)
	function Disable_Enable_OCI(action_type){
		if (action_type.substr(0,3)=="NEW" || action_type == "") {
				document.getElementById("PrevCostItemID").value = "";
				document.getElementById("PrevCostItemID").disabled = true;
				document.getElementById("SearchOCIbtn").style.visibility = "hidden";
				document.getElementById("compul").style.visibility = "hidden"; 
				document.getElementById("looking_glass").style.visibility = "hidden"; 
		} else {
			document.getElementById("compul").style.visibility = "visible";
			document.getElementById("PrevCostItemID").disabled = false;
			document.getElementById("SearchOCIbtn").style.visibility = "visible";
			document.getElementById("looking_glass").style.visibility = "visible"; 
		}
		updateBackDataTable(document.getElementById("PrevCostItemID"));
	}
	
	// Joan - task 12278
	function GetOldCostItemData(oldcostitemID){
		if (oldcostitemID == 'CI00000000') {
			alert('Invalid Old Cost Item ID.');
			document.getElementById("PrevCostItemID").value = "";
		} else {
			if (oldcostitemID != "") {
				<?php if($BRID): ?>
					LoadCostItemInfo(oldcostitemID,<?= $BRID?>);
				<?php else: ?>
					LoadCostItemInfo(oldcostitemID);
				<?php endif; ?>
				updateTotalCost();
				checkCostSaving();
				if(document.getElementById('ContinueFlag').checked==true)
					disableQuanOrContPer();
				else
					enableQuanOrContPer();
			}
		}
	}
	
	// Joan - task 12278
	function Validation(actionMode){
		var oldcostitemID = document.getElementById("PrevCostItemID").value;
		var action_type = document.getElementById("OrderType").value;
		var srno = document.getElementById("SRNum").value;
	
		if (oldcostitemID == "") {
			if (action_type == "") {
				alert("Please select an Action Type");
				return false;
			} else {
				if (action_type.substr(0,3)!="NEW") {
					alert("Old Cost Item ID cannot be blank!");
					return false;
				}
			}
		} else {
			if (oldcostitemID != 0) {
				if (action_type.substr(0,3)=="NEW") {
					alert("Action Type cannot be New Goods or New Service!");
					return false;
				}
			}
		}

		var urgentFlag = $('input[name="UrgentFlag"]:checked').val();
		if (urgentFlag == '1' || urgentFlag == '2') {
		    var priorityJust = $('#PriorityJustification').val();
		    if (!priorityJust || priorityJust == '') {
                alert("Priority Justification cannot be blank!");
                return false;
            }
        }
		
		if (actionMode == "Save")
			return checkForm('Save');
		else 
			return nextStepToSubmit();	
	}
	
	// Joan - task 12278
	function setPrevCostItemID(){
		var PCI = document.getElementById('PrevCostItemID').value;
		if (PCI != '') document.getElementById("compul").style.visibility = "visible";
		else document.getElementById("compul").style.visibility = "hidden";
		return true;
	}
	</script>
	<script>//#31956
		function disableQuanOrContPer(){
			var UOM = $('#UOM').val();
			if(UOM == "YR"||UOM == "MM"||UOM == "3M"||UOM == "6M"||UOM == "15"){
				document.getElementById('Quantity').disabled='disabled';
				document.getElementById('ContractPeriod').disabled=null;
				document.getElementById("cont4").style.visibility = "visible";
			}else{
				document.getElementById('ContractPeriod').disabled='disabled';
				document.getElementById('Quantity').disabled=null; 
				document.getElementById("cont4").style.visibility = "hidden";
			}
		}
		function enableQuanOrContPer(){
			document.getElementById('Quantity').disabled=null; 
			document.getElementById('ContractPeriod').disabled=null; 
			document.getElementById("cont4").style.visibility = "hidden";
		}
		
		function removeOldCI(){
			//console.log(document.getElementById('ContinueFlag').checked + " " + $('#OrderType').val());
			if(document.getElementById('ContinueFlag').checked==true){
				$('.column_PrevCostItemID').not(":first").html('');
				$('#PrevCostItemID').val('');
			}
		}
		function toggleContinue(){
			if(document.getElementById('ContinueFlag').checked==true){
				disableQuanOrContPer();
				document.getElementById('OrderType').selectedIndex=9;
				document.getElementById('OrderType').value="CONTINUE";
				document.getElementById('OrderType').disabled='disabled'; //OrderType
				document.getElementById('UnitCost').disabled='disabled'; //price
				document.getElementById('SignedCo').disabled='disabled'; //global entity
				document.getElementById('VendorName').disabled='disabled'; //vendor
				document.getElementById('cbNewVendor').disabled='disabled'; //vendor
				document.getElementById('UOM').disabled='disabled';
				document.getElementById('Currency').disabled='disabled';
				document.getElementById('ContractStart_year').disabled='disabled';
				document.getElementById('ContractStart_month').disabled='disabled';
				document.getElementById('ContractStart_day').disabled='disabled';
				document.getElementById('ContractEnd_year').disabled='disabled';
				document.getElementById('ContractEnd_month').disabled='disabled';
				document.getElementById('ContractEnd_day').disabled='disabled';
				document.Input.BudgetType[1].checked = true;
				document.getElementById('BudgetType').disabled='disabled';
				for (var i = 1; i < $(".column_OrderTypeDesc").length ; i++){
					$(".column_OrderTypeDesc")[i].innerHTML = "Continue";
				}
				for (var i = 0; i < $(".column_OrderType").length ; i++){
					$(".column_OrderType")[i].innerHTML = "CONTINUE";
				}
				document.getElementById("cont1").style.visibility = "visible";
				document.getElementById("cont2").style.visibility = "visible";
				document.getElementById("cont3").style.visibility = "visible";
				Disable_Enable_OCI('CONTINUE');
			}else if(document.getElementById('OrderType').value=="CONTINUE"){
				enableQuanOrContPer();
				document.getElementById('OrderType').disabled=null; //OrderType
				document.getElementById('UnitCost').disabled=null; //price
				document.getElementById('SignedCo').disabled=null; //global entity
				document.getElementById('VendorName').disabled=null; //vendor
				document.getElementById('cbNewVendor').disabled=null; //vendor
				document.getElementById('BudgetType').disabled=null; //budget item type
				document.getElementById('UOM').disabled=null;
				document.getElementById('Currency').disabled=null;
				document.getElementById('ContractStart_year').disabled=null;
				document.getElementById('ContractStart_month').disabled=null;
				document.getElementById('ContractStart_day').disabled=null;
				document.getElementById('ContractEnd_year').disabled=null;
				document.getElementById('ContractEnd_month').disabled=null;
				document.getElementById('ContractEnd_day').disabled=null;
				document.getElementById('OrderType').selectedIndex=0;
				document.getElementById("looking_glass").style.visibility = "hidden"; 
				document.getElementById("cont1").style.visibility = "hidden";
				document.getElementById("cont2").style.visibility = "hidden";
				document.getElementById("cont3").style.visibility = "hidden";
				for (var i = 1; i < $(".column_OrderTypeDesc").length ; i++){
					if($(".column_OrderTypeDesc")[i].innerHTML == "Continue"){
						$(".column_OrderTypeDesc")[i].innerHTML = ""
					}
				}
				for (var i = 0; i < $(".column_OrderType").length ; i++){
					if($(".column_OrderType")[i].innerHTML == "CONTINUE"){
						$(".column_OrderType")[i].innerHTML = "";
					}
				}
			}
		}
		function toggleContinueOff(){
			if(document.getElementById('ContinueFlag').checked==false){
				enableQuanOrContPer();
				document.getElementById('OrderType').disabled=null; //OrderType
				document.getElementById('UnitCost').disabled=null; //price
				document.getElementById('SignedCo').disabled=null; //global entity
				document.getElementById('VendorName').disabled=null; //vendor
				document.getElementById('cbNewVendor').disabled=null; //vendor
				document.getElementById('BudgetType').disabled=null; //budget item type
				document.getElementById('ContractStart_year').disabled=null;
				document.getElementById('ContractStart_month').disabled=null;
				document.getElementById('ContractStart_day').disabled=null;
				document.getElementById('ContractEnd_year').disabled=null;
				document.getElementById('ContractEnd_month').disabled=null;
				document.getElementById('ContractEnd_day').disabled=null;
				document.getElementById('OrderType').selectedIndex=0;
				document.getElementById("looking_glass").style.visibility = "hidden"; 
				document.getElementById("cont1").style.visibility = "hidden";
				document.getElementById("cont2").style.visibility = "hidden";
			}
		}
		function chkContinue(){
			if(document.getElementById('ContinueFlag').checked!=true&&document.getElementById('OrderType').value=="CONTINUE"){
				document.getElementById('OrderType').selectedIndex=0;
				alert('Please click "Continue Flag" to select this option.');
				toggleContinueOff();
					
			}
		}
		function checkCostSaving(){
			var oldcostitemID = document.getElementById("PrevCostItemID").value;
			var UnitCost = document.getElementById("UnitCost").value;
			var UOM = document.getElementById("UOM").value;
			var Quantity = document.getElementById("Quantity").value;
			var ContractPeriod = document.getElementById("ContractPeriod").value;
			var CostSaving = document.getElementById("CostSaving");
			var CostSavingTitle = document.getElementById("CostSavingTitle");
			var action_type = document.getElementById("OrderType").value;
			
			if(action_type=="RENEW" && oldcostitemID != "") {
				var saving = Number(getCostSaving(oldcostitemID, UnitCost, UOM)).toFixed(4);
				console.log("Saving : " + saving);
				if(saving > 0){
					CostSavingDesc.innerHTML = saving;
					CostSavingTitle.style.visibility = "visible"; 
					CostSavingDesc.style.visibility = "visible";
				} else if ( saving == -1 ) {
					CostSavingDesc.innerHTML = "N/A";
					CostSavingTitle.style.visibility = "visible"; 
					CostSavingDesc.style.visibility = "visible";				
				} else{
					CostSavingDesc.innerHTML = 0;
					CostSavingTitle.style.visibility = "visible"; 
					CostSavingDesc.style.visibility = "visible";
				}
				
				CostSaving.innerHTML = saving;
			}else{
				CostSavingDesc.innerHTML = '';
				CostSavingTitle.style.visibility = "hidden"; 
				CostSavingDesc.style.visibility = "hidden";
				CostSaving.innerHTML = '';
			}
			
			updateBackDataTable(document.getElementById('CostSavingDesc'));
			updateBackDataTable(document.getElementById('CostSaving'));
		}
        function requireSR(costType) {
            if (costType) {
                const requiredSRCostTypeList = <?php echo json_encode($requiredSRCostTypeList); ?>;
                return requiredSRCostTypeList.includes(costType);
            }
           return false;
        }
		function chkQuan(){
			var UOM = $('#UOM').val();
			if(UOM == "YR"||UOM == "MM"||UOM == "3M"||UOM == "6M"||UOM == "15"){
				var Quantity = Math.ceil($('#Quantity').val());
				if(Quantity <= 0)
					$('#Quantity').val(1);
				else
					$('#Quantity').val(Quantity);
			}
		}
		
		function updateContract(){
			var ContractPeriod = $('#ContractPeriod').val();
			var UOM = $('#UOM').val();
			var month;
			var StartYear = $('#ContractStart_year').val();
			var StartMonth = $('#ContractStart_month').val();
			var StartDay = $('#ContractStart_day').val();
			if(StartYear != "" && StartMonth != "" && UOM != ""){
				if(UOM == "YR"||UOM == "MM"||UOM == "3M"||UOM == "6M"||UOM == "15"){
					if(ContractPeriod == "" || ContractPeriod <= 0){
						ContractPeriod = 1;
						$('#ContractPeriod').val(1);
					}
					switch(UOM){
						case "YR":
							month = ContractPeriod * 12;
							break;
						case "MM":
							month = ContractPeriod;
							break;
						case "3M":
							month = ContractPeriod * 3;
							break;
						case "6M":
							month = ContractPeriod * 6;
							break;
						case "15":
							month = ContractPeriod * 15 * 12;
							break;
					}
				
					var d = new Date(StartYear,StartMonth-1,StartDay);
					var newD = new Date();
					newD.setMonth( d.getMonth()+ (month%12));
					newD.setYear(d.getFullYear() + Math.floor((parseInt(month) + parseInt(d.getMonth()))/12));
					newD.setDate(d.getDate());
					$('#ContractEnd_year').val(newD.getFullYear()).change();
					triggerChangeEventManually("ContractEnd_year");
					$('#ContractEnd_month').val(newD.getMonth() + 1);
					triggerChangeEventManually("ContractEnd_month");
					if (newD.getDate()-1 == 0){
						if(newD.getMonth() == 0){
							$('#ContractEnd_year').val(newD.getFullYear()-1).change();
							triggerChangeEventManually("ContractEnd_year");
							$('#ContractEnd_month option:last').attr('selected', true);
							triggerChangeEventManually("ContractEnd_month");
						}else{
							$('#ContractEnd_month').val(newD.getMonth()).change();
							triggerChangeEventManually("ContractEnd_month");
						}
						$('#ContractEnd_day option:last').attr('selected', true);
					}else
						$('#ContractEnd_day').val(newD.getDate()-1);
						
					updateBackDataTable($('#ContractEnd_day'));
				}
			}
		}
		
		function triggerChangeEventManually(name) {
			const el = document.getElementById(name);
			const ev = new Event('change');
			el.dispatchEvent(ev);
		}
		

		function triggerChangeEventManually(name) {
			const el = document.getElementById(name);
			const ev = new Event('change');
			el.dispatchEvent(ev);
		}

        function updateBRPriority(val) {
		    if (val == 0) {
		        $(".priority-just").hide();
            } else {
                $(".priority-just").show();
            }
        }
	</script>
  </head>
  <body style="margin:0px;padding:0px;">
    <!--[if !IE]><!-->
    <style type="text/css">
     td { font-family:Arial,Geneva,sans-serif; }
     th { font-family:Arial,Geneva,sans-serif; }
     div { font-family:Arial,Geneva,sans-serif; }
     body { font-family:Arial,Geneva,sans-serif;  }
    </style>
    <!--<![endif]-->
    <center>
      <form id="Input" name="Input" action="" method="post"
            enctype="multipart/form-data" >
        <input type="hidden" name="MyAppKeyID" value="<?php echo isset($_POST["PHPSESSID"]) ? $_POST["PHPSESSID"] : "";?>" />
        <input type="hidden" name="issubmit" value="true" />
        <input type="hidden" name="id" id="InvDataID" value="<?php echo isset($InvHeaderData['ID']) ? $InvHeaderData['ID'] : ""; ?>" />
        <input type="hidden" name="CurrentStep" id="CurrentStep" value="<?php echo isset($InvHeaderData['CurrentStep']) ? $InvHeaderData['CurrentStep'] : ""; ?>" />
        <input type="hidden" name="InvCurrentStepNum" id="InvCurrentStepNum" value="<?php echo isset($InvHeaderData['CurrentStep']) ? $InvHeaderData['CurrentStep'] : ""; ?>" />
		<input type="hidden" name="InvoiceStatusValue" id="InvoiceStatusValue" value="<?php echo isset($InvHeaderData['InvoiceStatus']) ? $InvHeaderData['InvoiceStatus'] : ""; ?>" />
		<input type="hidden" name="to_sumbit_mode" id="to_sumbit_mode" value="false" />
		<input type="hidden" name="to_cancel_mode" id="to_cancel_mode" value="false" />
		<input type="hidden" name="to_approve_mode" id="to_approve_mode" value="false" />
		<input type="hidden" name="SaveNextStep" id="SaveNextStep" value="false" />
		<input type="hidden" name="CurrentInvoiceLine" id="CurrentInvoiceLine" value="" />
          <input type="hidden" name="NextStepLock" id="NextStepLock" value="false" />
          <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
		
        <table width="1000" border="0" cellspacing="0" cellpadding="0"  >
          <tr>
            <td height="35" class="THeader">&nbsp;&nbsp;Budget Approval Request</td>
          </tr>
          <tr>
            <td  class="TContent" align="center" >			
			
			 <table id="maindata" class="maindata" border="0" width="94%" >
			    <tr><td><table width="95%" id="HeaderTable">
                <tr>
                  <td width="15%">Budget Request ID :</td>
                  <td width="35%"><?php echo $InvHeaderData['FID']; ?></td>
                  <td width="15%">Budget Request Status:</td>
                  <td width="35%"><div name="InvoiceStatus" id="InvoiceStatus"><?php echo $InvHeaderData['BRStatus']; ?></div></td>
                </tr>
                <tr>
                  <td>Sales Project ID<font color="red"> * </font>:</td>
                  <td><input type="text" name="SalesProjectID" id="SalesProjectID" onChange="formatCode(this,'SP');SPIDDefaultValues(this.value);SRManCheck();" onkeyup="lockProjectField(this.value,'ProjectNum');" value="<?php echo $InvHeaderData['SalesProjectID']; ?>"  <?php if ($currentStepLargerThanOne || $InvHeaderData['ProjectNum']!='') echo "disabled"; ?> >
				  <?php if ($InvHeaderData['CurrentStep'] <= 1){ ?>
				  <a id='SearchSPbtn' href="javascript:SearchSPItem()" <?php if ($InvHeaderData['ProjectName'] !=""){?> style="display:none"<?php } ?>><img src='<?=$insight_lib_url?>/search.gif' border="0" align='absmiddle' alt='Search'></a>
				  <input id="SearchItem" type="button" onclick="SearchMAItem()" value="Search MA Item" class="button-standard" <?php if ($InvHeaderData['ProjectName'] !=""){?> style="display:none"<?php } ?> />
				  <?php } ?></td>
                  <td>Project Manager<font color="red"> * </font>:</td>
                  <td><?php 
						$V_1 = '';  
						if ($currentStepLargerThanOne) {$V_1 = "disabled"; } 
						
						if($InvHeaderData['ProjectManager']==''){
							$LoginName = $PHP_AUTH_USER;
						} else {
							$LoginName = $InvHeaderData['ProjectManager'];
						}
						
						?>
						<select name="ProjectManager" id="ProjectManager"  <?=$V_1?>>
							<option></option>
							<?=getProjectManagerList($LoginName)?>
						</select>
				</td>              
			  
			    </tr>
                <tr>
                  <td>Project No<font color="red"> * </font>:</td>
                  <td><input type="text" name="ProjectNum" id="ProjectNum" maxlength="32" onkeyup="lockProjectField(this.value,'SalesProjectID');SRManCheck();" value="<?php echo isset($InvHeaderData['ProjectNum']) ? $InvHeaderData['ProjectNum'] : ""; ?>" <?php if ($currentStepLargerThanOne || $InvHeaderData['SalesProjectID']!='') echo "disabled"; ?>></td>
                  <td>Project Initiator<font color="red"> * </font>:</td>
				  <td><?php 		
						if($InvHeaderData['ProjectInitiator']==''){
							$LoginName = $PHP_AUTH_USER;
						} else {
							$LoginName = $InvHeaderData['ProjectInitiator'];
						}
						
						?>
						<select name="ProjectInitiator" id="ProjectInitiator"  <?=$V_1?>>
							<option></option>
							<?=getProjectInitiatorList($LoginName)?>
						</select>
				</td>
                </tr>
				
				<tr>
                  <td>Project Name<font color="red"> * </font>:</td>
                  <td><input type="text" name="ProjectName" id="ProjectName" value="<?php echo $InvHeaderData['ProjectName']; ?>" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>></td>
                  <td>Project Sponsor<font color="red"> * </font>:</td>
				  <td><?php 		
						if(isset($InvHeaderData['ProjectSponsor']) && $InvHeaderData['ProjectSponsor']==''){
							$LoginName = $PHP_AUTH_USER;
						} else {
							$LoginName = $InvHeaderData['ProjectSponsor'];
						}
						
						?>
						<select name="ProjectSponsor" id="ProjectSponsor"  <?=$V_1?>>
							<option></option>
							<?=getProjectSponsorList($LoginName)?>
						</select>
				</td>                
				</tr>
				
                <tr>
                  <td>Budget Description<font color="red"> * </font>:</td>
                  <td><textarea id='Description' name='Description' rows='5' cols='40' <?php if ($currentStepLargerThanOne) echo "disabled"; ?>><?php echo $InvHeaderData['Description']; ?></textarea></td>
                  <td>Justification<font color="red"> * </font>:</td>
                  <td><textarea id='Justification' name='Justification' rows='5' cols='40' <?php if ($currentStepLargerThanOne) echo "disabled"; ?>><?php echo $InvHeaderData['Justification']; ?></textarea></td>
                </tr>
                <tr>
                  <td>Impact if not approved<font color="red"> * </font>:</td>
                  <td><textarea id='ImpactDesc' name='ImpactDesc' rows='5' cols='40' <?php if ($currentStepLargerThanOne) echo "disabled"; ?>><?php echo $InvHeaderData['ImpactDesc']; ?></textarea></td>
                  <?php if ($id>0){ ?>
				  <td><p>Create By :</p>
					  <p>Create Date :</p>
					  <p>Last Update User :</p>
					  <p>Last Update Date :</p>
				  </td>
                  <td><p><?php echo $InvHeaderData['CreateUserFullName']; ?></p>
				  <p><?php echo date('d-M-Y H:i:s',strtotime($InvHeaderData['CreateDate'])); ?></p>
				  <p><?php echo $InvHeaderData['LastUpdUserFullName']; ?></p>
				  <p><?php echo date('d-M-Y H:i:s',strtotime($InvHeaderData['LastUpdDate'])); ?></p></td>
				  <?php }else{ ?>
				  <td></td>
				  <td></td>
				  <?php } ?>

                </tr>
                <tr>
                    <td>Project Target RFS Date :</td>
                    <td><div id="ProjectTargetRFSDiv"><script type="text/javascript" >dateInput('ProjectTargetRFSDiv','ProjectTargetRFS','<?php echo $InvHeaderData['ProjectTargetRFS']; ?>','15','50')</script></div></td>
                    <td>Continue Flag:</td>
                    <td>
                        <input type="checkbox" id="ContinueFlag" name="ContinueFlag" value="yes" <?php if($InvHeaderData['CurrentStep']>1){ echo 'disabled'; }?>
                               onClick="

                toggleContinue();toggleContinueOff();checkCostSaving();removeOldCI();
        " <?php if($InvHeaderData['ContinueFlag']){ echo "checked"; } ?> >
                    </td>
                </tr>
                            <tr>
                                <td>BR Priority:</td>
                                <td>
                                    <input name="UrgentFlag" type="radio" value="2" <?php if ($InvHeaderData['UrgentFlag'] ?? "" == 2) echo "checked"; ?> onclick="updateBRPriority(2)">Fast Track
                                    <input name="UrgentFlag" type="radio" value="1" <?php if ($InvHeaderData['UrgentFlag'] ?? "" == 1) echo "checked"; ?> onclick="updateBRPriority(1)">Urgent
                                    <input name="UrgentFlag" type="radio" value="0" <?php if (!($InvHeaderData['UrgentFlag'] ?? false)) echo "checked"; ?> onclick="updateBRPriority(0)">Routine
                                </td>
                                <!--  CSCM-31795 Add Back to Back Flag -->
                                <td>Back to Back Order:</td>
                                <td>
                                	<!-- <input type="checkbox" id="BackToBackFlag" name="BackToBackFlag" <?php if($InvHeaderData['CurrentStep']>1){ echo 'disabled'; }?> <?php if($InvHeaderData['BackToBackFlag']){ echo "checked"; } ?>>-->
                                	<select id="BackToBackFlag" name="BackToBackFlag" <?php if($InvHeaderData['CurrentStep']>1){ echo 'disabled'; }?> >
                                		<option value=0 <?= ($InvHeaderData['BackToBackFlag'] == 0 ? 'selected' : '' )?>>- Please Select -</option>
                                		<option value=1 <?= ($InvHeaderData['BackToBackFlag'] == 1 ? 'selected' : '' )?>>Back To Back</option>
                                		<option value=2 <?= ($InvHeaderData['BackToBackFlag'] == 2 ? 'selected' : '' )?>>Modified Back To Back</option>
                                		
                                	</select>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="priority-just" <?php if (!($InvHeaderData['UrgentFlag'] ?? false)) echo "style=\"display: none\""; ?>>BR Priority Justification<span style="color:red">*</span>:</span></td>
                                <td>
                                    <span class="priority-just" <?php if (!($InvHeaderData['UrgentFlag'] ?? false)) echo "style=\"display: none\""; ?>>
                                        <textarea id='PriorityJustification'
                                                  name='PriorityJustification' rows='5' cols='40'
                                            <?php if ($currentStepLargerThanOne) echo "disabled"; ?>><?php echo ($InvHeaderData['PriorityJustification'] ?? ""); ?></textarea>
                                    </span>
                                </td>
                            </tr>
                            <tr>                            
                            <tr>
                            <td colspan="4">
                    <div id="ContentOuterDiv_1" class="ContentOuterDiv" >
                      <!--<div onclick="SelectListPart(1)" class="ListHeader" id="ListHeader_1">-->
                      <div class="ListHeader" id="ListHeader_1">
					    <table cellspacing="0" cellpadding="0" border="0">
                          <tr class="Theader">
                            <td align="left"><strong>&nbsp;Budget Item#</strong></td>
                            <td align="right">
							<?php if ($InvHeaderData['CurrentStep'] <= 1){ ?>
								<input id="AddItem" type="button" onclick="AddInvoiceLine(2);toggleContinue()" value="Add Item" class="button-standard"/>
								<input id="CopyItem" type="button" onclick="CopyInvoiceLine()" value="Copy Item" class="button-standard"/>
								<input id="DelItem" type="button" value="Delete Item" onclick="MoveInvoiveDataAsk()" class="button-standard"/>
							<?php } ?>
                            </td>
                            </td>
                          </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContentHeader_1" style="height:34px; overflow-x:hidden; "  >
                        <table id="DataTableLevel2Header" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;" >
                          <tr>
                            <th><div class="column_LineNum">Item</div></th>               
							<th nowrap="nowrap"><div class="column_BudgetType">Budget Item Type</div></th>				
							<th style="display:none"><div class="column_Hidden">Cost Type Code</div></th>
							<th nowrap="nowrap"><div class="column_CostTypeDesc">Cost Type</div></th>
							<th style="display:none"><div class="column_Hidden">Item Category Code</div></th>
							<th nowrap="nowrap"><div class="column_CostCatDesc">Item Category</div></th>
							<th style="display:none"><div class="column_Hidden">Currency Code</div></th>
							<th nowrap="nowrap"><div class="column_CurrencyDesc">Currency</div></th>
							<th nowrap="nowrap"><div class="column_TotalCost">Total Cost</div></th>
							<th nowrap="nowrap"><div class="column_TotalCostUSD">Total Cost USD</div></th>
							<th style="display:none"><div class="column_Hidden">Cost Saving Value</div></th>
							<th nowrap="nowrap"><div class="column_CostSavingDesc">Cost Saving</div></th>
							<th nowrap="nowrap"><div class="column_SRNum">SR Number</div></th>
                            <th nowrap="nowrap"><div class="column_ProductCode">Product Code</div></th>
                            <th nowrap="nowrap"><div class="column_UniversalServiceNumber">Service ID</div></th>
							<th nowrap="nowrap"><div class="column_Description">Item Description</div></th>
							<th nowrap="nowrap"><div class="column_VendorName">Vendor Name</div></th>
							<th style="display:none"><div class="column_Hidden">Item Sub-Category Code</div></th>
							<th nowrap="nowrap"><div class="column_CostSubcatDesc">Item Sub-Category</div></th>
							<th style="display:none"><div class="column_Hidden">Nomenclature  Code</div></th>
							<th nowrap="nowrap"><div class="column_NomenclateDesc">Nomenclature</div></th>
                              <th style="display:none"><div class="column_Hidden">SignedCo Code</div></th>
                              <th nowrap="nowrap"><div class="column_SignedCoDesc">Signed Company</div></th>
							<th style="display:none"><div class="column_Hidden">CCC Code</div></th>
							<th nowrap="nowrap"><div class="column_CCCDesc">CCC</div></th>
							<th nowrap="nowrap"><div class="column_FromAddress1">A End Address Line 1</div></th>
							<th nowrap="nowrap"><div class="column_FromAddress2">A End Address Line 2</div></th>
							<th nowrap="nowrap"><div class="column_FromAddress3">A End Address Line 3</div></th>
							<th style="display:none"><div class="column_Hidden">A End Country Code</div></th>
							<th nowrap="nowrap"><div class="column_FromCountryDesc">A End Country</div></th>
							<th style="display:none"><div class="column_Hidden">A End City Code</div></th>
							<th nowrap="nowrap"><div class="column_FromCityDesc">A End City</div></th>
							<th nowrap="nowrap"><div class="column_ToAddress1">B End Address Line 1</div></th>
							<th nowrap="nowrap"><div class="column_ToAddress2">B End Address Line 2</div></th>
							<th nowrap="nowrap"><div class="column_ToAddress3">B End Address Line 3</div></th>
							<th style="display:none"><div class="column_Hidden">B End Country Code</div></th>
							<th nowrap="nowrap"><div class="column_ToCountryDesc">B End Country</div></th>
							<th style="display:none"><div class="column_Hidden">B End City Code</div></th>
							<th nowrap="nowrap"><div class="column_ToCityDesc">B End City</div></th>
							<th style="display:none"><div class="column_Hidden">Exchange Rate</div></th>							
							<th nowrap="nowrap"><div class="column_UnitCost">Unit Cost</div></th>
							<th style="display:none"><div class="column_Hidden">UOM Code</div></th>
							<th nowrap="nowrap"><div class="column_UOMDesc">UOM</div></th>
							<th nowrap="nowrap"><div class="column_Quantity">Quantity</div></th>
							<th nowrap="nowrap"><div class="column_ContractPeriod">Contract Period</div></th>				
							<th nowrap="nowrap"><div class="column_ContractStart">Contract Start</div></th>
							<th nowrap="nowrap"><div class="column_ContractEnd">Contract End</div></th>
							<th style="display:none"><div class="column_Hidden">Action Type Code</div></th>
							<th nowrap="nowrap"><div class="column_OrderTypeDesc">Action Type</div></th>
							<th nowrap="nowrap"><div class="column_PrevCostItemID">Old Cost Item ID</div></th>
							<th nowrap="nowrap"><div class="column_ItemCreateUser">Create User</div></th>
							<th nowrap="nowrap"><div class="column_ItemCreateDate">Create Date</div></th>
							<th nowrap="nowrap"><div class="column_ItemLastUpdUser">Last Update User</div></th>
							<th nowrap="nowrap"><div class="column_ItemLastUpdDate">Last Update Date</div></th>
							<th style="display:none"><div class="column_Hidden">Vendor Code</div></th>
							<th style="display:none"><div class="column_Hidden">MALineID</div></th>
						  </tr>
                        </table>
                      </div>
                      <div class="ListContent" id="ListContent_1" style="border-bottom-width:0px;"
                           onscroll="InvoiceContentScroll(this)" >
						<table id="DataTableLevel2" cellspacing="1" cellpadding="0" class="tableLevel" style="margin: 0px; padding: 0px;">
							<tbody>
								<?php
								if($InvLineData) {
								foreach($InvLineData as $k=>$row) {									
									$randomrow = getRandomRow();
								?>
<tr dataindex="<?php echo $row['LineNum'] ?? "" ?>" id="row_<?php echo $randomrow; ?>" dataid="<?php echo $row['ID'] ?? "" ?>" onCLick="InvoiceLineOnClick(this,'');toggleContinue();checkCostSaving();SRManCheck();">
	<td col_name="LineNum" col_type="LABEL" style="background-color: rgb(224, 224, 224);"><div class="column_LineNum"><?php echo $row['LineNum'] ?? "" ?></div></td>
	<td col_name="BudgetType" col_type="RADIO" style="background-color: rgb(224, 224, 224);" ><div class="column_BudgetType"><?php echo $row['BudgetType'] ?? "" ?></div></td>
	<td col_name="CostType" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['CostType'] ?? "" ?></div></td>
	<td col_name="CostTypeDesc" col_type="" style="background-color: rgb(224, 224, 224);"><div class="column_CostTypeDesc"><?php echo $row['CostTypeDesc'] ?? "" ?></div></td>
	<td col_name="CostCat" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['CostCat'] ?? "" ?></div></td>
	<td col_name="CostCatDesc" col_type="" style="background-color: rgb(224, 224, 224);"><div class="column_CostCatDesc"><?php echo $row['CostCatDesc'] ?? "" ?></div></td>
	<td col_name="Currency" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['Currency'] ?? "" ?></div></td>
	<td col_name="CurrencyDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_CurrencyDesc"><?php echo $row['CurrencyDesc'] ?? "" ?></div></td>
	<td col_name="TotalCost" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_TotalCost"><?php echo $row['TotalCost'] ?? "" ?></div></td>
	<td col_name="TotalCostUSD" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_TotalCost"><?php echo $row['TotalCostUSD'] ?? "" ?></div></td>
	<td col_name="CostSaving" col_type="LABEL" style="display:none"><div class="column_CostSaving"><?php echo $row['CostSaving'] ?? "" ?></div></td>
	<td col_name="CostSavingDesc" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_CostSavingDesc"><?php echo $row['CostSaving'] ?? "" ?></div></td>
	<td col_name="SRNum" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_SRNum"><?php echo $row['SRNum'] ?? "" ?></div></td>
    <td col_name="ProductCode" col_type="SELECT" style="background-color: rgb(224, 224, 224)"><div class="column_ProductCode"><?php echo $row['ProductCode'] ?? "" ?></div></td>
    <td col_name="UniversalServiceNumber" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_UniversalServiceNumber"><?php echo $row['UniversalServiceNumber'] ?? "" ?></div></td>
	<td col_name="Description" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_Description"><?php echo $row['Description'] ?? "" ?></div></td>
	<td col_name="VendorName" col_type="TEXT" style="background-color: rgb(224, 224, 224);"><div class="column_VendorName"><?php echo $row['VendorName'] ?? "" ?></div></td>
	<td col_name="CostSubcat" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['CostSubcat'] ?? "" ?></div></td>
	<td col_name="CostSubcatDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_CostSubcatDesc"><?php echo $row['CostSubcatDesc'] ?? "" ?></div></td>
	<td col_name="Nomenclate" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['Nomenclate'] ?? "" ?></div></td>
	<td col_name="NomenclateDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_NomenclateDesc"><?php echo $row['NomenclateDesc'] ?? "" ?></div></td>
    <td col_name="SignedCo" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['SignedCo'] ?? "" ?></div></td>
    <td col_name="SignedCoDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_SignedCoDesc"><?php echo $row['SignedCoDesc'] ?? "" ?></div></td>
    <td col_name="CCC" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['CCC'] ?? "" ?></div></td>
	<td col_name="CCCDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_CCCDesc"><?php echo isset($row['CCCDesc']) ? $row['CCCDesc'] : ""?></div></td>
	<td col_name="FromAddress1" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_FromAddress1"><?php echo $row['FromAddress1'] ?? "" ?></div></td>
	<td col_name="FromAddress2" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_FromAddress2"><?php echo $row['FromAddress2'] ?? "" ?></div></td>
	<td col_name="FromAddress3" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_FromAddress3"><?php echo $row['FromAddress3'] ?? "" ?></div></td>
	<td col_name="FromCountry" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['FromCountry'] ?? "" ?></div></td>
	<td col_name="FromCountryDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_FromCountryDesc"><?php echo $row['FromCountryDesc'] ?? "" ?></div></td>
	<td col_name="FromCity" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['FromCity'] ?? "" ?></div></td>
	<td col_name="FromCityDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_FromCityDesc"><?php echo $row['FromCityDesc'] ?? "" ?></div></td>
	<td col_name="ToAddress1" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_ToAddress1"><?php echo $row['ToAddress1'] ?? "" ?></div></td>
	<td col_name="ToAddress2" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_ToAddress2"><?php echo $row['ToAddress2'] ?? "" ?></div></td>
	<td col_name="ToAddress3" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_ToAddress3"><?php echo $row['ToAddress3'] ?? "" ?></div></td>
	<td col_name="ToCountry" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['ToCountry'] ?? "" ?></div></td>
	<td col_name="ToCountryDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_ToCountryDesc"><?php echo $row['ToCountryDesc'] ?? "" ?></div></td>
	<td col_name="ToCity" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['ToCity'] ?? "" ?></div></td>
	<td col_name="ToCityDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_ToCityDesc"><?php echo $row['ToCityDesc'] ?? "" ?></div></td>
	<td col_name="ExRate_USD" col_type="TEXT" style="display:none"><div class="column_Hidden"><?php echo $row['ExRate_USD'] ?? "" ?></div></td>
	<td col_name="UnitCost" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_UnitCost"><?php echo $row['UnitCost'] ?? "" ?></div></td>
	<td col_name="UOM" col_type="SELECT" style="display:none"><div class="column_Hidden"><?php echo $row['UOM'] ?? "" ?></div></td>
	<td col_name="UOMDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_UOMDesc"><?php echo $row['UOMDesc'] ?? "" ?></div></td>
	<td col_name="Quantity" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_Quantity"><?php echo $row['Quantity'] ?? "" ?></div></td>
	<td col_name="ContractPeriod" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_ContractPeriod"><?php echo $row['ContractPeriod'] ?? "" ?></div></td>
	<td col_name="ContractStart" col_type="DATE" style="background-color: rgb(224, 224, 224)"><div class="column_ContractStart"><?php echo $row['ContractStart'] ?? "" ?></div></td>
	<td col_name="ContractEnd" col_type="DATE" style="background-color: rgb(224, 224, 224)"><div class="column_ContractEnd"><?php echo $row['ContractEnd'] ?? "" ?></div></td>
	<td col_name="OrderType" col_type="SELECT" style="display:none"><div class="column_OrderType"><?php echo $row['OrderType'] ?? "" ?></div></td>
	<td col_name="OrderTypeDesc" col_type="" style="background-color: rgb(224, 224, 224)"><div class="column_OrderTypeDesc"><?php echo $row['OrderTypeDesc'] ?? "" ?></div></td>
	<td col_name="PrevCostItemID" col_type="TEXT" style="background-color: rgb(224, 224, 224)"><div class="column_PrevCostItemID"><?php echo $row['PrevCostItemID'] ?? "" ?></div></td>
	<td col_name="ItemCreateUser" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_ItemCreateUser"><?php echo $row['ItemCreateUser'] ?? "" ?></div></td>
	<td col_name="ItemCreateDate" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_ItemCreateDate"><?php echo $row['ItemCreateDate'] ?? "" ?></div></td>
	<td col_name="ItemLastUpdUser" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_ItemLastUpdUser"><?php echo $row['ItemLastUpdUser'] ?? "" ?></div></td>
	<td col_name="ItemLastUpdDate" col_type="LABEL" style="background-color: rgb(224, 224, 224)"><div class="column_ItemLastUpdDate"><?php echo $row['ItemLastUpdDate'] ?? "" ?></div></td>
	<td col_name="VendorCode" col_type="" style="display:none"><div class="column_Hidden"><?php echo $row['VendorCode'] ?? "" ?></div></td>
	<td col_name="MALineID" col_type="" style="display:none"><div class="column_Hidden"><?php echo $row['MALineID'] ?? "" ?></div></td>

</tr>
								<?php 
								} } ?>
							</tbody>
						</table>
                      </div>
                      <div class="ListContent" id="ListEditPage_1"
                           style="overflow:auto; height:auto; padding-top:20px; " >
                        <table id="InvoiveEditDataTable" width="100%" border="0" >
						  <tr><td><table id="InvLineEditTable" width="100%">
                         
                          <tr class="edit_row">
                            <td width="15%">Budget Item No :</td>
                            <td width="35%" col_type="LABEL" col_name="LineNum" id="LineNum">&nbsp;</td>                        
                            <td width="15%"></td>                             					  
							<td width="35%"></td>                         
						  </tr>
						  
						  <tr class="edit_row" >											
                            <td>Old Cost Item ID <font id="compul" style="color:red;visibility:hidden;"> * </font>:</td>
                              <td width="21%" col_type="TEXT" col_name="PrevCostItemID"> 
							  <input type="text" id="PrevCostItemID" name="PrevCostItemID" style="width:89%;" onChange="formatCode(this,'CI');GetOldCostItemData(this.value);updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/>
							  <?php if ($InvHeaderData['CurrentStep'] <= 1) { ?>	
								<a id='SearchOCIbtn' href="javascript:openWindow('<?=$insight_lib_url?>/PopSelect.php?p=tm&i=0&f=PrevCostItemID',800,600,1,1)"><img id='looking_glass' src='<?=$insight_lib_url?>/search.gif' border="0" align='absmiddle' alt='Search' style='visibility:hidden;'></a>
							  <?php } ?>
							  </td>
							<td>Action Type<font color="red"> * </font>:</td>
                            <td col_type="SELECT" col_name="OrderType">
								<select style="width:95%;" id="OrderType" name="OrderType" onchange="checkCostSaving();Disable_Enable_OCI(this.value);chkContinue();updateBackDataTable(this);"<?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
									<option value="">- Please Select -</option>
									<?=getActionType()?>
									<option value="TERMINATE">Terminate</option>									
								</select>
						  </tr>
						  
						  <tr class="edit_row" >
                            <td width="15%">Vendor Name :</td>
                              <td width="35%" col_type="TEXT" col_name="VendorName">								
								<input type="text" name="VendorName" id="VendorName" autocomplete="off" onfocus="updateAutoCompleteOption();" onkeydown="updateVendor();" onkeyup="updateVendor();" onchange="updateVendor();updateBackDataTable(this);" onblur="updateVendor();" style="width:95%;" <?php if ($currentStepLargerThanOne) echo "disabled"; ?> />
								<div id="divNewVendor" style="display:none"><input type="checkbox" id="cbNewVendor" name="cbNewVendor" value="1" onclick="checkVendorExist(this);"> New Vendor</div>
			  
							  </td>
                         
                            <td width="15%">Budget Item Type<font color="red"> * </font>:</td>                             					  
							    <td width="35%" col_type="RADIO"  col_name="BudgetType">
								<INPUT TYPE="radio" ID="BudgetType" NAME="BudgetType" VALUE="Capex" onclick="renew_costtype_options();renew_cat_options(document.Input.CostType.value);renew_subcat_options(document.Input.CostCat.value);updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>Capex
								<INPUT TYPE="radio" ID="BudgetType" NAME="BudgetType" VALUE="Opex" onclick="renew_costtype_options();renew_cat_options(document.Input.CostType.value);renew_subcat_options(document.Input.CostCat.value);updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>Opex
							  </td>
                         
						  </tr>
                        
                          <tr class="edit_row" >
                            <td width="15%">Currency<font color="red"> * </font>:</td>
                              <td width="35%" col_type="SELECT" col_name="Currency">
								<select name="Currency" id="Currency" style="width:95%;" onChange="updateTotalCostUSD();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
									<option value=""/>
									<?php echo getCurrency('Y'); ?>
								</select>
							  </td> 
							  
                            <td >Cost Type<font color="red"> * </font>:</td>                            
								<td col_type="SELECT" col_name="CostType">
									<select style="width:95%;" name="CostType" id="CostType" onchange="renew_cat_options(this.value);SRManCheck();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
										<option value="">- Please Select -</option>
										<?php foreach($purchase_type as $value) {
											echo "<option value='".$value['CodeValue']."'>".$value['Description']."</option>";
										} ?>
									</select>						  
								</td>             
                          </tr>                         

						  <tr class="edit_row" >
							<td>Unit Cost / UOM<font color="red"> * </font>:</td>
							<td width="35%">
								<table width="95%" cellspacing="0" cellpadding="0" border="0">
									<tr>
										<td width="75%" col_type="TEXT" col_name="UnitCost"><input type="text" id="UnitCost" name="UnitCost" style="width:95%;" onChange="updateTotalCost();checkCostSaving();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/> / </td>
										<td width="25%" col_type="SELECT" col_name="UOM"><select id="UOM" style="width:100%;" onChange="checkCostSaving();updateContract();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/><option value=""> - - - </option><?=getUOMList()?></select></td>
									</tr>
								</table>
                            </td>
                              <!--<td width="21%" col_type="TEXT" col_name="UnitCost" col_name1="UnitCost" col_name2="UOM"><input type="text" id="UnitCost" name="UnitCost" style="width:70%;" onChange="updateTotalCost();" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/> / <select id="UOM" style="width:22%;"  <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/><option value=""> - - - </option><?=getUOMList()?></select></td>
								-->
							 <td>Item Category<font color="red"> * </font>:</td>
                              <td width="21%" col_type="SELECT" col_name="CostCat"> 
							
								<select name="CostCat" id="CostCat" style="width:95%;" onChange="renew_subcat_options(this.value);updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
								</select>
							  </td>            
                          </tr>
                          <tr class="edit_row" >
                            <td>Quantity<font color="red"> * </font>:</td>
                            <td col_type="TEXT" col_name="Quantity"><input type="text" id="Quantity" name="Quantity" style="width:95%;" onChange="chkQuan();updateTotalCost();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>                        

							 <td>Item Sub-Category<font color="red"> * </font>:</td>
                              <td width="21%" col_type="SELECT" col_name="CostSubcat">							  
								<select name="CostSubCat" id="CostSubcat" style="width:95%;" onchange="renew_nomen_options(this.value);updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
								</select>
							  </td>						 
						  </tr>						  
                          <tr class="edit_row" >
							<td>Contract Period <font id="cont4" style="color:red;visibility:hidden;"> * </font>:</td>
                            <td col_type="TEXT" col_name="ContractPeriod"><input type="text" id="ContractPeriod" name="ContractPeriod" style="width:95%;" onChange="updateTotalCost();updateContract();updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>							
							<td>Nomenclature :</td>
							<td width="21%" col_type="SELECT" col_name="Nomenclate"> 
								<select name="Nomenclate" id="Nomenclate" style="width:95%;" onChange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
                    
								</select>
							</td>                                                  
                          </tr>
						  <tr class="edit_row" >														
                            <td>Total Cost :</td>
                            <td col_type="LABEL" col_name="TotalCost" id="TotalCost">&nbsp;</td>                            
                              <td><span id="srNumToggle" class="notActive">SR Number</span><font id="SRMan" style="color:red;visibility:hidden;"> * </font>:</td>
                              <td width="21%" col_type="TEXT" col_name="SRNum">
							  <input type="text" id="SRNum" name="SRNum" style="width:89%;" onChange="formatCode(this,'SR');resetProdCode();getUSN(this.value);updateBackDataTable(this);" disabled="disabled" />
							  <!-- <input type="text" id="SRNum" name="SRNum" style="width:89%;" onChange="formatCode(this,'SR');resetProdCode();updateBackDataTable(this);" disabled="disabled" />-->
                                  <?php if ($InvHeaderData['CurrentStep'] <= 1) { ?>
                                  <a id='SearchSRbtn' style='display: none' href="javascript:openWindow('<?=$insight_lib_url?>/PopSelect.php?p=sr&f=SRNum',800,600,1,1)"><img src='<?=$insight_lib_url?>/search.gif' border="0" align='absmiddle' alt='Search'></a>
                                  <?php } ?>
							  </td>
						  </tr>
                          <tr class="edit_row" >
                              <td valign="top">Total Cost USD:</td>
                              <td valign="top" col_type="LABEL" col_name="TotalCostUSD" id="TotalCostUSD">&nbsp;</td>

                              <td>Service ID<font id="USNMan" style="color:red;visibility:hidden;"> * </font>:</td>
                              <td width="21%" col_type="TEXT" col_name="UniversalServiceNumber">
								<input type="text" id="UniversalServiceNumber" name="UniversalServiceNumber" style="width:89%;" onChange="checkUSN(this.value);updateBackDataTable(this);" disabled="disabled" />
								<a id='CheckEmptySR' style='display: none'  href="javascript:checkEmptySR(document.getElementById('UniversalServiceNumber').value)"><img style="width: 12px;vertical-align:middle;" src="exam.png"></a>
                              </td>
                          </tr>
						  <tr class="edit_row" >
                              <td></td>
                              <td>&nbsp;</td>
                              <td><span id="prodCodeToggle" class="notActive">Product Code</span><font id="ProdCodeMan" style="color:red;visibility:hidden;"> * </font>:</td>
                              <td width="21%" col_type="SELECT" col_name="ProductCode">
                                  <select id="ProductCode" name="ProductCode" onchange="resetSRNum();resetUSNNum();updateBackDataTable(this);" style="width:95%;" disabled="disabled">
                                      <option value="">- Please Select -</option>
                                      <?php foreach ($productCodeList as $productCode) { ?>
                                          <option value="<?=$productCode['Code']?>"><?php echo $productCode['Code'].' ('.$productCode['Name'].')'; ?></option>
                                      <?php } ?>                                      
                                  </select>
                              </td>                       
                          </tr>                          
						  <tr class="edit_row" >
                              <td></td>
                              <td>&nbsp;</td>
                            <td valign="top" rowspan='2'>Item Description<font color="red"> * </font>:</td>
                            <td col_type="TEXTAREA" col_name="Description" rowspan='2'>
                              <textarea id="item_description" name="item_description" style="width:296px; height:60px;" onChange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>></textarea>
							</td>                     
						<!-- #31956 Cost Saving-->
							
						  </tr>
						  <tr class="edit_row" >
							<td valign="top" id='CostSavingTitle' style="visibility: hidden;" >Cost Saving Per Unit Per UOM:</td>
                            <td valign="top" col_type="LABEL" col_name="CostSavingDesc" id="CostSavingDesc" style="visibility: hidden;">0</td> 
                            <td col_type="LABEL" col_name="CostSaving" id="CostSaving" style="visibility: hidden;">0</td>
						  </tr>
						  
						  <tr class="edit_row" >
                            <td>Contract Start <font id="cont1" style="color:red;visibility:hidden;"> * </font>:</td>
							<td col_type="DATE" col_name="ContractStart"><div id="ContractStartDiv"></div><script type="text/javascript" >dateInput('ContractStartDiv','ContractStart','','15','50')</script></td>
                              <td>Signed Company :</td>
                              <td col_type="SELECT" col_name="SignedCo">
                                  <select style="width:95%;" id="SignedCo" name="SignedCo" <?php if ($currentStepLargerThanOne) echo "disabled"; ?> onchange="renewCCCDropdown(this.value);updateBackDataTable(this);">
                                      <option value="">- Please Select -</option>
                                      <?=getSignedCompany()?>
                                  </select>
                              </td>

                          </tr>
						  
						  <tr class="edit_row" >
                            <td>Contract End <font id="cont2" style="color:red;visibility:hidden;"> * </font>:</td>
							<td col_type="DATE" col_name="ContractEnd"><div id="ContractEndDiv"></div><script type="text/javascript" >dateInput('ContractEndDiv','ContractEnd','','15','50')</script></td>
                              <td>CCC <font id="cont3" style="color:red;visibility:hidden;"> * </font>:</td>
                              <td col_type="SELECT" col_name="CCC">
                                  <select style="width:95%;" id="CCC" name="CCC" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
                                      <option value="">- Please Select Signed Company -</option>
                                  </select>
                              </td>
                          </tr>
						  
						  <tr class="edit_row" >
                            <td>A End Country :</td>
                            <td col_type="SELECT" col_name="FromCountry">
								<select style="width:95%;" id="FromCountry" name="FromCountry" onchange="renew_city_options(this.value,'FromCity');updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
									<option value="">- Please Select -</option>
									<?php foreach($country_list as $value) { ?>
										<option value='<?=$value['ID']?>'><?=$value['CountryName']?></option>
									<?php } ?>
								</select>
							<td>B End Country :</td>
                            <td col_type="SELECT" col_name="ToCountry">
								<select style="width:95%;" id="ToCountry" name="ToCountry" onchange="renew_city_options(this.value,'ToCity');updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>
									<option value="">- Please Select -</option>
									<?php foreach($country_list as $value) { ?>
										<option value='<?=$value['ID']?>'><?=$value['CountryName']?></option>
									<?php } ?>
								</select>
                          </tr>
						  
						  <tr class="edit_row" >
                            <td>City :</td>
                            <td col_type="SELECT" col_name="FromCity">
								<select style="width:95%;" name="FromCity" id="FromCity" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>	
									<option value="">- Please Select -</option>
								</select>							   
							<td>City :</td>
                            <td col_type="SELECT" col_name="ToCity">
								<select style="width:95%;" name="ToCity" id="ToCity" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>>	
									<option value="">- Please Select -</option>
								</select>
							</td>
                          </tr>
						  
						  <tr class="edit_row" >
                            <td>Address :</td>
                            <td col_type="TEXT" col_name="FromAddress1"><input type="text" style="width:95%;" id="FromAddress1" name="FromAddress1" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>   
							<td>Address :</td>
                            <td col_type="TEXT" col_name="ToAddress1"><input type="text" style="width:95%;" id="ToAddress1" name="ToAddress1" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>
                          </tr>
						  
						  <tr class="edit_row" >
                            <td></td>
                            <td col_type="TEXT" col_name="FromAddress2"><input type="text" style="width:95%;" id="FromAddress2" name="FromAddress2" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>   
							<td></td>
                            <td col_type="TEXT" col_name="ToAddress2"><input type="text" style="width:95%;" id="ToAddress2" name="ToAddress2" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>
                          </tr>	
						  
						  <tr class="edit_row" >
                            <td></td>
                            <td col_type="TEXT" col_name="FromAddress3"><input type="text" style="width:95%;" id="FromAddress3" name="FromAddress3" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>   
							<td></td>
                            <td col_type="TEXT" col_name="ToAddress3"><input type="text" style="width:95%;" id="ToAddress3" name="ToAddress3" onchange="updateBackDataTable(this);" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>/></td>
                          </tr>
						  
						  <tr class="edit_row" >
							<td col_type="TEXT" col_name="VendorCode"><input type="hidden" name="VendorCode" id="VendorCode" /></td>
                            <td></td> 
							<td>Create User :</td>
                            <td col_type="LABEL" col_name="ItemCreateUser">&nbsp;</td>
						  </tr>
						  
						  <tr class="edit_row" >
							<td col_type="TEXT" col_name="ExRate_USD"><input type="hidden" name="ExRate_USD" id="ExRate_USD" /></td>
                            <td></td> 
							<td>Create Date :</td>
                            <td col_type="LABEL" col_name="ItemCreateDate">&nbsp;</td>
							</tr>
						  <tr class="edit_row" >
                            <td col_type="TEXT" col_name="MALineID"><input type="hidden" name="MALineID" id="MALineID" /></td>
                            <td></td> 
							<td>Last Update User :</td>
                            <td col_type="LABEL" col_name="ItemLastUpdUser">&nbsp;</td>
						  </tr>
						  <tr class="edit_row" >
                            <td></td>
                            <td></td>   
							<td>Last Update Date :</td>
                            <td col_type="LABEL" col_name="ItemLastUpdDate">&nbsp;</td>                                                       
                          </tr>	
					  
						  </table></td></tr>						  


                        </table>
                        
						
						<?php if ($InvHeaderData['CurrentStep'] <= 1){ ?>
							<div align="center" class="PageButtonDiv">
							<fieldSet id="PageButtonAreaEditTable" class="PageButtonAreaEditTable">
							<span class="PageButtonArea" >
								<input id='SavebtnEditTable' type="button" onclick="return Validation('Save');" value="Save" class="button-standard"/>
								<input id="AddItemEditTable" type="button" onclick="AddInvoiceLine(2)" value="Add Item" class="button-standard"/>
							</span>
							</fieldSet>
							</div>
						<?php } ?>
						
						
                      </div>
                    </div>
                  </td>
                </tr>
                </tr>				
					
					<tr>
					  <td height="35" class="THeader" colspan="2">&nbsp;&nbsp;Capex (USD) : </td>
					  <td height="35" class="THeader" colspan="2">&nbsp;&nbsp;Opex (USD) : </td>
					</tr>
					<tr>
					  <td width="25%">Requested Amount :</td>
					  <td width="25%"><input type="text" name="RequestedCapEx" id="RequestedCapEx" value="<?php echo $InvHeaderData['RequestedCapEx']; ?>" style='background-color:#afafaf' readonly="readonly"></td>
					  <td width="25%">Requested Amount :</td>
					  <td width="25%"><input type="text" name="RequestedOpEx" id="RequestedOpEx" value="<?php echo $InvHeaderData['RequestedOpEx']; ?>" style='background-color:#afafaf' readonly="readonly"></td>
					</tr>
				
				<?php if(isset($_REQUEST['NextStep']) && $_REQUEST['NextStep']=='1' || $InvHeaderData['CurrentStep']> 1) { ?>
				<tr>
				
                  <td colspan="4">
                    <table id="MACost" border=0 cellpadding="2" cellspacing="1" style="" width='100%'>
						<?php
						// added by Alvin Leung, 2014-02-21 #19286
						$approverList = Array();
						// end added by Alvin Leung, 2014-02-21 #19286
						?>
						<?php 
						
						$MACost = getMACost($InvHeaderData['ID']); 				
						
						if($MACost){
							foreach($MACost as $k=>$row) {
								$BudgetMargin = getBudgetMargin($InvHeaderData['ID'],$row["ID"]);		
						
						?>
						<tr>					
							<td height="35" class="THeader" colspan="4">&nbsp;Revenue and Margin Information for <?=$row["ID"]?> - Service Contract Period : <?=$row["contract_period"]?> month(s)</td>
						</tr>
						<tr bgcolor="#999999">
							<td width="40%"><div align="center"><font color='#FFFFFF'>Type</font></div></td>
							<td width="20%"><div align="center"><font color='#FFFFFF'>One Time (USD)</font></div></td>
							<td width="20%"><div align="center"><font color='#FFFFFF'>Monthly (USD)</font></div></td>
							<td width="20%"><div align="center"><font color='#FFFFFF'>Total (USD)</font></div></td>
						</tr>
						<tr class="TOdd">
							<td>Selling Price in MA</td>
							<td><div align="right"><?=formatNumber($row["OneTimeRev"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["MonthlyRev"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["TotalContractRevenue"],2,1)?></div></td>
						</tr>
						<tr class="TEven">
							<td>Cost in MA</td>
							<td><div align="right"><?=formatNumber($row["OneTimeTC"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["MonthlyTC"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["TotalContractCost"],2,1)?></div></td>
						</tr>
						<tr class="TOdd">
							<td>Contribution Margin in MA</td>
							<td><div align="right"><?=formatNumber($row["OneTimeGM"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["MonthlyGM"],2,1)?></div></td>
							<td><div align="right"><?=formatNumber($row["TotalContractMargin"],2,1)?></div></td>
						</tr>
						<tr class="TEven">
							<td>Contribution Margin (%) in MA</td>
							<td><div align="right"><?=formatNumber($row["OneTimeGMP"],2,1)?>%</div></td>
							<td><div align="right"><?=formatNumber($row["MonthlyGMP"],2,1)?>%</div></td>
							<td><div align="right"><?=formatNumber($row["TotalContributionMarginPercent"],2,1)?>%</div></td>
						</tr>
						<?php
							$ActualOneTime = $BudgetMargin[0];
							$ActualMonthly = $BudgetMargin[1];
							$ActualTotal = $ActualOneTime+$ActualMonthly*$row["contract_period"];
						?>
						<tr class="TOdd">
							<td><b>Cost in Budget</b></td>
							<td><div align="right"><b><?=formatNumber($ActualOneTime,2,1)?></b></div></td>
							<td><div align="right"><b><?=formatNumber($ActualMonthly,2,1)?></b></div></td>
							<td><div align="right"><b><?=formatNumber($ActualTotal,2,1)?></b></div></td>
						</tr>
						<?php
							$ActualOneTimeCM = $row["OneTimeRev"]-$ActualOneTime;
							$ActualMonthlyCM = $row["MonthlyRev"]-$ActualMonthly;
							$ActualTotalCM =$row["TotalContractRevenue"]-$ActualTotal;
						?>
						<tr class="TEven">
							<td><b>Contribution Margin in Budget</b></td>
							<td><div align="right"><b><?=formatNumber($ActualOneTimeCM,2,1)?></b></div></td>
							<td><div align="right"><b><?=formatNumber($ActualMonthlyCM,2,1)?></b></div></td>
							<td><div align="right"><b><?=formatNumber($ActualTotalCM,2,1)?></b></div></td>
						</tr>
						<?php
							$onetime_gmp = CalMargin($row['OneTimeRev'],$ActualOneTimeCM);
							$monthly_gmp = CalMargin($row['MonthlyRev'],$ActualMonthlyCM);
							$total_gmp = CalTotalContributionMargin($row['TotalContractRevenue'],$ActualTotalCM);					
						?>
						<?php
							// added by Alvin Leung, 2014-02-21 #19286
							if(formatNumber($row["TotalContributionMarginPercent"],2,1) > formatNumber($total_gmp,2,1)) {
								$CNNo = substr($row["ID"],2);
								
								$sql = "SELECT DISTINCT lgname.LoginName
										FROM tblSalesApproval_Xaction_Sub sub, tblSalesApproval_Grp_Prod_Reg_LgName lgname, tblSalesApproval_Grp_Prod_Reg reg, tblStaffGps grp
										WHERE sub.Grp_Prd_Reg_LgName_ID = lgname.ID
										AND lgname.Grp_Prod_Reg_ID = reg.ID
										AND lgname.LoginName = grp.LoginName
										AND sub.XactionID = (SELECT MAX(ID) as MaxID FROM tblSalesApproval_Xaction WHERE CostAnaID = " . $CNNo . ")
										AND sub.Action in ('A','D','H')
										AND reg.GrpID in ('BUH','PROD_MGR','CFO')
										AND grp.GroupID = 'BRA'";

								$resultApprover = mysqli_query($insightDBLink, $sql);
								for ( $i = 1; $i <=mysqli_num_rows($resultApprover); $i++) {
									$row = mysqli_fetch_assoc($resultApprover);
									$approverList[] = $row['LoginName'] ?? "";
								}
							}
							// end added by Alvin Leung, 2014-02-21 #19286
						?>
						<tr class="TOdd">
							<td><b>Contribution Margin (%) in Budget</b></td>
							<td><div align="right"><b><?=formatNumber($onetime_gmp,2,1)?>%</b></div></td>
							<td><div align="right"><b><?=formatNumber($monthly_gmp,2,1)?>%</b></div></td>
							<td><div align="right"><b><?=formatNumber($total_gmp,2,1)?>%</b></div></td>
						</tr>
						
						<?php
							}
						}
						?>
					</table>
				  </td>
				</tr>
				<?php } ?>
                <tr>
                  <td colspan="4">
                    <!-- 动态显示下拉框 -->
                    <table id="BUAprrovalList" border=0 cellpadding="2" cellspacing="1" style="display:none;" width='100%'>
						<tr>					
							<td height="35" class="THeader" colspan="4">&nbsp;&nbsp;<?=findBRADescription();?> (One/Multiple approvers can be selected)</td>
						</tr>
						<tr bgcolor="#999999">
							<td height="23" width='10%'><div align="center"><font color='#FFFFFF'>Approver</font></div></td>
							<td width='30%'><div align="center"><font color='#FFFFFF'>Title</font></div></td>
							<td width='30%'><div align="center"><font color='#FFFFFF'>Capex (USD)</font></div></td>
							<td width='30%'><div align="center"><font color='#FFFFFF'>Opex (USD)</font></div></td>							
						</tr>	
					
                    <?php				
					
					$sql = "SELECT ActionUser, Amount1, Amount2, Role, ID from tblPCActFlow where ReferenceID = '$id' and LevelInd = 'BR' AND Sequence = 2 ORDER BY ID";
					//echo $sql;
				   
					$result_main_1 = mysqli_query($insightDBLink, $sql);
					/*$numOfRows = mysql_num_rows($result_main_1);
					//echo "NUM=".$numOfRows;
					if ($numOfRows == 0){
						$numOfRows =5;
					}*/
				 
					// 3 - step 1
					$TotalCapex = 0;
					$TotalOpex =  0;

					for ( $x = 1; $x <=10; $x++) {
						$DBTrow_main_12 = mysqli_fetch_row($result_main_1);
                        $ActionUser = NULL;
                        $CapexLimit = 0;
                        $OpexLimit = 0;
                        $ActFlowID = NULL;

                        if ($DBTrow_main_12) {
                            $ActionUser =  $DBTrow_main_12[0];
                            $CapexLimit =  $DBTrow_main_12[1];
                            $TotalCapex += $CapexLimit;
                            $OpexLimit =  $DBTrow_main_12[2];
                            $TotalOpex += $OpexLimit;
                            $ActFlowID = $DBTrow_main_12[4];
                        }

						// added by Alvin Leung, 2014-02-21 #19286
						if($ActionUser != NULL && isset($approverList)) {
							$key = array_search($ActionUser, $approverList);
							if(FALSE !== $key) {
								array_splice($approverList, $key, 1);
							}
						}else{
							if (isset($approverList) && isset($approverList[0])) {
                              $ActionUser = $approverList[0];
                              array_splice($approverList, 0, 1);
                            }
						}
						// end added by Alvin Leung, 2014-02-21 #19286
						
					
						$V_2 = '';  
						if ($currentStepLargerThanOne) {$V_2 = "disabled"; }
						
						echo '<tr>';
						echo '<td><select name="BUHead_'.$x.'" id="BUHead_'.$x.'"   '.$V_2.' onChange="renew_BUHeadTitle(this.value,'.$x.');renew_BUHeadAmount(this.value,'.$x.');">';
						echo '<option></option>';
						
						$sql_1 = "SELECT g.LoginName from tblStaffGps as g, tblStaffInfo as i where g.LoginName = i.LoginName AND g.GroupID = 'BRA' and (i.DateQuit is null or i.DateQuit > NOW()) order by i.StaffNameLast, i.StaffNameFirst, i.StaffNickname asc";

						// echo $sql_1;

						$result_main = mysqli_query($insightDBLink, $sql_1);
						for ( $b = 1; $b <=mysqli_num_rows($result_main); $b++) {
						$DBTrow_main = mysqli_fetch_row($result_main);
						$LoginName =  $DBTrow_main[0];  
  ?>
  
 <option value="<?php echo $LoginName ?>" <?php if ($LoginName == $ActionUser) echo 'selected'; ?>><?php  

  $Title = getUserTitle($LoginName);
   
   //echo $SQL_co;
  if ($LoginName == $ActionUser) {
    $approver_title[$x] = $Title;
  }
   
  //echo "<br>".$x;

 // $LoginName = $second_name." ".$first_name." ".$nick_name." ".$Title." ".$x." ".$approver_title[$x];	
  //$LoginName = $second_name." ".$first_name." ".$nick_name;	
 
 echo getUserFullName($LoginName); 
 
 ?></option> 
  <?php
  
 
  }
						
						?>
						</select><input type="hidden" name="BUHeadActFlowID_<?=$x?>" id="BUHeadActFlowID_<?=$x?>" value="<?=$ActFlowID?>"></td>
						<td><?=isset($approver_title[$x]) ? $approver_title[$x] : "" ?></td>
						<td>							
							<input type="text" name="capex_limit_<?=$x?>" id="capex_limit_<?=$x?>" value="<?=formatNumber($CapexLimit,2,1)?>" onChange="BuReqAmountChange(this,'Capex')" <?=$V_2?>>
							<input type="text" name="capex_limit_<?=$x?>_percent" id="capex_limitpercent_<?=$x?>" onChange="BuReqPerChange(this,'Capex')" size="6" <?=$V_2?>>%
						</td>
						<td>
							<input type="text" name="opex_limit_<?=$x?>" id="opex_limit_<?=$x?>" value="<?=formatNumber($OpexLimit,2,1)?>" onChange="BuReqAmountChange(this,'Opex')" <?=$V_2?>>
							<input type="text" name="opex_limit_<?=$x?>_percent" id="opex_limitpercent_<?=$x?>" onChange="BuReqPerChange(this,'Opex')" size="6" <?=$V_2?>>%
						</td>
                        </tr>
					<?php } ?>
						<tr bgcolor="#999999">
							<td colspan="2"><div align="right"><font color='#FFFFFF' style="font-weight: bold;">Total (USD):&nbsp;&nbsp;</font></div></td>
							<td><div id='TotalCapex'><?=formatNumber($TotalCapex,2,1)?></div><div id='TotalCapexPer'></div></td>
							<td><div id='TotalOpex'><?=formatNumber($TotalOpex,2,1)?></div><div id='TotalOpexPer'></div></td>							
						</tr>					
                    </table>
                  </td>
                  </tr>
				  
					<?php if ($InvHeaderData['CurrentStep'] <= 1) { ?>
					<tr>					
					<td colSpan=4>						
						<table id="AprrovalList" cellpadding="3" cellspacing="0" width='100%' style="display:none;">
							<tr id="ALHeader">
							  <td height="35" class="THeader" colspan="2" width='50%'>Approval List (Capex) : </td>
							  <td height="35" class="THeader" colspan="2" width='50%'>Approval List (Opex) : </td>
							</tr>
							<tr style="display:none">
							  <td width='25%'></td>
							  <td width='25%'><select id="ApproveCapSeq3" name="ApproveCapSeq3" style="display:none"></select></td>
							  <td width='25%'></td>
							  <td width='25%'><select id="ApproveOpSeq3" name="ApproveOpSeq3" style="display:none"></select></td>
							</tr>
							<tr style="display:none">
							  <td></td>
							  <td><select id="ApproveCapSeq4" name="ApproveCapSeq4" style="display:none"></select></td>
							  <td></td>
							  <td><select id="ApproveOpSeq4" name="ApproveOpSeq4" style="display:none"></select></td>
							</tr>
							<tr style="display:none">
							  <td></td>
							  <td><select id="ApproveCapSeq5" name="ApproveCapSeq5" style="display:none"></select></td>
							  <td></td>
							  <td><select id="ApproveOpSeq5" name="ApproveOpSeq5" style="display:none"></select></td>
							</tr>
							<tr style="display:none">
							  <td></td>
							  <td><select id="ApproveCapSeq6" name="ApproveCapSeq6" style="display:none"></select></td>
							  <td></td>
							  <td><select id="ApproveOpSeq6" name="ApproveOpSeq6" style="display:none"></select></td>
							</tr>
							<tr style="display:none">
							  <td></td>
							  <td><select id="ApproveCapSeq7" name="ApproveCapSeq7" style="display:none"></select></td>
							  <td></td>
							  <td><select id="ApproveOpSeq7" name="ApproveOpSeq7" style="display:none"></select></td>
							</tr>
							<tr style="display:none">
							  <td></td>
							  <td><select id="ApproveCapSeq9" name="ApproveCapSeq9" style="display:none"></select></td>
							  <td></td>
							  <td><select id="ApproveOpSeq9" name="ApproveOpSeq9" style="display:none"></select></td>
							</tr>
						</table>
					</td>
					</tr>
					<?php } ?>
					<!--
					<tr>
					  <td>Approved Amount :</td>
					  <td><input type="text" name="ApprovedCapEx" id="ApprovedCapEx" value="<?php echo $InvHeaderData['ApprovedCapEx']; ?>" disabled></td>
					  <td>Approved Amount :</td>
					  <td><input type="text" name="ApprovedOpEx" id="ApprovedOpEx" value="<?php echo $InvHeaderData['ApprovedOpEx']; ?>" disabled></td>
					</tr>
					<tr>
					  <td>Spent Amount </td>
					  <td><input type="text" name="SpentCapEx" id="ProjectName" value="<?php echo $InvHeaderData['SpentCapEx']; ?>" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>></td>
					  <td>Spent Amount </td>
					  <td><input type="text" name="SpentOpEx" id="ProjectName" value="<?php echo $InvHeaderData['SpentOpEx']; ?>" <?php if ($currentStepLargerThanOne) echo "disabled"; ?>></td>
					</tr>
					<tr>
					  <td>Available Amount </td>
					  <td>&nbsp;</td>
					  <td>Available Amount </td>
					  <td>&nbsp;</td>
					</tr>-->
					

				</table>
				
				
				</td></tr>				
                <tr>
                  <td colspan="4">
                    <table id="EventLogListTable" border=0 cellpadding="0" cellspacing="1" class="table">
                      <tr class='THeader'>
                        <td height="23" colspan="8" align=left  valing="top"><strong>&nbsp;Budget Approval Event Log</strong></td>
                      </tr>
                      <tr bgcolor="#999999" >
                        <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Type</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Details</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">File Attachment</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create Date</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create User</font></strong></div></td>
						<td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Email</font></strong></div></td>
						<td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Related Line Item</font></strong></div></td>
                      </tr>
                      <?php
                      if(isset($PaymentEventLogData) && $PaymentEventLogData) {
                        $logCount = 1;
                        foreach($PaymentEventLogData as $row) {
						  if($row["DocType"] == "STATUS") {
							$row["DocType"] = "Status Change";
							} else {
                                $row["DocType"] = getOneCell("SELECT Description FROM tblGenericCode WHERE CodeType = 'DocType' AND CodeValue = '".$row["DocType"]."' AND CodeCat = 'EventLogBR' ORDER BY Sequence");
							}
                          $className = ($logCount%2==1)?"TOdd":"TEven";
                          ?>
                      <tr  class="<?php echo $className; ?>" >
                        <td height="23" align=left  valing="top"><div align="center"><?php echo $logCount++; ?></div></td>
                        <td align=left  valing="top" tdclass="DocType"><div align="center"><?php echo (!isset($row['DocTypeDesc']) || $row['DocTypeDesc']=='')?$row['DocType']:$row['DocTypeDesc']; ?></div></td>
                        <td align=left  valing="top"><div align="center"><?php echo $row['Description'] ?> </div></td>
                        <td align=left  valing="top">
                            <div align="center">
                              <?php //if(isset($row['Attachment']) && $row['Attachment']!='') {
                                  if(isset($row['Attachment']) && $row['Attachment']!='') {
                                      
                                      if(isset($row['Original_file']) && $row['Original_file']!='') {
                                          echo '<a href="javascript:openWindowForAttachment(\''.getOriginalFileLoc($row['Attachment'], $row['Original_file']).'\', 800, 500, \'yes\');">'.$row['Original_file'].'</a>';
                                      }
                                      else {
                                        echo '<a href="javascript:openWindowForAttachment(\''.getFileLoc($row['Attachment']).'\', 800, 500, \'yes\');">'.substr($row['Attachment'], (strrpos($row['Attachment'], '/')+1) ).'</a>';
                                      }
                                      
                                  }
                              ?>
                            </div>
                        </td>
                        <td align=left  valing="top"><div align="center"><?php if($row['LogDate']!='') { echo date('d-M-Y H:i:s', strtotime($row['LogDate'])); } ?> </div></td>
                        <td align=left  valing="top"><div align="center"><?php echo getUserFullName($row['LogUser']); ?> </div></td>
						<td align=left  valing="top"><div align="center"><?php if(filter_var( $row['Action'], FILTER_VALIDATE_EMAIL )) { echo $row['Action'];} ?> </div></td>
						<td align=left  valing="top"><div align="center"><?php if($row["DocType"] != "Status Change" && $row['LogUser']==$PHP_AUTH_USER){ ?><input type='hidden' name='EventLogID[]' value="<?=$row['ID']?>"/><input type='text' name='EventLogRelatedItem[]' size="10" value="<?=$row['Filter1']?>"/><?php } else { echo $row['Filter1'];} ?> </div></td>
                      </tr>
                        <?php } } else {
                          echo '<tr><td align="center" colspan="8" style="height:30px;" class="TOdd">No log is avaliable </td></tr>';

                        } ?>
                    </table>
                    <br /><br />
                    <table id="EventLogEditTable" cellpadding="0" cellspacing="0" border="1" totalrow="1" width="99%">
                      <tr class='THeader' >
                        <td colspan="6" >Budget Approval Event Log</td>
                      </tr>                  
					  <tr class="EventLogOddRow" rownum="1" >
                        <td>Event/Doc Type :</td>
                        <td >
                          <select name="LogDocType[]">
                            <option value="" ></option>
                            <?php echo getLogDocType('Y') ?>
                          </select>
						  Related Line Item: <input type='text' name='LogEmailRelatedItem[]' />
                        </td>
                      </tr>
                      <tr class="EventLogOddRow" rownum="1" >
                        <td>Event/Doc Details :</td>
                        <td><textarea name="LogDescription[]" cols="55" rows="3" ></textarea> </td>
                      </tr>
                      <tr class="EventLogOddRow" rownum="1" >
                        <td>Attachment :</td>
                        <td align="left" >
                          <input type='hidden' name='LogAttachment[]' id='log_attm0' value=''/><table><tr><td><input type='button' name='uploadButton' value='Upload' onClick='javascript:openWindow("file_upload.php?atchName=log_attm&pathName=log_attm_path&indexValue=0",600,500,0,1)'></td><td><span id='log_attm_path0'></span><span id="swfUploadFileName_1" ></span>
                          <span style='display: none;' id="swfUploadObject_1"><span id="swfUploadButton_1"></span></span></td></tr></table>
                        </td>
                      </tr>
					  <tr class="EventLogOddRow" rownum="1" >
                        <td>Email Address : <br/></td>
                        <td><input type="hidden" name="LogEmailAddress[]"><input type='text' name='LogEmailUserName[]' size='55' disabled /> <a href="javascript:openWindow('<?=$pct_common_url?>/GetMgtToEventLog.php?FormName=Input&FieldID=LogEmailAddress[]&FieldName=LogEmailUserName[]&ID=0',300,200,1,1)"><img src="<?=$insight_lib_url?>/search.gif" style="border-width:0px"></a> <a href="javascript:clearEventLogEmail(0)"><img src="<?=$insight_lib_url?>/del.gif" style="border-width:0px"></a></td>
                      </tr>
                      
                      <tr id="EventLogButtonRow" >
                        <td colspan="6" style="background-color:#cccccc; padding-left:20px;">
                          <input type="button" value="Add more" onclick="EventLogMoreRow(this)" />
                          <input type="text" value="1" style="width:30px" />
                          Items
                        </td>
                      </tr>
                      
                    </table>
                  </td>
                </tr>
                <tr>
                  <td align="center"  colspan="4" style="padding-top:10px" >
                    <fieldSet class="PageButtonAreaEdit">
						<span class="PageButtonArea" >
						<?php // kavis task 19941
						$q = mysqli_query($insightDBLink, "SELECT BRStatus FROM tblBRBudget WHERE ID = $BRID");
						$r = mysqli_fetch_assoc($q);
						if (($r["BRStatus"] ?? "") == "Cancelled") {
							$q = 0;
							echo '<input id="Savebtn" type="button" onclick="return Validation(\'Save\');" value="Re-activate" class="button-standard"/>';
						} else {
							$q = 1;
							echo '<input id="Savebtn" type="button" onclick="return Validation(\'Save\');" value="Save" class="button-standard"/>';
						} ?>
						<?php if ($InvHeaderData['CurrentStep'] <= 1){ ?>
							<?php if ($q) { ?>
							<input id='nStepbtn' type='button' onclick="return Validation('NextStep');" value='Next Step' class="button-standard" seq='2' />
							<?php } ?>
							<input id='pStepbtn' type='button' onclick="previousStep()" value='Previous Step' class="button-standard" style='display:none' seq='2' />
							<input id='Submitbtn' type='button' onclick="checkSubmit()" value='Submit' class="button-standard" style='display:none' seq='2' />
						<?php } ?>
						
						<?php 	if (checkEditable($InvHeaderData['ID'],1)){
							if ($InvHeaderData['CurrentStep'] >= 1 && $InvHeaderData['CurrentStep'] < 9){ ?>
							<input id='Cancelbtn' type='button' onclick="CancelBudget()" value='Cancel' class="button-standard"/>
						<?php }else if($InvHeaderData['BRStatus'] == "Open" ){
							$TotalBudget = floatval($InvHeaderData['AllocatedCapEx'])+floatval($InvHeaderData['AllocatedOpEx']);
							if($TotalBudget==0){ ?>
							<input id='Cancelbtn' type='button' onclick="CancelBudget()" value='Cancel' class="button-standard"/>
						<?php }else if($TotalBudget = floatval($InvHeaderData['SpentCapEx'])+floatval($InvHeaderData['SpentOpEx'])) {?>
							<input id='CloseProjectbtn' type='button' onclick="return checkForm('Close');" value='Close Project' class="button-standard"/>
						<?php } } }?>						
								
								<?php 
								   /*$StatusSql = "select max(sequence) from tblPCActFlow where LevelInd = 'BR' and ReferenceID = '$InvHeaderData[ID]' and ActionUser != ''";
	  //echo $StatusSql;
	  
	   $DBT1_3 = mysql_query($StatusSql);
       $DBTrow_3 = mysql_fetch_row($DBT1_3);
       $max_sequence = $DBTrow_3[0];*/				
								
								?>
						<input type="button" onclick="confirmExit();" value="Exit" class="button-standard"/>
						</span>
                    </fieldSet>
                  </td>
                </tr>                
        </table>
      </form>
    </center>


    <div id='ModelModeMessageDiv' style='display:none' title='Message' ></div>
    <div id='ModelConfirmMessageDiv' style='display:none' title='Confirm Message' ></div>
    <!--<div id="SelectEventLogDocTypeHtml" style='display:none' >
      <select name="InvLogDocType[]">
        <option value="" ></option>
		<?php //echo getISLin('Y') ?>
      </select>
    </div>-->
	
    <!--<script type="text/javascript" >lockupISData();</script>-->
	
	<?php if ($currentStepLargerThanOne || isset($_REQUEST['NextStep']) && $_REQUEST['NextStep']=='1'){ ?>
	<script type="text/javascript">disableDateField()</script>
	<?php } ?>
	
	<!-- 上传处理 -->
    <!-- <script type="text/javascript" src="./swfupload/swfupload.js"></script> -->
    <!-- <script type="text/javascript" src="./swfupload/swfupload.queue.js"></script>-->
    <!-- <script type="text/javascript" src="./swfupload/fileprogress.js"></script>-->
    <!-- <script type="text/javascript" src="./swfupload/handlers.js"></script>-->
	
	<script type="text/javascript" >ClickInvoiceLine('<?php echo isset($_REQUEST['InvoiceLine']) ? intval($_REQUEST['InvoiceLine']) : 0; ?>');</script>
	
	<!-- <script type="text/javascript" >EventLogAddRow();</script>-->

    <script type="text/javascript">
        var product_code_list = <?php echo json_encode($productCodeList); ?>;

        $(document).ready(function() {
            $('#srNumToggle').click(function() {
                enableSRNumField();
                enableUSNField();
                resetProdCode();
            });

            $('#prodCodeToggle').click(function() {
                enableProdCodeField();
                resetSRNum();
                resetUSNNum();
            });
        });
        
        ClickInvoiceLine(1);


    </script>

  </body>
</html>
