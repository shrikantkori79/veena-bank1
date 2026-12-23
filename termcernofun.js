function printcertificateno()
{
	var typofterdep=document.form.typofterdep.value;
	var accnum=document.form.accnum.value;
	if(xmlhttp && typofterdep && accnum!=0)
		{ 
				 xmlhttp.open("GET","termcernofetch.php?typofterdep="+typofterdep+
				 "&accnum="+accnum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 select3= document.getElementById("cernum");
						select3.options.length=0;
						
							var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
						document.form.cusnam.value=data[2];
						document.form.cusid.value=data[3];
							for(var i=4;i<=(data.length)-2;i++)
							{
								select3.options[select3.options.length] = 
								new Option(data[i],data[i]);
							}
							var cusnam=document.form.cusnam.value;
							printcusid(cusnam);
						} 
						/* else if(data=="")
							alert("No Certificate Number"); */
					}
				}
			xmlhttp.send(null);
		}
}