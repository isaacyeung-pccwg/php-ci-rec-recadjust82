<?php
header("Content-type:TEXT/HTML;charset=UTF-8");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/config/config.php");
include_once("functions_budget.php");
include_once("inc_budget.php");
global $PHP_AUTH_USER;
global $insightDBLink;
$BRID = $_GET['BRID'] ?? null;
if($BRID) {

    $q="SELECT count(*) as cnt FROM tblBRBudgetTask WHERE BRID = '$BRID' AND Status = 'NEW'";
    $q = mysqli_query($insightDBLink, $q);
    $r = mysqli_fetch_assoc($q);
    if($r["cnt"] > 0) {
        echo "Task existed";
    } else {
        $q="SELECT ProjectNum,ContinueFlag FROM tblBRBudget WHERE ID = '$BRID'";
        $q = mysqli_query($insightDBLink, $q);
        $r = mysqli_fetch_assoc($q);
        if($r["ContinueFlag"]==1){
            reCalculateBR($BRID);
            createBRTask($BRID, "CONTINUE", $PHP_AUTH_USER);
            echo "Task created";
        }
    }
} else {
    echo "BRID is missing";
}
