// File holder Joan for task 12278 @18 May 2012
// File holder Joan for task 12687 @4 Jun 2012
// File holder Joan for task 18730 @30 May 2013
// File holder Vincent Leung, kavis 24392 @2015-07-21

// 提示常量
var msg_not_select_invoice = "Please select the Invoice Line ";
var responsexml_path = 'responsexml.php';
// task 12687
var MyApproverTitle = new Array();
 

var TableRowDisplay = "block";
if($.browser.mozilla){
  TableRowDisplay = "table-row";
}

// 设置当前编辑的块为红色边框
function SelectListPart(index) {
	var str = $(".ContentOuterDiv2").attr("id");
	if(str!=undefined){
		if(str.substr(16)==index){
			return;
		}
	}
  $(".ContentOuterDiv").each(function(i) {
    $(this).removeClass("ContentOuterDiv2");
  });
  $("#ContentOuterDiv_"+index).addClass("ContentOuterDiv2");
}

// 修改列表中当前行的背景，设置当前行参数
function SelectContentRow(obj) {
  var curIndex = $(obj).attr("DataIndex");
  // 清除所有行的背景颜色
  var TbodyObj = obj.parentNode;
  $(TbodyObj).children().each(function(i) {
    var dataIndex = $(this).attr("dataindex");
    if(dataIndex!=undefined && dataIndex!="") {
      $($(this)).children().each(function(i) {
        $(this).css("background-color","#e0e0e0");
      });
    }
  });
  // 改变背景颜色
  $(obj).children().each(function(i) {
    $(this).css("background-color","#5cf2bb");
  });

  // 保存当前行ID
  var TableObj = TbodyObj.parentNode;

  $(TableObj).attr("current_row_id", $(obj).attr("id"));
  var dataid = ($(obj).attr("dataid")==undefined)?"":$(obj).attr("dataid");
  $(TableObj).attr("current_dataid", dataid );
}

// 创建提交到后台的数据
function PaymentDataSubmit(){
  // 查询是否是提交
  //if(arguments[0]!=undefined && arguments[0]!="" ){
  //  $("#CurrentStep").val(arguments[0]);
  //}
  
  var formObj = $("#Input");
  var AllrowDataStr = "";
  // 读取第二层数据
  $("#DataTableLevel2 tr[dataindex!='']").each( function(i){
    var rowDataStr = "rowid="+$(this).attr("id");
    rowDataStr += ";dataid="+$(this).attr("dataid");
    rowDataStr += ";parentdataid="+$("#InvDataID").val();
    //rowDataStr += ";CurrentStep="+$(this).attr("currentstep");

    $(this).children().each( function(i){
      var colName = $(this).attr("COL_NAME");
      //var colType = $(this).attr("COL_TYPE");
      var val = $(this).children(":first").text();
      rowDataStr+=";"+colName+"="+escapeCharacter(val);
    });
    AllrowDataStr+="<input type=\"hidden\" name=\"data_level_row2[]\" value=\""+rowDataStr+"\" />"; 
  });
    formObj.append( $(AllrowDataStr) );
	
  // 表单提交
  formObj.submit();

// 完成数据提交
}

// 过滤特殊字符
function escapeCharacter(strVal) {
  // 转义双引号、等号、分号等特殊字符
  var regQuot = /\"/ig
  var regEq   = /=/ig
  var regSem  = /;/
  strVal = strVal.replace(regQuot, "[val:quot]");
  strVal = strVal.replace(regEq, "[val:equal]");
  strVal = strVal.replace(regSem, "[val:sem]");
  //strVal = strVal.replace(/\n/,"<br\/>"); // Joan : handle \n 
  strVal = strVal.replace(/\n/g,"<br\/>"); // Joan : handle \n
	
  return strVal;
}

// 初始化对象
var PAYMENT_OBJECT = new PaymentObject();

// 创建一个 JS payment 对象
function PaymentObject () {
  this.Level2 = Array();
  this.Level3 = Array();
  this.Level4 = Array();
}
// 在对象的某一层中添加一个记录
PaymentObject.prototype.addRow = function(level, obj) {
  switch(level) {
    case 2:
      this.Level2.push(obj);
      break;
    case 3:
      this.Level3.push(obj);
      break;
    case 4:
      this.Level4.push(obj);
      break;
  }
};
// 在对象的某一层中删除某个记录
PaymentObject.prototype.moveRow = function(level, seqid ) {
  var oldKey = '';
  var newKey = '';
  var index = '';
  switch(level) {
    case 2:
      for(i=0; i<(this.Level2).length; i++ ) {
        var dataKey = this.Level2[i].RowSequenceID;
        oldKey += dataKey+",";
        if(dataKey == seqid ) {
          // 删除当前行数据
          this.Level2.splice(i, 1);
        }
      }
      break;
    case 3:
      this.Level3.splice(index, 1);
      break;
    case 4:
      this.Level4.splice(index, 1);
      break;
  }
};

// 添加一行 Invoice Line 数据
function AddInvoiceLine() {
	
  clickLv2SelectedData();
  //console.log(arguments[0]);
  if(IsEmptyLastItem()){
	  if(arguments[0]!=undefined && typeof(arguments[0])=="number" && arguments[0]==2){
			return false;
		} else {
			var rowObj = $("#DataTableLevel2 tr:last").attr('id');
			MoveDataLine(2,rowObj);
	  }
  } 
  
	var rowObj = new LevelRowObject2();
	var ItemLength = $("#DataTableLevel2 tr").length+1;
	var trRowId = "row_"+rowObj.RowSequenceID;

  // 创建行对象
  var trObj = $("<tr />");
  trObj.click( function() { 
	InvoiceLineOnClick(this);
  });
  trObj.attr("dataindex", ItemLength);
  trObj.attr("id", trRowId);
  trObj.attr("dataid", "");
  for (var FID in rowObj.HtmlTagType){
    var FiledType = eval("rowObj.HtmlTagType."+FID);
    var tdObj = $("<td/>");
    var divObj = $("<div/>");
    divObj.addClass("column_"+FID);
    tdObj.attr("COL_NAME", FID);
    tdObj.attr("COL_TYPE", FiledType);
    if(FID=="LineNum"){
      //divObj.attr("class", "column_LineNum");
      //divObj.css("font-weight", "bold");
      divObj.append(ItemLength);
    }
	//hide column in grid list 
	if(FID=='CostType' || FID=='CostCat' || FID=='CostSubcat' || FID=='Nomenclate' || FID=='FromCountry' || FID=='FromCity' || FID=='ToCountry' || FID=='ToCity' || FID=='Currency' || FID=='ExRate_USD' || FID=='CCC' || FID=='UOM' || FID=='SignedCo'|| FID=="VendorCode" || FID=="MALineID" || FID=='OrderType' || FID=='CostSaving'){
    	tdObj.attr('style','display:none');
	}

    tdObj.append(divObj);
    trObj.append(tdObj);
  }
  // 行对象加入到 Html中, 如果是新增和插入，则求取新增和插入的位置
  if(arguments[0]!=undefined && typeof(arguments[0])=="number"
    && arguments[0]==1 && $("#DataTableLevel2 tr").length>0 ) {
    var curRowId = $("#DataTableLevel2").attr("current_row_id");
    var curRowObj = $("#"+curRowId);
    if(curRowId==undefined || curRowId=="" ){
      // 没有指明是哪一行是，插入一行在表格的最前面
      curRowObj = $("#DataTableLevel2 tr:first");
    }
    curRowObj.before(trObj); 
  } else {
    $("#DataTableLevel2").append(trObj); 
  }
  
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
    // 把数据写入到列表中
    InitDataToHtml(trRowId, arguments[0], "Y");
    // 添加当前的ID到 TR 属性中
    if(arguments[0].ID!=undefined){
      $("#"+trRowId).attr("dataid", arguments[0].ID);
    }
    // 添加 CurrentStep 到属性中
    //if(arguments[0].CurrentStep!=undefined){ 
    //  $("#"+trRowId).attr("currentstep", arguments[0].CurrentStep);
    //}
    // 添加 Status 到 属性中
    //if(arguments[0].Status!=undefined){
    //  $("#"+trRowId).attr("status", arguments[0].Status);
    //}
  }
  
  var rowId = $("#InvoiveEditDataTable").attr("rowid");
  $("#InvoiveEditDataTable").attr("rowid", trRowId ); 
  // 把数据写入到编辑框中
  if(arguments[0]!=undefined && typeof(arguments[0])=="object") {
	if(arguments[1]){
		CreateInvoiceEditPage(arguments[0]); 
	}
	//InvEventLogAddRow(trRowId, arguments[0].ID);
  }
  // 如果是单击新增或插入按钮，则选择新行
  if(arguments[0]!=undefined && typeof(arguments[0])=="number"){
    $("#"+trRowId).click(); 
	//InvEventLogAddRow();
  }

  // 更新 indexdata 和 Item 数据
  UpdateInvoiceLineData();  

}

function updateBackDataTable(obj) {
	//console.log(obj);
	var EditColName = $(obj).attr("id");
	if ( EditColName == "item_description") {
		EditColName = 'Description';
	}
	//var EditCellVal = GetTableCellValue(EditColName);
	var EditCellVal = GetTableCellValue($(obj).parent());
	if ( EditColName == "TotalCost" || EditColName == "TotalCostUSD" || EditColName == "CostSaving" || EditColName == "CostSavingDesc") {
		EditCellVal = GetTableCellValue($(obj));
	}
	else if (EditColName == 'ContractStart_year' || EditColName == 'ContractStart_month' || EditColName == 'ContractStart_day' || EditColName == 'ContractEnd_year' || EditColName == 'ContractEnd_month' || EditColName == 'ContractEnd_day') {
		EditCellVal = GetTableCellValue($(obj).parent().parent());
	}
	currentRowId = $("#InvoiveEditDataTable").attr("rowid");
	//console.log(currentRowId + '/' + EditColName + '/' + EditCellVal);
	//console.log(currentRowId);
	var rowCellObj = $("#"+currentRowId+" td[COL_NAME='"+EditColName+"']");
	
	if(EditColName=='CostType' || EditColName=='CostCat' || EditColName=='CostSubcat' || EditColName=='Nomenclate' || EditColName=='FromCountry' || EditColName=='FromCity' || EditColName=='ToCountry' || EditColName=='ToCity' || EditColName=='Currency' || EditColName=='CCC' || EditColName=='UOM' || EditColName=='SignedCo' || EditColName=='OrderType' || EditColName=='ProductCode'){
	//if(EditColName=='CostType' || EditColName=='CostCat' || EditColName=='CostSubcat' || EditColName=='Nomenclate' || EditColName=='FromCountry' || EditColName=='FromCity' || EditColName=='ToCountry' || EditColName=='ToCity' || EditColName=='Currency' || EditColName=='CCC' || EditColName=='UOM' || EditColName=='SignedCo' || EditColName=='OrderType'){
		var Desc = getSelectedValue(EditColName);
		SetTableCellValue($("#"+currentRowId+" td[COL_NAME='"+EditColName+"Desc']"), Desc, 'html');
	} 
	if (EditColName == 'ContractStart_year' || EditColName == 'ContractStart_month' || EditColName == 'ContractStart_day') {
		rowCellObj = $("#"+currentRowId+" td[COL_NAME='ContractStart']");
	} else if (EditColName == 'ContractEnd_year' || EditColName == 'ContractEnd_month' || EditColName == 'ContractEnd_day') {
		rowCellObj = $("#"+currentRowId+" td[COL_NAME='ContractEnd']");
	}
	
	if (EditColName != 'LineNum') {
		SetTableCellValue(rowCellObj, EditCellVal, 'html');	
	}
    
	
}

// 读取编辑框中的数据, 写入到将要离开的数据行中
function CheckDataChanged(obj,previousRowID){
  
  //var HasChanged = false;
  //var rowObj = $(obj);
  // 当前离开的数据行的ID
  //var LeaveRowId = $("#DataTableLevel2").attr("current_row_id");
  if(previousRowID==undefined || previousRowID=="" ){
    return;
  }
  // 把编辑框内的数据拷贝到列表中
  //$("#InvoiveEditDataTable .edit_row td").each(function(i){
  /*$("#InvLineEditTable .edit_row td").each(function(i){
    var EditColName = $(this).attr("COL_NAME");
    if(EditColName!=undefined && EditColName!="LineNum"){
      var EditCellVal = GetTableCellValue($(this));
      var rowCellObj = $("#"+previousRowID+" td[COL_NAME='"+EditColName+"']");
      if(rowCellObj.attr("COL_NAME")!=undefined ){
        // 如果行列表中也有对应的列时，更新数据
		if(EditColName=='CostType' || EditColName=='CostCat' || EditColName=='CostSubcat' || EditColName=='Nomenclate' || EditColName=='FromCountry' || EditColName=='FromCity' || EditColName=='ToCountry' || EditColName=='ToCity' || EditColName=='Currency' || EditColName=='CCC' || EditColName=='UOM' || EditColName=='SignedCo' || EditColName=='OrderType' || EditColName=='ProductCode'){
			var Desc = getSelectedValue(EditColName);
			//SetTableCellValue($("#"+previousRowID+" td[COL_NAME='"+EditColName+"Desc']"), Desc, 'html');
		}
        //SetTableCellValue(rowCellObj, EditCellVal, 'html');
      }
    }
  });*/
  // 查询是否有更改 ,#InvoiveEditDataTable .edit_row td TEXTAREA
  //$("#InvoiveEditDataTable .edit_row td INPUT,#InvoiveEditDataTable .edit_row td TEXTAREA").each(function(i){
  //$("#InvoiveEditDataTable .edit_row td INPUT,#InvoiveEditDataTable .edit_row td TEXTAREA,#InvoiveEditDataTable SELECT[id='PRRequester']").each(function(i){
    /*if(HasChanged==false && GetValueHasChanged(this)){
      HasChanged = true;
    }*/
    // 清除当前状态
    //ResetObjectAttribute(this);
  //});
  
  // 如果数据已经改变了，则自动保存数据
  //if(HasChanged==true) {
    // SaveInvoiceLineData(LeaveRowId);
  //}
  //SRManCheck();
  FillInvoiceEditPage(obj);
}

