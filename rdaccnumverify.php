<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql1="select accnum from depositrdnew where typofrd='".$_GET['typofdep']."'
and bracod='".$_SESSION['branchcode']."' and agenum='".$_GET['agenum']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);
if($result1)
{
	while($array1 = mysqli_fetch_array($result1))
	{
		if(strcasecmp($array1[0],$_GET['anum'])==0)
		{
			//echo "match";
			$sql2="select cusid from depositrdnew where typofrd='".$_GET['typofdep']."'
			and bracod='".$_SESSION['branchcode']."' and agenum='".$_GET['agenum']."' and accnum='".$_GET['anum']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				$array2 = mysqli_fetch_array($result2);
				echo $array2[0]; //Cusid
				echo "||";
			}
			else
			{				
				echo 0; //Cusid
				echo "||";
			}
				$sql3="select cusnameng from customer where cusid='".$array2[0]."' and bracod='".$_SESSION['branchcode']."'";
				$result3=mysqli_query($con,$sql3);
				$row3=mysqli_num_rows($result3);
				if($row3>0)
			{
				$array3 = mysqli_fetch_array($result3);
				echo $array3[0]; //Cusnam
				echo "||";
			}
			else
			{				
				echo 0; //Cusnam
				echo "||";
			}
				
			break;
		}
	}
}
mysqli_close($con);
?>