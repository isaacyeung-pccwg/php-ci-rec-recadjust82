<?php 
$GpsAuth="PCU";

include_once(getenv("INSIGHT_CONFIG"));
include($insight_phpInc_path . "/encrypt.inc.php");
include($insight_phpInc_path . "/auth.inc.php");
include($insight_phpInc_path . "/function.inc.php");
include 'public_function.php';
include_once($_SERVER["DOCUMENT_ROOT"] . "/pctCommon/logger.php");
global $logger;

include_once('CE_Common.php');

$hasError = $_GET["hasError"] ?? $_POST["hasError"] ?? 0;

$action = ($_REQUEST['action'] ?? "");
$dataArr = array();
// Save Log data
if($_POST['isSubmit'] ?? "") {
    // 处理 log 的存储
    saveEventLogData();
    // 处理自动接
    // 如果新增成功，则关闭窗口
    echo '<html><body>';
    echo '<script type="text/javascript">';
    echo 'window.opener = null;';
    echo 'window.open("","_self");';
    echo 'window.close()';
    echo '</script>';
    echo '</body></html>';
    die();
}

$sql='select DISTINCT pcc.*,co.CoName, vt.Description as vtDesc, ct.Description as ctDesc, rc.Description as rcDesc, bp.Description as bpDesc,'.
    ' uom.Description as uomDesc, cc2.CCC as cccDesc1, cc2.Description as cccDesc2, cur.Description as curDesc, '.
    ' cc.Description as ccDesc, cs.Description as csDesc, user.StaffNameFirst, user.StaffNameLast, user.StaffNickname, '.
    ' epic.CoName as VendorName '.
    ' from tblPCCostItem as pcc '.
    ' left join tblRegisteredCo as co on pcc.SignedCo=co.ID '.
    " left join (select CodeValue, Description from tblGenericCode where CodeType='VendorType' and  ActiveFlag=1 ) as vt on vt.CodeValue=pcc.VendorType ".
    " left join (select EpicorCode,CoName from tblVendor where vendor_status='A' and EpicorCode like 'VN%'  ) as epic on pcc.VendorCode=epic.EpicorCode ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostType' and  ActiveFlag=1 ) as ct on ct.CodeValue=pcc.CostType ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostCat' and  ActiveFlag=1 ) as cc on cc.CodeValue=pcc.CostCat ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='CostSubcat' and  ActiveFlag=1 ) as cs on cs.CodeValue=pcc.CostSubcat ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='ReachCost' and  ActiveFlag=1 ) as rc on rc.CodeValue=pcc.ReachCost ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='BillPeriod' and  ActiveFlag=1 ) as bp on bp.CodeValue=pcc.BillingPeriod ".
    " left join (select CodeValue, Description from tblGenericCode where CodeType='UOM' and  ActiveFlag=1 ) as uom on uom.CodeValue=pcc.UOM ".
    " left join (select CCC,Description from tblCCC where Active=1 ) as cc2 on cc2.CCC=pcc.CCC ".
    " left join (select distinct a.CodeValue as CodeValue, b.Description as Description from tblGenericCode a, tblGenericCode b where a.CodeType='CompCurr' ".
                " and b.CodeType='CurrCode' and b.CodeValue=a.CodeValue and a.ActiveFlag=1 and b.ActiveFlag=1 order by CodeValue ) as cur on cur.CodeValue=pcc.Currency ".
    ' left join tblStaffInfo as user on pcc.RequestUser=user.LoginName'.
    ' where pcc.ID='.intval($_GET['id']);

// echo $sql; die();
$dataResult = mysqli_query($insightDBLink,$sql);
$dataArr=mysqli_fetch_assoc($dataResult);

$dataArr['RequestUserName'] = GetStaffName($dataArr['RequestUser']);
$dataArr['TotalAmount'] = floatval($dataArr['UnitCost']) * floatval($dataArr['Quantity']);
// Create User Name
$dataArr['CreateUserName'] = GetStaffName($dataArr['CreateUser']);
// Last Update User
$dataArr['LastUpdUserName'] = GetStaffName($dataArr['LastUpdUser']);
// 查询 Req ID
if($dataArr['ReqDetailID']!='') {
  $prSql = "select ReqID, LineNum from tblPCReqDetail where ID=".$dataArr['ReqDetailID'];
  $prArr = getQueryResult($prSql, 'Y');
  if($prArr) {
    $prArr = $prArr[0];
    $dataArr['PRID'] = 'PR'.sprintf('%08d', $prArr['ReqID']);
    if($prArr['LineNum']) {
      $dataArr['PRID'] .= '-'.$prArr['LineNum'];
    }
  }
}

