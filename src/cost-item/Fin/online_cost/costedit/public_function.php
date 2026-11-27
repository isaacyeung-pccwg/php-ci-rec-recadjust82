<?php 


// 定义附件保存路径
// $ATTACH_SAVE_PATH = realpath("../").'/suppliercost/upload';
$ATTACH_SAVE_PATH = '/upload';
$vhost = $_SERVER['SERVER_NAME'];
$vport = ($_SERVER['SERVER_PORT']==80?'':':'.$_SERVER['SERVER_PORT']);
$ATTACH_SAVE_URL  = 'http://'.$vhost.$vport.'/Fin/online_cost/suppliercost/upload';

/** 执行mysql查询, 并返回二维数组结果集
 * @param <string> $sql 输入的SQL语句
 * @param <string> $assoc 输出结果是否是关联数组
 */
function getQueryResult($sql, $assoc='') {
global $insightDBLink;
  $resultArr = array();
  $result = mysqli_query($insightDBLink,$sql);

  if($result) {
    if($assoc=='Y') {
      while ($row = mysqli_fetch_assoc($result)) {
        $resultArr[]=$row;
      }
    } else {
      while ($row = mysqli_fetch_row($result)) {
        $resultArr[]=$row;
      }
    }
  }
  return $resultArr;
}

// 返回二维数组的 json 对象 主要是处理 下拉框的option
function optionToJson($arr) {
  $jsonCostCat = '';
  foreach($arr as $k=>$row) {
    $jsonCostCat.='"'.$k.'":';
    $catItem = '';
    $carArr = array();
    foreach($row as $cat ) {
      if(count($cat)==2) {
        $carArr[] ='"'.$cat[0].'_,_'.$cat[1].'"';
      } else if(count($cat)==3) {
        // $cat[2] 可以根据需要加入自定义属性
        $carArr[] ='"'.$cat[0].'_,_'.$cat[1].'_,_'.$cat[2].'"';
      }
    }
    $catItem = '['.implode(',', $carArr).'],';
    $jsonCostCat.=$catItem;
  }
  // 返回 json 字符串
  return '{'.substr($jsonCostCat, 0, -1).'}';
}

// 返回关联数组的 json 对象
function arrayToJson($arr) {
  $jsonCostCat = '';
  foreach($arr as $k=>$v) {
    $v = str_replace("\r\n", '', $v);
    $v = str_replace("\n", '', $v);
    $v = str_replace("\"", '\"', $v);
    $jsonCostCat.='"'.$k.'":"'.$v.'",';
  }
  // 返回 json 字符串
  return '{'.substr($jsonCostCat, 0, -1).'}';
}

// 返回索引数组的 json 对象
function arrayToJson2($arr) {
  $jsonCostCat = '';
  foreach($arr as $k=>$v) {
    $v = str_replace("\r\n", '', $v);
    $v = str_replace("\n", '', $v);
    $v = str_replace("\"", '\"', $v);
    $jsonCostCat.='"'.$v.'",';
  }
  // 返回 json 字符串
  if($jsonCostCat!='') {
    return '['.substr($jsonCostCat, 0, -1).']';
  }
  return '';
}

// 构造用户全名   last, first name, middle name
function getUserFullName($userData) {
  $fullName = '';
  if($userData['StaffNameLast']!='') {
    $fullName = $userData['StaffNameLast'];
  }
  if($userData['StaffNameFirst']){
    $fullName .= ", ".$userData['StaffNameFirst'];
  }
  if($userData['StaffNickname']) {
    $fullName .= ", ".$userData['StaffNickname'];
  }
  return $fullName;
}

/** 构造 Select 中的 option
 * @param array $optArr; $optArr[0] option的value, $optArr[1] option的描述,
 *        $optArr[2] 更具需要增加的属性值
 * @param string $sel
 * @return string
 */
function createOptionHtml($optArr, $sel) {
  $html = '<option value=""></option>';
  foreach($optArr as $row) {
    $selected = ($sel==$row[0])?'selected':'';
    if($row[1]=='') { $row[1] = $row[0]; }
    $html.='<option value="'.$row[0].'" '.($row[2] ?? "").' '.$selected.'  >'.$row[1].'</option>';
  }
  return $html;
}


function createOptionHtml_1($optArr, $sel) {
  $html = '<option value=""></option>';
  foreach($optArr as $row) {
    $selected = ($sel==$row[0])?'selected':'';
    if($row[1]=='') { $row[1] = $row[0]; }
    $html.='<option value="'.$row[0].'" '.$row[2].' '.$selected.'  >'.$row[1].$row[2].'</option>';
  }
  return $html;
}


// 生成新的上传文件名称
function createNewName($path) {
  $new_path = '';
  $index = 1;
  while (true) {
    $pos = strrpos($path,'.');
    $new_path = substr($path, 0, $pos).$index.substr($path, $pos);
    if( !is_file($new_path) ) {
      break;
    }
    $index++;
  }
  return $new_path;
}

// 有限动作加密
function encryptAction($action, $key=''){
  $randstr = substr(md5(rand()), 0, 8);
  return substr(md5($randstr.$key.$action), 0,24).$randstr;
}

// 有限动作解密
function decryptAction($string, $key=''){
  $action = array('lock','unlock');
  $randstr = substr($string, 24);
  foreach($action as $act ){
    $result = substr(md5($randstr.$key.$act), 0,24).$randstr;
    if($result==$string){
      return $act;
    }
  }
}

/** 使用 log 方式测试  */
function myLog($str){
  global $ATTACH_SAVE_PATH;
  if(FUN_IS_DEBUG=='Y'){
    $log_path = $ATTACH_SAVE_PATH.'/'.date('Ymd').'.log';
    $f = fopen($log_path, 'a');
    $str = date('H:i:s ').$str."\n";
    fwrite($f, $str);
    fclose($f);
  }
}


?>