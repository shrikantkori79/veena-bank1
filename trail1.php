<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
$_GET['bracod']=1;
$_GET['dat']="2018-05-03";
$sql1="select typoffd from fdprovision where bracod='".$_GET['bracod']."'
and prodat='".$_GET['dat']."' group by typoffd";
$res1=mysqli_query($con,$sql1);
$row1=mysqli_num_rows($res1);
$head="FD provision";
if($row1>0)
{
	
	$x=0;
	while($r1=mysqli_fetch_array($res1))
	{
		
		$sql2="select accnum from fdprovision where bracod='".$_GET['bracod']."'
		and prodat='".$_GET['dat']."' and typoffd='".$r1[0]."'  group by accnum";
		$res2=mysqli_query($con,$sql2);
		$row2=mysqli_num_rows($res2);
		$noofaccnum7=$row2;
		$fdeng7=$r1[0];
		
		//fetching kannada name of depotype 
		$sql4="select fixdepnamkan from masterfd where 
		fixdepnameng='".$r1[0]."' and bracod='".$_GET['bracod']."'";
		$result4=mysqli_query($con,$sql4);
		$row4=mysqli_num_rows($result4);
		if($row4==1)
		{
			$r4=mysqli_fetch_array($result4);
			$fdkan=$r4[0];
		}
		else if($row4==0)
			$fdkan=0;
			
		if($row2>0)
		{
			while($r2=mysqli_fetch_array($res2))
			{
						
		//RD agent No While
				//Fetching voucher number 
				/* $sql22="select vounum from rddeposit where 
				bracod='".$_GET['bracod']."'
				and tradat='".$_GET['dat']."' and typofrd='".$r1[0]."' and 
				accnum='".$r2[0]."' and agenum='".$r11[0]."'";
				$res22=mysqli_query($con,$sql22);
				$r22=mysqli_fetch_array($res22); */
				$vounum7=0;
				$accnum7=$r2[0];
				
				//finding credit On this Date wrt cash and contra
						$cash=1; //cash
						$debcash7=0;
						$debcont7=0;
	
						$sql8="select sum(intamo) from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						accnum='".$r2[0]."' and bracod='".$_GET['bracod']."'";
						$result8=mysqli_query($con,$sql8);
							$r8=mysqli_fetch_array($result8);
						if(!$r8[0]==null)
							$debcash7=$r8[0];
						echo $debcash7."+";
						
						/* $sql9="select sum(intmo) from fdprovision
						where prodat='".$_GET['dat']."' and typoffd='".$r1[0]."' and 
						accnum='".$r2[0]."' and traby<>'".$cash."' and bracod='".$_GET['bracod']."'";
						$result9=mysqli_query($con,$sql9);
							$r9=mysqli_fetch_array($result9);
						if(!$r9[0]==null)
							$debcont7=$r9[0]; */
				
			//Fetching Customer name
			$sql88="select cusid from depositfdnew where typoffd='".$r1[0]."' and
			bracod='".$_GET['bracod']."' and accnum='".$r2[0]."'";
			$result88=mysqli_query($con,$sql88);
			$row88=mysqli_num_rows($result88);
			if($row88==1)
			{
				$r88=mysqli_fetch_array($result88);  //cusid
				$sql99="select cusnameng,cusnamkan from customer where cusid='".$r88[0]."' and
					bracod='".$_GET['bracod']."'";
					$result99=mysqli_query($con,$sql99);
					$row99=mysqli_num_rows($result99);
					if($row99==1)
					{
						$r99=mysqli_fetch_array($result99);
						$cusnameng3=$r99[0];
						$cusnamkan3=$r99[1];
					}
			}
						$debtot7=$debcash7+$debcont7;
						
					//Inserting Data into maincashbook table
					$sql55="insert into maincashbook(heading,heanameng,heanamkan,noofacc,
					vounum,accnum,cusnameng,cusnamkan,cascre,concre,cretot,casdeb,
					condeb,debtot,subnameng,subnamkan) values('".$head."','".$fdeng7."','".$fdkan."',
					'".$noofaccnum7."',0,'".$accnum7."','".$cusnameng3."'
					,'".$cusnamkan3."',0,0,0,'".$debcash7."','".$debcont7."',
					'".$debtot7."'
					,0,0)";
					$result55=mysqli_query($con,$sql55);
					if($result55)
					{
						$x=1;
						echo "inserted   ";
					}
					else
					{
						$error=mysqli_error($con);
	echo $error;
					}
					
			}
	}
	}
}
?>