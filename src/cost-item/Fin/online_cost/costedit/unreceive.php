<?php
function unreceive($ID, $TermDate, $InQty)
{
    global $insightDBLink;
    $SQL = "select ID, ReqDetailID, BudgetItemID, SignedCo, PrevID, VendorType, VendorCode, SRNum, ProjectNum, CostType, CostCat, CostSubcat, ReachCost, POFlag, PONum, POLineNum, LISPONum, PODate, VendorContact, ItemCode, Description, UOM, Currency, UnitCost, Quantity, USDAmount, USDMonthlyCost, EvergreenFlag, BillingPeriod, TermNoticeDay, ReadyDate, StartDate, EndDate, PopID, AendAddr, BendAddr, GLCode, CCC, WONum, FirstReceiveQty, TotalReceiveQty, FirstReceiveDate, NextReceiveDate, VendorDocNum, VendorCircuitID, ItemStatus, OccupyFlag, RequestUser, CreateUser, CreateDate, LastUpdUser, LastUpdDate, Nomenclate, PCCWGServiceID
         from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

    $DBT1 = mysqli_query($insightDBLink, $SQL);
    $DBTrow = mysqli_fetch_row($DBT1);
    $ItemCode = $DBTrow[19];
    $UOM = $DBTrow[21];
    $StartDate = $DBTrow[31];
    $ItemStatus = $DBTrow[45];

    if ($InQty == 0) {
        if ($ID == '') {
            $vv = '-1';
            return $vv;
            exit;
        }

        if ($ItemStatus <> 'Active') {
            $vv = '-1';
            return $vv;
            exit;

        }

        $SQL_co = "UPDATE tblPCCostItem SET ItemStatus = 'Ordered', TermDate = null, TotalReceiveQty = null, FirstReceiveQty = null WHERE tblPCCostItem.ID = '$ID'";
        mysqli_query($insightDBLink, $SQL_co);

        $SQL_co_1 = "delete FROM tblPCReceipts WHERE CostItemID ='$ID'";
        mysqli_query($insightDBLink, $SQL_co_1);

        $vv = 1;
        return $vv;
        exit;
    }

    //Cost Term and Old Cost Item
    if ($InQty == 1) {
        if ($ItemCode == 'NRC') {
            $vv = '-1';
            return $vv;
            exit;
        }

        if ($UOM != 'MM') {
            $vv = '-1';
            return $vv;
            exit;
        }

        if ($StartDate > $TermDate && $TermDate != '') {
            $vv = '-1';
            return $vv;
            exit;
        }


        if ($ID == '' || $InQty == '') {
            $vv = '-1';
            return $vv;
            exit;
        }


        $SQL_co = "select ID, ReceiveQty from tblPCReceipts where CostItemID = '$ID' and DateFrom <= '$TermDate' and DateTo >= '$TermDate' ";

        $DBT1 = mysqli_query($insightDBLink, $SQL_co);
        $DBTrow = mysqli_fetch_row($DBT1);
        $exceed_billing_ID_general = $DBTrow[0];
        $ReceiveQty = $DBTrow[1];

        if ($exceed_billing_ID_general <> '') {
            $SQL_co = "delete from tblPCReceipts where CostItemID = '$ID' and  ID > '$exceed_billing_ID_general' ";
            mysqli_query($insightDBLink, $SQL_co);
        }

        if ($exceed_billing_ID_general <> '' && $ReceiveQty <> 0) {

            $SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$ID'";
            $DBT1_StartDate_prev = mysqli_query($insightDBLink, $SQL_co);
            $DBTrow_StartDate_prev = mysqli_fetch_row($DBT1_StartDate_prev);
            $Previous_ID_StartDate = $DBTrow_StartDate_prev[0];

            //echo $SQL_co;
            $Previous_ID_StartDate_day = str_replace('�', '', date(�j�, strtotime($Previous_ID_StartDate)));
            $Previous_ID_StartDate_month = str_replace('�', '', date(�m�, strtotime($Previous_ID_StartDate)));
            $Previous_ID_StartDate_year = str_replace('�', '', date(�Y�, strtotime($Previous_ID_StartDate)));

            $TermDate_day = str_replace('�', '', date(�j�, strtotime($TermDate)));
            $TermDate_month = str_replace('�', '', date(�m�, strtotime($TermDate)));
            $TermDate_year = str_replace('�', '', date(�Y�, strtotime($TermDate)));


            $date1 = mktime(0, 0, 0, $Previous_ID_StartDate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year);
            $date2 = mktime(0, 0, 0, $TermDate_month, $TermDate_day, $TermDate_year);

            $total_month = floor(($date2 - $date1) / 2628000);
            // echo "<br>".$Previous_ID_StartDate." ".$TermDate." ".$date1." ".$date2." ".$total_month;

            $calculate_month = $Previous_ID_StartDate_month + $total_month;

            if ($calculate_month > 12) {
                $calculate_month = $calculate_month - 12;
                $Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
            }


            $date1 = mktime(0, 0, 0, $calculate_month, $Previous_ID_StartDate_day, $Previous_ID_StartDate_year);
            $date2 = mktime(0, 0, 0, $TermDate_month, $TermDate_day, $TermDate_year);
            $dateDiff = $date2 - $date1;
            $fullDays = floor($dateDiff / (60 * 60 * 24));


            if ($calculate_month == '2') {
                $factor = '28';
            } else if ($calculate_month == '4' || $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11') {
                $factor = '30';
            } else {
                $factor = '31';
            }

            $SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$ID' and  ID < '$exceed_billing_ID_general' ";
            $DBT1_last = mysqli_query($insightDBLink, $SQL_co);
            $DBTrow_last = mysqli_fetch_row($DBT1_last);
            $actual_receive_qty = $DBTrow_last[0];

            $Last_term_qty = ($total_month + (($fullDays) / $factor)) - $actual_receive_qty;

            $SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$TermDate' where ID = '$exceed_billing_ID_general'";
            mysqli_query($insightDBLink, $SQL_co);
            $remain_amount = ($total_month + (($fullDays) / $factor));

            $SQL_co = "update tblPCCostItem set TotalReceiveQty  = '$remain_amount', TermDate = '$TermDate' where ID = '$ID'";
            mysqli_query($insightDBLink, $SQL_co);

            //end loop
            $vv = '1';
            return $vv;
            exit;
        }
    } else {
        $vv = '-1';
        return $vv;
        exit;

    }
}
?>