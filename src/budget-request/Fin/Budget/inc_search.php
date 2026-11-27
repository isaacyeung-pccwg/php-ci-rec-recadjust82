<?php
// Task 24617 Kavis Yiu 2014-12-03 Done
// Task       Kavis yiu 2014-12-12 Done
// Task 28681 Kavis yiu 2015-04-30 Done
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
include_once("LogFunction.php");
global $logger;
global $insightDBLink;
global $PHP_AUTH_USER;

if (isset($action) && $action == "copy") {
	$new_id = cpyBR($ID, $PHP_AUTH_USER);
	if ($new_id) {
		echo "<img src=\"okay-icon.gif\" />New Budget Approval is copied sucessfully. Reference number is ";
		echo "<a href=\"budget_approval.php?id=$new_id\" target=\"blank\" style=\"font-weight:bold\">".BRID($new_id)."</a>!!";
		echo "</p><p style=\"margin-top:15px\">";
		echo "<input type=\"button\" value=\"Exit\" onclick=\"javascript:window.close()\" class=\"W100\">";
		echo "</p></center>
			</body>
			</html>";
	}
	exit();
}

if(isset($_POST['isSearch']) && $_POST['isSearch']=='Y'){
  $IsMyAction = $_POST['IsMyAction'];
  $str_view_only = "View Only";
  $bln_view_only = ($Role==$str_view_only);

  // 处理查询条件
  $where = '';
  $where_ac = '';
  $where_ci = '';
  $where_step = '';
  $where_sr = '';

  if($_POST['BRID']!=''){
    $where .="and b.ID ='".$_POST['BRID']."' ";
  }
  if($_POST['BudgetStatus']!="" ) {
    //$where .="and BRStatus='".$_POST['BudgetStatus']."' ";
	$where .="and b.CurrentStep IN (SELECT Sequence FROM tblGenericCode WHERE CodeType='BRStatus' AND CodeCat='Status2' AND Description ='".$_POST['BudgetStatus']."') ";
  }  
  if($_POST['SalesProjectID']!=''){
    $where .="and SalesProjectID = '".unformatCode($_POST['SalesProjectID'])."' ";
  }
  if($_POST['ProjectNum']!=''){
    $where .="and ProjectNum like '%".$_POST['ProjectNum']."%' ";
  }
  if($_POST['ProjectName']!=''){
    $where .="and ProjectName like '%".$_POST['ProjectName']."%' ";
  }
  if($_POST['ProjectManager']!=''){
    $where .="and ProjectManager = '".$_POST['ProjectManager']."' ";
  }
  if($_POST['ProjectInitiator']!=''){
    $where .="and ProjectInitiator = '".$_POST['ProjectInitiator']."' ";
  }
  if($_POST['ProjectSponsor']!=''){
    $where .="and ProjectSponsor = '".$_POST['ProjectSponsor']."' ";
  }
  
  //Alan Ko
  //if($_POST['Requester']!=''){
  if(ISSET($_POST['Requester']) && $_POST['Requester']!='' && ISSET($_POST['BRID']) && $_POST['BRID']!=''){
    $where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Requester']."' and Role = 'Requester' and LevelInd = 'BR' and referenceid=".$_POST['BRID']. ") ";
  } else if(ISSET($_POST['Requester']) && $_POST['Requester']!=''){
	$where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Requester']."' and Role = 'Requester' and LevelInd = 'BR') ";
  }
  
  //Alan Ko
  //if($_POST['Approver']!=''){
  if(ISSET($_POST['Approver']) && $_POST['Approver']!='' && ISSET($_POST['BRID']) && $_POST['BRID']!=''){
    $where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Approver']."' and Role = 'Approver' and LevelInd = 'BR' and referenceid=".$_POST['BRID']. ") ";
  }else if (ISSET($_POST['Approver']) && $_POST['Approver']!=''){
	$where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Approver']."' and Role = 'Approver' and LevelInd = 'BR') ";
  }
  
  //Alan Ko
  //if($_POST['Verifier']!=''){
  if(ISSET($_POST['Verifier']) && $_POST['Verifier']!='' && ISSET($_POST['BRID']) && $_POST['BRID']!=''){
    $where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Verifier']."' and Role = 'Verifier' and LevelInd = 'BR' and referenceid=".$_POST['BRID']. ") ";
  }else if(ISSET($_POST['Verifier']) && $_POST['Verifier']!=''){
	$where_ac .="and b.ID in (SELECT ReferenceID From tblPCActFlow WHERE ActionUser = '".$_POST['Verifier']."' and Role = 'Verifier' and LevelInd = 'BR') ";
  }
  // Kavis: task 24617
  if(ISSET($_POST['Creator']) && $_POST['Creator']!=''){
	$where_ac .=" and b.CreateUser = '".$_POST['Creator']."' ";
  }
  
  //Alan Ko
  if(ISSET($_POST['PopID']) && $_POST['PopID']!='' && ISSET($_POST['BRID']) && $_POST['BRID']!=''){
	$where_ac .=" and b.ID IN (SELECT BRID FROM tblBRBudgetLine l, tblPCCostItem i WHERE l.PrevCostItemID = i.ID AND (i.PopID = '".$_POST['PopID']."' OR i.PopID_Bend = '".$_POST['PopID']."') and referenceid=".$_POST['BRID']. ") ";  
  // Kavis: task 
  }else if(ISSET($_POST['PopID']) && $_POST['PopID']!=''){
	$where_ac .=" and b.ID IN (SELECT BRID FROM tblBRBudgetLine l, tblPCCostItem i WHERE l.PrevCostItemID = i.ID AND (i.PopID = '".$_POST['PopID']."' OR i.PopID_Bend = '".$_POST['PopID']."'))";
  }
  
  //Alan Ko
  //if($_POST['wo']!=''){
  if(ISSET($_POST['wo']) && $_POST['wo']!='' && ISSET($_POST['BRID']) && $_POST['BRID']!=''){
    $where_ac .=" and b.ID IN (SELECT BRID FROM tblBRBudgetLine WHERE WONum = '".$_POST['wo']. "' and referenceid=".$_POST['BRID']. ") ";
  // Kavis: task 28681
  }else if(ISSET($_POST['wo']) && $_POST['wo']!=''){
	$where_ac .=" and b.ID IN (SELECT BRID FROM tblBRBudgetLine WHERE WONum = '".$_POST['wo']."')";
  }
  
  if(ISSET($_POST['FmCreateDate_day']) && $_POST['FmCreateDate_day'] && ISSET($_POST['FmCreateDate_month']) && $_POST['FmCreateDate_month'] && ISSET($_POST['FmCreateDate_year']) && $_POST['FmCreateDate_year']){
	$where_ac .="and b.CreateDate >= '".date("Y-m-d H:i:s", mktime(0, 0, 0, $_POST['FmCreateDate_month'],$_POST['FmCreateDate_day'], $_POST['FmCreateDate_year']))."' ";
  }
  
  if(ISSET($_POST['ToCreateDate_day']) && $_POST['ToCreateDate_day'] && ISSET($_POST['ToCreateDate_month']) && $_POST['ToCreateDate_month'] && ISSET($_POST['ToCreateDate_year']) && $_POST['ToCreateDate_year']){
	$where_ac .="and b.CreateDate <= '".date("Y-m-d H:i:s", mktime(23, 59, 59, $_POST['ToCreateDate_month'],$_POST['ToCreateDate_day'], $_POST['ToCreateDate_year']))."'";
  }
  
  if(ISSET($_POST['SRNum']) && $_POST['SRNum']!=''){
    $where_sr .="and l.SRNum='".unformatCode($_POST['SRNum'])."' ";
  }
  
  if(ISSET($_POST['CostType']) && $_POST['CostType']!=''){
    $where_sr .="and l.CostType='".$_POST['CostType']."' ";
  }
  
  if(ISSET($_POST['USN']) && $_POST['USN']!=''){
      $where_sr .="and l.UniversalServiceNumber='".$_POST['USN']."' ";
  }
  
  
  // for view only tab only
  /*if($_POST['PONum']!=''){
    $where_ci .="and c.PONum like '%".$_POST['PONum']."%' ";
  }
  if($_POST['SRNum']!=''){
    $where_ci .="and c.SRNum='".$_POST['SRNum']."' ";
  }
  if($_POST['CostItemID']!=''){
    $where_ci .="and c.ID='".$_POST['CostItemID']."' ";
  }
  if($_POST['VendorReference']!=''){
    $where_ci .="and (c.VendorDocNum like '%".$_POST['VendorReference']."%' or c.VendorCircuitID like '%".$_POST['VendorReference']."%') ";
  }  
  if($_POST['PRID']!=''){
    $where_pr .="and r.ReqID='".$_POST['PRID']."' ";
  }*/
  
  if (isset($PHP_AUTH_USER) && $_POST["Role"] && !$bln_view_only) {
	// 处理 My Action 和其它查询
	if ($IsMyAction=="Y") {
		$login_names[] = $PHP_AUTH_USER;
        $i_s_step = findRoleByDesc($_POST["Role"], "Sequence", "BRStatus");
        $where_step = "AND b.CurrentStep IN ('".implode("','",$i_s_step)."') ";
		$ref_ids = findReferenceIds($_POST["Role"], $login_names, $IsMyAction);
        $where .= "AND b.ID IN (";
        $where .= $ref_ids ? implode(",", $ref_ids) : "''";
        $where .= ") ";
	} else {
		//$group_id = findRoleByDesc($_POST["Role"], "CodeValue", "BRStatus");
		//var_dump($group_id);
		//$login_names = getTeamMembers($PHP_AUTH_USER, $group_id[0]); // always get the first one since group id should not have more than one
//		$ref_ids = getTeamMembersBRID($PHP_AUTH_USER, $_POST["Role"]);
		//var_dump($login_names);//$login_names[] = $PHP_AUTH_USER; // always get the first one since group id should not have more than one
        $where .= "AND b.ID IN (";
        $where .= getTeamMembersBRIDSubquery($PHP_AUTH_USER, $_POST["Role"]);
        $where .= ") ";
	}
	//$ref_ids = findReferenceIds($_POST["Role"], $login_names, $IsMyAction); 
    
	//Alan Ko

  }
  
  if ($bln_view_only) {
	
	$ISOSQL = "SELECT Filter1 FROM tblStaffGps WHERE GroupID = 'BRO' AND LoginName='$PHP_AUTH_USER'";
	$Filter = getOneCell($ISOSQL);
	if ($Filter =="ALL"){
		$Filter = "";
	} else {
		$Filter = "AND s.Region IN ('".str_replace(",","','",$Filter)."') ";
	}
	//echo $Filter."<BR>";
	//$ISOSQL2 = "SELECT DISTINCT i.ID From tblPCActFlow as f, tblISInvoice as i , tblStaffGps as s 
	//Alan Ko
	$ISOSQL2 = "SELECT DISTINCT i.ID From tblPCActFlow as f, tblBRBudget as i , tblStaffGps as s
	WHERE i.ID = f.ReferenceID AND s.LoginName = f.ActionUser AND f.Role = 'Requester' and f.LevelInd = 'BR' AND s.GroupID = 'BRR' $Filter";
	$query = mysqli_query($insightDBLink, $ISOSQL2);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ID"];	
		}
	} else {
		return false;
	}
	
	//Alan Ko
	if($_POST['BRID']!=''){
	   //no need for "IN" clause	
	}else{
	  $where .= "AND b.ID IN (";
	  $where .= isset($ids) && $ids ? implode(",", $ids) : "''";
	  $where .= ") ";
	}
  }
  
  $fields  ="b.ID,b.SalesProjectID,b.ProjectNum,b.ProjectName,b.BRStatus,b.ProjectManager,b.ProjectInitiator,b.ProjectSponsor,";
  $fields .="b.Description,b.RequestedCapEx,b.RequestedOpEx,b.ApprovedCapEx,b.ApprovedOpEx,b.AllocatedCapEx,b.AllocatedOpEx,b.CreateUser,b.CreateDate,b.LastUpdUser,b.LastUpdDate, b.CurrentStep,y.LogDate,b.UrgentFlag";
  $sql_join = "";
  /*if ($where_ci || $where_pr) {
	$sql_join .= "LEFT JOIN tblISInvLine l ON inv.ID = l.InvoiceID 
		LEFT JOIN tblISMatchCI m ON l.ID = m.InvLineID 
		LEFT JOIN tblPCCostItem c ON m.CostItemID = c.ID ";
  }*/
  if ($where_sr) {
	$sql_join .= "LEFT JOIN tblBRBudgetLine l ON l.BRID = b.ID ";
  }

  $sql_join .= "LEFT JOIN (SELECT * FROM (SELECT ReferenceID, LogDate FROM tblPCEventLog WHERE LevelInd = 'BR' AND DocType = 'STATUS' AND ACTION = 'Submit' ORDER BY ReferenceID, LogDate DESC) x GROUP BY ReferenceID) y ON b.ID = y.ReferenceID ";

  //$search_sql = "SELECT DISTINCT $fields FROM tblISInvoice inv $sql_join WHERE 1 $where $where_ac $where_ci $where_pr $where_step ORDER BY inv.ID ASC";
  
  $search_sql = "SELECT DISTINCT $fields FROM tblBRBudget b $sql_join WHERE 1 $where $where_ac $where_ci $where_sr $where_step ORDER BY b.UrgentFlag = 0, b.UrgentFlag, b.ID ASC LIMIT 1001";
  $startTime = microtime(true); //profiling
  $ListData = getQueryResult($search_sql);
  $logger->debug("Search SQL Time:  " . number_format(( microtime(true) - $startTime), 4) . " Seconds\n"); //profiling
  //echo $search_sql; 

    $brStatusDescMap = getBRStatusDescMap();

  /*
  // 查询相关的 Line
  $InvoiceIds = '';
  $InvLineData = array();
  foreach($ListData as $row) {
    $InvoiceIds .= $row['ID'].',';
  }
  if($InvoiceIds!='' ){
    $InvoiceIds = substr($InvoiceIds, 0, (strlen($InvoiceIds)-1) );
    $line_sql = "SELECT * FROM tblISInvLine WHERE InvoiceID in(".$InvoiceIds.") ORDER BY InvoiceID ";
    $InvLineData = getQueryResult($line_sql);
  }
  // echo $line_sql;
  */
    $startTime = microtime(true); //profiling
  foreach($ListData as $k=>$row ){
    $ListData[$k]['DisplayID']=BRID($row['ID']);
	$ListData[$k]['SalesProjectID']=SPID($row['SalesProjectID']);
	if($ListData[$k]['BRStatus']!='Denied'){
		$ListData[$k]['BRStatus']=$brStatusDescMap[$row['CurrentStep']];
	}
    /*$TotalAmountStatus = array(
      'Processing'=>array('num'=>0,'amount'=>'0'),'Processed'=>array('num'=>0,'amount'=>'0'),
      'Dropped'=>array('num'=>0,'amount'=>'0'),'OnHold'=>array('num'=>0,'amount'=>'0'),
      'Dispute'=>array('num'=>0,'amount'=>'0'),
    );*/
    // 处理分类统计数据
    /*foreach($InvLineData as $line ){
      if($line['InvoiceID']==$row['ID']){
        $amount = $line['InvAmount'];
        if($line['LineStatus']!='Vouchered'){
          $TotalAmountStatus['Processing']['amount'] = floatval($TotalAmountStatus['Processing']['amount'])+floatval($amount);
          $TotalAmountStatus['Processing']['num'] = intval($TotalAmountStatus['Processing']['num'])+1;
        }
        if($line['LineStatus']=='Vouchered') {
          $TotalAmountStatus['Processed']['amount'] = floatval($TotalAmountStatus['Processed']['amount'])+floatval($amount);
          $TotalAmountStatus['Processed']['num'] = intval($TotalAmountStatus['Processed']['num'])+1;
        }
        if($line['LineStatus']=='Dropped') {
          $TotalAmountStatus['Dropped']['amount'] = floatval($TotalAmountStatus['Dropped']['amount'])+floatval($amount);
          $TotalAmountStatus['Dropped']['num'] = intval($TotalAmountStatus['Dropped']['num'])+1;
        }
        if($line['LineStatus']=='On-hold') {
          $TotalAmountStatus['OnHold']['amount'] = floatval($TotalAmountStatus['OnHold']['amount'])+floatval($amount);
          $TotalAmountStatus['OnHold']['num'] = intval($TotalAmountStatus['OnHold']['num'])+1;
        }
        if($line['LineStatus']=='Dispute') {
          $TotalAmountStatus['Dispute']['amount'] = floatval($TotalAmountStatus['Dispute']['amount'])+floatval($amount);
          $TotalAmountStatus['Dispute']['num'] = intval($TotalAmountStatus['Dispute']['num'])+1;
        }
      }
    }*/
	$ListData[$k]["RequestedCapEx"] 	= formatNumber($row["RequestedCapEx"],2,1);
	$ListData[$k]["RequestedOpEx"] 		= formatNumber($row["RequestedOpEx"],2,1);
	
	if($row['CurrentStep'] >= 11){
		$ListData[$k]["ApprovedCapEx"] = formatNumber($row["ApprovedCapEx"],2,1);
		$ListData[$k]["RemainingCapEx"] = formatNumber($row["ApprovedCapEx"]-$row["AllocatedCapEx"],2,1);
		
		$ListData[$k]["ApprovedOpEx"] = formatNumber($row["ApprovedOpEx"],2,1);
		$ListData[$k]["RemainingOpEx"] = formatNumber($row["ApprovedOpEx"]-$row["AllocatedOpEx"],2,1);
	} else {
		$ListData[$k]["ApprovedCapEx"] = "N/A";
		$ListData[$k]["RemainingCapEx"] = "N/A";
		
		$ListData[$k]["ApprovedOpEx"] = "N/A";
		$ListData[$k]["RemainingOpEx"] = "N/A";
	}
	
	$ListData[$k]["ProjectManager"] 	= getUserFullNameWithCache($row["ProjectManager"]);
	$ListData[$k]["ProjectInitiator"] 	= getUserFullNameWithCache($row["ProjectInitiator"]);
	$ListData[$k]["ProjectSponsor"] 	= getUserFullNameWithCache($row["ProjectSponsor"]);
	$ListData[$k]["CreateUser"] 		= getUserFullNameWithCache($row["CreateUser"]);
	$ListData[$k]["LogDate"] 		= $row['LogDate'];

	switch ($row['UrgentFlag']) {
      case 0:
        $ListData[$k]["Priority"] 		= 'Routine';
        break;
      case 1:
        $ListData[$k]["Priority"] 		= 'Urgent';
        break;
      case 2:
        $ListData[$k]["Priority"] 		= 'Fast Track';
        break;
      default:
        $ListData[$k]["Priority"] 		= 'Routine';
    }
  }
    $logger->debug("Search Result Time:  " . number_format(( microtime(true) - $startTime), 4) . " Seconds\n"); //profiling
}