// 读取当前点击的列表中的数据，并填充到编辑框中
function FillInvoiceEditPage(obj){
  var dataid = $(obj).attr("dataid");
  // 当前点击行的ID
  var rowid = $(obj).attr("id");

  // 设置编辑框所属 Invline 中的行号
  $("#InvoiveEditDataTable").attr("rowid", rowid);
  // 读取类别中当前行的数据
  // CreateInvoiceEditPage();
  //$("#"+rowid+" td").each(function(i){
  var targetobj = $("#DataTableLevel2 tr[id='"+rowid+"'] td");
  
  var CostType_val;
  var CostCat_val;
  var CostSubcat_val;
  var Nomenclate_val;
  var FromCountry_val, FromCity_val;
  var ToCountry_val, ToCity_val;
  var SignedCo_val, CCC_val;
  
  $(targetobj).each(function(i){
    var rowColName = $(this).attr("COL_NAME");
	
    if(rowColName!=undefined && rowColName!=""){
      var colVal = GetTableCellValue($(this), 'html');
	  //console.log(rowid + '||' + rowColName + '||' + colVal);
      SetTableCellValue($("#InvoiveEditDataTable td[COL_NAME='"+rowColName+"']"), colVal);
	  if(rowColName=='CostType'){
		//renew_cat_options(colVal);
		CostType_val = colVal;
	  } else if(rowColName=='CostCat'){
		//renew_subcat_options(colVal);
		CostCat_val = colVal;		  
	  } else if(rowColName=='CostSubcat'){
		//renew_nomen_options(colVal);
		CostSubcat_val = colVal;		  
	  } else if(rowColName=='Nomenclate'){
		Nomenclate_val = colVal;		  
	  } else if(rowColName=='FromCountry'){
		//renew_city_options(colVal,'FromCity');
		FromCountry_val = colVal;		  
	  } else if(rowColName=='ToCountry'){
		//renew_city_options(colVal,'ToCity');
		ToCountry_val = colVal;
	  }	else if(rowColName=='FromCity'){
		//renew_city_options(colVal,'FromCity');
		FromCity_val = colVal;		  
	  } else if(rowColName=='ToCity'){
		//renew_city_options(colVal,'ToCity');
		ToCity_val = colVal;
	  } else if(rowColName=='SignedCo'){
          //renewCCCDropdown(colVal);
		  SignedCo_val = colVal;
      }	else if(rowColName=='CCC'){
	           //renewCCCDropdown(colVal);
	  	  CCC_val = colVal;
	  }
    }
  });
  renew_cat_options(CostType_val, CostCat_val);
  renew_subcat_options(CostCat_val, CostSubcat_val);
  renew_nomen_options(CostSubcat_val, Nomenclate_val);
  renew_city_options(FromCountry_val,'FromCity', FromCity_val);
  renew_city_options(ToCountry_val,'ToCity', ToCity_val);
  renewCCCDropdown(SignedCo_val, CCC_val);

  SRManCheck();
  // 设置编辑框中当前数据的 ID
  //$("#InvoiveEditDataTable .edit_row td[COL_NAME='ID']").find("INPUT").val(dataid);
}

// 负责创建一个编辑页面。
// 目前没有创建新页面，只是初始化页面和清空页面
function CreateInvoiceEditPage(data, selectedOrderType) {
  $("#InvoiveEditDataTable .edit_row td").each(function(i){
    var ColName = $(this).attr("COL_NAME");
    var ColValue= "";

    if(ColName==undefined || ColName=="" ) {return;}
    if(data!=undefined && typeof(data)=="object"){

      eval("ColValue=data."+ColName);
    };
    // 设置一个TD单元的值
      //console.log("ColName="+ColName+", ColValue="+ColValue);
	if(ColName != 'OrderType' || selectedOrderType == null) {
		SetTableCellValue($(this), ColValue);
		if ( ColName == 'ContractStart' || ColName == 'ContractEnd') {
			obj = document.getElementById(ColName + "_year");
		} else if ( ColName == 'Description') {
			obj = document.getElementById('item_description');
		} else {
			obj = document.getElementById(ColName);
		}
		//console.log(obj);
		updateBackDataTable(obj);
	}
    	
	if(ColName=='CostType'){
        SRManCheck();
		renew_cat_options(ColValue);
	} else if(ColName=='CostCat'){
		renew_subcat_options(ColValue);		  
	} else if(ColName=='CostSubcat'){
		renew_nomen_options(ColValue);		  
	} else if(ColName=='FromCountry'){
		renew_city_options(ColValue,'FromCity');		  
	} else if(ColName=='ToCountry'){
		renew_city_options(ColValue,'ToCity');
	} else if(ColName=='SignedCo'){
        renewCCCDropdown(ColValue);
    }
  });

  //SRManCheck();
}
function resetSRNum() {
    $('#SRNum').val('');
	updateBackDataTable(document.getElementById("SRNum"));
}

function resetProdCode() {
    $('#ProductCode').val('');
	updateBackDataTable(document.getElementById("ProductCode"));
}

function resetUSNNum() {
	$('#UniversalServiceNumber').val('');
	updateBackDataTable(document.getElementById("UniversalServiceNumber"));
}

function SRManCheck() {
	console.log("SRManCheck");	
    var SRMan = document.getElementById("SRMan");
	var USNMan = document.getElementById("USNMan");
    var prodCodeMan = document.getElementById("ProdCodeMan");

    if (requireSR($('#CostType').val())) {
        if ($('#ProductCode').val()) {
            enableProdCodeField();
            prodCodeMan.style.visibility = "visible";
            SRMan.style.visibility = "hidden";
			USNMan.style.visibility = "hidden";
        } else {
            enableSRNumField();
			enableUSNField();
            SRMan.style.visibility = "visible";
			USNMan.style.visibility = "visible";
			
			if ($('#SRNum').val() == "" && $('#UniversalServiceNumber').val() != "" ) {
				$('#CheckEmptySR').show();
			} else {
				$('#CheckEmptySR').hide();
			}
            prodCodeMan.style.visibility = "hidden";
        }
    } else {
		//console.log("SR : <" + $('#CostType').val() + ">");
		if ( $('#CostType').val() != null && $('#CostType').val() != "") {
			resetSRNum();
			resetUSNNum();
			resetProdCode();
		}
        	
        //resetProdCode();

        SRMan.style.visibility = "hidden";
		USNMan.style.visibility = "hidden";
        prodCodeMan.style.visibility = "hidden";

        $('#srNumToggle').addClass('notActive');
        $('#SearchSRbtn').hide();
		$('#CheckEmptySR').hide();
        $('#prodCodeToggle').addClass('notActive')
		
		//jQuery 1.6 don't supprt attr to retrieve properties
        //$('input#SRNum').attr('disabled', 'disabled');
		$('input#SRNum').prop('disabled', 'disabled');
		$('input#UniversalServiceNumber').prop('disabled', 'disabled');
        //$('select#ProductCode').attr('disabled', 'disabled');
		$('select#ProductCode').prop('disabled', 'disabled');
    }
}

function MoveInvoiveDataAsk(){
  showModeConfirm("<br>Are you want to delete the data?<br>", "MoveInvoiveData()");
}

// 删除第二层数据
function MoveInvoiveData(){
  //var InvDataId = $("#InvoiveEditDataTable td[COL_NAME='ID'] INPUT").val();
  //var rowid = $("#InvoiveEditDataTable").attr("rowid");
  var rowid = $("#DataTableLevel2").attr("current_row_id");
  
  // kavis: find next row to focus
  var $nextTr = $("#"+rowid).next("tr");
  if (!$nextTr.length) {
	$nextTr = $("#"+rowid).prev("tr");
  }
  // 更新数据行号
  var InvoiceLineParam = UpdateInvoiceLineData();
  MoveDataLine(2, rowid);
  
  // 如果是新增的数据，没有保存到数据库，则直接在界面上删除就可以了
  CreateInvoiceEditPage();
   // AddInvoiceLine(1);
   
	// kavis: focus on the next row
	if ($nextTr.length) {
		$nextTr.children("td:first-child").click();
	}
}

// 设置某个单元格中的数据
function SetTableCellValue(jObject, Value){
  //console.log("SetTableCellValue, jObject=" + jObject + ", Value=" + Value);
  //console.log(jObject);

  if(typeof(jObject)=="string"){
    jObject = $("#"+jObject);  // 如果参数不是对象而是ID时，读取对象
  }
    //console.log(jObject);
  // 如果只是简单的设置HTML值时，不需要关注类型
  if(arguments[2]!=undefined && arguments[2]=='html'){
    if(jObject.children(":first").length>0){
      jObject.children(":first").text(Value);
    } else {
      jObject.text(Value);
    }
    return;
  }
  // 读取单元内的数据类型
  var ColType = jObject.attr("COL_TYPE");
    //console.log("ColType=" + ColType);
  if(ColType=="TEXT"){
    // 查询 TD 中的一个文本输入框, 要求一个TD单元中只有一个文本输入框或是Hidden		
    jObject.find("INPUT").val(Value);
  }else if(ColType=="LABEL"){
    jObject.text(Value);
  }else if(ColType=="TEXTAREA"){
    jObject.children(":first").val(Value);
  }else if(ColType=="DATE"){
    // 读取单元格中的第一个 SELECT 对象
    var yearId = jObject.find("SELECT")[0].id;
    var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
    if(Value!=undefined && Value!=""){
      // 设置日期
      setDataInputValue(dateElementId, Value);
    } else {
      // 清空日期
      clearDataInputValue(dateElementId);
    }
  }else if(ColType=="SELECT"){
    jObject.children(":first").val(Value);
	//jObject.text(Value);
  } else if (ColType=="CHECKBOX"){
    if(Value=="1"){
		jObject.children(":first").attr('checked', true);
	} else {
		jObject.children(":first").attr('checked', false);
	}
  } else if(ColType=="RADIO"){
	jObject.children(":radio[value='"+Value+"']").attr('checked',true);
  } else {
    if(jObject.children(":first").length>0){
      jObject.children(":first").text(Value);
    } else {
      jObject.text(Value);
    }
  }
  
}

// 读取某个单元格中的数据
function GetTableCellValue(jObject){
  if(typeof(jObject)=="string"){
    jObject = $("#"+jObject);  // 如果参数不是对象而是ID时，读取对象
  }
  // 读取单元内的数据类型
  var CellVal = "";
  // 如果只是简单的设置HTML值时，不需要关注类型
  if(arguments[1]!=undefined && arguments[1]=='html'){
    if(jObject.children(":first").length>0){
      CellVal = jObject.children(":first").text();
    } else {
      CellVal = jObject.text();
    }
    return CellVal;
  }
  
  var ColType = jObject.attr("COL_TYPE");
  if(ColType=="TEXT"){
    CellVal = jObject.children(":first").val();
  }else if(ColType=="LABEL"){
    CellVal = jObject.text();
  }else if(ColType=="TEXTAREA"){
    CellVal = jObject.find("TEXTAREA").val();
  }else if(ColType=="DATE"){
    // 读取单元格中的第一个 SELECT 对象
    var yearId = jObject.find("SELECT")[0].id;
    var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
    CellVal = getDataInputValue(dateElementId);
  }else if(ColType=="SELECT"){
    CellVal = jObject.children(":first").val();
  }else if(ColType=="CHECKBOX"){
    if(jObject.children(":first").attr('checked')){
		CellVal = "1";
	} else {
		CellVal = "0";
	}
  } else if(ColType=="RADIO"){
	CellVal = jObject.children(":radio:checked").val();
  } else {
    // 处理其它情况
    if(jObject.children(":first").length>0){
      CellVal = jObject.children(":first").text();
    } else {
      CellVal = jObject.text();
    }
  }
  // 返回结果值
  return CellVal;
}

// 显示数据到HTML中
function InitDataToHtml(objId, data, display) {

  var tdObj = $("#"+objId+" td");
  tdObj.each(
    function(i){
      var colType = $(this).attr("COL_TYPE");
      var colName = $(this).attr("COL_NAME");
      var colVal  = eval("data."+colName); 
      var cellObj =  $(this);
	  
      /*if($(this).children(":first").attr("nodeName")!=undefined &&
        $(this).children(":first").attr("nodeName")=="DIV") {
        cellObj = $(this).children(":first");
      }*/
	  if($(this).children(":first").prop("nodeName")!=undefined &&
	          $(this).children(":first").prop("nodeName")=="DIV") {
	          cellObj = $(this).children(":first");
	  }
      // 分类别处理界面值
      if( colType=="" || (display != undefined && display=="Y")){
        cellObj.text(colVal);
      } else if(colType=="TEXT"){
        cellObj.children(":first").val(colVal);
      } else if(colType=="DATE"){
		var yearId = cellObj.children(":first").attr("id");
        var dateElementId = yearId.substr(0, yearId.lastIndexOf("_"));
        setDataInputValue(dateElementId, colVal);
      } else if(colType=="SELECT"){
        cellObj.children(":first").val(colVal);
      }
    // 处理
    });
}

