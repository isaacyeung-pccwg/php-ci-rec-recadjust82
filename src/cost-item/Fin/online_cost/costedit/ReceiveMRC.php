<?php

function receiveMRC($ID
    //$service_handover_date,
    //$vendor_start_billing_date,
    //$vendor_stop_billing_date,
    //$vendor_order_ref_no,
    //$vendor_circuit_id,
    //$receipt_date,
    //$PCCWGServiceID,
    //$actual_term_date_old_costitem,
    //$Log_EventType,
    //$Log_Description,
    //$files_name,
    //$files_temp_name

)
{
    global $insightDBLink;

    //echo "<br>".$ID."<br>";
    // required variables
    global $EPI_HOSTNAME, $EPI_USERNAME, $EPI_PASSWORD, $PHP_AUTH_USER;
    //$now=date("Y-m-d H:i:s");
    $now = date("Y-m-d");

    $SQL_vv = "select count(*) from tblPCReceipts WHERE CostItemID ='$ID' and ConfirmFlag = '1' ";

    $DBT1 = mysqli_query($insightDBLink, $SQL_vv);
    $DBTrow = mysqli_fetch_row($DBT1);
    $CI_confirm_month = $DBTrow[0];

    //echo $SQL_vv." ".$CI_confirm_month."<br>";

    $SQL_co_1 = "delete FROM tblPCReceipts WHERE CostItemID ='$ID'";
    mysqli_query($insightDBLink, $SQL_co_1);

    //echo $SQL_co_1."<br>";


    $SQL_vv = "select BillingPeriod, Quantity, Startdate, EndDate, FirstReceiveDate  from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

    $DBT1 = mysqli_query($insightDBLink, $SQL_vv);
    $DBTrow = mysqli_fetch_row($DBT1);
    $billing_type = $DBTrow[0];
    $quantity = $DBTrow[1];
    $vendor_start_billing_date = $DBTrow[2];
    $vendor_stop_billing_date = $DBTrow[3];
    $receipt_date = $DBTrow[4];

    if ($vendor_start_billing_date == '' && $vendor_stop_billing_date == null) {
        exit;
    };

    $billing_type = $billing_type + 1;

    $receipt_date = $now;
    $start_date = $vendor_start_billing_date;
    $end_date = $vendor_stop_billing_date;
//$end_date = "2010-10-1";
//echo $start_date." ".$end_date."<br>"; 


    $start_year = str_replace('"', '', date("y", strtotime($start_date)));
    $start_month = str_replace('"', '', date("M", strtotime($start_date)));
    $start_day = str_replace('"', '', date("d", strtotime($start_date)));


    $start = strtotime($start_date);
    $end = strtotime($end_date);

    $end_start_year = str_replace('"', '', date("y", strtotime($end_date)));
    $end_start_month = str_replace('"', '', date("M", strtotime($end_date)));


    if ($start_month == 'Feb') {
        $factor = '28';
    } else if ($start_month == 'Apr' || $start_month == 'Jun' || $start_month == 'Sep' || $start_month == 'Nov') {
        $factor = '30';
    } else {
        $factor = '31';
    }

//echo $factor;

    $qty_receipt_first = ((($factor - $start_day) + 1) / $factor);

//secho number_format($qty_receipt_first, 2)."<br>";

//epicor handshake checking start

//receiving handshake logic
    //insert data into Epicor receipts table
    $SQL = "select ID, SignedCo, PONum, POLineNum, Quantity, ItemStatus, ReqDetailID from tblPCCostItem where tblPCCostItem.ID = '$ID' ";

    $DBT1 = mysqli_query($insightDBLink, $SQL);
    $DBTrow = mysqli_fetch_row($DBT1);
    $Cost_ID = $DBTrow[0];
    $SignedCo = $DBTrow[1];
    $PONum = $DBTrow[2];
    $POLineNum = $DBTrow[3];
    $Quantity = $DBTrow[4];
    $ItemStatus = $DBTrow[5];
    $ReqDetailID = $DBTrow[6];

    $total_quantity_month = 0;
    $total_billing_type = 0;


    while ($end - $start >= 0 && $start != '' && $end != '') {

//Jan
        if ($start_month == 'Jan') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {


                if ($billing_type - $total_billing_type >= 1) {
                    $jan_confirmflag = 1;
                } else {
                    $jan_confirmflag = 0;
                };

                //echo "<br>"."20".$start_year."-1-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$jan_confirmflag ;

                $x = $quantity - $total_quantity_month;
                $a = "20" . $start_year . "-1-1";
                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$x', '$now', '$jan_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {

                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-1-31"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-1-31";
                    $b = number_format($qty_receipt_first, 4);
                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                    $jan_quantity = $qty_receipt_first;
                    $jan_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }


                    if ($quantity - $total_quantity_month >= 1) {
                        $jan_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $jan_quantity = $quantity - $total_quantity_month;
                    } else {
                        $jan_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $jan_confirmflag = 1;
                    } else {
                        $jan_confirmflag = 0;
                    };


                    //echo "<br>"."20".$start_year."-1-1"." "."20".$start_year."-1-31"." ".$jan_quantity." ".$jan_confirmflag;

                    $a = "20" . $start_year . "-1-1";
                    $b = "20" . $start_year . "-1-31";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$jan_quantity', '$now', '$jan_confirmflag;', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }

            }
            $start_month = 'Feb';
            $total_quantity_month = $total_quantity_month + $jan_quantity;
            $total_billing_type = $total_billing_type + $jan_confirmflag;
        }


        //Feb
        if ($start_month == 'Feb') {
            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $feb_confirmflag = 1;
                } else {
                    $feb_confirmflag = 0;
                };


                // echo "<br>"."20".$start_year."-2-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$feb_confirmflag;

                $a = "20" . $start_year . "-2-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$feb_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);


                break;
            } else {
                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {


//echo "<br>".$start_date." "."20".$start_year."-2-28"." ".$qty_receipt_first." 1";


                    $b = number_format($qty_receipt_first, 4);


// $div = gmp_div_r($start_year, 4);
                    $div = $start_year % 4;

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

// if (gmp_strval($div) == 0) {
                    if ($div == 0) {
                        $a = "20" . $start_year . "-2-29";
                    } else {
                        $a = "20" . $start_year . "-2-28";
                    }

                    if ($start_year == "09") {
                        $a = "2009-2-28";
                    }


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";

                    mysqli_query($insightDBLink, $insert_sql);
//echo "<br>".$insert_sql;

                    $feb_quantity = $qty_receipt_first;
                    $feb_confirmflag = 1;

                } else {


                    if ($quantity - $total_quantity_month >= 1) {
                        $feb_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $feb_quantity = $quantity - $total_quantity_month;
                    } else {
                        $feb_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $feb_confirmflag = 1;
                    } else {
                        $feb_confirmflag = 0;
                    };


                    //echo gmp_strval($div)."<br>";
                    //echo "<br>"."20".$start_year."-2-1"." "."20".$start_year."-2-28"." ".$feb_quantity." ".$feb_confirmflag;
                    $a = "20" . $start_year . "-2-1";


//   $div = gmp_div_r($start_year, 4);
                    $div = $start_year % 4;

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
                    //echo $start_year."leeds";
//  if (gmp_strval($div) == 0) {
                    if ($div == 0) {
                        $b = "20" . $start_year . "-2-29";
                    } else {
                        $b = "20" . $start_year . "-2-28";
                    }

                    if ($start_year == "09") {
                        $b = "2009-2-28";
                    }

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$feb_quantity', '$now', '$feb_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                }

            }
            $start_month = 'Mar';
            $total_quantity_month = $total_quantity_month + $feb_quantity;
            $total_billing_type = $total_billing_type + $feb_confirmflag;
        }


