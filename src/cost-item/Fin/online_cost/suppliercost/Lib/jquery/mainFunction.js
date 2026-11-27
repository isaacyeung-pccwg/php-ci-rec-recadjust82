function openWindow(file, width, height, status, scrollbars){       
  temp = "toolbar=no,location=no,directories=no,status="+status+",scrollbars="+scrollbars+",resizable=yes,copyhistory=no,width="+width+",height="+ height+",left=0, top=0";
  window.open(file,'',temp);
}


function ShowOneDiv(str, DivArray){
  
  for(i=0;i<DivArray.length;i++){
     
     this.document.all[DivArray[i]].style.display = "none";
  }
  this.document.all[str].style.display = "block";    
  
}

function ShowAllDiv(DivArray){
   for(i=0;i<DivArray.length;i++){
     this.document.all[DivArray[i]].style.display = "block";
  }
}

function HiddenAllDiv(DivArray){
   for(i=0;i<DivArray.length;i++){
     this.document.all[DivArray[i]].style.display = "none";
  }
}

function ShowDiv(str){
  this.document.all[str].style.display = "block";    
}

function HidDiv(str){
  this.document.all[str].style.display = "none";    
}

function CCS(CB,ClassName){
   if (CB.checked)
      eH(CB);
   else
      dH(CB,ClassName);
}

function eH(E){
   if (document.all) {
      while (E.tagName != "TR") {
         E=E.parentElement;
      }
   } else {
      while (E.tagName != "TR") {
         E=E.parentNode;
      }
   }
   E.className = "SH";
}

function dH(E,ClassName){
   if (document.all) {
      while (E.tagName!="TR") {
         E=E.parentElement;
      }
   } else {
      while (E.tagName!="TR") {
         E=E.parentNode;
      }
   }
   E.className = ClassName;
}


function isEmptyString399(myvar)
{
if(!(myvar.length))
 return true;
else 
{
  j=0;
  for(i=0;i<myvar.length;i++)
	{
	  var currchar=myvar.charAt(i);
	  if(currchar!='' && currchar!='\t' && currchar!='\n' && currchar!=' ')
		  return false;
  }//end of for
return true;
}//enbd of else
}//end of function

function isfilenamewrong399(myvar)
{

var invalidstr1="#%\?/@!$&*()-+<>~";
var invalidstr2="'";
var invalidstr3='"';

 for(i=0;i<myvar.length;i++)
	{
	 pos1=parseInt(invalidstr1.indexOf(myvar.charAt(i)));
	 pos2=parseInt(invalidstr2.indexOf(myvar.charAt(i)));
	 pos3=parseInt(invalidstr3.indexOf(myvar.charAt(i)));
	  if (pos1>=parseInt(0) || pos2>=parseInt(0) || pos3>=parseInt(0))
		{ alert("Please ensure that your file name does not contain a special character like "+invalidstr1+' '+invalidstr2+' '+invalidstr3);
		return true;
		}
	  }//end of for
return false;
}//end of function isfilenamewrong399


function check399(myfield)
{  

myString = new String(myfield.value);
pos=myString.lastIndexOf("\\");
myString2=myString.substr(pos+1);

if(!isEmptyString399(myString2))
	{	
	if(isfilenamewrong399(myString2))
			return false;
 }
return true;
}//end of function