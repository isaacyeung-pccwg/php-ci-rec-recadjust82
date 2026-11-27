<?php
// file holder Kavis Yiu Task     2014-12-11 Done
$GpsAuth = 'PCB';

include($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
// Need to check session
session_start();
// Define global variable
global $insightDBConn;
global $PHP_AUTH_USER;
?>

<HTML>
<HEAD>
    <META HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
    <LINK REL="STYLESHEET" TYPE="text/css" HREF="mainStyle.css">
    <style type="text/css">
        /*
        body {
            margin-left: 0px;
            margin-top: 0px;
        }
        .style1 {
            font-size: 14px;
            font-weight: bold;
        } */

        input.prompt {
            border: 1 solid transparent;
            background-color: #99ccff;
            width: 70;
            font-family: arial;
            font-size: 12;
            color: black;
        }

        td.titlebar {
            background-color: #FF9F40;
            color: #0000D2;
            font-weight: bold;
            font-family: arial;
            font-size: 12;
        }

        table.promptbox {
            border: 1 solid #ccccff;
            background-color: #999999;
            color: black;
            padding-left: 2;
            padding-right: 2;
            padding-bottom: 2;
            font-family: arial;
            font-size: 12;
        }

        input.promptbox {
            border: 1 solid #0000FF;
            background-color: white;
            width: 100%;
            font-family: arial;
            font-size: 12;
            color: black;
        }

        table {
            margin: 0;
            padding: 0;
        }

        #fixCorner th, #fixCorner td {
            background-color: #4679b1 !important;
        }

        .red {
            color: #ff0000;
        }
    </style>

    <script src="tablesorter/jquery-1.6.4.js"></script>

    <script>

        function openWin(urlStr, w, h) {
            gameWin = window.open(urlStr, "good", "width=" + w + ",height=" + h + ",scrollbars=yes,status=yes")
        }

        function save() {
            if (window.confirm("Do you want to confirm the selected items?")) {
                this.document.FrmCR.submit();
            }
        }

        function prompt2(promptpicture, prompttitle, message, sendto) {
            promptbox = document.createElement('div');
            promptbox.setAttribute('id', 'prompt')
            document.getElementsByTagName('body')[0].appendChild(promptbox)
            promptbox = eval("document.getElementById('prompt').style")
            promptbox.position = 'absolute'
            promptbox.top = 10
            promptbox.left = 150
            promptbox.width = 600
            promptbox.border = 'outset 1 #bbbbbb'
            document.getElementById('prompt').innerHTML = "<table cellspacing='0' cellpadding='0' border='0' width='100%'><tr valign='middle'><td width='22' height='22' style='text-indent:2;' class='titlebar'></td><td class='titlebar'>" + prompttitle + "</td></tr></table>"
            document.getElementById('prompt').innerHTML = document.getElementById('prompt').innerHTML + "<table cellspacing='0' cellpadding='0' border='0' width='100%' class='promptbox'><tr><td>" + message + "</td></tr><tr><td><input type='text' id='promptbox' onblur='this.focus()' class='promptbox'></td></tr><tr><td align='right'><br><input type='button' class='prompt' value='OK' onMouseOver='this.style.border=\"1 outset #dddddd\"' onMouseOut='this.style.border=\"1 solid transparent\"' onClick='" + sendto + "(document.getElementById(\"promptbox\").value); document.getElementsByTagName(\"body\")[0].removeChild(document.getElementById(\"prompt\"))'> <input type='button' class='prompt' value='Cancel' onMouseOver='this.style.border=\"1 outset transparent\"' onMouseOut='this.style.border=\"1 solid transparent\"' onClick='" + sendto + "(\"\"); document.getElementsByTagName(\"body\")[0].removeChild(document.getElementById(\"prompt\"))'></td></tr></table>"
            document.getElementById("promptbox").focus()
        }

        function prompt3(promptpicture, prompttitle, message, sendto) {
            promptbox = document.createElement('div');
            promptbox.setAttribute('id', 'prompt')
            document.getElementsByTagName('body')[0].appendChild(promptbox)
            promptbox = eval("document.getElementById('prompt').style")
            promptbox.position = 'fixed'
            promptbox.bottom = 0
            promptbox.left = 150
            promptbox.width = 600
            promptbox.border = 'outset 1 #bbbbbb'
            document.getElementById('prompt').innerHTML = "<table cellspacing='0' cellpadding='0' border='0' width='100%'><tr valign='middle'><td width='22' height='22' style='text-indent:2;' class='titlebar'></td><td class='titlebar'>" + prompttitle + "</td></tr></table>"
            document.getElementById('prompt').innerHTML = document.getElementById('prompt').innerHTML + "<table cellspacing='0' cellpadding='0' border='0' width='100%' class='promptbox'><tr><td>" + message + "</td></tr><tr><td><input type='text' id='promptbox' onblur='this.focus()' class='promptbox'></td></tr><tr><td align='right'><br><input type='button' class='prompt' value='OK' onMouseOver='this.style.border=\"1 outset #dddddd\"' onMouseOut='this.style.border=\"1 solid transparent\"' onClick='" + sendto + "(document.getElementById(\"promptbox\").value); document.getElementsByTagName(\"body\")[0].removeChild(document.getElementById(\"prompt\"))'> <input type='button' class='prompt' value='Cancel' onMouseOver='this.style.border=\"1 outset transparent\"' onMouseOut='this.style.border=\"1 solid transparent\"' onClick='" + sendto + "(\"\"); document.getElementsByTagName(\"body\")[0].removeChild(document.getElementById(\"prompt\"))'></td></tr></table>"
            document.getElementById("promptbox").focus()
        }

        function save1() {
            this.document.FrmCR.hold_variable.value = 100;
            prompt2('btn1p.gif', 'Hold Reason', 'Please enter your reason to hold Cost items', 'myfunction');
        }

        function save2() {
            this.document.FrmCR.hold_variable.value = 100;
            prompt3('btn1p.gif', 'Hold Reason', 'Please enter your reason to hold Cost items', 'myfunction');
        }

        function myfunction(value) {
            if (value.length <= 0) {
                alert("Please enter Hold Reason or else the form will not submit!");
            } else {
                //document.getElementById('output').innerHTML="<b>"+value+"</b>";
                this.document.FrmCR.reason.value = value;
                this.document.FrmCR.submit();
            }
        }

        function checkUncheckAll(theElement) {
            var theForm = theElement.form, z = 0;
            for (z = 0; z < theForm.length; z++) {
                if (theForm[z].type == 'checkbox' && theForm[z].name != 'checkall' && theForm[z].id == 'checkbox') {
                    theForm[z].checked = theElement.checked;
                }
            }
        }

        var ColHeadFixer = {	// Author: Kavis Yiu @ kkwyiu@pccwglobal.com
            $table: null,		// the jQuery object of target table
            offset: null,		// the table original offset = {top: ?, left: ?}
            margin: [0, 0],		// the table original margin = [top, left]
            timer: null,		// timer use to resize the fixed table
            pivotIndex: 1,		// the number of freezed column
            $fixCorner: null,	// the jQuery object of fixed corner
            $fixColumn: null,	// the jQuery object of fixed column
            $fixHeader: null,	// the jQuery object of fixed header
            createFixCorner: function ($tr) {
                $tr = ColHeadFixer.$fixColumn.find("tr").first().clone();

                // re-freeze the column
                $tr.children().click(function () {
                    ColHeadFixer.createFixPanels($(this).index() + 1);
                });

                // display the fixed corner
                this.$table.before(
                    this.$fixCorner = $('<table id="fixCorner" class="fixTable" style="background-color:' + ColHeadFixer.$fixHeader.css("background-color") + '" border="0" cellpadding="0" cellspacing="1"></table>').append($tr)
                );

                // bind scroll handler
                $(document).scroll(function () {
                    if (ColHeadFixer.$fixCorner) {
                        ColHeadFixer.$fixCorner.css({// update the freezed header, corner, column position
                            left: ColHeadFixer.$fixColumn.css("left", ($(this).scrollLeft() > ColHeadFixer.offset.left) ? ($(this).scrollLeft() - ColHeadFixer.margin[1]) + "px" : "auto").css("left"),
                            top: ($(this).scrollTop() > ColHeadFixer.offset.top ? $(this).scrollTop() + "px" : "auto"),
                            marginTop: ($(this).scrollTop() > ColHeadFixer.offset.top ? 0 : ColHeadFixer.margin[0])
                        });
                    }
                }).scroll();
            },
            createFixColumn: function () {
                // create a new fixed column
                this.$fixColumn = $('<table id="fixColumn" class="fixTable" border="0" cellpadding="0" cellspacing="1"></table>');

                // set the width & height of each cells
                this.$table.find("tr").each(function (n, v, $tr, $td) {
                    $tr = $('<tr style="height:' + $(v).height() + 'px"></tr>');
                    $td = $(v).children(":lt(" + ColHeadFixer.pivotIndex + ")");

                    $td.clone().each(function (i, e) {
                        ColHeadFixer.$fixColumn.append($tr.addClass($(v).attr("class")).append(!n ? $(e).css("width", $($td.get(i)).width() + "px") : $(e)));
                    });
                });

                // bind the check box handler
                this.$fixColumn.find("input").click(function () {
                    if ($(this).prop("checked")) {
                        $(ColHeadFixer.$table.find("input").get($(this).parentsUntil("tr").parent().index() - 1)).prop("checked", true);
                    } else {
                        $(ColHeadFixer.$table.find("input").get($(this).parentsUntil("tr").parent().index() - 1)).removeProp("checked");
                    }
                });

                // display the fixed column
                this.$table.before(this.$fixColumn);
            },
            createFixHeader: function ($tr, $header, $td, trHeight) {
                $tr = this.$table.find("tr").first();
                $header = $tr.clone();
                $td = $tr.children();
                trHeight = $tr.height();

                // set the width & height of each cells
                $header.children().each(function (i, v) {
                    $(v).css({width: $($td.get(i)).width() + "px", height: trHeight + "px"});
                }).click(function () {
                    ColHeadFixer.createFixPanels($(this).index() + 1);
                });

                // display the fixed header
                this.$table.before(
                    this.$fixHeader = $('<table id="fixHeader" class="fixTable" style="width:' + $tr.width() + 'px" border="0" cellpadding="0" cellspacing="1"></table>').append($header)
                );
            },
            removeFixPanels: function () {
                if (this.$fixHeader) {
                    this.$fixHeader.remove();
                    this.$fixHeader = null;
                }

                if (this.$fixColumn) {
                    this.$fixColumn.remove();
                    this.$fixColumn = null;
                }

                if (this.$fixCorner) {
                    this.$fixCorner.remove();
                    this.$fixCorner = null;
                }
            },
            createFixPanels: function (pivotIndex) {
                if (pivotIndex) {
                    if (this.$table.find("tr").first().children().length < pivotIndex) {
                        console.log("Pivot position invalid");
                        return;
                    }

                    this.pivotIndex = (pivotIndex < 5 ? 5 : pivotIndex);
                }

                this.removeFixPanels();

                this.createFixHeader();

                this.createFixColumn();

                this.createFixCorner();
            },
            init: function (id, pivotIndex, $tr, styleString) {
                this.$table = $("#" + id);

                // check empty table
                $tr = this.$table.find("tr");
                if ($tr.length < 2) {
                    console.log("Empty table");
                    return;
                }

                // set the freezed header & column offset
                this.offset = $tr.first().offset();

                // set the margin of the fixed tables
                this.margin = [parseInt(this.$table.css("margin-top")), parseInt(this.$table.css("margin-left"))];

                // add style
                styleString = '#fixHeader{margin:' + this.margin[0] + 'px 0 0 ' + this.margin[1] + 'px;background-color:#fff;position:absolute;z-index:7}';
                styleString += '#fixColumn{margin:' + this.margin[0] + 'px 0 0 ' + this.margin[1] + 'px;background-color:#ccc;position:absolute;z-index:8}';
                styleString += '#fixCorner{margin:' + this.margin[0] + 'px 0 0 ' + this.margin[1] + 'px;position:absolute;z-index:9}';
                $("head").append($('<style></style>').append(styleString));

                // create fixed tables
                this.createFixPanels(pivotIndex);

                // bind scroll handler
                $(document).scroll(function () {
                    if (ColHeadFixer.$fixHeader) {
                        ColHeadFixer.$fixHeader.css((
                            ($(this).scrollTop() > ColHeadFixer.offset.top) ? {
                                marginTop: 0,
                                top: $(this).scrollTop() + "px"
                            } : {marginTop: ColHeadFixer.margin[0], top: "auto"}
                        ));
                    }
                }).scroll();

                // bind resize handler
                $(window).resize(function () {
                    clearTimeout(ColHeadFixer.timer);

                    if (ColHeadFixer.$fixCorner) {
                        ColHeadFixer.timer = setTimeout(function () {
                            ColHeadFixer.createFixPanels();
                        }, 100);
                    }
                });
            },
            freezableHandler: function () {
                if ($(this).prop("checked")) {
                    if (ColHeadFixer.$table) {
                        ColHeadFixer.createFixPanels();
                    } else {
                        ColHeadFixer.init($(this).attr("name"), parseInt($(this).attr("alt")) || 1);
                    }
                } else {
                    ColHeadFixer.removeFixPanels();
                }
            }
        }
        $(function () {
            $("#freeze").click(ColHeadFixer.freezableHandler);
        });
    </script>
