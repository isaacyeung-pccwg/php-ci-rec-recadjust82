// 设置日历控件的值
function setDataInputValue(objId, val) {
  IsMicrosorftIE6 = true;

  var calFrom  = 20;
  var calTo     = 10;
  var yearId  = objId+"_year";
  var monthId = objId+"_month";
  var dayId   = objId+"_day";
  
  // 判断年份是否在选择的范围内
  _createYear(yearId, val, calFrom, calTo);
  _createMonth(monthId, val);
  _createDay(dayId, val);
}

// 读取日历控件的值
function getDataInputValue(objId) {
  var y = document.getElementById(objId+"_year").value;
  if( y!="" ) {
    var m = document.getElementById(objId+"_month").value;
    var d = document.getElementById(objId+"_day").value;
    m = (m.length==1)?('0'+m) : m;
    d = (d.length==1)?('0'+d) : d;
    return y+"-"+m+"-"+d;
  }
  return "";
}

// 构造日历控件
function dateInput() {
	IsMicrosorftIE6 = true;

    var divName = "";
    var calInput = "";
    var calDate  = "";
    var calFrom  = 20;
    var calTo     = 50;
    d = new Date();
    calDate = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate();
    var nowDate = calDate;

    // 处理参数
    if(arguments.length==2) {
      divName = arguments[0];
      calInput = arguments[1];
      if(document.getElementById(calInput)) {
        inputValue = document.getElementById(calInput).value;
        if(inputValue!="") {
          calDate = inputValue;
        }
      }
    } else if(arguments.length==3) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
	 
	  
    } else if(arguments.length==4) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
      calFrom = arguments[3];
	  
    } else if(arguments.length==5) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
      calFrom = arguments[3];
      calTo   = arguments[4];
	  
    } else {
      alert('Arguments length error.');
      return;
    }

    var afterCall = "";
    if(calInput.indexOf(":")>0) {
      var calInputArr = calInput.split(":");
      calInput = calInputArr[0];
      afterCall = calInputArr[1];
    }

   // if(calDate=='') { calDate = nowDate;}
    _calendarCreate(calInput, calDate, calFrom, calTo, afterCall, divName);
}


// 构造日历控件
function dateInput_1() {
	IsMicrosorftIE6 = true;

    var divName = "";
    var calInput = "";
    var calDate  = "";
    var calFrom  = 3;
    var calTo     = 10;
    d = new Date();
    calDate = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate();
    var nowDate = calDate;

    // 处理参数
    if(arguments.length==2) {
      divName = arguments[0];
      calInput = arguments[1];
      if(document.getElementById(calInput)) {
        inputValue = document.getElementById(calInput).value;
        if(inputValue!="") {
          calDate = inputValue;
        }
      }
    } else if(arguments.length==3) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
    } else if(arguments.length==4) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
      calFrom = arguments[3];
    } else if(arguments.length==5) {
      divName = arguments[0];
      calInput = arguments[1];
      calDate = arguments[2];
      calFrom = arguments[3];
      calTo   = arguments[4];
    } else {
      alert('Arguments length error.');
      return;
    }

    var afterCall = "";
    if(calInput.indexOf(":")>0) {
      var calInputArr = calInput.split(":");
      calInput = calInputArr[0];
      afterCall = calInputArr[1];
    }

   // if(calDate=='') { calDate = nowDate;}
    _calendarCreate(calInput, calDate, calFrom, calTo, afterCall, divName);
}





