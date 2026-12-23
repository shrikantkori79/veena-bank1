var accnum;
function printAO(termdeptyp)
{
	document.form.cernum.value="";
	document.form.accnum.value="";
	document.form.extint.value="";
			if(xmlhttp && termdeptyp)
			{ 
				 xmlhttp.open("GET","newteraccandofffetch.php?termdeptyp="+termdeptyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText.split("||");
							var select1=document.getElementById("typofoff");
							select1.options.length=0
							select1.options[select1.options.length] = new Option("");
							document.form.accnum.value=data[0];
							accnum=data[0];
							for(var k=1;k<=(data.length)-2;k++)
							{
								select1.options[select1.options.length] = new Option(data[k],data[k]);
							}
							printmatday();
						}
					}
				}
				xmlhttp.send(null);
			}
}