/**
 * 关联删除某层中指定的数据行
 * @param level 指定删除的层号
 * @param key 需要删除的行 ID
 */
function MoveDataLine(level, key){
  var rowId = key;
  // 把需要删除的数据行ID放置到数组中
  var MoveDataArr = new Array(level+":"+rowId);

  var MoveDataID ="";
  for(i=0; i<MoveDataArr.length; i++ ){
    // 读取被删除数据的ID
    var MoveRowIdArr = MoveDataArr[i].split(":");
    var MoveRowLevel = MoveRowIdArr[0]
    var MoveRowObjId = MoveRowIdArr[1];
    
    var dataid = $("body tr[id='"+MoveRowObjId+"']").attr("dataid");
    if(dataid!=undefined && dataid!=null && dataid!="" && dataid!="null" ){
      MoveDataID+=MoveRowLevel+":"+dataid+";";
    }
    // 删除需要删除的数据
    $("tr[id='"+MoveRowObjId+"']").remove();
  }
  
  // 删除数据的ID写到表单中
  var MoveDataStr="<input type=\"hidden\" name=\"data_move_ids[]\" value=\""+MoveDataID+"\" />";
  var formObj = $("#Input");
  formObj.append( $(MoveDataStr));


  TableRowItemUpdate("DataTableLevel"+level);
  /*
  // 行号修正参数
  var OffsetNum = Array(0, 0, 0, 1, 1);
  // 初始化 Html 中的 Item
  $("#DataTableLevel"+level+" tr").each(function(i){
    var dataindex = $(this).attr("dataindex");
    if(dataindex!=undefined && dataindex!=""){
      $(this).attr("dataindex", i);
      var ItemNum = i - OffsetNum[level];
      $(this).children(":first").text(ItemNum);
    }
  });
  */
}

/**
 * 调整某个表格中可视数据的序号
 */
function TableRowItemUpdate(tableId){
  var ItemNumber = 1;
  var dataIndexNumber = 1;

  $("#"+tableId+" tr").each(function(i){
    var dataindex = $(this).attr("dataindex");
    var display   = $(this).css("display");
    if(dataindex!=undefined && dataindex!="" ){
      // 顺序调整 Item
      $(this).attr("dataindex", dataIndexNumber );
      dataIndexNumber++;
      
      if(display!="none"){
        var cellObj = $(this).children(":first");
        if(cellObj.children("DIV").length==1 ){
          cellObj.children("DIV").text(ItemNumber);
        } else {
          $(this).children(":first").text(ItemNumber);
        }
        ItemNumber++;
      }
    }
  });
  
}

// ------------------------------------------------------
// 第二层数据对象
function LevelRowObject2() {
  // 定义自字段标签类别
  this.HtmlTagType = {
    "LineNum":"LABEL",
    "BudgetType":"SELECT",
	"CostType":"SELECT",
	"CostTypeDesc":"",
    "CostCat":"SELECT",
	"CostCatDesc":"",
	"Currency":"SELECT",
	"CurrencyDesc":"",
	"TotalCost":"LABEL",
	"TotalCostUSD":"LABEL",
	"CostSaving":"LABEL",
	"CostSavingDesc":"LABEL",
	"SRNum":"TEXT",
    "ProductCode":"SELECT",
	"UniversalServiceNumber":"TEXT",
	"Description":"TEXT",
    "VendorName":"TEXT",    
    "CostSubcat":"SELECT",
	"CostSubcatDesc":"",		
    "Nomenclate":"SELECT",
	"NomenclateDesc":"",
	"SignedCo":"SELECT",
	"SignedCoDesc":"",
      "CCC":"SELECT",
      "CCCDesc":"",
	"FromAddress1":"TEXT",
	"FromAddress2":"TEXT",
	"FromAddress3":"TEXT",
	"FromCountry":"TEXT",
	"FromCountryDesc":"",
	"FromCity":"TEXT",
	"FromCityDesc":"",
	"ToAddress1":"TEXT",
	"ToAddress2":"TEXT",
	"ToAddress3":"TEXT",
	"ToCountry":"SELECT",
	"ToCountryDesc":"",
	"ToCity":"SELECT",
	"ToCityDesc":"",	
	"ExRate_USD":"",
	"UnitCost":"TEXT",
	"UOM":"SELECT",
	"UOMDesc":"",
	"Quantity":"TEXT",
	"ContractPeriod":"TEXT",	
	"ContractStart":"DATE",
	"ContractEnd":"DATE",
	"OrderType":"SELECT",
	"OrderTypeDesc":"",
	"PrevCostItemID":"TEXT",
	"ItemCreateUser":"",
	"ItemCreateDate":"",
	"ItemLastUpdUser":"",
	"ItemLastUpdDate":"",
	"VendorCode":"",
	"MALineID":""
  };
  
  this.LineNum="";
  this.BudgetType="";  
  this.VendorName="";
  this.CostType="";
  this.CostTypeDesc="";
  this.CostCat="";
  this.CostCatDesc="";
  this.CostSubcat="";
  this.CostSubcatDesc="";
  this.Nomenclate="";
  this.NomenclateDesc="";
  this.SRNum="";
  this.UniversalServiceNumber="";
  this.Description="";
  this.CCC="";
  this.CCCDesc="";
  this.SignedCo="";
  this.SignedCoDesc="";
  this.FromAddress1="";
  this.FromAddress2="";
  this.FromAddress3="";
  this.FromCountry="";
  this.FromCountryDesc="";
  this.FromCity="";
  this.FromCityDesc="";
  this.ToAddress1="";
  this.ToAddress2="";
  this.ToAddress3="";
  this.ToCountry="";
  this.ToCountryDesc="";
  this.ToCity="";
  this.ToCityDesc="";
  this.Currency="";
  this.CurrencyDesc="";
  this.ExRate_USD="";
  this.UnitCost="";
  this.UOM="";
  this.UOMDesc="";
  this.Quantity="";
  this.ContractPeriod="";
  this.TotalCost="";
  this.TotalCostUSD="";
  this.CostSaving="";
  this.CostSavingDesc="";
  this.ContractStart="";
  this.ContractEnd="";
  this.OrderType="";
  this.OrderTypeDesc="";
  this.PrevCostItemID="";
  this.ItemCreateUser="";
  this.ItemCreateDate="";
  this.ItemLastUpdUser="";
  this.ItemLastUpdDate="";
  this.VendorCode="";
  this.MALineID="";
  // 生成行ID 
  this.RowSequenceID=getTableRowRandomId();
}


// 创建列表行ID随机字符串
function getTableRowRandomId(){
  return (new Date()).getTime()+""+Math.ceil(Math.random()*100);
}
// 动态创建一个对象的ID
var PAGE_ELEMENT_MAX_INDEX = 1;
function getElementObjectId(){
  var RandNum = Math.ceil(Math.random()*100000);
  var id = "obj_"+RandNum+"_"+PAGE_ELEMENT_MAX_INDEX;
  PAGE_ELEMENT_MAX_INDEX++;
  return id;
}

// 当拉动滚动条时，调整表头同步滚动
function InvoiceContentScroll(obj) {
  $("#ListContentHeader_1")[0].scrollLeft = obj.scrollLeft;
}

//**  更新第二层表格中的 indexdata 和 Item 
function UpdateInvoiceLineData() {
	console.log("UpdateInvoiceLineData");
  var InvoiveLineParam = "";
  $("#DataTableLevel2 tr").each( function(i) {
    $(this).attr("dataindex", i+1);
    $(this).children(":first").children(":first").text( i+1 );
    if( $(this).attr("dataid")!=undefined && $(this).attr("dataid")!=""){
      InvoiveLineParam +=$(this).attr("dataid")+":"+(i+1)+";";
    }
  // $(this).children(":first DIV").text(i+1);
  });
  return InvoiveLineParam;
}

// 增加多行 Event log 
function EventLogMoreRow(obj){
  var len = parseInt($(obj).next("INPUT").val());
  len = (isNaN(len) || len <=0 )? 1 : len;
  for(i=0; i<len; i++) {
    EventLogAddRow();
  }
}

// Event log 新增一行
function EventLogAddRow(){
  // EventLogAddRow
  
  var prefix = "swfUpload";
  var LogIndex =  parseInt( $("#EventLogEditTable").attr("totalrow"));
  var rowClass = "EventLogEvenRow";
  if( LogIndex%2 == 0 ){
    rowClass = "EventLogOddRow";
  }
  var RandomId = "row_"+getTableRowRandomId();
  
  // 如果 EventLog 行没有存在则创建行
  //if($("#"+prefix+"Button_"+LogIndex).attr("id")==undefined){
    LogIndex = LogIndex+1;
    var TrRow1 = $("<tr class='"+rowClass+"' id='"+RandomId+"' rownum='"+LogIndex+"' >");
    TrRow1.append($("<td>&nbsp;Event/Doc Type :</td>"));
    var tdObj = $("<td />");
    tdObj.append( $( $("#EventLogEditTable select:first").parent().html()) ); // #18730 - Bug fix for missing Event/Doc Type input fields from 2nd Log line onwards.
    TrRow1.append(tdObj);
    $("#EventLogButtonRow").before(TrRow1);
    var TrRow2 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow2.append($("<td>Event/Doc Details :</td><td><textarea name='LogDescription[]' cols='55' rows='3' ></textarea></td>"));
    $("#EventLogButtonRow").before(TrRow2);
    var TrRow3 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow3.append($("<td>Attachment :</td><td align='left' ><input type='hidden' name='LogAttachment[]' id='log_attm"+LogIndex+"' value=''/>"+
      "<table><tr><td><input type='button' name='uploadButton' value='Upload' onClick='javascript:openWindow(\"file_upload.php?atchName=log_attm&pathName=log_attm_path&indexValue="+LogIndex+"\",600,500,0,1)'></td><td><span id='log_attm_path"+LogIndex+"'></span>"+
      "<span id='"+prefix+"FileName_"+LogIndex+"'></span><span style='display: none;' id='"+prefix+"Object_"+LogIndex+"'>"+
      "<span id='"+prefix+"Button_"+LogIndex+"' ></span></span></td></tr></table></td>"));
    $("#EventLogButtonRow").before(TrRow3);
	var TrRow4 = $("<tr class='"+rowClass+"' rownum='"+LogIndex+"' >");
    TrRow4.append($("<td>Email Address : <br/></td><td><input type=\"hidden\" name=\"LogEmailAddress[]\"><input type='text' name='LogEmailUserName[]' size='55' disabled /> <a href=\"javascript:openWindow('../../../pctCommon/GetMgtToEventLog.php?FormName=Input&FieldID=LogEmailAddress[]&FieldName=LogEmailUserName[]&ID="+(LogIndex-1)+"',300,200,1,1)\"><img src=\"../../../Lib/search.gif\" style=\"border-width:0px\"></a> <a href=\"javascript:clearEventLogEmail("+(LogIndex-1)+")\"><img src=\"../../../Lib/del.gif\" style=\"border-width:0px\"></a></td>"));
    $("#EventLogButtonRow").before(TrRow4);
  //}
  // 创建进度对话框
  //if($("#"+prefix+"Progress_"+LogIndex).attr("id")==undefined || $("#"+prefix+"Progress_"+LogIndex).attr("id")==""){
	//if ( $("#'+prefix+"Progress_"+LogIndex").length === 0) {
    	//$("body").append($("<div id='"+prefix+"Progress_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
    	//$("body").append($("<div id='"+prefix+"Cancel_"+LogIndex+"' style='display:none' title='Upload File Window' class='swfUploadCelling' ></div>"));
  	//}
  	$("#EventLogEditTable").attr("totalrow", LogIndex);
  
  //FlashUploadFile(LogIndex, "swfUpload", "");
}

// 增加多行 Event log
function InvEventLogMoreRow(obj){
  var len = parseInt($(obj).next("INPUT").val());
  len = (isNaN(len) || len <=0 )? 1 : len;
  for(i=0; i<len; i++) {
    InvEventLogAddRow();
  }
}

// 设置一个对象获得焦距
var LAST_ACTIVE_OBJECT_ID = "";
function SetObjectToFocus(objId) {
  if(objId!=undefined && objId!="" ) {
    $("#"+objId).focus();
    $("#"+objId).select();
  } else if(LAST_ACTIVE_OBJECT_ID!="") {
    $("#"+LAST_ACTIVE_OBJECT_ID).focus();
    $("#"+LAST_ACTIVE_OBJECT_ID).select();
    LAST_ACTIVE_OBJECT_ID = "";
  }
}

// 打开Vendor选择框
function getVendorCode() {
  var VendorCode = $("#VendorCode").val();
  var SignedCo = $("#SignedCo").val();
  var url ="/Lib/PopSelect.php?p=vendor&type=EXTERNAL";
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=500,left=0,top=0";
  window.open(url, '', WinInterface);
}

