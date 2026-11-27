var ReadOnlyElement = new Array("SignedCo","VendorType","VendorCode","GLCode","Currency","UnitCost","Quantity");

function openCIWindow(file){
  var width = "800";
  var height = "1000";
  var scroll = "1";
  temp = "toolbar=no,location=no,directories=no,status=yes,scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function openWindow(file, width, height, status, scroll){
  var temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scroll+",resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  window.open(file,'',temp);
}

function openGlWindow() {
  var width = "500";
  var height = "400";
  var url="../../../../pctCommon/PopSelect.php?p=gl&f=GLCode&i=0";
  var temp = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  var signed = document.getElementById("SignedCo").value;
  if(signed!="" ) {
    url= url+"&co="+signed;
    window.open(url,'',temp);
  }
}

function openSrWindow() {
  var width = "500";
  var height = "400";
  var url="../../../../pctCommon/PopSelect.php?p=sr&f=SRNum&i=0";
  var temp = "toolbar=no,location=no,directories=no,status=0,scrollbars=yes,resizable=yes,copyhistory=no,width=" + width + ",height=" + height + ",left=0, top=0";
  var signed = document.getElementById("SignedCo").value;
  window.open(url,'',temp);
}

function openPopWindow(url, width, height, event) {
  var srcObject = null;
  var revisionHeight = 0;
  
  if(window.event!=undefined) {
    event = window.event;
    srcObject = event.srcElement;
  } else {
    srcObject = event.target;
    revisionHeight = 15;
  }
  
  var IframeObject = null;
  if(document.getElementById("_IframeObject")) {
    IframeObject = document.getElementById("_IframeObject");
    IframeObject.style.display = "block";
  } else {
    var IframeObject = document.createElement("IFRAME");
    IframeObject.id = "_IframeObject";
    IframeObject.name = "_IframeObject";
    IframeObject.frameBorder=0;
    IframeObject.style.width  = width+"px";
    IframeObject.style.height = height+"px";
    IframeObject.style.position = "absolute";
    IframeObject.style.border = "solid 1px #6f6f6f";
    
    document.body.appendChild(IframeObject);
  }
  var ex = getPosX(srcObject);
  var ey = getPosX(srcObject);
  IframeObject.style.left = (ex-(width/2))+"px";
  IframeObject.style.top  = (ey-18-revisionHeight)+"px";
  // 调整url
  if( url.indexOf("?")==-1 ) {
    url = url+"?w="+width+"&h="+height;
  } else {
    url = url+"&w="+width+"&h="+height;
  }
  if(document.getElementById("SignedCo")) {
    url += "&SignedCo=" + document.getElementById("SignedCo").value;
  }
  IframeObject.src = url;
}

function backToList() {
  var result =  window.confirm("Please confirm to exit");
  if(result) {
    window.opener = null;
    window.open("","_self"); //fix ie7
    window.close();
  }
}

function formatCurrency(num) {
  num = num.toString().replace(/\$|\,/g,'');
  if(isNaN(num)) {
    num = "0";
  }
  sign = (num == (num = Math.abs(num)));
  num = Math.floor(num*10000+0.50000000001);
  cents = num%10000;
  
  num = Math.floor(num/10000).toString();
  if(cents<10) { 
    cents = "000" + cents;
  }else if (cents<100) {
    cents = "00" + cents;
  }else if(cents<1000) {
    cents = "0" + cents;
  }
  
  for (var i = 0; i < Math.floor((num.length-(1+i))/3); i++) {
    num = num.substring(0,num.length-(4*i+3))+','+ num.substring(num.length-(4*i+3));
  }
  
  return (((sign)?'':'-') + num + '.' + cents);
}

// 删除所有 Select 标签中所有 Option
function moveAllOption(selectObj) {
  var optionOldLen = selectObj.length;
  for(i=0;i<optionOldLen;i++) {
    selectObj.options[0]=null;
  }
}

// 选择下拉框中的某项
function selectedOneOption(objId, selectedValue ) {
  var poptions = $("#"+objId+">option");
  poptions.each(
    function () {
      if(this.value==selectedValue) {
        this.selected = true;
      };
    }
    );
}

// CostType 选择项变化时
function changedCostType(obj) {
  // 控制SRnumber 查询按钮
  var costType = $("#CostType").val();
  var prefix   = costType.substr(0,3);
  
  if(costType!="" && prefix=="COS" ) {
    // 必须填写状态
    $("#SRNumMark").html("<font color='red'>&nbsp;*&nbsp;</font>");
  } else {
    // 可以填写
    $("#SRNumMark").html("");
  }
  
  var optionIndex =obj.selectedIndex;
  var codeCat = obj.options[optionIndex].getAttribute("CodeCat");
  // 删除现有的 option
  var CostCatObj = document.getElementById("CostCat");
  var optionOldLen = CostCatObj.length;
  for(i=0;i<optionOldLen;i++) {
    CostCatObj.options[0]=null;
  }
  // 读取 CostCat option 中的值
  var jsStr = "jsonCostCat."+codeCat;
  try {
    var jsonOption = eval(jsStr);
    if(jsonOption!=undefined ) {
      // 生成 CostCat 的 option
      var optionNewLen = jsonOption.length;
      for(i=0; i<optionNewLen; i++ ) {
        var optionStr = jsonOption[i];
        var optionArr = optionStr.split("_,_");
        CostCatObj[i+1]=new Option(optionArr[1],optionArr[0]);
      }
    }
  } catch(e) {}
  // 处理 CostCat, 默认是选择了option 的第一项
  CostCatObj = document.getElementById("CostCat");
  changedCostCat(CostCatObj);
  
  // 处理部分字段锁定
  LockSomePOField();
  // 查询 MRC 状态
  CurrentCostItemIsMRC();
}

// CostCat 选择项变化时
function changedCostCat(obj) {
  var optionIndex = obj.selectedIndex;
  var optionValue = "";
  if(optionIndex>=0) {
    optionValue = obj.options[optionIndex].value;
  }
  // 删除 CostSubcat 的 option
  var CostSubcatObj = document.getElementById("CostSubcat");
  var optionOldLen = CostSubcatObj.length;
  for(i=0;i<optionOldLen;i++) {
    CostSubcatObj.options[0]=null;
  }
  // 读取 CostSubcat option 中的值
  var jsStr = "jsonCostSubcat."+optionValue;
  try{
    var jsonOption = eval(jsStr);
    if(jsonOption!=undefined ) {
      var optionNewLen = jsonOption.length;
      for(i=0; i<optionNewLen; i++ ) {
        var optionStr = jsonOption[i];
        var optionArr = optionStr.split("_,_");
        CostSubcatObj[i+1]=new Option(optionArr[1],optionArr[0]);
      }
    }
  } catch(e) {}
}

