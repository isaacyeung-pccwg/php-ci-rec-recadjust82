<?php
// 查询变量
global $insightDBLink;
//$ParentObject = $_REQUEST['to'];
$SearchData = array();

if(isset($_POST['IsSearch']) && $_POST['IsSearch']=='Y') {
	$where='';
	$JoinStr = '';
    
	if(trim($_POST['SalesProjectID'])!='') {
		$where.="AND p.ID='".unformatCode($_POST['SalesProjectID'])."' ";
    }
	
	if(trim($_POST['CustomerName']) != "") {
		$result = mysqli_query($insightDBLink,"SELECT '-1' as ID UNION SELECT ID FROM tblCustomer WHERE CustomerName like '%".$_POST['CustomerName']."%'");
		$CustomerIDList = array();
		while($row = mysqli_fetch_object($result)){
			$CustomerIDList[] = $row->ID;
		}
		$where.= "AND p.CustomerID IN ('".implode("','", $CustomerIDList)."') ";
	}
	
	if(trim($_POST['SignedBDM']) != "") {
		$result = mysqli_query($insightDBLink, "SELECT '-1' as ReferenceID UNION SELECT ReferenceID FROM tblPCActFlow WHERE LevelInd = 'RFQReq' AND Sequence = '1' AND ActionUser = '".$_POST['SignedBDM']."'");
		$BDMProjectID = array();
		while($row = mysqli_fetch_object($result)){
			$BDMProjectID[] = $row->ReferenceID;
		}
		if (sizeof($BDMProjectID)>0) $where .=  "AND p.ID IN (".implode(",", $BDMProjectID).") ";
	}
	
    if(trim($_POST['SRNum'])!='') {		
		$where .= "AND c.SalesID = '".unformatCode($_POST['SRNum'])."' ";
    }
	
	$JoinStr .= "left join tblRFQ_Request AS r on p.ID = r.ProjectID 
				left join tblRFQ_Solution AS s on s.RequestID = r.ID 
				left join tblRFQ_Component AS c on c.SolutionID = s.ID";
	
	if(trim($_POST['UniversalServiceNumber'])!='') {
	    $JoinStr .= " left join tblSale on tblSale.ID = c.SalesID";
	    $where .= "AND tblSale.UniversalServiceNumber = '". $_POST['UniversalServiceNumber'] ."' ";
	}
    
    $filed = 'p.ID, p.CustomerID, p.CustomerName, p.SaleStatusID, 
						p.CurrentStep, 
						p.RequirementSummary, 
						p.Currency, 
						p.MRC, 
						p.NRC, 
						p.ContractTerm, 
						p.IRU, 
						p.LastUpdDate, 
						p.LastUpdUser';
	
	$search_sql = "SELECT ".$filed." FROM tblRFQ_Project AS p $JoinStr
	WHERE c.SalesID <> 0 ".$where." GROUP BY p.ID ORDER BY p.ID DESC";
	
	$SearchData = getQueryResult($search_sql);
	//echo $search_sql;
    
}

function getBDMList() {
	$sql = "SELECT tblReportingLevel.LoginName		
			FROM tblReportingLevel 
			LEFT OUTER JOIN tblStaffInfo a ON a.LoginName = tblReportingLevel.LoginName
			WHERE a.LoginName is not NULL and tblReportingLevel.Department = 'SAS' and (a.DateQuit >= now( ) OR a.DateQuit IS NULL OR a.DateQuit = '0000-00-00')  
			order by a.StaffNameLast, a.StaffNameFirst, a.StaffNickname asc";
			
	//Remove Criteria OR a.DateQuit = ''
	$Data = getQueryResult($sql);
	$dataArr = array();
	foreach($Data as $row ){
		$dataArr[] = array($row['LoginName'], getUserFullName($row['LoginName']));
	}
	return createOptionHtml($dataArr);
}

function getSaleStatus($SaleStatusID) {
	$sql = "SELECT StatusName FROM tblSaleStatus WHERE ID='$SaleStatusID'";
	$query = getOneCell($sql);
	if ($query) {
		return $query;
	} else {
		return false;
	}		
}

function getRFQStatus($CodeValue) {
	$sql = "SELECT Description FROM tblGenericCode WHERE CodeType = 'Status' AND CodeCat = 'RFQ' AND CodeValue='$CodeValue'";
	$query = getOneCell($sql);
	if ($query) {
		return $query;
	} else {
		return false;
	}		
}

?>