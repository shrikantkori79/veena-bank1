<html>
<head>
<style>
#myUL
{
	display:none;
}
</style>
</head>

<input type="text" name="loanam" id="loanam" onmouseover="displayname(this.value)" 
onfocusout="printaccno(this.value)" required onkeyup="myFunction()" placeholder="Search for names.." 
	title="Type in a name" size="38" autocomplete="off">
<?php
	//include 'connection.php';
	$sql13="select cusnameng from customer where bracod='".$_SESSION['branchcode']."' order by cusnameng";
	$result13=mysqli_query($con,$sql13);
	$row=mysqli_num_rows($result13);
	if($result13)
	{
		echo '<ol id="myUL" style="background:#F0F0F0">';
		//echo'<option></option>';
		if($row>0)
		{
				while($res13=mysqli_fetch_array($result13))
				{
					echo" <li><a href='#' onclick='display(this)' style='color:black' 
					onfocusout='undis()'>".$res13[0]."</a></li>";
				}
				echo'</ol>';
		}
	}
?>
<br>
<input type="text" name="cusid" id="cusid" size="10" readonly placeholder="Customer ID"><br>
<font color="white">DCC Bank Acc.No:</font> &nbsp;
<input type="text" name="dccaccnum" id="dccaccnum" size="14" readonly >
<script>
function myFunction() 
{
    var input, filter, ul, li, a, i, txtValue;
    input = document.getElementById("loanam");
    filter = input.value.toUpperCase();
    ul = document.getElementById("myUL");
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
		document.getElementById("myUL").style.display="block";
	else
		document.getElementById("myUL").style.display="none";
}
function display(onclickval)
{
	var txtValue = onclickval.textContent || onclickval.innerText;
	document.getElementById('loanam').value=txtValue;
	document.getElementById('loanam').focus();
}
function undis()
{
	if(document.getElementById("loanum").value)
	document.getElementById("myUL").style.display="none";
}
</script>
</html>