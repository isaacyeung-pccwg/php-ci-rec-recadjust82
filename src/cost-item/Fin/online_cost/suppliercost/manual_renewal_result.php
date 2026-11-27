<?php 
include_once(getenv("INSIGHT_CONFIG"));
include_once($insight_phpInc_path . "/auth.inc.php");
$ID = $_GET["id"];
$BRID = $_GET["brid"];
$NEW_BR = $_GET["new_br"];
?>
<html>
<head>	
<meta HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=iso-8859-1">
<link REL="STYLESHEET" TYPE="text/css" HREF="<?php echo $insight_root?>/mainStyle.css">
</head>
<body TEXT="Black" BGCOLOR="#FFFFFF" LINK="Black" VLINK="#333333" ALINK="#336699">
<?php echo "Cost Item " . $ID . " has been auto-renewed and " . ($NEW_BR == 'no' ? "inserted into exisiting Budget No : " . $BRID : "Budget No : " . $BRID . " has been created"); ?>
</body>
</html>