var IsMicrosorftIE6 = true;
function _calendarCreate(calInput, calDate, calFrom, calTo, afterCall, divName) {
  var fromTo = calFrom+","+calTo;
  var yearId = calInput+"_year";
  var afterCallMethod = "";
  if(afterCall!="") {
    afterCallMethod = ";try{"+afterCall+"(this);}catch(e){};";
  }
	var t = document.createElement('table');
	t.setAttribute('style','position: relative; left: -8px;');
	t.setAttribute('width',100);
  if(!document.getElementById(yearId)) {
    if(calDate=="") {
      var dt = new Date();
      baseYear = dt.getFullYear();
    } else {
      var dateArr = calDate.split("-");
      var baseYear = parseInt(dateArr[0]);
    }
//    var yearSelecte ='<table style="position: relative; left: -8px;" width=100><td><select name="'+yearId+'" id="'+yearId+'" onchange="_calendarChanged(this)'+afterCallMethod+'" fromto="'+fromTo+'" class="inputDateYear" baseyear="'+baseYear+'" ></select></td>';
//    document.write(yearSelecte);
	var yearSelecte = document.createElement('select');	
	yearSelecte.setAttribute('id',yearId);
	yearSelecte.setAttribute('name',yearId);
	yearSelecte.setAttribute('fromto',fromTo);
	yearSelecte.setAttribute('baseYear',baseYear);
	yearSelecte.className = 'inputDateYear';
	yearSelecte.addEventListener('change', function() { _calendarChanged(this, divName)});	
	if (afterCallMethod != "")
		yearSelecte.addEventListener('change', new Function (afterCallMethod));
	var c1 = document.createElement('td');
	c1.appendChild(yearSelecte);
	t.appendChild(c1);
  }

  // alert(calDate);
  
  var monthId = calInput+"_month";

   if(!document.getElementById(monthId)) {
//    var monthSelecte ='<td width=20><select name="'+monthId+'" id="'+monthId+'" onchange="_calendarChanged(this)'+afterCallMethod+'" fromto="'+fromTo+'"  class="inputDateMonth" >  </select></td>';
//    document.write(monthSelecte);
	var monthSelecte = document.createElement('select');	
	monthSelecte.setAttribute('id',monthId);
	monthSelecte.setAttribute('name',monthId);
	monthSelecte.setAttribute('fromto',fromTo);
	monthSelecte.className = 'inputDateMonth';
	monthSelecte.addEventListener('change', function() { _calendarChanged(this, divName)});
	if (afterCallMethod != "")
		monthSelecte.addEventListener('change', new Function (afterCallMethod));
	var c2 = document.createElement('td');
	c2.setAttribute('width',20);
	c2.appendChild(monthSelecte);
	t.appendChild(c2);
  }
  
  
  var dayId = calInput+"_day";
  if(!document.getElementById(dayId)) {
    
    // ReadyDate:changedReadyDate
    // FirstReceiveDate:changedFirstReceiveDate
//    var daySelecte ='<td width=20><select name="'+dayId+'" id="'+dayId+'" fromto="'+fromTo+'"  class="inputDateDay" onchange="'+afterCallMethod+'" ></select></td>';
//    var dateTail = '</table>';
	var daySelecte = document.createElement('select');	
	daySelecte.setAttribute('id',dayId);
	daySelecte.setAttribute('name',dayId);
	daySelecte.setAttribute('fromto',fromTo);
	daySelecte.className = 'inputDateDay';
	if (afterCallMethod != "")
		daySelecte.addEventListener('change', new Function (afterCallMethod));
	var c3 = document.createElement('td');
	c3.appendChild(daySelecte);
	t.appendChild(c3);
    
    if(calInput == 'ReadyDate'){
//      dateTail = '<td><button id="ReadyDate_Today" type="button" onclick="dateInput(' + "'ReadyDate:changedReadyDate'" + ')">Today</button></td>' + dateTail;
		var c4 = document.createElement('td');
		var btn = document.createElement('button');	
		btn.setAttribute('id','ReadyDate_Today');
		btn.textContent = 'Today';
//		btn.addEventListener('click', new Function ("dateInput('ReadyDateDiv','ReadyDate:changedReadyDate')"));
		btn.addEventListener('click', function(event) {dateInput('ReadyDateDiv','ReadyDate:changedReadyDate');event.preventDefault();});
		c4.appendChild(btn);
		t.appendChild(c4);
    }
    if(calInput == 'FirstReceiveDate'){
//      dateTail = '<td><button id="FirstReceiveDate_Today" type="button" onclick="dateInput(' + "'FirstReceiveDate:changedFirstReceiveDate'" + ')">Today</button></td>' + dateTail;
		var c4 = document.createElement('td');
		var btn = document.createElement('button');	
		btn.setAttribute('id','FirstReceiveDate_Today');
		btn.textContent = 'Today';
//		btn.addEventListener('click', new Function ("dateInput('FirstReceiveDateDiv','FirstReceiveDate:changedFirstReceiveDate')"));
		btn.addEventListener('click', function(event) {dateInput('FirstReceiveDateDiv','FirstReceiveDate:changedFirstReceiveDate');event.preventDefault();});
		c4.appendChild(btn);
		t.appendChild(c4);
    }
    
//    daySelecte = daySelecte + dateTail;
//    document.write(daySelecte);
  }
	var divObj = document.getElementById(divName);
	divObj.appendChild(t);
  if(IsMicrosorftIE6) {
	_createYear(yearId, calDate, calFrom, calTo);
	IsMicrosorftIE6 = false;
  }
  _createMonth(monthId, calDate);
  _createDay(dayId, calDate);
}