function checkForm(command){
	if (command=="Save" || command=="SaveNextStep" || command=="Cancel"){
		var agree = true;
		showModeMessage("Please wait...");
	} else {
		if(document.getElementById('ContinueFlag').checked==true){
			/*JM task No:31956*/
			var msg="Action type is (Continue), this action will auto generate, submit, verify, approve ,process and receive the Purchase Request upon approval of this BR . \n\n\nAre you sure you want to continue?";

		}
		else{	
			var msg = "Are you sure to proceed?";
		}
		var agree = confirm(msg);
		if (agree){
			showModeMessage("Please wait...");
		} else {
			return false;
		}
	}
	
	if (agree){		
		if(command!="SaveNextStep"){
			clickLv2SelectedData();
		}
		/*if(checkAllEventLogEmail() == false){
			window.setTimeout("hiddenModeDialog()", 1000);
			return false;
		} else {*/
			//CSCM-31795
			var ClearReadOnlyObj = $("#SalesProjectID, #ProjectNum, #ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #BackToBackFlag, #ContinueFlag");
			//var ClearReadOnlyObj = $("#SalesProjectID, #ProjectNum, #ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #BackToBackFlag");
			//var ClearReadOnlyObj = $("#SalesProjectID, #ProjectNum, #ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor");
			ClearReadOnlyObj.each(function(i){
				clearObjectReadonly($(this));
			});
			
			switch(command) {
				case 'Save':
					var goforward = true;
					break;
				case 'SaveNextStep':
					var SaveNextStep = document.getElementById('SaveNextStep');
					SaveNextStep.value = "true";
					var goforward = true;
					break;
				case 'Submit':
					var to_sumbit_mode = document.getElementById('to_sumbit_mode');
					to_sumbit_mode.value = "true";
					var goforward = true;							
					break;
				case 'Cancel':
					appendDialogReason("CANCEL");
					
					var to_cancel_mode = document.getElementById('to_cancel_mode');
					to_cancel_mode.value = "true";
					var goforward = true;
					break;
				case 'Close':
					var to_approve_mode = document.getElementById('to_approve_mode');
					to_approve_mode.value = "true";
					var goforward = true;							
					break;
				default:
				  alert("ERROR");
				}
				

				if (goforward == true){
					setCurrentInvoiceLine();
					PaymentDataSubmit();				
				}
		//}
				
		
		window.setTimeout("hiddenModeDialog()", 3000);
	}
}

//验证必须要填写的数据项
function isVaild(e,expr,desc)
{
  var status=0;
  
  $(e).find(expr).each(function()
  {
    if($(this).val() =='')
    {
      showModeDialog(desc);
      status=1;
      return false;
    }
  });

  if(status == 1)
  {
    status=0;
    return false;
  }else
  {
	return true;
  }
}