// 处理Vendor数据
var OldVendorCode = "";
function changVendorType(obj) {
  var vendorType = obj.value;
  if(vendorType=="") {
    vendorType="ALL";
  };
  var jsStr = eval("var jsonOption = vendor_"+vendorType+"."+vendorType+";");

  var VendorCodeObj = document.getElementById("VendorCode");
  var oldVendor = VendorCodeObj.value;
  
  moveAllOption(VendorCodeObj);
  
  for(i=0; i<jsonOption.length; i++ ) {
    var optionStr = jsonOption[i];
    var optionArr = optionStr.split("_,_");
    VendorCodeObj[i+1]=new Option(optionArr[1],optionArr[0]);
    VendorCodeObj[i+1].setAttribute("VendorType", optionArr[2] );
    if(optionArr[0] == oldVendor ) {
      VendorCodeObj[i+1].selected = true;
    }
  }
  
  if(document.getElementById("ReachCost")) {
    var reachCost = document.getElementById("ReachCost");
    if(vendorType=="REACH") {
      try{
        var jsonOption = jsonReachCost.REACH;
        var optionNewLen = jsonOption.length;
        for(i=0; i<optionNewLen; i++ ) {
          var optionStr = jsonOption[i];
          var optionArr = optionStr.split("_,_");
          reachCost[i+1]=new Option(optionArr[1],optionArr[0]);
        }
      } catch(e) {}
      $("#ReachCost_Mark").css("display", "inline");
    } else {
      // 删除所有 option
      moveAllOption(reachCost);
      $("#ReachCost_Mark").css("display", "none");
    }
  }
}

// 处理 vendorType 等于 reach
function changedVendorCode(obj) {
  var optionIndex =obj.selectedIndex;
  var vType = obj.options[optionIndex].getAttribute("VendorType");
  document.getElementById("VendorType").value = vType;
  var reachCost = document.getElementById("ReachCost");
  if(vType.toLowerCase()=="reach") {
    try {
      var jsonOption = jsonReachCost.REACH;
      var optionNewLen = jsonOption.length;
      for(i=0; i<optionNewLen; i++ ) {
        var optionStr = jsonOption[i];
        var optionArr = optionStr.split("_,_");
        reachCost[i+1]=new Option(optionArr[1], optionArr[0]);
      }
    } catch(e) {}
  } else {
    // 删除所有 option
    moveAllOption(reachCost);
  }
}

//返回vendor数据
function backVendor(dataStr) {
  // 空字符串返回时，
  if(dataStr=="") {
    return;
  }
  // document.write(dataStr);
  var Vendor = document.getElementById("VendorCode");
  // 删除 option
  moveAllOption(Vendor);
  var selectArr = dataStr.split("{;}");
  for(i=0; i<selectArr.length; i++) {
    var optionArr = (selectArr[i]).split("[;]");
    Vendor[i+1]=new Option(optionArr[1], optionArr[0]);
    (Vendor[i+1]).setAttribute("VendorType", optionArr[2]);
    // 选中上一个 option 的值
    if(OldVendorCode==optionArr[0]) {
      (Vendor[i+1]).selected = true;
    }
  }
}

// 查询PO Number
var oldSoPOLineNumVal = "";
var oldPoLineNumber = "";
var canReplaceData  = "";

// 验证po信息
function backPoNumber(dataStr) {
  // document.write(dataStr);
  var PODataUnmatch = 0;
  var UnmatchError = '';
  
  if(dataStr=="error") {
    $("#PONumStatusSpan").html("<font color=red></font>");//PO no and PO line no not found
    $("#PONumStatusSpan").attr("status", "Invalid");
    // clearObjectReadonly(ReadOnlyElement);
    return;
  }
  try {
    // 判断是否为新增状态
    var isNew = true;
    if($("#ID").val()!="") {
      isNew = false;
    }
    // 公司ID
    var curSigndCo = "";
    //document.write(dataStr);
    eval(" var poNumberData = "+dataStr);
    BackPOInfoData = poNumberData;
    if(canReplaceData=="N") {
      return;
    }
    
    // 选择 Signed Company
    for(key in poNumberData) {
      switch(key) {
        case "SigndCo":
          var code = poNumberData.SigndCo;
          var coV = $("#SignedCo").val();
          //          if(isNew) {
          //            if(coV=="") {
          selectedOneOption("SignedCo", code);
          //            }
          //          }
          coV = $("#SignedCo").val();
          if(code!=coV) {
            PODataUnmatch=1;
            UnmatchError += "SigndCo="+code+";";
          } else {
          //setObjectReadonly("SigndCo");
          }
          break;
        case "VendorType":
          var code = poNumberData.VendorType;
          var tvd  = $("#VendorType").val();
          //          if(isNew) {
          //            if(tvd=="") {
          selectedOneOption("VendorType", code);
          //            }
          //          }
          tvd  =$("#VendorType").val();
          if(code!=tvd) {
            PODataUnmatch=7;
            UnmatchError += "VendorType="+code+";";
          } else {
          //setObjectReadonly("VendorType");
          }
          break;
        case "VendorCode":
          var code = poNumberData.VendorCode;
          var vcV  =$("#VendorCode").val();
          //          if(isNew) {
          //            if(vcV=="") {
          selectedOneOption("VendorCode", code);
          var vcObj = document.getElementById("VendorCode");
          var optionIndex =vcObj.selectedIndex;
          if(optionIndex>0) {
            var vType = vcObj.options[optionIndex].getAttribute("VendorType");
            selectedOneOption("VendorType", vType);
            changVendorType(document.getElementById("VendorType"));
          }
          //            }
          //          }
          vcV  =$("#VendorCode").val();
          if(code!=vcV) {
            PODataUnmatch=2;
            UnmatchError += "VendorCode="+code+";";
          } else {
          //setObjectReadonly("VendorCode");
          }
          break;
        case "SRNum":
          var code  =poNumberData.SRNum;
          var srV  =$("#SRNum").val();
          //          if(isNew) {
          //            if(srV=="") {
          $("#SRNum").val(code);
          //            }
          //          }
          srV  =$("#SRNum").val();
          if(code!=srV) {
            PODataUnmatch=9;
            UnmatchError += "SRNum="+code+";";
          }
          checkSrNumber();
          break;
        case "GLCode":
          var code  =poNumberData.GLCode;
          var glV  =$("#GLCode").val();
          //          if(isNew) {
          //            if(glV=="") {
          $("#GLCode").val(code);
          //            }
          //          }
          glV  =$("#GLCode").val();
          if(code!=glV) {
            PODataUnmatch=3;
            UnmatchError += "GLCode="+code+";";
          }
          //setObjectReadonly("GLCode");
          break;
        case "Currency":
          var code  =poNumberData.Currency;
          var curV  =$("#Currency").val();
          //          if(isNew){
          //            if(curV==""){
          selectedOneOption("Currency", code);
          //            }
          //          }
          curV  =$("#Currency").val();
          if(code!=curV) {
            PODataUnmatch=4;
            UnmatchError += "Currency="+code+";";
          } else {
          //setObjectReadonly("Currency");
          }
          break;
        case "UnitCost":
          var code  =poNumberData.UnitCost;
          var unV  =$("#UnitCost").val();
          //          if(isNew) {
          //            if(unV=="") {
          $("#UnitCost").val(code);
          //            }
          //          }
          unV  =$("#UnitCost").val();
          if(code!=unV) {
            PODataUnmatch=5;
            UnmatchError += "UnitCost="+code+";";
          } else {
          //setObjectReadonly("UnitCost");
          }
          break;
        case "Quantity":
          var code  =poNumberData.Quantity;
          var recV  =$("#Quantity").val();
          //          if(isNew) {
          //            if(recV=="") {
          $("#Quantity").val(code);
          //              $("#FirstReceiveQty").val(code);
          //            }
          //          }
          recV  =$("#Quantity").val();
          if(code!=recV) {
            PODataUnmatch=8;
            UnmatchError += "Quantity="+code+";";
          } else {
          //setObjectReadonly("Quantity");
          }
          break;
        case "ReadyDate":
          var code =poNumberData.ReadyDate;
          var redV =getDataInputValue("ReadyDate");
          //          if(isNew) {
          //           if(redV=="") {
          setDataInputValue("ReadyDate", code);
          setDataInputValue("FirstReceiveDate", code);
          changedHandoverTime();
          //            }
          //          }
          break;
        case "PODate":
          var code  = poNumberData.PODate;
          var poDateV =getDataInputValue("PODate");
          //          if(isNew) {
          //            if(poDateV=="") {
          setDataInputValue("PODate", code);
          //           }
          //         }
          break;
        case "Description":
          var code  =poNumberData.Description;
          var desV  =$("#Description").val();
          //         if(isNew) {
          //           if(desV=="") {
          $("#Description").text(code);
          //           }
          //         }
          break;
      }
    }
    // Recount USD Total
    calculateAmount();
    
    // 检查公司是否错误
    if(PODataUnmatch>0) {
      $("#PONumStatusSpan").html("<font color=red></font>");//PO information unmatch
      $("#PONumStatusSpan").attr("status", "Invalid");
      return;
    }
    // is ok display nothing
    $("#PONumStatusSpan").html("");
    $("#PONumStatusSpan").attr("status", 'Valid');
  // setObjectReadonly(ReadOnlyElement);
  
  } catch(e) {
    
    var statusVal = document.getElementById("_ajaxCallStatus").value;
    document.getElementById("_ajaxCallStatus").value = statusVal+"Error:"+e.toString();
  } finally {
    // 有 PO 和 PO Line 时， 锁定四个字段
    LockSomePOField();

    if(PODataUnmatch>0) {
      var statusVal = document.getElementById("_ajaxCallStatus").value;
      document.getElementById("_ajaxCallStatus").value = statusVal+"Unmatch:"+PODataUnmatch+";"+UnmatchError+"|";
    }
  }

}

