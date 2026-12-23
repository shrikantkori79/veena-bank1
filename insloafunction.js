var mis;
var select1;
var select2;
var masintper;
var maspanper;
function printintperandpanint(instyploa)
{
	empty();
	var xmlhttp=newobject();
	document.form.loanam.value="";
	select2=document.getElementById("loanum");
	select2.options.length=0;
	select2.options[select2.options.length] = new Option("");
	document.form.cusid.value="";
			if(xmlhttp && instyploa)
			{ 
				 xmlhttp.open("GET","insloandebintperfetch.php?instyploa="+instyploa,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
						/* select1= document.getElementById("loalis");
						select1.options.length=0; */
						empty();
						//alert(xmlhttp.responseText)	
					    if(xmlhttp.responseText)
						{
							//Table Display
							//Clearing the Table Values
							var table1=document.getElementById("table");
							var rowcount1=table1.rows.length;
							var j=1;
							for (var i=1;i<=rowcount1-1;i++)
							{
								table1.deleteRow(j);
							}
													
							var data=xmlhttp.responseText.split("||");
							//document.getElementById("typofloakan").innerHTML=data[0];
							//document.form.intper.value=data[1];
							masintper=data[1];
							//document.form.panint.value=data[2];
							maspanper=data[2];
							mis=data[3];
							//var t=0;
							var selarr=new Array();
							for(var i=4;i<=(data.length)-2;i++)
							{
								//selarr[t]=data[i]+"->"+data[i+1];
								//t++;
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
				xmlhttp.send(null);
			} 
}
/* function printnamandnum(loalis)
{
	if(loalis)
	{
		//Clearing the Table Values
		var table1=document.getElementById("table");
		var rowcount1=table1.rows.length;
		var j=1;
		for (var i=1;i<=rowcount1-1;i++)
		{
			table1.deleteRow(j);
		}
		empty();					
		var spl=loalis.split("->");
		document.form.loanam.value="";
		document.form.loanum.value="";
		document.form.loanum.value=spl[1];
		document.form.loanam.value=spl[0];
		//Displaying detail
		//if(document.form.loanum.value)
		//printdetail();
		var cusnam=document.form.loanam.value;
		printcusid(cusnam);
	}
} */

function printloanam(loanum)
{
	empty();
	//Clearing the Table Values
	var table1=document.getElementById("table");
	var rowcount1=table1.rows.length;
	var j=1;
	for (var i=1;i<=rowcount1-1;i++)
	{
		table1.deleteRow(j);
	}
	var loanamlis=document.form.loanamlis.value;						
	document.form.loanam.value = "";
	// document.getElementById("loanlist").innerHTML = "";
	var xmlhttp=newobject();
	if(xmlhttp && loanum && loanamlis)
	{ 
		var ref=8;
		xmlhttp.open("GET","sbbalfetch1.php?loanum="+loanum+"&loanamlis="+loanamlis+"&ref="+ref,true);
		xmlhttp.onreadystatechange=function()
		{
			if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
			{
				if(xmlhttp.responseText)
				{
					var data1=xmlhttp.responseText.split("||");
					// alert(data1)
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

function printaccno()
{
	document.form.loanum.value="";
	var loanamlis=document.form.loanamlis.value;
	var cusnam=document.form.loanam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && loanamlis && cusnam)
			{ 
				var ref=7;
				xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&loanamlis="+loanamlis+"&ref="+ref,true);
				xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							// alert(xmlhttp.responseText);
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

function displayname(name)
{
	document.getElementById('loanam').setAttribute('title',name);
}