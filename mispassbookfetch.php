<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select casdat,cernum,traamo,nar,bracod,enddat from mistransaction
where typofterm='".$_GET['typofterdep']."' and
accnum='".$_GET['accnum']."' and bracod='".$_SESSION['branchcode']."'
and traamo>0 order by cernum,casdat,idno";
$result1=mysqli_query($con,$sql1);
$fie=mysqli_num_fields($result1);
$row=mysqli_num_rows($result1);
$tn=array(array($fie));	
if($result1)
{	
  if($row==0)
	  echo "no row";
  else
  {
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $r1[$j];	
			}
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
  }
}
else
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>