function checkHeader()
{
  var status=0;

  $("#HeaderTable td").each(function()
  {
	
	if($("#SalesProjectID").val()=="" && $("#ProjectNum").val()=="")
    {
	  showModeDialog("Please input Sales Project ID or Project No.");
	  status=1;
      return false;
    }
	
	if(isVaild(this,"#ProjectName","Please input Project Name.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"#Description","Please input Description.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"#ImpactDesc","Please input Impact if not approved.") == false)
    {
      status=1;
      return false;
    }	
	
	if(isVaild(this,"#ProjectManager","Please select Project Manager.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"#ProjectInitiator","Please select Project Initiator.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"#ProjectSponsor","Please select Project Sponsor.") == false)
    {
      status=1;
      return false;
    }
	
	if(isVaild(this,"#Justification","Please input Justification.") == false)
    {
      status=1;
      return false;
    }
	
  });
  
  if(status == 1)
  {
    status=0;
    return false;
  }else
  {
    return true;
  }
}

function checkAllEventLogEmail(){
	var notfind = true;

	$("#EventLogEditTable tr td select[name='LogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();		
		var EmailAddress = TypeObj.parent().parent().next().next().next().find("td INPUT").val();		
		if (TypeValue!="" && EmailAddress!=""){
			if (!checkEmailForErrors(EmailAddress)){
				notfind = false;
				return false;
			}
		}
	});
	/*
	$("#InvEventLogEditTable tr td select[name='InvLogDocType[]']").each(function(i){
		var TypeObj = $(this);
		var TypeValue = TypeObj.val();
		var EmailAddress = TypeObj.parent().parent().next().next().next().find("td INPUT").val();		
		if (TypeValue!="" && EmailAddress!=""){			
			if (!checkEmailForErrors(EmailAddress)){
				notfind = false;
				return false;
			}
		}
	});
	*/
	if(notfind){		
		return true;
	} else {
		showModeDialog("Please validate Email address.");
		return false;
	}
}

function checkEmailForErrors(Field) {
	var emailFilter=/^[A-Z0-9\._%-]+@[A-Z0-9\.-]+\.[A-Z]{2,4}(?:[,;][A-Z0-9\._%-]+@[A-Z0-9\.-]+\.[A-Z]{2,4})*$/i;
	if (!(emailFilter.test(Field))) {
		return false;
	}else{
		return true;
	}
}

function CancelBudget(){
	var	content  = '<div id="DialogWarning"></div>';
		content += '<textarea id="DialogReason" cols="55" rows="6" ></textarea>';
	var options = {
			title: 'Cancel reason', 
			//height: 210,
			width: 400,
			modal:true,
			buttons: {
				'Cancel': function() {
					$(this).dialog("destroy");
				},
				'OK': function() {							
					if($('#DialogReason').val()==""){
						$("#DialogWarning").text("Please input Cancel reason");
					} else {
						checkForm('Cancel');
						$(this).dialog('close');
					}
	
				}
			}		
		}
	
	openModelDialog(content, options);
}

function checkLineItem(){
	var getTotalAmt=0;
	var status=0;
	var SRNumArr = new Array();
	var CIIDArr = new Array();
	var DirectCost = 0;
	var NonDirectCost = 0;
	var SalesProjectID = $("#SalesProjectID").val();
	
	$("#DataTableLevel2 tr").each(function(i){
		var $this = $(this);
		
		var OrderType = $this.find("td[COL_NAME='OrderType'] div").text();	
		if (OrderType==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Action Type in line "+ItemNo+".");
			status=1;
			return false;
		} else if(OrderType.substr(0,3)!="NEW"){
			var PrevCostItemID = $this.find("td[COL_NAME='PrevCostItemID'] div").text();	
			if (PrevCostItemID==""){	
				var ItemNo = $this.attr("dataindex");
				showModeDialog("NO Old Cost Item ID in line "+ItemNo+".");
				status=1;
				return false;
			}
		}
	//JM task No:31956 ==================================================
	if(document.getElementById('ContinueFlag').checked==true){
		

		 $this.find("td[COL_NAME='OrderType'] div").text('CONTINUE');
	
		 getTotalAmt=parseFloat(getTotalAmt)+parseFloat($this.find("td[COL_NAME='TotalCostUSD'] div").text().replace(/,/g, ''));
		 
		if(getTotalAmt>=100000){
	 
			showModeDialog("Sorry total amount must be less than 100K USD to use continue action, Please check total amount.");
			status=1;
			return false;
		}
	 

		  var autogen=AutoGen_Checker($this.find("td[COL_NAME='VendorCode'] div").text(),$this.find("td[COL_NAME='CostType'] div").text());

		if(autogen==0){
			 NoCIId = false;
			 showModeDialog("Auto-Continue is not allowed for "+$this.find("td[COL_NAME='PrevCostItemID'] div").text()+"<br><br>Vendor should be active or Check selected Cost Type rule for auto-generate PR");
			 status=1;
			return false;
		}
		var ContractStart = $this.find("td[COL_NAME='ContractStart'] div").text();
		var ContractEnd = $this.find("td[COL_NAME='ContractEnd'] div").text();
		
		if(ContractStart == "" || ContractEnd == ""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Contract Date in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var CCC = $this.find("td[COL_NAME='CCC'] div").text();
		if(CCC == ""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO CCC in line "+ItemNo+".");
			status=1;
			return false;
		}
		var PrevCostItemID = $this.find("td[COL_NAME='PrevCostItemID'] div").text();
		if(checkOldCIShipTo(PrevCostItemID) == 0){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO ShipToLoc in line "+ItemNo+" old cost item. This old cost item("+PrevCostItemID+") cannot be 'Continue' action type.");
			status=1;
			return false;
		}
		
	}else{
		var OrderType = $this.find("td[COL_NAME='OrderType'] div").text();	
		if (OrderType=="CONTINUE"){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("Action Type in line "+ItemNo+" cannot be CONTINUE. Please click 'Continue Flag' to select this option.");
			status=1;
			return false;
		}
	}
	//===============================================================
		
		
		var BudgetType = $this.find("td[COL_NAME='BudgetType'] div").text();	
		if (BudgetType==""){	
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Budget Item Type in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var Currency = $this.find("td[COL_NAME='Currency'] div").text();	
		if (Currency==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Currency in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var UnitCost = $this.find("td[COL_NAME='UnitCost'] div").text();	
		if (UnitCost==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Unit Cost in line "+ItemNo+".");
			status=1;
			return false;
		} else if (formatNumber(UnitCost)<0){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("Unit Cost must not be less than 0 in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var UOM = $this.find("td[COL_NAME='UOM'] div").text();	
		if (UOM==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO UOM in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var Quantity = $this.find("td[COL_NAME='Quantity'] div").text();	
		if (Quantity==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Quantity in line "+ItemNo+".");
			status=1;
			return false;
		} else if (formatNumber(Quantity)<0){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("Quantity must not be less than 0 in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var ContractPeriod = $this.find("td[COL_NAME='ContractPeriod'] div").text();
		if (formatNumber(ContractPeriod)<0){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("Contract Period must not be less than 0 in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var CostType = $this.find("td[COL_NAME='CostType'] div").text();	
		if (CostType==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Cost Type in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var CostCat = $this.find("td[COL_NAME='CostCat'] div").text();	
		if (CostCat==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Item Category in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var CostSubcat = $this.find("td[COL_NAME='CostSubcat'] div").text();	
		if (CostSubcat==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Item Sub-Category in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var Description = $this.find("td[COL_NAME='Description'] div").text();	
		if (Description==""){
			var ItemNo = $this.attr("dataindex");
			showModeDialog("NO Description in line "+ItemNo+".");
			status=1;
			return false;
		}
		
		var SRNum = $this.find("td[COL_NAME='SRNum'] div").text();
		var USNNum = $this.find("td[COL_NAME='UniversalServiceNumber'] div").text();
        var ProductCode = $this.find("td[COL_NAME='ProductCode'] div").text();
		if(SalesProjectID==""){
			if(requireSR(CostType)){
				//if(SRNum=="" && ProductCode==""){
				if(SRNum=="" && USNNum == "" && ProductCode == "" ){
					var ItemNo = $this.attr("dataindex");
					showModeDialog("NO SR Number / Service ID / Product Code in line "+ItemNo+".");
					status=1;
					return false;
				}
				DirectCost += 1;
				//DirectCost = true;
				//DirectCostFlag = false;
			} else {
				NonDirectCost += 1;
				//if(DirectCostFlag){
				//	AllDirectCost = false;
				//}
				//DirectCostFlag = false;
			}
		}
		SRNumArr[i] = SRNum;
		
		var CIID = $this.find("td[COL_NAME='PrevCostItemID'] div").text();
		//if(CIID!=""){
			CIIDArr[i] = CIID;		
		//}
		//update ExRate_USD & Total Cost USD on submit mode		
		var Exchange  = eval("InvCurExchangeData."+Currency);
		var TotalCost = formatNumber($this.find("td[COL_NAME='TotalCost'] div").text());		
		var TotalCostUSD = formatCurrency(TotalCost*Exchange);
		$this.find("td[COL_NAME='ExRate_USD'] div").text(Exchange);
		$this.find("td[COL_NAME='TotalCostUSD'] div").text(TotalCostUSD);
	});

	if(status==0){
		if(SalesProjectID=="" && (DirectCost>0 && NonDirectCost>0)){			
			showModeDialog("All Cost Type must be direct cost.");
			status=1;
			return false;
		}
		
		if(SRNumDuplicate(SRNumArr)){
			status == 1;
			return false;
		}
		
		if(PrevCostItemDuplicate(CIIDArr)){
			status == 1;
			return false;
		}
		
	}
	
	if(status == 1){
		status=0;
		return false;
	}else{
		return true;
	}
}

function SRNumDuplicate(SRNum) {
	var duplicated = true;
	var dataParam = "type=SRNumDup&SRNum="+SRNum;
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
			//alert(serverData);
			if(serverData!=0){
				showModeDialog("The following SR Number is duplicated:<br/><br/>"+serverData);
			} else {
				duplicated = false;
			}
		}
	});
	
	return duplicated;

}

function clickLv2SelectedData(){
	var current_row_id =$("#DataTableLevel2").attr('current_row_id');
	//var lv3_current_row_id =$("#DataTableLevel3").attr('current_row_id');
	//var lv3a_current_row_id =$("#DataTableLevel3a").attr('current_row_id');
	//var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"'] td[COL_NAME='RecordType'] div").text();
	//var RecordType = $("#DataTableLevel2 tr[id='"+current_row_id+"']").attr("recordtype");
	
	$("#DataTableLevel2 tr[id='"+current_row_id+"']").click();

	/*if (RecordType=="Charge" && lv3_current_row_id !=""){
		$("#DataTableLevel3 tr[id='"+lv3_current_row_id+"']").click();
	} else if (RecordType=="CN" && lv3a_current_row_id !="") {
		$("#DataTableLevel3a tr[id='"+lv3a_current_row_id+"']").click();
	}*/
}

function setCurrentInvoiceLine(){
	var current_row_id = $("#DataTableLevel2").attr("current_row_id");
	var CurrentInvoiceLine = $("#DataTableLevel2 tr[id='"+current_row_id+"']").attr("dataindex");
	$('#CurrentInvoiceLine').val(CurrentInvoiceLine);
}

function CopyInvoiceLine(){
	//var row_data_Id = $("#DataTableLevel2").attr("current_dataid");
	var rowId = $("#DataTableLevel2").attr("current_row_id");
	$("#DataTableLevel2 tr[id='"+rowId+"']").click();
	var ID = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("dataid");
	//var CurrentStep = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("currentStep");
	//var Status = $("#DataTableLevel2 tr[id='"+rowId+"']").attr("status");
	var InvoiceID = $("#InvDataID").val();
	var rowDataStr = "[{\"ID\":\"\"";
	rowDataStr += ",\"InvoiceID\":\""+InvoiceID+"\"";
	//rowDataStr += ",\"CurrentStep\":\"1\"";
	//rowDataStr += ",\"Status\":\"\"";
	//rowDataStr += ",\"LineStatus\":\"Saved\"";
	
    $("#DataTableLevel2 tr[id='"+rowId+"']").children().each( function(i){
      var colName = $(this).attr("COL_NAME");
	  if(colName!="ItemCreateUser" && colName!="ItemCreateDate" && colName!="ItemLastUpdUser" && colName!="ItemLastUpdDate"){
		  //var colType = $(this).attr("COL_TYPE");
		  var val = $(this).children(":first").text();
		  rowDataStr+=",\""+colName+"\":\""+escapeCharacter(val)+"\"";
	  }
    });
	rowDataStr+="}]";
	console.log(rowDataStr);
	//alert(rowDataStr);
	AddInvoiceLine(eval(rowDataStr+"[0]"));
	$("#DataTableLevel2 tr:last").click();
}

function formatAccCode(code) {
	if (code) {
		code = code.replace(/-/g, '');
		
		var seg1, seg2, seg3, seg4;
		seg1 = code.substr(0, 5);
		seg2 = code.substr(5, 4);
		seg3 = code.substr(9, 4);
		seg4 = code.substr(13);
		
		code = seg1+'-'+seg2+'-'+seg3+'-'+seg4;
	}
	return code;
}

function InvoiceLineOnClick(obj){
    // console.log('InvoiceLineOnClick');
	var previousRowID = $("#DataTableLevel2").attr("current_row_id");
	//var previousRowStep = parseInt($("#"+previousRowID).attr("currentstep"));
	//var previousRecordType = $("#"+previousRowID).attr("recordtype");
	SelectContentRow(obj);
	CheckDataChanged(obj,previousRowID);
	
    //SelectCostItemRow(subLv);
    //SelectReceivingRow(subLv);
    //SelectEventLogRow(obj);
    //SelectStatusButton(obj);	
    //LockupAndUnlockData(previousRowStep);
	CalculateTotalCost();
	$('#divNewVendor').css("display","none");
	document.getElementById('cbNewVendor').checked = false;
	// task 12278
	if (document.Input.BudgetType[0].checked == false && document.Input.BudgetType[1].checked == false) {
		document.Input.BudgetType[1].checked = true;
	}
	
	//SelectRecordType(obj,previousRecordType);
}

function addNextAction(action, parm, ObjStep){
	var formObj = $("#Input");
	var NextAction = "<input type=\"hidden\" name=\"nextaction\" value=\""+action+"\" />";
	NextAction += "<input type=\"hidden\" name=\"nextaction_parm\" value=\""+parm+"\" />";
	if(ObjStep!=undefined){
		NextAction += "<input type=\"hidden\" name=\"nextaction_objstep\" value=\""+ObjStep+"\" />";
	}
	formObj.append( $(NextAction) );
}

function getPaymentAmount(){
	var PaymentAmount = parseFloat($("#InvLineEditTable tr td[COL_NAME='PaymentAmount']").text());
	if (PaymentAmount==''){
		PaymentAmount = 0;
	}
	return PaymentAmount;
}

function SetCurrentValueToAttribute(obj){
	Value = $(obj).val();
	$(obj).attr("oldvalue2", Value);
}
Date.prototype.lastday = function() {
    var d = new Date(this.getFullYear(), this.getMonth() + 1, 0);
    return d.getDate();
};

var ac;
function vendor_ac() {
	//<![CDATA[
  
	jQuery(function() {
		var options = {
			serviceUrl: responsexml_path,
			width: 300,
			delimiter: /(,|;)\s*/,
			deferRequestBy: 0, //miliseconds
			noCache: true //set to true, to disable caching
		};
		
		ac = $('#InvLineEditTable input[name=VendorName]').autocomplete(options);
	});
	
	//]]>
}

function updateAutoCompleteOption(n) {
	console.log(ac);
	ac.setOptions({ 
		params: { type:'LiveVendorSearch' } ,
		onSelect: function(value, data){ 
			//$('#InvLineEditTable input[name=VendorID]').val(data.ID);
			$('#InvLineEditTable input[name=VendorCode]').val(data.EpicorCode);
			$('#InvLineEditTable input[name=VendorName]').val(data.value);
			$('#divNewVendor').css("display","none");
			updateBackDataTable($('#InvLineEditTable input[name=VendorName]'));
			updateBackDataTable($('#InvLineEditTable input[name=VendorCode]'));
			//hideConfirm();
		}
	});
}

function updateVendor() {
	if ($('#InvLineEditTable input[name=VendorName]').val()=='')
	{
		$('#divNewVendor').css("display","none");
		document.getElementById('cbNewVendor').checked = false;
		$('#InvLineEditTable input[name=VendorCode]').val('');
		$('#InvLineEditTable input[name=VendorName]').val('');
	} else {
		$('#divNewVendor').css("display","");
	}
}

function checkVendorExist(obj) {
	if (obj.checked){
		$('#InvLineEditTable input[name=VendorCode]').val('');
	}
}

function nextStepToSubmit(mode) {
	
	//if(mode!="SaveMode"){
		clickLv2SelectedData();
		
		if(checkHeader() == false){
			window.setTimeout("hiddenModeDialog()", 1000);
			return false;
		}  else if(checkLineItem() == false){
			window.setTimeout("hiddenModeDialog()", 1000);
			return false;
		}
	//}
	var SalesProjectID = $("#SalesProjectID").val();
	
	//CSCM-31795
	
	/*var BackToBackFlag = false;
	if(document.getElementById('BackToBackFlag').checked==true) {
		BackToBackFlag = true;
	} else {
		BackToBackFlag = false;
	}*/
	var BackToBackFlag = document.getElementById('BackToBackFlag').value;
	console.log("BackToBackFlag : " + BackToBackFlag);
	
	if(SalesProjectID!='' || checkDirctCost()){
		if(mode!="SaveMode"){
			checkForm('SaveNextStep');
			return;
		} else {			
			window.setTimeout("hiddenModeDialog()", 1000);
			SPNum=true;
		}
	} else {
		SPNum=false;
	}	
	
	CalculateTotalCost();
	//CSCM-31795
	var ReadOnlyObj = $("#SalesProjectID, #ProjectNum, #ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #InvLineEditTable input , #InvLineEditTable select , #InvLineEditTable textarea, #InvLineEditTable a, #ContinueFlag, #BackToBackFlag, input[name=UrgentFlag]");
	//var ReadOnlyObj = $("#SalesProjectID, #ProjectNum, #ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #InvLineEditTable input , #InvLineEditTable select , #InvLineEditTable textarea, #InvLineEditTable a, #ContinueFlag, input[name=UrgentFlag]");
	ReadOnlyObj.each(function(i){
		setObjectReadonly($(this));
	});
	
	$("#PageButtonAreaEditTable, #Savebtn, #AddItem, #CopyItem, #DelItem, #SearchItem").each(function(i){
		$(this).css("display", "none");
	});

    $("#prodCodeToggle, #srNumToggle").each(function(i){
        if(!$(this).hasClass('notActive')) {
            $(this).addClass('notActive');
        }
    });

    $('#NextStepLock').val("true");

	$('#BUAprrovalList').attr('style','');
	$('#AprrovalList').attr('style','');
	
	$('#nStepbtn').attr('style','display:none');
	$('#pStepbtn').attr('style','');
	$('#Submitbtn').attr('style','');
	
	var ApproveCapSeq3 = getObject('ApproveCapSeq3');
	clearOptions(ApproveCapSeq3);
	var ApproveOpSeq3 = getObject('ApproveOpSeq3');
	clearOptions(ApproveOpSeq3);
	var ApproveCapSeq4 = getObject('ApproveCapSeq4');
	clearOptions(ApproveCapSeq4);	
	var ApproveOpSeq4 = getObject('ApproveOpSeq4');
	clearOptions(ApproveOpSeq4);
	var ApproveCapSeq5 = getObject('ApproveCapSeq5');
	clearOptions(ApproveCapSeq5);
	var ApproveCapSeq6 = getObject('ApproveCapSeq6');
	clearOptions(ApproveCapSeq6);
	var ApproveCapSeq7 = getObject('ApproveCapSeq7');
	clearOptions(ApproveCapSeq7);
	var ApproveCapSeq9 = getObject('ApproveCapSeq9');
	clearOptions(ApproveCapSeq9);
	var ApproveOpSeq5 = getObject('ApproveOpSeq5');
	clearOptions(ApproveOpSeq5);
	var ApproveOpSeq6 = getObject('ApproveOpSeq6');
	clearOptions(ApproveOpSeq6);
	var ApproveOpSeq7 = getObject('ApproveOpSeq7');
	clearOptions(ApproveOpSeq7);
	var ApproveOpSeq9 = getObject('ApproveOpSeq9');
	clearOptions(ApproveOpSeq9);
	
	var Capex = getObject('RequestedCapEx').value;
	var Opex = getObject('RequestedOpEx').value;		
	
	if(Capex==0){
		lockBUAmountfield('capex');
	}
	
	if(Opex==0){
		lockBUAmountfield('opex');
	}
	
	CalTotalBuReqPerChange('capex');
	CalTotalBuReqPerChange('opex');
	var BudgetID = document.getElementById('InvDataID').value;
	
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	//CSCM-31795
	//var url = responsexml_path+'?type=ApprovalFlow&ID='+BudgetID+'&Capex='+Capex+'&Opex='+Opex+'&SPNum='+SPNum;
	var url = responsexml_path+'?type=ApprovalFlow&ID='+BudgetID+'&Capex='+Capex+'&Opex='+Opex+'&SPNum='+SPNum+'&B2BFlag='+BackToBackFlag;
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	var LastSeqCap,LastSeqOp, prevbudgettype;
	var CapblankRecordAdded, OpblankRecordAdded, defaultselected = false;
	
	if (xmlhttp.readyState == 4) {
		xmlDoc=xmlhttp.responseXML;
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			var budgettype = xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue;
			var seq = xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue;
			var groupdesc = xmlDoc.getElementsByTagName('option')[i].childNodes[3].childNodes[0].nodeValue;
			var username = xmlDoc.getElementsByTagName('option')[i].childNodes[4].childNodes[0].nodeValue;
			var user = xmlDoc.getElementsByTagName('option')[i].childNodes[5].childNodes[0].nodeValue;
			var defaultuser = xmlDoc.getElementsByTagName('option')[i].childNodes[6].childNodes[0].nodeValue;
			
			if(username=="?"){
				username = "";
			}
			
			if(budgettype =="CapRole"){
				type = "Cap";
			} else if(budgettype =="OpRole" || budgettype =="COSRole"){
				type = "Op";
			}
			
			if (eval('LastSeq'+type+'!=seq')){
				var ApproveObj = $('#Approve'+type+'Seq'+seq)
				ApproveObj.parent().prev().text(groupdesc+' :');					
				ApproveObj.attr('style','');
				ApproveObj.parent().parent().attr('style','');
				// task 12687
				MyApproverTitle.push(groupdesc);
			}
			
			eval('Approve'+type+'Seq'+seq).options.add(new Option(user, username));
			eval('LastSeq'+type+'= seq') ;
				
			if(defaultuser=="true"){					
				selectindex = (eval('Approve'+type+'Seq'+seq).options.length)-1;
				defaultselected = true;
			}
			
			if(defaultselected){
				eval('Approve'+type+'Seq'+seq).options.selectedIndex=selectindex;
			}
			
			if(prevbudgettype!=budgettype){
				defaultselected = false;
			}
			
			prevbudgettype = budgettype;			
			
		
		}
		return true;
		
	}
}

function previousStep(){
	$('#MACost, #BUAprrovalList, #AprrovalList').attr('style','display:none');
	$('#AprrovalList tr[id!="ALHeader"]').attr('style','display:none');
	$('#AprrovalList tr td select').attr('style','display:none');
	$('#AprrovalList tr td select').parent().prev().text('');
	
	$('#pStepbtn').attr('style','display:none');
	$('#Submitbtn').attr('style','display:none');
	$('#PageButtonAreaEditTable, #Savebtn, #nStepbtn').attr('style','');
	
	var ReadOnlyObj = "#InvLineEditTable input, #InvLineEditTable a, ";
	if(getObject('SalesProjectID').value !=''){
		ReadOnlyObj += "#SalesProjectID, ";
		$('#SearchItem').css("display", ""); 
	} else {
		ReadOnlyObj += "#ProjectNum, ";
	}

	var Capex = getObject('RequestedCapEx').value;
	var Opex = getObject('RequestedOpEx').value;
	
	if(Capex==0){
		ReadOnlyObj += "#BUAprrovalList tr td INPUT[id^='capex_limit_'], #BUAprrovalList tr td INPUT[id^='capex_limitpercent_'], ";
	}
	
	if(Opex==0){
		ReadOnlyObj += "#BUAprrovalList tr td INPUT[id^='opex_limit_'], #BUAprrovalList tr td INPUT[id^='opex_limitpercent_'], ";
	}

	//CSCM-31795	
	//ReadOnlyObj += "#ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #InvLineEditTable select , #InvLineEditTable textarea, #ContinueFlag, input[name=UrgentFlag]";
	ReadOnlyObj += "#ProjectName, #ProjectName, #Description, #Justification, #ImpactDesc, #ProjectManager, #ProjectInitiator, #ProjectSponsor, #InvLineEditTable select , #InvLineEditTable textarea, #ContinueFlag, #BackToBackFlag, input[name=UrgentFlag]";
	var ClearReadOnlyObj = $(ReadOnlyObj);
	ClearReadOnlyObj.each(function(i){
		clearObjectReadonly($(this));
	});
	
	$("#AddItem, #CopyItem, #DelItem").each(function(i){
		$(this).css("display", "");
	});

    $('#NextStepLock').val("false");

    SRManCheck();

	toggleContinue();
}

function clearOptions(selectObj) {
	selectObj.length = 0;
}

function CalculateTotalCost(){
  var CapTotalCost = 0;
  var OpTotalCost = 0;
  
  $("#DataTableLevel2 tr").each(function(i){
	var BudgetType = $(this).find("td[COL_NAME='BudgetType'] div").text();
    var TotalCostUSD = formatNumber($(this).find("td[COL_NAME='TotalCostUSD'] div").text());
	
    if(BudgetType=='Capex'){		
		CapTotalCost += TotalCostUSD;
	} else if(BudgetType=='Opex') {
		OpTotalCost += TotalCostUSD;
	}

  });
  
  $("#RequestedCapEx").val(formatCurrency(CapTotalCost));
  $("#RequestedOpEx").val(formatCurrency(OpTotalCost));

  // Vincent Leung code
  for(no=1; no<=10; no++) {
    if ($("#opex_limit_"+no)){
	  cost = $("#opex_limit_"+no).val().replace(/,/g, "");
      if (cost > OpTotalCost) {
        $("#opex_limit_"+no).val(formatCurrency(OpTotalCost));
        $("#opex_limitpercent_"+no).val(100);
      }
    }
    if ($("#capex_limit_"+no)){
      cost = $("#capex_limit_"+no).val().replace(/,/g, "");
      if (cost > CapTotalCost) {
        $("#capex_limit_"+no).val(formatCurrency(CapTotalCost));
        $("#capex_limitpercent_"+no).val(100);
      }
    }
  }
}

function ChangedLevel3Quantity(obj) {

  var quantity = $(obj).val();
  var CurL3RowId =  $(obj).parent().parent().parent().attr("id");
  var oldvalue = $(obj).attr("oldvalue");
  
  if(parseFloat(oldvalue)==quantity) {
    return;
  }
  
  // 验证输入是否有效
  if( isNaN(parseFloat(quantity)) || parseFloat(quantity)<=0 ) {
    quantity = 0;
  } else {
  // 输入有效但是不规整时，强制设置为规整格式
  quantity = parseFloat(quantity);
  quantity = quantity.myToFixed(4); // 保留两位小数点
  }
  $(obj).val(quantity);
  // 判断输入值大小是否在允许范围
  var ReQuantity = $("#"+CurL3RowId+" td[COL_NAME='ReQuantity'] div").text();
  var SeQuantity = $("#"+CurL3RowId+" td[COL_NAME='SeQuantity'] div").text();
  SeQuantity = parseFloat(SeQuantity);
  ReQuantity = parseFloat(ReQuantity);
  // 修正数据
  SeQuantity = isNaN(SeQuantity)?0:SeQuantity;
  ReQuantity = isNaN(ReQuantity)?0:ReQuantity;
  
  if(quantity > (ReQuantity-SeQuantity) ) {
    var callback = 'SetObjectToFocus()';
    LAST_ACTIVE_OBJECT_ID = obj.id;
    var showMsg = "Input Error <br /><br />Quantity must less than or equal to \""+(ReQuantity-SeQuantity)+"\"";
    showModeDialog(showMsg, callback, "Y");
    return;
  }
  
  // 如果数量已经修改了，则需要修改相关的数据
  if( parseFloat(oldvalue) != parseFloat($(obj).val()) ) {
    var oldPaymentAmount = getPaymentAmount();
	// 调整第三层中价格数量
    CalculateLeavel3Amount(CurL3RowId);
    // 调整第三层中美元数量
    CalculateLeavel3AmountUSD(CurL3RowId);

  }
}

function updateTotalCost(){

	var UnitCost = formatNumber(document.getElementById('UnitCost').value);
	var Quantity = formatNumber(document.getElementById('Quantity').value);
	var ContractPeriod = formatNumber(document.getElementById('ContractPeriod').value);
	
	if(ContractPeriod<=0){
		ContractPeriod = 1;
	}
	var TotalCost = UnitCost*Quantity*ContractPeriod;
	
	//document.getElementById('TotalCost').innerHTML = formatCurrency(TotalCost);
	document.getElementById('TotalCost').textContent = formatCurrency(TotalCost);
	updateBackDataTable(document.getElementById('TotalCost'));
	/*var Currency = $("#"+CurL3RowId+" td[COL_NAME='OrCurrency'] div").text();
	var Exchange  = eval("InvCurExchangeData."+Currency);
	var CalculateAmout = parseFloat(UnitPrice * Quantity * Exchange);
	Amount = (isNaN(Amount))?0:Amount;
	CalculateAmout = (isNaN(CalculateAmout))?0:CalculateAmout;

	$(obj).val(Amount.myToFixed(2));*/

	updateTotalCostUSD(TotalCost);
}

function updateTotalCostUSD(TotalCost){
	
	if(TotalCost==undefined){
		TotalCost = formatNumber(document.getElementById('TotalCost').innerHTML);
		//TotalCost = formatNumber(document.getElementById('TotalCost').textContent);
	}

	var Currency = document.getElementById('Currency').value;
	
	//console.log("Curr :(" + Currency + ")");
	if ( Currency != "") {
		var Exchange  = eval("InvCurExchangeData."+Currency);
		//console.log(Exchange);

		var TotalCostUSD = parseFloat(TotalCost*Exchange);
		document.getElementById('ExRate_USD').value = Exchange;
		TotalCostUSD = (isNaN(TotalCostUSD))?0:TotalCostUSD;

		//document.getElementById('TotalCostUSD').innerHTML = formatCurrency(TotalCostUSD);
		document.getElementById('TotalCostUSD').textContent = formatCurrency(TotalCostUSD);
		updateBackDataTable(document.getElementById('TotalCostUSD'));		
	}

}

function SearchMAItem() {
  var SalesProjectID = $("#SalesProjectID").val();
  
  if(SalesProjectID=="") {
    showModeDialog("Please input Sales Project ID.");
    return;
  }
  
  var url="search_maitem.php?SalesProjectID="+SalesProjectID;
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=700,height=400,left=0,top=0";
  window.open(url,'', WinInterface);
}

function SearchSPItem() {
  /*var SalesProjectID = $("#SalesProjectID").val();
  
  if(SalesProjectID=="") {
    showModeDialog("Please input Sales Project ID.");
    return;
  }
  */
  var url="search_spitem.php";
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=1000,height=400,left=0,top=0";
  window.open(url,'', WinInterface);
}

function SearchUSN() {

  var url="search_usn.php";
  var WinInterface = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=400,left=0,top=0";
  window.open(url,'', WinInterface);
}

/** 查询 Cost Item 数据 */
function LoadMAItemInfo(CNID) {
  
  showModeMessage("Please wait...");
  
  var dataParam = "type=SearchMAItem&CNID="+CNID;

  $.ajax({
	type: "GET",
	url: responsexml_path,
	data:dataParam,
	success:backLoadMAItemInfo,
	async:false
  });
  // 隐藏提示窗口
  window.setTimeout("hiddenModeDialog()", 1000);
}

function backLoadMAItemInfo(serverData){
  try{
    eval("var backServerData = "+serverData+";");
    var MAItemData = backServerData.MAItem;
	if (MAItemData==''){
		showModeDialog("No Item find.");
		return false;
	}
    
	var MAItemIDArr = new Array();
	$("#DataTableLevel2 tr td[COL_NAME='MALineID'] div").each(function(i){
      var IdVal = $(this).text();
      if(IdVal!=""){
        MAItemIDArr.push(IdVal);
      }
    });
    
    for(var i=0; i<MAItemData.length; i++ ) {      
      var NoMAItemId = true;
      var MAItemID = MAItemData[i].MALineID;
      for(j=0; j<MAItemIDArr.length; j++ ){
        if(MAItemIDArr[j]==MAItemID){
          NoMAItemId = false;
        }
      }
      if(NoMAItemId) {
        AddInvoiceLine(MAItemData[i]);
      }
    }
	
	var rowID = $("#DataTableLevel2").attr("current_row_id");
	$("#" + rowID).click();

  } catch(e) {
  // do nothing
  }
}

function renew_city_options(country, city, CityVal) {
	var T_T_val;
	if (city == 'FromCity') {
		var T_T = getObject('FromCity');
		T_T_val = T_T.value;
		if ( CityVal != null && CityVal != "") {
				T_T_val = CityVal;
		}
		clearOptions(T_T);
		T_T.options[0] = new Option(' - Please Select - ', '');
		/*var T_T_O = getObject('CostFromCityOther');
		clearOptions(T_T_O);
		T_T_O.style.display = 'none';*/
	} else if (city == 'ToCity') {
		var T_T = getObject('ToCity');
		T_T_val = T_T.value;
		if ( CityVal != null && CityVal != "") {
				T_T_val = CityVal;
		}		
		clearOptions(T_T);
		T_T.options[0] = new Option(' - Please Select - ', '');
		/*var T_T_O = getObject('CostToCityOther');
		clearOptions(T_T_O);
		T_T_O.style.display = 'none';*/
	}
	
	if (!country) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	var url = responsexml_path+'?type=city&countryid='+country; 
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	if (xmlhttp.readyState == 4) {
		xmlDoc=xmlhttp.responseXML;
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
			if (T_T.options[i+1].value == T_T_val) {
                T_T.value = T_T_val;
            }
		}
		updateBackDataTable(T_T);
		return true;
	}
}

function renew_costtype_options() { // task 12278
	var T_T = getObject('CostType');
    let val = T_T.value;
	clearOptions(T_T);
	T_T.options[0] = new Option(' - Please Select - ', '');
	if(document.Input.BudgetType[0].checked == false && document.Input.BudgetType[1].checked == false) return false;
	
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your browser does not support real time checking.');
	var cp_op = "";
	if (document.Input.BudgetType[0].checked == true) cp_op = "Capex";
	if (document.Input.BudgetType[1].checked == true) cp_op = "Opex";	
	var url = responsexml_path+'?type=costtype&budgettype='+cp_op;

	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) { 
		xmlDoc = xmlhttp.responseXML; 
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
		}
        T_T.value = val;
	}
    renew_cat_options(T_T.value);
    return true;
}

function renew_cat_options(CostType, CatValue) {
	var T_T = getObject('CostCat');
    let T_T_val = T_T.value;
	//console.log("Input Item Cat Value : " + CatValue);
	//console.log("Item Cat Value : " + T_T_val);
	
	if ( CatValue != null && CatValue != "") {
		T_T_val = CatValue;
	}
	clearOptions(T_T);
	T_T.options[0] = new Option(' - Please Select - ', '');
	// clearOptions(getObject('CostSubcat'));
	// getObject('CostSubcat').options[0] = new Option(' - Please Select - ', '');
	// clearOptions(getObject('Nomenclate'));
	// getObject('Nomenclate').options[0] = new Option(' - Please Select - ', '');

	
	if (!CostType) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	var cp_op = "";
	if (document.Input.BudgetType[0].checked == true) cp_op = "Capex";
	if (document.Input.BudgetType[1].checked == true) cp_op = "Opex";
	var url = responsexml_path+'?type=cat&codecat='+CostType+'&budgettype='+cp_op; 
	
	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	if (xmlhttp.readyState == 4) {
		xmlDoc=xmlhttp.responseXML;
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
            if (T_T.options[i+1].value == T_T_val) {
                T_T.value = T_T_val;
            }
		}
        renew_subcat_options(T_T.value);
		updateBackDataTable(T_T);
	}
    return true;
}

function renew_subcat_options(k, subCatValue) {
	var T_T = getObject('CostSubcat');
    let T_T_val = T_T.value;
	
	if ( subCatValue != null && subCatValue != "") {
		T_T_val = subCatValue;
	}	
	clearOptions(T_T);
	T_T.options[0] = new Option(' - Please Select - ', '');

	if (!k) return false;
	xmlhttp = GetXmlHttpObject();
	if (xmlhttp == null) alert('Your Browswer does not support real time checking.');
	var cp_op = "";
	if (document.Input.BudgetType[0].checked == true) cp_op = "Capex";
	if (document.Input.BudgetType[1].checked == true) cp_op = "Opex";
	var url = responsexml_path+'?type=subcat&codecat='+k+'&budgetType='+cp_op; 

	xmlhttp.open('GET', url, false);
	xmlhttp.send(null);
	
	if (xmlhttp.readyState == 4) {
		xmlDoc=xmlhttp.responseXML;
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
            if (T_T.options[i+1].value == T_T_val) {
                T_T.value = T_T_val;
            }
		}
        renew_nomen_options(T_T.value);
		updateBackDataTable(T_T);
	}
    return true;
}

function renew_nomen_options(k, nomenValue) {
	var T_T = getObject("Nomenclate");
    let T_T_val = T_T.value;
	
	if ( nomenValue != null && nomenValue != "") {
		T_T_val = nomenValue;
	}
	
	clearOptions(T_T);
	T_T.options[0] = new Option(' - Please Select - ',"");
	
	if(!k) return false;
	xmlhttp=GetXmlHttpObject();
	if (xmlhttp == null) alert ("Your Browswer does not support real time checking.");
	var url = responsexml_path+"?type=nomen&codecat="+k;
	xmlhttp.open("GET",url,false);
	xmlhttp.send(null);

	if (xmlhttp.readyState == 4){
		xmlDoc = xmlhttp.responseXML;
		for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
            if (T_T.options[i+1].value == T_T_val) {
                T_T.value = T_T_val;
            }
		}
		updateBackDataTable(T_T);
	}
    return true;
}
/*
function renew_BUHeadTitle(name,n) {
	if(!name) return false;
	xmlhttp=GetXmlHttpObject();
	if (xmlhttp == null) alert ("Your Browswer does not support real time checking.");
	var url = responsexml_path+"?type=title&name="+name;
	xmlhttp.open("GET",url,false);
	xmlhttp.send(null);

	if (xmlhttp.readyState == 4){
		xmlDoc = xmlhttp.data.value;
		alert(xmlDoc);
		/*for (i = 0; i < xmlDoc.getElementsByTagName('option').length; i++) {
			T_T.options[i+1] = new Option(xmlDoc.getElementsByTagName('option')[i].childNodes[1].childNodes[0].nodeValue, xmlDoc.getElementsByTagName('option')[i].childNodes[0].childNodes[0].nodeValue);
		}
		return true;
	}	
}*/

function renew_BUHeadTitle(name,n) {

	var dataParam = "type=title&name="+name;
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
			$('#BUHead_'+n).parent().next().text(serverData);
			return true;
		}
	});
	
}

function getSelectedValue(ObjectID){
	jObject = getObject(ObjectID);
	var w = jObject.selectedIndex;
	//if (w==0){
		// kavis fix bug: w == -1 will cause error
		var selected_text;
		if(w<0){
			selected_text = "";
		} else {
			selected_text = jObject.options[w].text;
		}
		//jObject.options[w].text;
/*
	} else{
		var selected_text = jObject.options[w].text;
	}*/
	//alert(selected_text);
	return selected_text;
}
function lockProjectField(value,field){
	if(value.length!=0){
		//$('#'+field).attr('disabled', true);		
		$('#'+field).prop('disabled', true);
		if(field=='ProjectNum'){			
			$('#SearchItem').css("display", "");
			//$('#SRNum').attr('disabled', '');
			$('#SearchSPbtn').attr('style','');
			//$('#SearchSRbtn').attr('style','');
		} else {
			$('#SearchSPbtn').attr('style','display:none');
		}
	} else {
		//$('#'+field).attr('disabled', '');		
		$('#'+field).prop('disabled', '');
		if(field=='ProjectNum'){
			$('#SearchItem').css("display", "none");
			//$('#SRNum').attr('disabled', true);
			//$('#SearchSPbtn').attr('style','display:none');
			//$('#SearchSRbtn').attr('style','display:none');
		} else {
			$('#SearchSPbtn').attr('style','');
		}
	}
}

function IsEmptyLastItem(){
	var empty = true;
	$("#DataTableLevel2 tr:last td[col_name!='LineNum'] div").each(function(i){	
		if($(this).text()!=''){
			empty = false;
			return false;
		}
	});
	
	if(empty){
		return true;
	}else{
		return false;
	}	
}

function checkSubmit(){
	var Empty = false;
	var MyBUApprover = new Array();
	var MyApprover = new Array();
	var curApprover = "";

	/*$("#BUAprrovalList tr td select").each(function(i){	
		if($(this).val()!=''){
			NotEmpty = true;
			return false;
		}
	});	*/
	
	// task 12687
	$("#BUAprrovalList tr td select").each(function(i){	
		curApprover = $(this).val();
		if (curApprover != '') {
			MyBUApprover.push(curApprover);
		}
	});

	// task 12687	
	if (MyBUApprover.length > 1) {
		for (var m=0; m<MyBUApprover.length; m++) {
			curApprover = MyBUApprover[m];
			for (var n=m+1; n<MyBUApprover.length; n++) {
				if (MyBUApprover[n] == curApprover) {
					showModeDialog("Duplicate Budget Request Approver.");
					return false;
				}
			}
		}
	}
		
	//if(NotEmpty){
		$("#AprrovalList tr td select[style!='display:none;']").each(function(i){	
			if($(this).val()==''){
				Empty = true;
				//var approver = $(this).parent().prev().text();
				return false;
			} else { // task 12687
				if ($(this).val() != null) {
					MyApprover.push($(this).val());
				}
			}
		});
		if(Empty){
			showModeDialog("Please select approver.");
			return false;			
		} else { // task 12687
			if (MyBUApprover.length != 0) {
				for(var i=0; i<MyBUApprover.length; i++) {
					for (var j=0; j<MyApprover.length; j++) {
						if (MyBUApprover[i] == MyApprover[j]){
							showModeDialog("Budget Request Approver cannot be the same as "+MyApproverTitle[j]);	
							return false;
						}
					}
				}
			}
			checkForm('Submit');			
		}
	/*}else{
		showModeDialog("Please select BU Heads Approver.");
		return false;
	}*/
}

function BuReqAmountChange(obj,type){
	if(type=="Capex"){
		var RequestedAmt = formatNumber(getObject('RequestedCapEx').value);
	} else {
		var RequestedAmt = formatNumber(getObject('RequestedOpEx').value);
	}
	var percent = (formatNumber(obj.value)/RequestedAmt*100).toFixed(2);
	$(obj).next().val(percent);
	
	CalTotalBuReq(type);
	/*if(type=="Capex"){
		var total = CalTotalBuReqChange('capex');
		$('#TotalCapex').text(total);
		var totalper = CalTotalBuReqPerChange('capex');
		$('#TotalCapexPer').text('&nbsp;('+totalper+'%)');
	} else {
		var total = CalTotalBuReqChange('opex');
		$('#TotalOpex').text(total);
		var totalper = CalTotalBuReqPerChange('opex');
		$('#TotalOpexPer').text('&nbsp;('+totalper+'%)');
	}*/
}

function BuReqPerChange(obj,type){
	if(type=="Capex"){
		var RequestedAmt = formatNumber(getObject('RequestedCapEx').value);
	} else {
		var RequestedAmt = formatNumber(getObject('RequestedOpEx').value);
	}
	var amount = formatCurrency((formatNumber(obj.value)*RequestedAmt/100));
	var perval = (formatNumber(obj.value)).toFixed(2);
	$(obj).val(perval);
	$(obj).prev().val(amount);
	
	CalTotalBuReq(type);
	
}

function CalTotalBuReq(type){	
	if(type=="Capex"){
		var total = CalTotalBuReqPerChange('capex');
		$('#TotalCapexPer').html('&nbsp;('+total+'%)');
		var totalamount = formatCurrency(CalTotalBuReqChange('capex'));
		$('#TotalCapex').text(totalamount);
	} else {
		var total = CalTotalBuReqPerChange('opex');
		$('#TotalOpexPer').html('&nbsp;('+total+'%)');
		var totalamount = formatCurrency(CalTotalBuReqChange('opex'));
		$('#TotalOpex').text(totalamount);
	}
}

function CalTotalBuReqChange(type){
	var total = 0;
	$("#BUAprrovalList tr td INPUT[id^='"+type+"_limit_']").each(function(i){	
		total += formatNumber($(this).val());
	});	
	return total;
}

function CalTotalBuReqPerChange(type){
	var total = 0;
	$("#BUAprrovalList tr td INPUT[id^='"+type+"_limitpercent_']").each(function(i){	
		total += formatNumber($(this).val());
	});
	return total.toFixed(2);
}

function renew_BUHeadAmount(approver,no){
	if(approver==""){
		$("#capex_limit_"+no).val('');
		$("#capex_limitpercent_"+no).val('');
		$("#opex_limit_"+no).val('');
		$("#opex_limitpercent_"+no).val('');
		CalTotalBuReq('Capex');
		CalTotalBuReq('Opex');
		return;
	}
	
	if(formatNumber($("#capex_limit_"+no).val())==0){
		var RequestedAmt = formatNumber(getObject('RequestedCapEx').value);
		var remainlimit = RequestedAmt-CalTotalBuReqChange('capex');
		if(remainlimit>0){
			$("#capex_limit_"+no).val(formatCurrency(remainlimit));
			var percent = (remainlimit/RequestedAmt*100).toFixed(2);
			$("#capex_limitpercent_"+no).val(percent);
			CalTotalBuReq('Capex');
		}
	}
	
	if(formatNumber($("#opex_limit_"+no).val())==0){
		var RequestedAmt = formatNumber(getObject('RequestedOpEx').value);
		var remainlimit = RequestedAmt-CalTotalBuReqChange('opex');
		if(remainlimit>0){
			$("#opex_limit_"+no).val(formatCurrency(remainlimit));
			var percent = (remainlimit/RequestedAmt*100).toFixed(2);
			$("#opex_limitpercent_"+no).val(percent);
			CalTotalBuReq('Opex');
		}
	}
}

function lockBUAmountfield(type){
	var ReadOnlyObj = $("#BUAprrovalList tr td INPUT[id^='"+type+"_limit_'], #BUAprrovalList tr td INPUT[id^='"+type+"_limitpercent_']");
	ReadOnlyObj.each(function(i){	
		$(this).val('');
	});
	setObjectReadonly(ReadOnlyObj);
}

function disableDateField(){
	var ReadOnlyObj = $("#ProjectTargetRFS_year, #ProjectTargetRFS_month, #ProjectTargetRFS_day, #ContractStart_year, #ContractStart_month, #ContractStart_day, #ContractEnd_year, #ContractEnd_month, #ContractEnd_day");
	setObjectReadonly(ReadOnlyObj);
}

function SPIDDefaultValues(SPID) {	
	if (!SPID) return false;
	
	var justification ="Cost of sales for provisioning";
	var	impact ="Can't provision customer orders";

	var dataParam = "type=SPIDProjectName&SPID="+SPID;
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
			$('#ProjectName').val(serverData);
			$('#Justification').val(justification);
			$('#ImpactDesc').val(impact);
			//showModeDialog("Project Name, Justification & Impact if not approved are changed.");
			return true;
		}
	});	

}

