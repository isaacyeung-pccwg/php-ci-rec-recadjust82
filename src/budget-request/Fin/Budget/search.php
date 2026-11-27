<?php
// file holder Kavis yiu task      2014-12-10 Done
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");
include_once("inc_search.php");
global $logger;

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

if (isset($_POST['isSearch']) && $_POST['isSearch']=='Y'){

?>
<html>
  <head>
    <meta http-equiv="content-type" content="TEXT/HTML; charset=UTF-8">
	<link type="text/css" href="themes/blue/style.css" rel="stylesheet" />
	<script type="text/javascript" src="script_common.js"></script> 
    <!--<script type="text/javascript" src="jquery.js" ></script>-->
    <script type="text/javascript" src="jquery-3.7.1.min.js" ></script>
    <script type="text/javascript" src="jquery-migrate-1.4.1.min.js" ></script>
	<script type="text/javascript" src="jquery.tablesorter.min.js"></script> 
	<script type="text/javascript" src="ColHeadFixer.js"></script> 
	<script type="text/javascript">
		$(document).ready(function() { 
			$("#myTable").tablesorter({widgets: ['zebra']}); 
			
			// kavis task (freeze)
			$("#freeze").click(ColHeadFixer.freezableHandler);
		}); 
		/*
		function openWindow(file, width, height, scroll) {
			temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
			window.open(file,'',temp);
		}*/  
	</script>
      <style media="all" type="text/css">
          table.tablesorter tbody td.urgent, table.fixTable td.urgent {
              color: red;
              font-weight: bold;
          }
          table.tablesorter tbody td.fast, table.fixTable td.fast {
              color: red;
          }

      </style>
  </head>
  <!--<body style="overflow:scroll;">-->
  <body>
	<div style="font-family:Arial;font-size:13px">Enable freeze columns <input type="checkbox" id="freeze" name="myTable" alt="1"/>
      <?php if(isset($ListData) && count($ListData) > 1000): ?>
          <span style="padding-left: 20px; color: red;">Only first 1000 records are returned. Please refine your search criteria.</span>
      <?php endif; ?>
    </div>
    <?php
    echo '<table border=0 cellpadding="0" cellspacing="1"  id="myTable" class="tablesorter">'."\n";
	echo '<thead>';
    echo '<tr>'."\n";
    foreach($dataHeader as $k=>$v) {
      $colsWidth = '';
      /*if($listLength[$k]!='') {
        $colsWidth = 'style="width:'.$listLength[$k].'px;"';
      }*/
      //echo '<th><div '.$colsWidth.' >'.$v.'</div></th>';
	  echo '<th>'.$v.'</th>';
    }
    echo '</tr>'."\n";
	echo '</thead>';
	echo '<tbody>';
    if(isset($ListData) && $ListData) {
        $startTime = microtime(true); //profiling
      foreach($ListData as $i=>$row) {
          if ($i < 1000) {
            echo '<tr>' . "\n";
            foreach ($dataHeader as $k => $v) {
              if ($k == 'DisplayID') {
                $EditData = '';
                echo '<td>';
                echo '<a href="javascript:openWindow(\'';
                echo (isset($Role) && $Role == "Requester" && $row['CurrentStep'] <= 1) ? 'budget_approval' : 'approval';
                echo '.php?id=' . $row['ID'];
                echo (isset($Role) && $Role == "View Only") ? '&ViewOnly=1' : '';
                $windowWidth = (isset($Role) && $Role == "Requester" && $row['CurrentStep'] <= 1) ? 1020 : 'screen.availWidth';
                echo '\', ' . $windowWidth . ', screen.availHeight, 1)">';
                //echo '" target="_blank" >';
                echo $row['DisplayID'];
                echo '</a></td>';
              } else if (isset($currencyFieldArr) && in_array($k, $currencyFieldArr)) {
                $length = 2;
                if ($k == 'USDAmount') {
                  $length = 4;
                };
                echo '<td align="right" >' . number_format($row[$k], $length, '.', ',') . '&nbsp;</td>';
              } else if (isset($dateFieldArr) && in_array($k, $dateFieldArr)) {
                $dateStr = '';
                if ($row[$k] != '') {
                  $dateStr = date('d-M-Y', strtotime($row[$k]));
                }
                echo '<td align="right" >' . $dateStr . '&nbsp;</td>';
              } else if (isset($CurrencyArr) && $k == 'Currency') {
                echo '<td>' . $CurrencyArr[$row[$k]] . '&nbsp;</td>';
              } elseif ($k == "Copy") {
                echo "<td><input type=\"button\" value=\"Copy\" onclick=\"openWindow('" . basename($_SERVER["SCRIPT_NAME"]) . "?ID=" . $row["ID"] . "&action=copy', 400, 300, 0, 1)\" /></td>";
              } else {
                echo '<td>' . $row[$k] . '&nbsp;</td>';
              }
            }
            echo '</tr>' . "\n";
            
          }
      }
      $logger->debug("Render Search Result Time:  " . number_format(( microtime(true) - $startTime), 4) . " Seconds\n"); //profiling
    }
	echo '</tbody>';
    echo '<table>';
    ?>
  </body>
</html>
<?php } ?>