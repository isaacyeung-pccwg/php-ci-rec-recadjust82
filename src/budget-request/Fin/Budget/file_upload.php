<?php
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/pct_common.inc.php");
include_once("common_helpers.php");
?>
<html>
<head>
<?php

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
		$errorStr = implode(' :: ', $back_trace_log);
		//$logger->debug("405 Error : $errorStr");
		
		die("System Error!! Please contact System Administrator");
	}
}

global $insightDBLink;
$maxFilenameLength = 190;
$userfile = isset($_FILES["userfile"]["tmp_name"]) ? $_FILES["userfile"]["tmp_name"] : null;
$userfile_name = isset($_FILES["userfile"]["name"]) ? $_FILES["userfile"]["name"] : null;
$pathName = isset($_REQUEST["pathName"]) ? $_REQUEST["pathName"] : null;
$indexValue = isset($_REQUEST["indexValue"]) ? $_REQUEST["indexValue"] : null;
$atchName = isset($_REQUEST["atchName"]) ? $_REQUEST["atchName"] : null;
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == 'upload') {
	if ($userfile_name) {
	    $logger->debug("Original upload file name : $userfile_name");
		/*if (preg_match("/[^\w\.\-\ ]/i", $userfile_name)) {
			$ext = '';
			if(strrpos($userfile_name, '.') > 0)
				$ext = '.'.substr($userfile_name, (strrpos($userfile_name, '.') + 1));
			$userfile_name = date('ymd').'_'.rand(1000, 9999).$ext;
		}*/
		$path_info = pathinfo($userfile_name);
		$file_ext  = isset($path_info['extension']) ? '.' . $path_info['extension'] : '';
		if ( strlen($userfile_name) >= $maxFilenameLength ) {
		    
		    $name = $path_info['filename'];   // "this-is-a-very-long-filename..."
		    // ".png"
		    $allowedNameLength = $maxFilenameLength - strlen($file_ext);
		    
		    if (mb_strlen($name) > $allowedNameLength) {
		        // Option A: Hard cut
		        $name = mb_substr($name, 0, $allowedNameLength);
		        
		        // Option B: If you want to leave room for a '...' indicator:
		        // $name = mb_substr($name, 0, $allowedNameLength - 3) . '...';
		    }
		    
		    // 4. Recombine them
		    $userfile_name = $name . $file_ext;
		}
		//$logger->debug("New upload file name : $userfile_name");
		$year = date("Y");
		$filepath = '/file/';
		$yearpath = $year;
		if (!file_exists($filepath.$yearpath))
			mkdir($filepath.$yearpath, 0777);
		$month = date("m");
		$monthpath = $yearpath.'/'.$month;
		if (!file_exists($filepath.$monthpath))
			mkdir($filepath.$monthpath, 0777);
		//$userfile_name = trim($userfile_name);
		
		//$path_info = pathinfo($UploadFileName);
		//$file_ext = $path_info['extension']; // get file extension
		$filename_without_ext = basename($userfile_name, ".$file_ext");
		$newfilename = str_replace($filename_without_ext, MD5(microtime()), $userfile_name) . $file_ext;
		$logger->debug("New upload file name : $newfilename");
		$FileNamePath = $monthpath.'/';
		//$UploadFilePath = $filepath.$monthpath.'/'.$userfile_name;
		$UploadFilePath = $filepath.$monthpath.'/'.$newfilename;
		if (is_file($UploadFilePath))
			$UploadFilePath = createNewName($UploadFilePath);
		if (!move_uploaded_file($userfile, "$UploadFilePath"))
			echo "Move file error";
		else {
			$FileName = substr($UploadFilePath, (strrpos($UploadFilePath, '/') + 1));
			//$fileSql = "INSERT INTO tblPCEventLog (ID,LevelInd,ReferenceID,LogDate,LogUser,DocType,Description,Attachment,Original_file) VALUES(NULL,'','0',NOW(),'','','','".$FileNamePath.$newfilename."','".$userfile_name."')";
			$fileSql = "INSERT INTO tblPCEventLog (ID, LevelInd, ReferenceID, LogDate, LogUser, DocType, Description, Attachment, Original_file)
            VALUES (NULL, '', '0', NOW(), '', '', '', ?, ?)";
			if ($stmt = mysqli_prepare($insightDBLink, $fileSql)) {
			    
			    $fullPath = $FileNamePath . $newfilename;
			    
			    // 2. Bind the variables to the placeholders ('ss' means two strings)
			    mysqli_stmt_bind_param($stmt, "ss", $fullPath, $userfile_name);
			    
			    // 3. Execute the query
			    if (mysqli_stmt_execute($stmt)) {
			        $id = mysqli_insert_id($insightDBLink);
			        
			        $js_userfile_name = addslashes($userfile_name);
			        echo "<script>opener.document.getElementById ('".$pathName.$indexValue."').innerHTML = '<ul><li class=\"swf_list_left\" title=\"$UploadFilePath\">$js_userfile_name</li></ul>';opener.document.getElementById ('".$atchName.$indexValue."').value = $id;window.close();</script>";
			    } else {
			        echo "DB tblPCEventLog error: " . mysqli_stmt_error($stmt);
			    }
			    
			    mysqli_stmt_close($stmt);
			} else {
			    echo "Statement preparation failed: " . mysqli_error($insightDBLink);
			}
			/*if (mysqli_query ($insightDBLink, $fileSql)) {
				$id = mysqli_insert_id($insightDBLink);
				echo "<script>opener.document.getElementById ('".$pathName.$indexValue."').innerHTML = '<ul><li class=\"swf_list_left\" title=\"$UploadFilePath\">$userfile_name</li></ul>';opener.document.getElementById ('".$atchName.$indexValue."').value = $id;window.close();</script>";
			}
			else
				echo "DB tblPCEventLog error";*/
		}
	}
}

function createNewName($path) {
	$new_path = '';
	$index = 1;
	while (true) {
		$pos = strrpos($path,'.');
		$new_path = substr($path, 0, $pos).$index.substr($path, $pos);
		if( !is_file($new_path) )
			break;
		$index++;
	}
	return $new_path;
}

// Add CSRF TOken function
$my_csrf_token = csrfToken();

?>
</head>
<body>
<script>
function upload() {
	this.InputForm.act.value = 'upload';
	this.InputForm.submit();
}
</script>
<form Enctype="multipart/form-data" action='file_upload.php?atchName=<?php echo $_GET["atchName"] ?>&pathName=<?php echo $_GET["pathName"] ?>&indexValue=<?php echo $_GET["indexValue"] ?>' method='post' name='InputForm'>
<input type=hidden name='act'>
<input type="hidden" name="csrf_token" id="csrf_token" value="<?= $my_csrf_token ?>" />
<input type=hidden name='atchName' value='<?php echo $_GET["atchName"] ?>'>
<input type=hidden name='pathName' value='<?php echo $_GET["pathName"] ?>'>
<input type=hidden name='indexValue' value='<?php echo $_GET["indexValue"] ?>'>
<table cellpadding='0' cellspacing='0' BORDER='0' width='450'>
<tr>
<td width="25%"><b>Attachment</b></td>
<td width="25%">&nbsp;</td>
<td width="25%"><input type="file" name="userfile" value='Z'></td>
<td width="25%"><input type=button value='Upload' onClick='upload();'></td>
</tr>
</table>
</form>
</body>
</html>