// 清除 PO number 的查询状态
function setPONumberStatus(type, msg, status) {
  if(type== undefined ) {
    type="OK"
    };
  if(msg == undefined ) {
    msg=""
    };
  if(status==undefined) {
    status = "";
  }
  if(type=="ERROR") {
    $("#PONumStatusSpan").html("<font color=red>"+msg+"</font>");
    $("#PONumStatusSpan").attr("status", status );
  } else if(type=="OK") {
    $("#PONumStatusSpan").html("<font color=blue>"+msg+"</font>");
    $("#PONumStatusSpan").attr("status", status );
  }
}

// 查询SR Number
function checkSrNumber() {
  var sr = $.trim($("#SRNum").val());
  // 清除 PCCWG Service ID 旧内容
  //$("#PCCWGServiceID").val("");
  if(sr=="") {
    $("#SRNumChecked").html("");
    $("#SRNumChecked").attr("status", "Active");
    return;
  }
  var preFix = sr.substr(0, 2);
  if(preFix.toLowerCase()=="sr") {
    sr = sr.substr(2);
  }
  if(sr=="") {
    $("#SRNumChecked").html("");
    $("#SRNumChecked").attr("status", "Active");
    return;
  }
  
  //toLowerCase
  var dataParam = "a=checkSrNumber&srno="+sr;
  $.ajax({
    type: "POST",
    url: "ajax_call.php",
    data:dataParam,
    success:backSRNumber,
    async:false
  });
}

function backSRNumber(dataStr) {
  dataStr = $.trim(dataStr); // 去除空格

  var DataArr = dataStr.split(";");
  dataStr = DataArr[0];
  // $("#PCCWGServiceID").val(DataArr[1]);
  
  if(dataStr=="") {
    // is ok display nothing
    $("#SRNumChecked").html("");
    return;
  } else {
    if(dataStr=="Active") {
      $("#SRNumChecked").html("<font color='#0000ff'>Active</font>");
      $("#SRNumChecked").attr("status", "Active");
    } else if(dataStr=="Inactive") {
      $("#SRNumChecked").html("<font color='#ff0000'>Inactive</font>");
      $("#SRNumChecked").attr("status", "Inactive");
    } else {
      $("#SRNumChecked").html("<font color='#ff0000'>SR number not found</font>");
      $("#SRNumChecked").attr("status", "Error");
      var errorStr = $("#_ajaxCallStatus").val()+";"+dataStr;
      $("#_ajaxCallStatus").val(errorStr);
    }
  }
  
}

// 计算美元数量
// isSaved 等于 Y 时， 计算完成后就保存到数据库
function calculateAmount( isSaved ) {
  var  total = 0.0;
  var unitCost = document.getElementById("UnitCost").value;
  var quantity = document.getElementById("Quantity").value;
  var totalObj  = document.getElementById("TotalAmount");
  var usdObj   = document.getElementById("USDAmountDsp");
  var usdVal   = document.getElementById("USDAmount");
  var currency = document.getElementById("Currency").value;
  var status   = document.getElementById("ItemStatus").value;
  // 记录数据是否已经修改
  NewCalculateAmount = unitCost+"|"+quantity+"|"+currency;
  // 如果值没有修改则直接返回而不需要计算
  // 设置默认值
  if(unitCost=="") {
    unitCost=0;
  };
  if(quantity=="") {
    quantity=0;
  };
  // 数据类型转换
  unitCost = parseFloat(unitCost);
  if(isNaN(unitCost)) {
    alert("Unit Price missing");
    totalObj.innerHTML="0.00";
    usdObj.innerHTML="0.00";
    return;
  }
  if(isNaN(parseFloat(quantity))) {
    alert("Quantity / Contract Period missing");
    totalObj.innerHTML="0.00";
    usdObj.innerHTML="0.00";
    return;
  }
  // populate receive quantity from quantity
  // 如果没有在在html标签上输入时， 不修改值 ，非IE 暂时不处理了，
  if($.browser.msie && event!=null && event.srcElement != null) {
    if(OldCalculateAmount == NewCalculateAmount ) {
      return;
    } else {
      OldCalculateAmount = NewCalculateAmount;
    // 如果是从键盘输入， 并且已经修改了数据， 则更改 receive quantity 的值
    //  if(status=="Ordered" || status=="") {
    //    // 如果是 Ordered 状态下， receive quantity 始终是 0
    //    $("#FirstReceiveQty").val('0.00');
    //  } else {
    //    $("#FirstReceiveQty").val(quantity);
    //  }
    }
  }
  total = unitCost*quantity;
  var totalArr = (total).toString().split(".");
  // alert(totalArr.length);
  totalObj.textContent= formatCurrency(total);
  // 计算美元数量
  if(currency=="") {
    usdObj.innerHTML = "0.00";
    return;
  }
  var rateName = currency+"_USD";
  var rateValue = eval("jsonCurrencyExchange."+rateName);
  // 如果没有定义汇率
  if(rateValue==undefined) {
    usdObj.innerHTML = "0.00";
    return;
  }
  var usdTotal = total*parseFloat(rateValue);
  usdObj.textContent = formatCurrency(usdTotal);
  usdVal.value = usdTotal;
  // isSaved
  if( isSaved!=undefined && isSaved=="Y" ) {
    var idVal = $("#ID").val();
    if(idVal!="") {
      var dataParam = "a=saveUSDAmount&usdTotal="+usdTotal.toFixed(2)+"&ID="+idVal;
      $.ajax({
        type: "POST",
        url: "ajax_call.php",
        data:dataParam
      });
    }
  }
}

