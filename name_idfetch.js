function printname(cusid)
{
			if(xmlhttp && cusid)
			{ 
				 xmlhttp.open("GET","intnamfetch.php?cusid="+cusid,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText.split("||");
							document.form.cusnam.value=data[0];
							calculateage(data[1]);
					   }
						else
						{
							//alert("No Such Id exist");
							document.form.cusid.value="";
							document.form.cusid.focus();
						}
					}
				}
				xmlhttp.send(null);
			}
}
function printid(cusnam)
{
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","intnumfetch.php?intnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
					//alert(xmlhttp.responseText)
				       if(xmlhttp.responseText)
					   {
						   var data=xmlhttp.responseText.split("||");
							document.form.cusid.value=data[0];
							calculateage(data[1]);
					   }
						else
						{
							//alert("No Such Customer exist");
							document.form.cusid.value="";
						}
					}
				}
				xmlhttp.send(null);
			}
}
function calculateage(dob)
{
/////////////Calculating Age of Customer//////////////
						  var today = new Date();
							var birthDate = new Date(dob);
							var age = today.getUTCFullYear() - birthDate.getUTCFullYear();
							var m = today.getUTCMonth() - birthDate.getUTCMonth();
							if (m < 0 || (m === 0 && today.getUTCDate() < birthDate.getUTCDate())) {
								age--;
							}
							//alert(age)
							if(Number(age)<18)
							{
								document.getElementById('gua').style.display="block";
								//document.getElementById('gua1').style.display="block";
							}
							else
							{
								document.getElementById('gua').style.display="none";
								//document.getElementById('gua1').style.display="none";
							}
						//alert(age)
						//////////////////////////////////////////////////////
}