function checkDirctCost(){
	var DirctCost;
	
	$("#DataTableLevel2 tr").each(function(i){
		var $this = $(this);
		
		var CostType = $this.find("td[COL_NAME='CostType'] div").text();	
		if (CostType.substr(0,3)=="COS"){
			DirctCost = true;			
		} else {
			DirctCost = false;
			return;
		}		
	});
	
	return DirctCost;
	
}

function LoadCostItemInfo(CIID,BRID) {
  
  showModeMessage("Please wait...");
  
  var dataParam = "type=CostItemInfo&CIID="+CIID+"&BRID="+BRID;

  $.ajax({
	type: "GET",
	url: responsexml_path,
	data:dataParam,
	success:backLoadCostItemInfo,
	async:false
  });
  // 隐藏提示窗口
  window.setTimeout("hiddenModeDialog()", 1000);
}

function backLoadCostItemInfo(serverData){
  try{
    eval("var backServerData = "+serverData+";");
    var LinkedID = backServerData.LinkedID;
	
	if(LinkedID!=""){
		showModeDialog(LinkedID);
		$('#PrevCostItemID').val('');
		return false;
	}
	var CostItemData = backServerData.PrevCostItem;
	if (CostItemData==''){
		showModeDialog("No Item find.");
		$('#PrevCostItemID').val('');
		return false;
	}
    
	var PrevCostItemIDArr = new Array();
	var current_row_id =$("#DataTableLevel2").attr('current_row_id');
	$("#DataTableLevel2 tr[id!='"+current_row_id+"'] td[COL_NAME='PrevCostItemID'] div").each(function(i){
      var IdVal = $(this).text();
      if(IdVal!=""){
        PrevCostItemIDArr.push(IdVal);
      }
    });
    
    for(var i=0; i<CostItemData.length; i++ ) {      
      var NoCIId = true;
      var PrevCostItem = CostItemData[i].PrevCostItemID;
		//jm task No:31956

		if(CostItemData[i].SRNum.startsWith("SR") && CostItemData[i].SRNum.replace("SR","")==000000) {
			CostItemData[i].SRNum="";
        }

        if (!CostItemData[i].SRNum.startsWith("SR")) {
            CostItemData[i].SRNum = "";
            CostItemData[i].ProductCode = CostItemData[i].SRNum;
        }
		updateBackDataTable(document.getElementById("SRNum"));
		updateBackDataTable(document.getElementById("ProductCode"));

      for(j=0; j<PrevCostItemIDArr.length; j++ ){
        if(PrevCostItemIDArr[j]==PrevCostItem){
          NoCIId = false;
		  showModeDialog("Old Cost Item ID is duplicated with other item.");
		  $('#PrevCostItemID').val('');
		  return false;
        }
      }
      if(NoCIId) {
		//console.log ("Order Type" + $('#OrderType').find(":selected").val());
		CreateInvoiceEditPage(CostItemData[i], $('#OrderType').find(":selected").val());
		if(document.getElementById('ContinueFlag').checked==true)
			disableQuanOrContPer();
		else
			enableQuanOrContPer();
		return true;
        //AddInvoiceLine(CostItemData[i]);
      }
    }

  } catch(e) {
  // do nothing
  }
}

