<?php
#error_reporting(E_ALL);
// task 11767 file holder 07/10/2011 Peter Choy
// File holder for task 11767 by Joan Ng 19/02/2014
// File holder for task 11767 by Alvin Leung 13/08/2014
// File holder for task       by Kavis Yiu 08/12/2014 Done
// File holder for task 28138 by Kavis Yiu 10/04/2015 Done
//File holder for task 31934 file holder 2015/10/02 Joseph
//Additional search criteria for task 55833 2020/04/14 Prashidha Shrestha

//include_once(getenv("INSIGHT_CONFIG"));
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/helper/common_helpers.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/hash_file_name.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once('ci_function.php');
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;
//session_start();

//$ID = $_GET["id"];

//$_SESSION["ID_1"] = $ID;

global $insightDBConn;
global $PHP_AUTH_USER;
global $insight_root;
global $budget_request_root;
global $purchase_request_root;
global $cost_term_root;
$attachment_location = "/upload/";

$Action = $_POST['Action'] ?? "";
$x = $_POST['textfield'] ?? "";
$aa = $_POST['rename_ci'] ?? "";
global $uomMap;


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
//Generate CSRF Token
$my_csrf_token = csrfToken();

if (isset($total) && $total >= 300) {
?>
  <script>
    //alert('1111');
  </script>
<?php
  }
?>
<HTML>

<HEAD>

  <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1" />
  <style type="text/css">
    /* <!--
    .style1 {
      color: #FF0000
    }
    --> */
  </style>
  <script>
    function openWindow1(file, width, height, scroll) {
      temp = "menubar=yes,location=no,directories=no,status=yes,scrollbars=" + scroll + ",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
      window.open(file, '', temp);
    }

    function GetXmlHttpObject() {
      if (window.XMLHttpRequest) {
        return new XMLHttpRequest();
      }
      if (window.ActiveXObject) {
        return new ActiveXObject("Microsoft.XMLHTTP");
      }
      return null;
    }

    function checkUncheckAll(theElement) {
      var theForm = theElement.form,
        z = 0;
      for (z = 0; z < theForm.length; z++) {
        if (theForm[z].type == 'checkbox' && theForm[z].name != 'checkall' && theForm[z].name ==
          'renew_ci_id[]') {
          theForm[z].checked = theElement.checked;
        }
      }
	  handleCheckboxClick();
    }

	function handleCheckboxClick() {
		// querySelector selects ONLY the FIRST element that matches the CSS selector
		const firstChecked = document.querySelector('input[name="renew_ci_id[]"]:checked');
		if (firstChecked) {
			const firstValue = firstChecked.value;
			console.log("First checked value is:", firstValue);
			// --- Perform your action with firstValue here ---
//			const project_num_obj = document.querySelector(`input[name="project_num[${firstValue}]"]`);
//			this.document.myForm.project_no.value = project_num_obj.value;
//			console.log("Assigned");
			var dataParam = "a=ajaxBugetInfo&ciid="+firstValue;
			$.ajax({
				type: "POST",
				url: "ajax_call.php",
				data:dataParam,
				success:backBudgetInfo,
				async:false
			});
		}
		else {
			console.log("No checkboxes are currently checked.");
			// --- Handle case when all checkboxes are unchecked ---
			resetBudgetInfo();
		}
	}

	function backBudgetInfo(serverData) {
		console.log("backBudgetInfo");
		var jsonObj = JSON.parse(serverData);
		console.log("status [" + jsonObj.status + "]");
		if (jsonObj.status == "success") {
//			const data = jsonObj.data;
//			Object.entries(data).forEach(([column, value]) => {
//				console.log(`${column}: ${value}`);
//			});
			if (jsonObj.data.BudgetItemID !== null && jsonObj.data.BudgetItemID > 0) {
				document.myForm.br_requestor.value = "<?php echo $PHP_AUTH_USER; ?>";
				$('#br_requestor').prop('disabled', true);
				if (jsonObj.data.ProjectManager !== null)
					document.myForm.project_manager.value = jsonObj.data.ProjectManager;
				else
					document.myForm.project_manager.value = "";
				if (jsonObj.data.ProjectInitiator !== null)
					document.myForm.project_initiator.value = jsonObj.data.ProjectInitiator;
				else
					document.myForm.project_initiator.value = "";
				if (jsonObj.data.ProjectSponsor !== null)
					document.myForm.project_sponsor.value = jsonObj.data.ProjectSponsor;
				else
					document.myForm.project_sponsor.value = "";
				document.myForm.sales_project_id.value = jsonObj.data.SalesProjectID;
				lockProjectField(document.myForm.sales_project_id.value,'project_no')
				document.myForm.project_no.value = jsonObj.data.ProjectNum;
				lockProjectField(document.myForm.project_no.value,'sales_project_id')
				document.myForm.budget_description.value = jsonObj.data.Description;
				if (jsonObj.data.ContinueFlag !== null)
					document.myForm.continue_flag.value = jsonObj.data.ContinueFlag;
				else
					document.myForm.continue_flag.value = "";
				if (jsonObj.data.BackToBackFlag !== null)
					document.myForm.back_to_back_order.value = jsonObj.data.BackToBackFlag;
				else
					document.myForm.back_to_back_order.value = "0";
				document.myForm.new_br.value = "";
				astforNew_br();
			}
			else {
				console.log("BudgetItemID [" + jsonObj.data.BudgetItemID + "]");
				resetBudgetInfo();
			}
		}
		else {
			console.log("message [" + jsonObj.message + "]");
			resetBudgetInfo();
		}
	}

	function resetBudgetInfo() {
		document.myForm.br_requestor.value = "";
		$('#br_requestor').prop('disabled', '');
		document.myForm.project_manager.value = "";
		document.myForm.project_initiator.value = "";
		document.myForm.project_sponsor.value = "";
		document.myForm.sales_project_id.value = "";
		lockProjectField(document.myForm.sales_project_id.value,'project_no')
		document.myForm.project_no.value = "";
		lockProjectField(document.myForm.project_no.value,'sales_project_id')
		document.myForm.budget_description.value = "";
		document.myForm.continue_flag.value = "";
		document.myForm.back_to_back_order.value = "0";
		document.myForm.new_br.value = "";
		astforNew_br();
	}

	function changeExistingBR(brNum) {
		if (!brNum || brNum.trim().length === 0) {
			resetExistingBR();
		}
		else {
			var exist_br = brNum.trim();
			var dataParam = "a=ajaxExistingBR&brid="+exist_br;
			$.ajax({
				type: "POST",
				url: "ajax_call.php",
				data:dataParam,
				success:backExistingBR,
				async:false
			});
		}
	}

	function backExistingBR(serverData) {
		console.log("backExistingBR");
		var jsonObj = JSON.parse(serverData);
		console.log("status [" + jsonObj.status + "]");
		if (jsonObj.status == "success") {
			if (jsonObj.data.CreateUser !== null)
				document.myForm.br_requestor.value = jsonObj.data.CreateUser;
			else
				document.myForm.br_requestor.value = "";
			if (jsonObj.data.ProjectManager !== null)
				document.myForm.project_manager.value = jsonObj.data.ProjectManager;
			else
				document.myForm.project_manager.value = "";
			if (jsonObj.data.ProjectInitiator !== null)
				document.myForm.project_initiator.value = jsonObj.data.ProjectInitiator;
			else
				document.myForm.project_initiator.value = "";
			if (jsonObj.data.ProjectSponsor !== null)
				document.myForm.project_sponsor.value = jsonObj.data.ProjectSponsor;
			else
				document.myForm.project_sponsor.value = "";
			document.myForm.sales_project_id.value = jsonObj.data.SalesProjectID;
			document.myForm.project_no.value = jsonObj.data.ProjectNum;
			document.myForm.budget_description.value = jsonObj.data.Description;
			if (jsonObj.data.ContinueFlag !== null)
				document.myForm.continue_flag.value = jsonObj.data.ContinueFlag;
			else
				document.myForm.continue_flag.value = "";
			if (jsonObj.data.BackToBackFlag !== null)
				document.myForm.back_to_back_order.value = jsonObj.data.BackToBackFlag;
			else
				document.myForm.back_to_back_order.value = "0";
		}
		else {
			console.log("message [" + jsonObj.message + "]");
			resetExistingBR();
		}
	}

	function resetExistingBR() {
		document.myForm.br_requestor.value = "";
		document.myForm.project_manager.value = "";
		document.myForm.project_initiator.value = "";
		document.myForm.project_sponsor.value = "";
		document.myForm.sales_project_id.value = "";
		lockProjectField(document.myForm.sales_project_id.value,'project_no')
		document.myForm.project_no.value = "";
		lockProjectField(document.myForm.project_no.value,'sales_project_id')
		document.myForm.budget_description.value = "";
		document.myForm.continue_flag.value = "";
		document.myForm.back_to_back_order.value = "0";
	}

	function lockProjectField(value,field) {
		if(value.length != 0)
			$('#' + field).prop('disabled', true);
		else
			$('#' + field).prop('disabled', '');
	}

    function save1() {
      //this.document.FrmCR.hold_variable.value = 100;
      prompt1('btn1p.gif', 'Increment Rate', 'Please enter Increment Rate', 'myfunction');
      prompt2('btn1p.gif', 'Change %', 'Please enter Change %', 'myfunction');
    }

    function checkBRCreator(brid, curCreator) {
      xmlhttp = GetXmlHttpObject();
      if (xmlhttp == null) {
        alert('Your browser does not support real time checking.');
      }

      var url = 'responsexml_tn.php?type=checkBRCreator&BRID=' + brid + '&creator=' + curCreator;
      xmlhttp.open('GET', url, false);
      xmlhttp.send(null);

      if (xmlhttp.readyState == 4) {
        return xmlhttp.responseText;
      }
      return true;
    }

    function save2() {
		console.log("budget_description: " + document.myForm.budget_description.value + "]");
      if (this.document.myForm.exist_br.value != '') {
        var checkCreator = checkBRCreator(this.document.myForm.exist_br.value,
          '<?= $PHP_AUTH_USER ?>');
        if (checkCreator) {
          alert(checkCreator);
          return false;
        }
      }

      if (this.document.myForm.new_br.value == 'yes') {
        if (this.document.myForm.project_manager.value == '') {
          alert("Please choose Project Manager!");
          this.document.myForm.project_manager.focus();
          return false;
        }
        if (this.document.myForm.br_requestor.value == '') {
          alert("Please choose BR Requestor!");
          this.document.myForm.br_requestor.focus();
          return false;
        }
        if (this.document.myForm.project_initiator.value == '') {
          alert("Please choose Project Initiator!");
          this.document.myForm.project_initiator.focus();
          return false;
        }
        if (this.document.myForm.project_sponsor.value == '') {
          alert("Please choose Project Sponsor!");
          this.document.myForm.project_sponsor.focus();
          return false;
        }
      }

      if (this.document.myForm.continueflag.value == false) {
        if (this.document.myForm.ReadyDate_year.value == '' ||
          this.document.myForm.ReadyDate_month.value == '') {
          alert("Please choose Start Date!");
          this.document.myForm.ReadyDate_year.focus();
        }
      }

      if ((this.document.myForm.result.value == '' || this.document.myForm.result.value == '') &&
        this.document.myForm.continueflag.checked == false) {
        alert("End Date cannot be empty!");
        this.document.myForm.ReadyDate_year.focus();
        return;
      }

      if (document.myForm.costitem_uom.value == '...') {
        alert("Please choose UOM!");
        document.myForm.costitem_uom.focus();
        return;
      }

      /*if (this.document.myForm.StartDate_year.value == '' || this.document.myForm.StartDate_month.value == '' ){
			alert("Please choose End Date!");
			this.document.myForm.StartDate_year.focus();
		} else if ((this.document.myForm.StartDate_year.value - this.document.myForm.ReadyDate_year.value) < 0 ){
			alert("End Date must be later than Start Date!");
			this.document.myForm.StartDate_year.focus();
		} else if ((this.document.myForm.StartDate_year.value == this.document.myForm.ReadyDate_year.value) && ((this.document.myForm.StartDate_month.value - this.document.myForm.ReadyDate_month.value ) < 0 )) {
			alert("End Date must be later than Start Date!");
			this.document.myForm.StartDate_month.focus();
		} else if ((this.document.myForm.StartDate_year.value == this.document.myForm.ReadyDate_year.value) && (this.document.myForm.StartDate_month.value == this.document.myForm.ReadyDate_month.value)  && ((this.document.myForm.StartDate_day.value - this.document.myForm.ReadyDate_day.value ) < 0 )) {
			alert("End Date must be later than Start Date!");
			this.document.myForm.StartDate_month.focus();
		} else */
      if (this.document.myForm.price_change_1.value != '' && isNaN(
          this.document.myForm.price_change_1.value)) {
        alert("Price Change % value should be greater than 0 and valid!");
        this.document.myForm.price_change_1.focus();
      } else if (this.document.myForm.price_change_2.value != '' && isNaN(
          this.document.myForm.price_change_2.value)) {
        alert("Price Change amount value should be valid!");
        this.document.myForm.price_change_2.focus();
      } else if (this.document.myForm.new_price.value != '' && isNaN(
          this.document.myForm.new_price.value)) {
        alert("New Price amount value should be valid!");
        this.document.myForm.new_price.focus();
      } else if (this.document.myForm.new_price.value != '' && isNaN(
          this.document.myForm.new_price.value)) {
        alert("New Price amount value should be valid!");
        this.document.myForm.new_price.focus();
      } else if (this.document.myForm.new_br.value == '') {
        alert("Please choose existing BR or new BR!");
        this.document.myForm.new_br.focus();
      } else if (this.document.myForm.new_br.value == 'no' && this.document.myForm.exist_br.value ==
        '') {
        alert("Please enter existing BR No!");
        this.document.myForm.exist_br.focus();
      } else if (this.document.myForm.new_br.value == 'yes' && this.document.myForm.project_no.value == '' && this.document.myForm.sales_project_id.value == '') {
        alert("Please enter Sales Project ID/Project No for new BR!");
        this.document.myForm.project_no.focus();
      } else if (this.document.myForm.exist_br.value != '' && isNaN(
          this.document.myForm.exist_br.value)) {
        alert("BR No value should be valid!");
        this.document.myForm.exist_br.focus();
      } else if (this.document.myForm.contract_period.value == '') {
        alert("Please enter Contract Period!");
        this.document.myForm.contract_period.focus();
      } else if (this.document.myForm.contract_period.value != '' && isNaN(
          this.document.myForm.contract_period.value)) {
        alert("Contract Period value should be valid!");
        this.document.myForm.contract_period.focus();
      } else if (this.document.myForm.costitem_uom.value == '') {
        alert("Please choose UOM!");
        this.document.myForm.costitem_uom.focus();
      } else if (window.confirm('Are you sure you want to submit the form?')) {
        //this.document.Input.textfield.value = 100;

        var theForm = myForm,
          z = 0,
          i = 0;
        for (z = 0; z < theForm.length; z++) {
          if (theForm[z].type == 'checkbox' && theForm[z].name == 'renew_ci_id[]' && theForm[z].checked) {
            //theForm[z].checked = theElement.checked;
            i = i + 1;
          }
        }

        if (i == 0) {
          alert("No cost item for batch renewal has been chosen. The form cannot submit");
        } else {
          this.document.myForm.submit();
        }
      }
    }

    function validateprice2() {
      //var p = getObject(price_change_2);
      var p2 = document.getElementById("price_change_2");
      var p3 = document.getElementById("new_price");
      var p1 = document.myForm.price_change_1.value;

      if (p1 != '') {
        p2.disabled = 'true';
        p3.disabled = 'true';
      } else {
        p2.disabled = '';
        p3.disabled = '';
      }
    }

    function validateprice1() {
      //var p = getObject(price_change_2);
      var p3 = document.getElementById("price_change_1");
      var p5 = document.getElementById("new_price");
      var p4 = document.myForm.price_change_2.value;

      if (p4 != '') {
        p3.disabled = 'true';
        p5.disabled = 'true';
      } else {
        p3.disabled = '';
        p5.disabled = '';
      }
    }

    function validatenewprice() {
      var p3 = document.getElementById("price_change_1");
      var p5 = document.getElementById("price_change_2");
      var p4 = document.myForm.new_price.value;

      if (p4 != '') {
        p3.disabled = 'true';
        p5.disabled = 'true';
      } else {
        p3.disabled = '';
        p5.disabled = '';
      }
    }
  </script>
  <link rel="stylesheet" href="tablesorter/themes/blue/style.css" type="text/css" media="print, projection, screen" />
	<!--<script type="text/javascript" src="tablesorter/jquery-1.6.4.js"></script>-->
	<script type="text/javascript" src="tablesorter/jquery-3.7.1.min.js"></script>
	<script type="text/javascript" src="tablesorter/jquery-migrate-1.4.1.min.js"></script>  
  <script type="text/javascript" src="tablesorter/jquery.tablesorter.js"></script>
  <!-- kavis yiu task (freeze cols) -->
  <script type="text/javascript" src="ColHeadFixer.js"></script>
  <script type="text/javascript">
    function calculateEndDate() {
      $("#result").val("");
      if ($("#continueflag").prop("checked") == false) {
        if ($("#ReadyDate_year").val() != "") {
          if ($("#costitem_uom").val() !== "...") {
            var uom = $("#costitem_uom").val();
            uom = uom.substring(uom.indexOf("|") + 1);
            var newContractMonths = $("#contract_period").val() * uom
            

            //2001/01/31 12:00:00 AM
            var d = new Date(
              $("#ReadyDate_year").val() + "/" + $("#ReadyDate_month").val() + "/" + $(
                "#ReadyDate_day").val() + ' 12:00:00 AM');
            d.setMonth(d.getMonth() + newContractMonths);
            d = new Date(d.setDate(d.getDate() - 1));
            var yyyy = d.getFullYear().toString();
            var mm = (d.getMonth() + 1).toString();
            var dd = d.getDate().toString();

            // CONVERT mm AND dd INTO chars
            var mmChars = mm.split('');
            var ddChars = dd.split('');

            // CONCAT THE STRINGS IN YYYY-MM-DD FORMAT
            var dateString = yyyy + '-' + (mmChars[1] ? mm : "0" + mmChars[0]) + '-' + (ddChars[1] ?
              dd : "0" + ddChars[0]);
            console.log(dateString);
            $("#result").val(dateString);
          }
        }
      }
    }

    $(document).ready(function() {
        $(function() {
            $("#tablesorter-demo").tablesorter({
                sortList: [
                    [0, 0],
                    [1, 0]
                ],
                widgets: ['zebra']
            });
            $("#options").tablesorter({
                sortList: [
                    [0, 0]
                ],
                headers: {
                    3: {
                        sorter: false
                    },
                    4: {
                        sorter: false
                    }
                }
            });

            $("#ReadyDate_year").change(function() {
                calculateEndDate();
            });
            $("#ReadyDate_month").change(function() {
                calculateEndDate();
            });
            $("#ReadyDate_day").change(function() {
                calculateEndDate();
            });
            $("#ReadyDate_Today").click(function() {
                console.log("Clicked");
                calculateEndDate();
            });
            $("#costitem_uom").change(function() {
                calculateEndDate();
            });
            $("#continueflag").click(function() {
                if ($("#continueflag").prop("checked")) {
                    $("#ReadyDate_year option:selected").prop("selected", false);
                    $("#ReadyDate_year option:first").prop("selected", "selected");
                    $('#ReadyDate_month option').remove();
                    $('#ReadyDate_day option').remove();

                    $("#ReadyDate_year").attr("disabled", true);
                    $("#ReadyDate_month").attr("disabled", true);
                    $("#ReadyDate_day").attr("disabled", true);
                } else {
                    $("#ReadyDate_year").attr("disabled", false);
                    $("#ReadyDate_month").attr("disabled", false);
                    $("#ReadyDate_day").attr("disabled", false);
                }
            });

            $("#contract_period").blur(function() {
                //console.log($("#contract_period").val());
                var pattern = /^\d+$/;
                if (pattern.test($("#contract_period").val())) {
                    //console.log("number");
                    calculateEndDate();
                } else {
                    //console.log("NaN");
                    $("#contract_period").focus();
                }
            });
        });
    });
  </script>
  <script type="text/javascript" src="date_input.js"></script>

  <style>
    .container {
      height: 22px;
      background-color: #EEE;
    }

    .fixit {
      top: 0px;
    }

    #topLeft {
      font-family: Arial;
      font-size: 13px;
      width: 99%;
      padding-left: 5px;
      padding-right: 5px;
      background-color: #EEE;
    }
  </style>
