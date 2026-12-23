<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
/*  if("2018-09-10">"2018-09-01")
	$sta="true";
else 
	$sta="false";
echo $sta;  */	
$sql="select * from masterdirector";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
$tn1=array(array($fie));	
if($row==0)
{
	echo "incorrect";
}
else 
{
	$x=0;
		while($r1=mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r1[$j];	
			}
			$x=$x+1;
		}	
}
$tn1=json_encode($tn);
 for($i=0;$i<$row;$i++)
	{
		for($j=0;$j<$fie;$j++)
		{
			//echo $tn[$i][$j];
			//echo'<br>';
		}
		//echo'<br>';
		//echo'<br>';
		} 
mysqli_close($con);
?>
<html>
<head>
<style type="text/css">
@font-face
{
	font-family:'kanfont';
	src:url('C:\Windows\Fonts\NUDI00.TTF');
}
.lang
{
	font-family:'kanfont';
}
</style>
</head>
<body>
<br><br><br>
<center>
<input type="text" class="lang" /></center>
</body>
</html>