// 处理表头字段
$dataHeader = array();
//$dataHeader["PrintIS"]="&nbsp;";
$dataHeader['DisplayID']='Budget Request ID';
$dataHeader['BRStatus']='Budget Request Status';
$dataHeader["Priority"]="Priority";
$dataHeader['SalesProjectID']='Sales Project ID';
$dataHeader['ProjectNum']='Project No';
$dataHeader['ProjectName']='Project Name';
$dataHeader['Description']='Budget Description';
$dataHeader['RequestedCapEx']='Requested Capex Amount (USD)';
$dataHeader['RequestedOpEx']='Requested Opex Amount (USD)';
$dataHeader['ApprovedCapEx']='Approved Capex Amount (USD)';
$dataHeader['ApprovedOpEx']='Approved Opex Amount (USD)';
$dataHeader['RemainingCapEx']='Remaining Capex Amount (USD)';
$dataHeader['RemainingOpEx']='Remaining Opex Amount (USD)';
$dataHeader['ProjectManager']='Project Manager';
$dataHeader['ProjectInitiator']='Project Initiator';
$dataHeader['ProjectSponsor']='Project Sponsor';

$dataHeader["CreateUser"]="Creator";
$dataHeader["LogDate"]="Submitted Date";
if (isset($ListData) && $ListData) {
  if ($Role=="Requester") {
    $dataHeader["Copy"]="Copy";
  }
  /*if ($Role!="View Only") {
      $dataHeader["PrintIS"]="&nbsp;";
  }*/
}

