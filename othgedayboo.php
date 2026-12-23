<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
//Clearing the report_others table
$sql2="delete from report_others";
$result2=mysqli_query($con,$sql2);

$sql="select heanameng,subnameng,accnameng,deb,cre,traby,nar,casdat,idnum,vounum,chenum,creusenam,bracod from 
otherstransaction  where bracod='".$_GET['bracod']."' and  casdat between '".$_GET['stadat']."' and '".$_GET['enddat']."' 
order by casdat,idnum";

$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	
if($row==0)
{
	echo "incorrect";
}
else if($row>0)
{
	$x=0;
	$debcon=0;
	$oldcrdr=0;
	$crecon=0;
	$newcrdr=0;
		while($r=mysqli_fetch_array($result))
		{
			//Fetching th kannada name for subhead
			$sql2="select subnamkan from createothersubhead where subnameng='".$r[1]."' and selheanameng='".$r[0]."'";
			$result2=mysqli_query($con,$sql2);
			$r2=mysqli_fetch_array($result2);
			
			//Fetching th kannada name for Account
			$sql3="select accnamkan from createotheraccount where accnameng='".$r[2]."' and selheanameng='".$r[0]."'
			and selsubnameng='".$r[1]."'";
			$result3=mysqli_query($con,$sql3);
			$r3=mysqli_fetch_array($result3);
			
			$sql1="insert into report_others(heanam,subnam,accnam,deb,cre,nar,casdat,vounum,chenum,creusenam,debcon,
			oldcrdr,crecon,newcrdr,subnamkan,accnamkan)
			values('".$r[0]."','".$r[1]."','".$r[2]."','".$r[3]."','".$r[4]."','".$r[6]."','".$r[7]."','".$r[9]."',
			'".$r[10]."','".$r[11]."','".$debcon."','".$oldcrdr."','".$crecon."','".$newcrdr."','".$r2[0]."','".$r3[0]."')";
			$result1=mysqli_query($con,$sql1);
			if($result1)
			$x=1;
		}//end of while	
		if($x==1)
			echo "inserted";		
}
else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>