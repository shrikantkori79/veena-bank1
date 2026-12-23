<html>
<head>
<style>
#myUL1
{
	display:none;
}
</style>
<script>
function printguanam(cusid)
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
							document.getElementById('guanam').value=data[0];
					   }
						else
						{
							//alert("No Such Id exist");
							document.getElementById('guaid').value="";
						}
					}
				}
				xmlhttp.send(null);
			}
}
function printguaid(cusnam)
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
							document.getElementById('guaid').value=data[0];
					   }
						else
						{
							//alert("No Such Customer exist");
							document.getElementById('guaid').value="";
						}
					}
				}
				xmlhttp.send(null);
			}
}
function displayguanam(name)
{
	document.getElementById('guanam').setAttribute('title',name);
}
</script>
</head>
<div id="gua">
<font color="red">*</font>Gaurdian.Id /Name &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
&nbsp; &nbsp; &nbsp; &nbsp; 
<font color="red">*</font>Relation With Cus<br>
<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select name="guaid" id="guaid" onchange="printguanam(this.value)"  style="height:30;width:90" >';
	echo'<option></option>';
	if ($row>0)
   {
		while($res12=mysqli_fetch_array($result12))
		{
			echo'<option>'.$res12[0].'</option>';
		}
		echo'</select>';
   }
}
?>
<input type="text" name="guanam" id="guanam" onmouseover="displayguanam(this.value)" onfocusout="printguaid(this.value)" 
onkeyup="myFunction1()" placeholder="Search for names.." title="Type in a name" size="30" autocomplete="off">
<?php
//include 'connection.php';
$branchcode=$_SESSION['branchcode'];
$sql13="select cusnameng from customer where bracod='".$branchcode."' order by cusnameng";
$result13=mysqli_query($con,$sql13);
$row=mysqli_num_rows($result13);
if($result13)
{
	echo '<ol id="myUL1" style="background:#F0F0F0">';
	//echo'<option></option>';
	if($row>0)
   {
		while($res13=mysqli_fetch_array($result13))
		{
			echo" <li><a href='#' onclick='display1(this)' style='color:black' onfocusout='undis1()'>".$res13[0]."</a></li>";
		}
		echo'</ol>';
   }
}
?>&nbsp; &nbsp;
<input type="text" name="relwitgau" id="relwitgau" size="13"  >
<script>
function myFunction1() 
{
    var input, filter, ul, li, a, i, txtValue;
    input = document.getElementById("guanam");
    filter = input.value.toUpperCase();
    ul = document.getElementById("myUL1");
    li = ul.getElementsByTagName("li");
    for (i = 0; i < li.length; i++) 
	{
        a = li[i].getElementsByTagName("a")[0];
        txtValue = a.textContent || a.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1)
		{
            li[i].style.display = "";
        }
		else 
		{
            li[i].style.display = "none";
        }
    }
	if(input.value)
		document.getElementById("myUL1").style.display="block";
	else
		document.getElementById("myUL1").style.display="none";
}
function display1(onclickval)
{
	var txtValue = onclickval.textContent || onclickval.innerText;
	document.getElementById('guanam').value=txtValue;
	document.getElementById('guanam').focus();
}
function undis1()
{
	if(document.getElementById("guaid").value)
	document.getElementById("myUL1").style.display="none";
}
</script>
</html>