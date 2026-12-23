function printagentname(agenum,rddep)
{
	document.form.rdagenam.value="";
	empty();
			if(xmlhttp && agenum && rddep)
			{ 
				 xmlhttp.open("GET","rdagentnamefetch.php?agenum="+agenum+
				 "&rddep="+rddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.rdagenam.value=data[0];
					   }
					else
					{
						//alert("Agent name does not exist");
						document.form.rdagenam.value="";
						document.form.rdagenum.value="";
						document.form.rdagenum.focus();
					}
					}
				}
				xmlhttp.send(null);
			}
}
/* function printagentnumber(agenam)
{
			if(xmlhttp && agenam)
			{ 
				 xmlhttp.open("GET","rdagentnumfetch.php?agenam="+agenam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
						   //var data=xmlhttp.responseText.split("||");
						document.form.rdagenum.value=xmlhttp.responseText;
						//agecom=data[1];
					   }
					else
					{
						alert("Agent number does not exist");
						document.form.rdagenam.value="";
						document.form.rdagenum.value="";
						document.form.rdagenam.focus();
					}
					}
				}
				xmlhttp.send(null);
			}
} */