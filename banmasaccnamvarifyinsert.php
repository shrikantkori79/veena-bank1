<?php
include 'session.php';
include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
{
	if($_GET['ref']==1)
	{
		$sql1="select bannamkan from createbankmaster where bannameng='".$_GET['head']."'";
		$result1=mysqli_query($con,$sql1);
		$res=mysqli_fetch_array($result1);
			echo $res[0]; //exist
	}
	else if($_GET['ref']==2)
	{
		$sql1="select acctypkan,acctyp from createbankaccounttype where acctypeng='".$_GET['subhead']."'";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		$kan=0;
		$res=mysqli_fetch_array($result1);
			$kan=$res[0]; //exist
			echo $kan;
			echo "||";
			echo $res[1];
		echo "||";
			
		$sql1="select accnameng from createbankaccountname where bannameng='".$_GET['head']."' and 
		acctypeng='".$_GET['subhead']."' and bracod='".$_SESSION['branchcode']."' order by accnameng";
		$result1=mysqli_query($con,$sql1);
		if($result1)
		{
			while($array1 = mysqli_fetch_array($result1))
			{
				echo  $array1[0];
				echo "||";
			}
		}	
	}
	else if($_GET['ref']==3)
	{
		$sql1="select accnameng from createbankaccountname where accnameng='".$_GET['account']."' and
		acctypeng='".$_GET['subhead']."' and bannameng='".$_GET['head']."' and bracod='".$_SESSION['branchcode']."' ";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($row1>0)
			echo 1; //exist
	}
	else if($_GET['ref']==4)
	{
		$sql1="select accnamkan from createbankaccountname where accnamkan='".$_GET['account']."' and
		acctypeng='".$_GET['subhead']."' and bannameng='".$_GET['head']."' and  bracod='".$_SESSION['branchcode']."' ";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($row1>0)
			echo 1; //exist
	}
	else if($_GET['ref']==5)
	{
		$y=0;
		$arr=json_decode($_GET['array']);
		if(is_array($arr))
		{
			foreach($arr as $row)
			{
				$a1=$row[0]; //accnameng
				$a2=$row[1]; //accnamkan
			
				if(empty($a2))
				$a2=0;
				$sql="insert into createbankaccountname(accnameng,accnamkan,acctypeng,bannameng,bracod)
				values('".$a1."','".$a2."','".$_GET['subhead']."','".$_GET['head']."','".$_SESSION['branchcode']."')";
				$result=mysqli_query($con,$sql);
				if($result)
				$y=1;
			}
		}
		if($y==1)
			echo"inserted";
		else
		{
			$error=mysqli_error($con);
			echo $error;
		}
	}
	else if($_GET['ref']==6)
	{
		$sql1="select accnamkan from createbankaccountname where accnameng='".$_GET['account']."' and
		acctypeng='".$_GET['subhead']."' and bannameng='".$_GET['head']."' and bracod='".$_SESSION['branchcode']."' ";
		$result1=mysqli_query($con,$sql1);
		$kan=0;
		$res=mysqli_fetch_array($result1);
			$kan=$res[0]; //exist
			echo $kan;
			echo "||";
			
		$sql="select sum(cre),sum(deb) from banktransaction where bannameng='".$_GET['head']."' and 
		accnameng='".$_GET['account']."' and acctypeng='".$_GET['subhead']."' and 
		 bracod='".$_SESSION['branchcode']."'";
		$result=mysqli_query($con,$sql);
		$credit=0;
		$debit=0;
		$res=mysqli_fetch_array($result);
		$credit=$res[0];
		$debit=$res[1];
		$bal=$credit-$debit;
		echo $bal;
	}
	else if($_GET['ref']==7)
	{
		$sql1="select casdat,bannameng,acctypeng,accnameng,cre,deb,nar from banktransaction where 
		acctypeng='".$_GET['subhead']."' and bannameng='".$_GET['head']."' and accnameng='".$_GET['account']."'
		and bracod='".$_SESSION['branchcode']."' and casdat>='".$_GET['frodat']."' and casdat<='".$_GET['todat']."'
		order by casdat,idnum";
		$result1=mysqli_query($con,$sql1);
		$fie=mysqli_num_fields($result1);
		$row=mysqli_num_rows($result1);
		$tn=array(array($fie));	
		if($result1)
		{	
			if($row>0)
			{
			$x=0;
				while($r1=mysqli_fetch_array($result1))
				{
					for($j=0;$j<$fie;$j++)
					{
						$tn[$x][$j]= $r1[$j];	
					}
					$x=$x+1;
				}
				$tn1=json_encode($tn);
				echo $tn1;
			}
			else
				echo "no";
		}
		else
		{
			$error=mysqli_error($con);
			echo $error;
		} 
echo "||";
////////////////Getting old balance////////////////////////////////////////////////////////
		$sql="select sum(cre),sum(deb) from banktransaction where bannameng='".$_GET['head']."' and 
		accnameng='".$_GET['account']."' and acctypeng='".$_GET['subhead']."' and casdat<'".$_GET['frodat']."' and 
		 bracod='".$_SESSION['branchcode']."'";
		$result=mysqli_query($con,$sql);
		$credit=0;
		$debit=0;
		$res=mysqli_fetch_array($result);
		$credit=$res[0];
		$debit=$res[1];
		$bal=$credit-$debit;
		echo $bal;		
	}
}
?>