<tr>
<td><font color="red">*</font><font color="white">Start Date</font> <br>
<input type="date" name="stadat" value="<?php echo $_SESSION["logdate"];?>"
onchange="document.form.enddat.value=this.value;" style="width:180px" required></td>
<td><font color="red">*</font><font color="white">End Date</font> <br>
<input type="date" name="enddat" id="enddat" style="width:180px" value="<?php echo $_SESSION["logdate"];?>" 
onfocusout="checkdate()" required></td>

<td>
<?php
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
echo '<font color="red">*</font><font color="white">Branch Code</font><br>
<select name="bracod"  id="bracod" onchange="printbranam(this.value)" style="height:30;width:170"/>';
echo '<option></option>';
echo '<option value=-1>Consolidate</option>';
$status=1; //Exist Branch Select
$sql1="select bracod from branchmaster where sta='".$status."' order by bracod";
$sql2="select branameng from branchmaster where sta='".$status."' order by branameng";

$res1=mysqli_query($con,$sql1);
$res2=mysqli_query($con,$sql2);

if($res1)
{
	while($rec1=mysqli_fetch_array($res1))
	{
		echo '<option>'.$rec1[0].'</option>';	
	}
	echo '</select>';
}

echo '</td>
<td>
<font color="red">*</font><font color="white">Branch Name</font><br>
<select name="branam" id="branam" onchange="printbracod(this.value)" style="height:30;width:300"/>';
echo '<option></option>'; 
echo '<option value=-1>Consolidate</option>';
if($res2)
{
	while($rec2=mysqli_fetch_array($res2))
	{
		echo '<option>'.$rec2[0].'</option>';	
	}
	echo '</select>';
}
?>
</td>
<td rowspan=2>
	<center>
<img id="loaimg" style="margin-left:40%;" />
</td>
</tr>