function backUSDAmount(dataStr) {
// do nothing.
// alert(dataStr );
}

// 检查表单数据
function checkForm() {
  // start date must < 31-Aug-2009
  // term date must < 18-Sep-2009
   
    var vPRID = $.trim($("#PRID").val());
	var vItemStatus = $.trim($("#ItemStatus").val());
 // if ( vPRID != '' && (vItemStatus != 'Ordered' && vItemStatus != 'Active' && vItemStatus != '' && vItemStatus == 'Void')) {
   if ( vItemStatus == 'Void') { 
   var ConfirmMsg = "Please confirm to save.";  
  
 ConfirmMsg = ValidateDateIntegrity(ConfirmMsg);

 var terResult = window.confirm(ConfirmMsg);
  if(terResult==false) {
    return false;
  } else {
   return true;
  
  }
   
   
	}
  
  var startDate = getDataInputValue("StartDate");
  var termDate  = getDataInputValue("TermDate");
  
    var EndDate = getDataInputValue("EndDate");
  
   var vPRID = $.trim($("#PRID").val());
 // if(startDate >= "2009-08-31" && vPRID == ""){
   // alert("start date must < 31-Aug-2009");
   // return false;
  //}
 // if(termDate >= "2009-09-18" && vPRID == "") {
   // alert("term date must < 18-Sep-2009 : " + termDate );
   // return false;
 // }
 
 var checklogic = "a";
 if (vPRID == '' && (vItemStatus == 'Ordered' || vItemStatus == 'Active') &&  vItemStatus != 'Void'){
	 checklogic = "b";
 }
 
  
  if( termDate != '' && (termDate > EndDate || termDate < startDate)) {
    alert("term date must between StartDate and EndDate!");
    return false;
  }
  
   //consult service 
   var costCat = $.trim($("#CostCat").val());
   var consult_service  = $.trim($("#consult_service").val());
   var BillingPeriod = $.trim($("#BillingPeriod").val());
   var UOM = $.trim($("#UOM").val());

   if ( costCat == "CONSULT" && consult_service != "yes") {
      alert("You have no right to create consultancy service Cost Item." );
      return false;
   }


  
  
  
  var submitBut = document.activeElement.name;
  
   var staff_PCC = $.trim($("#staff_PCC").val());
     var vPRID = $.trim($("#PRID").val());
  if(submitBut=="Terminate") {
	  
	 

  // if ( staff_PCC == "Yes" && vPRID != '') {
   //   alert("You PCC have no right to terminate this Cost Item." );
    //  return false;
  // }
	
    if(!checkTermination()) {
      return false;
    };
    var terResult = window.confirm("Please confirm to terminate");
    if(terResult==false) {
      return false;
    }
    // Terminate后，执行类似 Save 的检查
  }
  
  if( submitBut=="Void" ) {
    var terResult = window.confirm("Please confirm to Void");
    if(terResult) {
      return true;
    }
    return false;
  }
  
  

  
  

   if (vItemStatus == '' ||  checklogic == "b") {
 if(!checkSignedCo()) { return false; };
 if(!checkVendorType()) { return false; };
 
 }
 
   if (vItemStatus == '' ||  checklogic == "b") {
 if(!checkPoNumberPoLine()) { return false; };
  if(!checkVendorCode()) { return false; };
   if(!checkCurrency()) { return false; };
  if(!checkUnitCost()) { return false; };
  if(!checkUOM()) { return false; };
  if(!checkQuantity()) { return false; };
 
 }

 
  //if(!checkPoNumberPoLine()) { return false; };
 
  if(!checkCostType()) { return false; };
 // if(!checkReachCost()) { return false; };
 // if(!checkVendorCircuitID()) { return false; };
 
   if (vItemStatus == '' ||  checklogic == "b") {
  if(!checkReadyDate()) { return false; };
   }
  
     if (vItemStatus == '' ||  checklogic == "b") {
  if(!checkStartDate()) { return false; };
  if(!checkEndDate()) { return false; };
  }
//  if(!checkPCCWCircuitID()) { return false; };
  if(!checkFirstReceiveDate()) { return false; };
  if(!checkSRNumberStatus()) { return false; };
  if(!checkDescription()) { return false; };
  //if(!checkTermStatus()) { return false; };

  // 检查 Log/Supporting
  if(!checkLogSupporting()) {
    return false;
  }
  
  
  function checkTermStatus() {
  var vItemStatus = $.trim($("#ItemStatus").val());
  
  if(vItemStatus=="Terminate") {
    alert("Terminate Date cannot be null for Item Status = Terminate!");
    return false;
  }
  

  return true;
}

  // 再次验证数据的完整性， 如果数据不完整，这显示提示，
  // 并且把验证结果保存的 eventlog 中
  
  var ItemStatus = $.trim($("#ItemStatus").val());
  var ItemCode = $.trim($("#ItemCode").val()); 
  var Newlogic = $.trim($("#Newlogic").val()); 
  var MRC_count = $.trim($("#MRC_count").val()); 
  
  if (ItemStatus == "Active" && ItemCode == "MRC" && Newlogic == 'yes' && MRC_count > 0) {
  
  //
  
  var ConfirmMsg = "Cost Item matched, please contact IT to update receiving records. ";
  
  
  } else {
	  
	 //var ConfirmMsg = "Please confirm to save."+ItemStatus+" "+ItemCode+" "+Newlogic+" "+MRC_count;  
	 var ConfirmMsg = "Please confirm to save.";  
	
  }
  
  
  ConfirmMsg = ValidateDateIntegrity(ConfirmMsg);
  // 检查完全通过
  var terResult = window.confirm(ConfirmMsg);
  if(terResult==false) {
    return false;
  }
  
// return true;
}

function checkSignedCo() {
  return checkObjectValue("SignedCo", "Signed Company missing!");
}
function checkVendorType() {
  return checkObjectValue("VendorType", "Vendor Type missing!");
}
function checkPoNumberPoLine() {
  var vPONum = $.trim($("#PONum").val());
  var vPOLineNum = $.trim($("#POLineNum").val());
  
  if(vPONum=="") {
    alert("PO Number missing!");
    return false;
  }
  if(vPOLineNum=="") {
    alert("PO Line Item Num missing!");
    return false;
  }
  // 检查po num 和 po line 状态
  if(vPOLineNum!="" && vPONum!="") {
  /*
    var status = $("#PONumStatusSpan").attr("status");
    if(status=="Invalid") {
      alert("PO and Line are not valid!");
      return false;
    }
    */
  }

  return true;
}

