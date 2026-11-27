<?php
// File holder Joan for task 12278 @18 May 2012
// File Holder #Joseph Task 31956 
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");
include_once("TykUtils.php");
require_once __DIR__.'/../../vendor/autoload.php';
global $insightDBLink;
global $logger;
$type = isset($_GET["type"]) ? $_GET["type"] : null;
$countryid = isset($_GET["countryid"]) ? $_GET["countryid"] : null;
$ReqID = isset($_GET["ReqID"]) ? $_GET["ReqID"] : null;

if ($type == "cat"){ // task 12278
	$codecat = $_GET["codecat"];
	$budgetType = $_GET["budgettype"];
	/*$cs_code_value = "CONSULT";
	
	if (!ConsultancyServicesAvailable($requester)) {
		$sql_cs = "AND b.CodeValue <> '$cs_code_value'";
	}
	$sql = "SELECT b.CodeValue, b.Description FROM tblGenericCode a, tblGenericCode b 
		WHERE a.CodeType = 'CostType' AND b.CodeType = 'CostCat' AND a.CodeCat = b.CodeCat 
		AND a.CodeValue = '$codecat' AND b.ActiveFlag = 1 $sql_cs ORDER BY b.Sequence";*/
	/*
	if ($budgetType == "Opex") {
		$sql = "SELECT b.CodeValue, b.Description FROM tblGenericCode a, tblGenericCode b 
		WHERE a.CodeType = 'CostType' AND b.CodeType = 'CostCat' AND a.CodeCat = b.CodeCat 
		AND a.CodeValue = '$codecat' AND b.ActiveFlag = 1 AND b.CodeValue <> 'CONSULT' AND b.CodeSubcat != 'Capex' ORDER BY b.Sequence";
	} else { 
		$sql = "SELECT b.CodeValue, b.Description FROM tblGenericCode a, tblGenericCode b 
		WHERE a.CodeType = 'CostType' AND b.CodeType = 'CostCat' AND a.CodeCat = b.CodeCat 
		AND a.CodeValue = '$codecat' AND b.ActiveFlag = 1 AND b.CodeValue <> 'CONSULT' AND (b.CodeSubcat = '' or b.CodeSubcat is NULL or b.CodeSubcat = 'Capex') ORDER BY b.Sequence";
	}
	*/
	$sql = "SELECT b.CodeValue, b.Description FROM tblGenericCode a, tblGenericCode b 
		WHERE a.CodeType = 'CostType' AND b.CodeType = 'CostCat' AND a.CodeCat = b.CodeCat 
		AND a.CodeValue = '$codecat' AND b.ActiveFlag = 1 AND b.CodeValue <> 'CONSULT' AND (b.CodeSubcat = '$budgetType' OR b.CodeSubcat = '' OR b.CodeSubcat is NULL) ORDER BY b.Sequence";
	$query = mysqli_query($insightDBLink, $sql);
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['CodeValue']."</code><description>".htmlspecialchars($result['Description'])."</description></option>";
	echo '</item>';
} elseif ($type == "costtype"){ // task 12278
	$budgetType = $_GET["budgettype"];
	$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 ORDER BY Sequence";
	/*
	if ($budgetType == "Opex") {
		$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 AND CodeSubcat != 'Capex' ORDER BY Sequence";
	} else { 
		$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostType' AND ActiveFlag = 1 AND CodeSubcat = '' ORDER BY Sequence";
	}
	*/
	$query = mysqli_query($insightDBLink, $sql);
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['CodeValue']."</code><description>".htmlspecialchars($result['Description'])."</description></option>";
	echo '</item>';	
} elseif ($type == "subcat"){
	$codecat=$_GET["codecat"];
	$budgetType=$_GET["budgetType"]; // task 12278
	//$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostSubcat' AND CodeCat = '$codecat' AND ActiveFlag = 1 ORDER BY Sequence"; // 26/10/2012 by Joan : Allow to load full list of subcat no matter Budget Item Type is Opex/Capex

	//if ($budgetType == "Opex") { 
		//$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostSubcat' AND CodeCat = '$codecat' AND ActiveFlag = 1 AND CodeSubcat = 'Opex' or  ORDER BY Sequence";
	//} else {
		$sql = "SELECT CodeValue, Description FROM tblGenericCode WHERE CodeType = 'CostSubcat' AND CodeCat = '$codecat' AND ActiveFlag = 1 AND (CodeSubcat = '' or CodeSubcat is NULL or CodeSubcat = '$budgetType') ORDER BY Sequence";
	//}

	$query = mysqli_query($insightDBLink, $sql);
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['CodeValue']."</code><description>".htmlspecialchars($result['Description'])."</description></option>";
	echo '</item>';
} elseif ($type == "nomen"){
	$codecat=$_GET["codecat"];
	$sql = "SELECT b.CodeValue, b.Description
		FROM tblGenericCode a left join tblGenericCode b 
			ON a.CodeValue = b.CodeType
		WHERE a.CodeType = 'NomenGrp'
			AND a.CodeCat = '$codecat' 
			AND a.ActiveFlag = 1 AND b.ActiveFlag = 1 
		ORDER BY b.Sequence";
	$query = mysqli_query($insightDBLink, $sql);
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['CodeValue']."</code><description>".htmlspecialchars($result["Description"])."</description></option>";
	echo '</item>';
	
} elseif ($type == "curr"){
	$codecat = $_GET["codecat"];
	$query = mysqli_query($insightDBLink, "SELECT b.Description, a.CodeValue FROM tblGenericCode a, tblGenericCode b WHERE b.CodeType = 'CurrCode' AND a.CodeValue = b.CodeValue AND a.CodeType = 'CompCurr' AND a.CodeCat = '$codecat' AND a.ActiveFlag = 1 ORDER BY a.Sequence");
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['CodeValue']."</code><description>".$result['CodeValue'].' - '.$result['Description']."</description></option>";
	echo '</item>';
	
} elseif ($type =='SRNumDup') {
	$SRNumS = $_GET["SRNum"];
	$SRNum = explode(",", $SRNumS);
	foreach ($SRNum as $i => $value) {
		$SRNum[$i] = unformatCode($SRNum[$i]);
		if($SRNum[$i]==0 || $SRNum[$i]==''){
			unset($SRNum[$i]);
		}
	}
	
	if(count($SRNum)>0){
		$SRNum = implode(",", $SRNum);
		$sql = "SELECT l.SRNum, b.ID FROM tblBRBudget as b, tblBRBudgetLine as l WHERE b.ID=l.BRID AND b.CurrentStep>1 AND b.CurrentStep<11 AND l.SRNum IN ($SRNum) GROUP BY b.ID, l.SRNum ORDER BY l.SRNum ASC, b.ID";
		$query = mysqli_query($insightDBLink, $sql);	
		$resultnum = mysqli_num_rows($query);
		if($resultnum>0){
			while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
				echo SRID($result['SRNum']).' is duplicated in '.BRID($result['ID']).".<br/>";
		} else {
			echo 0;
		}
	} else {
		echo 0;
	}

} elseif($type == 'LiveVendorSearch') {
	//$type_condition = ($vendor_type)?"vendor_type = '$vendor_type' AND ":"";
	$query = $_REQUEST['query'];
	$result = mysqli_query($insightDBLink, "SELECT EpicorCode, CoName FROM tblVendor
							WHERE 
							vendor_status = 'A'
							AND vendor_type <> ''
							AND vendor_type IS NOT NULL
							AND CoName LIKE '%$query%'
							ORDER BY COname ASC
							LIMIT 0 , 30");
	$suggestions = array();
	$data = array();
	while ($row = mysqli_fetch_array($result,MYSQLI_ASSOC)) {
		$data[] = "{ EpicorCode:'".$row['EpicorCode']."',value:'".addslashes($row['CoName'])."' }";
		$suggestions[] = addslashes($row['CoName']).(($row['EpicorCode'] && $row['EpicorCode'] != 'N')?' ('.$row['EpicorCode'].')':'');
	}
	$suggestions = (sizeof($suggestions)>0)?"'".implode("','", $suggestions)."'":"";
	$data = (sizeof($data)>0)?implode(",", $data):"";
	
	echo "{ query:'".$query."',suggestions:[".$suggestions."],data:[".$data."] }";
	
} elseif($type == "ApprovalFlow") {

	$Opex = floatval(unformatAmount($_REQUEST["Opex"]));
	$Capex = floatval(unformatAmount($_REQUEST["Capex"]));
	/*if($Capex>0){
		$Capex = $Opex + $Capex;
	}*/
	$StaffLimit = $Opex + $Capex;
	
	$SPNum = $_REQUEST["SPNum"];
	$ID = $_REQUEST["ID"];
	
	//CSCM-31795
	$B2BFlag = $_REQUEST["B2BFlag"];
	
	$ApprovalListSQL = "SELECT ActionUser, Amount1, Amount2, Sequence from tblPCActFlow where ReferenceID = '$ID' and LevelInd = 'BR' AND Sequence > 2 AND Sequence < 11 ORDER BY Sequence, ID";
	$ApprovalList = getQueryResult($ApprovalListSQL);
	
	/*if($SPNum=='true'){
		$back_to_back_order = true;
	} else {
		$back_to_back_order = false;
	}*/
	
	//if ( $B2BFlag == 'true') {
	if ( $B2BFlag == 1 ) {
	    $back_to_back_order = true;
	} else {
	    $back_to_back_order = false;
	}
	
	$result = getBRRole($back_to_back_order);
	
	if($back_to_back_order){
		$BudgetField = "BudgetFrm";
	} else {
		$BudgetField = "BudgetTo";
	}
	
	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	foreach($result as $k=>$row) {
		$CodeValue = $result[$k]['CodeValue'];
		
		
		//$LowerLimit=floatval(substr($result[$k]['Description'], 0, strpos($result[$k]['Description'],',')));
		//$UpperLimit=floatval(substr(strrchr($result[$k]['Description'],','),1));
		
		if($result[$k]['CodeCat']=="CapRole"){
			$Value = $Capex;
			//$BudgetField = "BudgetTo";
		} else {
			$Value = $Opex;
			//$BudgetField = "BudgetFrm";
		}
		
		//if($Value>=$result[$k]['LowerLimit'] && $Value<=$result[$k]['UpperLimit']){		
		if($Value>=$result[$k]['LowerLimit'] && $Value<$result[$k]['UpperLimit']){

			$StaffList = "SELECT g.LoginName from tblStaffGps as g, tblStaffInfo as i where g.LoginName = i.LoginName 
						  AND g.GroupID ='$CodeValue' AND g.$BudgetField >= $StaffLimit AND g.$BudgetField !=0 and (i.DateQuit is null or i.DateQuit > NOW()) order by i.StaffNameLast, i.StaffNameFirst, i.StaffNickname asc";
			$StaffListResult = getQueryResult($StaffList);
			
			$result[$k]['GroupsDescription'] = getGroupsDescription($CodeValue);
			
			if(count($StaffListResult)>1){
				echo "<option><budgettype>".$result[$k]['CodeCat']."</budgettype>";
				echo "<sequence>".$result[$k]['Sequence']."</sequence>";
				echo "<codevalue>".$CodeValue."</codevalue>";
				echo "<groupsdescription>".$result[$k]['GroupsDescription']."</groupsdescription>";
				echo "<username>?</username>";
				echo "<fullname> - Please Select - </fullname>";
				echo "<default>false</default></option>";
			}
			
			foreach($StaffListResult as $j=>$row) {
				$default = "false";
				
				echo "<option><budgettype>".$result[$k]['CodeCat']."</budgettype>";
				echo "<sequence>".$result[$k]['Sequence']."</sequence>";
				echo "<codevalue>".$CodeValue."</codevalue>";
				echo "<groupsdescription>".$result[$k]['GroupsDescription']."</groupsdescription>";
				echo "<username>".$StaffListResult[$j]['LoginName']."</username>";
				echo "<fullname>".getUserFullName($StaffListResult[$j]['LoginName'])."</fullname>";
				if($ApprovalList){
					foreach($ApprovalList as $h=>$row) {
						if($ApprovalList[$h]['Sequence'] == $result[$k]['Sequence']){
							if($ApprovalList[$h]['ActionUser'] == $StaffListResult[$j]['LoginName']){
								if($result[$k]['CodeCat']=="CapRole"){
									if($ApprovalList[$h]['Amount1']!=""){
										$default = "true";
									}
								} else {
									if($ApprovalList[$h]['Amount2']!=""){
										$default = "true";
									}
								}
							}
						}
					}
				}
				echo "<default>".$default."</default></option>";
			}
		}
		
	}
	echo '</item>';

} elseif ($type == "SearchMAItem") {
	$MAHeaderID = $_REQUEST["CNID"];
	$currencyExchange = getCurrencyExchange();
	
	$where = "";
	if($MAHeaderID!='') {
		$where.="and h.ID IN (".$MAHeaderID.") ";
	}
	$sql="SELECT d.CostCat, d.CostSubcat, d.Nomenclate, d.SalesID as SRNum,
		d.Description, d.FromCountry, d.FromCity, d.ToCountry, d.ToCity, d.Currency, d.ExRate_USD, d.Quantity, d.UnitCost, d.UOM,
		d.VendorID, d.ID as MALineID, p.ProductType as CostType, d.OrderType, s.UniversalServiceNumber
		FROM tblCostAnal_Header AS h, tblCostAnal_Details AS d, tblSale as s, tblProduct as p
		WHERE h.ID = d.HeaderID 
		AND s.ID = h.SalesID
		AND s.ProductID = p.ID
		AND h.MA_Status != 'C' $where";
	$MAItemData = getQueryResult($sql);
	
	foreach($MAItemData as $k=>$row) {
			
		if($MAItemData[$k]['CostType']=='Voice'){
			$MAItemData[$k]['CostType']='COSV';
		}else{
			$MAItemData[$k]['CostType']='COSD';
		}
		
		$MAItemData[$k]['BudgetType'] = 'Opex';
		$MAItemData[$k]['CostTypeDesc'] = findCostTypeDesc($MAItemData[$k]['CostType']);
		$MAItemData[$k]['CostCatDesc'] = findCostCatDesc($MAItemData[$k]['CostCat']);
		$MAItemData[$k]['CostSubcatDesc'] = findCostSubcatDesc($MAItemData[$k]['CostSubcat']);
		$MAItemData[$k]['NomenclateDesc'] = findNomenclateDesc($MAItemData[$k]['CostSubcat'],$MAItemData[$k]['Nomenclate']);

		$MAItemData[$k]['FromCountryDesc'] = findCountryDesc($MAItemData[$k]['FromCountry']);
		$MAItemData[$k]['FromCityDesc'] = findCityDesc($MAItemData[$k]['FromCity']);
		$MAItemData[$k]['ToCountryDesc'] = findCountryDesc($MAItemData[$k]['FromCountry']);
		$MAItemData[$k]['ToCityDesc'] = findCityDesc($MAItemData[$k]['ToCity']);
		
		if($MAItemData[$k]['Currency']!=''){
			$MAItemData[$k]['CurrencyDesc'] = $MAItemData[$k]['Currency']." - ".findCurrencyDesc($MAItemData[$k]['Currency']);
		}
		
		if($MAItemData[$k]['UOM']!=''){
			$MAItemData[$k]['UOMDesc'] = findUOMDesc($MAItemData[$k]['UOM']);
		}
		
		if($MAItemData[$k]['OrderType']!=''){
			$MAItemData[$k]['OrderTypeDesc'] = findOrderTypeDesc($MAItemData[$k]['OrderType']);
		}
	
		$MAItemData[$k]['SRNum'] = SRID($MAItemData[$k]['SRNum']);
		$MAItemData[$k]['UniversalServiceNumber'] = $MAItemData[$k]['UniversalServiceNumber'];
		$TotalCost = $MAItemData[$k]['Quantity']*$MAItemData[$k]['UnitCost'];
		$MAItemData[$k]['TotalCost'] = formatNumber($TotalCost,2,1);
		$MAItemData[$k]['TotalCostUSD'] = formatNumber($currencyExchange[$MAItemData[$k]['Currency']]*$TotalCost, 2, 1);
		$MAItemData[$k]['VendorCode'] = findVendorCode($MAItemData[$k]['VendorID']);
		if($MAItemData[$k]['VendorCode']){
			$MAItemData[$k]['VendorName'] = findVendorName($MAItemData[$k]['VendorCode']);
		} else {
			//$MAItemData[$k]['NewVendorName'] = findVendorNameByID($MAItemData[$k]['VendorID']);
			$MAItemData[$k]['VendorName'] = findVendorNameByID($MAItemData[$k]['VendorID']);
		}
	}
	
	$AjaxMAItemData = dyadicArrayToJson($MAItemData);
	echo '{"MAItem":'.$AjaxMAItemData.'}';
	
} elseif ($type == "city") {
 
	$query = mysqli_query($insightDBLink, "SELECT ID, CityName FROM tblCity WHERE CountryID='$countryid' order by CityName");

	header("Content-type: application/xml");
	echo '<?xml version="1.0"?>';
	echo '<item>';	
	while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
		echo "<option><code>".$result['ID']."</code><description>".htmlspecialchars($result['CityName'])."</description></option>";
	//echo "<option><code>0</code><description>Others</description></option>";
	echo '</item>';


} elseif ($type == "title") {
	$name = $_REQUEST["name"];
	$query = "SELECT tblTitle.TitleName FROM tblTitle, tblStaffInfo WHERE tblStaffInfo.Title = tblTitle.ID AND tblStaffInfo.LoginName = '$name'";
	echo getOneCell($query);
	
}  elseif ($type == "SPIDProjectName") {
	$SPID = unformatCode($_REQUEST["SPID"]);
	$query = "SELECT c.CustomerName, r.CustomerName as RFQCustomerName FROM tblRFQ_Project AS r
			  LEFT JOIN tblCustomer AS c ON r.CustomerID = c.ID WHERE r.ID = '$SPID' LIMIT 1";
	$result = getQueryResult($query);
	if (isset($result[0])) {
      if($result[0]["CustomerName"]!=""){
        echo trim($result[0]["CustomerName"]);
      } else {
        echo trim($result[0]["RFQCustomerName"]);
      }
    } else {
	  echo "";
    }

	//echo trim(getOneCell($query));
	
} elseif ($type == "CostItemInfo") {
	
	$id = $_REQUEST["CIID"];
	$id = unformatCode($id);
	$bid = $_REQUEST["BRID"];
	
	$Count = getOneCell("SELECT COUNT(*) FROM tblPCCostItem WHERE ID = '$id'");
	
	if($Count==0){
		echo '{"PrevCostItem":"","LinkedID":"Invalid old cost item ID."}';
		return;
	}
	
	$AjaxItemData = '""';
	$LinkedID = "";
	
	$BRID = getOneCell("select b.ID from tblBRBudget as b, tblBRBudgetLine as l where b.BRStatus NOT IN ('Cancelled') AND b.ID = l.BRID AND l.PrevCostItemID = '$id' LIMIT 1");			
	if($BRID && $BRID != $bid){
		$LinkedID = "Old cost item is occupied by ".BRID($BRID).".";
	} else {
		$OccupyCount = getOneCell("SELECT COUNT(*) FROM tblPCCostItem WHERE ID = '$id' AND OccupyFlag = 1");
		if($OccupyCount>0){
			$PRID = getOneCell("select r.ID from tblPCReqHeader as r, tblPCReqDetail as d where r.ID = d.ReqID AND r.CurrentStep IN (2,3,4,5,8,9,10,13,14,19,20) AND d.PrevCostItemID = '$id' LIMIT 1");
			if($ReqID){
				$LinkedID = "Old cost item is occupied by ".PRID($PRID).".";
			} else {
				$CTID = getOneCell("select ID from tblPCTermReq where CurrentStep IN (2,3,4,5,8,9,10,11) AND PrevCostItemID = '$id' LIMIT 1");		
				if($CTID){
					$LinkedID = "Old cost item is occupied by ".CTID($CTID).".";
				} else {
					$LinkedID = "Old cost item is occupied.";
				}
			}
		} else {
		
			$currencyExchange = getCurrencyExchange();
		
			$query = "SELECT ID as PrevCostItemID, VendorCode, CostType, CostCat, CostSubcat, Nomenclate, SRNum, Description, CCC, SignedCo, AendAddr, BendAddr, Currency, UnitCost, UOM, StartDate, EndDate, Quantity
					  FROM tblPCCostItem WHERE ID = '$id' AND ItemStatus = 'Active' AND OccupyFlag = 0 LIMIT 1";
			$result = getQueryResult($query);
			
			foreach($result as $k=>$row) {
				
				$result[$k]['PrevCostItemID'] = CIID($result[$k]['PrevCostItemID']);

				
				$BillingPeriod = BillingPeriodByUOM($result[$k]['UOM']);
				if($BillingPeriod){
					//$ContractPeriod = 12/$BillingPeriod;
				    $ContractPeriod = $result[$k]['Quantity'] * $BillingPeriod;
				    //$result[$k]['ContractPeriod'] = $ContractPeriod;
				    $result[$k]['ContractPeriod'] = $result[$k]['Quantity'];
				    
				    //$ContractPeriod = $BillingPeriod * $result[$k]['Quantity'];
				    //$ContractPeriod = $result[$k]['Quantity'] * $result[$k]['BillingPeriod'] ;
				    //$result[$k]['ContractPeriod'] = 1;			
				} else {
					$result[$k]['ContractPeriod'] = "";
					$ContractPeriod = 0;
				}
				
				$logger->debug("EndDate " . $result[$k]['EndDate']);
				
				if($result[$k]['EndDate']){
					$ContractStart = strtotime(date("Y-m-d", strtotime($result[$k]['EndDate'])) . " +1 day");
					$result[$k]['ContractStart'] = date("Y-m-d", $ContractStart);
					if($ContractPeriod){
						//$result[$k]['ContractEnd'] = date("Y-m-d",strtotime(date("Y-m-d", $ContractStart) . "+$ContractPeriod month -1 day"));
					    $result[$k]['ContractEnd'] = date("Y-m-d",strtotime("+$ContractPeriod month -1 day", $ContractStart));
					} else {
						$result[$k]['ContractEnd'] = $result[$k]['ContractStart'];
					}
				}
				
				$logger->debug("Quantity " . $result[$k]['Quantity']);
				$logger->debug("BillingPeriod " . $BillingPeriod);
				$logger->debug("ContractPeriod " . $ContractPeriod);
				$logger->debug("ContractStart " . $result[$k]['ContractStart']);
				$logger->debug("ContractEnd " . $result[$k]['ContractEnd']);
				
				$result[$k]['Quantity'] = 1;
				$result[$k]['BudgetType'] = 'Opex';
				$result[$k]['CostTypeDesc'] = findCostTypeDesc($result[$k]['CostType']);
				$result[$k]['CostCatDesc'] = findCostCatDesc($result[$k]['CostCat']);
				$result[$k]['CostSubcatDesc'] = findCostSubcatDesc($result[$k]['CostSubcat']);
				$result[$k]['NomenclateDesc'] = findNomenclateDesc($result[$k]['CostSubcat'],$result[$k]['Nomenclate']);
				
				if($result[$k]['Currency']!=''){
					$result[$k]['CurrencyDesc'] = $result[$k]['Currency']." - ".findCurrencyDesc($result[$k]['Currency']);
				}
				
				if($result[$k]['UOM']!=''){
					$result[$k]['UOMDesc'] = findUOMDesc($result[$k]['UOM']);
				}

				if (is_numeric($result[$k]['SRNum'])) {
					$result[$k]['SRNum'] = SRID($result[$k]['SRNum']);
				} else {
					$result[$k]['ProductCode'] = $result[$k]['SRNum'];
					$result[$k]['SRNum'] = '';
				}
				$TotalCost = $result[$k]['Quantity']*$result[$k]['UnitCost'];
				$result[$k]['TotalCost'] = formatNumber($TotalCost,2,1);
				$result[$k]['ExRate_USD'] = $currencyExchange[$result[$k]['Currency']];
				$result[$k]['TotalCostUSD'] = formatNumber($result[$k]['ExRate_USD']*$TotalCost, 2, 1);
				$result[$k]['VendorName'] = findVendorName($result[$k]['VendorCode']);
				
				
				$AendAddr = $result[$k]['AendAddr'];
				$result[$k]['FromAddress1'] = substr($AendAddr,0,99);
				$result[$k]['FromAddress2'] = substr($AendAddr,100,199);
				$result[$k]['FromAddress3'] = "";
				$result[$k]['FromCountry'] = "";
				$result[$k]['FromCity'] = "";
				
				$BendAddr = $result[$k]['BendAddr'];
				$result[$k]['ToAddress1'] = substr($BendAddr,0,99);
				$result[$k]['ToAddress2'] = substr($BendAddr,100,199);
				$result[$k]['ToAddress3'] = "";
				$result[$k]['ToCountry'] = "";
				$result[$k]['ToCity'] = "";
				
				$result[$k]['MALineID'] = "";
				
			}
			
			$AjaxItemData = dyadicArrayToJson($result);
		
		}
	}	
	
	echo '{"PrevCostItem":'.$AjaxItemData.',"LinkedID":"'.$LinkedID.'"}';
	
} 
elseif ($type =='AutoGen_Checker') {
 #Joseph Task 31956 
#echo $_GET['PrevVendorCode']." - ".$_GET['PrevCostType'];
	 $GenValue = checkAutoGen($_GET['PrevVendorCode'],$_GET['PrevCostType']);
	if($GenValue){ echo 1;}else{ echo 0; }
}
elseif ($type =='checkOldCIShipTo'){
	$oldCI = unformatCode($_GET["CIID"]);
	$OldCIShipTo = "";
	$sql = "SELECT ShipToLoc FROM tblPCReqDetail d, tblPCReqHeader h, tblPCCostItem ci where ci.id = $oldCI and ci.ReqDetailID = d.ID and d.ReqID = h.id";
	$query = mysqli_query($insightDBLink, $sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$OldCIShipTo = $value["ShipToLoc"];
		}
	}
	echo $OldCIShipTo;
}

