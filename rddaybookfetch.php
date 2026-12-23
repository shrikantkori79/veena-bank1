<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
if($_GET['sort']=="Deposit Number")
	$ordby="accnum";
else if($_GET['sort']=="Deposit Name")
	$ordby="typofpig";
else if($_GET['sort']=="Transaction Amount")
	$ordby="insamo";
else if($_GET['sort']=="Transaction Date")
	$ordby="depdat";
else if($_GET['sort']=="Voucher Number")
	$ordby="vounum";

$sql="select typofrd,DATE_FORMAT(depdat,'%d %b %Y'),agenum,cusid,accnum,macnam,clodat,cloamo,gurnam,nomnam,relwitcust,relwitgur,offer,matdat,
intamo,intper,extintper,comper,witusenam,comamo,nar,misc,traby,bracod,cernum,instyp,insamo,matamo,vounum,creusenam,sta,
wittraby,noofins,chenum,idno from depositrdnew  where bracod='".$_GET['bracod']."'
and typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' 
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
	//Fetching day Cashbook
	while($r=mysqli_fetch_array($result))
	{
		$t=0;
		$debit=0;
		$cresum=0;
		
	//fetching Opening balance From Date and To Date
	$sql4="select min(tradat) from rddeposit where 
			accnum='".$r[4]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
	$result4=mysqli_query($con,$sql4);
	$row4=mysqli_num_rows($result4);
	if($result4)
	{
		if($row4==1)
		{
		$r4=mysqli_fetch_array($result4);
		$mintradat=$r4[0];
		}
	}
if($_GET['stadat']==$_GET['enddat'])
{
	if($_GET['stadat']>$mintradat)
	$stadat=$mintradat;
	$stadat=$_GET['stadat'];
	$enddat=$_GET['stadat'];
}
else if($_GET['stadat']<$_GET['enddat'])
{
	 if($_GET['stadat']<$mintradat)
	$mintradat=$_GET['stadat']; 
	$stadat=$_GET['stadat'];
	$enddat=$_GET['enddat'];
}
//checking
$mindat[$x]=$mintradat;
$stdt[$x]=$stadat;
$endt[$x]=$enddat;
			//Fetching Opening Balance
	        $cresum1=0;
			$sql5="SELECT sum(credit) from rddeposit where 
			 tradat>='".$mintradat."' and tradat<'".$stadat."' and 
			 accnum='".$r[4]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."'";
			$result5=mysqli_query($con,$sql5);
			$row5=mysqli_num_rows($result5);
			if($row5>0)
			{
				while($r5=mysqli_fetch_array($result5))
				{
					$cresum1=$cresum1+$r5[0];
				}
			}
			
			$ob[$x]=$cresum1; //Opening Balance
		
		
		///////////////
		for($i=$_GET['staday'];$i<=$_GET['endday'];$i++)
		{
			$date=$_GET['endyea'].'-'.($_GET['stamon']+1).'-'.$i;
			$sql1="select sum(credit) from rddeposit where 
			accnum='".$r[4]."' and bracod='".$_GET['bracod']."' and 
			typofrd='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' 
			and tradat='".$date."'";
			$result1=mysqli_query($con,$sql1);
			$row1=mysqli_num_rows($result1);
			if($row1>0)
			{
				$r1=mysqli_fetch_array($result1);
				if($r1[0]==null)
					$credit[$x][$t]=0;
				else
					$credit[$x][$t]=$r1[0];
				
				$cresum=$cresum+$credit[$x][$t];
				$t++;
			}			
		}
		$creditsum[$x]=$cresum;
		$clodat="1986-01-01";
		$sql2="select DATE_FORMAT(clodat,'%d %b %Y'),cloamo from depositrdnew where  accnum='".$r[4]."' 
		and bracod='".$_GET['bracod']."' and typofrd='".$_GET['deptyp']."' 
		and agenum='".$_GET['agenum']."' and clodat<>'".$clodat."'";
		$result2=mysqli_query($con,$sql2);
			$row2=mysqli_num_rows($result2);
			if($row2==1)
			{
				$r2=mysqli_fetch_array($result2);
				$clodat=$r2[0];
				$cloamo=$r2[1];
			}
			else if($row2==0)
			{
				$clodat=0;
				$cloamo=0;
			}
			//Getting the total debit amt
			$debamo[$x]=$cloamo;
			$cldate[$x]=$clodat;
			if(($ob[$x]+$creditsum[$x])>=$debamo[$x])
			$cb[$x]=$ob[$x]+$creditsum[$x]-$debamo[$x];
			else 
				$cb[$x]=0;
			//fetching customer Name 
				$sql6="select cusnameng,cusnamkan from customer where 
				cusid='".$r[3]."' and bracod='".$_GET['bracod']."'";
					$result6=mysqli_query($con,$sql6);
					$row6=mysqli_num_rows($result6);
					if($row6>0)
					{
						$r6=mysqli_fetch_array($result6);
						$cusnameng[$x]=$r6[0];
						$cusnamkan[$x]=$r6[1];
					}
					else
					{
						$cusnameng[$x]=0;
						$cusnamkan[$x]=0;
					}

			$accnum[$x]=$r[4];
			$x++;
	}//End of while
	
	//fetching Kannada name of RD Type 
				$sql7="select rddepkan from masterrd where 
				rddepeng='".$_GET['deptyp']."' and
					bracod='".$_GET['bracod']."'";
					$result7=mysqli_query($con,$sql7);
					$row7=mysqli_num_rows($result7);
					if($row7==1)
					{
						$r7=mysqli_fetch_array($result7);
						$rdkan=$r7[0];
					}
					else if($row7==0)
					$rdkan=0;
	
	//fetching Kannada Name of Agent name
	$sql8="select agenamkan from createrdagent where 
				rddep='".$_GET['deptyp']."' and agenum='".$_GET['agenum']."' and
					bracod='".$_GET['bracod']."'";
					$result8=mysqli_query($con,$sql8);
					$row8=mysqli_num_rows($result8);
					if($row8==1)
					{
						$r8=mysqli_fetch_array($result8);
						$agekan=$r8[0];
					}
					else if($row8==0)
					$agekan=0;
		//Sending Data		
	echo(json_encode($accnum)); //0.Acc num
	echo "||";
	echo(json_encode($ob)); //1.opening balance
	echo "||";
	$cre=json_encode($credit);//2.Day wise Credit Amount
			echo $cre;
			echo "||";
	echo(json_encode($creditsum)); //3.Total Jama
	echo "||";
	echo(json_encode($cldate)); //4.Close Date
	echo "||";
	echo(json_encode($debamo)); //5.Total Close Amount
	echo "||";
	echo(json_encode($cb)); //6.Current balance
	echo "||";
	echo(json_encode($cusnameng)); //7.Cus name eng
	echo "||";
	echo(json_encode($cusnamkan)); //8.cusnam kan
	echo "||";
	echo $rdkan;					//9.RD kan name
	echo "||";
	echo $agekan;					//10.age kan name
					
}//end of Else if
else if($x==0)
{
	echo 0;
}
else
{
	 $error=mysqli_error($con);
	echo $error; 
}
mysqli_close($con);
?>