</head>

<body style="margin:0">
  <script>
     parent.topFrame.myJsProgressBarHandler.setPercentage('element1', '+20');
  </script>
  <form enctype="multipart/form-data" name="myForm" method="post" action="manual_renewal.php">
  	<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
    <TABLE id="tablesorter-demo" class="tablesorter" border="0" cellpadding="0" cellspacing="1">
      <thead>
        <tr>
          <?php if ($Action && $Action != 'Renew') { ?>
            <th style="width:62px" align="left" valign="top">
              <div align="center"><strong>Action</strong></div>
            </th>
          <?php } ?>
          <th style="width:79px" align="left" valign="top">
            <strong><b>Cost Item ID</b></strong><br />
          </th>
          <?php if ($aa == 'rename_ci') { ?>
            <th style="width:79px" align="left" valign="top">
              <strong>Batch Renewal</strong>
            </th>
            <th style="width:75px" align="left" valign="top">
              Next BR Project No
            </th>
            <th style="width:72px">
              <div align="center"><strong>Days to Expire</strong></div>
            </th>
          <?php } ?>
          <th style="width:62px" align="left" valign="top">
            <div align="center"><strong>History</strong></div>
          </th>
          <th style="width:62px">
            <div align="center"><strong>Vendor<br />Name</strong></div>
          </th>
          <th style="width:97px">
            <div align="center"><strong>Item<br />Status</strong></div>
          </th>
          <th style="width:91px">
            <div align="center"><strong>PO Number</strong></div>
          </th>
          <th style="width:61px">
            <div align="center"><strong>Vendor<br />Circuit ID</strong></div>
          </th>
          <th style="width:61px">
            <div align="center"><strong>Vendor<br />Order Ref</strong></div>
          </th>
          <th style="width:86px">
            <div align="center"><strong>Description</strong></div>
          </th>
          <th style="width:48px">
            <div align="center"><strong>Cost Type</strong></div>
          </th>
          <th style="width:55px">
            <div align="center"><strong>Billing<br />Type</strong></div>
          </th>
          <th style="width:48px">
            <div align="center"><strong>UOM</strong></div>
          </th>
          <th style="width:55px">
            <div align="center"><strong>Billing<br />Start<br />Date</strong></div>
          </th>
          <th style="width:55px">
            <div align="center"><strong> Billing<br />End<br />Date</strong></div>
          </th>
          <th style="width:57px">
            <div align="center"><strong>Actual<br />Term<br />Date</strong></div>
          </th>
          <th style="width:88px">
            <div align="center"><strong>Next<br />BR/CT/PR ID</strong></div>
          </th>
          <!--Added by JM -->
          <th style="width:150px">
            <div align="center"><strong>Next<br />BR/CT/PR Status</strong></div>
          </th>
          <th style="width:358px">
            <div align="center"><strong>Next BR/CT/PR&nbsp;Last&nbsp;Updated&nbsp;Date</strong></div>
          </th>
          <!--end Added by JM -->
          <?php if ($aa == 'rename_ci') { ?>
            <th style="width:88px">
              <div align="center"><strong>Next<br />BR PM</strong></div>
            </th>
          <?php } ?>
          <th style="width:57px">
            <div align="center"><strong>Target Term<br />Date</strong></div>
          </th>
          <th style="width:74px">
            <div align="center"><strong>Currency</strong><strong></strong></div>
          </th>
          <th style="width:65px">
            <div align="center"><strong>NRC<br />Local Cur<br />Amount</strong></div>
          </th>
          <th style="width:65px">
            <div align="center"><strong>MRC<br />Local Cur<br />Amount</strong></div>
          </th>
          <th style="width:65px">
            <div align="center"><strong>NRC<br />USD<br />Amount</strong></div>
          </th>
          <th style="width:65px">
            <div align="center"><strong>MRC<br />USD<br />Amount</strong></div>
          </th>
          <th style="width:68px">
            <div align="center"><strong>Quantity </strong></div>
          </th>
          <th style="width:53px">
            <div align="center"><strong>Unit Cost</strong></div>
          </th>
          <th style="width:66px">
            <div align="center"><strong>SR Number </strong></div>
          </th>
          <th style="width:66px">
            <div align="center"><strong>Service ID</strong></div>
          </th>
          <th style="width:66px">
            <div align="center"><strong>Project Number </strong></div>
          </th>
          <th style="width:47px">
            <div align="center"><strong>WO# </strong></div>
          </th>
          <th style="width:47px">
            <div align="center"><strong>BR# </strong></div>
          </th>
          <th style="width:73px">
            <div align="center"><strong>Item Category </strong></div>
          </th>
          <th style="width:134px">
            <div align="center"><strong>GL Account Code</strong></div>
          </th>
          <th style="width:117px">
            <div align="center"><strong>Signed&nbsp;Company </strong></div>
          </th>
          <th style="width:50px">
            <div align="center"><strong>SR Prov. CTR</strong></div>
          </th>
          <th style="width:80px">
            <div align="center"><strong>PR Requester </strong></div>
          </th>
          <th style="width:37px">
            <div align="center"><strong>PR ID </strong></div>
          </th>
          <th style="width:60px">
            <div align="center"><strong>Sales Region </strong></div>
          </th>
          <th style="width:80px">
            <div align="center"><strong>PR Creator </strong></div>
          </th>
        </tr>
      </thead>
      <tbody>
        <?php
        $start = microtime(true);
        //$cost_type = $_POST[CostType];
        $cost_type = $_POST["CostType"] ?? "";
        //$CostCat = $_POST[CostCat];
        $CostCat = $_POST["CostCat"] ?? "";
        //$CostSubcat = $_POST[CostSubcat];
        $CostSubcat = $_POST["CostSubcat"] ?? "";
        //$vendor_type = $_POST[vendor_type];
        $vendor_type = $_POST["vendor_type"] ?? "";
        //$budget_type = $_POST[budget_type];
        $budget_type = $_POST["budget_type"] ?? "";
        //$pop_id = $_POST[popID];
        $pop_id = $_POST["popID"] ?? "";
        //$sr_no = $_POST[sr_no];
        $sr_no = $_POST["sr_no"] ?? "";
        $usn = $_POST["usn"] ?? "";
        //$po_no = $_POST[po_no];
        $po_no = $_POST["po_no"] ?? "";
        //$vendor_code = $_POST[vendor_code];
        $vendor_code = $_POST["vendor_code"] ?? "";
        //$cost_item_id = $_POST[cost_item_id];
        $cost_item_id = $_POST["cost_item_id"] ?? "";
        //$project_no = $_POST[project_no];
        $project_no = $_POST["project_no"] ?? "";
        //$supplier_circuit_id = $_POST[supplier_circuit_id];
        $supplier_circuit_id = $_POST["supplier_circuit_id"] ?? "";
        //$wo_num = $_POST[wo_num];
        $wo_num = $_POST["wo_num"] ?? "";
        //$signed_co = $_POST[signed_co];
        $signed_co = $_POST["signed_co"] ?? "";
        //$PRID = $_POST[PRID];
        $PRID = $_POST["PRID"] ?? "";
        //$sales_region = $_POST[sales_region];
        $sales_region = $_POST["sales_region"] ?? "";
        //$item_status = $_POST[item_status];
        $item_status = $_POST["item_status"] ?? "";
        //$vendor_gps = $_POST[vendor_gps];
        $vendor_gps = $_POST["vendor_gps"] ?? "";
        //$prc = $_POST[prc];
        $prc = $_POST["prc"] ?? "";
        //added by Prashidha Shrestha
        //$billing_start_date_from = $_POST[billing_start_date_from];
        $billing_start_date_from = $_POST["billing_start_date_from"] ?? "";
        //$billing_start_date_to = $_POST[billing_start_date_to];
        $billing_start_date_to = $_POST["billing_start_date_to"] ?? "";
        //$billing_end_date_from = $_POST[billing_end_date_from];
        $billing_end_date_from = $_POST["billing_end_date_from"] ?? "";
        //$billing_end_date_to = $_POST[billing_end_date_to];
        $billing_end_date_to = $_POST["billing_end_date_to"] ?? "";
        //echo ;
        //$MRC_unit_cost = $_POST[MRC_unit_cost];
        $MRC_unit_cost = $_POST["MRC_unit_cost"] ?? "";
        //echo $MRC_unit_cost;
        //$NRC_unit_cost = $_POST[NRC_unit_cost];
        $NRC_unit_cost = $_POST["NRC_unit_cost"] ?? "";
        //echo $MRC_unit_cost;
        //$next_br_ct_pr_id = $_POST[next_br_ct_pr_id];
        $next_br_ct_pr_id = $_POST["next_br_ct_pr_id"] ?? "";


        //$cost_item_expire_date = $_POST[cost_item_expire_date];
        $cost_item_expire_date = $_POST["cost_item_expire_date"] ?? "";
        // echo $cost_item_expire_date;

        //$UOM = $_POST[UOM];
        $UOM = $_POST["UOM"] ?? "";

        //$br_num = $_POST[br_num];
        $br_num = $_POST["br_num"] ?? "";
        // echo $UOM;
        // echo $cost_item_expire_date;
        $textfield = $_POST["textfield"] ?? "";

        //$vendor_code = substr($vendor_code, strlen($vendor_code) - 6, strlen($vendor_code));
		if (strrpos($vendor_code, " "))
			$vendor_code = substr($vendor_code, strrpos($vendor_code, " ") + 1 - strlen((string) $vendor_code));

        //$pr_requester_form = $_POST[pr_requester];
        $pr_requester_form = $_POST["pr_requester"] ?? "";
        //$prov_ctr_form = $_POST[prov_ctr];
        $prov_ctr_form = $_POST["prov_ctr"] ?? "";
        
        $pr_requester_department = $_POST["pr_requester_department"] ?? "";
        
        //Check value in POST fields prevent SQL Injection
        if($project_no && trim($project_no)[0] == "'"){ //$project_no
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($vendor_code && trim($vendor_code)[0] == "'"){ //$vendor_code
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(!($Action == "" || $Action == "Renew" || $Action == "getID" || $Action == "getID")){ //$Action
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['pagefrom'])){ // $pagefrom
          $_POST['pagefrom'] = (int)($_POST['pagefrom']);
        }
        
        if($next_br_ct_pr_id && trim($next_br_ct_pr_id)[0] == "'"){ //$next_br_ct_pr_id
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['cost_item_id'])){ //$cost_item_id
          $_POST['cost_item_id'] = (int) $_POST['cost_item_id'];
        }
        if($sr_no && trim($sr_no)[0] == "'"){ //$sr_no
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($usn && trim($usn)[0] == "'"){ //$usn
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($item_status && trim($item_status)[0] == "'"){ //$item_status
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }




        if($CostSubcat && trim($CostSubcat)[0] == "'"){ //$CostSubcat
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($signed_co && trim($signed_co)[0] == "'"){ //$signed_co
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($supplier_circuit_id && trim($supplier_circuit_id)[0] == "'"){ //$supplier_circuit_id
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if($UOM && trim($UOM)[0] == "'"){ //$UOM
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        


        
        if(!($aa == '' || $aa == 'rename_ci' )){ //$rename_ci
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(($textfield ?? "") && trim($textfield)[0] == "'"){ //$textfield
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        
        


        if(($wo_num ?? "") && trim($wo_num)[0] == "'"){ //$wo_num
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        



        if(($PRID ?? "") && trim($PRID)[0] == "'"){ //$PRID
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }

        //Initialize value year, month, day

        if (!array_key_exists("billing_start_date_from_year", $_POST)) $_POST["billing_start_date_from_year"] = "";
        if (!array_key_exists("billing_start_date_from_month", $_POST)) $_POST["billing_start_date_from_month"] = "";
        if (!array_key_exists("billing_start_date_from_day", $_POST)) $_POST["billing_start_date_from_day"] = "";

        //Check value in POST fields prevent SQL Injection
        if(strlen((string) $project_no) != 0 && trim($project_no)[0] == "'"){ //$project_no
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $vendor_code) != 0 && trim($vendor_code)[0] == "'"){ //$vendor_code
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(!($Action == "" || $Action == "Renew" || $Action == "getID" || $Action == "getID")){ //$Action
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['pagefrom'])){ // $pagefrom
          $_POST['pagefrom'] = (int)($_POST['pagefrom']);
        }
        
        if(strlen((string) $next_br_ct_pr_id) != 0 && trim($next_br_ct_pr_id)[0] == "'"){ //$next_br_ct_pr_id
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['cost_item_id'])){ //$cost_item_id
          $_POST['cost_item_id'] = (int) $_POST['cost_item_id'];
        }
        if(strlen((string) $sr_no) != 0 && trim($sr_no)[0] == "'"){ //$sr_no
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $usn) != 0 && trim($usn)[0] == "'"){ //$usn
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $item_status) != 0 && trim($item_status)[0] == "'"){ //$item_status
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['billing_end_date_from_year']) &&  strlen((string) $_POST['billing_end_date_from_year']) != 0 && trim($_POST['billing_end_date_from_year'])[0] == "'"){ //$billing_end_date_from_year
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $CostSubcat) != 0 && trim($CostSubcat)[0] == "'"){ //$CostSubcat
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $signed_co) != 0 && trim($signed_co)[0] == "'"){ //$signed_co
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $supplier_circuit_id) != 0 &&  trim($supplier_circuit_id)[0] == "'"){ //$supplier_circuit_id
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $UOM) != 0 &&  trim($UOM)[0] == "'"){ //$UOM
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['billing_start_date_from_year']) && strlen((string) $_POST['billing_start_date_from_year']) != 0 && trim($_POST['billing_start_date_from_year'])[0] == "'"){ //$billing_start_date_from_year
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(!($aa == '' || $aa == 'rename_ci' )){ //$rename_ci
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['textfield']) && strlen((string) $_POST['textfield']) != 0 && trim($_POST['textfield'])[0] == "'"){ //$textfield
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST['billing_start_date_to_year']) && strlen((string) $_POST['billing_start_date_to_year']) != 0 && trim($_POST['billing_start_date_to_year'])[0] == "'"){ //$billing_start_date_to_year
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $wo_num) != 0 && trim($wo_num)[0] == "'"){ //$wo_num
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(isset($_POST["prov_ctr"]) && strlen((string) $_POST["prov_ctr"]) != 0 && trim($_POST["prov_ctr"])[0] == "'"){ //$prov_ctr
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }
        if(strlen((string) $PRID) != 0 && trim($PRID)[0] == "'"){ //$PRID
          header('HTTP/1.1 400 Bad Request', true, 400);
          exit();
        }

        $sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
        $result = mysqli_query($insightDBConn, $sql);

        $code_index = 1;
        if ($result) {
          while ($DBTrow = mysqli_fetch_row($result)) {
            $value = $DBTrow[0] ?? '';
            $Description = $DBTrow[1] ?? '';

            if ($vendor_type == $code_index) {
              $vendor_type = $value;
            }

            $code_index = $code_index + 1;
          }
        }

        if ($vendor_type == 10) {
          $vendor_type = "";
        }

        // echo $cost_type;

        // $query = "select CostType, VendorType, SRNum, PONum, VendorCode, ItemStatus, ID, ProjectNum, Description, StartDate, EndDate, USDAmount from tblPCSuppCostItem where ";

        // modified by karen 2009-11-17 debug for PRID search
        // $query = "select ID, SignedCo, VendorCode, ItemStatus, Description, CostType, CostCat, StartDate, EndDate, BillingPeriod, USDAmount, UOM, UnitCost, Currency, PONum, Quantity, VendorCircuitID, GLCode, PrevID, SRNum, ProjectNum, WONum, VendorDocNum from tblPCCostItem where tblPCCostItem.ID is not null ";
        //jmm

        $selectQueryPrefix = "select tblPCCostItem.ID, tblPCCostItem.SignedCo, tblPCCostItem.VendorCode, tblPCCostItem.ItemStatus,
            tblPCCostItem.Description, tblPCCostItem.CostType, tblPCCostItem.CostCat, tblPCCostItem.StartDate, tblPCCostItem.EndDate,
            tblPCCostItem.BillingPeriod, tblPCCostItem.USDAmount, tblPCCostItem.UOM, tblPCCostItem.UnitCost, tblPCCostItem.Currency,
            tblPCCostItem.PONum, tblPCCostItem.Quantity, tblPCCostItem.VendorCircuitID, tblPCCostItem.GLCode, tblPCCostItem.PrevID,
            tblPCCostItem.SRNum, tblPCCostItem.ProjectNum, tblPCCostItem.WONum, tblPCCostItem.VendorDocNum, tblPCCostItem.ItemCode,
            tblPCCostItem.TermDate, tblPCCostItem.ReqDetailID, tblPCCostItem.RequestUser, tblPCCostItem.OccupyFlag, tblPCReqHeader.CreateUser, tblPCReqHeader.BudgetID, 
            tblSale.SaleStatusID, tblSale.RFQID, tblPCCostItem.UniversalServiceNumber ";

        $countQueryPrefix = "select count(*) ";

        $query = "from tblPCCostItem
            left join tblPCReqDetail on tblPCCostItem.ReqDetailID=tblPCReqDetail.ID
            left join tblPCReqHeader on tblPCReqDetail.ReqID=tblPCReqHeader.ID
            left join tblSale on tblSale.ID = tblPCCostItem.SRNum
            left join tblReportingLevel on tblReportingLevel.LoginName = tblSale.SignedBDM
            left join tblStaffGps on tblStaffGps.LoginName = tblPCCostItem.RequestUser AND tblStaffGps.GroupID = 'PCC' 
            left join tblStaffInfo on tblStaffInfo.LoginName= tblPCCostItem.RequestUser
            where tblPCCostItem.ID is not null and tblPCCostItem.ID > 0 ";

        // $query = "select ID, CostType, VendorType, SRNum, PONum, VendorCode, ItemCode, ProjectNum, VendorCircuitID, WONum from tblPCCostItem where ((year(EndDate) > '$search_year') or (year(EndDate) = '$search_year' and month(EndDate) >= '$search_month')) and ((year(StartDate) < '$search_year') or (year(StartDate) = '$search_year' and month(StartDate) <= '$search_month')) and UPPER(ItemStatus) not in ('LOADED','UPDATED','DELETED', 'ordered') ";

        if (!isset($ORDERField)) {
          $ORDERField = "tblPCCostItem.ID";
        }

        if (!isset($ORDER)) {
          $ORDER = "ASC";
        }


        // cost cat **

        // find department
        // $SQL_co = "select Department FROM `tblStaffInfo` where LoginName = '$PHP_AUTH_USER'";

        // sample
        $SQL_NEW = mysqli_query($insightDBConn, "SELECT Region FROM tblStaffGps WHERE GroupID = 'PCEA' and LoginName = '$PHP_AUTH_USER'");
        $str_cost_type = mysqli_fetch_row($SQL_NEW);
        
        

        if ($str_cost_type) {
            $str_cost_type = reset($str_cost_type);
          if (trim($str_cost_type) != "ALL") {
            $lst_cost_type = explode(",", (string) $str_cost_type);
            $str_cost_type = "";
            foreach ($lst_cost_type as $value) {
              $str_cost_type .= "'" . trim($value) . "',";
              $is_hr = strtoupper(trim($value)) == "HR" ? true : false;
            }

            $str_cost_type = substr($str_cost_type, 0, -1);
            
            $logger->debug("Region = $str_cost_type");

            if ($str_cost_type != "'HR'") {
              // $query .= " AND tblPCCostItem.CostType in ($str_cost_type) AND tblPCCostItem.CostCat != 'CONSULT' ";
              $query .= " AND tblPCCostItem.CostType in ($str_cost_type) AND (tblPCCostItem.CostCat != 'CONSULT' or tblPCCostItem.CostCat is null) ";
            }

            if ($str_cost_type == "'HR'" && $cost_type == 'All') {
              $query .= " AND tblPCCostItem.CostType in ('HR')  ";
            }
          }
        } else {
          // $query .= " AND tblPCCostItem.CostType = 'SHOW NOTHING'";
        }
        // if (!$is_hr) $query .= " AND (tblPCCostItem.CostCat IS NULL AND tblPCCostItem.CostCat <> 'CONSULT')";

        // echo $str_cost_type;

        // cost_type
        if ($cost_type == '' || $cost_type == 'All') {
          // $query = $query." and ID is not null";
        } else if ($cost_type == 'COS%') {
          if ($str_cost_type == "'HR'") {
            $query = $query . " and tblPCCostItem.CostType like 'Cos%' and tblPCCostItem.CostCat = 'CONSULT'  "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          } else {
            $query = $query . " and tblPCCostItem.CostType like 'Cos%'  "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          }
        } else if ($cost_type == 'NET%') {
          if ($str_cost_type == "'HR'") {
            $query = $query . " and (tblPCCostItem.CostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) and tblPCCostItem.CostCat = 'CONSULT'  "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          } else {
            $query = $query . " and (tblPCCostItem.CostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          }
        } else if ($cost_type == 'HR') {
          $query = $query . " and tblPCCostItem.CostType = 'HR'   "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
        } else {
          if ($str_cost_type == "'HR'") {
//            $query = $query . " and tblPCCostItem.CostType = '" . $cost_type . "' and tblPCCostItem.CostCat = 'CONSULT' "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
            $query = $query . " and tblPCCostItem.CostType = ? and tblPCCostItem.CostCat = 'CONSULT' "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          } else {
//            $query = $query . " and tblPCCostItem.CostType = '" . $cost_type . "'"; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
            $query = $query . " and tblPCCostItem.CostType = ? "; // kavis task 28138, change 'CostType' to 'tblPCCostItem.CostType'
          }
        }

        // echo $str_cost_type." ".$query;
        // exit;

        // cost cat **
        if ($CostCat == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
          if ($str_cost_type == "'HR'" && $CostCat == 'CONSULT') {
            $query = $query . "   AND (tblPCCostItem.CostCat = 'CONSULT' ) ";
          } else {
//            $query = $query . " and  tblPCCostItem.CostCat = '" . $CostCat . "'";
            $query = $query . " and  tblPCCostItem.CostCat = ? ";
          }
        }

        // cost sub cat **
        if ($CostSubcat == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and  tblPCCostItem.CostSubcat = '" . $CostSubcat . "'";
          $query = $query . " and  tblPCCostItem.CostSubcat = ? ";
        }

        // UOM
        if ($UOM == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and  tblPCCostItem.UOM = '" . $UOM . "'";
          $query = $query . " and  tblPCCostItem.UOM = ? ";
        }

        // signed co **
        if ($signed_co == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and  tblPCCostItem.SignedCo = '" . $signed_co . "'";
          $query = $query . " and  tblPCCostItem.SignedCo = ? ";
        }

        // PRID
        if ($PRID == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
          // modified by karen 2009-11-17 debug for PRID search
          // $query = $query." and tblPCCostItem.ReqDetailID LIKE '%".$PRID."%'";
//          $query = $query . " and  tblPCReqDetail.ReqID LIKE '%" . $PRID . "%'";
          $query = $query . " and  tblPCReqDetail.ReqID LIKE ? ";
        }

        // budget ID
        if ($br_num == '') {
        } else {
//          $query = $query . " and  tblPCReqDetail.ReqID in ( select ID from tblPCReqHeader where BudgetID = '" . $br_num . "') ";
          $query = $query . " and  tblPCReqDetail.ReqID in ( select ID from tblPCReqHeader where BudgetID = ?) ";
          // $query = $query." and tblPCCostItem.ID in ( select PrevCostItemID from tblBRBudgetLine where BRID = '".$br_num."') ";
        }

        // vendor_type // Kavis: task
        if ($vendor_type == '' || $vendor_type == 'All') {
          // $query = $query." and ID is not null";
        } else {
//          $query = $query . " and tblPCCostItem.VendorType = '" . $vendor_type . "'";
          $query = $query . " and tblPCCostItem.VendorType = ? ";
        }

        // Kavis: task
        // budget_type
        if ($budget_type == '' || $budget_type == 'All') {
          // $query = $query." and ID is not null";
        } else {
//          $query = $query . " and tblPCCostItem.BudgetType = '" . $budget_type . "'";
          $query = $query . " and tblPCCostItem.BudgetType = ? ";
        }

        // Kavis: task
        // pop_id
        if ($pop_id == '') {
          // $query = $query." and ID is not null";
        } else {
//          $query = $query . " and (tblPCCostItem.PopID = '" . $pop_id . "' OR tblPCCostItem.PopID_Bend = '" . $pop_id . "')";
          $query = $query . " and (tblPCCostItem.PopID = ? OR tblPCCostItem.PopID_Bend = ?) ";
        }

        // SR NO **
        if ($sr_no == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and tblPCCostItem.SRNum = '" . $sr_no . "'";
          $query = $query . " and tblPCCostItem.SRNum = ? ";
        }

        // USN **
        if ($usn == '') {
        } else {
          $query = $query . " and tblPCCostItem.UniversalServiceNumber = ? ";
        }

        // PO Number **
        if ($po_no == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . "  and tblPCCostItem.PONum LIKE '%" . $po_no . "%'";
          $query = $query . "  and tblPCCostItem.PONum LIKE ? ";
        }
        //echo '<pre>';
        //echo $query;
        //echo '</pre>';

        // cost item expiry date **, kavis fix the date fomat from Y/m/d to Y-m-d
        //jm
        //echo $cost_item_expire_date;
        if ($cost_item_expire_date == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
          if ($cost_item_expire_date != '') {
            $time_slot = mktime(0, 0, 0, date("m"), date("d") + $cost_item_expire_date, date("Y"));
            $time_slot = date("Y-m-d", $time_slot);


            $time_slot_now = mktime(0, 0, 0, date("m"), date("d"), date("Y"));
            $time_slot_now = date("Y-m-d", $time_slot_now);
            //echo $time_slot;
          }

          // $query = $query." and tblPCCostItem.ProjectNum = '".$project_no."'";

          if ($cost_item_expire_date == '0') {
//            $query = $query . "   and tblPCCostItem.EndDate  <= '" . $time_slot_now . "' and tblPCCostItem.EndDate != '' and tblPCCostItem.EndDate != '0000-00-00' ";
            $query = $query . "   and tblPCCostItem.EndDate  <= ? and tblPCCostItem.EndDate != '0000-00-00' ";
          } else {
//            $query = $query . "  and tblPCCostItem.EndDate  >= '" . $time_slot_now . "'   and tblPCCostItem.EndDate  <= '" . $time_slot . "' and tblPCCostItem.EndDate != '' and tblPCCostItem.EndDate != '0000-00-00'";
            $query = $query . "  and tblPCCostItem.EndDate  >= ?   and tblPCCostItem.EndDate  <= ? and tblPCCostItem.EndDate != '0000-00-00' ";
          }
        }

        // Vendor Name **
        if ($vendor_code == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
//          $query = $query . "  and tblPCCostItem.VendorCode = '" . $vendor_code . "'";
          $query = $query . "  and tblPCCostItem.VendorCode = ? ";
          // $query = $query." and tblPCCostItem.VendorCode = 'VN0003'";
        }

        // cost item id **
        if ($cost_item_id == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
/*
          if (substr($cost_item_id, 0, 2) == 'CI') {
            $cost_item_id = substr($cost_item_id, 2);
          } else {
            $cost_item_id = $cost_item_id;
          }
*/

//          $query = $query . "  and  tblPCCostItem.ID = '" . $cost_item_id . "'";
          $query = $query . "  and  tblPCCostItem.ID = ? ";
        }

        // project no **
        if ($project_no == '') {
          // $query = $query." and tblPCCostItem.ID is not null";
        } else {
          // $query = $query." and tblPCCostItem.ProjectNum = '".$project_no."'";
//          $query = $query . "  and  tblPCCostItem.ProjectNum LIKE '%" . $project_no . "%'";
          $query = $query . "  and  tblPCCostItem.ProjectNum LIKE ? ";
        }

        // supplier_circuit_id **
        if ($supplier_circuit_id == '') {
          // $query = $query." and tblPCCostItem.ID is not null ";
        } else {
          // $query = $query." and tblPCCostItem.VendorCircuitID = '".$supplier_circuit_id."' ";
//          $query = $query . "  and  (tblPCCostItem.VendorCircuitID LIKE '%" . $supplier_circuit_id . "%' or tblPCCostItem.VendorDocNum  LIKE '%" . $supplier_circuit_id . "%')  ";
          $query = $query . "  and  (tblPCCostItem.VendorCircuitID LIKE ? or tblPCCostItem.VendorDocNum  LIKE ?)  ";
        }

        // item_status
        if ($item_status == '') {
          // $query = $query." and tblPCCostItem.ItemStatus is not null";
        } else {
//          $query = $query . "  and  tblPCCostItem.ItemStatus = '" . $item_status . "' ";
          $query = $query . "  and  tblPCCostItem.ItemStatus = ? ";
        }

        // PR Requester
        if ($pr_requester_form == '') {
        } else {
//          $query = $query . "  and  tblPCReqDetail.ReqID in (select ReferenceID from tblPCActFlow where Sequence = 1 and ActionUser = '$pr_requester_form')";
          $query = $query . "  and  tblPCReqDetail.ReqID in (select ReferenceID from tblPCActFlow where Sequence = 1 and ActionUser = ?) ";
        }

        // PR creator **
        if ($prc == '') {
          //$query = $query . " and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER";
        } else {
//          $query = $query . " and tblPCReqHeader.CreateUser = '$prc'";
          $query = $query . " and tblPCReqHeader.CreateUser = ? ";
        }
        
        // PR Requester department
        if ($pr_requester_department == '') {
        } else {
             $query = $query. " and tblStaffInfo.Department = ? ";
             //$jtest=$query;
        }

        //MRC Unit Cost **
        //echo "MRC =".$MRC_unit_cost."<br/>";
        if ($MRC_unit_cost == '') {
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and tblPCCostItem.ItemCode = 'MRC' and tblPCCostItem.UnitCost ='$MRC_unit_cost' ";
          $query = $query . " and tblPCCostItem.ItemCode = 'MRC' and tblPCCostItem.UnitCost =? ";
        }
        //echo "final query - ".$query;


        // NRC Unit Cost
        //echo "NRC =".$NRC_unit_cost."<br/>";
        if ($NRC_unit_cost == '') {
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
//          $query = $query . " and tblPCCostItem.ItemCode = 'NRC' and tblPCCostItem.UnitCost = '$NRC_unit_cost' ";
          $query = $query . " and tblPCCostItem.ItemCode = 'NRC' and tblPCCostItem.UnitCost = ? ";
        }


        // Prov center
        if ($prov_ctr_form == '') {
        } else {
          // $query = $query." and tblPCCostItem.SRNum in (select tblPCCostItem.SRNum from tblSale,tblPCCostItem where tblSale.ID = tblPCCostItem.SRNum and tblSale.ImplAt = (
          // select ID from tblProvisioningCtr where Prov_Region = '$prov_ctr_form'))";
//          $sql_cc = " select tblPCCostItem.SRNum from tblSale,tblPCCostItem  where tblSale.ID = tblPCCostItem.SRNum and tblSale.ImplAt IN (select ID from tblProvisioningCtr where Prov_Region = '$prov_ctr_form')";
          $sql_cc = " select tblPCCostItem.SRNum from tblSale,tblPCCostItem  where tblSale.ID = tblPCCostItem.SRNum and tblSale.ImplAt IN (select ID from tblProvisioningCtr where Prov_Region = ?)";

          // echo $sql;
//          $result_cc = mysqli_query($insightDBConn, $sql_cc);
			$stmt_cc = mysqli_prepare($insightDBConn, $sql_cc);
			mysqli_stmt_bind_param ($stmt_cc, "s", $prov_ctr_form);
			mysqli_stmt_execute($stmt_cc);
			$result_cc = mysqli_stmt_get_result($stmt_cc);

          $id_sequence_cc = "(''";

          for ($cc = 1; $cc <= mysqli_num_rows($result_cc); $cc++) {
            $DBTrow_cc = mysqli_fetch_row($result_cc);
            $srnum = $DBTrow_cc[0] ?? '';

            $id_sequence_cc = $id_sequence_cc . " ,'" . $srnum . "'";
          }

          $statement_cc = $id_sequence_cc . " )";

          // echo $statement."<br/>";

          $query = $query . "   and tblPCCostItem.SRNum in $statement_cc ";
        }

        // sales_region 2014.08.15
        if ($sales_region == '') {
        } else {
//          $query = $query . " and tblReportingLevel.StaffRegionID = '$sales_region'";
          $query = $query . " and tblReportingLevel.StaffRegionID = ? ";
        }

        // vendor gps
        if ($vendor_gps == '') {
        } else {
//          $sql = "select tblPCCostItem.ID  from tblVendor, tblPCCostItem, tblVendorGps where tblVendor.EpicorCode = tblPCCostItem.VendorCode and tblVendor.GroupID = tblVendorGps.ID and tblVendorGps.ID  = '$vendor_gps'";
          $sql = "select tblPCCostItem.ID  from tblVendor, tblPCCostItem, tblVendorGps where tblVendor.EpicorCode = tblPCCostItem.VendorCode and tblVendor.GroupID = tblVendorGps.ID and tblVendorGps.ID  = ?";

          // echo $sql;

//          $result_1 = mysqli_query($insightDBConn, $sql);
			$stmt_1 = mysqli_prepare($insightDBConn, $sql);
			mysqli_stmt_bind_param ($stmt_1, "s", $vendor_gps);
			mysqli_stmt_execute($stmt_1);
			$result_1 = mysqli_stmt_get_result($stmt_1);

          $id_sequence = "(''";

          for ($t = 1; $t <= mysqli_num_rows($result_1); $t++) {
            $DBTrow_1 = mysqli_fetch_row($result_1);
            $CI_ID = $DBTrow_1[0] ?? '';

            $id_sequence = $id_sequence . " ,'" . $CI_ID . "'";
          }

          $statement = $id_sequence . " )";

          // echo $statement."<br/>";

          $query = $query . "   and tblPCCostItem.ID in $statement ";
        }

        // next BR/PR/CT ID
        //echo $next_br_ct_pr_id."<br/>";
        //echo "moving into next level";
        if ($next_br_ct_pr_id == '') {
          //echo "moving into if level";

        } else {
          if (substr($next_br_ct_pr_id, 0, 2) == 'PR') {
            //echo "PR";
            $next_br_ct_pr_id = substr($next_br_ct_pr_id, 2);
            //echo "Next".$next_br_ct_pr_id."<br/>";
//            $sql_pr = "select pd.ReqID as 'Next PR', prevC.*  from tblPCCostItem c
// 	        inner join tblPCReqDetail pd on pd.id=c.ReqDetailID and pd.ReqID='$next_br_ct_pr_id'
//  	      inner join tblPCCostItem prevC on prevC.id=c.PrevID and pd.ReqID > 0";
            $sql_pr = "select pd.ReqID as 'Next PR', prevC.*  from tblPCCostItem c
 	        inner join tblPCReqDetail pd on pd.id=c.ReqDetailID and pd.ReqID=?
  	      inner join tblPCCostItem prevC on prevC.id=c.PrevID and pd.ReqID > 0";
            //echo "Next".$sql_pr;

//            $result_pr = mysqli_query($insightDBConn, $sql_pr);
			$stmt_pr = mysqli_prepare($insightDBConn, $sql_pr);
			mysqli_stmt_bind_param ($stmt_pr, "s", $next_br_ct_pr_id);
			mysqli_stmt_execute($stmt_pr);
			$result_pr = mysqli_stmt_get_result($stmt_pr);
            //echo "Result".$result_pr."<br/>";
            $id_sequence_pr = "(''";

            for ($t = 0; $t <= mysqli_num_rows($result_pr); $t++) {
              $DBTrow_1_pr = mysqli_fetch_row($result_pr);
              $PR_ID = $DBTrow_1_pr[1] ?? '';
              //echo "PRID".$PR_ID."<br/>";
              $id_sequence_pr = $id_sequence_pr . " ,'" . $PR_ID . "'";
              //echo "seqid_pr".$id_sequence_pr."<br/>";
            }

            $statement_pr = $id_sequence_pr . " )";

            //echo "The statement =".$statement_pr."<br/>";

            $query = $query . "   and tblPCCostItem.ID in $statement_pr ";
            //echo "query".$query."<br/>";
          } {
            if (substr($next_br_ct_pr_id, 0, 2) == 'BR') {
              //echo "BR";
              $next_br_ct_pr_id = substr($next_br_ct_pr_id, 2);
              //echo "Next".$next_br_ct_pr_id."<br/>";
//              $sql_br = "select ph.BudgetID as 'Next BR', c2.*  from tblPCCostItem c
//            inner join tblPCReqHeader ph on ph.BudgetID='$next_br_ct_pr_id'
//            inner join tblPCReqDetail pd on pd.ReqID=ph.ID and c.ReqDetailID=pd.id
//            inner join tblPCCostItem c2 on c2.id=c.PrevID and ph.BudgetID > 0";
              $sql_br = "select ph.BudgetID as 'Next BR', c2.*  from tblPCCostItem c
            inner join tblPCReqHeader ph on ph.BudgetID=?
            inner join tblPCReqDetail pd on pd.ReqID=ph.ID and c.ReqDetailID=pd.id
            inner join tblPCCostItem c2 on c2.id=c.PrevID and ph.BudgetID > 0";
              //echo "Next_br".$sql_br;

//              $result_br = mysqli_query($insightDBConn, $sql_br);
			$stmt_br = mysqli_prepare($insightDBConn, $sql_br);
			mysqli_stmt_bind_param ($stmt_br, "s", $next_br_ct_pr_id);
			mysqli_stmt_execute($stmt_br);
			$result_br = mysqli_stmt_get_result($stmt_br);
              //echo "Result_br".$result_br."<br/>";
              $id_sequence_br = "(''";

              for ($t = 0; $t <= mysqli_num_rows($result_br); $t++) {
                $DBTrow_1_br = mysqli_fetch_row($result_br);
                $BR_ID = $DBTrow_1_br[1] ?? '';
                //echo "BRID".$BR_ID."<br/>";
                $id_sequence_br = $id_sequence_br . " ,'" . $BR_ID . "'";
                //echo "seqid_br".$id_sequence_pr."<br/>";
              }

              $statement_br = $id_sequence_br . " )";

              //echo "The Statement_br= ".$statement_br."<br/>";

              $query = $query . "   and tblPCCostItem.ID in $statement_br ";
              //echo "query".$query."<br/>";
            } {
              if (substr($next_br_ct_pr_id, 0, 2) == 'CT') {
                //echo "CT"."<br/>";
                $next_br_ct_pr_id = substr($next_br_ct_pr_id, 2);
                //echo "Next".$next_br_ct_pr_id."<br/>";
                //echo "next_ct =".$next_br_ct_pr_id."<br/>";
//                $sql_ct = "select ct.id as 'Next CT', c.*  from tblPCCostItem c
//  	        inner join tblPCTermReq ct on ct.PrevCostItemID=c.id and ct.id='$next_br_ct_pr_id' and ct.id > 0	";
                $sql_ct = "select ct.id as 'Next CT', c.*  from tblPCCostItem c
  	        inner join tblPCTermReq ct on ct.PrevCostItemID=c.id and ct.id=? and ct.id > 0	";
                //echo "Next_ct".$sql_ct;

//                $result_ct = mysqli_query($insightDBConn, $sql_ct);
			$stmt_ct = mysqli_prepare($insightDBConn, $sql_ct);
			mysqli_stmt_bind_param ($stmt_ct, "s", $next_br_ct_pr_id);
			mysqli_stmt_execute($stmt_ct);
			$result_ct = mysqli_stmt_get_result($stmt_ct);
                //echo "result_ct".$result_ct."<br/>";


                $id_sequence_ct = "(''";


                for ($t = 0; $t <= mysqli_num_rows($result_ct); $t++) {
                  $DBTrow_1_ct = mysqli_fetch_row($result_ct);
                  $CT_ID = $DBTrow_1_ct[1] ?? '';
                  //echo "CT_ID".$CT_ID."<br/>";

                  $id_sequence_ct = $id_sequence_ct . " ,'" . $CT_ID . "'";
                  //echo "id_sequence_ct".$id_sequence_ct."<br/>";
                }

                $statement_ct = $id_sequence_ct . " )";


                //echo "Statement_ct =".$statement_ct."<br/>";

                $query = $query . "   and tblPCCostItem.ID in $statement_ct ";
                //echo "query".$query."<br/>";
              }
            }
          }
        }
        
        $billing_start_date_from = $_POST["billing_start_date_from_year"] . "-" . $_POST["billing_start_date_from_month"] . "-" . $_POST["billing_start_date_from_day"];
        $logger->debug("billing_start_date_from = $billing_start_date_from");
        //echo "billing_start_date_from: ". $billing_start_date_from;
        // Start Date **
        //echo "The billing_start_date_to =".$billing_start_date_from."<br/>";
        if ($billing_start_date_from == '') {
          //echo "Inside if";
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
          if ($billing_start_date_from == '--') {
            $billing_start_date_from = '';
          }

          if ($billing_start_date_from != '') {
            //echo "Inside if"."<br/>";
            $billing_start_date_from = date('Y-m-d', strtotime($billing_start_date_from));
            //echo "Next Billing start date". $bill_start_date ."<br/>";
//            $query = $query . "   and tblPCCostItem.startdate  >= '$billing_start_date_from' ";
            $query = $query . "   and tblPCCostItem.startdate  >= ? ";
            //echo "The final query".$query;
          }
        }
        //Initialize value year, month, day
        $billing_start_date_to_year = "";
        $billing_start_date_to_month = "";
        $billing_start_date_to_day = "";
        if (!array_key_exists("billing_start_date_to_year", $_POST)){ 
          $_POST["billing_start_date_to_year"] = "";
        }else{
          $billing_start_date_to_year = $_POST["billing_start_date_to_year"];
        }
        
        if (!array_key_exists("billing_start_date_to_month", $_POST)){ 
          $_POST["billing_start_date_to_month"] = "";
        }else{
          $billing_start_date_to_month = $_POST["billing_start_date_to_month"];
        }

        if (!array_key_exists("billing_start_date_to_day", $_POST)){ 
          $_POST["billing_start_date_to_day"] = "";
        }else{
          $billing_start_date_to_day = $_POST["billing_start_date_to_day"];
        }

        $billing_start_date_to = $_POST["billing_start_date_to_year"] . "-" . $_POST["billing_start_date_to_month"] . "-" . $_POST["billing_start_date_to_day"];
        $logger->debug("billing_start_date_to = $billing_start_date_to");
        //echo "billing_start_date: ". $billing_start_date;
        // Start Date **
        //echo "The billing_start_date_to =".$billing_start_date_to."<br/>";
        if ($billing_start_date_to == '') {
          //echo "Inside if";
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
          if ($billing_start_date_to == '--') {
            $billing_start_date_to = '';
          }

          if ($billing_start_date_to != '') {
            //echo "Inside if"."<br/>";
            $billing_start_date_to = date('Y-m-d', strtotime($billing_start_date_to));
            //echo "Next Billing start date". $bill_start_date ."<br/>";
//            $query = $query . "   and tblPCCostItem.startdate  <= '$billing_start_date_to' ";
            $query = $query . "   and tblPCCostItem.startdate  <= ? ";
            //echo "The final query".$query;
          }
        }
        //Initialize value year, month, day
        $billing_end_date_from_year = "";
        $billing_end_date_from_month = "";
        $billing_end_date_from_day = "";
        if (!array_key_exists("billing_end_date_from_year", $_POST)) {
          $_POST["billing_end_date_from_year"] = "";
        }else{
          $billing_end_date_from_year = $_POST["billing_end_date_from_year"];
        }
        if (!array_key_exists("billing_end_date_from_month", $_POST)) {
          $_POST["billing_end_date_from_month"] = "";
        }else{
          $billing_end_date_from_month = $_POST["billing_end_date_from_month"];
        }

        if (!array_key_exists("billing_end_date_from_day", $_POST)) {
          $_POST["billing_end_date_from_day"] = "";
        }else{
          $billing_end_date_from_day = $_POST["billing_end_date_from_day"];
        }

        //$bill_end_date_from = $_POST["billing_end_date_from_year"] . "-" . $_POST["billing_end_date_from_month"] . "-" . $_POST["billing_end_date_from_day"];
        //$bill_end_date_from = $_POST["billing_end_date_from_year"]."-".$_POST["billing_"]."-".$_POST["billing_start_date_from_day"];
        $bill_end_date_from = $billing_end_date_from_year . "-" . $billing_end_date_from_month . "-" . $billing_end_date_from_day;

        //echo "bill_end_date: ".$bill_end_date;
        // End Date **
        //echo "bill_end_date_from=".$bill_end_date_from."<br/>";
        //$bill_end_date_from = isset($_POST["bill_end_date_from"]) ? $_POST["bill_end_date_from"] : "";
        if ($bill_end_date_from == '') {
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
          if ($bill_end_date_from == '--') {
            $bill_end_date_from = '';
          }

          if ($bill_end_date_from != '') {
            //echo "Inside if"."<br/>";
            $bill_end_date_from = date('Y-m-d', strtotime($bill_end_date_from));
            //echo $billing_end_date;
//            $query = $query . "   and tblPCCostItem.enddate  >= '$bill_end_date_from' ";
            $query = $query . "   and tblPCCostItem.enddate  >= ? ";
          }
        }

        //Initialize value year, month, day
        $billing_end_date_to_year = "";
        $billing_end_date_to_month = "";
        $billing_end_date_to_day = "";
        if (!array_key_exists("billing_end_date_to_year", $_POST)) $_POST["billing_end_date_to_year"] = "";
        if (!array_key_exists("billing_end_date_to_month", $_POST)) $_POST["billing_end_date_to_month"] = "";
        if (!array_key_exists("billing_end_date_to_day", $_POST)) $_POST["billing_end_date_to_day"] = "";

        if (!array_key_exists("billing_end_date_to_year", $_POST)) {
          $_POST["billing_end_date_to_year"] = "";
        }else{
          $billing_end_date_to_year = $_POST["billing_end_date_to_year"];
        }
        if (!array_key_exists("billing_end_date_to_month", $_POST)) {
          $_POST["billing_end_date_to_month"] = "";
        }else{
          $billing_end_date_to_month = $_POST["billing_end_date_to_month"];
        }

        if (!array_key_exists("billing_end_date_to_day", $_POST)) {
          $_POST["billing_end_date_to_day"] = "";
        }else{
          $billing_end_date_to_day = $_POST["billing_end_date_to_day"];
        }

        $bill_end_date_to = $billing_end_date_to_year . "-" . $billing_end_date_to_month . "-" . $billing_end_date_to_day;

        //echo "bill_end_date: ".$bill_end_date;
        // End Date **
        //echo "bill_end_date_to=".$bill_end_date_to."<br/>";
        //$bill_end_date_to = isset($_POST["bill_end_date_to"]) ? $_POST["bill_end_date_to"] : "";
        if ($bill_end_date_to == '') {
          //$query = $query . " and  tblPCCostItem.ID is not null";
        } else {
          if ($bill_end_date_to == '--') {
            $bill_end_date_to = '';
          }

          if ($bill_end_date_to != '') {
            //echo "Inside if"."<br/>";
            $bill_end_date_to = date('Y-m-d', strtotime($bill_end_date_to));
            //echo $billing_end_date;
//            $query = $query . "   and tblPCCostItem.enddate  <= '$bill_end_date_to' ";
            $query = $query . "   and tblPCCostItem.enddate  <= ? ";
          }
        }

        //echo "final query - ".$query;


        // WO Num **
        if ($wo_num == '') {
          $query = $query . " and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER";
        } else {
//          $query = $query . "  and  tblPCCostItem.WONum like '%" . $wo_num . "%' ORDER BY $ORDERField $ORDER";
          $query = $query . "  and  tblPCCostItem.WONum like ? ORDER BY $ORDERField $ORDER";
        }

        #echo "<textarea>".$query."</textarea>";

//        $query_special = $query;


        //
        /*
      $qproc="SELECT CONNECTION_ID()";
      $qproc = mysqli_query($qproc);
      $row1 = mysqli_fetch_row($qproc);
      print_r($row1);
      echo "<hr>";
      
      $qproc="SHOW FULL PROCESSLIST";
      $qproc = mysqli_query($qproc);
      $row2 = mysqli_fetch_row($qproc);
      print_r($row2);
      echo "<hr>";
      */

        #mysqli_close($cn_local);
        #jm===================================================
        //$query = isset($_POST["query"])?$_POST["query"]:"";

        if (isset($_POST["query"])) {
          $query = stripslashes($_POST['query']);
        }
        
        if (($_POST['pagefrom'] ?? "")) {
          $n_pageFrom = addslashes($_POST['pagefrom']);
        } else {
          $n_pageFrom = 0;
        }
		$max_rows = $_POST['maxrows'] ?? 0;
        $n_rowsPerPage = is_numeric($max_rows ?? 0) ? $max_rows : 0;
        $n_totalPages = 0;
        $n_numRows = 0;

//        $numResult = mysqli_query($insightDBConn, $query);

		$paramTypes = "";
		$params = array();
		if ($cost_type == '' || $cost_type == 'All') {
		}
		else if ($cost_type == 'COS%') {
		}
		else if ($cost_type == 'NET%') {
		}
		else if ($cost_type == 'HR') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $cost_type;
		}
		if ($CostCat == '') {
		}
		else {
			if ($str_cost_type == "'HR'" && $CostCat == 'CONSULT') {
			} 
			else {
				$paramTypes .= "s";
				$params[] = $CostCat;
			}
		}
		if ($CostSubcat == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $CostSubcat;
		}
		if ($UOM == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $UOM;
		}
		if ($signed_co == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $signed_co;
		}
		if ($PRID == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$PRID."%";
		}
		if ($br_num == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $br_num;
		}
		if ($vendor_type == '' || $vendor_type == 'All') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $vendor_type;
		}
		if ($budget_type == '' || $budget_type == 'All') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $budget_type;
		}
		if ($pop_id == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $pop_id;
			$paramTypes .= "s";
			$params[] = $pop_id;
		}
		if ($sr_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $sr_no;
		}
        if ($usn == '') {
        }
        else {
            $paramTypes .= "s";
            $params[] = $usn;
        }
		if ($po_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$po_no."%";
		}
		if ($cost_item_expire_date == '') {
		}
		else {
			if ($cost_item_expire_date != '') {
				$time_slot = mktime(0, 0, 0, date("m"), date("d") + $cost_item_expire_date, date("Y"));
				$time_slot = date("Y-m-d", $time_slot);
				$time_slot_now = mktime(0, 0, 0, date("m"), date("d"), date("Y"));
				$time_slot_now = date("Y-m-d", $time_slot_now);
			}
			if ($cost_item_expire_date == '0') {
				$paramTypes .= "s";
				$params[] = $time_slot_now;
			}
			else {
				$paramTypes .= "s";
				$params[] = $time_slot_now;
				$paramTypes .= "s";
				$params[] = $time_slot;
			}
		}
		if ($vendor_code == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $vendor_code;
		}

		// cost item id **
		if ($cost_item_id == '') {
		}
		else {
			if (substr($cost_item_id, 0, 2) == 'CI') {
				$cost_item_id = substr($cost_item_id, 2);
			}
			else {
				$cost_item_id = $cost_item_id;
			}
			$paramTypes .= "s";
			$params[] = $cost_item_id;
		}
		if ($project_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$project_no."%";
		}
		if ($supplier_circuit_id == '') {
		}
		else {
			$paramTypes .= "ss";
			$params[] = "%".$supplier_circuit_id."%";
			$params[] = "%".$supplier_circuit_id."%";
		}
		if ($item_status == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $item_status;
		}
		if ($pr_requester_form == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $pr_requester_form;
		}
		if ($prc == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $prc;
		}
		if ($pr_requester_department == '') {
		}
		else {
		    $paramTypes .= "s";
		    $params[] = $pr_requester_department;
		}
		if ($MRC_unit_cost == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $MRC_unit_cost;
		}
		if ($NRC_unit_cost == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $NRC_unit_cost;
		}
		if ($sales_region == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $sales_region;
		}
		$billing_start_date_from = $_POST["billing_start_date_from_year"] . "-" . $_POST["billing_start_date_from_month"] . "-" . $_POST["billing_start_date_from_day"];
		if ($billing_start_date_from == '') {
		}
		else {
			if ($billing_start_date_from == '--') {
				$billing_start_date_from = '';
			}
			if ($billing_start_date_from != '') {
				$billing_start_date_from = date('Y-m-d', strtotime($billing_start_date_from));
				$paramTypes .= "s";
				$params[] = $billing_start_date_from;
			}
		}
		$billing_start_date_to = $_POST["billing_start_date_to_year"] . "-" . $_POST["billing_start_date_to_month"] . "-" . $_POST["billing_start_date_to_day"];
		if ($billing_start_date_to == '') {
		}
		else {
			if ($billing_start_date_to == '--') {
				$billing_start_date_to = '';
			}
			if ($billing_start_date_to != '') {
				$billing_start_date_to = date('Y-m-d', strtotime($billing_start_date_to));
				$paramTypes .= "s";
				$params[] = $billing_start_date_to;
			}
		}
		$bill_end_date_from = $billing_end_date_from_year . "-" . $billing_end_date_from_month . "-" . $billing_end_date_from_day;
		if ($bill_end_date_from == '') {
		}
		else {
			if ($bill_end_date_from == '--') {
				$bill_end_date_from = '';
			}
			if ($bill_end_date_from != '') {
				$bill_end_date_from = date('Y-m-d', strtotime($bill_end_date_from));
				$paramTypes .= "s";
				$params[] = $bill_end_date_from;
			}
		}
		$bill_end_date_to = $billing_end_date_to_year . "-" . $billing_end_date_to_month . "-" . $billing_end_date_to_day;
		if ($bill_end_date_to == '') {
		}
		else {
			if ($bill_end_date_to == '--') {
				$bill_end_date_to = '';
			}
			if ($bill_end_date_to != '') {
				$bill_end_date_to = date('Y-m-d', strtotime($bill_end_date_to));
				$paramTypes .= "s";
				$params[] = $bill_end_date_to;
			}
		}
		if ($wo_num == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $wo_num;
        }
        $selectQuery = $selectQueryPrefix.$query;
        $countQuery = $countQueryPrefix.$query;