//Mar
        if ($start_month == 'Mar') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $mar_confirmflag = 1;
                } else {
                    $mar_confirmflag = 0;
                };


                //echo "<br>"."20".$start_year."-3-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$mar_confirmflag;

                $a = "20" . $start_year . "-3-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$mar_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-3-31"." ".$qty_receipt_first." 1";

                    $b = "20" . $start_year . "-3-31";
                    $a = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$a', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                    $mar_quantity = $qty_receipt_first;
                    $mar_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }


                    if ($quantity - $total_quantity_month >= 1) {
                        $mar_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $mar_quantity = $quantity - $total_quantity_month;
                    } else {
                        $mar_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $mar_confirmflag = 1;
                    } else {
                        $mar_confirmflag = 0;
                    };

                    //echo "<br>"."20".$start_year."-3-1"." "."20".$start_year."-3-31"." ".$mar_quantity." ".$mar_confirmflag;


                    $a = "20" . $start_year . "-3-1";
                    $b = "20" . $start_year . "-3-31";


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$mar_quantity', '$now', '$mar_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }


            }
            $start_month = 'Apr';
            $total_quantity_month = $total_quantity_month + $mar_quantity;
            $total_billing_type = $total_billing_type + $mar_confirmflag;
        }


//Apr
        if ($start_month == 'Apr') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $apr_confirmflag = 1;
                } else {
                    $apr_confirmflag = 0;
                };
                //echo "<br>"."20".$start_year."-4-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$apr_confirmflag;

                $a = "20" . $start_year . "-4-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$apr_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);


                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-4-30"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-4-30";
                    $b = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                    $apr_quantity = $qty_receipt_first;
                    $apr_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $apr_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $apr_quantity = $quantity - $total_quantity_month;
                    } else {
                        $apr_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $apr_confirmflag = 1;
                    } else {
                        $apr_confirmflag = 0;
                    };


