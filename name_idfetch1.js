function printname(cusid)
{
	var bracod=document.form.bracod.value;
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch1.php?cusid="+cusid+
				 "&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data[0];
							document.form.cusnamkan.value=data[1];
							printmobno(cusid);
							document.getElementById('pics').src="";
							document.getElementById('sig').src="";
							document.form.cusdepdet.value="";
							document.form.cusloadet.value="";
							//undis();
					   }
					else
					{
						//alert("No Such Id exist");
						document.form.mobnum.value="";
						document.form.phonum.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}
function printid(cusnam)
{
	var bracod=document.form.bracod.value;
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch1.php?intnam="+cusnam+
				 "&bracod="+bracod,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							document.form.cusid.value=xmlhttp.responseText;
							printmobno(document.form.cusid.value);
							//undis();
					   }
					else
					{
						//alert("No Such Customer exist");
						document.form.mobnum.value="";
						document.form.phonum.value="";
					}
					}
				}
				xmlhttp.send(null);
			}
}