//JM TASK 
function hasOnlyDigits(value) {
    return /^-?\d+$/.test(value);
}
	
function AutoGen_Checker(PrevVendorCode,PrevCostType) {	
 
var continueThis;
	var dataParam = "type=AutoGen_Checker&PrevVendorCode="+PrevVendorCode+"&PrevCostType="+PrevCostType;
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
		//	 alert(serverData);
			 
				 continueThis = serverData
		 
			
		}
	});

	
	return continueThis;

}

function checkOldCIShipTo(CIID){
	var dataParam = "type=checkOldCIShipTo&CIID="+CIID;
	var result = "";
	
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
			result = serverData;
		}
	});
	if(result == "")
		return 0;
	else
		return 1;
}

function getCostSaving(CIID, UnitCost, UOM) {
	var dataParam = "type=CostSaving&CIID="+CIID+"&Cost="+UnitCost;
	var saving = 0;
	var UOMTimeUnit = 0;
	var OldUOMTimeUnit = 0;
	
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		dataType:"json",
		async:false,
		success: function(serverData) {
			OldUnitCost = serverData.UnitCost;
			OldUOM = serverData.UOM;
			
			console.log("OldUnitCost : " + OldUnitCost);
			console.log("OldUOM : " + OldUOM);
		}
	});
	
	if ( UOM == OldUOM) {
		saving = OldUnitCost - UnitCost;
	} else {
		if ( UOM == 'EA' || UOM == 'BG' || UOM == 'BX' || UOM == 'JB' || UOM == 'LT' || UOM == 'PK' || UOM == 'PR' || UOM == 'RK' || UOM == 'ST' || UOM == 'UT' || UOM == 'US') {
			UOMType = "Object";
		} else {
			UOMType = "Time";
		}
		if ( OldUOM == 'EA' || OldUOM == 'BG' || OldUOM == 'BX' || OldUOM == 'JB' || OldUOM == 'LT' || OldUOM == 'PK' || OldUOM == 'PR' || OldUOM == 'RK' || OldUOM == 'ST' || OldUOM == 'UT' || OldUOM == 'US') {
			OldUOMType = "Object";
		} else {
			OldUOMType = "Time";
		}
		
		console.log("UOMType:" + UOMType );
		console.log("OldUOMType:" + OldUOMType );
		
		if ( UOMType != OldUOMType) {
			saving = -1;
		} else if (UOMType == "Object" && OldUOMType == "Object") {
			saving = OldUnitCost - UnitCost;
		} else { //Both Time related UOM, calculate the TimeUnit in minute
			if ( UOM == 'MM') {
				UOMTimeUnit = 43200;
			} else if ( UOM == 'MN') {
				UOMTimeUnit = 1;
			} else if ( UOM == 'WW') {
				UOMTimeUnit = 10080;
			} else if ( UOM == 'DD') {
				UOMTimeUnit = 1440;
			} else if ( UOM == 'HH') {
				UOMTimeUnit = 60;
			} else if ( UOM == 'YR') {
				UOMTimeUnit = 525600;
			} else if ( UOM == '3M') {
				UOMTimeUnit = 129600;
			} else if ( UOM == '15') {
				UOMTimeUnit = 7884000;
			}
			if ( OldUOM == 'MM') {
				OldUOMTimeUnit = 43200;
			} else if ( OldUOM == 'MN') {
				OldUOMTimeUnit = 1;
			} else if ( OldUOM == 'WW') {
				OldUOMTimeUnit = 10080;
			} else if ( OldUOM == 'DD') {
				OldUOMTimeUnit = 1440;
			} else if ( OldUOM == 'HH') {
				OldUOMTimeUnit = 60;
			} else if ( OldUOM == 'YR') {
				OldUOMTimeUnit = 525600;
			} else if ( OldUOM == '3M') {
				OldUOMTimeUnit = 129600;
			} else if ( OldUOM == '15') {
				OldUOMTimeUnit = 7884000;
			}
			
			console.log("UOMTimeUnit : " + UOMTimeUnit);
			console.log("OldUOMTimeUnit : " + OldUOMTimeUnit);
			
			if ( (OldUnitCost / OldUOMTimeUnit - UnitCost / UOMTimeUnit) * UOMTimeUnit < 0 ) {
				saving = 0;
			} else {
				saving = (OldUnitCost / OldUOMTimeUnit - UnitCost / UOMTimeUnit) * UOMTimeUnit;
			}
		}
	}
	
	return saving;
}
//===========================================
//#31956
function postPopAction_tm(temp, view) {
	if (temp['ID'] > 0) {
		LoadCostItemInfo(temp['ID']);
		//InputSetter(getObject("PrevCostItemID"), temp['CIID']);
	} 
}