//echo "<br>"."20".$start_year."-4-1"." "."20".$start_year."-4-30"." ".$apr_quantity." ".$apr_confirmflag;

                    $a = "20" . $start_year . "-4-1";
                    $b = "20" . $start_year . "-4-30";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$apr_quantity', '$now', '$apr_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);
                }


            }
            $start_month = 'May';
            $total_quantity_month = $total_quantity_month + $apr_quantity;
            $total_billing_type = $total_billing_type + $apr_confirmflag;
        }


//May
        if ($start_month == 'May') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $may_confirmflag = 1;
                } else {
                    $may_confirmflag = 0;
                };

                //echo "<br>"."20".$start_year."-5-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$may_confirmflag;

                $a = "20" . $start_year . "-5-1";
                $b = number_format($quantity - $total_quantity_month, 4);

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$may_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {

                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-5-31"." ".$qty_receipt_first." 1";


                    $a = "20" . $start_year . "-5-31";
                    $b = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                    $may_quantity = $qty_receipt_first;
                    $may_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $may_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $may_quantity = $quantity - $total_quantity_month;
                    } else {
                        $may_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $may_confirmflag = 1;
                    } else {
                        $may_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-5-1"." "."20".$start_year."-5-31"." ".$may_quantity." ".$may_confirmflag;


                    $a = "20" . $start_year . "-5-1";
                    $b = "20" . $start_year . "-5-31";


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$may_quantity', '$now', '$may_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }


            }
            $start_month = 'Jun';
            $total_quantity_month = $total_quantity_month + $may_quantity;
            $total_billing_type = $total_billing_type + $may_confirmflag;
        }


//Jun
        if ($start_month == 'Jun') {
            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $jun_confirmflag = 1;
                } else {
                    $jun_confirmflag = 0;
                };

                //echo "<br>"."20".$start_year."-6-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$jun_confirmflag;

                $a = "20" . $start_year . "-6-1";
                $b = number_format($quantity - $total_quantity_month, 4);

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$jun_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {

                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-6-30"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-6-30";
                    $b = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);
                    $jun_quantity = $qty_receipt_first;
                    $jun_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $jun_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $jun_quantity = $quantity - $total_quantity_month;
                    } else {
                        $jun_quantity = 0;
                    };


                    if ($billing_type - $total_billing_type >= 1) {
                        $jun_confirmflag = 1;
                    } else {
                        $jun_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-6-1"." "."20".$start_year."-6-30"." ".$jun_quantity." ".$jun_confirmflag;

                    $a = "20" . $start_year . "-6-1";
                    $b = "20" . $start_year . "-6-30";


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$jun_quantity', '$now', '$jun_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                }


            }
            $start_month = 'Jul';
            $total_quantity_month = $total_quantity_month + $jun_quantity;
            $total_billing_type = $total_billing_type + $jun_confirmflag;

        }


//Jul
        if ($start_month == 'Jul') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $jul_confirmflag = 1;
                } else {
                    $jul_confirmflag = 0;
                };
                //echo "<br>"."20".$start_year."-7-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$jul_confirmflag;

                $a = "20" . $start_year . "-7-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$jul_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-7-31"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-7-31";
                    $b = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                    $jul_quantity = $qty_receipt_first;
                    $jul_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $jul_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $jul_quantity = $quantity - $total_quantity_month;
                    } else {
                        $jul_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $jul_confirmflag = 1;
                    } else {
                        $jul_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-7-1"." "."20".$start_year."-7-31"." ".$jul_quantity." ".$jul_confirmflag;

                    $a = "20" . $start_year . "-7-1";
                    $b = "20" . $start_year . "-7-31";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$jul_quantity', '$now', '$jul_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }


            }
            $start_month = 'Aug';
            $total_quantity_month = $total_quantity_month + $jul_quantity;
            $total_billing_type = $total_billing_type + $jul_confirmflag;

        }


