function printrdagentnumandnam(typofrddep)
{	
	/* document.form.cusnam.value="";
	document.form.accnum.value=""; */
	empty();
				
						 select1= document.getElementById("rdagenum");
						select1.options.length=0;
						select1.options[select1.options.length] = new Option("");
						
						 select2=document.getElementById("rdagenam");
						 select2.options.length=0;
						select2.options[select2.options.length] = new Option("");
						
	if(xmlhttp && typofrddep)
			{ 
				 xmlhttp.open("GET","rdagentfetch.php?typofrddep="+typofrddep,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
							for(var i=0;i<=(data.length)-2;i=i+2)
							{
								select1.options[select1.options.length] = new Option(data[i],data[i]);
								select2.options[select2.options.length] = new Option(data[i+1],data[i+1]);
							}
							
						}
						else if(data=="")
						{
							//alert("No Agents");
							document.getElementById("form").reset();
							
							/* var select6= document.getElementById("cuslis");
							if(select6)
							{
								select6.options.length=0;
									var select7= document.getElementById("cernum");
								select7.options.length=0;
								document.getElementById("pho").src="";
									document.getElementById("sig").src="";
							} */
							var chenum=document.getElementById('chenum');
							chenum.style.visibility='hidden';
							var tratypdep=document.getElementById('tratypdep');
							tratypdep.style.visibility='hidden';
							  var accno=document.getElementById('accno');
							accno.style.visibility='hidden';
							document.form.agecomdat.focus();
							
						} 
					}
				}
				xmlhttp.send(null);
		}
}
var phopat=new Array();
var sigpat=new Array();
function printagenam(agenum)
{
	
	var rddep=document.form.typofrddep.value;
	document.form.accnum.value="";
	document.form.rdagenam.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	var select7= document.getElementById("cernum");
						select7.options.length=0;
						document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	var select2= document.getElementById("accnum");
						select2.options.length=0;
						select2.options[select2.options.length] = new Option("");
	var xmlhttp1=newobject();
	empty();
	if(xmlhttp1 && agenum && rddep)
			{ 
				 xmlhttp1.open("GET","rdaccnumfetch.php?typofrddep="+rddep+
				 "&agenum="+agenum,true);
				 xmlhttp1.onreadystatechange=function()
				{
					if (xmlhttp1.readyState==4 && xmlhttp1.status == 200)
					{	
						 /* select3= document.getElementById("cuslis");
						select3.options.length=0; */
						//alert(xmlhttp1.responseText)
							var  data=xmlhttp1.responseText.split("||");
							//alert(data);
				        if(xmlhttp1.responseText)
						{
							//var t=0;
							//var selarr=new Array();
							for(var i=0;i<=(data.length)-2;i++)
							{
								//selarr[t]=data[i]+"->"+data[i+1];
								select2.options[select2.options.length] = new Option(data[i],data[i]);
								//t++;
							}
							/* selarr.sort((a,b)=>a.localeCompare(b));
							 for(var k=0;k<(selarr.length);k++)
							{
								select3.options[select3.options.length] = new Option(selarr[k],selarr[k]);
							} */
							printagentname(agenum,rddep);
						   
						}
						else if(data=="")
						{
							//alert("No Such Agent Number is Exist");
						} 
					}
				}
				xmlhttp1.send(null);
		}
}
function printagenum(agenam)
{
	//printagentnumber(cusnam);
	var rddep=document.form.typofrddep.value;
	document.form.accnum.value="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	document.form.rdagenum.value="";
	empty();
		var select7= document.getElementById("cernum");
						select7.options.length=0;
						document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	/* select3= document.getElementById("cuslis");
						select3.options.length=0; */
						select2= document.getElementById("accnum");
						select2.options.length=0;
						select2.options[select2.options.length] = new Option("");

	var xmlhttp1=newobject();
	if(xmlhttp1 && agenam!=0 && rddep)
			{ 
				 xmlhttp1.open("GET","rdagenumandaccfetch.php?typofrddep="+rddep+
				 "&agenam="+agenam,true);
				 xmlhttp1.onreadystatechange=function()
				{
					if (xmlhttp1.readyState==4 && xmlhttp1.status == 200)
					{	
/* 						 select3= document.getElementById("cuslis");
						select3.options.length=0; */
						
						 select2= document.getElementById("accnum");
						select2.options.length=0;
						select2.options[select2.options.length] = new Option("");
						
				        if(xmlhttp1.responseText)
						{
							var  data=xmlhttp1.responseText.split("||");
								document.form.rdagenum.value=data[0];
								//var t=0;
								for(var i=1;i<=(data.length)-2;i++)
								{
									//select3.options[select3.options.length] = new Option(data[i]+"->"+data[i+1],data[i]+"->"+data[i+1]);
									select2.options[select2.options.length] = new Option(data[i],data[i]);
									//t++;
								}
						}
						else if(data=="")
						{
							//alert("No Such Agent Exist");
						} 
					}
				}
				xmlhttp1.send(null);
		}
}
/* function printaccnumandnam(cuslis)
{
empty();
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	var select11=document.form.cuslis.value;
		document.form.cusnam.value="";
		document.form.accnum.value="";
		if(select11)
		{
			var spl=select11.split("->");
			document.form.accnum.value=spl[1];
			document.form.cusnam.value=spl[0];
		}
	if(document.form.accnum.value)
	printcernum(); 
} */
function printcusnam(accnum,deporclose)
{
	empty();
	document.getElementById("pho").src="";
	document.getElementById("sig").src="";
	document.form.cusnam.value="";
	document.form.cusid.value="";
	var select7= document.getElementById("cernum");
						select7.options.length=0;
	if(accnum)
	printcernum(deporclose);
}
function printcusid(cusnam)
{
	if(document.form.accnum.value)
	{
		var xmlhttp=newobject();
			if(xmlhttp && cusnam)
			{ 
				 xmlhttp.open("GET","sbaccnumfetch.php?cusnam="+cusnam,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
					{
						if(xmlhttp.responseText)
						{
							var data=xmlhttp.responseText;						
								cusid=data;
								//alert(data);
							//printcernum();
						}
					}
				}
				xmlhttp.send(null);
		}
							
	}
}
function printcernum(deporclose)
{
	var typofrddep=document.form.typofrddep.value;
	var accnum=document.form.accnum.value;
	var agenum=document.form.rdagenum.value;
	if(deporclose==2)
		document.form.blosta.value="";
	if(xmlhttp && accnum && typofrddep)
		{ 
				 xmlhttp.open("GET","rdcernofetch.php?typofrddep="+typofrddep+
				 "&accnum="+accnum+"&agenum="+agenum,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4 && xmlhttp.status == 200)
					{	
						 var select5= document.getElementById("cernum");
						select5.options.length=0;
						
							var  data=xmlhttp.responseText.split("||");
				        if(xmlhttp.responseText)
						{
						//document.getElementById("pho").src=data[0];
				//Displaying Signature
				//document.getElementById("sig").src=data[1]; 
				document.form.cusnam.value=data[2];
				document.form.cusid.value=data[3];
							for(var i=4;i<=(data.length)-2;i++)
							{
								select5.options[select5.options.length] = 
								new Option(data[i],data[i]);
							}
							var cusnam=document.form.cusnam.value;
							if(deporclose==2)
							{
								document.form.blosta.value=data[0];
								checkblock();
							}
							printcusid(cusnam);
						} 
						/* else if(data=="")
							alert("No Certificate Number"); */
					}
				}
			xmlhttp.send(null);
		}
}
function printaccno()
{
	document.form.accnum.value="";
	var typofrddep=document.form.typofrddep.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && typofrddep && cusnam)
			{ 
				var ref=6;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofrddep="+typofrddep+"&ref="+ref,true);
				 xmlhttp.onreadystatechange=function()
				{
					if (xmlhttp.readyState==4&& xmlhttp.status == 200) 
					{
					    if(xmlhttp.responseText)
						{
							//alert(xmlhttp.responseText);
							var data1=xmlhttp.responseText.split("||");
							document.form.accnum.value=data1[0];
						}
						else 
						{
							/* alert("No Account");
							document.form.cusnam.value="";
							document.form.cusnam.focus(); */
						}
					}	
				}
				xmlhttp.send(null);
			}	
}