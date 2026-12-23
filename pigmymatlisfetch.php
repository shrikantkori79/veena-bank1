<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//Fetching acc Numbers from depositfigmynew table

$clodat="1986-01-01";
$sql="select typofpig,DATE_FORMAT(depdat,'%d %b %Y'),agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,relwitgur,nomnam,
relwitcus,offer,DATE_FORMAT(matdat,'%d %b %Y'),intamo,comper,comamo,misc,intper,extintper,witusenam,nar,vounum,traby,bracod,
creusenam,chenum,trato,traaccnum,matdat from 
depositpigmynew where bracod='".$_GET['bracod']."' and typofpig='".$_GET['deptyp']."'  and clodat='".$clodat."' 
and agenum='".$_GET['agenum']."' order by accnum";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
$fie=mysqli_num_fields($result);
$tn=array(array($fie));	

if($result)
{
	if($row>0)
	{
		$x=0;
		while($r=mysqli_fetch_array($result))
		{
			//Fetching Maturity list
			//if($r[13]<=date("Y-m-d"))
			if(($r[29]>=$_GET['stadat']) && ($r[29]<=$_GET['enddat']))
			{
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							
			//Fetching Customer name
				//$r8=mysqli_fetch_array($result8);  //cusid
				$sql9="select cusnameng,cusnamkan,addr1,addr2,addr3,kanaddr1,
				kanaddr2,kanaddr3 from customer where 
				cusid='".$r[3]."' and bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9>0)
					{
						$r9=mysqli_fetch_array($result9);
						$cusnameng[$x]=$r9[0];
						$cusnamkan[$x]=$r9[1];
						$addr1[$x]=$r9[2];
						$addr2[$x]=$r9[3];
						$addr3[$x]=$r9[4];
						$kanaddr1[$x]=$r9[5];
						$kanaddr2[$x]=$r9[6];
						$kanaddr3[$x]=$r9[7];
					}
					else
					{
						$cusnameng[$x]=0;
						$cusnamkan[$x]=0;
						$addr1[$x]=0;
						$addr2[$x]=0;
						$addr3[$x]=0;
						$kanaddr1[$x]=0;
						$kanaddr2[$x]=0;
						$kanaddr3[$x]=0;
					}
			$x++;
			}
		}//End of while
		//fetching kannada name of fd dep type 
				$sql4="select pigdepkan from masterpigmy where 
				pigdepeng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);
					if($row4==1)
					{
						$r4=mysqli_fetch_array($result4);
						$pigkan=$r4[0];
					}
					else if($row4==0)
					$pigkan=0;
		if($x>0)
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
			$ad1=json_encode($addr1);
			echo $ad1;
			echo "||";
			$ad2=json_encode($addr2);
			echo $ad2;
			echo "||";
			$ad3=json_encode($addr3);
			echo $ad3;
			echo "||";
			$kad1=json_encode($kanaddr1);
			echo $kad1;
			echo "||";
			$kad2=json_encode($kanaddr2);
			echo $kad2;
			echo "||";
			$kad3=json_encode($kanaddr3);
			echo $kad3;
			echo "||";
			echo $pigkan;
		}
		else 
			echo "no records";
	}
	else
		echo "no transaction";
}		
else
{
	$error=mysqli_error($con);
	echo $error;
} 
mysqli_close($con);
?>