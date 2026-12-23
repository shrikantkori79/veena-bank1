function printbranchandusername(branchcode)
{
  
	   branch=branchcode;
	var xmlhttp=newobject();
			  if(xmlhttp)
			  { 
				 xmlhttp.open("GET","branamfetch.php?bcode="+branchcode,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState ==4 && xmlhttp.status == 200) 
					{
						
					    if(xmlhttp.responseText=="incorrect")
						{
							alert("Branch name not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus();
						} 
						else 
						{
							var data=xmlhttp.responseText;
							//alert(data);
							document.form.branam.value=data;
							var img=document.createElement("pics");
							var filename="1ff.png";
							alert(filename);
							img.src="user_photo/"+filename;
							
							document.body.appendChild(img);
							
						}
						}	
					}
					xmlhttp.send(null);
					}	
					
 				var xmlhttp1=newobject();
			  if(xmlhttp1)
			  { 
				 xmlhttp1.open("GET","usernamefetch.php?bcode="+branchcode,true);
				 xmlhttp1.onreadystatechange=function()
				{
					if (xmlhttp1.readyState ==4 && xmlhttp1.status == 200) 
					{
						select = document.getElementById("namelist");
							select.innerHTML='';
					    if(xmlhttp1.responseText=="incorrect")
						{
							alert("User name not exist");
							document.form.bracod.value="";
							document.form.branam.value="";
							document.form.bracod.focus();
						} 
						else 
						{
							var data1=xmlhttp1.responseText.split("||");
							var options='';
						//	alert(data1);
							for(var i=0;i<=(data1.length)-2;i++)
							{
								//select.options[select.options.length] = new Option(data1[i],data1[i]);
								options+='<option value="'+data1[i]+'"/>';
							select.innerHTML=options;
							}
		
						}
						}	
					}
					xmlhttp1.send(null);
					} 
}
