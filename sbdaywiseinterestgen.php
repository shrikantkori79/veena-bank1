<?php
include 'session.php';
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$sql="delete from sbdayintreport where bracod='".$_SESSION['branchcode']."'";
$result=mysqli_query($con,$sql);
		
$clodat="1986-01-01";
$sql1="select * from depositsbnew where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."'
and (clodat>='".$_GET['enddat']."' or clodat='".$clodat."') order by accnum";
$result1=mysqli_query($con,$sql1);	
$row1=mysqli_num_rows($result1);
if($result1 && ($row1>0))
{
	$x=0;
	while($arr1=mysqli_fetch_assoc($result1))
	{
		$accnum=$arr1["accnum"];
		$sql="delete from sbdayint";
		$result=mysqli_query($con,$sql);
		///////////////////Finding Balance Before statdat////////////////
		$ob=0;
		$sql2="select sum(credit)-sum(debit) from sbtra where accnum='".$accnum."' and typofsb='".$_GET['typofsb']."' and 
			bracod='".$_SESSION['branchcode']."' and dat<='".$_GET['stadat']."'";
		$result2=mysqli_query($con,$sql2);
		$arr2=mysqli_fetch_array($result2);
		if($arr2[0]!=null)
			$ob=$arr2[0];
		///////////Inserting a data into Database//////////////////////////
		$stadat=date_create($_GET['stadat']);
		$stadat->modify('+1 day');
		$stadat=$stadat->format("Y-m-d");
		$sql8="insert into sbdayint(accnum,dat,ob) values('".$accnum."','".$stadat."','".$ob."')";
		$result8=mysqli_query($con,$sql8);
		
			$sql2="select * from sbtra where accnum='".$accnum."' and typofsb='".$_GET['typofsb']."' and 
			bracod='".$_SESSION['branchcode']."' and dat>'".$_GET['stadat']."' and dat<='".$_GET['enddat']."' 
			group by dat order by dat";
			$result2=mysqli_query($con,$sql2);	
			while($arr2=mysqli_fetch_array($result2))
			{
				$sql88="select sum(credit),sum(debit) from sbtra where typofsb='".$_GET['typofsb']."' and bracod='".$_SESSION['branchcode']."' and accnum='".$accnum."' and dat='".$arr2['dat']."'";
				$result88=mysqli_query($con,$sql88);
				$arr8=mysqli_fetch_array($result88);
				$cr=$arr8[0];
				$dr=$arr8[1];
				$ob=$ob+$cr-$dr;
				$sql8="insert into sbdayint(accnum,dat,ob) values('".$accnum."','".$arr2['dat']."','".$ob."')";
				$result8=mysqli_query($con,$sql8);
			}
			
			$minidno=0;
			$maxidno=0;
			$sql22="select min(idno),max(idno),max(dat) from sbdayint";
			$result22=mysqli_query($con,$sql22);
			$arr22=mysqli_fetch_array($result22);
			if($arr22[0]!=null)
				$minidno=$arr22[0];
			if($arr22[1]!=null)
				$maxidno=$arr22[1];
			
			if($arr22[2]!=$_GET['enddat'])
			{
				$enddat=date_create($_GET['enddat']);
				$enddat->modify('+1 day');
				$enddat=$enddat->format("Y-m-d");
				$sql8="insert into sbdayint(accnum,dat,ob) values('".$accnum."','".$enddat."',0)";
				$result8=mysqli_query($con,$sql8);
			}
			$intamo=0;
			$bal=0;
			for($i=$minidno;$i<=$maxidno;$i++)
			{
				$j=$i;
				$sql88="select * from sbdayint where idno='".$j."'";
				$result88=mysqli_query($con,$sql88);
				$arr88=mysqli_fetch_array($result88);
				$j=$i+1;
				$sql99="select * from sbdayint where idno='".$j."'";
				$result99=mysqli_query($con,$sql99);
				$arr99=mysqli_fetch_array($result99);
				$dat1=date_create($arr88['dat']);
				$dat2=date_create($arr99['dat']);
				$diff=date_diff($dat2,$dat1);
				$day=$diff->format("%a");
				$bal=$arr88['ob'];
				//$day=$day+1;
				//echo "day=".$day."|||||||";
				$intamo=$intamo+(($day*$arr88['ob']*$_GET['divper'])/36500);
				//echo "int amt=".$intamo."||";
			}
			
		
		///////////Fecthing customer name from customer table///////////////////////
		$sql4="select cusnameng from customer where bracod='".$_SESSION['branchcode']."' and cusid='".$arr1["cusid"]."'";
		$result4=mysqli_query($con,$sql4);
		$row=mysqli_num_rows($result4);
		if($result4)
		{
			if($row>0)
			{
				$arr4=mysqli_fetch_array($result4);
				$cusnam=$arr4[0];
			}
			else
			$cusnam="No Name";	
		}
		///////////////////////Taking data from Share Table/////////////////////
		if($intamo>0)
		{
			$tn[$x][0]=$accnum;
			$tn[$x][1]=$cusnam;
			$tn[$x][2]=round($intamo); 
			
			$sql9="insert into sbdayintreport(accnum,intamo,bracod) values('".$accnum."','".$tn[$x][2]."','".$_SESSION['branchcode']."')";
				$result9=mysqli_query($con,$sql9);
				$x++;
		}
	}
//end of main while loop
	    $tn1=json_encode($tn);
		echo $tn1;   	
} 
else if(mysqli_error($con))
{
	$error=mysqli_error($con);
	echo "<script> alert(\"$error\");</script>";
}
else
echo "null";	

mysqli_close($con);
?>