// 需要显示为 货币格式的字段
$currencyFieldArr = array();
//$currencyFieldArr = array('UnitCost','Quantity','USDAmount');
// 需要显示为日期的字段
$dateFieldArr = array();
//$dateFieldArr = array('InvoiceDate','DueDate','LastPayDate');
// 控制表头字段长度
$listLength = array('DisplayID'=>60,
	'BRStatus'=>100,
	'NettingFlag'=>60,
	'SignedCoName'=>200,
	'VendorName'=>200, 
	'InvoiceNum'=>110,
	'InvoiceDate'=>90, 
	'DueDate'=>90, 
	'Currency'=>100,
	'InvoiceAmount'=>100,
	'PaidAmount'=>100,
	'CNOffsetAmount'=>100,
	'WithholdAmount'=>100,
	'PaymentAmount'=>100,
	'LastPayDate'=>90,
	'Creator'=>150,
	'FunVerifier'=>150,
	'CNVerifier'=>150);

// 读取货币列表
/*$CurrencyArrTemp = getCurrency('N');
$CurrencyArr = array();
foreach($CurrencyArrTemp as $row ) {
  $CurrencyArr[$row[0]] = $row[1];
}
*/
function findReferenceIds($role, $arr_names, $IsMyAction=NULL) {
    global $insightDBLink;
    global $logger;

	$sql = "SELECT DISTINCT p.ReferenceID FROM tblPCActFlow as p, tblBRBudget as b 
		WHERE p.ReferenceID = b.ID AND p.LevelInd = 'BR' AND p.Role = '$role' AND p.ActionUser IN ('".implode("','", $arr_names)."')"; 
	if($IsMyAction=="Y"){
		if($role=='Requester'){
			$sql .= " AND p.Sequence = b.CurrentStep";
		} else {
			$sql .= " AND p.Sequence = b.CurrentStep AND (StatusName = 'NO' OR StatusName = 'On-hold')";
		}
	}
	$logger->debug(str_replace("\n", "", $sql));
	$query = mysqli_query($insightDBLink, $sql);
	if ($query) {
		while ($value = mysqli_fetch_array($query)) {
			$ids[] = $value["ReferenceID"];	
		}
		return $ids ?? "";
	} else {
		return false;
	}
}


