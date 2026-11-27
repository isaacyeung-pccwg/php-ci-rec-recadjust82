<?php
// 使用 UTF-8 编码
header("Content-type:TEXT/HTML;charset=UTF-8");
// 导入配置文件和登录验证
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("functions_budget.php");
include_once("inc_budget.php");
// 导入逻辑处理文件
include_once 'inc_search_spitem.php';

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

// Add CSRF TOken function
$my_csrf_token = csrfToken();
?>
<html>
  <head>
    <META HTTP-EQUIV="CONTENT-TYPE" CONTENT="TEXT/HTML; CHARSET=UTF-8">
    <title>Item Search</title>
    <style>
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
    </style>
    <!-- <script type="text/javascript" src="jquery.js" ></script> -->
    <script type="text/javascript" src="jquery-3.7.1.min.js" ></script>
    <script type="text/javascript" src="jquery-migrate-1.4.1.min.js" ></script>    
    <script type="text/javascript" src="script_common.js" ></script>
    <!--<script type="text/javascript" src="jqueryui/jquery-ui.js" ></script>-->
    <script type="text/javascript" src="jqueryui/jquery-ui.min.js" ></script>
    <!--<link  type="text/css" href="jqueryui/jquery-ui.css" rel="stylesheet" />-->
    <link  type="text/css" href="jqueryui/jquery-ui.min.css" rel="stylesheet" />
    
    <script type="text/javascript">
      function SubmitCheck(){
        var CanSubmit = false;
        $(".FormTable INPUT[type='text'], .FormTable select").each(function(i){
          var val = $.trim($(this).val());
          if(val!=""){
            CanSubmit = true;
          }
        });
        if(CanSubmit==false){
          showModeDialog("<br />Please input condition</br>");
          return false;
        }
        return true;
      }
	  function resetAll(){
		$(".FormTable INPUT[type='text'], .FormTable select").each(function(i){
          $(this).val('');
        });
	  }
    </script>
  </head>
  <body>
    <div id="nav">
      <div id="loading" style="display: none;"><span id="dataNum"></span><img src='loading.gif' height="24px" /></div>
      <form id='SearchForm' name='SearchForm' action="search_spitem_iframe.php" method="post"
            onsubmit="return SubmitCheck()"  target="SearchIframe" >
        <input type="hidden" name="IsSearch" value="Y" />
        <input type="hidden" name="SalesProjectID" value="<?php echo isset($_REQUEST['SalesProjectID']) ? $_REQUEST['SalesProjectID'] : "";?>" />
        <input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
        <table class="FormTable" >
          <tr>
            <td>Sales Project ID : </td>
            <td><input type="text" name="SalesProjectID" id="SalesProjectID" /></td>
			<td>SR Number : </td>
            <td><input type="text" name="SRNum" id="SRNum" /></td>
            <td>Service ID : </td>
            <td><input type="text" name="UniversalServiceNumber" id="UniversalServiceNumber" /></td>
			
          </tr>
          <tr>
			<td>Customer Name : </td>
            <td><input type="text" name="CustomerName" id="CustomerName" /></td>
            <td>Signed BDM Name : </td>
            <td><select name="SignedBDM" id="SignedBDM">
					<option value="" selected >ALL</option>
					<?php echo getBDMList(); ?>
				</select></td>
            <td colspan="2" style="text-align:right;">
              <input type="submit" value=" Go " />&nbsp;&nbsp;
              <input type="button" value=" Reset " onclick="resetAll();"/>
            </td>
          </tr>
        </table>
      </form>
    </div>
    <div>
      <iframe name="SearchIframe" id="SearchIframe" src="search_spitem_iframe.php" 
        style="width:100%; height:80%;" frameborder="0" ></iframe>
    </div>
  </body>
</html>


