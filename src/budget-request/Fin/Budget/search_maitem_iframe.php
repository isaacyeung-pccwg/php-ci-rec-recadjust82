<?php
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");
// 导入逻辑处理文件
include_once 'inc_search_maitem.php';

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

?>
<html>
  <head>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <title>Item Search</title>
    <!--<style>
      body { margin: 0; padding: 0; }
      #nav {background: #DDD; border-bottom: #777 3px solid; line-height: 30px; padding: 0 5px; }
      #nav select { width: 200px; }
      #dataNum { font-size: 10px; color: #222; }
      #loading { float: right; height: 30px; margin: 1px; vertical-text: middle; line-height: 30px;}
      #maintable { width:  100%; margin: 0; padding: 0; font-size: 14px; line-height: 20px; border: 1px #000 solid; }
      #maintable thead { background: #888; color: #FFF; font-weight: bold;}
      #maintable tbody { background: #FFF; margin: 0; padding: 0 }
      #maintable tbody tr:hover { cursor: pointer; background: #446; text-decoration: underline; color: #FFF; }
      #maintable tbody td { padding: 2px; }
      .tr1 { background: #DDE }
      .tr2 { background: #FFF }
      .code { font-weight: bold; }
      .status { text-align: right; }
      .message { margin: 0 auto; padding: 240px 0; text-align: center; border: 30px solid #CCC; background: #EEEEEE; font-size: 32px; font-weight: bold;}
      .over_row td {background: #DDE }
      .out_row td {background: #FFF}
    </style>-->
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
    <!--<script type="text/javascript">
      function Selected(id) {
        window.parent.Selected(id);
      }

      // MouseOver(this)\" onmouseout=\"MouseOut(this)
      function MouseOver(obj) {
        obj.className="over_row";
      }
      function MouseOut(obj) {
        obj.className="out_row";
      }

    </script>-->

  </head>
  <body>
    <table id="myTable" class="tablesorter" border="0" cellpadding="0" cellspacing="1">
      <thead>
        <tr>
          <th class="code"></th>
		  <th>MA ID</th>
		  <th>Customer</th>
		  <th>Sales Record</th>
		  <th>Service ID</th>
		  <th>Signed BDM</th>
		  <th>Overall MA Status</th>
		  <th>One Time Cost (USD)</th>
		  <th>Monthly Cost (USD)</th>
		  <th>Total Contract Cost (USD)</th>
        </tr>
      </thead>
      <tbody id="tablebody">
        <?php
        foreach($SearchData as $row) {
          //echo "<tr onmouseover=\"MouseOver(this)\" onmouseout=\"MouseOut(this)\" >";
		  echo "<tr>";
          echo "<td><input type=\"checkbox\" id=\"ID\" name=\"ID\" value=".$row['ID']." /></td>";
		  echo "<td>CN".str_pad($row['ID'], 6, "0", STR_PAD_LEFT)."</td>";
		  echo "<td>".$row['CustomerName']."</td>";
		  echo "<td>SR".str_pad($row['SalesID'], 6, "0", STR_PAD_LEFT)."</td>";
		  echo "<td>".$row['UniversalServiceNumber']."</td>";
		  echo "<td>".getUserFullName($row['SignedBDM'])."</td>";
		  echo "<td>".Get_Overall_MA_Status($row['Complete'], $row['MA_Status'], $row['Appr_Status'], $row['BUH_Status'], $row['PROD_MGR_Status'], $row['CFO_Status'], $row['CEO_Status'])."</td>";
		  echo "<td>".formatNumber($row['OneTimeTC'],2,1)."</td>";
		  echo "<td>".formatNumber($row['MonthlyTC'],2,1)."</td>";
		  echo "<td>".formatNumber($row['TotalContractCost'],2,1)."</td>";
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </body>
</html>