function cpyBR($cpy_id, $action_user) {
    global $insightDBLink;
	$date_time = date("Y-m-d H:i:s", time());
	$BRStatus = getBRStatusDescription(1);
 	// tblBRBudget
	$sql = "INSERT INTO tblBRBudget (SalesProjectID, ProjectNum, ProjectName, Description, Justification, ImpactDesc, 
			RequestedCapEx, RequestedOpEx, ProjectManager, ProjectInitiator, ProjectSponsor,
			CurrentStep, BRStatus, CreateUser, CreateDate, LastUpdUser, LastUpdDate) 
		SELECT 
			SalesProjectID, ProjectNum, ProjectName, Description, Justification, ImpactDesc, 
			RequestedCapEx, RequestedOpEx, ProjectManager, ProjectInitiator, ProjectSponsor,
			'1', '$BRStatus', '$action_user', '$date_time', '$action_user', '$date_time'
		FROM tblBRBudget
		WHERE ID = $cpy_id";
    dbInsert($insightDBLink, $sql);
	$new_id = dbLastInsertId($insightDBLink);

	// tblPCActFlow
	InsertApproverPCActFlow($new_id, $action_user);
	
	$old_ln_ids = getBRLineId($cpy_id);
	foreach ($old_ln_ids as $old_ln_id) {
		// tblBRBudgetLine
		$sql = "INSERT INTO tblBRBudgetLine (
				BRID,  MALineID, LineNum,  BudgetType, VendorCode, NewVendorName, 				
				CostType,  CostCat, CostSubcat, Nomenclate, SRNum, Description, CCC, SignedCo,
				FromAddress1, FromAddress2, FromAddress3, FromCountry, FromCity, 
				ToAddress1, ToAddress2, ToAddress3, ToCountry, ToCity, 
				Currency, ExRate_USD, UnitCost, UOM, Quantity, ContractPeriod, UniversalServiceNumber,
				CreateUser, CreateDate, LastUpdUser, LastUpdDate) 
			SELECT 
				$new_id,  l.MALineID, l.LineNum,  l.BudgetType, l.VendorCode, l.NewVendorName,
				l.CostType,  l.CostCat, l.CostSubcat, l.Nomenclate, l.SRNum, l.Description, l.CCC, rc.ID,
				l.FromAddress1, l.FromAddress2, l.FromAddress3, l.FromCountry, l.FromCity,
				l.ToAddress1, l.ToAddress2, l.ToAddress3, l.ToCountry, l.ToCity,
				l.Currency, e.Rate, l.UnitCost, l.UOM, l.Quantity, l.ContractPeriod, l.UniversalServiceNumber,
				'$action_user', '$date_time', '$action_user', '$date_time'
			FROM tblBRBudgetLine l
			LEFT JOIN tblExchange e on l.Currency = e.CurrencyFrom and e.CurrencyTo='USD'
			LEFT JOIN tblRegisteredCo rc on l.SignedCo = rc.ID AND rc.ActiveBR = 1
			WHERE l.ID = $old_ln_id";
      dbInsert($insightDBLink, $sql);
		
	}
 	return $new_id;
}

