<?php
	include 'session.php';
	include 'connection.php';
	if(mysqli_connect_errno())
	{
		echo "Failed to connect to mysqli:".mysqli_connect_error();
	}

	$dat1=date_create($_GET['stadat']);
	$dat2=date_create($_GET['enddat']);

	//////////////Calculating Months between Two Months//////////////////
	$diff=date_diff($dat1,$dat2);
	$mon=$diff->format("%m");
	$yea=$diff->format("%y");
	$day=$diff->format("%a");
	$diffmon=round($day/30);

	////////////////Calculating cutof Date///////////////
	$endyear=$dat2->format("Y");
	$endmonth=$dat2->format("m");

	$sql1="select * from newshare where selsha='".$_GET['shanam']."' and bracod='".$_SESSION['branchcode']."' order by shanum";
	$result1=mysqli_query($con,$sql1);	
	$row1=mysqli_num_rows($result1);
	if($result1 && ($row1>0))
	{
		$x=0;
		while($arr1=mysqli_fetch_assoc($result1))
		{
			$shanum=$arr1["shanum"];
			////////////////////////////////Finding Share Balance Before Start date///////////////////////////////////
			$bal=0;
			$debcre=1;//Means credit 
			$sql3="select sum(facval*numofsha) from sharetran where shanam='".$_GET['shanam']."' and bracod='".$_SESSION['branchcode']."'
			and shanum='".$shanum."' and dat<'".$_GET['stadat']."' and debcre='".$debcre."'";
			$result3=mysqli_query($con,$sql3);
			$arr3=mysqli_fetch_array($result3);
			$cr=0;
			if($arr3[0]!=Null)
				$cr=$arr3[0];
			
			$debcre=2;//Means Debit 
			$sql3="select sum(facval*numofsha) from sharetran where shanam='".$_GET['shanam']."' and bracod='".$_SESSION['branchcode']."'
			and shanum='".$shanum."' and dat<'".$_GET['stadat']."' and debcre='".$debcre."'";
			$result3=mysqli_query($con,$sql3);
			$arr3=mysqli_fetch_array($result3);
			$dr=0;
			if($arr3[0]!=Null)
				$dr=$arr3[0];
			$bal= $cr-$dr;
			$balint=0;
			$balint = $diffmon*$bal*$_GET['divper']/1200;
			// echo $balint."||";
			
			$creint=0;
			$debint=0;
			$cuttofday=$_GET['day'];

			////////////////////////////////////BALANCE///////////////////////////////////			
			$sql2="select * from sharetran where shanam='".$_GET['shanam']."' and 
			bracod='".$_SESSION['branchcode']."' and shanum='".$shanum."' and dat>='".$_GET['stadat']."' and dat<'".$_GET['enddat']."' order by dat,idnum";
			$result2=mysqli_query($con,$sql2);
			if($result2)
			{
				while($arr2=mysqli_fetch_assoc($result2))
				{
					$diffmon1=0;
					$dat=$arr2["dat"];
					$facval=$arr2["facval"];
					$noofsha=$arr2["numofsha"];
					$tradat=date_create($dat);
					$traday=$tradat->format("d");
					$tramonth=$tradat->format("m");
					$trayear=$tradat->format("Y");
					if($trayear<$endyear)
					{
						$diffyear=$endyear-$trayear;
						$diffmon1=(12*$diffyear)-$tramonth;
						$diffmon1=$diffmon1+$endmonth;
					}
					else
						$diffmon1=$endmonth-$tramonth;
					if($traday<=$cuttofday)
						$diffmon1=$diffmon1+1;
					//echo $diffmon1."||";
					if($arr2["debcre"]==1)
						$creint=$creint+($diffmon1*$facval*$noofsha*$_GET['divper']/1200);
					else
						$debint=$debint+($diffmon1*$facval*$noofsha*$_GET['divper']/1200);
				}
			}
			///////////Calulating interest for particular Account///////////////

			$interest=round($balint+$creint-$debint);

			///////////Fecthing customer name from customer table///////////////////////

			$sql4="select cusnameng,pla,cusnamkan from customer where bracod='".$_SESSION['branchcode']."' and 
			cusid='".$arr1["cusid"]."'";
			$result4=mysqli_query($con,$sql4);
			$row=mysqli_num_rows($result4);
			if($result4)
			{
				if($row>0)
				{
					$arr4=mysqli_fetch_array($result4);
					$cusnam=$arr4[0];
					$pla=$arr4[1];
					$cusnamkan=$arr4[0];
				}
				else{
					$cusnam="No Name";	
					$pla="No Name";	
					$cusnamkan="No Name";	

				}
			}
			///////////////////////Taking data from Share Table/////////////////////
			if($interest>0)
			{
				$clodat="1986-01-01";
				$sbaccnum=$_GET['accnum'];
				
				$sql2="select accnum from depositsbnew where cusid='".$arr1["cusid"]."' and 
				bracod='".$_SESSION["branchcode"]."' and (clodat='".$clodat."' or clodat>'".$_GET['enddat']."') and typofsb='".$_GET['typofsb']."'";
				$result2=mysqli_query($con,$sql2);
				$row=mysqli_num_rows($result2);
				if($row>0)
				{
					$res2=mysqli_fetch_array($result2);
					$sbtype=$_GET['typofsb'];
					$sbaccnum=$res2[0];
				}
					
				$tn[$x][0]=$shanum;
				$tn[$x][1]=$cusnam;
				$tn[$x][2]=$interest;
				$tn[$x][3]=$sbaccnum;
				$tn[$x][4]=$bal; //Share Balance
				$tn[$x][5]=$pla;
				$tn[$x][6]=$cusnamkan;
				$x++;
			}
		}//end of main while loop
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