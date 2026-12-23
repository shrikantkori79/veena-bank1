var select;
function printdep(dep)
{
	document.form.loanam.value="";
	document.form.loanum.value="";
	var xmlhttp=newobject();
	select=document.getElementById("typofloa");
	select.options.length=0;
	select.options[select.options.length] = new Option("");
							
	select2=document.getElementById("loanum");
	select2.options.length=0;
	select2.options[select2.options.length] = new Option("");
	empty();
			  if(xmlhttp && dep)
			 { 
				 xmlhttp.open("GET","depfetch.php?dep="+dep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4) 
					{
						if(xmlhttp.responseText)
						{
							 var data2=xmlhttp.responseText.split("||");
							for(var i=0;i<=(data2.length)-2;i=i+1)
							{
								select.options[select.options.length] = new Option(data2[i],data2[i]);
							}
						} 
						else 
						{
							alert(xmlhttp.responseText);
						}
					}
				}	
			}
					xmlhttp.send(null);
}
var select2;
var select1;
function printloanamkanandloanum(typofloa)
{
		empty();
						
						select2=document.getElementById("loanum");
						 select2.options.length=0;
							select2.options[select2.options.length] = new Option("");
						
						document.form.loanam.value="";
	var typofdep=document.form.typofdep.value;
	if(xmlhttp && typofdep && typofloa)
			{ 
		
				 xmlhttp.open("GET","loanamkanandloanumfetch.php?typofloa="+typofloa
				 +"&typofdep="+typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{
				        if(xmlhttp.responseText)
						{
							
						
						var data=xmlhttp.responseText.split("||");
						if(data[0])
						//document.getElementById("typofloakan").innerHTML=data[0];
						
						if(data[1])
						{
							/* var t=0;
							var selarr=new Array(); */
							for(var i=1;i<=(data.length)-2;i++)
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
						else
						{
							alert("No Loners");
							document.form.typofloa.value="";
							//document.getElementById("typofloakan").innerHTML="";
							empty();
							document.form.typofloa.focus();
						}
						}
						else 
						{
							//alert("No Such Deposit Is Exist");
							document.form.typofloa.value="";
							//document.getElementById("typofloakan").innerHTML="";
							empty();
							document.form.typofloa.focus();
						}						
					}
				}
				xmlhttp.send(null);
		}
}
/* function printnamandnum(loalis)
{
	empty();
	if(loalis)
	{
		var spl=loalis.split("->");
		document.form.loanam.value="";
		document.form.loanum.value="";
		document.form.loanum.value=spl[1];
		document.form.loanam.value=spl[0];
		var cusnam=document.form.loanam.value;
		printcusid(cusnam);
		//Displaying detail
		 //if(document.form.loanum.value)
		//printdetail(); 
	}
} */
function printaccno()
{
	document.form.loanum.value="";
	var loanamlis=document.form.typofloa.value;
	var typofdep=document.form.typofdep.value;
	var cusnam=document.form.loanam.value;
	var xmlhttp=newobject();
	if(xmlhttp  && loanamlis && cusnam)
	{ 
		var ref=11;
		xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&loanamlis="+loanamlis+"&ref="+ref+"&typofdep="+typofdep,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{
				if(xmlhttp.responseText)
				{
					//alert(xmlhttp.responseText);
					var data1=xmlhttp.responseText.split("||");
					document.form.loanum.value=data1[0];
				}
				else 
				{
					/* alert("No Loan");
					document.form.loanam.value="";
					document.form.loanam.focus(); */
				}
			}	
		}
		xmlhttp.send(null);
	}	
}
function printloanam(loanum)
{
	empty();
	var loanamlis=document.form.typofloa.value;
	var typofdep=document.form.typofdep.value;						
	document.form.loanam.value="";
	var xmlhttp=newobject();
			if(xmlhttp && loanum && loanamlis)
			{ 
				var ref=12;
				 xmlhttp.open("GET","sbbalfetch1.php?loanum="+loanum+"&loanamlis="+loanamlis+"&ref="+ref
				 +"&typofdep="+typofdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data1=xmlhttp.responseText.split("||");
							//alert(xmlhttp.responseText)
							document.form.loanam.value=data1[0];
							document.form.cusid.value=data1[1];
							document.form.dccaccnum.value=data1[2];
								var cusnam=document.form.loanam.value;
								printcusid(cusnam);
						}
					}
				}
				xmlhttp.send(null);
		}
	
}
function printcusid(cusnam)
{
	if(document.form.loanum.value)
	{
		var xmlhttp=newobject();
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","sbaccnumfetch.php?cusnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText;						
								cusid=data;
								//alert(data);
							printdetail();
						}
					}
				}
				xmlhttp.send(null);
		}
							
	}
}
function displayname(name)
{
	document.getElementById('loanam').setAttribute('title',name);
}