// log
// $logSql = "Select * from tblPCEventLog where LevelInd='CostItem' and ReferenceID='".$dataArr['ID']."'";
$logSql = "Select log.*,gen.Description as genDesc, user.StaffNameFirst, user.StaffNameLast, user.StaffNickname from tblPCEventLog as log ".
  "left join tblStaffInfo as user on log.LogUser=user.LoginName ".
  "left join (select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventLogCI') as gen on gen.CodeValue=log.DocType ".
  "where LevelInd='CostItem' and ReferenceID='".$dataArr['ID']."' and (Action is null or Action='')  ";
  
$logResult = mysqli_query($insightDBLink,$logSql);
$logArr = array();
while($logRow=mysqli_fetch_assoc($logResult) ) {
  $logRow['LogUserFullName'] = getUserFullName($logRow);
  $logArr[] = $logRow;
}

// 处理DocType
function getLogDocType($htmlOption='') {
global $insightDBLink;
$dataArr = array();
  $sql = "select CodeValue, Description from tblGenericCode where CodeType='DocType' and CodeCat='EventLogCI' and  ActiveFlag=1 order by Description";
  $result = mysqli_query($insightDBLink,$sql);
  while($row=mysqli_fetch_row($result)) {
    $dataArr[]=$row;
  }
  if($htmlOption=='Y') {
    global $defVendorType;
    return createOptionHtml($dataArr, $defVendorType);
  }
  return $dataArr;
}
// 处理 log 的存储
function saveEventLogData() {
global $insightDBLink;
  global $PHP_AUTH_USER, $ATTACH_SAVE_PATH;
  global $logger;
  $lastOperateDataId = $_POST['ID'];
  $LogDocType = $_POST['LogDocType'];
  $LogDescription = $_POST['LogDescription'];

  // 修改之前的 log 为old状态
  $oldSql = "update tblPCEventLog set Action='Old' where ReferenceID='".$lastOperateDataId."' and DocType='Validation' and LevelInd='CostItem' ";
  mysqli_query($insightDBLink,$oldSql);
  
  $basedir = $ATTACH_SAVE_PATH;
  $maxFilenameLength = 190;
  if(is_array($LogDocType)) {
    foreach($LogDocType as $k=>$type) {
      // 目录存在， 并且有文件上传是， 处理上传的附件
      
        
      $file_name = $_FILES['uploadfile']['name'][$k] ?? '';
      
      $logger->debug($file_name);
      
      $originalFile = basename($_FILES['uploadfile']['name'][$k] ?? '');
      
      $logger->debug($originalFile);
      
      $info = pathinfo($file_name);
      $name = $info['filename'];   // "this-is-a-very-long-filename..."
      $ext  = isset($info['extension']) ? '.' . $info['extension'] : ''; // ".png"
      
      if (strlen($file_name) > $maxFilenameLength) {
          
          $allowedNameLength = $maxFilenameLength - strlen($ext);
          
          if (mb_strlen($name) > $allowedNameLength) {
              // Option A: Hard cut
              $name = mb_substr($name, 0, $allowedNameLength);
              $logger->debug("Trimmed");
              // Option B: If you want to leave room for a '...' indicator:
              // $name = mb_substr($name, 0, $allowedNameLength - 3) . '...';
          }
          
          // 4. Recombine them
          $file_name = $name . $ext;
          $originalFile = $file_name;
      }
      
      $filename_without_ext = basename($file_name, ".$ext");
      $file_name = str_replace($filename_without_ext, MD5(microtime()), $file_name) . $ext;
      
      $logger->debug("Original File : $originalFile");
      $logger->debug("New File : $file_name");
      if( is_dir($basedir) && $file_name!='' ) {
          $file_path = $basedir.'/'.$file_name;
        //$file_name = $_FILES['uploadfile']['name'][$k];
        // 检查文件是否存在了
        if(is_file($file_path)) {
          $file_path = createNewName($file_path);
          $file_name = substr($file_path, strlen($basedir.'/'));
        }
        // 移动上传文件， 如果不能上传，则不保存附件名称
        if(!move_uploaded_file($_FILES['uploadfile']['tmp_name'][$k] ,$file_path)) {
          $file_name = '';
        }
      }

      $desc = $LogDescription[$k];
      if($type!='' && $desc!='' && $lastOperateDataId>0 ) {
        // 保存log 数据
        //$sql = " insert into tblPCEventLog set LevelInd='CostItem', ReferenceID='".$lastOperateDataId."', LogDate='".date('Y-m-d H:i:s')."', ".
        //  "LogUser='".$PHP_AUTH_USER."', DocType='".$type."', Description='".$desc."', Attachment='".$file_name."' ";
        //mysqli_query($insightDBLink,$sql);
        
        $sql = " insert into tblPCEventLog set LevelInd='CostItem', ReferenceID=?, LogDate='".date('Y-m-d H:i:s')."', LogUser=?, DocType=?, Description=?, Attachment=?, Original_file=? ";
        $paramTypes = "ssssss";
        $params = [];
        $params[] = $lastOperateDataId;
        $params[] = $PHP_AUTH_USER;
        $params[] = $type;
        $params[] = $desc;
        $params[] = $file_name;
        $params[] = $originalFile;
        //echo $sql;
        //	    mysqli_query($insightDBLink,$sql);
        $stmt = mysqli_prepare($insightDBLink, $sql);
        mysqli_stmt_bind_param ($stmt, $paramTypes, ...$params);
        mysqli_stmt_execute($stmt);
      }
    }
  }
}