function getBRLineId($id) {
    global $insightDBLink;
	$sql = "SELECT ID FROM tblBRBudgetLine WHERE BRID = $id";
	$result = dbSelect($insightDBLink, $sql);
	if ($result) {
        foreach ($result as $value) {
			$ids[] = $value["ID"];	
		}
		return $ids;
	} else {
		return false;
	}
}

function getBRStatus2Description($Sequence) {
	$sql = "SELECT Description from tblGenericCode where CodeType='BRStatus' AND CodeCat='Status2' AND ActiveFlag=1 AND Sequence='$Sequence'";
	$query = getOneCell($sql);
	if ($query) {
		return $query;
	} else {
		return false;
	}		
}

function getBRStatusDescMap() {
    global $insightDBLink;
    $brStatusMap = array();
    $sql = "SELECT DISTINCT Sequence, Description from tblGenericCode where CodeType='BRStatus' AND CodeCat='Status2' AND ActiveFlag=1";
    $result = dbSelect($insightDBLink, $sql);
    if ($result) {
        foreach ($result as $value) {
            $brStatusMap[$value["Sequence"]] = $value["Description"];
        }
    }
    return $brStatusMap;
}

function getUserFullNameWithCache($login) {
    global $fullname_cache;

    if (!isset($fullname_cache[$login])) {
        $fullname_cache[$login] = getUserFullName($login);
    }
    return $fullname_cache[$login];
}

?>