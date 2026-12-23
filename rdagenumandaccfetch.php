<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$clodat="1986-01-01";
$sql1="select agenum from createrdagent where agenameng='".$_GET['agenam']."'
and bracod='".$_SESSION["branchcode"]."' and clodat='".$clodat."' and rddep=
'".$_GET['typofrddep']."'";
$result1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($result1);	
if($result1)
{
	if($row1==1)
	{
		$array1 = mysqli_fetch_array($result1);
		echo  $array1[0];
		echo "||";
		
		//$clodat="1986-01-01";
		//Fetching Account Numbers and Account Holder Name of RD
		$sql="select accnum,cusid from depositrdnew where typofrd='".$_GET['typofrddep']."'
		and bracod='".$_SESSION['branchcode']."' 
		and agenum='".$array1[0]."' group by accnum order by accnum";

		$result=mysqli_query($con,$sql);
		$row2=mysqli_num_rows($result);	
		if($result)
		{
			while($array = mysqli_fetch_array($result))
			{
				/* $sql1="select cusnameng from customer where cusid='".$array[1]."' and
				bracod='".$_SESSION['branchcode']."'";
				$result1=mysqli_query($con,$sql1);
				$row2=mysqli_num_rows($result1);
				if($result1)
				{
					if($row2==1)
					{
						$arr=mysqli_fetch_array($result1);
						//Customer Name
						echo $arr[0];
						echo "||";
					}		
				} */
				//Account Number
				echo  $array[0];
				echo "||";
			}
		}
	}
}
else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?> 