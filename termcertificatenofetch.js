function printcertificateno()
{
	var typofterdep=document.form.typofterdep.value;
	var accnum=document.form.accnum.value;
	if(xmlhttp && typofterdep && accnum)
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
						//alert(xmlhttp.responseText)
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
							if(Number(data[0])==1)
						   {
								var save=document.getElementById('save');
								save.style.visibility = 'hidden';
								$(document).keypress(
								  function(event)
								  {
									if (event.which == '13' && Number(data[0])==1)
									{
									  event.preventDefault();
									}
									else if(event.which == '13')
									{
										$this.off("submit.my-namespace").trigger("submit");
									}
								});
								var sta=document.getElementById('statement');
								sta.style.visibility = 'visible';
							}
							else 
							{
								var save=document.getElementById('save');
								save.style.visibility = 'visible';
								var sta=document.getElementById('statement');
								sta.style.visibility = 'hidden';
							}
							printcusid(cusnam);
						} 
					}
				}
			xmlhttp.send(null);
		}
}