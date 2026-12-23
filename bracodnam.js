var branamkan;
var incnameng;
var mobnum;
var phonum;
var voupri;
var pasoff;
var otplog;
function printbranam(bracod)
{
	var xmlhttp=newobject();
	if(bracod==-1)
		document.form.branam.value=-1;
			 else if(xmlhttp)
			{ 
				 xmlhttp.open("GET","branamfetch.php?bcode="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							//alert("Branch Code not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus(); 
						} 
						else
						{							
							document.form.branam.value=data[0];
							branamkan=data[13];
							incnameng=data[14];
							mobnum=data[15];
							phonum=data[16];
							voupri=data[17];
							pasoff=data[18];
							otplog=data[19];
						}
					}	
				}
				xmlhttp.send(null);
			}
}						
function printbracod(branam)
{
	var xmlhttp=newobject();
			if(branam==-1)
				document.form.bracod.value=-1;
			else if(xmlhttp)
			{ 
				 xmlhttp.open("GET","bracodefetch.php?branam="+branam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							//alert("Branch Name not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus(); 
						} 
						else 
						{
							document.form.bracod.value=data[0];	
							branamkan=data[13];
							incnameng=data[14];
							mobnum=data[15];
							phonum=data[16];
							voupri=data[17];
							pasoff=data[18];
							otplog=data[19];
						}
					}	
				}
				xmlhttp.send(null);
			}
}
function checkdate()
{
	var stadat=new Date(document.form.stadat.value);
	var enddat=new Date(document.form.enddat.value);
	if(enddat<stadat)
	{
		alert("End Date Should Be Greater Than Star Date");
		document.form.enddat.value=document.form.stadat.value;
	}
}
function printque2(quq1)
{
	if(quq1=="All")
	{
		var select1 = document.getElementById("selque2");
							select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);
	}
	else
	{
		document.form.selque2.readOnly=false;
		if(xmlhttp && bracod && quq1)
			{ 
				 xmlhttp.open("GET","shaquq2fetch.php?bracod="+bracod+
				 "&quq1="+quq1,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							//Displaying Cusis and cusnam in Datalist
							 var selque2=JSON.parse(data[0]);
							 var select1 = document.getElementById("selque2");
							select1.options.length=0;
							select1.options[select1.options.length] = new Option("",0);
							//clear
							document.form.selque2.value="";
							
							for(var i=0;i<(selque2.length);i++)
							{
							select1.options[select1.options.length] = new Option(selque2[i],selque2[i]);
							}
						}
					}	
				}
				xmlhttp.send(null);
			}
	}
} 