<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}	
$sql="select cusnameng from customer where cusid='".$_GET['cusid']."' and 
bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);	
if($result)
{
	if($row==1)
	{
		$array = mysqli_fetch_array($result);
		echo  $array[0];
		echo "||";  //0.cusnameng
	}
}
if($_GET['typofdep']==1) //TD
{
	$sql2="select loaondep,intonloa,panint from mastertermdeposite where 
	terdepnameng='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($result2);
	if($result2)
	{
		if($row2==1)
		{
			$r2=mysqli_fetch_array($result2);
			echo $r2[0];  //1.loa% on Deposit
			echo "||";
			echo $r2[1];  //2.Int%
			echo "||";
			echo $r2[2];  //3.pan int%
			echo "||";
		}
	}
	$witdat="1986-01-01";
	$sql1="select intper,accnum,cernum,depamo,casdat,matamo,matdat from deposittermnew where 
	cusid='".$_GET['cusid']."' and typofterm='".$_GET['typofloa']."' and 
	bracod='".$_SESSION['branchcode']."' and witdat='".$witdat."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	$fie=mysqli_num_fields($result1);
	$tn=array(array($fie));		
	if($result1)
	{
		if($row1==0)
			echo "null";
		else
		{
			$x=0;
			$intarr=0;
			
			while($r1=mysqli_fetch_array($result1))
			{
				$intarr=$r1[0];
				for($j=0;$j<$fie-1;$j++)
				{
					$i=$j+1;
					$tn[$x][$j]= $r1[$i];	
				}
				
				//Checking the Deposites wether it is already taken loan or not
				$sql44="select loanum from depositloanfledgedetail where typofloa='".$_GET['typofloa']."'
				and accnum='".$r1[1]."' and cernum='".$r1[2]."' and bracod='".$_SESSION['branchcode']."'";
				$result44=mysqli_query($con,$sql44);
				$row44=mysqli_num_rows($result44);
				$loabal=0;
				$color[$x]=0; //no red color
				if($row44>0)
				{
					while($array44 = mysqli_fetch_array($result44))
					{
						$loanum=$array44[0];
						$sql4="select sum(witamt)-sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."' and loanum='".$loanum."' ";
						$result4=mysqli_query($con,$sql4);
						$array4 = mysqli_fetch_array($result4);
						$loabal=$loabal+$array4[0];
					}
					if($loabal>0)
						$color[$x]=1; //red color on
				}
				$x=$x+1;
			}
			echo $intarr;    //4.deposit loan %
			echo "||";
			$tn1=json_encode($tn); //5.Deposit Record
			echo $tn1;
			echo "||";
			$col=json_encode($color); //6. Color Record
			echo $col;
		}
	}
}
else if($_GET['typofdep']==2) //FD
{
	$sql2="select loaondep,intonloa from masterfd where fixdepnameng='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($result2);
	if($result2)
	{
		if($row2==1)
		{
			$r2=mysqli_fetch_array($result2);
			echo $r2[0];
			echo "||";
			echo $r2[1];
			echo "||";
			echo 0;
			echo "||";
		}
	}
	$witdat="1986-01-01";
	$sql1="select intper,accnum,cernum,depamo,casdat,matamo,matdat from depositfdnew where 
	cusid='".$_GET['cusid']."' and typoffd='".$_GET['typofloa']."' and 
	bracod='".$_SESSION['branchcode']."' and witdat='".$witdat."'";
	
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	$fie=mysqli_num_fields($result1);
	$tn=array(array($fie));		
	if($result1)
	{
		if($row1==0)
			echo "null";
		else
		{
			$x=0;
			$intarr=0;
			while($r1=mysqli_fetch_array($result1))
			{
				$intarr=$r1[0];
				/* for($j=0;$j<$fie-1;$j++)
				{
					$i=$j+1;
					$tn[$x][$j]= $r1[$i];	
				} */
				$sql33="select max(prodat) from fdprovision where 
				accnum='".$r1[1]."' and typoffd='".$_GET['typofloa']."' and 
				cernum='".$r1[2]."' and  bracod='".$_SESSION['branchcode']."'";
				$result33=mysqli_query($con,$sql33);
				$r33=mysqli_fetch_array($result33);
				
				$sql3="select proamo from fdprovision where 
				accnum='".$r1[1]."' and typoffd='".$_GET['typofloa']."' and 
				cernum='".$r1[2]."' and  bracod='".$_SESSION['branchcode']."' and prodat='".$r33[0]."'";
				$result3=mysqli_query($con,$sql3);
				$fie2=mysqli_num_fields($result3);
				$r3=mysqli_fetch_array($result3);
				$tn[$x][0]=$r1[1];
				$tn[$x][1]= $r1[2];
				$tn[$x][2]= $r3[0];				
				$tn[$x][3]= $r33[0];
				$tn[$x][4]= $r1[5];
				$tn[$x][5]= $r1[6];
				
				//Checking the Deposites wether it is already taken loan or not
				$sql44="select loanum from depositloanfledgedetail where typofloa='".$_GET['typofloa']."'
				and accnum='".$r1[1]."' and cernum='".$r1[2]."' and bracod='".$_SESSION['branchcode']."'";
				$result44=mysqli_query($con,$sql44);
				$row44=mysqli_num_rows($result44);
				$color[$x]=0; //no red color
				$loabal=0;
				if($row44>0)
				{
					while($array44 = mysqli_fetch_array($result44))
					{
						$loanum=$array44[0];
						$sql4="select sum(witamt)-sum(loapaid) from deposit_loan_tran where typofloa='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."' and loanum='".$loanum."' ";
						$result4=mysqli_query($con,$sql4);
						$array4 = mysqli_fetch_array($result4);
						$loabal=$loabal+$array4[0];
					}
					if($loabal>0)
						$color[$x]=1; //red color on	
				}
				$x=$x+1;
			}
			echo $intarr;
			echo "||";
			$tn1=json_encode($tn);
			echo $tn1;
			echo "||";
			$col=json_encode($color);
			echo $col;
		}
	}
}
else if($_GET['typofdep']==3) //Pigmy
{
	$sql2="select loaper,loaint,panint from masterpigmy where pigdepeng='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($result2);
	if($result2)
	{
		if($row2==1)
		{
			$r2=mysqli_fetch_array($result2);
			echo $r2[0];
			echo "||";
			echo $r2[1];
			echo "||";
			echo $r2[2];
			echo "||";
		}
	}
	$clodat="1986-01-01";
	$sql1="select intper,accnum,depdat,matdat,agenum from depositpigmynew where cusid='".$_GET['cusid']."'
	and typofpig='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."'
	and clodat='".$clodat."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	$fie1=mysqli_num_fields($result1);
	//$tn=array(array($fie1));		
	if($result1)
	{
		if($row1==0)
			echo "null";
		else
		{
			$x=0;
			$intper=0;
			while($r1=mysqli_fetch_array($result1))
			{
				$intper=$r1[0];
				
				$sql3="select sum(credit),sum(debit) from pigmyaccountposting where accnum='".$r1[1]."'
				and typofpig='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."'
				and agenum='".$r1[4]."'";
				$result3=mysqli_query($con,$sql3);
				$fie2=mysqli_num_fields($result3);
				//$tn=array(array($fie1+$fie2));
				$r3=mysqli_fetch_array($result3);
				if(($r3[0]-$r3[1])>0)
				{
					$tn[$x][0]=$r1[1]; // acc no
					$tn[$x][1]=0; // cer no
					$tn[$x][2]= $r3[0]-$r3[1]; //dep amt			
					$tn[$x][3]= $r1[2]; //dep date
					$tn[$x][4]= 0; //mat Amt
					$tn[$x][5]= $r1[3]; //mat dat
					$tn[$x][6]= $r1[4]; //Agent number
					
					//Checking the Deposites wether it is already taken loan or not
					$sql44="select loanum from depositloanfledgedetail where typofloa='".$_GET['typofloa']."'
					and accnum='".$r1[1]."' and agenum='".$r1[4]."' and bracod='".$_SESSION['branchcode']."'";
					$result44=mysqli_query($con,$sql44);
					$row44=mysqli_num_rows($result44);
					$color[$x]=0; //no red color
					$loabal=0;
					if($row44>0)
					{
						while($array44 = mysqli_fetch_array($result44))
						{
							$loanum=$array44[0];
							$sql4="select sum(witamt)-sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."' and loanum='".$loanum."' ";
							$result4=mysqli_query($con,$sql4);
							$array4 = mysqli_fetch_array($result4);
							$loabal=$loabal+$array4[0];
						} 
						if($loabal>0)
						$color[$x]=1; //red color on
					}
					$x=$x+1;
				}
			}
			echo $intper;
			echo "||";
			$tn1=json_encode($tn);
			echo $tn1;
			echo "||";
			$col=json_encode($color);
			echo $col;
		}
	} 
}
else if($_GET['typofdep']==4) //RD
{
	$sql2="select loaper,loaint,panint from masterrd where rddepeng='".$_GET['typofloa']."' and bracod='".	$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	$row2=mysqli_num_rows($result2);
	if($result2)
	{
		if($row2==1)
		{
			$r2=mysqli_fetch_array($result2);
			echo $r2[0];
			echo "||";
			echo $r2[1];
			echo "||";
			echo $r2[2];
			echo "||";
		}
	}
	$clodat="1986-01-01";
	$sql1="select intper,accnum,matamo,matdat,agenum,cernum from depositrdnew where cusid='".$_GET['cusid']."'
	and typofrd='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."' and
	clodat='".$clodat."'";
	$result1=mysqli_query($con,$sql1);
	$row1=mysqli_num_rows($result1);
	$fie1=mysqli_num_fields($result1);		
	if($result1)
	{
		if($row1==0)
			echo "null";
		else
		{
			$intarr=0;
			$x=0;
			$tn=array(array($fie1));
			while($r9=mysqli_fetch_array($result1))
			{
				$intarr=$r9[0];
				$sql3="select sum(credit),max(tradat) from rddeposit where 
				accnum='".$r9[1]."' and typofrd='".$_GET['typofloa']."' and 
				cernum='".$r9[5]."' and  bracod='".$_SESSION['branchcode']."'
				and agenum='".$r9[4]."'";
				$result3=mysqli_query($con,$sql3);
				$fie2=mysqli_num_fields($result3);
				$r3=mysqli_fetch_array($result3);
				$tn[$x][0]=$r9[1];
				$tn[$x][1]= $r9[5];
				for($j=0;$j<($fie2);$j++)
				{
					$tn[$x][$j+2]= $r3[$j];				
				}
				$tn[$x][$j+2]= $r9[2];
				$tn[$x][$j+3]= $r9[3];
				$tn[$x][$j+4]= $r9[4];
				
				//Checking the Deposites wether it is already taken loan or not
				$sql44="select loanum from depositloanfledgedetail where typofloa='".$_GET['typofloa']."'
				and accnum='".$r9[1]."' and cernum='".$r9[5]."' and agenum='".$r9[4]."' and
				bracod='".$_SESSION['branchcode']."'";
				$result44=mysqli_query($con,$sql44);
				$row44=mysqli_num_rows($result44);
				$color[$x]=0; //no red color
				if($row44>0)
				{
					while($array44 = mysqli_fetch_array($result44))
					{
						$loanum=$array44[0];
						$sql4="select sum(witamt)-sum(loapaid)  from deposit_loan_tran where typofloa='".$_GET['typofloa']."' and bracod='".$_SESSION['branchcode']."' and loanum='".$loanum."' ";
						$result4=mysqli_query($con,$sql4);
						$array4 = mysqli_fetch_array($result4);
						$loabal=$loabal+$array4[0];
					}
					if($loabal>0)
						$color[$x]=1; //red color on		
				}
				$x=$x+1;
			}
			echo $intarr;
			echo "||";
			$tn1=json_encode($tn);
			echo $tn1;
			echo "||";
			$col=json_encode($color);
			echo $col;
		}
	}
}
mysqli_close($con);
?>