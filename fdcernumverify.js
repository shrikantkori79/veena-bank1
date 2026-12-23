function verify(cernum)
{
	var anum=document.form.accnum.value;
	var typoffd=document.form.typoffd.value;
	//var cusid=document.form.cusid.value;
	if(xmlhttp)
			{ 
				 xmlhttp.open("GET","fdcernumverify.php?anum="+anum+"&typoffd="+
				 typoffd+"&cernum="+cernum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText=="match")
					   {
							alert("Cetificate Number Already Exist for this Account");
							document.form.cernum.value="";
							//document.form.cernum.focus();
					   }
					}
				}
				xmlhttp.send(null);
			}
}