function printbranam(bracod)
{
  var xmlhttp=newobject();
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","branamfetch.php?bcode="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						
					    if(data[0]=="incorrect")
						{
							alert("Branch Code not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus(); 
						} 
						else 
						{
							var data=xmlhttp.responseText.split("||");
							document.form.branam.value=data[0];
							}
						}	
					}
					xmlhttp.send(null);
					}
}
							
function printbracod(branam)
{
	var xmlhttp=newobject();
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","bracodefetch.php?branam="+branam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						var data=xmlhttp.responseText.split("||");
					    if(data[0]=="incorrect")
						{
							alert("Branch Name not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus(); 
						} 
						else 
						{
							
							document.form.bracod.value=data[0];	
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