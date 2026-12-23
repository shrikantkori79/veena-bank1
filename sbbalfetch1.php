<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
///////Fetching Customer Name//////////////////////
if($_GET['ref']==1)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositsbnew where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==2)
{
	$sql2="select cusid from depositsbnew where accnum='".$_GET['accnum']."' and bracod='".$_GET['bracod']."'
	and typofsb='".$_GET['typofsb']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
}
else if($_GET['ref']==3)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_GET['bracod']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositsbnew where typofsb='".$_GET['typofsb']."' and bracod='".$_GET['bracod']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==4)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from deposittermnew where typofterm='".$_GET['typofterdep']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==5)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositfdnew where typoffd='".$_GET['typoffd']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==6)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositrdnew where typofrd='".$_GET['typofrddep']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==7)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select loanum from installmentloan where typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==8)
{
	$sql2="select cusid from installmentloan where loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'
	and typofloa='".$_GET['loanamlis']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,phonum from customer where cusid='".$cusid."' and bracod='".$_SESSION['branchcode']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $cusid;
		echo "||";
		echo $arr3[1];//DCC BANK ACCNo
}
else if($_GET['ref']==9)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and 
	bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select loanum from noninstallmentloan where typofloa='".$_GET['loanamlis']."' and 
		bracod='".$_SESSION['branchcode']."' and cusid='".$arr2[0]."'  ";
		$result3=mysqli_query($con,$sql3);
		// echo $sql3;
		$i=0;
		while($res=mysqli_fetch_array($result3))
		{
			$sql4="select sum(witamt)-sum(loapaid) from noninstalment_loan_tran where 
			typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."'
			and loanum='".$res[0]."'";
			$result4=mysqli_query($con,$sql4);
			$bal=mysqli_fetch_array($result4);
			$tn[$i]=($i+1).")".$res[0]."-->".$bal[0];
			$nonloanum = $res[0]; //Update Last Loanum
			$i++;
		}
		echo json_encode($tn);
		echo "||";
		$result3=mysqli_query($con,$sql3);
		$res=mysqli_fetch_array($result3);
		// echo $res[0];
		echo $nonloanum; //Update Last Loanum
		echo "||";
		echo $arr2[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==10)
{
	$sql2="select cusid from noninstallmentloan where loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'
	and typofloa='".$_GET['loanamlis']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,phonum from customer where cusid='".$cusid."' and bracod='".$_SESSION['branchcode']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $cusid;
		echo "||";
		echo $arr3[1];//DCC BANK ACCNo
}
else if($_GET['ref']==11)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select loanum from depositeloannew where typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' and loahea='".$_GET['typofdep']."'";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}

else if($_GET['ref']==12)
{
	$sql2="select cusid from depositeloannew where loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'
	and typofloa='".$_GET['loanamlis']."' and loahea='".$_GET['typofdep']."' ";
	//echo $sql2."||";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,phonum from customer where cusid='".$cusid."' and bracod='".$_SESSION['branchcode']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $cusid;
		echo "||";
		echo $arr3[1];//DCC BANK ACCNo
}


else if($_GET['ref']==13)
{
	$sql2="select cusid,phonum from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql1="select typofloa from loanmaster where loanameng='".$_GET['loanamlis']."'";
		$result1=mysqli_query($con,$sql1);
		$r1=mysqli_num_rows($result1);	
		if($r1==1)
		{
			$row1 = mysqli_fetch_array($result1);
			if($row1[0]==1)
			{
				//$tablename='installmentloan';
				$sql2="select loanum from installmentloan where typofloa='".$_GET['loanamlis']."'
				and bracod='".$_SESSION['branchcode']."' and cusid='".$arr2[0]."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_fetch_array($result2);
			}
			else if($row1[0]==2)
			{
				//$tablename='noninstallmentloan';
				$sql2="select loanum from noninstallmentloan where typofloa='".$_GET['loanamlis']."'
				and bracod='".$_SESSION['branchcode']."'  and cusid='".$arr2[0]."'";
				$result2=mysqli_query($con,$sql2);
				$row2=mysqli_fetch_array($result2);
			}
		}
		echo $row2[0];	//0.loan no
		echo "||";		
		echo $arr2[0];	//1.cusid
		echo "||";		
		echo $arr2[1];	//2.DCC acc.no
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}