function PrevCostItemDuplicate(CIID) {	
	var duplicated = true;
	
	var sorted_arr = CIID.sort();
	//var results = [];
	for (var i = 0; i < CIID.length - 1; i += 1) {
		if (sorted_arr[i + 1] == sorted_arr[i] && sorted_arr[i]!="") {
			//results.push(sorted_arr[i]);
			showModeDialog("Old Cost Item "+sorted_arr[i]+" is duplicated with other item.");
			return true;
		}
	}
	

	var dataParam = "type=PrevCostItemDup&CIID="+CIID;
	$.ajax({
		type: "GET",
		url: responsexml_path,
		data:dataParam,
		async:false,
		success: function(serverData) {
			//alert(serverData);
			if(serverData!=0){
				showModeDialog(serverData);
			} else {
				duplicated = false;
			}
		}
	});

	
	return duplicated;

}

function renewCCCDropdown(signedCo, CCCValue) {
	var selected = false;
    var o = document.getElementById("CCC");
    if (o) {
        o.value = '';
        clearOptions(o);
        if (signedCo && ccc_map[signedCo]) {
            o.options[0] = new Option('- Please Select -', '');

            for (let i=0; i<ccc_map[signedCo].length; i++) {
                let data = ccc_map[signedCo][i];
                o.options[i+1] = new Option(data.ccc + " (" + data.desc + ")", data.ccc);
                if (data.default && !selected) {
                    o.options[i+1].selected = 1;
                }
				if ( data.ccc == CCCValue) {
					o.options[i+1].selected = 1;
					selected = true;
				}
            }
        } else {
            o.options[0] = new Option('- Please Select Signed Company -', '');
        }
    }
	updateBackDataTable(document.getElementById("CCC"));
}

function enableSRNumField() {
     console.log('enableSRNumField');
    if (requireSR($('#CostType').val())) {
        var SRMan = document.getElementById("SRMan");
		var USNMan = document.getElementById("USNMan");
        var prodCodeMan = document.getElementById("ProdCodeMan");
        SRMan.style.visibility = "visible";
		USNMan.style.visibility = "visible";
        prodCodeMan.style.visibility = "hidden";
        // console.log('require SR');
        $('#srNumToggle').addClass('notActive');
        //$('select#ProductCode').attr('disabled', 'disabled');
		$('select#ProductCode').prop('disabled', 'disabled');
        let currentStep = $("#CurrentStep").val();
        let lockByNextStep = $('#NextStepLock').val();
        // console.log('currentStep = ' + currentStep + ', lockByNextStep = ' + lockByNextStep);
        if ((!currentStep || parseInt(currentStep) <= 1) && lockByNextStep == 'false') {
            // console.log('show SearchSRbtn');
            $('#SearchSRbtn').show();
            // console.log('enable input#SRNum');
            //$('input#SRNum').attr('disabled', '');
			$('input#SRNum').prop('disabled', '');
			$('input#UniversalServiceNumber').prop('disabled', '');
            $('#prodCodeToggle').removeClass('notActive');
        }
    }
}

function enableProdCodeField() {
     console.log('enableProdCodeField');
    if (requireSR($('#CostType').val())) {
        var SRMan = document.getElementById("SRMan");
		var USNMan = document.getElementById("USNMan");
        var prodCodeMan = document.getElementById("ProdCodeMan");
        SRMan.style.visibility = "hidden";
		USNMan.style.visibility = "hidden";
        prodCodeMan.style.visibility = "visible";
        // console.log('require SR');
        $('#prodCodeToggle').addClass('notActive');
        // console.log('hide SearchSRbtn');
        $('#SearchSRbtn').hide();
		$('#CheckEmptySR').hide();
        // console.log('disabled SRNum');
        //$('input#SRNum').attr('disabled', 'disabled');
		$('input#SRNum').prop('disabled', 'disabled');
		$('input#UniversalServiceNumber').prop('disabled', 'disabled');
        let currentStep = $("#CurrentStep").val();
        let lockByNextStep = $('#NextStepLock').val();
        // console.log('currentStep = ' + currentStep + ', lockByNextStep = ' + lockByNextStep);
        if ((!currentStep || parseInt(currentStep) <= 1) && lockByNextStep == 'false') {
            //$('select#ProductCode').attr('disabled', '');
			$('select#ProductCode').prop('disabled', '');
            $('#srNumToggle').removeClass('notActive');
        }

    }
}

function enableUSNField() {
    console.log('enableUSNField');
    //if (requireSR($('#CostType').val())) {
        var USNMan = document.getElementById("USNMan");
        USNMan.style.visibility = "visible";

        let currentStep = $("#CurrentStep").val();
        let lockByNextStep = $('#NextStepLock').val();
        // console.log('currentStep = ' + currentStep + ', lockByNextStep = ' + lockByNextStep);
        if ((!currentStep || parseInt(currentStep) <= 1) && lockByNextStep == 'false') {

			$('input#UniversalServiceNumber').prop('disabled', '');

        }

}

function getUSN(SRNum) {
	
	console.log('Start Get USN ');
	SRNum = (SRNum || "").trim();
	if (SRNum != "") {
	    console.log("Looking up USN with SR Number:", SRNum);
		
		var dataParam = "type=getUSN&SRNum="+SRNum;
		
		$.ajax({
			type: "GET",
			url: responsexml_path,
			data:dataParam,
			success: function (response) {
				console.log("Set USN : ", response);
				//document.getElementById("UniversalServiceNumber").value = response;
				console.log($('#UniversalServiceNumber').length);
				$('#UniversalServiceNumber').val(response);
				updateBackDataTable($('#UniversalServiceNumber'));
				if ( response == "") {
					alert("No Service ID Found!");
				}
			},
			async:false
		  });
		  
	} else {
		$('#UniversalServiceNumber').val("");
		updateBackDataTable($('#UniversalServiceNumber'));
	}
}
function checkUSN(USNNum) {
	
	console.log('Start Check USN ');
	USNNum = (USNNum || "").trim();
	if (USNNum != "") {

		showModeMessage("Please wait...");				
		var dataParam = "type=checkUSN&USNNum="+USNNum;
		
		$.ajax({
			type: "GET",
			url: responsexml_path,
			data:dataParam,
			dataType:"json",
			success: function (response) {
				console.log("Response : ", response);
				//document.getElementById("UniversalServiceNumber").value = response;
				//console.log($('#UniversalServiceNumber').length);
				
				//updateBackDataTable($('#UniversalServiceNumber'));
				if (!response || $.isEmptyObject(response)) {
					console.log("Failure to call API");
					
				} else {
					if ( !response.SRNum &&　(!response.SubscriptionCount || response.SubscriptionCount === 0) ) {
						setTimeout( function () {
							alert("Invalid Service ID [" + USNNum + "]");
							$('#CheckEmptySR').hide();
							$('#SRNum').val("");
							$('#UniversalServiceNumber').val("");
						}, 10);
					} else if ( !response.SRNum ) {
						setTimeout( function () {
							alert("No SR Number Found with Service ID [" + USNNum + "]");
						}, 10);
						$('#SRNum').val("");
						updateBackDataTable($('#SRNum'));
						$('#CheckEmptySR').show();
					} else {
						$('#SRNum').val("SR" + response.SRNum);
						updateBackDataTable($('#SRNum'));
						$('#CheckEmptySR').hide();
					}					
				}
				setTimeout(hiddenModeDialog, 2000);
			},
			async:true
		  });
		  
		  //window.setTimeout("hiddenModeDialog()", 2000);
		  
	} else {
		$('#SRNum').val("");
		updateBackDataTable($('#SRNum'));
		$('#CheckEmptySR').hide();
	}
}

function checkEmptySR(USNNum) {
	
	console.log('Start Check Empty SR : ' + USNNum);
	USNNum = (USNNum || "").trim();
	if (USNNum != "") {
	    console.log("Call Bond BP to validate USN number : ");
				
		var dataParam = "type=checkSR&USNNum="+USNNum;
		
		$.ajax({
			type: "GET",
			url: responsexml_path,
			data:dataParam,
			success: function (response) {
				console.log("SR Num : ", response);
				//document.getElementById("UniversalServiceNumber").value = response;
				//console.log($('#UniversalServiceNumber').length);
				//$('#SRNum').val(response);
				//updateBackDataTable($('#UniversalServiceNumber'));
				if ( response == "" ) {
					alert("No SR Number Found with Service ID [" + USNNum + "]");
				}				
			},
			async:false
		  });
	}
}
