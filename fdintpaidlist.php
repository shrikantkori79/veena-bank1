<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}

$stadat=$_GET['stadat'];
$enddat=$_GET['enddat'];

			//Fetching Interst Paid
			$sql1="select typoffd,accnum,cernum,DATE_FORMAT(prodat,'%d %b %Y'),proamo,intamo,oldamo,idnum,creusenam,bracod from fdprovision 
			where  bracod='".$_GET['bracod']."' and prodat between '".$stadat."' and '".$enddat."' and 
			typoffd='".$_GET['deptyp']."' and intamo>0 order by accnum,cernum";
			$result1=mysqli_query($con,$sql1);
			$fie=mysqli_num_fields($result1);
			$tn=array(array($fie));	
			if($result1)
			{
				$x=0;
				while($r1=mysqli_fetch_array($result1))
				{
					for($j=0;$j<$fie;$j++)
					{
						$tn[$x][$j]= $r1[$j];	
					}
			//Fetching Customer name
			$sql8="select cusid from depositfdnew where typoffd=
			'".$_GET['deptyp']."' and bracod='".$_GET['bracod']."' and 
			accnum='".$r1[1]."'";
			$result8=mysqli_query($con,$sql8);
			$row8=mysqli_num_rows($result8);
			if($row8>0)
			{
				$r8=mysqli_fetch_array($result8);  //cusid
				$sql9="select cusnameng,cusnamkan from customer where 
				cusid='".$r8[0]."' and bracod='".$_GET['bracod']."'";
					$result9=mysqli_query($con,$sql9);
					$row9=mysqli_num_rows($result9);
					if($row9>0)
					{
						$r9=mysqli_fetch_array($result9);
						$cusnameng[$x]=$r9[0];
						$cusnamkan[$x]=$r9[1];
					}
					else
					{
						$cusnameng[$x]=0;
						$cusnamkan[$x]=0;
					}
			}
			$x++;
			}//End of while
		//end of if Condn check
		//fetching kannada name of fdtype 
				$sql4="select fixdepnamkan from masterfd where 
				fixdepnameng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result4=mysqli_query($con,$sql4);
					$row4=mysqli_num_rows($result4);
					if($row4==1)
					{
						$r4=mysqli_fetch_array($result4);
						$fdkan=$r4[0];
					}
					else if($row4==0)
					$fdkan=0;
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
			echo $fdkan;
		}
		else 
			echo "no records";
	}
	else
		echo "no transaction";
 
mysqli_close($con);
?>