function checkVendorCode() {
  return checkObjectValue("VendorCode", "Vendor missing!");
}
function checkCostType() {
  return checkObjectValue("CostType", "Cost Type missing!") && checkObjectValue("CostCat", "Cost Category missing!") && checkObjectValue("CostSubcat", "Item Sub-category missing!");
}
function checkReachCost() {
  var VendorType = $("#VendorType").val();
  var ReachCost= $("#ReachCost").val();
  if(VendorType=="REACH") {
    return checkObjectValue("ReachCost", "Reach Cost Type missing!");
  }
  return true;
}
function checkVendorCircuitID(){
  if(CurrentCostItemIsMRC()==true){
    return checkObjectValue("VendorCircuitID", "Vendor Circuit ID missing!");
  }
  return true;
}
function checkCostCategory() {
  return checkObjectValue("CostCat", "Cost Category missing!");
}
function checkCostSubcat() {
  return checkObjectValue("CostSubcat", "Cost Sub-category missing!");
}
function checkCurrency() {
  return checkObjectValue("Currency", "Currency missing!");
}
function checkUnitCost() {
  return checkObjectValue("UnitCost", "Unit Price missing!");
}
function checkUOM() {
  return checkObjectValue("UOM", "Unit Price missing!");
}
function checkQuantity() {
  return checkObjectValue("Quantity", "Quantity / Contract Period missing!");
}

function checkReadyDate() {
  return checkDateValue("ReadyDate", "Service Handover Date missing!");
}

function checkTermination() {
  return checkDateValue("TermDate", " Actual Termination Date missing!");
}
// 日期要求输入,且大于等于 ReadyDate
function checkStartDate() {
  if(checkDateValue("StartDate", "Billing Start Date missing! ")) {
    return checkDateEGT("StartDate", "FirstReceiveDate", "Billing start date must not earlier than Receive date" );
  }
  return false;
}
// 日期要求输入,且大于等于 StartDate
function checkEndDate() {
  if(checkDateValue("EndDate", "Stop Billing Date missing! ")) {
    return checkDateEGT("EndDate", "StartDate", "Billing end date must not earlier than Billing start date" );
  }
  return false;
}

function checkPCCWCircuitID() {
  if(CurrentCostItemIsMRC()==true ) {
    return checkObjectValue("PCCWGServiceID", "PCCWG Service ID missing!");
  }
  return true;
}

function checkFirstReceiveQty() {
  return checkObjectValue("FirstReceiveQty", "Quantity Received missing!");
}
function checkFirstReceiveDate() {
  if(checkDateValue("FirstReceiveDate", "Receive Date missing!")) {
    return checkDateEGT("FirstReceiveDate", "ReadyDate", "Receive date must not earlier than Actual handover date" );
  }
  return false;
}

function keydownWONum() {
  $("#WONum").keydown(function(e) {
    return ((e.which >= 48 && e.which <= 57) || (e.which >=96 && e.which <= 105) || e.which==8 );
  });
}

function checkWONum() {
  var v = $.trim($("#WONum").val());
  if(v!="") {
    $("#WONum").val(formatNumber(v, '00000000'));
  }
}

/** 查询SR Number 状态  */
function checkSRNumberStatus() {
  var SRStatus = $("#SRNumChecked").attr("status");
  var costType = $("#CostType").val();
  var srVal = $.trim($("#SRNum").val());
  var usnVal = $.trim($("#USN").val());
  var prefix   = costType.substr(0,3);
  if(costType!="" && prefix=="COS" ) {
    if(srVal=="" && usnVal=="") {
      alert("SR Number not allowed to be empty.");
      return false;
    }
    if(SRStatus=="Error"){
      alert("SR number not found.");
      return false;
    }
  }
  return true;
}

/** 查询描述文本  */
function checkDescription() {
  var desc = $.trim($("#Description").val());
  if(desc=="") {
    alert("Description is mandatory.");
    return false;
  }
  return true;
}

/** 检查GL CODE */
var GLCodeStatus = false;
function checkGLCode() {
  GLCodeStatus = false;
  var glcode = $("#GLCode").val();
  var co = $("#SignedCo").val();
  if(glcode != "") {
    var dataParam = "a=checkGLCode&code="+glcode+"&co="+co;
    
    var result = $.ajax({
      type: "POST",
      url: "ajax_call.php",
      data:dataParam,
      success:backGLCode,
      async:false,
      timeout:10000,
      error:backGLCodeError
    } );
  }
  return GLCodeStatus;
}
/** GL Code 调用返回 */
function backGLCode(dataStr) {
  dataStr = $.trim(dataStr);
  if(dataStr=="Active") {
    GLCodeStatus = true;
  } else {
    GLCodeStatus = false;
  }
}

/** 查询超时处理 */
function backGLCodeError(xmlHttpRequest, error) {
  // 超时处理
  GLCodeStatus = true;
}

/** 检查log  */
function checkLogSupporting() {
  var docType = document.getElementsByName("LogDocType[]");
  var docDesc = document.getElementsByName("LogDescription[]");
  var logLength = docType.length;
  if(logLength>1) {
    // 检查多个log时
    for(i=0; i<logLength; i++) {
      var descVal = $.trim($(docDesc[i]).val());
      if(docType[i].value!="" && descVal=="" ) {
        alert("Event/Doc Details is missing in the "+(i+1)+" position");
        return false;
      }
    }
  } else {
    // 当只有一个log时
    var docType = $("#EventLogItemTable select");
    var docDesc = $("#EventLogItemTable textarea");
    var typeVal = $.trim(docType.val());
    var descVal = $.trim(docDesc.val());
    if(typeVal!="" && descVal=="") {
      alert("Event/Doc Details is missing ");
      return false;
    }
  }
  return true;
}

/*** 
 * formatNumber(12345.999,'#,##0.00');
 * formatNumber(12345.999,'#,##0.##');
 * formatNumber(123,'000000');
 */
function formatNumber(num,pattern){   
  var strarr = num?num.toString().split('.'):['0'];   
  var fmtarr = pattern?pattern.split('.'):[''];   
  var retstr='';
  var str = strarr[0];
  var fmt = fmtarr[0];
  var i = str.length-1;
  var comma = false;
  for(var f=fmt.length-1;f>=0;f--){
    switch(fmt.substr(f,1)){
      case '#':
        if(i>=0 ) retstr = str.substr(i--,1) + retstr;
        break;
      case '0':
        if(i>=0) retstr = str.substr(i--,1) + retstr;
        else retstr = '0' + retstr;
        break;
      case ',':
        comma = true;
        retstr=','+retstr;
        break;
    }
  }
  if(i>=0){
    if(comma){
      var l = str.length;
      for(;i>=0;i--){
        retstr = str.substr(i,1) + retstr;
        if(i>0 && ((l-i)%3)==0) retstr = ',' + retstr;
      }
    }
    else retstr = str.substr(0,i+1) + retstr;
  }
  retstr = retstr+'.';
  str=strarr.length>1?strarr[1]:'';
  fmt=fmtarr.length>1?fmtarr[1]:'';
  i=0;
  for(var f=0;f<fmt.length;f++){
    switch(fmt.substr(f,1)){
      case '#':
        if(i<str.length) retstr+=str.substr(i++,1);
        break;
      case '0':
        if(i<str.length) retstr+= str.substr(i++,1);
        else retstr+='0';
        break;
    }
  }
  return retstr.replace(/^,+/,'').replace(/\.$/,'');   
}

