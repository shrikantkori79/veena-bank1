<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$sql="select typofrd,accnum,cernum,DATE_FORMAT(tradat,'%d %b %Y'),idnum,credit,DATE_FORMAT(enddat,'%d %b %Y'),nar,vounum,
creusenam,agenum,bracod,traby,chenum from rddeposit 
where typofrd='".$_GET['depnam']."' and bracod='".$_GET['bracod']."' and agenum='".$_GET['agenum']."' and
 tradat between '".$stadat."' and '".$enddat."' order by accnum,tradat,idnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);	
if($result)
{
	if($row==0)
	{
		echo 0;
		echo "||";
	}
	else if($row>0)
	{ 
		$x=0;
		while($array = mysqli_fetch_array($result))
		{
			for($j=0;$j<$fie;$j++)
			{
				$tn[$x][$j]= $array[$j];	
			}
			$x++;
		}
		$tn1=json_encode($tn);
		echo $tn1;
		echo "||";
	}
}

$sql1="select typofrd,depdat,agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,nomnam,relwitcust,relwitgur,offer,matdat,
intamo,intper,extintper,comper,witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,sta,
wittraby,noofins,chenum,idno from depositrdnew where typofrd='".$_GET['depnam']."'
 and bracod='".$_GET['bracod']."' and agenum='".$_GET['agenum']."' and
 clodat between '".$stadat."' and '".$enddat."' ";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
$fie1=mysqli_num_fields($result1);	
if($result1)
{
	if($row1==0)
	{
		echo 0;
		echo "||";
	}
	else if($row1>0)
	{ 
		$x1=0;
		while($array1 = mysqli_fetch_array($result1))
		{
			for($j=0;$j<$fie1;$j++)
			{
				$tn11[$x1][$j]= $array1[$j];	
			}
			$x1++;
		}
		$tn2=json_encode($tn11);
		echo $tn2;
		echo "||";
	}
}  
mysqli_close($con);
?>