elseif ($type =='CostSaving') {
	#31956 Cost Saving
	$oldCI = unformatCode($_GET["CIID"]);
	$newCost = $_GET["Cost"] ?? 0;
	$saving = 0;
	
	$sql = "SELECT UnitCost, UOM FROM tblPCCostItem WHERE id = $oldCI";
	$query = mysqli_query($insightDBLink, $sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			//$saving = ($value["UnitCost"] ?? 0 ) - $newCost;
		    $unitcost = $value["UnitCost"];
		    $UOM = $value["UOM"];
		}
	}
	//echo $saving;
	echo '{"UnitCost":'.$unitcost.',"UOM":"'.$UOM.'"}';
}

elseif ($type =='PrevCostItemDup') {
	$CIIDS = $_GET["CIID"];
	$CIID = explode(",", $CIIDS);
	foreach ($CIID as $i => $value) {
		$CIID[$i] = unformatCode($CIID[$i]);
		if($CIID[$i]==0 || $CIID[$i]==''){
			unset($CIID[$i]);
		} else {
			$sql = "SELECT ID FROM tblPCCostItem WHERE ID =".$CIID[$i];
			$query = mysqli_query($insightDBLink, $sql);	
			$resultnum = mysqli_num_rows($query);
			
			if($resultnum==0){
				echo CIID($CIID[$i])." is invalid.";
				return;
			}
		}
	}
	
	if(count($CIID)>0){
		$CIID = implode(",", $CIID);
		$sql = "SELECT l.PrevCostItemID, b.ID FROM tblBRBudget as b, tblBRBudgetLine as l WHERE b.ID=l.BRID AND b.CurrentStep>1 AND l.PrevCostItemID IN ($CIID) GROUP BY b.ID, l.PrevCostItemID ORDER BY l.PrevCostItemID ASC, b.ID";
		$query = mysqli_query($insightDBLink, $sql);	
		$resultnum = mysqli_num_rows($query);
		if($resultnum>0){
			while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
				echo CIID($result['PrevCostItemID']).' is duplicated in '.BRID($result['ID']).".<br/>";
		} else {
			$sql = "SELECT ID FROM tblPCCostItem WHERE ID IN ($CIID) AND (ItemStatus != 'Active' OR OccupyFlag != 0) ORDER BY ID ASC";
			$query = mysqli_query($insightDBLink, $sql);	
			$resultnum = mysqli_num_rows($query);
			
			if($resultnum>0){
				while ($result = mysqli_fetch_array($query,MYSQLI_ASSOC))
				echo CIID($result['ID'])." must be active and occupied.<br/>";
			} else {			
				echo 0;
			}
		}
	} else {
		echo 0;
	}
}
elseif ($type == 'getUSN') {
    $SRNum = $_GET["SRNum"];
    $SRNum = unformatCode($SRNum);
    $USN = "";
    $sql = "SELECT UniversalServiceNumber FROM tblSale WHERE ID = $SRNum";
    $query = mysqli_query($insightDBLink, $sql);
    if ($query) {
        while ($value = mysqli_fetch_array($query)) {
            $USN = $value["UniversalServiceNumber"];
        }
    }
    echo $USN;
}
else if ( $type == 'checkSR') {
    $USNNum = $_GET["USNNum"];
    //$result = validateUSN($USNNum);
    $SRNum = "";
    $sql = "SELECT Max(ID) AS ID FROM tblSale WHERE UniversalServiceNumber = '$USNNum'";
    $query = mysqli_query($insightDBLink, $sql);
    if ($query) {
        while ($value = mysqli_fetch_array($query)) {
            $SRNum = $value["ID"];
        }
    }
    echo $SRNum;
}
else if ( $type == 'checkUSN') {
    $USNNum = $_GET["USNNum"];
    //$result = validateUSN($USNNum);
    $SRNum = "";
    $SubscriptionCount = 0;
    $sql = "SELECT Max(ID) AS ID FROM tblSale WHERE UniversalServiceNumber = '$USNNum'";
    $query = mysqli_query($insightDBLink, $sql);
    if ($query) {
        while ($value = mysqli_fetch_array($query)) {
            $SRNum = $value["ID"];
        }
    }
    
    if ( $SRNum == "") {
        $SubscriptionCount = getBPSubscriptions($USNNum);
    }
    //echo $SRNum;
    echo json_encode([
        "SubscriptionCount" => $SubscriptionCount,
        "SRNum"           => $SRNum
    ]);
    //echo "{subscription_id:$SubscriptionID;SRNum:$SRNum}";
}

function CTID($value)
{
	return "CT" . str_pad($value, 8, "0", STR_PAD_LEFT);
}

function getBPSubscriptions($USNNum) {
    global $logger;
    
    $response = getTykRes("/billingplatform/subscriptions?usn=$USNNum", null);
    //$response = getTykRes("/billingplatform/subscriptions/K0000184", null);
    $responseInfo = $response['Info'];
    $jsonBody = json_decode($response['Body']);
    //$logger->debug("HTTP Code : ". $responseInfo['http_code']);
    
    if($responseInfo['http_code'] == 200) {
        return $jsonBody->count;
    } else {
        $logger->error("failed to call /billingplatform/subscriptions/$USNNum, code=".$responseInfo['http_code'].", error=". $jsonBody->error);
    }
    return array();
    
}

?>