// 修改年份和月份时
function _calendarChanged(obj, divName) {
  var objId = obj.id;
  var calInput  = objId.substr(0, (objId.lastIndexOf("_")) );
  var yearValue = document.getElementById(calInput+"_year").value;
  var monthValue = document.getElementById(calInput+"_month").value;
  var dayValue   = document.getElementById(calInput+"_day").value;
  var fromTo     = obj.getAttribute("fromto");
  var fromToArr  = fromTo.split(",");
  var newDate    = yearValue+"-"+monthValue+"-"+dayValue;
  _calendarCreate(calInput, newDate, fromToArr[0], fromToArr[1], "", divName);
}

// create year select
function _createYear(yearId, calDate, calFrom, calTo) {
  var dateArr = calDate.split("-");
  var defDate = new Date(parseInt(dateArr[0]), (parseInt(dateArr[1])-1), dateArr[2]);
  var defYear = parseInt(dateArr[0]);
  var yearSelectObj = document.getElementById(yearId);
  var baseYear = yearSelectObj.getAttribute("baseyear");
  // 年份纠正
  if(isNaN(defYear)  || defYear<=1000 || baseYear==0 ) {
    var dt = new Date();
    baseYear = dt.getFullYear();
  }

 // var fromYear = parseInt(baseYear)-parseInt(calFrom);
 // var toYear   = parseInt(baseYear)+parseInt(calTo);
 
    d = new Date();
  var current_year =  d.getFullYear();
 
 var fromYear = current_year-parseInt(calFrom);
 var toYear   = current_year+parseInt(calTo);
  
  // 如果已经有了年份数据了，就不需要再次动态生成
  var oLen = yearSelectObj.options.length;
  if(oLen>0) {
	 _moveAllOption(yearId); 
  }
  
  // 加入一个空年份
  var emptyOption = document.createElement("OPTION");
  yearSelectObj.appendChild(emptyOption);
  
  for(i=fromYear; i<=toYear; i++) {
    var yearOption = document.createElement("OPTION");
    yearOption.value = i;
    yearOption.textContent = i;
    if(defYear==i) {
    	yearOption.selected=true;
    }
    yearSelectObj.appendChild(yearOption);
  }
}

// create month select
function _createMonth(monthId, calDate) {
  if(calDate=="") {
    _moveAllOption(monthId);
    return;
  }
  var dateArr  = calDate.split("-");
  // 处理前导0
  if( (dateArr[1]).charAt(0)=="0") {
    dateArr[1] = (dateArr[1]).charAt(1);
  }
  var defMonth = parseInt(dateArr[1]);
  var defYear  = parseInt(dateArr[0]);
  //如果是空年份
  if( isNaN(defYear) || defYear<=0 ) {
    _moveAllOption(monthId);
    return;
  }
  // 生成月份列表
  var monthSelectObj = document.getElementById(monthId);
  // 如果已经有了年份数据了，就不需要再次动态生成, 但是需要选择月份数据
  var oLen = monthSelectObj.options.length;
  if(oLen>0) {
    monthSelectObj.value = defMonth;
    return;
  }
  var MONTHS = {
    month:["Jan","Feb","Mar","Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"]
  };
  for(i=0; i<12; i++) {
    var monthOption = document.createElement("OPTION");
    monthValue = MONTHS.month[i];
    monthOption.value=i+1;
    monthOption.textContent = monthValue;
    if(defMonth==(i+1)) {
      monthOption.selected=true;
    }
    monthSelectObj.appendChild(monthOption);
  }
}

