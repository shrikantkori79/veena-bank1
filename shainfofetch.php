<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['sort']=="Share Number")
	$ordby="shanum";
else if($_GET['sort']=="Share Name")
	$ordby="shanam";
else if($_GET['sort']=="Transaction Amount")
	$ordby="facval";
else if($_GET['sort']=="Transaction Date")
	$ordby="dat";
else if($_GET['sort']=="Voucher Number")
	$ordby="vounum";

$sql="select DATE_FORMAT(dat,'%d %b %Y'),shanam,shanum,debcre,traby,chenum,trato,traaccnum,facval,numofsha,entfee,sercha,mis,nar,idnum,vounum,
creusenam,shafro,shato,bracod from sharetran  where bracod='".$_GET['bracod']."'
and shanam='".$_GET['shatyp']."' and dat between '".$_GET['stadat']."' and 
'".$_GET['enddat']."' order by ".$ordby.",dat,idnum ";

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
	$y=0;//status of Empty(0) notempty(1)
	$z=0;
	$t=0;
		while($r=mysqli_fetch_array($result))
		{
			$sql1="select cusid from newshare where selsha='".$_GET['shatyp']."' and
			bracod='".$_GET['bracod']."' and shanum='".$r[2]."'";
			$result1=mysqli_query($con,$sql1);
			$row1=mysqli_num_rows($result1);
			if($row1==1)
			{
				$r1=mysqli_fetch_array($result1);  //cusid
				if($_GET['selque1']=="Caste Wise")
				{
					$sql2="select cas from customer where cusid='".$r1[0]."' and
					bracod='".$_GET['bracod']."'";
					$result2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($result2);
					if($row2==1)
					{
						$r2=mysqli_fetch_array($result2); 
						if(strcasecmp($r2[0],$_GET['selque2'])==0)
						{
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							$x++;
							$y=1;
						}
					}
				}
				else if($_GET['selque1']=="Priority Wise")
				{
					$sql2="select pri from customer where cusid='".$r1[0]."' and
					bracod='".$_GET['bracod']."'";
					$result2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($result2);
					if($row2==1)
					{
						$r2=mysqli_fetch_array($result2); 
						if(strcasecmp($r2[0],$_GET['selque2'])==0)
						{
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							$x++;
							$y=1;
						}	
					}
				}
				else if($_GET['selque1']=="Place Wise")
				{
					$sql2="select pla from customer where cusid='".$r1[0]."' and
					bracod='".$_GET['bracod']."'";
					$result2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($result2);
					if($row2==1)
					{
						$r2=mysqli_fetch_array($result2); 
						if(strcasecmp($r2[0],$_GET['selque2'])==0)
						{
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							$x++;
							$y=1;
						}	
					}
				}
				else if($_GET['selque1']=="Gender Wise")
				{
					$sql2="select gen from customer where cusid='".$r1[0]."' and
					bracod='".$_GET['bracod']."'";
					$result2=mysqli_query($con,$sql2);
					$row2=mysqli_num_rows($result2);
					if($row2==1)
					{
						$r2=mysqli_fetch_array($result2); 
						if($r2[0]==1)
							$gen="Male";
						else if($r2[0]==2)
							$gen="Female";
						if(strcasecmp($gen,$_GET['selque2'])==0)
						{
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							$x++;
							$y=1;
						}	
					}
				}
				else if($_GET['selque1']=="All")
				{
					for($j=0;$j<$fie;$j++)
					{
						$tn[$x][$j]= $r[$j];	
					}
					$x++;
					$y=1;				
				}
			//fetching customer Name 
				$sql3="select cusnameng,cusnamkan from customer where cusid='".$r1[0]."' and
					bracod='".$_GET['bracod']."'";
					$result3=mysqli_query($con,$sql3);
					$row3=mysqli_num_rows($result3);
					if($row3==1)
					{
						$r3=mysqli_fetch_array($result3);
						$cusnameng[$z]=$r3[0];
						$cusnamkan[$z]=$r3[1];
					}
					$z++;
					
					//fetching kannada name of depotype 
				$sql4="select shanamkan from mastershare where shanameng='".$r[1]."' and
					bracod='".$_GET['bracod']."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);
					if($row4==1)
					{
						$r4=mysqli_fetch_array($result4);
						$sb[$t]=$r4[0];
					}
					else if($row4==0)
					$sb[$t]=0;
					$t++;
			}//end of if
		}//end of while
		if($y==1)
		{
			$tn1=json_encode($tn);
			echo $tn1;
			echo "||";
			$cunaen=json_encode($cusnameng);
			echo $cunaen;
			echo "||";
			$cunaka=json_encode($cusnamkan);
			echo $cunaka;
			echo "||";
			$sbkan=json_encode($sb);
			echo $sbkan;
		}
		else if($y==0)
		{
			echo 0;
			echo "||";
		}	
}

else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>