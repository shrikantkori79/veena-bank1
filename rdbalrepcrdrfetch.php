<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$s=0;
$t=0;
$clodat="1986-01-01";
//Fetching RD acc Numbers from rddeposit table
$sql="select accnum,cusid from depositrdnew where bracod='".$_GET['bracod']."'
and typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' order by accnum ";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);

if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
	/* //Setting From Date and To Date
	$sql1="select min(tradat) from rddeposit  where 
	bracod='".$_GET['bracod']."' and agenum='".$_GET['agenum']."'
	and typofrd='".$_GET['deptyp']."' and accnum='".$r[0]."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	if($result1)
	{
		if($row1==1)
		{
		$r1=mysqli_fetch_array($result1);
		$mintradat=$r1[0];
		}
	}
if($_GET['stadat']==$_GET['enddat'])
{
	$stadat=$_GET['stadat'];
	if($_GET['stadat']>$mintradat)
	$stadat=$mintradat;
	$enddat=$_GET['stadat'];
}
else if($_GET['stadat']<$_GET['enddat'])
{
	 if($_GET['stadat']<$mintradat)
	$mintradat=$_GET['stadat']; 
	$stadat=$_GET['stadat'];
	$enddat=$_GET['enddat'];
} */
$mintradat="1986-01-01";
//$clodat="1986-01-01";
$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];
$froval=$_GET['depamolimfro'];
$toval=$_GET['depamolimto'];

			//Fetching Opening Balance
			//Fetching Credit 
			$ob=0;
	        $cresum=0;
			$debsum=0; //cresum
			$sql2="SELECT sum(credit) from rddeposit where 
			 tradat>='".$mintradat."' and tradat<'".$stadat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($result2))
				{
					$cresum=$cresum+$r2[0];
				}
			}
			//Fetching Close Amount
			$sql2="SELECT sum(cloamo) from depositrdnew where 
			 clodat>'".$clodat."' and clodat<'".$stadat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($result2))
				{
					$debsum=$debsum+$r2[0];
				}
			}
			
			$ob=$cresum-$debsum; //Opening Balance
       
			//Fetching Current Balance
			$datbetbal=0;
	        $cresum1=0;
			$cb=0;
			$debsum1=0;
			$sql3="SELECT sum(credit) from rddeposit where 
			 tradat between  '".$stadat."' and '".$enddat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result3=mysqli_query($con,$sql3);
			$row3=mysqli_num_rows($result3);
			if($row3>0)
			{
				while($r3=mysqli_fetch_array($result3))
				{
					$cresum1=$cresum1+$r3[0];
				}
			}
			//Fetching Close Amount
			$sql2="SELECT sum(cloamo) from depositrdnew where 
			 clodat between  '".$stadat."' and '".$enddat."' and 
			 accnum='".$r[0]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2>0)
			{
				while($r2=mysqli_fetch_array($result2))
				{
					$debsum1=$debsum1+$r2[0];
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
			//$tn[$x][3]=$debsum1; //Debit
			$tn[$x][3]=$cb;  //Current Balance
			$tn[$x][4]=$cusnameng;  //cuseng
			$tn[$x][5]=$cusnamkan;  //cuskan
			$tn[$x][6]=$debsum1; //Debit
			$tn[$x][7]=$r[1]; //Cusid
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
		$sql7="select rddepkan from masterrd where 
				rddepeng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result7=mysqli_query($con,$sql7);
					$row7=mysqli_num_rows($result7);
					if($row7==1)
					{
						$r7=mysqli_fetch_array($result7);
						$rdkan=$r7[0];
						echo $rdkan;
						$t=1;
					}
					else if($row7==0)
					$rdkan=0;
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