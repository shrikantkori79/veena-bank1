<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select * from rddeposit where typofrd='".$_GET['typofrddep']."'
and agenum='".$_GET['rdagenum']."' and bracod='".$_SESSION['branchcode']."' 
and tradat<='".$_GET['agecomdat']."' order by tradat,idnum";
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
			$tn[$x][1]= $r1["typofrd"];//1.rdtype	
			$tn[$x][2]= $r1["accnum"];//2.accnum
			$tn[$x][3]= $r1["cernum"];//3.cernum	
			$tn[$x][4]= $r1["vounum"];	//4.vounum	
			$tn[$x][5]= $r1["bracod"];//5.bracod
			$tn[$x][6]= $r1["nar"];	//6.nar
			$tn[$x][7]= $r1["credit"];	//7.credit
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