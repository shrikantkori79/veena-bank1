<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//fetching the Head names from Masterhead table
/*
0.Share
1.Deposit
2.Loan
3.Cash in hand
4.Net Profit
5.Net Loss
6.Old Profit
7.Old Loss
8.Closing Balance
9.Balance With Other Bank
10.Loan From Other Bank
*/
$sql="select idno,heanameng,heanamkan from masterhead ";
$result=mysqli_query($con,$sql);
if($result)
{
	$row=mysqli_num_rows($result);
	if($row>0)
	{
		while($head=mysqli_fetch_array($result))
		{
			echo $head[1];   //English Name
			echo "||";	
			echo $head[2];   //Kannada Name
			echo "||";			
		}
	}
}				
?>