<?php
include 'session.php';
 include 'connection.php';
if(!$con)
{
	echo"Failed to connect the mysql:".mysqli_error();
}
else
 {
	 $y=0;
	 $arr=json_decode($_GET['array']);
	 if(is_array($arr))
	{
		
		foreach($arr as $row)
		{
			$a1=$row[0]; //Dir Name In kannada
			$a2=$row[1]; //Dir Name In English
			$a3=$row[2]; //Designation
			$a4=$row[3];  // Start Date
			$a5=$row[4]; //Mobile No
			$a6=$row[5]; //Address/place
			$status=1; //it means present
			$enddat="1980-01-01";
			
			$sql="insert into masterdirector(dirnamkan,dirnameng,des,stadat,mobnum
			,status,bracod,addr,enddat)
			values('".$a1."','".$a2."','".$a3."','".$a4."','".$a5."','".$status."',
			'".$_SESSION["branchcode"]."','".$a6."','".$enddat."')";
			$result=mysqli_query($con,$sql); 

			if($result)			
			$y=1;
		}
if($y==1)
echo"inserted";
else
echo "notinserted";
	}
 } 
?>