//        $logger->debug("cnt sql = ".str_replace("\n", "", $countQuery));
        $stmt = mysqli_prepare($insightDBConn, $countQuery);
        if (sizeof($params)) {
            mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
        }
		mysqli_stmt_execute($stmt);
		$numResult = mysqli_stmt_get_result($stmt) ?? false;

        if ($numResult) {
          $n_numRows = mysqli_fetch_array($numResult)[0] ?? 0;
          # $getConfigSql="SELECT * FROM `tblGenericCode` WHERE CodeType='SysDefault' and CodeCat='CIR' and FilterCode = 'Paging' and ActiveFlag = 1";
          # $getConfigSql=mysqli_query($getConfigSql);
          # $n_confRow=mysqli_fetch_array($getConfigSql);
          # $n_rowsPerPage=$n_confRow['CodeValue'];

            if ($n_rowsPerPage > 0) {
                $n_totalPages = ceil($n_numRows / $n_rowsPerPage);
            }
          $selectQuery = $selectQuery . " limit {$n_pageFrom},{$n_rowsPerPage}";
        }
        #====================================================

        #echo '    <textarea  >'.$query.'</textarea>';

        ?>

        <script>
          //jm javascript
          function eShow(eid) {
            document.getElementById(eid).style.display = "inline";
          }

          function eHide(eid) {
            document.getElementById(eid).style.display = 'none'
          }

          function prevPage() {
            parent.topFrame.document.getElementById('pagefrom').value = document.getElementById(
              'pageNo').value - <?php echo $n_rowsPerPage; ?>;
            parent.topFrame.save();
          }

          function changePage() {
            parent.topFrame.document.getElementById('pagefrom').value = document.getElementById(
              'pageNo').value;
            parent.topFrame.save();
          }

          function nextPage() {
            parent.topFrame.document.getElementById('pagefrom').value = parseInt(
              document.getElementById('pageNo').value) + <?php echo $n_rowsPerPage; ?>;
            parent.topFrame.save();
          }

          function changeResults() {
            parent.topFrame.document.getElementById('maxrows').value = document.getElementById(
              'maxRecords').value;
            parent.topFrame.save();
          }
        </script>
        <div id="jm" class="container">
          <div id="topLeft">
            <div style="float:right">
              <?php
              if (($_POST['pagefrom'] ?? "") != 0) { ?>
                <input type="button" value="Prev" onClick="prevPage()">
              <?php } ?>

              <select name="pagefrom" id="pageNo" onChange="changePage()">
                <?php
                $n_pages = 0;
                for ($p = 0; $p < $n_totalPages; $p++) {
                ?>
                  <option value="<?php echo $n_pages; ?>" <?php if ($_POST['pagefrom'] == $n_pages) {
                                                            echo "selected";
                                                          } ?>><?php echo $p + 1; ?></option>
                <?php
                  $n_pages = $n_pages + $n_rowsPerPage;
                }
                ?>
              </select>

              <?php
              echo "/" . $n_totalPages;
              $nextButton = ($_POST['pagefrom'] ?? 0) + $n_rowsPerPage ;
              if ($nextButton != $n_pages) {
              ?>
                <input type="button" value="Next" onClick="nextPage()">
                <?php } ?>&nbsp;

                Display
                <select name="maxRecords" id="maxRecords" onChange="changeResults()">
                  <option value="10" <?php if ($n_rowsPerPage == 10) {
                                        echo "selected";
                                      } ?>>10
                  </option>
                  <option value="20" <?php if ($n_rowsPerPage == 20) {
                                        echo "selected";
                                      } ?>>20
                  </option>
                  <option value="50" <?php if ($n_rowsPerPage == 50) {
                                        echo "selected";
                                      } ?>>50
                  </option>
                  <option value="100" <?php if ($n_rowsPerPage == 100) {
                                        echo "selected";
                                      } ?>>100
                  </option>
                </select>
                records per page. (About <?php echo $n_numRows; ?> results)
            </div>
            <div style="float:left">Enable freeze columns <input type="checkbox" id="freeze" name="tablesorter-demo" alt="5" />
              <div id="selall" style="display:none">
                Select All <input type="checkbox" name="checkall" onClick="checkUncheckAll(this);" />
              </div>
            </div>
          </div>
        </div>

        <?php
        $counter_vvv = 0;
