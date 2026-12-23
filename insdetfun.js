var data;
var select1;
function printloanamnum(loan)
{
	var xmlhttp=newobject();
	var select2=document.getElementById("loanum");
	select2.options.length=0
	select2.options[select2.options.length] = new Option("");
	document.form.cusid.value="";
	document.form.dccaccnum.value="";
	document.form.loanam.value="";
			  if(xmlhttp && loan)
			  { 
				 xmlhttp.open("GET","loanamnumfetch.php?loan="+loan,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
					/* 	select1=document.getElementById("loanamnum");
						select1.innerHTML=""; */
					    if(xmlhttp.responseText)
						{
							 data=xmlhttp.responseText.split("||");
							/* var t=0;
							var selarr=new Array(); */
							for(var i=0;i<=(data.length)-2;i++)
							{
								/* selarr[t]=data[i]+"->"+data[i+1];
								t++; */
								 select2.options[select2.options.length] = new Option(data[i],data[i]); 
							}
							/* selarr.sort((a,b)=>a.localeCompare(b));
							 for(var k=0;k<(selarr.length);k++)
							{
								select1.options[select1.options.length] = new Option(selarr[k],selarr[k]);
							} */
						}
					}
				}	
			}
			xmlhttp.send(null);
}
function checkloanum(accnum)
{
	if(isNaN(accnum))
	{
		alert("Alphabets Are Not Allowed");
		document.form.loanum.value="";
		document.form.loanum.focus();
		document.form.loanam.value="";
	}
}
function printaccno()
{
	document.form.loanum.value="";
	document.form.cusid.value="";
	document.form.dccaccnum.value="";
	var loanamlis=document.form.loanamlis.value;
	var cusnam=document.form.loanam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && loanamlis && cusnam)
			{ 
				var ref=13;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&loanamlis="+loanamlis+"&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.loanum.value=data1[0];
							document.form.cusid.value=data1[1];
							document.form.dccaccnum.value=data1[2];
						}
					}	
				}
				xmlhttp.send(null);
			}	
}
function printcusnam(loanum)
{
	//Clearing the Table Values
	var loanamlis=document.form.loanamlis.value;						
	document.form.loanam.value="";
	document.form.cusid.value="";
	document.form.dccaccnum.value="";
	var xmlhttp=newobject();
			if(xmlhttp && loanum && loanamlis)
			{ 
				var ref=14;
				 xmlhttp.open("GET","sbbalfetch1.php?loanum="+loanum+"&loanamlis="+loanamlis+"&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data1=xmlhttp.responseText.split("||");
							//alert(data1)
							document.form.loanam.value=data1[0];
							document.form.cusid.value=data1[1];
							document.form.dccaccnum.value=data1[2];
						}
					}
				}
				xmlhttp.send(null);
		}
}
function displayname(name)
{
	document.getElementById('loanam').setAttribute('title',name);
}