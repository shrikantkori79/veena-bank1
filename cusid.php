<?php
$sql12="select cusid from customer where bracod='".$_SESSION["branchcode"]."' order by cusid";
$result12=mysqli_query($con,$sql12);
$row=mysqli_num_rows($result12);
if($result12)
{
	echo '<select name="cusid" id="cusid" onchange="printcusnam(this.value)" required style="height:30;width:70" >';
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