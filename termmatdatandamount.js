var intval;
function printmatamoandday()
{
	intval=0;
	document.form.matday.value="";
	var stadat=new Date(document.form.intappdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	var typofterdep=document.form.typofterdep.value;
	var depdat1=document.form.casdat.value;
	var slabno=0;
	
							document.form.intper.value="";
							if(matday>0 && matday<=15)
								slabno=1;
							else if(matday>=16 && matday<=30)
								slabno=2;
							else if(matday>=31 && matday<=45)
								slabno=3;
							else if(matday>=46 && matday<=90)
								slabno=4;
							else if(matday>=91 && matday<=180)
								slabno=5;
							else if(matday>=181 && matday<=365)
								slabno=6;
							else if(matday>=366 && matday<=547)
								slabno=7;
							else if(matday>=548 && matday<=730)
								slabno=8;
							else if(matday>=731 && matday<=1095)
								slabno=9;
							else if(matday>=1096 && matday<=1460)
								slabno=10;
							else if(matday>=1461)
								slabno=11;
	
	//Fetching Interest
	if(xmlhttp && typofterdep)
			{ 
				
				 xmlhttp.open("GET","terminterestfetch.php?typofterdep="+typofterdep+
				 "&slabno="+slabno+"&depdat1="+depdat1,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
				       if(xmlhttp.responseText)
					   {
							var data=xmlhttp.responseText;
							//alert(data);
							if(data=="no" )
							{
								//alert("No Interest SET");
								document.form.intper.value=0;
							}
							else
							{
								document.form.intper.value=data;
								intval=document.form.intper.value;
							//Calculating Maturity Amount
								calculatematamo();
							}
					   }
					}
				}
				xmlhttp.send(null);
			}
}
function calculatematamo()
{
	//Calculating Maturity Amount
	document.form.matday.value="";
	var stadat=new Date(document.form.intappdat.value);
	var enddat=new Date(document.form.matdat.value);
	var matday=Math.round((enddat-stadat)/(1000*60*60*24));
	document.form.matday.value=matday;
	var depamo=Number(document.form.depamo.value);
	var intper=Number(document.form.intper.value);
	var extint=Number(document.form.extint.value);
	var totint=intper+extint;
	var intear=(depamo*matday*totint)/36500;
	var matamo=Math.round(depamo+intear);
	document.form.matamo.value=matamo;
}