function verifydirector(dirnam)
{
			if(xmlhttp)
			{ 
				 xmlhttp.open("GET","directorverify.php?dirnam="+dirnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(!(xmlhttp.responseText=="match"))
						{
							alert("No Such Director Exist");
							document.form.dirnam.value="";
							document.form.dirnam.focus();
						}
					}
				}
				xmlhttp.send(null);
			}
}