// Edit data
?>
<html>
  <head >
    <meta HTTP-EQUIV="Content-Type" CONTENT="text/html; charset=utf-8" />
    <link REL="STYLESHEET" TYPE="text/css" href="<?php echo $insight_root?>/mainStyle.css" >
    <script src="<?php echo $insight_root?>/mainFunction.js"></script>
    <script type="text/javascript" src="jquery.js" ></script>
    <script type="text/javascript" src="costitem.js" ></script>
	<script type="text/javascript" src="ce_common.js"></script>
    <script>
      function openWindow(file, width, height, status, scroll){
        temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
        window.open(file,'',temp);
      }
      
    </script>
    <style type="text/css">
      <!--
      body {
        margin-left: 0px;
        margin-top: 0px;
      }
      td { height:30px; }
      -->
    </style>
  </head>
  <body>
    <div><font color="red"><?php  echo $hasError;?></font></div>
    <center>
      <form method="post" name="Input" action="cost_view.php" onsubmit="return checkLogSupporting();" enctype="multipart/form-data" >
        <input type="hidden" name="isSubmit" value="Y" />
        <input type="hidden" name="ID" value="<?php  echo $dataArr['ID'];?>" />
        <input type="hidden" name="action" value="<?php  echo $action;?>" />
        <table width="1000" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td height="25" class="THeader">Cost Item Audit & Update</td>
          </tr>
          <tr>
            <td class="TContent" align="center" >
              <table width="95%" border="0" >
                <tr>
                  <td>Cost Item ID:</td>
                  <td>
                    <?php    echo 'CI'.sprintf('%08d',$dataArr['ID']); ?>
                  </td>
                  <td>Create User:</td>
                  <td><?php  echo $dataArr['CreateUserName'];?></td>
                </tr>
                <tr>
                  <td width="15%">Requester:</td>
                  <td width="42%" ><?php  echo $dataArr['RequestUserName'];?></td>
                  <td width="17%" >Create Date:</td>
                  <td width="26%" ><?php  if($dataArr['CreateDate']!='') { echo date('d-M-Y', strtotime($dataArr['CreateDate'])); };?></td>
                </tr>
                <tr>
                  <td>Status:</td>
                  <td><?php  echo $dataArr['ItemStatus'];?></td>
                  <td>Last Update User:</td>
                  <td><?php  echo $dataArr['LastUpdUserName'];?></td>
                </tr>
                <tr>
                  <td>PR ID:</td>
                  <td><?php  echo ($dataArr['PRID'] ?? "");?></td>
                  <td>Last Update Date:</td>
                  <td><?php  if($dataArr['LastUpdDate']!='') { echo date('d-M-Y', strtotime($dataArr['LastUpdDate'])); }; ?></td>
                </tr>
                <tr>
                  <td colspan="4" >
                    <hr>
                  </td>
                </tr>
                <tr>
                  <td>Signed Company<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['CoName']; ?></td>
                  <td>PO Number:</td>
                  <td><?php  echo $dataArr['PONum']; ?></td>
                </tr>
                <tr>
                  <td>Vendor Type<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['vtDesc']; ?></td>
                  <td> PO Line Item Num:</td>
                  <td><?php  echo $dataArr['POLineNum']; ?></td>
                </tr>
                <tr>
                  <td>Vendor<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['VendorName']; ?></td>
                  <td>LIS PO Number:</td>
                  <td><?php  echo $dataArr['LISPONum']; ?></td>
                </tr>
                <tr>
                  <td>Cost Type<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['ctDesc']; ?></td>
                  <td>PO Date:</td>
                  <td><?php  echo $dataArr['PODate']; ?></td>
                </tr>
                <tr>
                  <td>Item Category:</td>
                  <td><?php  echo $dataArr['ccDesc']; ?>
                  </td>
                  <td>Billing Type:</td>
                  <td><?php  echo $dataArr['bpDesc']; ?></td>
                </tr>
                <tr>
                  <td>Item Sub-category:</td>
                  <td><?php  echo $dataArr['csDesc']; ?></td>
                  <td>Termination Notice :</td>
                  <td><?php  echo $dataArr['TermNoticeDay']; ?> days</td>
                </tr>
                <tr>
                  <td>Reach Cost Type:</td>
                  <td><?php  echo $dataArr['rcDesc']; ?></td>
                  <td>Currency<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['Currency'].' - '.$dataArr['curDesc']; ?></td>
                </tr>
                <tr>
                  <td>SR Number:</td>
                  <td><?php  if($dataArr['SRNum']!='') { echo 'SR'.sprintf('%06d',$dataArr['SRNum']); } ?></td>
                  <td>Unit Price<font color="red"> * </font>:</td>
                  <td><?php  echo number_format($dataArr['UnitCost'], 2, '.', ',').' / '.$dataArr['uomDesc']; ?></td>
                </tr>
                <tr>
                  <td>Service ID:</td>
                  <td><?php echo $dataArr['UniversalServiceNumber']; ?></td>
                </tr>
                <tr>
                  <td>Project Number:</td>
                  <td><?php  echo $dataArr['ProjectNum'];?></td>
                  <td>Quantity / Contract <br />Period<font color="red"> * </font>:</td>
                  <td><?php  echo number_format($dataArr['Quantity'], 2, '.', ',');?></td>
                </tr>
                <tr>
                  <td>GL Account Code:</td>
                  <td><?php  echo $dataArr['GLCode'];?></td>
                  <td>Total Amount:</td>
                  <td><?php  echo number_format(round($dataArr['TotalAmount'],2), 4, '.', ','); ?></td>
                </tr>
                <tr>
                  <td>CCC:</td>
                  <td><?php  if($dataArr['CCC']!='') { echo $dataArr['CCC'].' - '.$dataArr['cccDesc2'];} ?></td>
                  <td>Total Amount (USD)<font color="red"> * </font>:</td>
                  <td><?php  echo number_format($dataArr['USDAmount'], 4, '.', ',');?></td>
                </tr>
                <tr>
                  <td>WO Number:</td>
                  <td><?php  echo $dataArr['WONum'];?></td>
                  <td>Vendor Contact Name:</td>
                  <td><?php  echo $dataArr['VendorContact'];?></td>
                </tr>
                <tr>
                  <td></td>
                  <td></td>
                  <td>Actual Handover Date<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['ReadyDate'];?></td>
                </tr>
                <tr>
                  <td rowspan="2">Description:</td>
                  <td rowspan="2" ><?php  echo $dataArr['Description']; ?></td>
                  <td>Billing Start Date<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['StartDate']; ?></td>
                </tr>
                <tr>
                  <td>Billing Stop Date<font color="red"> * </font>:</td>
                  <td><?php  echo $dataArr['EndDate']; ?></td>
                </tr>
                <tr>
                  <td>A end Address:</td>
                  <td><?php  echo $dataArr['AendAddr'];?></td>
                  <td>Actual Termination Date:</td>
                  <td><?php  echo $dataArr['TermDate']; ?></td>
                </tr>
                <tr>
                  <td>B end Address:</td>
                  <td><?php  echo $dataArr['BendAddr'];?></td>
                  <td>Vendor Order Number:</td>
                  <td><?php  echo $dataArr['VendorDocNum'];?></td>
                </tr>
                <tr>
                  <td>PCCWG Service ID:</td>
                  <td><?php  echo $dataArr['PCCWGServiceID'];?></td>
                  <td>Vendor Circuit ID:</td>
                  <td><?php  echo $dataArr['VendorCircuitID'];?></td>
                </tr>
                <tr>
                  <td>PopID:</td>
                  <td><?php  echo $dataArr['PopID'];?></td>
                  <td>Receive Date<font color="red"> * </font>:</td><!-- FirstReceiveDate and TotalReceiveDate  -->
                  <td><?php  echo $dataArr['FirstReceiveDate']; ?></td>
                </tr>
                <tr>
                  <td colspan="4">
                    <table border=0 cellpadding="0" cellspacing="1" class=table  width="100%">
                      <tr class='THeader'>
                        <td height="23" colspan="7" align=left  valing="top"><strong>Cost Item Event Log</strong></td>
                      </tr>
                      <tr bgcolor="#999999" >
                        <td height="23" align=left  valing="top"  ><div align="center"><strong><font size=1 color='#FFFFFF'>ID</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Type</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font size=1 color='#FFFFFF'>Event/Doc Details</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">File Attachment</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create Date</font></strong></div></td>
                        <td align=left  valing="top"><div align="center"><strong><font color="#FFFFFF" size="1">Create User</font></strong></div></td>
                      </tr>
                      <?php 
                      if($logArr) {
                         $logCount = 1;
                        foreach($logArr as $row) {
                          $className = ($logCount%2==1)?"TOdd":"TEven";
                      ?>
                      <tr class="<?php  echo $className; ?>" >
                        <td height="23" align=left  valing="top"><div align="center"><?php  echo $logCount++; ?></div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo ($row['genDesc']=='')?$row['DocType']:$row['genDesc']; ?></div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo $row['Description'] ?> </div></td>
                        <?php if ( !isset($row['Original_file']) ) { ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['Attachment']!='') { echo '<a href="javascript:openWindowForAttachment(\''.getFileLoc($row['Attachment']).'\')">'.substr($row['Attachment'], (strrpos($row['Attachment'], '/')+1) ).'</a>'; } ?></div></td>
                        <?php } else { ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['Attachment']!='') { echo '<a href="javascript:openWindowForAttachment(\''.getOriginalFileLoc($row['Attachment'],$row['Original_file']).'\')">'.$row['Original_file'].'</a>'; } ?></div></td>
                        <?php } ?>
                        <td align=left  valing="top"><div align="center"> <?php  if($row['LogDate']!='') { echo date('d-M-Y', strtotime($row['LogDate'])); }; ?> </div></td>
                        <td align=left  valing="top"><div align="center"> <?php  echo $row['LogUserFullName'] ?> </div></td>
                      </tr>
                        <?php  } } ?>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td colspan="4">
                    <table cellpadding="0" cellspacing="0" border="1" id="EventLogItemTable" >
                      <tr class='THeader' >
                        <td colspan="2" >Cost Item Log/Supporting </td>
                      </tr>
                      <tr class="eventLogItem1" >
                        <td>Event/Doc Type</td>
                        <td>
                          <select name="LogDocType[]" >
                            <?php  echo getLogDocType('Y') ?>
                          </select>
                        </td>
                      </tr>
                      <tr class="eventLogItem2">
                        <td>Event/Doc Details</td>
                        <td><textarea name="LogDescription[]" cols="55" rows="3" ></textarea> </td>
                      </tr>
                      <tr class="eventLogItem3" >
                        <td>File Attachment</td>
                        <td>
                          <input type="file" name="uploadfile[]" >
                        </td>
                      </tr>
                    </table>
                    <input type="hidden" class="LogDocTypeClass" name="LogDocType[]" value="" />
                    <input type="hidden" class="LogDescriptionClass" name="LogDescription[]" value="" />
                    <input type="button" value="Add One Item" onclick="eventLogItemAdd()" />
                  </td>
                </tr>
                
                <tr>
                  <td colspan="4" align="center">
                    <br><br>
                    <input type="submit" name="Save" value=" Save "  />&nbsp;&nbsp;
                    <input type="button" value=" Exit " onclick="backToList()" >
                    <br>&nbsp;
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
        <br />
      </form>
    </center>
  </body>
</html>