<?php
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");
// 导入逻辑处理文件

include_once 'inc_search_spitem.php';

global $insightDBLink;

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

if (isset($_POST['IsSearch']) && $_POST['IsSearch']=='Y'){
?>
<html>
  <head>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <title>Item Search</title>
	<link type="text/css" href="themes/blue/style.css" rel="stylesheet" />
    <!-- <script type="text/javascript" src="jquery.js" ></script> -->
    <script type="text/javascript" src="jquery-3.7.1.min.js" ></script>
    <script type="text/javascript" src="jquery-migrate-1.4.1.min.js" ></script>
	<script type="text/javascript" src="jquery.tablesorter.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() 
			{ 
				$("#myTable").tablesorter({widgets: ['zebra']}); 
			} 
		); 
	</script>
  </head>
  <body>
    <table id="myTable" class="tablesorter" border="0" cellpadding="0" cellspacing="1">
      <thead>
        <tr>
		  <th>Sales Project ID</th>
		  <th>Customer Name</th>
		  <th>Sales Status</th>
		  <th>RFQ Project Status</th>
		  <th>Requirement Summary</th>
		  <th>Currency</th>
		  <th>Estimated MRR</th>
		  <th>Estimated NRR</th>
		  <th>Contract Term</th>
		  <th>IRU</th>
		  <th>Requester</th>
		  <th>PSO</th>
		  <th>Last Update Date</th>
		  <th>Last Update User</th>		  
        </tr>
      </thead>
      <tbody id="tablebody">
        <?php
        foreach($SearchData as $row) {
		
		$subquery = mysqli_query($insightDBLink, "SELECT ActionUser FROM tblPCActFlow WHERE LevelInd = 'RFQReq' AND Sequence = '1' and ReferenceID = '".$row['ID']."'");
		$result_sub = mysqli_fetch_array($subquery);
		$row["Requester"] = $result_sub['ActionUser'];

		$subquery = mysqli_query($insightDBLink, "SELECT ActionUser FROM tblPCActFlow WHERE LevelInd = 'RFQReq' AND Sequence = '2' and ReferenceID = '".$row['ID']."'");
		$result_sub = mysqli_fetch_array($subquery);
		$row["Buyer"] = $result_sub['ActionUser'];
		
		if($row['CustomerID']!=""){
			$subquery = mysqli_query($insightDBLink, "SELECT CustomerName FROM tblCustomer WHERE ID = '".$row['CustomerID']."'");
			$result_sub = mysqli_fetch_array($subquery);
			$row['CustomerName'] = $result_sub['CustomerName'];
		}
		
          echo "<tr>";
		  echo "<td><a href=\"search_maitem.php?SalesProjectID=SP".str_pad($row['ID'], 6, "0", STR_PAD_LEFT)."\" target=\"_parent\">SP".str_pad($row['ID'], 6, "0", STR_PAD_LEFT)."</a></td>";
		  echo "<td>".$row['CustomerName']."</td>";
		  echo "<td>".getSaleStatus($row['SaleStatusID'])."</td>";
		  echo "<td>".getRFQStatus($row['CurrentStep'])."</td>";
		  echo "<td>".$row['RequirementSummary']."</td>";
		  echo "<td>".findCurrencyDesc($row['Currency'])."</td>";
		  echo "<td>".number_format($row['MRC'],2)."</td>";
		  echo "<td>".number_format($row['NRC'],2)."</td>";
		  echo "<td>".number_format($row['ContractTerm'])."</td>";
		  echo "<td>".(($row['IRU']==1)?'Y':'N')."</td>";
		  echo "<td>".getUserFullName($row['Requester'])."</td>";
		  echo "<td>".getUserFullName($row['Buyer'])."</td>";
		  echo "<td>".date('d-M-Y H:i:s',strtotime($row['LastUpdDate']))."</td>";
		  echo "<td>".getUserFullName($row['LastUpdUser'])."</td>";
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </body>
</html>
<?php } ?>

