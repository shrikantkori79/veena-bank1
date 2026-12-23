<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

//Fetching Share Numbers from sbtra table
//$deptyp=1; 		//1 means term Deposite type ,2 means MIS deposite
$witdat="1986-01-01";
$sql="select DATE_FORMAT(casdat,'%d %b %Y'),DATE_FORMAT(intdat,'%d %b %Y'),accnum,cernum,cusid,gurnam,relwitgur,nomnam,relwitnom,traby,offer,extintper,depamo,
DATE_FORMAT(matdat,'%d %b %Y'),intper,matamo,misamo,typofterm,DATE_FORMAT(witdat,'%d %b %Y'),witamo,wittraby,witintper,witintamo,witusenam,creusenam,deptyp,
sbintamo,nar,bracod,opechenum,clochenum,clovounum,opevounum,joi from deposittermnew where bracod='".$_GET['bracod']."'
and typofterm='".$_GET['deptyp']."'  and witdat='".$witdat."' and matdat>='".$_GET['stadat']."' and 
matdat<='".$_GET['enddat']."' order by accnum,cernum";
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
			//if(($r[13]<=date("Y-m-d")))
							for($j=0;$j<$fie;$j++)
							{
								$tn[$x][$j]= $r[$j];	
							}
							
			//Fetching Customer name
			$sql8="select cusid from deposittermnew where typofterm=
			'".$_GET['deptyp']."' and bracod='".$_GET['bracod']."' and 
			accnum='".$r[2]."'";
			$result8=mysqli_query($con,$sql8);
			$row8=mysqli_num_rows($result8);
			if($row8>0)
			{
				$r8=mysqli_fetch_array($result8);  //cusid
				$sql9="select cusnameng,cusnamkan,addr1,addr2,addr3,kanaddr1,
				kanaddr2,kanaddr3 from customer where 
				cusid='".$r8[0]."' and bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9==1)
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
			}
			$x++;
		}//End of while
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
			echo $terkan;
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