// create day select 
function _createDay(dayId, calDate) {
  if(calDate=="") {
    _moveAllOption(dayId)
    return;
  }
  var daySelectObj = document.getElementById(dayId);
  var dateArr  = calDate.split("-");
  var defYear  = parseInt(dateArr[0]);
  // 处理前导0
  if( (dateArr[1]).charAt(0)=="0") {
    dateArr[1] = (dateArr[1]).charAt(1);
  }
  if( (dateArr[2]).charAt(0)=="0") {
    dateArr[2] = (dateArr[2]).charAt(1);
  }
  var defMonth = (dateArr[1]=="")?1:parseInt(dateArr[1]);
  var defDay   = parseInt(dateArr[2]);
  //如果是空年份，空月份时返回空天数
  if( isNaN(defYear) || defYear<=0 ) {
    _moveAllOption(dayId);
    return;
  }
  // 
  var days=0;
  switch(defMonth){
  case 1: case 3: case 5: case 7: case 8: case 10: case 12: days=31;break;
  case 4: case 6: case 9: case 11: days=30;break;
  case 2: if(isLeapYear(defYear)) days=29;
  else days=28;
  break;
  }
  // 修正 大小月份,二月份的天数
  defDay = defDay>days ? days:defDay;
  // 清除旧的 OPTION
  _moveAllOption(dayId);
  // 生成新的天数列表
  for(i=1; i<=days; i++) {
    var dayOption = document.createElement("OPTION");
    dayOption.value=i;
    dayOption.textContent = (i<10?'0':'')+i;
    if(defDay==i) {
      dayOption.selected=true;
    }
    daySelectObj.appendChild(dayOption);
  }
}

// 清除select 中的所有 option 
function _moveAllOption(objId) {
  var selectObj = document.getElementById(objId);
  var oLen = selectObj.options.length;
  if(oLen>0) {
    for(;oLen>0;) {
      try{
       // selectObj.options.remove(0);
		var opt =selectObj.children(oLen-1);
         selectObj.removeChild(opt);
		// alert(selectObj.innerHTML);
		//selectObj.options[0]=null;
      } catch(e) { // for firefox
        selectObj.remove(0);
      }
	  oLen = selectObj.options.length;
    }
  }
}

function isLeapYear(year){
  if((year %4==0 && year %100!=0) || (year %400==0)) {
    return true;
  }
  return false;
}

// 读取某个月中的天数
function getDayNumberFromMonth(month, year) {
  var days=0;
  switch(month){
  case 1: case 3: case 5: case 7: case 8: case 10: case 12: days=31;break;
  case 4: case 6: case 9: case 11: days=30;break;
  case 2: if(isLeapYear(year)) days=29;
  else days=28;
  break;
  }
  return days;
}

/** 读取增加 n 个月后的日期
 *  @augments 1 n month
 *  @augments 2 base date
*/
function getSeveralMonth() {
  if(arguments.length==0) {
    return;
  }
  // 返回多少个月
  var baseDate  = new Date();
  var baseYear  = baseDate.getUTCFullYear();
  var baseMonth = baseDate.getUTCMonth()+1;
  var baseDay   = baseDate.getUTCDate();
  
  var nMonth = arguments[0];
  var inputDate = arguments[1];
  if(inputDate!=undefined ) {
    // 如果第二个参数有输入
    var inputArr = inputDate.split("-");
    baseYear  = inputArr[0];
    baseMonth = (inputArr[1].substr(0,1)=="0")?(inputArr[1].substr(1,1)):inputArr[1];
    baseDay   = (inputArr[2].substr(0,1)=="0")?(inputArr[2].substr(1,1)):inputArr[2];
  }
  nMonth = parseInt(baseMonth)+parseInt(nMonth);
  
  var addYear  = (nMonth%12)==0 ? (Math.floor(nMonth/12)-1):Math.floor(nMonth/12);
  var newYear  = parseInt(baseYear)+addYear;
  var newMonth = (nMonth%12)==0?12:nMonth%12;
  
  var newDay   = parseInt(baseDay);
  if(newDay==1) {
    // 读取上一个月的最后一天
    if((newMonth-1)>0) {
      newDay = getDayNumberFromMonth(newMonth-1, newYear);
      newMonth = newMonth -1;
    } else {
      newYear = newYear-1;
      newMonth = 12;
      newDay = getDayNumberFromMonth(newMonth, newYear);
    }
  }else {
    // 否则天数减一
    newDay = newDay-1;
    var curDays = getDayNumberFromMonth(newMonth, newYear);
    newDay = newDay>curDays?curDays:newDay;
  }
  return newYear+"-"+newMonth+"-"+newDay;
}

function mylog(val) {
	var oldTxt = document.getElementById("myText").innerHTML;

    document.getElementById("myText").textContent = val+" | "+oldTxt;
}