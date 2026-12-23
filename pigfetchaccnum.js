function printaccno()
{
	document.form.accnum.value="";
	var typofpig=document.form.typofpig.value;
	var cusnam=document.form.cusnam.value;
	var xmlhttp=newobject();
			if(xmlhttp  && typofpig && cusnam)
			{ 
				var ref=20;
				 xmlhttp.open("GET","sbbalfetch1.php?cusnam="+cusnam+"&typofpig="+typofpig+"&ref="+ref,true);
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
					}	
				}
				xmlhttp.send(null);
			}	
}
function checkblock()
{
		if(Number(document.form.blosta.value)==1)
		{
			var save=document.getElementById('save');
			save.style.visibility = 'hidden';
			$(document).keypress(
			function(event)
			{
				if (event.which == '13' && Number(document.form.blosta.value)==1)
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
}