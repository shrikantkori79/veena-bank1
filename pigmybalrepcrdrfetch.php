<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$s=0;
$t=0;
//$clodat="1986-01-01";
//Fetching Pigmy acc Numbers from pigmyaccountposting table
$sql="select accnum,cusid from depositpigmynew where bracod='".$_GET['bracod']."'
and typofpig='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' order by accnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);

if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
	
$mintradat="1986-01-01";
$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$froval=$_GET['depamolimfro'];
$toval=$_GET['depamolimto'];

			//Fetching Opening Balance
			$ob=0;
	        $cresum=0;
			$debsum=0;
			$debit=0; //cresum
			$sql2="SELECT sum(credit),sum(debit) from pigmyaccountposting where 
			 tradat>='".$mintradat."' and tradat<'".$stadat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofpig='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($result2))
				{
					$cresum=$cresum+$r2[0];
					$debsum=$debsum+$r2[1];
				}
			}
			$ob=$cresum-$debsum; //Opening Balance
       
			//Fetching Current Balance
			$datbetbal=0;
	        $cresum1=0;
			$cb=0;
			$debsum1=0;
			$sql3="SELECT sum(credit),sum(debit) from pigmyaccountposting where 
			 tradat between  '".$stadat."' and '".$enddat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofpig='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3>0)
			{
				while($r3=mysqli_fetch_array($result3))
				{
					$cresum1=$cresum1+$r3[0];
					$debsum1=$debsum1+$r3[1];
				}
			}
			$datbetbal=$cresum1-$debsum1; //Date Between Balance
			$cb=$ob+$datbetbal; //current balance
			
			
			
if($cb>=$froval && $cb<=$toval)	
{	
//Fetching Customer name
				$sql9="select cusnameng,cusnamkan from customer where 
				cusid='".$r[1]."' and bracod='".$_GET['bracod']."'";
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
			//Sending Data
			$tn[$x][0]= $r[0]; //Account number
			$tn[$x][1]= $ob; //Opening Balance
			$tn[$x][2]=$cresum1; //Credit
			$tn[$x][3]=$debsum1; //Debit
			$tn[$x][4]=$cb;  //Current Balance
			$tn[$x][5]=$cusnameng;  //cuseng
			$tn[$x][6]=$cusnamkan;  //cuskan
			$tn[$x][7]=$r[1];  //cusid
			/*  $tn[$x][7]=$mintradat;  //cuseng
			$tn[$x][8]=$stadat;  //cuskan
			$tn[$x][9]=$enddat;  //cuseng  */
			$x++;
}
		
		}	//end of while
		if($x>0)
		{
			$tralis=json_encode($tn);
			echo $tralis;
			echo "||";
			//fetching pigmy Kannada Name
		$sql7="select pigdepkan from masterpigmy where 
				pigdepeng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result7=mysqli_query($con,$sql7);
					$row7=mysqli_num_rows($result7);
					if($row7==1)
					{
						$r7=mysqli_fetch_array($result7);
						$pigkan=$r7[0];
						echo $pigkan;
						$t=1;
					}
					else if($row7==0)
					$pigkan=0;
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