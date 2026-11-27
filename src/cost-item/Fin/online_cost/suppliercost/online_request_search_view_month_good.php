<?php
  $Action = $_GET['Action'] ?? "";
  if(!($Action == "" || $Action == "Renew" || $Action == "getID" || $Action == "getID")){ //$Action
    header('HTTP/1.1 400 Bad Request', true, 400);
    exit();
  }
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN" "http://www.w3.org/TR/html4/frameset.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Cost Maintenance</title>
</head>

<frameset rows="310,*" frameborder="NO" border="0" framespacing="0">
  <frame src="online_request_search_view_month.php?Action=<?php echo $Action ?>" name="topFrame" scrolling="no" noresize="noresize">
  <frame src="" name="export-main">
</frameset>
<noframes><body>

</body></noframes>
</html>
