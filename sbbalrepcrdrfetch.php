<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$s=0;
$t=0;
//Fetching SB Numbers from depositsbnew table
//$clodat="1986-01-01";
$sql="select accnum from depositsbnew where bracod='".$_GET['bracod']."'
and typofsb='".$_GET['deptyp']."' order by accnum";
$result=mysqli_query($con,$sql);

$row=mysqli_num_rows($result);
if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$froval=$_GET['depamolimfro'];
$toval=$_GET['depamolimto'];

			//Fetching Opening Balance
			$ob=0;
	        $cresum=0;
			$debsum=0;
			$sql3="SELECT sum(credit),sum(debit) from sbtra where dat <'".$stadat."' and typofsb='".$_GET['deptyp']."' and 
			bracod='".$_GET['bracod']."' and accnum='".$r[0]."'";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3>0)
			{
				$r3=mysqli_fetch_array($result3);
				if($r3[0]!=null)
					$cresum=$r3[0];
				if($r3[1]!=null)
					$debsum=$r3[1];
			}
			$ob=$cresum-$debsum; //Opening Balance
       
			//Fetching Current Balance
			$datbetbal=0;
	        $cresum1=0;
			$debsum1=0;
			$cb=0;
			
			$sql5="SELECT sum(credit),sum(debit) from sbtra where dat between '".$stadat."' and 
			'".$enddat."' and typofsb='".$_GET['deptyp']."' and 
			bracod='".$_GET['bracod']."' and accnum='".$r[0]."'";
			$result5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($result5);
			if($row5>0)
			{
				$r5=mysqli_fetch_array($result5);
				if($r5[0]!=null)
					$cresum1=$r5[0];
				if($r5[1]!=null)
					$debsum1=$r5[1];
			}
			
			$datbetbal=$cresum1-$debsum1; //Date Between Balance
			$cb=$ob+$datbetbal; //current balance
			
if($cb>=$froval && $cb<=$toval)	
{	
//Fetching Customer name
			$sql8="select cusid from depositsbnew where typofsb='".$_GET['deptyp']."' and
			bracod='".$_GET['bracod']."' and accnum='".$r[0]."'";
			$result8=mysqli_query($con,$sql8);
			$row8=mysqli_num_rows($result8);
			if($row8>0)
			{
				$r8=mysqli_fetch_array($result8);  //cusid
				$sql9="select cusnameng,cusnamkan from customer where cusid='".$r8[0]."' and
					bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9>0)
					{
						$r9=mysqli_fetch_array($result9);
						$cusnameng=$r9[0];
						$cusnamkan=$r9[1];
					}
					else
					{
						$cusnameng=0;
						$cusnamkan=0;
					}
			}
			else
			{
				$cusnameng=0;
						$cusnamkan=0;
			}
			
			//Sending Data
			$tn[$x][0]= $r[0]; //Account number
			$tn[$x][1]= $ob; //Opening Balance
			$tn[$x][2]=$cresum1; //Credit
			$tn[$x][3]=$debsum1; //Debit
			$tn[$x][4]=$cb;  //Current Balance
			$tn[$x][5]=$cusnameng;  //cuseng
			$tn[$x][6]=$cusnamkan;  //cuskan
			$tn[$x][7]=$r8[0];  //cus ID
			$x++;
}

		}	//end of while
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
			echo "||";
			//fetching SB Kannada Name
		$sql7="select deptypkan from mastersb where deptypeng='".$_GET['deptyp']."' 
		and bracod='".$_GET['bracod']."'";
			$result7=mysqli_query($con,$sql7);
			$row7=mysqli_num_rows($result7);
			if($row7==0)
				$sbkan=0;
			else if($row7==1)
			{
				$r7=mysqli_fetch_array($result7);
				$sbkan=$r7[0]; //SB Kannada Name
				echo $sbkan;
				$t=1;
			}
		}
		else 
		{
			echo "No Records";
			echo "||";
		}
		$t=1;
		
	}	//End of If
	else
		echo "no transaction";
}	//End of If result

if($t==0 && $s==0)
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>