//Aug
        if ($start_month == 'Aug') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $aug_confirmflag = 1;
                } else {
                    $aug_confirmflag = 0;
                };


                //echo "<br>"."20".$start_year."-8-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$aug_confirmflag;

                $a = "20" . $start_year . "-8-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$aug_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-8-31"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-8-31";
                    $b = number_format($qty_receipt_first, 4);


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                    $aug_quantity = $qty_receipt_first;
                    $aug_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $aug_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $aug_quantity = $quantity - $total_quantity_month;
                    } else {
                        $aug_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $aug_confirmflag = 1;
                    } else {
                        $aug_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-8-1"." "."20".$start_year."-8-31"." ".$aug_quantity." ".$aug_confirmflag ;

                    $a = "20" . $start_year . "-8-1";
                    $b = "20" . $start_year . "-8-31";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$aug_quantity', '$now', '$aug_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }
            }
            $start_month = 'Sep';
            $total_quantity_month = $total_quantity_month + $aug_quantity;

            $total_billing_type = $total_billing_type + $aug_confirmflag;

        }

//Sep
        if ($start_month == 'Sep') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $sept_confirmflag = 1;
                } else {
                    $sept_confirmflag = 0;
                };

                //echo "<br>"."20".$start_year."-9-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$sept_confirmflag;

                $a = "20" . $start_year . "-9-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$sept_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-9-30"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-9-30";
                    $b = number_format($qty_receipt_first, 4);


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                    $sept_quantity = $qty_receipt_first;
                    $sept_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $sept_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $sept_quantity = $quantity - $total_quantity_month;
                    } else {
                        $sept_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $sept_confirmflag = 1;
                    } else {
                        $sept_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-9-1"." "."20".$start_year."-9-30"." ".$sept_quantity." ".$sept_confirmflag ;

                    $a = "20" . $start_year . "-9-1";
                    $b = "20" . $start_year . "-9-30";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$sept_quantity', '$now', '$sept_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }

            }
            $start_month = 'Oct';
            $total_quantity_month = $total_quantity_month + $sept_quantity;
            $total_billing_type = $total_billing_type + $sept_confirmflag;
        }


//Oct
        if ($start_month == 'Oct') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $oct_confirmflag = 1;
                } else {
                    $oct_confirmflag = 0;
                };

// echo "<br>"."20".$start_year."-10-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$oct_confirmflag;

                $a = "20" . $start_year . "-10-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$oct_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-10-31"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-10-31";
                    $b = number_format($qty_receipt_first, 4);


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    //mysqli_query($insightDBLink,$insert_sql);

                    $oct_quantity = $qty_receipt_first;
                    $oct_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $oct_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $oct_quantity = $quantity - $total_quantity_month;
                    } else {
                        $oct_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $oct_confirmflag = 1;
                    } else {
                        $oct_confirmflag = 0;
                    };

//echo "<br>"."20".$start_year."-10-1"." "."20".$start_year."-10-31"." ".$oct_quantity." ".$oct_confirmflag;

                    $a = "20" . $start_year . "-10-1";
                    $b = "20" . $start_year . "-10-31";


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$oct_quantity', '$now', '$oct_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }


            }
            $start_month = 'Nov';
            $total_quantity_month = $total_quantity_month + $oct_quantity;
            $total_billing_type = $total_billing_type + $oct_confirmflag;

        }


//Nov
        if ($start_month == 'Nov') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $nov_confirmflag = 1;
                } else {
                    $nov_confirmflag = 0;
                };
                //echo "<br>"."20".$start_year."-11-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$nov_confirmflag;

                $a = "20" . $start_year . "-11-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$nov_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {

                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-11-30"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-11-30";
                    $b = number_format($qty_receipt_first, 4);

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                    $nov_quantity = $qty_receipt_first;
                    $nov_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $nov_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $nov_quantity = $quantity - $total_quantity_month;
                    } else {
                        $nov_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $nov_confirmflag = 1;
                    } else {
                        $nov_confirmflag = 0;
                    };


//echo "<br>"."20".$start_year."-11-1"." "."20".$start_year."-11-30"." ".$nov_quantity." ".$nov_confirmflag;


                    $a = "20" . $start_year . "-11-1";
                    $b = "20" . $start_year . "-11-30";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$nov_quantity', '$now', '$nov_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }

            }

            $start_month = 'Dec';
            $total_quantity_month = $total_quantity_month + $nov_quantity;
            $total_billing_type = $total_billing_type + $nov_confirmflag;

        }

