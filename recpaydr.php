<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

/////////////////////////////////////Displaying Data///////////////////////
$sql55="select heanameng,totcr from receiptpayment where
	 totcr<>0  order by idnum ";
	$result55=mysqli_query($con,$sql55);
	$row55=mysqli_num_rows($result55);
	$crsum=0;
	if($result55)
	{
		$a=0;
		while($r55=mysqli_fetch_array($result55))
		{				
			$crsum=$crsum+$r55[1];
		}						
	}

	$sql5="select heanameng,heanamkan from receiptpayment group by heanameng order by idnum ";
	$result5=mysqli_query($con,$sql5);
	$row5=mysqli_num_rows($result5);
	if($result5)
	{
		$a=0;
		while($r5=mysqli_fetch_array($result5))
		{	
			$sql6="select sum(totdr) from receiptpayment where heanameng='".$r5[0]."' ";
			$result6=mysqli_query($con,$sql6);	
			$r6=mysqli_fetch_array($result6);				
			if($r6[0]!=0)
			{
				$rec[$a][0]=$r5[0];
				$rec[$a][1]=$r6[0];
				$rec[$a][2]=$r5[1];
				$a++;
			}
		}						
	}
	
if($a>0)
{	
 $rec1=json_encode($rec);
echo $rec1;
echo "||";
echo $crsum;
}
else
	echo "no";
echo "||";
mysqli_close($con);			
?>