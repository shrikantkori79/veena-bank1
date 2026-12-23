 /////////Passing Officer//////////////
 function checkpassoffdat(branchcode)
 {
					   var xmlhttp=newobject();
							if(xmlhttp)
							{ 
								 //xmlhttp.open("GET","checkpassoffdate.php?bracod="+branchcode,true);
								 xmlhttp.open("GET","checkdayclose.php?bracod="+branchcode,true);
								 xmlhttp.onreadystatechange=function()
								{
									if (xmlhttp.readyState==4 && xmlhttp.status == 200) 
									{
										//alert(xmlhttp.responseText)
										var data=xmlhttp.responseText.split("||");
										 if(data[0]==1)
										 {
											/*  var todaydate=new Date();
											var dat=todaydate.getUTCDate();
											todaydate.setUTCDate(dat-1); 
											document.getElementById("logdat").value=todaydate.toISOString().split('T')[0];*/
											var stadat=new Date(data[1]);
											var staday=stadat.getUTCDate();
											var stamon=stadat.getUTCMonth();
											var stayea=stadat.getUTCFullYear();
											var dat=staday+"/"+(stamon+1)+"/"+stayea;
											//alert("This Branch Has Closed the day on date: "+dat);
											alert("This Branch Has Remaining vouchers to pass on date: "+dat);
												document.getElementById("logdat").value=data[1];
												document.getElementById("logdat").readOnly=true;
												
											if(typeof(Storage)!=="undefined")
											{
												sessionStorage.setItem("datelockstatus",1);
												//alert(sessionStorage.getItem("datelo \ckstatus"));
											}
										 }
										else if(data[2]==0)  //No Day Close
										{
											// var todaydate=new Date().toISOString().split('T')[0];
											//document.getElementById("logdat").value=todaydate; 
											document.getElementById("logdat").readOnly=false;
											if(typeof(Storage)!=="undefined")
												sessionStorage.setItem("datelockstatus",1);
										}
										else if(new Date(document.form.logdat.value)<=new Date(data[2]))	
										{
											var stadat=new Date(data[2]);
											var staday=stadat.getUTCDate();
											var stamon=stadat.getUTCMonth();
											var stayea=stadat.getUTCFullYear();
											var dat=staday+"/"+(stamon+1)+"/"+stayea;
											stadat.setUTCDate(staday+1);
											alert("This Branch Has Closed the day on date: "+dat);
												document.getElementById("logdat").value=stadat.toISOString().split('T')[0];
												document.getElementById("logdat").readOnly=false;
										}
									}
								}
								xmlhttp.send(null);
							}
					//enf of passing Officer///////////////	
 }