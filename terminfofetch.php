<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['sort']=="Deposit Number")
	$ordby="accnum";
else if($_GET['sort']=="Deposit Name")
	$ordby="typofterm";
else if($_GET['sort']=="Transaction Amount")
	$ordby="depamo";
else if($_GET['sort']=="Transaction Date")
	$ordby="casdat";
else if($_GET['sort']=="Voucher Number")
	$ordby="cernum";

//$deptyp=1; 		//1 means term Deposite type ,2 means MIS deposite
$witdat="1986-01-01";
$sql="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),accnum,cernum,cusid,gurnam,relwitgur,
nomnam,relwitnom,traby,offer,extintper,depamo,DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,misamo,typofterm,
DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,sbintamo,nar,bracod,
opechenum,clochenum,clovounum,opevounum,joi,casdat,witdat from deposittermnew  where bracod='".$_GET['bracod']."'
and typofterm='".$_GET['deptyp']."' and ((casdat between '".$_GET['stadat']."' and '".$_GET['enddat']."')
 or (witdat between '".$_GET['stadat']."' and '".$_GET['enddat']."'))
order by ".$ordby." ";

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
		while($r=mysqli_fetch_array($result))
		{
			$sql1="select cusid from deposittermnew where typofterm='".$_GET['deptyp']."' and
			bracod='".$_GET['bracod']."' and accnum='".$r[2]."'";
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
					
			}//end of if
		}//end of while
		//fetching kannada name of depotype 
				$sql4="select terdepnamkan from mastertermdeposite where 
				terdepnameng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);
					if($row4==1)
					{
						$r4=mysqli_fetch_array($result4);
						$terkan=$r4[0];
					}
					else if($row4==0)
					$terkan=0;
		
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
			echo $terkan;
		}
		else if($y==0)
		{
			echo 0;
		}	
}

else
{
	$error=mysqli_error($con);
	echo $error;
}
mysqli_close($con);
?>