/** 查询一个HTML对象是否输入了值 */
function checkObjectValue(objId, desc) {
  obj = document.getElementById(objId);
  // 如果是下拉框, 且当下拉框下没有选项是可以不检查
  if(obj.nodeName=="SELECT") {
    if(obj.options.length==0) {
      return true;
    }
  }
  // 查询对象的输入值
  if(obj.value=="") {
    alert(desc);
    // obj.focus();
    return false;
  }
  return true;
}

/** 专门针对日期下拉框的查询 */
function checkDateValue(objId, desc) {
  if( checkObjectValue(objId+"_year", desc)
    && checkObjectValue(objId+"_month", desc)
    && checkObjectValue(objId+"_day", desc) )
    {
    return true;
  }
  return false;
}

/** 检查日期必须大于等于 */
function checkDateEGT(date1, date2, desc) {
  var year1  = document.getElementById(date1+"_year").value;
  var month1 = document.getElementById(date1+"_month").value;
  var day1   = document.getElementById(date1+"_day").value;
  var year2  = document.getElementById(date2+"_year").value;
  var month2 = document.getElementById(date2+"_month").value;
  var day2   = document.getElementById(date2+"_day").value;
  // 校正位数
  month1 = ((month1.length==1)?('0'+month1):month1);
  day1 = ((day1.length==1)?('0'+day1):day1);
  month2 = ((month2.length==1)?('0'+month2):month2);
  day2 = ((day2.length==1)?('0'+day2):day2);
  
  // 读取日期值
  var date1Value = parseInt(year1 + month1 + day1);
  var date2Value = parseInt(year2 + month2 + day2);
  if(!(date1Value>=date2Value) && year2 != '' && month2 != '' && day2 != '') {
    alert(desc);
    return false;
  }
  return true;
}


function checkDateEGT_special(date1, date2, desc) {
  var year1  = document.getElementById(date1+"_year").value;
  var month1 = document.getElementById(date1+"_month").value;
  var day1   = document.getElementById(date1+"_day").value;
  var year2  = document.getElementById(date2+"_year").value;
  var month2 = document.getElementById(date2+"_month").value;
  var day2   = document.getElementById(date2+"_day").value;
  // 校正位数
  month1 = ((month1.length==1)?('0'+month1):month1);
  day1 = ((day1.length==1)?('0'+day1):day1);
  month2 = ((month2.length==1)?('0'+month2):month2);
  day2 = ((day2.length==1)?('0'+day2):day2);
  
  // 读取日期值
  var date1Value = parseInt(year1 + month1 + day1);
  var date2Value = parseInt(year2 + month2 + day2);
  if(!(date1Value>=date2Value &&  date2 != '' )) {
    alert(desc);
    return false;
  }
  return true;
}


function countStrByte(textObject, maxLength, message ) {
  var lastCount = 0;
  var byteCount=0;
  var strValue=textObject.value;
  var strLength=textObject.value.length;
  if(lastCount != strLength){
    for(var i=0; i < strLength;i++){
      byteCount=(strValue.charCodeAt(i)<=256)?byteCount+1:byteCount+2;
      if(byteCount>maxLength){
        textObject.value=strValue.substring(0,i);
        alert("Max length is "+maxLength);
        byteCount=maxLength;
        break;
      }
    }
    lastCount=strLength;
  }
  document.getElementById(message).textContent =byteCount+" / "+maxLength;
}

// 处理 Event log 框的新增
var curRefItemNum = 1;
function eventLogItemAdd() {
  curRefItemNum++;
  var className = "";

  if((curRefItemNum%2)==0) {
    className = "class=\"TEven\"";
  }
  var tab = $("#EventLogItemTable");
  var TypeHTML = "<tr "+className+" >"+$(".eventLogItem1").html()+"</tr>";
  tab.append(TypeHTML);
  var TypeHTML = "<tr "+className+" >"+$(".eventLogItem2").html()+"</tr>";
  tab.append(TypeHTML);
  var TypeHTML = "<tr "+className+" >"+$(".eventLogItem3").html()+"</tr>";
  tab.append(TypeHTML);
  
  // 处理最后一行
  $("#EventLogItemTable tr:last textarea").val("");
  // 控制第二行中的 selecte 默认为空值
  var $trObj = $("#EventLogItemTable tr:last ").prev("tr").children().eq(1).children().val('0');
  $trObj.val("");
// $trObj[0].selectedIndex = 0;
}



/** 清除一个对象的readonly 状态  */
function clearObjectReadonly(ojbList) {
  var objLength = ojbList.length;
  var type = arguments[1];
  
  for(i=0; i<objLength; i++ ) {
    //var nodeName = $("#"+ojbList[i]).attr("nodeName");
	var nodeName = $("#"+ojbList[i]).prop("nodeName");
    if(nodeName=="SELECT") {
      // $("#"+ojbList[i]).wrap("<span id='ReadonlySpan' onmousemove='this.setCapture();' onmouseout='this.releaseCapture();' onfocus='this.blur();' ></span>");
      var parentObj = $("#"+ojbList[i]).parent();
      if(parentObj.attr("nodeName")=="SPAN"){
        parentObj.replaceWith(parentObj.contents());
      }
      $("#"+ojbList[i]).unbind("focus");
      $("#"+ojbList[i]).focus( function(){
        this.focus();
      } );
    } else {
      $("#"+ojbList[i]).removeAttr("readonly");
    }
    if(type==undefined) {
      $("#"+ojbList[i]).css("background-color", "");
    }
  }
  document.body.focus();
}

// 当填写了 Actual Handover Date
function changedHandoverTime(obj) {
  var hDate = getDataInputValue("ReadyDate");
  setDataInputValue("FirstReceiveDate", hDate);
  setDataInputValue("StartDate", hDate);
  // 修正 end time
  changedStartTime(obj)
}

// 当 start time 相关的项变化时
function changedStartTime(obj) {
  // 计算时间
  var qv = parseInt($.trim($("#Quantity").val()));
  var sDate = getDataInputValue("StartDate");
  var billing = $.trim($("#BillingPeriod").val());
  var uomVal = $("#UOM").val();
  var eDate = "";
  if(!isNaN(qv) && qv>0 && sDate!="" && uomVal=="MM" ) {
    eDate = getSeveralMonth(qv, sDate);
  } else {
    eDate = sDate;
  }
  if(billing=="0" && sDate!="" ) {
    eDate = sDate;
  }
  // 调整 end tiome 
  if(eDate!="") {
    setDataInputValue("EndDate", eDate);
    //setDataInputValue("TermDate", eDate);
  }
  
  CurrentCostItemIsMRC();
}

function changedEndTime(obj) {
  
}

function getPosX(obj)
{
  var curLeft = 0;
  if (obj.offsetParent) {
    do {
      curLeft += obj.offsetLeft;
    } while (obj = obj.offsetParent);
  }
  else if (obj.x) {
    curLeft += obj.x;
  }
  return curLeft;
}

