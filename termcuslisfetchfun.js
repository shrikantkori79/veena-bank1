function printcuslis(typofterdep,deptyp)
{
document.form.cusnam.value="";
	document.form.accnum.value="";
	//document.getElementById("form").reset();	
	if(xmlhttp)
			{ 
				 xmlhttp.open("GET","termcuslisfetch.php?typofterdep="+typofterdep+
				 "&deptyp="+deptyp,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 select1= document.getElementById("cuslis");
						select1.options.length=0;
						
						select3= document.getElementById("cernum");
						select3.options.length=0;
						
						 select2=document.getElementById("accnum");
							select2.innerHTML="";
							var options2="";
							var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								select1.options[select1.options.length] = new Option(data[i]+"->"+data[i+1],data[i]+"->"+data[i+1]);
								options2+='<option value="'+data[i+1]+'"/>';
								select2.innerHTML=options2;
							}
							
						}
						else if(data=="")
						{
							alert("No Accounts");
						} 
					}
				}
				xmlhttp.send(null);
		}
		return (data);
}