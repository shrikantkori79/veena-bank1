<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql1="select * from rdagentcommision where typofrd='".$_GET['typofrddep']."'
and agenum='".$_GET['rdagenum']."' and bracod='".$_SESSION['branchcode']."' 
and tradat<='".$_GET['agecomdat']."' order by tradat,idno ";
$result1=mysqli_query($con,$sql1);
$row=mysqli_num_rows($result1);	
if($result1)
{	
  if($row>0)
  {
	$x=0;
		while($r1=mysqli_fetch_array($result1))
		{
			$tn[$x][0]= $r1["tradat"];//0.tradat
			$tn[$x][1]= $r1["vounum"];//1.vounum	
			$tn[$x][2]= $r1["colamo"];//2.colamo	
			$tn[$x][3]= $r1["comamo"];	//3.comamo
			$tn[$x][4]= $r1["colper"]; //4.colper
			$tn[$x][5]= $r1["nar"];	//5.Nar
			$tn[$x][6]= $r1["creusenam"];	//6.create User Name
			$tn[$x][7]= $r1["frodat"];	//7.from date
			$tn[$x][8]= $r1["todat"];	//8.to date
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