function getPosY(obj)
{
  var curTop = 0;
  if (obj.offsetParent) {
    do {
      curTop += obj.offsetTop;
    } while (obj = obj.offsetParent);
  }
  else if (obj.y) {
    curTop += obj.y;
  }
  return curTop;
}

function displayGLContrl() {
  var co = $("#SignedCo").val();
  if(co!="") {
    $("#GLDisplaySpan").css("display","inline");
  } else {
    $("#GLDisplaySpan").css("display","none");
  }
}

function displayGLAccountCode() {
	var srno = $("#SRNum").val();
	var usn = $("#USN").val();
	var ct = $("#CostType").val();
	var cc = "";
	if ($("#CostCat"))
		cc = $("#CostCat").val();
	var cs = "";
	if ($("#CostSubcat"))
		cs = $("#CostSubcat").val();
	var signedCo = $("#SignedCo").val();
	var bt = $("#BudgetType").val();
	if (bt == "")
		bt = "Opex";
	var dataParam = "a=glauto&co=" + signedCo + "&ct=" + ct + "&cc=" + cc + "&cs=" + cs + "&bt=" + bt;
	if ((srno != "") && (srno > 0))
		dataParam = "a=glsr&srno=" + srno;
	else if (usn != "")
		dataParam = "a=glusn&usn=" + usn;
	$.ajax({
		type: "GET",
		url: "ajax_call.php",
		dataType: "text",
		data: dataParam,
		success:function (result) {
			$("#GLCode").val(result);
		},
		async:true,
		timeout:10000,
		error:function() {
			$("#GLCode").val("");
		}
	});
}

function refreshCCCDropdown(value = "") {
  $('#CCC').html('<option id=""></option>');
  var signedCo = $("#SignedCo").val();
  if(signedCo != "") {
    var dataParam = "a=getCCC&signed_co="+signedCo;

    $.ajax({
      type: "GET",
      url: "ajax_call.php",
      dataType: "json",
      data: dataParam,
      success:function (dataArray) {

        for (var i = 0; i < dataArray.length; i++) {
          $('#CCC').append('<option id="'+dataArray[i][0]+'"'+(value == dataArray[i][0] ? " selected" : "")+'>'+ dataArray[i][1] +'</option>');
        }
      },
      async:true,
      timeout:10000,
      error:function() {
        alert("failed to get CCC dropdown");
      }
    } );
  }
}
function ValidateDateIntegrity(message) {
  var errorMsg = "";
  if(BackPOInfoData!=undefined && BackPOInfoData!=null && BackPOInfoData!="" ) {
    // 验证 Vendor
    var code = BackPOInfoData.VendorCode;
    if(code!=$("#VendorCode").val()) {
      errorMsg += "\nPO vendor not match, ";
    }
    // 验证 PODate
    var code = stripZeroForDate(BackPOInfoData.PODate);
    var podate =getDataInputValue("PODate");
    if(code!=podate) {
      //errorMsg += "\nPO date not match, ";
    }
    // 验证 SRNum
    var costType = $("#CostType").val();
    var prefix   = costType.substr(0,3);
    if(costType!="" && prefix=="COS" ) {
      checkSrNumber();
      var SRStatus = $("#SRNumChecked").attr("status");
      if(SRStatus!="Active") {
        errorMsg += "\nSR Number is Inactive, ";
      }
    }
    
    
    // 验证 Currency
    var code = BackPOInfoData.Currency;
    if(code!=$("#Currency").val()) {
      errorMsg += "\nPO currency not match, ";
    }
    // 验证 Unit Price
    var code = BackPOInfoData.UnitCost;
    var priV = $("#UnitCost").val();
    if(priV=="") {
      curV="0.00";
    };
    if(isNaN(parseFloat(priV))) {
      priV="0.00";
    }else{
      priV = parseFloat(priV)
      };
    priV = priV.toFixed(2);
    if(code!=priV) {
      errorMsg += "\nPO price not match, ";
    }
    // 验证 Quantity / Contract Period
    var code = BackPOInfoData.Quantity;
    var qtyV = $("#Quantity").val();
    if(qtyV=="") {
      qtyV="0.00";
    };
    if(isNaN(parseFloat(qtyV))) {
      qtyV="0.00";
    }else{
      qtyV = parseFloat(qtyV)
      };
    qtyV = qtyV.toFixed(2);
    if(code!=qtyV) {
      errorMsg += "\nPO quantity not match, ";
    }
    // 验证 GLcode
    var code = BackPOInfoData.GLCode;
    if(code!=$("#GLCode").val()) {
      errorMsg += "\nPO GL Account Code not match, ";
    }
    // cong EPI 中查询 GL
    if(!checkGLCode()) {
      errorMsg += "\nGL Account Code Not Found, ";
    }
  // PO quantity not match
  }

  // 清除旧的提示，
  $(".LogDocTypeClass").val("");
  $(".LogDescriptionClass").val("");

  // 提示所有不匹配结果, 保存到logevent中
  if(errorMsg!="") {
    $(".LogDocTypeClass").val("Validation");
    $(".LogDescriptionClass").val(errorMsg);
    message = errorMsg + "\n\n\n"+message;
  }
  return message;
}

function stripZeroForDate(dateStr) {
  var dateArr = dateStr.split("-");
  var dY = dateArr[0];
  var dM = ((dateArr[1]).substr(0,1))=="0"? ((dateArr[1]).substr(1,1)):dateArr[1];
  var dD = ((dateArr[2]).substr(0,1))=="0"? ((dateArr[2]).substr(1,1)):dateArr[2];
  return dY+"-"+dM+"-"+dD;
}

// 执行自动接收程序
function executeAutoReceive() {
  
}

// 检查根据 Item type 的值来设置 SR的状态
function setSrStatusByItemType() {
  var vCostType = $("#CostType").val();
  var vSRNum = $("#SRNum").val();
  if(vCostType!="") {
    if( vCostType.substring(0, 3)=="COS" ) {
      $("#SRNum").attr("readonly", false);
      $("#SRNum").css("background-color", "");
      $("#SRDisplaySpan").css("display", "inline");
      $("#SRNumChecked").attr("status", "");
      $("#USN").attr("readonly", false);
      $("#USN").css("background-color", "");
    } else {
      $("#SRNum").val("");
      $("#SRNum").attr("readonly", true);
      $("#SRNum").css("background-color", "#cfcfcf");
      $("#SRDisplaySpan").css("display", "none");
      $("#SRNumChecked").attr("status", "NoCheck");
      $("#SRNumChecked").html("");
      $("#USN").val("");
      $("#USN").attr("readonly", true);
      $("#USN").css("background-color", "#cfcfcf");
	  document.getElementById('CheckEmptySR').style.display = 'none';
    }
  }
}

// 锁定部分字段
function LockSomePOField(){
  var NowPONum = $("#PONum").val();
  var NowPOLine = $("#POLineNum").val();
  if(NowPONum!="" && NowPOLine!="" ) {
    var NowReadOnlyFields = Array("PODate_year","PODate_month","PODate_day","Currency","UnitCost","Quantity");
    setObjectReadonly(NowReadOnlyFields);
  }
}

