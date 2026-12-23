<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sta=$_GET['sta'];

$where="subnameng='".$_GET['subnam']."'
and heanameng='".$_GET['heanam']."' and bracod='".$_SESSION['branchcode']."'";
if($sta==1){
	$year=(int)date('Y');
	if((int)date('n')<4)
		$year--;
	$nextyear=$year+1;
	$where.=" and casdat >= '".$year."-04-01' and casdat < '".$nextyear."-04-01'";
}
$sql1="select casdat,heanameng,subnameng,incom,expence,nar from incomeexpense where ".$where." order by casdat,idnum";

$result1=mysqli_query($con,$sql1);
$fie=mysqli_num_fields($result1);
$row=mysqli_num_rows($result1);
$tn=array(array($fie));	
if($result1)
{	
if($row>0)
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
else
	echo "no";
}
else
{
	$error=mysqli_error($con);
	echo $error;
}  
mysqli_close($con);
?>