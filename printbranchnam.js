function printbranchnam(branchnam)
   {
	var xmlhttp=newobject();
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","branamfetch.php?bnam="+branchnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText=="incorrect")
						{
							document.form.bracod.value="";
							document.form.branam.value="";
							alert("Branch name not exist");
							
							document.form.bracod.focus();
						} 
						else 
						{
							document.form.branam.value=xmlhttp.responseText;
						}
						}	
					}
					xmlhttp.send(null);
					}	
}   