function CurrentCostItemIsMRC() {
  //var UOM = $("#UOM").val();
 // var CostType = $("#CostType").val();
 // var prefixCostType = "";
 // var NowReadOnlyFields = Array("EndDate_year","EndDate_month","EndDate_day");
  
  ////if(CostType!=undefined && CostType.length>=3 ){
   // prefixCostType = CostType.substr(0, 3);
  //}
 // if(UOM=="MM" && (prefixCostType=='COS' || prefixCostType=='NET') ) {
 //   MrcMastInputField("inline");
 //   setObjectReadonly(NowReadOnlyFields);
 //   return true;
 // }
 // MrcMastInputField("none");
 // clearObjectReadonly(NowReadOnlyFields);
 // return false;
}

function MrcMastInputField(display) {
  $("#VendorCircuitID_Mark").css("display", display);
  $("#PCCWGServiceID_Mark").css("display", display);
  
}


function selectedOneOption_Billing(objId, selectedValue ) {
  var billing = $.trim($("#BillingPeriod").val());
  var poptions = $("#"+objId+">option");
  poptions.each(
    function () {
      if(this.value==selectedValue && billing == '1') {
        this.selected = true;
      };
    }
    );
}

function selectedOneOption_Billing_1(objId, selectedValue ) {
  var billing = $.trim($("#BillingPeriod").val());
  var poptions = $("#"+objId+">option");
  poptions.each(
    function () {
      if(this.value==selectedValue && billing == '3') {
        this.selected = true;
      };
    }
    );
}


function selectedOneOption_UOM(objId, selectedValue ) {
  var UOM = $.trim($("#UOM").val());
  var billing = $.trim($("#BillingPeriod").val());
 
 
     if (billing == '3' && UOM != 'MM' && UOM != '3M' ) {
        alert("Please note, only UOM Month/Quarter denotes Monthly (MRC) charges.");
		 //return false;
      };
      
	 
	  
	  if (billing == '1' && UOM != 'MM' ) {
        alert("Please note, only UOM Month denotes Monthly (MRC) charges.");
		 //return false;
      };
  return true;
}


function setObjectReadonly_new(ojbList) {
  
  var objLength = ojbList.length;
  for(i=0; i<objLength; i++ ) {
    //var nodeName = $("#"+ojbList[i]).attr("nodeName");
	var nodeName = $("#"+ojbList[i]).prop("nodeName");
    if(nodeName=="SELECT") {
      $("#"+ojbList[i]).wrap("<span id='ReadonlySpan' onmousemove='this.setCapture();' onmouseout='this.releaseCapture();' onfocus='this.blur();' ></span>");
      $("#"+ojbList[i]).focus( function(){
        this.blur();
      });
    } else {
      $("#"+ojbList[i]).attr("readonly", "readonly");
    }
    $("#"+ojbList[i]).css("background-color", "#afafaf");
  }
  document.body.focus();
}

/** 设置一个对象为 readonly  */
function setObjectReadonly() {
  
   var vPRID = $.trim($("#PRID").val());
   var vItemStatus = $.trim($("#ItemStatus").val());
//  if (PRID != '') {
 // var ojbList = Array("PODate_year","PODate_month","PODate_day");
 // } else {
	  
	//ojbList = '';  
 // }
   var readlogic = "a";
   if ( vPRID == '' && (vItemStatus == 'Ordered' || vItemStatus == 'Active') &&  vItemStatus != 'Void') {
	  readlogic = "b";
   }
 
   
 //if ( vPRID != '' && (vItemStatus == 'Ordered' || vItemStatus == 'Active')) {
	 if (readlogic == "a" && vItemStatus != '' ) {
 var ojbList = Array("SignedCo", "VendorType", "VendorCode", "Currency", "UnitCost", "UOM", "Quantity", "EndDate_year", "EndDate_month", "EndDate_day", "PODate_year", "PODate_month", "PODate_day", "PONum", "POLineNum", "LISPONum", "StartDate_year", "StartDate_month", "StartDate_day", "ReadyDate_year", "ReadyDate_month", "ReadyDate_day");
 
 
 
  var objLength = ojbList.length;
  for(i=0; i<objLength; i++ ) {
	var nodeName = $("#"+ojbList[i]).attr("nodeName");
//	var nodeName = $("#"+ojbList[i]).prop("nodeName");
    if(nodeName=="SELECT") {
     $("#"+ojbList[i]).wrap("<span id='ReadonlySpan' onmousemove='this.setCapture();' onmouseout='this.releaseCapture();' onfocus='this.blur();' ></span>");
      $("#"+ojbList[i]).focus( function(){
        this.blur();
      });
    } else {
      $("#"+ojbList[i]).attr("readonly", "readonly");
    }
    $("#"+ojbList[i]).css("background-color", "#afafaf");
 }
  document.body.focus();
 
 
 }
  
 
}

function getSRNum() {
	var usn = $("#USN").val();
	$("#SRNum").val("");
	$("#GLCode").val("");
	document.getElementById('CheckEmptySR').style.display = 'none';
	if (usn == "" || usn.trim() == "")
		return;
	var dataParam = "a=getSrno&usn=" + usn;
	$.ajax({
		type: "GET",
		url: "ajax_call.php",
		dataType: "text",
		data: dataParam,
		success:function (result) {
//			$("#SRNum").val(result);
//			document.getElementById('CheckEmptySR').style.display = 'none';
//			var jsonObj = JSON.parse(result);
//			alert ("srno: [" + jsonObj.srno + "], subs_id: [" + jsonObj.subs_id + "], prod_cd: [" + jsonObj.prod_cd + "]");
			if (result) {
				var jsonObj = JSON.parse(result);
				if (jsonObj.srno) {
					$("#SRNum").val(jsonObj.srno);
					displayGLAccountCode();
				}
				else if (jsonObj.subs_id) {
					document.getElementById('CheckEmptySR').style.display = 'inline';
					alert("No SR Number Found with Service ID [" + usn + "]");
					displayGLAccountCode();
				}
				else {
					alert("Invalid Service ID [" + usn + "]");
					$("#USN").val("");
				}
			}
			else {
				alert("Invalid Service ID {" + usn + "}");
				$("#USN").val("");
			}
		},
		async:false,
		timeout:10000
	});
}

function getUSN() {
	var srno = $("#SRNum").val();
	$("#USN").val("");
	$("#GLCode").val("");
	document.getElementById('CheckEmptySR').style.display = 'none';
	if (srno == "" || srno.trim() == "")
		return;
	var dataParam = "a=getUsn&srno=" + srno;
	$.ajax({
		type: "GET",
		url: "ajax_call.php",
		dataType: "text",
		data: dataParam,
		success:function (result) {
			$("#USN").val(result);
			displayGLAccountCode();
		},
		async:false,
		timeout:10000
	});
}

function checkEmptySR(usn) {
	var dataParam = "a=getSrno&usn=" + usn;
	$.ajax({
		type: "GET",
		url: "ajax_call.php",
		dataType: "text",
		data: dataParam,
		success:function (result) {
			if (result) {
				var jsonObj = JSON.parse(result);
				if (jsonObj.subs_id)
					alert("No SR Number Found with Service ID [" + usn + "]");
			}
		},
		async:true,
		timeout:10000
	});
}