else if($_GET['ref']==14)
{
	$sql1="select typofloa from loanmaster where loanameng='".$_GET['loanamlis']."'";
		$result1=mysqli_query($con,$sql1);
		$r1=mysqli_num_rows($result1);
		$row1 = mysqli_fetch_array($result1);
	if($row1[0]==1)
			$tablename="installmentloan";
		else if($row1[0]==2)
			$tablename="noninstallmentloan";
		
	$sql2="select cusid from ".$tablename." where loanum='".$_GET['loanum']."' and bracod='".$_SESSION['branchcode']."'
	and typofloa='".$_GET['loanamlis']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,phonum from customer where cusid='".$cusid."' and bracod='".$_SESSION['branchcode']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $cusid;
		echo "||";
		echo $arr3[1];//DCC BANK ACCNo
}

else if($_GET['ref']==15)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_GET['bracod']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select shanum from newshare where selsha='".$_GET['shatyp']."' and bracod='".$_GET['bracod']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}


else if($_GET['ref']==16)
{
	$sql2="select cusid from newshare where shanum='".$_GET['shanum']."' and bracod='".$_GET['bracod']."'
	and selsha='".$_GET['shatyp']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,cusnamkan from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $arr3[1];
}

else if($_GET['ref']==17)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_GET['bracod']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositsbnew where typofsb='".$_GET['deptyp']."' and bracod='".$_GET['bracod']."'
			and  cusid='".$arr2[0]."'";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}

else if($_GET['ref']==18)
{
	$sql2="select cusid from depositsbnew where accnum='".$_GET['accnum']."' and bracod='".$_GET['bracod']."'
	and typofsb='".$_GET['deptyp']."'";
	$result2=mysqli_query($con,$sql2);
	$arr2=mysqli_fetch_array($result2);
	$cusid=$arr2[0];
	
	$sql3="select cusnameng,cusnamkan from customer where cusid='".$cusid."' and bracod='".$_GET['bracod']."'";
	$result3=mysqli_query($con,$sql3);
	$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
		echo "||";
		echo $arr3[1];
}
else if($_GET['ref']==19)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select loanum from installmentloan where typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."' and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$i=0;
		while($res=mysqli_fetch_array($result3))
		{
			$sql4="select sum(witamt)-sum(loapaid) from instalment_loan_tran where 
			typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."'
			and loanum='".$res[0]."'";
			$result4=mysqli_query($con,$sql4);
			$bal=mysqli_fetch_array($result4);
			$tn[$i]=($i+1).")".$res[0]."-->".$bal[0];
			$loanum = $res[0];//Update Last Loanum
			$i++;
		}
		echo json_encode($tn);
		echo "||";
		$result3=mysqli_query($con,$sql3);
		$res=mysqli_fetch_array($result3);
		// echo $res[0];
		echo $loanum; //Update Last Loanum
		echo "||";
		echo $arr2[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
if($_GET['ref']==20)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select accnum from depositpigmynew where typofpig='".$_GET['typofpig']."' and bracod='".$_SESSION['branchcode']."'
			and  cusid='".$arr2[0]."' ";
		$result3=mysqli_query($con,$sql3);
		$arr3=mysqli_fetch_array($result3);
		echo $arr3[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
else if($_GET['ref']==21)
{
	$sql2="select cusid from customer where cusnameng='".$_GET['cusnam']."' and bracod='".$_SESSION['branchcode']."'";
	$result2=mysqli_query($con,$sql2);
	if($result2)
	{
		$arr2=mysqli_fetch_array($result2);
		$sql3="select loanum from depositeloannew where typofloa='".$_GET['loanamlis']."' and bracod='".$_SESSION['branchcode']."'
		and  cusid='".$arr2[0]."' and loahea='".$_GET['typofdep']."' ";
		$result3=mysqli_query($con,$sql3);
		$i=0;
		while($res=mysqli_fetch_array($result3))
		{
			$sql4="select sum(witamt)-sum(loapaid) from deposit_loan_tran where typofloa='".$_GET['loanamlis']."' and 
			bracod='".$_SESSION['branchcode']."' and loanum='".$res[0]."'";
			$result4=mysqli_query($con,$sql4);
			$bal=mysqli_fetch_array($result4);
			$tn[$i]=($i+1).")".$res[0]."-->".$bal[0];
			$loanum = $res[0];//Update Last Loanum
			$i++;
		}
		echo json_encode($tn);
		echo "||";
		$result3=mysqli_query($con,$sql3);
		$res=mysqli_fetch_array($result3);
		// echo $res[0];
		echo $loanum; //Update Last Loanum
		echo "||";
		echo $arr2[0];
	}
	else
	{
		$error=mysqli_error($con);
		echo "<script> alert(\"$error\");</script>";
	} 
}
mysqli_close($con);
?>