//Dec
        if ($start_month == 'Dec') {

            if ($start_month == $end_start_month && $start_year == $end_start_year) {

                if ($billing_type - $total_billing_type >= 1) {
                    $dec_confirmflag = 1;
                } else {
                    $dec_confirmflag = 0;
                };

                //echo "<br>"."20".$start_year."-12-1"." ".$end_date." ".($quantity - $total_quantity_month)." ".$dec_confirmflag;

                $a = "20" . $start_year . "-12-1";
                $b = $quantity - $total_quantity_month;

                $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$b', '$now', '$dec_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$end_date')";
//echo "<br>".$insert_sql;
                mysqli_query($insightDBLink, $insert_sql);

                break;
            } else {


                if ($start_month == str_replace('"', '', date("M", strtotime($start_date))) && $start_year == str_replace('"', '', date("y", strtotime($start_date)))) {

                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }
//echo "<br>".$start_date." "."20".$start_year."-12-31"." ".$qty_receipt_first." 1";

                    $a = "20" . $start_year . "-12-31";
                    $b = number_format($qty_receipt_first, 4);


                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$receipt_date', '$b', '$now', '1', '0', '$now', '$PHP_AUTH_USER', '$start_date', '$a')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);


                    $dec_quantity = $qty_receipt_first;
                    $dec_confirmflag = 1;

                } else {
                    if (strlen($start_year) == 1) {
                        $start_year = "0" . $start_year;
                    }

                    if ($quantity - $total_quantity_month >= 1) {
                        $dec_quantity = 1;
                    } else if
                    ($quantity - $total_quantity_month < 1 && $quantity - $total_quantity_month >= 0) {
                        $dec_quantity = $quantity - $total_quantity_month;
                    } else {
                        $dec_quantity = 0;
                    };

                    if ($billing_type - $total_billing_type >= 1) {
                        $dec_confirmflag = 1;
                    } else {
                        $dec_confirmflag = 0;
                    };
//echo "<br>"."20".$start_year."-12-1"." "."20".$start_year."-12-31"." ".$dec_quantity." ".$dec_confirmflag;

                    $a = "20" . $start_year . "-12-1";
                    $b = "20" . $start_year . "-12-31";

                    $insert_sql = "insert into tblPCReceipts (CostItemID, ReceiveDate, ReceiveQty, ConfirmDate, ConfirmFlag, HandshakeFlag, CreateDate, CreateUser, Datefrom, DateTo) 
values('$ID', '$a', '$dec_quantity', '$now', '$dec_confirmflag', '0', '$now', '$PHP_AUTH_USER', '$a', '$b')";
//echo "<br>".$insert_sql;
                    mysqli_query($insightDBLink, $insert_sql);

                }


            }
            $start_month = 'Jan';
            $total_quantity_month = $total_quantity_month + $dec_quantity;
            $total_billing_type = $total_billing_type + $dec_confirmflag;
            $start_year = $start_year + 1;

        }


    }

    // new report format end

    //new logic end


    $logSql = "Select SUM(ReceiveQty) from tblPCReceipts where CostItemID ='$ID' and ConfirmFlag = 1 ";
    $DBT1 = mysqli_query($insightDBLink, $logSql);
    $DBTrow = mysqli_fetch_row($DBT1);
    $ReceiveQty_temp = $DBTrow[0];

    $sql = "update tblPCCostItem set FirstReceiveQty = '$ReceiveQty_temp', FirstReceiveDate = '$now',  TotalReceiveQty = '$ReceiveQty_temp', ItemStatus = 'Active'  where ID = '$ID'";
//echo "<br><br>".$sql."<br>";

//mysqli_query($insightDBLink,$sql);


    $SQL_vv = "select count(*) from tblPCReceipts WHERE CostItemID ='$ID' and ConfirmFlag = '1' ";

    $DBT1 = mysqli_query($insightDBLink, $SQL_vv);
    $DBTrow = mysqli_fetch_row($DBT1);
    $CI_confirm_month_new = $DBTrow[0];

//	echo $SQL_vv." ".$CI_confirm_month_new."<br>";

    do {
        $sql = "Update tblPCReceipts set ConfirmFlag = '1' where CostItemID = '$ID' and ID = (select min(ID) from tblPCReceipts  where CostItemID = '$ID' set ConfirmFlag = '1')";
        //mysqli_query($insightDBLink,$sql);
//        echo $sql;

        $CI_confirm_month = $CI_confirm_month - 1;
    } while ($CI_confirm_month >= $CI_confirm_month_new);


}//end function

?>