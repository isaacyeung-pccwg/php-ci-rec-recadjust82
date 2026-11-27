
function dateInput() {
    var divName = "";
    var calInput = "";
    var calDate  = "";
    var calFrom  = 10;
    var calTo     = 10;  ActiveFlag=1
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
	if(calDate=='') { calDate = nowDate;}
    _calendarCreate(calInput, calDate, calFrom, calTo, divName);
}

function _calendarCreate(calInput, calDate, calFrom, calTo, divName) {
  var fromTo = calFrom+","+calTo;
  var yearId = calInput+"_year";
  
  if(!document.getElementById(yearId)) {
	var dateArr = calDate.split("-");
	var baseYear = parseInt(dateArr[0]);
//	var yearSelecte ='<select name="'+yearId+'" id="'+yearId+'" onchange="_calendarChanged(this)" fromto="'+fromTo+'" baseyear="'+baseYear+'"></select>';
//  	document.write(yearSelecte);
	var yearSelecte = document.createElement('select');	
	yearSelecte.setAttribute('id',yearId);
	yearSelecte.setAttribute('name',yearId);
	yearSelecte.setAttribute('fromto',fromTo);
	yearSelecte.setAttribute('baseYear',baseYear);
	yearSelecte.addEventListener('change', function() { _calendarChanged(this, divName)});	
	var divObj = document.getElementById(divName);
	divObj.appendChild(yearSelecte);
  }
  _createYear(yearId, calDate, calFrom, calTo);
  
  var monthId = calInput+"_month";
  if(!document.getElementById(monthId)) {
//    var monthSelecte ='<select name="'+monthId+'" id="'+monthId+'" onchange="_calendarChanged(this)" fromto="'+fromTo+'"  ></select>';
//    document.write(monthSelecte);
	var monthSelecte = document.createElement('select');	
	monthSelecte.setAttribute('id',monthId);
	monthSelecte.setAttribute('name',monthId);
	monthSelecte.setAttribute('fromto',fromTo);
	monthSelecte.addEventListener('change', function() { _calendarChanged(this, divName)});
	var divObj = document.getElementById(divName);
	divObj.appendChild(monthSelecte);
  }
  _createMonth(monthId, calDate);
  
  var dayId = calInput+"_day";
  if(!document.getElementById(dayId)) {
//    var daySelecte ='<select name="'+dayId+'" id="'+dayId+'" fromto="'+fromTo+'"  ></select>';
//    document.write(daySelecte);
	var daySelecte = document.createElement('select');	
	daySelecte.setAttribute('id',dayId);
	daySelecte.setAttribute('name',dayId);
	daySelecte.setAttribute('fromto',fromTo);
	var divObj = document.getElementById(divName);
	divObj.appendChild(daySelecte);
  }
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
  // 改变日期显示
  _calendarCreate(calInput, newDate, fromToArr[0], fromToArr[1], divName);
}

// create year select
function _createYear(yearId, calDate, calFrom, calTo) {
  var dateArr = calDate.split("-");
  var defDate = new Date(parseInt(dateArr[0]), (parseInt(dateArr[1])-1), dateArr[2]);
  var defYear = parseInt(dateArr[0]);
  var yearSelectObj = document.getElementById(yearId);
  var baseYear = yearSelectObj.getAttribute("baseyear");

  var fromYear = parseInt(baseYear)-parseInt(calFrom);
  var toYear   = parseInt(baseYear)+parseInt(calTo);
  
  // 清除旧的 OPTION
  var oLen = yearSelectObj.options.length;
  if(oLen>0) { return; }
  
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
  var dateArr  = calDate.split("-");
  var defMonth = parseInt(dateArr[1]);
  var MONTHS = {month:["01","02","03","04", "05", "06", "07", "08", "09", "10", "11", "12"]};
  var monthSelectObj = document.getElementById(monthId);
  //清除旧的 OPTION
  var oLen = monthSelectObj.options.length;
  //如果是空年份
  if(dateArr[0]=="" ) {
	for(i=0; i<oLen; i++) {
	  try{
	    monthSelectObj.options.remove(0);
	  } catch(e) {
		monthSelectObj.remove(0);
	  }
	}
	return;
  }
  
  if(oLen>0) {
	  return;
  }
  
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
  var daySelectObj = document.getElementById(dayId);
  var dateArr  = calDate.split("-");
  var defYear  = parseInt(dateArr[0]);
  var defMonth = (dateArr[1]=="")?1:parseInt(dateArr[1]);
  var defDay   = parseInt(dateArr[2]);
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
  var oLen = daySelectObj.options.length;
  if(oLen>0) {
    for(i=0; i<oLen; i++) {
      try{
        daySelectObj.options.remove(0);
      } catch(e) { // for firefox
    	daySelectObj.remove(0);
      }
    }
  }
  
  // 如果是空年份
  if(dateArr[0]=="") { return; }
  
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

function isLeapYear(year){
  if((year %4==0 && year %100!=0) || (year %400==0)) {
	  return true;
  }
  return false;
}

