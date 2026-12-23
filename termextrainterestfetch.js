function extrainterest(offnam)
{
	var typofterdep=document.form.typofterdep.value;
	document.form.extint.value=0;
	if(xmlhttp && offnam)
			{ 
				 xmlhttp.open("GET","termoffintfetch.php?offnam="+offnam+"&typofterdep="+
				 typofterdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				        if(xmlhttp.responseText)
						{
							document.form.extint.value=xmlhttp.responseText;
							//if(document.form.depamo.value)
						}
						else
						{
							//alert("No Such Offer");
							document.form.typofoff.value=0;
							document.form.extint.value=0;
							document.form.typofoff.focus();
						}
						
					}
				}
				xmlhttp.send(null);
			}
			//Calculating Maturity Amount
							calculatematamo();
			
}