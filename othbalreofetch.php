<?php
include 'connection.php';
if(mysqli_connect_errno())
{
	echo "Failed to connect to mysqli:".mysqli_connect_error();
}
//Clearing the report_others table
$sql222="delete from report_others";
$result222=mysqli_query($con,$sql222);

$sql="select heanameng from otherstransaction  where bracod='".$_GET['bracod']."' and  casdat<='".$_GET['stadat']."'
 group by heanameng order by heanameng";
$result=mysqli_query($con,$sql);
$row=mysqli_num_rows($result);
if($row>0)
{
	while($r=mysqli_fetch_array($result))
	{
		$sql1="select subnameng from otherstransaction  where bracod='".$_GET['bracod']."' and  casdat<='".$_GET['stadat']."' 
		and heanameng='".$r[0]."' group by subnameng order by subnameng";
		$result1=mysqli_query($con,$sql1);
		$row1=mysqli_num_rows($result1);
		if($row1>0)
		{ 
			while($r1=mysqli_fetch_array($result1))
			{
				
				$sql22="select accnameng from otherstransaction  where bracod='".$_GET['bracod']."' and  casdat<='".$_GET['stadat']."' 
				and heanameng='".$r[0]."' and subnameng='".$r1[0]."' group by accnameng order by accnameng";
				$result22=mysqli_query($con,$sql22);
				$row22=mysqli_num_rows($result22);
				if($row22>0)
				{ 
					while($r22=mysqli_fetch_array($result22))
					{
						//Fetching Balance
						$bal=0;
						$cresum=0;
						$debsum=0;
						$sql2="SELECT sum(cre),sum(deb) from otherstransaction where casdat<='".$_GET['stadat']."' and  
						bracod='".$_GET['bracod']."' and accnameng='".$r22[0]."' and heanameng='".$r[0]."' and subnameng='".$r1[0]."'";
						$result2=mysqli_query($con,$sql2);
						$row2=mysqli_num_rows($result2);
						if($row2>0)
						{
							while($r2=mysqli_fetch_array($result2))
							{
								$cresum=$r2[0];
								$debsum=$r2[1];
							}
						}
						$bal=$cresum-$debsum; //Opening Balance
						
						$deb=0;
						$cre=0;
						$nar=0;
						$casdat="1986-01-01";
						$vounum=0;
						$chenum=0;
						$creusenam=0;
						$sql66="insert into report_others(heanam,subnam,accnam,deb,cre,nar,casdat,
						vounum,chenum,creusenam,debcon,oldcrdr,crecon,newcrdr,subnamkan,accnamkan) values('".$r[0]."',
						'".$r1[0]."','".$r22[0]."','".$deb."','".$cre."','".$nar."','".$casdat."','".$vounum."',
						'".$chenum."','".$creusenam."',0,0,0,'".$bal."',0,0)";
						$result66=mysqli_query($con,$sql66);
						
					}//end of while
				}
			}
		}
	}
}

$sql55="select * from report_others";
$result55=mysqli_query($con,$sql55);
$rows=mysqli_num_rows($result55);
if($rows>0)
	echo "inserted";
else
	echo "no transaction";
	/* $error=mysqli_error($con);
	echo $error; */
mysqli_close($con);
?>