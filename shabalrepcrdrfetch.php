<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$s=0;
$t=0;
//Fetching Share Numbers from sharetran table
//$clodat="1986-01-01";
$sql="select shanum from sharetran where bracod='".$_GET['bracod']."'
and shanam='".$_GET['shatyp']."' group by shanum order by shanum";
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
			$froval=$_GET['shaamolimfro'];
			$toval=$_GET['shaamolimto'];

			//Fetching Opening Balance
			$ob=0;
	        $cresum=0;
			$debcre=1; //cresum
			$sql3="SELECT (facval*numofsha) from sharetran where 
			debcre='".$debcre."' and dat <'".$stadat."' and shanam='".$_GET['shatyp']."' and 
			shanum='".$r[0]."' and 
			bracod='".$_GET['bracod']."'";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3>0)
			{
				while($r3=mysqli_fetch_array($result3))
				{
					$cresum=$cresum+$r3[0];
				}
			}
			
			$debsum=0;
			$debcre=2; //debsum
			$sql4="SELECT (facval*numofsha) from sharetran where 
			debcre='".$debcre."' and dat <'".$stadat."' and shanam='".$_GET['shatyp']."' and 
			shanum='".$r[0]."' and
			bracod='".$_GET['bracod']."'";
			$result4=mysqli_query($con,$sql4);
			$row4=mysqli_num_rows($result4);
			if($row4>0)
			{
				while($r4=mysqli_fetch_array($result4))
				{
					$debsum=$debsum+$r4[0];
				}
			}
			$ob=$cresum-$debsum; //Opening Balance
       
			//Fetching Current Balance
			$datbetbal=0;
	        $cresum1=0;
			$cb=0;
			$debcre=1; //cresum
			$sql5="SELECT (facval*numofsha) from sharetran where 
			debcre='".$debcre."' and dat between '".$stadat."' and 
			'".$enddat."' and shanam='".$_GET['shatyp']."' and 
			shanum='".$r[0]."' and
			bracod='".$_GET['bracod']."'";
			$result5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($result5);
			if($row5>0)
			{
				while($r5=mysqli_fetch_array($result5))
				{
					$cresum1=$cresum1+$r5[0]; //credit
				}
			}
			
			$debsum1=0;
			$debcre=2; //debsum
			$sql6="SELECT (facval*numofsha) from sharetran where 
			debcre='".$debcre."' and dat between '".$stadat."' and 
			'".$enddat."' and shanam='".$_GET['shatyp']."' and shanum='".$r[0]."'
			and 
			bracod='".$_GET['bracod']."'";
			$result6=mysqli_query($con,$sql6);
			$row6=mysqli_num_rows($result6);
			if($row6>0)
			{
				while($r6=mysqli_fetch_array($result6))
				{
					$debsum1=$debsum1+$r6[0];   //debit
				}
			}

			$datbetbal=$cresum1-$debsum1; //Date Between Balance
			$cb=$ob+$datbetbal; //current balance
	
			if($cb>=$froval && $cb<=$toval)	
			{		
				//Fetching Customer name
					$sql8="select cusid,shadat from newshare where selsha='".$_GET['shatyp']."' and
					bracod='".$_GET['bracod']."' and shanum='".$r[0]."'";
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
							$accopendat = $r8[1];
					}
					else
					{
						$cusnameng=0;
						$cusnamkan=0;
					}

					//Sending Data
					$tn[$x][0]= $r[0]; //share number
					$tn[$x][1]= $ob; //Opening Balance
					$tn[$x][2]=$cresum1; //Credit
					$tn[$x][3]=$debsum1; //Debit
					$tn[$x][4]=$cb;  //Current Balance
					$tn[$x][5]=$cusnameng;  //cuseng
					$tn[$x][6]=$cusnamkan;  //cuskan
					$tn[$x][7]=$r8[0];  //Customer ID
					$tn[$x][8]=$accopendat;  //acc open dat
					$x++;
			}
			/* echo "||";
			echo $stadat;
			echo "||";
			echo $enddat;
			echo "||";
			echo $mintradat; */
		}	//end of while
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
			echo "||";
			//fetching share Kannada Name
			$sql7="select shanamkan from mastershare where 
			bracod='".$_GET['bracod']."' and shanameng='".$_GET['shatyp']."'";
			$result7=mysqli_query($con,$sql7);
			$row7=mysqli_num_rows($result7);
			if($row7==0)
				$shakan=0;
			else if($row7==1)
			{
				$r7=mysqli_fetch_array($result7);
				$shakan=$r7[0]; //share Kannada Name
				echo $shakan;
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