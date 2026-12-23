function printmatamoandday()
{
	if(document.form.typofterdep.value=="")
	{
		alert("plz choose Term deposite type");
		document.form.typofterdep.focus();
		document.form.depamo.value="";
	}
	var depamo=document.form.depamo.value;
   if(isNaN(depamo))
	{
		alert("Please Enter Amount in Numbers only");
		document.form.depamo.value="";
		document.form.depamo.focus();
	}
	document.form.matday.value="";
	var stadat=new Date(document.form.intappdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	//Fetching Interest
	if(xmlhttp)
			{ 
				var typofterdep=document.form.typofterdep.value;
				 xmlhttp.open("GET","terminterestfetch.php?typofterdep="+typofterdep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText.split("||");
							//alert(data);
							document.form.intper.value="";
							if(matday>0 && matday<=15)
								document.form.intper.value=data[0];
							else if(matday>=16 && matday<=30)
							document.form.intper.value=data[1];
							else if(matday>=31 && matday<=45)
								document.form.intper.value=data[2];
							else if(matday>=46 && matday<=90)
							document.form.intper.value=data[3];
							else if(matday>=91 && matday<=180)
							document.form.intper.value=data[4];
							else if(matday>=181 && matday<=365)
							document.form.intper.value=data[5];
							else if(matday>=366 && matday<=547)
							document.form.intper.value=data[6];
							else if(matday>=548 && matday<=730)
							document.form.intper.value=data[7];
							else if(matday>=731 && matday<=1095)
							document.form.intper.value=data[8];
							else if(matday>=1096 && matday<=1460)
							document.form.intper.value=data[9];
							else if(matday>=1461)
							document.form.intper.value=data[10];
						
						//Calculating Maturity Amount
						var depamo=Number(document.form.depamo.value);
						var intper=Number(document.form.intper.value);
						var extint=Number(document.form.extint.value);
						var totint=intper+extint;
						var intear=(depamo*matday*totint)/36500;
						var matamo=Math.round(depamo+intear);
						document.form.matamo.value=matamo;
					   }
					}
				}
				xmlhttp.send(null);
			}
}