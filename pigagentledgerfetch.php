<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select * from pigmyaccountposting where typofpig='".$_GET['typofpig']."'
and agenum='".$_GET['agenum']."' and bracod='".$_SESSION['branchcode']."' 
and tradat<='".$_GET['comdat']."' and credit<>0 order by tradat,idnum";
$result1=mysqli_query($con,$sql1);	
$row=mysqli_num_rows($result1);
if($result1)
{	
if($row>0)
  {
	$x=0;
		while($r1=mysqli_fetch_assoc($result1))
		{
			$tn[$x][0]= $r1["tradat"];//0.tradat
			$tn[$x][1]= $r1["typofpig"];//1.pigtype	
			$tn[$x][2]= $r1["accnum"];//2.accnum	
			$tn[$x][3]= $r1["vounum"];	//3.vounum
			$tn[$x][4]= $r1["credit"];	//4.credit
			$tn[$x][5]= $r1["creusenam"];	//5.Creusnam
			$x=$x+1;
		}
		$tn1=json_encode($tn);
		echo $tn1;
		}
  else 
	  echo "no data";	
}
else
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>