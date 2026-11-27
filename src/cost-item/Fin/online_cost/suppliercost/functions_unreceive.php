<?php
/*
      ==============================================================================================
      php 7 upgrade project
      Modified by Qualicom [20201008]
      Last Modified by [Felix Chan]
      ==============================================================================================

*/
function unreceive_validation($mode, $CostItem_ID, $actual_term_date_old_costitem, $Term_ID) {
	global $insightDBConn;
	global $button;
	//RR
	if ($mode == 'R' ) {

		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$CostItem_ID')";
		$DBT1_id = mysqli_query($insightDBConn ,$SQL_co);
		$DBTrow_id = mysqli_fetch_row( $DBT1_id);
		$previous_id = $DBTrow_id[0];
		
		//bb
		if ($previous_id <> '') {
			$StartDate =  $actual_term_date_old_costitem;
			$new_term_date = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			//echo $new_term_date;
			//logic 8045 - 1
			$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and ReceiptID in 
							(select ID from tblPCReceipts where CostItemID = $previous_id and DateFrom > '$new_term_date') ";  
			//echo $sql;
			$DBT1_last = mysqli_query($insightDBConn ,$sql_spceial);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$valid_8045_1 = $DBTrow_last[0];
			if ($valid_8045_1 > 0) {
				echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
					return $button;
			}
			//logic 8045 - 2
			
			$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$new_term_date' and DateTo >= '$new_term_date' ";
			
			
			$DBT1_VV = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_VV = mysqli_fetch_row( $DBT1_VV);
			$exceed_billing_ID_within = $DBTrow_VV[0];
			

			// NEW RECEIVING LOGIC 3
			//aa
			if (  $exceed_billing_ID_within <> '') {
			
				$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$previous_id'";
				$DBT1_StartDate_prev = mysqli_query($insightDBConn ,$SQL_co);
				$DBTrow_StartDate_prev = mysqli_fetch_row( $DBT1_StartDate_prev);
				$Previous_ID_StartDate = $DBTrow_StartDate_prev[0];
				
				//echo $SQL_co;
				$Previous_ID_StartDate_day = str_replace('"', '', date("j",strtotime($Previous_ID_StartDate)));
				$Previous_ID_StartDate_month = str_replace('"', '', date("m",strtotime($Previous_ID_StartDate)));
				$Previous_ID_StartDate_year = str_replace('"', '', date("Y",strtotime($Previous_ID_StartDate)));
				
			
				
				$StartDate_day = str_replace('"', '', date("j",strtotime($StartDate)));
				$StartDate_month = str_replace('"', '', date("m",strtotime($StartDate)));
				$StartDate_year = str_replace('"', '', date("Y",strtotime($StartDate)));  
				
				
				
				$date1 = mktime(0,0,0,$Previous_ID_StartDate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
				$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day,$StartDate_year);	 

				$total_month =  floor(($date2 - $date1)/2_628_000);

				$calculate_month = $Previous_ID_StartDate_month + $total_month;

				if ($calculate_month > 12) {
					$calculate_month = $calculate_month - 12;
					$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
				}

				$date1 = mktime(0,0,0,$calculate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
				$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day ,$StartDate_year);	 
				$dateDiff = $date2 - $date1;
				$fullDays = floor($dateDiff/(60*60*24)); 

				if ($calculate_month == '2') 
				{$factor = '28';} 

				else if ($calculate_month == '4' ||  $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11')
				{$factor = '30';} 
				else 
				{$factor = '31';} 

				$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' "; 
				$DBT1_last = mysqli_query($insightDBConn ,$SQL_co);
				$DBTrow_last = mysqli_fetch_row($DBT1_last);
				$actual_receive_qty = $DBTrow_last[0];

				$Last_term_qty =  ($total_month + (($fullDays) / $factor))  - $actual_receive_qty ;
				
				
				//echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
				
				//$StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
				
				//$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$StartDate' where ID = '$exceed_billing_ID_within'";
				// mysqli_query($insightDBConn ,$SQL_co);
				
				$sql_spceial = "select sum(MatchQty) from tblISMatchReceipt where ReceiptID = '$exceed_billing_ID_within' ";  
				$DBT1_last = mysqli_query($insightDBConn ,$sql_spceial);
				$DBTrow_last = mysqli_fetch_row($DBT1_last);
				$valid_8045_2 = $DBTrow_last[0];
				
				//echo $sql;
				
				//echo $Last_term_qty." ".$valid_8045_2;

				if ($valid_8045_2 > $Last_term_qty) {
					echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving yet!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
					exit;
				}
			} // aa
		}// bb
	}  //RR


	//TT
	if ($mode == "T") {

		$SaveTarTermDate =  $actual_term_date_old_costitem;

		$sql_spceial = "select count(ReceiptID) from tblISMatchReceipt where MatchQty > 0 and 
			ReceiptID in (select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom > '$SaveTarTermDate') ";  
		//echo $sql;
		//echo $sql_spceial;
		
		$DBT1_last = mysqli_query($insightDBConn ,$sql_spceial);
		$DBTrow_last = mysqli_fetch_row($DBT1_last);
		$valid_8045_1 = $DBTrow_last[0];

		if ($valid_8045_1 > 0) {

			$sql = "update tblPCCostItem set OccupyFlag = 0 where ID = '$CostItem_ID'";
			mysqli_query($insightDBConn ,$sql);
			//echo $sql."<br>";
			
			$sql = "UPDATE tblPCTermReq SET CurrentStep = 1  WHERE ID = '$Term_ID'";
			mysqli_query($insightDBConn ,$sql);
			//echo $sql."<br>";
			
			echo "<center>Error! Cost Item already paid beyond termination date! No Receiving!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
				exit;
		
		}
			
			//logic 8045 - 2
		
		
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$SaveTarTermDate' and DateTo >= '$SaveTarTermDate' ";
		
		
		$DBT1_VV = mysqli_query($insightDBConn ,$SQL_co);
		$DBTrow_VV = mysqli_fetch_row( $DBT1_VV);
		$exceed_billing_ID_within = $DBTrow_VV[0];
	
	
		// NEW RECEIVING LOGIC 3
		//aa
		if (  $exceed_billing_ID_within <> '') {
		
			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$CostItem_ID'";
			$DBT1_StartDate_prev = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_StartDate_prev = mysqli_fetch_row( $DBT1_StartDate_prev);
			$Previous_ID_StartDate = $DBTrow_StartDate_prev[0];
			
			//echo $SQL_co;
			$Previous_ID_StartDate_day = str_replace('"', '', date("j",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_month = str_replace('"', '', date("m",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_year = str_replace('"', '', date("Y",strtotime($Previous_ID_StartDate)));
			
		
			
			$StartDate_day = str_replace('"', '', date("j",strtotime($SaveTarTermDate)));
			$StartDate_month = str_replace('"', '', date("m",strtotime($SaveTarTermDate)));
			$StartDate_year = str_replace('"', '', date("Y",strtotime($SaveTarTermDate)));  
			
			
			
			$date1 = mktime(0,0,0,$Previous_ID_StartDate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day,$StartDate_year);	 

			$total_month =  floor(($date2 - $date1)/2_628_000);

			$calculate_month = $Previous_ID_StartDate_month + $total_month;

			if ($calculate_month > 12) {
				$calculate_month = $calculate_month - 12;
				$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			}

			$date1 = mktime(0,0,0,$calculate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day ,$StartDate_year);	 
			$dateDiff = $date2 - $date1;
			$fullDays = floor($dateDiff/(60*60*24)); 

			if ($calculate_month == '2') 
			{$factor = '28';} 

			else if ($calculate_month == '4' ||  $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11')
			{$factor = '30';} 
			else 
			{$factor = '31';} 

			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID < '$exceed_billing_ID_within' "; 
			$DBT1_last = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$actual_receive_qty = $DBTrow_last[0];

			$Last_term_qty =  ($total_month + (($fullDays) / $factor))  - $actual_receive_qty ;
			
			
			//echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
			
			//$StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			
			//$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$StartDate' where ID = '$exceed_billing_ID_within'";
			// mysqli_query($insightDBConn ,$SQL_co);
			
			$sql_spceial = "select sum(MatchQty) from tblISMatchReceipt where ReceiptID = '$exceed_billing_ID_within' ";  
			$DBT1_last = mysqli_query($insightDBConn ,$sql_spceial);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$valid_8045_2 = $DBTrow_last[0];
			
			//echo $sql;
			
			//echo $valid_8045_2." ".$Last_term_qty;
			
			if ($valid_8045_2 > $Last_term_qty) {
			
				$sql = "update tblPCCostItem set OccupyFlag = 0 where ID = '$CostItem_ID'";
				mysqli_query($insightDBConn ,$sql);
				//echo $sql."<br>";
				
				$sql = "UPDATE tblPCTermReq SET CurrentStep = 1  WHERE ID = '$Term_ID'";
				mysqli_query($insightDBConn ,$sql);
				
				
				echo "<center>Error! Old Cost Item already paid beyond termination date! No Receiving yet!<br><br><br><input type='button' value='Exit' onClick='javascript:window.close();' class='W100'></centre> ";
					exit;
				
			}
			

		}//aa
	
	} //TT

} // function


 
 
function unreceive_update($mode, $CostItem_ID, $actual_term_date_old_costitem) {
	$previous_id = null;
	$new_term_date = null;
	// echo "mode: " . $mode . ", CostItem_ID: " . $CostItem_ID . ", actual_term_date_old_costitem: " . $actual_term_date_old_costitem . "<br>";
	
	global $insightDBConn;
	//RR
	if ($mode == "R") {
		$OldCiTermDate = $actual_term_date_old_costitem;
		$new_start_date = date('Y-m-d', strtotime('+1 day', strtotime($OldCiTermDate)));
 
		$SQL_co = "SELECT ID FROM tblPCCostItem where id = (SELECT PrevID FROM tblPCCostItem WHERE ID = '$CostItem_ID')";
		$DBT1_id = mysqli_query($insightDBConn ,$SQL_co);
		$DBTrow_id = mysqli_fetch_row( $DBT1_id);
		$previous_id = $DBTrow_id[0];
 
		$SQL_co = "select ID from tblPCReceipts where CostItemID = '$previous_id' and DateFrom <= '$actual_term_date_old_costitem' and DateTo >= '$actual_term_date_old_costitem' ";
 
		$DBT1_VV = mysqli_query($insightDBConn ,$SQL_co);
		$DBTrow_VV = mysqli_fetch_row( $DBT1_VV);
		$exceed_billing_ID_within = $DBTrow_VV[0];
 
		// NEW RECEIVING LOGIC 2
		if (  $exceed_billing_ID_within <> '') {
			$SQL_co = "update tblPCReceipts set ReceiveQty = '0' where CostItemID = '$previous_id' and  DateFrom > '$actual_term_date_old_costitem' ";
			mysqli_query($insightDBConn ,$SQL_co);
 		}

		// NEW RECEIVING LOGIC 3
 
		//aa
		if (  $exceed_billing_ID_within <> '') {
  
			$SQL_co = "SELECT StartDate, Quantity FROM tblPCCostItem WHERE ID = '$previous_id'";
			$DBT1_StartDate_prev = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_StartDate_prev = mysqli_fetch_row( $DBT1_StartDate_prev);
			$Previous_ID_StartDate = $DBTrow_StartDate_prev[0];
			$Previous_ID_Qty = $DBTrow_StartDate_prev[1];

			$SQL_co = "SELECT MIN(DateFrom) FROM tblPCReceipts WHERE CostItemID = '$previous_id'";
			$DBT1_RecDate_prev = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_RecDate_prev = mysqli_fetch_row( $DBT1_RecDate_prev);
			$Previous_ID_RecDateFrom = $DBTrow_RecDate_prev[0];

			if ($Previous_ID_RecDateFrom > $Previous_ID_StartDate)
				$Previous_ID_StartDate = $Previous_ID_RecDateFrom;
 
			$Previous_ID_StartDate_day = str_replace('"', '', date("j",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_month = str_replace('"', '', date("n",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_year = str_replace('"', '', date("Y",strtotime($Previous_ID_StartDate)));
			// echo "Previous_ID_StartDate_day: " . $Previous_ID_StartDate_day . ", Previous_ID_StartDate_month: " . $Previous_ID_StartDate_month . ", Previous_ID_StartDate_year: " . $Previous_ID_StartDate_year . "<br>";

			$OldCiTermDate_day = str_replace('"', '', date("j",strtotime($OldCiTermDate)));
			$OldCiTermDate_month = str_replace('"', '', date("n",strtotime($OldCiTermDate)));
			$OldCiTermDate_year = str_replace('"', '', date("Y",strtotime($OldCiTermDate)));  
			// echo "StartDate_day: " . $StartDate_day . ", StartDate_month: " . $StartDate_month . ", StartDate_year: " . $StartDate_year . "<br>";
	
			$new_start_date_day = str_replace('"', '', date("j",strtotime($new_start_date)));
			$new_start_date_month = str_replace('"', '', date("n",strtotime($new_start_date)));
			$new_start_date_year = str_replace('"', '', date("Y",strtotime($new_start_date)));  
			// echo "new_start_date_day: " . $new_start_date_day . ", new_start_date_month: " . $new_start_date_month . ", new_start_date_year: " . $new_start_date_year . "<br>";

			$total_month = ($new_start_date_year - $Previous_ID_StartDate_year) * 12 + ($new_start_date_month - $Previous_ID_StartDate_month);
			$last_month_day = $new_start_date_day - $Previous_ID_StartDate_day;
			if ($new_start_date_day < $Previous_ID_StartDate_day) {
				$total_month = $total_month - 1;
			}
			// echo "total_month: " . $total_month . "<br>";

			$cut_off_month = ($Previous_ID_StartDate_month + $total_month) % 12;
			if ($cut_off_month == 0) {
				$cut_off_month = 12;
			}

			$number_of_days = $new_start_date_day - $Previous_ID_StartDate_day;
			if ($new_start_date_day < $Previous_ID_StartDate_day) {
				$date0_day = $Previous_ID_StartDate_day;
				$date0_month = $OldCiTermDate_month;
				$date0_year = $OldCiTermDate_year;
				if ($new_start_date_year == $OldCiTermDate_year && $new_start_date_month == $OldCiTermDate_month) {
					if ($OldCiTermDate_month > 1)
						$date0_month = $date0_month - 1;
					else {
						$date0_month = 12;
						$date0_year = $date0_year - 1;
					}
				}
				// PartE_check_logic_YYYYMMDD.xlsx Sheet4
				$cut_off_month = $date0_month;
				if ($date0_day > 28) {
					if ($date0_month == 2) {
						if ($date0_year % 4 > 0) {
							$date0_day = 1;
							$date0_month = $date0_month + 1;
						}
						else if ($date0_year % 100 == 0) {
							if ($date0_year % 400 == 0) {
								if ($date0_day > 29) {
									$date0_day = 1;
									$date0_month = $date0_month + 1;
								}
							}
							else {
								$date0_day = 1;
								$date0_month = $date0_month + 1;
							}
						}
					}
					else if ($date0_day > 30 && ($date0_month == 4 || $date0_month == 6 || $date0_month == 9 || $date0_month == 11)) {
						$date0_day = 1;
						$date0_month = $date0_month + 1;
					}
				}
				$date_nsd = mktime(0,0,0,$new_start_date_month,$new_start_date_day,$new_start_date_year);
				// echo "date0_day: " . $date0_day . ", date0_month: " . $date0_month . ", date0_year: " . $date0_year . "<br>";
				$date0 = mktime(0,0,0,$date0_month,$date0_day,$date0_year);
				// echo "new_start_date: " . $new_start_date . "<br>";
				// echo "date_nsd: " . $date_nsd . "<br>";
				// echo "date0: " . $date0 . "<br>";
				$number_of_days = ($date_nsd - $date0) / 86400;
			}
			// echo "number_of_days: " . $number_of_days . "<br>";
			// echo "cut_off_month: " . $cut_off_month . "<br>";

			$factor = 31;
			if ($cut_off_month == 2) {
				$factor = 28;
				if ($new_start_date_year % 4 == 0)
					$factor = 29;
				if ($new_start_date_year % 100 == 0)
					$factor = 28;
				if ($new_start_date_year % 400 == 0)
					$factor = 29;
			}
			else if ($cut_off_month == 4 || $cut_off_month == 6 || $cut_off_month == 9 || $cut_off_month == 11)
				$factor = 30;
			// echo "factor: " . $factor . "<br>";

			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$previous_id' and  ID < '$exceed_billing_ID_within' "; 
			$DBT1_last = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$actual_receive_qty = $DBTrow_last[0];
			// echo "actual_receive_qty: " . $actual_receive_qty . "<br>";

			$Last_term_qty = $total_month + $number_of_days / $factor - $actual_receive_qty;
			if ($actual_receive_qty + $Last_term_qty > $Previous_ID_Qty) {
				$Last_term_qty = $Previous_ID_Qty - $actual_receive_qty;
				if ($Last_term_qty < 0)
					$Last_term_qty = 0;
			}

			$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$actual_term_date_old_costitem' where ID = '$exceed_billing_ID_within'";
			mysqli_query($insightDBConn ,$SQL_co);
			// exit;
 
		}//aa
 
	} //RR
 
 	//TT
	if ($mode == "T" ) {
	
	// $TermDate = $TermYear.'-'.$TermMon.'-'.$TermDay;
	$TermDate =  $actual_term_date_old_costitem;
			
			
	$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$TermDate' and DateTo >= '$TermDate' ";
	//echo $SQL_co."<br>";
	
	$DBT1_VV = mysqli_query($insightDBConn ,$SQL_co);
	$DBTrow_VV = mysqli_fetch_row( $DBT1_VV);
	$exceed_billing_ID_within = $DBTrow_VV[0];
	
	$SQL_co = "select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and DateFrom <= '$TermDate' and DateTo >= '$TermDate' ";
	
	
	$DBT1_GG = mysqli_query($insightDBConn ,$SQL_co);
	$DBTrow_GG = mysqli_fetch_row( $DBT1_GG);
	$exceed_billing_ID_general = $DBTrow_GG[0];


	if (  $exceed_billing_ID_general <> '') {

		$sql_8045 = "delete  from tblISMatchReceipt where  ReceiptID in 
		(select ID from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID > '$exceed_billing_ID_within')";
		// mysqli_query($insightDBConn ,$sql_8045);


		// $SQL_co = "delete from tblPCReceipts where CostItemID = '$CostItem' and  ID > '$exceed_billing_ID_within' and ConfirmFlag <> '1'";
		//$SQL_co = "delete from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID > '$exceed_billing_ID_within' ";
		//$SQL_co = "delete from tblPCReceipts where CostItemID = '$CostItem_ID' and  DateFrom > '$new_term_date' ";
		$SQL_co = "update tblPCReceipts set ReceiveQty = '0' where CostItemID = '$previous_id' and  DateFrom > '$new_term_date' ";
		
		mysqli_query($insightDBConn ,$SQL_co);
		//echo $SQL_co." "."<br>";
		}

		// NEW RECEIVING LOGIC 3
		//dd
		if (  $exceed_billing_ID_within <> '') {
		
			$SQL_co = "SELECT StartDate FROM tblPCCostItem WHERE ID = '$CostItem_ID'";
			$DBT1_StartDate_prev = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_StartDate_prev = mysqli_fetch_row( $DBT1_StartDate_prev);
			$Previous_ID_StartDate = $DBTrow_StartDate_prev[0];
			$StartDate =  $actual_term_date_old_costitem;
			//echo $SQL_co;
			$Previous_ID_StartDate_day = str_replace('"', '', date("j",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_month = str_replace('"', '', date("m",strtotime($Previous_ID_StartDate)));
			$Previous_ID_StartDate_year = str_replace('"', '', date("Y",strtotime($Previous_ID_StartDate)));
			
		
			
			$StartDate_day = str_replace('"', '', date("j",strtotime($TermDate)));
			$StartDate_month = str_replace('"', '', date("m",strtotime($TermDate)));
			$StartDate_year = str_replace('"', '', date("Y",strtotime($TermDate)));  
			
			
			
			$date1 = mktime(0,0,0,$Previous_ID_StartDate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day,$StartDate_year);	 

			$total_month =  floor(($date2 - $date1)/2_628_000);

			$calculate_month = $Previous_ID_StartDate_month + $total_month;

			if ($calculate_month > 12) {
			$calculate_month = $calculate_month - 12;
			$Previous_ID_StartDate_year = $Previous_ID_StartDate_year + 1;
			}




			$date1 = mktime(0,0,0,$calculate_month,$Previous_ID_StartDate_day,$Previous_ID_StartDate_year);
			$date2 = mktime(0,0,0,$StartDate_month,$StartDate_day ,$StartDate_year);	 
			$dateDiff = $date2 - $date1;
			$fullDays = floor($dateDiff/(60*60*24)); 



			if ($calculate_month == '2') 
			{$factor = '28';} 

			else if ($calculate_month == '4' ||  $calculate_month == '6' || $calculate_month == '9' || $calculate_month == '11')
			{$factor = '30';} 
			else 
			{$factor = '31';} 

			$SQL_co = "select sum(ReceiveQty) as actual_receive_qty from tblPCReceipts where CostItemID = '$CostItem_ID' and  ID < '$exceed_billing_ID_within' "; 
			$DBT1_last = mysqli_query($insightDBConn ,$SQL_co);
			$DBTrow_last = mysqli_fetch_row($DBT1_last);
			$actual_receive_qty = $DBTrow_last[0];

			$Last_term_qty =  ($total_month + (($fullDays) / $factor))  - $actual_receive_qty ;
			
			
			//echo $total_month." ".$fullDays." ".$factor." ".$actual_receive_qty;
			
			$StartDate = date('Y-m-d', strtotime('-1 day', strtotime($StartDate)));
			
			$SQL_co = "update tblPCReceipts set ReceiveQty = '$Last_term_qty', DateTo = '$actual_term_date_old_costitem' where ID = '$exceed_billing_ID_within'";
			mysqli_query($insightDBConn ,$SQL_co);
			//echo $SQL_co;
		

		} //dd
	}//TT
  
} //function

?>