//        $result = mysqli_query($insightDBConn, $query);
        $logger->debug("select query = ".str_replace("\n", "", $selectQuery));
		$stmt = mysqli_prepare($insightDBConn, $selectQuery);

		$paramTypes = "";
		$params = array();
		if ($cost_type == '' || $cost_type == 'All') {
		}
		else if ($cost_type == 'COS%') {
		}
		else if ($cost_type == 'NET%') {
		}
		else if ($cost_type == 'HR') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $cost_type;
		}
		if ($CostCat == '') {
		}
		else {
			if ($str_cost_type == "'HR'" && $CostCat == 'CONSULT') {
			} 
			else {
				$paramTypes .= "s";
				$params[] = $CostCat;
			}
		}
		if ($CostSubcat == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $CostSubcat;
		}
		if ($UOM == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $UOM;
		}
		if ($signed_co == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $signed_co;
		}
		if ($PRID == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$PRID."%";
		}
		if ($br_num == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $br_num;
		}
		if ($vendor_type == '' || $vendor_type == 'All') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $vendor_type;
		}
		if ($budget_type == '' || $budget_type == 'All') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $budget_type;
		}
		if ($pop_id == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $pop_id;
			$paramTypes .= "s";
			$params[] = $pop_id;
		}
		if ($sr_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $sr_no;
		}
        if ($usn == '') {
        }
        else {
            $paramTypes .= "s";
            $params[] = $usn;
        }
		if ($po_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$po_no."%";
		}
		if ($cost_item_expire_date == '') {
		}
		else {
			if ($cost_item_expire_date != '') {
				$time_slot = mktime(0, 0, 0, date("m"), date("d") + $cost_item_expire_date, date("Y"));
				$time_slot = date("Y-m-d", $time_slot);
				$time_slot_now = mktime(0, 0, 0, date("m"), date("d"), date("Y"));
				$time_slot_now = date("Y-m-d", $time_slot_now);
			}
			if ($cost_item_expire_date == '0') {
				$paramTypes .= "s";
				$params[] = $time_slot_now;
			}
			else {
				$paramTypes .= "s";
				$params[] = $time_slot_now;
				$paramTypes .= "s";
				$params[] = $time_slot;
			}
		}
		if ($vendor_code == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $vendor_code;
		}

		// cost item id **
		if ($cost_item_id == '') {
		}
		else {
			if (substr($cost_item_id, 0, 2) == 'CI') {
				$cost_item_id = substr($cost_item_id, 2);
			}
			else {
				$cost_item_id = $cost_item_id;
			}
			$paramTypes .= "s";
			$params[] = $cost_item_id;
		}
		if ($project_no == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = "%".$project_no."%";
		}
		if ($supplier_circuit_id == '') {
		}
		else {
			$paramTypes .= "ss";
			$params[] = "%".$supplier_circuit_id."%";
			$params[] = "%".$supplier_circuit_id."%";
		}
		if ($item_status == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $item_status;
		}
		if ($pr_requester_form == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $pr_requester_form;
		}
		if ($prc == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $prc;
		}
		if ($pr_requester_department == '') {
		}
		else {
		    $paramTypes .= "s";
		    $params[] = $pr_requester_department;
		}
		if ($MRC_unit_cost == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $MRC_unit_cost;
		}
		if ($NRC_unit_cost == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $NRC_unit_cost;
		}
		if ($sales_region == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $sales_region;
		}
		$billing_start_date_from = $_POST["billing_start_date_from_year"] . "-" . $_POST["billing_start_date_from_month"] . "-" . $_POST["billing_start_date_from_day"];
		if ($billing_start_date_from == '') {
		}
		else {
			if ($billing_start_date_from == '--') {
				$billing_start_date_from = '';
			}
			if ($billing_start_date_from != '') {
				$billing_start_date_from = date('Y-m-d', strtotime($billing_start_date_from));
				$paramTypes .= "s";
				$params[] = $billing_start_date_from;
			}
		}
		$billing_start_date_to = $_POST["billing_start_date_to_year"] . "-" . $_POST["billing_start_date_to_month"] . "-" . $_POST["billing_start_date_to_day"];
		if ($billing_start_date_to == '') {
		}
		else {
			if ($billing_start_date_to == '--') {
				$billing_start_date_to = '';
			}
			if ($billing_start_date_to != '') {
				$billing_start_date_to = date('Y-m-d', strtotime($billing_start_date_to));
				$paramTypes .= "s";
				$params[] = $billing_start_date_to;
			}
		}
		$bill_end_date_from = $billing_end_date_from_year . "-" . $billing_end_date_from_month . "-" . $billing_end_date_from_day;
		if ($bill_end_date_from == '') {
		}
		else {
			if ($bill_end_date_from == '--') {
				$bill_end_date_from = '';
			}
			if ($bill_end_date_from != '') {
				$bill_end_date_from = date('Y-m-d', strtotime($bill_end_date_from));
				$paramTypes .= "s";
				$params[] = $bill_end_date_from;
			}
		}
		$bill_end_date_to = $billing_end_date_to_year . "-" . $billing_end_date_to_month . "-" . $billing_end_date_to_day;
		if ($bill_end_date_to == '') {
		}
		else {
			if ($bill_end_date_to == '--') {
				$bill_end_date_to = '';
			}
			if ($bill_end_date_to != '') {
				$bill_end_date_to = date('Y-m-d', strtotime($bill_end_date_to));
				$paramTypes .= "s";
				$params[] = $bill_end_date_to;
			}
		}
		if ($wo_num == '') {
		}
		else {
			$paramTypes .= "s";
			$params[] = $wo_num;
        }
        if (sizeof($params)) {
            mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
            $logger->debug("Param ". json_encode($params));
        }
		mysqli_stmt_execute($stmt);
		$result = mysqli_stmt_get_result($stmt);

        $genBRMap = getGenBRMap();
        $dayAdvMap = getDayAdvMap();
        $saleStatusMap = getSaleStatusMap();
        if ($result) {
          #for($t = 1; $t <= mysqli_num_rows($result); $t++){
          $total = mysqli_num_rows($result);
          $sql_des = '';
          while ($DBTrow = mysqli_fetch_row($result)) {
              $logger->debug("preparing cost item ".$DBTrow[0]);
            #$DBTrow = mysqli_fetch_row($result);

            $ID = $DBTrow[0] ?? '';
            $SignedCo = $DBTrow[1] ?? '';
            $VendorCode = $DBTrow[2] ?? '';
            $ItemStatus = $DBTrow[3] ?? '';
            $Description_CI = $DBTrow[4] ?? '';
            $CostType = $DBTrow[5] ?? '';
            $CostCat = $DBTrow[6] ?? '';
            $StartDate = $DBTrow[7] ?? '';
            $EndDate = $DBTrow[8] ?? '';
            //echo $billing_end_date;
            $BillingPeriod = $DBTrow[9] ?? '';
            $USDAmount = $DBTrow[10];
            $UOM = $DBTrow[11];
            $UOMcode = $DBTrow[11];
            $UnitCost = $DBTrow[12];
            $Currency = $DBTrow[13];
            $PONum = $DBTrow[14];
            $Quantity = $DBTrow[15];
            $VendorCircuitID = $DBTrow[16];
            $GLCode = $DBTrow[17];
            $PrevID = $DBTrow[18];
            $SRNum = $DBTrow[19];
            $ProjectNum = $DBTrow[20];
            $WoNum = $DBTrow[21];
            $VendorDocNum = $DBTrow[22];
            $ItemCode = $DBTrow[23];
            $TermDate = $DBTrow[24];
            $ReqDetailID = $DBTrow[25];
            $RequestUser = $DBTrow[26];
            $OccupyFlag = $DBTrow[27];
            $CreateUser = $DBTrow[28];
            $BRID = $DBTrow[29];
            $SaleStatusID = $DBTrow[30];
            $RFQID = $DBTrow[31];
			$USN = $DBTrow[32];
            // check action type
//            $sql_query_action_type = "SELECT Description  from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'GenBR' and ActiveFlag  = '1' AND CodeValue ='$CostType'";
//            $DBT1_spid_at = mysqli_query($insightDBConn, $sql_query_action_type);
//            $DBTrow_spid_at = mysqli_fetch_row($DBT1_spid_at);
            $Action_Type = $genBRMap[$CostType] ?? '';

            // echo "<br/>".$sql_query_action_type;
            // $timeslot
//            $sql_query = "SELECT Description  from tblGenericCode where CodeType = 'CIRenew' and CodeCat = 'DayAdv' and ActiveFlag  = '1' and CodeValue ='$CostType'";
//            $DBT1_spid = mysqli_query($insightDBConn, $sql_query);
//            $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
            $Description = $dayAdvMap[$CostType] ?? '';

            // Edited by Joseph (JM) Changed the 30 day to selected expiry date.
            $addDay = date("d");
            if (is_numeric($cost_item_expire_date)) {
              $addDay = $addDay + $cost_item_expire_date;
            }
            $time_slot = mktime(0, 0, 0, date("m"), $addDay, date("Y"));
            $time_slot = date("Y-m-d", $time_slot);
            //echo "<hr>";

            $sql_query = "SELECT count(*)  from tblPCCostItem where ID = '$ID' and EndDate <= '$time_slot'";
            $logger->debug("01. check enddate sql: $sql_query");
            // echo "<hr>";
            $DBT1_spid = mysqli_query($insightDBConn, $sql_query);
            $logger->debug("01 executed");
            $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
            $count_enddate = $DBTrow_spid[0] ?? '';

            // $EndDate = date("Y/m/d", $EndDate);
            // echo "<br/>".$sql_query." "." ".$EndDate." ".$time_slot." ".$ID. " ".$count_enddate;

            $enddate_checking = '';
            if ($count_enddate > 0) {
              $enddate_checking = 'y';
              // echo "<br/>".$sql_query." "." ".$EndDate." ".$time_slot." ".$enddate_checking;
            }

            $sql_spid = "Select count(*) from tblBRBudgetLine where PrevCostItemID = '$ID'";
            $logger->debug("02. check sql: $sql_spid");
            $DBT1_spid = mysqli_query($insightDBConn, $sql_spid);
            $logger->debug("02 executed");
            $DBTrow_spid = mysqli_fetch_row($DBT1_spid);
            $count_Budget_CI = $DBTrow_spid[0] ?? '';

            $check_AttributeType = '';
            $sql_vendor = "SELECT AttributeValue from tblVendorAttr where VendorID = (select ID from tblVendor where EpicorCode = '$VendorCode' order by ID desc limit 1) and AttributeType = 'Auto-BR'";
            // echo "<br/>".$sql_vendor."<br/>";
            if ($sql_vendor) {
              $logger->debug("03. check sql: $sql_vendor");
              $DBT1_vendor = mysqli_query($insightDBConn, $sql_vendor);
              $logger->debug("03 executed");
              if ($DBT1_vendor) {
                $DBTrow_vendor = mysqli_fetch_row($DBT1_vendor);
                $AttributeValue = $DBTrow_vendor[0] ?? '';
              }

              if ($AttributeValue == '11' || $AttributeValue == '01' || $AttributeValue == '00' || $AttributeValue == '') {
                // if ($AttributeValue == '00' || $AttributeValue == '01' ) {
                $check_AttributeType = 'yes';
              }
            }

            $check_SR_STATUS = '';
//            $SQL_SR_STATUS = "select StatusName from tblSaleStatus where ID = (select saleStatusID from tblSale where ID = '$SRNum' order by ID desc limit 1) ";
//            $DBT1_status = mysqli_query($insightDBConn, $SQL_SR_STATUS);
//            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $StatusName = $saleStatusMap[$SaleStatusID] ?? '';

            if ($StatusName == 'Operation') {
              $check_SR_STATUS = 'yes';
            }

            // RFQID
            $check_RFQID_STATUS = '';
//            $SQL_RFQ_STATUS = "select RFQID from tblSale where ID = '$SRNum'";
//            $DBT1_RFQ = mysqli_query($insightDBConn, $SQL_RFQ_STATUS);
//            $DBTrow_RFQ = mysqli_fetch_row($DBT1_RFQ);
            $CI_RFQ = $RFQID ?? '';

            if ($CI_RFQ > 0) {
              $check_RFQID_STATUS = 'yes';
            }

            // RFQID
            if ($CostType != 'COSV' && $CostType != 'COSD') {
              $check_SR_STATUS = 'yes';
              $check_RFQID_STATUS = 'yes';
            }

            // echo "<br/>".$SQL_SR_STATUS." ".$StatusName." ".$check_SR_STATUS." ".$CostType."<br/>";

            $check_UOM = '';
            $sql_uom = "SELECT ID FROM tblGenericCode WHERE CodeType = 'MRCUOM' and ActiveFlag = 1 and CodeValue = '$UOM'";
            // echo $sql_vendor."<br/>";

            $logger->debug("04. check sql: $sql_uom");
            $DBT1_uom = mysqli_query($insightDBConn, $sql_uom);
            $logger->debug("04 executed");
            $DBTrow_uom = mysqli_fetch_row($DBT1_uom);
            $UOM_ID = $DBTrow_uom[0] ?? '';

            if ($UOM_ID != '') {
              $check_UOM = 'yes!';
            }

            $logger->debug("05. check sql: SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'UOM'");
            $q_uom = mysqli_query($insightDBConn, "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'UOM'");
            $logger->debug("05 executed");
            $uomMap = array();
            while ($r = mysqli_fetch_assoc($q_uom)) {
              $uomMap[$r["CodeValue"]] = $r["Description"];
            }

            $t = $_POST["t"] ?? "";

            if (is_numeric($t) && (($t % 2) == 0)) {
              $format = 'TEven';
            } else {
              $format = 'TOdd';
            }
            // check whether the voucher has been downloaded

            if (strlen((string) $ID) == 1) {
              $Prev = "CI0000000";
            }
            if (strlen((string) $ID) == 2) {
              $Prev = "CI000000";
            }
            if (strlen((string) $ID) == 3) {
              $Prev = "CI00000";
            }
            if (strlen((string) $ID) == 4) {
              $Prev = "CI0000";
            }
            if (strlen((string) $ID) == 5) {
              $Prev = "CI000";
            }
            if (strlen((string) $ID) == 6) {
              $Prev = "CI00";
            }
            if (strlen((string) $ID) == 7) {
              $Prev = "CI0";
            }
            if (strlen((string) $ID) == 8) {
              $Prev = "CI";
            }

            $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
            $logger->debug("06. check sql: $SQL_co");
            $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
            $logger->debug("06 executed");
            $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
            $co_name = $DBTrow_max_bpmt[0] ?? '';

            $sql_count = "Select count(*) from tblVendorAttr where VendorID = (Select ID from tblVendor where EpicorCode = '$VendorCode' order by ID desc limit 1) and AttributeType = 'VIPVendor' and AttributeValue = 'Y'";
            $logger->debug("07. check sql: $sql_count");
            if ($DBT1_max_id = mysqli_query($insightDBConn, $sql_count)) {
            $logger->debug("07 executed");
              $DBTrow_2 = mysqli_fetch_row($DBT1_max_id);
              $vip_count = $DBTrow_2[0] ?? '';
            }

            // echo substr( $CostType, 0, 3)." ".$UOM."<br/>";

            // rate
            $SQL = "SELECT Rate FROM tblExchange WHERE CurrencyFrom = '$Currency' and CurrencyTo = 'USD'";
            $logger->debug("08. check sql: $SQL");
            $DBT1 = mysqli_query($insightDBConn, $SQL);
            $logger->debug("08 executed");
            $DBTrow_rate = mysqli_fetch_row($DBT1);
            $Rate = $DBTrow_rate[0] ?? '';

            if ($ItemCode == 'MRC') {
              $MRC_amount = number_format($Rate * $UnitCost, 2);
              $MRC_amount_local_curr = number_format($UnitCost, 2);
              $NRC_amount = '';
              $NRC_amount_local_curr = '';
              // echo $MRC_amount;
            } else {
              $MRC_amount = '';
              $MRC_amount_local_curr = '';
              $NRC_amount = number_format($Rate * $UnitCost * $Quantity, 2);
              $NRC_amount_local_curr = number_format($UnitCost * $Quantity, 2);
              // echo $NRC_amount;
            }

            // CostType Description
            $SQL_co = "select description from tblGenericCode where CodeValue = '$CostType' and CodeType = 'CostType'";
            $logger->debug("09. check sql: $SQL_co");
            $DBT1 = mysqli_query($insightDBConn, $SQL_co);
            $logger->debug("09 executed");
            $DBTrow = mysqli_fetch_row($DBT1);
            $description = $DBTrow[0] ?? '';
            $CostType = $description;

            // echo $SQL_co;

            // IF ( $CostType == 'NETIP' ) { $CostType = 'Network (IP)'; }
            // IF ( $CostType == 'COSD' ) { $CostType = 'Direct Cost (Data)'; }
            // IF ( $CostType == 'COSV' ) { $CostType = 'Direct Cost (Voice)'; }
            // IF ( $CostType == 'NETTX' ) { $CostType = 'Network (Transmission)'; }
            // IF ( $CostType == 'NETHPBX' ) { $CostType = 'Network (HPBX)'; }
            // IF ( $CostType == 'NETSAT' ) { $CostType = 'Network (Satellite)'; }
            // IF ( $CostType == 'NETV' ) { $CostType = 'Network (Voice)'; }

            // CostCategory Description
            $SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
            $logger->debug("10. check sql: $SQL_co");
            $DBT1 = mysqli_query($insightDBConn, $SQL_co);
            $logger->debug("10 executed");
            $DBTrow = mysqli_fetch_row($DBT1);
            $description = $DBTrow[0] ?? '';
            $CostCat = $description;

            // UOM
            $SQL = "SELECT Description FROM tblGenericCode WHERE CodeType = 'UOM' and CodeValue = '$UOM'";
            $logger->debug("11. check sql: $SQL");
            $DBT1 = mysqli_query($insightDBConn, $SQL);
            $logger->debug("11 executed");
            $DBTrow = mysqli_fetch_row($DBT1);
            $UOM = $DBTrow[0] ?? '';

            // IF ( $CostCat == 'NETATM' ) { $CostCat = 'ATM/FR'; }
            // IF ( $CostCat == 'NETCBL' ) { $CostCat = 'Cable'; }
            // IF ( $CostCat == 'NETEQP' ) { $CostCat = 'Equipment'; }
            // IF ( $CostCat == 'NETIP' ) { $CostCat = 'IP'; }
            // IF ( $CostCat == 'NETSATC' ) { $CostCat = 'Satellite - C band'; }
            // IF ( $CostCat == 'NETSATKU' ) { $CostCat = 'Satellite - Ku band'; }
            // IF ( $CostCat == 'NETSVC' ) { $CostCat = 'Services'; }
            // IF ( $CostCat == 'NETTER' ) { $CostCat = 'Terrestrial Line'; }
            // IF ( $CostCat == 'NETOTH' ) { $CostCat = 'Others'; }

            // signed co
            $SQL_co = "select CoName, Branch from tblRegisteredCo where Active_Purchase=1 and ID = '$SignedCo' ";
            $logger->debug("12. check sql: $SQL_co");
            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
            $logger->debug("12 executed");
            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
            $CoName = $DBTrow_signedco[0] ?? '';
            $Branch = $DBTrow_signedco[1] ?? '';
            if ($Branch != '') {
              $Branch = " - " . $Branch;
            }
            $SignedCo = $CoName . " " . $Branch;


            // Billing Period
            $SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
            $logger->debug("13. check sql: $SQL_co");
            $DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
            $logger->debug("13 executed");
            $DBTrow_bill = mysqli_fetch_row($DBT1_bill);
            $BillingPeriod = $DBTrow_bill[0] ?? '';

            if ($EndDate == '0000-00-00') {
              $EndDate = '';
            }

            if ($StartDate == '0000-00-00') {
              $StartDate = '';
            }


            if ($StartDate != '') {
              /*
                      $StartDate_day = str_replace('', '', date(strtotime($StartDate)));
                       $StartDate_month = str_replace('', '', date(strtotime($StartDate)));
                       $StartDate_year = str_replace('', '', date(strtotime($StartDate)));
                       $StartDate = $StartDate_day."-".$StartDate_month."-"."20".$StartDate_year;
                     */
              $StartDate = date('d-M-Y', strtotime($StartDate));
            }
            if ($EndDate != '') {
              /*
               * $EndDate_day = str_replace('', '', date(strtotime($EndDate)));
               * $EndDate_month = str_replace('', '', date(strtotime($EndDate)));
               * $EndDate_year = str_replace('', '', date(strtotime($EndDate)));
               * $EndDate = $EndDate_day."-".$EndDate_month."-"."20".$EndDate_year;
               */
              $EndDate = date('d-M-Y', strtotime($EndDate));
            }
            if ($TermDate == '0000-00-00') {
              $TermDate = '';
            }

            if ($TermDate != '') {
              /*
               * $TermDate_day = str_replace('', '', date(strtotime($TermDate)));
               * $TermDate_month = str_replace('', '', date(strtotime($TermDate)));
               * $TermDate_year = str_replace('', '', date(strtotime($TermDate)));
               * $TermDate = $TermDate_day."-".$TermDate_month."-"."20".$TermDate_year;
               */
              $TermDate = date('d-M-Y', strtotime($TermDate));
            }
            if ($sql_des == ''){
              $sql_des = $ID;
            }elseif (!empty($sql_des)) {
              $sql_des = $sql_des . "," . $ID;
            }

            // CT ID
            // task 8327
            $next_vv_ID = $ID;
            $next_sql = '';

            $logger->debug('check next start');
            do {
              $SQL_co = " SELECT ID FROM tblPCCostItem where PrevID = '" . $next_vv_ID . "'";
              $logger->debug("14. check sql: $SQL_co");
              $DBT1 = mysqli_query($insightDBConn, $SQL_co);
              $logger->debug("14 executed");
              $DBTrow_vv = mysqli_fetch_row($DBT1);
              $next_vv_ID = $DBTrow_vv[0] ?? '';

              if ($next_vv_ID != '') {
                $next_sql = $next_sql . " " . $next_vv_ID . ", ";
              }
            } while ($next_vv_ID != '');
            $logger->debug('check next end');
            // task 8327

            // task 8327
            $new_PrevID = $ID;
            $prev_sql = '';

            $logger->debug('check prev start');
            do {
              $SQL_co = " SELECT PrevID FROM tblPCCostItem where ID = '" . $new_PrevID . "'";
              $logger->debug("15. check sql: $SQL_co");
              $DBT1 = mysqli_query($insightDBConn, $SQL_co);
              $logger->debug("15 executed");
              $DBTrow = mysqli_fetch_row($DBT1);
              $new_PrevID = $DBTrow[0] ?? '';

              if ($new_PrevID != '') {
                $prev_sql = $prev_sql . " " . $new_PrevID . ", ";
              }
            } while ($new_PrevID != '');
            $logger->debug('check prev end');

            // echo $prev_sql." 1".$next_sql." ".$ID;

            // task 8327

            // aa
            // sr prov centre
            $sql = "SELECT Prov_Region, CentreName  from tblProvisioningCtr WHERE ID= (select distinct ImplAt from tblSale,tblPCCostItem  where tblSale.ID = tblPCCostItem.SRNum and tblPCCostItem.SRNum = '$SRNum' order by tblSale.ID desc limit 1)";
            $logger->debug("16. check sql: $sql");
            $DBT1_last = mysqli_query($insightDBConn, $sql);
            $logger->debug("16 executed");
            $DBTrow_last = mysqli_fetch_row($DBT1_last);
            $Prov_Region = $DBTrow_last[0] ?? ''; //Felix Comment sr prov
            $CentreName = $DBTrow_last[1] ?? '';

            // Requester
            $sql = "select ActionUser from tblPCActFlow where Sequence = 1 and ReferenceID = (select ReqID from tblPCReqDetail where ID = '$ReqDetailID') and LevelInd='PRReq'";
            // echo $sql."<br/>";
            $logger->debug("17. check sql: $sql");
            $DBT1_V = mysqli_query($insightDBConn, $sql);
            $logger->debug("17 executed");
            $DBTrow_V = mysqli_fetch_row($DBT1_V);
            $Requester = $DBTrow_V[0] ?? '';

            $requester_counter = 0;
            $sr_ctr_counter = 0;
            // echo "<br/>".$pr_requester_form." ".$Requester."<br/>";
            if ($pr_requester_form != '' && $pr_requester_form != $Requester) {
              $requester_counter = 1;
            }

            if ($prov_ctr_form != '' && $prov_ctr_form != $Prov_Region) {
              $sr_ctr_counter = 1;
            }
            // echo "<br/>".$ID;


            if ($ID != '' && $requester_counter == 0 && $sr_ctr_counter == 0) {
              $counter_vvv = $counter_vvv + 1;

              // echo $counter_vvv."11<br/>";
              // if (isset($sql_des)) {
              //   $sql_des = $sql_des . "," . $ID;
              // } else {
              //   $sql_des = $ID;
              // }



              $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$Requester'";
              // echo $SQL_co;
              $logger->debug("18. check sql: $SQL_co");
              $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
              $logger->debug("18 executed");
              $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
              $first_name = $DBTrow_signedco[0] ?? '';
              $second_name = $DBTrow_signedco[1] ?? '';
              $nick_name = $DBTrow_signedco[2] ?? '';

              $Requester = $second_name . " " . $first_name . " " . $nick_name;

              $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$RequestUser'";
              // echo $SQL_co;
              $logger->debug("19. check sql: $SQL_co");
              $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
              $logger->debug("19 executed");
              $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
              $first_name = $DBTrow_signedco[0] ?? '';
              $second_name = $DBTrow_signedco[1] ?? '';
              $nick_name = $DBTrow_signedco[2] ?? '';

              $RequestUser = $second_name . " " . $first_name . " " . $nick_name;

              $check_action_type = '';
              if ($Action_Type == 'AutoGen' || $Action_Type == 'AutoSubmit') {
                $check_action_type = 'yes';
              }

              // check action type

              // GET PR NO
              $SQL_prno = "select distinct ReqID, LineNum from tblPCReqDetail where ID = '$ReqDetailID' ";
              $logger->debug("20. check sql: $SQL_prno");
              $DBT1_prno = mysqli_query($insightDBConn, $SQL_prno);
              $logger->debug("20 executed");
              $DBTrow_prno = mysqli_fetch_row($DBT1_prno);
              $ReqID = $DBTrow_prno[0] ?? '';
              
              $logger->debug('Start rendering');
        ?>
              <tr>
                <?php if ($Action == "getID") { ?>
                  <td style="width:62px"><input type="radio" id="ID" name="ID" value="<?= $ID ?>" /></td>
                <?php } elseif ($Action == "getIDs") { ?>
                  <td style="width:62px"><input type="checkbox" id="ID" name="ID" value="<?= $ID ?>" /></td>
                <?php } ?>
                <td style="width:79px">&nbsp;<a href="CostRequest_view.php?id=<?php echo $ID ?>" target="_blank"><?php echo $Prev . $ID ?></a>
                </td>
                <?php // batch renewal check box <td>
                if ($aa == 'rename_ci') { ?>
                  <td style="width:79px" title="   <?php //jm test
                                                    /*
                    echo "ItemStatus - ".$ItemStatus.': Active &#013;';
                    echo "OccupyFlag - ".$OccupyFlag.':0  &#013;';
                    echo "StartDate - ".$StartDate.':!=blank  &#013;';
                    echo "EndDate - ".$EndDate.'!=blank  &#013;';
                    echo "count_Budget_CI - ".$count_Budget_CI.':0  &#013;';
                    echo "check_SR_STATUS - ".$check_SR_STATUS.':yes  &#013;';
                    echo "check_UOM - ".$check_UOM.':yes!  &#013;';
                    echo "enddate_checking - ".$enddate_checking.':y  &#013;';
                    echo "check_RFQID_STATUS - ".$check_RFQID_STATUS.':yes  &#013;';
                    
                    echo " &#013; &#013;";
                    echo $count_enddate."> 0";
                  */
                                                    ?>">
                    <?php
                    // echo "<br/>".$ItemStatus." ".$OccupyFlag." ".$ReqDetailID." ".$StartDate." ".$EndDate." att ".$check_AttributeType." sr ".$check_SR_STATUS." uom ".$check_UOM." Budget CI ".$count_Budget_CI." gg ".$enddate_checking." rfq ".$check_RFQID_STATUS. " action type ".$check_action_type ;

                    // 11
                    // if ($ItemStatus == 'Active' && $OccupyFlag == '0' && $ReqDetailID != '' && $ReqDetailID != '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $check_AttributeType == 'yes' && $check_SR_STATUS == 'yes' && $check_UOM == 'yes!' && $enddate_checking == 'y' && $check_RFQID_STATUS == 'yes' && $check_action_type == 'yes') {
                    // if ($ItemStatus == 'Active' && $OccupyFlag == '0' && $ReqDetailID != '' && $ReqDetailID != '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $enddate_checking == 'y' ) {
                    // Revised by Joan on 22 Oct 2013
                    // if ($ItemStatus == 'Active' && $OccupyFlag == '0' && $ReqDetailID != '' && $ReqDetailID != '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $enddate_checking == 'y' && $ReqID != '' ) {
                    // Revised by Joan on 18 Feb 2014
                    $logger->debug("$ItemStatus == 'Active' && $OccupyFlag == '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $check_SR_STATUS == 'yes' && $check_UOM == 'yes!' && $check_RFQID_STATUS == 'yes'");
                    if ($ItemStatus == 'Active' && $OccupyFlag == 0 && $StartDate != '' && $EndDate != '' && $count_Budget_CI == 0 && $check_SR_STATUS == 'yes' && $check_UOM == 'yes!' && $check_RFQID_STATUS == 'yes') {
                      // echo "<br/>".$ItemStatus." ".$OccupyFlag." ".$ReqDetailID." ".$StartDate." ".$EndDate." ".$check_AttributeType; 
                    ?>
                        <input type="checkbox" id="renew_ci_id<?= $ID ?>" name="renew_ci_id[]" value="<?= $ID ?>" onchange="handleCheckboxClick(this)"/>

                      <script>
                        eShow('selall');
                      </script>

                    <?php
                      $countChkbox = 1;
                    } //11 
                    ?>


                    <?php //jm test
                    /*
                  echo "ItemStatus - ".$ItemStatus.': Active<br>';
                  echo "OccupyFlag - ".$OccupyFlag.':0<br>';
                  echo "StartDate - ".$StartDate.':!=blank<br>';
                  echo "EndDate - ".$EndDate.'!=blank<br>';
                  echo "count_Budget_CI - ".$count_Budget_CI.':0<br>';
                  echo "check_SR_STATUS - ".$check_SR_STATUS.':yes<br>';
                  echo "check_UOM - ".$check_UOM.':yes!<br>';
                  echo "enddate_checking - ".$enddate_checking.':y<br>';
                  echo "check_RFQID_STATUS - ".$check_RFQID_STATUS.':yes<br>';
                  
                  echo "<br>";
                  echo $count_enddate."> 0";
                  */
                    ?>

                  </td>
<?php
                } //batch renewal check box <td>
                // next BR Project no <td>
                // 111
                if ($aa == 'rename_ci') {
                  // 222
                  // if ($ItemStatus == 'Active' && $OccupyFlag == '0' && $ReqDetailID != '' && $ReqDetailID != '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $check_AttributeType == 'yes' && $check_SR_STATUS == 'yes' && $check_UOM == 'yes!' && $enddate_checking == 'y' && $check_RFQID_STATUS == 'yes' && $check_action_type == 'yes') {
                  if ($ItemStatus == 'Active' && $OccupyFlag == '0' && $ReqDetailID != '' && $ReqDetailID != '0' && $StartDate != '' && $EndDate != '' && $count_Budget_CI == '0' && $enddate_checking == 'y') {
                    $pos = strpos($ProjectNum, '-');
                    $pos_R = strpos($ProjectNum, 'R');

                    // 11
                    if ($pos != '') {
                      if ($pos_R == '') {
                        $CI_ProjectNum = substr($ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R1";
                      } else {
                        $R_ver = ""; 
                        if (isset($name1)) {
                          $R_ver = substr($name1, $pos_R + 1);
                        }
                        $R_ver = $R_ver + 1;
                        $CI_ProjectNum = substr($ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R" . $R_ver;
                      }
                    } else {
                      $CI_ProjectNum = $ProjectNum;
                    }  // 11
                    // }
                    //
                    // echo $CI_ProjectNum;
                  ?>
                    <td style="width:75px">
                      <input name="project_no_renewal<?php echo $ID ?>" type="hidden" value=<?php echo $CI_ProjectNum; ?>><?php echo $CI_ProjectNum ?>
                    </td>
<?php } else {
                    // project no

                    // if (substr($CostType, 0, 3) == 'NET' ) {

                    // $CI_ProjectNum = substr($CI_ProjectNum, 0, 4);
                    $pos = strpos($ProjectNum, '-');
                    $pos_R = strpos($ProjectNum, 'R');

                    if ($pos != '') {
                      if ($pos_R == '') {
                        $CI_ProjectNum = substr($ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R1";
                      } else {
                        $R_ver = ""; 
                        if (isset($name1)) {
                          $R_ver = substr($name1, $pos_R + 1);
                        }
                        $R_ver = $R_ver + 1;
                        $CI_ProjectNum = substr($ProjectNum, 0, $pos) . "-" . date("m") . date("Y") . "R" . $R_ver;
                      }
                    } else {
                      $CI_ProjectNum = $ProjectNum;
                    }
                    // }
                  ?>
                    <td style="width:75px">
                      <?php echo $CI_ProjectNum; ?>
                    </td>
<?php }; // 222
                }; // 111
                // next BR Project no <td>
                // Days to expire <td>
                if ($aa == 'rename_ci') { // echo $aa; 
                  ?>
                  <td style="width:72px">
                    <?php
                    if ($cost_item_expire_date == '0') {
                      $cost_item_expire_date = 'Expired';
                    }
                    echo $cost_item_expire_date ?>
                  </td>
<?php } //Days to expire <td> 
                ?>
                <td style="width:62px">
                  <?php if (($prev_sql != '' && trim($prev_sql) != '0,') || ($next_sql != '' && trim($next_sql) != '0,')) { ?>
                    <a href="cost_item_history.php?id=<?php echo $ID ?>" target="_blank">History</a>
                  <?php } ?>
                </td>
                <td style="width:62px"><?php if ($vip_count > 0) { ?><span class="style1"><?php } ?>&nbsp;<?php echo $co_name; ?><?php if ($vip_count > 0) { ?> VIP</span><?php } ?>
                </td>
                <td style="width:97px"><?php echo $ItemStatus ?></td>
                <td style="width:91px">&nbsp;<?php echo $PONum ?></td>
                <td style="width:61px">&nbsp;<?php echo $VendorCircuitID ?></td>
                <td style="width:61px">&nbsp;<?php echo $VendorDocNum ?></td>
                <td style="width:86px">
                  &nbsp;<?php echo substr($Description_CI, 0, 40) ?></td>
                <td style="width:48px">&nbsp;<?php echo $CostType ?></td>
                <td style="width:55px">&nbsp;<?php echo $BillingPeriod ?></td>
                <td style="width:48px">&nbsp;<?php echo array_key_exists($UOMcode,$uomMap)?$uomMap[$UOMcode]:"" ?></td>
                <td style="width:55px"><?php echo $StartDate ?></td>
                <td style="width:55px"><?php echo $EndDate ?></td>
                <td style="width:57px"><?php echo $TermDate ?></td>
                <td style="width:88px">
                  <?php
                  // Next BR/CT/PR ID <td>
                  // Start read
                  
                  $logger->debug('Next BR/CT/PR');
                  
                  $new_ID = '';
                  $TargetTermDate = '';
                  $sql_first = "select ID, TargetTermDate  from tblPCTermReq where PrevCostItemID = '$ID' ";
                  //echo "<br/>".$sql_first."<br/>";

                  $logger->debug("21. check sql: $sql_first");
                  $DBT1_first = mysqli_query($insightDBConn, $sql_first);
                  $logger->debug("21 executed");

                  // 00 CT
                  unset($CTStatus);
                  unset($CTLastUpdDate);
                  for ($a = 1; $a <= mysqli_num_rows($DBT1_first); $a++) {
                    $DBTrow_first = mysqli_fetch_row($DBT1_first);
                    $CT_ID = $DBTrow_first[0] ?? '';
                    //JM Get Status

                    $ctQuery = "SELECT LastUpdDate,(SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'CT' AND CodeValue =tblPCTermReq.CurrentStep) as 'CTStatus' FROM tblPCTermReq WHERE ID=$CT_ID";
                    $logger->debug("22. check sql: $ctQuery");
                    $ctQuery = mysqli_query($insightDBConn, $ctQuery);
                    $logger->debug("22 executed");
                    $ctRow = mysqli_fetch_array($ctQuery);
                    $CTStatus[] = $ctRow['CTStatus'];
                    $CTLastUpdDate[] = $ctRow['LastUpdDate'];
                    //===============


                    $TargetTermDate = $DBTrow_first[1] ?? '';
                    if ($TargetTermDate == '0000-00-00') {
                      $TargetTermDate = '';
                    }

                    if ($TargetTermDate != '') {
                      $TargetTermDate = date('d-M-Y', strtotime($TargetTermDate));
                    }

                    $link = "$cost_term_root/Fin/online_cost/CT/CostRequest.php";
                    //$link = $insight_root . "/cost-term/CostRequest.php";

                    // echo $CT_ID;

                    if ($CT_ID != '' && $CT_ID > 0) {
                      if (strlen((string) $CT_ID) == 1) {
                        $new_ID = "CT0000000" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 2) {
                        $new_ID = "CT000000" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 3) {
                        $new_ID = "CT00000" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 4) {
                        $new_ID = "CT0000" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 5) {
                        $new_ID = "CT000" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 6) {
                        $new_ID = "CT00" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 7) {
                        $new_ID = "CT0" . $CT_ID;
                      }
                      if (strlen((string) $CT_ID) == 8) {
                        $new_ID = "CT" . $CT_ID;
                      }
                    }
                  ?>
                    <a href="<?php echo $link ?>?ID=<?php echo $CT_ID ?>" target="_blank"><?php echo $new_ID ?></a>
                    <?php
                  } // 00

                  $sql_second = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
                  $logger->debug("23. check sql: $sql_second");
                  $DBT1_second = mysqli_query($insightDBConn, $sql_second);
				  $logger->debug("23 executed");
                  $DBTrow_second = mysqli_fetch_row($DBT1_second);
                  $CT_count = $DBTrow_second[0] ?? '';

                  // echo "<br/>".$sql_second."<br/>";

                  // 22 
                  $PRLastUpdDate = array();
                  if ($CT_count == '0') {
                    $sql_third = "select distinct ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
                    //  echo "<br/>".$sql_third."<br/>";

                    $logger->debug("24. check sql: $sql_third");
                    $DBT1_third = mysqli_query($insightDBConn, $sql_third);
				    $logger->debug("24 executed");

                    // 11
                    $PR_ID = '';
                    unset($PRStatus);
                    unset($PRLastUpdDate);
                    for ($b = 1; $b <= mysqli_num_rows($DBT1_third); $b++) {

                      $DBTrow_third = mysqli_fetch_row($DBT1_third);
                      $PR_ID = $DBTrow_third[0] ?? '';
                      $TargetTermDate = $DBTrow_third[1] ?? '';

                      // echo "<br/>".$PR_ID." ".$TargetTermDate."<br/>";
                      //JM Get Status

                      $prQuery = "SELECT LastUpdDate,(SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'PR' AND CodeValue = tblPCReqHeader.CurrentStep) as 'PRStatus' FROM tblPCReqHeader WHERE ID=$PR_ID";
                      $logger->debug("25. check sql: $prQuery");
                      $prQuery = mysqli_query($insightDBConn, $prQuery);
				      $logger->debug("25 executed");
                      $prRow = mysqli_fetch_array($prQuery);
                      $PRStatus[] = $prRow['PRStatus'] ?? '';
                      $PRLastUpdDate[] = $prRow['LastUpdDate'] ?? '';
                      //===============
                      if ($TargetTermDate == '0000-00-00') {
                        $TargetTermDate = '';
                      }

                      if ($TargetTermDate != '') {
                        $TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
                      }

                      if ($PR_ID != '' && $PR_ID > 0) {
                        if (strlen((string) $PR_ID) == 1) {
                          $new_ID = "PR0000000" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 2) {
                          $new_ID = "PR000000" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 3) {
                          $new_ID = "PR00000" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 4) {
                          $new_ID = "PR0000" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 5) {
                          $new_ID = "PR000" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 6) {
                          $new_ID = "PR00" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 7) {
                          $new_ID = "PR0" . $PR_ID;
                        }
                        if (strlen((string) $PR_ID) == 8) {
                          $new_ID = "PR" . $PR_ID;
                        }
                        //$link = "/pct7-dev/purchase-request/CostRequest_view.php";
                        //$link = $insight_root . "/purchase-request/CostRequest_view.php";
                        $link = "$purchase_request_root/Fin/online_cost/PR/CostRequest.php";
                        $CT_ID = $PR_ID;
                      }
                    ?>
                      <a href="<?php echo $link ?>?ID=<?php echo $CT_ID ?>&new_mode=view" target="_blank"><?php echo $new_ID ?></a>
                  <?php
                    } // 11
                  } // 22

                  $budget_id = '';
                  $new_budget_ID = '';
                  $sql_first = "select distinct BRID  from tblBRBudgetLine where PrevCostItemID = '$ID' ";
                  $logger->debug("26. check sql: $sql_first");
                  $DBT1_first = mysqli_query($insightDBConn, $sql_first);
				  $logger->debug("26 executed");
                  $DBTrow_first = mysqli_fetch_row($DBT1_first);
                  $budget_id = $DBTrow_first[0] ?? '';

                  //$link = "/pct7-dev/budget-reqeust/Fin/Budget/budget_approval.php";
                  $link = "$budget_request_root/Fin/Budget/approval.php";
                  // echo $budget_id;

                  if ($budget_id != '' && $budget_id > 0) {
                    if (strlen((string) $budget_id) == 1) {
                      $new_budget_ID = "BR0000000" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 2) {
                      $new_budget_ID = "BR000000" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 3) {
                      $new_budget_ID = "BR00000" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 4) {
                      $new_budget_ID = "BR0000" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 5) {
                      $new_budget_ID = "BR000" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 6) {
                      $new_budget_ID = "BR00" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 7) {
                      $new_budget_ID = "BR0" . $budget_id;
                    }
                    if (strlen((string) $budget_id) == 8) {
                      $new_budget_ID = "BR" . $budget_id;
                    }
                  }
                  ?>
                  <a href="<?php echo $link ?>?id=<?php echo $budget_id ?>" target="_blank"><?php echo $new_budget_ID ?></a>
                </td>
                <td style="width:180px">
                  <?php
                  #echo $PR_ID;
                  #JM Edited
                  $cti = 0;
                  if (isset($CTStatus)) {
                    foreach ($CTStatus as $value) {

                      echo "CT&nbsp;Status:&nbsp;";
                      echo str_replace(' ', '&nbsp;', $CTStatus[$cti]) . "<br>";
                      $cti++;
                    }
                  }


                  $pri = 0;
                  if (isset($PRStatus)) {
                    foreach ($PRStatus as $value) {

                      echo "PR&nbsp;Status:&nbsp;";
                      echo str_replace(' ', '&nbsp;', $PRStatus[$pri]) . "<br>";
                      $pri++;
                    }
                  }

                  if ($budget_id) {
                      $brQuery = "Select ID,BRStatus,LastUpdDate FROM tblBRBudget where ID=$budget_id";
                      $logger->debug("27. check sql: $brQuery");
                      $brQuery = mysqli_query($insightDBConn, $brQuery);
				      $logger->debug("27 executed");
                      if ($brQuery) {
                          $brRow = mysqli_fetch_array($brQuery);
                          if ($brRow['BRStatus']) {
                              echo "BR&nbsp;Status:&nbsp;";
                              echo str_replace(' ', '&nbsp;', $brRow['BRStatus']) . "<br>";
                          }
                      }
                  }
                  ?>
                </td>
                <td style="width:180px">
                  <?php
                  $cti = 0;
                  if (isset($CTStatus)) {
                    foreach ($CTStatus as $value) {
                      echo "CT:&nbsp;";
                      echo str_replace(' ', '&nbsp;', $CTLastUpdDate[$cti]) . "<br>";

                      $cti++;
                    }
                  }

                  $pri = 0;
                  if (isset($PRStatus)) {
                    foreach ($PRStatus as $value) {
                      echo "PR:&nbsp;";
                      echo str_replace(' ', '&nbsp;', $PRLastUpdDate[$pri]) . "<br>";

                      $pri++;
                    }
                  }
                  
                  ?>
                  <?php if (isset($brRow['BRStatus'])) {
                    echo "BR:&nbsp;";
                    echo str_replace(' ', '&nbsp;', $brRow['LastUpdDate']) . "<br>";
                  }

                  unset($PRStatus);
                  unset($CTStatus);
                  ?>
                </td>
                <?php // BR PM <td>
                if ($aa == 'rename_ci') { ?>
                  <td style="width:88px">
                    <?php
                    // budget PM
                    $budget_id = '';
                    $sql_first = "select ProjectManager from tblBRBudget where ID = (select BRID  from tblBRBudgetLine where PrevCostItemID = '$ID') ";
                    $logger->debug("28. check sql: $sql_first");
                    $DBT1_first = mysqli_query($insightDBConn, $sql_first);
				    $logger->debug("28 executed");
                    $DBTrow_first = mysqli_fetch_row($DBT1_first);
                    $budget_pm = $DBTrow_first[0] ?? '';

                    if ($budget_pm != '') {
                      // CreatUser
                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$budget_pm'";
                      $logger->debug("29. check sql: $SQL_co");
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
				      $logger->debug("29 executed");
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';

                      $budget_pm = $second_name . " " . $first_name . " " . $nick_name;

                      echo $budget_pm;
                    }
                    ?>
                  </td>

                <?php } ?>
                <td style="width:57px">
                  <?php
                  $new_ID = '';
                  $TargetTermDate = '';
                  $sql_four = "select ID, TargetTermDate  from tblPCTermReq where PrevCostItemID = '$ID' ";
                  // echo "<br/>".$sql."<br/>";

                  $logger->debug("30. check sql: $sql_four");
                  $DBT1_four = mysqli_query($insightDBConn, $sql_four);
				  $logger->debug("30 executed");

                  // 44
                  for ($c = 1; $c <= mysqli_num_rows($DBT1_four); $c++) {
                    $DBTrow_four = mysqli_fetch_row($DBT1_four);
                    $CT_ID = $DBTrow_four[0] ?? '';
                    $TargetTermDate = $DBTrow_four[1] ?? '';

                    if ($TargetTermDate == '0000-00-00') {
                      $TargetTermDate = '';
                    }

                    if ($TargetTermDate != '') {
                      /*
                   * $TargetTermDate_day = str_replace('', '', date(strtotime($TargetTermDate)));
                   * $TargetTermDate_month = str_replace('', '', date(strtotime($TargetTermDate)));
                   * $TargetTermDate_year = str_replace('', '', date(strtotime($TargetTermDate)));
                   * $TargetTermDate = $TargetTermDate_day."-".$TargetTermDate_month."-"."20".$TargetTermDate_year;
                   */
                      $TargetTermDate = date('d-M-Y', strtotime($TargetTermDate));
                    }

                    //$link = "../CT/CostRequest.php";
                    $link = "$cost_term_root/Fin/online_cost/CT/CostRequest.php";
                    //$link = $insight_root . "/cost-term/CostRequest.php";

                    echo $TargetTermDate . "<br/>";
                  } // 44

                  $sql_fifth = "select count(*) from tblPCTermReq where PrevCostItemID = '$ID' ";
                  $logger->debug("31. check sql: $sql_fifth");
                  $DBT1_fifth = mysqli_query($insightDBConn, $sql_fifth);
				  $logger->debug("31 executed");
                  $DBTrow_fifth = mysqli_fetch_row($DBT1_fifth);
                  $CT_count = $DBTrow_fifth[0] ?? '';

                  // 55
                  if ($CT_count == '0') {
                    $sql_six = "select distinct ReqID, StartDate from tblPCReqDetail where PrevCostItemID = '$ID'";
                    // echo $sql_six."<br>";

                    $logger->debug("32. check sql: $sql_six");
                    $DBT1_six = mysqli_query($insightDBConn, $sql_six);
				    $logger->debug("32 executed");
                    // 33
                    for ($d = 1; $d <= mysqli_num_rows($DBT1_six); $d++) {
                      $DBTrow_six = mysqli_fetch_row($DBT1_six);
                      $PR_ID = $DBTrow_six[0] ?? '';
                      $TargetTermDate = $DBTrow_six[1] ?? '';

                      if ($TargetTermDate == '0000-00-00') {
                        $TargetTermDate = '';
                      }

                      if ($TargetTermDate != '') {
                        $TargetTermDate = date('d-M-Y', strtotime('-1 day', strtotime($TargetTermDate)));
                      }

                      echo $TargetTermDate . "<br/>";
                    } // 33
                  } // 55

                  // GET PR NO
                  $SQL_PR_VV = "select distinct ReqID from tblPCReqDetail where ID = '$ReqDetailID' ";
                  $logger->debug("33. check sql: $SQL_PR_VV");
                  $DBT1_PR_VV = mysqli_query($insightDBConn, $SQL_PR_VV);
				  $logger->debug("33 executed");
                  $DBTrow_PR_VV = mysqli_fetch_row($DBT1_PR_VV);
                  $PR_ReqID = $DBTrow_PR_VV[0] ?? '';

                  if (strlen((string) $PR_ReqID) == 1) {
                    $PR_ReqID = "PR0000000" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 2) {
                    $PR_ReqID = "PR000000" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 3) {
                    $PR_ReqID = "PR00000" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 4) {
                    $PR_ReqID = "PR0000" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 5) {
                    $PR_ReqID = "PR000" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 6) {
                    $PR_ReqID = "PR00" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 7) {
                    $PR_ReqID = "PR0" . $PR_ReqID;
                  }
                  if (strlen((string) $PR_ReqID) == 8) {
                    $PR_ReqID = "PR" . $PR_ReqID;
                  }

//                  $CreateUser = '';
                  $logger->debug("34. check sql: SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$CreateUser'");
                  $q = mysqli_query($insightDBConn, "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$CreateUser'");
				  $logger->debug("34 executed");
                  $r = mysqli_fetch_assoc($q);
                  if ($r) {
                      $CreateUser = ($r["StaffNameFirst"] ?? '') . " " . ($r["StaffNameLast"] ?? '') . ($r["StaffNickname"] ? ", " . $r["StaffNickname"] : "");
                  }

                  //BRID add BR00.. preflix
                  if($BRID != ''){ 
                    $BRID = "BR".str_repeat("0",8-strlen((string) $BRID)).$BRID;
                  }
                  
                  $logger->debug('End BR/PR/CT');
                  ?>
                </td>
                <td style="width:74px"> <?php echo $Currency ?></td>
                <td style="width:65px"> <?php echo $NRC_amount_local_curr ?></td>
                <td style="width:65px"> <?php echo $MRC_amount_local_curr ?></td>
                <td style="width:65px"> <?php echo $NRC_amount ?></td>
                <td style="width:65px"> <?php echo $MRC_amount ?></td>
                <td style="width:68px"> <?php echo number_format($Quantity, 4) ?></td>
                <td style="width:53px"> <?php echo number_format($UnitCost, 4) ?></td>
                <td style="width:66px"><?php echo $SRNum ?></td>
				<td style="width:66px"><?php echo $USN ?></td>
                <td style="width:66px"><?php echo $ProjectNum ?><input type="hidden" name="project_num[<?= $ID ?>]" id="project_num_<?= $ID ?>" value="<?php echo $ProjectNum ?>"></td>
                <td style="width:47px"><?php echo $WoNum ?></td>
                <td style="width:47px"><?php echo $BRID ?></td>
                <td style="width:73px"> <?php echo $CostCat ?></td>
                <td style="width:134px"> <?php echo $GLCode ?></td>
                <td style="width:117px"> <?php echo $SignedCo ?></td>
                <td style="width:50px"><?php echo trim($CentreName) ?></td>
                <td style="width:80px"><?php echo $RequestUser ?></td>
                <td style="width:37px"><?php echo $PR_ReqID ?></td>
                <td style="width:60px"><?php echo $sales_region ?></td>
                <td style="width:60px" <?php echo ($prc ? ' name="' . $prc . '"' : ""); ?>><?php echo $CreateUser ?></td>
              </tr>
<?php
            } // aa
          }
        }

        if ($counter_vvv == 0) { ?>
          <tr>
            <?php if ($Action && $Action != 'Renew') { ?>
              <td style="width:62px"></td>
            <?php } ?>
            <td style="width:79px"></td>
            <?php if ($aa == 'rename_ci') { ?>
              <td style="width:79px"></td>
              <td style="width:75px"></td>
              <td style="width:72px"></td>
            <?php } ?>
            <td style="width:62px"></td>
            <td style="width:62px"></td>
            <td style="width:97px"></td>
            <td style="width:91px"></td>
            <td style="width:61px"></td>
            <td style="width:61px"></td>
            <td style="width:86px"></td>
            <td style="width:48px"></td>
            <td style="width:48px"></td>
            <td style="width:55px"></td>
            <td style="width:55px"></td>
            <td style="width:55px"></td>
            <td style="width:57px"></td>
            <td style="width:88px"></td>
            <?php if ($aa == 'rename_ci') { ?>
              <td style="width:88px"></td>
            <?php } ?>
            <td style="width:57px"></td>
            <td style="width:74px"></td>
            <td style="width:65px"></td>
            <td style="width:65px"></td>
            <td style="width:65px"></td>
            <td style="width:65px"></td>
            <td style="width:68px"></td>
            <td style="width:53px"></td>
            <td style="width:66px"></td>
            <td style="width:66px"></td>
            <td style="width:47px"></td>
            <td style="width:73px"></td>
            <td style="width:134px"></td>
            <td style="width:117px"></td>
            <td style="width:50px"></td>
            <td style="width:80px"></td>
            <td style="width:37px"></td>
            <td style="width:60px"></td>
          </tr>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><b>No Record Available!</b></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
	<?php if ($sql_des != '') { ?>
		<p><a href="javascript:exportFile('<?php echo $sql_des ?>')">Export File</a> (Please allow the Pop-ups setting in your browser, if you can't download a file)</p>
	<?php } ?>
	<!--script type="text/javascript" src="jquery.js" ></script-->
	<script>
		function exportFile(ids) {
			var dataParam = "a=ajaxExportFile&ids="+ids;
			$.ajax({
				type: "POST",
				url: "ajax_call.php",
				data:dataParam,
				success:backExportData,
				async:false
			});
		}
		function backExportData(serverData) {
			var jsonObj = JSON.parse(serverData);
			var path = '<?php echo $pct_common_url."/open_file.php?preview=0&hash=" ?>' + jsonObj.file_hash;
			openWindow1(path, 800, 500, 'yes');
		}
	</script>
    <tr>
      <td colspan="14">
        <div align="left">
          <?php if ($aa == 'rename_ci') { ?>
            <table width="688" style="border: 1px solid black; border-collapse: collapse;">
              <tr>
                <td width="393" bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">BR Requestor <span style="color: red;">*</span></td>
                <td width="285" style="border: 1px solid black;">
                  <select name="br_requestor" id="br_requestor" onKeydown="if(event.keyCode==13) go.focus();">
                    <option value=""></option>
                    <?php
                    $query = mysqli_query($insightDBConn, "SELECT DISTINCT GroupID, tblStaffGps.LoginName as value,
              CASE WHEN Staffnickname = ''
              THEN concat( StaffNameLast, ', ', StaffNameFirst )
              ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
              END AS name
              FROM tblStaffGps
              LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
			  WHERE tblStaffInfo.DateQuit IS NULL
              ORDER BY name ASC");
                    while ($value = mysqli_fetch_array($query)) {
                      $name_list[$value['GroupID']][] = $value;
                    }

                    foreach ($name_list['BRR'] as $value) {
                      if ($value['name'] != '') { ?>
                        <option value="<?= $value['value'] ?>"><?= $value['name'] ?></option>
                        <!--  <?php // =($value['value'] == $PHP_AUTH_USER ? "selected=\"selected\"" : "") 
                              ?> -->
<?php }
                    } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Project Manager <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select name="project_manager" id="project_manager" onKeydown="if(event.keyCode==13) go.focus();">
                    <option value=""></option>
                    <?php
                    $query = mysqli_query($insightDBConn, "SELECT DISTINCT GroupID, tblStaffGps.LoginName as value,
              CASE WHEN Staffnickname = ''
              THEN concat( StaffNameLast, ', ', StaffNameFirst )
              ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
              END AS name
              FROM tblStaffGps
              LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
			  WHERE tblStaffInfo.DateQuit IS NULL
              ORDER BY name ASC");
                    while ($value = mysqli_fetch_array($query)) {
                      $name_list[$value['GroupID']][] = $value;
                    }

                    foreach ($name_list['BRR'] as $value) {
                      if ($value['name'] != '') { ?>
                        <option value="<?= $value['value'] ?>"><?= $value['name'] ?></option>
                        <!--  <?php // =($value['value'] == $PHP_AUTH_USER ? "selected=\"selected\"" : "") 
                              ?> -->
<?php }
                    } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Project Initiator <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select name="project_initiator" id="project_initiator" onKeydown="if(event.keyCode==13) go.focus();">
                    <option value=""></option>
                    <?php
                    $query = mysqli_query($insightDBConn, "SELECT LoginName FROM `tblStaffInfo` WHERE `DateQuit` IS NULL and LoginName is not null order by StaffNameLast, StaffNameFirst, StaffNickname asc");

                    while ($value = mysqli_fetch_array($query)) {
                      // CreatUser
                      $UserName = $value['LoginName'];

                      $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = '$UserName'";
                      $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
                      $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
                      $first_name = $DBTrow_signedco[0] ?? '';
                      $second_name = $DBTrow_signedco[1] ?? '';
                      $nick_name = $DBTrow_signedco[2] ?? '';

                      $UserName = $second_name . " " . $first_name . " " . $nick_name; ?>
                      <option value="<?= $value['LoginName'] ?>"><?= $UserName ?></option>
                    <?php } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Project Sponsor <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select name="project_sponsor" id="project_sponsor" onKeydown="if(event.keyCode==13) go.focus();">
                    <option value=""></option>
                    <?php
                    $query = mysqli_query($insightDBConn, "SELECT DISTINCT GroupID, tblStaffGps.LoginName,
              CASE WHEN Staffnickname = ''
              THEN concat( StaffNameLast, ', ', StaffNameFirst )
              ELSE concat( StaffNameLast, ', ', StaffNameFirst, ', ', Staffnickname )
              END AS name
              FROM tblStaffGps
              LEFT OUTER JOIN tblStaffInfo ON tblStaffGps.LoginName = tblStaffInfo.LoginName
              WHERE GroupID = 'BRS'
			  AND tblStaffInfo.DateQuit IS NULL
              ORDER BY NAME ASC");
                    while ($value = mysqli_fetch_array($query)) {
                      if ($value['name'] != '') {
                    ?>
                        <option value="<?= $value['LoginName'] ?>"><?= $value['name'] ?></option>
                    <?php }
                    } ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Sales Project ID <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;"><input type="text" id="sales_project_id" name="sales_project_id" onkeyup="lockProjectField(this.value,'project_no')"></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Project No <span id="newproj"><span style="color: red;">*</span></span></td>
                <td style="border: 1px solid black;"><input type="text" id="project_no" name="project_no" onkeyup="lockProjectField(this.value,'sales_project_id')"></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Budget Description <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;"><textarea maxlength="255" id="budget_description" name="budget_description" cols="55" rows="6"></textarea></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Continue Flag <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select id="continue_flag" name="continue_flag">
                    <option value=""></option>
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                  </select>
				</td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Back-to-Back Order <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select id="back_to_back_order" name="back_to_back_order">
                    <option value="0"></option>
                    <option value="1">Back To Back</option>
                    <option value="2">Modified Back To Back</option>
                  </select>
				</td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Price Change %</td>
                <td style="border: 1px solid black;"><input type="text" id="price_change_1" name="price_change_1" onChange="validateprice2();">%
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Price Change Amount</td>
                <td style="border: 1px solid black;"><input type="text" id="price_change_2" name="price_change_2" onChange="validateprice1();"></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">New Price</td>
                <td style="border: 1px solid black;"><input type="text" id="new_price" name="new_price" onChange="validatenewprice();"></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">New BR <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">

                  <script>
                    //jm
                    function astforNew_br() {
                      if (document.getElementById('new_br').value == 'no') {
                        eShow('exist');
                        eHide('newproj');
                        $('#exist_br').prop('disabled', '');
                        $('#br_requestor').prop('disabled', true);
                        $('#project_manager').prop('disabled', true);
                        $('#project_initiator').prop('disabled', true);
                        $('#project_sponsor').prop('disabled', true);
                        $('#sales_project_id').prop('disabled', true);
                        $('#project_no').prop('disabled', true);
                        $('#budget_description').prop('disabled', true);
                        $('#continue_flag').prop('disabled', true);
                        $('#back_to_back_order').prop('disabled', true);
                      } else {
                        eShow('newproj');
                        eHide('exist');

                        document.getElementById('exist_br').value = '';
                        $('#exist_br').prop('disabled', true);
                        $('#br_requestor').prop('disabled', '');
                        $('#project_manager').prop('disabled', '');
                        $('#project_initiator').prop('disabled', '');
                        $('#project_sponsor').prop('disabled', '');
                        lockProjectField(document.myForm.sales_project_id.value,'project_no')
                        lockProjectField(document.myForm.project_no.value,'sales_project_id')
                        $('#budget_description').prop('disabled', '');
                        $('#continue_flag').prop('disabled', '');
                        $('#back_to_back_order').prop('disabled', '');
                      }
                      // document.getElementById('pagefrom').value=document.getElementById('pageNo').value;
                      // parent.topFrame.save();
                    }
                  </script>
                  <select id='new_br' name="new_br" onChange="astforNew_br()">
                    <option value=""></option>
                    <option value="no">Existing BR</option>
                    <option value="yes">New BR</option>
                  </select>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Existing BR <span id="exist" style="display:none"><span style="color: red;">*</span></span></td>
                <td style="border: 1px solid black;"><input type="text" id="exist_br" name="exist_br" value="" onChange="changeExistingBR(this.value)"></td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Start Date <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <div>
                    <div id="ReadyDateDiv" style="float: left; margin-left: 5px;">
                      <script type="text/javascript">
                        dateInput('ReadyDateDiv','ReadyDate:changedReadyDate',
                          '<?php if (isset($ReadyDate)) {
                              echo $ReadyDate;
                            } ?>')
                      </script>
                    </div>
                    <div style="font-size: 12px; font-family: Arial, sans-serif;">
                      <input type="checkbox" id="continueflag" name="continueflag" style="float: left;" />Old Cost Item End Date + 1
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">End Date</td>
                <td style="border: 1px solid black;"><input type="text" name="result" id="result" readonly /></td>
              </tr>
              <!-- <tr>
							<td>End Date *</td>
							<td><script type="text/javascript">dateInput('StartDate:changedStartDate','<?php if (isset($billing_start_date1)) {
                                                                                            echo $billing_start_date1;
                                                                                          } ?>')</script></td>
							</tr> -->
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">Contract Period <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;"><input type="text" name="contract_period" id="contract_period" value="12">
                </td>
              </tr>
              <tr>
                <td bgcolor="#BDD6DD" style="border: 1px solid black; font-size: 12px; font-family: Arial, sans-serif;">UOM <span style="color: red;">*</span></td>
                <td style="border: 1px solid black;">
                  <select name="costitem_uom" id="costitem_uom">
                    <option value="...">...</option>
                    <?php
                    // select CodeValue, Description from tblGenericCode where CodeType='UOM'
                    $sql = "SELECT u.CodeValue, u.Description, m.Sequence
                    FROM tblGenericCode u, tblGenericCode m
                    WHERE u.CodeType = 'UOM'
                    AND m.CodeType = 'MRCUOM'
                    AND u.CodeValue = m.CodeValue
                    AND m.ActiveFlag = 1
                    AND u.ActiveFlag = 1
                    ORDER BY u.Sequence,u.Description";
                    $result = mysqli_query($insightDBConn, $sql);

                    while ($DBTrow = mysqli_fetch_row($result)) {
                      $billing_type_codevalue = $DBTrow[0] ?? '';
                      $billing_type_desc = $DBTrow[1] ?? '';
                      $billing_multiplier = $DBTrow[2] ?? ''; ?>
                      <option value='<?php echo $billing_type_codevalue . '|' . $billing_multiplier ?>' <?php if ($billing_type_codevalue == 'MM') {
                                                                                                          echo "selected";
                                                                                                        } ?>>
                        <?php echo $billing_type_desc ?>
                      </option>
                    <?php } ?>
                  </select>
                </td>
              </tr>
            </table>
          <?php } ?>
        </div>
      </td>
    </tr>
    <?php if ($aa == 'rename_ci') { ?>
      <tr>
        <td colspan="14">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="14">
          <div align="left">
            <input type='button' name="action" value="Proceed to Batch Renewal" onClick="javascript:save2();" class='W200'> <input type=reset value="Reset">
          </div>
        </td>
      </tr>
      <tr>
        <td colspan="14">&nbsp;</td>
      </tr>
    <?php } ?>
    </TABLE>
    <script>
      // Kavis Yiu Task (freeze col)
      $(function() {
        <?php if ($counter_vvv) { ?>
          $("#freeze").click(ColHeadFixer.freezableHandler);
        <?php } else { ?>
          $("#freeze").parent().remove();
        <?php } ?>
      });
      //jm
      //

      parent.topFrame.endLoading();
    </script>
  </form>
</body>

</html>
<?php
echo $jtest;
$time_elapsed_secs = microtime(true) - $start;
$logger->debug("time_elapsed_secs = $time_elapsed_secs");
?>