</head>
<BODY TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<div style="font-size:14px">Enable freeze columns <input type="checkbox" id="freeze" name="myTable" alt="5"/></div>
<form enctype="multipart/form-data" name="FrmCR" method="post" action="c_receiving_1.php">
    <input type="checkbox" name="Auto Select" onclick="checkUncheckAll(this);"/>Auto Select
    <input type="button" value="Confirm" onClick='javascript:save();'>
    <input type="button" value="Hold" onClick='javascript:save1();'>
    <input type=reset value="Reset">
    <?php
    //My Action
    $my_action = array_key_exists('my_action', $_POST) ? $_POST["my_action"] : "";
    $go_action = array_key_exists('go_action', $_POST) ? $_POST["go_action"] : "";

    $cost_type = array_key_exists('CostType', $_POST) ? $_POST["CostType"] : "";
    $vendor_type = array_key_exists('vendor_type', $_POST) ? $_POST["vendor_type"] : "";
    $sr_no = array_key_exists('sr_no', $_POST) ? $_POST["sr_no"] : "";
	$usn = array_key_exists('usn', $_POST) ? $_POST["usn"] : "";
    $po_no = array_key_exists('po_no', $_POST) ? $_POST["po_no"] : "";
    $vendor_code = array_key_exists('vendor_code', $_POST) ? $_POST["vendor_code"] : "";
    $cost_item_id = array_key_exists('cost_item_id', $_POST) ? $_POST["cost_item_id"] : "";
    $project_no = array_key_exists('project_no', $_POST) ? $_POST["project_no"] : "";
    $supplier_circuit_id = array_key_exists('supplier_circuit_id', $_POST) ? $_POST["supplier_circuit_id"] : "";
    $wo_num = array_key_exists('wo_num', $_POST) ? $_POST["wo_num"] : "";
    $CostCat = array_key_exists('CostCat', $_POST) ? $_POST["CostCat"] : "";
    $CostSubcat = array_key_exists('CostSubcat', $_POST) ? $_POST["CostSubcat"] : "";
    $signed_co = array_key_exists('signed_co', $_POST) ? $_POST["signed_co"] : "";

    $receiving_status = array_key_exists('receiving_status', $_POST) ? $_POST["receiving_status"] : "";
    $vendor_vertifier = array_key_exists('vendor_vertifier', $_POST) ? $_POST['vendor_vertifier'] : "";

    //$vendor_code = substr($vendor_code, strlen($vendor_code) - 6, strlen($vendor_code));

    //if ($vendor_type == 1) { $vendor_type = "EXTERNAL";}
    //if ($vendor_type == 2) { $vendor_type = "REACH";}
    //if ($vendor_type == 3) { $vendor_type = "GROUP";}

    $sql = "SELECT CodeValue as value, Description as name FROM tblGenericCode WHERE CodeType = 'VendorType' ORDER BY Sequence";
    $result1 = mysqli_query($insightDBConn, $sql);
    $code_index = 1;

    while ($DBTrow1 = mysqli_fetch_row($result1)) {
        $value = $DBTrow1[0] ?? '';
        $Description = $DBTrow1[1] ?? '';
        if ($vendor_type == $code_index) {
            $vendor_type = $value;
        }
        $code_index = $code_index + 1;
    }

    if ($vendor_type == 10) {
        $vendor_type = "";
    }
    $query = '';
    // go action
    if ($go_action == 300) {
        $query = "SELECT tblPCCostItem.ID, tblPCReceipts.ID, tblPCReceipts.ConfirmFlag, tblPCCostItem.VendorCode, tblPCCostItem.Description, 
			tblPCCostItem.SRNum, tblPCCostItem.ProjectNum, tblPCReceipts.DateFrom, tblPCReceipts.DateTo, tblPCReceipts.ReceiveQty, 
			tblPCCostItem.UnitCost, tblPCReceipts.HoldReason, tblPCCostItem.Currency, tblPCCostItem.BillingPeriod, tblPCCostItem.PONum, 
			tblPCCostItem.VendorCircuitID, tblPCCostItem.StartDate, tblPCCostItem.EndDate, tblPCCostItem.TermDate, tblPCCostItem.UniversalServiceNumber
			FROM tblPCReceipts, tblPCCostItem where tblPCReceipts.CostItemID = tblPCCostItem.ID and tblPCReceipts.ConfirmFlag != 1
			and tblPCReceipts.DateFrom >= '2009-11-01' and (tblPCReceipts.DateFrom <= tblPCCostItem.TermDate or tblPCCostItem.TermDate is null)";
    }

    //my action
    if ($my_action == 200) {
        $query = "SELECT tblPCCostItem.ID, tblPCReceipts.ID, tblPCReceipts.ConfirmFlag, tblPCCostItem.VendorCode, tblPCCostItem.Description, 
			tblPCCostItem.SRNum, tblPCCostItem.ProjectNum, tblPCReceipts.DateFrom, tblPCReceipts.DateTo, tblPCReceipts.ReceiveQty, 
			tblPCCostItem.UnitCost, tblPCReceipts.HoldReason, tblPCCostItem.Currency, tblPCCostItem.BillingPeriod, tblPCCostItem.PONum, 
			tblPCCostItem.VendorCircuitID, tblPCCostItem.StartDate, tblPCCostItem.EndDate, tblPCCostItem.TermDate, tblPCCostItem.UniversalServiceNumber
			FROM tblPCReceipts, tblPCCostItem, tblVendor where  tblPCReceipts.CostItemID = tblPCCostItem.ID and tblPCReceipts.ConfirmFlag != 1 
			and tblPCReceipts.DateFrom >= '2009-11-01' and (tblPCReceipts.DateFrom <=  tblPCCostItem.TermDate or tblPCCostItem.TermDate is null ) 
			and tblPCCostItem.VendorCode=tblVendor.EpicorCode and tblVendor.Verifier = '$PHP_AUTH_USER'";
    }

    $check = 'checkbox';
    $button = 'Submit';
    $radio = 'radio';


    //sorting feature condition
    if (isset($ORDERField)) {
        $ORDERField = " tblPCReceipts.ConfirmFlag desc , tblCOS_Termination.FormStatus asc, tblSaleStatus.StatusName asc, tblPCReceipts.DateFrom asc , tblPCReceipts.DateTo asc";
    }
    //if (!$ORDER) $ORDER = "ASC";
    //cost_type
    if ($cost_type == '' || $cost_type == 'All') {
        //$query = $query."and  ID is not null";
    } else if ($cost_type == 'COS%') {
        $query = $query . "  and  tblPCCostItem.CostType like 'Cos%'  ";
    } else if ($cost_type == 'NET%') {
        $query = $query . "  and (tblPCCostItem.CostType like 'Net%' OR tblPCCostItem.CostType IN ('CC','MOBILITY','MP','SECURITY')) ";
    } else {
        $query = $query . "  and  tblPCCostItem.CostType = '" . $cost_type . "'";
    }

    //cost cat **
    if ($CostCat == '') {
        //$query = $query."and  tblPCCostItem.ID is not null";
    } else {
        $query = $query . "  and  tblPCCostItem.CostCat = '" . $CostCat . "'";
    }

    //cost sub cat **
    if ($CostSubcat == '') {
        //$query = $query."and  tblPCCostItem.ID is not null";
    } else {
        $query = $query . "  and  tblPCCostItem.CostSubcat = '" . $CostSubcat . "'";
    }

    //signed co **
    if ($signed_co == '') {
        //$query = $query."and  tblPCCostItem.ID is not null";
    } else {
        $query = $query . "  and  tblPCCostItem.SignedCo = '" . $signed_co . "'";
    }

    //vendor_type
    if ($vendor_type == '' || $vendor_type == 'All') {
        //$query = $query." and  ID is not null";
    } else {
        $query = $query . " and tblPCCostItem.VendorType = '" . $vendor_type . "'";
    }

    //SR NO
    if ($sr_no == '') {
        //$query = $query." and  ID is not null";
    } else {
        $query = $query . " and tblPCCostItem.SRNum = '" . $sr_no . "'";
    }

    //USN
    if ($usn == '') {
    } else {
        $query = $query . " and tblPCCostItem.UniversalServiceNumber = '" . $usn . "'";
    }

    //PO Number
    if ($po_no == '') {
        //$query = $query." and  ID is not null";
    } else {
        $query = $query . "  and tblPCCostItem.PONum = '" . $po_no . "'";
    }

    //Vendor Code
    if ($vendor_code == '') {
        //$query = $query." and  ID is not null";
    } else {
        $query = $query . "  and tblPCCostItem.VendorCode = '" . $vendor_code . "'";
    }

    //cost item id
    if ($cost_item_id == '') {
        //$query = $query." and  ID is not null";
    } else {
        if (substr($cost_item_id, 0, 2) == 'CI') {
            $cost_item_id = substr($cost_item_id, 2);
        } else {
            $cost_item_id = $cost_item_id;
        }
        $query = $query . "  and  tblPCCostItem.ID = '" . $cost_item_id . "'";
    }

    //project no
    if ($project_no == '') {
        //$query = $query." and  ID is not null";
    } else {
        $query = $query . "  and  tblPCCostItem.ProjectNum = '" . $project_no . "'";
    }

    //supplier_circuit_id
    if ($supplier_circuit_id == '') {
        //$query = $query." and  ID is not null ";
    } else {
        $query = $query . "  and  tblPCCostItem.VendorCircuitID = '" . $supplier_circuit_id . "' ";
    }

    //receiving status
    if ($receiving_status == '') {
        //$query = $query." and  ID is not null ";
    } else {
        $query = $query . "  and  tblPCReceipts.ConfirmFlag = '" . $receiving_status . "' ";
    }

    //vendor verifier
    //if ($vendor_vertifier == '') {
    //	$query = $query." and  ID is not null ";
    //} else {
    //	$query = $query."  and  c.Verifier = '".$vendor_vertifier."' ";
    //}

    //WO Num
    if ($wo_num == '') {
        //$query = $query." and  tblPCCostItem.ID is not null ORDER BY $ORDERField $ORDER";
        $query = $query . " and  tblPCCostItem.ID is not null order by tblPCCostItem.ID, tblPCReceipts.ID asc ";
    } else {
        //$query = $query."  and  tblPCCostItem.WONum = '".$wo_num."' ORDER BY $ORDERField $ORDER";
        $query = $query . "  and  tblPCCostItem.WONum = '" . $wo_num . "' order by tblPCCostItem.ID, tblPCReceipts.ID asc";
    }

    //echo $query;

    $query .= ' limit 1001';

    $result = mysqli_query($insightDBConn, $query);

    $prop_counter = 1;
    $submit_prop = "";

    $batch_id = "";

    $w = 1;

    $rowCnt = mysqli_num_rows($result);
    ?>
    <?php if ($rowCnt > 1000): ?>
        <span style="padding-left: 20px; color: red;">Only first 1000 records are returned. Please refine your search criteria.</span>
    <?php endif; ?>
    <TABLE width="2000" border=0 cellpadding="0" cellspacing="1" class="table" id="myTable">
        <TR class='THeader'>
            <TD height="5" align="left" valign="top">
                <div align="center">&nbsp;</div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'> ID</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center"><span class="style1"><font size='1'>Status</font></span></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Cost Item ID</font></div>
            </TD>
            <TD align="center" valign="top"><font size='1'>PONum</font></TD>
            <TD align="left" valign="top"><font size='1'>Vendor&nbsp;Name</font></TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>SR Number</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Service ID</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>SR Status</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>SR Date</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>STM<br>Status</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Target term.<br>Date</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Project Number </font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Prov.<br>In </font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Project<br>Manager </font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Receiving<br>Period Fm</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Receiving<br>Period To </font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Vendor Billing Start Date</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Vendor Billing Stop Date</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Cost Item term. date</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Received Qty</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Description</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Vendor Circuit ID</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Monthly&nbsp;Cost</font></div>
            </TD>
            <TD align="left" valign="top">
                <div align="center" class="style1"><font size='1'>Hold Reason</font></div>
            </TD>
        </TR>
        <?php

        for ($t = 1; $t <= min($rowCnt, 1000); $t++) {
            $DBTrow = mysqli_fetch_row($result);

            $ID = $DBTrow[0] ?? '';
            $Received_ID = $DBTrow[1] ?? '';
            $ConfirmFlag = $DBTrow[2] ?? '';
            $VendorCode = $DBTrow[3] ?? '';
            $Description = $DBTrow[4] ?? '';
            $SRNum = $DBTrow[5] ?? '';
            $ProjectNum = $DBTrow[6] ?? '';
            $DateFrom = $DBTrow[7] ?? '';
            $DateTo = $DBTrow[8] ?? '';
            $ReceiveQty = $DBTrow[9] ?? '';
            $UnitCost = $DBTrow[10];
            $HoldReason = $DBTrow[11];
            $Currency = $DBTrow[12];
            $BillingPeriod = $DBTrow[13];
            $PONum = $DBTrow[14];
            $VendorCircuitID = $DBTrow[15];
            $StartDate = $DBTrow[16];
            $EndDate = $DBTrow[17];
            //$StatusName = $DBTrow[18];
            //$Form_status = $DBTrow[19];
            $TermDate = $DBTrow[18];
			$USN = $DBTrow[19];

            //echo $StartDate." ".$EndDate."<br>";

            if (date('M') == "Jan") {
                $a = 1;
            }
            if (date('M') == "Feb") {
                $a = 2;
            }
            if (date('M') == "Mar") {
                $a = 3;
            }
            if (date('M') == "Apr") {
                $a = 4;
            }
            if (date('M') == "May") {
                $a = 5;
            }
            if (date('M') == "Jun") {
                $a = 6;
            }
            if (date('M') == "Jul") {
                $a = 7;
            }
            if (date('M') == "Aug") {
                $a = 8;
            }
            if (date('M') == "Sep") {
                $a = 9;
            }
            if (date('M') == "Oct") {
                $a = 10;
            }
            if (date('M') == "Nov") {
                $a = 11;
            }
            if (date('M') == "Dec") {
                $a = 12;
            }

            $b = $BillingPeriod + $a;

            //echo date('Y')." ".$DateFrom_year." ".$b." ".$DateFrom_month."<br>";

            //check whether the voucher has been downloaded

            if (strlen((string)$ID) == 1) {
                $Prev = "CI0000000";
            }
            if (strlen((string)$ID) == 2) {
                $Prev = "CI000000";
            }
            if (strlen((string)$ID) == 3) {
                $Prev = "CI00000";
            }
            if (strlen((string)$ID) == 4) {
                $Prev = "CI0000";
            }
            if (strlen((string)$ID) == 5) {
                $Prev = "CI000";
            }
            if (strlen((string)$ID) == 6) {
                $Prev = "CI00";
            }
            if (strlen((string)$ID) == 7) {
                $Prev = "CI0";
            }
            if (strlen((string)$ID) == 8) {
                $Prev = "CI";
            }

            if (strlen((string)$SRNum) == 1) {
                $Prev_sr = "SR00000";
            }
            if (strlen((string)$SRNum) == 2) {
                $Prev_sr = "SR0000";
            }
            if (strlen((string)$SRNum) == 3) {
                $Prev_sr = "SR000";
            }
            if (strlen((string)$SRNum) == 4) {
                $Prev_sr = "SR00";
            }
            if (strlen((string)$SRNum) == 5) {
                $Prev_sr = "SR0";
            }
            if (strlen((string)$SRNum) == 6) {
                $Prev_sr = "SR";
            }
            if ($SRNum <= 0 || $SRNum == '') {
                $Prev_sr = '';
                $SRNum = '';
            }

            //SR Status
            $SQL_co = "select StatusName from tblSaleStatus where ID = (select saleStatusID from tblSale where ID = '$SRNum') ";
            $DBT1_status = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $StatusName = $DBTrow_status[0] ?? '';
            //echo $StatusName;

            //SR Date
            $SQL_co = "select TermD from tblSale where ID = '$SRNum' ";
            $DBT1_status = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $SR_Date = $DBTrow_status[0] ?? '';

            //STM Status
            $SQL_co = "SELECT StatusName FROM `tblAppStatus` where ID = (Select FormStatus from tblCOS_Termination where SalesID = '$SRNum' and FormStatus != 'C' limit 1)";

            $DBT1_status = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_status = mysqli_fetch_row($DBT1_status);
            $STM_FLAG = $DBTrow_status[0] ?? '';

            if ($STM_FLAG == 'Awaiting Approval') {
                $STM_FLAG = 'Submitted';
            }
            //cut off date for STM Flag
            $SQL_co = "select OldCutOffDate from tblCOS_Termination where salesID = '$SRNum' ";
            $DBT1_OldCutOffDate = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_OldCutOffDate = mysqli_fetch_row($DBT1_OldCutOffDate);
            $OldCutOffDate = $DBTrow_OldCutOffDate[0] ?? '';

            //Provisioning In from SR

            $SQL_co = " SELECT CentreName FROM tblProvisioningCtr where Active=1 and ID = (select ImplAt from tblSale where ID = '$SRNum')";
            $DBT1_provin = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_provin = mysqli_fetch_row($DBT1_provin);
            $provin = $DBTrow_provin[0] ?? '';

            //echo $provin."<br>";

            //Project Manager from SR

            $SQL_co = "SELECT StaffNameFirst, StaffNameLast, StaffNickname FROM tblStaffInfo WHERE LoginName = (select Engineer from tblSale where ID = '$SRNum')";
            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
            $first_name = $DBTrow_signedco[0] ?? '';
            $second_name = $DBTrow_signedco[1] ?? '';
            $nick_name = $DBTrow_signedco[2] ?? '';

            $ProjectManager = $second_name . " " . $first_name . " " . $nick_name;
            //echo $SQL_co."<br>";
            //echo $ProjectManager."<br>";

            // Vendor Name
            $SQL_co = "select CoName  FROM tblVendor where EpicorCode  = '$VendorCode' ";
            $DBT1_coname = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_max_bpmt = mysqli_fetch_row($DBT1_coname);
            $co_name = $DBTrow_max_bpmt[0] ?? '';

            //echo substr( $CostType, 0, 3)."  ".$UOM."<BR>";

            //CostType Description
            $SQL_co = "select description from tblGenericCode where CodeValue = '$cost_type' and CodeType = 'CostType'";
            $DBT1 = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_type = mysqli_fetch_row($DBT1);
            $description = $DBTrow_type[0] ?? '';
            $CostType = $description;

            //echo $SQL_co;

            //CostCategory Description
            $SQL_co = "select description from tblGenericCode where CodeValue = '$CostCat' and CodeType = 'CostCat'";
            $DBT1 = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow = mysqli_fetch_row($DBT1);
            $description = $DBTrow[0] ?? '';
            $CostCat = $description;

            //Billing Period
            $SQL_co = "SELECT description FROM tblGenericCode WHERE CodeType = 'BillPeriod' and CodeValue = '$BillingPeriod'";
            $DBT1_bill = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_bill = mysqli_fetch_row($DBT1_bill);
            $BillingPeriod = $DBTrow_bill[0] ?? '';

            //signed co
            $SQL_co = "select CoName from tblRegisteredCo where Active_Purchase=1 and ID = '$signed_co' ";
            $DBT1_signedco = mysqli_query($insightDBConn, $SQL_co);
            $DBTrow_signedco = mysqli_fetch_row($DBT1_signedco);
            $SignedCo = $DBTrow_signedco[0] ?? '';

            if ($ConfirmFlag == 0) {
                $ConfirmFlag = 'New';
            };
            if ($ConfirmFlag == 1) {
                $ConfirmFlag = 'Confirm';
            };
            if ($ConfirmFlag == 2) {
                $ConfirmFlag = 'Hold';
            };

            if ($EndDate == '0000-00-00') {
                $EndDate = '';
            }

            if ($StartDate == '0000-00-00') {
                $StartDate = '';
            }

            if ($OldCutOffDate == '0000-00-00') {
                $OldCutOffDate = '';
            }

            if ($SR_Date == '0000-00-00') {
                $SR_Date = '';
            }

            if ($OldCutOffDate <> '') {
                $OldCutOffDate_day = str_replace('"', '', date("d", strtotime($OldCutOffDate)));
                $OldCutOffDate_month = str_replace('"', '', date("M", strtotime($OldCutOffDate)));
                $OldCutOffDate_year = str_replace('"', '', date("y", strtotime($OldCutOffDate)));
                $OldCutOffDate = $OldCutOffDate_day . "-" . $OldCutOffDate_month . "-" . "20" . $OldCutOffDate_year;
            }
            if ($StartDate <> '') {
                $StartDate_day = str_replace('"', '', date("d", strtotime($StartDate)));
                $StartDate_month = str_replace('"', '', date("M", strtotime($StartDate)));
                $StartDate_year = str_replace('"', '', date("y", strtotime($StartDate)));
                $StartDate = $StartDate_day . "-" . $StartDate_month . "-" . "20" . $StartDate_year;
            }
            if ($EndDate <> '') {
                $EndDate_day = str_replace('"', '', date("d", strtotime($EndDate)));
                $EndDate_month = str_replace('"', '', date("M", strtotime($EndDate)));
                $EndDate_year = str_replace('"', '', date("y", strtotime($EndDate)));
                $EndDate = $EndDate_day . "-" . $EndDate_month . "-" . "20" . $EndDate_year;
            }
            if ($DateTo <> '') {
                $DateTo_day = str_replace('"', '', date("d", strtotime($DateTo)));
                $DateTo_month = str_replace('"', '', date("M", strtotime($DateTo)));
                $DateTo_year = str_replace('"', '', date("y", strtotime($DateTo)));
                $DateTo = $DateTo_day . "-" . $DateTo_month . "-" . "20" . $DateTo_year;
            }
            if ($DateFrom <> '') {
                $DateFrom_day = str_replace('"', '', date("d", strtotime($DateFrom)));
                $DateFrom_month = str_replace('"', '', date("M", strtotime($DateFrom)));
                $DateFrom_year = str_replace('"', '', date("y", strtotime($DateFrom)));
                $DateFrom = $DateFrom_day . "-" . $DateFrom_month . "-" . "20" . $DateFrom_year;
            }
            if ($TermDate <> '') {
                $TermDate_day = str_replace('"', '', date("d", strtotime($TermDate)));
                $TermDate_month = str_replace('"', '', date("M", strtotime($TermDate)));
                $TermDate_year = str_replace('"', '', date("y", strtotime($TermDate)));
                $TermDate = $TermDate_day . "-" . $TermDate_month . "-" . "20" . $TermDate_year;
            }
            if ($SR_Date <> '') {
                $SR_Date_day = str_replace('"', '', date("d", strtotime($SR_Date)));
                $SR_Date_month = str_replace('"', '', date("M", strtotime($SR_Date)));
                $SR_Date_year = str_replace('"', '', date("y", strtotime($SR_Date)));
                $SR_Date = $SR_Date_day . "-" . $SR_Date_month . "-" . "20" . $SR_Date_year;
            }

            $receiving_period = $DateFrom . " to " . $DateTo;

            if ($DateFrom == '0000-00-00' || $DateFrom == '') {
                $receiving_period = '';
                $DateFrom == '';
            }

            if ($DateTo == '0000-00-00' || $DateTo == '') {
                $receiving_period = '';
                $DateTo == '';
            }

            if ($DateFrom_month == "Jan") {
                $DateFrom_month = 1;
            }
            if ($DateFrom_month == "Feb") {
                $DateFrom_month = 2;
            }
            if ($DateFrom_month == "Mar") {
                $DateFrom_month = 3;
            }
            if ($DateFrom_month == "Apr") {
                $DateFrom_month = 4;
            }
            if ($DateFrom_month == "May") {
                $DateFrom_month = 5;
            }
            if ($DateFrom_month == "Jun") {
                $DateFrom_month = 6;
            }
            if ($DateFrom_month == "Jul") {
                $DateFrom_month = 7;
            }
            if ($DateFrom_month == "Aug") {
                $DateFrom_month = 8;
            }
            if ($DateFrom_month == "Sep") {
                $DateFrom_month = 9;
            }
            if ($DateFrom_month == "Oct") {
                $DateFrom_month = 10;
            }
            if ($DateFrom_month == "Nov") {
                $DateFrom_month = 11;
            }
            if ($DateFrom_month == "Dec") {
                $DateFrom_month = 12;
            }

            //echo date('Y')." ".$DateFrom_year." ".$b."  ".$DateFrom_month."<br>";

            if (($w % 2) == 0) {
                $format = 'TEven';
            } else {
                $format = 'TOdd';
            }

            $fontClass = '';
            if ($StatusName != 'Operation' and $SRNum != '') {
                $fontClass = 'red';
            }

            //echo date('Y')." ".$DateFrom_year." ".$b."  ".$DateFrom_month."<br>";

            if ((date('Y') == "20" . $DateFrom_year && $b >= $DateFrom_month) || date('Y') > "20" . $DateFrom_year) {
                $batch_id = $batch_id . " " . $Received_ID;

                if ($StatusName == 'Terminated') {
                    $STM_FLAG = '';
                    $OldCutOffDate = '';
                }

                $checkbox_variable = "list_" . $Received_ID;

                //10011
                $sql_approver1 = "select  tblSaleStatus.StatusName from tblSale, tblSaleStatus, tblPCCostItem where tblSale.ID = tblPCCostItem.SRNum 
		and tblSaleStatus.ID = tblSale.saleStatusID and tblPCCostItem.SRNum = '$SRNum'";
                $DBT1 = mysqli_query($insightDBConn, $sql_approver1);
                $DBTrow = mysqli_fetch_row($DBT1);
                $StatusName = $DBTrow[0] ?? "";
                //10011
                ?>
                <tr class="<?php echo $format ?>">

                    <td width="10"><font size='1'>&nbsp;<input type="checkbox" name="checkboxlist[]"
                                                               value="<?php echo $Received_ID ?>"
                                                               id="<?php echo ($StatusName != 'Operation' and $SRNum != '') ? "radio" : "checkbox"; ?>"></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $Received_ID ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ConfirmFlag ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <a href="CostRequest_view.php?id=<?php echo $ID ?>"
                               target="_blank"><?php echo $Prev . $ID ?></a></font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $PONum ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $co_name ?></font>
                    </td>
                    <?php //New link need to test /sales8/sas/salesBusiness/BusDevelop/Sales/salesDetails.php ?>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <a href="
				<?php // need to test new link
                            echo "/sales8/sas/salesBusiness/BusDevelop/Sales/salesDetails.php"
                            ?>?ID=<?php echo $SRNum ?>&Act=view" target="_blank">
                                <?php echo $Prev_sr . $SRNum ?></a></font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $USN ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $StatusName ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $SR_Date ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $STM_FLAG ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $OldCutOffDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ProjectNum ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $provin ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ProjectManager ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $DateFrom ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $DateTo ?>
                            <div align="right"></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $StartDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $EndDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $TermDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <div align="right"><?php echo number_format($ReceiveQty, 4) ?></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo substr($Description, 0, 40) ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $VendorCircuitID ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <div align="right"><?php echo $Currency . "  " . number_format($UnitCost, 4) ?></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $HoldReason ?></font>
                    </td>
                </tr>
                <?php
                if ($StatusName != 'Operation') {
                    echo "</font>";
                }

                $prop_counter = $prop_counter + 1;
                $w = $w + 1;
            }

            //echo (date('Y') + 1)." ".$DateFrom_year." ".$b."  ".$DateFrom_month."<br>";
            if ((date('Y') + 1 == "20" . $DateFrom_year) && ($b - 12 >= $DateFrom_month)) {
                $batch_id = $batch_id . " " . $Received_ID;

                if ($StatusName == 'Terminated') {
                    $STM_FLAG = '';
                    $OldCutOffDate = '';
                }
                ?>
                <tr class="<?php echo $format ?>">
                    <td width="10"><font size='1'>&nbsp;<input type="checkbox"
                                <?php //Revise the following name from $Received_ID to checkboxlist[] and the ?>
                                                               name="checkboxlist[]" value="<?php echo $Received_ID ?>"
                                                               id="<?php echo ($StatusName != 'Operation' and $SRNum != '') ? "radio" : "checkbox"; ?>"></font>
                    </td>

                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $Received_ID ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ConfirmFlag ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <a href="CostRequest_view.php?id=<?php echo $ID ?>"
                               target="_blank"><?php echo $Prev . $ID ?></a></font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $PONum ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $co_name ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <a href="
				<?php // need to test new link
                            echo "/sales8/sas/salesBusiness/BusDevelop/Sales/salesDetails.php"
                            ?>?ID=<?php echo $SRNum ?>&Act=view"
                               target="_blank"><?php echo $Prev_sr . $SRNum ?></a></font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $USN ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $StatusName ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $SR_Date ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $STM_FLAG ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $OldCutOffDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ProjectNum ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $provin ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $ProjectManager ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $DateFrom ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $DateTo ?>
                            <div align="right"></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $StartDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $EndDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $TermDate ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <div align="right"><?php echo number_format($ReceiveQty, 4) ?></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo substr($Description, 0, 40) ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $VendorCircuitID ?></font>
                    </td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?>
                            <div align="right"><?php echo $Currency . "  " . number_format($UnitCost, 4) ?></div>
                        </font></td>
                    <td>
                        <font size='1'>&nbsp;<?php if ($StatusName != 'Operation' and $SRNum != '') echo "<font color='red'>"; ?><?php echo $HoldReason ?></font>
                    </td>
                </tr>
                <?php
                $prop_counter = $prop_counter + 1;
                $w = $w + 1;
            }
        }

        //echo $batch_id."<br>";
        if ($prop_counter == 1) {
            $submit_prop = 'hidden';
        } else {
            $submit_prop = 'button';
        }
        ?>
        <tr>
            <td colspan="12">
                <div align="left">
                    <input type="checkbox" name="checkall" onclick="checkUncheckAll(this);"/>Auto Select
                    <input type="hidden" name="hold_variable"/>
                    <input type="hidden" name="reason"/>
                    <input type="<?php echo $submit_prop ?>" value="Confirm" onClick='javascript:save();'/>
                    <input type="<?php echo $submit_prop ?>" value="Hold" onClick='javascript:save2();' name="go"/>
                    <input type="reset" value="Reset"/>
                    <input type="hidden" name="batch_received" value="<?php echo $batch_id ?>"/>
                </div>
            </td>
        </tr>
    </table>
</form>
</body>
</html>
