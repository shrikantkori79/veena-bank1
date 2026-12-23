function verify(cernum)
{
	var anum=document.form.accnum.value;
	var typofterdep=document.form.typofterdep.value;
	//var cusid=document.form.cusid.value;
	if(xmlhttp && cernum && typofterdep && anum)
			{ 
				 xmlhttp.open("GET","termcernumverify.php?anum="+anum+"&typofterdep="+
				 typofterdep+"&cernum="+cernum,true);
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